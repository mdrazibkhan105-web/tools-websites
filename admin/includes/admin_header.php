<?php
// ============================================================
// ADMIN HEADER
// Deploy to: admin/includes/admin_header.php
// ============================================================

$siteName  = getSetting('site_name',  'Tools');
$logoType  = getSetting('logo_type',  'text');
$logoImage = getSetting('logo_image', '');
$logoText  = getSetting('logo_text',  $siteName);

// ===== FONT from Settings > General > Website Font Family =====
$adminFont = getSetting('site_font', 'Poppins');
$fontMap = [
    'Poppins'    => "family=Poppins:wght@400;500;600;700;800;900",
    'Inter'      => "family=Inter:wght@400;500;600;700;800;900",
    'Roboto'     => "family=Roboto:wght@400;500;700;900",
    'Nunito'     => "family=Nunito:wght@400;600;700;800;900",
    'Raleway'    => "family=Raleway:wght@400;600;700;800;900",
    'Lato'       => "family=Lato:wght@400;700;900",
    'Montserrat' => "family=Montserrat:wght@400;600;700;800;900",
    'Open Sans'  => "family=Open+Sans:wght@400;600;700;800",
    'Noto Serif Armenian' => "family=Noto+Serif+Armenian:wght@400;600;700;800;900",
];
$fontParam  = $fontMap[$adminFont] ?? $fontMap['Poppins'];
$fontUrl    = 'https://fonts.googleapis.com/css2?' . $fontParam . '&display=swap';
$fontFamily = ($adminFont === 'Noto Serif Armenian')
    ? "'Noto Serif Armenian', serif"
    : "'" . $adminFont . "', sans-serif";

$db = getDB();

// ===== FRESH PROFILE IMAGE from DB =====
$profileImage = '';
if (isset($sess['user_id'])) {
    $uid_pi = (int)$sess['user_id'];
    $piRow  = $db->query("SELECT profile_image FROM users WHERE id=$uid_pi LIMIT 1");
    if ($piRow && $piRow->num_rows > 0) {
        $profileImage = trim($piRow->fetch_assoc()['profile_image'] ?? '');
    }
}
$userInitial = strtoupper(substr($sess['name'] ?? 'A', 0, 1));
$userName    = htmlspecialchars($sess['name'] ?? '');
$userRole    = ($sess['role'] ?? '') === 'administrator' ? 'Administrator' : 'User';

// ===== NOTIFICATIONS =====
$notifications   = [];
$unreadCount     = 0;
$unreadChatCount = 0;

