<?php
$db = getDB();

if (!function_exists('getSetting')) {
    function getSetting($key, $default = '') {
        global $db;
        static $cache = [];
        if (isset($cache[$key])) return $cache[$key];
        $k   = $db->real_escape_string($key);
        $row = $db->query("SELECT setting_value FROM site_settings WHERE setting_key='$k' LIMIT 1")->fetch_assoc();
        $cache[$key] = $row ? $row['setting_value'] : $default;
        return $cache[$key];
    }
}

$siteName  = getSetting('site_name',  'Tools');
$logoType  = getSetting('logo_type',  'text');
$logoImage = getSetting('logo_image', '');
$logoText  = getSetting('logo_text',  'Tools');
$siteFont  = getSetting('site_font',  'Poppins');

$fontUrl    = ($siteFont === 'Noto Serif Armenian')
    ? 'https://fonts.googleapis.com/css2?family=Noto+Serif+Armenian:wght@400;600;700;800;900&display=swap'
    : 'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap';
$fontFamily = ($siteFont === 'Noto Serif Armenian') ? "'Noto Serif Armenian', serif" : "'Poppins', sans-serif";

$navBg               = getSetting('nav_bg_color',              '#0e4f72');
$navText             = getSetting('nav_text_color',            '#ffffff');
$navHover            = getSetting('nav_hover_color',           '#25ABE1');
$navFontSize         = getSetting('nav_font_size',             '14');
$navFontWeight       = getSetting('nav_font_weight',           '600');
$navDropBg           = getSetting('nav_dropdown_bg',           '#ffffff');
$navDropText         = getSetting('nav_dropdown_text',         '#1a1a2e');
$navDropHoverBg      = getSetting('nav_dropdown_hover_bg',     '#f0f8ff');
$navDropHoverText    = getSetting('nav_dropdown_hover_text',   '#25ABE1');
$navDropHoverTrigger = getSetting('nav_dropdown_hover_trigger','');
$navArrowIcon        = getSetting('nav_arrow_icon',            'bi-chevron-down');
$navBtnText          = getSetting('nav_btn_text',              'Dashboard');
$navBtnColor         = getSetting('nav_btn_color',             '#FBA504');
$navBtnTextColor     = getSetting('nav_btn_text_color',        '#ffffff');
$navBtnHoverBg       = getSetting('nav_btn_hover_bg',          '#e8940a');
$navBtnHoverText     = getSetting('nav_btn_hover_text',        '#ffffff');

// Adjusting button size
$bPad = '8px 18px';
$bFs  = '13px';

$menuItems = $db->query(
    "SELECT * FROM menu_items WHERE is_active=1 AND (parent_id=0 OR parent_id IS NULL) ORDER BY menu_order ASC, id ASC"
)->fetch_all(MYSQLI_ASSOC);

foreach ($menuItems as &$mi) {
    $pid = (int)$mi['id'];
    $mi['children'] = $db->query(
        "SELECT * FROM menu_items WHERE is_active=1 AND parent_id=$pid ORDER BY menu_order ASC, id ASC"
    )->fetch_all(MYSQLI_ASSOC);
}
unset($mi);

$faviconImage = getSetting('favicon_image', '');

// Inject active custom codes for header
$headerActiveCodes = [];
$hccCheck = $db->query("SHOW TABLES LIKE 'custom_codes'");
if ($hccCheck && $hccCheck->num_rows > 0) {
    $hccRes = $db->query("SELECT * FROM custom_codes WHERE location='header' AND is_active=1 ORDER BY id ASC");
    if ($hccRes) {
        foreach ($hccRes->fetch_all(MYSQLI_ASSOC) as $row) {
            $combinedCode = '';
            if (isset($row['code']) && $row['code'] !== null) {
                $combinedCode = $row['code'];
            } else {
                if (!empty($row['css']))  $combinedCode .= '<style>' . $row['css'] . '</style>';
                if (!empty($row['html'])) $combinedCode .= $row['html'];
                if (!empty($row['js']))   $combinedCode .= '<script>(function(){' . $row['js'] . '})();</script>';
            }
            if (!empty(trim($combinedCode))) $headerActiveCodes[] = $combinedCode;
        }
    }
}

global $sess;
if (!isset($sess)) $sess = validateSession();
$isLoggedIn    = !empty($sess);
$chatUserName  = htmlspecialchars($sess['name']  ?? 'Guest', ENT_QUOTES);
$chatUserEmail = htmlspecialchars($sess['email'] ?? '', ENT_QUOTES);
$chatUserId    = (int)($sess['user_id'] ?? 0);

$currentUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
$pageTitle  = $pageTitle ?? $siteName;

// ============================================================
// DYNAMIC CHAT WIDGET SETTINGS FOR MOBILE
// ============================================================
global $chatCfg;
if (!isset($chatCfg)) {
    $chatCfg = [];
    $cwRows  = $db->query("SHOW TABLES LIKE 'chat_settings'");
    if ($cwRows && $cwRows->num_rows > 0) {
        $cwSettingsRows = $db->query("SELECT setting_key, setting_value FROM chat_settings");
        if ($cwSettingsRows) {
            foreach ($cwSettingsRows->fetch_all(MYSQLI_ASSOC) as $r) {
                $chatCfg[$r['setting_key']] = $r['setting_value'];
            }
        }
    }
}
if (!function_exists('cwGet')) {
    function cwGet($key, $default = '') {
        global $chatCfg;
        return htmlspecialchars($chatCfg[$key] ?? $default);
    }
}

