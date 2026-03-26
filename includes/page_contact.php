<?php
// ============================================================
// CONTACT PAGE — Full Dynamic, Fully Responsive
// File: includes/page_contact.php
// ============================================================

$_ctMetaTitle = getSetting('contact_meta_title', '');
$_ctMetaDesc  = getSetting('contact_meta_description', '');
$pageTitle    = !empty($_ctMetaTitle)
    ? htmlspecialchars($_ctMetaTitle)
    : 'Contact Us | ' . getSetting('site_name', 'Tools');
$pageDesc = !empty($_ctMetaDesc)
    ? htmlspecialchars($_ctMetaDesc)
    : 'Get in touch with our support team.';

include __DIR__ . '/header.php';

$db       = getDB();
$siteName = getSetting('site_name', 'Tools Platform');

function ctGet($key, $default = '') {
    return htmlspecialchars(getSetting($key, $default));
}

// === HERO ===
$ctHeroTitle = ctGet('ct_hero_title', 'Contact Us');
$ctHeroDesc  = ctGet('ct_hero_desc',  'Have a question or need support? Our team is here for you 24/7.');

// === STATS ===
$statDefaults = [
    1 => ['num' => '24',   'suffix' => '/7',  'label' => 'Support Hours',  'icon' => 'bi-clock-fill',        'color' => '#FBA504'],
    2 => ['num' => '2',    'suffix' => 'h',   'label' => 'Avg Response',   'icon' => 'bi-lightning-fill',    'color' => '#25ABE1'],
    3 => ['num' => '99',   'suffix' => '%',   'label' => 'Satisfaction',   'icon' => 'bi-emoji-smile-fill',  'color' => '#4ade80'],
    4 => ['num' => '500',  'suffix' => '+',   'label' => 'Issues Solved',  'icon' => 'bi-check-circle-fill', 'color' => '#bb9af7'],
];

$ctStats = [];
for ($i = 1; $i <= 4; $i++) {
    $rawNum    = getSetting("ct_stat{$i}_num",    $statDefaults[$i]['num'] . $statDefaults[$i]['suffix']);
    $rawLabel  = getSetting("ct_stat{$i}_label",  $statDefaults[$i]['label']);
    $rawIcon   = getSetting("ct_stat{$i}_icon",   $statDefaults[$i]['icon']);
    $rawColor  = getSetting("ct_stat{$i}_color",  $statDefaults[$i]['color']);

    if (preg_match('/^(\d+\.?\d*)(\/\w+)$/', trim($rawNum), $m)) {
        $numericTarget = $m[1];
        $numericSuffix = $m[2];
        $isStatic      = false;
    } elseif (preg_match('/^[<>]?\s*(\d+\.?\d*)(.*)$/', $rawNum, $m)) {
        $numericTarget = $m[1];
        $numericSuffix = trim($m[2]);
        $isStatic      = false;
    } else {
        $numericTarget = $statDefaults[$i]['num'];
        $numericSuffix = $statDefaults[$i]['suffix'];
        $isStatic      = true;
    }

    $ctStats[$i] = [
        'raw'    => htmlspecialchars($rawNum),
        'target' => $numericTarget,
        'suffix' => htmlspecialchars($numericSuffix),
        'static' => $isStatic,
        'label'  => htmlspecialchars($rawLabel),
        'icon'   => htmlspecialchars($rawIcon),
        'color'  => htmlspecialchars($rawColor),
    ];
}

// === TICKET CARD ===
$ctTktTitle   = ctGet('ct_ticket_card_title',    'Open a Ticket');
$ctTktDesc    = ctGet('ct_ticket_card_desc',     'Submit a detailed support request and our team will respond within 2 hours.');
$ctTktIcon    = ctGet('ct_ticket_card_icon',     'bi-ticket-perforated-fill');
$ctTktIconBg  = ctGet('ct_ticket_card_icon_bg',  'rgba(37,171,225,0.12)');
$ctTktIconClr = ctGet('ct_ticket_card_icon_clr', '#25ABE1');
$ctTktBtnTxt  = ctGet('ct_ticket_btn_text',      'Open Ticket');
$ctTktBtnBg   = ctGet('ct_ticket_btn_bg',        'linear-gradient(135deg,#25ABE1,#0e4f72)');
$ctTktBtnClr  = ctGet('ct_ticket_btn_color',     '#ffffff');

// === CHAT CARD ===
$ctChatTitle   = ctGet('ct_chat_card_title',    'Start Live Chat');
$ctChatDesc    = ctGet('ct_chat_card_desc',     "Chat with our support team in real-time. We're online and ready to help!");
$ctChatIcon    = ctGet('ct_chat_card_icon',     'bi-chat-dots-fill');
$ctChatIconBg  = ctGet('ct_chat_card_icon_bg',  'rgba(251,165,4,0.12)');
$ctChatIconClr = ctGet('ct_chat_card_icon_clr', '#FBA504');
$ctChatBtnTxt  = ctGet('ct_chat_btn_text',      'Start Live Chat');
$ctChatBtnBg   = ctGet('ct_chat_btn_bg',        'linear-gradient(135deg,#FBA504,#e8940a)');
$ctChatBtnClr  = ctGet('ct_chat_btn_color',     '#ffffff');

// === TICKET FORM ===
$ctFormTitle   = ctGet('ct_form_title',       'Submit a Support Ticket');
$ctFormIcon    = ctGet('ct_form_title_icon',  'bi-ticket-perforated-fill');
$ctFormIconClr = ctGet('ct_form_title_color', '#25ABE1');
$ctSubjectLbl  = ctGet('ct_form_subject_lbl', 'Subject');
$ctSubjectPh   = ctGet('ct_form_subject_ph',  'Brief description of your issue');
$ctCatLbl      = ctGet('ct_form_cat_lbl',     'Category');
$ctPriLbl      = ctGet('ct_form_pri_lbl',     'Priority');
$ctMsgLbl      = ctGet('ct_form_msg_lbl',     'Describe your issue');
$ctMsgPh       = ctGet('ct_form_msg_ph',      'Please describe your issue in detail...');
$ctCatsRaw     = getSetting('ct_form_categories', 'General,Billing,Technical,Account,Other');
$ctCategories  = array_map('trim', explode(',', $ctCatsRaw));
$ctBtnTxt      = ctGet('ct_form_btn_text',    'Submit Ticket');
$ctBtnIcon     = ctGet('ct_form_btn_icon',    'bi-send-fill');
$ctBtnBg       = ctGet('ct_form_btn_bg',      'linear-gradient(135deg,#25ABE1,#0e4f72)');
$ctBtnClr      = ctGet('ct_form_btn_color',   '#ffffff');

// === SUCCESS POPUP ===
$ctSuccTitle   = ctGet('ct_success_title',    'Congratulations!');
$ctSuccSub     = ctGet('ct_success_subtitle', 'Ticket Submitted Successfully');
$ctSuccMsg     = ctGet('ct_success_msg',      'Your ticket has been received. Our support team will respond within 2 hours.');

// === CURRENT USER ===
$currentUser = validateSession();
$isLoggedIn  = !empty($currentUser);

// ============================================================
// DYNAMIC CHAT WIDGET SETTINGS 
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
$cwTogSize    = cwGet('chat_toggle_size',     '58');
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
$cwBoxWidth   = cwGet('chat_box_width',       '340');
?>

<style>
/* ============================================================
   CONTACT PAGE - Complete Styles
   Responsive: Desktop 1200px / Tablet 900px / Mobile 600px
   ============================================================ */
:root {
    --ct-brand:      #25ABE1;
    --ct-dark:       #0e4f72;
    --ct-accent:     #FBA504;
    --ct-white:      #ffffff;
    --ct-bg:         #f4f8fb;
    --ct-text:       #1a1a2e;
    --ct-muted:      #6c757d;
    --ct-border:     #e4eaf0;
    --ct-radius:     16px;
    --ct-shadow:     0 4px 24px rgba(14,79,114,0.08);
    --ct-transition: all 0.3s ease;
}
.ct-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
}

