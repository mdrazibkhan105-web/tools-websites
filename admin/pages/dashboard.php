<?php
$sess        = requireLogin();
$pageTitle   = 'Dashboard';
$currentPath = 'dashboard';
$db          = getDB();

$uid = (int)$sess['user_id'];
$isAdmin = ($sess['role'] === 'administrator');

// ===== ADMIN STATS (Original) =====
if ($isAdmin) {
    $totalUsers    = (int)$db->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
    $admins        = (int)$db->query("SELECT COUNT(*) as c FROM users WHERE role='administrator'")->fetch_assoc()['c'];
    $activeUsers   = (int)$db->query("SELECT COUNT(*) as c FROM users WHERE is_active=1")->fetch_assoc()['c'];
    $inactiveUsers = (int)$db->query("SELECT COUNT(*) as c FROM users WHERE is_active=0")->fetch_assoc()['c'];

    if ($db->query("SHOW COLUMNS FROM pages LIKE 'tool_type'")->num_rows == 0) {
        $db->query("ALTER TABLE pages ADD COLUMN tool_type VARCHAR(20) DEFAULT 'free' AFTER page_type");
    }

    $totalPages    = (int)$db->query("SELECT COUNT(*) as c FROM pages")->fetch_assoc()['c'];
    $activePages   = (int)$db->query("SELECT COUNT(*) as c FROM pages WHERE is_active=1")->fetch_assoc()['c'];
    $activeTools   = (int)$db->query("SELECT COUNT(*) as c FROM pages WHERE page_type='tools' AND is_active=1")->fetch_assoc()['c'];
    $freeTools     = (int)$db->query("SELECT COUNT(*) as c FROM pages WHERE page_type='tools' AND tool_type='free' AND is_active=1")->fetch_assoc()['c'];
    $premiumTools  = (int)$db->query("SELECT COUNT(*) as c FROM pages WHERE page_type='tools' AND tool_type='premium' AND is_active=1")->fetch_assoc()['c'];
    $totalFaqs     = (int)$db->query("SELECT COUNT(*) as c FROM faqs WHERE is_active=1")->fetch_assoc()['c'];

    $countPageType = (int)$db->query("SELECT COUNT(*) as c FROM pages WHERE page_type='page'")->fetch_assoc()['c'];
    $countToolType = (int)$db->query("SELECT COUNT(*) as c FROM pages WHERE page_type='tools'")->fetch_assoc()['c'];
    $blockedIPs    = (int)$db->query("SELECT COUNT(*) as c FROM ip_blocks")->fetch_assoc()['c'];

    $chatTotal  = (int)($db->query("SELECT COUNT(*) as c FROM chat_sessions")->fetch_assoc()['c'] ?? 0);
    $chatUnread = (int)($db->query("SELECT COUNT(*) as c FROM chat_sessions WHERE is_read=0")->fetch_assoc()['c'] ?? 0);
    $chatToday  = (int)($db->query("SELECT COUNT(*) as c FROM chat_sessions WHERE DATE(created_at)=CURDATE()")->fetch_assoc()['c'] ?? 0);
    $chatActive = (int)($db->query("SELECT COUNT(*) as c FROM chat_sessions WHERE last_message_at > DATE_SUB(NOW(), INTERVAL 30 MINUTE)")->fetch_assoc()['c'] ?? 0);

    $tktTableExists = $db->query("SHOW TABLES LIKE 'support_tickets'")->num_rows > 0;
    $tktTotal  = $tktTableExists ? (int)($db->query("SELECT COUNT(*) as c FROM support_tickets")->fetch_assoc()['c'] ?? 0) : 0;
    $tktOpen   = $tktTableExists ? (int)($db->query("SELECT COUNT(*) as c FROM support_tickets WHERE status='open'")->fetch_assoc()['c'] ?? 0) : 0;
    $tktUnread = $tktTableExists ? (int)($db->query("SELECT COUNT(*) as c FROM support_tickets WHERE is_read=0")->fetch_assoc()['c'] ?? 0) : 0;
    $tktToday  = $tktTableExists ? (int)($db->query("SELECT COUNT(*) as c FROM support_tickets WHERE DATE(created_at)=CURDATE()")->fetch_assoc()['c'] ?? 0) : 0;

    $memUsage = round(memory_get_usage(true) / 1024 / 1024, 1);
    $memPeak  = round(memory_get_peak_usage(true) / 1024 / 1024, 1);
    $phpVer   = PHP_VERSION;
    $dbSizeQ  = $db->query("SELECT ROUND(SUM(data_length+index_length)/1024/1024,2) as s FROM information_schema.TABLES WHERE table_schema='" . DB_NAME . "'");
    $dbSize   = $dbSizeQ ? ($dbSizeQ->fetch_assoc()['s'] ?? 0) : 0;

    $adminCount = $admins;
    $userCount  = $totalUsers - $adminCount;
    $donutTot  = $totalUsers > 0 ? $totalUsers : 1;
    $adminPct  = round($adminCount / $donutTot * 100);
    $userPct   = 100 - $adminPct;
    $circ      = round(2 * M_PI * 52, 4);
    $adminDash = round(($adminPct / 100) * $circ, 4);
    $userDash  = round(($userPct  / 100) * $circ, 4);
}