$cwTogBg      = cwGet('chat_toggle_bg',       'linear-gradient(135deg,#25ABE1,#0e4f72)');
$cwTogIcon    = cwGet('chat_toggle_icon',     'bi-chat-dots-fill');
$cwTogSize    = cwGet('chat_toggle_size',     '60'); // Fallback size for mobile
$cwTitle      = cwGet('chat_header_title',    'Live Support Chat');
$cwSubtitle   = cwGet('chat_header_subtitle', 'Online — We reply quickly');
$cwHdrBg      = cwGet('chat_header_bg',       'linear-gradient(135deg,#25ABE1,#0e4f72)');
$cwHdrIcon    = cwGet('chat_header_icon',     'bi-headset');
$cwHdrIconBg  = cwGet('chat_header_icon_bg',  'rgba(255,255,255,.2)');
$cwBodyBg     = cwGet('chat_body_bg',         '#f8fafc');
$cwFooterBg   = cwGet('chat_footer_bg',       '#ffffff');
$cwInpBorder  = cwGet('chat_input_border',    '#e4eaf0');
$cwInpFocus   = cwGet('chat_input_focus',     '#25ABE1');
$cwSendBtnBg  = cwGet('chat_send_btn_bg',     'linear-gradient(135deg,#25ABE1,#0e4f72)');
$cwPlaceholder= cwGet('chat_placeholder',     'Type your message...');
$cwUserBg     = cwGet('chat_user_bubble_bg',  'linear-gradient(135deg,#25ABE1,#0e4f72)');
$cwUserClr    = cwGet('chat_user_bubble_color','#ffffff');
$cwAdminBg    = cwGet('chat_admin_bubble_bg', '#ffffff');
$cwAdminClr   = cwGet('chat_admin_bubble_color','#1a1a2e');
$cwBoxRadius  = cwGet('chat_box_border_radius','20');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle) ?></title>
<?php if (!empty($pageDesc)): ?><meta name="description" content="<?= htmlspecialchars($pageDesc) ?>"><?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="<?= $fontUrl ?>" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="/public/css/style.css">

<?php
if (!empty($faviconImage)):
    $favExt  = strtolower(pathinfo($faviconImage, PATHINFO_EXTENSION));
    $favMime = ($favExt === 'ico') ? 'image/x-icon' : (($favExt === 'svg') ? 'image/svg+xml' : 'image/png');
    $favPath = $_SERVER['DOCUMENT_ROOT'] . $faviconImage;
    $favVer  = file_exists($favPath) ? filemtime($favPath) : 1;
    $favHref = htmlspecialchars($faviconImage) . '?v=' . $favVer;
?>
<link rel="icon" type="<?= $favMime ?>" href="<?= $favHref ?>">
<link rel="shortcut icon" type="<?= $favMime ?>" href="<?= $favHref ?>">
<link rel="apple-touch-icon" href="<?= $favHref ?>">
<meta name="msapplication-TileImage" content="<?= $favHref ?>">
<?php endif; ?>

<?php foreach ($headerActiveCodes as $hcc): ?>
<?= $hcc ?>
<?php endforeach; ?>

<style>
/* Global font + no horizontal overflow */
*, body, html { font-family: <?= $fontFamily ?> !important; }
html, body { overflow-x: hidden; max-width: 100%; }

/* ===== DESKTOP HEADER (PERMANENTLY FIXED) ===== */
.site-header {
    background: <?= htmlspecialchars($navBg) ?>;
    position: fixed; 
    top: 0; left: 0; right: 0; 
    z-index: 1000;
    height: 60px; /* Reduced Height */
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

body { padding-top: 60px; }

.nav-container {
    max-width: 1200px; margin: 0 auto; padding: 0 24px;
    display: flex; align-items: center; justify-content: space-between;
    height: 100%; gap: 16px;
}

/* Logo - Scaled Down */
.nav-logo { display:flex;align-items:center;gap:10px;text-decoration:none;flex-shrink:0; }
.nav-logo-img { height:34px;max-width:130px;object-fit:contain; }
.nav-logo-text { font-size:19px;font-weight:900;letter-spacing:-0.5px;color:<?= htmlspecialchars($navText) ?>;white-space:nowrap; }

/* Menu */
.nav-menu { display:flex;align-items:center;gap:4px;list-style:none;margin:0;padding:0;flex:1;justify-content:center; height: 100%; }
.nav-item { position:relative; height: 100%; display: flex; align-items: center; }
.nav-link {
    display:flex;align-items:center;gap:5px;padding:0 14px; height: 100%;
    color:<?= htmlspecialchars($navText) ?>;text-decoration:none;
    font-size:<?= (int)$navFontSize ?>px;font-weight:<?= (int)$navFontWeight ?>;
    transition:color 0.2s;white-space:nowrap;position:relative;
}
.nav-link::after {
    content:'';position:absolute;bottom:0;left:50%;right:50%;
    height:3px;background:<?= htmlspecialchars($navHover) ?>;
    transition:left 0.25s ease, right 0.25s ease;border-radius:3px 3px 0 0;
}
.nav-link:hover::after, .nav-link.active::after, .nav-item:hover > .nav-link::after { left:14px; right:14px; }
.nav-link:hover, .nav-item:hover > .nav-link { color:<?= htmlspecialchars($navHover) ?> !important; }
.nav-link.active { color:<?= htmlspecialchars($navHover) ?> !important; }
.nav-arrow { font-size:11px;transition:transform 0.25s; }
.nav-item:hover > .nav-link .nav-arrow { transform:rotate(180deg); }

/* Dropdown — Fixed Position & Gapless Hover */
.nav-dropdown {
    position:absolute; top: 100%; left: 0;
    background:<?= htmlspecialchars($navDropBg) ?>;
    border-radius: 0 0 14px 14px; min-width: 210px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1); border: 1px solid rgba(0,0,0,0.06); border-top: none;
    opacity: 0; visibility: hidden; pointer-events: none;
    transform: translateY(10px);
    transition: all 0.2s ease; z-index: 200; overflow: hidden;
}
.nav-item:hover > .nav-dropdown {
    opacity: 1; visibility: visible; pointer-events: auto; transform: translateY(0);
}
/* Invisible bridge to keep hover active */
.nav-dropdown::before {
    content: ''; position: absolute; top: -10px; left: 0; right: 0; height: 10px; background: transparent;
}
.nav-dropdown-item {
    display:flex;align-items:center;gap:8px;padding:12px 18px;
    color:<?= htmlspecialchars($navDropText) ?>;text-decoration:none;
    font-size:13px;font-weight:600;transition:background 0.15s, color 0.15s;
    border-bottom: 1px solid #f8f9fa;
}
.nav-dropdown-item:last-child { border-bottom: none; }
.nav-dropdown-item:hover, .nav-dropdown-item.active {
    background:<?= htmlspecialchars($navDropHoverBg) ?>;
    color:<?= htmlspecialchars($navDropHoverText) ?>;
}

