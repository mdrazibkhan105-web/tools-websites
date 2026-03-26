<?php
$sess        = requireAdmin();
$pageTitle   = 'IP Manager';
$currentPath = 'ip-manager';
$db          = getDB();

// ===== Handle POST Actions =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Block a new IP
    if ($action === 'block_ip') {
        $ip     = trim($_POST['ip_address'] ?? '');
        $reason = trim($_POST['reason']     ?? '');
        if (!filter_var($ip, FILTER_VALIDATE_IP)) {
            $blockErr = 'Invalid IP address format.';
        } else {
            $uid  = (int)$sess['user_id'];
            $stmt = $db->prepare("INSERT INTO ip_blocks (ip_address, reason, blocked_by)
                                  VALUES (?, ?, ?)
                                  ON DUPLICATE KEY UPDATE reason=VALUES(reason), blocked_by=VALUES(blocked_by)");
            $stmt->bind_param("ssi", $ip, $reason, $uid);
            $stmt->execute();
            logActivity($uid, 'ip_blocked', "Blocked IP: $ip | Reason: $reason");
            header('Location: /admin/ip-manager?blocked=1');
            exit;
        }
    }

    // Unblock an IP
    if ($action === 'unblock_ip') {
        $id  = (int)$_POST['id'];
        $row = $db->query("SELECT ip_address FROM ip_blocks WHERE id=$id")->fetch_assoc();
        $ip  = $row['ip_address'] ?? '';
        $db->query("DELETE FROM ip_blocks WHERE id=$id");
        logActivity($sess['user_id'], 'ip_unblocked', "Unblocked IP: $ip");
        header('Location: /admin/ip-manager?unblocked=1');
        exit;
    }

    // Block IP directly from active sessions table
    if ($action === 'block_session_ip') {
        $ip     = trim($_POST['ip_address'] ?? '');
        $reason = trim($_POST['reason']     ?? 'Blocked from active sessions');
        if (filter_var($ip, FILTER_VALIDATE_IP)) {
            $uid  = (int)$sess['user_id'];
            $stmt = $db->prepare("INSERT INTO ip_blocks (ip_address, reason, blocked_by)
                                  VALUES (?, ?, ?)
                                  ON DUPLICATE KEY UPDATE reason=VALUES(reason), blocked_by=VALUES(blocked_by)");
            $stmt->bind_param("ssi", $ip, $reason, $uid);
            $stmt->execute();
            logActivity($uid, 'ip_blocked', "Blocked session IP: $ip");
            header('Location: /admin/ip-manager?blocked=1');
            exit;
        }
    }

    // Delete login attempt records for a specific IP
    if ($action === 'delete_attempt') {
        $ip = trim($_POST['ip_address'] ?? '');
        if ($ip) {
            $stmt = $db->prepare("DELETE FROM login_attempts WHERE ip_address = ?");
            $stmt->bind_param("s", $ip);
            $stmt->execute();
            logActivity($sess['user_id'], 'attempt_deleted', "Deleted login attempts for IP: $ip");
        }
        header('Location: /admin/ip-manager?attempt_deleted=1');
        exit;
    }
}

// ===== Fetch Data =====

// Blocked IPs with blocker info
$blockedIPs = $db->query("
    SELECT ib.*, u.name AS blocked_by_name, u.profile_image AS blocked_by_image, u.role AS blocked_by_role
    FROM ip_blocks ib
    LEFT JOIN users u ON ib.blocked_by = u.id
    ORDER BY ib.created_at DESC
")->fetch_all(MYSQLI_ASSOC);

// Active user sessions with profile images (LIMIT removed to show all)
$activeIPs = $db->query("
    SELECT
        s.ip_address,
        u.id         AS user_id,
        u.name,
        u.email,
        u.role,
        u.profile_image,
        MAX(s.created_at) AS last_seen,
        MAX(s.expires_at) AS expires_at,
        u.is_active  AS user_active
    FROM user_sessions s
    JOIN users u ON s.user_id = u.id
    WHERE s.expires_at > NOW()
    GROUP BY s.ip_address, u.id
    ORDER BY last_seen DESC
")->fetch_all(MYSQLI_ASSOC);

// Set of blocked IPs for quick lookup
$blockedIPSet = array_column($blockedIPs, 'ip_address');

// Login attempts summary (last 24h)
$loginAttempts = $db->query("
    SELECT ip_address, COUNT(*) AS attempts, MAX(attempted_at) AS last_attempt
    FROM login_attempts
    WHERE attempted_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)
    GROUP BY ip_address
    ORDER BY attempts DESC
    LIMIT 15
")->fetch_all(MYSQLI_ASSOC);

// Stats
$totalBlocked  = count($blockedIPs);
$totalActive   = count($activeIPs);
$totalAttempts = array_sum(array_column($loginAttempts, 'attempts'));
$blockedToday  = count(array_filter($blockedIPs, function($b){
    return date('Y-m-d', strtotime($b['created_at'])) === date('Y-m-d');
}));

// Helper: build avatar HTML
function renderAvatar($name, $image, $role, $size = 36) {
    $initial = strtoupper(substr($name ?? 'U', 0, 1));
    $color   = ($role === 'administrator') ? 'linear-gradient(135deg,#FBA504,#e8940a)' : 'linear-gradient(135deg,#25ABE1,#0e4f72)';
    if (!empty($image)) {
        return '<img src="'.htmlspecialchars($image).'" alt="'.htmlspecialchars($name).'"
                     style="width:'.$size.'px;height:'.$size.'px;border-radius:50%;object-fit:cover;
                            border:2px solid rgba(0,0,0,0.08);flex-shrink:0;">';
    }
    return '<div style="width:'.$size.'px;height:'.$size.'px;border-radius:50%;
                        background:'.$color.';display:flex;align-items:center;
                        justify-content:center;font-size:'.round($size*0.38).'px;
                        font-weight:800;color:#fff;flex-shrink:0;
                        border:2px solid rgba(0,0,0,0.08);">'.htmlspecialchars($initial).'</div>';
}

include __DIR__ . '/../includes/admin_header.php';
?>

<style>
:root {
    --ip-yellow:  #FBA504;
    --ip-yd:      #e8940a;
    --ip-blue:    #25ABE1;
    --ip-navy:    #0e4f72;
    --ip-green:   #22c55e;
    --ip-red:     #ef4444;
    --ip-orange:  #f97316;
    --ip-purple:  #8b5cf6;
    --ip-shadow:  0 4px 24px rgba(14,79,114,0.08);
}
.ip-page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;flex-wrap:wrap;gap:14px}
.ip-page-header h1{font-size:24px;font-weight:900;color:var(--ip-navy);display:flex;align-items:center;gap:10px}
.ip-breadcrumb{display:flex;align-items:center;gap:6px;font-size:12px;color:#6c757d;margin-top:4px}
.ip-breadcrumb a{color:var(--ip-blue);text-decoration:none}
.ip-stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:24px}
.ip-stat{background:#fff;border-radius:12px;padding:13px 14px;border:1.5px solid #e4eaf0;box-shadow:0 2px 10px rgba(14,79,114,0.07);display:flex;align-items:center;gap:12px;position:relative;overflow:hidden;transition:all .22s;cursor:default}
.ip-stat::before{content:'';position:absolute;top:0;left:0;bottom:0;width:3px;background:var(--ip-stat-clr,#25ABE1);border-radius:12px 0 0 12px}
.ip-stat:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(14,79,114,0.12);border-color:var(--ip-stat-clr,#25ABE1)}
.ip-stat-icon{width:40px;height:40px;border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:17px;flex-shrink:0;transition:transform .22s}
.ip-stat:hover .ip-stat-icon{transform:scale(1.08)}
.ip-stat-info{flex:1;min-width:0}
.ip-stat-val{font-size:22px;font-weight:900;line-height:1}
.ip-stat-lbl{font-size:10px;color:#6c757d;margin-top:3px;font-weight:700;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ip-main-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px}
.ip-card{background:#fff;border-radius:18px;border:1px solid #e4eaf0;box-shadow:var(--ip-shadow);overflow:hidden}
.ip-card-header{padding:18px 22px;border-bottom:1px solid #f0f4f8;display:flex;align-items:center;justify-content:space-between;background:linear-gradient(135deg,#fafcff,#fff);flex-wrap:wrap;gap:10px}
.ip-card-title{font-size:15px;font-weight:800;color:var(--ip-navy);display:flex;align-items:center;gap:8px}
.ip-count-badge{padding:3px 10px;border-radius:50px;font-size:11px;font-weight:800;margin-left:4px}
.ip-search-box{display:flex;align-items:center;gap:7px;background:#f4f7fb;border:1.5px solid #e4eaf0;border-radius:9px;padding:6px 12px;min-width:180px;transition:border .2s}
.ip-search-box:focus-within{border-color:var(--ip-blue);background:#fff}
.ip-search-box i{color:#aab4c4;font-size:13px}
.ip-search-box input{border:none;background:transparent;outline:none;font-size:12px;color:#1a1a2e;width:100%}
.ip-table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch}
.ip-table{width:100%;border-collapse:collapse}
.ip-table thead th{background:#f4f7fb;padding:11px 16px;text-align:left;font-size:10px;font-weight:800;color:#8a94a6;text-transform:uppercase;letter-spacing:.7px;border-bottom:2px solid #e4eaf0;white-space:nowrap}
.ip-table tbody td{padding:13px 16px;border-bottom:1px solid #f4f7fb;font-size:13px;vertical-align:middle;white-space:nowrap}
.ip-table tbody tr{transition:background .15s}
.ip-table tbody tr:hover{background:#fafcff}
.ip-table tbody tr:last-child td{border-bottom:none}
.ip-chip{display:inline-flex;align-items:center;gap:6px;background:#1a1a2e;color:#e2e8f0;padding:5px 12px;border-radius:8px;font-size:12px;font-family:'Courier New',monospace;font-weight:700;letter-spacing:.3px;white-space:nowrap}
.ip-chip i{font-size:11px;opacity:.6}
.ip-chip.blocked{background:rgba(239,68,68,0.1);color:var(--ip-red);border:1px solid rgba(239,68,68,0.25)}
.ip-chip.active-session{background:rgba(34,197,94,0.08);color:#166534;border:1px solid rgba(34,197,94,0.2)}
.ip-user-cell{display:flex;align-items:center;gap:10px}
.ip-user-info .ip-user-name{font-size:13px;font-weight:700;color:#1a1a2e;line-height:1.2}
.ip-user-info .ip-user-email{font-size:11px;color:#8a94a6;margin-top:1px}
.ip-role-badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:50px;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap}
.ip-role-badge.admin{background:rgba(251,165,4,0.12);color:var(--ip-yellow);border:1px solid rgba(251,165,4,0.25)}
.ip-role-badge.user{background:rgba(37,171,225,0.10);color:var(--ip-blue);border:1px solid rgba(37,171,225,0.2)}
.ip-status-dot{display:inline-flex;align-items:center;gap:5px;font-size:12px;font-weight:600}
.ip-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0}
.ip-dot.online{background:var(--ip-green);box-shadow:0 0 0 2px rgba(34,197,94,0.2);animation:pulse-online 2s infinite}
.ip-dot.offline{background:#cbd5e1}
@keyframes pulse-online{0%,100%{box-shadow:0 0 0 2px rgba(34,197,94,0.2)}50%{box-shadow:0 0 0 5px rgba(34,197,94,0.1)}}
.ip-reason{display:inline-block;max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:12px;color:#6c757d;background:#f4f7fb;padding:3px 9px;border-radius:6px;border:1px solid #e4eaf0}
.btn-block-sm{display:inline-flex;align-items:center;gap:4px;padding:5px 11px;background:rgba(239,68,68,0.08);color:var(--ip-red);border:1.5px solid rgba(239,68,68,0.2);border-radius:7px;font-size:11px;font-weight:700;cursor:pointer;transition:all .2s;white-space:nowrap}
.btn-block-sm:hover{background:var(--ip-red);color:#fff;border-color:var(--ip-red)}
.btn-unblock-sm{display:inline-flex;align-items:center;gap:4px;padding:5px 11px;background:rgba(34,197,94,0.08);color:var(--ip-green);border:1.5px solid rgba(34,197,94,0.2);border-radius:7px;font-size:11px;font-weight:700;cursor:pointer;transition:all .2s;white-space:nowrap}
.btn-unblock-sm:hover{background:var(--ip-green);color:#fff;border-color:var(--ip-green)}
.btn-delete-sm{display:inline-flex;align-items:center;gap:4px;padding:5px 11px;background:rgba(239,68,68,0.08);color:var(--ip-red);border:1.5px solid rgba(239,68,68,0.2);border-radius:7px;font-size:11px;font-weight:700;cursor:pointer;transition:all .2s;white-space:nowrap}
.btn-delete-sm:hover{background:var(--ip-red);color:#fff;border-color:var(--ip-red)}
.ip-action-group{display:flex;align-items:center;gap:6px;flex-wrap:wrap}
.btn-block-ip{display:inline-flex;align-items:center;gap:8px;padding:10px 20px;background:var(--ip-red);color:#fff;border:none;border-radius:12px;font-size:13px;font-weight:700;cursor:pointer;transition:all .25s;box-shadow:0 4px 14px rgba(239,68,68,0.3)}
.btn-block-ip:hover{background:#dc2626;transform:translateY(-2px);box-shadow:0 8px 20px rgba(239,68,68,0.4)}
.attempt-critical td{background:rgba(239,68,68,0.04)}
.attempt-warning td{background:rgba(249,115,22,0.04)}
.attempts-bar-wrap{display:flex;align-items:center;gap:8px}
.attempts-bar-bg{flex:1;height:6px;background:#f0f4f8;border-radius:3px;overflow:hidden;min-width:60px}
.attempts-bar-fill{height:100%;border-radius:3px;transition:width .8s ease}
.attempts-count{font-size:13px;font-weight:800;min-width:30px;text-align:right}
.ip-empty{text-align:center;padding:50px 20px;color:#6c757d}
.ip-empty i{font-size:44px;display:block;margin-bottom:12px;opacity:.2}
.ip-empty p{font-size:14px;font-weight:600;color:#4a5568;margin-bottom:4px}
.ip-empty span{font-size:12px;color:#aab4c4}
.ip-full-card{margin-bottom:20px}
.ip-modal-overlay{position:fixed;inset:0;background:rgba(14,79,114,0.45);backdrop-filter:blur(4px);z-index:9999;display:none;align-items:center;justify-content:center;padding:20px}
.ip-modal-overlay.show{display:flex}
.ip-modal{background:#fff;border-radius:20px;width:100%;max-width:500px;box-shadow:0 30px 80px rgba(0,0,0,0.2);animation:ipModalIn .28s cubic-bezier(.34,1.56,.64,1);overflow:hidden}
@keyframes ipModalIn{from{opacity:0;transform:translateY(30px) scale(0.97)}to{opacity:1;transform:translateY(0) scale(1)}}
.ip-modal-header{padding:22px 26px 16px;border-bottom:1px solid #f0f4f8;display:flex;align-items:center;justify-content:space-between;background:linear-gradient(135deg,#fff5f5,#fff)}
.ip-modal-header h2{font-size:17px;font-weight:900;color:var(--ip-navy);display:flex;align-items:center;gap:9px}
.ip-modal-close{width:34px;height:34px;border-radius:9px;border:1.5px solid #e4eaf0;background:#f4f7fb;color:#6c757d;font-size:17px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .2s}
.ip-modal-close:hover{background:#fef2f2;border-color:var(--ip-red);color:var(--ip-red)}
.ip-modal-body{padding:22px 26px}
.ip-modal-footer{padding:16px 26px;border-top:1px solid #f0f4f8;background:#fafcff;display:flex;gap:10px;justify-content:flex-end}
.ip-form-label{display:block;font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.5px;color:var(--ip-navy);margin-bottom:7px}
.ip-form-control{width:100%;padding:11px 14px;border:1.5px solid #e4eaf0;border-radius:10px;font-size:13px;outline:none;background:#fafcff;color:#1a1a2e;transition:border .2s,box-shadow .2s;font-family:inherit}
.ip-form-control:focus{border-color:var(--ip-blue);background:#fff;box-shadow:0 0 0 3px rgba(37,171,225,0.1)}
.ip-form-control.mono{font-family:'Courier New',monospace;font-weight:700}
.ip-form-group{margin-bottom:16px}
.ip-confirm-overlay{position:fixed;inset:0;background:rgba(14,79,114,0.5);backdrop-filter:blur(4px);z-index:99999;display:none;align-items:center;justify-content:center;padding:20px}
.ip-confirm-overlay.show{display:flex}
.ip-confirm-box{background:#fff;border-radius:18px;width:100%;max-width:380px;box-shadow:0 24px 64px rgba(0,0,0,0.18);animation:ipConfIn .25s cubic-bezier(.34,1.56,.64,1);overflow:hidden}
@keyframes ipConfIn{from{opacity:0;transform:scale(0.9) translateY(20px)}to{opacity:1;transform:scale(1) translateY(0)}}
.ip-confirm-body{padding:28px 24px 20px;text-align:center}
.ip-confirm-icon{width:56px;height:56px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:24px;margin:0 auto 12px}
.ip-confirm-title{font-size:16px;font-weight:900;color:#1a1a2e;margin-bottom:6px}
.ip-confirm-msg{font-size:13px;color:#6c757d;line-height:1.6}
.ip-confirm-actions{padding:16px 20px;border-top:1px solid #f0f4f8;display:flex;gap:10px;background:#fafcff}
.ip-conf-yes{flex:1;padding:11px;border:none;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;color:#fff;transition:opacity .2s}
.ip-conf-yes:hover{opacity:.88}
.ip-conf-no{padding:11px 20px;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;background:#f4f7fb;color:#6c757d;border:1.5px solid #e4eaf0;transition:all .2s}
.ip-conf-no:hover{background:#e8edf4;color:#1a1a2e}
@media(max-width:1200px){.ip-stats-grid{grid-template-columns:repeat(4,1fr);gap:8px}}
@media(max-width:991px){.ip-main-grid{grid-template-columns:1fr}.ip-stats-grid{grid-template-columns:repeat(2,1fr);gap:8px}}
@media(max-width:767px){
    .ip-stats-grid{grid-template-columns:repeat(2,1fr);gap:7px}
    .ip-page-header{flex-direction:row;align-items:center;justify-content:space-between;flex-wrap:nowrap}
    .ip-page-header h1{font-size:18px}
    .btn-block-ip{width:auto;padding:8px 12px;font-size:12px;justify-content:center;white-space:nowrap}
    .ip-card-header{flex-direction:column;align-items:flex-start}
    .ip-search-box{min-width:100%;width:100%}
    /* Removing column hiding so all data can be horizontally scrolled */
    .ip-table thead th:nth-child(4),.ip-table tbody td:nth-child(4){display:table-cell}
    .ip-action-group{flex-direction:row;align-items:center;gap:6px}
}
@media(max-width:480px){
    .ip-stats-grid{grid-template-columns:repeat(2,1fr);gap:6px}
    .ip-stat-val{font-size:18px}
    .ip-stat-icon{width:34px;height:34px;font-size:14px}
    .ip-page-header h1{font-size:16px}
    .btn-block-ip{padding:6px 10px;font-size:11px;}
    /* Removing column hiding so all data can be horizontally scrolled */
    .ip-table thead th:nth-child(3),.ip-table tbody td:nth-child(3){display:table-cell}
}
</style>

<?php
$flashMsg  = '';
$flashType = 'success';
if (isset($_GET['blocked']))             { $flashMsg = 'IP address has been blocked successfully.'; }
elseif (isset($_GET['unblocked']))       { $flashMsg = 'IP address has been unblocked successfully.'; }
elseif (isset($_GET['attempt_deleted'])){ $flashMsg = 'Login attempt records deleted successfully.'; }
elseif (!empty($blockErr))              { $flashMsg = htmlspecialchars($blockErr); $flashType = 'error'; }
?>
<?php if ($flashMsg): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    showToast(<?= json_encode($flashMsg) ?>, <?= json_encode($flashType) ?>);
    history.replaceState(null, '', '/admin/ip-manager');
});
</script>
<?php endif; ?>

<div class="ip-confirm-overlay" id="ipConfirmOverlay">
    <div class="ip-confirm-box">
        <div class="ip-confirm-body">
            <div class="ip-confirm-icon" id="ipConfirmIcon"></div>
            <div class="ip-confirm-title" id="ipConfirmTitle">Are you sure?</div>
            <div class="ip-confirm-msg"   id="ipConfirmMsg">This action cannot be undone.</div>
        </div>
        <div class="ip-confirm-actions">
            <button class="ip-conf-yes" id="ipConfirmYes">Confirm</button>
            <button class="ip-conf-no"  onclick="ipConfirmClose()">Cancel</button>
        </div>
    </div>
</div>

<div class="ip-page-header">
    <div>
        <h1><i class="bi bi-shield-lock-fill" style="color:var(--ip-red);"></i> IP Manager</h1>
        <div class="ip-breadcrumb">
            <a href="/admin/dashboard">Dashboard</a>
            <i class="bi bi-chevron-right" style="font-size:10px;"></i>
            IP Manager
        </div>
    </div>
    <button class="btn-block-ip" onclick="openBlockModal()">
        <i class="bi bi-shield-slash-fill"></i> Block IP Address
    </button>
</div>

<div class="ip-stats-grid">
    <div class="ip-stat" style="--ip-stat-clr:var(--ip-red);">
        <div class="ip-stat-icon" style="background:rgba(239,68,68,0.1);color:var(--ip-red);">
            <i class="bi bi-slash-circle-fill"></i>
        </div>
        <div class="ip-stat-info">
            <div class="ip-stat-val" style="color:var(--ip-red);"><?= $totalBlocked ?></div>
            <div class="ip-stat-lbl">Total Blocked IPs</div>
        </div>
    </div>
    <div class="ip-stat" style="--ip-stat-clr:var(--ip-green);">
        <div class="ip-stat-icon" style="background:rgba(34,197,94,0.1);color:var(--ip-green);">
            <i class="bi bi-wifi"></i>
        </div>
        <div class="ip-stat-info">
            <div class="ip-stat-val" style="color:var(--ip-green);"><?= $totalActive ?></div>
            <div class="ip-stat-lbl">Active Sessions</div>
        </div>
    </div>
    <div class="ip-stat" style="--ip-stat-clr:var(--ip-orange);">
        <div class="ip-stat-icon" style="background:rgba(249,115,22,0.1);color:var(--ip-orange);">
            <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <div class="ip-stat-info">
            <div class="ip-stat-val" style="color:var(--ip-orange);"><?= $totalAttempts ?></div>
            <div class="ip-stat-lbl">Login Attempts (24h)</div>
        </div>
    </div>
    <div class="ip-stat" style="--ip-stat-clr:var(--ip-yellow);">
        <div class="ip-stat-icon" style="background:rgba(251,165,4,0.12);color:var(--ip-yellow);">
            <i class="bi bi-calendar-day-fill"></i>
        </div>
        <div class="ip-stat-info">
            <div class="ip-stat-val" style="color:var(--ip-yellow);"><?= $blockedToday ?></div>
            <div class="ip-stat-lbl">Blocked Today</div>
        </div>
    </div>
</div>

<div class="ip-main-grid">

    <div class="ip-card">
        <div class="ip-card-header">
            <div class="ip-card-title">
                <i class="bi bi-wifi" style="color:var(--ip-green);"></i>
                Active Sessions
                <span class="ip-count-badge" style="background:rgba(34,197,94,0.1);color:var(--ip-green);"><?= $totalActive ?></span>
            </div>
            <div class="ip-search-box">
                <i class="bi bi-search"></i>
                <input type="text" placeholder="Search..." oninput="filterTable('activeTable', this.value)">
            </div>
        </div>
        <div class="ip-table-wrap">
            <table class="ip-table" id="activeTable">
                <thead>
                    <tr>
                        <th>User</th><th>IP Address</th><th>Role</th><th>Last Seen</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($activeIPs)): ?>
                    <tr><td colspan="5"><div class="ip-empty"><i class="bi bi-wifi-off"></i><p>No active sessions</p><span>No users are currently online</span></div></td></tr>
                    <?php else: ?>
                    <?php foreach ($activeIPs as $s):
                        $isBlocked     = in_array($s['ip_address'], $blockedIPSet);
                        $isCurrentUser = ($s['user_id'] == $sess['user_id']);
                    ?>
                    <tr data-search="<?= htmlspecialchars(strtolower($s['name'].' '.$s['email'].' '.$s['ip_address'])) ?>">
                        <td>
                            <div class="ip-user-cell">
                                <?= renderAvatar($s['name'], $s['profile_image'], $s['role'], 36) ?>
                                <div class="ip-user-info">
                                    <div class="ip-user-name">
                                        <?= htmlspecialchars($s['name']) ?>
                                        <?php if ($isCurrentUser): ?>
                                        <span style="font-size:10px;background:#e8f6fd;color:var(--ip-blue);padding:1px 6px;border-radius:4px;margin-left:4px;font-weight:700;">You</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="ip-user-email"><?= htmlspecialchars($s['email']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="ip-chip <?= $isBlocked ? 'blocked' : 'active-session' ?>">
                                <i class="bi bi-<?= $isBlocked ? 'slash-circle' : 'circle-fill' ?>"></i>
                                <?= htmlspecialchars($s['ip_address']) ?>
                            </div>
                        </td>
                        <td>
                            <span class="ip-role-badge <?= $s['role']==='administrator' ? 'admin' : 'user' ?>">
                                <i class="bi bi-<?= $s['role']==='administrator' ? 'shield-fill' : 'person-fill' ?>"></i>
                                <?= $s['role'] === 'administrator' ? 'Admin' : 'User' ?>
                            </span>
                        </td>
                        <td>
                            <div class="ip-status-dot">
                                <div class="ip-dot online"></div>
                                <span style="font-size:11px;color:#6c757d;"><?= date('M j, H:i', strtotime($s['last_seen'])) ?></span>
                            </div>
                        </td>
                        <td>
                            <?php if (!$isBlocked && !$isCurrentUser): ?>
                            <form method="POST" id="fBlockSess_<?= md5($s['ip_address'].(string)$s['user_id']) ?>">
                                <input type="hidden" name="action" value="block_session_ip">
                                <input type="hidden" name="ip_address" value="<?= htmlspecialchars($s['ip_address']) ?>">
                                <input type="hidden" name="reason" value="Blocked from active sessions">
                                <button type="button" class="btn-block-sm ip-js-confirm"
                                    data-form="fBlockSess_<?= md5($s['ip_address'].(string)$s['user_id']) ?>"
                                    data-title="Block IP Address"
                                    data-msg="Block IP <?= htmlspecialchars($s['ip_address']) ?>? This will prevent the user from logging in."
                                    data-icon="bi-ban" data-bg="#fef3c7" data-color="#d97706" data-label="Block IP">
                                    <i class="bi bi-ban"></i> Block
                                </button>
                            </form>
                            <?php elseif ($isBlocked): ?>
                            <span style="font-size:11px;color:var(--ip-red);font-weight:700;"><i class="bi bi-slash-circle"></i> Blocked</span>
                            <?php else: ?>
                            <span style="font-size:11px;color:#6c757d;">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="ip-card">
        <div class="ip-card-header">
            <div class="ip-card-title">
                <i class="bi bi-slash-circle-fill" style="color:var(--ip-red);"></i>
                Blocked IPs
                <span class="ip-count-badge" style="background:rgba(239,68,68,0.1);color:var(--ip-red);"><?= $totalBlocked ?></span>
            </div>
            <div class="ip-search-box">
                <i class="bi bi-search"></i>
                <input type="text" placeholder="Search..." oninput="filterTable('blockedTable', this.value)">
            </div>
        </div>
        <div class="ip-table-wrap">
            <table class="ip-table" id="blockedTable">
                <thead>
                    <tr><th>IP Address</th><th>Reason</th><th>Blocked By</th><th>Date</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($blockedIPs)): ?>
                    <tr><td colspan="5"><div class="ip-empty"><i class="bi bi-shield-check"></i><p>No blocked IPs</p><span>All IP addresses are currently allowed</span></div></td></tr>
                    <?php else: ?>
                    <?php foreach ($blockedIPs as $b): ?>
                    <tr data-search="<?= htmlspecialchars(strtolower($b['ip_address'].' '.($b['reason']??'').' '.($b['blocked_by_name']??''))) ?>">
                        <td><div class="ip-chip blocked"><i class="bi bi-slash-circle"></i><?= htmlspecialchars($b['ip_address']) ?></div></td>
                        <td><span class="ip-reason" title="<?= htmlspecialchars($b['reason']??'') ?>"><?= htmlspecialchars($b['reason']??'—') ?></span></td>
                        <td>
                            <div class="ip-user-cell">
                                <?= renderAvatar($b['blocked_by_name']??'System',$b['blocked_by_image']??'',$b['blocked_by_role']??'administrator',30) ?>
                                <span style="font-size:12px;font-weight:600;color:#4a5568;"><?= htmlspecialchars($b['blocked_by_name']??'System') ?></span>
                            </div>
                        </td>
                        <td>
                            <div style="font-size:11px;color:#6c757d;white-space:nowrap;">
                                <i class="bi bi-calendar3" style="margin-right:3px;"></i><?= date('M j, Y',strtotime($b['created_at'])) ?>
                                <div style="font-size:10px;color:#aab4c4;margin-top:1px;"><?= date('H:i',strtotime($b['created_at'])) ?></div>
                            </div>
                        </td>
                        <td>
                            <form method="POST" id="fUnblkIp_<?= $b['id'] ?>">
                                <input type="hidden" name="action" value="unblock_ip">
                                <input type="hidden" name="id" value="<?= $b['id'] ?>">
                                <button type="button" class="btn-unblock-sm ip-js-confirm"
                                    data-form="fUnblkIp_<?= $b['id'] ?>"
                                    data-title="Unblock IP Address"
                                    data-msg="Unblock IP <?= htmlspecialchars($b['ip_address']) ?>? This will restore access."
                                    data-icon="bi-shield-check" data-bg="#f0fdf4" data-color="#16a34a" data-label="Unblock">
                                    <i class="bi bi-shield-check"></i> Unblock
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<div class="ip-card ip-full-card">
    <div class="ip-card-header">
        <div class="ip-card-title">
            <i class="bi bi-exclamation-triangle-fill" style="color:var(--ip-orange);"></i>
            Failed Login Attempts
            <span class="ip-count-badge" style="background:rgba(249,115,22,0.1);color:var(--ip-orange);">Last 24h</span>
        </div>
        <div class="ip-search-box">
            <i class="bi bi-search"></i>
            <input type="text" placeholder="Search IP..." oninput="filterTable('attemptsTable', this.value)">
        </div>
    </div>
    <div class="ip-table-wrap">
        <table class="ip-table" id="attemptsTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>IP Address</th>
                    <th>Attempts (24h)</th>
                    <th>Last Attempt</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($loginAttempts)): ?>
                <tr>
                    <td colspan="6">
                        <div class="ip-empty">
                            <i class="bi bi-check-circle"></i>
                            <p>No failed login attempts</p>
                            <span>No suspicious activity in the last 24 hours</span>
                        </div>
                    </td>
                </tr>
                <?php else: ?>
                <?php
                $maxAttempts = max(array_column($loginAttempts, 'attempts'));
                $maxAttempts = $maxAttempts > 0 ? $maxAttempts : 1;
                foreach ($loginAttempts as $idx => $a):
                    $isCritical   = $a['attempts'] >= 5;
                    $isWarning    = $a['attempts'] >= 3 && $a['attempts'] < 5;
                    $isAlrBlocked = in_array($a['ip_address'], $blockedIPSet);
                    $pct          = round($a['attempts'] / $maxAttempts * 100);
                    $barColor     = $isCritical ? 'var(--ip-red)' : ($isWarning ? 'var(--ip-orange)' : 'var(--ip-yellow)');
                    $rowClass     = $isCritical ? 'attempt-critical' : ($isWarning ? 'attempt-warning' : '');
                    $safeIP       = htmlspecialchars($a['ip_address']);
                    $blockFormId  = 'fBlockAttempt_' . md5($a['ip_address']);
                    $deleteFormId = 'fDelAttempt_'   . md5($a['ip_address']);
                ?>
                <tr class="<?= $rowClass ?>" data-search="<?= htmlspecialchars(strtolower($a['ip_address'])) ?>">
                    <td>
                        <div style="width:24px;height:24px;border-radius:6px;background:#f4f7fb;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:800;color:#6c757d;">
                            <?= $idx + 1 ?>
                        </div>
                    </td>
                    <td>
                        <div class="ip-chip <?= $isAlrBlocked ? 'blocked' : '' ?>" style="<?= !$isAlrBlocked ? 'background:#1a1a2e;color:#e2e8f0;' : '' ?>">
                            <i class="bi bi-<?= $isAlrBlocked ? 'slash-circle' : 'globe' ?>"></i>
                            <?= $safeIP ?>
                        </div>
                    </td>
                    <td>
                        <div class="attempts-bar-wrap">
                            <div class="attempts-bar-bg">
                                <div class="attempts-bar-fill" style="width:<?= $pct ?>%;background:<?= $barColor ?>;"></div>
                            </div>
                            <span class="attempts-count" style="color:<?= $barColor ?>;"><?= $a['attempts'] ?></span>
                        </div>
                    </td>
                    <td>
                        <div style="font-size:12px;color:#6c757d;">
                            <i class="bi bi-clock" style="margin-right:3px;"></i>
                            <?= date('M j, H:i', strtotime($a['last_attempt'])) ?>
                        </div>
                    </td>
                    <td>
                        <?php if ($isAlrBlocked): ?>
                        <span class="ip-role-badge" style="background:rgba(239,68,68,0.1);color:var(--ip-red);border-color:rgba(239,68,68,0.2);">
                            <i class="bi bi-slash-circle"></i> Blocked
                        </span>
                        <?php elseif ($isCritical): ?>
                        <span class="ip-role-badge" style="background:rgba(239,68,68,0.08);color:var(--ip-red);border-color:rgba(239,68,68,0.2);">
                            <i class="bi bi-exclamation-triangle-fill"></i> High Risk
                        </span>
                        <?php elseif ($isWarning): ?>
                        <span class="ip-role-badge" style="background:rgba(249,115,22,0.08);color:var(--ip-orange);border-color:rgba(249,115,22,0.2);">
                            <i class="bi bi-exclamation-circle-fill"></i> Warning
                        </span>
                        <?php else: ?>
                        <span class="ip-role-badge" style="background:rgba(251,165,4,0.1);color:var(--ip-yellow);border-color:rgba(251,165,4,0.2);">
                            <i class="bi bi-eye"></i> Monitor
                        </span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <div class="ip-action-group">
                            <?php if (!$isAlrBlocked): ?>
                            <form method="POST" id="<?= $blockFormId ?>">
                                <input type="hidden" name="action"     value="block_ip">
                                <input type="hidden" name="ip_address" value="<?= $safeIP ?>">
                                <input type="hidden" name="reason"     value="Multiple failed login attempts (<?= $a['attempts'] ?>x in 24h)">
                                <button type="button" class="btn-block-sm ip-js-confirm"
                                    data-form="<?= $blockFormId ?>"
                                    data-title="Block IP Address"
                                    data-msg="Block IP <?= $safeIP ?> due to <?= $a['attempts'] ?> failed login attempts?"
                                    data-icon="bi-ban" data-bg="#fef3c7" data-color="#d97706" data-label="Block IP">
                                    <i class="bi bi-ban"></i> Block
                                </button>
                            </form>
                            <?php else: ?>
                            <span style="font-size:11px;color:#6c757d;white-space:nowrap;">Already blocked</span>
                            <?php endif; ?>

                            <form method="POST" id="<?= $deleteFormId ?>">
                                <input type="hidden" name="action"     value="delete_attempt">
                                <input type="hidden" name="ip_address" value="<?= $safeIP ?>">
                                <button type="button" class="btn-delete-sm ip-js-confirm"
                                    data-form="<?= $deleteFormId ?>"
                                    data-title="Delete Attempt Records"
                                    data-msg="Delete all login attempt records for IP <?= $safeIP ?>? This will remove this entry from the list."
                                    data-icon="bi-trash3-fill"
                                    data-bg="rgba(239,68,68,0.1)"
                                    data-color="#ef4444"
                                    data-label="Delete">
                                    <i class="bi bi-trash3-fill"></i> Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="ip-modal-overlay" id="blockIPModal" onclick="handleIPModalClick(event)">
    <div class="ip-modal">
        <div class="ip-modal-header">
            <h2><i class="bi bi-shield-slash-fill" style="color:var(--ip-red);"></i> Block IP Address</h2>
            <button class="ip-modal-close" onclick="closeBlockModal()"><i class="bi bi-x-lg"></i></button>
        </div>
        <form method="POST" id="blockIPForm">
            <input type="hidden" name="action" value="block_ip">
            <div class="ip-modal-body">
                <div class="ip-form-group">
                    <label class="ip-form-label" for="blockIPInput">IP Address <span style="color:var(--ip-red);">*</span></label>
                    <input type="text" id="blockIPInput" name="ip_address" class="ip-form-control mono"
                           placeholder="e.g.  192.168.1.100" required autocomplete="off"
                           pattern="^(\d{1,3}\.){3}\d{1,3}$">
                    <div style="font-size:11px;color:#8a94a6;margin-top:5px;">
                        <i class="bi bi-info-circle" style="margin-right:3px;"></i> Enter a valid IPv4 address
                    </div>
                </div>
                <div class="ip-form-group">
                    <label class="ip-form-label" for="blockReasonInput">Reason</label>
                    <input type="text" id="blockReasonInput" name="reason" class="ip-form-control"
                           placeholder="e.g. Suspicious activity, spam, etc." maxlength="255">
                </div>
                <div style="background:rgba(239,68,68,0.06);border:1px solid rgba(239,68,68,0.2);border-radius:10px;padding:12px 16px;display:flex;gap:10px;align-items:flex-start;">
                    <i class="bi bi-exclamation-triangle-fill" style="color:var(--ip-red);font-size:16px;flex-shrink:0;margin-top:1px;"></i>
                    <div style="font-size:12px;color:#7f1d1d;line-height:1.5;">
                        <strong>Warning:</strong> Blocking an IP will immediately prevent all access from that address, including admin users. Make sure you are not blocking your own IP.
                    </div>
                </div>
            </div>
            <div class="ip-modal-footer">
                <button type="button" onclick="closeBlockModal()"
                        style="padding:9px 18px;background:#f4f7fb;color:#6c757d;border:1.5px solid #e4eaf0;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;">
                    <i class="bi bi-x-lg"></i> Cancel
                </button>
                <button type="submit"
                        style="padding:9px 20px;background:var(--ip-red);color:#fff;border:none;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;box-shadow:0 4px 12px rgba(239,68,68,0.3);display:inline-flex;align-items:center;gap:7px;">
                    <i class="bi bi-shield-slash-fill"></i> Block IP
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// CUSTOM CONFIRM DIALOG — handles block, unblock, delete via event delegation
var _ipConfirmFormId = null;

function ipConfirmClose() {
    document.getElementById('ipConfirmOverlay').classList.remove('show');
    _ipConfirmFormId = null;
}

document.addEventListener('click', function(e) {
    var btn = e.target.closest('.ip-js-confirm');
    if (!btn) return;
    _ipConfirmFormId = btn.getAttribute('data-form');
    var title     = btn.getAttribute('data-title') || 'Are you sure?';
    var msg       = btn.getAttribute('data-msg')   || 'This action cannot be undone.';
    var iconClass = btn.getAttribute('data-icon')  || 'bi-question-circle';
    var iconBg    = btn.getAttribute('data-bg')    || '#f4f7fb';
    var iconColor = btn.getAttribute('data-color') || '#6c757d';
    var label     = btn.getAttribute('data-label') || 'Confirm';
    document.getElementById('ipConfirmTitle').textContent = title;
    document.getElementById('ipConfirmMsg').textContent   = msg;
    var ico = document.getElementById('ipConfirmIcon');
    ico.style.background = iconBg;
    ico.style.color      = iconColor;
    ico.innerHTML        = '<i class="bi ' + iconClass + '"></i>';
    var yBtn = document.getElementById('ipConfirmYes');
    yBtn.textContent      = label;
    yBtn.style.background = iconColor;
    document.getElementById('ipConfirmOverlay').classList.add('show');
});

// Save formId BEFORE calling close (close sets it to null)
document.getElementById('ipConfirmYes').addEventListener('click', function() {
    var formId = _ipConfirmFormId;
    ipConfirmClose();
    if (formId) {
        var f = document.getElementById(formId);
        if (f) f.submit();
    }
});

document.getElementById('ipConfirmOverlay').addEventListener('click', function(e) {
    if (e.target === this) ipConfirmClose();
});

// Modal controls
function openBlockModal() {
    document.getElementById('blockIPModal').classList.add('show');
    document.body.style.overflow = 'hidden';
    setTimeout(function(){ document.getElementById('blockIPInput').focus(); }, 280);
}
function closeBlockModal() {
    document.getElementById('blockIPModal').classList.remove('show');
    document.body.style.overflow = '';
}
function handleIPModalClick(e) {
    if (e.target === document.getElementById('blockIPModal')) { closeBlockModal(); }
}
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') { closeBlockModal(); }
});

// Table search/filter
function filterTable(tableId, query) {
    query = query.toLowerCase().trim();
    var rows = document.querySelectorAll('#' + tableId + ' tbody tr[data-search]');
    rows.forEach(function(row) {
        var text = row.getAttribute('data-search') || '';
        row.style.display = (!query || text.indexOf(query) !== -1) ? '' : 'none';
    });
}
</script>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>