if (isset($sess)) {
    $currentRole = $sess['role'] ?? '';
    if ($currentRole === 'administrator') {
        $unreadChatCount = (int)($db->query("SELECT COUNT(*) as c FROM chat_sessions WHERE is_read=0")->fetch_assoc()['c'] ?? 0);
        $tktExists  = $db->query("SHOW TABLES LIKE 'support_tickets'")->num_rows > 0;
        $unreadTkts = $tktExists ? (int)($db->query("SELECT COUNT(*) as c FROM support_tickets WHERE is_read=0")->fetch_assoc()['c'] ?? 0) : 0;
        $recentLogins = $db->query("SELECT u.name, al.ip_address, al.created_at FROM activity_logs al JOIN users u ON al.user_id=u.id WHERE al.action='login' AND al.created_at > DATE_SUB(NOW(), INTERVAL 10 MINUTE) ORDER BY al.created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
        if ($unreadChatCount > 0) $notifications[] = ['icon'=>'bi-chat-dots-fill','color'=>'#25ABE1','bg'=>'#e8f6fd','title'=>$unreadChatCount.' New Chat'.($unreadChatCount>1?' Messages':' Message'),'message'=>'Unread conversations waiting for reply.','link'=>'/admin/chat-management?tab=livechats','time'=>'Just now'];
        if ($unreadTkts > 0) $notifications[] = ['icon'=>'bi-ticket-perforated-fill','color'=>'#FBA504','bg'=>'#fff4e0','title'=>$unreadTkts.' New Ticket'.($unreadTkts>1?'s':''),'message'=>'Support tickets waiting for response.','link'=>'/admin/chat-management?tab=tickets','time'=>'Just now'];
        foreach ($recentLogins as $lg) $notifications[] = ['icon'=>'bi-person-check-fill','color'=>'#22c55e','bg'=>'#f0fdf4','title'=>htmlspecialchars($lg['name']).' Logged In','message'=>'IP: '.htmlspecialchars($lg['ip_address']??'—'),'link'=>'/admin/activity-logs','time'=>date('H:i',strtotime($lg['created_at']))];
        $sysN = $db->query("SELECT * FROM notifications WHERE is_read=0 ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
        foreach ($sysN as $n) $notifications[] = ['icon'=>'bi-bell-fill','color'=>'#8b5cf6','bg'=>'#f5f0ff','title'=>htmlspecialchars($n['title']),'message'=>htmlspecialchars($n['message']),'link'=>'','time'=>date('M j, H:i',strtotime($n['created_at']))];
        try {
            $acts = $db->query("SELECT al.action, u.name, al.created_at FROM activity_logs al JOIN users u ON al.user_id=u.id WHERE al.created_at > DATE_SUB(NOW(),INTERVAL 60 MINUTE) AND al.action NOT IN ('login') ORDER BY al.created_at DESC LIMIT 3")->fetch_all(MYSQLI_ASSOC);
            foreach ($acts as $a) $notifications[] = ['icon'=>'bi-activity','color'=>'#6c757d','bg'=>'#f8f9fa','title'=>htmlspecialchars($a['name']).': '.htmlspecialchars($a['action']),'message'=>'Recent activity in the last hour.','link'=>'/admin/activity-logs','time'=>date('H:i',strtotime($a['created_at']))];
        } catch (Exception $e) {}
    } else {
        // User Notifications (Dynamic)
        $uid_n = (int)$sess['user_id'];
        $unreadChatCount = (int)($db->query("SELECT COUNT(*) as c FROM chat_messages WHERE sender='admin' AND is_read=0 AND session_id IN (SELECT id FROM chat_sessions WHERE user_id=$uid_n)")->fetch_assoc()['c'] ?? 0);
        if ($unreadChatCount > 0) {
            $notifications[] = ['icon'=>'bi-chat-dots-fill','color'=>'#25ABE1','bg'=>'#e8f6fd','title'=>$unreadChatCount.' New Message(s)','message'=>'You have new messages from support.','link'=>'/admin/chat-management?tab=livechats','time'=>'Just now'];
        }
        
        $myTkts = $db->query("SELECT ticket_number, updated_at FROM support_tickets WHERE user_id=$uid_n AND status IN ('in_progress','resolved') ORDER BY updated_at DESC LIMIT 3")->fetch_all(MYSQLI_ASSOC);
        foreach ($myTkts as $t) {
            $notifications[] = ['icon'=>'bi-ticket-detailed-fill','color'=>'#FBA504','bg'=>'#fff4e0','title'=>'Ticket Updated','message'=>'Ticket '.$t['ticket_number'].' was updated.','link'=>'/admin/chat-management?tab=tickets','time'=>date('M j, H:i', strtotime($t['updated_at']))];
        }
        
        $myActs = $db->query("SELECT action, created_at FROM activity_logs WHERE user_id=$uid_n ORDER BY created_at DESC LIMIT 2")->fetch_all(MYSQLI_ASSOC);
        foreach ($myActs as $a) {
            $notifications[] = ['icon'=>'bi-activity','color'=>'#10b981','bg'=>'#dcfce7','title'=>'Activity: '.htmlspecialchars($a['action']),'message'=>'Your recent activity.','link'=>'/admin/activity-logs','time'=>date('H:i',strtotime($a['created_at']))];
        }
    }
    $unreadCount = count($notifications);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?> — <?= htmlspecialchars($siteName) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="<?= $fontUrl ?>" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<?php
$_favImg = getSetting('favicon_image', '');
if (!empty($_favImg)):
    $_favExt  = strtolower(pathinfo($_favImg, PATHINFO_EXTENSION));
    $_favMime = ($_favExt === 'ico') ? 'image/x-icon' : (($_favExt === 'svg') ? 'image/svg+xml' : 'image/png');
    $_favPath = $_SERVER['DOCUMENT_ROOT'] . $_favImg;
    $_favVer  = file_exists($_favPath) ? filemtime($_favPath) : time();
?>
<link rel="icon" type="<?= $_favMime ?>" href="<?= htmlspecialchars($_favImg) ?>?v=<?= $_favVer ?>">
<link rel="shortcut icon" href="<?= htmlspecialchars($_favImg) ?>?v=<?= $_favVer ?>">
<link rel="apple-touch-icon" href="<?= htmlspecialchars($_favImg) ?>?v=<?= $_favVer ?>">
<?php endif; ?>
<?php
$_dhCodes = $db->query("SELECT code FROM custom_codes WHERE location='admin_header' AND is_active=1 ORDER BY id ASC")->fetch_all(MYSQLI_ASSOC);
foreach ($_dhCodes as $_dhc): echo $_dhc['code'] . "\n"; endforeach;
?>
<style>
/* ===== FONT — global admin panel font ===== */
*, body, html, input, select, textarea, button, table, th, td {
    font-family: <?= $fontFamily ?> !important;
}

:root {
    --brand:#25ABE1; --sub:#0e4f72; --btn:#FBA504;
    --sidebar-bg:#0e4f72; --body-bg:#f0f4f8;
    --card-bg:#fff; --text-main:#1a1a2e; --text-muted:#6c757d;
    --border:#e9ecef; --shadow:0 2px 15px rgba(0,0,0,.06);
    --radius:14px; --tr:all .3s cubic-bezier(.4,0,.2,1);
    --sidebar-w:260px;
}
* { margin:0; padding:0; box-sizing:border-box; }
body { background:var(--body-bg); color:var(--text-main); display:flex; min-height:100vh; }

/* ===== SIDEBAR ===== */
.sidebar {
    width:var(--sidebar-w); background:var(--sidebar-bg);
    display:flex; flex-direction:column;
    position:fixed; top:0; left:0; height:100vh;
    z-index:200; transition:width .3s ease, transform .3s ease;
    overflow-y:auto; overflow-x:hidden;
}
.sidebar::-webkit-scrollbar { width:4px; }
.sidebar::-webkit-scrollbar-thumb { background:rgba(255,255,255,.15); border-radius:2px; }

/* Desktop collapsed */
body.sb-collapsed .sidebar { width:64px; }
body.sb-collapsed .sl-txt, body.sb-collapsed .nav-sec, body.sb-collapsed .lbadge,
body.sb-collapsed .logo-txt, body.sb-collapsed .ft-txt { display:none !important; }
body.sb-collapsed .sidebar-logo { justify-content:center; }
body.sb-collapsed .sl { justify-content:center; padding:11px 0; }
body.sb-collapsed .sl i { font-size:20px; min-width:auto; }
body.sb-collapsed .main-content { margin-left:64px; }
body.sb-collapsed .sh { padding:14px 8px; justify-content:center; }
body.sb-collapsed .sf { padding:12px 8px; }
body.sb-collapsed .btn-lo { justify-content:center; padding:10px 0; }

/* Sidebar header */
.sh { padding:16px 18px; border-bottom:1px solid rgba(255,255,255,.08); display:flex; align-items:center; }
.sidebar-logo { display:flex; align-items:center; gap:11px; color:#fff; text-decoration:none; overflow:hidden; white-space:nowrap; width:100%; }
.logo-box { width:40px; height:40px; min-width:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; overflow:hidden; background:transparent; flex-shrink:0; }
.logo-box.ico { background:linear-gradient(135deg,var(--brand),#1d8eb5); box-shadow:0 4px 12px rgba(37,171,225,.35); }
.logo-box img { width:100%; height:100%; object-fit:contain; }
.logo-txt { font-size:18px; font-weight:800; letter-spacing:-.4px; white-space:nowrap; overflow:hidden; }

/* Sidebar nav */
.sidebar-nav { padding:8px 0; flex:1; }
.nav-sec { padding:11px 18px 3px; font-size:10px; color:rgba(255,255,255,.3); text-transform:uppercase; letter-spacing:1.8px; font-weight:700; white-space:nowrap; }
.sl { display:flex; align-items:center; gap:11px; padding:9px 18px; color:rgba(255,255,255,.65); text-decoration:none; transition:var(--tr); font-size:13px; font-weight:500; border-left:3px solid transparent; white-space:nowrap; overflow:hidden; }
.sl:hover { background:rgba(255,255,255,.07); color:#fff; border-left-color:rgba(37,171,225,.5); }
.sl.active { background:rgba(37,171,225,.15); color:#fff; border-left-color:var(--brand); }
.sl.active i { color:var(--brand); }
.sl i { font-size:16px; min-width:19px; text-align:center; flex-shrink:0; }
.sl-txt { overflow:hidden; text-overflow:ellipsis; }
.lbadge { margin-left:auto; padding:1px 6px; background:#ef4444; color:#fff; border-radius:50px; font-size:10px; font-weight:800; flex-shrink:0; }
.sf { padding:13px 18px; border-top:1px solid rgba(255,255,255,.08); background:rgba(0,0,0,.1); }
.btn-lo { display:flex; align-items:center; gap:8px; padding:9px 14px; background:rgba(220,53,69,.15); border-radius:10px; color:rgba(255,255,255,.75); text-decoration:none; font-size:13px; font-weight:600; transition:var(--tr); white-space:nowrap; }
.btn-lo:hover { background:rgba(220,53,69,.3); color:#fff; }

/* ===== MAIN ===== */
.main-content { margin-left:var(--sidebar-w); flex:1; display:flex; flex-direction:column; min-height:100vh; transition:margin-left .3s ease; overflow-x:hidden; }

/* ===== TOPBAR ===== */
.topbar { height:60px; background:#fff; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; padding:0 20px; position:sticky; top:0; z-index:99; box-shadow:0 2px 10px rgba(0,0,0,.05); gap:10px; }
.tb-left  { display:flex; align-items:center; gap:10px; flex-shrink:0; }
.tb-center { flex:1; display:flex; justify-content:center; align-items:center; }
.tb-right { display:flex; align-items:center; gap:8px; flex-shrink:0; }
.tb-title { font-size:15px; font-weight:800; color:var(--sub); white-space:nowrap; }
.tb-sub   { font-size:11px; color:var(--text-muted); }

/* Single toggle button */
.sb-toggle { width:36px; height:36px; border-radius:9px; border:1.5px solid var(--border); background:#fff; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:18px; color:var(--sub); transition:var(--tr); flex-shrink:0; }
.sb-toggle:hover { background:var(--body-bg); border-color:var(--brand); color:var(--brand); }

/* Date-time chip: only tablet+ */
.tb-datetime { display:none; align-items:center; gap:8px; background:#f8fafc; border:1px solid var(--border); border-radius:50px; padding:5px 15px; font-size:12px; font-weight:700; color:var(--sub); white-space:nowrap; }
.tb-datetime i { color:var(--brand); font-size:12px; }
@media(min-width:769px) { .tb-datetime { display:flex; } }

/* Live site */
.btn-live { display:flex; align-items:center; gap:6px; padding:6px 12px; background:#f0fdf4; border:1.5px solid #bbf7d0; border-radius:9px; color:#16a34a; text-decoration:none; font-size:12px; font-weight:700; transition:var(--tr); white-space:nowrap; }
.btn-live:hover { background:#dcfce7; }
.live-dot { width:7px; height:7px; background:#22c55e; border-radius:50%; animation:lp 1.5s infinite; }
@keyframes lp { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.5;transform:scale(1.3)} }

/* ===== NOTIFICATION BELL & DROPDOWN ===== */
.notif-wrap { position:relative; }

.notif-btn {
    width:38px; height:38px; border-radius:9px; cursor:pointer;
    display:flex; align-items:center; justify-content:center;
    font-size:18px; color:var(--sub); background:#f8f9fa;
    border:1.5px solid var(--border); position:relative; transition:var(--tr);
    z-index:100;
}
.notif-btn:hover { background:#e8f6fd; border-color:var(--brand); color:var(--brand); }
.nbadge {
    position:absolute; top:-5px; right:-5px;
    background:#ef4444; color:#fff; font-size:10px; font-weight:800;
    border-radius:50px; min-width:18px; height:18px; padding:0 4px;
    display:flex; align-items:center; justify-content:center;
    border:2px solid #fff; pointer-events:none;
}

/* THE DROPDOWN */
.ndrop {
    position:absolute;
    top:calc(100% + 12px);
    right:0;
    width:370px;
    background:#fff;
    border-radius:16px;
    box-shadow:0 8px 32px rgba(0,0,0,.14), 0 2px 8px rgba(0,0,0,.08);
    border:1px solid #e0e7ef;
    visibility:hidden;
    opacity:0;
    transform:translateY(-8px);
    transition:visibility .18s, opacity .18s, transform .18s;
    z-index:99999;
    overflow:hidden;
}
.ndrop.open {
    visibility:visible;
    opacity:1;
    transform:translateY(0);
}

.ndrop-head {
    padding:13px 16px 11px;
    display:flex; align-items:center; justify-content:space-between;
    border-bottom:1px solid #f0f4f8;
    background:#f8fafc;
    position:sticky; top:0; z-index:2;
}
.ndrop-head-title { display:flex; align-items:center; gap:8px; font-size:13px; font-weight:800; color:var(--sub); }
.ndrop-count { background:#ef4444; color:#fff; font-size:10px; font-weight:800; padding:1px 7px; border-radius:50px; }
.ndrop-clear {
    display:inline-flex; align-items:center; gap:5px;
    font-size:11px; font-weight:700; color:#ef4444;
    background:rgba(239,68,68,.08); border:1px solid rgba(239,68,68,.2);
    border-radius:8px; padding:4px 10px; cursor:pointer; transition:background .15s;
    white-space:nowrap;
}
.ndrop-clear:hover { background:rgba(239,68,68,.14); }

.ndrop-list { max-height:340px; overflow-y:auto; }
.ndrop-list::-webkit-scrollbar { width:4px; }
.ndrop-list::-webkit-scrollbar-thumb { background:#e0e7ef; border-radius:2px; }

.nitem {
    display:flex; gap:11px; padding:12px 16px;
    border-bottom:1px solid #f4f7fb;
    text-decoration:none; color:inherit; cursor:default;
    transition:background .12s;
}
a.nitem { cursor:pointer; }
a.nitem:hover { background:#f8fafc; }
.nitem-ico { width:36px; height:36px; min-width:36px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:16px; }
.nitem-body { flex:1; min-width:0; }
.nitem-ttl { font-size:12px; font-weight:700; color:#1a1a2e; line-height:1.3; }
.nitem-msg { font-size:11px; color:var(--text-muted); margin-top:2px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.nitem-time { font-size:10px; color:#bbb; margin-top:3px; display:flex; align-items:center; gap:4px; }

.ndrop-empty { padding:28px 16px; text-align:center; color:var(--text-muted); font-size:13px; }
.ndrop-foot { padding:10px 16px; text-align:center; border-top:1px solid #f0f4f8; background:#fafbfc; }
.ndrop-foot a { font-size:12px; color:var(--brand); font-weight:700; text-decoration:none; }

/* ===== USER DROPDOWN ===== */
.user-wrap { position:relative; display:flex; align-items:center; gap:7px; cursor:pointer; padding:5px 10px; border-radius:11px; border:1.5px solid var(--border); background:#fff; transition:var(--tr); user-select:none; flex-shrink:0; }
.user-wrap:hover { background:#f8fafc; border-color:var(--brand); }
.uav { width:30px; height:30px; border-radius:50%; object-fit:cover; border:2px solid rgba(37,171,225,.3); flex-shrink:0; }
.uav-txt { width:30px; height:30px; border-radius:50%; background:linear-gradient(135deg,var(--brand),var(--sub)); display:flex; align-items:center; justify-content:center; font-size:12px; font-weight:800; color:#fff; flex-shrink:0; border:2px solid rgba(37,171,225,.3); }
.uav-wrap { position:relative; }
.uonline { width:8px; height:8px; background:#22c55e; border-radius:50%; position:absolute; bottom:0; right:0; border:2px solid #fff; }
.uinfo { display:none; flex-direction:column; line-height:1.2; }
.uname { font-size:12px; font-weight:700; color:var(--sub); white-space:nowrap; }
.urole { font-size:10px; color:var(--text-muted); font-weight:600; }
@media(min-width:640px) { .uinfo { display:flex; } }
.uchev { color:var(--text-muted); font-size:11px; transition:transform .2s; }

.udrop {
    position:absolute; top:calc(100% + 10px); right:0;
    width:175px; background:#fff; border-radius:13px;
    box-shadow:0 8px 32px rgba(0,0,0,.12); border:1px solid #e0e7ef;
    visibility:hidden; opacity:0; transform:translateY(-6px);
    transition:visibility .16s, opacity .16s, transform .16s;
    z-index:99999; overflow:hidden;
}
.udrop.open { visibility:visible; opacity:1; transform:translateY(0); }
.udrop-link { display:flex; align-items:center; gap:10px; padding:11px 14px; text-decoration:none; color:var(--text-main); font-size:13px; font-weight:600; transition:background .12s; border-bottom:1px solid #f8f9fa; }
.udrop-link:last-child { border-bottom:none; }
.udrop-link:hover { background:#f0f8ff; color:var(--brand); }
.udrop-link i { font-size:14px; width:17px; text-align:center; color:var(--text-muted); }
.udrop-link:hover i { color:var(--brand); }
.udrop-link.danger { color:#dc3545; }
.udrop-link.danger:hover { background:#fef2f2; color:#dc3545; }
.udrop-link.danger i { color:#dc3545; }

/* ===== PAGE BODY ===== */
.page-body { padding:22px; flex:1; overflow-x:hidden; width:100%; }

/* ===== OVERLAY ===== */
.overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:150; backdrop-filter:blur(2px); }
.overlay.show { display:block; }

/* ===== TOAST ===== */
#adminToast { position:fixed; bottom:22px; right:22px; z-index:99999; background:#fff; border-radius:13px; padding:12px 16px; display:flex; align-items:center; gap:11px; min-width:240px; box-shadow:0 12px 40px rgba(0,0,0,.13); border-left:4px solid #28a745; transform:translateX(120%); transition:transform .4s cubic-bezier(.175,.885,.32,1.275); pointer-events:none; }
#adminToast.show { transform:translateX(0); pointer-events:auto; }
#adminToast.type-error   { border-left-color:#dc3545; }
#adminToast.type-info    { border-left-color:#25ABE1; }
#adminToast .ti { font-size:18px; flex-shrink:0; }
#adminToast .tm { font-size:13px; font-weight:600; flex:1; }
#adminToast .tc { background:none; border:none; cursor:pointer; font-size:16px; color:#999; }

/* ===== SHARED STYLES ===== */
.card { background:var(--card-bg); border-radius:var(--radius); border:1px solid var(--border); box-shadow:var(--shadow); margin-bottom:20px; overflow:hidden; }
.card-header { padding:16px 20px; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; background:#fafcff; }
.card-header h3 { font-size:15px; font-weight:800; color:var(--sub); display:flex; align-items:center; }
.card-body { padding:20px; }
.table-wrap { overflow-x:auto; }
table { width:100%; border-collapse:collapse; }
thead th { background:#f8fafc; padding:10px 14px; text-align:left; font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:.5px; border-bottom:2px solid var(--border); white-space:nowrap; }
tbody td { padding:12px 14px; border-bottom:1px solid #f5f7fa; font-size:13px; vertical-align:middle; }
tbody tr:hover { background:#f9fbff; }
.alert { padding:12px 16px; border-radius:10px; margin-bottom:16px; font-size:14px; display:flex; align-items:center; gap:8px; }
.alert-success { background:#f0fdf4; border:1px solid #bbf7d0; color:#16a34a; }
.alert-danger  { background:#fef2f2; border:1px solid #fecaca; color:#dc3545; }
.alert-warning { background:#fffbeb; border:1px solid #fde68a; color:#d97706; }
.alert-info    { background:#eff6ff; border:1px solid #bfdbfe; color:#2563eb; }
.btn { display:inline-flex; align-items:center; gap:6px; padding:8px 16px; border-radius:9px; font-size:13px; font-weight:700; cursor:pointer; border:none; text-decoration:none; transition:var(--tr); }
.btn-primary { background:linear-gradient(135deg,var(--brand),var(--sub)); color:#fff; }
.btn-primary:hover { filter:brightness(1.1); box-shadow:0 4px 14px rgba(37,171,225,.4); }
.btn-danger  { background:#dc3545; color:#fff; }
.btn-danger:hover { background:#c82333; }
.btn-light   { background:#f0f4f8; color:var(--sub); border:1px solid var(--border); }
.btn-light:hover { background:#e4eaf0; }
.btn-sm { padding:5px 10px; font-size:12px; }
.btn-lg { padding:11px 22px; font-size:15px; }
.form-group { margin-bottom:16px; }
.form-label { display:block; font-size:13px; font-weight:700; margin-bottom:6px; color:var(--sub); }
.form-control { width:100%; padding:10px 14px; border:1.5px solid var(--border); border-radius:10px; font-size:14px; transition:border .2s; outline:none; background:#fff; }
.form-control:focus { border-color:var(--brand); box-shadow:0 0 0 3px rgba(37,171,225,.1); }
.form-text { font-size:12px; color:var(--text-muted); margin-top:5px; }

/* Dashboard Common Header Style (Ensuring Alignment) */
.page-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; flex-wrap:wrap; gap:12px; }
.page-header h1 { font-size:22px; font-weight:900; color:var(--sub); margin: 0; line-height: 1.2; display: flex; align-items: center;}
.breadcrumb { display:flex; align-items:center; gap:6px; font-size:12px; color:var(--text-muted); margin-top:4px; margin-bottom: 0;}
.breadcrumb a { color:var(--brand); text-decoration:none; }

.stat-card { background:#fff; border-radius:14px; padding:20px; border:1px solid var(--border); display:flex; align-items:center; gap:16px; box-shadow:var(--shadow); }
.stat-icon { width:50px; height:50px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:22px; flex-shrink:0; }
.stat-icon.blue   { background:#e8f6fd; color:var(--brand); }
.stat-icon.orange { background:#fff4e0; color:var(--btn); }
.stat-icon.green  { background:#e8f5e9; color:#28a745; }
.stat-icon.dark   { background:#e8edf2; color:var(--sub); }
.stat-value { font-size:28px; font-weight:900; line-height:1; }
.stat-label { font-size:13px; color:var(--text-muted); margin-top:4px; }
.badge { display:inline-flex; align-items:center; padding:3px 10px; border-radius:50px; font-size:11px; font-weight:700; }

/* ===== RESPONSIVE ===== */
@media(max-width:991px) {
    .sidebar { transform:translateX(-100%); width:var(--sidebar-w) !important; }
    .sidebar.open { transform:translateX(0); box-shadow:6px 0 30px rgba(0,0,0,.2); }
    .main-content { margin-left:0 !important; }
    body.sb-collapsed .sidebar { transform:translateX(-100%); }
    body.sb-collapsed .main-content { margin-left:0 !important; }
}
@media(max-width:768px) {
    .page-body { padding:12px; }
    .topbar { padding:0 12px; height:54px; }
    .tb-title { font-size:14px; }
    .tb-sub   { display:none; }
    .btn-live span { display:none; }
    
    /* Fully responsive Notification Dropdown Fixed Viewport */
    .ndrop { 
        position: fixed; 
        top: 60px; 
        right: 12px; 
        width: calc(100vw - 24px); 
        max-width: 360px; 
    }
    .ndrop-list {
        max-height: calc(100vh - 150px);
    }
    
    /* User dropdown fixed viewport */
    .udrop { 
        position: fixed; 
        top: 60px; 
        right: 12px; 
    }
}
@media(max-width:480px) {
    .topbar { padding:0 10px; }
    
    /* Perfect fit for small mobile */
    .ndrop { 
        right: 10px; 
        width: calc(100vw - 20px); 
    }
    .udrop {
        right: 10px;
    }
}
</style>
</head>
<body>
<div class="overlay" id="overlay"></div>

<!-- TOAST -->
<div id="adminToast" class="type-success">
    <span class="ti" id="toastIcon">✓</span>
    <span class="tm" id="toastMsg">Done.</span>
    <button class="tc" onclick="hideToast()">&#x2715;</button>
</div>

<!-- ===== SIDEBAR ===== -->
<aside class="sidebar" id="sidebar">
    <div class="sh">
        <a href="/admin/dashboard" class="sidebar-logo">
            <?php
            // Logo display logic — follows Settings > General > Site Identity > Logo Display Type
            $hasImage = ($logoType === 'image' || $logoType === 'both') && !empty($logoImage);
            $showText = ($logoType === 'text' || $logoType === 'both' || (!$hasImage && $logoType === 'image'));
            if ($logoType === 'image' && empty($logoImage)) $showText = false;
            ?>
            <?php if ($hasImage): ?>
            <div class="logo-box"><img src="<?= htmlspecialchars($logoImage) ?>" alt="<?= htmlspecialchars($logoText) ?>"></div>
            <?php endif; ?>
            <?php if ($showText): ?>
            <span class="logo-txt"><?= htmlspecialchars($logoText) ?></span>
            <?php endif; ?>
        </a>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-sec">Main</div>
        <a href="/admin/dashboard" class="sl <?= ($currentPath??'')==='dashboard'?'active':'' ?>"><i class="bi bi-speedometer2"></i><span class="sl-txt">Dashboard</span></a>

        <?php if ($sess['role'] === 'administrator'): ?>
        <div class="nav-sec">Frontend</div>
        <a href="/admin/menu-manager"       class="sl <?= ($currentPath??'')==='menu-manager'?'active':'' ?>"><i class="bi bi-list-nested"></i><span class="sl-txt">Menu Manager</span></a>
        <a href="/admin/pages"              class="sl <?= ($currentPath??'')==='pages'?'active':'' ?>"><i class="bi bi-file-earmark-text"></i><span class="sl-txt">Page Management</span></a>
        <a href="/admin/content-management" class="sl <?= ($currentPath??'')==='content-management'?'active':'' ?>"><i class="bi bi-pencil-square"></i><span class="sl-txt">Content Management</span></a>
        <a href="/admin/faqs"               class="sl <?= ($currentPath??'')==='faqs'?'active':'' ?>"><i class="bi bi-question-circle"></i><span class="sl-txt">FAQs Management</span></a>
        <a href="/admin/tool-cards"         class="sl <?= ($currentPath??'')==='tool-cards'?'active':'' ?>"><i class="bi bi-grid-3x3-gap"></i><span class="sl-txt">Tool Cards Management</span></a>
        <?php endif; ?>

        <div class="nav-sec">Communication</div>
        <a href="/admin/chat-management" class="sl <?= ($currentPath??'')==='chat-management'?'active':'' ?>">
            <i class="bi bi-chat-dots-fill"></i><span class="sl-txt">Chat Management</span>
            <?php if ($unreadChatCount > 0): ?><span class="lbadge"><?= $unreadChatCount ?></span><?php endif; ?>
        </a>

        <!-- USER ONLY MENU: Tools Management -->
        <?php if ($sess['role'] !== 'administrator'): ?>
        <div class="nav-sec">Tools</div>
        <a href="/admin/tools-management" class="sl <?= ($currentPath??'')==='tools-management'?'active':'' ?>">
            <i class="bi bi-grid-3x3-gap-fill"></i><span class="sl-txt">Tools Management</span>
        </a>
        <?php endif; ?>

        <?php if (isset($sess) && ($sess['role']??'')==='administrator'): ?>
        <div class="nav-sec">System</div>
        <a href="/admin/users"      class="sl <?= ($currentPath??'')==='users'?'active':'' ?>"><i class="bi bi-people"></i><span class="sl-txt">Users</span></a>
        <a href="/admin/settings"   class="sl <?= ($currentPath??'')==='settings'?'active':'' ?>"><i class="bi bi-gear"></i><span class="sl-txt">Settings</span></a>
        <a href="/admin/ip-manager" class="sl <?= ($currentPath??'')==='ip-manager'?'active':'' ?>"><i class="bi bi-shield-lock"></i><span class="sl-txt">IP Manager</span></a>
        <?php endif; ?>

        <div class="nav-sec">Account</div>
        <a href="/admin/profile"       class="sl <?= ($currentPath??'')==='profile'?'active':'' ?>"><i class="bi bi-person-circle"></i><span class="sl-txt">Profile</span></a>
        <a href="/admin/activity-logs" class="sl <?= ($currentPath??'')==='activity-logs'?'active':'' ?>"><i class="bi bi-journal-text"></i><span class="sl-txt">Activity Logs</span></a>
    </nav>
    <div class="sf">
        <a href="/admin/logout" class="btn-lo">
            <i class="bi bi-box-arrow-left"></i><span class="ft-txt">Logout</span>
        </a>
    </div>
</aside>

<!-- ===== MAIN ===== -->
<div class="main-content">
<div class="topbar">

    <!-- LEFT -->
    <div class="tb-left">
        <button class="sb-toggle" id="sbToggleBtn" type="button" title="Toggle Menu">
            <i class="bi bi-layout-sidebar-inset" id="sbToggleIcon"></i>
        </button>
        <div>
            <div class="tb-title"><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></div>
            <div class="tb-sub"><?= htmlspecialchars($siteName) ?> Admin</div>
        </div>
    </div>

    <!-- CENTER: date/time — desktop+tablet only -->
    <div class="tb-center">
        <div class="tb-datetime">
            <i class="bi bi-calendar3"></i>
            <span id="tbDate">—</span>
            <span style="color:#cbd5e1;">•</span>
            <i class="bi bi-clock"></i>
            <span id="tbTime">—</span>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="tb-right">

        <!-- Live site -->
        <a href="/" target="_blank" class="btn-live">
            <div class="live-dot"></div>
            <span>Live Site</span>
            <i class="bi bi-box-arrow-up-right" style="font-size:10px;"></i>
        </a>

        <!-- ======================================
             NOTIFICATION BELL
             ====================================== -->
        <div class="notif-wrap" id="notifWrap">
            <button class="notif-btn" id="notifBtn" type="button">
                <i class="bi bi-bell"></i>
                <?php if ($unreadCount > 0): ?>
                <span class="nbadge" id="notifBellBadge"><?= min($unreadCount,99) ?></span>
                <?php endif; ?>
            </button>

            <div class="ndrop" id="notifDrop">
                <div class="ndrop-head">
                    <div class="ndrop-head-title">
                        <i class="bi bi-bell-fill" style="color:var(--brand);"></i>
                        Notifications
                        <?php if ($unreadCount > 0): ?>
                        <span class="ndrop-count" id="notifDropCount"><?= $unreadCount ?></span>
                        <?php endif; ?>
                    </div>
                    <?php if ($sess['role'] === 'administrator'): ?>
                    <button type="button" class="ndrop-clear" id="notifClearBtn">
                        <i class="bi bi-trash3"></i> Clear All
                    </button>
                    <?php endif; ?>
                </div>

                <div class="ndrop-list" id="notifList">
                    <?php if (empty($notifications)): ?>
                    <div class="ndrop-empty">
                        <i class="bi bi-bell-slash" style="font-size:28px;display:block;margin-bottom:8px;opacity:.3;"></i>
                        No notifications right now.
                    </div>
                    <?php else: ?>
                    <?php foreach ($notifications as $n):
                        $tag  = !empty($n['link']) ? 'a' : 'div';
                        $href = !empty($n['link']) ? 'href="'.htmlspecialchars($n['link']).'"' : '';
                    ?>
                    <<?= $tag ?> class="nitem" <?= $href ?>>
                        <div class="nitem-ico" style="background:<?= $n['bg'] ?>;color:<?= $n['color'] ?>;">
                            <i class="bi <?= $n['icon'] ?>"></i>
                        </div>
                        <div class="nitem-body">
                            <div class="nitem-ttl"><?= $n['title'] ?></div>
                            <div class="nitem-msg"><?= $n['message'] ?></div>
                            <div class="nitem-time">
                                <i class="bi bi-clock" style="font-size:9px;"></i>
                                <?= $n['time'] ?>
                                <?php if (!empty($n['link'])): ?>
                                <span style="margin-left:auto;color:var(--brand);font-size:10px;">View →</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </<?= $tag ?>>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div><!-- /ndrop-list -->

                <div class="ndrop-foot">
                    <a href="/admin/activity-logs">View all activity logs →</a>
                </div>
            </div><!-- /ndrop -->
        </div><!-- /notif-wrap -->

        <!-- USER PROFILE -->
        <div class="user-wrap" id="userWrap">
            <div class="uav-wrap">
                <?php if (!empty($profileImage)): ?>
                <img src="<?= htmlspecialchars($profileImage) ?>" class="uav" alt="">
                <?php else: ?>
                <div class="uav-txt"><?= $userInitial ?></div>
                <?php endif; ?>
                <div class="uonline"></div>
            </div>
            <div class="uinfo">
                <div class="uname"><?= $userName ?></div>
                <div class="urole"><?= $userRole ?></div>
            </div>
            <i class="bi bi-chevron-down uchev" id="userChev"></i>

            <div class="udrop" id="userDrop">
                <a href="/admin/profile" class="udrop-link"><i class="bi bi-person-circle"></i> My Profile</a>
                <?php if (($sess['role']??'')==='administrator'): ?>
                <a href="/admin/users?action=add" class="udrop-link"><i class="bi bi-person-plus-fill"></i> Add New User</a>
                <?php endif; ?>
                <a href="/admin/logout" class="udrop-link danger"><i class="bi bi-box-arrow-left"></i> Logout</a>
            </div>
        </div>

    </div><!-- /tb-right -->
</div><!-- /topbar -->
<div class="page-body">

<script>
// ================================================================
// TOAST — silent, no auto-trigger
// ================================================================
function showToast(msg, type) {
    type = type || 'success';
    document.getElementById('toastIcon').textContent = {success:'✓',error:'✗',info:'ℹ'}[type] || '✓';
    document.getElementById('toastMsg').textContent  = msg;
    var t = document.getElementById('adminToast');
    t.className = 'type-' + type + ' show';
    setTimeout(hideToast, 4000);
}
function hideToast() {
    var t = document.getElementById('adminToast');
    if (t) t.className = t.className.replace(' show','').trim();
}

// ================================================================
// SIDEBAR TOGGLE
// Desktop: collapse/expand | Mobile: slide in/out
// ================================================================
(function() {
    var btn     = document.getElementById('sbToggleBtn');
    var icon    = document.getElementById('sbToggleIcon');
    var sidebar = document.getElementById('sidebar');
    var overlay = document.getElementById('overlay');
    var collapsed = (localStorage.getItem('sb_col') === '1');

    function isMob() { return window.innerWidth < 992; }

    function applyDesktop(c) {
        document.body.classList.toggle('sb-collapsed', c);
        icon.className = c ? 'bi bi-layout-sidebar' : 'bi bi-layout-sidebar-inset';
    }

    function closeMobile() {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
        icon.className = 'bi bi-layout-sidebar-inset';
    }

    // Apply on load
    if (!isMob()) applyDesktop(collapsed);

    btn.addEventListener('click', function() {
        if (isMob()) {
            var open = sidebar.classList.contains('open');
            sidebar.classList.toggle('open', !open);
            overlay.classList.toggle('show', !open);
            icon.className = !open ? 'bi bi-x-lg' : 'bi bi-layout-sidebar-inset';
        } else {
            collapsed = !collapsed;
            localStorage.setItem('sb_col', collapsed ? '1' : '0');
            applyDesktop(collapsed);
        }
    });

    overlay.addEventListener('click', closeMobile);

    window.addEventListener('resize', function() {
        if (!isMob()) {
            closeMobile();
            applyDesktop(collapsed);
        } else {
            document.body.classList.remove('sb-collapsed');
        }
    });
})();

// ================================================================
// DATE & TIME — topbar center chip
// ================================================================
(function() {
    var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    var days   = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
    function tick() {
        var n  = new Date();
        var dEl = document.getElementById('tbDate');
        var tEl = document.getElementById('tbTime');
        if (dEl) dEl.textContent = days[n.getDay()] + ', ' + months[n.getMonth()] + ' ' + n.getDate() + ' ' + n.getFullYear();
        if (tEl) tEl.textContent = String(n.getHours()).padStart(2,'0') + ':' + String(n.getMinutes()).padStart(2,'0');
    }
    tick();
    setInterval(tick, 30000);
})();

// ================================================================
// NOTIFICATION DROPDOWN
// Uses CSS visibility/opacity (NOT display:none) for proper toggle
// ================================================================
(function() {
    var bellBtn   = document.getElementById('notifBtn');
    var notifDrop = document.getElementById('notifDrop');
    var notifWrap = document.getElementById('notifWrap');
    var userWrap  = document.getElementById('userWrap');
    var userDrop  = document.getElementById('userDrop');
    var userChev  = document.getElementById('userChev');

    if (!bellBtn || !notifDrop) return;

    // Toggle notification dropdown
    bellBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        var isOpen = notifDrop.classList.contains('open');
        // Close user dropdown first
        if (userDrop) userDrop.classList.remove('open');
        if (userChev) userChev.style.transform = '';
        // Toggle notif dropdown
        notifDrop.classList.toggle('open', !isOpen);
    });

    // Stop clicks inside the dropdown from closing it
    notifDrop.addEventListener('click', function(e) {
        e.stopPropagation();
    });

    // Close when clicking outside
    document.addEventListener('click', function(e) {
        if (notifWrap && !notifWrap.contains(e.target)) {
            notifDrop.classList.remove('open');
        }
    });
})();

// ================================================================
// USER DROPDOWN
// ================================================================
(function() {
    var wrap     = document.getElementById('userWrap');
    var drop     = document.getElementById('userDrop');
    var chev     = document.getElementById('userChev');
    var notifDrop = document.getElementById('notifDrop');

    if (!wrap || !drop) return;

    wrap.addEventListener('click', function(e) {
        e.stopPropagation();
        var isOpen = drop.classList.contains('open');
        // Close notification dropdown first
        if (notifDrop) notifDrop.classList.remove('open');
        // Toggle user dropdown
        drop.classList.toggle('open', !isOpen);
        if (chev) chev.style.transform = !isOpen ? 'rotate(180deg)' : '';
    });

    drop.addEventListener('click', function(e) {
        e.stopPropagation();
    });

    document.addEventListener('click', function(e) {
        if (wrap && !wrap.contains(e.target)) {
            drop.classList.remove('open');
            if (chev) chev.style.transform = '';
        }
    });
})();

// ================================================================
// CLEAR ALL NOTIFICATIONS — AJAX, no page reload
// ================================================================
(function() {
    var clearBtn = document.getElementById('notifClearBtn');
    if (!clearBtn) return;

    clearBtn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();

        // Update button state
        clearBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Clearing...';
        clearBtn.style.opacity = '0.6';
        clearBtn.disabled = true;

        // AJAX call
        fetch('/admin/clear-notifications', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: 'action=clear_all'
        })
        .then(function(r) { return r.json(); })
        .catch(function() { return { success: true }; })
        .finally(function() {
            // Clear notification list in DOM
            var list = document.getElementById('notifList');
            if (list) {
                list.innerHTML =
                    '<div class="ndrop-empty">' +
                    '<i class="bi bi-check-circle" style="font-size:28px;display:block;margin-bottom:8px;color:#22c55e;opacity:.7;"></i>' +
                    'All notifications cleared!' +
                    '</div>';
            }
            // Hide badges
            var bellBadge = document.getElementById('notifBellBadge');
            var dropCount = document.getElementById('notifDropCount');
            if (bellBadge) bellBadge.style.display = 'none';
            if (dropCount) dropCount.style.display  = 'none';

            // Update button
            clearBtn.innerHTML  = '<i class="bi bi-check2-all"></i> Cleared';
            clearBtn.style.opacity = '1';
            clearBtn.disabled   = false;
        });
    });
})();

// ================================================================
// AUTO-DISMISS ALERTS
// ================================================================
setTimeout(function() {
    document.querySelectorAll('.alert:not(.alert-permanent)').forEach(function(el) {
        el.style.transition = 'opacity 0.5s';
        el.style.opacity = '0';
        setTimeout(function() { el.style.display = 'none'; }, 500);
    });
}, 5000);

// ================================================================
// MODAL SYSTEM (shared across all pages)
// Only handles .modal-overlay — NOT .pm-modal-overlay or .pm-del-ov
// ================================================================
document.addEventListener('click', function(e) {
    // Skip if click is inside a pm-modal-overlay or pm-del-ov (pages_manager handles those)
    if (e.target.closest('.pm-modal-overlay') || e.target.closest('.pm-del-ov')) return;

    var trigger = e.target.closest('[data-modal]');
    if (trigger) {
        var m = document.getElementById(trigger.getAttribute('data-modal'));
        if (m) m.classList.add('show');
    }
    if (e.target.closest('.modal-close, .modal-dismiss')) {
        var ov = e.target.closest('.modal-overlay');
        if (ov && !ov.classList.contains('pm-modal-overlay')) ov.classList.remove('show');
    }
    if (e.target.classList && e.target.classList.contains('modal-overlay') && !e.target.classList.contains('pm-modal-overlay')) {
        e.target.classList.remove('show');
    }
});
// No browser confirm() / alert() / popup used anywhere
</script>