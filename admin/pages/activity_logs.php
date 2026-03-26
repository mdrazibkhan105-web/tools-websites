<?php
$sess        = requireLogin();
$pageTitle   = 'Activity Logs';
$currentPath = 'activity-logs';
$db          = getDB();

// ===== POST: Clear old logs (admin only) =====
if ($sess['role'] === 'administrator' && isset($_POST['clear_logs'])) {
    $db->query("DELETE FROM activity_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY)");
    header('Location: /admin/activity-logs?cleared=1');
    exit;
}

// ===== Pagination =====
$perPage     = 20;
$currentPage = max(1, (int)($_GET['page'] ?? 1));
$offset      = ($currentPage - 1) * $perPage;

// ===== Fetch logs (Updated to include u.profile_image) =====
if ($sess['role'] === 'administrator') {
    $totalRows = (int)$db->query("SELECT COUNT(*) AS c FROM activity_logs")->fetch_assoc()['c'];
    $logs      = $db->query("
        SELECT al.*, u.name, u.email, u.role, u.profile_image
        FROM activity_logs al
        LEFT JOIN users u ON al.user_id = u.id
        ORDER BY al.created_at DESC
        LIMIT $perPage OFFSET $offset
    ")->fetch_all(MYSQLI_ASSOC);
} else {
    $uid       = (int)$sess['user_id'];
    $totalRows = (int)$db->query("SELECT COUNT(*) AS c FROM activity_logs WHERE user_id=$uid")->fetch_assoc()['c'];
    $logs      = $db->query("
        SELECT al.*, u.name, u.email, u.role, u.profile_image
        FROM activity_logs al
        LEFT JOIN users u ON al.user_id = u.id
        WHERE al.user_id = $uid
        ORDER BY al.created_at DESC
        LIMIT $perPage OFFSET $offset
    ")->fetch_all(MYSQLI_ASSOC);
}

$totalPages = max(1, (int)ceil($totalRows / $perPage));

// ===== Stats =====
$uidFilter  = $sess['role'] === 'administrator' ? '' : 'AND user_id=' . (int)$sess['user_id'];
$todayCount = (int)$db->query("SELECT COUNT(*) AS c FROM activity_logs WHERE DATE(created_at)=CURDATE() $uidFilter")->fetch_assoc()['c'];
$weekCount  = (int)$db->query("SELECT COUNT(*) AS c FROM activity_logs WHERE created_at > DATE_SUB(NOW(), INTERVAL 7 DAY) $uidFilter")->fetch_assoc()['c'];

// ===== Action color map =====
$actionColors = [
    'login'               => '#25ABE1',
    'logout'              => '#6c757d',
    'user_created'        => '#17a2b8',
    'user_deleted'        => '#ef4444',
    'user_saved'          => '#22c55e',
    'user_toggled'        => '#f97316',
    'user_status_changed' => '#fd7e14',
    'user_role_changed'   => '#8b5cf6',
    'page_saved'          => '#3b82f6',
    'page_deleted'        => '#ef4444',
    'hero_updated'        => '#20c997',
    'faq_saved'           => '#17a2b8',
    'faq_deleted'         => '#ef4444',
    'logo_added'          => '#20c997',
    'logo_deleted'        => '#ef4444',
    'ip_blocked'          => '#ef4444',
    'ip_unblocked'        => '#22c55e',
    'settings_updated'    => '#8b5cf6',
    'profile_updated'     => '#f97316',
    'password_changed'    => '#e83e8c',
];

include __DIR__ . '/../includes/admin_header.php';
?>

<style>
:root {
    --al-blue:   #25ABE1;
    --al-navy:   #0e4f72;
    --al-yellow: #FBA504;
    --al-green:  #22c55e;
    --al-red:    #ef4444;
    --al-orange: #f97316;
    --al-purple: #8b5cf6;
    --al-shadow: 0 2px 12px rgba(14,79,114,0.08);
}

/* ===== PAGE HEADER ===== */
.al-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;gap:10px}
.al-header-left { flex: 1; min-width: 0; }
.al-header h1{font-size:24px;font-weight:900;color:var(--al-navy);display:flex;align-items:center;gap:10px;margin:0}
.al-breadcrumb{display:flex;align-items:center;gap:6px;font-size:12px;color:#6c757d;margin-top:4px}
.al-breadcrumb a{color:var(--al-blue);text-decoration:none}

/* ===== CLEAR LOGS BUTTON ===== */
.btn-clear-logs{display:inline-flex;align-items:center;gap:8px;padding:10px 20px;background:var(--al-red);color:#fff;border:none;border-radius:11px;font-size:13px;font-weight:700;cursor:pointer;transition:all .22s;box-shadow:0 4px 14px rgba(239,68,68,.28);white-space:nowrap;}
.btn-clear-logs:hover{background:#dc2626;transform:translateY(-1px);box-shadow:0 6px 20px rgba(239,68,68,.38)}

/* ===== STAT CARDS GRID — 4 cards in one row ===== */
.al-stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:22px}

/* ===== BASE STAT CARD ===== */
.al-stat{background:#fff;border-radius:12px;padding:12px 14px;border:1.5px solid #e4eaf0;box-shadow:var(--al-shadow);display:flex;align-items:center;gap:11px;position:relative;overflow:hidden;transition:all .22s}
.al-stat::before{content:'';position:absolute;top:0;left:0;bottom:0;width:3px;background:var(--al-stat-clr,#25ABE1);border-radius:12px 0 0 12px}
.al-stat.clickable{cursor:pointer}
.al-stat.clickable:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(14,79,114,.12);border-color:var(--al-stat-clr,#25ABE1)}
.al-stat.clickable:hover .al-stat-icon{transform:scale(1.08)}
.al-stat.active-filter{border-color:var(--al-stat-clr,#25ABE1);box-shadow:0 4px 16px rgba(0,0,0,.09)}
.al-stat.active-filter::after{content:'';position:absolute;inset:0;background:var(--al-stat-clr,#25ABE1);opacity:.04;pointer-events:none}
.al-stat.info-only{cursor:default;background:linear-gradient(135deg,#f8fcff,#fff)}

/* Icon + content */
.al-stat-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;transition:transform .22s}
.al-stat-info{flex:1;min-width:0}
.al-stat-val{font-size:21px;font-weight:900;line-height:1}
.al-stat-lbl{font-size:10px;color:#6c757d;margin-top:3px;font-weight:700;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}

/* Page card fraction */
.al-stat-fraction{font-size:13px;font-weight:900;line-height:1;display:flex;align-items:baseline;gap:3px}
.frac-cur{font-size:22px;font-weight:900}
.frac-sep{font-size:14px;font-weight:700;color:#aab4c4;margin:0 1px}
.frac-tot{font-size:14px;font-weight:700;color:#aab4c4}

/* ===== TABLE CARD ===== */
.al-card{background:#fff;border-radius:16px;border:1px solid #e4eaf0;box-shadow:var(--al-shadow);overflow:hidden;margin-bottom:20px}
.al-card-header{padding:15px 22px;border-bottom:1px solid #f0f4f8;display:flex;align-items:center;justify-content:space-between;background:linear-gradient(135deg,#fafcff,#fff);flex-wrap:wrap;gap:10px}
.al-card-title{font-size:15px;font-weight:800;color:var(--al-navy);display:flex;align-items:center;gap:8px}
.al-filter-badge{display:none;align-items:center;gap:5px;padding:3px 10px;border-radius:50px;font-size:11px;font-weight:700;background:rgba(37,171,225,.1);color:var(--al-blue);border:1px solid rgba(37,171,225,.2)}
.al-page-info{font-size:12px;color:#8a94a6;font-weight:600;background:#f4f7fb;padding:4px 12px;border-radius:50px;border:1px solid #e4eaf0}
.al-result-info{padding:8px 22px;font-size:11px;font-weight:700;color:#8a94a6;border-bottom:1px solid #f4f7fb;background:#fafcff;display:none}
.al-result-info.visible{display:block}

/* ===== TABLE ===== */
.al-table-wrap{overflow-x:auto}
.al-table{width:100%;border-collapse:collapse}
.al-table thead th{background:#f4f7fb;padding:10px 14px;text-align:left;font-size:10px;font-weight:800;color:#8a94a6;text-transform:uppercase;letter-spacing:.7px;border-bottom:2px solid #e4eaf0;white-space:nowrap}
.al-table tbody td{padding:12px 14px;border-bottom:1px solid #f4f7fb;font-size:13px;vertical-align:middle}
.al-table tbody tr{transition:background .15s}
.al-table tbody tr:hover{background:#fafcff}
.al-table tbody tr:last-child td{border-bottom:none}
.al-table tbody tr.al-hidden{display:none}

.al-action-badge{display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:50px;font-size:11px;font-weight:700;white-space:nowrap}
.al-ucell{display:flex;align-items:center;gap:12px}
.al-uname{font-size:13px;font-weight:700;color:#1a1a2e}
.al-uemail{font-size:11px;color:#8a94a6;margin-top:1px}
.al-ipc{display:inline-flex;align-items:center;gap:5px;background:#1a1a2e;color:#e2e8f0;padding:3px 9px;border-radius:6px;font-size:11px;font-family:'Courier New',monospace;font-weight:700;white-space:nowrap}
.al-details{font-size:12px;color:#6c757d;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.al-date-main{font-size:12px;font-weight:600;color:#1a1a2e}
.al-date-time{font-size:11px;color:#aab4c4;margin-top:1px}

.al-empty-row td{text-align:center;padding:44px 20px!important;color:#6c757d;border-bottom:none!important}
.al-empty-row i{font-size:40px;display:block;margin-bottom:10px;opacity:.18}
.al-empty-row p{font-size:14px;font-weight:600;color:#4a5568;margin:0 0 4px}

/* ===== PAGINATION ===== */
.al-pagination{padding:15px 22px;border-top:1px solid #f0f4f8;display:flex;align-items:center;justify-content:center;gap:6px;flex-wrap:wrap}
.al-pg-btn{display:inline-flex;align-items:center;justify-content:center;min-width:34px;height:34px;padding:0 10px;border-radius:8px;font-size:13px;font-weight:700;text-decoration:none;border:1.5px solid #e4eaf0;background:#fff;color:#4a5568;transition:all .18s}
.al-pg-btn:hover{background:#f4f7fb;border-color:var(--al-blue);color:var(--al-blue)}
.al-pg-btn.active{background:var(--al-blue);border-color:var(--al-blue);color:#fff;box-shadow:0 3px 10px rgba(37,171,225,.3)}
.al-pg-btn.disabled{opacity:.38;pointer-events:none}

/* ===== CUSTOM CONFIRM DIALOG ===== */
.al-confirm-overlay{position:fixed;inset:0;background:rgba(14,79,114,.5);backdrop-filter:blur(4px);z-index:99999;display:none;align-items:center;justify-content:center;padding:20px}
.al-confirm-overlay.show{display:flex}
.al-confirm-box{background:#fff;border-radius:18px;width:100%;max-width:380px;box-shadow:0 24px 64px rgba(0,0,0,.18);animation:alConfIn .25s cubic-bezier(.34,1.56,.64,1);overflow:hidden}
@keyframes alConfIn{from{opacity:0;transform:scale(.9) translateY(20px)}to{opacity:1;transform:scale(1) translateY(0)}}
.al-confirm-body{padding:28px 24px 20px;text-align:center}
.al-confirm-icon{width:56px;height:56px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:24px;margin:0 auto 12px;background:rgba(239,68,68,.1);color:var(--al-red)}
.al-confirm-title{font-size:16px;font-weight:900;color:#1a1a2e;margin-bottom:6px}
.al-confirm-msg{font-size:13px;color:#6c757d;line-height:1.6}
.al-confirm-actions{padding:16px 20px;border-top:1px solid #f0f4f8;display:flex;gap:10px;background:#fafcff}
.al-conf-yes{flex:1;padding:11px;border:none;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;background:var(--al-red);color:#fff;transition:opacity .2s}
.al-conf-yes:hover{opacity:.88}
.al-conf-no{padding:11px 20px;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;background:#f4f7fb;color:#6c757d;border:1.5px solid #e4eaf0;transition:all .2s}
.al-conf-no:hover{background:#e8edf4;color:#1a1a2e}

/* ===== NO-RESULTS BOX ===== */
#alNoResults{display:none;text-align:center;padding:40px 20px;color:#6c757d}
#alNoResults i{font-size:36px;display:block;margin-bottom:10px;opacity:.2}
#alNoResults p{font-size:14px;font-weight:600;color:#4a5568;margin:0 0 4px}

/* ===== RESPONSIVE ===== */
@media(max-width:1100px){.al-stats-grid{grid-template-columns:repeat(4,1fr);gap:8px}}
@media(max-width:767px){
    .al-stats-grid{grid-template-columns:repeat(2,1fr);gap:8px}
    .al-header{flex-direction:row;align-items:center;}
    .al-header h1{font-size:18px;}
    .btn-clear-logs{padding:7px 12px;font-size:11px;border-radius:8px;}
    .al-table thead th:nth-child(4),.al-table tbody td:nth-child(4){display:none}
}
@media(max-width:480px){
    .al-stats-grid{grid-template-columns:repeat(2,1fr);gap:6px}
    .al-header h1{font-size:16px;gap:6px;}
    .al-breadcrumb{font-size:10px;}
    .btn-clear-logs{padding:6px 10px;font-size:10px;gap:5px;}
    .btn-clear-logs i{font-size:12px;}
    .al-stat-val{font-size:18px}
    .al-stat-icon{width:32px;height:32px;font-size:13px}
    .al-stat-lbl{font-size:9px}
    .frac-cur{font-size:18px}
    .al-table thead th:nth-child(3),.al-table tbody td:nth-child(3){display:none}
}
</style>

<?php
// Flash via JS toast only — URL cleaned immediately, no browser popup on refresh
$flashMsg  = '';
$flashType = 'success';
if (isset($_GET['cleared'])) {
    $flashMsg = 'Old logs (30+ days) have been cleared successfully.';
}
?>
<?php if ($flashMsg): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if(typeof showToast === 'function') {
        showToast(<?= json_encode($flashMsg) ?>, <?= json_encode($flashType) ?>);
    }
    history.replaceState(null, '', '/admin/activity-logs');
});
</script>
<?php endif; ?>

<!-- ===== CUSTOM CONFIRM DIALOG ===== -->
<div class="al-confirm-overlay" id="alConfirmOverlay">
    <div class="al-confirm-box">
        <div class="al-confirm-body">
            <div class="al-confirm-icon"><i class="bi bi-trash3-fill"></i></div>
            <div class="al-confirm-title">Clear Old Logs?</div>
            <div class="al-confirm-msg">All activity logs older than 30 days will be permanently deleted. This cannot be undone.</div>
        </div>
        <div class="al-confirm-actions">
            <button class="al-conf-yes" id="alConfirmYes">
                <i class="bi bi-trash3-fill"></i> Yes, Clear Logs
            </button>
            <button class="al-conf-no" onclick="alConfirmClose()">Cancel</button>
        </div>
    </div>
</div>

<!-- ===== PAGE HEADER ===== -->
<div class="al-header">
    <div class="al-header-left">
        <h1>
            <i class="bi bi-journal-text" style="color:var(--al-blue)"></i>
            Activity Logs
        </h1>
        <div class="al-breadcrumb">
            <a href="/admin/dashboard">Dashboard</a>
            <i class="bi bi-chevron-right" style="font-size:10px"></i>
            Activity Logs
        </div>
    </div>
    <?php if ($sess['role'] === 'administrator'): ?>
    <form method="POST" id="fClearLogs" style="margin:0;">
        <input type="hidden" name="clear_logs" value="1">
        <button type="button" class="btn-clear-logs" id="btnClearLogs">
            <i class="bi bi-trash3-fill"></i> Clear Old Logs (30+ days)
        </button>
    </form>
    <?php endif; ?>
</div>

<!-- ===== STAT CARDS — 4 in one row ===== -->
<div class="al-stats-grid">

    <!-- Card 1: Total Logs — CLICKABLE → show all rows -->
    <div class="al-stat clickable active-filter" id="card-all"
         style="--al-stat-clr:var(--al-blue)"
         onclick="filterLogs('all', this)">
        <div class="al-stat-icon" style="background:rgba(37,171,225,.1);color:var(--al-blue)">
            <i class="bi bi-journal-text"></i>
        </div>
        <div class="al-stat-info">
            <div class="al-stat-val" style="color:var(--al-blue)"><?= number_format($totalRows) ?></div>
            <div class="al-stat-lbl">Total Logs</div>
        </div>
    </div>

    <!-- Card 2: Today — CLICKABLE → filter today's rows -->
    <div class="al-stat clickable" id="card-today"
         style="--al-stat-clr:var(--al-navy)"
         onclick="filterLogs('today', this)">
        <div class="al-stat-icon" style="background:rgba(14,79,114,.1);color:var(--al-navy)">
            <i class="bi bi-calendar-day"></i>
        </div>
        <div class="al-stat-info">
            <div class="al-stat-val" style="color:var(--al-navy)"><?= number_format($todayCount) ?></div>
            <div class="al-stat-lbl">Today</div>
        </div>
    </div>

    <!-- Card 3: This Week — CLICKABLE → filter this week's rows -->
    <div class="al-stat clickable" id="card-week"
         style="--al-stat-clr:var(--al-orange)"
         onclick="filterLogs('week', this)">
        <div class="al-stat-icon" style="background:rgba(249,115,22,.1);color:var(--al-orange)">
            <i class="bi bi-calendar-week"></i>
        </div>
        <div class="al-stat-info">
            <div class="al-stat-val" style="color:var(--al-orange)"><?= number_format($weekCount) ?></div>
            <div class="al-stat-lbl">This Week</div>
        </div>
    </div>

    <!-- Card 4: Page — NOT CLICKABLE — shows currentPage / totalPages, updates on pagination click -->
    <div class="al-stat info-only" id="card-page"
         style="--al-stat-clr:var(--al-purple)">
        <div class="al-stat-icon" style="background:rgba(139,92,246,.1);color:var(--al-purple)">
            <i class="bi bi-file-earmark-text"></i>
        </div>
        <div class="al-stat-info">
            <div class="al-stat-fraction" style="color:var(--al-purple)">
                <span class="frac-cur" id="pageCardCurrent"><?= $currentPage ?></span>
                <span class="frac-sep">/</span>
                <span class="frac-tot" id="pageCardTotal"><?= $totalPages ?></span>
            </div>
            <div class="al-stat-lbl">Page</div>
        </div>
    </div>

</div>

<!-- ===== LOGS TABLE ===== -->
<div class="al-card">
    <div class="al-card-header">
        <div class="al-card-title">
            <i class="bi bi-journal-text" style="color:var(--al-blue)"></i>
            Activity History
            <?php if ($sess['role'] !== 'administrator'): ?>
            <span style="font-size:12px;font-weight:500;color:#8a94a6">(Your activity only)</span>
            <?php endif; ?>
            <span class="al-filter-badge" id="activeFilterBadge"></span>
        </div>
        <span class="al-page-info" id="tablePageInfo">
            Page <?= $currentPage ?> of <?= $totalPages ?>
        </span>
    </div>

    <div class="al-result-info" id="filterResultInfo"></div>

    <div class="al-table-wrap">
        <table class="al-table">
            <thead>
                <tr>
                    <th>Action</th>
                    <?php if ($sess['role'] === 'administrator'): ?>
                    <th>User</th>
                    <?php endif; ?>
                    <th>Details</th>
                    <th>IP Address</th>
                    <th>Date &amp; Time</th>
                </tr>
            </thead>
            <tbody id="alLogsBody">
                <?php if (empty($logs)): ?>
                <tr class="al-empty-row">
                    <td colspan="<?= $sess['role'] === 'administrator' ? 5 : 4 ?>">
                        <i class="bi bi-journal-x"></i>
                        <p>No activity logs found</p>
                        <span style="font-size:12px;color:#aab4c4">No records to display</span>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($logs as $log):
                    $color    = $actionColors[$log['action']] ?? '#6c757d';
                    $bgAlpha  = $color . '22';
                    $ts       = strtotime($log['created_at']);
                    $todayStr = date('Y-m-d');
                    $isToday  = (date('Y-m-d', $ts) === $todayStr) ? 'true' : 'false';
                    $isWeek   = ($ts >= strtotime('-7 days')) ? 'true' : 'false';
                    
                    // User info setup
                    $uName    = $log['name'] ?? 'System';
                    $uRole    = $log['role'] ?? 'user';
                    $isAdmin  = ($uRole === 'administrator' || $uRole === 'admin');
                    $initial  = strtoupper(substr($uName, 0, 1));
                    $avatarBg = $isAdmin 
                        ? 'linear-gradient(135deg,#FBA504,#e8940a)' 
                        : 'linear-gradient(135deg,#25ABE1,#0e4f72)';
                    
                    // Admin Brand Ring styling
                    $ringCss = $isAdmin 
                        ? 'border: 2px solid #FBA504; padding: 2px; box-shadow: 0 2px 8px rgba(251,165,4,0.3);' 
                        : 'border: 1px solid #e4eaf0;';
                ?>
                <tr data-today="<?= $isToday ?>" data-week="<?= $isWeek ?>">
                    <td>
                        <span class="al-action-badge"
                              style="background:<?= $bgAlpha ?>;color:<?= $color ?>;border:1px solid <?= $color ?>33">
                            <?= htmlspecialchars($log['action']) ?>
                        </span>
                    </td>
                    <?php if ($sess['role'] === 'administrator'): ?>
                    <td>
                        <div class="al-ucell">
                            <?php if (!empty($log['profile_image'])): ?>
                                <!-- Original Uploaded Profile Image -->
                                <img src="<?= htmlspecialchars($log['profile_image']) ?>" 
                                     alt="Profile Image" 
                                     style="width:36px;height:36px;border-radius:50%;object-fit:cover;flex-shrink:0; <?= $ringCss ?>">
                            <?php else: ?>
                                <!-- Initial Fallback -->
                                <div style="width:36px;height:36px;border-radius:50%;background:<?= $avatarBg ?>;
                                            display:flex;align-items:center;justify-content:center;
                                            font-size:14px;font-weight:800;color:#fff;flex-shrink:0;
                                            <?= $isAdmin ? 'box-shadow: 0 2px 8px rgba(251,165,4,0.3);' : '' ?>">
                                    <?= htmlspecialchars($initial) ?>
                                </div>
                            <?php endif; ?>
                            
                            <div style="min-width:0;">
                                <div class="al-uname" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($uName) ?></div>
                                <?php if (!empty($log['email'])): ?>
                                <div class="al-uemail" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($log['email']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                    <?php endif; ?>
                    <td>
                        <div class="al-details" title="<?= htmlspecialchars($log['details'] ?? '') ?>">
                            <?= htmlspecialchars($log['details'] ?? '—') ?>
                        </div>
                    </td>
                    <td>
                        <?php if (!empty($log['ip_address'])): ?>
                        <div class="al-ipc">
                            <i class="bi bi-globe" style="font-size:10px"></i>
                            <?= htmlspecialchars($log['ip_address']) ?>
                        </div>
                        <?php else: ?>
                        <span style="font-size:11px;color:#aab4c4">—</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="al-date-main"><?= date('M j, Y', $ts) ?></div>
                        <div class="al-date-time"><?= date('H:i:s', $ts) ?></div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- No results message after filtering -->
    <div id="alNoResults">
        <i class="bi bi-funnel"></i>
        <p>No matching logs on this page</p>
        <span style="font-size:12px;color:#aab4c4">Try another page or click "Total Logs" to reset</span>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div class="al-pagination">
        <a href="?path=activity-logs&page=<?= $currentPage - 1 ?>"
           class="al-pg-btn <?= $currentPage <= 1 ? 'disabled' : '' ?>"
           onclick="updatePageCard(<?= max(1,$currentPage-1) ?>,<?= $totalPages ?>)">
            <i class="bi bi-chevron-left"></i>
        </a>

        <?php
        $pgStart = max(1, $currentPage - 2);
        $pgEnd   = min($totalPages, $currentPage + 2);
        if ($pgStart > 1): ?>
        <a href="?path=activity-logs&page=1" class="al-pg-btn"
           onclick="updatePageCard(1,<?= $totalPages ?>)">1</a>
        <?php if ($pgStart > 2): ?>
        <span style="color:#aab4c4;font-size:13px;padding:0 4px">…</span>
        <?php endif; ?>
        <?php endif; ?>

        <?php for ($p = $pgStart; $p <= $pgEnd; $p++): ?>
        <a href="?path=activity-logs&page=<?= $p ?>"
           class="al-pg-btn <?= $p === $currentPage ? 'active' : '' ?>"
           onclick="updatePageCard(<?= $p ?>,<?= $totalPages ?>)">
            <?= $p ?>
        </a>
        <?php endfor; ?>

        <?php if ($pgEnd < $totalPages): ?>
        <?php if ($pgEnd < $totalPages - 1): ?>
        <span style="color:#aab4c4;font-size:13px;padding:0 4px">…</span>
        <?php endif; ?>
        <a href="?path=activity-logs&page=<?= $totalPages ?>" class="al-pg-btn"
           onclick="updatePageCard(<?= $totalPages ?>,<?= $totalPages ?>)">
            <?= $totalPages ?>
        </a>
        <?php endif; ?>

        <a href="?path=activity-logs&page=<?= $currentPage + 1 ?>"
           class="al-pg-btn <?= $currentPage >= $totalPages ? 'disabled' : '' ?>"
           onclick="updatePageCard(<?= min($totalPages,$currentPage+1) ?>,<?= $totalPages ?>)">
            <i class="bi bi-chevron-right"></i>
        </a>
    </div>
    <?php endif; ?>
</div>

<script>
// ===== PAGE CARD — updates dynamically when pagination is clicked =====
function updatePageCard(page, total) {
    var cur = document.getElementById('pageCardCurrent');
    var tot = document.getElementById('pageCardTotal');
    var inf = document.getElementById('tablePageInfo');
    if (cur) cur.textContent = page;
    if (tot) tot.textContent = total;
    if (inf) inf.textContent = 'Page ' + page + ' of ' + total;
}

// ===== STAT CARD FILTER — filters table rows on current page =====
function filterLogs(type, cardEl) {
    // Update active state on clickable cards only
    ['card-all','card-today','card-week'].forEach(function(id) {
        var c = document.getElementById(id);
        if (c) c.classList.remove('active-filter');
    });
    if (cardEl) cardEl.classList.add('active-filter');

    // Update filter badge in table header
    var badge  = document.getElementById('activeFilterBadge');
    var labels = { all: null, today: 'Today', week: 'This Week' };
    if (labels[type]) {
        badge.textContent    = labels[type];
        badge.style.display  = 'inline-flex';
    } else {
        badge.style.display  = 'none';
    }

    // Show/hide rows based on data attributes
    var rows    = document.querySelectorAll('#alLogsBody tr:not(.al-empty-row)');
    var visible = 0;
    rows.forEach(function(row) {
        var show = true;
        if (type === 'today') {
            show = (row.getAttribute('data-today') === 'true');
        } else if (type === 'week') {
            show = (row.getAttribute('data-week') === 'true');
        }
        row.classList.toggle('al-hidden', !show);
        if (show) visible++;
    });

    // Result count bar
    var ri = document.getElementById('filterResultInfo');
    if (type !== 'all') {
        ri.textContent = 'Showing ' + visible + ' matching log' + (visible !== 1 ? 's' : '') + ' on this page';
        ri.classList.add('visible');
    } else {
        ri.classList.remove('visible');
    }

    // No-results message
    var nr = document.getElementById('alNoResults');
    if (nr) nr.style.display = (visible === 0 && type !== 'all') ? 'block' : 'none';
}

// ===== CUSTOM CONFIRM DIALOG — Clear Logs =====
function alConfirmClose() {
    document.getElementById('alConfirmOverlay').classList.remove('show');
}

var btnClear = document.getElementById('btnClearLogs');
if (btnClear) {
    btnClear.addEventListener('click', function() {
        document.getElementById('alConfirmOverlay').classList.add('show');
    });
}

document.getElementById('alConfirmYes').addEventListener('click', function() {
    alConfirmClose();
    document.getElementById('fClearLogs').submit();
});

document.getElementById('alConfirmOverlay').addEventListener('click', function(e) {
    if (e.target === this) alConfirmClose();
});
</script>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>