// ===== USER STATS (Specific for User Dashboard) =====
if (!$isAdmin) {
    if ($db->query("SHOW COLUMNS FROM pages LIKE 'tool_type'")->num_rows == 0) {
        $db->query("ALTER TABLE pages ADD COLUMN tool_type VARCHAR(20) DEFAULT 'free' AFTER page_type");
    }

    $totalToolsSys = (int)$db->query("SELECT COUNT(*) as c FROM pages WHERE page_type='tools' AND is_active=1")->fetch_assoc()['c'];
    $freeTools     = (int)$db->query("SELECT COUNT(*) as c FROM pages WHERE page_type='tools' AND tool_type='free' AND is_active=1")->fetch_assoc()['c'];
    $premiumTools  = (int)$db->query("SELECT COUNT(*) as c FROM pages WHERE page_type='tools' AND tool_type='premium' AND is_active=1")->fetch_assoc()['c'];
    $accessToolsCount = (int)$db->query("SELECT COUNT(*) as c FROM user_page_permissions upp JOIN pages p ON upp.page_id=p.id WHERE upp.user_id=$uid AND p.page_type='tools' AND p.is_active=1")->fetch_assoc()['c'];

    $chatTotalUser  = (int)($db->query("SELECT COUNT(*) as c FROM chat_sessions WHERE user_id=$uid")->fetch_assoc()['c'] ?? 0);
    $chatUnreadUser = (int)($db->query("SELECT COUNT(*) as c FROM chat_messages WHERE sender='admin' AND is_read=0 AND session_id IN (SELECT id FROM chat_sessions WHERE user_id=$uid)")->fetch_assoc()['c'] ?? 0);
    
    $tktTableExists = $db->query("SHOW TABLES LIKE 'support_tickets'")->num_rows > 0;
    $tktTotalUser   = $tktTableExists ? (int)($db->query("SELECT COUNT(*) as c FROM support_tickets WHERE user_id=$uid")->fetch_assoc()['c'] ?? 0) : 0;
    $tktOpenUser    = $tktTableExists ? (int)($db->query("SELECT COUNT(*) as c FROM support_tickets WHERE user_id=$uid AND status='open'")->fetch_assoc()['c'] ?? 0) : 0;
    $tktProgUser    = $tktTableExists ? (int)($db->query("SELECT COUNT(*) as c FROM support_tickets WHERE user_id=$uid AND status='in_progress'")->fetch_assoc()['c'] ?? 0) : 0;
    $tktResUser     = $tktTableExists ? (int)($db->query("SELECT COUNT(*) as c FROM support_tickets WHERE user_id=$uid AND status='resolved'")->fetch_assoc()['c'] ?? 0) : 0;
    
    $sumTools = $totalToolsSys + $accessToolsCount + $freeTools + $premiumTools;
    $donutSum = $sumTools > 0 ? $sumTools : 1;
    $circ = round(2 * M_PI * 52, 4);
    $dashT = round(($totalToolsSys / $donutSum) * $circ, 4);
    $dashA = round(($accessToolsCount / $donutSum) * $circ, 4);
    $dashF = round(($freeTools / $donutSum) * $circ, 4);
    $dashP = round(($premiumTools / $donutSum) * $circ, 4);
}

// ===== COMMON ACTIVITY LOGS & CHART =====
$activityData = [];
for ($i = 6; $i >= 0; $i--) {
    $date  = date('Y-m-d', strtotime("-$i days"));
    $label = date('D', strtotime("-$i days"));
    if ($isAdmin) {
        $cnt = (int)$db->query("SELECT COUNT(*) as c FROM activity_logs WHERE DATE(created_at)='$date'")->fetch_assoc()['c'];
    } else {
        $cnt = (int)$db->query("SELECT COUNT(*) as c FROM activity_logs WHERE DATE(created_at)='$date' AND user_id=$uid")->fetch_assoc()['c'];
    }
    $activityData[] = ['label' => $label, 'count' => $cnt];
}

$uid_where  = $isAdmin ? '' : "AND user_id=$uid";
$todayCount = (int)$db->query("SELECT COUNT(*) as c FROM activity_logs WHERE DATE(created_at)=CURDATE() $uid_where")->fetch_assoc()['c'];
$weekCount  = (int)$db->query("SELECT COUNT(*) as c FROM activity_logs WHERE created_at > DATE_SUB(NOW(),INTERVAL 7 DAY) $uid_where")->fetch_assoc()['c'];

if ($isAdmin) {
    $recentLogs = $db->query("SELECT al.*, u.name, u.email FROM activity_logs al LEFT JOIN users u ON al.user_id=u.id ORDER BY al.created_at DESC LIMIT 8")->fetch_all(MYSQLI_ASSOC);
} else {
    $recentLogs = $db->query("SELECT al.*, u.name, u.email FROM activity_logs al LEFT JOIN users u ON al.user_id=u.id WHERE al.user_id=$uid ORDER BY al.created_at DESC LIMIT 8")->fetch_all(MYSQLI_ASSOC);
}

$actMax = max(array_column($activityData, 'count'));
$actMax = $actMax > 0 ? $actMax : 1;

$showFireworks = false;
if (!empty($_SESSION['show_fireworks'])) {
    $showFireworks = true;
    unset($_SESSION['show_fireworks']);
}

include __DIR__ . '/../includes/admin_header.php';
?>