/* Dashboard Button */
.nav-btn {
    display:inline-flex;align-items:center;gap:6px;
    background:<?= htmlspecialchars($navBtnColor) ?>;
    color:<?= htmlspecialchars($navBtnTextColor) ?> !important;
    padding:<?= htmlspecialchars($bPad) ?>;font-size:<?= htmlspecialchars($bFs) ?>;
    font-weight:700;border-radius:8px;text-decoration:none;
    transition:all 0.22s;white-space:nowrap;flex-shrink:0;border:none;cursor:pointer;
}
.nav-btn:hover {
    background: <?= htmlspecialchars($navBtnHoverBg) ?> !important;
    color: <?= htmlspecialchars($navBtnHoverText) ?> !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
}

@media(max-width:1200px) { .nav-container { padding:0 16px; } }

/* ===== MOBILE HEADER & BOTTOM BAR (≤991px) ===== */
@media(max-width:991px) {
    .nav-menu, .nav-btn { display:none !important; }
    
    body { padding-top: 56px; padding-bottom: 70px; }
    .site-header { height: 56px; } 
    .nav-container { padding:0 16px; }
    .nav-logo-text { font-size:17px; }
    .nav-logo-img  { height:30px; }

    .mob-top-dash {
        display:inline-flex;align-items:center;gap:6px;
        background:<?= htmlspecialchars($navBtnColor) ?>;
        color:<?= htmlspecialchars($navBtnTextColor) ?> !important;
        padding:7px 14px;font-size:12px;font-weight:700;border-radius:8px;
        text-decoration:none;transition:all 0.2s;white-space:nowrap;
    }

    .mob-bottom-bar {
        display:flex; position:fixed;bottom:0;left:0;right:0;z-index:9999;
        background:<?= htmlspecialchars($navBg) ?>;
        box-shadow:0 -3px 20px rgba(0,0,0,0.15);
        border-top:1px solid rgba(255,255,255,0.05);
        height:65px; align-items:center; justify-content:space-around;
        padding:0 8px;
    }
    
    .mob-bar-btn {
        display:flex;flex-direction:column;align-items:center;justify-content:center;
        gap:4px;cursor:pointer;padding:6px;border-radius:12px;
        background:none;border:none;color:#25abe1;
        font-size:11px;font-weight:700;transition:all 0.2s;flex:1;
        text-decoration:none;
    }
    .mob-bar-btn:hover, .mob-bar-btn.active { color: #FBA504; }
    .mob-bar-btn i { font-size:22px; transition: transform 0.2s, color 0.2s; }
    
    /* Dynamic Mobile Floating Chat Button */
    .mob-bar-btn.chat-btn {
        position: relative;
        transform: translateY(-16px);
        background: <?= $cwTogBg ?>;
        width: <?= $cwTogSize ?>px; height: <?= $cwTogSize ?>px; max-width: <?= $cwTogSize ?>px;
        border-radius: 50%;
        color: #fff !important;
        box-shadow: 0 6px 18px rgba(0,0,0,0.2);
        border: 4px solid <?= htmlspecialchars($navBg) ?>;
        transition: background 0.3s, box-shadow 0.3s;
    }
    .mob-bar-btn.chat-btn span { display: none; } 
    .mob-bar-btn.chat-btn i { font-size: 24px; margin: 0; color: #fff; transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    
    /* When Chat is open - Smooth Red Close (X) */
    .mob-bar-btn.chat-btn.chat-open {
        background: linear-gradient(135deg, #ef4444, #b91c1c) !important; 
        box-shadow: 0 6px 18px rgba(239,68,68,0.4) !important;
    }
    .mob-bar-btn.chat-btn.chat-open i {
        transform: rotate(90deg) scale(1.1);
    }
}

@media(min-width:992px) {
    .mob-bottom-bar { display:none !important; }
    .mob-top-dash   { display:none !important; }
}

/* ===== POPUP OVERLAYS ===== */
.popup-overlay {
    display:none;position:fixed;inset:0;background:rgba(10,20,40,0.5);
    backdrop-filter:blur(6px);z-index:99998;align-items:flex-end;justify-content:center;
}
.popup-overlay.open { display:flex; }

/* Menu Drawer */
.menu-drawer {
    background:#fff;border-radius:24px 24px 0 0;
    width:100%;max-height:85vh;overflow-y:auto;
    box-shadow:0 -8px 40px rgba(0,0,0,0.2);
    animation:drawerIn .3s cubic-bezier(0.4, 0, 0.2, 1);
    padding-bottom:env(safe-area-inset-bottom,16px);
}
@keyframes drawerIn { from{transform:translateY(100%);opacity:0} to{transform:translateY(0);opacity:1} }

.menu-drawer-head {
    display:flex;align-items:center;justify-content:space-between;
    padding:18px 20px;border-bottom:1px solid #f0f4f8;position:sticky;top:0;
    background:#fff;z-index:2;border-radius:24px 24px 0 0;
}
.menu-drawer-head strong { font-size:16px;font-weight:900;color:#0e4f72; }
.menu-drawer-close {
    width:32px;height:32px;border-radius:50%;border:none;background:#f4f7fb;
    cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:16px;color:#6c757d;
}
.dm-item {
    display:flex;align-items:center;justify-content:space-between;
    padding:14px 20px;text-decoration:none;
    font-size:15px;font-weight:600;color:#374151;
    border-bottom:1px solid #f9fafb;transition:background 0.15s;
}
.dm-item:hover,.dm-item.active { background:#f0f8ff;color:#25ABE1; }
.dm-item.active { font-weight:800; }
.dm-sub { padding-left:16px;display:none; }
.dm-sub.open { display:block; }
.dm-sub-item {
    display:flex;align-items:center;gap:8px;padding:11px 20px 11px 36px;
    text-decoration:none;font-size:13px;font-weight:500;color:#6c757d;
    border-bottom:1px solid #f9fafb;transition:all 0.15s;
}
.dm-sub-item:hover, .dm-sub-item.active { color:#25ABE1;background:#f8fcff; font-weight: 700; }

/* Ticket popup */
.ticket-popup {
    background:#fff;border-radius:24px 24px 0 0;
    width:100%;max-height:90vh;overflow-y:auto;
    box-shadow:0 -8px 40px rgba(0,0,0,0.2);
    animation:drawerIn .3s ease;
    padding-bottom:env(safe-area-inset-bottom,16px);
}

/* Chat popup wrapper for Mobile */
.chat-popup-wrap {
    display:none;position:fixed;
    bottom:85px;left:50%;transform:translateX(-50%);
    z-index:99997;width:calc(100% - 32px);max-width:400px;
}
.chat-popup-wrap.open { 
    display:block; 
    animation: chatPopUp 0.35s cubic-bezier(0.2, 0.8, 0.2, 1) forwards; 
}
@keyframes chatPopUp {
    0% { opacity: 0; transform: translate(-50%, 30px); }
    100% { opacity: 1; transform: translate(-50%, 0); }
}

/* Form fields in popups */
.pf-label { display:block;font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.4px;color:#0e4f72;margin-bottom:6px; }
.pf-input,.pf-select,.pf-textarea {
    width:100%;padding:10px 13px;border:1.5px solid #e4eaf0;border-radius:10px;
    font-size:13px;font-family:inherit;outline:none;background:#fafcff;transition:border .2s;box-sizing:border-box;
}
.pf-input:focus,.pf-select:focus,.pf-textarea:focus { border-color:#FBA504;box-shadow:0 0 0 3px rgba(251,165,4,.1); }
.pf-btn {
    display:flex;align-items:center;justify-content:center;gap:8px;width:100%;
    padding:13px;background:linear-gradient(135deg,#FBA504,#e8940a);
    color:#fff;border:none;border-radius:12px;font-size:14px;font-weight:800;
    cursor:pointer;transition:all .2s;box-shadow:0 4px 16px rgba(251,165,4,.35);
}
.pf-btn:hover { filter:brightness(1.06); }

/* Chat typing dots */
.cw-typing-dots { display:inline-flex;gap:3px;align-items:center; }
.cw-typing-dots span { width:6px;height:6px;background:#6c757d;border-radius:50%;animation:cwDot 1.2s infinite; }
.cw-typing-dots span:nth-child(2){animation-delay:.2s;} .cw-typing-dots span:nth-child(3){animation-delay:.4s;}
@keyframes cwDot{0%,80%,100%{transform:scale(.8);opacity:.5}40%{transform:scale(1.2);opacity:1}}
</style>
</head>
<body>

<!-- ===== DESKTOP & MOBILE TOP HEADER ===== -->
<header class="site-header" id="mainHeader">
    <div class="nav-container">
        <!-- Logo -->
        <a href="/" class="nav-logo">
            <?php if (($logoType==='image'||$logoType==='both') && !empty($logoImage)): ?>
                <img src="<?= htmlspecialchars($logoImage) ?>" alt="<?= htmlspecialchars($logoText) ?>" class="nav-logo-img">
            <?php endif; ?>
            <?php if ($logoType !== 'image'): ?>
                <span class="nav-logo-text"><?= htmlspecialchars($logoText) ?></span>
            <?php endif; ?>
        </a>

        <!-- Desktop Menu -->
        <ul class="nav-menu" id="navMenu">
            <?php foreach ($menuItems as $item):
                $hasKids  = !empty($item['children']);
                
                // Dynamic Active State Logic (Parent + Child checking)
                $isActive = ($item['url']==='/' && $currentUri==='/') || ($item['url']!=='/' && !empty($item['url']) && str_starts_with($currentUri, rtrim($item['url'],'/')));
                
                if ($hasKids && !$isActive) {
                    foreach ($item['children'] as $child) {
                        if (!empty($child['url']) && str_starts_with($currentUri, rtrim($child['url'],'/'))) {
                            $isActive = true;
                            break;
                        }
                    }
                }
            ?>
            <li class="nav-item">
                <a href="<?= htmlspecialchars($item['url']??'#') ?>"
                   class="nav-link <?= $isActive?'active':'' ?>"
                   target="<?= htmlspecialchars($item['target']??'_self') ?>">
                    <?php if (!empty($item['icon'])): ?><i class="bi <?= htmlspecialchars($item['icon']) ?>"></i><?php endif; ?>
                    <?= htmlspecialchars($item['title']) ?>
                    <?php if ($hasKids): ?>
                    <i class="bi <?= htmlspecialchars($navArrowIcon) ?> nav-arrow"></i>
                    <?php endif; ?>
                </a>
                <?php if ($hasKids): ?>
                <div class="nav-dropdown">
                    <?php foreach ($item['children'] as $child): 
                        $cActive = !empty($child['url']) && str_starts_with($currentUri, rtrim($child['url'],'/'));
                    ?>
                    <a href="<?= htmlspecialchars($child['url']??'#') ?>"
                       class="nav-dropdown-item <?= $cActive ? 'active' : '' ?>"
                       target="<?= htmlspecialchars($child['target']??'_self') ?>">
                        <?php if (!empty($child['icon'])): ?><i class="bi <?= htmlspecialchars($child['icon']) ?>"></i><?php endif; ?>
                        <?= htmlspecialchars($child['title']) ?>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </li>
            <?php endforeach; ?>
        </ul>

        <!-- Desktop Dashboard Button -->
        <a href="/admin/dashboard" class="nav-btn">
            <i class="bi bi-grid-3x3-gap-fill"></i>
            <?= htmlspecialchars($navBtnText) ?>
        </a>

        <!-- Mobile top-right Dashboard button -->
        <a href="/admin/dashboard" class="mob-top-dash">
            <i class="bi bi-grid-3x3-gap-fill"></i>
            <?= htmlspecialchars($navBtnText) ?>
        </a>
    </div>
</header>


<!-- ===== MOBILE BOTTOM BAR ===== -->
<div class="mob-bottom-bar" id="mobBottomBar">
    <button class="mob-bar-btn" onclick="mobOpenTicket()" aria-label="Open Ticket">
        <i class="bi bi-ticket-perforated-fill"></i>
        <span>Ticket</span>
    </button>
    <button class="mob-bar-btn chat-btn" id="mobChatBtnIcon" onclick="mobToggleChat()" aria-label="Live Chat">
        <i class="bi <?= $cwTogIcon ?>" id="mobChatCenterIcon"></i>
        <span id="mobChatCenterText">Chat</span>
    </button>
    <button class="mob-bar-btn" onclick="mobOpenMenu()" aria-label="Menu">
        <i class="bi bi-grid-3x3-gap-fill"></i>
        <span>Menu</span>
    </button>
</div>


<!-- ===== MOBILE MENU DRAWER ===== -->
<div class="popup-overlay" id="menuOverlay" onclick="if(event.target===this)mobCloseMenu()">
<div class="menu-drawer">
    <div class="menu-drawer-head">
        <strong><i class="bi bi-grid-3x3-gap-fill" style="color:#FBA504;margin-right:8px;"></i><?= htmlspecialchars($siteName) ?></strong>
        <button class="menu-drawer-close" onclick="mobCloseMenu()"><i class="bi bi-x-lg"></i></button>
    </div>
    <nav>
        <?php foreach ($menuItems as $item):
            $hasKids  = !empty($item['children']);
            
            // Dynamic Active State Logic (Mobile)
            $isActive = ($item['url']==='/' && $currentUri==='/') || ($item['url']!=='/' && !empty($item['url']) && str_starts_with($currentUri, rtrim($item['url'],'/')));
            if ($hasKids && !$isActive) {
                foreach ($item['children'] as $child) {
                    if (!empty($child['url']) && str_starts_with($currentUri, rtrim($child['url'],'/'))) {
                        $isActive = true;
                        break;
                    }
                }
            }
        ?>
        <?php if (!$hasKids): ?>
        <a href="<?= htmlspecialchars($item['url']??'#') ?>"
           class="dm-item <?= $isActive?'active':'' ?>"
           target="<?= htmlspecialchars($item['target']??'_self') ?>">
            <span style="display:flex;align-items:center;gap:10px;">
                <?php if (!empty($item['icon'])): ?><i class="bi <?= htmlspecialchars($item['icon']) ?>" style="font-size:16px;"></i><?php endif; ?>
                <?= htmlspecialchars($item['title']) ?>
            </span>
            <?php if ($isActive): ?><i class="bi bi-circle-fill" style="font-size:6px;color:#FBA504;"></i><?php endif; ?>
        </a>
        <?php else: ?>
        <div>
            <div class="dm-item <?= $isActive?'active':'' ?>" onclick="toggleDmSub(this)" style="cursor:pointer;">
                <span style="display:flex;align-items:center;gap:10px;">
                    <?php if (!empty($item['icon'])): ?><i class="bi <?= htmlspecialchars($item['icon']) ?>" style="font-size:16px;"></i><?php endif; ?>
                    <?= htmlspecialchars($item['title']) ?>
                </span>
                <i class="bi bi-chevron-down" style="font-size:12px;transition:transform .2s;" id="arr_<?= $item['id'] ?>"></i>
            </div>
            <div class="dm-sub" id="sub_<?= $item['id'] ?>">
                <?php foreach ($item['children'] as $child):
                    $cActive = !empty($child['url']) && str_starts_with($currentUri, rtrim($child['url'],'/'));
                ?>
                <a href="<?= htmlspecialchars($child['url']??'#') ?>"
                   class="dm-sub-item <?= $cActive?'active':'' ?>"
                   target="<?= htmlspecialchars($child['target']??'_self') ?>">
                    <?php if (!empty($child['icon'])): ?><i class="bi <?= htmlspecialchars($child['icon']) ?>" style="font-size:14px;"></i><?php endif; ?>
                    <?= htmlspecialchars($child['title']) ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        <?php endforeach; ?>
        <!-- Dashboard link -->
        <a href="/admin/dashboard" class="dm-item" style="background:linear-gradient(135deg,rgba(251,165,4,.08),rgba(251,165,4,.02));color:#e8940a;font-weight:800;">
            <span style="display:flex;align-items:center;gap:10px;"><i class="bi bi-speedometer2" style="font-size:16px;"></i><?= htmlspecialchars($navBtnText) ?></span>
            <i class="bi bi-arrow-right" style="font-size:12px;"></i>
        </a>
    </nav>
</div>
</div>


<!-- ===== OPEN TICKET POPUP ===== -->
<div class="popup-overlay" id="ticketOverlay" onclick="if(event.target===this)mobCloseTicket()">
<div class="ticket-popup">
    <div class="menu-drawer-head">
        <strong><i class="bi bi-ticket-perforated-fill" style="color:#FBA504;margin-right:8px;"></i> Open Support Ticket</strong>
        <button class="menu-drawer-close" onclick="mobCloseTicket()"><i class="bi bi-x-lg"></i></button>
    </div>
    <div style="padding:20px;">
        <div id="ticketSuccess" style="display:none;text-align:center;padding:30px 0;">
            <i class="bi bi-check-circle-fill" style="font-size:48px;color:#22c55e;display:block;margin-bottom:12px;"></i>
            <h3 style="font-weight:800;color:#0e4f72;margin-bottom:6px;">Ticket Submitted!</h3>
            <p style="font-size:13px;color:#6c757d;">Our team will get back to you shortly.</p>
            <button onclick="mobCloseTicket()" style="margin-top:16px;padding:10px 24px;background:#FBA504;color:#fff;border:none;border-radius:10px;font-weight:700;cursor:pointer;">Close</button>
        </div>
        <div id="ticketForm">
            
            <!-- HIDDEN NAME AND EMAIL FIELDS (Automatically sent to admin) -->
            <input type="hidden" id="tk_name" value="<?= $chatUserName ?>">
            <input type="hidden" id="tk_email" value="<?= $chatUserEmail ?>">

            <div style="margin-bottom:16px;">
                <label class="pf-label">Subject</label>
                <input type="text" class="pf-input" id="tk_subject" placeholder="Briefly describe your issue">
            </div>
            <div style="margin-bottom:16px;">
                <label class="pf-label">Priority</label>
                <select class="pf-select" id="tk_priority">
                    <option value="low">Low — General inquiry</option>
                    <option value="medium" selected>Medium — Need help soon</option>
                    <option value="high">High — Urgent issue</option>
                </select>
            </div>
            <div style="margin-bottom:20px;">
                <label class="pf-label">Message</label>
                <textarea class="pf-textarea" id="tk_message" rows="4" placeholder="Describe your issue in detail..."></textarea>
            </div>
            <div id="tkFormErr" style="display:none;background:#fef2f2;border:1px solid #fecaca;color:#dc3545;font-size:12px;font-weight:600;padding:8px 12px;border-radius:8px;margin-bottom:10px;"></div>
            <button class="pf-btn" onclick="submitTicket()"><i class="bi bi-send-fill"></i> Submit Ticket</button>
        </div>
    </div>
</div>
</div>


<!-- ===== DYNAMIC MOBILE CHAT POPUP ===== -->
<div class="chat-popup-wrap" id="mobChatWrap">
    <div style="background:#fff;border-radius:<?= $cwBoxRadius ?>px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,0.25);border:1px solid <?= $cwInpBorder ?>;">
        
        <div style="background:<?= $cwHdrBg ?>;padding:14px 16px;display:flex;align-items:center;gap:10px;">
            <div style="width:38px;height:38px;background:<?= $cwHdrIconBg ?>;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:18px;color:#fff;flex-shrink:0;">
                <i class="bi <?= $cwHdrIcon ?>"></i>
            </div>
            <div style="flex:1;">
                <div style="color:#fff;font-weight:800;font-size:14px;"><?= $cwTitle ?></div>
                <div style="color:rgba(255,255,255,.75);font-size:11px;"><span style="display:inline-block;width:7px;height:7px;background:#4ade80;border-radius:50%;margin-right:4px;"></span><?= $cwSubtitle ?></div>
            </div>
            <button onclick="mobToggleChat()" style="background:rgba(255,255,255,.15);border:none;color:#fff;width:28px;height:28px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:13px;">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div id="mobCwMessages" style="height:300px;overflow-y:auto;padding:12px;background:<?= $cwBodyBg ?>;display:flex;flex-direction:column;gap:8px;">
            <div class="cw-msg-placeholder" style="text-align:center;padding:20px;color:#aaa;font-size:13px;">
                <i class="bi bi-chat-heart" style="font-size:28px;display:block;margin-bottom:8px; margin-top:70px;opacity:.3; "></i>
                Hello, <?= $chatUserName ?>! How can we help?
            </div>
        </div>

        <div id="mobCwTyping" style="display:none;padding:5px 12px;font-size:12px;color:#6c757d;background:<?= $cwBodyBg ?>;border-top:1px solid <?= $cwInpBorder ?>;">
            <span class="cw-typing-dots"><span></span><span></span><span></span></span>
            <span style="margin-left:6px;">Support is typing...</span>
        </div>

        <div style="padding:10px;border-top:1px solid <?= $cwInpBorder ?>;background:<?= $cwFooterBg ?>;display:flex;gap:8px;align-items:flex-end;">
            <textarea id="mobCwInput" placeholder="<?= $cwPlaceholder ?>"
                style="flex:1;border:1.5px solid <?= $cwInpBorder ?>;border-radius:10px;padding:8px 11px;font-size:13px;resize:none;outline:none;min-height:38px;max-height:90px;font-family:inherit;line-height:1.5;transition:border .2s;box-sizing:border-box;background:<?= $cwBodyBg ?>;"
                onfocus="this.style.borderColor='<?= $cwInpFocus ?>'" onblur="this.style.borderColor='<?= $cwInpBorder ?>'"
                onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();mobCwSend();}"></textarea>
            <button onclick="mobCwSend()" style="width:38px;height:38px;border-radius:10px;flex-shrink:0;background:<?= $cwSendBtnBg ?>;color:#fff;border:none;cursor:pointer;font-size:17px;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-send-fill"></i>
            </button>
        </div>
    </div>
</div>


<script>
// ===== MOBILE MENU DRAWER =====
function mobOpenMenu()  { document.getElementById('menuOverlay').classList.add('open'); }
function mobCloseMenu() { document.getElementById('menuOverlay').classList.remove('open'); }
function toggleDmSub(el) {
    var p   = el.parentElement;
    var sub = p.querySelector('.dm-sub');
    var arr = p.querySelector('[id^="arr_"]');
    if (sub) {
        sub.classList.toggle('open');
        if (arr) arr.style.transform = sub.classList.contains('open') ? 'rotate(180deg)' : '';
    }
}
document.querySelectorAll('.dm-sub-item.active').forEach(function (si) {
    var sub = si.closest('.dm-sub');
    if (sub) {
        sub.classList.add('open');
        var arr = sub.previousElementSibling && sub.previousElementSibling.querySelector('[id^="arr_"]');
        if (arr) arr.style.transform = 'rotate(180deg)';
    }
});

// ===== TICKET POPUP =====
function mobOpenTicket()  { document.getElementById('ticketOverlay').classList.add('open'); }
function mobCloseTicket() {
    document.getElementById('ticketOverlay').classList.remove('open');
    document.getElementById('ticketForm').style.display    = '';
    document.getElementById('ticketSuccess').style.display = 'none';
}
function submitTicket() {
    var name  = document.getElementById('tk_name') ? document.getElementById('tk_name').value.trim() : 'Guest';
    var email = document.getElementById('tk_email') ? document.getElementById('tk_email').value.trim() : '';
    var subj  = document.getElementById('tk_subject').value.trim();
    var msg   = document.getElementById('tk_message').value.trim();
    var prio  = document.getElementById('tk_priority').value;
    if (!subj || !msg) {
        var errEl = document.getElementById('tkFormErr');
        if (errEl) { errEl.style.display = 'block'; errEl.textContent = 'Please fill in Subject and Message.'; }
        return;
    }
    var fd = new FormData();
    fd.append('action','create_ticket'); fd.append('name',name); fd.append('email',email);
    fd.append('subject',subj); fd.append('message',msg); fd.append('priority',prio);
    fetch('/admin/ticket-ajax', { method:'POST', body:fd })
        .then(function (r) { return r.json(); })
        .then(function () {
            document.getElementById('ticketForm').style.display    = 'none';
            document.getElementById('ticketSuccess').style.display = '';
        }).catch(function () {
            document.getElementById('ticketForm').style.display    = 'none';
            document.getElementById('ticketSuccess').style.display = '';
        });
}

// ===== DYNAMIC MOBILE CHAT LOGIC WITH RED CLOSE ICON =====
var mobChatOpen = false;
var mobCwKey    = localStorage.getItem('mob_cw_key');
if (!mobCwKey) {
    mobCwKey = 'mcw_<?= $chatUserId ?>_' + Math.random().toString(36).substr(2, 9);
    localStorage.setItem('mob_cw_key', mobCwKey);
}
var mobCwLastId = 0, mobCwPoll = null, mobCwSending = false;

function mobToggleChat() {
    mobChatOpen = !mobChatOpen;
    
    var w = document.getElementById('mobChatWrap');
    w.classList.toggle('open', mobChatOpen);
    
    var btnWrap = document.getElementById('mobChatBtnIcon');
    var icon    = document.getElementById('mobChatCenterIcon');
    var text    = document.getElementById('mobChatCenterText');
    
    if (mobChatOpen) {
        btnWrap.classList.add('chat-open');
        icon.className = 'bi bi-x-lg'; 
        text.textContent = 'Close';
        
        mobCwLoadHistory();
        if (!mobCwPoll) mobCwPoll = setInterval(mobCwPollNew, 3000);
    } else {
        btnWrap.classList.remove('chat-open');
        icon.className = 'bi <?= $cwTogIcon ?>'; 
        text.textContent = 'Chat';
        
        if (mobCwPoll) { clearInterval(mobCwPoll); mobCwPoll = null; }
    }
}

function mobCwLoadHistory() {
    var fd = new FormData(); fd.append('action','load_history'); fd.append('session_key',mobCwKey);
    fetch('/admin/chat-ajax', { method:'POST', body:fd })
        .then(function (r) { return r.json(); })
        .then(function (d) {
            if (!d.ok || !d.messages || !d.messages.length) return;
            var c = document.getElementById('mobCwMessages'); c.innerHTML = ''; mobCwLastId = 0;
            d.messages.forEach(function (m) { mobCwAppend(m.message, m.sender, m.time, m.admin_name||''); mobCwLastId = Math.max(mobCwLastId, m.id); });
            mobCwScroll();
        });
}
function mobCwPollNew() {
    if (!mobChatOpen) return;
    var fd = new FormData(); fd.append('action','get_messages'); fd.append('session_key',mobCwKey); fd.append('last_id',mobCwLastId);
    fetch('/admin/chat-ajax', { method:'POST', body:fd })
        .then(function (r) { return r.json(); })
        .then(function (d) {
            if (!d.ok || !d.messages) return;
            d.messages.forEach(function (m) {
                if (m.id > mobCwLastId && m.sender === 'admin') { mobCwAppend(m.message,'admin',m.time,m.admin_name||'Support'); mobCwLastId = m.id; mobCwScroll(); }
                else if (m.id > mobCwLastId) mobCwLastId = m.id;
            });
            var t = document.getElementById('mobCwTyping'); if (t) t.style.display = d.admin_typing ? '' : 'none';
        });
}
function mobCwSend() {
    if (mobCwSending) return;
    var inp = document.getElementById('mobCwInput'); var msg = inp.value.trim(); if (!msg) return;
    mobCwSending = true; mobCwAppend(msg,'user',mobCwNow(),''); inp.value = ''; mobCwScroll();
    var fd = new FormData(); fd.append('action','send'); fd.append('session_key',mobCwKey); fd.append('message',msg);
    fetch('/admin/chat-ajax', { method:'POST', body:fd })
        .then(function (r) { return r.json(); })
        .then(function () { mobCwLoadHistory(); })
        .finally(function () { mobCwSending = false; });
}
function mobCwAppend(text, sender, time, adminName) {
    var c  = document.getElementById('mobCwMessages');
    var ph = c.querySelector('.cw-msg-placeholder'); if (ph) c.innerHTML = '';
    var w  = document.createElement('div');
    w.style.cssText = 'display:flex;flex-direction:column;max-width:85%;' + (sender==='user' ? 'align-self:flex-end;align-items:flex-end;' : 'align-self:flex-start;align-items:flex-start;');
    var sl = sender==='admin' ? '<div style="font-size:10px;color:#25ABE1;font-weight:700;margin-bottom:3px;padding:0 4px;"><i class="bi bi-headset" style="margin-right:3px;"></i>'+escH(adminName||'Support')+'</div>' : '';
    
    // Connect to dynamic chat settings variables for bubbles
    var bs = sender==='user' 
        ? 'background:<?= $cwUserBg ?>;color:<?= $cwUserClr ?>;border-radius:16px 16px 4px 16px;' 
        : 'background:<?= $cwAdminBg ?>;color:<?= $cwAdminClr ?>;border:1px solid <?= $cwInpBorder ?>;border-radius:16px 16px 16px 4px;';
        
    w.innerHTML = sl + '<div style="' + bs + 'padding:8px 12px;font-size:13px;line-height:1.5;word-break:break-word;box-shadow:0 2px 8px rgba(0,0,0,.06);">' + escH(text) + '</div><div style="font-size:10px;color:#aaa;margin-top:3px;padding:0 4px;">' + (time||'') + '</div>';
    c.appendChild(w);
}
function mobCwScroll() { var m = document.getElementById('mobCwMessages'); if (m) m.scrollTop = m.scrollHeight; }
function mobCwNow()    { var d = new Date(); return String(d.getHours()).padStart(2,'0') + ':' + String(d.getMinutes()).padStart(2,'0'); }
function escH(s)       { return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }

// ESC key closes all overlays
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        mobCloseMenu();
        document.getElementById('ticketOverlay').classList.remove('open');
        if (mobChatOpen) mobToggleChat();
    }
});
</script>
</body>
</html>