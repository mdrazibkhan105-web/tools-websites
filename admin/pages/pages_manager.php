<?php
$sess        = requireLogin();
$pageTitle   = 'Page Management';
$currentPath = 'pages';
$db          = getDB();

// ===== AUTO ADD TOOL_TYPE COLUMN IF NOT EXISTS =====
if ($db->query("SHOW COLUMNS FROM pages LIKE 'tool_type'")->num_rows == 0) {
    $db->query("ALTER TABLE pages ADD COLUMN tool_type VARCHAR(20) DEFAULT 'free' AFTER page_type");
}

// ===== POST HANDLER =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // ---- Save built-in page SEO ----
    if ($action === 'save_builtin_seo') {
        $pageKey  = $_POST['page_key'] ?? '';
        $allowed  = ['home','about','contact'];
        if (!in_array($pageKey, $allowed)) {
            header('Location: /admin/pages'); exit;
        }
        $metaTitle = trim($_POST['meta_title']       ?? '');
        $metaDesc  = trim($_POST['meta_description'] ?? '');
        $keyTitle  = $pageKey.'_meta_title';
        $keyDesc   = $pageKey.'_meta_description';
        $stmt = $db->prepare("INSERT INTO site_settings (setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)");
        $stmt->bind_param("ss",$keyTitle,$metaTitle); $stmt->execute();
        $stmt->bind_param("ss",$keyDesc,$metaDesc);   $stmt->execute();
        logActivity($sess['user_id'],'builtin_seo_updated',"SEO updated for: $pageKey");
        header('Location: /admin/pages?notify=seo_saved'); exit;
    }

    // ---- Save custom dynamic page ----
    if ($action === 'save_page') {
        $id        = (int)($_POST['id'] ?? 0);
        $title     = trim($_POST['title'] ?? '');
        $slug      = trim(preg_replace('/[^a-z0-9-]+/','-',strtolower($_POST['slug'] ?? '')),'-');
        $metaTitle = trim($_POST['meta_title']       ?? '');
        $metaDesc  = trim($_POST['meta_description'] ?? '');
        $html      = $_POST['content_html']          ?? '';
        $allowed   = ['page','tools'];
        $pageType  = in_array($_POST['page_type'] ?? '',$allowed) ? $_POST['page_type'] : 'page';
        
        // If Page Type is 'page', tool_type doesn't matter, but let's default to 'free'
        $toolType  = in_array($_POST['tool_type'] ?? '',['free','premium']) ? $_POST['tool_type'] : 'free';
        if ($pageType === 'page') { $toolType = 'free'; } 

        $inMenu    = isset($_POST['is_in_menu']) ? 1 : 0;
        $menuOrder = (int)($_POST['menu_order'] ?? 0);
        $active    = isset($_POST['is_active'])  ? 1 : 0;

        if (!$title || !$slug) {
            header('Location: /admin/pages'); exit;
        }
        if (true) {
            if ($id > 0) {
                $stmt = $db->prepare("UPDATE pages SET title=?,slug=?,meta_title=?,meta_description=?,content_html=?,page_type=?,tool_type=?,is_in_menu=?,menu_order=?,is_active=? WHERE id=?");
                $stmt->bind_param("sssssssiiii",$title,$slug,$metaTitle,$metaDesc,$html,$pageType,$toolType,$inMenu,$menuOrder,$active,$id);
            } else {
                $stmt = $db->prepare("INSERT INTO pages (title,slug,meta_title,meta_description,content_html,page_type,tool_type,is_in_menu,menu_order,is_active) VALUES(?,?,?,?,?,?,?,?,?,?)");
                $stmt->bind_param("sssssssiii",$title,$slug,$metaTitle,$metaDesc,$html,$pageType,$toolType,$inMenu,$menuOrder,$active);
            }
            if ($stmt->execute()) {
                logActivity($sess['user_id'],'page_saved',"Page: $slug");
                $url     = '/'.$slug;
                $safeUrl = $db->real_escape_string($url);
                if ($inMenu) {
                    $existing = $db->query("SELECT id FROM menu_items WHERE url='$safeUrl'")->fetch_assoc();
                    if (!$existing) {
                        $s2 = $db->prepare("INSERT INTO menu_items (title,url,parent_id,menu_order,is_active) VALUES(?,?,0,?,1)");
                        $s2->bind_param("ssi",$title,$url,$menuOrder); $s2->execute();
                    } else {
                        $mid = (int)$existing['id'];
                        $s2  = $db->prepare("UPDATE menu_items SET title=?,is_active=1 WHERE id=?");
                        $s2->bind_param("si",$title,$mid); $s2->execute();
                    }
                } else {
                    $db->query("UPDATE menu_items SET is_active=0 WHERE url='$safeUrl'");
                }
                $notifyType = ($id > 0) ? 'page_updated' : 'page_created';
                header('Location: /admin/pages?notify='.$notifyType.'&page_title='.urlencode($title)); exit;
            } else {
                header('Location: /admin/pages'); exit;
            }
        }
    }

    // ---- Toggle active/inactive ----
    if ($action === 'toggle_page') {
        $id  = (int)($_POST['id'] ?? 0);
        $val = (int)($_POST['is_active'] ?? 0);
        $db->query("UPDATE pages SET is_active=$val WHERE id=$id");
        logActivity($sess['user_id'],'page_toggled',"Page ID: $id, active: $val");
        $statusLabel = $val ? 'activated' : 'deactivated';
        header('Location: /admin/pages?notify=page_toggled&status='.$statusLabel); exit;
    }

    // ---- Delete custom page ----
    if ($action === 'delete_page') {
        $id   = (int)$_POST['id'];
        $page = $db->query("SELECT slug,title FROM pages WHERE id=$id")->fetch_assoc();
        $deletedTitle = '';
        if ($page) {
            $safeUrl = $db->real_escape_string('/'.$page['slug']);
            $deletedTitle = urlencode($page['title']);
            $db->query("DELETE FROM menu_items WHERE url='$safeUrl'");
        }
        $db->query("DELETE FROM pages WHERE id=$id");
        logActivity($sess['user_id'],'page_deleted',"Page ID: $id");
        header('Location: /admin/pages?notify=page_deleted&page_title='.$deletedTitle); exit;
    }
}

// ===== LOAD EDIT PAGE =====
$editPage = null;
if (isset($_GET['edit'])) {
    $eid  = (int)$_GET['edit'];
    $stmt = $db->prepare("SELECT * FROM pages WHERE id=?");
    $stmt->bind_param("i",$eid); $stmt->execute();
    $editPage = $stmt->get_result()->fetch_assoc();
}

// ===== NOTIFICATION FROM REDIRECT =====
$notifyMessage = '';
$notifyType    = '';
if (isset($_GET['notify'])) {
    $n = $_GET['notify'];
    $pt = htmlspecialchars(urldecode($_GET['page_title'] ?? ''));
    $st = htmlspecialchars($_GET['status'] ?? '');
    if ($n === 'page_created')  { $notifyType = 'success'; $notifyMessage = 'Page <strong>"'.$pt.'"</strong> has been created successfully.'; }
    if ($n === 'page_updated')  { $notifyType = 'success'; $notifyMessage = 'Page <strong>"'.$pt.'"</strong> has been updated successfully.'; }
    if ($n === 'page_deleted')  { $notifyType = 'danger';  $notifyMessage = 'Page <strong>"'.$pt.'"</strong> has been deleted.'; }
    if ($n === 'seo_saved')     { $notifyType = 'info'; $notifyMessage = 'SEO settings have been saved successfully.'; }
    if ($n === 'page_toggled')  { $notifyType = 'info';    $notifyMessage = 'Page status has been <strong>'.$st.'</strong>.'; }
}

// ===== LOAD BUILT-IN SEO SETTINGS =====
$builtinSeo = [];
$rows = $db->query("SELECT setting_key,setting_value FROM site_settings")->fetch_all(MYSQLI_ASSOC);
foreach ($rows as $r) { $builtinSeo[$r['setting_key']] = $r['setting_value']; }