<style>
.db-wrap { width:100%; }
.db-card { background:#fff; border-radius:14px; border:1px solid #e4eaf0; box-shadow:0 2px 10px rgba(14,79,114,.06); overflow:hidden; transition:transform .2s, box-shadow .2s; margin-bottom:20px; }
.db-card:hover { transform:translateY(-2px); box-shadow:0 8px 28px rgba(14,79,114,.10); }
.db-card-head { display:flex; align-items:center; justify-content:space-between; padding:14px 18px 12px; border-bottom:1px solid #f0f4f8; flex-wrap:wrap; gap:8px; }
.db-card-title { font-size:13px; font-weight:800; color:#0e4f72; display:flex; align-items:center; gap:7px; }
.db-card-title i { color:#25ABE1; }
.db-card-body { padding:16px 18px; }

.kpi-row { display:grid; grid-template-columns:repeat(4, 1fr); gap:16px; margin-bottom:20px; }
.kpi-card { background:#fff; border-radius:16px; border:1px solid #e4eaf0; padding:0; overflow:hidden; position:relative; cursor:default; transition:transform .22s ease, box-shadow .22s ease; box-shadow:0 2px 12px rgba(14,79,114,.07); }
.kpi-card:hover { transform:translateY(-3px); box-shadow:0 10px 30px rgba(14,79,114,.13); }
.kpi-card::before { content:''; display:block; height:3px; background:var(--kc, #25ABE1); width:100%; }
.kpi-card::after { content:''; position:absolute; right:0; bottom:0; width:90px; height:90px; background:radial-gradient(circle at 100% 100%, var(--kca, rgba(37,171,225,.08)) 40%, transparent 70%); pointer-events:none; }
.kpi-inner { padding:16px 18px 14px; position:relative; z-index:1; }
.kpi-top { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:14px; }
.kpi-icon-box { width:48px; height:48px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:22px; flex-shrink:0; background:var(--kca, rgba(37,171,225,.1)); color:var(--kc, #25ABE1); }
.kpi-badge { display:inline-flex; align-items:center; gap:4px; font-size:10px; font-weight:800; padding:4px 10px; border-radius:50px; background:var(--kca, rgba(37,171,225,.1)); color:var(--kc, #25ABE1); white-space:nowrap; }
.kpi-number { font-size:36px; font-weight:900; letter-spacing:-1.5px; line-height:1; color:var(--kc, #25ABE1); margin-bottom:4px; }
.kpi-label { font-size:12px; color:#64748b; font-weight:600; }
.kpi-progress { height:5px; background:#f1f5f9; border-radius:3px; margin-top:14px; overflow:hidden; }
.kpi-progress-fill { height:100%; border-radius:3px; background:var(--kc, #25ABE1); transition:width 1.3s cubic-bezier(.4,0,.2,1); }
.kpi-stats { display:flex; gap:8px; margin-top:12px; flex-wrap:wrap; }
.kpi-stat-pill { display:flex; align-items:center; gap:5px; background:#f8fafc; border:1px solid #e4eaf0; border-radius:50px; padding:4px 10px; font-size:11px; font-weight:700; }
.kpi-stat-pill .pill-val { color:var(--pc, #0e4f72); }
.kpi-stat-pill .pill-lbl { color:#94a3b8; }

.db-mini-grid { display:grid; grid-template-columns:repeat(5, 1fr); gap:12px; margin-bottom:20px; }
.db-mini { background:#fff; border-radius:12px; border:1px solid #e4eaf0; padding:14px 15px; display:flex; align-items:center; gap:12px; box-shadow:0 1px 6px rgba(14,79,114,.05); transition:transform .2s, box-shadow .2s; cursor:default; }
.db-mini:hover { transform:translateY(-2px); box-shadow:0 5px 18px rgba(14,79,114,.08); }
.db-mini-icon { width:36px; height:36px; border-radius:10px; flex-shrink:0; display:flex; align-items:center; justify-content:center; font-size:16px; background:var(--mci, rgba(37,171,225,.1)); color:var(--mc, #25ABE1); }
.db-mini-val { font-size:20px; font-weight:900; line-height:1; color:var(--mc, #25ABE1); }
.db-mini-lbl { font-size:11px; color:#64748b; font-weight:600; margin-top:2px; }

.db-charts-row { display:grid; grid-template-columns:1.4fr 1fr 1fr; gap:16px; margin-bottom:20px; }
.db-bar-chart { display:flex; align-items:flex-end; gap:6px; height:120px; padding:0 2px; }
.db-bar-item { flex:1; display:flex; flex-direction:column; align-items:center; gap:5px; height:100%; justify-content:flex-end; }
.db-bar-fill { width:100%; border-radius:5px 5px 0 0; min-height:4px; position:relative; background:linear-gradient(180deg,#25ABE1,#0e4f72); transition:height 1.3s cubic-bezier(.4,0,.2,1); cursor:default; }
.db-bar-fill:hover { background:linear-gradient(180deg,#FBA504,#e8940a); }
.db-bar-fill::after { content:attr(data-val); position:absolute; top:-18px; left:50%; transform:translateX(-50%); font-size:10px; font-weight:800; color:#0e4f72; white-space:nowrap; opacity:0; transition:opacity .15s; }
.db-bar-fill:hover::after { opacity:1; }
.db-bar-lbl { font-size:10px; color:#64748b; font-weight:600; white-space:nowrap; }

.db-donut-wrap { position:relative; width:140px; height:140px; margin:0 auto 12px; }
.db-donut-wrap svg { transform:rotate(-90deg); display:block; }
.db-donut-center { position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); text-align:center; }
.db-donut-val { font-size:26px; font-weight:900; color:#0f172a; line-height:1; }
.db-donut-lbl { font-size:10px; color:#64748b; font-weight:700; margin-top:2px; }
.db-legend { display:flex; justify-content:center; gap:14px; flex-wrap:wrap; }
.db-legend-item { display:flex; align-items:center; gap:5px; font-size:11px; color:#64748b; font-weight:600; }
.db-legend-dot { width:9px; height:9px; border-radius:50%; flex-shrink:0; }

.db-sys-row { display:flex; align-items:center; justify-content:space-between; padding:8px 0; border-bottom:1px solid #f4f6fa; }
.db-sys-row:last-child { border-bottom:none; }
.db-sys-label { display:flex; align-items:center; gap:7px; font-size:12px; color:#64748b; }
.db-sys-val { font-size:12px; font-weight:800; color:#0f172a; background:#f4f7fb; padding:3px 9px; border-radius:6px; }

.db-comm-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:20px; }
.db-comm-sub-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:8px; margin-top:14px; }
.db-comm-sub { background:#f8fafc; border:1px solid #e4eaf0; border-radius:10px; padding:12px 6px; text-align:center; }
.db-comm-sub-val { font-size:20px; font-weight:900; line-height:1; }
.db-comm-sub-lbl { font-size:10px; font-weight:700; color:#64748b; margin-top:3px; }
.db-comm-alert { margin-top:12px; border-radius:10px; padding:10px 14px; display:flex; align-items:center; gap:10px; font-size:12px; font-weight:600; color:#0e4f72; flex-wrap:wrap; }
.db-comm-alert-btn { margin-left:auto; color:#fff; padding:5px 12px; border-radius:8px; font-size:11px; font-weight:800; text-decoration:none; white-space:nowrap; flex-shrink:0; }

.db-bottom-row { display:grid; grid-template-columns:1.6fr 1fr; gap:16px; }
.db-act-table { width:100%; border-collapse:collapse; }
.db-act-table thead th { background:#f8fafc; padding:8px 12px; font-size:10px; font-weight:800; color:#64748b; text-transform:uppercase; letter-spacing:.5px; border-bottom:2px solid #e4eaf0; text-align:left; white-space:nowrap; }
.db-act-table tbody td { padding:10px 12px; border-bottom:1px solid #f4f7fb; font-size:12px; vertical-align:middle; color:#374151; }
.db-act-table tbody tr:hover td { background:#f9fbff; }
.db-action-chip { background:#e8f6fd; color:#25ABE1; padding:3px 9px; border-radius:50px; font-size:11px; font-weight:700; }
.db-ip-chip { font-size:10px; background:#f4f7fb; padding:2px 6px; border-radius:5px; font-family:monospace; }
.db-quick-link { display:flex; align-items:center; gap:11px; padding:10px 13px; border-radius:10px; border:1px solid #e4eaf0; text-decoration:none; color:#0f172a; font-size:13px; font-weight:700; transition:all .18s; background:#fff; margin-bottom:7px; }
.db-quick-link:hover { background:#f0f8ff; border-color:#25ABE1; color:#25ABE1; transform:translateX(2px); }
.db-ql-icon { width:32px; height:32px; border-radius:9px; display:flex; align-items:center; justify-content:center; font-size:15px; flex-shrink:0; }
.db-ql-arrow { margin-left:auto; color:#cbd5e1; font-size:11px; }

/* Breakpoints */
@media(max-width:1279px) { .kpi-row { grid-template-columns:repeat(2,1fr); } .db-charts-row { grid-template-columns:1fr 1fr; } .db-mini-grid { grid-template-columns:repeat(3,1fr); } }
@media(max-width:1023px) { .db-charts-row { grid-template-columns:1fr; } .db-comm-grid  { grid-template-columns:1fr; } .db-bottom-row { grid-template-columns:1fr; } }
@media(max-width:767px) { .kpi-row { grid-template-columns:1fr 1fr; gap:10px; } .db-mini-grid { grid-template-columns:repeat(2,1fr); gap:10px; } .db-charts-row { grid-template-columns:1fr; } .db-comm-grid { grid-template-columns:1fr; } .db-comm-sub-grid { grid-template-columns:repeat(2,1fr); } .db-bottom-row { grid-template-columns:1fr; } }
@media(max-width:479px) { .kpi-row { grid-template-columns:1fr; } .db-mini-grid { grid-template-columns:1fr 1fr; } .db-comm-sub-grid { grid-template-columns:repeat(2,1fr); } }
</style>

<div class="db-wrap">

<?php if ($isAdmin): ?>
<!-- ================================================================
     ADMIN DASHBOARD VIEW (Original, unchanged)
     ================================================================ -->
<div class="kpi-row">
    <div class="kpi-card" style="--kc:#25ABE1;--kca:rgba(37,171,225,.10);">
        <div class="kpi-inner">
            <div class="kpi-top">
                <div class="kpi-icon-box"><i class="bi bi-people-fill"></i></div>
                <div class="kpi-badge"><i class="bi bi-circle-fill" style="font-size:6px;"></i> All Users</div>
            </div>
            <div class="kpi-number"><?= number_format($totalUsers) ?></div>
            <div class="kpi-label">Total Registered Users</div>
            <div class="kpi-progress"><div class="kpi-progress-fill" style="width:<?= $totalUsers > 0 ? min(100,round($activeUsers/$totalUsers*100)) : 0 ?>%;"></div></div>
            <div class="kpi-stats">
                <div class="kpi-stat-pill" style="--pc:#10b981;"><span class="pill-val"><?= $activeUsers ?></span><span class="pill-lbl">Active</span></div>
                <div class="kpi-stat-pill" style="--pc:#ef4444;"><span class="pill-val"><?= $inactiveUsers ?></span><span class="pill-lbl">Inactive</span></div>
                <div class="kpi-stat-pill" style="--pc:#FBA504;"><span class="pill-val"><?= $adminCount ?></span><span class="pill-lbl">Admin</span></div>
            </div>
        </div>
    </div>

    <div class="kpi-card" style="--kc:#10b981;--kca:rgba(16,185,129,.10);">
        <div class="kpi-inner">
            <div class="kpi-top">
                <div class="kpi-icon-box"><i class="bi bi-person-check-fill"></i></div>
                <div class="kpi-badge"><i class="bi bi-circle-fill" style="font-size:6px;"></i> Active</div>
            </div>
            <div class="kpi-number"><?= number_format($activeUsers) ?></div>
            <div class="kpi-label">Active Accounts</div>
            <div class="kpi-progress"><div class="kpi-progress-fill" style="width:<?= $totalUsers > 0 ? round($activeUsers/$totalUsers*100) : 0 ?>%;"></div></div>
            <div class="kpi-stats">
                <div class="kpi-stat-pill" style="--pc:#10b981;"><span class="pill-val"><?= $totalUsers > 0 ? round($activeUsers/$totalUsers*100) : 0 ?>%</span><span class="pill-lbl">of total</span></div>
                <div class="kpi-stat-pill" style="--pc:#25ABE1;"><span class="pill-val"><?= $totalUsers ?></span><span class="pill-lbl">total</span></div>
            </div>
        </div>
    </div>

    <div class="kpi-card" style="--kc:#FBA504;--kca:rgba(251,165,4,.10);">
        <div class="kpi-inner">
            <div class="kpi-top">
                <div class="kpi-icon-box"><i class="bi bi-shield-fill-check"></i></div>
                <div class="kpi-badge"><i class="bi bi-circle-fill" style="font-size:6px;"></i> Admin</div>
            </div>
            <div class="kpi-number"><?= number_format($adminCount) ?></div>
            <div class="kpi-label">Administrators</div>
            <div class="kpi-progress"><div class="kpi-progress-fill" style="width:<?= $totalUsers > 0 ? round($adminCount/$totalUsers*100) : 0 ?>%;"></div></div>
            <div class="kpi-stats">
                <div class="kpi-stat-pill" style="--pc:#FBA504;"><span class="pill-val"><?= $adminCount ?></span><span class="pill-lbl">admins</span></div>
                <div class="kpi-stat-pill" style="--pc:#64748b;"><span class="pill-val"><?= $userCount ?></span><span class="pill-lbl">users</span></div>
            </div>
        </div>
    </div>

    <div class="kpi-card" style="--kc:#ef4444;--kca:rgba(239,68,68,.10);">
        <div class="kpi-inner">
            <div class="kpi-top">
                <div class="kpi-icon-box"><i class="bi bi-person-x-fill"></i></div>
                <div class="kpi-badge"><i class="bi bi-circle-fill" style="font-size:6px;"></i> Inactive</div>
            </div>
            <div class="kpi-number"><?= number_format($inactiveUsers) ?></div>
            <div class="kpi-label">Inactive Accounts</div>
            <div class="kpi-progress"><div class="kpi-progress-fill" style="width:<?= $totalUsers > 0 ? round($inactiveUsers/$totalUsers*100) : 0 ?>%;"></div></div>
            <div class="kpi-stats">
                <div class="kpi-stat-pill" style="--pc:#ef4444;"><span class="pill-val"><?= $totalUsers > 0 ? round($inactiveUsers/$totalUsers*100) : 0 ?>%</span><span class="pill-lbl">of total</span></div>
                <div class="kpi-stat-pill" style="--pc:#25ABE1;"><span class="pill-val"><?= $totalUsers ?></span><span class="pill-lbl">total</span></div>
            </div>
        </div>
    </div>
</div>

<div class="db-mini-grid">
    <div class="db-mini" style="--mc:#25ABE1;--mci:rgba(37,171,225,.1);"><div class="db-mini-icon"><i class="bi bi-file-earmark-text-fill"></i></div><div><div class="db-mini-val"><?= number_format($totalPages) ?></div><div class="db-mini-lbl">Total Pages</div></div></div>
    <div class="db-mini" style="--mc:#10b981;--mci:rgba(16,185,129,.1);"><div class="db-mini-icon"><i class="bi bi-toggle-on"></i></div><div><div class="db-mini-val"><?= number_format($activePages) ?></div><div class="db-mini-lbl">Active Pages</div></div></div>
    <div class="db-mini" style="--mc:#FBA504;--mci:rgba(251,165,4,.1);"><div class="db-mini-icon"><i class="bi bi-tools"></i></div><div><div class="db-mini-val"><?= number_format($activeTools) ?></div><div class="db-mini-lbl">Active Tools</div></div></div>
    <div class="db-mini" style="--mc:#22c55e;--mci:rgba(34,197,94,.1);"><div class="db-mini-icon"><i class="bi bi-unlock-fill"></i></div><div><div class="db-mini-val"><?= number_format($freeTools) ?></div><div class="db-mini-lbl">Free Tools</div></div></div>
    <div class="db-mini" style="--mc:#ef4444;--mci:rgba(239,68,68,.1);"><div class="db-mini-icon"><i class="bi bi-lock-fill"></i></div><div><div class="db-mini-val"><?= number_format($premiumTools) ?></div><div class="db-mini-lbl">Premium Tools</div></div></div>
    <div class="db-mini" style="--mc:#8b5cf6;--mci:rgba(139,92,246,.1);"><div class="db-mini-icon"><i class="bi bi-question-circle-fill"></i></div><div><div class="db-mini-val"><?= number_format($totalFaqs) ?></div><div class="db-mini-lbl">Active FAQs</div></div></div>
    <div class="db-mini" style="--mc:#0e4f72;--mci:rgba(14,79,114,.1);"><div class="db-mini-icon"><i class="bi bi-file-earmark-check-fill"></i></div><div><div class="db-mini-val"><?= number_format($countPageType) ?></div><div class="db-mini-lbl">Type: Page</div></div></div>
    <div class="db-mini" style="--mc:#06b6d4;--mci:rgba(6,182,212,.1);"><div class="db-mini-icon"><i class="bi bi-wrench-adjustable"></i></div><div><div class="db-mini-val"><?= number_format($countToolType) ?></div><div class="db-mini-lbl">Type: Tools</div></div></div>
    <div class="db-mini" style="--mc:#475569;--mci:rgba(71,85,105,.1);"><div class="db-mini-icon"><i class="bi bi-shield-slash-fill"></i></div><div><div class="db-mini-val"><?= number_format($blockedIPs) ?></div><div class="db-mini-lbl">Blocked IPs</div></div></div>
    <div class="db-mini" style="--mc:#f59e0b;--mci:rgba(245,158,11,.1);"><div class="db-mini-icon"><i class="bi bi-activity"></i></div><div><div class="db-mini-val"><?= number_format($todayCount) ?></div><div class="db-mini-lbl">Today's Actions</div></div></div>
</div>

<div class="db-charts-row">
    <!-- Admin 7-Day Activity -->
    <div class="db-card">
        <div class="db-card-head"><div class="db-card-title"><i class="bi bi-bar-chart-line-fill"></i> 7-Day Activity</div><span style="font-size:12px;color:#64748b;font-weight:600;">Week: <strong style="color:#0e4f72;"><?= number_format($weekCount) ?></strong> actions</span></div>
        <div class="db-card-body">
            <div class="db-bar-chart">
                <?php foreach ($activityData as $d): $h = max(4, round($d['count'] / $actMax * 110)); ?>
                <div class="db-bar-item"><div class="db-bar-fill" style="height:<?= $h ?>px;" data-val="<?= $d['count'] ?>" title="<?= $d['label'] ?>: <?= $d['count'] ?>"></div><span class="db-bar-lbl"><?= $d['label'] ?></span></div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <!-- Admin Donut -->
    <div class="db-card" style="text-align:center;">
        <div class="db-card-head" style="justify-content:center;"><div class="db-card-title"><i class="bi bi-pie-chart-fill"></i> User Distribution</div></div>
        <div class="db-card-body">
            <div class="db-donut-wrap">
                <svg width="140" height="140" viewBox="0 0 140 140">
                    <circle cx="70" cy="70" r="52" fill="none" stroke="#f0f4f8" stroke-width="14"/>
                    <circle cx="70" cy="70" r="52" fill="none" stroke="#25ABE1" stroke-width="14" stroke-dasharray="<?= $adminDash ?> <?= $circ ?>" stroke-linecap="round"/>
                    <circle cx="70" cy="70" r="52" fill="none" stroke="#FBA504" stroke-width="14" stroke-dasharray="<?= $userDash ?> <?= $circ ?>" stroke-dashoffset="-<?= $adminDash ?>" stroke-linecap="round"/>
                </svg>
                <div class="db-donut-center"><div class="db-donut-val"><?= $totalUsers ?></div><div class="db-donut-lbl">Total</div></div>
            </div>
            <div class="db-legend">
                <div class="db-legend-item"><div class="db-legend-dot" style="background:#25ABE1;"></div>Admins (<?= $adminCount ?>)</div>
                <div class="db-legend-item"><div class="db-legend-dot" style="background:#FBA504;"></div>Users (<?= $userCount ?>)</div>
            </div>
        </div>
    </div>
    <!-- System Info -->
    <div class="db-card">
        <div class="db-card-head"><div class="db-card-title"><i class="bi bi-hdd-stack-fill"></i> System Info</div><span style="font-size:10px;background:#f0fdf4;color:#16a34a;padding:3px 9px;border-radius:50px;font-weight:800;"><i class="bi bi-circle-fill" style="font-size:6px;margin-right:2px;"></i>Online</span></div>
        <div class="db-card-body">
            <div class="db-sys-row"><div class="db-sys-label"><i class="bi bi-code-slash" style="color:#25ABE1;"></i>PHP Version</div><div class="db-sys-val"><?= htmlspecialchars($phpVer) ?></div></div>
            <div class="db-sys-row"><div class="db-sys-label"><i class="bi bi-memory" style="color:#FBA504;"></i>Memory</div><div class="db-sys-val"><?= $memUsage ?> MB</div></div>
            <div class="db-sys-row"><div class="db-sys-label"><i class="bi bi-activity" style="color:#10b981;"></i>Peak Mem</div><div class="db-sys-val"><?= $memPeak ?> MB</div></div>
            <div class="db-sys-row"><div class="db-sys-label"><i class="bi bi-database-fill" style="color:#8b5cf6;"></i>DB Size</div><div class="db-sys-val"><?= $dbSize ?> MB</div></div>
        </div>
    </div>
</div>

<div class="db-comm-grid">
    <div class="db-card">
        <div class="db-card-head">
            <div style="display:flex;align-items:center;gap:11px;">
                <div style="width:42px;height:42px;border-radius:12px;background:rgba(37,171,225,.1);color:#25ABE1;display:flex;align-items:center;justify-content:center;font-size:19px;flex-shrink:0;"><i class="bi bi-chat-dots-fill"></i></div>
                <div><div style="font-size:14px;font-weight:900;color:#0e4f72;">Live Chat</div><div style="font-size:11px;color:#64748b;">Conversation activity</div></div>
            </div>
            <a href="/admin/chat-management?tab=conversations" style="background:#e8f6fd;color:#25ABE1;border:1px solid rgba(37,171,225,.2);padding:5px 12px;border-radius:8px;font-size:11px;font-weight:800;text-decoration:none;white-space:nowrap;">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="db-card-body">
            <div class="db-comm-sub-grid">
                <div class="db-comm-sub"><div class="db-comm-sub-val" style="color:#25ABE1;"><?= number_format($chatTotal) ?></div><div class="db-comm-sub-lbl">Total</div></div>
                <div class="db-comm-sub" style="<?= $chatUnread > 0 ? 'background:rgba(251,165,4,.06);border-color:rgba(251,165,4,.25);' : '' ?>"><div class="db-comm-sub-val" style="color:#FBA504;"><?= number_format($chatUnread) ?></div><div class="db-comm-sub-lbl">Unread</div></div>
                <div class="db-comm-sub"><div class="db-comm-sub-val" style="color:#10b981;"><?= number_format($chatToday) ?></div><div class="db-comm-sub-lbl">Today</div></div>
                <div class="db-comm-sub" style="<?= $chatActive > 0 ? 'background:rgba(16,185,129,.06);border-color:rgba(16,185,129,.25);' : '' ?>"><div class="db-comm-sub-val" style="color:#10b981;"><?= number_format($chatActive) ?></div><div class="db-comm-sub-lbl">Active 30m</div></div>
            </div>
        </div>
    </div>

    <div class="db-card">
        <div class="db-card-head">
            <div style="display:flex;align-items:center;gap:11px;">
                <div style="width:42px;height:42px;border-radius:12px;background:rgba(251,165,4,.1);color:#FBA504;display:flex;align-items:center;justify-content:center;font-size:19px;flex-shrink:0;"><i class="bi bi-ticket-perforated-fill"></i></div>
                <div><div style="font-size:14px;font-weight:900;color:#0e4f72;">Support Tickets</div><div style="font-size:11px;color:#64748b;">Ticket activity</div></div>
            </div>
            <a href="/admin/chat-management?tab=tickets" style="background:#fff4e0;color:#FBA504;border:1px solid rgba(251,165,4,.2);padding:5px 12px;border-radius:8px;font-size:11px;font-weight:800;text-decoration:none;white-space:nowrap;">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="db-card-body">
            <div class="db-comm-sub-grid">
                <div class="db-comm-sub"><div class="db-comm-sub-val" style="color:#FBA504;"><?= number_format($tktTotal) ?></div><div class="db-comm-sub-lbl">Total</div></div>
                <div class="db-comm-sub" style="<?= $tktUnread > 0 ? 'background:rgba(239,68,68,.06);border-color:rgba(239,68,68,.25);' : '' ?>"><div class="db-comm-sub-val" style="color:#ef4444;"><?= number_format($tktUnread) ?></div><div class="db-comm-sub-lbl">Unread</div></div>
                <div class="db-comm-sub" style="background:rgba(251,165,4,.06);border-color:rgba(251,165,4,.2);"><div class="db-comm-sub-val" style="color:#d97706;"><?= number_format($tktOpen) ?></div><div class="db-comm-sub-lbl">Open</div></div>
                <div class="db-comm-sub"><div class="db-comm-sub-val" style="color:#10b981;"><?= number_format($tktToday) ?></div><div class="db-comm-sub-lbl">Today</div></div>
            </div>
        </div>
    </div>
</div>

<?php else: ?>
<!-- ================================================================
     USER DASHBOARD VIEW
     ================================================================ -->
<div class="kpi-row">
    <div class="kpi-card" style="--kc:#25ABE1;--kca:rgba(37,171,225,.10);">
        <div class="kpi-inner">
            <div class="kpi-top">
                <div class="kpi-icon-box"><i class="bi bi-grid-3x3-gap-fill"></i></div>
                <div class="kpi-badge">Total Tools</div>
            </div>
            <div class="kpi-number"><?= number_format($totalToolsSys ?? 0) ?></div>
            <div class="kpi-label">Total platform tools</div>
        </div>
    </div>
    <div class="kpi-card" style="--kc:#10b981;--kca:rgba(16,185,129,.10);">
        <div class="kpi-inner">
            <div class="kpi-top">
                <div class="kpi-icon-box"><i class="bi bi-unlock-fill"></i></div>
                <div class="kpi-badge">Access Tools</div>
            </div>
            <div class="kpi-number"><?= number_format($accessToolsCount ?? 0) ?></div>
            <div class="kpi-label">Tools you can access</div>
        </div>
    </div>
    <div class="kpi-card" style="--kc:#FBA504;--kca:rgba(251,165,4,.10);">
        <div class="kpi-inner">
            <div class="kpi-top">
                <div class="kpi-icon-box"><i class="bi bi-gift-fill"></i></div>
                <div class="kpi-badge">Free Tools</div>
            </div>
            <div class="kpi-number"><?= number_format($freeTools ?? 0) ?></div>
            <div class="kpi-label">Available for free</div>
        </div>
    </div>
    <div class="kpi-card" style="--kc:#8b5cf6;--kca:rgba(139,92,246,.10);">
        <div class="kpi-inner">
            <div class="kpi-top">
                <div class="kpi-icon-box"><i class="bi bi-star-fill"></i></div>
                <div class="kpi-badge">Premium Tools</div>
            </div>
            <div class="kpi-number"><?= number_format($premiumTools ?? 0) ?></div>
            <div class="kpi-label">Exclusive premium tools</div>
        </div>
    </div>
</div>

<div class="db-charts-row">
    <!-- User 7-Day Activity -->
    <div class="db-card" style="grid-column: span 2;">
        <div class="db-card-head"><div class="db-card-title"><i class="bi bi-bar-chart-line-fill"></i> Your 7-Day Activity</div><span style="font-size:12px;color:#64748b;font-weight:600;">Week: <strong style="color:#0e4f72;"><?= number_format($weekCount) ?></strong> actions</span></div>
        <div class="db-card-body">
            <div class="db-bar-chart">
                <?php foreach ($activityData as $d): $h = max(4, round($d['count'] / $actMax * 110)); ?>
                <div class="db-bar-item"><div class="db-bar-fill" style="height:<?= $h ?>px;" data-val="<?= $d['count'] ?>" title="<?= $d['label'] ?>: <?= $d['count'] ?>"></div><span class="db-bar-lbl"><?= $d['label'] ?></span></div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <!-- User Donut Chart -->
    <div class="db-card" style="text-align:center;">
        <div class="db-card-head" style="justify-content:center;"><div class="db-card-title"><i class="bi bi-pie-chart-fill"></i> Tools Distribution</div></div>
        <div class="db-card-body">
            <div class="db-donut-wrap">
                <svg width="140" height="140" viewBox="0 0 140 140">
                    <circle cx="70" cy="70" r="52" fill="none" stroke="#f0f4f8" stroke-width="14"/>
                    <circle cx="70" cy="70" r="52" fill="none" stroke="#25ABE1" stroke-width="14" stroke-dasharray="<?= $dashT ?? 0 ?> <?= $circ ?? 0 ?>" stroke-linecap="round"/>
                    <circle cx="70" cy="70" r="52" fill="none" stroke="#10b981" stroke-width="14" stroke-dasharray="<?= $dashA ?? 0 ?> <?= $circ ?? 0 ?>" stroke-dashoffset="-<?= $dashT ?? 0 ?>" stroke-linecap="round"/>
                    <circle cx="70" cy="70" r="52" fill="none" stroke="#FBA504" stroke-width="14" stroke-dasharray="<?= $dashF ?? 0 ?> <?= $circ ?? 0 ?>" stroke-dashoffset="-<?= ($dashT??0) + ($dashA??0) ?>" stroke-linecap="round"/>
                    <circle cx="70" cy="70" r="52" fill="none" stroke="#8b5cf6" stroke-width="14" stroke-dasharray="<?= $dashP ?? 0 ?> <?= $circ ?? 0 ?>" stroke-dashoffset="-<?= ($dashT??0) + ($dashA??0) + ($dashF??0) ?>" stroke-linecap="round"/>
                </svg>
                <div class="db-donut-center"><div class="db-donut-val"><?= $totalToolsSys ?? 0 ?></div><div class="db-donut-lbl">Tools</div></div>
            </div>
            <div class="db-legend">
                <div class="db-legend-item"><div class="db-legend-dot" style="background:#25ABE1;"></div>Total</div>
                <div class="db-legend-item"><div class="db-legend-dot" style="background:#10b981;"></div>Access</div>
                <div class="db-legend-item"><div class="db-legend-dot" style="background:#FBA504;"></div>Free</div>
                <div class="db-legend-item"><div class="db-legend-dot" style="background:#8b5cf6;"></div>Premium</div>
            </div>
        </div>
    </div>
</div>

<div class="db-comm-grid">
    <!-- Live Chat User (2 Columns) -->
    <div class="db-card">
        <div class="db-card-head">
            <div style="display:flex;align-items:center;gap:11px;">
                <div style="width:42px;height:42px;border-radius:12px;background:rgba(37,171,225,.1);color:#25ABE1;display:flex;align-items:center;justify-content:center;font-size:19px;"><i class="bi bi-chat-dots-fill"></i></div>
                <div><div style="font-size:14px;font-weight:900;color:#0e4f72;">Live Chat</div><div style="font-size:11px;color:#64748b;">Your conversations</div></div>
            </div>
            <a href="/admin/chat-management?tab=livechats" style="background:#e8f6fd;color:#25ABE1;border:1px solid rgba(37,171,225,.2);padding:5px 12px;border-radius:8px;font-size:11px;font-weight:800;text-decoration:none;">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="db-card-body">
            <div class="db-comm-sub-grid" style="grid-template-columns: 1fr 1fr; gap:16px;">
                <div class="db-comm-sub"><div class="db-comm-sub-val" style="color:#25ABE1;"><?= number_format($chatTotalUser ?? 0) ?></div><div class="db-comm-sub-lbl">Your Chats</div></div>
                <div class="db-comm-sub" style="<?= ($chatUnreadUser??0) > 0 ? 'background:rgba(251,165,4,.06);border-color:rgba(251,165,4,.25);' : '' ?>"><div class="db-comm-sub-val" style="color:#FBA504;"><?= number_format($chatUnreadUser ?? 0) ?></div><div class="db-comm-sub-lbl">Unread</div></div>
            </div>
        </div>
    </div>
    <!-- Tickets User (4 Columns) -->
    <div class="db-card">
        <div class="db-card-head">
            <div style="display:flex;align-items:center;gap:11px;">
                <div style="width:42px;height:42px;border-radius:12px;background:rgba(251,165,4,.1);color:#FBA504;display:flex;align-items:center;justify-content:center;font-size:19px;"><i class="bi bi-ticket-perforated-fill"></i></div>
                <div><div style="font-size:14px;font-weight:900;color:#0e4f72;">Support Tickets</div><div style="font-size:11px;color:#64748b;">Your ticket activity</div></div>
            </div>
            <a href="/admin/chat-management?tab=tickets" style="background:#fff4e0;color:#FBA504;border:1px solid rgba(251,165,4,.2);padding:5px 12px;border-radius:8px;font-size:11px;font-weight:800;text-decoration:none;">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="db-card-body">
            <div class="db-comm-sub-grid" style="grid-template-columns: repeat(4, 1fr);">
                <div class="db-comm-sub"><div class="db-comm-sub-val" style="color:#FBA504;"><?= number_format($tktTotalUser ?? 0) ?></div><div class="db-comm-sub-lbl">Total</div></div>
                <div class="db-comm-sub" style="<?= ($tktOpenUser??0) > 0 ? 'background:rgba(239,68,68,.06);border-color:rgba(239,68,68,.25);' : '' ?>"><div class="db-comm-sub-val" style="color:#ef4444;"><?= number_format($tktOpenUser ?? 0) ?></div><div class="db-comm-sub-lbl">Open</div></div>
                <div class="db-comm-sub"><div class="db-comm-sub-val" style="color:#25ABE1;"><?= number_format($tktProgUser ?? 0) ?></div><div class="db-comm-sub-lbl">In Progress</div></div>
                <div class="db-comm-sub"><div class="db-comm-sub-val" style="color:#10b981;"><?= number_format($tktResUser ?? 0) ?></div><div class="db-comm-sub-lbl">Resolved</div></div>
            </div>
        </div>
    </div>
</div>

<?php endif; // end role specific views ?>

<!-- ===== ROW 5: RECENT ACTIVITY + QUICK ACTIONS (Shared HTML, Data filtered by role via PHP) ===== -->
<div class="db-bottom-row">
    <div class="db-card">
        <div class="db-card-head">
            <div class="db-card-title"><i class="bi bi-journal-text"></i> Recent Activity</div>
            <a href="/admin/activity-logs" style="font-size:11px;color:#25ABE1;font-weight:800;text-decoration:none;background:#e8f6fd;padding:4px 11px;border-radius:7px;white-space:nowrap;">
                View All <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div style="overflow-x:auto;">
            <table class="db-act-table">
                <thead>
                    <tr>
                        <th>Action</th>
                        <?php if ($isAdmin): ?><th>User</th><?php endif; ?>
                        <th>IP</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentLogs)): ?>
                    <tr><td colspan="<?= $isAdmin ? '4' : '3' ?>" style="text-align:center;padding:24px;color:#64748b;"><i class="bi bi-inbox" style="font-size:22px;display:block;opacity:.3;margin-bottom:6px;"></i>No activity yet</td></tr>
                    <?php else: ?>
                    <?php foreach ($recentLogs as $log): ?>
                    <tr>
                        <td><span class="db-action-chip"><?= htmlspecialchars($log['action']) ?></span></td>
                        <?php if ($isAdmin): ?><td><strong style="font-size:12px;"><?= htmlspecialchars($log['name'] ?? 'System') ?></strong></td><?php endif; ?>
                        <td><span class="db-ip-chip"><?= htmlspecialchars($log['ip_address'] ?? '—') ?></span></td>
                        <td style="font-size:11px;color:#64748b;white-space:nowrap;"><?= date('M j, H:i', strtotime($log['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="db-card">
        <div class="db-card-head"><div class="db-card-title"><i class="bi bi-lightning-charge-fill" style="color:#FBA504;"></i> Quick Actions</div></div>
        <div class="db-card-body">
            <?php
            if ($isAdmin) {
                $quickLinks = [
                    ['/admin/users',                      'bi-people-fill',            '#25ABE1', 'Manage Users'],
                    ['/admin/pages',                      'bi-file-earmark-plus-fill', '#0e4f72', 'Page Management'],
                    ['/admin/tool-cards',                 'bi-grid-3x3-gap-fill',      '#FBA504', 'Tool Cards'],
                    ['/admin/chat-management',            'bi-chat-dots-fill',         '#25ABE1', 'Live Chat'],
                    ['/admin/chat-management?tab=tickets','bi-ticket-fill',            '#ef4444', 'Support Tickets'],
                    ['/admin/settings',                   'bi-gear-fill',              '#64748b', 'Settings']
                ];
            } else {
                $quickLinks = [
                    ['/admin/chat-management?tab=livechats', 'bi-chat-dots-fill',      '#25ABE1', 'Live Chat'],
                    ['/admin/chat-management?tab=tickets',   'bi-ticket-fill',         '#ef4444', 'Support Tickets'],
                    ['/admin/profile',                       'bi-person-circle',       '#10b981', 'My Profile'],
                    ['/admin/activity-logs',                 'bi-journal-text',        '#8b5cf6', 'Activity Logs'],
                ];
            }
            foreach ($quickLinks as [$url, $icon, $color, $label]):
            ?>
            <a href="<?= $url ?>" class="db-quick-link">
                <div class="db-ql-icon" style="background:<?= $color ?>18;color:<?= $color ?>;"><i class="bi <?= $icon ?>"></i></div>
                <span><?= $label ?></span>
                <i class="bi bi-chevron-right db-ql-arrow"></i>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

</div><!-- /db-wrap -->

<?php if ($showFireworks): ?>
<canvas id="fw-canvas" style="position:fixed; inset:0; z-index:999999; pointer-events:none;"></canvas>
<script>
(function() {
    var canvas = document.getElementById('fw-canvas');
    if (!canvas) return;
    var ctx = canvas.getContext('2d');
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
    var parts = [];
    var colors = ['#00e5ff', '#FBA504', '#4ade80', '#f43f5e', '#a78bfa', '#fbbf24'];
    var raf;
    function Particle(x, y) { this.x = x; this.y = y; this.vx = (Math.random() - 0.5) * 15; this.vy = (Math.random() - 0.8) * 15; this.al = 1; this.cl = colors[Math.floor(Math.random() * colors.length)]; this.sz = Math.random() * 6 + 2; this.gr = 0.2; }
    Particle.prototype.step = function() { this.x += this.vx; this.y += this.vy; this.vy += this.gr; this.al -= 0.02; this.sz *= 0.98; };
    Particle.prototype.draw = function() { ctx.save(); ctx.globalAlpha = Math.max(0, this.al); ctx.fillStyle = this.cl; ctx.shadowColor = this.cl; ctx.shadowBlur = 10; ctx.beginPath(); ctx.arc(this.x, this.y, this.sz, 0, Math.PI * 2); ctx.fill(); ctx.restore(); };
    function burst(x, y) { for(var i = 0; i < 80; i++) parts.push(new Particle(x, y)); }
    var pos = [[.3, .3], [.7, .2], [.5, .4], [.2, .6], [.8, .5]];
    var idx = 0;
    function fire() { if(idx < pos.length) { burst(canvas.width * pos[idx][0], canvas.height * pos[idx][1]); idx++; setTimeout(fire, 300); } }
    function loop() { ctx.clearRect(0, 0, canvas.width, canvas.height); parts = parts.filter(function(p) { return p.al > 0; }); parts.forEach(function(p) { p.step(); p.draw(); }); if(parts.length > 0) { raf = requestAnimationFrame(loop); } else { canvas.style.display = 'none'; } }
    fire(); loop();
})();
</script>
<?php endif; ?>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>