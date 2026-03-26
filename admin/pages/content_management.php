<?php
// ============================================================
// CONTENT MANAGEMENT — Full Rebuild
// File: admin/pages/content_management.php
// Tabs: Home Page | About Page | Contact Page | Contact Form & Popup | Chat Widget
// All tabs fully dynamic — PRG pattern (no browser re-submit on refresh)
// ============================================================
$sess        = requireAdmin();
$pageTitle   = 'Content Management';
$currentPath = 'content-management';
$db          = getDB();

// ============================================================
// Helper: upsert site_settings row
// ============================================================
function cmSave($db, $key, $value) {
    $k = $db->real_escape_string($key);
    $v = $db->real_escape_string($value);
    $db->query(
        "INSERT INTO site_settings (setting_key, setting_value)
         VALUES ('$k','$v')
         ON DUPLICATE KEY UPDATE setting_value='$v'"
    );
}

// Helper: upsert chat_settings row (separate table used by footer.php)
function cwSave($db, $key, $value) {
    $k = $db->real_escape_string($key);
    $v = $db->real_escape_string($value);
    $db->query(
        "INSERT INTO chat_settings (setting_key, setting_value)
         VALUES ('$k','$v')
         ON DUPLICATE KEY UPDATE setting_value='$v'"
    );
}

// ============================================================
// POST HANDLER — PRG pattern
// On browser refresh the GET request will not re-submit the form
// ============================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tab = $_POST['cm_tab'] ?? 'home_hero';

    // ===== HOME PAGE =====
    if ($tab === 'home_hero') {
        cmSave($db, 'hero_subtitle_top',    trim($_POST['hero_subtitle_top']    ?? ''));
        cmSave($db, 'hero_title',           trim($_POST['hero_title']           ?? ''));
        cmSave($db, 'hero_subtitle_bottom', trim($_POST['hero_subtitle_bottom'] ?? ''));
        cmSave($db, 'hero_description',     trim($_POST['hero_description']     ?? ''));
        $hE = $db->real_escape_string(trim($_POST['hero_title'] ?? ''));
        $dE = $db->real_escape_string(trim($_POST['hero_description'] ?? ''));
        $db->query("UPDATE hero_section SET title='$hE', description='$dE' WHERE is_active=1 LIMIT 1");
        cmSave($db, 'hero_btn1_text',  trim($_POST['hero_btn1_text']  ?? ''));
        cmSave($db, 'hero_btn1_url',   trim($_POST['hero_btn1_url']   ?? '#tools'));
        cmSave($db, 'hero_btn1_size',  trim($_POST['hero_btn1_size']  ?? 'md'));
        cmSave($db, 'hero_btn1_color', trim($_POST['hero_btn1_color'] ?? '#FBA504'));
        cmSave($db, 'hero_btn2_text',  trim($_POST['hero_btn2_text']  ?? ''));
        cmSave($db, 'hero_btn2_url',   trim($_POST['hero_btn2_url']   ?? '#about'));
        cmSave($db, 'hero_btn2_size',  trim($_POST['hero_btn2_size']  ?? 'md'));
        cmSave($db, 'hero_btn2_color', trim($_POST['hero_btn2_color'] ?? '#ffffff'));
        cmSave($db, 'hero_tools_count',  trim($_POST['hero_tools_count']  ?? '50+'));
        cmSave($db, 'hero_tools_label',  trim($_POST['hero_tools_label']  ?? 'AI Tools'));
        cmSave($db, 'hero_users_count',  trim($_POST['hero_users_count']  ?? '10K+'));
        cmSave($db, 'hero_users_label',  trim($_POST['hero_users_label']  ?? 'Users'));
        cmSave($db, 'hero_uptime_count', trim($_POST['hero_uptime_count'] ?? '99.9%'));
        cmSave($db, 'hero_uptime_label', trim($_POST['hero_uptime_label'] ?? 'Uptime'));
        cmSave($db, 'tools_section_title', trim($_POST['tools_section_title'] ?? ''));
        cmSave($db, 'tools_section_desc',  trim($_POST['tools_section_desc']  ?? ''));
        cmSave($db, 'faq_section_title', trim($_POST['faq_section_title'] ?? ''));
        cmSave($db, 'faq_section_desc',  trim($_POST['faq_section_desc']  ?? ''));
        cmSave($db, 'faq_btn_text',      trim($_POST['faq_btn_text']      ?? ''));
        cmSave($db, 'faq_btn_color',     trim($_POST['faq_btn_color']     ?? '#25ABE1'));
        cmSave($db, 'faq_btn_size',      trim($_POST['faq_btn_size']      ?? 'md'));
        cmSave($db, 'faq_btn_icon',      trim($_POST['faq_btn_icon']      ?? 'bi-chat-dots-fill'));
        logActivity($sess['user_id'], 'cm_home_saved', 'Home Page content saved');
        header('Location: /admin/content-management?tab=home_hero&saved=1'); exit;
    }

    // ===== ABOUT PAGE =====
    if ($tab === 'about_page') {
        cmSave($db, 'about_hero_title', trim($_POST['about_hero_title'] ?? ''));
        cmSave($db, 'about_hero_desc',  trim($_POST['about_hero_desc']  ?? ''));
        for ($i = 1; $i <= 4; $i++) {
            cmSave($db, 'about_stat'.$i.'_num',   trim($_POST['about_stat'.$i.'_num']   ?? ''));
            cmSave($db, 'about_stat'.$i.'_label', trim($_POST['about_stat'.$i.'_label'] ?? ''));
            cmSave($db, 'about_stat'.$i.'_icon',  trim($_POST['about_stat'.$i.'_icon']  ?? ''));
            cmSave($db, 'about_stat'.$i.'_color', trim($_POST['about_stat'.$i.'_color'] ?? '#FBA504'));
        }
        cmSave($db, 'about_mission_title', trim($_POST['about_mission_title'] ?? ''));
        cmSave($db, 'about_mission_desc',  trim($_POST['about_mission_desc']  ?? ''));
        // Mission image upload or URL
        if (!empty($_FILES['about_mission_image_file']['name'])) {
            $file = $_FILES['about_mission_image_file'];
            $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if ($file['error'] === 0 && in_array($ext, ['png','jpg','jpeg','webp','gif']) && $file['size'] <= 4194304) {
                $dir = __DIR__ . '/../../public/images/';
                if (!is_dir($dir)) mkdir($dir, 0755, true);
                $fname = 'mission_' . time() . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $dir . $fname)) {
                    cmSave($db, 'about_mission_image', '/public/images/' . $fname);
                }
            }
        } elseif (!empty($_POST['about_mission_image'])) {
            cmSave($db, 'about_mission_image', trim($_POST['about_mission_image']));
        }
        cmSave($db, 'about_ov_title',      trim($_POST['about_ov_title']      ?? ''));
        cmSave($db, 'about_ov_subtitle',   trim($_POST['about_ov_subtitle']   ?? ''));
        cmSave($db, 'about_ov_what_title', trim($_POST['about_ov_what_title'] ?? ''));
        cmSave($db, 'about_ov_long_desc',  $_POST['about_ov_long_desc'] ?? '');
        logActivity($sess['user_id'], 'cm_about_saved', 'About Page content saved');
        header('Location: /admin/content-management?tab=about_page&saved=1'); exit;
    }

    // ===== CONTACT PAGE =====
    if ($tab === 'contact_page') {
        cmSave($db, 'ct_hero_title', trim($_POST['ct_hero_title'] ?? ''));
        cmSave($db, 'ct_hero_desc',  trim($_POST['ct_hero_desc']  ?? ''));
        for ($i = 1; $i <= 4; $i++) {
            cmSave($db, "ct_stat{$i}_num",   trim($_POST["ct_stat{$i}_num"]   ?? ''));
            cmSave($db, "ct_stat{$i}_label", trim($_POST["ct_stat{$i}_label"] ?? ''));
            cmSave($db, "ct_stat{$i}_icon",  trim($_POST["ct_stat{$i}_icon"]  ?? ''));
            cmSave($db, "ct_stat{$i}_color", trim($_POST["ct_stat{$i}_color"] ?? '#FBA504'));
        }
        // Support Options section heading
        cmSave($db, 'ct_support_section_title', trim($_POST['ct_support_section_title'] ?? ''));
        cmSave($db, 'ct_support_section_desc',  trim($_POST['ct_support_section_desc']  ?? ''));
        // Ticket Card
        cmSave($db, 'ct_ticket_card_title',    trim($_POST['ct_ticket_card_title']    ?? ''));
        cmSave($db, 'ct_ticket_card_desc',     trim($_POST['ct_ticket_card_desc']     ?? ''));
        cmSave($db, 'ct_ticket_card_icon',     trim($_POST['ct_ticket_card_icon']     ?? ''));
        cmSave($db, 'ct_ticket_card_icon_bg',  trim($_POST['ct_ticket_card_icon_bg']  ?? ''));
        cmSave($db, 'ct_ticket_card_icon_clr', trim($_POST['ct_ticket_card_icon_clr'] ?? ''));
        cmSave($db, 'ct_ticket_btn_text',      trim($_POST['ct_ticket_btn_text']      ?? ''));
        cmSave($db, 'ct_ticket_btn_bg',        trim($_POST['ct_ticket_btn_bg']        ?? ''));
        cmSave($db, 'ct_ticket_btn_color',     trim($_POST['ct_ticket_btn_color']     ?? ''));
        // Chat Card
        cmSave($db, 'ct_chat_card_title',    trim($_POST['ct_chat_card_title']    ?? ''));
        cmSave($db, 'ct_chat_card_desc',     trim($_POST['ct_chat_card_desc']     ?? ''));
        cmSave($db, 'ct_chat_card_icon',     trim($_POST['ct_chat_card_icon']     ?? ''));
        cmSave($db, 'ct_chat_card_icon_bg',  trim($_POST['ct_chat_card_icon_bg']  ?? ''));
        cmSave($db, 'ct_chat_card_icon_clr', trim($_POST['ct_chat_card_icon_clr'] ?? ''));
        cmSave($db, 'ct_chat_btn_text',      trim($_POST['ct_chat_btn_text']      ?? ''));
        cmSave($db, 'ct_chat_btn_bg',        trim($_POST['ct_chat_btn_bg']        ?? ''));
        cmSave($db, 'ct_chat_btn_color',     trim($_POST['ct_chat_btn_color']     ?? ''));
        logActivity($sess['user_id'], 'cm_contact_saved', 'Contact Page content saved');
        header('Location: /admin/content-management?tab=contact_page&saved=1'); exit;
    }

    // ===== CONTACT FORM & POPUP =====
    if ($tab === 'contact_form') {
        cmSave($db, 'ct_form_title',       trim($_POST['ct_form_title']       ?? ''));
        cmSave($db, 'ct_form_title_icon',  trim($_POST['ct_form_title_icon']  ?? ''));
        cmSave($db, 'ct_form_title_color', trim($_POST['ct_form_title_color'] ?? ''));
        cmSave($db, 'ct_form_subject_lbl', trim($_POST['ct_form_subject_lbl'] ?? ''));
        cmSave($db, 'ct_form_subject_ph',  trim($_POST['ct_form_subject_ph']  ?? ''));
        cmSave($db, 'ct_form_cat_lbl',     trim($_POST['ct_form_cat_lbl']     ?? ''));
        cmSave($db, 'ct_form_pri_lbl',     trim($_POST['ct_form_pri_lbl']     ?? ''));
        cmSave($db, 'ct_form_msg_lbl',     trim($_POST['ct_form_msg_lbl']     ?? ''));
        cmSave($db, 'ct_form_msg_ph',      trim($_POST['ct_form_msg_ph']      ?? ''));
        cmSave($db, 'ct_form_categories',  trim($_POST['ct_form_categories']  ?? ''));
        cmSave($db, 'ct_form_btn_text',    trim($_POST['ct_form_btn_text']    ?? ''));
        cmSave($db, 'ct_form_btn_icon',    trim($_POST['ct_form_btn_icon']    ?? ''));
        cmSave($db, 'ct_form_btn_bg',      trim($_POST['ct_form_btn_bg']      ?? ''));
        cmSave($db, 'ct_form_btn_color',   trim($_POST['ct_form_btn_color']   ?? ''));
        cmSave($db, 'ct_success_title',    trim($_POST['ct_success_title']    ?? ''));
        cmSave($db, 'ct_success_subtitle', trim($_POST['ct_success_subtitle'] ?? ''));
        cmSave($db, 'ct_success_msg',      trim($_POST['ct_success_msg']      ?? ''));
        logActivity($sess['user_id'], 'cm_form_saved', 'Contact Form & Popup saved');
        header('Location: /admin/content-management?tab=contact_form&saved=1'); exit;
    }

    // ===== CHAT WIDGET =====
    // Saves to chat_settings table (used by footer.php via cwGet())
    if ($tab === 'chat_widget') {
        cwSave($db, 'chat_header_title',    trim($_POST['cw_header_title']    ?? ''));
        cwSave($db, 'chat_header_subtitle', trim($_POST['cw_header_subtitle'] ?? ''));
        cwSave($db, 'chat_header_icon',     trim($_POST['cw_header_icon']     ?? ''));
        cwSave($db, 'chat_header_bg',       trim($_POST['cw_header_bg']       ?? ''));
        cwSave($db, 'chat_header_icon_bg',  trim($_POST['cw_header_icon_bg']  ?? ''));
        cwSave($db, 'chat_body_bg',         trim($_POST['cw_body_bg']         ?? ''));
        cwSave($db, 'chat_user_bubble_bg',  trim($_POST['cw_user_bubble_bg']  ?? ''));
        cwSave($db, 'chat_user_bubble_color', trim($_POST['cw_user_bubble_text'] ?? ''));
        cwSave($db, 'chat_admin_bubble_bg', trim($_POST['cw_admin_bubble_bg'] ?? ''));
        cwSave($db, 'chat_admin_bubble_color', trim($_POST['cw_admin_bubble_text'] ?? ''));
        cwSave($db, 'chat_footer_bg',       trim($_POST['cw_footer_bg']       ?? ''));
        cwSave($db, 'chat_input_border',    trim($_POST['cw_input_border']    ?? ''));
        cwSave($db, 'chat_input_focus',     trim($_POST['cw_input_focus']     ?? ''));
        cwSave($db, 'chat_send_btn_bg',     trim($_POST['cw_send_btn_bg']     ?? ''));
        cwSave($db, 'chat_placeholder',     trim($_POST['cw_input_placeholder'] ?? ''));
        cwSave($db, 'chat_toggle_bg',       trim($_POST['cw_toggle_bg']       ?? ''));
        cwSave($db, 'chat_toggle_icon',     trim($_POST['cw_toggle_icon']     ?? ''));
        cwSave($db, 'chat_toggle_size',     trim($_POST['cw_toggle_size']     ?? '58'));
        cwSave($db, 'chat_box_width',       trim($_POST['cw_box_width']       ?? '340'));
        cwSave($db, 'chat_box_border_radius', trim($_POST['cw_box_radius']   ?? '20'));
        logActivity($sess['user_id'], 'cm_chat_saved', 'Chat Widget settings saved');
        header('Location: /admin/content-management?tab=chat_widget&saved=1'); exit;
    }
}