// ===== LOAD DYNAMIC PAGES =====
$dynPages = $db->query("SELECT * FROM pages ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

// ===== STATIC / BUILT-IN PAGES =====
$staticPages = [
    ['key'=>'home',    'title'=>'Home',    'url'=>'/',        'icon'=>'bi-house-fill'],
    ['key'=>'about',   'title'=>'About',   'url'=>'/about',   'icon'=>'bi-info-circle-fill'],
    ['key'=>'contact', 'title'=>'Contact', 'url'=>'/contact', 'icon'=>'bi-envelope-fill'],
];
$builtinCount = count($staticPages);

// ===== STATS =====
$totalAll      = $builtinCount + count($dynPages);
$countPage     = count(array_filter($dynPages, fn($p) => $p['page_type'] === 'page'));
$countTools    = count(array_filter($dynPages, fn($p) => $p['page_type'] === 'tools'));
$countActiveDyn   = count(array_filter($dynPages, fn($p) => $p['is_active'] == 1));
$countActive      = $builtinCount + $countActiveDyn;
$countInactive    = count(array_filter($dynPages, fn($p) => $p['is_active'] == 0));

include __DIR__.'/../includes/admin_header.php';
?>

<!-- ======================================================
     STYLES
====================================================== -->
<style>
:root {
    --pm-brand:  #25ABE1;
    --pm-navy:   #0e4f72;
    --pm-yellow: #FBA504;
    --pm-yellow2:#e8940a;
    --pm-green:  #22c55e;
    --pm-red:    #ef4444;
    --pm-purple: #8b5cf6;
    --pm-border: #e4eaf2;
    --pm-bg:     #f4f7fb;
    --pm-white:  #ffffff;
    --pm-text:   #0d1b2a;
    --pm-sub:    #5a6a80;
}

.pm-stats { display: grid; grid-template-columns: repeat(6, 1fr); gap: 12px; margin-bottom: 26px; }
.pm-stat-card { background: var(--pm-white); border: 1.5px solid var(--pm-border); border-radius: 14px; padding: 14px 14px 12px; cursor: pointer; transition: all .22s; position: relative; overflow: hidden; box-shadow: 0 1px 6px rgba(0,0,0,.04); display: flex; align-items: center; gap: 12px; }
.pm-stat-card::after { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: var(--pm-accent, var(--pm-brand)); border-radius: 14px 14px 0 0; opacity: 0; transition: opacity .22s; }
.pm-stat-card:hover, .pm-stat-card.active { border-color: var(--pm-accent, var(--pm-brand)); box-shadow: 0 6px 22px rgba(0,0,0,.09); transform: translateY(-2px); }
.pm-stat-card:hover::after, .pm-stat-card.active::after { opacity: 1; }
.pm-stat-card.active { background: #f8fcff; }
.pm-stat-icon { width: 40px; height: 40px; flex-shrink: 0; border-radius: 11px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
.pm-stat-val { font-size: 24px; font-weight: 900; line-height: 1; margin-bottom: 2px; }
.pm-stat-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: var(--pm-sub); line-height: 1.2; }

.pm-header { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 22px; }
.pm-header-left { display: flex; align-items: center; gap: 14px; }
.pm-header h1 { font-size: 22px; font-weight: 900; color: var(--pm-text); margin: 0 0 4px; display: flex; align-items: center; gap: 9px; }
.pm-header h1 i { color: var(--pm-yellow); font-size: 22px; }
.pm-breadcrumb { font-size: 12px; color: var(--pm-sub); display: flex; align-items: center; gap: 6px; }
.pm-breadcrumb a { color: var(--pm-brand); text-decoration: none; font-weight: 600; }
.pm-breadcrumb a:hover { text-decoration: underline; }

.pm-btn-add { display: inline-flex; align-items: center; gap: 8px; padding: 11px 22px; background: linear-gradient(135deg, var(--pm-yellow), var(--pm-yellow2)); color: #fff; border: none; border-radius: 12px; font-size: 14px; font-weight: 700; cursor: pointer; transition: all .22s; box-shadow: 0 6px 18px rgba(251,165,4,.35); white-space: nowrap; }
.pm-btn-add:hover { transform: translateY(-2px); box-shadow: 0 10px 26px rgba(251,165,4,.45); color: #fff; }
.pm-btn-add-mobile { display: none; align-items: center; justify-content: center; gap: 5px; padding: 7px 13px; background: linear-gradient(135deg, var(--pm-yellow), var(--pm-yellow2)); color: #fff; border: none; border-radius: 10px; font-size: 12px; font-weight: 700; cursor: pointer; transition: all .22s; box-shadow: 0 4px 14px rgba(251,165,4,.38); white-space: nowrap; flex-shrink: 0; }
.pm-btn-add-mobile:hover { transform: translateY(-1px); box-shadow: 0 7px 18px rgba(251,165,4,.45); }

.pm-card { background: var(--pm-white); border: 1.5px solid var(--pm-border); border-radius: 18px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,.05); margin-bottom: 24px; }
.pm-card-header { padding: 16px 22px; border-bottom: 1.5px solid var(--pm-border); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; background: linear-gradient(135deg,#f8fafc,var(--pm-white)); }
.pm-card-header h3 { font-size: 15px; font-weight: 800; color: var(--pm-text); margin: 0; display: flex; align-items: center; gap: 8px; }
.pm-card-header h3 i { color: var(--pm-brand); }
.pm-badge-count { background: #e8f6fd; color: var(--pm-brand); font-size: 11px; font-weight: 700; padding: 2px 10px; border-radius: 50px; }

.pm-filter-bar { padding: 9px 22px; background: #f0f7ff; border-bottom: 1.5px solid var(--pm-border); display: none; align-items: center; gap: 10px; font-size: 13px; font-weight: 600; color: var(--pm-navy); }
.pm-filter-bar.show { display: flex; }
.pm-clear-filter { margin-left: auto; background: none; border: 1.5px solid var(--pm-border); color: var(--pm-sub); cursor: pointer; border-radius: 8px; padding: 4px 12px; font-size: 12px; font-weight: 600; transition: all .2s; }
.pm-clear-filter:hover { background: var(--pm-red); color: #fff; border-color: var(--pm-red); }

.pm-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
.pm-table { width: 100%; border-collapse: collapse; min-width: 700px; }
.pm-table thead th { padding: 11px 15px; background: #f8fafc; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .6px; color: var(--pm-sub); border-bottom: 1.5px solid var(--pm-border); white-space: nowrap; }
.pm-table tbody tr { border-bottom: 1px solid #f0f4f8; transition: background .15s; }
.pm-table tbody tr:hover { background: #f8fcff; }
.pm-table td { padding: 13px 15px; vertical-align: middle; font-size: 13px; color: var(--pm-text); }

.pm-title-cell { display: flex; align-items: center; gap: 9px; }
.pm-status-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.pm-title-main { font-size: 14px; font-weight: 700; color: var(--pm-text); }
.pm-title-meta { font-size: 11px; color: var(--pm-sub); margin-top: 2px; max-width: 190px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.pm-builtin-badge { display: inline-block; background: #e8f5e9; color: #16a34a; font-size: 9px; font-weight: 800; text-transform: uppercase; letter-spacing: .5px; padding: 2px 7px; border-radius: 50px; }
.pm-url-code { background: #f0f4f8; color: var(--pm-navy); padding: 3px 10px; border-radius: 6px; font-size: 12px; font-family: 'Courier New', monospace; font-weight: 700; }
.pm-type-badge { font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 50px; white-space: nowrap; display: inline-flex; align-items: center; gap: 5px; }

.pm-seo-cell { display: flex; flex-direction: column; gap: 2px; }
.pm-seo-ok   { color: #16a34a; font-size: 12px; font-weight: 600; }
.pm-seo-warn { color: var(--pm-yellow); font-size: 11px; font-weight: 600; }
.pm-seo-miss { color: var(--pm-red); font-size: 12px; }
.pm-seo-title-text { font-size: 11px; color: var(--pm-sub); max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

.pm-toggle-wrap { display: flex; align-items: center; gap: 8px; }
.pm-toggle { position: relative; width: 44px; height: 24px; flex-shrink: 0; }
.pm-toggle input { opacity: 0; width: 0; height: 0; }
.pm-toggle-slider { position: absolute; inset: 0; background: var(--pm-red); border-radius: 24px; cursor: pointer; transition: background .25s; }
.pm-toggle-slider::before { content: ''; position: absolute; width: 18px; height: 18px; border-radius: 50%; background: #fff; top: 3px; left: 3px; transition: transform .25s; box-shadow: 0 1px 4px rgba(0,0,0,.2); }
.pm-toggle input:checked + .pm-toggle-slider { background: var(--pm-green); }
.pm-toggle input:checked + .pm-toggle-slider::before { transform: translateX(20px); }
.pm-toggle-label { font-size: 12px; font-weight: 700; }
.pm-toggle-label.is-active   { color: var(--pm-green); }
.pm-toggle-label.is-inactive { color: var(--pm-red); }

.pm-actions { display: flex; gap: 5px; justify-content: center; flex-wrap: wrap; }
.pm-btn { display: inline-flex; align-items: center; gap: 5px; padding: 7px 11px; border-radius: 9px; font-size: 12px; font-weight: 700; cursor: pointer; border: none; text-decoration: none; transition: all .2s; }
.pm-btn-edit  { background: #fff4e0; color: #b45309; }
.pm-btn-edit:hover  { background: var(--pm-yellow); color: #fff; }
.pm-btn-view  { background: #e8f6fd; color: var(--pm-navy); }
.pm-btn-view:hover  { background: var(--pm-brand); color: #fff; }
.pm-btn-del   { background: #fef2f2; color: var(--pm-red); }
.pm-btn-del:hover   { background: var(--pm-red); color: #fff; }

.pm-modal-overlay { display: none; position: fixed; top: 0; right: 0; bottom: 0; left: 260px; z-index: 99990; background: rgba(14,79,114,.38); backdrop-filter: blur(4px); overflow-y: auto; }
.pm-modal-overlay.open { display: block; }
.pm-modal { background: var(--pm-white); width: 100%; min-height: 100%; box-shadow: -4px 0 30px rgba(0,0,0,.12); animation: modalIn .28s ease both; display: flex; flex-direction: column; }
@keyframes modalIn { from{opacity:0;transform:translateX(20px);}to{opacity:1;transform:translateX(0);} }
.pm-modal-header { padding: 20px 32px; background: linear-gradient(135deg, var(--pm-navy), var(--pm-brand)); display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 2; flex-shrink: 0; }
.pm-modal-header h3 { color: #fff; font-size: 18px; font-weight: 800; margin: 0; display: flex; align-items: center; gap: 10px; }
.pm-modal-header p { color: rgba(255,255,255,.75); font-size: 12px; margin: 4px 0 0; }
.pm-modal-close { width: 38px; height: 38px; border-radius: 50%; background: rgba(255,255,255,.15); border: none; color: #fff; cursor: pointer; font-size: 18px; display: flex; align-items: center; justify-content: center; transition: background .2s; flex-shrink: 0; }
.pm-modal-close:hover { background: rgba(255,255,255,.28); }
.pm-modal-body { padding: 32px; flex: 1; }
.pm-modal-footer { padding: 16px 32px; border-top: 1.5px solid var(--pm-border); display: flex; justify-content: flex-end; gap: 12px; background: #fafbfc; position: sticky; bottom: 0; z-index: 2; flex-shrink: 0; }
@media (max-width: 768px) { .pm-modal-overlay { left: 0; } }

.pm-form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
/* New 4 Column Grid for Desktop Row 2 requirements */
.pm-form-grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 20px; align-items: start; }
.pm-form-group  { display: flex; flex-direction: column; gap: 6px; }
.pm-form-label  { font-size: 12px; font-weight: 700; color: var(--pm-text); text-transform: uppercase; letter-spacing: .5px; }
.pm-form-label span { font-weight: 400; text-transform: none; color: var(--pm-sub); }
.pm-form-control { width: 100%; padding: 10px 14px; border: 1.5px solid var(--pm-border); border-radius: 10px; font-size: 14px; color: var(--pm-text); background: #fff; transition: border-color .2s, box-shadow .2s; outline: none; font-family: inherit; }
.pm-form-control:focus { border-color: var(--pm-brand); box-shadow: 0 0 0 3px rgba(37,171,225,.12); }
.pm-form-text { font-size: 11px; color: var(--pm-sub); }
.pm-slug-wrap { position: relative; }
.pm-slug-prefix { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--pm-sub); font-weight: 700; font-size: 14px; }
.pm-slug-input { padding-left: 22px !important; }
.pm-seo-box { background: #f8fafc; border: 1.5px solid var(--pm-border); border-radius: 14px; padding: 18px; margin-bottom: 20px; }
.pm-seo-box-title { font-size: 11px; font-weight: 800; color: var(--pm-navy); text-transform: uppercase; letter-spacing: .6px; margin-bottom: 14px; display: flex; align-items: center; gap: 7px; }
.pm-seo-box-title i { color: var(--pm-brand); }
.pm-options-row { display: flex; gap: 15px; flex-wrap: wrap; margin-top: 4px; }
.pm-check-label { display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 13px; font-weight: 600; color: var(--pm-text); }
.pm-check-label input[type=checkbox] { width: 16px; height: 16px; cursor: pointer; accent-color: var(--pm-brand); }
.pm-char-bar-wrap { height: 4px; background: #f0f4f8; border-radius: 2px; margin-top: 4px; }
.pm-char-bar { height: 100%; border-radius: 2px; transition: width .3s; }

/* Custom Dropdown Shared Styles */
.pm-type-select-wrap { position: relative; }
.pm-custom-select { position: relative; cursor: pointer; border: 1.5px solid var(--pm-border); border-radius: 10px; background: #fff; font-family: inherit; transition: border-color .2s, box-shadow .2s, opacity .2s; user-select: none; }
.pm-custom-select:focus-within, .pm-custom-select.open { border-color: var(--pm-brand); box-shadow: 0 0 0 3px rgba(37,171,225,.12); }
/* Disabled State for Tool Type */
.pm-custom-select.disabled { opacity: 0.5; pointer-events: none; background: #f8fafc; cursor: not-allowed; }
.pm-custom-select-trigger { display: flex; align-items: center; gap: 10px; padding: 10px 14px; min-height: 44px; }
.pm-custom-select-trigger .cs-icon-wrap { width: 30px; height: 30px; border-radius: 8px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-size: 16px; }
.pm-custom-select-trigger .cs-label { font-size: 13px; font-weight: 600; color: var(--pm-text); flex: 1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.pm-custom-select-trigger .cs-arrow { color: var(--pm-sub); font-size: 12px; transition: transform .2s; }
.pm-custom-select.open .cs-arrow { transform: rotate(180deg); }
.pm-custom-dropdown { display: none; position: absolute; top: calc(100% + 6px); left: 0; right: 0; background: #fff; border: 1.5px solid var(--pm-border); border-radius: 14px; overflow: hidden; box-shadow: 0 12px 40px rgba(0,0,0,.14); z-index: 9999; animation: dropIn .18s ease both; }
@keyframes dropIn { from{opacity:0;transform:translateY(-6px);}to{opacity:1;transform:translateY(0);} }
.pm-custom-select.open .pm-custom-dropdown { display: block; }
.pm-custom-option { display: flex; align-items: center; gap: 12px; padding: 13px 16px; cursor: pointer; transition: background .15s; border-bottom: 1px solid #f0f4f8; }
.pm-custom-option:last-child { border-bottom: none; }
.pm-custom-option:hover { background: #f8fafc; }
.pm-custom-option.selected { background: #f0f9ff; }
.pm-custom-option .co-icon-wrap { width: 40px; height: 40px; border-radius: 11px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-size: 18px; }
.pm-custom-option .co-text { flex: 1; }
.pm-custom-option .co-title { font-size: 14px; font-weight: 700; color: var(--pm-text); line-height: 1.2; }
.pm-custom-option .co-desc  { font-size: 11px; color: var(--pm-sub); margin-top: 2px; }
.pm-custom-option .co-check { color: var(--pm-brand); font-size: 14px; display: none; }
.pm-custom-option.selected .co-check { display: block; }

.pm-code-editor-wrap { border: 2px solid #2d2d44; border-radius: 14px; overflow: hidden; box-shadow: 0 6px 28px rgba(0,0,0,.3); }
.pm-code-topbar { background: #1a1a2e; padding: 10px 16px; display: flex; align-items: center; justify-content: space-between; }
.pm-code-dots { display: flex; gap: 7px; }
.pm-code-dots span { width: 12px; height: 12px; border-radius: 50%; display: inline-block; }
.pm-code-body { display: flex; background: #1e1e2e; }
.pm-code-linenums { background: #16161e; color: #4a4a6a; padding: 14px 10px 14px 14px; font-family: 'Courier New', monospace; font-size: 13px; line-height: 22px; text-align: right; min-width: 46px; user-select: none; overflow: hidden; border-right: 1px solid #2d2d44; flex-shrink: 0; white-space: pre; }
.pm-code-textarea { flex: 1; background: #1e1e2e; color: #a9b1d6; border: none; outline: none; resize: none; padding: 14px 16px; font-family: 'Courier New', monospace; font-size: 13px; line-height: 22px; tab-size: 2; caret-color: #c0caf5; white-space: pre; overflow-x: auto; overflow-y: auto; min-height: 300px; display: block; width: 100%; }
.pm-code-statusbar { background: #16161e; padding: 5px 16px; display: flex; align-items: center; justify-content: space-between; border-top: 1px solid #2d2d44; }
.pm-code-status-text { color: #565f89; font-size: 11px; font-family: monospace; }

.pm-btn-yellow { display: inline-flex; align-items: center; gap: 7px; padding: 10px 22px; background: linear-gradient(135deg, var(--pm-yellow), var(--pm-yellow2)); color: #fff; border: none; border-radius: 12px; font-size: 14px; font-weight: 700; cursor: pointer; transition: all .22s; box-shadow: 0 5px 16px rgba(251,165,4,.32); }
.pm-btn-yellow:hover { transform: translateY(-2px); box-shadow: 0 9px 24px rgba(251,165,4,.42); }
.pm-btn-yellow-sm { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; background: linear-gradient(135deg, var(--pm-yellow), var(--pm-yellow2)); color: #fff; border: none; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer; transition: all .2s; }
.pm-btn-yellow-sm:hover { transform: translateY(-1px); }
.pm-btn-light { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background: #f4f7fb; color: var(--pm-text); border: 1.5px solid var(--pm-border); border-radius: 12px; font-size: 14px; font-weight: 700; cursor: pointer; transition: all .2s; }
.pm-btn-light:hover { background: #e8edf2; }
.pm-btn-primary { display: inline-flex; align-items: center; gap: 8px; padding: 10px 22px; background: linear-gradient(135deg, var(--pm-brand), var(--pm-navy)); color: #fff; border: none; border-radius: 12px; font-size: 14px; font-weight: 700; cursor: pointer; box-shadow: 0 5px 16px rgba(37,171,225,.30); transition: all .22s; }
.pm-btn-primary:hover { transform: translateY(-2px); }

#pmFullEditorOverlay { display: none; position: fixed; inset: 0; z-index: 999999; background: #0d0d1a; flex-direction: column; }
#pmFullEditorOverlay.open { display: flex; }
.pm-fs-topbar { background: #16161e; padding: 10px 20px; display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid #2d2d44; flex-shrink: 0; }
.pm-fs-body { display: flex; flex: 1; overflow: hidden; min-height: 0; }
.pm-fs-linenums { background: #16161e; color: #4a4a6a; padding: 14px 12px 14px 16px; font-family: 'Courier New', monospace; font-size: 14px; line-height: 24px; text-align: right; min-width: 56px; user-select: none; overflow: hidden; border-right: 1px solid #2d2d44; flex-shrink: 0; white-space: pre; }
#pmFsEditor { flex: 1; background: #1e1e2e; color: #a9b1d6; border: none; outline: none; resize: none; padding: 14px 20px; font-family: 'Courier New', monospace; font-size: 14px; line-height: 24px; tab-size: 2; caret-color: #c0caf5; white-space: pre; overflow: auto; }
.pm-fs-statusbar { background: #16161e; padding: 6px 20px; display: flex; align-items: center; justify-content: space-between; border-top: 1px solid #2d2d44; flex-shrink: 0; }

#pmBuiltinModal { display: none; position: fixed; inset: 0; z-index: 99990; background: rgba(0,0,0,.48); backdrop-filter: blur(5px); align-items: center; justify-content: center; padding: 16px; }
#pmBuiltinModal.open { display: flex; }
.pm-builtin-inner { background: var(--pm-white); border-radius: 20px; width: 100%; max-width: 600px; box-shadow: 0 30px 80px rgba(0,0,0,.26); overflow: hidden; }

#pmToastContainer { position: fixed; bottom: 28px; right: 28px; left: auto; transform: none; z-index: 9999999; pointer-events: none; display: flex; flex-direction: column; gap: 10px; align-items: flex-end; max-width: 380px; width: calc(100vw - 56px); }
.pm-toast { display: flex; align-items: center; gap: 12px; padding: 14px 16px 14px 0; border-radius: 12px; font-size: 14px; font-weight: 600; color: #1a2533; background: #ffffff; box-shadow: 0 4px 24px rgba(0,0,0,.13), 0 1px 6px rgba(0,0,0,.07); pointer-events: auto; animation: pmToastSlideIn .38s cubic-bezier(.34,1.56,.64,1) both; white-space: nowrap; min-width: 260px; max-width: 380px; width: 100%; position: relative; border: 1.5px solid #e4eaf2; overflow: hidden; }
.pm-toast::before { content: ''; display: block; width: 5px; min-height: 100%; align-self: stretch; border-radius: 12px 0 0 12px; flex-shrink: 0; position: absolute; left: 0; top: 0; bottom: 0; }
.pm-toast-inner { display: flex; align-items: center; gap: 11px; flex: 1; padding-left: 17px; }
.pm-toast-icon-wrap { width: 34px; height: 34px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
.pm-toast-text { flex: 1; font-size: 13.5px; font-weight: 600; color: #1a2533; line-height: 1.45; white-space: normal; word-break: break-word; }
.pm-toast-close { background: none; border: none; cursor: pointer; color: #a0aec0; font-size: 16px; padding: 4px 8px 4px 4px; line-height: 1; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border-radius: 6px; transition: color .18s, background .18s; }
.pm-toast-close:hover { color: #5a6a80; background: #f0f4f8; }

.pm-toast.pm-toast-success::before { background: #22c55e; }
.pm-toast.pm-toast-success .pm-toast-icon-wrap { background: #dcfce7; color: #16a34a; }
.pm-toast.pm-toast-danger::before  { background: #ef4444; }
.pm-toast.pm-toast-danger .pm-toast-icon-wrap  { background: #fef2f2; color: #ef4444; }
.pm-toast.pm-toast-info::before    { background: #25ABE1; }
.pm-toast.pm-toast-info .pm-toast-icon-wrap    { background: #e8f6fd; color: #0e4f72; }
.pm-toast.pm-toast-warning::before { background: #FBA504; }
.pm-toast.pm-toast-warning .pm-toast-icon-wrap { background: #fff4e0; color: #b45309; }
.pm-toast.pm-toast-hide { animation: pmToastSlideOut .3s ease both; }

@media (max-width: 900px) {
    #pmToastContainer { right: 16px; bottom: 20px; max-width: 320px; width: calc(100vw - 32px); }
    .pm-toast { min-width: 0; max-width: 320px; font-size: 13px; }
    .pm-form-grid-4 { grid-template-columns: repeat(2, 1fr); } /* Tablets get 2 cols */
}
@media (max-width: 480px) {
    #pmToastContainer { right: 10px; left: 10px; bottom: 14px; max-width: 100%; width: auto; align-items: stretch; }
    .pm-toast { min-width: 0; max-width: 100%; font-size: 13px; border-radius: 10px; padding: 12px 12px 12px 0; }
    .pm-toast-icon-wrap { width: 30px; height: 30px; font-size: 14px; }
    .pm-toast-text { font-size: 13px; }
    .pm-form-grid-4 { grid-template-columns: 1fr; } /* Mobile gets 1 col */
}

@media (max-width: 1200px) { .pm-stats { grid-template-columns: repeat(3,1fr); } }
@media (max-width: 900px) { .pm-stats { grid-template-columns: repeat(3,1fr); } }
@media (max-width: 768px) {
    .pm-header { flex-wrap: nowrap; align-items: center; gap: 8px; }
    .pm-header-left { flex: 1; min-width: 0; }
    .pm-header h1 { font-size: 17px; }
    .pm-header h1 i { font-size: 18px; }
    .pm-btn-add { display: none; }
    .pm-btn-add-mobile { display: inline-flex; }
    .pm-stats { grid-template-columns: repeat(2,1fr); gap: 8px; }
    .pm-form-grid-2 { grid-template-columns: 1fr; }
    .pm-modal-body { padding: 16px; }
    .pm-modal-header { padding: 14px 16px; }
    .pm-modal-footer { padding: 12px 16px; gap: 8px; }
    .pm-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    .pm-table { min-width: 620px; }
    .pm-table td, .pm-table thead th { padding: 10px 10px; font-size: 12px; }
    .pm-title-main { font-size: 13px; }
    .pm-title-meta { max-width: 130px; }
    .pm-seo-title-text { max-width: 100px; }
    .pm-table tbody tr { display: table-row !important; }
    .pm-table td { white-space: nowrap; }
    .pm-actions { flex-wrap: nowrap; gap: 4px; }
    .pm-btn { padding: 6px 8px; font-size: 11px; }
    .pm-btn span { display: none; }
    .pm-breadcrumb { font-size: 11px; }
    .pm-card-header { padding: 12px 14px; gap: 8px; }
    .pm-card-header h3 { font-size: 13px; }
    #pmTableSearch { width: 150px; font-size: 12px; }
}
@media (max-width: 480px) {
    .pm-stats { grid-template-columns: 1fr 1fr; gap: 8px; }
    .pm-stat-card { padding: 10px 10px 9px; gap: 8px; }
    .pm-stat-icon { width: 34px; height: 34px; font-size: 15px; border-radius: 9px; }
    .pm-stat-val { font-size: 20px; }
    .pm-stat-label { font-size: 9px; }
    .pm-header h1 { font-size: 15px; }
    .pm-header h1 i { font-size: 16px; }
    .pm-table { min-width: 560px; }
    .pm-table td, .pm-table thead th { padding: 8px 8px; font-size: 11px; }
}
</style>

<!-- FULLSCREEN EDITOR -->
<div id="pmFullEditorOverlay">
    <div class="pm-fs-topbar">
        <div style="display:flex;align-items:center;gap:14px;">
            <div class="pm-code-dots"><span style="background:#ff5f57;"></span><span style="background:#febc2e;"></span><span style="background:#28c840;"></span></div>
            <span style="color:#7c7c9c;font-size:12px;font-family:monospace;"><i class="bi bi-code-slash" style="color:#25ABE1;margin-right:6px;"></i>HTML + CSS + JavaScript — Fullscreen Editor</span>
        </div>
        <div style="display:flex;gap:10px;align-items:center;">
            <span id="pmFsCharCount" style="color:#565f89;font-size:11px;font-family:monospace;">0 chars</span>
            <button onclick="pmApplyFullEditor()" class="pm-btn-yellow-sm"><i class="bi bi-check-circle-fill"></i> Apply &amp; Close</button>
            <button onclick="pmCloseFullEditor()" style="background:#dc3545;border:none;color:#fff;cursor:pointer;padding:8px 14px;border-radius:8px;font-size:13px;font-weight:700;"><i class="bi bi-x-lg"></i></button>
        </div>
    </div>
    <div class="pm-fs-body"><div id="pmFsLineNums" class="pm-fs-linenums">1</div><textarea id="pmFsEditor" spellcheck="false"></textarea></div>
    <div class="pm-fs-statusbar">
        <span id="pmFsCursorPos" class="pm-code-status-text">Ln 1, Col 1</span>
        <span class="pm-code-status-text"><i class="bi bi-shield-check" style="color:#28c840;"></i> CSS Scoped + JS IIFE</span>
    </div>
</div>

<!-- BUILT-IN SEO MODAL -->
<div id="pmBuiltinModal">
    <div class="pm-builtin-inner">
        <div style="background:linear-gradient(135deg,#0e4f72,#25ABE1);padding:20px 24px;display:flex;align-items:center;justify-content:space-between;">
            <div>
                <h3 id="pmBuiltinModalTitle" style="color:#fff;font-size:16px;font-weight:800;margin:0;"><i class="bi bi-search" style="margin-right:8px;"></i> Edit SEO</h3>
                <p style="color:rgba(255,255,255,.75);font-size:12px;margin:4px 0 0;">Changes apply instantly to browser tab &amp; Google search results</p>
            </div>
            <button onclick="pmCloseBuiltinModal()" class="pm-modal-close">×</button>
        </div>
        <form method="POST" id="pmBuiltinSeoForm">
            <input type="hidden" name="action" value="save_builtin_seo">
            <input type="hidden" name="page_key" id="pmBuiltinPageKey" value="">
            <div style="padding:24px;">
                <div style="background:#f8f9fa;border:1px solid #e9ecef;border-radius:12px;padding:16px;margin-bottom:20px;">
                    <div style="font-size:11px;font-weight:700;color:#6c757d;text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;"><i class="bi bi-google" style="color:#4285f4;"></i> Google Search Preview</div>
                    <div id="pmPreviewTitle" style="font-size:18px;color:#1a0dab;font-weight:400;line-height:1.3;">Your Meta Title Here</div>
                    <div style="font-size:13px;color:#006621;margin:2px 0;">yourdomain.com/page</div>
                    <div id="pmPreviewDesc" style="font-size:13px;color:#545454;line-height:1.5;">Your meta description will appear here...</div>
                </div>
                <div style="margin-bottom:18px;">
                    <label class="pm-form-label" style="display:block;margin-bottom:6px;">Meta Title <span>— browser tab &amp; Google</span></label>
                    <input type="text" name="meta_title" id="pmBuiltinMetaTitle" maxlength="70" class="pm-form-control" placeholder="e.g. Home | Your Brand" oninput="pmUpdateBuiltinPreview()">
                    <div style="display:flex;justify-content:space-between;margin-top:5px;font-size:12px;color:#6c757d;"><span>Recommended: 50–60 characters</span><span id="pmTitleCharCount" style="font-weight:600;">0 / 60</span></div>
                    <div class="pm-char-bar-wrap"><div id="pmTitleCharBar" class="pm-char-bar" style="background:#22c55e;width:0%;"></div></div>
                </div>
                <div style="margin-bottom:20px;">
                    <label class="pm-form-label" style="display:block;margin-bottom:6px;">Meta Description <span>— Google snippet</span></label>
                    <textarea name="meta_description" id="pmBuiltinMetaDesc" maxlength="160" rows="3" class="pm-form-control" placeholder="e.g. We provide the best AI tools..." oninput="pmUpdateBuiltinPreview()" style="resize:none;"></textarea>
                    <div style="display:flex;justify-content:space-between;margin-top:5px;font-size:12px;color:#6c757d;"><span>Recommended: 120–160 characters</span><span id="pmDescCharCount" style="font-weight:600;">0 / 160</span></div>
                    <div class="pm-char-bar-wrap"><div id="pmDescCharBar" class="pm-char-bar" style="background:#25ABE1;width:0%;"></div></div>
                </div>
                <div style="background:#e8f6fd;border-radius:10px;padding:12px 16px;font-size:12px;color:#0e4f72;line-height:1.8;">
                    <strong><i class="bi bi-lightbulb-fill" style="color:#FBA504;"></i> SEO Tips:</strong><br>✅ Include your main keyword in Meta Title<br>✅ Meta Description should be unique for each page<br>✅ Google shows ~60 chars for title, ~160 for description
                </div>
            </div>
            <div style="padding:16px 24px;border-top:1px solid #f0f4f8;display:flex;justify-content:flex-end;gap:10px;background:#fafbfc;">
                <button type="button" onclick="pmCloseBuiltinModal()" class="pm-btn-light"><i class="bi bi-x-circle"></i> Cancel</button>
                <button type="submit" class="pm-btn-yellow"><i class="bi bi-save-fill"></i> Save SEO Settings</button>
            </div>
        </form>
    </div>
</div>

<!-- ======================================================
     ADD / EDIT PAGE MODAL
====================================================== -->
<div id="pmPageModal" class="pm-modal-overlay">
    <div class="pm-modal">
        <div class="pm-modal-header">
            <div>
                <h3><i class="bi bi-file-earmark-plus"></i> <span id="pmModalHeadText">Add New Page</span></h3>
                <p>Fill in the details to create or update a page</p>
            </div>
            <button onclick="pmClosePageModal()" class="pm-modal-close"><i class="bi bi-x-lg"></i></button>
        </div>
        <form method="POST" id="pmPageForm">
            <div class="pm-modal-body">
                <input type="hidden" name="action"       value="save_page">
                <input type="hidden" name="id"           id="pmPageId" value="0">
                <input type="hidden" name="content_html" id="pmContentHtmlFinal" value="">
                
                <!-- Hidden Real Selects Synced by UI -->
                <input type="hidden" name="page_type"    id="pmFPageTypeHidden" value="page">
                <input type="hidden" name="tool_type"    id="pmFToolTypeHidden" value="free">

                <!-- Title + Slug -->
                <div class="pm-form-grid-2">
                    <div class="pm-form-group">
                        <label class="pm-form-label">Page Title <span style="color:var(--pm-red)">*</span></label>
                        <input type="text" name="title" id="pmFPageTitle" class="pm-form-control" required placeholder="e.g. Image Converter">
                    </div>
                    <div class="pm-form-group">
                        <label class="pm-form-label">URL Slug <span style="color:var(--pm-red)">*</span></label>
                        <div class="pm-slug-wrap">
                            <span class="pm-slug-prefix">/</span>
                            <input type="text" name="slug" id="pmFPageSlug" class="pm-form-control pm-slug-input" required placeholder="image-converter">
                        </div>
                        <div class="pm-form-text">Preview: <strong id="pmSlugPreview">/your-slug</strong></div>
                    </div>
                </div>

                <!-- SEO -->
                <div class="pm-seo-box">
                    <div class="pm-seo-box-title"><i class="bi bi-search"></i> SEO Meta Tags</div>
                    <div class="pm-form-grid-2" style="margin-bottom:0;">
                        <div class="pm-form-group">
                            <label class="pm-form-label">Meta Title <span>— browser tab + Google</span></label>
                            <input type="text" name="meta_title" id="pmFMetaTitle" class="pm-form-control" maxlength="70" placeholder="Title shown in search engines">
                            <div class="pm-form-text" id="pmMetaTitleCount">0 / 60 chars</div>
                        </div>
                        <div class="pm-form-group">
                            <label class="pm-form-label">Meta Description <span>— Google snippet</span></label>
                            <input type="text" name="meta_description" id="pmFMetaDesc" class="pm-form-control" maxlength="160" placeholder="Description shown in search results">
                            <div class="pm-form-text" id="pmMetaDescCount">0 / 160 chars</div>
                        </div>
                    </div>
                </div>

                <!-- Page type + Tool Type + Menu order + Options (4 Columns) -->
                <div class="pm-form-grid-4">
                    <!-- Column 1: Page Type Dropdown -->
                    <div class="pm-form-group">
                        <label class="pm-form-label">Page Type</label>
                        <div class="pm-custom-select" id="pmCustomTypeSelect" onclick="pmToggleCustomSelect()">
                            <div class="pm-custom-select-trigger" id="pmCustomSelectTrigger">
                                <div class="cs-icon-wrap" id="csTriggerIcon" style="background:#e8f4fd;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="3" y="2" width="14" height="18" rx="2.5" fill="#25ABE1" opacity=".18"/>
                                        <rect x="3" y="2" width="14" height="18" rx="2.5" stroke="#25ABE1" stroke-width="1.6" fill="none"/>
                                        <path d="M7 8h6M7 11h6M7 14h4" stroke="#25ABE1" stroke-width="1.5" stroke-linecap="round"/>
                                        <rect x="13" y="1" width="7" height="7" rx="1.5" fill="#FBA504"/>
                                        <path d="M14.5 4.5h4M14.5 6h3" stroke="#fff" stroke-width="1.2" stroke-linecap="round"/>
                                    </svg>
                                </div>
                                <span class="cs-label" id="csTriggerLabel">Page</span>
                                <i class="bi bi-chevron-down cs-arrow"></i>
                            </div>
                            <div class="pm-custom-dropdown" id="pmCustomDropdown">
                                <div class="pm-custom-option selected" data-value="page" onclick="pmSelectType('page', this)">
                                    <div class="co-icon-wrap" style="background:linear-gradient(135deg,#e8f4fd,#d0edfb);">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect x="3" y="2" width="14" height="18" rx="2.5" fill="#25ABE1" opacity=".2"/>
                                            <rect x="3" y="2" width="14" height="18" rx="2.5" stroke="#25ABE1" stroke-width="1.7" fill="none"/>
                                            <path d="M6.5 7.5h7M6.5 10.5h7M6.5 13.5h5" stroke="#25ABE1" stroke-width="1.6" stroke-linecap="round"/>
                                            <circle cx="17" cy="6" r="4" fill="#FBA504"/>
                                            <path d="M15.5 6h3M17 4.5v3" stroke="#fff" stroke-width="1.3" stroke-linecap="round"/>
                                        </svg>
                                    </div>
                                    <div class="co-text"><div class="co-title">Page</div><div class="co-desc">Standard page</div></div>
                                    <i class="bi bi-check2-circle co-check"></i>
                                </div>
                                <div class="pm-custom-option" data-value="tools" onclick="pmSelectType('tools', this)">
                                    <div class="co-icon-wrap" style="background:linear-gradient(135deg,#fff8e6,#ffefc4);">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="12" cy="12" r="9.5" fill="#FBA504" opacity=".15" stroke="#FBA504" stroke-width="1.5"/>
                                            <path d="M8.5 8.5 A5 5 0 0 1 15.5 8.5" stroke="#FBA504" stroke-width="1.7" stroke-linecap="round" fill="none"/>
                                            <circle cx="12" cy="12" r="2.2" fill="#FBA504"/>
                                            <path d="M12 9.8V7M14 10.2l1.5-1.5M14.2 12H17M14 13.8l1.5 1.5M12 14.2V17M10 13.8l-1.5 1.5M9.8 12H7M10 10.2 8.5 8.7" stroke="#FBA504" stroke-width="1.4" stroke-linecap="round"/>
                                            <circle cx="18" cy="6" r="3.5" fill="#22c55e"/>
                                            <path d="M16.8 6l.9.9 1.5-1.8" stroke="#fff" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                    <div class="co-text"><div class="co-title">Tools</div><div class="co-desc">Interactive tool</div></div>
                                    <i class="bi bi-check2-circle co-check"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Column 2: Tool Type Dropdown (Dynamically Disabled if Page Type == Page) -->
                    <div class="pm-form-group">
                        <label class="pm-form-label">Tool Type</label>
                        <div class="pm-custom-select disabled" id="pmToolTypeSelect" onclick="pmToggleToolTypeSelect()">
                            <div class="pm-custom-select-trigger" id="ttCustomSelectTrigger">
                                <div class="cs-icon-wrap" id="ttTriggerIcon" style="background:#e6f8ef; color:#10b981;">
                                    <i class="bi bi-unlock-fill"></i>
                                </div>
                                <span class="cs-label" id="ttTriggerLabel">Free Tools</span>
                                <i class="bi bi-chevron-down cs-arrow"></i>
                            </div>
                            <div class="pm-custom-dropdown" id="ttCustomDropdown">
                                <div class="pm-custom-option tt-option selected" data-value="free" onclick="pmSelectToolType('free', this)">
                                    <div class="co-icon-wrap" style="background:#e6f8ef; color:#10b981;">
                                        <i class="bi bi-unlock-fill"></i>
                                    </div>
                                    <div class="co-text"><div class="co-title">Free Tools</div><div class="co-desc">Public access</div></div>
                                    <i class="bi bi-check2-circle co-check"></i>
                                </div>
                                <div class="pm-custom-option tt-option" data-value="premium" onclick="pmSelectToolType('premium', this)">
                                    <div class="co-icon-wrap" style="background:#fef2f2; color:#ef4444;">
                                        <i class="bi bi-lock-fill"></i>
                                    </div>
                                    <div class="co-text"><div class="co-title">Premium Tools</div><div class="co-desc">Locked access</div></div>
                                    <i class="bi bi-check2-circle co-check"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Column 3: Menu Order -->
                    <div class="pm-form-group">
                        <label class="pm-form-label">Menu Order</label>
                        <input type="number" name="menu_order" id="pmFMenuOrder" class="pm-form-control" value="0" min="0">
                    </div>

                    <!-- Column 4: Options -->
                    <div class="pm-form-group">
                        <label class="pm-form-label">Options</label>
                        <div class="pm-options-row">
                            <label class="pm-check-label"><input type="checkbox" name="is_in_menu" value="1" id="pmFInMenu"> Menu</label>
                            <label class="pm-check-label"><input type="checkbox" name="is_active" value="1" id="pmFActive" checked> Active</label>
                        </div>
                    </div>
                </div>

                <!-- HTML Code Editor -->
                <div class="pm-form-group">
                    <label class="pm-form-label" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                        <span style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                            <i class="bi bi-code-slash" style="color:var(--pm-brand);font-size:16px;"></i>
                            <strong>HTML Widget</strong>
                            <span style="background:#1e1e2e;color:#a9b1d6;font-size:11px;padding:3px 10px;border-radius:50px;font-weight:700;font-family:monospace;">HTML + CSS + JS</span>
                        </span>
                        <button type="button" onclick="pmOpenFullEditor()" class="pm-btn-yellow-sm">
                            <i class="bi bi-arrows-fullscreen"></i> Fullscreen
                        </button>
                    </label>
                    <div class="pm-code-editor-wrap">
                        <div class="pm-code-topbar">
                            <div class="pm-code-dots"><span style="background:#ff5f57;"></span><span style="background:#febc2e;"></span><span style="background:#28c840;cursor:pointer;" onclick="pmOpenFullEditor()"></span></div>
                            <span style="color:#565f89;font-size:11px;font-family:monospace;">widget.html</span>
                            <div style="display:flex;gap:12px;"><span style="font-family:monospace;font-size:11px;font-weight:700;color:#f7768e;">&lt;HTML&gt;</span><span style="font-family:monospace;font-size:11px;font-weight:700;color:#7dcfff;">{CSS}</span><span style="font-family:monospace;font-size:11px;font-weight:700;color:#e0af68;">JS()</span></div>
                        </div>
                        <div class="pm-code-body">
                            <div id="pmMiniLineNums" class="pm-code-linenums">1</div>
                            <textarea id="pmMiniEditor" class="pm-code-textarea" spellcheck="false" placeholder="<!-- Write HTML here -->&#10;<style>&#10;  /* CSS here */&#10;</style>&#10;&#10;<div>Your content</div>&#10;&#10;<script>&#10;  // JavaScript here&#10;</script>"></textarea>
                        </div>
                        <div class="pm-code-statusbar">
                            <div style="display:flex;gap:16px;"><span id="pmMiniCursorPos" class="pm-code-status-text">Ln 1, Col 1</span><span id="pmMiniCharCount" class="pm-code-status-text">0 chars</span></div>
                            <span class="pm-code-status-text"><i class="bi bi-shield-check" style="color:#28c840;"></i> CSS Scoped + JS IIFE</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pm-modal-footer">
                <button type="button" onclick="pmClosePageModal()" class="pm-btn-light"><i class="bi bi-x-circle"></i> Cancel</button>
                <button type="submit" class="pm-btn-yellow"><i class="bi bi-save-fill"></i> Save Page</button>
            </div>
        </form>
    </div>
</div>

<?php foreach ($dynPages as $p): ?>
<form method="POST" id="pmToggleForm_<?= $p['id'] ?>" style="display:none;">
    <input type="hidden" name="action"    value="toggle_page">
    <input type="hidden" name="id"        value="<?= $p['id'] ?>">
    <input type="hidden" name="is_active" id="pmToggleVal_<?= $p['id'] ?>" value="<?= $p['is_active'] ?>">
</form>
<form method="POST" id="pmDelForm_<?= $p['id'] ?>" style="display:none;">
    <input type="hidden" name="action" value="delete_page">
    <input type="hidden" name="id"     value="<?= $p['id'] ?>">
</form>
<?php endforeach; ?>

<div id="pmToastContainer"></div>

<!-- HEADER -->
<div class="pm-header">
    <div class="pm-header-left">
        <div>
            <h1><i class="bi bi-files"></i> Page Management</h1>
            <div class="pm-breadcrumb">
                <a href="/admin/dashboard">Dashboard</a> <i class="bi bi-chevron-right" style="font-size:10px;"></i> Page Management
            </div>
        </div>
    </div>
    <button class="pm-btn-add" onclick="pmShowAddModal()"><i class="bi bi-plus-circle-fill"></i> Add New Page</button>
    <button class="pm-btn-add-mobile" onclick="pmShowAddModal()"><i class="bi bi-plus-circle-fill"></i> Add Page</button>
</div>

<!-- STAT CARDS -->
<div class="pm-stats">
    <?php
    $statsItems = [
        ['id'=>'all',      'label'=>'Total Pages',      'val'=>$totalAll,       'icon'=>'bi-files',             'color'=>'#25ABE1','bg'=>'#e8f6fd','accent'=>'#25ABE1','filter'=>'all'],
        ['id'=>'page',     'label'=>'Type: Page',       'val'=>$countPage,      'icon'=>'bi-file-earmark-text', 'color'=>'#22c55e','bg'=>'#dcfce7','accent'=>'#22c55e','filter'=>'type_page'],
        ['id'=>'tools',    'label'=>'Type: Tools',      'val'=>$countTools,     'icon'=>'bi-tools',             'color'=>'#FBA504','bg'=>'#fff4e0','accent'=>'#FBA504','filter'=>'type_tools'],
        ['id'=>'active',   'label'=>'Active Pages',     'val'=>$countActive,    'icon'=>'bi-toggle-on',         'color'=>'#22c55e','bg'=>'#dcfce7','accent'=>'#22c55e','filter'=>'active'],
        ['id'=>'inactive', 'label'=>'Deactivate Pages', 'val'=>$countInactive,  'icon'=>'bi-toggle-off',        'color'=>'#ef4444','bg'=>'#fef2f2','accent'=>'#ef4444','filter'=>'inactive'],
        ['id'=>'builtin',  'label'=>'Built-in',         'val'=>$builtinCount,   'icon'=>'bi-shield-check',      'color'=>'#8b5cf6','bg'=>'#f0e8fd','accent'=>'#8b5cf6','filter'=>'builtin'],
    ];
    foreach ($statsItems as $st): ?>
    <div class="pm-stat-card <?= $st['id']==='all'?'active':'' ?>" style="--pm-accent:<?= $st['accent'] ?>;" onclick="pmFilterTable('<?= $st['filter'] ?>', this)" title="Filter: <?= $st['label'] ?>">
        <div class="pm-stat-icon" style="background:<?= $st['bg'] ?>;color:<?= $st['color'] ?>;"><i class="bi <?= $st['icon'] ?>"></i></div>
        <div class="pm-stat-right">
            <div class="pm-stat-val" style="color:<?= $st['color'] ?>;"><?= $st['val'] ?></div>
            <div class="pm-stat-label"><?= $st['label'] ?></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- PAGES TABLE -->
<div class="pm-card">
    <div class="pm-card-header">
        <h3><i class="bi bi-table"></i> All Pages <span class="pm-badge-count" id="pmTotalBadge"><?= $totalAll ?> total</span></h3>
        <div style="position:relative;">
            <i class="bi bi-search" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:#a0aec0;font-size:13px;"></i>
            <input type="text" id="pmTableSearch" placeholder="Search pages..." style="padding:8px 12px 8px 32px;border:1.5px solid var(--pm-border);border-radius:10px;font-size:13px;outline:none;width:200px;transition:border-color .2s;" oninput="pmSearchTable(this.value)" onfocus="this.style.borderColor='var(--pm-brand)'" onblur="this.style.borderColor='var(--pm-border)'">
        </div>
    </div>

    <div class="pm-filter-bar" id="pmFilterBar">
        <i class="bi bi-funnel-fill" style="color:var(--pm-brand);"></i> <span id="pmFilterText">Showing all pages</span>
        <button class="pm-clear-filter" onclick="pmFilterTable('all', document.querySelector('.pm-stat-card'))"><i class="bi bi-x"></i> Clear Filter</button>
    </div>

    <div class="pm-table-wrap">
        <table class="pm-table">
            <thead>
                <tr>
                    <th style="width:36px;">#</th>
                    <th>Title &amp; SEO Preview</th>
                    <th>URL</th>
                    <th>Type</th>
                    <th>Meta SEO</th>
                    <th>Status</th>
                    <th style="text-align:center;">Actions</th>
                </tr>
            </thead>
            <tbody id="pmTableBody">

                <!-- BUILT-IN PAGES -->
                <?php foreach ($staticPages as $idx => $sp):
                    $spMetaTitle = $builtinSeo[$sp['key'].'_meta_title']       ?? '';
                    $spMetaDesc  = $builtinSeo[$sp['key'].'_meta_description'] ?? '';
                    $seoSet      = !empty($spMetaTitle);
                ?>
                <tr data-type="builtin" data-active="1" data-search="<?= strtolower(htmlspecialchars($sp['title'].' '.$sp['url'])) ?>">
                    <td style="color:var(--pm-sub);font-weight:700;"><?= $idx+1 ?></td>
                    <td>
                        <div class="pm-title-cell">
                            <div class="pm-status-dot" style="background:#22c55e;"></div>
                            <div>
                                <div style="display:flex;align-items:center;gap:6px;">
                                    <span class="pm-title-main"><?= htmlspecialchars($sp['title']) ?></span>
                                    <span class="pm-builtin-badge">Built-in</span>
                                </div>
                                <?php if ($spMetaTitle): ?>
                                <div class="pm-title-meta">📌 <?= htmlspecialchars(mb_strimwidth($spMetaTitle,0,40,'…')) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                    <td><code class="pm-url-code"><?= $sp['url'] ?></code></td>
                    <td>
                        <span class="pm-type-badge" style="background:#e8f5e9;color:#16a34a;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none"><rect x="3" y="2" width="14" height="18" rx="2.5" stroke="#16a34a" stroke-width="2" fill="none"/><path d="M6 8h8M6 11h8M6 14h5" stroke="#16a34a" stroke-width="1.7" stroke-linecap="round"/></svg> Static
                        </span>
                    </td>
                    <td>
                        <div class="pm-seo-cell">
                            <?php if ($seoSet): ?>
                                <span class="pm-seo-ok"><i class="bi bi-check-circle-fill"></i> Title set</span>
                                <?php if (!empty($spMetaDesc)): ?><span class="pm-seo-ok" style="font-size:11px;"><i class="bi bi-check2"></i> Desc set</span>
                                <?php else: ?><span class="pm-seo-warn"><i class="bi bi-exclamation-circle"></i> No desc</span><?php endif; ?>
                                <div class="pm-seo-title-text"><?= htmlspecialchars(mb_strimwidth($spMetaTitle,0,38,'…')) ?></div>
                            <?php else: ?>
                                <span class="pm-seo-miss"><i class="bi bi-exclamation-circle-fill"></i> Not set</span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td>
                        <span style="display:inline-flex;align-items:center;gap:5px;background:#dcfce7;color:#16a34a;font-size:12px;font-weight:700;padding:4px 12px;border-radius:50px;">
                            <span style="width:6px;height:6px;border-radius:50%;background:#16a34a;display:inline-block;"></span> Active
                        </span>
                    </td>
                    <td>
                        <div class="pm-actions">
                            <button class="pm-btn pm-btn-edit" onclick="pmOpenBuiltinModal('<?= $sp['key'] ?>','<?= addslashes($sp['title']) ?>','<?= addslashes($spMetaTitle) ?>','<?= addslashes($spMetaDesc) ?>')"><i class="bi bi-pencil"></i> <span>Edit SEO</span></button>
                            <a href="<?= $sp['url'] ?>" target="_blank" class="pm-btn pm-btn-view"><i class="bi bi-eye"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>

                <!-- DYNAMIC PAGES -->
                <?php if (empty($dynPages)): ?>
                <tr>
                    <td colspan="7" style="text-align:center;padding:50px;color:var(--pm-sub);">
                        <i class="bi bi-files" style="font-size:40px;display:block;margin-bottom:12px;opacity:.4;"></i>
                        <strong>No custom pages yet.</strong><br><span style="font-size:13px;">Click "Add New Page" to create one.</span>
                    </td>
                </tr>
                <?php else:
                foreach ($dynPages as $idx => $p):
                    $typeLabel = $p['page_type']; $typeColor='#6c757d'; $typeBg='#f8f9fa';
                    $typeIconSvg = '';
                    $toolTypeIcon = ''; // NEW Tool Type Lock/Unlock Icon

                    if ($p['page_type']==='page') {
                        $typeColor='#25ABE1'; $typeBg='#e8f4fd';
                        $typeIconSvg = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none"><rect x="3" y="2" width="14" height="18" rx="2.5" stroke="#25ABE1" stroke-width="2" fill="none"/><path d="M6 8h8M6 11h8M6 14h5" stroke="#25ABE1" stroke-width="1.7" stroke-linecap="round"/></svg>';
                        $typeLabel = 'Page';
                    }
                    if ($p['page_type']==='tools') {
                        $typeColor='#FBA504'; $typeBg='#fff8e6';
                        $typeIconSvg = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="#FBA504" stroke-width="1.8" fill="none"/><circle cx="12" cy="12" r="2" fill="#FBA504"/><path d="M12 10V7M14 10.5l2-2M14.5 12H17M14 13.5l2 2M12 14v3M10 13.5l-2 2M9.5 12H7M10 10.5 8 8.5" stroke="#FBA504" stroke-width="1.3" stroke-linecap="round"/></svg>';
                        $typeLabel = 'Tools';
                        
                        // Set the Lock/Unlock Icon based on tool_type
                        if (($p['tool_type'] ?? 'free') === 'premium') {
                            $toolTypeIcon = '<i class="bi bi-lock-fill" style="margin-left:5px; color:#ef4444;" title="Premium Tools"></i>';
                        } else {
                            $toolTypeIcon = '<i class="bi bi-unlock-fill" style="margin-left:5px; color:#10b981;" title="Free Tools"></i>';
                        }
                    }
                    $hasMeta = !empty($p['meta_title']);
                    $hasDesc = !empty($p['meta_description']);
                    $isActive = ($p['is_active'] == 1);
                ?>
                <tr data-id="<?= $p['id'] ?>" data-type="<?= $p['page_type'] ?>" data-active="<?= $p['is_active'] ?>" data-search="<?= strtolower(htmlspecialchars($p['title'].' '.$p['slug'])) ?>">
                    <td style="color:var(--pm-sub);font-weight:700;"><?= $builtinCount + $idx + 1 ?></td>
                    <td>
                        <div class="pm-title-cell">
                            <div class="pm-status-dot" id="pmDot_<?= $p['id'] ?>" style="background:<?= $isActive?'#22c55e':'#ef4444' ?>;"></div>
                            <div>
                                <span class="pm-title-main"><?= htmlspecialchars($p['title']) ?></span>
                                <?php if (!empty($p['meta_title'])): ?><div class="pm-title-meta">📌 <?= htmlspecialchars(mb_strimwidth($p['meta_title'],0,40,'…')) ?></div><?php endif; ?>
                            </div>
                        </div>
                    </td>
                    <td><code class="pm-url-code">/<?= htmlspecialchars($p['slug']) ?></code></td>
                    <td>
                        <span class="pm-type-badge" style="background:<?= $typeBg ?>;color:<?= $typeColor ?>;">
                            <?= $typeIconSvg ?>
                            <?= htmlspecialchars($typeLabel) ?>
                            <?= $toolTypeIcon ?> <!-- Shows Lock/Unlock here -->
                        </span>
                    </td>
                    <td>
                        <div class="pm-seo-cell">
                            <?php if ($hasMeta): ?>
                                <span class="pm-seo-ok"><i class="bi bi-check-circle-fill"></i> Title set</span>
                                <?php if ($hasDesc): ?><span class="pm-seo-ok" style="font-size:11px;"><i class="bi bi-check2"></i> Desc set</span>
                                <?php else: ?><span class="pm-seo-warn"><i class="bi bi-exclamation-circle"></i> No desc</span><?php endif; ?>
                                <div class="pm-seo-title-text"><?= htmlspecialchars(mb_strimwidth($p['meta_title'],0,38,'…')) ?></div>
                            <?php else: ?><span class="pm-seo-miss"><i class="bi bi-exclamation-circle-fill"></i> Missing</span><?php endif; ?>
                        </div>
                    </td>
                    <td>
                        <div class="pm-toggle-wrap">
                            <label class="pm-toggle">
                                <input type="checkbox" <?= $isActive?'checked':'' ?> onchange="pmTogglePage(<?= $p['id'] ?>, this.checked)">
                                <span class="pm-toggle-slider"></span>
                            </label>
                            <span class="pm-toggle-label <?= $isActive?'is-active':'is-inactive' ?>" id="pmToggleLabel_<?= $p['id'] ?>"><?= $isActive?'Active':'Inactive' ?></span>
                        </div>
                    </td>
                    <td>
                        <div class="pm-actions">
                            <button class="pm-btn pm-btn-edit" onclick="pmEditPage(<?= $p['id'] ?>)" title="Edit"><i class="bi bi-pencil"></i></button>
                            <a href="/<?= htmlspecialchars($p['slug']) ?>" target="_blank" class="pm-btn pm-btn-view" title="View"><i class="bi bi-eye"></i></a>
                            <button class="pm-btn pm-btn-del" title="Delete" onclick="pmConfirmDelete(<?= $p['id'] ?>, '<?= addslashes($p['title']) ?>')"><i class="bi bi-trash3"></i></button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; endif; ?>

            </tbody>
        </table>
    </div>
</div>

<script>
var pmAllPages   = <?= json_encode($dynPages) ?>;
var pmBuiltinSeo = <?= json_encode($builtinSeo) ?>;

var _pmToastTimer   = null;
var _pmCurrentToast = null;
function pmGetToastIcon(type) {
    if (type === 'success') return '<i class="bi bi-check-circle-fill"></i>';
    if (type === 'danger')  return '<i class="bi bi-trash3-fill"></i>';
    if (type === 'info')    return '<i class="bi bi-toggles"></i>';
    if (type === 'warning') return '<i class="bi bi-exclamation-triangle-fill"></i>';
    return '<i class="bi bi-bell-fill"></i>';
}
function pmDismissToast() {
    if (!_pmCurrentToast) return;
    var t = _pmCurrentToast; _pmCurrentToast = null;
    if (_pmToastTimer) { clearTimeout(_pmToastTimer); _pmToastTimer = null; }
    t.classList.add('pm-toast-hide');
    setTimeout(function() { if (t && t.parentNode) t.parentNode.removeChild(t); }, 350);
}
function pmShowToast(message, type) {
    var container = document.getElementById('pmToastContainer');
    if (!container) return;
    if (_pmCurrentToast) {
        if (_pmToastTimer) { clearTimeout(_pmToastTimer); _pmToastTimer = null; }
        var old = _pmCurrentToast; _pmCurrentToast = null;
        if (old && old.parentNode) old.parentNode.removeChild(old);
    }
    var resolvedType = type || 'success';
    var iconHtml = pmGetToastIcon(resolvedType);
    var toast = document.createElement('div');
    toast.className = 'pm-toast pm-toast-' + resolvedType;
    toast.innerHTML = '<div class="pm-toast-inner"><div class="pm-toast-icon-wrap">' + iconHtml + '</div><div class="pm-toast-text">' + message + '</div></div><button class="pm-toast-close" aria-label="Dismiss"><i class="bi bi-x-lg"></i></button>';
    container.appendChild(toast);
    _pmCurrentToast = toast;
    toast.querySelector('.pm-toast-close').addEventListener('click', pmDismissToast);
    _pmToastTimer = setTimeout(pmDismissToast, 2500);
}

<?php if ($notifyMessage): ?>
(function() { pmShowToast('<?= addslashes($notifyMessage) ?>', '<?= $notifyType ?>'); })();
<?php endif; ?>

var pmCurrentFilter = 'all';
function pmFilterTable(filter, clickedCard) {
    pmCurrentFilter = filter;
    document.querySelectorAll('.pm-stat-card').forEach(function(c){ c.classList.remove('active'); });
    if (clickedCard) clickedCard.classList.add('active');
    var rows  = document.querySelectorAll('#pmTableBody tr[data-type]');
    var shown = 0;
    rows.forEach(function(row){
        var type   = row.getAttribute('data-type');
        var active = row.getAttribute('data-active');
        var show   = false;
        if      (filter==='all')        show = true;
        else if (filter==='type_page')  show = (type==='page');
        else if (filter==='type_tools') show = (type==='tools');
        else if (filter==='active')     show = (active==='1');
        else if (filter==='inactive')   show = (active==='0');
        else if (filter==='builtin')    show = (type==='builtin');
        row.style.display = show ? '' : 'none';
        if (show) shown++;
    });
    var bar = document.getElementById('pmFilterBar');
    var txt = document.getElementById('pmFilterText');
    if (filter==='all') { bar.classList.remove('show'); }
    else {
        bar.classList.add('show');
        var labels = {'type_page':'Type: Page','type_tools':'Type: Tools','active':'Active Pages','inactive':'Deactivated Pages','builtin':'Built-in Pages'};
        txt.textContent = 'Showing ' + shown + ' pages — ' + (labels[filter]||filter);
    }
    document.getElementById('pmTotalBadge').textContent = shown + ' shown';
    document.getElementById('pmTableSearch').value = '';
}

function pmSearchTable(val) {
    val = val.toLowerCase().trim();
    document.querySelectorAll('#pmTableBody tr[data-search]').forEach(function(row){
        var src = row.getAttribute('data-search');
        row.style.display = (!val || src.indexOf(val)!==-1) ? '' : 'none';
    });
}

function pmTogglePage(id, isActive) {
    var val = isActive ? 1 : 0;
    document.getElementById('pmToggleVal_'+id).value = val;
    var lbl = document.getElementById('pmToggleLabel_'+id);
    if (lbl) {
        lbl.textContent = isActive ? 'Active' : 'Inactive';
        lbl.className   = 'pm-toggle-label ' + (isActive ? 'is-active' : 'is-inactive');
    }
    var row = document.querySelector('tr[data-id="'+id+'"]');
    if (row) {
        row.setAttribute('data-active', val);
        var dot = document.getElementById('pmDot_'+id);
        if (dot) dot.style.background = isActive ? '#22c55e' : '#ef4444';
    }
    document.getElementById('pmToggleForm_'+id).submit();
}

// ----- Page Type Dropdown Logic -----
function pmToggleCustomSelect() {
    var sel = document.getElementById('pmCustomTypeSelect');
    sel.classList.toggle('open');
    if (sel.classList.contains('open')) { setTimeout(function() { document.addEventListener('click', pmCloseCustomSelectOutside, { once: true }); }, 10); }
}
function pmCloseCustomSelectOutside(e) {
    var sel = document.getElementById('pmCustomTypeSelect');
    if (sel && !sel.contains(e.target)) { sel.classList.remove('open'); }
}

var pmTypeConfig = {
    'page': { label: 'Page', iconBg: '#e8f4fd', iconSvg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="2" width="14" height="18" rx="2.5" fill="#25ABE1" opacity=".18"/><rect x="3" y="2" width="14" height="18" rx="2.5" stroke="#25ABE1" stroke-width="1.6" fill="none"/><path d="M7 8h6M7 11h6M7 14h4" stroke="#25ABE1" stroke-width="1.5" stroke-linecap="round"/><rect x="13" y="1" width="7" height="7" rx="1.5" fill="#FBA504"/><path d="M14.5 4.5h4M14.5 6h3" stroke="#fff" stroke-width="1.2" stroke-linecap="round"/></svg>' },
    'tools': { label: 'Tools', iconBg: '#fff8e6', iconSvg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="9.5" fill="#FBA504" opacity=".15" stroke="#FBA504" stroke-width="1.5"/><path d="M8.5 8.5 A5 5 0 0 1 15.5 8.5" stroke="#FBA504" stroke-width="1.7" stroke-linecap="round" fill="none"/><circle cx="12" cy="12" r="2.2" fill="#FBA504"/><path d="M12 9.8V7M14 10.2l1.5-1.5M14.2 12H17M14 13.8l1.5 1.5M12 14.2V17M10 13.8l-1.5 1.5M9.8 12H7M10 10.2 8.5 8.7" stroke="#FBA504" stroke-width="1.4" stroke-linecap="round"/><circle cx="18" cy="6" r="3.5" fill="#22c55e"/><path d="M16.8 6l.9.9 1.5-1.8" stroke="#fff" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>' }
};

// Toggle logic for enabling/disabling Tool Type group dynamically
function pmCheckToolTypeVis() {
    var pt = document.getElementById('pmFPageTypeHidden').value;
    var ttSelect = document.getElementById('pmToolTypeSelect');
    if (pt === 'tools') {
        ttSelect.classList.remove('disabled'); // Enable Tool Type select
    } else {
        ttSelect.classList.add('disabled'); // Disable Tool Type select
        // Also auto-reset its visual/hidden state to 'free' when returning to Page
        var optionEl = document.querySelector('.tt-option[data-value="free"]');
        if(optionEl) { pmSelectToolType('free', optionEl, true); }
    }
}

function pmSelectType(value, optionEl) {
    document.getElementById('pmFPageTypeHidden').value = value;
    var cfg = pmTypeConfig[value];
    if (cfg) {
        document.getElementById('csTriggerIcon').style.background = cfg.iconBg;
        document.getElementById('csTriggerIcon').innerHTML = cfg.iconSvg;
        document.getElementById('csTriggerLabel').textContent = cfg.label;
    }
    document.querySelectorAll('.pm-custom-option:not(.tt-option)').forEach(function(o){ o.classList.remove('selected'); });
    optionEl.classList.add('selected');
    document.getElementById('pmCustomTypeSelect').classList.remove('open');
    pmCheckToolTypeVis(); // Evaluate if tool type dropdown should be enabled/disabled
    event.stopPropagation();
}

// ----- Tool Type Dropdown Logic -----
function pmToggleToolTypeSelect() {
    var sel = document.getElementById('pmToolTypeSelect');
    if(sel.classList.contains('disabled')) return; // do not open if disabled
    sel.classList.toggle('open');
    if (sel.classList.contains('open')) { setTimeout(function() { document.addEventListener('click', pmCloseToolTypeSelectOutside, { once: true }); }, 10); }
}
function pmCloseToolTypeSelectOutside(e) {
    var sel = document.getElementById('pmToolTypeSelect');
    if (sel && !sel.contains(e.target)) { sel.classList.remove('open'); }
}

var ttConfig = {
    'free': { label: 'Free Tools', iconClass: 'bi-unlock-fill', iconColor: '#10b981', iconBg: '#e6f8ef' },
    'premium': { label: 'Premium Tools', iconClass: 'bi-lock-fill', iconColor: '#ef4444', iconBg: '#fef2f2' }
};

function pmSelectToolType(value, optionEl, skipClose) {
    document.getElementById('pmFToolTypeHidden').value = value;
    var cfg = ttConfig[value];
    if (cfg) {
        document.getElementById('ttTriggerIcon').style.background = cfg.iconBg;
        document.getElementById('ttTriggerIcon').style.color = cfg.iconColor;
        document.getElementById('ttTriggerIcon').innerHTML = '<i class="bi ' + cfg.iconClass + '"></i>';
        document.getElementById('ttTriggerLabel').textContent = cfg.label;
    }
    document.querySelectorAll('.tt-option').forEach(function(o){ o.classList.remove('selected'); });
    optionEl.classList.add('selected');
    if(!skipClose) {
        document.getElementById('pmToolTypeSelect').classList.remove('open');
        event.stopPropagation();
    }
}


// ----- Add / Edit Functions -----
function pmShowAddModal() {
    pmClearPageForm();
    document.getElementById('pmModalHeadText').textContent = 'Add New Page';
    document.getElementById('pmPageModal').classList.add('open');
    setTimeout(function(){ document.getElementById('pmFPageTitle').focus(); }, 200);
}
function pmClosePageModal() {
    document.getElementById('pmPageModal').classList.remove('open');
}
function pmClearPageForm() {
    document.getElementById('pmPageId').value       = 0;
    document.getElementById('pmFPageTitle').value   = '';
    document.getElementById('pmFPageSlug').value    = '';
    document.getElementById('pmFMetaTitle').value   = '';
    document.getElementById('pmFMetaDesc').value    = '';
    document.getElementById('pmFMenuOrder').value   = 0;
    document.getElementById('pmFInMenu').checked    = false;
    document.getElementById('pmFActive').checked    = true;
    document.getElementById('pmSlugPreview').textContent = '/your-slug';
    
    // Reset Page Type
    document.getElementById('pmFPageTypeHidden').value = 'page';
    var cfg = pmTypeConfig['page'];
    document.getElementById('csTriggerIcon').style.background = cfg.iconBg;
    document.getElementById('csTriggerIcon').innerHTML = cfg.iconSvg;
    document.getElementById('csTriggerLabel').textContent = cfg.label;
    document.querySelectorAll('.pm-custom-option:not(.tt-option)').forEach(function(o){ o.classList.toggle('selected', o.getAttribute('data-value') === 'page'); });
    
    // Reset Tool Type
    var freeOpt = document.querySelector('.tt-option[data-value="free"]');
    if(freeOpt) pmSelectToolType('free', freeOpt, true);

    pmCheckToolTypeVis(); // Enforce disabled state for tool type

    pmUpdateMiniEditor('');
    pmUpdateMetaCounters();
}

function pmEditPage(id) {
    var p = pmAllPages.find(function(x){ return x.id==id; });
    if (!p) return;
    document.getElementById('pmPageId').value       = p.id;
    document.getElementById('pmFPageTitle').value   = p.title  || '';
    document.getElementById('pmFPageSlug').value    = p.slug   || '';
    document.getElementById('pmFMetaTitle').value   = p.meta_title       || '';
    document.getElementById('pmFMetaDesc').value    = p.meta_description || '';
    document.getElementById('pmFMenuOrder').value   = p.menu_order || 0;
    document.getElementById('pmFInMenu').checked    = (p.is_in_menu==1);
    document.getElementById('pmFActive').checked    = (p.is_active ==1);
    document.getElementById('pmSlugPreview').textContent = '/'+(p.slug||'');
    document.getElementById('pmModalHeadText').textContent = 'Edit: '+p.title;
    
    // Populate Page Type
    var pType = (p.page_type === 'tools') ? 'tools' : 'page';
    document.getElementById('pmFPageTypeHidden').value = pType;
    var cfg = pmTypeConfig[pType];
    document.getElementById('csTriggerIcon').style.background = cfg.iconBg;
    document.getElementById('csTriggerIcon').innerHTML = cfg.iconSvg;
    document.getElementById('csTriggerLabel').textContent = cfg.label;
    document.querySelectorAll('.pm-custom-option:not(.tt-option)').forEach(function(o){ o.classList.toggle('selected', o.getAttribute('data-value') === pType); });
    
    // Populate Tool Type
    var tType = (p.tool_type === 'premium') ? 'premium' : 'free';
    var tOpt = document.querySelector('.tt-option[data-value="'+tType+'"]');
    if(tOpt) pmSelectToolType(tType, tOpt, true);

    pmCheckToolTypeVis(); // Enable/Disable based on page type

    pmUpdateMiniEditor(p.content_html||'');
    pmUpdateMetaCounters();
    document.getElementById('pmPageModal').classList.add('open');
    setTimeout(function(){ document.getElementById('pmFPageTitle').focus(); }, 200);
}

document.getElementById('pmFPageTitle').addEventListener('input', function(){
    if (parseInt(document.getElementById('pmPageId').value)===0) {
        var s = this.value.toLowerCase().replace(/[^a-z0-9\s-]/g,'').trim().replace(/\s+/g,'-').replace(/-+/g,'-').replace(/^-|-$/g,'');
        document.getElementById('pmFPageSlug').value = s;
        document.getElementById('pmSlugPreview').textContent = '/'+(s||'your-slug');
    }
});
document.getElementById('pmFPageSlug').addEventListener('input', function(){
    this.value = this.value.toLowerCase().replace(/[^a-z0-9-]/g,'').replace(/-+/g,'-');
    document.getElementById('pmSlugPreview').textContent = '/'+(this.value||'your-slug');
});

function pmUpdateMetaCounters() {
    var t=document.getElementById('pmFMetaTitle').value.length;
    var d=document.getElementById('pmFMetaDesc').value.length;
    var tc=document.getElementById('pmMetaTitleCount'); var dc=document.getElementById('pmMetaDescCount');
    tc.textContent=t+' / 60 chars'; tc.style.color=t>60?'#ef4444':(t>=45?'#FBA504':'#6c757d');
    dc.textContent=d+' / 160 chars'; dc.style.color=d>160?'#ef4444':(d>=120?'#FBA504':'#6c757d');
}
document.getElementById('pmFMetaTitle').addEventListener('input', pmUpdateMetaCounters);
document.getElementById('pmFMetaDesc').addEventListener('input',  pmUpdateMetaCounters);

document.getElementById('pmPageForm').addEventListener('submit', function(){
    document.getElementById('pmContentHtmlFinal').value = document.getElementById('pmMiniEditor').value;
});
document.getElementById('pmPageModal').addEventListener('click', function(e){ if (e.target===this) pmClosePageModal(); });

var pmMiniEd = document.getElementById('pmMiniEditor'); var pmMiniLn = document.getElementById('pmMiniLineNums');
function pmUpdateMiniEditor(code) { pmMiniEd.value=code; pmRefreshMiniLines(); pmUpdateMiniChars(); }
function pmRefreshMiniLines() { var n=pmMiniEd.value.split('\n').length,o=''; for(var i=1;i<=n;i++)o+=i+'\n'; pmMiniLn.textContent=o.trimEnd(); }
function pmUpdateMiniChars() { document.getElementById('pmMiniCharCount').textContent=pmMiniEd.value.length+' chars'; }
pmMiniEd.addEventListener('input',  function(){ pmRefreshMiniLines(); pmUpdateMiniChars(); });
pmMiniEd.addEventListener('scroll', function(){ pmMiniLn.scrollTop=this.scrollTop; });
pmMiniEd.addEventListener('keydown', function(e){
    if(e.key==='Tab'){ e.preventDefault(); var s=this.selectionStart,en=this.selectionEnd; this.value=this.value.substring(0,s)+'  '+this.value.substring(en); this.selectionStart=this.selectionEnd=s+2; pmRefreshMiniLines(); }
});
function pmUpdateMiniCursor(){ var txt=pmMiniEd.value.substring(0,pmMiniEd.selectionStart),ln=txt.split('\n').length,col=txt.split('\n').pop().length+1; document.getElementById('pmMiniCursorPos').textContent='Ln '+ln+', Col '+col; }
pmMiniEd.addEventListener('keyup',  pmUpdateMiniCursor);
pmMiniEd.addEventListener('click',  pmUpdateMiniCursor);

var pmFsEd=document.getElementById('pmFsEditor'), pmFsLn=document.getElementById('pmFsLineNums');
function pmOpenFullEditor(){ pmFsEd.value=pmMiniEd.value; document.getElementById('pmFullEditorOverlay').classList.add('open'); pmRefreshFsLines(); pmUpdateFsChars(); setTimeout(function(){pmFsEd.focus();},100); }
function pmCloseFullEditor(){ document.getElementById('pmFullEditorOverlay').classList.remove('open'); }
function pmApplyFullEditor(){ pmUpdateMiniEditor(pmFsEd.value); pmCloseFullEditor(); }
function pmRefreshFsLines(){ var n=pmFsEd.value.split('\n').length,o=''; for(var i=1;i<=n;i++)o+=i+'\n'; pmFsLn.textContent=o.trimEnd(); }
function pmUpdateFsChars(){ document.getElementById('pmFsCharCount').textContent=pmFsEd.value.length+' chars'; }
pmFsEd.addEventListener('input',  function(){ pmRefreshFsLines(); pmUpdateFsChars(); });
pmFsEd.addEventListener('scroll', function(){ pmFsLn.scrollTop=this.scrollTop; });
pmFsEd.addEventListener('keydown', function(e){
    if(e.key==='Tab'){ e.preventDefault(); var s=this.selectionStart,en=this.selectionEnd; this.value=this.value.substring(0,s)+'  '+this.value.substring(en); this.selectionStart=this.selectionEnd=s+2; pmRefreshFsLines(); }
    if(e.key==='Escape') pmCloseFullEditor();
});
function pmUpdateFsCursor(){ var txt=pmFsEd.value.substring(0,pmFsEd.selectionStart),ln=txt.split('\n').length,col=txt.split('\n').pop().length+1; document.getElementById('pmFsCursorPos').textContent='Ln '+ln+', Col '+col; }
pmFsEd.addEventListener('keyup',  pmUpdateFsCursor);
pmFsEd.addEventListener('click',  pmUpdateFsCursor);

function pmOpenBuiltinModal(pageKey, pageTitle, metaTitle, metaDesc) {
    document.getElementById('pmBuiltinPageKey').value   = pageKey;
    document.getElementById('pmBuiltinModalTitle').innerHTML = '<i class="bi bi-search" style="margin-right:8px;"></i> Edit SEO — '+pageTitle;
    document.getElementById('pmBuiltinMetaTitle').value = metaTitle||'';
    document.getElementById('pmBuiltinMetaDesc').value  = metaDesc||'';
    pmUpdateBuiltinPreview();
    document.getElementById('pmBuiltinModal').classList.add('open');
    setTimeout(function(){ document.getElementById('pmBuiltinMetaTitle').focus(); },200);
}
function pmCloseBuiltinModal(){ document.getElementById('pmBuiltinModal').classList.remove('open'); }
function pmUpdateBuiltinPreview(){
    var t=document.getElementById('pmBuiltinMetaTitle').value; var d=document.getElementById('pmBuiltinMetaDesc').value;
    document.getElementById('pmPreviewTitle').textContent=t||'Your Meta Title Here'; document.getElementById('pmPreviewDesc').textContent=d||'Your meta description will appear here...';
    var tl=t.length, dl=d.length;
    document.getElementById('pmTitleCharCount').textContent=tl+' / 60'; document.getElementById('pmTitleCharCount').style.color=tl>60?'#ef4444':(tl>=45?'#FBA504':'#6c757d');
    var tp=Math.min(100,(tl/60)*100); document.getElementById('pmTitleCharBar').style.width=tp+'%'; document.getElementById('pmTitleCharBar').style.background=tl>60?'#ef4444':(tl>=45?'#FBA504':'#22c55e');
    document.getElementById('pmDescCharCount').textContent=dl+' / 160'; document.getElementById('pmDescCharCount').style.color=dl>160?'#ef4444':(dl>=120?'#FBA504':'#6c757d');
    var dp=Math.min(100,(dl/160)*100); document.getElementById('pmDescCharBar').style.width=dp+'%'; document.getElementById('pmDescCharBar').style.background=dl>160?'#ef4444':(dl>=120?'#FBA504':'#25ABE1');
}
document.getElementById('pmBuiltinModal').addEventListener('click', function(e){ if(e.target===this) pmCloseBuiltinModal(); });

function pmConfirmDelete(id, name) {
    var overlay = document.createElement('div');
    overlay.style.cssText='position:fixed;inset:0;z-index:999997;background:rgba(14,79,114,.45);backdrop-filter:blur(5px);display:flex;align-items:center;justify-content:center;padding:16px;';
    overlay.innerHTML='<div style="background:#fff;border-radius:20px;padding:32px 28px;max-width:420px;width:100%;box-shadow:0 30px 80px rgba(0,0,0,.25);text-align:center;">'
        +'<div style="width:56px;height:56px;border-radius:50%;background:#fef2f2;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;"><i class="bi bi-trash3" style="font-size:24px;color:#ef4444;"></i></div>'
        +'<h3 style="font-size:18px;font-weight:800;color:#0d1b2a;margin:0 0 8px;">Delete Page?</h3>'
        +'<p style="font-size:14px;color:#5a6a80;margin:0 0 24px;">Are you sure you want to delete <strong>"'+name+'"</strong>? This cannot be undone.</p>'
        +'<div style="display:flex;gap:12px;justify-content:center;">'
        +'<button onclick="this.closest(\'[style]\').remove()" style="padding:11px 24px;background:#f4f7fb;border:1.5px solid #e4eaf2;border-radius:12px;font-size:14px;font-weight:700;cursor:pointer;color:#0d1b2a;">Cancel</button>'
        +'<button id="pmConfirmDelBtn_'+id+'" style="padding:11px 24px;background:linear-gradient(135deg,#ef4444,#dc2626);border:none;border-radius:12px;font-size:14px;font-weight:700;cursor:pointer;color:#fff;">Yes, Delete</button>'
        +'</div></div>';
    document.body.appendChild(overlay);
    document.getElementById('pmConfirmDelBtn_'+id).addEventListener('click', function(){ overlay.remove(); document.getElementById('pmDelForm_'+id).submit(); });
    overlay.addEventListener('click', function(e){ if(e.target===this) this.remove(); });
}

if (window.history && window.history.replaceState) { window.history.replaceState({}, document.title, window.location.pathname); }

<?php if ($editPage): ?>pmEditPage(<?= $editPage['id'] ?>);<?php endif; ?>
</script>

<?php include __DIR__.'/../includes/admin_footer.php'; ?>