/* ============================================================
   CHAT BUTTON OVERRIDE LOGIC (Strictly for Contact Page)
   ============================================================ */
/* Hide the floating chat buttons by default on this Contact Page */
#cwBtn { display: none !important; }
#mobChatBtnIcon { display: none !important; }

/* Show them only when the user explicitly triggers "Start Live Chat" */
body.chat-active #cwBtn { display: flex !important; }
body.chat-active #mobChatBtnIcon { display: flex !important; }

/* ============================================================
   HERO SECTION
   ============================================================ */
.ct-hero {
    background: linear-gradient(135deg, #08283e 0%, #0e4f72 50%, #175f87 100%);
    padding: 60px 0 56px;
    position: relative;
    overflow: hidden;
    margin-top: 0;
}
.ct-hero::before {
    content: '';
    position: absolute; inset: 0;
    background:
        radial-gradient(ellipse 60% 50% at 80% 50%, rgba(37,171,225,0.12) 0%, transparent 70%),
        radial-gradient(ellipse 40% 60% at 10% 80%, rgba(251,165,4,0.07) 0%, transparent 70%);
    pointer-events: none;
}
.ct-hero-inner {
    position: relative; z-index: 2;
    text-align: center;
}

/* BREADCRUMB */
.ct-hero-breadcrumb {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    margin-bottom: 22px;
    font-size: 13px;
    font-weight: 600;
    flex-wrap: wrap;
}
.ct-hero-breadcrumb a {
    color: rgba(255,255,255,0.60);
    text-decoration: none;
    transition: color 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.ct-hero-breadcrumb a i {
    font-size: 12px;
    color: rgba(255,255,255,0.45);
    transition: color 0.2s;
}
.ct-hero-breadcrumb a:hover,
.ct-hero-breadcrumb a:hover i {
    color: #FBA504;
}
.ct-breadcrumb-sep {
    color: rgba(255,255,255,0.28);
    font-size: 10px;
}
.ct-breadcrumb-current {
    color: #FBA504;
    font-weight: 700;
}

.ct-hero-badge {
    display: inline-flex; align-items: center; gap: 8px;
    background: rgba(37,171,225,0.15);
    border: 1px solid rgba(37,171,225,0.3);
    color: #7dd8f5;
    font-size: 12px; font-weight: 800;
    padding: 6px 18px; border-radius: 50px;
    margin-bottom: 20px;
    letter-spacing: 0.8px; text-transform: uppercase;
}
.ct-hero-title {
    font-size: clamp(28px, 4vw, 48px);
    font-weight: 900; color: #fff;
    line-height: 1.1; letter-spacing: -1px;
    margin-bottom: 16px;
}
.ct-hero-title .ct-accent {
    background: linear-gradient(135deg, var(--ct-accent), #ffcc55);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.ct-hero-subtitle {
    font-size: clamp(15px, 1.8vw, 18px);
    color: rgba(255,255,255,0.68);
    max-width: 580px; margin: 0 auto 36px;
    line-height: 1.75;
}

/* STATS STRIP */
.ct-hero-stats {
    display: flex; align-items: stretch; justify-content: center;
    flex-wrap: nowrap;
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 16px; overflow: hidden;
    max-width: 700px; margin: 8px auto 0;
    background: rgba(255,255,255,0.04);
    backdrop-filter: blur(8px);
}
.ct-hero-stat {
    flex: 1; padding: 20px 16px; text-align: center;
    border-right: 1px solid rgba(255,255,255,0.1);
    transition: background 0.2s;
}
.ct-hero-stat:last-child { border-right: none; }
.ct-hero-stat:hover { background: rgba(255,255,255,0.06); }
.ct-stat-icon  { display: block; font-size: 16px; margin-bottom: 8px; opacity: 0.75; }
.ct-stat-num   { display: block; font-size: clamp(22px, 3vw, 30px); font-weight: 900; color: #fff; line-height: 1; letter-spacing: -0.5px; }
.ct-stat-label { display: block; font-size: 11px; font-weight: 700; color: rgba(255,255,255,0.5); text-transform: uppercase; letter-spacing: 0.7px; margin-top: 6px; }

/* ============================================================
   CARDS SECTION
   ============================================================ */
.ct-cards-section { padding: 80px 0 70px; background: var(--ct-bg); }
.ct-section-header { text-align: center; margin-bottom: 50px; }
.ct-section-badge {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(37,171,225,0.08); color: var(--ct-brand);
    font-size: 11px; font-weight: 800; padding: 5px 16px;
    border-radius: 50px; border: 1px solid rgba(37,171,225,0.2);
    letter-spacing: 1.2px; text-transform: uppercase; margin-bottom: 14px;
}
.ct-section-title { font-size: clamp(24px, 3vw, 36px); font-weight: 900; color: var(--ct-text); letter-spacing: -0.5px; margin-bottom: 12px; line-height: 1.2; }
.ct-section-desc  { font-size: 16px; color: var(--ct-muted); max-width: 520px; margin: 0 auto; line-height: 1.7; }
.ct-cards-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 28px; max-width: 860px; margin: 0 auto; }

.ct-card {
    background: var(--ct-white); border-radius: 24px;
    padding: 40px 36px; border: 1px solid var(--ct-border);
    box-shadow: var(--ct-shadow);
    display: flex; flex-direction: column; gap: 20px;
    transition: var(--ct-transition);
    position: relative; overflow: hidden;
}
.ct-card::before {
    content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
    border-radius: 24px 24px 0 0; opacity: 0; transition: opacity 0.3s; z-index: 2;
}
.ct-card::after {
    content: ''; position: absolute; top: -38px; right: -38px;
    width: 130px; height: 130px; border-radius: 50%;
    opacity: 0.07; transition: opacity 0.3s, transform 0.4s; pointer-events: none;
}
.ct-card:hover { transform: translateY(-5px); box-shadow: 0 20px 50px rgba(14,79,114,0.12); }
.ct-card:hover::before { opacity: 1; }
.ct-card:hover::after  { opacity: 0.13; transform: scale(1.08); }
.ct-card-ticket::before { background: linear-gradient(90deg,#25ABE1,#0e4f72); }
.ct-card-ticket::after  { background: radial-gradient(circle, #25ABE1, #0e4f72); }
.ct-card-chat::before   { background: linear-gradient(90deg,#FBA504,#e8940a); }
.ct-card-chat::after    { background: radial-gradient(circle, #FBA504, #e8940a); }
.ct-card-icon-wrap {
    width: 72px; height: 72px; border-radius: 20px;
    display: flex; align-items: center; justify-content: center;
    font-size: 30px; flex-shrink: 0; transition: transform 0.3s;
    position: relative;
    box-shadow: 0 0 0 8px rgba(255,255,255,0.6), 0 8px 24px rgba(0,0,0,0.10);
}
.ct-card-icon-wrap::before {
    content: ''; position: absolute; inset: -10px; border-radius: 26px;
    opacity: 0.12; z-index: 0; transition: opacity 0.3s;
}
.ct-card-icon-wrap i { position: relative; z-index: 1; }
.ct-card-ticket .ct-card-icon-wrap::before { background: radial-gradient(circle at 30% 30%, #25ABE1, #0e4f72); }
.ct-card-chat   .ct-card-icon-wrap::before { background: radial-gradient(circle at 30% 30%, #FBA504, #e8940a); }
.ct-card:hover .ct-card-icon-wrap          { transform: scale(1.1) rotate(-3deg); }
.ct-card:hover .ct-card-icon-wrap::before  { opacity: 0.22; }
.ct-card-title    { font-size: 22px; font-weight: 900; color: var(--ct-text); letter-spacing: -0.3px; margin-bottom: 8px; }
.ct-card-desc     { font-size: 14px; color: var(--ct-muted); line-height: 1.75; flex: 1; }
.ct-card-features { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 7px; }
.ct-card-features li   { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--ct-muted); }
.ct-card-features li i { font-size: 14px; flex-shrink: 0; }
.ct-card-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    padding: 13px 26px; border-radius: 12px; font-size: 15px; font-weight: 800;
    cursor: pointer; border: none; text-decoration: none; width: 100%;
    transition: var(--ct-transition); letter-spacing: 0.3px;
}
.ct-card-btn:hover { filter: brightness(1.08); transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.15); }

/* Decorative corner circle on cards */
.ct-card-deco-circle {
    position: absolute; top: -30px; right: -30px;
    width: 120px; height: 120px; border-radius: 50%;
    pointer-events: none; z-index: 1;
    transition: transform 0.4s ease, opacity 0.3s ease;
}
.ct-card-deco-circle::after {
    content: ''; position: absolute; top: 22px; left: 22px;
    width: 76px; height: 76px; border-radius: 50%; opacity: 0.45;
}
.ct-card-ticket .ct-card-deco-circle       { background: radial-gradient(circle at 40% 40%, rgba(37,171,225,0.22), rgba(14,79,114,0.10)); border: 2px solid rgba(37,171,225,0.18); }
.ct-card-ticket .ct-card-deco-circle::after{ background: radial-gradient(circle, rgba(37,171,225,0.15), transparent); border: 1.5px solid rgba(37,171,225,0.14); }
.ct-card-chat   .ct-card-deco-circle       { background: radial-gradient(circle at 40% 40%, rgba(251,165,4,0.22), rgba(232,148,10,0.10)); border: 2px solid rgba(251,165,4,0.18); }
.ct-card-chat   .ct-card-deco-circle::after{ background: radial-gradient(circle, rgba(251,165,4,0.15), transparent); border: 1.5px solid rgba(251,165,4,0.14); }
.ct-card:hover .ct-card-deco-circle        { transform: scale(1.12) rotate(8deg); }

/* ============================================================
   TICKET FORM MODAL - Professional Design
   ============================================================ */
.ct-modal-overlay {
    display: none; position: fixed; inset: 0; z-index: 9998;
    background: rgba(8,40,62,0.72);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    align-items: center; justify-content: center; padding: 20px;
}
.ct-modal-overlay.active { display: flex; animation: ctFadeIn 0.28s ease; }
@keyframes ctFadeIn { from{opacity:0} to{opacity:1} }

.ct-modal {
    background: #fff; border-radius: 24px;
    width: 100%; max-width: 560px;
    max-height: 94vh; overflow-y: auto;
    box-shadow: 0 40px 100px rgba(8,40,62,0.30), 0 0 0 1px rgba(37,171,225,0.10);
    animation: ctModalPop 0.38s cubic-bezier(0.175,0.885,0.32,1.275);
    scrollbar-width: thin;
    scrollbar-color: #e4eaf0 transparent;
}
.ct-modal::-webkit-scrollbar       { width: 5px; }
.ct-modal::-webkit-scrollbar-track { background: transparent; }
.ct-modal::-webkit-scrollbar-thumb { background: #d8e4ee; border-radius: 10px; }

@keyframes ctModalPop {
    from { opacity:0; transform: scale(0.88) translateY(28px); }
    to   { opacity:1; transform: scale(1)    translateY(0);    }
}

/* Modal Header */
.ct-modal-header {
    padding: 22px 26px 18px;
    border-bottom: 1px solid #edf2f7;
    display: flex; align-items: center; gap: 14px;
    background: linear-gradient(135deg, #f7fbff 0%, #fff 100%);
    border-radius: 24px 24px 0 0;
    position: sticky; top: 0; z-index: 5;
    overflow: hidden;
}
/* Left blue accent bar */
.ct-modal-header::before {
    content: ''; position: absolute; left: 0; top: 18%; bottom: 18%;
    width: 4px; border-radius: 0 4px 4px 0;
    background: linear-gradient(180deg, #25ABE1 0%, #0e4f72 100%);
}
/* Top-right decorative glow inside header */
.ct-modal-header::after {
    content: ''; position: absolute; top: -20px; right: -20px;
    width: 100px; height: 100px; border-radius: 50%;
    background: radial-gradient(circle, rgba(37,171,225,0.08), transparent);
    pointer-events: none;
}
.ct-modal-icon {
    width: 54px; height: 54px; border-radius: 16px;
    display: flex; align-items: center; justify-content: center;
    font-size: 24px; flex-shrink: 0;
    background: linear-gradient(135deg, rgba(37,171,225,0.13), rgba(14,79,114,0.07));
    box-shadow: 0 0 0 7px rgba(37,171,225,0.07), 0 4px 12px rgba(37,171,225,0.15);
    position: relative; z-index: 1;
}
.ct-modal-title-wrap { flex: 1; min-width: 0; position: relative; z-index: 1; }
.ct-modal-title {
    font-size: 17px; font-weight: 900; color: var(--ct-dark);
    letter-spacing: -0.3px;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.ct-modal-sub {
    font-size: 12px; color: var(--ct-muted); margin-top: 3px;
    display: flex; align-items: center; gap: 5px;
}
.ct-modal-sub::before {
    content: ''; display: inline-block; width: 7px; height: 7px;
    background: #4ade80; border-radius: 50%;
    box-shadow: 0 0 0 2px rgba(74,222,128,0.25); flex-shrink: 0;
}
.ct-modal-close {
    margin-left: auto; flex-shrink: 0; position: relative; z-index: 1;
    width: 36px; height: 36px; border-radius: 50%;
    border: 1.5px solid #e4eaf0; background: #f7fbff; cursor: pointer;
    font-size: 13px; color: #8c9db5;
    display: flex; align-items: center; justify-content: center;
    transition: all 0.25s ease;
}
.ct-modal-close:hover { background: #fef2f2; color: #dc3545; border-color: #fecaca; transform: rotate(90deg); }

/* Modal body / footer */
.ct-modal-body   { padding: 22px 26px 6px; }
.ct-modal-footer { padding: 10px 26px 22px; }

/* Form section divider with icon */
.ct-form-section {
    display: flex; align-items: center; gap: 8px;
    margin-bottom: 14px; margin-top: 2px;
    padding-bottom: 9px;
    border-bottom: 1.5px dashed rgba(37,171,225,0.18);
}
.ct-form-section i { font-size: 14px; color: #25ABE1; flex-shrink: 0; }
.ct-form-section-title {
    font-size: 11px; font-weight: 800; color: #25ABE1;
    text-transform: uppercase; letter-spacing: 1.3px;
}

/* Field styles */
.ct-field { margin-bottom: 15px; }
.ct-label {
    display: flex; align-items: center; gap: 6px;
    font-size: 13px; font-weight: 700; color: #2d3e50; margin-bottom: 7px;
}
.ct-label > i { font-size: 14px; color: #25ABE1; flex-shrink: 0; }
.ct-req { color: #e53e3e; margin-left: 1px; }

/* Input / Select / Textarea */
.ct-input, .ct-select, .ct-textarea {
    width: 100%; padding: 11px 14px;
    border: 1.5px solid #dde6ef; border-radius: 11px;
    font-size: 14px; font-family: inherit; outline: none;
    background: #f8fafc; color: var(--ct-text);
    transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
    box-sizing: border-box;
}
.ct-input:hover,  .ct-select:hover,  .ct-textarea:hover  { border-color: #a8c8e0; }
.ct-input:focus,  .ct-select:focus,  .ct-textarea:focus  { border-color: #25ABE1; box-shadow: 0 0 0 3px rgba(37,171,225,0.13); background: #fff; }

/* Select — brand colored custom arrow */
.ct-select {
    appearance: none; -webkit-appearance: none; cursor: pointer;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 16 16'%3E%3Cpath fill='%2325ABE1' d='M7.247 11.14L2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
    background-repeat: no-repeat; background-position: right 13px center;
    padding-right: 38px;
}
/* Select option brand colors on selection */
.ct-select option { background: #fff; color: #1a1a2e; }
.ct-select option:checked { background-color: #25ABE1 !important; color: #fff !important; }

/* Error state */
.ct-input.err, .ct-select.err, .ct-textarea.err {
    border-color: #e53e3e; box-shadow: 0 0 0 3px rgba(229,62,62,0.10);
    animation: ctShake 0.4s ease;
}
@keyframes ctShake {
    0%,100%{ transform:translateX(0);   }
    20%    { transform:translateX(-5px); }
    40%    { transform:translateX(5px);  }
    60%    { transform:translateX(-3px); }
    80%    { transform:translateX(3px);  }
}

.ct-field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
.ct-textarea  { resize: vertical; min-height: 120px; line-height: 1.65; }

.ct-err-msg {
    display: none; align-items: center; gap: 4px;
    color: #e53e3e; font-size: 12px; font-weight: 600; margin-top: 5px;
}
.ct-err-msg.show { display: flex; }
.ct-err-msg i    { font-size: 11px; flex-shrink: 0; }

.ct-char-count { font-size: 11px; color: var(--ct-muted); text-align: right; margin-top: 4px; }

.ct-login-note {
    background: #fffbeb; border: 1.5px solid #fcd34d;
    border-radius: 11px; padding: 11px 14px;
    font-size: 13px; font-weight: 600;
    display: flex; align-items: center; gap: 10px;
    margin-bottom: 16px; color: #92400e;
}
.ct-login-note i { color: #d97706; font-size: 16px; flex-shrink: 0; }

/* Submit button */
.ct-submit-btn {
    width: 100%; padding: 14px 20px; border-radius: 13px; border: none;
    font-size: 15px; font-weight: 800; cursor: pointer; letter-spacing: 0.3px;
    display: flex; align-items: center; justify-content: center; gap: 9px;
    transition: var(--ct-transition); position: relative; overflow: hidden;
}
.ct-submit-btn::after { content: ''; position: absolute; inset: 0; background: rgba(255,255,255,0); transition: background 0.2s; }
.ct-submit-btn:hover:not(:disabled)::after { background: rgba(255,255,255,0.09); }
.ct-submit-btn:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 10px 28px rgba(0,0,0,0.20); }
.ct-submit-btn:disabled { opacity: 0.65; cursor: not-allowed; transform: none; }

/* ============================================================
   FIREWORKS CANVAS
   ============================================================ */
#ct-fw-canvas { display: none; position: fixed; inset: 0; z-index: 10000; pointer-events: none; }

/* ============================================================
   SUCCESS POPUP
   ============================================================ */
.ct-succ-overlay {
    display: none; position: fixed; inset: 0; z-index: 10001;
    background: rgba(14,79,114,0.6); backdrop-filter: blur(8px);
    align-items: center; justify-content: center; padding: 20px;
}
.ct-succ-overlay.active { display: flex; }
.ct-succ-card {
    background: #fff; border-radius: 28px; padding: 40px 36px; text-align: center;
    max-width: 460px; width: 100%; box-shadow: 0 40px 100px rgba(0,0,0,0.25);
    animation: ctSuccPop 0.5s cubic-bezier(0.175,0.885,0.32,1.275) 0.3s both;
    position: relative; overflow: hidden;
}
@keyframes ctSuccPop { from{opacity:0;transform:scale(0.8) translateY(40px)} to{opacity:1;transform:scale(1) translateY(0)} }
.ct-succ-card::before {
    content:''; position:absolute; top:0; left:0; right:0; height:4px;
    background: linear-gradient(90deg,#25ABE1,#4ade80,#FBA504,#25ABE1);
    background-size: 300% 100%; animation: ctRainbow 3s linear infinite;
}
@keyframes ctRainbow { 0%{background-position:0%} 100%{background-position:300%} }
.ct-succ-icon {
    width: 80px; height: 80px; border-radius: 50%;
    background: linear-gradient(135deg,#25ABE1,#0e4f72);
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 16px; font-size: 36px; color: #fff;
    box-shadow: 0 12px 30px rgba(37,171,225,0.4);
    animation: ctSuccBounce 0.6s cubic-bezier(0.175,0.885,0.32,1.275) 0.5s both;
}
@keyframes ctSuccBounce { from{transform:scale(0)} to{transform:scale(1)} }
.ct-succ-title    { font-size: 26px; font-weight: 900; color: var(--ct-dark); letter-spacing: -0.5px; margin-bottom: 6px; }
.ct-succ-subtitle { font-size: 15px; font-weight: 700; color: var(--ct-brand); margin-bottom: 14px; }
.ct-succ-ticket {
    display: inline-flex; align-items: center; gap: 8px;
    background: #f0f8ff; border: 2px solid #d0eaf8;
    color: var(--ct-dark); font-size: 14px; font-weight: 800;
    padding: 9px 20px; border-radius: 50px; letter-spacing: 1px; margin-bottom: 16px;
}
.ct-succ-summary { background: #f4f8fb; border: 1px solid #e4eaf0; border-radius: 14px; padding: 4px 16px; margin-bottom: 14px; text-align: left; }
.ct-ss-row { display: flex; align-items: flex-start; gap: 10px; padding: 10px 0; border-bottom: 1px solid #edf1f5; font-size: 13px; }
.ct-ss-row:last-child { border-bottom: none; }
.ct-ss-key { font-weight: 800; color: var(--ct-dark); min-width: 82px; flex-shrink: 0; display: flex; align-items: center; gap: 5px; }
.ct-ss-key i { color: var(--ct-brand); font-size: 12px; }
.ct-ss-val { color: var(--ct-muted); word-break: break-word; flex: 1; }
.ct-succ-msg { font-size: 13px; color: var(--ct-muted); line-height: 1.7; margin-bottom: 20px; }
.ct-succ-btn {
    display: inline-flex; align-items: center; gap: 8px; padding: 12px 32px;
    border-radius: 12px; border: none;
    background: linear-gradient(135deg,#25ABE1,#0e4f72);
    color: #fff; font-size: 15px; font-weight: 800;
    cursor: pointer; transition: var(--ct-transition);
}
.ct-succ-btn:hover { filter: brightness(1.1); transform: translateY(-2px); }

/* ============================================================
   RESPONSIVE - Tablet (max 900px)
   ============================================================ */
@media (max-width: 900px) {
    .ct-cards-grid { grid-template-columns: 1fr; max-width: 500px; }
    .ct-hero-stats { display: grid; grid-template-columns: 1fr 1fr; max-width: 100%; border-radius: 14px; }
    .ct-hero-stat  { border-right: none; border-bottom: none; padding: 18px 12px; box-shadow: 1px 0 0 rgba(255,255,255,0.1), 0 1px 0 rgba(255,255,255,0.1); }
    .ct-hero-stat:nth-child(2n) { box-shadow: 0 1px 0 rgba(255,255,255,0.1); }
    .ct-hero-stat:nth-child(3)  { box-shadow: 1px 0 0 rgba(255,255,255,0.1); }
    .ct-hero-stat:nth-child(4)  { box-shadow: none; }
    .ct-stat-num   { font-size: 24px; }
    .ct-stat-label { font-size: 10px; }
}
/* Mobile (max 600px) */
@media (max-width: 600px) {
    .ct-hero          { padding: 44px 0 40px; }
    .ct-cards-section { padding: 50px 0; }
    .ct-card          { padding: 28px 22px; }
    .ct-field-row     { grid-template-columns: 1fr; }
    .ct-succ-card     { padding: 32px 20px; }
    .ct-hero-stats    { border-radius: 12px; }
    .ct-hero-stat     { padding: 14px 10px; }
    .ct-stat-num      { font-size: 20px; }
    .ct-modal-body    { padding: 18px 18px 6px; }
    .ct-modal-footer  { padding: 8px 18px 18px; }
    .ct-modal-header  { padding: 18px 18px 14px; }
}
/* Small mobile (max 480px) */
@media (max-width: 480px) {
    .ct-container  { padding: 0 16px; }
    .ct-hero-title { font-size: 26px; }
    .ct-succ-title { font-size: 22px; }
    .ct-modal      { border-radius: 20px; }
    .ct-succ-card  { padding: 28px 14px; }
}

/* ============================================================
   DYNAMIC CHAT WIDGET POPUP - Desktop/Mobile Settings
   ============================================================ */
/* Desktop */
@media (min-width: 992px) {
    .cw-popup-wrap {
        display: none; position: fixed; bottom: 96px; right: 28px; z-index: 9001;
        width: <?= $cwBoxWidth ?>px; height: 480px; flex-direction: column;
        background: #fff; border-radius: <?= $cwBoxRadius ?>px; overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,0.2); border: 1px solid <?= $cwInpBorder ?>;
    }
    .cw-popup-wrap.open { display: flex; }
}

/* Mobile & Tablet */
@media (max-width: 991px) {
    .cw-popup-wrap {
        display: none; position: fixed;
        bottom: 85px; left: 50%; transform: translateX(-50%);
        z-index: 99997; width: calc(100% - 32px); max-width: 400px;
        background: #fff; border-radius: <?= $cwBoxRadius ?>px; overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,0.25); border: 1px solid <?= $cwInpBorder ?>;
    }
    .cw-popup-wrap.open { 
        display: block; 
        animation: chatPopUp 0.35s cubic-bezier(0.2, 0.8, 0.2, 1) forwards; 
    }
    .cw-messages-area {
        height: 300px;
    }
}
@keyframes chatPopUp {
    0% { opacity: 0; transform: translate(-50%, 30px); }
    100% { opacity: 1; transform: translate(-50%, 0); }
}
</style>

<!-- ===== FIREWORKS CANVAS ===== -->
<canvas id="ct-fw-canvas"></canvas>

<!-- ============================================================
     SUCCESS POPUP
     ============================================================ -->
<div id="ctSuccOverlay" class="ct-succ-overlay">
    <div class="ct-succ-card">
        <div class="ct-succ-icon">
            <i class="bi bi-check-circle-fill"></i>
        </div>
        <div class="ct-succ-title"><?= $ctSuccTitle ?></div>
        <div class="ct-succ-subtitle"><?= $ctSuccSub ?></div>
        <div class="ct-succ-ticket">
            <i class="bi bi-ticket-perforated-fill" style="color:#25ABE1;"></i>
            <span id="ctTicketNumTxt">TKT-000000</span>
        </div>
        <div id="ctSuccSummary" class="ct-succ-summary" style="display:none;"></div>
        <div class="ct-succ-msg"><?= $ctSuccMsg ?></div>
        <button class="ct-succ-btn" onclick="ctCloseSucc()">
            <i class="bi bi-check-lg"></i> Got it, Thanks!
        </button>
    </div>
</div>

<!-- ============================================================
     TICKET FORM MODAL - Professional UI
     ============================================================ -->
<div id="ctTicketModal" class="ct-modal-overlay"
     onclick="if(event.target===this)ctCloseModal()">
    <div class="ct-modal">

        <!-- Modal Header - fully dynamic from admin -->
        <div class="ct-modal-header">
            <div class="ct-modal-icon">
                <i class="bi <?= $ctFormIcon ?>"
                   style="color:<?= $ctFormIconClr ?>;"></i>
            </div>
            <div class="ct-modal-title-wrap">
                <div class="ct-modal-title"><?= $ctFormTitle ?></div>
                <div class="ct-modal-sub">All fields marked <span style="color:#e53e3e;font-weight:800;">*</span> are required</div>
            </div>
            <button class="ct-modal-close" onclick="ctCloseModal()" title="Close">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="ct-modal-body">

            <!-- Login notice -->
            <?php if (!$isLoggedIn): ?>
            <div class="ct-login-note">
                <i class="bi bi-shield-lock-fill"></i>
                <span>Please <a href="/login" style="color:#d97706;font-weight:800;text-decoration:underline;">log in</a> to submit a support ticket.</span>
            </div>
            <?php endif; ?>

            <!-- Section: Ticket Details -->
            <div class="ct-form-section">
                <i class="bi bi-info-circle-fill"></i>
                <span class="ct-form-section-title">Ticket Details</span>
            </div>

            <!-- Subject - dynamic label from admin -->
            <div class="ct-field">
                <label class="ct-label" for="ctSubject">
                    <i class="bi bi-card-heading"></i>
                    <?= $ctSubjectLbl ?> <span class="ct-req">*</span>
                </label>
                <input type="text" id="ctSubject" class="ct-input"
                       placeholder="<?= $ctSubjectPh ?>"
                       autocomplete="off" maxlength="150">
                <div class="ct-err-msg" id="ctErrSubject">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    Please enter a subject.
                </div>
            </div>

            <!-- Section: Classification -->
            <div class="ct-form-section" style="margin-top:18px;">
                <i class="bi bi-sliders"></i>
                <span class="ct-form-section-title">Classification</span>
            </div>

            <!-- Category + Priority side by side -->
            <div class="ct-field-row">
                <!-- Category - dynamic label from admin -->
                <div class="ct-field" style="margin-bottom:0;">
                    <label class="ct-label" for="ctCategory">
                        <i class="bi bi-grid-3x3-gap-fill"></i>
                        <?= $ctCatLbl ?>
                    </label>
                    <select id="ctCategory" class="ct-select">
                        <?php foreach ($ctCategories as $cat): ?>
                        <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <!-- Priority - dynamic label from admin -->
                <div class="ct-field" style="margin-bottom:0;">
                    <label class="ct-label" for="ctPriority">
                        <i class="bi bi-flag-fill"></i>
                        <?= $ctPriLbl ?>
                    </label>
                    <select id="ctPriority" class="ct-select">
                        <option value="low">&#x1F7E2; Low</option>
                        <option value="medium" selected>&#x1F7E1; Medium</option>
                        <option value="high">&#x1F7E0; High</option>
                        <option value="urgent">&#x1F534; Urgent</option>
                    </select>
                </div>
            </div>

            <!-- Section: Message -->
            <div class="ct-form-section" style="margin-top:20px;">
                <i class="bi bi-chat-left-text-fill"></i>
                <span class="ct-form-section-title">Message</span>
            </div>

            <!-- Message - dynamic label + placeholder from admin -->
            <div class="ct-field">
                <label class="ct-label" for="ctMessage">
                    <i class="bi bi-pencil-fill"></i>
                    <?= $ctMsgLbl ?> <span class="ct-req">*</span>
                </label>
                <textarea id="ctMessage" class="ct-textarea"
                          placeholder="<?= $ctMsgPh ?>"
                          maxlength="2000"
                          oninput="ctUpdateCount(this)"></textarea>
                <div class="ct-char-count">
                    <span id="ctCharCount">0</span> / 2000 characters
                </div>
                <div class="ct-err-msg" id="ctErrMessage">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    Please describe your issue.
                </div>
            </div>

        </div>

        <!-- Modal Footer - submit button fully dynamic -->
        <div class="ct-modal-footer">
            <button id="ctSubmitBtn" class="ct-submit-btn"
                    style="background:<?= $ctBtnBg ?>;color:<?= $ctBtnClr ?>;"
                    onclick="ctSubmit()">
                <i class="bi <?= $ctBtnIcon ?>" id="ctBtnIcon"></i>
                <span id="ctBtnTxt"><?= $ctBtnTxt ?></span>
            </button>
        </div>

    </div>
</div>

<!-- ============================================================
     HERO SECTION
     ============================================================ -->
<section class="ct-hero">
    <div class="ct-container">
        <div class="ct-hero-inner">

            <!-- Breadcrumb: Home (white -> yellow on hover) > Contact Us (always yellow) -->
            <nav class="ct-hero-breadcrumb" aria-label="Breadcrumb">
                <a href="/"><i class="bi bi-house-fill"></i> Home</a>
                <i class="bi bi-chevron-right ct-breadcrumb-sep"></i>
                <span class="ct-breadcrumb-current">Contact Us</span>
            </nav>

            <!-- Badge -->
            <div class="ct-hero-badge">
                <i class="bi bi-headset"></i>
                Contact Us
            </div>

            <!-- Title - last word yellow gradient -->
            <h1 class="ct-hero-title">
                <?php
                $titleWords = explode(' ', trim(getSetting('ct_hero_title', 'Contact Us')));
                $lastWord   = array_pop($titleWords);
                if (!empty($titleWords)) {
                    echo htmlspecialchars(implode(' ', $titleWords)) . ' ';
                }
                echo '<span class="ct-accent">' . htmlspecialchars($lastWord) . '</span>';
                ?>
            </h1>

            <!-- Subtitle - dynamic from admin -->
            <p class="ct-hero-subtitle"><?= $ctHeroDesc ?></p>

            <!-- Stats strip with counter animation -->
            <div class="ct-hero-stats" id="ctStatsStrip">
                <?php for ($i = 1; $i <= 4; $i++): $s = $ctStats[$i]; ?>
                <div class="ct-hero-stat">
                    <i class="bi <?= $s['icon'] ?> ct-stat-icon"
                       style="color:<?= $s['color'] ?>;"></i>
                    <?php if ($s['static']): ?>
                    <span class="ct-stat-num"><?= $s['raw'] ?></span>
                    <?php else: ?>
                    <span class="ct-stat-num"
                          data-target="<?= htmlspecialchars($s['target']) ?>"
                          data-suffix="<?= $s['suffix'] ?>">
                        0<?= $s['suffix'] ?>
                    </span>
                    <?php endif; ?>
                    <span class="ct-stat-label"><?= $s['label'] ?></span>
                </div>
                <?php endfor; ?>
            </div>

        </div>
    </div>
</section>

<!-- ============================================================
     SUPPORT OPTIONS CARDS SECTION
     ============================================================ -->
<section class="ct-cards-section">
    <div class="ct-container">

        <div class="ct-section-header">
            <div class="ct-section-badge">
                <i class="bi bi-headset"></i> Support Options
            </div>
            <h2 class="ct-section-title"><?= ctGet('ct_support_section_title','How Can We Help You?') ?></h2>
            <p class="ct-section-desc">
                <?= ctGet('ct_support_section_desc','Choose the support channel that works best for you. We are here 24/7.') ?>
            </p>
        </div>

        <div class="ct-cards-grid">

            <!-- Open a Ticket Card -->
            <div class="ct-card ct-card-ticket">
                <span class="ct-card-deco-circle" aria-hidden="true"></span>
                <div class="ct-card-icon-wrap"
                     style="background:<?= $ctTktIconBg ?>;color:<?= $ctTktIconClr ?>;">
                    <i class="bi <?= $ctTktIcon ?>"></i>
                </div>
                <div>
                    <h3 class="ct-card-title"><?= $ctTktTitle ?></h3>
                    <p class="ct-card-desc"><?= $ctTktDesc ?></p>
                </div>
                <ul class="ct-card-features">
                    <li><i class="bi bi-check-circle-fill" style="color:#25ABE1;"></i> 24/7 ticket support</li>
                    <li><i class="bi bi-check-circle-fill" style="color:#25ABE1;"></i> Response within 2 hours</li>
                    <li><i class="bi bi-check-circle-fill" style="color:#25ABE1;"></i> Track your ticket status anytime</li>
                </ul>
                <button class="ct-card-btn"
                        style="background:<?= $ctTktBtnBg ?>;color:<?= $ctTktBtnClr ?>;"
                        onclick="ctOpenModal()">
                    <i class="bi <?= $ctTktIcon ?>"></i>
                    <?= $ctTktBtnTxt ?>
                </button>
            </div>

            <!-- Live Chat Card -->
            <div class="ct-card ct-card-chat">
                <span class="ct-card-deco-circle" aria-hidden="true"></span>
                <div class="ct-card-icon-wrap"
                     style="background:<?= $ctChatIconBg ?>;color:<?= $ctChatIconClr ?>;">
                    <i class="bi <?= $ctChatIcon ?>"></i>
                </div>
                <div>
                    <h3 class="ct-card-title"><?= $ctChatTitle ?></h3>
                    <p class="ct-card-desc"><?= $ctChatDesc ?></p>
                </div>
                <ul class="ct-card-features">
                    <li><i class="bi bi-check-circle-fill" style="color:#FBA504;"></i> Real-time live chat</li>
                    <li><i class="bi bi-check-circle-fill" style="color:#FBA504;"></i> Instant responses from support</li>
                    <li><i class="bi bi-check-circle-fill" style="color:#FBA504;"></i> Available during business hours</li>
                </ul>
                <button class="ct-card-btn"
                        style="background:<?= $ctChatBtnBg ?>;color:<?= $ctChatBtnClr ?>;"
                        onclick="ctOpenChatBox()">
                    <i class="bi <?= $ctChatIcon ?>"></i>
                    <?= $ctChatBtnTxt ?>
                </button>
            </div>

        </div>
    </div>
</section>

<!-- ============================================================
     DYNAMIC DEXTOP & MOBILE LIVE CHAT WIDGET
     ============================================================ -->
<div class="cw-popup-wrap" id="ctPageChatBox">
    
    <div style="background:<?= $cwHdrBg ?>;padding:14px 16px;display:flex;align-items:center;gap:10px;">
        <div style="width:38px;height:38px;background:<?= $cwHdrIconBg ?>;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:18px;color:#fff;flex-shrink:0;">
            <i class="bi <?= $cwHdrIcon ?>"></i>
        </div>
        <div style="flex:1;">
            <div style="color:#fff;font-weight:800;font-size:14px;"><?= $cwTitle ?></div>
            <div style="color:rgba(255,255,255,.75);font-size:11px;">
                <span style="display:inline-block;width:7px;height:7px;background:#4ade80;border-radius:50%;margin-right:4px;"></span><?= $cwSubtitle ?>
            </div>
        </div>
        <button onclick="ctCloseChatBox()" style="background:rgba(255,255,255,.15);border:none;color:#fff;width:28px;height:28px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:13px;">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div id="ctCwMessages" class="cw-messages-area" style="flex:1;overflow-y:auto;padding:12px;background:<?= $cwBodyBg ?>;display:flex;flex-direction:column;gap:8px;">
        <div class="cw-msg-placeholder" style="text-align:center;padding:20px;color:#aaa;font-size:13px;">
            <i class="bi bi-chat-heart" style="font-size:28px;display:block;margin-bottom:8px; margin-top:70px;opacity:.3; "></i>
            Hello, <?= $chatUserName ?>! How can we help?
        </div>
    </div>

    <div id="ctCwTyping" style="display:none;padding:5px 12px;font-size:12px;color:#6c757d;background:<?= $cwBodyBg ?>;border-top:1px solid <?= $cwInpBorder ?>;">
        <span class="cw-typing-dots"><span></span><span></span><span></span></span>
        <span style="margin-left:6px;">Support is typing...</span>
    </div>

    <div style="padding:10px;border-top:1px solid <?= $cwInpBorder ?>;background:<?= $cwFooterBg ?>;display:flex;gap:8px;align-items:flex-end;">
        <textarea id="ctCwInput" placeholder="<?= $cwPlaceholder ?>"
            style="flex:1;border:1.5px solid <?= $cwInpBorder ?>;border-radius:10px;padding:8px 11px;font-size:13px;resize:none;outline:none;min-height:38px;max-height:90px;font-family:inherit;line-height:1.5;transition:border .2s;box-sizing:border-box;background:<?= $cwBodyBg ?>;"
            onfocus="this.style.borderColor='<?= $cwInpFocus ?>'" onblur="this.style.borderColor='<?= $cwInpBorder ?>'"
            onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();ctCwSend();}"></textarea>
        <button onclick="ctCwSend()" style="width:38px;height:38px;border-radius:10px;flex-shrink:0;background:<?= $cwSendBtnBg ?>;color:#fff;border:none;cursor:pointer;font-size:17px;display:flex;align-items:center;justify-content:center;">
            <i class="bi bi-send-fill"></i>
        </button>
    </div>
</div>


<!-- ============================================================
     JAVASCRIPT
     ============================================================ -->
<script>
// ============================================================
// 1. TICKET MODAL 
// ============================================================
function ctOpenModal() {
    document.getElementById('ctTicketModal').classList.add('active');
    document.body.style.overflow = 'hidden';
    setTimeout(function () {
        var el = document.getElementById('ctSubject');
        if (el) el.focus();
    }, 380);
}

function ctCloseModal() {
    document.getElementById('ctTicketModal').classList.remove('active');
    document.body.style.overflow = '';
    ['ctSubject', 'ctMessage'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el) { el.value = ''; el.classList.remove('err'); }
    });
    ['ctErrSubject', 'ctErrMessage'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el) el.classList.remove('show');
    });
    var cc = document.getElementById('ctCharCount');
    if (cc) cc.textContent = '0';
    var btn = document.getElementById('ctSubmitBtn');
    var ico = document.getElementById('ctBtnIcon');
    var txt = document.getElementById('ctBtnTxt');
    if (btn) btn.disabled    = false;
    if (ico) ico.className   = 'bi <?= $ctBtnIcon ?>';
    if (txt) txt.textContent = '<?= addslashes($ctBtnTxt) ?>';
}

function ctUpdateCount(el) {
    var cc = document.getElementById('ctCharCount');
    if (cc) cc.textContent = el.value.length;
}

function ctSubmit() {
    var name  = document.getElementById('tk_name') ? document.getElementById('tk_name').value.trim() : 'Guest';
    var email = document.getElementById('tk_email') ? document.getElementById('tk_email').value.trim() : '';
    var subject  = (document.getElementById('ctSubject').value  || '').trim();
    var category = document.getElementById('ctCategory').value;
    var priority = document.getElementById('ctPriority').value;
    var message  = (document.getElementById('ctMessage').value  || '').trim();
    var valid    = true;

    var subInp = document.getElementById('ctSubject');
    var subErr = document.getElementById('ctErrSubject');
    if (!subject) { subInp.classList.add('err'); subErr.classList.add('show'); valid = false; }
    else          { subInp.classList.remove('err'); subErr.classList.remove('show'); }

    var msgInp = document.getElementById('ctMessage');
    var msgErr = document.getElementById('ctErrMessage');
    if (!message) { msgInp.classList.add('err'); msgErr.classList.add('show'); valid = false; }
    else          { msgInp.classList.remove('err'); msgErr.classList.remove('show'); }

    if (!valid) return;

    var btn = document.getElementById('ctSubmitBtn');
    var ico = document.getElementById('ctBtnIcon');
    var txt = document.getElementById('ctBtnTxt');
    btn.disabled    = true;
    ico.className   = 'bi bi-hourglass-split';
    txt.textContent = 'Submitting...';

    var priMap = {
        low:    { label: 'Low',    color: '#4ade80' },
        medium: { label: 'Medium', color: '#FBA504' },
        high:   { label: 'High',   color: '#f97316' },
        urgent: { label: 'Urgent', color: '#ef4444' }
    };
    var priInfo = priMap[priority] || { label: priority, color: '#6c757d' };

    var fd = new FormData();
    fd.append('action',   'submit');
    fd.append('name',     name);
    fd.append('email',    email);
    fd.append('subject',  subject);
    fd.append('category', category);
    fd.append('priority', priority);
    fd.append('message',  message);

    fetch('/admin/ticket-ajax', { method: 'POST', body: fd })
        .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
        .then(function (data) {
            if (data.ok) {
                var numEl = document.getElementById('ctTicketNumTxt');
                if (numEl) numEl.textContent = data.ticket_number || 'TKT-000000';

                var summaryEl = document.getElementById('ctSuccSummary');
                if (summaryEl) {
                    summaryEl.style.display = 'block';
                    summaryEl.innerHTML =
                        '<div class="ct-ss-row">' +
                            '<span class="ct-ss-key"><i class="bi bi-tag-fill"></i> <?= addslashes($ctSubjectLbl) ?></span>' +
                            '<span class="ct-ss-val">' + ctEsc(subject) + '</span>' +
                        '</div>' +
                        '<div class="ct-ss-row">' +
                            '<span class="ct-ss-key"><i class="bi bi-grid-fill"></i> <?= addslashes($ctCatLbl) ?></span>' +
                            '<span class="ct-ss-val">' + ctEsc(category) + '</span>' +
                        '</div>' +
                        '<div class="ct-ss-row">' +
                            '<span class="ct-ss-key"><i class="bi bi-flag-fill"></i> <?= addslashes($ctPriLbl) ?></span>' +
                            '<span class="ct-ss-val"><span style="color:' + priInfo.color + ';font-weight:800;">&#9679; ' + priInfo.label + '</span></span>' +
                        '</div>';
                }

                ctCloseModal();
                ctFireworks();
                setTimeout(function () {
                    document.getElementById('ctSuccOverlay').classList.add('active');
                    document.body.style.overflow = 'hidden';
                }, 700);

            } else {
                alert(data.error || 'Submission failed. Please try again.');
                btn.disabled    = false;
                ico.className   = 'bi <?= $ctBtnIcon ?>';
                txt.textContent = '<?= addslashes($ctBtnTxt) ?>';
            }
        })
        .catch(function (err) {
            console.error('Ticket error:', err);
            alert('Network error. Please check your connection and try again.');
            btn.disabled    = false;
            ico.className   = 'bi <?= $ctBtnIcon ?>';
            txt.textContent = '<?= addslashes($ctBtnTxt) ?>';
        });
}

function ctEsc(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function ctCloseSucc() {
    document.getElementById('ctSuccOverlay').classList.remove('active');
    document.body.style.overflow = '';
}


// ============================================================
// 2. CONTACT PAGE SPECIFIC LIVE CHAT 
// Triggered strictly by the "Start Live Chat" Card Button
// ============================================================
var ctChatOpen = false;
var ctCwKey    = localStorage.getItem('cw_key');
if (!ctCwKey) {
    ctCwKey = 'cw_<?= $chatUserId ?>_' + Math.random().toString(36).substr(2, 9) + '_' + Date.now();
    localStorage.setItem('cw_key', ctCwKey);
}
var ctCwLastId = 0, ctCwPoll = null, ctCwSending = false, ctCwTypTimer = null;

function ctOpenChatBox() {
    <?php if (!$isLoggedIn): ?>
    window.location.href = '/login?redirect=/contact';
    return;
    <?php endif; ?>

    ctChatOpen = true;
    document.getElementById('ctPageChatBox').classList.add('open');
    
    ctCwLoadHistory();
    if (!ctCwPoll) ctCwPoll = setInterval(ctCwPollMessages, 3000);
    
    setTimeout(function() {
        var inp = document.getElementById('ctCwInput');
        if (inp) inp.focus();
    }, 300);
}

function ctCloseChatBox() {
    ctChatOpen = false;
    document.getElementById('ctPageChatBox').classList.remove('open');
    if (ctCwPoll) { clearInterval(ctCwPoll); ctCwPoll = null; }
}

function ctCwLoadHistory() {
    var fd = new FormData(); fd.append('action', 'load_history'); fd.append('session_key', ctCwKey);
    fetch('/admin/chat-ajax', { method: 'POST', body: fd })
        .then(function (r) { return r.json(); })
        .then(function (d) {
            if (!d.ok || !d.messages || d.messages.length === 0) return;
            var c = document.getElementById('ctCwMessages'); c.innerHTML = ''; ctCwLastId = 0;
            d.messages.forEach(function (m) {
                ctCwAppend(m.message, m.sender, m.time, m.admin_name || '');
                ctCwLastId = Math.max(ctCwLastId, m.id);
            });
            ctCwScroll();
        });
}

function ctCwPollMessages() {
    if (!ctChatOpen) return;
    var fd = new FormData(); fd.append('action', 'get_messages'); fd.append('session_key', ctCwKey); fd.append('last_id', ctCwLastId);
    fetch('/admin/chat-ajax', { method: 'POST', body: fd })
        .then(function (r) { return r.json(); })
        .then(function (d) {
            if (!d.ok || !d.messages) return;
            d.messages.forEach(function (m) {
                if (m.id > ctCwLastId && m.sender === 'admin') {
                    ctCwAppend(m.message, 'admin', m.time, m.admin_name || 'Support');
                    ctCwLastId = m.id;
                    ctCwScroll();
                } else if (m.id > ctCwLastId) {
                    ctCwLastId = m.id;
                }
            });
            var t = document.getElementById('ctCwTyping');
            if (t) t.style.display = d.admin_typing ? '' : 'none';
        });
}

function ctCwSend() {
    if (ctCwSending) return;
    var inp = document.getElementById('ctCwInput');
    var msg = inp.value.trim();
    if (!msg) return;
    
    ctCwSending = true;
    ctCwAppend(msg, 'user', ctCwNow(), '');
    inp.value = '';
    ctCwScroll();
    
    var fd = new FormData(); fd.append('action', 'send'); fd.append('session_key', ctCwKey); fd.append('message', msg);
    fetch('/admin/chat-ajax', { method: 'POST', body: fd })
        .then(function (r) { return r.json(); })
        .then(function () { ctCwLoadHistory(); })
        .finally(function () { ctCwSending = false; });
}

function ctCwAppend(text, sender, time, adminName) {
    var c = document.getElementById('ctCwMessages');
    var ph = c.querySelector('.cw-msg-placeholder');
    if (ph) c.innerHTML = '';
    
    var w = document.createElement('div');
    w.style.cssText = 'display:flex;flex-direction:column;max-width:85%;' +
        (sender === 'user' ? 'align-self:flex-end;align-items:flex-end;' : 'align-self:flex-start;align-items:flex-start;');
        
    var sl = sender === 'admin'
        ? '<div style="font-size:10px;color:#25ABE1;font-weight:700;margin-bottom:3px;padding:0 4px;"><i class="bi bi-headset" style="margin-right:3px;"></i>' + ctEsc(adminName || 'Support') + '</div>'
        : '';
        
    var bs = sender === 'user' 
        ? 'background:<?= $cwUserBg ?>;color:<?= $cwUserClr ?>;border-radius:16px 16px 4px 16px;' 
        : 'background:<?= $cwAdminBg ?>;color:<?= $cwAdminClr ?>;border:1px solid <?= $cwInpBorder ?>;border-radius:16px 16px 16px 4px;';
        
    w.innerHTML = sl +
        '<div style="' + bs + 'padding:9px 13px;font-size:13px;line-height:1.5;word-break:break-word;max-width:100%;box-shadow:0 2px 8px rgba(0,0,0,0.06);">' + ctEsc(text) + '</div>' +
        '<div style="font-size:10px;color:#aaa;margin-top:3px;padding:0 4px;">' + (time || '') + '</div>';
    c.appendChild(w);
}

function ctCwScroll() { var m = document.getElementById('ctCwMessages'); if (m) m.scrollTop = m.scrollHeight; }
function ctCwNow()    { var d = new Date(); return String(d.getHours()).padStart(2,'0') + ':' + String(d.getMinutes()).padStart(2,'0'); }

// ============================================================
// 3. STAT COUNTER ANIMATION & FIREWORKS
// ============================================================
(function () {
    var counters = document.querySelectorAll('.ct-stat-num[data-target]');
    var strip    = document.getElementById('ctStatsStrip');
    if (!counters.length || !strip) return;
    var fired = false;

    function runCounter(el) {
        var target   = parseFloat(el.getAttribute('data-target')) || 0;
        var suffix   = el.getAttribute('data-suffix') || '';
        var isFloat  = (target !== Math.floor(target));
        var duration = 2000;
        var fps      = 60;
        var steps    = (duration / 1000) * fps;
        var step     = 0;
        el.textContent = '0' + suffix;
        var timer = setInterval(function () {
            step++;
            var progress = 1 - Math.pow(1 - step / steps, 3);
            var current  = target * progress;
            el.textContent = (isFloat ? current.toFixed(1) : Math.floor(current)) + suffix;
            if (step >= steps) {
                clearInterval(timer);
                el.textContent = (isFloat ? target.toFixed(1) : Math.floor(target)) + suffix;
            }
        }, duration / steps);
    }

    var observer = new IntersectionObserver(function (entries) {
        if (fired) return;
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                fired = true;
                counters.forEach(function (el, idx) {
                    setTimeout(function () { runCounter(el); }, idx * 120);
                });
                observer.disconnect();
            }
        });
    }, { threshold: 0.35 });

    observer.observe(strip);
})();

function ctFireworks() {
    var canvas = document.getElementById('ct-fw-canvas');
    if (!canvas) return;
    var ctx = canvas.getContext('2d');
    canvas.width  = window.innerWidth;
    canvas.height = window.innerHeight;
    canvas.style.display = 'block';

    var parts  = [];
    var colors = ['#25ABE1','#FBA504','#4ade80','#f43f5e','#a78bfa','#fb7185','#34d399','#fbbf24'];
    var raf;

    function Particle(x, y) {
        this.x=x; this.y=y;
        this.vx=(Math.random()-0.5)*12; this.vy=(Math.random()-0.8)*14;
        this.al=1; this.cl=colors[Math.floor(Math.random()*colors.length)];
        this.sz=Math.random()*5+2; this.gr=0.2;
    }
    Particle.prototype.step = function(){ this.x+=this.vx; this.y+=this.vy; this.vy+=this.gr; this.al-=0.022; this.sz*=0.98; };
    Particle.prototype.draw = function(){
        ctx.save(); ctx.globalAlpha=Math.max(0,this.al);
        ctx.fillStyle=this.cl; ctx.shadowColor=this.cl; ctx.shadowBlur=6;
        ctx.beginPath(); ctx.arc(this.x,this.y,this.sz,0,Math.PI*2); ctx.fill(); ctx.restore();
    };

    function burst(x,y){ for(var i=0;i<65;i++) parts.push(new Particle(x,y)); }

    var pos=[[.2,.25],[.5,.18],[.8,.25],[.3,.45],[.7,.4],[.5,.35]]; var idx=0;
    (function fire(){ if(idx<pos.length){ burst(canvas.width*pos[idx][0],canvas.height*pos[idx][1]); idx++; setTimeout(fire,380); } })();

    (function loop(){
        ctx.clearRect(0,0,canvas.width,canvas.height);
        parts=parts.filter(function(p){return p.al>0;});
        parts.forEach(function(p){p.step();p.draw();});
        if(parts.length>0){raf=requestAnimationFrame(loop);}else{canvas.style.display='none';}
    })();

    setTimeout(function(){ cancelAnimationFrame(raf); parts=[]; canvas.style.display='none'; },4500);
}
</script>

<?php include __DIR__ . '/footer.php'; ?>