// ============================================================
// Load settings (site_settings + chat_settings)
// ============================================================
$settings = [];
$rows = $db->query("SELECT setting_key, setting_value FROM site_settings")->fetch_all(MYSQLI_ASSOC);
foreach ($rows as $r) $settings[$r['setting_key']] = $r['setting_value'];

// Load chat_settings for the Chat Widget tab
$chatSettings = [];
$cwRows = $db->query("SELECT setting_key, setting_value FROM chat_settings");
if ($cwRows) {
    foreach ($cwRows->fetch_all(MYSQLI_ASSOC) as $r) {
        $chatSettings[$r['setting_key']] = $r['setting_value'];
    }
}

// HTML-escaped accessor for site_settings
$s  = function($key, $default = '') use ($settings) {
    return htmlspecialchars($settings[$key] ?? $default);
};
// Raw accessor for site_settings
$sr = function($key, $default = '') use ($settings) {
    return $settings[$key] ?? $default;
};
// HTML-escaped accessor for chat_settings
$cw = function($key, $default = '') use ($chatSettings) {
    return htmlspecialchars($chatSettings[$key] ?? $default);
};

$activeTab = $_GET['tab'] ?? 'home_hero';

include __DIR__ . '/../includes/admin_header.php';
?>

<style>
/* ============================================================
   CONTENT MANAGEMENT — Professional Card Tab Design
   Brand: Yellow #FBA504 | Blue #25ABE1 | Navy #0e4f72
   ============================================================ */

:root {
    --cm-yellow:  #FBA504;
    --cm-yd:      #e8940a;
    --cm-blue:    #25ABE1;
    --cm-navy:    #0e4f72;
    --cm-green:   #22c55e;
    --cm-red:     #ef4444;
    --cm-gray:    #f4f7fb;
    --cm-border:  #e4eaf0;
    --cm-shadow:  0 4px 24px rgba(14,79,114,0.07);
    --cm-shadow2: 0 8px 40px rgba(14,79,114,0.12);
}

/* ===== PAGE HEADER ===== */
.cm-page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 28px;
    flex-wrap: wrap;
    gap: 14px;
}
.cm-page-header h1 {
    font-size: 24px;
    font-weight: 900;
    color: var(--cm-navy);
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0;
}
.cm-breadcrumb {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: #6c757d;
    margin-top: 5px;
}
.cm-breadcrumb a { color: var(--cm-blue); text-decoration: none; }

/* ===== TAB CARDS ROW ===== */
.cm-tab-cards {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 14px;
    margin-bottom: 28px;
}
.cm-tab-card {
    background: #fff;
    border: 2px solid var(--cm-border);
    border-radius: 14px;
    padding: 12px 14px 10px;
    cursor: pointer;
    transition: all 0.25s cubic-bezier(0.34,1.4,0.64,1);
    text-decoration: none;
    display: flex;
    flex-direction: row;
    align-items: flex-start;
    gap: 11px;
    position: relative;
    overflow: hidden;
    box-shadow: var(--cm-shadow);
}
.cm-tab-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: transparent;
    transition: background 0.2s;
}
.cm-tab-card:hover {
    border-color: var(--cm-yellow);
    transform: translateY(-3px);
    box-shadow: var(--cm-shadow2);
    text-decoration: none;
}
.cm-tab-card:hover::before { background: var(--cm-yellow); }
.cm-tab-card:hover .cm-tab-card-icon {
    background: rgba(251,165,4,0.12);
    color: var(--cm-yellow);
}
.cm-tab-card:hover .cm-tab-card-label { color: var(--cm-yellow); }

