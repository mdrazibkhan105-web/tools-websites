<?php
$sess        = requireLogin();
$pageTitle   = 'Chat Management';
$currentPath = 'chat-management';
$db          = getDB();

$adminName = htmlspecialchars($sess['name'] ?? 'Support');
$adminId   = intval($sess['user_id'] ?? $sess['id'] ?? 0);
$isAdmin   = ($sess['role'] === 'administrator');

$adminAvatarUrl = '';
$sessionImg = trim($sess['profile_image'] ?? '');
if ($sessionImg !== '') {
    $adminAvatarUrl = (strpos($sessionImg, 'http') === 0) ? htmlspecialchars($sessionImg) : htmlspecialchars('/' . ltrim($sessionImg, '/'));
}
if ($adminAvatarUrl === '' && $adminId > 0) {
    $adminRow = $db->query("SELECT profile_image, name FROM users WHERE id = $adminId LIMIT 1");
    if ($adminRow && ($ar = $adminRow->fetch_assoc())) {
        $adminName = htmlspecialchars($ar['name'] ?? $adminName);
        $rawImg = trim($ar['profile_image'] ?? '');
        if ($rawImg !== '') {
            $adminAvatarUrl = (strpos($rawImg, 'http') === 0) ? htmlspecialchars($rawImg) : htmlspecialchars('/' . ltrim($rawImg, '/'));
        }
    }
}

$tktExists = $db->query("SHOW TABLES LIKE 'support_tickets'")->num_rows > 0;
if ($tktExists) {
    $tktCols     = $db->query("SHOW COLUMNS FROM support_tickets")->fetch_all(MYSQLI_ASSOC);
    $tktColNames = array_column($tktCols, 'Field');
    if (!in_array('visitor_ip',     $tktColNames)) $db->query("ALTER TABLE support_tickets ADD COLUMN visitor_ip VARCHAR(64) DEFAULT NULL AFTER visitor_email");
    if (!in_array('is_blocked',     $tktColNames)) $db->query("ALTER TABLE support_tickets ADD COLUMN is_blocked TINYINT(1) DEFAULT 0 AFTER is_read");
    if (!in_array('blocked_at',     $tktColNames)) $db->query("ALTER TABLE support_tickets ADD COLUMN blocked_at DATETIME DEFAULT NULL AFTER is_blocked");
    if (!in_array('blocked_by',     $tktColNames)) $db->query("ALTER TABLE support_tickets ADD COLUMN blocked_by INT DEFAULT NULL AFTER blocked_at");
    if (!in_array('blocked_reason', $tktColNames)) $db->query("ALTER TABLE support_tickets ADD COLUMN blocked_reason VARCHAR(255) DEFAULT NULL AFTER blocked_by");
    $hasBlocked  = in_array('is_blocked', array_column($db->query("SHOW COLUMNS FROM support_tickets")->fetch_all(MYSQLI_ASSOC), 'Field'));
} else { $hasBlocked = false; }

$uidFilter = $isAdmin ? "" : "WHERE user_id = " . (int)$sess['user_id']; 

$totalSessions = $db->query("SELECT COUNT(*) as c FROM chat_sessions $uidFilter")->fetch_assoc()['c'] ?? 0;
if ($isAdmin) {
    $newChats      = $db->query("SELECT COUNT(*) as c FROM chat_sessions WHERE is_read=0")->fetch_assoc()['c']    ?? 0;
    $blockedChats  = $db->query("SELECT COUNT(*) as c FROM chat_sessions WHERE is_blocked=1")->fetch_assoc()['c'] ?? 0;
} else {
    $uid = (int)$sess['user_id'];
    $newChats = $db->query("SELECT COUNT(*) as c FROM chat_messages WHERE sender='admin' AND is_read=0 AND session_id IN (SELECT id FROM chat_sessions WHERE user_id=$uid)")->fetch_assoc()['c'] ?? 0;
    $blockedChats = 0;
}

$totalTickets = $openTickets = $newTickets = $inProgressTickets = $resolvedTickets = $closedTickets = $blockedTickets = 0;
if ($tktExists) {
    $tktFilter = $isAdmin ? "" : "WHERE user_id=" . (int)$sess['user_id'];
    $totalTickets = $db->query("SELECT COUNT(*) as c FROM support_tickets $tktFilter")->fetch_assoc()['c'] ?? 0;
    
    if ($isAdmin) {
        $openTickets       = $db->query("SELECT COUNT(*) as c FROM support_tickets WHERE status='open' AND is_blocked=0")->fetch_assoc()['c'] ?? 0;
        $newTickets        = $db->query("SELECT COUNT(*) as c FROM support_tickets WHERE is_read=0 AND is_blocked=0")->fetch_assoc()['c'] ?? 0;
        $inProgressTickets = $db->query("SELECT COUNT(*) as c FROM support_tickets WHERE status='in_progress' AND is_blocked=0")->fetch_assoc()['c'] ?? 0;
        $resolvedTickets   = $db->query("SELECT COUNT(*) as c FROM support_tickets WHERE status='resolved' AND is_blocked=0")->fetch_assoc()['c'] ?? 0;
        $closedTickets     = $db->query("SELECT COUNT(*) as c FROM support_tickets WHERE status='closed' AND is_blocked=0")->fetch_assoc()['c'] ?? 0;
        $blockedTickets    = $db->query("SELECT COUNT(*) as c FROM support_tickets WHERE is_blocked=1")->fetch_assoc()['c'] ?? 0;
    } else {
        $uid = (int)$sess['user_id'];
        $openTickets       = $db->query("SELECT COUNT(*) as c FROM support_tickets WHERE status='open' AND user_id=$uid")->fetch_assoc()['c'] ?? 0;
        $inProgressTickets = $db->query("SELECT COUNT(*) as c FROM support_tickets WHERE status='in_progress' AND user_id=$uid")->fetch_assoc()['c'] ?? 0;
        $resolvedTickets   = $db->query("SELECT COUNT(*) as c FROM support_tickets WHERE status='resolved' AND user_id=$uid")->fetch_assoc()['c'] ?? 0;
        $closedTickets     = $db->query("SELECT COUNT(*) as c FROM support_tickets WHERE status='closed' AND user_id=$uid")->fetch_assoc()['c'] ?? 0;
    }
}

$activeTab = $_GET['tab'] ?? 'livechats';
if ($activeTab === 'conversations') $activeTab = 'livechats';

$lcInitFilter  = htmlspecialchars($_GET['filter']     ?? 'all');
$tktInitStatus = htmlspecialchars($_GET['tkt_status'] ?? '');
$tktInitBlock  = htmlspecialchars($_GET['tkt_block']  ?? '');

include __DIR__ . '/../includes/admin_header.php';
?>
<style>
:root { --brand: #25ABE1; --yellow: #FBA504; --green: #16a34a; --dark: #0e4f72; --bg: #f4f8fb; --bdr: #e4eaf0; --muted: #6c757d; --shd: 0 2px 12px rgba(14,79,114,0.07); --rad: 12px; --tr: all 0.22s ease; }

/* Dashboard Common Header Style (Fixing User Header Alignment) */
.page-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; flex-wrap:wrap; gap:12px; }
.page-header h1 { font-size:22px; font-weight:900; color:var(--dark); margin: 0; display: flex; align-items: center;}
.breadcrumb { display:flex; align-items:center; gap:6px; font-size:12px; color:var(--muted); margin: 0;}
.breadcrumb a { color:var(--brand); text-decoration:none; }