/* Active state */
.cm-tab-card.active {
    border-color: var(--cm-yellow);
    background: linear-gradient(145deg, #fffbf0, #fff8e6);
    box-shadow: 0 8px 32px rgba(251,165,4,0.2);
    transform: translateY(-2px);
}
.cm-tab-card.active::before { background: var(--cm-yellow); }
.cm-tab-card.active .cm-tab-card-icon {
    background: rgba(251,165,4,0.15);
    color: var(--cm-yellow);
    transform: scale(1.05);
}
.cm-tab-card.active .cm-tab-card-label { color: var(--cm-yellow); font-weight: 900; }
.cm-tab-card.active .cm-tab-card-desc  { color: #6b4f00; }

/* Card icon — left side */
.cm-tab-card-icon {
    width: 40px;
    height: 40px;
    border-radius: 11px;
    background: var(--cm-gray);
    color: #6c757d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    transition: all 0.25s;
    flex-shrink: 0;
    margin-top: 2px;
}
/* Card text — right side */
.cm-tab-card-text {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.cm-tab-card-label {
    font-size: 12px;
    font-weight: 800;
    color: var(--cm-navy);
    line-height: 1.3;
    transition: color 0.2s;
    letter-spacing: 0.1px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.cm-tab-card-desc {
    font-size: 10px;
    color: #8a94a6;
    line-height: 1.4;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.cm-tab-card-active-dot {
    width: 7px; height: 7px;
    background: var(--cm-yellow);
    border-radius: 50%;
    display: none;
    margin-top: 5px;
    flex-shrink: 0;
}
.cm-tab-card.active .cm-tab-card-active-dot { display: block; }

/* ===== CONTENT PANEL ===== */
.cm-content-panel {
    background: #fff;
    border-radius: 20px;
    border: 1px solid var(--cm-border);
    box-shadow: var(--cm-shadow);
    overflow: hidden;
}
.cm-content-panel-header {
    padding: 18px 26px;
    background: linear-gradient(135deg, #fafcff 0%, #fff 100%);
    border-bottom: 1px solid #f0f4f8;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
}
.cm-content-panel-title {
    font-size: 16px;
    font-weight: 900;
    color: var(--cm-navy);
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0;
}
.cm-content-panel-title-icon {
    width: 38px; height: 38px;
    border-radius: 11px;
    background: rgba(251,165,4,0.12);
    color: var(--cm-yellow);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    flex-shrink: 0;
}
.cm-content-body { padding: 26px; }

/* ===== SECTION CARDS (inside tab) ===== */
.cm-card {
    background: #fff;
    border: 1px solid #edf2f7;
    border-radius: 16px;
    margin-bottom: 20px;
    overflow: hidden;
    box-shadow: 0 1px 6px rgba(14,79,114,0.04);
    transition: box-shadow 0.2s;
}
.cm-card:last-child { margin-bottom: 0; }
.cm-card:hover { box-shadow: 0 4px 18px rgba(14,79,114,0.08); }
.cm-card-head {
    background: linear-gradient(135deg, #f8fafc 0%, #fff 100%);
    padding: 13px 20px;
    border-bottom: 1px solid #f0f4f8;
    display: flex;
    align-items: center;
    gap: 10px;
}
.cm-card-head h3 {
    margin: 0;
    font-size: 13px;
    font-weight: 800;
    color: var(--cm-navy);
    display: flex;
    align-items: center;
    gap: 8px;
}
.cm-card-head h3 i { color: var(--cm-yellow); font-size: 15px; }
.cm-card-body { padding: 20px; }

/* ===== FORM ELEMENTS ===== */
.cm-label {
    display: block;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--cm-navy);
    margin-bottom: 6px;
}
.cm-label a { color: var(--cm-blue); font-size: 10px; margin-left: 4px; font-weight: 600; text-transform: none; letter-spacing: 0; }
.cm-input, .cm-select, .cm-textarea {
    width: 100%;
    padding: 10px 13px;
    border: 1.5px solid var(--cm-border);
    border-radius: 10px;
    font-size: 13px;
    font-family: inherit;
    outline: none;
    background: #fafcff;
    color: #1a1a2e;
    transition: border 0.2s, box-shadow 0.2s;
    box-sizing: border-box;
}
.cm-input:focus, .cm-select:focus, .cm-textarea:focus {
    border-color: var(--cm-yellow);
    background: #fff;
    box-shadow: 0 0 0 3px rgba(251,165,4,0.1);
}
.cm-textarea { resize: vertical; min-height: 80px; line-height: 1.6; }
.cm-hint { font-size: 11px; color: #8a94a6; margin-top: 5px; }

/* ===== SECTION TITLE DIVIDER ===== */
.cm-sec-title {
    font-size: 10px;
    font-weight: 900;
    color: var(--cm-yellow);
    text-transform: uppercase;
    letter-spacing: 1.2px;
    margin-bottom: 12px;
    padding-bottom: 7px;
    border-bottom: 1px dashed rgba(251,165,4,0.3);
    display: flex;
    align-items: center;
    gap: 6px;
}

/* ===== SUBGROUP BOX ===== */
.cm-subgroup {
    background: #f8fafc;
    border: 1px solid #ecf2f7;
    border-radius: 12px;
    padding: 16px;
    margin-bottom: 14px;
}
.cm-subgroup:last-child { margin-bottom: 0; }

/* ===== GRIDS ===== */
.cm-grid-2   { display: grid; grid-template-columns: 1fr 1fr;         gap: 16px; }
.cm-grid-3   { display: grid; grid-template-columns: 1fr 1fr 1fr;     gap: 16px; }
.cm-grid-4   { display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 14px; }
.cm-grid-2-3 { display: grid; grid-template-columns: 2fr 1fr;         gap: 20px; }

/* ===== COLOR PICKER ROW ===== */
.cm-color-row {
    display: flex;
    gap: 8px;
    align-items: center;
}
.cm-color-row input[type=color] {
    width: 38px; height: 38px;
    padding: 2px 3px;
    border: 1.5px solid var(--cm-border);
    border-radius: 9px;
    cursor: pointer;
    flex-shrink: 0;
    background: #fff;
}

/* ===== STAT MINI PREVIEW ===== */
.cm-stat-mini {
    background: linear-gradient(135deg, #08283e 0%, #0e4f72 100%);
    border-radius: 10px;
    padding: 12px 10px;
    text-align: center;
    margin-bottom: 12px;
}
.cm-stat-mini-num   { font-size: 19px; font-weight: 900; color: #fff; line-height: 1; }
.cm-stat-mini-label { font-size: 9px; font-weight: 700; color: rgba(255,255,255,0.5); text-transform: uppercase; letter-spacing: 0.7px; margin-top: 4px; }

/* ===== SAVE BUTTON — YELLOW ===== */
.btn-cm-save {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 26px;
    border-radius: 12px;
    border: none;
    font-size: 13px;
    font-weight: 800;
    cursor: pointer;
    background: linear-gradient(135deg, var(--cm-yellow), var(--cm-yd));
    color: #fff;
    transition: all 0.22s;
    box-shadow: 0 4px 16px rgba(251,165,4,0.35);
    letter-spacing: 0.2px;
}
.btn-cm-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(251,165,4,0.45);
    filter: brightness(1.05);
}

/* ===== PREVIEW BUTTON ===== */
.btn-cm-preview {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 10px 18px;
    border-radius: 10px;
    border: 1.5px solid var(--cm-border);
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    background: #fff;
    color: var(--cm-navy);
    text-decoration: none;
    transition: all 0.2s;
}
.btn-cm-preview:hover {
    border-color: var(--cm-blue);
    background: #f0f8fd;
    color: var(--cm-blue);
    text-decoration: none;
}

/* ===== FORM ACTION BAR ===== */
.cm-form-bar {
    display: flex;
    gap: 12px;
    align-items: center;
    padding: 22px 0 4px;
    flex-wrap: wrap;
    border-top: 1px solid #f0f4f8;
    margin-top: 24px;
}

/* ===== SUCCESS POPUP PREVIEW ===== */
.cm-succ-preview {
    background: linear-gradient(135deg, #08283e, #0e4f72);
    border-radius: 16px; padding: 22px;
    text-align: center; margin-bottom: 20px;
}

/* ===== CHAT WIDGET PREVIEW ===== */
.cw-preview-shell {
    position: sticky;
    top: 90px;
    background: #f4f8fb;
    border: 1px solid var(--cm-border);
    border-radius: 18px;
    padding: 20px;
}
.cw-preview-label {
    font-size: 11px; font-weight: 800;
    color: var(--cm-yellow); text-transform: uppercase;
    letter-spacing: 1.2px; margin-bottom: 14px;
    display: flex; align-items: center; gap: 6px;
}
.cw-preview-box {
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 12px 44px rgba(0,0,0,0.18);
    max-width: 300px;
    margin: 0 auto;
}
.cw-preview-toggle-wrap {
    text-align: center;
    margin-top: 18px;
}
.cw-preview-toggle-lbl {
    font-size: 11px; color: #6c757d;
    margin-bottom: 10px; display: block;
}

/* ===== TOAST NOTIFICATION (bottom-right corner, screenshot-style) ===== */
#cmToastContainer {
    position: fixed;
    bottom: 28px;
    right: 28px;
    left: auto;
    transform: none;
    z-index: 9999999;
    pointer-events: none;
    display: flex;
    flex-direction: column;
    gap: 10px;
    align-items: flex-end;
    max-width: 380px;
    width: calc(100vw - 56px);
}
.cm-toast {
    display: flex;
    align-items: center;
    gap: 0;
    padding: 14px 16px 14px 0;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 600;
    color: #1a2533;
    background: #ffffff;
    box-shadow: 0 4px 24px rgba(0,0,0,.13), 0 1px 6px rgba(0,0,0,.07);
    pointer-events: auto;
    animation: cmToastSlideIn .38s cubic-bezier(.34,1.56,.64,1) both;
    min-width: 260px;
    max-width: 380px;
    width: 100%;
    position: relative;
    border: 1.5px solid #e4eaf2;
    overflow: hidden;
}
/* Colored left accent bar */
.cm-toast::before {
    content: '';
    display: block;
    width: 5px;
    position: absolute;
    left: 0; top: 0; bottom: 0;
    border-radius: 12px 0 0 12px;
}
.cm-toast-inner {
    display: flex;
    align-items: center;
    gap: 11px;
    flex: 1;
    padding-left: 17px;
}
.cm-toast-icon-wrap {
    width: 34px; height: 34px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}
.cm-toast-text {
    flex: 1;
    font-size: 13.5px;
    font-weight: 600;
    color: #1a2533;
    line-height: 1.45;
    white-space: normal;
    word-break: break-word;
}
.cm-toast-close {
    background: none;
    border: none;
    cursor: pointer;
    color: #a0aec0;
    font-size: 15px;
    padding: 4px 8px 4px 4px;
    line-height: 1;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    border-radius: 6px;
    transition: color .18s, background .18s;
}
.cm-toast-close:hover { color: #5a6a80; background: #f0f4f8; }

/* Type: success — green */
.cm-toast.cm-toast-success::before { background: #22c55e; }
.cm-toast.cm-toast-success .cm-toast-icon-wrap { background: #dcfce7; color: #16a34a; }

/* Type: error — red */
.cm-toast.cm-toast-error::before  { background: #ef4444; }
.cm-toast.cm-toast-error .cm-toast-icon-wrap  { background: #fef2f2; color: #ef4444; }

/* Type: info — blue */
.cm-toast.cm-toast-info::before    { background: #25ABE1; }
.cm-toast.cm-toast-info .cm-toast-icon-wrap    { background: #e8f6fd; color: #0e4f72; }

/* Type: warning — yellow */
.cm-toast.cm-toast-warning::before { background: #FBA504; }
.cm-toast.cm-toast-warning .cm-toast-icon-wrap { background: #fff4e0; color: #b45309; }

.cm-toast.cm-toast-hide { animation: cmToastSlideOut .3s ease both; }

@keyframes cmToastSlideIn {
    from { opacity: 0; transform: translateX(60px) scale(.95); }
    to   { opacity: 1; transform: translateX(0) scale(1); }
}
@keyframes cmToastSlideOut {
    from { opacity: 1; transform: translateX(0) scale(1); }
    to   { opacity: 0; transform: translateX(30px) scale(.96); }
}

/* ===== RESPONSIVE ===== */
@media (max-width: 1100px) {
    .cm-tab-cards { grid-template-columns: repeat(3, 1fr); }
    .cm-grid-4    { grid-template-columns: 1fr 1fr; }
}

/* Hide "Preview Site" header button on tablet and mobile */
@media (max-width: 1024px) {
    .btn-cm-preview-site { display: none !important; }
}

@media (max-width: 768px) {
    /* Tab cards: always 3 columns on tablet */
    .cm-tab-cards {
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }
    .cm-tab-card {
        flex-direction: row;
        align-items: center;
        padding: 10px 12px;
        gap: 10px;
    }
    .cm-tab-card-icon {
        width: 36px; height: 36px;
        font-size: 16px;
        flex-shrink: 0;
        margin-top: 0;
    }
    .cm-tab-card-text { gap: 1px; }
    .cm-tab-card-label { font-size: 11px; white-space: normal; line-height: 1.3; }
    .cm-tab-card-desc { font-size: 9px; white-space: normal; line-height: 1.3; display: none; }

    .cm-grid-2, .cm-grid-3, .cm-grid-4, .cm-grid-2-3 { grid-template-columns: 1fr !important; }
    .cm-content-body { padding: 16px; }
    .cm-card-body { padding: 14px; }
    .cm-page-header { flex-direction: column; align-items: flex-start; }

    /* Toast responsive — tablet */
    #cmToastContainer {
        right: 16px;
        bottom: 20px;
        max-width: 320px;
        width: calc(100vw - 32px);
    }
    .cm-toast { min-width: 0; max-width: 320px; font-size: 13px; }
}

@media (max-width: 480px) {
    /* Tab cards: 3 columns on mobile too — compact */
    .cm-tab-cards {
        grid-template-columns: repeat(3, 1fr);
        gap: 7px;
    }
    .cm-tab-card {
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 10px 6px 8px;
        gap: 6px;
    }
    .cm-tab-card-icon { width: 32px; height: 32px; font-size: 15px; margin-top: 0; }
    .cm-tab-card-text { align-items: center; }
    .cm-tab-card-label { font-size: 10px; white-space: normal; text-align: center; }
    .cm-tab-card-desc { display: none; }
    .cm-tab-card-active-dot { display: none; }

    .cm-content-panel-header { flex-direction: column; align-items: flex-start; }
    .btn-cm-save { width: 100%; justify-content: center; }

    /* Toast responsive — mobile */
    #cmToastContainer {
        right: 10px;
        left: 10px;
        bottom: 14px;
        max-width: 100%;
        width: auto;
        align-items: stretch;
    }
    .cm-toast {
        min-width: 0;
        max-width: 100%;
        font-size: 13px;
        border-radius: 10px;
        padding: 12px 12px 12px 0;
    }
    .cm-toast-icon-wrap { width: 30px; height: 30px; font-size: 14px; }
    .cm-toast-text { font-size: 13px; }
}
</style>

<!-- Toast Container (single, bottom-right) -->
<div id="cmToastContainer"></div>


<?php
// ============================================================
// Flash notification — PRG pattern
// Shown after redirect (?saved=1), URL cleaned to prevent re-show on browser refresh
// No browser popup, no confirm dialog on refresh
// ============================================================
$flashMsg  = '';
$flashType = 'success';
$flashTab  = htmlspecialchars($_GET['tab'] ?? 'home_hero');

// Determine toast message and type based on which tab was saved
if (isset($_GET['saved'])) {
    $savedTab = $_GET['tab'] ?? 'home_hero';
    $tabNames = [
        'home_hero'    => 'Home Page',
        'about_page'   => 'About Page',
        'contact_page' => 'Contact Page',
        'contact_form' => 'Contact Form & Popup',
        'chat_widget'  => 'Chat Widget',
    ];
    $tabLabel  = $tabNames[$savedTab] ?? 'Content';
    $flashMsg  = $tabLabel . ' settings saved successfully.';
    $flashType = 'success';
} elseif (isset($_GET['err'])) {
    $flashMsg  = htmlspecialchars(urldecode($_GET['err']));
    $flashType = 'error';
}
?>


<!-- ===== PAGE HEADER ===== -->
<div class="cm-page-header">
    <div>
        <h1>
            <i class="bi bi-pencil-square" style="color:var(--cm-yellow);"></i>
            Content Management
        </h1>
        <div class="cm-breadcrumb">
            <a href="/admin/dashboard">Dashboard</a>
            <i class="bi bi-chevron-right" style="font-size:10px;"></i>
            Content Management
        </div>
    </div>
    <a href="/" target="_blank" class="btn-cm-preview btn-cm-preview-site">
        <i class="bi bi-eye"></i> Preview Site
    </a>
</div>

<?php
// Tab card definitions
$tabCards = [
    'home_hero'    => ['bi-house-heart-fill', 'Home Page',           'Hero, Buttons, Stats, FAQ'],
    'about_page'   => ['bi-info-circle-fill',  'About Page',          'Hero, Stats, Mission, Overview'],
    'contact_page' => ['bi-telephone-fill',    'Contact Page',        'Hero, Stats, Support Cards'],
    'contact_form' => ['bi-ui-checks-grid',    'Contact Form & Popup','Form Fields & Success Popup'],
    'chat_widget'  => ['bi-chat-dots-fill',    'Chat Widget',         'Header, Body, Toggle Button'],
];
?>

<!-- ===== TAB CARDS ROW ===== -->
<div class="cm-tab-cards">
    <?php foreach ($tabCards as $tk => [$icon, $label, $desc]):
        $isActive = ($activeTab === $tk);
    ?>
    <a href="/admin/content-management?tab=<?= $tk ?>"
       class="cm-tab-card <?= $isActive ? 'active' : '' ?>">
        <div class="cm-tab-card-icon">
            <i class="bi <?= $icon ?>"></i>
        </div>
        <div class="cm-tab-card-text">
            <div class="cm-tab-card-label"><?= $label ?></div>
            <div class="cm-tab-card-desc"><?= $desc ?></div>
            <div class="cm-tab-card-active-dot"></div>
        </div>
    </a>
    <?php endforeach; ?>
</div>

<!-- ===== CONTENT PANEL ===== -->
<div class="cm-content-panel">
    <div class="cm-content-panel-header">
        <div class="cm-content-panel-title">
            <div class="cm-content-panel-title-icon">
                <i class="bi <?= $tabCards[$activeTab][0] ?>"></i>
            </div>
            <?= $tabCards[$activeTab][1] ?>
        </div>
        <?php
        $previewUrls = [
            'home_hero'    => '/',
            'about_page'   => '/about',
            'contact_page' => '/contact',
            'contact_form' => '/contact',
            'chat_widget'  => '/',
        ];
        ?>
        <a href="<?= $previewUrls[$activeTab] ?>" target="_blank" class="btn-cm-preview">
            <i class="bi bi-eye"></i> Preview
        </a>
    </div>
    <div class="cm-content-body">


<!-- ============================================================
     TAB 1 — HOME PAGE
     (Existing fields — no changes to options)
     ============================================================ -->
<?php if ($activeTab === 'home_hero'): ?>
<form method="POST" id="frmHome">
<input type="hidden" name="cm_tab" value="home_hero">

<!-- Hero Content -->
<div class="cm-card">
    <div class="cm-card-head">
        <h3><i class="bi bi-layout-text-window-reverse"></i> Hero Section</h3>
    </div>
    <div class="cm-card-body">
        <!-- Top Title (badge/subtitle above main heading) -->
        <div style="margin-bottom:16px;">
            <label class="cm-label">Top Title <span style="font-weight:400;color:#6c757d;">(small badge text above main heading)</span></label>
            <input type="text" name="hero_subtitle_top" class="cm-input"
                   value="<?= $s('hero_subtitle_top','Powered by Artificial Intelligence') ?>"
                   placeholder="e.g. Powered by Artificial Intelligence">
            <div class="cm-hint">Shown as the small badge/label at the very top of the hero section.</div>
        </div>
        <!-- Main Title -->
        <div style="margin-bottom:16px;">
            <label class="cm-label">Main Hero Title <span style="font-weight:400;color:#6c757d;">(large heading)</span></label>
            <input type="text" name="hero_title" class="cm-input"
                   value="<?= $s('hero_title','Supercharge Your Freelance Career with AI Tools') ?>"
                   placeholder="Main hero heading">
            <div class="cm-hint">The large main heading in the center of the hero section.</div>
        </div>
        <!-- Bottom Title (subtitle below main heading) -->
        <div style="margin-bottom:16px;">
            <label class="cm-label">Bottom Title <span style="font-weight:400;color:#6c757d;">(subtitle below main heading)</span></label>
            <input type="text" name="hero_subtitle_bottom" class="cm-input"
                   value="<?= $s('hero_subtitle_bottom','One Platform, Unlimited Possibilities') ?>"
                   placeholder="e.g. One Platform, Unlimited Possibilities">
            <div class="cm-hint">Shown as the subtitle text directly below the main heading.</div>
        </div>
        <!-- Description -->
        <div>
            <label class="cm-label">Hero Description <span style="font-weight:400;color:#6c757d;">(paragraph text)</span></label>
            <textarea name="hero_description" class="cm-textarea" rows="2"
                      placeholder="Short description below the hero title..."><?= $s('hero_description','Access 50+ professional AI tools designed for freelancers.') ?></textarea>
            <div class="cm-hint">The longer paragraph description shown below all headings.</div>
        </div>
    </div>
</div>

<!-- Hero Buttons -->
<div class="cm-card">
    <div class="cm-card-head">
        <h3><i class="bi bi-cursor-fill"></i> Hero Buttons</h3>
    </div>
    <div class="cm-card-body">
        <div class="cm-grid-2">
            <?php foreach ([1,2] as $bn): ?>
            <div class="cm-subgroup">
                <div class="cm-sec-title"><i class="bi bi-mouse2-fill"></i> Button <?= $bn ?></div>
                <div style="margin-bottom:12px;">
                    <label class="cm-label">Text</label>
                    <input type="text" name="hero_btn<?= $bn ?>_text" class="cm-input"
                           value="<?= $s("hero_btn{$bn}_text", $bn===1?'Get Started Free':'Learn More') ?>">
                </div>
                <div style="margin-bottom:12px;">
                    <label class="cm-label">URL</label>
                    <input type="text" name="hero_btn<?= $bn ?>_url" class="cm-input"
                           value="<?= $s("hero_btn{$bn}_url", $bn===1?'#tools':'#about') ?>">
                </div>
                <div class="cm-grid-2">
                    <div>
                        <label class="cm-label">Size</label>
                        <select name="hero_btn<?= $bn ?>_size" class="cm-select">
                            <?php foreach(['sm'=>'Small','md'=>'Medium','lg'=>'Large'] as $sv=>$sl): ?>
                            <option value="<?= $sv ?>" <?= $s("hero_btn{$bn}_size",'md')===$sv?'selected':'' ?>><?= $sl ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="cm-label">Color</label>
                        <div class="cm-color-row">
                            <input type="color" value="<?= $s("hero_btn{$bn}_color",$bn===1?'#FBB022':'#ffffff') ?>"
                                   oninput="document.querySelector('[name=hero_btn<?= $bn ?>_color]').value=this.value">
                            <input type="text" name="hero_btn<?= $bn ?>_color" class="cm-input"
                                   value="<?= $s("hero_btn{$bn}_color",$bn===1?'#FBB022':'#ffffff') ?>">
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Hero Stats -->
<div class="cm-card">
    <div class="cm-card-head">
        <h3><i class="bi bi-123"></i> Hero Stats Counters</h3>
    </div>
    <div class="cm-card-body">
        <?php
        $heroStats = [
            ['hero_tools_count','hero_tools_label','50+','AI Tools'],
            ['hero_users_count','hero_users_label','10K+','Users'],
            ['hero_uptime_count','hero_uptime_label','99.9%','Uptime'],
        ];
        ?>
        <div class="cm-grid-3">
            <?php foreach ($heroStats as $idx => [$ck,$lk,$cd,$ld]): ?>
            <div class="cm-subgroup" style="margin-bottom:0;">
                <div class="cm-sec-title"><i class="bi bi-bar-chart-fill"></i> Stat <?= $idx+1 ?></div>
                <div style="margin-bottom:10px;">
                    <label class="cm-label">Value</label>
                    <input type="text" name="<?= $ck ?>" class="cm-input"
                           value="<?= $s($ck, $cd) ?>" placeholder="<?= $cd ?>">
                </div>
                <div>
                    <label class="cm-label">Label</label>
                    <input type="text" name="<?= $lk ?>" class="cm-input"
                           value="<?= $s($lk, $ld) ?>" placeholder="<?= $ld ?>">
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Tools Section -->
<div class="cm-card">
    <div class="cm-card-head">
        <h3><i class="bi bi-grid-3x3-gap-fill"></i> Tools Section Heading</h3>
    </div>
    <div class="cm-card-body">
        <div class="cm-grid-2">
            <div>
                <label class="cm-label">Section Title</label>
                <input type="text" name="tools_section_title" class="cm-input"
                       value="<?= $s('tools_section_title','Our AI Tools') ?>" placeholder="Our AI Tools">
            </div>
            <div>
                <label class="cm-label">Section Description</label>
                <input type="text" name="tools_section_desc" class="cm-input"
                       value="<?= $s('tools_section_desc','') ?>" placeholder="Short subtitle...">
            </div>
        </div>
    </div>
</div>

<!-- FAQ Section -->
<div class="cm-card">
    <div class="cm-card-head">
        <h3><i class="bi bi-question-circle-fill"></i> FAQ Section</h3>
    </div>
    <div class="cm-card-body">
        <div class="cm-grid-2" style="margin-bottom:16px;">
            <div>
                <label class="cm-label">Section Title</label>
                <input type="text" name="faq_section_title" class="cm-input"
                       value="<?= $s('faq_section_title','Frequently Asked Questions') ?>">
            </div>
            <div>
                <label class="cm-label">Section Description</label>
                <input type="text" name="faq_section_desc" class="cm-input"
                       value="<?= $s('faq_section_desc','') ?>">
            </div>
        </div>
        <div class="cm-grid-4">
            <div>
                <label class="cm-label">Button Text</label>
                <input type="text" name="faq_btn_text" class="cm-input"
                       value="<?= $s('faq_btn_text','Ask a Question') ?>">
            </div>
            <div>
                <label class="cm-label">Button Icon</label>
                <input type="text" name="faq_btn_icon" class="cm-input"
                       value="<?= $s('faq_btn_icon','bi-chat-dots-fill') ?>" placeholder="bi-chat-dots-fill">
            </div>
            <div>
                <label class="cm-label">Button Color</label>
                <div class="cm-color-row">
                    <input type="color" value="<?= $s('faq_btn_color','#25ABE1') ?>"
                           oninput="document.querySelector('[name=faq_btn_color]').value=this.value">
                    <input type="text" name="faq_btn_color" class="cm-input"
                           value="<?= $s('faq_btn_color','#25ABE1') ?>">
                </div>
            </div>
            <div>
                <label class="cm-label">Button Size</label>
                <select name="faq_btn_size" class="cm-select">
                    <?php foreach(['sm'=>'Small','md'=>'Medium','lg'=>'Large'] as $sv=>$sl): ?>
                    <option value="<?= $sv ?>" <?= $s('faq_btn_size','md')===$sv?'selected':'' ?>><?= $sl ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>
</div>

<div class="cm-form-bar">
    <button type="submit" class="btn-cm-save">
        <i class="bi bi-save-fill"></i> Save Home Page
    </button>
    <a href="/" target="_blank" class="btn-cm-preview">
        <i class="bi bi-eye"></i> Preview
    </a>
</div>
</form>
<?php endif; ?>


<!-- ============================================================
     TAB 2 — ABOUT PAGE
     Hero, Stats, Mission Section, Tools Overview
     ============================================================ -->
<?php if ($activeTab === 'about_page'): ?>
<form method="POST" id="frmAbout" enctype="multipart/form-data">
<input type="hidden" name="cm_tab" value="about_page">

<!-- About Hero -->
<div class="cm-card">
    <div class="cm-card-head">
        <h3><i class="bi bi-layout-text-window-reverse"></i> About Hero — Title & Description</h3>
    </div>
    <div class="cm-card-body">
        <div class="cm-grid-2">
            <div>
                <label class="cm-label">Page Title</label>
                <input type="text" name="about_hero_title" class="cm-input"
                       value="<?= $s('about_hero_title','About Tools Platform') ?>"
                       placeholder="e.g. Empowering Freelancers with AI">
                <div class="cm-hint">Last word will automatically get yellow gradient accent.</div>
            </div>
            <div>
                <label class="cm-label">Hero Description</label>
                <textarea name="about_hero_desc" class="cm-textarea" rows="3"
                          placeholder="Short subtitle shown below the title..."><?= $s('about_hero_desc','') ?></textarea>
            </div>
        </div>
    </div>
</div>

<!-- About Stats Strip -->
<div class="cm-card">
    <div class="cm-card-head">
        <h3><i class="bi bi-bar-chart-fill"></i> Hero Stats Strip — 4 Stats</h3>
    </div>
    <div class="cm-card-body">
        <?php
        $aboutStatDef = [
            1 => ['50+',   'AI Tools', 'bi-grid-3x3-gap-fill', '#FBA504'],
            2 => ['10K+',  'Users',    'bi-people-fill',        '#7dd8f5'],
            3 => ['99.9%', 'Uptime',   'bi-bar-chart-fill',     '#9ece6a'],
            4 => ['24/7',  'Support',  'bi-headset',            '#bb9af7'],
        ];
        ?>
        <div class="cm-grid-4">
            <?php foreach ($aboutStatDef as $i => [$dn,$dl,$dic,$dclr]):
                $curIcon  = $sr('about_stat'.$i.'_icon',  $dic);
                $curColor = $sr('about_stat'.$i.'_color', $dclr);
            ?>
            <div class="cm-subgroup" style="margin-bottom:0;">
                <div class="cm-sec-title" style="margin-bottom:10px;">
                    <i class="bi bi-circle-fill" style="font-size:7px;"></i> Stat <?= $i ?>
                </div>
                <!-- Mini preview -->
                <div class="cm-stat-mini" id="aStatPrev<?= $i ?>">
                    <i class="bi <?= htmlspecialchars($curIcon) ?>" id="aStatIcon<?= $i ?>"
                       style="font-size:15px;color:<?= htmlspecialchars($curColor) ?>;opacity:0.8;display:block;margin-bottom:4px;"></i>
                    <div class="cm-stat-mini-num" id="aStatNum<?= $i ?>"><?= $s('about_stat'.$i.'_num', $dn) ?></div>
                    <div class="cm-stat-mini-label" id="aStatLbl<?= $i ?>"><?= $s('about_stat'.$i.'_label', $dl) ?></div>
                </div>
                <div style="margin-bottom:10px;">
                    <label class="cm-label">Value</label>
                    <input type="text" name="about_stat<?= $i ?>_num" class="cm-input"
                           value="<?= $s('about_stat'.$i.'_num', $dn) ?>"
                           oninput="document.getElementById('aStatNum<?= $i ?>').textContent=this.value">
                </div>
                <div style="margin-bottom:10px;">
                    <label class="cm-label">Label</label>
                    <input type="text" name="about_stat<?= $i ?>_label" class="cm-input"
                           value="<?= $s('about_stat'.$i.'_label', $dl) ?>"
                           oninput="document.getElementById('aStatLbl<?= $i ?>').textContent=this.value">
                </div>
                <div style="margin-bottom:10px;">
                    <label class="cm-label">Icon <a href="https://icons.getbootstrap.com" target="_blank">Browse ↗</a></label>
                    <input type="text" name="about_stat<?= $i ?>_icon" class="cm-input"
                           value="<?= htmlspecialchars($curIcon) ?>"
                           oninput="document.getElementById('aStatIcon<?= $i ?>').className='bi '+this.value">
                </div>
                <div>
                    <label class="cm-label">Color</label>
                    <div class="cm-color-row">
                        <input type="color" value="<?= htmlspecialchars($curColor) ?>"
                               oninput="var t=document.querySelector('[name=about_stat<?= $i ?>_color]');t.value=this.value;
                                        document.getElementById('aStatIcon<?= $i ?>').style.color=this.value;">
                        <input type="text" name="about_stat<?= $i ?>_color" class="cm-input"
                               value="<?= htmlspecialchars($curColor) ?>">
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Mission Section -->
<div class="cm-card">
    <div class="cm-card-head">
        <h3><i class="bi bi-bullseye"></i> Mission Section</h3>
    </div>
    <div class="cm-card-body">
        <div class="cm-grid-2">
            <div>
                <div style="margin-bottom:14px;">
                    <label class="cm-label">Mission Title</label>
                    <input type="text" name="about_mission_title" class="cm-input"
                           value="<?= $s('about_mission_title','We Make AI Tools Accessible to Everyone') ?>">
                </div>
                <div>
                    <label class="cm-label">Mission Description</label>
                    <textarea name="about_mission_desc" class="cm-textarea" rows="7"
                              placeholder="Describe your mission..."><?= $s('about_mission_desc','') ?></textarea>
                </div>
            </div>
            <div>
                <label class="cm-label">Mission Image</label>
                <?php $mImg = $sr('about_mission_image',''); ?>
                <?php if (!empty($mImg)): ?>
                <div style="margin-bottom:12px;border:1px solid #e4eaf0;border-radius:12px;overflow:hidden;">
                    <img src="<?= htmlspecialchars($mImg) ?>" alt="Mission"
                         style="width:100%;max-height:180px;object-fit:cover;display:block;">
                </div>
                <?php endif; ?>
                <input type="file" name="about_mission_image_file" class="cm-input"
                       accept=".png,.jpg,.jpeg,.webp,.gif" style="padding:7px;">
                <div class="cm-hint" style="margin-bottom:8px;">Max 4MB. Or enter URL below:</div>
                <input type="text" name="about_mission_image" class="cm-input"
                       value="<?= htmlspecialchars($mImg) ?>" placeholder="/public/images/our-mission.png">
            </div>
        </div>
    </div>
</div>

<!-- Tools Overview -->
<div class="cm-card">
    <div class="cm-card-head">
        <h3><i class="bi bi-grid-3x3-gap"></i> Tools Overview Section</h3>
    </div>
    <div class="cm-card-body">
        <div class="cm-grid-2" style="margin-bottom:16px;">
            <div>
                <label class="cm-label">Section Title</label>
                <input type="text" name="about_ov_title" class="cm-input"
                       value="<?= $s('about_ov_title','Everything We Offer') ?>">
            </div>
            <div>
                <label class="cm-label">Section Subtitle</label>
                <input type="text" name="about_ov_subtitle" class="cm-input"
                       value="<?= $s('about_ov_subtitle','') ?>" placeholder="Short subtitle...">
            </div>
        </div>
        <div class="cm-grid-2">
            <div>
                <label class="cm-label">What We Offer — Column Title</label>
                <input type="text" name="about_ov_what_title" class="cm-input"
                       value="<?= $s('about_ov_what_title','What Is Tools Platform?') ?>">
            </div>
            <div>
                <label class="cm-label">Long Description (HTML allowed)</label>
                <textarea name="about_ov_long_desc" class="cm-textarea" rows="4"
                          placeholder="HTML: &lt;p&gt;, &lt;strong&gt;, &lt;ul&gt;..."><?= htmlspecialchars($sr('about_ov_long_desc','')) ?></textarea>
            </div>
        </div>
    </div>
</div>

<div class="cm-form-bar">
    <button type="submit" class="btn-cm-save">
        <i class="bi bi-save-fill"></i> Save About Page
    </button>
    <a href="/about" target="_blank" class="btn-cm-preview">
        <i class="bi bi-eye"></i> Preview About
    </a>
</div>
</form>
<?php endif; ?>


<!-- ============================================================
     TAB 3 — CONTACT PAGE
     Hero, Stats, Ticket Card, Chat Card — all dynamic
     ============================================================ -->
<?php if ($activeTab === 'contact_page'): ?>
<form method="POST" id="frmContact">
<input type="hidden" name="cm_tab" value="contact_page">

<!-- Contact Hero -->
<div class="cm-card">
    <div class="cm-card-head">
        <h3><i class="bi bi-layout-text-window-reverse"></i> Contact Hero — Title & Description</h3>
    </div>
    <div class="cm-card-body">
        <div class="cm-grid-2">
            <div>
                <label class="cm-label">Hero Title</label>
                <input type="text" name="ct_hero_title" class="cm-input"
                       value="<?= $s('ct_hero_title','Contact Us') ?>" placeholder="Contact Us">
                <div class="cm-hint">Last word will automatically get yellow gradient color.</div>
            </div>
            <div>
                <label class="cm-label">Hero Description</label>
                <textarea name="ct_hero_desc" class="cm-textarea" rows="3"
                          placeholder="Short text below the title..."><?= $s('ct_hero_desc','Have a question or need support? Our team is here for you 24/7.') ?></textarea>
            </div>
        </div>
    </div>
</div>

<!-- Contact Stats Strip -->
<div class="cm-card">
    <div class="cm-card-head">
        <h3><i class="bi bi-bar-chart-fill"></i> Hero Stats Strip — 4 Stats</h3>
    </div>
    <div class="cm-card-body">
        <?php
        $ctStatDef = [
            1 => ['24/7',  'Support Hours',  'bi-clock-fill',        '#FBA504'],
            2 => ['2h',    'Avg Response',   'bi-lightning-fill',    '#25ABE1'],
            3 => ['99%',   'Satisfaction',   'bi-emoji-smile-fill',  '#4ade80'],
            4 => ['500+',  'Issues Solved',  'bi-check-circle-fill', '#bb9af7'],
        ];
        ?>
        <div class="cm-grid-4">
            <?php foreach ($ctStatDef as $i => [$dn,$dl,$dic,$dclr]):
                $curIcon  = $sr("ct_stat{$i}_icon",  $dic);
                $curColor = $sr("ct_stat{$i}_color", $dclr);
            ?>
            <div class="cm-subgroup" style="margin-bottom:0;">
                <div class="cm-sec-title" style="margin-bottom:10px;">
                    <i class="bi bi-circle-fill" style="font-size:7px;"></i> Stat <?= $i ?>
                </div>
                <div class="cm-stat-mini">
                    <i class="bi <?= htmlspecialchars($curIcon) ?>" id="ctStatIcon<?= $i ?>"
                       style="font-size:15px;color:<?= htmlspecialchars($curColor) ?>;opacity:0.8;display:block;margin-bottom:4px;"></i>
                    <div class="cm-stat-mini-num" id="ctStatNum<?= $i ?>"><?= $s("ct_stat{$i}_num", $dn) ?></div>
                    <div class="cm-stat-mini-label" id="ctStatLbl<?= $i ?>"><?= $s("ct_stat{$i}_label", $dl) ?></div>
                </div>
                <div style="margin-bottom:10px;">
                    <label class="cm-label">Value</label>
                    <input type="text" name="ct_stat<?= $i ?>_num" class="cm-input"
                           value="<?= $s("ct_stat{$i}_num", $dn) ?>"
                           oninput="document.getElementById('ctStatNum<?= $i ?>').textContent=this.value">
                </div>
                <div style="margin-bottom:10px;">
                    <label class="cm-label">Label</label>
                    <input type="text" name="ct_stat<?= $i ?>_label" class="cm-input"
                           value="<?= $s("ct_stat{$i}_label", $dl) ?>"
                           oninput="document.getElementById('ctStatLbl<?= $i ?>').textContent=this.value">
                </div>
                <div style="margin-bottom:10px;">
                    <label class="cm-label">Icon <a href="https://icons.getbootstrap.com" target="_blank">Browse ↗</a></label>
                    <input type="text" name="ct_stat<?= $i ?>_icon" class="cm-input"
                           value="<?= htmlspecialchars($curIcon) ?>"
                           oninput="document.getElementById('ctStatIcon<?= $i ?>').className='bi '+this.value">
                </div>
                <div>
                    <label class="cm-label">Color</label>
                    <div class="cm-color-row">
                        <input type="color" value="<?= htmlspecialchars($curColor) ?>"
                               oninput="var t=document.querySelector('[name=ct_stat<?= $i ?>_color]');t.value=this.value;
                                        document.getElementById('ctStatIcon<?= $i ?>').style.color=this.value;">
                        <input type="text" name="ct_stat<?= $i ?>_color" class="cm-input"
                               value="<?= htmlspecialchars($curColor) ?>">
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Support Option Cards -->
<div class="cm-card">
    <div class="cm-card-head">
        <h3><i class="bi bi-card-list"></i> Support Option Cards</h3>
    </div>
    <div class="cm-card-body">

        <!-- Section Heading -->
        <div class="cm-subgroup" style="margin-bottom:20px;">
            <div class="cm-sec-title"><i class="bi bi-type-h1"></i> Section Heading (shown above the two cards)</div>
            <div class="cm-grid-2">
                <div>
                    <label class="cm-label">Section Title</label>
                    <input type="text" name="ct_support_section_title" class="cm-input"
                           value="<?= $s('ct_support_section_title','How Can We Help You?') ?>"
                           placeholder="How Can We Help You?">
                    <div class="cm-hint">Main heading shown above the support option cards.</div>
                </div>
                <div>
                    <label class="cm-label">Section Description</label>
                    <textarea name="ct_support_section_desc" class="cm-textarea" rows="2"
                              placeholder="Short description below the section title..."><?= $s('ct_support_section_desc','Choose the support channel that works best for you. We are here 24/7.') ?></textarea>
                    <div class="cm-hint">Short paragraph shown below the section title.</div>
                </div>
            </div>
        </div>

        <div class="cm-grid-2">

            <!-- Ticket Card Settings -->
            <div class="cm-subgroup" style="margin-bottom:0;">
                <div class="cm-sec-title"><i class="bi bi-ticket-perforated-fill"></i> Open a Ticket Card</div>
                <div style="margin-bottom:10px;">
                    <label class="cm-label">Card Title</label>
                    <input type="text" name="ct_ticket_card_title" class="cm-input"
                           value="<?= $s('ct_ticket_card_title','Open a Ticket') ?>">
                </div>
                <div style="margin-bottom:10px;">
                    <label class="cm-label">Card Description <span style="font-weight:400;color:#6c757d;">(shown above the button)</span></label>
                    <textarea name="ct_ticket_card_desc" class="cm-textarea" rows="3"
                              placeholder="Describe what users can expect when they open a ticket..."><?= $s('ct_ticket_card_desc','Submit a detailed support request and our team will respond within 2 hours.') ?></textarea>
                    <div class="cm-hint">This text appears inside the card, above the Open Ticket button.</div>
                </div>
                <div class="cm-grid-2" style="margin-bottom:10px;">
                    <div>
                        <label class="cm-label">Card Icon <a href="https://icons.getbootstrap.com" target="_blank">Browse ↗</a></label>
                        <input type="text" name="ct_ticket_card_icon" class="cm-input"
                               value="<?= $s('ct_ticket_card_icon','bi-ticket-perforated-fill') ?>">
                    </div>
                    <div>
                        <label class="cm-label">Icon Color</label>
                        <div class="cm-color-row">
                            <input type="color" value="<?= $s('ct_ticket_card_icon_clr','#25ABE1') ?>"
                                   oninput="document.querySelector('[name=ct_ticket_card_icon_clr]').value=this.value">
                            <input type="text" name="ct_ticket_card_icon_clr" class="cm-input"
                                   value="<?= $s('ct_ticket_card_icon_clr','#25ABE1') ?>">
                        </div>
                    </div>
                </div>
                <div class="cm-sec-title" style="margin-top:14px;"><i class="bi bi-cursor-fill"></i> Button</div>
                <div style="margin-bottom:10px;">
                    <label class="cm-label">Button Text</label>
                    <input type="text" name="ct_ticket_btn_text" class="cm-input"
                           value="<?= $s('ct_ticket_btn_text','Open Ticket') ?>">
                </div>
                <div class="cm-grid-2">
                    <div>
                        <label class="cm-label">Button Background</label>
                        <input type="text" name="ct_ticket_btn_bg" class="cm-input"
                               value="<?= $s('ct_ticket_btn_bg','linear-gradient(135deg,#25ABE1,#0e4f72)') ?>"
                               placeholder="CSS gradient or color">
                    </div>
                    <div>
                        <label class="cm-label">Button Text Color</label>
                        <div class="cm-color-row">
                            <input type="color" value="<?= $s('ct_ticket_btn_color','#ffffff') ?>"
                                   oninput="document.querySelector('[name=ct_ticket_btn_color]').value=this.value">
                            <input type="text" name="ct_ticket_btn_color" class="cm-input"
                                   value="<?= $s('ct_ticket_btn_color','#ffffff') ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chat Card Settings -->
            <div class="cm-subgroup" style="margin-bottom:0;">
                <div class="cm-sec-title"><i class="bi bi-chat-dots-fill"></i> Live Chat Card</div>
                <div style="margin-bottom:10px;">
                    <label class="cm-label">Card Title</label>
                    <input type="text" name="ct_chat_card_title" class="cm-input"
                           value="<?= $s('ct_chat_card_title','Start Live Chat') ?>">
                </div>
                <div style="margin-bottom:10px;">
                    <label class="cm-label">Card Description <span style="font-weight:400;color:#6c757d;">(shown above the button)</span></label>
                    <textarea name="ct_chat_card_desc" class="cm-textarea" rows="3"
                              placeholder="Describe the live chat support option..."><?= $s('ct_chat_card_desc',"Chat with our support team in real-time. We're online and ready to help!") ?></textarea>
                    <div class="cm-hint">This text appears inside the card, above the Start Live Chat button.</div>
                </div>
                <div class="cm-grid-2" style="margin-bottom:10px;">
                    <div>
                        <label class="cm-label">Card Icon <a href="https://icons.getbootstrap.com" target="_blank">Browse ↗</a></label>
                        <input type="text" name="ct_chat_card_icon" class="cm-input"
                               value="<?= $s('ct_chat_card_icon','bi-chat-dots-fill') ?>">
                    </div>
                    <div>
                        <label class="cm-label">Icon Color</label>
                        <div class="cm-color-row">
                            <input type="color" value="<?= $s('ct_chat_card_icon_clr','#FBA504') ?>"
                                   oninput="document.querySelector('[name=ct_chat_card_icon_clr]').value=this.value">
                            <input type="text" name="ct_chat_card_icon_clr" class="cm-input"
                                   value="<?= $s('ct_chat_card_icon_clr','#FBA504') ?>">
                        </div>
                    </div>
                </div>
                <div class="cm-sec-title" style="margin-top:14px;"><i class="bi bi-cursor-fill"></i> Button</div>
                <div style="margin-bottom:10px;">
                    <label class="cm-label">Button Text</label>
                    <input type="text" name="ct_chat_btn_text" class="cm-input"
                           value="<?= $s('ct_chat_btn_text','Start Live Chat') ?>">
                </div>
                <div class="cm-grid-2">
                    <div>
                        <label class="cm-label">Button Background</label>
                        <input type="text" name="ct_chat_btn_bg" class="cm-input"
                               value="<?= $s('ct_chat_btn_bg','linear-gradient(135deg,#FBA504,#e8940a)') ?>"
                               placeholder="CSS gradient or color">
                    </div>
                    <div>
                        <label class="cm-label">Button Text Color</label>
                        <div class="cm-color-row">
                            <input type="color" value="<?= $s('ct_chat_btn_color','#ffffff') ?>"
                                   oninput="document.querySelector('[name=ct_chat_btn_color]').value=this.value">
                            <input type="text" name="ct_chat_btn_color" class="cm-input"
                                   value="<?= $s('ct_chat_btn_color','#ffffff') ?>">
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="cm-form-bar">
    <button type="submit" class="btn-cm-save">
        <i class="bi bi-save-fill"></i> Save Contact Page
    </button>
    <a href="/contact" target="_blank" class="btn-cm-preview">
        <i class="bi bi-eye"></i> Preview Contact
    </a>
</div>
</form>
<?php endif; ?>


<!-- ============================================================
     TAB 4 — CONTACT FORM & POPUP
     (Existing fields — no changes needed)
     ============================================================ -->
<?php if ($activeTab === 'contact_form'): ?>
<form method="POST" id="frmContactForm">
<input type="hidden" name="cm_tab" value="contact_form">

<div class="cm-grid-2">

    <!-- Left: Form Settings -->
    <div>
        <div class="cm-card">
            <div class="cm-card-head">
                <h3><i class="bi bi-ui-checks-grid"></i> Ticket Form Fields</h3>
            </div>
            <div class="cm-card-body">
                <div class="cm-grid-2">
                    <div>
                        <label class="cm-label">Form Title</label>
                        <input type="text" name="ct_form_title" class="cm-input"
                               value="<?= $s('ct_form_title','Submit a Support Ticket') ?>">
                    </div>
                    <div>
                        <label class="cm-label">Form Title Icon <a href="https://icons.getbootstrap.com" target="_blank">Browse ↗</a></label>
                        <input type="text" name="ct_form_title_icon" class="cm-input"
                               value="<?= $s('ct_form_title_icon','bi-ticket-perforated-fill') ?>">
                    </div>
                    <div>
                        <label class="cm-label">Subject Field Label</label>
                        <input type="text" name="ct_form_subject_lbl" class="cm-input"
                               value="<?= $s('ct_form_subject_lbl','Subject') ?>">
                    </div>
                    <div>
                        <label class="cm-label">Subject Placeholder</label>
                        <input type="text" name="ct_form_subject_ph" class="cm-input"
                               value="<?= $s('ct_form_subject_ph','Brief description of your issue') ?>">
                    </div>
                    <div>
                        <label class="cm-label">Category Label</label>
                        <input type="text" name="ct_form_cat_lbl" class="cm-input"
                               value="<?= $s('ct_form_cat_lbl','Category') ?>">
                    </div>
                    <div>
                        <label class="cm-label">Priority Label</label>
                        <input type="text" name="ct_form_pri_lbl" class="cm-input"
                               value="<?= $s('ct_form_pri_lbl','Priority') ?>">
                    </div>
                    <div>
                        <label class="cm-label">Message Label</label>
                        <input type="text" name="ct_form_msg_lbl" class="cm-input"
                               value="<?= $s('ct_form_msg_lbl','Describe your issue') ?>">
                    </div>
                    <div>
                        <label class="cm-label">Message Placeholder</label>
                        <input type="text" name="ct_form_msg_ph" class="cm-input"
                               value="<?= $s('ct_form_msg_ph','Please describe your issue in detail...') ?>">
                    </div>
                </div>
                <div style="margin-top:14px;">
                    <label class="cm-label">Categories (comma-separated)</label>
                    <input type="text" name="ct_form_categories" class="cm-input"
                           value="<?= $s('ct_form_categories','General,Billing,Technical,Account,Other') ?>"
                           placeholder="General,Billing,Technical,Account,Other">
                    <div class="cm-hint">Separate each category with a comma.</div>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="cm-card">
            <div class="cm-card-head">
                <h3><i class="bi bi-cursor-fill"></i> Submit Button</h3>
            </div>
            <div class="cm-card-body">
                <div class="cm-grid-2">
                    <div>
                        <label class="cm-label">Button Text</label>
                        <input type="text" name="ct_form_btn_text" class="cm-input"
                               value="<?= $s('ct_form_btn_text','Submit Ticket') ?>">
                    </div>
                    <div>
                        <label class="cm-label">Button Icon <a href="https://icons.getbootstrap.com" target="_blank">Browse ↗</a></label>
                        <input type="text" name="ct_form_btn_icon" class="cm-input"
                               value="<?= $s('ct_form_btn_icon','bi-send-fill') ?>">
                    </div>
                    <div>
                        <label class="cm-label">Button Background</label>
                        <input type="text" name="ct_form_btn_bg" class="cm-input"
                               value="<?= $s('ct_form_btn_bg','linear-gradient(135deg,#25ABE1,#0e4f72)') ?>">
                    </div>
                    <div>
                        <label class="cm-label">Button Text Color</label>
                        <div class="cm-color-row">
                            <input type="color" value="<?= $s('ct_form_btn_color','#ffffff') ?>"
                                   oninput="document.querySelector('[name=ct_form_btn_color]').value=this.value">
                            <input type="text" name="ct_form_btn_color" class="cm-input"
                                   value="<?= $s('ct_form_btn_color','#ffffff') ?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Success Popup -->
    <div>
        <div class="cm-card">
            <div class="cm-card-head">
                <h3><i class="bi bi-check-circle-fill"></i> Success Popup</h3>
            </div>
            <div class="cm-card-body">
                <!-- Live preview -->
                <div class="cm-succ-preview">
                    <div style="width:52px;height:52px;background:linear-gradient(135deg,#25ABE1,#0e4f72);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:26px;color:#fff;">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <div id="prevSuccTitle" style="font-size:19px;font-weight:900;color:#fff;margin-bottom:4px;"><?= $s('ct_success_title','Congratulations!') ?></div>
                    <div id="prevSuccSub" style="font-size:13px;color:#25ABE1;font-weight:700;margin-bottom:10px;"><?= $s('ct_success_subtitle','Ticket Submitted Successfully') ?></div>
                    <div style="background:rgba(255,255,255,0.1);border-radius:50px;padding:6px 16px;display:inline-block;color:#fff;font-size:12px;font-weight:800;margin-bottom:10px;">
                        <i class="bi bi-ticket-perforated-fill" style="color:#25ABE1;margin-right:5px;"></i> TKT-000000
                    </div>
                    <div id="prevSuccMsg" style="font-size:12px;color:rgba(255,255,255,0.65);line-height:1.6;"><?= $s('ct_success_msg','Your ticket has been received. We will respond within 2 hours.') ?></div>
                </div>

                <div style="margin-bottom:14px;">
                    <label class="cm-label">Popup Title</label>
                    <input type="text" name="ct_success_title" class="cm-input"
                           value="<?= $s('ct_success_title','Congratulations!') ?>"
                           oninput="document.getElementById('prevSuccTitle').textContent=this.value">
                </div>
                <div style="margin-bottom:14px;">
                    <label class="cm-label">Popup Subtitle</label>
                    <input type="text" name="ct_success_subtitle" class="cm-input"
                           value="<?= $s('ct_success_subtitle','Ticket Submitted Successfully') ?>"
                           oninput="document.getElementById('prevSuccSub').textContent=this.value">
                </div>
                <div>
                    <label class="cm-label">Popup Message</label>
                    <textarea name="ct_success_msg" class="cm-textarea" rows="3"
                              oninput="document.getElementById('prevSuccMsg').textContent=this.value"><?= $s('ct_success_msg','Your ticket has been received. Our support team will respond within 2 hours.') ?></textarea>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="cm-form-bar">
    <button type="submit" class="btn-cm-save">
        <i class="bi bi-save-fill"></i> Save Form & Popup
    </button>
    <a href="/contact" target="_blank" class="btn-cm-preview">
        <i class="bi bi-eye"></i> Preview Contact
    </a>
</div>
</form>
<?php endif; ?>


<!-- ============================================================
     TAB 5 — CHAT WIDGET
     Saves to chat_settings table (keys match footer.php cwGet())
     Live preview updates as you type
     ============================================================ -->
<?php if ($activeTab === 'chat_widget'): ?>
<form method="POST" id="frmChatWidget">
<input type="hidden" name="cm_tab" value="chat_widget">

<div style="display:grid;grid-template-columns:1fr 320px;gap:24px;align-items:start;" class="cm-grid-2-3">

    <!-- LEFT: Settings panels -->
    <div>

        <!-- Chat Header -->
        <div class="cm-card">
            <div class="cm-card-head">
                <h3><i class="bi bi-chat-square-fill"></i> Chat Header</h3>
            </div>
            <div class="cm-card-body">
                <div class="cm-grid-2" style="margin-bottom:14px;">
                    <div>
                        <label class="cm-label">Header Title</label>
                        <input type="text" name="cw_header_title" class="cm-input"
                               value="<?= $cw('chat_header_title','Support Chat') ?>"
                               oninput="cwPrev()">
                    </div>
                    <div>
                        <label class="cm-label">Header Subtitle</label>
                        <input type="text" name="cw_header_subtitle" class="cm-input"
                               value="<?= $cw('chat_header_subtitle','Online — We reply quickly') ?>"
                               oninput="cwPrev()">
                    </div>
                    <div>
                        <label class="cm-label">Header Icon <a href="https://icons.getbootstrap.com" target="_blank">Browse ↗</a></label>
                        <input type="text" name="cw_header_icon" class="cm-input"
                               value="<?= $cw('chat_header_icon','bi-headset') ?>"
                               placeholder="bi-headset" oninput="cwPrev()">
                    </div>
                    <div>
                        <label class="cm-label">Icon Background Color</label>
                        <div class="cm-color-row">
                            <input type="color" value="#ffffff"
                                   oninput="document.querySelector('[name=cw_header_icon_bg]').value=this.value;cwPrev()">
                            <input type="text" name="cw_header_icon_bg" class="cm-input"
                                   value="<?= $cw('chat_header_icon_bg','rgba(255,255,255,0.2)') ?>"
                                   oninput="cwPrev()">
                        </div>
                    </div>
                </div>
                <div>
                    <label class="cm-label">Header Background (CSS gradient or color)</label>
                    <input type="text" name="cw_header_bg" class="cm-input"
                           value="<?= $cw('chat_header_bg','linear-gradient(135deg,#25ABE1,#0e4f72)') ?>"
                           placeholder="linear-gradient(135deg,#25ABE1,#0e4f72)" oninput="cwPrev()">
                    <div class="cm-hint">Accepts any CSS color or gradient. e.g. <code>linear-gradient(135deg,#25ABE1,#0e4f72)</code></div>
                </div>
            </div>
        </div>

        <!-- Chat Body -->
        <div class="cm-card">
            <div class="cm-card-head">
                <h3><i class="bi bi-chat-left-text-fill"></i> Chat Body — Message Area</h3>
            </div>
            <div class="cm-card-body">
                <div class="cm-grid-2">
                    <div>
                        <label class="cm-label">Body Background Color</label>
                        <div class="cm-color-row">
                            <input type="color" value="<?= $cw('chat_body_bg','#f8fafc') ?>"
                                   oninput="document.querySelector('[name=cw_body_bg]').value=this.value;cwPrev()">
                            <input type="text" name="cw_body_bg" class="cm-input"
                                   value="<?= $cw('chat_body_bg','#f8fafc') ?>" oninput="cwPrev()">
                        </div>
                    </div>
                    <div></div>
                    <div>
                        <label class="cm-label">User Bubble Background</label>
                        <div class="cm-color-row">
                            <input type="color" value="<?= $cw('chat_user_bubble_bg','#25ABE1') ?>"
                                   oninput="document.querySelector('[name=cw_user_bubble_bg]').value=this.value;cwPrev()">
                            <input type="text" name="cw_user_bubble_bg" class="cm-input"
                                   value="<?= $cw('chat_user_bubble_bg','#25ABE1') ?>" oninput="cwPrev()">
                        </div>
                    </div>
                    <div>
                        <label class="cm-label">User Bubble Text Color</label>
                        <div class="cm-color-row">
                            <input type="color" value="<?= $cw('chat_user_bubble_color','#ffffff') ?>"
                                   oninput="document.querySelector('[name=cw_user_bubble_text]').value=this.value;cwPrev()">
                            <input type="text" name="cw_user_bubble_text" class="cm-input"
                                   value="<?= $cw('chat_user_bubble_color','#ffffff') ?>" oninput="cwPrev()">
                        </div>
                    </div>
                    <div>
                        <label class="cm-label">Admin Bubble Background</label>
                        <div class="cm-color-row">
                            <input type="color" value="<?= $cw('chat_admin_bubble_bg','#ffffff') ?>"
                                   oninput="document.querySelector('[name=cw_admin_bubble_bg]').value=this.value;cwPrev()">
                            <input type="text" name="cw_admin_bubble_bg" class="cm-input"
                                   value="<?= $cw('chat_admin_bubble_bg','#ffffff') ?>" oninput="cwPrev()">
                        </div>
                    </div>
                    <div>
                        <label class="cm-label">Admin Bubble Text Color</label>
                        <div class="cm-color-row">
                            <input type="color" value="<?= $cw('chat_admin_bubble_color','#1a1a2e') ?>"
                                   oninput="document.querySelector('[name=cw_admin_bubble_text]').value=this.value;cwPrev()">
                            <input type="text" name="cw_admin_bubble_text" class="cm-input"
                                   value="<?= $cw('chat_admin_bubble_color','#1a1a2e') ?>" oninput="cwPrev()">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chat Footer & Input -->
        <div class="cm-card">
            <div class="cm-card-head">
                <h3><i class="bi bi-input-cursor-text"></i> Chat Footer &amp; Input</h3>
            </div>
            <div class="cm-card-body">
                <div class="cm-grid-2">
                    <div>
                        <label class="cm-label">Footer Background Color</label>
                        <div class="cm-color-row">
                            <input type="color" value="<?= $cw('chat_footer_bg','#ffffff') ?>"
                                   oninput="document.querySelector('[name=cw_footer_bg]').value=this.value;cwPrev()">
                            <input type="text" name="cw_footer_bg" class="cm-input"
                                   value="<?= $cw('chat_footer_bg','#ffffff') ?>" oninput="cwPrev()">
                        </div>
                    </div>
                    <div>
                        <label class="cm-label">Input Border Color</label>
                        <div class="cm-color-row">
                            <input type="color" value="<?= $cw('chat_input_border','#e4eaf0') ?>"
                                   oninput="document.querySelector('[name=cw_input_border]').value=this.value;cwPrev()">
                            <input type="text" name="cw_input_border" class="cm-input"
                                   value="<?= $cw('chat_input_border','#e4eaf0') ?>" oninput="cwPrev()">
                        </div>
                    </div>
                    <div>
                        <label class="cm-label">Input Focus Color</label>
                        <div class="cm-color-row">
                            <input type="color" value="<?= $cw('chat_input_focus','#25ABE1') ?>"
                                   oninput="document.querySelector('[name=cw_input_focus]').value=this.value">
                            <input type="text" name="cw_input_focus" class="cm-input"
                                   value="<?= $cw('chat_input_focus','#25ABE1') ?>">
                        </div>
                    </div>
                    <div>
                        <label class="cm-label">Send Button Background</label>
                        <input type="text" name="cw_send_btn_bg" class="cm-input"
                               value="<?= $cw('chat_send_btn_bg','linear-gradient(135deg,#25ABE1,#0e4f72)') ?>"
                               placeholder="CSS gradient or color" oninput="cwPrev()">
                    </div>
                </div>
                <div style="margin-top:12px;">
                    <label class="cm-label">Input Placeholder Text</label>
                    <input type="text" name="cw_input_placeholder" class="cm-input"
                           value="<?= $cw('chat_placeholder','Type your message...') ?>"
                           oninput="cwPrev()">
                </div>
            </div>
        </div>

        <!-- Toggle Button & Box -->
        <div class="cm-card">
            <div class="cm-card-head">
                <h3><i class="bi bi-toggle-on"></i> Toggle Button &amp; Chat Box</h3>
            </div>
            <div class="cm-card-body">
                <div class="cm-grid-2">
                    <div>
                        <label class="cm-label">Toggle Button Background</label>
                        <input type="text" name="cw_toggle_bg" class="cm-input"
                               value="<?= $cw('chat_toggle_bg','linear-gradient(135deg,#25ABE1,#0e4f72)') ?>"
                               placeholder="CSS gradient or color" oninput="cwPrev()">
                    </div>
                    <div>
                        <label class="cm-label">Toggle Button Icon <a href="https://icons.getbootstrap.com" target="_blank">Browse ↗</a></label>
                        <input type="text" name="cw_toggle_icon" class="cm-input"
                               value="<?= $cw('chat_toggle_icon','bi-chat-dots-fill') ?>"
                               placeholder="bi-chat-dots-fill" oninput="cwPrev()">
                    </div>
                    <div>
                        <label class="cm-label">Toggle Button Size (px)</label>
                        <input type="number" name="cw_toggle_size" class="cm-input"
                               value="<?= $cw('chat_toggle_size','58') ?>" min="40" max="80" oninput="cwPrev()">
                        <div class="cm-hint">Recommended: 48–70px</div>
                    </div>
                    <div>
                        <label class="cm-label">Box Width (px)</label>
                        <input type="number" name="cw_box_width" class="cm-input"
                               value="<?= $cw('chat_box_width','340') ?>" min="260" max="480" oninput="cwPrev()">
                        <div class="cm-hint">Recommended: 300–400px</div>
                    </div>
                    <div>
                        <label class="cm-label">Box Border Radius (px)</label>
                        <input type="number" name="cw_box_radius" class="cm-input"
                               value="<?= $cw('chat_box_border_radius','20') ?>" min="0" max="40" oninput="cwPrev()">
                        <div class="cm-hint">Recommended: 12–28px</div>
                    </div>
                </div>
            </div>
        </div>

    </div><!-- /left col -->

    <!-- RIGHT: Live Preview (sticky) -->
    <div class="cw-preview-shell">
        <div class="cw-preview-label">
            <i class="bi bi-eye-fill"></i> Live Preview
        </div>
        <p style="font-size:11px;color:#6c757d;margin-bottom:14px;margin-top:0;">Updates in real-time as you type.</p>

        <!-- Chat Box Preview -->
        <div id="cwPrevBox" class="cw-preview-box">
            <!-- Header -->
            <div id="cwPrevHeader" style="background:<?= $cw('chat_header_bg','linear-gradient(135deg,#25ABE1,#0e4f72)') ?>;padding:13px 15px;display:flex;align-items:center;gap:9px;">
                <div id="cwPrevIconWrap" style="width:36px;height:36px;background:<?= $cw('chat_header_icon_bg','rgba(255,255,255,0.2)') ?>;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:17px;color:#fff;flex-shrink:0;">
                    <i class="bi <?= $cw('chat_header_icon','bi-headset') ?>" id="cwPrevHdrIcon"></i>
                </div>
                <div style="flex:1;min-width:0;">
                    <div id="cwPrevTitle" style="color:#fff;font-weight:800;font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= $cw('chat_header_title','Support Chat') ?></div>
                    <div style="color:rgba(255,255,255,0.75);font-size:10px;display:flex;align-items:center;gap:4px;">
                        <span style="width:6px;height:6px;background:#4ade80;border-radius:50%;display:inline-block;flex-shrink:0;"></span>
                        <span id="cwPrevSubtitle"><?= $cw('chat_header_subtitle','Online — We reply quickly') ?></span>
                    </div>
                </div>
            </div>
            <!-- Body -->
            <div id="cwPrevBody" style="background:<?= $cw('chat_body_bg','#f8fafc') ?>;padding:12px;display:flex;flex-direction:column;gap:7px;min-height:110px;">
                <div style="align-self:flex-start;max-width:88%;">
                    <div id="cwPrevAdminBubble" style="background:<?= $cw('chat_admin_bubble_bg','#ffffff') ?>;color:<?= $cw('chat_admin_bubble_color','#1a1a2e') ?>;padding:8px 12px;border-radius:14px 14px 14px 4px;font-size:12px;box-shadow:0 2px 6px rgba(0,0,0,0.07);">
                        Hi! How can I help you today? 👋
                    </div>
                </div>
                <div style="align-self:flex-end;max-width:88%;">
                    <div id="cwPrevUserBubble" style="background:<?= $cw('chat_user_bubble_bg','#25ABE1') ?>;color:<?= $cw('chat_user_bubble_color','#ffffff') ?>;padding:8px 12px;border-radius:14px 14px 4px 14px;font-size:12px;">
                        I need help with my account.
                    </div>
                </div>
            </div>
            <!-- Footer -->
            <div id="cwPrevFooter" style="background:<?= $cw('chat_footer_bg','#ffffff') ?>;padding:9px;border-top:1px solid #f0f4f8;display:flex;gap:6px;align-items:center;">
                <div id="cwPrevInput" style="flex:1;border:1.5px solid <?= $cw('chat_input_border','#e4eaf0') ?>;border-radius:9px;padding:7px 10px;font-size:11px;color:#aaa;">
                    <span id="cwPrevPh"><?= $cw('chat_placeholder','Type your message...') ?></span>
                </div>
                <div id="cwPrevSendBtn" style="width:32px;height:32px;background:<?= $cw('chat_send_btn_bg','linear-gradient(135deg,#25ABE1,#0e4f72)') ?>;border-radius:9px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:14px;flex-shrink:0;">
                    <i class="bi bi-send-fill"></i>
                </div>
            </div>
        </div>

        <!-- Toggle Button Preview -->
        <div class="cw-preview-toggle-wrap">
            <span class="cw-preview-toggle-lbl">Toggle Button</span>
            <div id="cwPrevToggle" style="width:<?= $cw('chat_toggle_size','58') ?>px;height:<?= $cw('chat_toggle_size','58') ?>px;border-radius:50%;background:<?= $cw('chat_toggle_bg','linear-gradient(135deg,#25ABE1,#0e4f72)') ?>;display:flex;align-items:center;justify-content:center;font-size:26px;color:#fff;box-shadow:0 8px 28px rgba(37,171,225,0.4);margin:0 auto;cursor:pointer;transition:transform 0.2s;"
                 onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                <i class="bi <?= $cw('chat_toggle_icon','bi-chat-dots-fill') ?>" id="cwPrevToggleIcon"></i>
            </div>
        </div>

        <!-- Info note -->
        <div style="margin-top:16px;background:rgba(37,171,225,0.07);border:1px solid rgba(37,171,225,0.2);border-radius:10px;padding:10px 12px;font-size:11px;color:#0e4f72;line-height:1.6;">
            <i class="bi bi-info-circle-fill" style="color:#25ABE1;margin-right:5px;"></i>
            Changes apply globally across all pages where the chat widget appears. Save to apply on frontend.
        </div>
    </div>

</div><!-- /grid -->

<div class="cm-form-bar">
    <button type="submit" class="btn-cm-save">
        <i class="bi bi-save-fill"></i> Save Chat Widget
    </button>
</div>
</form>
<?php endif; ?>

</div><!-- /cm-tab-content -->

    </div><!-- /cm-content-body -->
</div><!-- /cm-content-panel -->



<!-- ============================================================
     JAVASCRIPT
     1. Toast notification — bottom-right corner, screenshot-style
        Shows after PRG redirect (?saved=1)
        Browser refresh does NOT re-trigger toast (URL cleaned)
        No browser popup, no confirm dialog
     2. Chat widget live preview updater
     ============================================================ -->
<script>

// ============================================================
// TOAST NOTIFICATION — Bottom-right, screenshot-style design
// type: 'success' | 'error' | 'info' | 'warning'
// Auto-dismiss: 7 seconds — long enough to read clearly
// ============================================================

// Single auto-dismiss timer handle (prevents race conditions)
var _cmToastTimer = null;
// Reference to the currently shown toast element
var _cmCurrentToast = null;

function cmGetToastIcon(type) {
    if (type === 'success') return '<i class="bi bi-check-circle-fill"></i>';
    if (type === 'error')   return '<i class="bi bi-x-circle-fill"></i>';
    if (type === 'info')    return '<i class="bi bi-info-circle-fill"></i>';
    if (type === 'warning') return '<i class="bi bi-exclamation-triangle-fill"></i>';
    return '<i class="bi bi-bell-fill"></i>';
}

function cmDismissToast() {
    if (!_cmCurrentToast) return;
    var t = _cmCurrentToast;
    _cmCurrentToast = null;
    if (_cmToastTimer) { clearTimeout(_cmToastTimer); _cmToastTimer = null; }
    t.classList.add('cm-toast-hide');
    // Remove from DOM after slide-out animation finishes (300ms)
    setTimeout(function() {
        if (t && t.parentNode) t.parentNode.removeChild(t);
    }, 350);
}

function cmShowToast(message, type) {
    var container = document.getElementById('cmToastContainer');
    if (!container) return;

    // Cancel any existing toast immediately (no delay — prevents clearing the new one)
    if (_cmCurrentToast) {
        if (_cmToastTimer) { clearTimeout(_cmToastTimer); _cmToastTimer = null; }
        var old = _cmCurrentToast;
        _cmCurrentToast = null;
        if (old && old.parentNode) old.parentNode.removeChild(old);
    }

    var resolvedType = type || 'success';
    var iconHtml     = cmGetToastIcon(resolvedType);

    // Build toast element
    var toast = document.createElement('div');
    toast.className = 'cm-toast cm-toast-' + resolvedType;
    toast.innerHTML =
        '<div class="cm-toast-inner">' +
            '<div class="cm-toast-icon-wrap">' + iconHtml + '</div>' +
            '<div class="cm-toast-text">' + message + '</div>' +
        '</div>' +
        '<button class="cm-toast-close" aria-label="Dismiss notification">' +
            '<i class="bi bi-x-lg"></i>' +
        '</button>';

    container.appendChild(toast);
    _cmCurrentToast = toast;

    // Manual dismiss via × button
    toast.querySelector('.cm-toast-close').addEventListener('click', function() {
        cmDismissToast();
    });

    // Auto-dismiss after 7 seconds
    _cmToastTimer = setTimeout(function() {
        cmDismissToast();
    }, 3000);
}

// ============================================================
// CHAT WIDGET LIVE PREVIEW UPDATER
// Reads all input values and updates preview elements
// ============================================================
function cwPrev() {
    function g(name) {
        var el = document.querySelector('[name="' + name + '"]');
        return el ? el.value : '';
    }

    // Header
    var h = document.getElementById('cwPrevHeader');
    if (h) { var hBg = g('cw_header_bg'); if (hBg) h.style.background = hBg; }

    var iw = document.getElementById('cwPrevIconWrap');
    if (iw) { var ibg = g('cw_header_icon_bg'); if (ibg) iw.style.background = ibg; }

    var hi = document.getElementById('cwPrevHdrIcon');
    if (hi) { var ic = g('cw_header_icon'); if (ic) hi.className = 'bi ' + ic; }

    var ht = document.getElementById('cwPrevTitle');
    if (ht) ht.textContent = g('cw_header_title') || 'Support Chat';

    var hs = document.getElementById('cwPrevSubtitle');
    if (hs) hs.textContent = g('cw_header_subtitle') || '';

    // Body
    var bd = document.getElementById('cwPrevBody');
    if (bd) { var bbg = g('cw_body_bg'); if (bbg) bd.style.background = bbg; }

    var ub = document.getElementById('cwPrevUserBubble');
    if (ub) {
        if (g('cw_user_bubble_bg'))   ub.style.background = g('cw_user_bubble_bg');
        if (g('cw_user_bubble_text')) ub.style.color      = g('cw_user_bubble_text');
    }

    var ab = document.getElementById('cwPrevAdminBubble');
    if (ab) {
        if (g('cw_admin_bubble_bg'))   ab.style.background = g('cw_admin_bubble_bg');
        if (g('cw_admin_bubble_text')) ab.style.color      = g('cw_admin_bubble_text');
    }

    // Footer
    var ft = document.getElementById('cwPrevFooter');
    if (ft) { var fbg = g('cw_footer_bg'); if (fbg) ft.style.background = fbg; }

    var inp = document.getElementById('cwPrevInput');
    if (inp) { var ib = g('cw_input_border'); if (ib) inp.style.borderColor = ib; }

    var ph = document.getElementById('cwPrevPh');
    if (ph) ph.textContent = g('cw_input_placeholder') || 'Type your message...';

    var sb = document.getElementById('cwPrevSendBtn');
    if (sb) { var sbg = g('cw_send_btn_bg'); if (sbg) sb.style.background = sbg; }

    // Toggle button
    var tgl = document.getElementById('cwPrevToggle');
    if (tgl) {
        var tbg  = g('cw_toggle_bg');
        var tsz  = parseInt(g('cw_toggle_size')) || 58;
        var bw   = parseInt(g('cw_box_width'))   || 340;
        var br   = parseInt(g('cw_box_radius'))  || 20;
        if (tbg) tgl.style.background = tbg;
        tgl.style.width    = tsz + 'px';
        tgl.style.height   = tsz + 'px';
        tgl.style.fontSize = Math.round(tsz * 0.44) + 'px';
        var bx = document.getElementById('cwPrevBox');
        if (bx) {
            bx.style.maxWidth     = Math.min(bw, 300) + 'px';
            bx.style.borderRadius = br + 'px';
        }
    }

    var tgi = document.getElementById('cwPrevToggleIcon');
    if (tgi) { var tic = g('cw_toggle_icon'); if (tic) tgi.className = 'bi ' + tic; }
}
</script>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>

<?php if ($flashMsg): ?>
<script>
// Toast trigger — placed after all JS is defined, fires immediately
// URL is cleaned so browser refresh does NOT re-show the toast
cmShowToast(<?= json_encode($flashMsg) ?>, <?= json_encode($flashType) ?>);
if (window.history && window.history.replaceState) {
    history.replaceState(null, '', '/admin/content-management?tab=<?= $flashTab ?>');
}
</script>
<?php endif ?>