.sc-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; margin-bottom: 18px; }
.sc { background: #fff; border-radius: 11px; padding: 11px 13px; border: 1.5px solid var(--bdr); box-shadow: 0 1px 8px rgba(14,79,114,0.06); cursor: pointer; transition: var(--tr); position: relative; overflow: hidden; text-decoration: none; display: flex; align-items: center; gap: 11px; min-width: 0; }
.sc::before { content: ''; position: absolute; top: 0; left: 0; bottom: 0; width: 3px; background: var(--sc-clr, #25ABE1); border-radius: 11px 0 0 11px; }
.sc:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(14,79,114,0.12); border-color: var(--sc-clr, #25ABE1); text-decoration: none; }
.sc.has-alert .sc-ico::after { content: ''; position: absolute; top: -2px; right: -2px; width: 8px; height: 8px; background: #ef4444; border-radius: 50%; border: 1.5px solid #fff; box-shadow: 0 0 0 2px rgba(239,68,68,.25); animation: scPulse 1.6s ease-in-out infinite; }
@keyframes scPulse { 0%,100%{transform:scale(1);opacity:1} 50%{transform:scale(1.5);opacity:.6} }
.sc-ico { width: 36px; height: 36px; border-radius: 9px; background: var(--sc-bg, rgba(37,171,225,.1)); color: var(--sc-clr, #25ABE1); display: flex; align-items: center; justify-content: center; font-size: 15px; flex-shrink: 0; transition: var(--tr); position: relative; }
.sc:hover .sc-ico { transform: scale(1.08); box-shadow: 0 0 0 4px var(--sc-bg, rgba(37,171,225,.12)); }
.sc-content { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 1px; }
.sc-val { font-size: 19px; font-weight: 900; color: var(--dark); line-height: 1; transition: color .3s; }
.sc.has-alert .sc-val { color: #ef4444; }
.sc-lbl { font-size: 10px; font-weight: 700; color: var(--muted); line-height: 1.2; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

.tab-card-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 20px; }
.tab-card { border-radius: var(--rad); padding: 12px 16px; cursor: pointer; border: 2px solid var(--bdr); background: #fff; text-decoration: none; display: flex; align-items: center; gap: 11px; transition: var(--tr); box-shadow: var(--shd); position: relative; overflow: hidden; min-height: 0; }
.tab-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(14,79,114,0.11); text-decoration: none; }
.tab-card.lc { border-color: rgba(251,165,4,.2); } .tab-card.lc:hover { border-color: rgba(251,165,4,.5); }
.tab-card.lc.active { border-color: #FBA504; background: linear-gradient(135deg, #fffdf0, #fff8dc); box-shadow: 0 4px 18px rgba(251,165,4,.2); }
.tab-card.lc.active::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background: linear-gradient(180deg, #FBA504, #e8940a); border-radius: var(--rad) 0 0 var(--rad); }
.tab-card.tkt { border-color: rgba(22,163,74,.18); } .tab-card.tkt:hover { border-color: rgba(22,163,74,.45); }
.tab-card.tkt.active { border-color: #16a34a; background: linear-gradient(135deg, #f2fdf5, #e6f9ec); box-shadow: 0 4px 18px rgba(22,163,74,.16); }
.tab-card.tkt.active::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background: linear-gradient(180deg, #16a34a, #15803d); border-radius: var(--rad) 0 0 var(--rad); }
.tc-ico { width: 40px; height: 40px; border-radius: 10px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-size: 18px; position: relative; z-index: 1; transition: var(--tr); }
.tab-card.lc .tc-ico { background: rgba(251,165,4,.1); color: #FBA504; } .tab-card.tkt .tc-ico { background: rgba(22,163,74,.1); color: #16a34a; }
.tab-card.lc.active .tc-ico { background: rgba(251,165,4,.18); box-shadow: 0 0 0 5px rgba(251,165,4,.1); } .tab-card.tkt.active .tc-ico { background: rgba(22,163,74,.16); box-shadow: 0 0 0 5px rgba(22,163,74,.1); }
.tc-info { flex: 1; min-width: 0; position: relative; z-index: 1; }
.tc-title { font-size: 13px; font-weight: 900; color: var(--dark); transition: color .22s; }
.tab-card.lc.active .tc-title { color: #92400e; } .tab-card.tkt.active .tc-title { color: #14532d; }
.tc-sub { font-size: 10px; color: var(--muted); margin-top: 1px; }
.tc-badge { display: inline-block; font-size: 10px; font-weight: 800; padding: 1px 8px; border-radius: 50px; margin-top: 4px; transition: var(--tr); }
.tab-card.lc .tc-badge { background: rgba(251,165,4,.1); color: #92400e; } .tab-card.tkt .tc-badge { background: rgba(22,163,74,.1); color: #14532d; }
.tab-card.lc.active .tc-badge { background: #FBA504; color: #fff; } .tab-card.tkt.active .tc-badge { background: #16a34a; color: #fff; }
.tc-arrow { font-size: 12px; color: var(--muted); position: relative; z-index: 1; transition: var(--tr); }
.tab-card.lc.active .tc-arrow { color: #FBA504; transform: rotate(90deg); } .tab-card.tkt.active .tc-arrow { color: #16a34a; transform: rotate(90deg); }

.lc-bar { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; background: #fff; padding: 10px 13px; border-radius: var(--rad); border: 1px solid var(--bdr); box-shadow: var(--shd); margin-bottom: 14px; }
.lc-btn { padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; border: 1.5px solid var(--bdr); background: #f8fafc; color: var(--muted); cursor: pointer; transition: var(--tr); display: inline-flex; align-items: center; gap: 5px; white-space: nowrap; }
.lc-btn:hover { border-color: var(--yellow); color: #92400e; background: #fffbef; }
.lc-btn.active { background: linear-gradient(135deg, #FBA504, #e8940a); color: #fff; border-color: #FBA504; box-shadow: 0 3px 10px rgba(251,165,4,.25); }
.lc-btn .nb { background: rgba(255,255,255,.3); color: #fff; font-size: 10px; padding: 1px 5px; border-radius: 50px; margin-left: 1px; }
.lc-btn:not(.active) .nb { background: #e4eaf0; color: var(--muted); }
.lc-sep { width: 1px; height: 22px; background: var(--bdr); flex-shrink: 0; }
.lc-srch { flex: 1; min-width: 140px; position: relative; }
.lc-srch i { position: absolute; left: 9px; top: 50%; transform: translateY(-50%); color: var(--muted); font-size: 11px; pointer-events: none; }
.lc-srch input { width: 100%; padding: 6px 9px 6px 26px; border: 1.5px solid var(--bdr); border-radius: 8px; font-size: 12px; outline: none; background: #f8fafc; font-family: inherit; transition: border .2s; box-sizing: border-box; }
.lc-srch input:focus { border-color: var(--yellow); background: #fff; }
.lc-nm-btn { padding: 7px 14px; border-radius: 8px; font-size: 12px; font-weight: 700; border: none; cursor: pointer; background: linear-gradient(135deg, #FBA504, #e8940a); color: #fff; box-shadow: 0 3px 10px rgba(251,165,4,.25); display: inline-flex; align-items: center; gap: 5px; transition: var(--tr); white-space: nowrap; }
.lc-nm-btn:hover { transform: translateY(-1px); box-shadow: 0 5px 14px rgba(251,165,4,.35); }

.conv-layout { display: grid; grid-template-columns: 290px 1fr; gap: 14px; height: calc(100vh - 310px); min-height: 470px; }
.sess-panel { background: #fff; border-radius: var(--rad); border: 1px solid var(--bdr); box-shadow: var(--shd); display: flex; flex-direction: column; overflow: hidden; }
.sess-hdr { padding: 11px 13px 9px; border-bottom: 1px solid var(--bdr); background: linear-gradient(135deg, #f8fafc, #fff); flex-shrink: 0; }
.sess-hdr-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 7px; }
.sess-hdr-title { font-size: 12px; font-weight: 800; color: var(--dark); display: flex; align-items: center; gap: 5px; }
.sess-hdr-title i { color: var(--yellow); }
.sess-cnt { background: linear-gradient(135deg, #FBA504, #e8940a); color: #fff; font-size: 10px; font-weight: 800; padding: 2px 8px; border-radius: 50px; }
.sess-search { position: relative; }
.sess-search i { position: absolute; left: 9px; top: 50%; transform: translateY(-50%); color: var(--muted); font-size: 11px; pointer-events: none; }
.sess-search input { width: 100%; padding: 6px 9px 6px 26px; border: 1.5px solid var(--bdr); border-radius: 8px; font-size: 12px; outline: none; background: #f8fafc; font-family: inherit; transition: border .2s; box-sizing: border-box; }
.sess-search input:focus { border-color: var(--yellow); background: #fff; }
.sess-list { flex: 1; overflow-y: auto; padding: 6px; }
.sess-list::-webkit-scrollbar { width: 3px; } .sess-list::-webkit-scrollbar-thumb { background: #e4eaf0; border-radius: 3px; }
.sess-item { padding: 9px 10px; border-radius: 9px; cursor: pointer; border: 1.5px solid transparent; margin-bottom: 4px; background: #fafbfc; transition: var(--tr); }
.sess-item:hover { background: #f0f8ff; border-color: #c8e8f5; } .sess-item.active { background: #e8f6fd; border-color: var(--brand); } .sess-item.blocked { opacity: .55; }
.sess-r1 { display: flex; align-items: center; gap: 7px; margin-bottom: 4px; }
.sess-av { width: 30px; height: 30px; border-radius: 50%; flex-shrink: 0; overflow: hidden; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 800; color: #fff; background: linear-gradient(135deg, #25ABE1, #0e4f72); }
.sess-av img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; }
.sess-name { font-size: 12px; font-weight: 800; color: var(--dark); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.sess-email { font-size: 10px; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-top: 1px; }
.sess-time { font-size: 10px; color: #bbb; flex-shrink: 0; margin-left: auto; }
.sess-prev { font-size: 11px; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; padding-left: 37px; }
.sess-chips { display: flex; gap: 3px; flex-wrap: wrap; padding-left: 37px; margin-top: 3px; }
.chip-new { background: linear-gradient(135deg, #ef4444, #dc2626); color: #fff; font-size: 9px; font-weight: 800; padding: 1px 5px; border-radius: 50px; }
.chip-blocked { background: #fef3c7; color: #d97706; font-size: 9px; font-weight: 700; padding: 1px 5px; border-radius: 50px; }

.chat-win { background: #fff; border-radius: var(--rad); border: 1px solid var(--bdr); box-shadow: var(--shd); display: flex; flex-direction: column; overflow: hidden; }
.chat-empty { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; }
.chat-empty-ico { width: 68px; height: 68px; border-radius: 50%; background: rgba(37,171,225,.04); display: flex; align-items: center; justify-content: center; font-size: 30px; color: var(--brand); opacity: .22; }
.chat-hdr { padding: 10px 15px; border-bottom: 1px solid var(--bdr); display: flex; align-items: center; gap: 10px; background: linear-gradient(135deg, #f8fafc, #fff); flex-shrink: 0; }
.chat-hdr-av { width: 38px; height: 38px; border-radius: 50%; overflow: hidden; flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 800; color: #fff; background: linear-gradient(135deg, #25ABE1, #0e4f72); box-shadow: 0 0 0 3px rgba(37,171,225,.12); }
.chat-hdr-av img { width: 100%; height: 100%; object-fit: cover; }
.chat-hdr-name { font-size: 13px; font-weight: 900; color: var(--dark); }
.chat-hdr-sub { font-size: 11px; color: var(--muted); margin-top: 2px; display: flex; align-items: center; gap: 5px; flex-wrap: wrap; }
.online-dot { width: 7px; height: 7px; background: #4ade80; border-radius: 50%; box-shadow: 0 0 0 2px rgba(74,222,128,.2); }
.chat-hdr-acts { margin-left: auto; display: flex; gap: 5px; flex-shrink: 0; flex-wrap: wrap; }
.chat-msgs { flex: 1; overflow-y: auto; padding: 14px; display: flex; flex-direction: column; gap: 8px; background: #f8fafc; }
.chat-msgs::-webkit-scrollbar { width: 3px; } .chat-msgs::-webkit-scrollbar-thumb { background: #e4eaf0; border-radius: 3px; }
.msg-grp { display: flex; gap: 7px; max-width: 78%; }
.msg-grp.usr { align-self: flex-start; } .msg-grp.adm { align-self: flex-end; flex-direction: row-reverse; }
.msg-av { width: 26px; height: 26px; border-radius: 50%; flex-shrink: 0; overflow: hidden; align-self: flex-end; display: flex; align-items: center; justify-content: center; font-size: 10px; font-weight: 800; color: #fff; }
.msg-av.usr-av { background: linear-gradient(135deg, #25ABE1, #0e4f72); } .msg-av.adm-av { background: linear-gradient(135deg, #FBA504, #e8940a); }
.msg-av img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; }
.msg-body { display: flex; flex-direction: column; gap: 2px; min-width: 0; }
.msg-sender { font-size: 10px; color: var(--muted); font-weight: 700; padding: 0 3px; display:flex; align-items:center; gap:4px; flex-wrap:wrap; }
.msg-grp.adm .msg-sender { text-align: right; color: var(--yellow); justify-content:flex-end; }
.msg-role-badge { font-size: 9px; font-weight: 800; padding: 1px 6px; border-radius: 50px; display: inline-flex; align-items: center; gap: 2px; vertical-align: middle; flex-shrink:0; }
.msg-role-admin { background: linear-gradient(135deg,#FBA504,#e8940a); color:#fff; } .msg-role-user { background: linear-gradient(135deg,#25ABE1,#0e4f72); color:#fff; }
.tkt-role-badge { font-size: 9px; font-weight: 800; padding: 1px 6px; border-radius: 50px; display: inline-flex; align-items: center; gap: 2px; }
.tkt-role-admin { background:#fef3c7; color:#d97706; border:1px solid #fde68a; } .tkt-role-user { background:#e8f6fd; color:#0e4f72; border:1px solid #bae6fd; }
.tkm-role-badge { display:inline-flex; align-items:center; gap:4px; padding:3px 10px; border-radius:50px; font-size:11px; font-weight:700; }
.tkm-role-admin { background:#fef3c7; color:#d97706; border:1px solid #fde68a; } .tkm-role-user { background:#e8f6fd; color:#0e4f72; border:1px solid #bae6fd; }
.bubble { padding: 7px 11px; border-radius: 12px; font-size: 13px; line-height: 1.55; word-break: break-word; }
.bubble.usr { background: #fff; color: var(--dark); border: 1px solid var(--bdr); border-bottom-left-radius: 3px; box-shadow: 0 1px 4px rgba(0,0,0,.04); }
.bubble.adm { background: linear-gradient(135deg, #25ABE1, #0e4f72); color: #fff; border-bottom-right-radius: 3px; box-shadow: 0 3px 10px rgba(37,171,225,.2); }
.msg-time { font-size: 9px; color: #bbb; padding: 0 3px; } .msg-grp.adm .msg-time { text-align: right; }
.typing-dots { display: inline-flex; gap: 3px; align-items: center; } .typing-dots span { width: 4px; height: 4px; background: var(--muted); border-radius: 50%; animation: tdot 1.2s infinite; }
.typing-dots span:nth-child(2){animation-delay:.2s;} .typing-dots span:nth-child(3){animation-delay:.4s;}
@keyframes tdot{0%,80%,100%{transform:scale(.8);opacity:.5}40%{transform:scale(1.2);opacity:1}} @keyframes spin{from{transform:rotate(0deg)}to{transform:rotate(360deg)}}
.reply-area { padding: 9px 11px; border-top: 1px solid var(--bdr); display: flex; gap: 7px; align-items: flex-end; background: #fff; flex-shrink: 0; }
.reply-area textarea { flex: 1; border: 1.5px solid var(--bdr); border-radius: 9px; padding: 7px 10px; font-size: 12px; resize: none; outline: none; min-height: 38px; max-height: 96px; font-family: inherit; line-height: 1.5; background: #f8fafc; transition: border .2s; }
.reply-area textarea:focus { border-color: var(--yellow); background: #fff; }
.send-btn { height: 38px; padding: 0 14px; border: none; border-radius: 9px; background: linear-gradient(135deg, #FBA504, #e8940a); color: #fff; font-size: 12px; font-weight: 700; cursor: pointer; flex-shrink: 0; display: flex; align-items: center; gap: 4px; transition: var(--tr); box-shadow: 0 3px 9px rgba(251,165,4,.25); }
.send-btn:hover:not(:disabled) { transform: translateY(-1px); box-shadow: 0 5px 13px rgba(251,165,4,.35); } .send-btn:disabled { opacity: .6; cursor: not-allowed; transform: none; }

.tkt-toolbar { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; background: #fff; padding: 11px 13px; border-radius: var(--rad); border: 1px solid var(--bdr); box-shadow: var(--shd); margin-bottom: 12px; }
.tkt-filters { display: flex; gap: 7px; flex-wrap: wrap; flex: 1; align-items: center; }
.tkt-sel,.tkt-inp { padding: 6px 10px; border: 1.5px solid var(--bdr); border-radius: 8px; font-size: 12px; outline: none; font-family: inherit; background: #f8fafc; transition: border .2s; }
.tkt-sel:focus,.tkt-inp:focus { border-color: var(--yellow); background: #fff; } .tkt-inp { min-width: 160px; }
.tkt-found { display: inline-flex; align-items: center; gap: 5px; background: linear-gradient(135deg, rgba(37,171,225,.08), rgba(14,79,114,.04)); border: 1.5px solid rgba(37,171,225,.2); border-radius: 8px; padding: 5px 12px; font-size: 12px; font-weight: 800; color: var(--dark); white-space: nowrap; flex-shrink: 0; }
.tkt-found i { color: var(--yellow); font-size: 12px; }
.tkt-view-toggle { display: flex; gap: 2px; background: #f4f8fb; padding: 3px; border-radius: 7px; border: 1px solid var(--bdr); }
.tkt-view-btn { padding: 5px 11px; border-radius: 5px; font-size: 11px; font-weight: 700; cursor: pointer; border: none; background: transparent; color: var(--muted); transition: var(--tr); white-space: nowrap; }
.tkt-view-btn.active { background: #fff; color: var(--dark); box-shadow: 0 1px 4px rgba(14,79,114,.08); } .tkt-view-btn.blk.active { background: linear-gradient(135deg, #ef4444, #dc2626); color: #fff; box-shadow: 0 2px 8px rgba(239,68,68,.2); }
.blk-banner { display: none; background: linear-gradient(135deg, #fef2f2, #fff5f5); border: 1px solid #fecaca; border-radius: 10px; padding: 10px 14px; margin-bottom: 12px; align-items: center; gap: 8px; }

.tkt-table-wrap { background: #fff; border-radius: var(--rad); border: 1px solid var(--bdr); box-shadow: var(--shd); overflow: hidden; }
.tkt-table { width: 100%; border-collapse: collapse; } .tkt-table td, .tkt-table th { white-space: nowrap !important; }
.tkt-table thead th { background: linear-gradient(135deg, #f8fafc, #f2f6fa); padding: 10px 12px; text-align: left; font-size: 10px; font-weight: 800; color: var(--dark); text-transform: uppercase; letter-spacing: .7px; border-bottom: 2px solid var(--bdr); }
.tkt-table tbody tr { border-bottom: 1px solid #f5f8fa; cursor: pointer; transition: var(--tr); } .tkt-table tbody tr:hover { background: #f8fcff; }
.tkt-table tbody tr.unread { background: #fffbf0; } .tkt-table tbody tr.unread:hover { background: #fff7e0; } .tkt-table tbody tr.blocked-row { background: #fef8f8; opacity: .85; }
.tkt-table td { padding: 10px 12px; font-size: 12px; color: var(--dark); vertical-align: middle; }
.tkt-user-cell { display: flex; align-items: center; gap: 8px; }
.tkt-user-av { width: 30px; height: 30px; border-radius: 50%; flex-shrink: 0; overflow: hidden; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 800; color: #fff; background: linear-gradient(135deg, #25ABE1, #0e4f72); }
.tkt-user-av img { width: 100%; height: 100%; object-fit: cover; }
.tkt-user-name { font-size: 12px; font-weight: 700; color: var(--dark); line-height: 1.2; white-space: nowrap; } .tkt-user-email { font-size: 10px; color: var(--muted); white-space: nowrap; }
.tkt-user-ip { font-size: 10px; color: var(--brand); display: flex; align-items: center; gap: 2px; margin-top: 1px; white-space: nowrap; }
.tkt-num { font-size: 10px; font-weight: 800; background: rgba(37,171,225,.09); color: var(--brand); padding: 2px 7px; border-radius: 50px; }
.badge-pri,.badge-stat { display: inline-flex; align-items: center; gap: 2px; padding: 2px 7px; border-radius: 50px; font-size: 10px; font-weight: 700; }
.pri-low { background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0; } .pri-medium { background:#fffbeb;color:#d97706;border:1px solid #fde68a; } .pri-high { background:#fff4e0;color:#ea580c;border:1px solid #fed7aa; } .pri-urgent { background:#fef2f2;color:#dc3545;border:1px solid #fecaca; }
.stat-open { background:#e8f6fd;color:#25ABE1;border:1px solid #bae6fd; } .stat-in_progress { background:#fffbeb;color:#FBA504;border:1px solid #fde68a; } .stat-resolved { background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0; } .stat-closed { background:#f1f5f9;color:#6c757d;border:1px solid #e2e8f0; }
.unread-dot { width: 6px; height: 6px; background: #ef4444; border-radius: 50%; display: inline-block; box-shadow: 0 0 0 2px rgba(239,68,68,.2); }
.stat-sel { padding: 3px 7px; border: 1.5px solid var(--bdr); border-radius: 6px; font-size: 11px; outline: none; font-family: inherit; background: #fff; cursor: pointer; transition: border .2s; } .stat-sel:focus { border-color: var(--yellow); }

.cm-overlay { display: none; position: fixed; inset: 0; z-index: 9998; background: rgba(8,40,62,.65); backdrop-filter: blur(7px); align-items: center; justify-content: center; padding: 16px; } .cm-overlay.active { display: flex; animation: fadeIn .2s ease; }
@keyframes fadeIn{from{opacity:0}to{opacity:1}}
.cm-modal { background: #fff; border-radius: 18px; width: 100%; max-width: 640px; max-height: 92vh; overflow-y: auto; box-shadow: 0 40px 100px rgba(0,0,0,.22); animation: popIn .3s cubic-bezier(.175,.885,.32,1.275); scrollbar-width: thin; } .cm-modal::-webkit-scrollbar { width: 4px; } .cm-modal::-webkit-scrollbar-thumb { background: #e4eaf0; border-radius: 8px; }
@keyframes popIn{from{opacity:0;transform:scale(.88) translateY(18px)}to{opacity:1;transform:scale(1) translateY(0)}}
.cm-mhdr { padding: 16px 20px 13px; border-bottom: 1px solid #f0f4f8; display: flex; align-items: center; gap: 10px; border-radius: 18px 18px 0 0; background: linear-gradient(135deg, #f8fafc, #fff); } .cm-mbody { padding: 14px 20px; } .cm-mftr { padding: 0 20px 16px; display: flex; gap: 7px; }
.cm-mlbl { font-size: 11px; font-weight: 700; color: var(--dark); display: flex; align-items: center; gap: 4px; margin-bottom: 4px; } .cm-mlbl i { color: var(--brand); }
.cm-minp,.cm-msel,.cm-mta { width: 100%; padding: 8px 11px; border: 1.5px solid var(--bdr); border-radius: 8px; font-size: 12px; outline: none; font-family: inherit; background: #f8fafc; transition: border .2s; box-sizing: border-box; } .cm-minp:focus,.cm-msel:focus,.cm-mta:focus { border-color: var(--yellow); background: #fff; } .cm-mta { resize: vertical; }
.tkm-hdr { padding: 16px 20px 13px; border-bottom: 1px solid #f0f4f8; display: flex; align-items: center; gap: 10px; background: linear-gradient(135deg, #f8fafc, #fff); border-radius: 18px 18px 0 0; position: sticky; top: 0; z-index: 2; overflow: hidden; } .tkm-hdr::before { content:''; position:absolute; left:0; top:15%; bottom:15%; width:4px; border-radius:0 4px 4px 0; background:linear-gradient(180deg,#FBA504,#e8940a); }
.tkm-icon { width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg,rgba(251,165,4,.12),rgba(232,148,10,.06)); display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
.tkm-title { font-size: 14px; font-weight: 900; color: var(--dark); } .tkm-sub { font-size: 11px; color: var(--muted); margin-top: 2px; font-weight: 600; }
.tkm-user-row { display: flex; align-items: center; gap: 10px; padding: 12px 20px; border-bottom: 1px solid #f0f4f8; background: linear-gradient(135deg, #f8fbff, #fff); }
.tkm-user-av { width: 42px; height: 42px; border-radius: 50%; flex-shrink: 0; overflow: hidden; display: flex; align-items: center; justify-content: center; font-size: 15px; font-weight: 800; color: #fff; background: linear-gradient(135deg, #25ABE1, #0e4f72); box-shadow: 0 0 0 3px rgba(37,171,225,.12); } .tkm-user-av img { width: 100%; height: 100%; object-fit: cover; }
.tkm-user-name { font-size: 13px; font-weight: 800; color: var(--dark); } .tkm-user-email { font-size: 11px; color: var(--muted); margin-top: 2px; display: flex; align-items: center; gap: 4px; } .tkm-user-ip { font-size: 11px; color: var(--brand); margin-top: 2px; display: flex; align-items: center; gap: 4px; }
.tkm-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; padding: 12px 20px 6px; } .tkm-cell { background: #f8fafc; border-radius: 9px; padding: 9px 11px; border: 1px solid var(--bdr); }
.tkm-cell-lbl { font-size: 9px; font-weight: 800; color: var(--muted); text-transform: uppercase; letter-spacing: .8px; margin-bottom: 3px; display: flex; align-items: center; gap: 3px; } .tkm-cell-lbl i { font-size: 10px; color: var(--brand); } .tkm-cell-val { font-size: 12px; font-weight: 700; color: var(--dark); }
.tkm-section { padding: 0 20px 12px; } .tkm-sec-label { font-size: 10px; font-weight: 800; color: var(--brand); text-transform: uppercase; letter-spacing: 1px; margin: 11px 0 5px; display: flex; align-items: center; gap: 4px; padding-bottom: 5px; border-bottom: 1.5px dashed rgba(37,171,225,.18); }
.tkm-msg-box { background: #f8fafc; border-radius: 9px; padding: 10px 12px; font-size: 12px; line-height: 1.7; color: #333; border: 1px solid var(--bdr); min-height: 52px; white-space: pre-wrap; } .tkm-reply-prev { background: linear-gradient(135deg, #e8f6fd, #f0f8ff); border-radius: 9px; padding: 10px 12px; font-size: 12px; line-height: 1.7; color: var(--dark); border: 1px solid #bae6fd; min-height: 40px; }
.tkm-reply-input { width: 100%; padding: 9px 11px; border: 1.5px solid var(--bdr); border-radius: 9px; font-size: 12px; resize: vertical; outline: none; font-family: inherit; line-height: 1.6; background: #fafbfc; transition: border .2s; box-sizing: border-box; min-height: 72px; } .tkm-reply-input:focus { border-color: var(--yellow); background: #fff; }
.tkm-footer { padding: 10px 20px 16px; display: flex; gap: 7px; border-top: 1px solid #f0f4f8; background: #fafbfc; }
.desk-only-btn { display: inline-flex; }

#mobChatOverlay { display: none; position: fixed; inset: 0; z-index: 9990; background: #fff; flex-direction: column; } #mobChatOverlay.mob-active { display: flex; }
.mob-hdr { display: flex; align-items: center; gap: 10px; padding: 11px 14px; border-bottom: 1px solid var(--bdr); background: linear-gradient(135deg, #f8fafc, #fff); flex-shrink: 0; } .mob-back { width: 34px; height: 34px; border-radius: 50%; background: #f0f4f8; border: 1.5px solid var(--bdr); display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 14px; color: var(--dark); flex-shrink: 0; transition: var(--tr); } .mob-back:hover { background: #e8f6fd; border-color: var(--brand); color: var(--brand); } .mob-av { width: 36px; height: 36px; border-radius: 50%; overflow: hidden; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800; color: #fff; background: linear-gradient(135deg, #25ABE1, #0e4f72); flex-shrink: 0; } .mob-av img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; }

@media(max-width:768px) {
    .desk-only-btn { display: none !important; }
    .sc-grid { grid-template-columns: repeat(3,1fr); gap: 7px; }
    .tab-card-row { grid-template-columns: 1fr 1fr; gap: 8px; }
    .tab-card { padding: 14px 10px; flex-direction: column; align-items: center; justify-content: center; text-align: center; position: relative; }
    .tab-card .tc-ico { width: 44px; height: 44px; font-size: 20px; margin: 0 auto 8px auto; }
    .tc-info { width: 100%; margin: 0; } .tc-title { font-size: 13px; margin-bottom: 4px; } .tc-sub { display: none; } .tc-badge { display: inline-block; margin: 0; white-space: normal; line-height: 1.3; font-size: 10px; padding: 2px 8px; } .tc-arrow { display: none; }
    .lc-bar { flex-wrap: nowrap; padding: 8px 10px; gap: 8px; } .lc-btn { display: none; } .lc-sep { display: none; } .lc-srch { display: none; }
    .mob-lc-filter { display: flex; flex: 1; min-width: 0; } .mob-lc-filter select { width: 100%; padding: 7px 10px; border: 1.5px solid var(--bdr); border-radius: 8px; font-size: 13px; font-weight: 700; color: var(--dark); background: #f8fafc; outline: none; font-family: inherit; transition: border .2s; } .mob-lc-filter select:focus { border-color: var(--yellow); background: #fff; }
    .conv-layout { grid-template-columns: 1fr; height: auto; } .sess-panel { height: auto; min-height: 280px; max-height: 65vh; } .chat-win { display: none !important; }
    .tkt-toolbar { flex-direction: column; align-items: stretch; gap: 7px; padding: 10px 12px; } .tkt-filters { display: none; } .mob-tkt-r1, .mob-tkt-r2, .mob-tkt-r3 { display: flex; } .mob-tkt-r1 { align-items: center; gap: 7px; flex-wrap: nowrap; } .mob-tkt-r2 { gap: 7px; } .mob-tkt-r3 { gap: 7px; align-items: center; } .mob-tkt-r2 select, .mob-tkt-r3 input { flex: 1; min-width: 0; } .tkt-view-toggle { display: none; } .mob-view-toggle { display: flex; gap: 2px; background: #f4f8fb; padding: 3px; border-radius: 7px; border: 1px solid var(--bdr); } .mob-view-btn { padding: 5px 10px; border-radius: 5px; font-size: 11px; font-weight: 700; cursor: pointer; border: none; background: transparent; color: var(--muted); transition: var(--tr); white-space: nowrap; } .mob-view-btn.active { background: #fff; color: var(--dark); box-shadow: 0 1px 4px rgba(14,79,114,.08); } .mob-view-btn.blk.active { background: linear-gradient(135deg, #ef4444, #dc2626); color: #fff; }
    .tkt-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; width: 100%; } .tkt-table { min-width: 900px; }
    .tkm-grid { grid-template-columns: 1fr; } .tkm-user-row { flex-wrap: wrap; gap: 8px; }
}
@media(max-width:600px) { .sc-grid { grid-template-columns: repeat(2,1fr); gap: 6px; } .sc { padding: 9px 11px; gap: 9px; } .sc-ico { width: 32px; height: 32px; font-size: 14px; } .sc-val { font-size: 17px; } }
@media(max-width:480px) { .sc-grid { grid-template-columns: repeat(2,1fr); gap: 6px; } .sc-val { font-size: 15px; } .sc-lbl { font-size: 9.5px; } }
@media(min-width:769px) { .mob-lc-filter { display: none; } .mob-tkt-r1, .mob-tkt-r2, .mob-tkt-r3 { display: none; } .mob-view-toggle { display: none; } #mobChatOverlay { display: none !important; } }

#cmToastContainer { position: fixed; bottom: 28px; right: 28px; left: auto; z-index: 9999999; pointer-events: none; display: flex; flex-direction: column; gap: 10px; align-items: flex-end; max-width: 380px; width: calc(100vw - 56px); }
.cm-toast { display: flex; align-items: center; gap: 0; padding: 14px 16px 14px 0; border-radius: 12px; font-size: 14px; font-weight: 600; color: #1a2533; background: #ffffff; box-shadow: 0 4px 24px rgba(0,0,0,.13), 0 1px 6px rgba(0,0,0,.07); pointer-events: auto; animation: cmToastIn .38s cubic-bezier(.34,1.56,.64,1) both; min-width: 260px; max-width: 380px; width: 100%; position: relative; border: 1.5px solid #e4eaf2; overflow: hidden; }
.cm-toast::before { content:''; display:block; width:5px; position:absolute; left:0; top:0; bottom:0; border-radius:12px 0 0 12px; } .cm-toast-inner { display:flex; align-items:center; gap:11px; flex:1; padding-left:17px; } .cm-toast-icon-wrap { width:34px; height:34px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:16px; flex-shrink:0; } .cm-toast-text { flex:1; font-size:13.5px; font-weight:600; color:#1a2533; line-height:1.45; white-space:normal; word-break:break-word; } .cm-toast-close { background:none; border:none; cursor:pointer; color:#a0aec0; font-size:15px; padding:4px 8px 4px 4px; line-height:1; display:flex; align-items:center; justify-content:center; flex-shrink:0; border-radius:6px; transition:color .18s,background .18s; } .cm-toast-close:hover { color:#5a6a80; background:#f0f4f8; }
.cm-toast.cm-toast-success::before { background:#22c55e; } .cm-toast.cm-toast-success .cm-toast-icon-wrap { background:#dcfce7; color:#16a34a; } .cm-toast.cm-toast-danger::before { background:#ef4444; } .cm-toast.cm-toast-danger .cm-toast-icon-wrap { background:#fef2f2; color:#ef4444; } .cm-toast.cm-toast-info::before { background:#25ABE1; } .cm-toast.cm-toast-info .cm-toast-icon-wrap { background:#e8f6fd; color:#0e4f72; } .cm-toast.cm-toast-warning::before { background:#FBA504; } .cm-toast.cm-toast-warning .cm-toast-icon-wrap { background:#fff4e0; color:#b45309; } .cm-toast.cm-toast-hide { animation: cmToastOut .3s ease both; }
@keyframes cmToastIn { from{opacity:0;transform:translateX(60px) scale(.95);}to{opacity:1;transform:translateX(0) scale(1);} } @keyframes cmToastOut { from{opacity:1;transform:translateX(0) scale(1);}to{opacity:0;transform:translateX(30px) scale(.96);} }
@media(max-width:768px) { #cmToastContainer { right:16px; bottom:20px; max-width:320px; width:calc(100vw - 32px); } .cm-toast { min-width:0; max-width:320px; font-size:13px; } } @media(max-width:480px) { #cmToastContainer { right:10px; left:10px; bottom:14px; max-width:100%; width:auto; align-items:stretch; } .cm-toast { min-width:0; max-width:100%; font-size:13px; border-radius:10px; padding:12px 12px 12px 0; } .cm-toast-icon-wrap { width:30px; height:30px; font-size:14px; } }

.cm-user-search-wrap { position: relative; } .cm-user-search-input { width: 100%; padding: 8px 36px 8px 11px; border: 1.5px solid var(--bdr); border-radius: 8px; font-size: 12px; outline: none; font-family: inherit; background: #f8fafc; transition: border .2s; box-sizing: border-box; } .cm-user-search-input:focus { border-color: var(--yellow); background: #fff; } .cm-user-search-toggle { position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: var(--muted); font-size: 11px; padding: 3px; transition: transform .2s; display: flex; align-items: center; justify-content: center; } .cm-user-search-wrap.open .cm-user-search-toggle { transform: translateY(-50%) rotate(180deg); } .cm-user-dropdown { display: none; position: absolute; top: calc(100% + 4px); left: 0; right: 0; background: #fff; border: 1.5px solid var(--bdr); border-radius: 10px; overflow: hidden; box-shadow: 0 10px 36px rgba(0,0,0,.14); z-index: 9999; max-height: 220px; overflow-y: auto; animation: cmDropIn .18s ease both; } .cm-user-search-wrap.open .cm-user-dropdown { display: block; }
@keyframes cmDropIn { from{opacity:0;transform:translateY(-6px);}to{opacity:1;transform:translateY(0);} }
.cm-user-option { display: flex; align-items: center; gap: 9px; padding: 9px 12px; cursor: pointer; transition: background .15s; border-bottom: 1px solid #f0f4f8; } .cm-user-option:last-child { border-bottom: none; } .cm-user-option:hover { background: #f0f8ff; } .cm-user-option.selected { background: #e8f6fd; } .cm-user-option-av { width: 28px; height: 28px; border-radius: 50%; flex-shrink: 0; overflow: hidden; display: flex; align-items: center; justify-content: center; font-size: 10px; font-weight: 800; color: #fff; background: linear-gradient(135deg, #25ABE1, #0e4f72); } .cm-user-option-av img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; } .cm-user-option-info { flex: 1; min-width: 0; } .cm-user-option-name { font-size: 12px; font-weight: 700; color: var(--dark); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; } .cm-user-option-email { font-size: 10px; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; } .cm-user-option-role { font-size: 10px; font-weight: 700; padding: 1px 7px; border-radius: 50px; flex-shrink: 0; } .role-admin { background: #fef3c7; color: #d97706; } .role-user { background: #e8f6fd; color: #0e4f72; } .cm-user-no-results { padding: 14px 12px; text-align: center; font-size: 12px; color: var(--muted); }
</style>

<div id="cmToastContainer"></div>
<script>
var _cmToastTimer = null; var _cmCurrentToast = null;
function cmGetToastIcon(type) { if (type === 'success') return '<i class="bi bi-check-circle-fill"></i>'; if (type === 'danger') return '<i class="bi bi-x-circle-fill"></i>'; if (type === 'info') return '<i class="bi bi-info-circle-fill"></i>'; if (type === 'warning') return '<i class="bi bi-exclamation-triangle-fill"></i>'; return '<i class="bi bi-bell-fill"></i>'; }
function cmDismissToast() { if (!_cmCurrentToast) return; var t = _cmCurrentToast; _cmCurrentToast = null; if (_cmToastTimer) { clearTimeout(_cmToastTimer); _cmToastTimer = null; } t.classList.add('cm-toast-hide'); setTimeout(function() { if (t && t.parentNode) t.parentNode.removeChild(t); }, 350); }
function cmShowToast(message, type) { var container = document.getElementById('cmToastContainer'); if (!container) return; if (_cmCurrentToast) { if (_cmToastTimer) { clearTimeout(_cmToastTimer); _cmToastTimer = null; } var old = _cmCurrentToast; _cmCurrentToast = null; if (old && old.parentNode) old.parentNode.removeChild(old); } var resolvedType = type || 'success'; var toast = document.createElement('div'); toast.className = 'cm-toast cm-toast-' + resolvedType; toast.innerHTML = '<div class="cm-toast-inner"><div class="cm-toast-icon-wrap">' + cmGetToastIcon(resolvedType) + '</div><div class="cm-toast-text">' + message + '</div></div><button class="cm-toast-close" aria-label="Dismiss"><i class="bi bi-x-lg"></i></button>'; container.appendChild(toast); _cmCurrentToast = toast; toast.querySelector('.cm-toast-close').addEventListener('click', function() { cmDismissToast(); }); _cmToastTimer = setTimeout(function() { cmDismissToast(); }, 7000); }
function cmConfirm(message, onConfirm) { var overlay = document.createElement('div'); overlay.style.cssText = 'position:fixed;inset:0;z-index:9999998;background:rgba(14,79,114,.45);backdrop-filter:blur(5px);display:flex;align-items:center;justify-content:center;padding:16px;'; overlay.innerHTML = '<div style="background:#fff;border-radius:18px;padding:28px 24px;max-width:400px;width:100%;box-shadow:0 30px 80px rgba(0,0,0,.25);text-align:center;"><div style="width:50px;height:50px;border-radius:50%;background:#fef3c7;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;"><i class="bi bi-exclamation-triangle-fill" style="font-size:22px;color:#d97706;"></i></div><p style="font-size:14px;color:#374151;margin:0 0 22px;line-height:1.6;">' + message + '</p><div style="display:flex;gap:10px;justify-content:center;"><button id="cmCfmCancel" style="padding:10px 22px;background:#f4f7fb;border:1.5px solid #e4eaf2;border-radius:11px;font-size:14px;font-weight:700;cursor:pointer;color:#374151;">Cancel</button><button id="cmCfmOk" style="padding:10px 22px;background:linear-gradient(135deg,#ef4444,#dc2626);border:none;border-radius:11px;font-size:14px;font-weight:700;cursor:pointer;color:#fff;">Confirm</button></div></div>'; document.body.appendChild(overlay); overlay.querySelector('#cmCfmCancel').addEventListener('click', function() { overlay.remove(); }); overlay.querySelector('#cmCfmOk').addEventListener('click', function() { overlay.remove(); if(onConfirm) onConfirm(); }); overlay.addEventListener('click', function(e) { if(e.target === overlay) overlay.remove(); }); }
</script>

<div class="page-header">
    <div>
        <h1><i class="bi bi-chat-dots-fill" style="color:#FBA504;margin-right:8px;"></i>Chat Management</h1>
        <div class="breadcrumb"><a href="/admin/dashboard">Dashboard</a><i class="bi bi-chevron-right"></i> Chat Management</div>
    </div>
</div>

<?php if ($isAdmin): ?>
<div class="sc-grid">
    <a href="/admin/chat-management?tab=livechats" class="sc" style="--sc-clr:#25ABE1;--sc-bg:rgba(37,171,225,.1);" onclick="event.preventDefault();cmGoTab('livechats','all');">
        <div class="sc-ico"><i class="bi bi-chat-dots-fill"></i></div><div class="sc-content"><div class="sc-val" id="sc_totalChats"><?= number_format($totalSessions) ?></div><div class="sc-lbl">Total Live Chats</div></div>
    </a>
    <a href="/admin/chat-management?tab=livechats&filter=new" class="sc <?= $newChats > 0 ? 'has-alert' : '' ?>" style="--sc-clr:#FBA504;--sc-bg:rgba(251,165,4,.1);" onclick="event.preventDefault();cmGoTab('livechats','new');">
        <div class="sc-ico"><i class="bi bi-envelope-fill"></i></div><div class="sc-content"><div class="sc-val" id="sc_newChats"><?= number_format($newChats) ?></div><div class="sc-lbl">New Chats</div></div>
    </a>
    <a href="/admin/chat-management?tab=livechats&filter=blocked" class="sc <?= $blockedChats > 0 ? 'has-alert' : '' ?>" style="--sc-clr:#ef4444;--sc-bg:rgba(239,68,68,.1);" onclick="event.preventDefault();cmGoTab('livechats','blocked');">
        <div class="sc-ico"><i class="bi bi-shield-fill-x"></i></div><div class="sc-content"><div class="sc-val" id="sc_blockedChats"><?= number_format($blockedChats) ?></div><div class="sc-lbl">Block Chats</div></div>
    </a>
    <a href="/admin/chat-management?tab=tickets" class="sc" style="--sc-clr:#6366f1;--sc-bg:rgba(99,102,241,.1);" onclick="event.preventDefault();cmGoTab('tickets','all');">
        <div class="sc-ico"><i class="bi bi-ticket-perforated-fill"></i></div><div class="sc-content"><div class="sc-val"><?= number_format($totalTickets) ?></div><div class="sc-lbl">Total Tickets</div></div>
    </a>
    <a href="/admin/chat-management?tab=tickets&tkt_status=open" class="sc" style="--sc-clr:#25ABE1;--sc-bg:rgba(37,171,225,.1);" onclick="event.preventDefault();cmGoTab('tickets','open');">
        <div class="sc-ico"><i class="bi bi-folder2-open"></i></div><div class="sc-content"><div class="sc-val"><?= number_format($openTickets) ?></div><div class="sc-lbl">Open Tickets</div></div>
    </a>
    <a href="/admin/chat-management?tab=tickets" class="sc <?= $newTickets > 0 ? 'has-alert' : '' ?>" style="--sc-clr:#f59e0b;--sc-bg:rgba(245,158,11,.1);" onclick="event.preventDefault();cmGoTab('tickets','new_tkt');">
        <div class="sc-ico"><i class="bi bi-bell-fill"></i></div><div class="sc-content"><div class="sc-val" id="sc_newTickets"><?= number_format($newTickets) ?></div><div class="sc-lbl">New Tickets</div></div>
    </a>
    <a href="/admin/chat-management?tab=tickets&tkt_status=in_progress" class="sc" style="--sc-clr:#e8940a;--sc-bg:rgba(232,148,10,.1);" onclick="event.preventDefault();cmGoTab('tickets','in_progress');">
        <div class="sc-ico"><i class="bi bi-gear-wide-connected"></i></div><div class="sc-content"><div class="sc-val"><?= number_format($inProgressTickets) ?></div><div class="sc-lbl">In Progress</div></div>
    </a>
    <a href="/admin/chat-management?tab=tickets&tkt_status=resolved" class="sc" style="--sc-clr:#16a34a;--sc-bg:rgba(22,163,74,.1);" onclick="event.preventDefault();cmGoTab('tickets','resolved');">
        <div class="sc-ico"><i class="bi bi-check-circle-fill"></i></div><div class="sc-content"><div class="sc-val"><?= number_format($resolvedTickets) ?></div><div class="sc-lbl">Resolved</div></div>
    </a>
    <a href="/admin/chat-management?tab=tickets&tkt_status=closed" class="sc" style="--sc-clr:#6c757d;--sc-bg:rgba(108,117,125,.1);" onclick="event.preventDefault();cmGoTab('tickets','closed');">
        <div class="sc-ico"><i class="bi bi-x-circle-fill"></i></div><div class="sc-content"><div class="sc-val"><?= number_format($closedTickets) ?></div><div class="sc-lbl">Closed Tickets</div></div>
    </a>
    <a href="/admin/chat-management?tab=tickets&tkt_block=blocked" class="sc <?= $blockedTickets > 0 ? 'has-alert' : '' ?>" style="--sc-clr:#dc3545;--sc-bg:rgba(220,53,69,.1);" onclick="event.preventDefault();cmGoTab('tickets','blk_tkt');">
        <div class="sc-ico"><i class="bi bi-shield-fill-x"></i></div><div class="sc-content"><div class="sc-val" id="sc_blockedTickets"><?= number_format($blockedTickets) ?></div><div class="sc-lbl">Block Tickets</div></div>
    </a>
</div>
<?php endif; ?>

<div class="tab-card-row">
    <a href="/admin/chat-management?tab=livechats" class="tab-card lc <?= $activeTab==='livechats' ? 'active' : '' ?>" onclick="event.preventDefault();cmGoTab('livechats','all');">
        <div class="tc-ico"><i class="bi bi-chat-dots-fill"></i></div>
        <div class="tc-info">
            <div class="tc-title">Live Chats</div><div class="tc-sub">Real-time visitor conversations</div>
            <span class="tc-badge" id="tcBadgeLc"><?= $totalSessions ?> total <?= $isAdmin ? "&nbsp;·&nbsp; $newChats new" : "" ?></span>
        </div>
        <i class="bi bi-chevron-down tc-arrow"></i>
    </a>
    <a href="/admin/chat-management?tab=tickets" class="tab-card tkt <?= $activeTab==='tickets' ? 'active' : '' ?>" onclick="event.preventDefault();cmGoTab('tickets','all');">
        <div class="tc-ico"><i class="bi bi-ticket-perforated-fill"></i></div>
        <div class="tc-info">
            <div class="tc-title">Support Tickets</div><div class="tc-sub">Manage customer support requests</div>
            <span class="tc-badge" id="tcBadgeTkt"><?= $totalTickets ?> total <?= $isAdmin ? "&nbsp;·&nbsp; $openTickets open" : "" ?></span>
        </div>
        <i class="bi bi-chevron-down tc-arrow"></i>
    </a>
</div>

<div id="tabLivechats" style="display:<?= $activeTab==='livechats' ? 'block' : 'none' ?>;">
<div class="lc-bar">
    <?php if ($isAdmin): ?>
    <button id="lcBtnAll" class="lc-btn <?= $lcInitFilter==='all' ? 'active' : '' ?>" onclick="lcSetFilter('all')"><i class="bi bi-chat-dots-fill"></i> All Chats <span class="nb" id="lcBadgeAll"><?= $totalSessions ?></span></button>
    <button id="lcBtnNew" class="lc-btn <?= $lcInitFilter==='new' ? 'active' : '' ?>" onclick="lcSetFilter('new')"><i class="bi bi-envelope-fill"></i> New Chats <span class="nb" id="lcBadgeNew"><?= $newChats ?></span></button>
    <button id="lcBtnBlocked" class="lc-btn <?= $lcInitFilter==='blocked' ? 'active' : '' ?>" onclick="lcSetFilter('blocked')"><i class="bi bi-shield-fill-x"></i> Block History <span class="nb" id="lcBadgeBlocked"><?= $blockedChats ?></span></button>
    <div class="lc-sep"></div>
    <div class="lc-srch"><i class="bi bi-search"></i><input type="text" id="lcSearch" placeholder="Search name, email or IP..." oninput="lcDoSearch(this.value)"></div>
    <div class="lc-sep"></div>
    <div class="mob-lc-filter">
        <select id="lcMobSel" onchange="lcMobFilter(this.value)">
            <option value="all" <?= $lcInitFilter==='all'?'selected':'' ?>>💬 All Chats</option>
            <option value="new" <?= $lcInitFilter==='new'?'selected':'' ?>>📩 New Chats</option>
            <option value="blocked" <?= $lcInitFilter==='blocked'?'selected':'' ?>>🚫 Block History</option>
        </select>
    </div>
    <?php else: ?>
    <div style="flex:1; font-size:14px; font-weight:800; color:var(--dark);"><i class="bi bi-chat-dots-fill" style="color:var(--brand);"></i> Your Conversations</div>
    <?php endif; ?>
    <button onclick="openNewMsgModal()" class="lc-nm-btn"><i class="bi bi-plus-circle-fill"></i> New Message</button>
</div>

<div id="mobChatOverlay">
    <div class="mob-hdr">
        <button class="mob-back" onclick="closeMobChat()" title="Back"><i class="bi bi-arrow-left"></i></button>
        <div class="mob-av" id="mobAv">?</div>
        <div style="flex:1;min-width:0;">
            <div style="font-size:13px;font-weight:800;color:var(--dark);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" id="mobName">—</div>
            <div style="font-size:11px;color:var(--muted);margin-top:1px;" id="mobSub"></div>
        </div>
        <div style="display:flex;gap:5px;flex-shrink:0;">
            <?php if ($isAdmin): ?>
            <button id="mobBlockBtn" onclick="toggleBlock()" style="font-size:11px;padding:4px 10px;background:#fde8e8;color:#dc3545;border:1.5px solid #f5c6cb;border-radius:8px;cursor:pointer;font-weight:700;"><i class="bi bi-shield-slash"></i></button>
            <button onclick="deleteChat()" style="font-size:11px;padding:4px 10px;background:#fde8e8;color:#dc3545;border:1.5px solid #f5c6cb;border-radius:8px;cursor:pointer;font-weight:700;"><i class="bi bi-trash3"></i></button>
            <?php endif; ?>
        </div>
    </div>
    <div class="chat-msgs" id="mobMsgs" style="flex:1;overflow-y:auto;padding:12px;display:flex;flex-direction:column;gap:8px;background:#f8fafc;"></div>
    <div id="mobTyping" style="display:none;padding:5px 14px;font-size:12px;color:#6c757d;background:#f8fafc;border-top:1px solid #f0f0f0;">
        <span class="typing-dots"><span></span><span></span><span></span></span>
        <span style="margin-left:5px;"><?= $isAdmin ? 'User' : 'Admin' ?> is typing...</span>
    </div>
    <div class="reply-area" style="flex-shrink:0;">
        <textarea id="mobReply" placeholder="Type your reply… (Ctrl+Enter to send)" oninput="sendTyping()" onkeydown="if(event.ctrlKey&&event.key==='Enter')sendReply()" style="flex:1;border:1.5px solid var(--bdr);border-radius:9px;padding:7px 10px;font-size:13px;resize:none;outline:none;min-height:42px;max-height:100px;font-family:inherit;background:#f8fafc;transition:border .2s;"></textarea>
        <button class="send-btn" onclick="sendReply()"><i class="bi bi-send-fill"></i> Send</button>
    </div>
</div>

<div class="conv-layout">
    <div class="sess-panel">
        <div class="sess-hdr">
            <div class="sess-hdr-top">
                <div class="sess-hdr-title"><i class="bi bi-people-fill"></i> Live Chats</div>
                <span class="sess-cnt" id="sessCountBadge"><?= $totalSessions ?></span>
            </div>
            <div class="sess-search"><i class="bi bi-search"></i><input type="text" id="sessSearchInner" placeholder="Quick search..." oninput="lcDoSearch(this.value)"></div>
        </div>
        <div class="sess-list" id="sessList">
            <div style="text-align:center;padding:36px;color:#ccc;"><i class="bi bi-arrow-clockwise" style="font-size:24px;display:block;margin-bottom:8px;animation:spin 1s linear infinite;"></i> Loading...</div>
        </div>
    </div>

    <div class="chat-win" id="chatWin">
        <div class="chat-empty" id="chatEmpty">
            <div class="chat-empty-ico"><i class="bi bi-chat-square-dots-fill"></i></div>
            <div style="font-size:14px;font-weight:800;color:#0e4f72;opacity:.32;">Select a Live Chat</div>
            <div style="font-size:12px;color:#bbb;">Click a conversation from the left panel</div>
        </div>
        <div id="chatActive" style="display:none;flex-direction:column;flex:1;height:100%;overflow:hidden;">
            <div class="chat-hdr">
                <div class="chat-hdr-av" id="chatHdrAv">?</div>
                <div style="flex:1;min-width:0;">
                    <div class="chat-hdr-name" id="chatHdrName">—</div>
                    <div class="chat-hdr-sub"  id="chatHdrSub"></div>
                </div>
                <div class="chat-hdr-acts">
                    <?php if ($isAdmin): ?>
                    <button class="btn btn-sm" id="blockBtn" onclick="toggleBlock()" style="font-size:12px;padding:5px 10px;"><i class="bi bi-shield-slash"></i> Block</button>
                    <button class="btn btn-danger btn-sm" onclick="deleteChat()" style="font-size:12px;padding:5px 10px;"><i class="bi bi-trash3"></i> Delete</button>
                    <?php endif; ?>
                </div>
            </div>
            <div class="chat-msgs" id="chatMsgs">
                <div style="text-align:center;padding:24px;color:#bbb;font-size:13px;"><i class="bi bi-arrow-clockwise" style="animation:spin 1s linear infinite;"></i> Loading...</div>
            </div>
            <div id="typingBar" style="display:none;padding:5px 14px;font-size:12px;color:#6c757d;background:#f8fafc;border-top:1px solid #f0f0f0;">
                <span class="typing-dots"><span></span><span></span><span></span></span>
                <span style="margin-left:5px;"><?= $isAdmin ? 'User' : 'Admin' ?> is typing...</span>
            </div>
            <div class="reply-area">
                <textarea id="replyTxt" placeholder="Type your reply… (Ctrl+Enter to send)" oninput="sendTyping()" onkeydown="if(event.ctrlKey&&event.key==='Enter')sendReply()"></textarea>
                <button class="send-btn" id="sendBtn" onclick="sendReply()"><i class="bi bi-send-fill"></i> Send</button>
            </div>
        </div>
    </div>
</div>

<script>
var activeSid=0, lastMsgId=0, pollIv=null, allSess=[], isBlocked=false, isSending=false, typTmr=null;
var lcFilter='<?= $lcInitFilter ?>', lcSearchQ='';
var ADMIN_NAME = <?= json_encode($adminName) ?>;
var ADMIN_AV   = <?= json_encode($adminAvatarUrl) ?>;
var IS_ADMIN   = <?= $isAdmin ? 'true' : 'false' ?>;
var activeSessUserAv = ''; var activeSessName = ''; var activeSessRole = 'user';
var sessDataMap = {};

<?php if ($isAdmin): ?>
(function(){
    var map={all:'lcBtnAll',new:'lcBtnNew',blocked:'lcBtnBlocked'};
    Object.keys(map).forEach(function(k){ var b=document.getElementById(map[k]); if(b) b.classList.toggle('active', k===lcFilter); });
})();
<?php endif; ?>

loadSessions();
setInterval(function(){ loadSessions(); refreshStatCards(); }, 8000);

function cmGoTab(tab, sub){
    document.getElementById('tabLivechats').style.display = tab==='livechats' ? 'block' : 'none';
    document.getElementById('tabTickets').style.display   = tab==='tickets'   ? 'block' : 'none';
    document.querySelectorAll('.tab-card').forEach(function(c){ c.classList.remove('active'); });
    var tc = document.querySelector('.tab-card.'+tab); if(tc) tc.classList.add('active');
    if(tab==='livechats'){
        if(sub==='all'||sub==='new'||sub==='blocked') lcSetFilter(sub);
    } else if(tab==='tickets'){
        if(sub==='open'||sub==='in_progress'||sub==='resolved'||sub==='closed'){ var sel=document.getElementById('tktStatus'); if(sel){sel.value=sub; loadTickets();} } 
        else if(sub==='blk_tkt'){ setView('blocked'); } 
        else if(sub==='new_tkt'){ var sel2=document.getElementById('tktStatus'); if(sel2){sel2.value=''; loadTickets();} } 
        else { loadTickets(); }
    }
}

function lcSetFilter(f){
    if (!IS_ADMIN) return;
    lcFilter=f;
    document.querySelectorAll('.lc-btn').forEach(function(b){ b.classList.remove('active'); });
    var map={all:'lcBtnAll',new:'lcBtnNew',blocked:'lcBtnBlocked'};
    var btn=document.getElementById(map[f]||'lcBtnAll'); if(btn) btn.classList.add('active');
    loadSessions();
}
function lcDoSearch(q){
    lcSearchQ=q;
    var a=document.getElementById('lcSearch'), b=document.getElementById('sessSearchInner');
    if(a&&a.value!==q) a.value=q; if(b&&b.value!==q) b.value=q;
    loadSessions();
}

function loadSessions(){
    var fd=new FormData(); fd.append('action','admin_sessions'); fd.append('filter', lcFilter); fd.append('search', lcSearchQ);
    fetch('/admin/chat-ajax',{method:'POST',body:fd}).then(function(r){ return r.json(); }).then(function(d){
        if(!d.ok){ var list=document.getElementById('sessList'); if(list) list.innerHTML='<div style="text-align:center;padding:36px;color:#ccc;">Unable to load sessions</div>'; return; }
        allSess=d.sessions;
        d.sessions.forEach(function(s){ sessDataMap[s.id] = { avatar: s.user_avatar||'', name: s.visitor_name||s.user_db_name||'User', role: s.user_role||'user' }; });
        renderSessions(d.sessions);
        var b=document.getElementById('sessCountBadge'); if(b) b.textContent=d.sessions.length;
        var ba=document.getElementById('lcBadgeAll'); if(ba&&lcFilter==='all') ba.textContent=d.sessions.length;
    }).catch(function(e){ console.error(e); });
}

function renderSessions(sessions){
    var list=document.getElementById('sessList');
    if(!sessions||sessions.length===0){
        var msg=lcFilter==='blocked'?'No blocked chats found':(lcFilter==='new'?'No new chats':'No live chats yet');
        list.innerHTML='<div style="text-align:center;padding:36px;color:#ccc;"><i class="bi bi-chat-slash" style="font-size:28px;display:block;margin-bottom:8px;opacity:.25;"></i>'+msg+'</div>';
        return;
    }
    var h='';
    sessions.forEach(function(s){
        var init=(s.visitor_name||'?').charAt(0).toUpperCase();
        var time=s.last_message_at?formatTime(s.last_message_at):'';
        var prev=escHtml((s.last_msg||'No messages').substring(0,55));
        var ac=s.id==activeSid?' active':'', bl=s.is_blocked==1?' blocked':'';
        var avHtml=s.user_avatar ?'<img src="'+escHtml(s.user_avatar)+'" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:50%;" onerror="this.style.display=\'none\';">' :'<span style="font-size:11px;font-weight:800;">'+init+'</span>';
        h+='<div class="sess-item'+ac+bl+'" onclick="openChat('+s.id+',\''+escAttr(s.visitor_name)+'\',\''+escAttr(s.visitor_email)+'\',\''+escAttr(s.visitor_ip||'')+'\','+s.is_blocked+',\''+escAttr(s.user_avatar||'')+'\')" id="sess_'+s.id+'">';
        h+='<div class="sess-r1"><div class="sess-av">'+avHtml+'</div>';
        h+='<div style="flex:1;min-width:0;"><div class="sess-name">'+escHtml(s.visitor_name||'Unknown')+'</div>';
        h+='<div class="sess-email">'+(s.visitor_email?'<i class="bi bi-envelope" style="font-size:9px;margin-right:2px;"></i>'+escHtml(s.visitor_email):'<i class="bi bi-wifi" style="font-size:9px;margin-right:2px;"></i>'+escHtml(s.visitor_ip||'Unknown'))+'</div></div>';
        h+='<div class="sess-time">'+time+'</div></div>';
        h+='<div class="sess-prev">'+prev+'</div>';
        h+='<div class="sess-chips">';
        if(s.unread_count>0 && IS_ADMIN) h+='<span class="chip-new">'+s.unread_count+' new</span>';
        if(s.is_blocked==1) h+='<span class="chip-blocked"><i class="bi bi-shield-fill"></i> Blocked</span>';
        h+='</div></div>';
    });
    list.innerHTML=h;
}

function openChat(id,name,email,ip,blocked,av){
    activeSid=id; isBlocked=blocked==1; lastMsgId=0;
    var sd = sessDataMap[id] || {};
    activeSessUserAv = sd.avatar || av || ''; activeSessName = sd.name || name || 'User'; activeSessRole = sd.role || 'user';
    var useAv = activeSessUserAv;
    if(pollIv){clearInterval(pollIv);pollIv=null;}

    if(isMobileView()){
        openMobChat(activeSessName, email, ip, isBlocked, useAv);
        loadMessages(); pollIv=setInterval(pollMessages,3000);
    } else {
        var avEl=document.getElementById('chatHdrAv'); avEl.innerHTML='';
        if(useAv){
            var img=document.createElement('img'); img.src=useAv; img.alt=activeSessName; img.style.cssText='width:100%;height:100%;object-fit:cover;';
            img.onerror=function(){avEl.textContent=activeSessName.charAt(0).toUpperCase();}; avEl.appendChild(img);
        } else { avEl.textContent=activeSessName.charAt(0).toUpperCase(); }
        document.getElementById('chatHdrName').textContent=activeSessName;
        document.getElementById('chatHdrSub').innerHTML='<span class="online-dot"></span>'+(email?'<i class="bi bi-envelope" style="font-size:11px;"></i> '+escHtml(email)+'&nbsp;&nbsp;':'')+(ip?'<i class="bi bi-wifi" style="font-size:11px;"></i> '+escHtml(ip):'');
        document.getElementById('chatEmpty').style.display='none';
        var ca=document.getElementById('chatActive'); ca.style.display='flex';
        updateBlockBtn();
        document.getElementById('chatMsgs').innerHTML='<div style="text-align:center;padding:24px;color:#bbb;font-size:13px;"><i class="bi bi-arrow-clockwise" style="animation:spin 1s linear infinite;"></i> Loading...</div>';
        loadMessages(); pollIv=setInterval(pollMessages,3000);
    }
    document.querySelectorAll('.sess-item').forEach(function(el){el.classList.remove('active');});
    var el=document.getElementById('sess_'+id); if(el)el.classList.add('active');
    if(!isBlocked){ var sc=document.getElementById('sc_newChats'); if(sc){ var card=sc.closest('.sc'); if(card) card.classList.remove('has-alert'); } }
}

function getMsgContainer(){ return isMobileView() ? document.getElementById('mobMsgs') : document.getElementById('chatMsgs'); }

function loadMessages(){
    var fd=new FormData(); fd.append('action','admin_get_messages'); fd.append('session_id',activeSid);
    fetch('/admin/chat-ajax',{method:'POST',body:fd}).then(function(r){ return r.json(); }).then(function(d){
        if(!d.ok) return;
        var c=getMsgContainer(); if(!c)return;
        c.innerHTML=''; lastMsgId=0;
        if(!d.messages||d.messages.length===0){
            c.innerHTML='<div style="text-align:center;padding:36px;color:#bbb;font-size:13px;"><i class="bi bi-chat-heart" style="font-size:28px;display:block;margin-bottom:10px;opacity:.2;"></i>No messages yet</div>';
            return;
        }
        d.messages.forEach(function(m){ appendMsg(m.message,m.sender,m.time,m.admin_name||'',m.admin_avatar||'',m.user_avatar||''); lastMsgId=Math.max(lastMsgId,m.id); });
        scrollBottom();
    }).catch(function(e){ console.error(e); });
}

// Optimized Polling with last_id
function pollMessages(){
    if(!activeSid)return;
    var fd=new FormData(); fd.append('action','admin_get_messages'); fd.append('session_id',activeSid); fd.append('last_id', lastMsgId);
    fetch('/admin/chat-ajax',{method:'POST',body:fd}).then(function(r){ return r.json(); }).then(function(d){
        if(!d.ok||!d.messages) return;
        d.messages.forEach(function(m){ if(m.id>lastMsgId){appendMsg(m.message,m.sender,m.time,m.admin_name||'',m.admin_avatar||'',m.user_avatar||'');lastMsgId=m.id;scrollBottom();} });
        var tbId = isMobileView() ? 'mobTyping' : 'typingBar';
        var tb=document.getElementById(tbId); 
        if(tb) tb.style.display = (IS_ADMIN ? d.user_typing : d.admin_typing) ? '' : 'none';
    }).catch(function(e){ console.error(e); });
}

function sendReply(){
    if(isSending)return;
    var inpId = isMobileView() ? 'mobReply' : 'replyTxt';
    var inp=document.getElementById(inpId); var msg = inp ? inp.value.trim() : '';
    if(!msg||!activeSid)return;
    isSending=true;
    var btnId = isMobileView() ? null : 'sendBtn'; var btn = btnId ? document.getElementById(btnId) : null;
    if(btn){btn.disabled=true;btn.innerHTML='<i class="bi bi-hourglass-split"></i>';}
    var fd=new FormData(); fd.append('action','admin_reply'); fd.append('session_id',activeSid); fd.append('message',msg);
    fetch('/admin/chat-ajax',{method:'POST',body:fd}).then(r=>r.json()).then(function(d){
        if(d.ok){
            // Optimistically append the message to the UI
            appendMsg(msg, IS_ADMIN ? 'admin' : 'user', d.time||nowTime(), d.admin_name||ADMIN_NAME, d.admin_avatar||ADMIN_AV, activeSessUserAv);
            if(inp)inp.value=''; scrollBottom(); 
        }
    }).finally(function(){
        isSending=false; if(btn){btn.disabled=false;btn.innerHTML='<i class="bi bi-send-fill"></i> Send';}
    });
}

function deleteChat(){
    cmConfirm('Delete this entire conversation? This cannot be undone.', function(){
        var fd=new FormData(); fd.append('action','delete_session'); fd.append('session_id',activeSid);
        fetch('/admin/chat-ajax',{method:'POST',body:fd}).then(r=>r.json()).then(function(d){
            if(d.ok){
                activeSid=0; activeSessUserAv=''; activeSessName=''; activeSessRole='user';
                if(pollIv){clearInterval(pollIv);pollIv=null;}
                closeMobChat(); document.getElementById('chatEmpty').style.display='flex'; document.getElementById('chatActive').style.display='none';
                loadSessions(); refreshStatCards(); cmShowToast('Conversation deleted successfully.','success');
            }
        });
    });
}

function sendTyping(){
    if(!activeSid)return; if(typTmr)clearTimeout(typTmr);
    var act = IS_ADMIN ? 'admin_typing' : 'user_typing';
    var stp = IS_ADMIN ? 'admin_stop_typing' : 'user_stop_typing';
    var fd=new FormData(); fd.append('action',act); fd.append('session_id',activeSid); fetch('/admin/chat-ajax',{method:'POST',body:fd});
    typTmr=setTimeout(function(){var fd2=new FormData();fd2.append('action',stp);fd2.append('session_id',activeSid);fetch('/admin/chat-ajax',{method:'POST',body:fd2});},2000);
}

// Updated AppendMsg to handle both avatars correctly
function appendMsg(text, sender, time, adminName, adminAvatarUrl, userAvatarUrl) {
    var c = getMsgContainer(); if (!c) return;
    var isAdm = (sender !== 'user');
    var wrap  = document.createElement('div');
    wrap.className = 'msg-grp ' + (isAdm ? 'adm' : 'usr');

    var dispName, imgSrc;
    if (isAdm) {
        dispName = adminName || 'Support'; 
        imgSrc = (adminAvatarUrl && adminAvatarUrl.length > 3) ? adminAvatarUrl : ADMIN_AV;
    } else {
        dispName = activeSessName || 'User'; 
        imgSrc = (userAvatarUrl && userAvatarUrl.length > 3) ? userAvatarUrl : activeSessUserAv;
    }
    var initial = (dispName || '?').charAt(0).toUpperCase();

    var avDiv = document.createElement('div'); avDiv.className = 'msg-av ' + (isAdm ? 'adm-av' : 'usr-av');
    if (imgSrc && imgSrc.length > 3) {
        var img = document.createElement('img'); img.src = imgSrc; img.alt = initial; img.style.cssText = 'width:100%;height:100%;object-fit:cover;border-radius:50%;';
        img.onerror = function(){ this.style.display='none'; avDiv.textContent=initial; }; avDiv.appendChild(img);
    } else { avDiv.textContent = initial; }

    var roleBadgeHtml;
    if (isAdm) { roleBadgeHtml = '<span class="msg-role-badge msg-role-admin"><i class="bi bi-shield-check" style="font-size:8px;"></i> Admin</span>'; } 
    else { var rd = (activeSessRole && activeSessRole !== 'user') ? escHtml(activeSessRole) : 'User'; roleBadgeHtml = '<span class="msg-role-badge msg-role-user"><i class="bi bi-person-fill" style="font-size:8px;"></i> '+rd+'</span>'; }
    var icon = isAdm ? '<i class="bi bi-headset" style="font-size:9px;"></i>' : '<i class="bi bi-person-fill" style="font-size:9px;"></i>';
    var bodyDiv = document.createElement('div'); bodyDiv.className = 'msg-body';
    bodyDiv.innerHTML = '<div class="msg-sender">' + icon + ' ' + escHtml(dispName) + ' ' + roleBadgeHtml + '</div><div class="bubble ' + (isAdm ? 'adm' : 'usr') + '">' + escHtml(text) + '</div><div class="msg-time">' + escHtml(time) + '</div>';
    wrap.appendChild(avDiv); wrap.appendChild(bodyDiv); c.appendChild(wrap);
}

function updateBlockBtn(){
    var btn=document.getElementById('blockBtn'); if(!btn)return;
    if(isBlocked){btn.innerHTML='<i class="bi bi-shield-check"></i> Unblock';btn.style.cssText='font-size:12px;padding:5px 10px;background:#fef3c7;color:#d97706;border:1.5px solid #fcd34d;border-radius:8px;cursor:pointer;';}
    else{btn.innerHTML='<i class="bi bi-shield-slash"></i> Block';btn.style.cssText='font-size:12px;padding:5px 10px;background:#fde8e8;color:#dc3545;border:1.5px solid #f5c6cb;border-radius:8px;cursor:pointer;';}
}

function toggleBlock(){
    var fd=new FormData(); fd.append('action','toggle_block'); fd.append('session_id',activeSid);
    fetch('/admin/chat-ajax',{method:'POST',body:fd}).then(r=>r.json()).then(function(d){
        if(d.ok){
            isBlocked=d.is_blocked==1;updateBlockBtn();loadSessions();refreshStatCards();
            var mbb=document.getElementById('mobBlockBtn');
            if(mbb){
                if(isBlocked){mbb.innerHTML='<i class="bi bi-shield-check"></i>';mbb.style.cssText='font-size:11px;padding:4px 10px;background:#fef3c7;color:#d97706;border:1.5px solid #fcd34d;border-radius:8px;cursor:pointer;font-weight:700;';}
                else{mbb.innerHTML='<i class="bi bi-shield-slash"></i>';mbb.style.cssText='font-size:11px;padding:4px 10px;background:#fde8e8;color:#dc3545;border:1.5px solid #f5c6cb;border-radius:8px;cursor:pointer;font-weight:700;';}
            }
        }
    });
}

function refreshStatCards(){
    if (!IS_ADMIN) return;
    var fd=new FormData(); fd.append('action','admin_stats');
    fetch('/admin/chat-ajax',{method:'POST',body:fd}).then(function(r){ return r.json(); }).then(function(d){
        if(!d) return;
        function setVal(id, val){var el=document.getElementById(id);if(el)el.textContent=val;}
        if(d.total_sessions!==undefined){ setVal('sc_totalChats', d.total_sessions); setVal('lcBadgeAll', d.total_sessions); setVal('sessCountBadge', d.total_sessions); }
        if(d.new_chats!==undefined){ setVal('sc_newChats', d.new_chats); setVal('lcBadgeNew', d.new_chats); var sc=document.getElementById('sc_newChats'); if(sc){var card=sc.closest('.sc');if(card){if(parseInt(d.new_chats)>0)card.classList.add('has-alert');else card.classList.remove('has-alert');}} }
        if(d.blocked_chats!==undefined){ setVal('sc_blockedChats', d.blocked_chats); setVal('lcBadgeBlocked', d.blocked_chats); var sc2=document.getElementById('sc_blockedChats'); if(sc2){var card2=sc2.closest('.sc');if(card2){if(parseInt(d.blocked_chats)>0)card2.classList.add('has-alert');else card2.classList.remove('has-alert');}} }
        if(d.new_tickets!==undefined){ setVal('sc_newTickets', d.new_tickets); var sc3=document.getElementById('sc_newTickets'); if(sc3){var card3=sc3.closest('.sc');if(card3){if(parseInt(d.new_tickets)>0)card3.classList.add('has-alert');else card3.classList.remove('has-alert');}} }
        if(d.blocked_tickets!==undefined){ setVal('sc_blockedTickets', d.blocked_tickets); var sc4=document.getElementById('sc_blockedTickets'); if(sc4){var card4=sc4.closest('.sc');if(card4){if(parseInt(d.blocked_tickets)>0)card4.classList.add('has-alert');else card4.classList.remove('has-alert');}} }
    }).catch(function(e){ console.error(e); });
}

function scrollBottom(){var m=getMsgContainer();if(m)m.scrollTop=m.scrollHeight;}
function nowTime(){var d=new Date();return String(d.getHours()).padStart(2,'0')+':'+String(d.getMinutes()).padStart(2,'0');}
function escHtml(s){return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');}
function escAttr(s){return String(s||'').replace(/'/g,"\\'");}
function formatTime(ts){var d=new Date(ts.replace(' ','T')),now=new Date(),diff=Math.floor((now-d)/60000);if(diff<1)return'Just now';if(diff<60)return diff+'m ago';if(diff<1440)return Math.floor(diff/60)+'h ago';return d.getDate()+'/'+(d.getMonth()+1);}

function lcMobFilter(val){
    lcSetFilter(val);
    var map={all:'lcBtnAll',new:'lcBtnNew',blocked:'lcBtnBlocked'};
    document.querySelectorAll('.lc-btn').forEach(function(b){b.classList.remove('active');});
    var btn=document.getElementById(map[val]); if(btn)btn.classList.add('active');
}
function isMobileView(){ return window.innerWidth <= 768; }

function openMobChat(name, email, ip, blocked, av){
    var overlay = document.getElementById('mobChatOverlay'); if(!overlay) return;
    var avEl = document.getElementById('mobAv'); avEl.innerHTML='';
    if(av){ var img=document.createElement('img'); img.src=av; img.alt=name; img.style.cssText='width:100%;height:100%;object-fit:cover;border-radius:50%;'; img.onerror=function(){avEl.textContent=(name||'?').charAt(0).toUpperCase();}; avEl.appendChild(img); } 
    else { avEl.textContent=(name||'?').charAt(0).toUpperCase(); }
    document.getElementById('mobName').textContent = name||'Unknown';
    document.getElementById('mobSub').innerHTML = '<span style="display:inline-block;width:6px;height:6px;background:#4ade80;border-radius:50%;margin-right:4px;vertical-align:middle;"></span>' + (email ? escHtml(email) : (ip ? escHtml(ip) : ''));
    var mbb = document.getElementById('mobBlockBtn');
    if(mbb && IS_ADMIN){
        if(blocked){ mbb.innerHTML='<i class="bi bi-shield-check"></i>'; mbb.style.cssText='font-size:11px;padding:4px 10px;background:#fef3c7;color:#d97706;border:1.5px solid #fcd34d;border-radius:8px;cursor:pointer;font-weight:700;'; } 
        else { mbb.innerHTML='<i class="bi bi-shield-slash"></i>'; mbb.style.cssText='font-size:11px;padding:4px 10px;background:#fde8e8;color:#dc3545;border:1.5px solid #f5c6cb;border-radius:8px;cursor:pointer;font-weight:700;'; }
    }
    document.getElementById('mobMsgs').innerHTML='<div style="text-align:center;padding:24px;color:#bbb;font-size:13px;"><i class="bi bi-arrow-clockwise" style="animation:spin 1s linear infinite;"></i> Loading...</div>';
    overlay.classList.add('mob-active'); document.body.style.overflow='hidden';
}

function closeMobChat(){
    var overlay = document.getElementById('mobChatOverlay'); if(overlay) overlay.classList.remove('mob-active');
    document.body.style.overflow=''; if(pollIv){ clearInterval(pollIv); pollIv=null; } activeSid=0; lastMsgId=0;
    document.querySelectorAll('.sess-item').forEach(function(el){el.classList.remove('active');});
}

function openNewMsgModal(){
    document.getElementById('newMsgTxt').value = '';
    if (IS_ADMIN) {
        document.getElementById('newMsgUser').value = '';
        document.getElementById('newMsgUserSearch').value = '';
        cmLoadUsers(function(){ cmRenderUserDropdown('newMsgUserWrap', 'newMsgUser', ''); });
    }
    document.getElementById('newMsgModal').classList.add('active');
}
function closeNewMsgModal(){document.getElementById('newMsgModal').classList.remove('active');}
function submitNewMsg(){
    var msg=document.getElementById('newMsgTxt').value.trim();
    var uid = IS_ADMIN ? document.getElementById('newMsgUser').value : 'admin';
    if(!uid||!msg){ cmShowToast('Please complete the form.','warning'); return; }
    
    var btn=document.getElementById('newMsgBtn'); btn.disabled=true; btn.innerHTML='<i class="bi bi-hourglass-split"></i> Sending...';
    var fd=new FormData(); fd.append('action','admin_send_to_user'); fd.append('user_id',uid); fd.append('message',msg);
    fetch('/admin/chat-ajax',{method:'POST',body:fd}).then(r=>r.json()).then(function(d){
        if(d.ok){
            closeNewMsgModal(); document.getElementById('newMsgTxt').value=''; loadSessions(); cmShowToast('Message sent.','success');
            if(d.session_id) openChat(d.session_id,'','','',0,'');
        } else { cmShowToast(d.error||'Failed to send message.','danger'); }
    }).finally(function(){btn.disabled=false;btn.innerHTML='<i class="bi bi-send-fill"></i> Send Message';});
}
</script>

<div id="newMsgModal" class="cm-overlay" onclick="if(event.target===this)closeNewMsgModal()">
    <div class="cm-modal" style="max-width:480px;">
        <div class="cm-mhdr">
            <div style="width:44px;height:44px;border-radius:12px;background:rgba(37,171,225,.1);color:#25ABE1;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;"><i class="bi bi-send-fill"></i></div>
            <div>
                <div style="font-size:15px;font-weight:900;color:#0e4f72;">New Message</div>
                <div style="font-size:11px;color:#6c757d;margin-top:2px;">Start a new conversation</div>
            </div>
            <button onclick="closeNewMsgModal()" style="margin-left:auto;background:#f0f4f8;border:1.5px solid #e4eaf0;width:32px;height:32px;border-radius:50%;cursor:pointer;font-size:12px;color:#6c757d;display:flex;align-items:center;justify-content:center;"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="cm-mbody">
            <div style="margin-bottom:12px;">
                <label class="cm-mlbl"><i class="bi bi-people-fill"></i><?= $isAdmin ? 'Select Recipient' : 'Send To' ?></label>
                <?php if ($isAdmin): ?>
                <input type="hidden" id="newMsgUser" value="">
                <div class="cm-user-search-wrap" id="newMsgUserWrap">
                    <input type="text" class="cm-user-search-input" id="newMsgUserSearch" placeholder="Search by name, email or role..." autocomplete="off" oninput="cmUserSearch('newMsgUserWrap','newMsgUser',this.value)" onfocus="cmUserOpen('newMsgUserWrap')">
                    <button type="button" class="cm-user-search-toggle" onclick="cmUserToggle('newMsgUserWrap')"><i class="bi bi-chevron-down"></i></button>
                    <div class="cm-user-dropdown" id="newMsgUserDropdown"><div class="cm-user-no-results">Loading users...</div></div>
                </div>
                <?php else: ?>
                <input type="hidden" id="newMsgUser" value="admin">
                <div class="cm-minp" style="background:#f0f4f8; color:#0e4f72; cursor:not-allowed; display:flex; align-items:center; gap:8px;">
                    <i class="bi bi-shield-fill-check" style="color:#FBA504;"></i> Administrator (Support Team)
                </div>
                <?php endif; ?>
            </div>
            <div>
                <label class="cm-mlbl"><i class="bi bi-chat-text-fill"></i>Message</label>
                <textarea id="newMsgTxt" class="cm-mta" rows="4" placeholder="Type your message here..."></textarea>
            </div>
        </div>
        <div class="cm-mftr">
            <button id="newMsgBtn" onclick="submitNewMsg()" class="btn btn-primary" style="flex:1;justify-content:center;padding:11px;background:linear-gradient(135deg,#FBA504,#e8940a);border:none;box-shadow:0 3px 10px rgba(251,165,4,.28);">
                <i class="bi bi-send-fill"></i> Send Message
            </button>
            <button onclick="closeNewMsgModal()" class="btn btn-light" style="padding:11px 16px;">Cancel</button>
        </div>
    </div>
</div>

</div><div id="tabTickets" style="display:<?= $activeTab==='tickets' ? 'block' : 'none' ?>;">
<div class="tkt-toolbar">
    <div class="tkt-filters">
        <?php if ($isAdmin): ?>
        <select id="tktStatus" class="tkt-sel" onchange="loadTickets()">
            <option value="">All Status</option>
            <option value="open"        <?= $tktInitStatus==='open'        ?'selected':'' ?>>Open</option>
            <option value="in_progress" <?= $tktInitStatus==='in_progress' ?'selected':'' ?>>In Progress</option>
            <option value="resolved"    <?= $tktInitStatus==='resolved'    ?'selected':'' ?>>Resolved</option>
            <option value="closed"      <?= $tktInitStatus==='closed'      ?'selected':'' ?>>Closed</option>
        </select>
        <select id="tktPri" class="tkt-sel" onchange="loadTickets()">
            <option value="">All Priority</option>
            <option value="urgent">🔴 Urgent</option>
            <option value="high">🟠 High</option>
            <option value="medium">🟡 Medium</option>
            <option value="low">🟢 Low</option>
        </select>
        <?php endif; ?>
        <input type="text" id="tktSearch" class="tkt-inp" placeholder="Search tickets..." oninput="loadTickets()">
        <span class="tkt-found" id="tktFoundBadge"><i class="bi bi-ticket-perforated-fill"></i> <span id="tktFoundNum">—</span> Found</span>
    </div>
    
    <?php if ($isAdmin): ?>
    <div class="tkt-view-toggle">
        <button id="btnNormal" class="tkt-view-btn <?= $tktInitBlock!=='blocked'?'active':'' ?>" onclick="setView('normal')"><i class="bi bi-list-ul"></i> All Tickets</button>
        <button id="btnBlocked" class="tkt-view-btn blk <?= $tktInitBlock==='blocked'?'active':'' ?>" onclick="setView('blocked')"><i class="bi bi-shield-fill-x"></i> Block History</button>
    </div>
    <button id="bulkDelBtn" onclick="bulkDelete()" class="btn btn-danger btn-sm desk-only-btn" style="display:none;white-space:nowrap;"><i class="bi bi-trash3"></i> <span id="selCount"></span></button>
    <?php endif; ?>
    
    <button onclick="openNewTicketModal()" class="btn btn-primary desk-only-btn" style="background:linear-gradient(135deg,#FBA504,#e8940a);border:none;box-shadow:0 3px 10px rgba(251,165,4,.28);white-space:nowrap;">
        <i class="bi bi-plus-circle-fill"></i> Add Ticket
    </button>

    <div class="mob-tkt-r1">
        <?php if ($isAdmin): ?>
        <div class="mob-view-toggle">
            <button class="mob-view-btn <?= $tktInitBlock!=='blocked'?'active':'' ?>" onclick="setView('normal');this.classList.add('active');this.nextElementSibling.classList.remove('active');"><i class="bi bi-list-ul"></i> All</button>
            <button class="mob-view-btn blk <?= $tktInitBlock==='blocked'?'active':'' ?>" onclick="setView('blocked');this.classList.add('active');this.previousElementSibling.classList.remove('active');"><i class="bi bi-shield-fill-x"></i> Blocked</button>
        </div>
        <?php endif; ?>
        <button onclick="openNewTicketModal()" class="btn btn-primary" style="margin-left:auto;background:linear-gradient(135deg,#FBA504,#e8940a);border:none;box-shadow:0 3px 10px rgba(251,165,4,.28);font-size:12px;padding:7px 12px;white-space:nowrap;"><i class="bi bi-plus-circle-fill"></i> Add Ticket</button>
    </div>
    
    <?php if ($isAdmin): ?>
    <div class="mob-tkt-r2">
        <select class="tkt-sel" onchange="document.getElementById('tktStatus').value=this.value;loadTickets();" style="flex:1;min-width:0;"><option value="">All Status</option><option value="open">Open</option><option value="in_progress">In Progress</option><option value="resolved">Resolved</option><option value="closed">Closed</option></select>
        <select class="tkt-sel" onchange="document.getElementById('tktPri').value=this.value;loadTickets();" style="flex:1;min-width:0;"><option value="">All Priority</option><option value="urgent">🔴 Urgent</option><option value="high">🟠 High</option><option value="medium">🟡 Medium</option><option value="low">🟢 Low</option></select>
    </div>
    <?php endif; ?>
    
    <div class="mob-tkt-r3">
        <input type="text" class="tkt-inp" placeholder="Search tickets..." oninput="document.getElementById('tktSearch').value=this.value;loadTickets();" style="flex:1;min-width:0;">
        <span class="tkt-found" style="flex-shrink:0;"><i class="bi bi-ticket-perforated-fill"></i> <span id="tktFoundNumMob">—</span></span>
    </div>
</div>

<div id="blockBanner" class="blk-banner" style="<?= $tktInitBlock==='blocked'?'display:flex;':'' ?>">
    <i class="bi bi-shield-fill-x" style="color:#dc3545;font-size:17px;"></i>
    <div>
        <div style="font-size:13px;font-weight:800;color:#dc3545;">Blocked Users History</div>
        <div style="font-size:12px;color:#6c757d;">Showing all tickets from blocked users. These users cannot submit new support tickets.</div>
    </div>
</div>

<div class="tkt-table-wrap">
    <table class="tkt-table">
        <thead>
            <tr>
                <?php if ($isAdmin): ?><th style="width:34px;"><input type="checkbox" id="selAll" onchange="toggleSelAll()" style="cursor:pointer;"></th><?php endif; ?>
                <th>#</th>
                <th>User</th>
                <th>Subject</th>
                <th>Category</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Date</th>
                <th style="width:120px;">Actions</th>
            </tr>
        </thead>
        <tbody id="tktTbody">
            <tr><td colspan="<?= $isAdmin ? 9 : 8 ?>" style="text-align:center;padding:40px;color:#bbb;"><i class="bi bi-arrow-clockwise" style="animation:spin 1s linear infinite;font-size:20px;display:block;margin-bottom:8px;"></i> Loading tickets...</td></tr>
        </tbody>
    </table>
</div>

<script>
var allTickets=[], selTickets=[], currentView='<?= $tktInitBlock==="blocked"?"blocked":"normal" ?>';

loadTickets();

function setView(v){
    currentView=v;
    if (IS_ADMIN) {
        document.getElementById('btnNormal').classList.toggle('active',v==='normal');
        document.getElementById('btnBlocked').classList.toggle('active',v==='blocked');
        var bb=document.getElementById('blockBanner');
        if(bb) bb.style.display=v==='blocked'?'flex':'none';
    }
    loadTickets();
}

function loadTickets(){
    var fd=new FormData();
    var action = IS_ADMIN ? 'admin_list' : 'my_tickets';
    fd.append('action', action);
    
    var search = document.getElementById('tktSearch').value;
    var status = IS_ADMIN ? document.getElementById('tktStatus').value : '';
    var pri    = IS_ADMIN ? document.getElementById('tktPri').value : '';

    if (IS_ADMIN) {
        fd.append('status',status); fd.append('priority',pri); fd.append('search',search); fd.append('block_filter',currentView==='blocked'?'blocked':'');
    }
    
    fetch('/admin/ticket-ajax',{method:'POST',body:fd}).then(function(r){ return r.json(); }).then(function(d){
        if(!d.ok) return;
        var tList = d.tickets || [];
        
        if (!IS_ADMIN && search) {
            tList = tList.filter(function(t) {
                var s = search.toLowerCase();
                return ((t.subject||'').toLowerCase().indexOf(s) !== -1 || (t.ticket_number||'').toLowerCase().indexOf(s) !== -1);
            });
        }
        
        allTickets = tList;
        var fn=document.getElementById('tktFoundNum'); if(fn) fn.textContent=allTickets.length;
        var fnm=document.getElementById('tktFoundNumMob'); if(fnm) fnm.textContent=allTickets.length;
        renderTable(allTickets);
    }).catch(function(e){ 
        console.error(e); var tbody=document.getElementById('tktTbody'); 
        if(tbody) tbody.innerHTML='<tr><td colspan="<?= $isAdmin ? 9 : 8 ?>" style="text-align:center;padding:40px;color:#bbb;">Error loading tickets</td></tr>'; 
    });
}

function renderTable(tickets){
    var tbody=document.getElementById('tktTbody');
    if(!tickets||tickets.length===0){
        tbody.innerHTML='<tr><td colspan="<?= $isAdmin ? 9 : 8 ?>" style="text-align:center;padding:48px;color:#bbb;"><i class="bi bi-ticket-detailed" style="font-size:38px;display:block;margin-bottom:12px;opacity:.13;"></i><div style="font-size:13px;font-weight:700;color:#0e4f72;opacity:.4;">No tickets found</div><div style="font-size:12px;color:#aaa;margin-top:4px;">Try adjusting your filters</div></td></tr>';
        return;
    }
    var priBadge={low:'badge-pri pri-low',medium:'badge-pri pri-medium',high:'badge-pri pri-high',urgent:'badge-pri pri-urgent'};
    var priIcon={low:'🟢',medium:'🟡',high:'🟠',urgent:'🔴'};
    var statMap={open:'Open',in_progress:'In Progress',resolved:'Resolved',closed:'Closed'};
    var h='';
    tickets.forEach(function(t){
        var isUnread=IS_ADMIN ? (t.is_read==0) : false; 
        var isBlockedT=t.is_blocked==1;
        var rowCls=isBlockedT?' blocked-row':(isUnread?' unread':'');
        var pri=t.priority||'medium', stat=t.status||'open';
        var init=(t.visitor_name||'?').charAt(0).toUpperCase();
        var avHtml=t.user_avatar ?'<img src="'+escHtml(t.user_avatar)+'" alt="" style="width:100%;height:100%;object-fit:cover;">' :init;
        
        h+='<tr class="'+rowCls+'" onclick="viewTicket('+t.id+')" data-id="'+t.id+'">';
        if (IS_ADMIN) {
            h+='<td onclick="event.stopPropagation()"><input type="checkbox" class="tkt-cb" value="'+t.id+'" onchange="updateSel()" style="cursor:pointer;"></td>';
        }
        h+='<td><div style="display:flex;align-items:center;gap:4px;"><span class="tkt-num">'+escHtml(t.ticket_number||'—')+'</span>'+(isUnread?'<span class="unread-dot"></span>':'')+(isBlockedT?'<i class="bi bi-shield-fill" style="color:#dc3545;font-size:10px;" title="Blocked"></i>':'')+'</div></td>';
        
        if (IS_ADMIN) {
            h+='<td><div class="tkt-user-cell"><div class="tkt-user-av">'+avHtml+'</div><div><div class="tkt-user-name">'+escHtml(t.visitor_name||'—')+'</div>';
            var tRole = (t.user_role||'user').toLowerCase(); var isAdminR = (tRole==='administrator'||tRole==='admin');
            h+='<div style="margin-top:2px;"><span class="tkt-role-badge '+(isAdminR?'tkt-role-admin':'tkt-role-user')+'"><i class="bi '+(isAdminR?'bi-shield-check':'bi-person-fill')+'" style="font-size:8px;"></i> '+(isAdminR?'Administrator':'User')+'</span></div>';
            h+='<div class="tkt-user-email">'+escHtml(t.visitor_email||'')+'</div>';
            if(t.visitor_ip) h+='<div class="tkt-user-ip"><i class="bi bi-wifi"></i>'+escHtml(t.visitor_ip)+'</div>';
            h+='</div></div></td>';
        } else {
            var myAvatarHtml = activeSessUserAv ? '<img src="'+activeSessUserAv+'" style="width:24px;height:24px;border-radius:50%;object-fit:cover;">' : '<div style="width:24px;height:24px;border-radius:50%;background:#25ABE1;color:#fff;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:bold;">'+init+'</div>';
            h+='<td><div style="display:flex;align-items:center;gap:8px;">'+myAvatarHtml+'<span style="font-weight:700;color:var(--dark);">You</span></div></td>';
        }
        
        var adminRepliedIndicator = (!IS_ADMIN && t.admin_reply) ? '<div style="font-size:10px;color:#16a34a;margin-top:2px;font-weight:700;"><i class="bi bi-reply-fill"></i> Support replied</div>' : '';

        h+='<td style="max-width:190px;"><div style="font-weight:'+(isUnread?'800':'600')+';white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:180px;" title="'+escHtml(t.subject||'')+'">'+escHtml((t.subject||'No subject').substring(0,42))+'</div>'+adminRepliedIndicator+'</td>';
        h+='<td><span style="background:#f0f4f8;color:#6c757d;padding:2px 8px;border-radius:50px;font-size:10px;font-weight:700;">'+escHtml(t.category||'—')+'</span></td>';
        h+='<td><span class="'+(priBadge[pri]||'badge-pri')+'">'+priIcon[pri]+' '+capitalize(pri)+'</span></td>';
        
        if (IS_ADMIN) {
            h+='<td onclick="event.stopPropagation()"><select onchange="changeStatus('+t.id+',this.value)" class="stat-sel">';
            ['open','in_progress','resolved','closed'].forEach(function(s){h+='<option value="'+s+'"'+(stat===s?' selected':'')+'>'+capitalize(s.replace('_',' '))+'</option>';});
            h+='</select></td>';
        } else {
            h+='<td><span class="stat-sel" style="display:inline-block; border:none; background:transparent; padding:0; cursor:default; font-weight:700;">'+statMap[stat]+'</span></td>';
        }
        
        h+='<td style="font-size:11px;color:#6c757d;white-space:nowrap;">'+fmtDate(t.created_at)+'</td>';
        h+='<td onclick="event.stopPropagation()" style="white-space:nowrap;">';
        h+='<button onclick="viewTicket('+t.id+')" class="btn btn-light btn-sm" title="View" style="margin-right:2px;padding:3px 7px;"><i class="bi bi-eye"></i></button>';
        if (IS_ADMIN) {
            if(isBlockedT){ h+='<button onclick="unblockUser('+t.id+')" class="btn btn-sm" style="background:#d1fae5;color:#16a34a;border:1px solid #a7f3d0;padding:3px 7px;margin-right:2px;" title="Unblock"><i class="bi bi-shield-check"></i></button>'; } 
            else { h+='<button onclick="blockUser('+t.id+')" class="btn btn-sm" style="background:#fef3c7;color:#d97706;border:1px solid #fde68a;padding:3px 7px;margin-right:2px;" title="Block"><i class="bi bi-shield-fill-x"></i></button>'; }
            h+='<button onclick="deleteTicket('+t.id+')" class="btn btn-danger btn-sm" title="Delete" style="padding:3px 7px;"><i class="bi bi-trash3"></i></button>';
        }
        h+='</td></tr>';
    });
    tbody.innerHTML=h;
}

function capitalize(s){return s?(s.charAt(0).toUpperCase()+s.slice(1)):s;}
function changeStatus(id,st){
    if(!IS_ADMIN) return;
    var fd=new FormData(); fd.append('action','admin_status'); fd.append('ticket_id',id); fd.append('status',st);
    fetch('/admin/ticket-ajax',{method:'POST',body:fd}).then(r=>r.json()).then(function(d){if(d.ok)loadTickets();});
}

function viewTicket(id){
    var t=allTickets.find(function(x){return x.id==id;}); if(!t)return;
    document.getElementById('vTktNum').textContent=t.ticket_number||'—';
    document.getElementById('vTktSubject').textContent=t.subject||'No subject';
    
    var avEl=document.getElementById('vTktUserAv'); avEl.innerHTML='';
    if (IS_ADMIN) {
        if(t.user_avatar){
            var im=document.createElement('img'); im.src=t.user_avatar; im.alt=t.visitor_name||'User'; im.style.cssText='width:100%;height:100%;object-fit:cover;';
            im.onerror=function(){avEl.textContent=(t.visitor_name||'?').charAt(0).toUpperCase();}; avEl.appendChild(im);
        } else { avEl.textContent=(t.visitor_name||'?').charAt(0).toUpperCase(); }
        document.getElementById('vTktUserName').textContent=t.visitor_name||'—';
        document.getElementById('vTktUserEmail').textContent=t.visitor_email||'—';
        document.getElementById('vTktUserIp').textContent=t.visitor_ip||'—';
        
        var rb = document.getElementById('vTktRoleBadge');
        if (rb) {
            var tRole = (t.user_role||'user').toLowerCase(); var isAdminRole = (tRole==='administrator'||tRole==='admin');
            rb.className = 'tkm-role-badge ' + (isAdminRole ? 'tkm-role-admin' : 'tkm-role-user');
            rb.innerHTML  = '<i class="bi '+(isAdminRole?'bi-shield-check':'bi-person-fill')+'"></i> ' + (isAdminRole ? 'Administrator' : 'User');
        }
        
        var bb=document.getElementById('vTktBlockBtn'); var bi=document.getElementById('vTktBlockInfo');
        if(t.is_blocked==1){
            bb.innerHTML='<i class="bi bi-shield-check"></i> Unblock User'; bb.style.cssText='background:linear-gradient(135deg,#d1fae5,#a7f3d0);color:#16a34a;border:1px solid #6ee7b7;border-radius:9px;padding:8px 14px;cursor:pointer;font-size:12px;font-weight:700;display:flex;align-items:center;gap:5px;';
            bb.onclick=function(){unblockUserFromModal();};
            if(t.blocked_by_name) bi.querySelector('span').textContent='Blocked by '+t.blocked_by_name+(t.blocked_at?' on '+fmtDate(t.blocked_at):'')+(t.blocked_reason?'. Reason: '+t.blocked_reason:'');
            bi.style.display='flex';
        } else {
            bb.innerHTML='<i class="bi bi-shield-fill-x"></i> Block User'; bb.style.cssText='background:linear-gradient(135deg,#fef3c7,#fde68a);color:#d97706;border:1px solid #fcd34d;border-radius:9px;padding:8px 14px;cursor:pointer;font-size:12px;font-weight:700;display:flex;align-items:center;gap:5px;';
            bb.onclick=function(){blockUserFromModal();}; bi.style.display='none';
        }
        
        document.getElementById('vTktStatSel').value=t.status||'open';
    } else {
        if(activeSessUserAv) {
            var im2=document.createElement('img'); im2.src=activeSessUserAv; im2.style.cssText='width:100%;height:100%;object-fit:cover;';
            avEl.appendChild(im2);
        } else {
            avEl.textContent='U';
        }
        document.getElementById('vTktUserName').textContent='You';
        document.getElementById('vTktUserEmail').textContent=t.visitor_email||'—';
        document.getElementById('vTktUserIp').textContent='Hidden';
        var rb = document.getElementById('vTktRoleBadge'); if(rb) rb.style.display='none';
        document.getElementById('vTktStat').innerHTML=getStatBadge(t.status);
    }
    
    document.getElementById('vTktCat').textContent=t.category||'—';
    document.getElementById('vTktDate').textContent=fmtDateFull(t.created_at);
    document.getElementById('vTktUpdated').textContent=t.updated_at?fmtDateFull(t.updated_at):'—';
    document.getElementById('vTktPri').innerHTML=getPriBadge(t.priority);
    
    if (IS_ADMIN) {
        document.getElementById('vTktStat').innerHTML=getStatBadge(t.status);
    }
    
    document.getElementById('vTktMsg').textContent=t.message||'—';
    document.getElementById('vTktReplyPrev').textContent=t.admin_reply||(IS_ADMIN?'No reply yet.':'Waiting for support response...');
    document.getElementById('vTktId').value=id;
    
    document.getElementById('vTktReplyInp').value=''; // Both Admin & User can reply now
    
    document.getElementById('viewTicketModal').classList.add('active');
    
    if (IS_ADMIN) {
        var fd=new FormData(); fd.append('action','admin_view'); fd.append('ticket_id',id);
        fetch('/admin/ticket-ajax',{method:'POST',body:fd});
        var sc=document.getElementById('sc_newTickets'); if(sc){var card=sc.closest('.sc');if(card)card.classList.remove('has-alert');}
    }
}

function getPriBadge(p){var m={low:'badge-pri pri-low',medium:'badge-pri pri-medium',high:'badge-pri pri-high',urgent:'badge-pri pri-urgent'};var ic={low:'🟢',medium:'🟡',high:'🟠',urgent:'🔴'};return'<span class="'+(m[p]||'badge-pri')+'\">'+(ic[p]||'')+' '+capitalize(p||'medium')+'</span>';}
function getStatBadge(s){var m={open:'badge-stat stat-open',in_progress:'badge-stat stat-in_progress',resolved:'badge-stat stat-resolved',closed:'badge-stat stat-closed'};return'<span class="'+(m[s]||'badge-stat')+'">'+capitalize((s||'open').replace('_',' '))+'</span>';}

function submitReply(){
    var id=document.getElementById('vTktId').value;
    var reply=document.getElementById('vTktReplyInp').value.trim();
    var st=IS_ADMIN ? document.getElementById('vTktStatSel').value : 'open';
    if(!reply){ cmShowToast('Please enter a reply.','warning'); return; }
    
    var btn=document.getElementById('vTktReplyBtn'); btn.disabled=true; btn.innerHTML='<i class="bi bi-hourglass-split"></i> Sending...';
    
    var fd=new FormData(); fd.append('action','admin_reply'); fd.append('ticket_id',id); fd.append('reply',reply); fd.append('status',st);
    fetch('/admin/ticket-ajax',{method:'POST',body:fd}).then(r=>r.json()).then(function(d){
        if(d.ok){ document.getElementById('viewTicketModal').classList.remove('active'); loadTickets(); cmShowToast('Reply sent successfully.','success'); } 
        else { cmShowToast(d.error||'Failed to send reply.','danger'); }
    }).finally(function(){btn.disabled=false;btn.innerHTML='<i class="bi bi-send-fill"></i> Send Reply';});
}

function blockUser(id){
    if(!IS_ADMIN) return;
    var reason=prompt('Reason for blocking this user (optional):',''); if(reason===null)return;
    var fd=new FormData(); fd.append('action','admin_block_user'); fd.append('ticket_id',id); fd.append('reason',reason||'Blocked by administrator');
    fetch('/admin/ticket-ajax',{method:'POST',body:fd}).then(r=>r.json()).then(function(d){
        if(d.ok){loadTickets();refreshStatCards();cmShowToast(d.message||'User blocked successfully.','info');} else{cmShowToast(d.error||'Failed to block user.','danger');}
    });
}
function unblockUser(id){
    if(!IS_ADMIN) return;
    cmConfirm('Unblock this user? They will be able to submit tickets again.', function(){
        var fd=new FormData(); fd.append('action','admin_unblock_user'); fd.append('ticket_id',id);
        fetch('/admin/ticket-ajax',{method:'POST',body:fd}).then(r=>r.json()).then(function(d){
            if(d.ok){loadTickets();refreshStatCards();cmShowToast('User unblocked successfully.','success');} else{cmShowToast(d.error||'Failed.','danger');}
        });
    });
}
function blockUserFromModal(){
    if(!IS_ADMIN) return;
    var id=document.getElementById('vTktId').value; var reason=prompt('Reason for blocking (optional):',''); if(reason===null)return;
    var fd=new FormData(); fd.append('action','admin_block_user'); fd.append('ticket_id',id); fd.append('reason',reason||'Blocked by administrator');
    fetch('/admin/ticket-ajax',{method:'POST',body:fd}).then(r=>r.json()).then(function(d){
        if(d.ok){document.getElementById('viewTicketModal').classList.remove('active');loadTickets();refreshStatCards();cmShowToast(d.message||'User blocked.','info');} else{cmShowToast(d.error||'Failed.','danger');}
    });
}
function unblockUserFromModal(){
    if(!IS_ADMIN) return;
    var id=document.getElementById('vTktId').value;
    cmConfirm('Unblock this user?', function(){
        var fd=new FormData(); fd.append('action','admin_unblock_user'); fd.append('ticket_id',id);
        fetch('/admin/ticket-ajax',{method:'POST',body:fd}).then(r=>r.json()).then(function(d){
            if(d.ok){document.getElementById('viewTicketModal').classList.remove('active');loadTickets();refreshStatCards();cmShowToast('User unblocked.','success');} else{cmShowToast(d.error||'Failed.','danger');}
        });
    });
}
function deleteTicket(id){
    if(!IS_ADMIN) return;
    cmConfirm('Delete this ticket permanently?', function(){
        var fd=new FormData(); fd.append('action','admin_delete'); fd.append('ticket_id',id);
        fetch('/admin/ticket-ajax',{method:'POST',body:fd}).then(r=>r.json()).then(function(d){ if(d.ok){loadTickets(); cmShowToast('Ticket deleted.','success');} });
    });
}
function toggleSelAll(){
    if(!IS_ADMIN) return;
    var checked=document.getElementById('selAll').checked;
    document.querySelectorAll('.tkt-cb').forEach(function(cb){cb.checked=checked;}); updateSel();
}
function updateSel(){
    if(!IS_ADMIN) return;
    selTickets=[]; document.querySelectorAll('.tkt-cb:checked').forEach(function(cb){selTickets.push(cb.value);});
    document.getElementById('bulkDelBtn').style.display=selTickets.length>0?'':'none';
    var sc=document.getElementById('selCount'); if(sc) sc.textContent=selTickets.length>0?'Delete '+selTickets.length+' selected':'';
}
function bulkDelete(){
    if(!IS_ADMIN || !selTickets.length) return;
    cmConfirm('Delete '+selTickets.length+' ticket(s)?', function(){
        var fd=new FormData(); fd.append('action','admin_bulk'); fd.append('ids',selTickets.join(','));
        fetch('/admin/ticket-ajax',{method:'POST',body:fd}).then(r=>r.json()).then(function(d){if(d.ok){loadTickets();cmShowToast('Tickets deleted.','success');}});
    });
}
function fmtDate(ts){if(!ts)return'—';var d=new Date(ts.replace(' ','T'));return d.getDate()+'/'+(d.getMonth()+1)+'/'+d.getFullYear();}
function fmtDateFull(ts){
    if(!ts)return'—'; var d=new Date(ts.replace(' ','T')); var mo=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    return d.getDate()+' '+mo[d.getMonth()]+' '+d.getFullYear()+' '+String(d.getHours()).padStart(2,'0')+':'+String(d.getMinutes()).padStart(2,'0');
}

function openNewTicketModal(){
    if (IS_ADMIN) {
        document.getElementById('nTktUser').value = '';
        document.getElementById('nTktUserSearch').value = '';
        cmLoadUsers(function(){ cmRenderUserDropdown('nTktUserWrap', 'nTktUser', ''); });
    }
    document.getElementById('newTicketModal').classList.add('active');
}
function closeNewTicketModal(){document.getElementById('newTicketModal').classList.remove('active');}
function submitNewTicket(){
    var uid = IS_ADMIN ? document.getElementById('nTktUser').value : '';
    var sub=document.getElementById('nTktSub').value.trim();
    var cat=document.getElementById('nTktCat').value;
    var pri=document.getElementById('nTktPri').value;
    var msg=document.getElementById('nTktMsg').value.trim();
    if(!sub||!msg){ cmShowToast('Subject and message are required.','warning'); return; }
    
    var btn=document.getElementById('nTktBtn'); btn.disabled=true; btn.innerHTML='<i class="bi bi-hourglass-split"></i> Creating...';
    var fd=new FormData(); fd.append('action', IS_ADMIN ? 'admin_create_ticket' : 'submit');
    if (IS_ADMIN) fd.append('user_id',uid); 
    fd.append('subject',sub); fd.append('category',cat); fd.append('priority',pri); fd.append('message',msg);
    
    fetch('/admin/ticket-ajax',{method:'POST',body:fd}).then(r=>r.json()).then(function(d){
        if(d.ok){ closeNewTicketModal(); loadTickets(); document.getElementById('nTktSub').value=''; document.getElementById('nTktMsg').value=''; cmShowToast('Ticket created successfully.','success'); } 
        else { cmShowToast(d.error||'Failed to create ticket.','danger'); }
    }).finally(function(){btn.disabled=false;btn.innerHTML='<i class="bi bi-ticket-perforated-fill"></i> Create Ticket';});
}
</script>

<div id="viewTicketModal" class="cm-overlay" onclick="if(event.target===this)this.classList.remove('active')">
    <div class="cm-modal" style="max-width:660px;">
        <div class="tkm-hdr">
            <div class="tkm-icon"><i class="bi bi-ticket-perforated-fill" style="color:#FBA504;"></i></div>
            <div style="flex:1;min-width:0;">
                <div class="tkm-title" id="vTktSubject">Ticket Details</div>
                <div class="tkm-sub"   id="vTktNum">TKT-000000</div>
            </div>
            <button onclick="document.getElementById('viewTicketModal').classList.remove('active')" style="margin-left:auto;background:#fff;border:1.5px solid #e4eaf0;width:32px;height:32px;border-radius:50%;cursor:pointer;font-size:12px;color:#6c757d;display:flex;align-items:center;justify-content:center;transition:all .22s;position:relative;z-index:1;"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="tkm-user-row">
            <div class="tkm-user-av" id="vTktUserAv">?</div>
            <div style="flex:1;min-width:0;">
                <div style="display:flex;align-items:center;gap:7px;flex-wrap:wrap;margin-bottom:3px;">
                    <div class="tkm-user-name" id="vTktUserName">—</div>
                    <span id="vTktRoleBadge" class="tkm-role-badge tkm-role-user" <?= !$isAdmin ? 'style="display:none;"' : '' ?>><i class="bi bi-person-fill"></i> User</span>
                </div>
                <div class="tkm-user-email"><i class="bi bi-envelope-fill" style="color:#25ABE1;"></i><span id="vTktUserEmail">—</span></div>
                <div class="tkm-user-ip"><i class="bi bi-wifi"></i> IP: <span id="vTktUserIp">—</span></div>
            </div>
            <?php if ($isAdmin): ?>
            <div style="display:flex;flex-direction:column;align-items:flex-end;gap:6px;flex-shrink:0;">
                <div style="display:flex;align-items:center;gap:5px;">
                    <label style="font-size:11px;font-weight:700;color:#6c757d;">Status:</label>
                    <select id="vTktStatSel" class="stat-sel" style="font-size:11px;padding:3px 8px;">
                        <option value="open">Open</option><option value="in_progress">In Progress</option><option value="resolved">Resolved</option><option value="closed">Closed</option>
                    </select>
                </div>
                <button id="vTktBlockBtn" style="background:#fef3c7;color:#d97706;border:1px solid #fcd34d;border-radius:9px;padding:6px 12px;cursor:pointer;font-size:11px;font-weight:700;display:flex;align-items:center;gap:5px;"><i class="bi bi-shield-fill-x"></i> Block User</button>
            </div>
            <?php endif; ?>
        </div>
        <div id="vTktBlockInfo" style="display:none;background:#fef2f2;border:1px solid #fecaca;border-radius:9px;padding:9px 15px;margin:7px 20px 0;font-size:11px;color:#dc3545;font-weight:600;align-items:center;gap:5px;">
            <i class="bi bi-shield-fill-x"></i> <span></span>
        </div>
        <div class="tkm-grid">
            <input type="hidden" id="vTktId">
            <div class="tkm-cell"><div class="tkm-cell-lbl"><i class="bi bi-grid-3x3-gap-fill"></i> Category</div><div class="tkm-cell-val" id="vTktCat">—</div></div>
            <div class="tkm-cell"><div class="tkm-cell-lbl"><i class="bi bi-calendar3"></i> Submitted</div><div class="tkm-cell-val" id="vTktDate">—</div></div>
            <div class="tkm-cell"><div class="tkm-cell-lbl"><i class="bi bi-flag-fill"></i> Priority</div><div class="tkm-cell-val" id="vTktPri">—</div></div>
            <div class="tkm-cell"><div class="tkm-cell-lbl"><i class="bi bi-arrow-repeat"></i> Last Updated</div><div class="tkm-cell-val" id="vTktUpdated">—</div></div>
            <div class="tkm-cell" style="grid-column:span 2;"><div class="tkm-cell-lbl"><i class="bi bi-circle-fill"></i> Current Status</div><div class="tkm-cell-val" id="vTktStat">—</div></div>
        </div>
        <div class="tkm-section">
            <div class="tkm-sec-label"><i class="bi bi-chat-left-text-fill"></i> User Message</div>
            <div class="tkm-msg-box" id="vTktMsg"></div>
            <div class="tkm-sec-label" style="margin-top:12px;"><i class="bi bi-reply-fill" style="color:#FBA504;"></i> <?= $isAdmin ? 'Previous Admin Reply' : 'Support Reply' ?></div>
            <div class="tkm-reply-prev" id="vTktReplyPrev"></div>
            
            <div class="tkm-sec-label" style="margin-top:12px;"><i class="bi bi-pencil-fill" style="color:#4ade80;"></i> Your Reply</div>
            <textarea id="vTktReplyInp" class="tkm-reply-input" placeholder="Type your reply here..."></textarea>
        </div>
        <div class="tkm-footer">
            <button id="vTktReplyBtn" onclick="submitReply()" class="btn btn-primary" style="flex:1;justify-content:center;padding:11px;font-size:13px;background:linear-gradient(135deg,#FBA504,#e8940a);border:none;box-shadow:0 3px 10px rgba(251,165,4,.25);"><i class="bi bi-send-fill"></i> Send Reply</button>
            <button onclick="document.getElementById('viewTicketModal').classList.remove('active')" class="btn btn-light" style="padding:11px 18px;">Close</button>
        </div>
    </div>
</div>

<div id="newTicketModal" class="cm-overlay" onclick="if(event.target===this)closeNewTicketModal()">
    <div class="cm-modal" style="max-width:520px;">
        <div class="cm-mhdr">
            <div style="width:44px;height:44px;border-radius:12px;background:rgba(251,165,4,.1);color:#FBA504;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;"><i class="bi bi-ticket-perforated-fill"></i></div>
            <div>
                <div style="font-size:15px;font-weight:900;color:#0e4f72;">Create New Ticket</div>
                <div style="font-size:11px;color:#6c757d;margin-top:2px;">Submit a new support request</div>
            </div>
            <button onclick="closeNewTicketModal()" style="margin-left:auto;background:#f0f4f8;border:1.5px solid #e4eaf0;width:32px;height:32px;border-radius:50%;cursor:pointer;font-size:12px;color:#6c757d;display:flex;align-items:center;justify-content:center;"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="cm-mbody">
            <div style="margin-bottom:11px;">
                <label class="cm-mlbl"><i class="bi bi-people-fill"></i><?= $isAdmin ? 'Select User' : 'Support Account' ?></label>
                <?php if ($isAdmin): ?>
                <input type="hidden" id="nTktUser" value="">
                <div class="cm-user-search-wrap" id="nTktUserWrap">
                    <input type="text" class="cm-user-search-input" id="nTktUserSearch" placeholder="Search by name, email or role (optional)..." autocomplete="off" oninput="cmUserSearch('nTktUserWrap','nTktUser',this.value)" onfocus="cmUserOpen('nTktUserWrap')">
                    <button type="button" class="cm-user-search-toggle" onclick="cmUserToggle('nTktUserWrap')"><i class="bi bi-chevron-down"></i></button>
                    <div class="cm-user-dropdown" id="nTktUserDropdown"><div class="cm-user-no-results">Loading users...</div></div>
                </div>
                <?php else: ?>
                <div class="cm-minp" style="background:#f0f4f8; color:#0e4f72; cursor:not-allowed; display:flex; align-items:center; gap:8px;">
                    <i class="bi bi-shield-fill-check" style="color:#FBA504;"></i> Administrator (Support Team)
                </div>
                <?php endif; ?>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:11px;margin-bottom:11px;">
                <div>
                    <label class="cm-mlbl"><i class="bi bi-grid-3x3-gap-fill"></i>Category</label>
                    <select id="nTktCat" class="cm-msel"><option>General</option><option>Billing</option><option>Technical</option><option>Account</option><option>Other</option></select>
                </div>
                <div>
                    <label class="cm-mlbl"><i class="bi bi-flag-fill"></i>Priority</label>
                    <select id="nTktPri" class="cm-msel"><option value="low">🟢 Low</option><option value="medium" selected>🟡 Medium</option><option value="high">🟠 High</option><option value="urgent">🔴 Urgent</option></select>
                </div>
            </div>
            <div style="margin-bottom:11px;">
                <label class="cm-mlbl"><i class="bi bi-card-heading"></i>Subject</label>
                <input type="text" id="nTktSub" class="cm-minp" placeholder="Brief subject of the ticket...">
            </div>
            <div>
                <label class="cm-mlbl"><i class="bi bi-chat-text-fill"></i>Message</label>
                <textarea id="nTktMsg" class="cm-mta" rows="4" placeholder="Describe the issue..."></textarea>
            </div>
        </div>
        <div class="cm-mftr">
            <button id="nTktBtn" onclick="submitNewTicket()" class="btn btn-primary" style="flex:1;justify-content:center;padding:11px;background:linear-gradient(135deg,#FBA504,#e8940a);border:none;box-shadow:0 3px 10px rgba(251,165,4,.25);"><i class="bi bi-ticket-perforated-fill"></i> Create Ticket</button>
            <button onclick="closeNewTicketModal()" class="btn btn-light" style="padding:11px 16px;">Cancel</button>
        </div>
    </div>
</div>

</div><script>
var _cmUsersCache = [];
function cmLoadUsers(cb) {
    if (!IS_ADMIN) return;
    if (_cmUsersCache.length > 0) { if(cb) cb(); return; }
    var fd = new FormData(); fd.append('action', 'get_users_list');
    fetch('/admin/chat-ajax', {method:'POST', body:fd}).then(function(r){ return r.json(); }).then(function(d){ if (d.ok) _cmUsersCache = d.users || []; if (cb) cb(); });
}
function cmRenderUserDropdown(wrapId, hiddenId, query) {
    if (!IS_ADMIN) return;
    var wrap = document.getElementById(wrapId); var dropdown = wrap ? wrap.querySelector('.cm-user-dropdown') : null; if (!dropdown) return;
    var q = (query || '').toLowerCase().trim();
    var filtered = q ? _cmUsersCache.filter(function(u){ return (u.name||'').toLowerCase().indexOf(q) !== -1 || (u.email||'').toLowerCase().indexOf(q) !== -1 || (u.role||'').toLowerCase().indexOf(q) !== -1; }) : _cmUsersCache;
    if (filtered.length === 0) { dropdown.innerHTML = '<div class="cm-user-no-results"><i class="bi bi-search" style="margin-right:5px;"></i>No users found</div>'; return; }
    var h = ''; var selectedVal = document.getElementById(hiddenId) ? document.getElementById(hiddenId).value : '';
    filtered.forEach(function(u) {
        var init = (u.name || '?').charAt(0).toUpperCase(); var avHtml = u.avatar ? '<img src="' + escHtml(u.avatar) + '" alt="" onerror="this.style.display=\'none\'">' : init;
        var roleCls = (u.role === 'admin' || u.role === 'administrator') ? 'role-admin' : 'role-user'; var selCls = (String(u.id) === String(selectedVal)) ? ' selected' : '';
        h += '<div class="cm-user-option' + selCls + '" onclick="cmSelectUser(\'' + wrapId + '\',\'' + hiddenId + '\',' + u.id + ',\'' + escAttr(u.name) + '\',\'' + escAttr(u.email) + '\')">';
        h += '<div class="cm-user-option-av">' + avHtml + '</div><div class="cm-user-option-info"><div class="cm-user-option-name">' + escHtml(u.name || '—') + '</div><div class="cm-user-option-email">' + escHtml(u.email || '') + '</div></div><span class="cm-user-option-role ' + roleCls + '">' + escHtml(u.role || 'user') + '</span></div>';
    });
    dropdown.innerHTML = h;
}
function cmSelectUser(wrapId, hiddenId, uid, name, email) {
    if (!IS_ADMIN) return;
    document.getElementById(hiddenId).value = uid;
    var wrap = document.getElementById(wrapId);
    if (wrap) { var inp = wrap.querySelector('.cm-user-search-input'); if (inp) inp.value = name + (email ? ' (' + email + ')' : ''); wrap.classList.remove('open'); }
}
function cmUserSearch(wrapId, hiddenId, val) { if (!IS_ADMIN) return; var wrap = document.getElementById(wrapId); if (!wrap) return; wrap.classList.add('open'); document.getElementById(hiddenId).value = ''; cmRenderUserDropdown(wrapId, hiddenId, val); }
function cmUserOpen(wrapId) { if (!IS_ADMIN) return; cmLoadUsers(function() { var wrap = document.getElementById(wrapId); if (!wrap) return; wrap.classList.add('open'); var hiddenId = wrapId === 'newMsgUserWrap' ? 'newMsgUser' : 'nTktUser'; var inp = wrap.querySelector('.cm-user-search-input'); cmRenderUserDropdown(wrapId, hiddenId, inp ? inp.value : ''); }); }
function cmUserToggle(wrapId) { if (!IS_ADMIN) return; var wrap = document.getElementById(wrapId); if (!wrap) return; if (wrap.classList.contains('open')) { wrap.classList.remove('open'); } else { cmUserOpen(wrapId); } }
document.addEventListener('click', function(e) { document.querySelectorAll('.cm-user-search-wrap.open').forEach(function(wrap) { if (!wrap.contains(e.target)) wrap.classList.remove('open'); }); });
</script>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>