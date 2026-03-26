<?php
$sess        = requireLogin();
$pageTitle   = 'Menu Manager';
$currentPath = 'menu-manager';
$db          = getDB();
$msg = ''; $err = '';

$builtinUrls = ['/', '/about', '/contact'];

// ===== POST HANDLER WITH PRG =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save_item') {
        $id       = (int)($_POST['id'] ?? 0);
        $title    = trim($_POST['title'] ?? '');
        $url      = trim($_POST['url']   ?? '');
        $parentId = (int)($_POST['parent_id']   ?? 0);
        $order    = (int)($_POST['menu_order']  ?? 0);
        $target   = ($_POST['target'] ?? '_self') === '_blank' ? '_blank' : '_self';
        $active   = isset($_POST['is_active']) ? 1 : 0;

        if (!$title || !$url) {
            header('Location: /admin/menu-manager?err=' . urlencode('Title and URL are required.'));
            exit;
        }
        if ($id > 0) {
            $stmt = $db->prepare("UPDATE menu_items SET title=?,url=?,parent_id=?,menu_order=?,target=?,is_active=? WHERE id=?");
            $stmt->bind_param("ssiisii", $title, $url, $parentId, $order, $target, $active, $id);
        } else {
            $stmt = $db->prepare("INSERT INTO menu_items (title,url,parent_id,menu_order,target,is_active) VALUES(?,?,?,?,?,?)");
            $stmt->bind_param("ssiisi", $title, $url, $parentId, $order, $target, $active);
        }
        $stmt->execute();
        logActivity($sess['user_id'], 'menu_saved', "Menu: $title");
        header('Location: /admin/menu-manager?saved=1');
        exit;
    }

    if ($action === 'delete_item') {
        $id  = (int)($_POST['id'] ?? 0);
        $row = $db->query("SELECT url FROM menu_items WHERE id=$id")->fetch_assoc();
        if ($row && in_array($row['url'], $builtinUrls)) {
            header('Location: /admin/menu-manager?err=' . urlencode('Built-in items cannot be deleted. You can edit the title/URL only.'));
            exit;
        }
        if ($id > 0) {
            $db->query("DELETE FROM menu_items WHERE parent_id=$id");
            $db->query("DELETE FROM menu_items WHERE id=$id");
            logActivity($sess['user_id'], 'menu_deleted', "Menu ID: $id");
        }
        header('Location: /admin/menu-manager?saved=1&action=deleted');
        exit;
    }

    if ($action === 'toggle_item') {
        $id  = (int)($_POST['id'] ?? 0);
        $row = $db->query("SELECT url FROM menu_items WHERE id=$id")->fetch_assoc();
        if ($row && in_array($row['url'], $builtinUrls)) {
            header('Location: /admin/menu-manager?err=' . urlencode('Built-in items cannot be hidden.'));
            exit;
        }
        if ($id > 0) {
            $db->query("UPDATE menu_items SET is_active=NOT is_active WHERE id=$id");
        }
        header('Location: /admin/menu-manager?saved=1&action=toggled');
        exit;
    }

    if ($action === 'save_order') {
        $orders = $_POST['orders'] ?? [];
        foreach ($orders as $itemId => $ord) {
            $db->query("UPDATE menu_items SET menu_order=" . (int)$ord . " WHERE id=" . (int)$itemId);
        }
        echo json_encode(['success' => true]);
        exit;
    }

    header('Location: /admin/menu-manager');
    exit;
}

// ===== FLASH MESSAGES =====
// Single notification only — determined by action type
if (isset($_GET['saved'])) {
    $postAction = $_GET['action'] ?? '';
    if ($postAction === 'deleted')       $msg = 'Menu item deleted successfully.';
    elseif ($postAction === 'toggled')   $msg = 'Menu item visibility updated.';
    else                                 $msg = 'Menu item saved successfully.';
}
if (isset($_GET['err'])) $err = htmlspecialchars(urldecode($_GET['err']));

// ===== ENSURE BUILT-IN MENUS EXIST =====
$builtinDefaults = [
    ['Home',    '/',        1],
    ['About',   '/about',   2],
    ['Contact', '/contact', 3],
];
foreach ($builtinDefaults as $b) {
    $safeUrl = $db->real_escape_string($b[1]);
    if (!$db->query("SELECT id FROM menu_items WHERE url='$safeUrl'")->fetch_assoc()) {
        $stmt = $db->prepare("INSERT INTO menu_items (title,url,parent_id,menu_order,is_active) VALUES(?,?,0,?,1)");
        $stmt->bind_param("ssi", $b[0], $b[1], $b[2]);
        $stmt->execute();
    }
}

// ===== LOAD DATA =====
$allItems    = $db->query("SELECT * FROM menu_items ORDER BY parent_id ASC, menu_order ASC, id ASC")->fetch_all(MYSQLI_ASSOC);
$parentItems = array_values(array_filter($allItems, function($i){ return $i['parent_id'] == 0; }));

$allDbPages = $db->query("SELECT id,title,slug,page_type FROM pages WHERE is_active=1 ORDER BY title ASC")->fetch_all(MYSQLI_ASSOC);
$pagesList  = array_values(array_filter($allDbPages, function($p){ return $p['page_type'] !== 'tools'; }));
$toolsList  = array_values(array_filter($allDbPages, function($p){ return $p['page_type'] === 'tools'; }));

include __DIR__ . '/../includes/admin_header.php';
?>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>

<style>
/* ===== CSS VARIABLES ===== */
:root {
    --mm-yellow:  #FBA504;
    --mm-yd:      #e8940a;
    --mm-blue:    #25ABE1;
    --mm-navy:    #0e4f72;
    --mm-green:   #22c55e;
    --mm-red:     #ef4444;
    --mm-gray:    #f4f7fb;
    --mm-border:  #e4eaf0;
    --mm-shadow:  0 4px 24px rgba(14,79,114,0.08);
    --mm-shadow2: 0 8px 40px rgba(14,79,114,0.13);
}

/* ===== PAGE HEADER ===== */
.mm-header {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 24px; flex-wrap: wrap; gap: 12px;
}
.mm-header-left h1 {
    font-size: 22px; font-weight: 900; color: var(--mm-navy);
    display: flex; align-items: center; gap: 10px; margin: 0;
}
.mm-breadcrumb {
    display: flex; align-items: center; gap: 6px;
    font-size: 12px; color: #6c757d; margin-top: 5px;
}
.mm-breadcrumb a { color: var(--mm-blue); text-decoration: none; }

/* ===== MAIN LAYOUT — desktop: left form + right structure ===== */
.mm-layout {
    display: grid;
    grid-template-columns: 400px 1fr;
    gap: 22px;
    align-items: start;
}

/* ===== CARD BASE ===== */
.mm-card {
    background: #fff; border-radius: 18px;
    border: 1px solid var(--mm-border); box-shadow: var(--mm-shadow); overflow: hidden;
}
.mm-card-header {
    padding: 16px 22px; border-bottom: 1px solid #f0f4f8;
    display: flex; align-items: center; justify-content: space-between;
    background: linear-gradient(135deg,#fafcff 0%,#fff 100%);
    flex-wrap: wrap; gap: 8px;
}
.mm-card-title {
    font-size: 14px; font-weight: 900; color: var(--mm-navy);
    display: flex; align-items: center; gap: 9px; margin: 0;
}
.mm-card-title-icon {
    width: 32px; height: 32px; border-radius: 9px;
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; flex-shrink: 0;
}
.mm-card-body { padding: 22px; }

/* ===== FORM STYLES ===== */
.mm-form-group { margin-bottom: 16px; }
.mm-label {
    display: block; font-size: 11px; font-weight: 800;
    text-transform: uppercase; letter-spacing: 0.6px;
    color: var(--mm-navy); margin-bottom: 6px;
}
.mm-label span { color: var(--mm-red); }
.mm-input {
    width: 100%; padding: 10px 13px; border: 1.5px solid var(--mm-border);
    border-radius: 10px; font-size: 13px; outline: none; background: #fafcff;
    color: #1a1a2e; transition: border 0.2s, box-shadow 0.2s;
    font-family: inherit; box-sizing: border-box;
}
.mm-input:focus {
    border-color: var(--mm-blue); background: #fff;
    box-shadow: 0 0 0 3px rgba(37,171,225,0.1);
}
.mm-input.mono { font-family: 'Courier New', monospace; font-weight: 700; }
.mm-select {
    width: 100%; padding: 10px 34px 10px 13px;
    border: 1.5px solid var(--mm-border); border-radius: 10px;
    font-size: 12px; outline: none; background: #fafcff;
    color: #1a1a2e; transition: border 0.2s; font-family: inherit;
    cursor: pointer; box-sizing: border-box; appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236c757d' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat; background-position: right 12px center;
}
.mm-select:focus { border-color: var(--mm-blue); box-shadow: 0 0 0 3px rgba(37,171,225,0.1); }
.mm-form-hint {
    font-size: 11px; color: #8a94a6; margin-top: 5px;
    display: flex; align-items: center; gap: 4px;
}
.mm-quick-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.mm-quick-label {
    font-size: 10px; font-weight: 800; text-transform: uppercase;
    letter-spacing: 0.5px; margin-bottom: 5px;
    display: flex; align-items: center; gap: 4px;
}
.mm-check-wrap {
    display: flex; align-items: center; gap: 10px; padding: 11px 13px;
    background: var(--mm-gray); border-radius: 10px; border: 1.5px solid var(--mm-border);
    cursor: pointer; transition: border 0.2s;
}
.mm-check-wrap:hover { border-color: var(--mm-blue); }
.mm-check-wrap input { width: 16px; height: 16px; accent-color: var(--mm-blue); cursor: pointer; margin: 0; }
.mm-check-wrap span { font-size: 13px; font-weight: 600; color: #1a1a2e; }

/* ===== FORM BUTTONS ===== */
.mm-btn-save {
    display: inline-flex; align-items: center; gap: 7px; padding: 11px 22px;
    background: linear-gradient(135deg,var(--mm-yellow),var(--mm-yd)); color: #fff;
    border: none; border-radius: 10px; font-size: 13px; font-weight: 800;
    cursor: pointer; transition: all 0.22s; box-shadow: 0 4px 14px rgba(251,165,4,0.3);
}
.mm-btn-save:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(251,165,4,0.4); filter: brightness(1.05); }
.mm-btn-reset {
    display: inline-flex; align-items: center; gap: 7px; padding: 11px 18px;
    background: var(--mm-gray); color: #6c757d; border: 1.5px solid var(--mm-border);
    border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; transition: all 0.2s;
}
.mm-btn-reset:hover { background: #e8edf4; color: #1a1a2e; border-color: #c8d0dc; }

/* ===== INFO CARD ===== */
.mm-info-card {
    background: linear-gradient(135deg,#f0f8ff,#fafcff); border-radius: 14px;
    border: 1.5px solid #d4eaf7; padding: 16px 18px; margin-top: 14px;
}
.mm-info-title {
    font-size: 11px; font-weight: 900; color: var(--mm-navy);
    text-transform: uppercase; letter-spacing: 0.5px;
    display: flex; align-items: center; gap: 7px; margin-bottom: 12px;
}
.mm-info-row {
    display: flex; align-items: flex-start; gap: 10px; padding: 6px 0;
    border-bottom: 1px solid #e4eef8; font-size: 12px; color: #4a5568; line-height: 1.5;
}
.mm-info-row:last-child { border-bottom: none; }
.mm-info-dot {
    width: 22px; height: 22px; border-radius: 7px;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; flex-shrink: 0; margin-top: 1px;
}

/* ===== STRUCTURE HEADER CONTROLS ===== */
.mm-preview-btn {
    display: inline-flex; align-items: center; gap: 5px; padding: 5px 12px;
    background: var(--mm-gray); color: var(--mm-navy); border: 1.5px solid var(--mm-border);
    border-radius: 8px; font-size: 12px; font-weight: 700; text-decoration: none; transition: all 0.2s;
}
.mm-preview-btn:hover { background: var(--mm-blue); color: #fff; border-color: var(--mm-blue); }
.mm-count-badge {
    background: rgba(37,171,225,0.1); color: var(--mm-blue);
    border: 1px solid rgba(37,171,225,0.2); font-size: 11px; font-weight: 800;
    padding: 2px 9px; border-radius: 50px;
}
.mm-drag-hint {
    font-size: 11px; color: #8a94a6; display: flex; align-items: center; gap: 5px;
    background: var(--mm-gray); padding: 4px 9px; border-radius: 7px; border: 1px solid var(--mm-border);
}

/* ===== Add Menu Item button (used in structure header) ===== */
.btn-mm-add {
    display: inline-flex; align-items: center; gap: 7px; padding: 8px 16px;
    background: linear-gradient(135deg,var(--mm-yellow),var(--mm-yd)); color: #fff;
    border: none; border-radius: 10px; font-size: 12px; font-weight: 800;
    cursor: pointer; transition: all 0.25s; box-shadow: 0 3px 12px rgba(251,165,4,0.3);
    text-decoration: none; white-space: nowrap;
}
.btn-mm-add:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(251,165,4,0.4); filter: brightness(1.05); }

/* ===== Add Menu Item button — HIDDEN on desktop/tablet, small on mobile only ===== */
.btn-mm-add-header { display: none; }
.btn-mm-add-structure { display: none; }

/* ===== MENU ITEM CARD ===== */
.mm-item-card {
    border-radius: 13px; padding: 0; border: 1px solid #edf2f7; background: #fff;
    transition: all 0.22s; overflow: hidden; cursor: default;
    box-shadow: 0 1px 5px rgba(14,79,114,0.05);
}
.mm-item-card:hover { box-shadow: 0 4px 16px rgba(14,79,114,0.09); border-color: #dde5ef; transform: translateY(-1px); }
.mm-item-card.inactive { background: #f9fafb; opacity: 0.85; }
.mm-item-stripe { height: 3px; width: 100%; }
.mm-item-body { padding: 12px 15px; }
.mm-item-row { display: flex; align-items: center; gap: 10px; }
.mm-drag-handle { color: #c8d0dc; cursor: grab; font-size: 16px; padding: 3px; transition: color 0.2s; flex-shrink: 0; }
.mm-drag-handle:hover { color: var(--mm-blue); }
.mm-item-title {
    font-size: 13px; font-weight: 800; color: #1a1a2e;
    display: flex; align-items: center; gap: 6px; flex-wrap: wrap; line-height: 1.3;
}
.mm-item-url { font-size: 11px; color: #8a94a6; margin-top: 3px; display: flex; align-items: center; gap: 4px; }
.mm-url-code {
    background: #f0f4f8; color: #4a5568; padding: 1px 6px; border-radius: 5px;
    font-family: 'Courier New',monospace; font-size: 10px; font-weight: 700; border: 1px solid #e4eaf0;
}
.mm-badge { font-size: 10px; font-weight: 800; padding: 2px 8px; border-radius: 50px; white-space: nowrap; letter-spacing: 0.3px; }
.mm-badge-builtin  { background: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; }
.mm-badge-editable { background: #fff8e1; color: #f57f17; border: 1px solid #ffe082; }
.mm-badge-hidden   { background: #fde8e8; color: #c62828; border: 1px solid #ffcdd2; }
.mm-badge-sub      { background: rgba(37,171,225,0.1); color: var(--mm-blue); border: 1px solid rgba(37,171,225,0.2); }
.mm-btn-action {
    display: inline-flex; align-items: center; justify-content: center;
    width: 30px; height: 30px; border-radius: 8px; border: 1.5px solid;
    font-size: 12px; cursor: pointer; transition: all 0.18s; flex-shrink: 0; background: transparent;
}
.mm-btn-edit   { color: var(--mm-yellow); border-color: rgba(251,165,4,0.3); background: rgba(251,165,4,0.06); }
.mm-btn-edit:hover { background: var(--mm-yellow); color: #fff; border-color: var(--mm-yellow); }
.mm-btn-toggle-hide { color: #6c757d; border-color: rgba(108,117,125,0.3); background: rgba(108,117,125,0.05); }
.mm-btn-toggle-hide:hover { background: #6c757d; color: #fff; border-color: #6c757d; }
.mm-btn-toggle-show { color: var(--mm-green); border-color: rgba(34,197,94,0.3); background: rgba(34,197,94,0.06); }
.mm-btn-toggle-show:hover { background: var(--mm-green); color: #fff; border-color: var(--mm-green); }
.mm-btn-delete { color: var(--mm-red); border-color: rgba(239,68,68,0.3); background: rgba(239,68,68,0.06); }
.mm-btn-delete:hover { background: var(--mm-red); color: #fff; border-color: var(--mm-red); }
.mm-lock-icon {
    width: 28px; height: 28px; border-radius: 8px; background: rgba(34,197,94,0.1);
    color: var(--mm-green); display: flex; align-items: center; justify-content: center;
    font-size: 12px; flex-shrink: 0;
}
.mm-toggle-pill {
    display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px 4px 6px;
    border-radius: 50px; font-size: 11px; font-weight: 800; cursor: pointer; border: 1.5px solid;
    transition: all 0.2s; white-space: nowrap;
}
.mm-toggle-pill.active   { background: rgba(34,197,94,0.1); color: #166534; border-color: rgba(34,197,94,0.35); }
.mm-toggle-pill.active:hover { background: var(--mm-green); color: #fff; border-color: var(--mm-green); }
.mm-toggle-pill.inactive { background: rgba(239,68,68,0.08); color: #991b1b; border-color: rgba(239,68,68,0.3); }
.mm-toggle-pill.inactive:hover { background: var(--mm-red); color: #fff; border-color: var(--mm-red); }
.mm-toggle-pill .pill-dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }
.mm-toggle-pill.active .pill-dot   { background: var(--mm-green); }
.mm-toggle-pill.inactive .pill-dot { background: var(--mm-red); }

/* Sub-items */
.mm-subitems { margin: 8px 14px 12px; padding: 8px 0 0; border-top: 1px dashed #e0eaf4; display: flex; flex-direction: column; gap: 6px; }
.mm-subitem { display: flex; align-items: center; gap: 8px; padding: 7px 11px; background: #f4f8fc; border-radius: 9px; border: 1px solid #e4eef8; transition: background 0.15s; }
.mm-subitem:hover { background: #e8f3fb; }
.mm-subitem-arrow { color: var(--mm-blue); font-size: 12px; flex-shrink: 0; }
.mm-subitem-title { font-size: 12px; font-weight: 700; color: #1a1a2e; }
.mm-subitem-url-code { background: #e8f0f8; color: #4a5568; padding: 1px 6px; border-radius: 4px; font-family: 'Courier New',monospace; font-size: 10px; font-weight: 700; }

/* Empty state */
.mm-empty { text-align: center; padding: 50px 20px; color: #6c757d; }
.mm-empty-icon { width: 64px; height: 64px; border-radius: 18px; background: var(--mm-gray); display: flex; align-items: center; justify-content: center; font-size: 26px; margin: 0 auto 14px; color: #aab4c4; }
.mm-empty p { font-size: 14px; font-weight: 700; color: #4a5568; margin: 0 0 6px; }
.mm-empty span { font-size: 12px; color: #aab4c4; }

/* Sortable ghost */
.mm-sortable-ghost { opacity: 0.35; background: #e8f6fd !important; border: 2px dashed var(--mm-blue) !important; border-radius: 13px; }

/* ===== CUSTOM CONFIRM DIALOG ===== */
.mm-confirm-overlay {
    position: fixed; inset: 0; background: rgba(14,79,114,0.5); backdrop-filter: blur(4px);
    z-index: 99999; display: none; align-items: center; justify-content: center; padding: 20px;
}
.mm-confirm-overlay.show { display: flex; }
.mm-confirm-box { background: #fff; border-radius: 18px; width: 100%; max-width: 360px; box-shadow: 0 24px 64px rgba(0,0,0,0.18); animation: mmConfIn 0.25s cubic-bezier(0.34,1.56,0.64,1); overflow: hidden; }
@keyframes mmConfIn { from{opacity:0;transform:scale(0.9) translateY(20px)} to{opacity:1;transform:scale(1) translateY(0)} }
.mm-confirm-body { padding: 26px 22px 18px; text-align: center; }
.mm-confirm-icon { width: 56px; height: 56px; border-radius: 50%; background: rgba(239,68,68,0.1); color: var(--mm-red); display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 12px; }
.mm-confirm-title { font-size: 15px; font-weight: 900; color: #1a1a2e; margin-bottom: 6px; }
.mm-confirm-name { font-size: 13px; color: #6c757d; line-height: 1.5; }
.mm-confirm-name strong { color: #1a1a2e; }
.mm-confirm-actions { padding: 14px 18px; border-top: 1px solid #f0f4f8; display: flex; gap: 10px; background: #fafcff; }
.mm-conf-yes { flex: 1; padding: 11px; border: none; border-radius: 10px; font-size: 13px; font-weight: 800; cursor: pointer; background: var(--mm-red); color: #fff; transition: opacity 0.2s; }
.mm-conf-yes:hover { opacity: 0.88; }
.mm-conf-no { padding: 11px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; background: #f4f7fb; color: #6c757d; border: 1.5px solid var(--mm-border); transition: all 0.2s; }
.mm-conf-no:hover { background: #e8edf4; color: #1a1a2e; }

/* ===== ADD MENU ITEM MODAL (for all devices) ===== */
.mm-modal-overlay {
    position: fixed; inset: 0; background: rgba(14,79,114,0.52); backdrop-filter: blur(5px);
    z-index: 99998; display: none; align-items: center; justify-content: center; padding: 16px;
}
.mm-modal-overlay.open { display: flex; }
.mm-modal-box {
    background: #fff; border-radius: 20px; width: 100%; max-width: 520px;
    max-height: 90vh; overflow-y: auto; box-shadow: 0 28px 80px rgba(0,0,0,0.22);
    animation: mmModalIn 0.26s cubic-bezier(0.34,1.36,0.64,1);
}
@keyframes mmModalIn { from{opacity:0;transform:translateY(28px) scale(0.96)} to{opacity:1;transform:translateY(0) scale(1)} }
.mm-modal-header {
    padding: 18px 22px 14px; border-bottom: 1px solid #f0f4f8;
    display: flex; align-items: center; justify-content: space-between;
    position: sticky; top: 0; background: #fff; border-radius: 20px 20px 0 0; z-index: 2;
}
.mm-modal-title { font-size: 15px; font-weight: 900; color: var(--mm-navy); display: flex; align-items: center; gap: 9px; }
.mm-modal-title-icon { width: 32px; height: 32px; border-radius: 9px; background: rgba(251,165,4,0.12); color: var(--mm-yellow); display: flex; align-items: center; justify-content: center; font-size: 14px; }
.mm-modal-close { width: 30px; height: 30px; border-radius: 8px; border: 1.5px solid var(--mm-border); background: #f4f7fb; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 14px; color: #6c757d; transition: all 0.18s; }
.mm-modal-close:hover { background: var(--mm-red); color: #fff; border-color: var(--mm-red); }
.mm-modal-body { padding: 20px 22px; }
.mm-modal-footer { padding: 14px 22px; border-top: 1px solid #f0f4f8; display: flex; gap: 10px; background: #fafcff; border-radius: 0 0 20px 20px; }

/* ===== RESPONSIVE ===== */
/* Tablet ≤1100px */
@media (max-width: 1100px) {
    .mm-layout { grid-template-columns: 340px 1fr; gap: 16px; }
}

/* Tablet ≤991px — stack columns, form first */
@media (max-width: 991px) {
    .mm-layout { grid-template-columns: 1fr; }
    .mm-quick-grid { grid-template-columns: 1fr 1fr; }
}

/* Mobile ≤767px — structure FIRST, form in modal, ONE small Add button in page header */
@media (max-width: 767px) {
    /* Page header: title + button side by side */
    .mm-header { flex-direction: row; align-items: center; justify-content: space-between; flex-wrap: nowrap; gap: 10px; }
    /* Show ONLY the page header Add button on mobile — small compact size */
    .btn-mm-add-header {
        display: inline-flex;
        padding: 7px 12px;
        font-size: 11px;
        gap: 5px;
        flex-shrink: 0;
    }
    /* Use flex so CSS order property works to swap columns */
    .mm-layout { grid-template-columns: 1fr; display: flex; flex-direction: column; }
    .mm-col-left  { order: 2; }  /* form + info go BELOW structure */
    .mm-col-right { order: 1; }  /* structure goes ON TOP */
    /* Hide the desktop inline form on mobile — form is in popup modal */
    .mm-desktop-form { display: none; }
    .mm-info-card { display: block; margin-top: 0; }
    .mm-card-header { flex-wrap: wrap; gap: 8px; }
    .mm-card-body { padding: 16px; }
    .mm-btn-action { width: 28px; height: 28px; font-size: 11px; }
    .mm-toggle-pill { font-size: 10px; padding: 3px 8px 3px 5px; }
    .mm-item-body { padding: 10px 12px; }
    .mm-quick-grid { grid-template-columns: 1fr; gap: 8px; }
}

@media (max-width: 480px) {
    .mm-modal-box { border-radius: 16px; max-height: 95vh; }
    .mm-modal-header { padding: 14px 16px 12px; border-radius: 16px 16px 0 0; }
    .mm-modal-body { padding: 16px; }
    .mm-modal-footer { padding: 12px 16px; border-radius: 0 0 16px 16px; }
    .mm-item-title { font-size: 12px; }
    .mm-badge { font-size: 9px; padding: 1px 6px; }
}
</style>

<?php
// Single toast notification — content-specific message
$flashMsg  = '';
$flashType = 'success';
if ($msg) { $flashMsg = $msg; }
elseif ($err) { $flashMsg = $err; $flashType = 'error'; }
?>
<?php if ($flashMsg): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Single notification — no browser popup
    showToast(<?= json_encode($flashMsg) ?>, <?= json_encode($flashType) ?>);
    // Clean URL so browser refresh does NOT re-trigger toast
    history.replaceState(null, '', '/admin/menu-manager');
});
</script>
<?php endif; ?>

<!-- ===== CUSTOM CONFIRM DIALOG ===== -->
<div class="mm-confirm-overlay" id="mmConfirmOverlay">
    <div class="mm-confirm-box">
        <div class="mm-confirm-body">
            <div class="mm-confirm-icon"><i class="bi bi-trash3-fill"></i></div>
            <div class="mm-confirm-title">Delete Menu Item?</div>
            <div class="mm-confirm-name">Delete <strong id="mmConfirmName">this item</strong>? All its sub-menus will also be removed. This cannot be undone.</div>
        </div>
        <div class="mm-confirm-actions">
            <button class="mm-conf-yes" id="mmConfirmYes"><i class="bi bi-trash3-fill"></i> Yes, Delete</button>
            <button class="mm-conf-no" onclick="mmConfirmClose()">Cancel</button>
        </div>
    </div>
</div>

<!-- ===== ADD MENU ITEM MODAL (used on mobile AND desktop) ===== -->
<div class="mm-modal-overlay" id="mmAddModal">
    <div class="mm-modal-box">
        <div class="mm-modal-header">
            <div class="mm-modal-title">
                <div class="mm-modal-title-icon"><i class="bi bi-plus-circle-fill" id="modalHeadIcon"></i></div>
                <span id="modalHeadText">Add Menu Item</span>
            </div>
            <button class="mm-modal-close" onclick="closeModal()" title="Close"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="mm-modal-body">
            <form method="POST" id="menuFormModal">
                <input type="hidden" name="action" value="save_item">
                <input type="hidden" name="id" id="modalItemId" value="0">

                <!-- Title -->
                <div class="mm-form-group">
                    <label class="mm-label">Menu Title <span>*</span></label>
                    <input type="text" name="title" id="modalItemTitle" class="mm-input" required placeholder="e.g. About Us">
                </div>

                <!-- Quick Select -->
                <div class="mm-form-group">
                    <label class="mm-label">Quick Select URL</label>
                    <div class="mm-quick-grid">
                        <div>
                            <div class="mm-quick-label" style="color:var(--mm-green);"><i class="bi bi-file-earmark-text"></i> Pages</div>
                            <select id="modalPageQuickSelect" class="mm-select" onchange="modalQuickSelectPage(this)">
                                <option value="">-- Select Page --</option>
                                <option value="/" data-title="Home">Home</option>
                                <option value="/about" data-title="About">About</option>
                                <option value="/contact" data-title="Contact">Contact</option>
                                <?php foreach ($pagesList as $pg): ?>
                                <option value="/<?= htmlspecialchars($pg['slug']) ?>" data-title="<?= htmlspecialchars($pg['title']) ?>"><?= htmlspecialchars($pg['title']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <div class="mm-quick-label" style="color:var(--mm-yellow);"><i class="bi bi-tools"></i> Tools</div>
                            <select id="modalToolsQuickSelect" class="mm-select" onchange="modalQuickSelectTools(this)">
                                <option value="">-- Select Tool --</option>
                                <?php foreach ($toolsList as $tl): ?>
                                <option value="/<?= htmlspecialchars($tl['slug']) ?>" data-title="<?= htmlspecialchars($tl['title']) ?>"><?= htmlspecialchars($tl['title']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mm-form-hint"><i class="bi bi-info-circle"></i> Select to auto-fill URL and Title</div>
                </div>

                <!-- URL -->
                <div class="mm-form-group">
                    <label class="mm-label">URL <span>*</span></label>
                    <input type="text" name="url" id="modalItemUrl" class="mm-input mono" required placeholder="/page-slug or https://...">
                </div>

                <!-- Parent Menu -->
                <div class="mm-form-group">
                    <label class="mm-label">Parent Menu <span style="color:#8a94a6;font-weight:500;text-transform:none;letter-spacing:0;font-size:10px;">— for dropdown sub-menu</span></label>
                    <select name="parent_id" id="modalItemParent" class="mm-select">
                        <option value="0">— Top Level (Main Navbar) —</option>
                        <?php foreach ($parentItems as $pi): ?>
                        <option value="<?= $pi['id'] ?>"><?= htmlspecialchars($pi['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Sort Order + Open In -->
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div class="mm-form-group" style="margin-bottom:0;">
                        <label class="mm-label">Sort Order</label>
                        <input type="number" name="menu_order" id="modalItemOrder" class="mm-input" value="0" min="0">
                    </div>
                    <div class="mm-form-group" style="margin-bottom:0;">
                        <label class="mm-label">Open In</label>
                        <select name="target" id="modalItemTarget" class="mm-select">
                            <option value="_self">Same Tab</option>
                            <option value="_blank">New Tab</option>
                        </select>
                    </div>
                </div>

                <!-- Active Checkbox -->
                <div class="mm-form-group" style="margin-top:16px;">
                    <label class="mm-check-wrap">
                        <input type="checkbox" name="is_active" id="modalItemActive" value="1" checked>
                        <span>Active — visible in navigation menu</span>
                    </label>
                </div>
            </form>
        </div>
        <div class="mm-modal-footer">
            <button type="submit" form="menuFormModal" class="mm-btn-save" style="flex:1;">
                <i class="bi bi-save-fill"></i> Save Menu Item
            </button>
            <button type="button" class="mm-btn-reset" onclick="resetModal()">
                <i class="bi bi-arrow-counterclockwise"></i> Reset
            </button>
        </div>
    </div>
</div>

<!-- ===== PAGE HEADER ===== -->
<div class="mm-header">
    <div class="mm-header-left">
        <h1>
            <i class="bi bi-list-check" style="color:var(--mm-yellow)"></i>
            Menu Manager
        </h1>
        <div class="mm-breadcrumb">
            <a href="/admin/dashboard">Dashboard</a>
            <i class="bi bi-chevron-right" style="font-size:10px"></i>
            Menu Manager
        </div>
    </div>
    <!-- Add button: visible on desktop/tablet, hidden on mobile via CSS -->
    <button class="btn-mm-add btn-mm-add-header" onclick="openModal()">
        <i class="bi bi-plus-circle-fill"></i> Add Menu Item
    </button>
</div>

<!-- ===== MAIN LAYOUT ===== -->
<div class="mm-layout">

<!-- ========== LEFT COLUMN: Desktop form + Info ========== -->
<div class="mm-col-left">

    <!-- Desktop/Tablet: inline form card (hidden on mobile) -->
    <div class="mm-card mm-desktop-form">
        <div class="mm-card-header">
            <div class="mm-card-title">
                <div class="mm-card-title-icon" style="background:rgba(251,165,4,0.12);color:var(--mm-yellow);">
                    <i class="bi bi-plus-circle-fill" id="formHeadIcon"></i>
                </div>
                <span id="formHeadText">Add Menu Item</span>
            </div>
        </div>
        <div class="mm-card-body">
            <form method="POST" id="menuForm">
                <input type="hidden" name="action" value="save_item">
                <input type="hidden" name="id" id="itemId" value="0">
                <div class="mm-form-group">
                    <label class="mm-label">Menu Title <span>*</span></label>
                    <input type="text" name="title" id="itemTitle" class="mm-input" required placeholder="e.g. About Us">
                </div>
                <div class="mm-form-group">
                    <label class="mm-label">Quick Select URL</label>
                    <div class="mm-quick-grid">
                        <div>
                            <div class="mm-quick-label" style="color:var(--mm-green);"><i class="bi bi-file-earmark-text"></i> Pages</div>
                            <select id="pageQuickSelect" class="mm-select" onchange="quickSelectPage(this)">
                                <option value="">-- Select Page --</option>
                                <option value="/" data-title="Home">Home</option>
                                <option value="/about" data-title="About">About</option>
                                <option value="/contact" data-title="Contact">Contact</option>
                                <?php foreach ($pagesList as $pg): ?>
                                <option value="/<?= htmlspecialchars($pg['slug']) ?>" data-title="<?= htmlspecialchars($pg['title']) ?>"><?= htmlspecialchars($pg['title']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <div class="mm-quick-label" style="color:var(--mm-yellow);"><i class="bi bi-tools"></i> Tools</div>
                            <select id="toolsQuickSelect" class="mm-select" onchange="quickSelectTools(this)">
                                <option value="">-- Select Tool --</option>
                                <?php foreach ($toolsList as $tl): ?>
                                <option value="/<?= htmlspecialchars($tl['slug']) ?>" data-title="<?= htmlspecialchars($tl['title']) ?>"><?= htmlspecialchars($tl['title']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mm-form-hint"><i class="bi bi-info-circle"></i> Select to auto-fill URL and Title below</div>
                </div>
                <div class="mm-form-group">
                    <label class="mm-label">URL <span>*</span></label>
                    <input type="text" name="url" id="itemUrl" class="mm-input mono" required placeholder="/page-slug or https://...">
                </div>
                <div class="mm-form-group">
                    <label class="mm-label">Parent Menu <span style="color:#8a94a6;font-weight:500;text-transform:none;letter-spacing:0;font-size:10px;">— for dropdown sub-menu</span></label>
                    <select name="parent_id" id="itemParent" class="mm-select">
                        <option value="0">— Top Level (Main Navbar) —</option>
                        <?php foreach ($parentItems as $pi): ?>
                        <option value="<?= $pi['id'] ?>"><?= htmlspecialchars($pi['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div class="mm-form-group" style="margin-bottom:0;">
                        <label class="mm-label">Sort Order</label>
                        <input type="number" name="menu_order" id="itemOrder" class="mm-input" value="0" min="0">
                    </div>
                    <div class="mm-form-group" style="margin-bottom:0;">
                        <label class="mm-label">Open In</label>
                        <select name="target" id="itemTarget" class="mm-select">
                            <option value="_self">Same Tab</option>
                            <option value="_blank">New Tab</option>
                        </select>
                    </div>
                </div>
                <div class="mm-form-group" style="margin-top:16px;">
                    <label class="mm-check-wrap">
                        <input type="checkbox" name="is_active" id="itemActive" value="1" checked>
                        <span>Active — visible in navigation menu</span>
                    </label>
                </div>
                <div style="display:flex;gap:10px;margin-top:4px;">
                    <button type="submit" class="mm-btn-save"><i class="bi bi-save-fill"></i> Save</button>
                    <button type="button" class="mm-btn-reset" onclick="resetForm()"><i class="bi bi-arrow-counterclockwise"></i> Reset</button>
                </div>
            </form>
        </div>
    </div>

    <!-- HOW IT WORKS — always visible -->
    <div class="mm-info-card">
        <div class="mm-info-title">
            <i class="bi bi-info-circle-fill" style="color:var(--mm-blue);font-size:14px;"></i>
            How It Works
        </div>
        <div class="mm-info-row">
            <div class="mm-info-dot" style="background:rgba(37,171,225,0.1);color:var(--mm-blue);"><i class="bi bi-layout-text-sidebar"></i></div>
            <div><strong>Top Level:</strong> No parent selected = main navbar item</div>
        </div>
        <div class="mm-info-row">
            <div class="mm-info-dot" style="background:rgba(139,92,246,0.1);color:#8b5cf6;"><i class="bi bi-caret-right-fill"></i></div>
            <div><strong>Dropdown:</strong> Select a parent = sub-menu item</div>
        </div>
        <div class="mm-info-row">
            <div class="mm-info-dot" style="background:rgba(34,197,94,0.1);color:var(--mm-green);"><i class="bi bi-lock-fill"></i></div>
            <div><strong>Built-in:</strong> Home/About/Contact — editable, not deletable</div>
        </div>
        <div class="mm-info-row">
            <div class="mm-info-dot" style="background:rgba(251,165,4,0.12);color:var(--mm-yellow);"><i class="bi bi-lightning-fill"></i></div>
            <div><strong>Quick Select:</strong> Auto-fills URL + Title from Pages/Tools</div>
        </div>
        <div class="mm-info-row" style="border-bottom:none;">
            <div class="mm-info-dot" style="background:rgba(14,79,114,0.08);color:var(--mm-navy);"><i class="bi bi-grip-vertical"></i></div>
            <div><strong>Drag &amp; Drop:</strong> Reorder items in Menu Structure panel</div>
        </div>
    </div>

</div><!-- end left column -->

<!-- ========== RIGHT COLUMN: Menu Structure ========== -->
<div class="mm-col-right">
    <div class="mm-card">
        <div class="mm-card-header">
            <div class="mm-card-title">
                <div class="mm-card-title-icon" style="background:rgba(37,171,225,0.1);color:var(--mm-blue);">
                    <i class="bi bi-list-check"></i>
                </div>
                Menu Structure
                <span class="mm-count-badge"><?= count($allItems) ?> items</span>
            </div>
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <span class="mm-drag-hint">
                    <i class="bi bi-grip-vertical"></i> Drag to reorder
                </span>
                <a href="/" target="_blank" class="mm-preview-btn">
                    <i class="bi bi-eye"></i> Preview
                </a>
            </div>
        </div>
        <div class="mm-card-body">
            <div id="menuSortable" style="display:flex;flex-direction:column;gap:10px;">
                <?php foreach ($parentItems as $parent):
                    $isBuiltin   = in_array($parent['url'], $builtinUrls);
                    $kids        = array_values(array_filter($allItems, function($i) use ($parent){ return $i['parent_id'] == $parent['id']; }));
                    $stripeColor = $isBuiltin ? 'var(--mm-green)' : ($parent['is_active'] ? 'var(--mm-blue)' : '#cbd5e1');
                    $cardClass   = 'mm-item-card' . ($isBuiltin ? ' builtin' : '') . (!$parent['is_active'] ? ' inactive' : '');
                ?>
                <div class="<?= $cardClass ?>" data-id="<?= $parent['id'] ?>">
                    <div class="mm-item-stripe" style="background:<?= $stripeColor ?>;"></div>
                    <div class="mm-item-body">
                        <div class="mm-item-row">
                            <?php if (!$isBuiltin): ?>
                            <span class="sort-handle mm-drag-handle" title="Drag to reorder"><i class="bi bi-grip-vertical"></i></span>
                            <?php else: ?>
                            <div class="mm-lock-icon" title="Built-in — editable but not deletable"><i class="bi bi-lock-fill"></i></div>
                            <?php endif; ?>
                            <div style="flex:1;min-width:0;">
                                <div class="mm-item-title">
                                    <?= htmlspecialchars($parent['title']) ?>
                                    <?php if ($isBuiltin): ?><span class="mm-badge mm-badge-builtin">BUILT-IN</span><span class="mm-badge mm-badge-editable">Editable</span><?php endif; ?>
                                    <?php if (!$parent['is_active']): ?><span class="mm-badge mm-badge-hidden">HIDDEN</span><?php endif; ?>
                                    <?php if (!empty($kids)): ?><span class="mm-badge mm-badge-sub"><i class="bi bi-diagram-2" style="font-size:9px;"></i> <?= count($kids) ?> sub</span><?php endif; ?>
                                </div>
                                <div class="mm-item-url">
                                    <i class="bi bi-link-45deg" style="font-size:10px;"></i>
                                    <span class="mm-url-code"><?= htmlspecialchars($parent['url']) ?></span>
                                    <?php if ($parent['target'] === '_blank'): ?><span style="font-size:10px;color:#aab4c4;"><i class="bi bi-box-arrow-up-right"></i></span><?php endif; ?>
                                </div>
                            </div>
                            <div style="display:flex;gap:5px;flex-shrink:0;flex-wrap:wrap;">
                                <button class="mm-btn-action mm-btn-edit" onclick="editItem(<?= $parent['id'] ?>)" title="Edit"><i class="bi bi-pencil"></i></button>
                                <?php if (!$isBuiltin): ?>
                                <form method="POST" id="toggleForm_<?= $parent['id'] ?>" style="display:none;">
                                    <input type="hidden" name="action" value="toggle_item">
                                    <input type="hidden" name="id" value="<?= $parent['id'] ?>">
                                </form>
                                <button type="button" class="mm-toggle-pill <?= $parent['is_active'] ? 'active' : 'inactive' ?>" onclick="document.getElementById('toggleForm_<?= $parent['id'] ?>').submit()" title="<?= $parent['is_active'] ? 'Click to Deactivate' : 'Click to Activate' ?>">
                                    <span class="pill-dot"></span>
                                    <?= $parent['is_active'] ? 'Active' : 'Inactive' ?>
                                </button>
                                <form method="POST" id="delForm_<?= $parent['id'] ?>" style="display:none;">
                                    <input type="hidden" name="action" value="delete_item">
                                    <input type="hidden" name="id" value="<?= $parent['id'] ?>">
                                </form>
                                <button type="button" class="mm-btn-action mm-btn-delete mm-js-confirm-delete" data-name="<?= htmlspecialchars($parent['title']) ?>" data-form="delForm_<?= $parent['id'] ?>" title="Delete"><i class="bi bi-trash3"></i></button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php if (!empty($kids)): ?>
                    <div class="mm-subitems">
                        <?php foreach ($kids as $kid): ?>
                        <div class="mm-subitem">
                            <span class="mm-subitem-arrow">└</span>
                            <div style="flex:1;min-width:0;">
                                <span class="mm-subitem-title"><?= htmlspecialchars($kid['title']) ?></span>
                                <span class="mm-subitem-url-code"><?= htmlspecialchars($kid['url']) ?></span>
                            </div>
                            <button class="mm-btn-action mm-btn-edit" onclick="editItem(<?= $kid['id'] ?>)" title="Edit"><i class="bi bi-pencil"></i></button>
                            <form method="POST" id="delForm_<?= $kid['id'] ?>" style="display:none;">
                                <input type="hidden" name="action" value="delete_item">
                                <input type="hidden" name="id" value="<?= $kid['id'] ?>">
                            </form>
                            <button type="button" class="mm-btn-action mm-btn-delete mm-js-confirm-delete" data-name="<?= htmlspecialchars($kid['title']) ?>" data-form="delForm_<?= $kid['id'] ?>" title="Delete"><i class="bi bi-trash3"></i></button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>

                <?php if (empty($parentItems)): ?>
                <div class="mm-empty">
                    <div class="mm-empty-icon"><i class="bi bi-list-ul"></i></div>
                    <p>No menu items yet</p>
                    <span>Click <strong>Add Menu Item</strong> to get started</span>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div><!-- end right column -->

</div><!-- end mm-layout -->

<script>
var allMenuItems = <?= json_encode($allItems) ?>;

// ===== URL AUTO-SLUG for desktop form =====
var _urlManuallyEdited = false;
document.getElementById('itemUrl').addEventListener('input', function() { _urlManuallyEdited = true; });
document.getElementById('itemTitle').addEventListener('input', function() {
    var isNew = document.getElementById('itemId').value == 0;
    if (!isNew || _urlManuallyEdited) return;
    var slug = this.value.toLowerCase().trim().replace(/[^a-z0-9\s-]/g,'').replace(/\s+/g,'-').replace(/-+/g,'-');
    document.getElementById('itemUrl').value = slug ? '/' + slug : '';
});

// ===== URL AUTO-SLUG for modal form =====
var _modalUrlManuallyEdited = false;
document.getElementById('modalItemUrl').addEventListener('input', function() { _modalUrlManuallyEdited = true; });
document.getElementById('modalItemTitle').addEventListener('input', function() {
    var isNew = document.getElementById('modalItemId').value == 0;
    if (!isNew || _modalUrlManuallyEdited) return;
    var slug = this.value.toLowerCase().trim().replace(/[^a-z0-9\s-]/g,'').replace(/\s+/g,'-').replace(/-+/g,'-');
    document.getElementById('modalItemUrl').value = slug ? '/' + slug : '';
});

// ===== MODAL OPEN/CLOSE =====
function openModal() {
    resetModal();
    document.getElementById('mmAddModal').classList.add('open');
}
function closeModal() {
    document.getElementById('mmAddModal').classList.remove('open');
}
// Close modal on backdrop click
document.getElementById('mmAddModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
// Close on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModal();
        mmConfirmClose();
    }
});

// ===== RESET MODAL FORM =====
function resetModal() {
    document.getElementById('modalItemId').value     = 0;
    document.getElementById('modalItemTitle').value  = '';
    document.getElementById('modalItemUrl').value    = '';
    document.getElementById('modalItemParent').value = 0;
    document.getElementById('modalItemOrder').value  = 0;
    document.getElementById('modalItemTarget').value = '_self';
    document.getElementById('modalItemActive').checked = true;
    document.getElementById('modalPageQuickSelect').value  = '';
    document.getElementById('modalToolsQuickSelect').value = '';
    document.getElementById('modalHeadIcon').className = 'bi bi-plus-circle-fill';
    document.getElementById('modalHeadText').textContent  = 'Add Menu Item';
    _modalUrlManuallyEdited = false;
}

// ===== RESET DESKTOP FORM =====
function resetForm() {
    document.getElementById('itemId').value     = 0;
    document.getElementById('itemTitle').value  = '';
    document.getElementById('itemUrl').value    = '';
    document.getElementById('itemParent').value = 0;
    document.getElementById('itemOrder').value  = 0;
    document.getElementById('itemTarget').value = '_self';
    document.getElementById('itemActive').checked = true;
    document.getElementById('pageQuickSelect').value  = '';
    document.getElementById('toolsQuickSelect').value = '';
    document.getElementById('formHeadIcon').className = 'bi bi-plus-circle-fill';
    document.getElementById('formHeadText').textContent = 'Add Menu Item';
    _urlManuallyEdited = false;
}

// ===== SHOW FORM (desktop) =====
function showForm() { resetForm(); window.scrollTo({top:0,behavior:'smooth'}); }

// ===== EDIT ITEM — opens MODAL on mobile, fills desktop form on desktop =====
function editItem(id) {
    var item = allMenuItems.find(function(i){ return i.id == id; });
    if (!item) return;
    var isMobile = window.innerWidth <= 767;

    if (isMobile) {
        // Fill MODAL
        document.getElementById('modalItemId').value     = item.id;
        document.getElementById('modalItemTitle').value  = item.title;
        document.getElementById('modalItemUrl').value    = item.url;
        document.getElementById('modalItemParent').value = item.parent_id || 0;
        document.getElementById('modalItemOrder').value  = item.menu_order || 0;
        document.getElementById('modalItemTarget').value = item.target || '_self';
        document.getElementById('modalItemActive').checked = item.is_active == 1;
        document.getElementById('modalPageQuickSelect').value  = '';
        document.getElementById('modalToolsQuickSelect').value = '';
        document.getElementById('modalHeadIcon').className = 'bi bi-pencil-fill';
        document.getElementById('modalHeadText').textContent = 'Edit: ' + item.title;
        _modalUrlManuallyEdited = true;
        document.getElementById('mmAddModal').classList.add('open');
    } else {
        // Fill DESKTOP FORM
        document.getElementById('itemId').value     = item.id;
        document.getElementById('itemTitle').value  = item.title;
        document.getElementById('itemUrl').value    = item.url;
        document.getElementById('itemParent').value = item.parent_id || 0;
        document.getElementById('itemOrder').value  = item.menu_order || 0;
        document.getElementById('itemTarget').value = item.target || '_self';
        document.getElementById('itemActive').checked = item.is_active == 1;
        document.getElementById('pageQuickSelect').value  = '';
        document.getElementById('toolsQuickSelect').value = '';
        document.getElementById('formHeadIcon').className = 'bi bi-pencil-fill';
        document.getElementById('formHeadText').textContent = 'Edit: ' + item.title;
        _urlManuallyEdited = true;
        window.scrollTo({top:0,behavior:'smooth'});
        setTimeout(function() {
            var form = document.getElementById('menuForm');
            form.style.transition  = 'box-shadow 0.3s';
            form.style.boxShadow   = '0 0 0 3px rgba(37,171,225,0.25)';
            form.style.borderRadius = '12px';
            setTimeout(function(){ form.style.boxShadow = ''; }, 1500);
        }, 300);
    }
}

// ===== QUICK SELECT (desktop form) =====
function quickSelectPage(sel) {
    if (!sel.value) return;
    document.getElementById('itemUrl').value = sel.value;
    var title = sel.options[sel.selectedIndex].getAttribute('data-title');
    if (!document.getElementById('itemTitle').value) document.getElementById('itemTitle').value = title;
    document.getElementById('toolsQuickSelect').value = '';
}
function quickSelectTools(sel) {
    if (!sel.value) return;
    document.getElementById('itemUrl').value = sel.value;
    var title = sel.options[sel.selectedIndex].getAttribute('data-title');
    if (!document.getElementById('itemTitle').value) document.getElementById('itemTitle').value = title;
    document.getElementById('pageQuickSelect').value = '';
}

// ===== QUICK SELECT (modal form) =====
function modalQuickSelectPage(sel) {
    if (!sel.value) return;
    document.getElementById('modalItemUrl').value = sel.value;
    var title = sel.options[sel.selectedIndex].getAttribute('data-title');
    if (!document.getElementById('modalItemTitle').value) document.getElementById('modalItemTitle').value = title;
    document.getElementById('modalToolsQuickSelect').value = '';
}
function modalQuickSelectTools(sel) {
    if (!sel.value) return;
    document.getElementById('modalItemUrl').value = sel.value;
    var title = sel.options[sel.selectedIndex].getAttribute('data-title');
    if (!document.getElementById('modalItemTitle').value) document.getElementById('modalItemTitle').value = title;
    document.getElementById('modalPageQuickSelect').value = '';
}

// ===== CUSTOM CONFIRM DIALOG =====
var _mmConfirmFormId = null;
function mmConfirmClose() { document.getElementById('mmConfirmOverlay').classList.remove('show'); _mmConfirmFormId = null; }
document.addEventListener('click', function(e) {
    var btn = e.target.closest('.mm-js-confirm-delete');
    if (!btn) return;
    _mmConfirmFormId = btn.getAttribute('data-form');
    var name = btn.getAttribute('data-name') || 'this item';
    document.getElementById('mmConfirmName').innerHTML = '"<strong>' + name + '</strong>"';
    document.getElementById('mmConfirmOverlay').classList.add('show');
});
document.getElementById('mmConfirmYes').addEventListener('click', function() {
    var formId = _mmConfirmFormId;
    mmConfirmClose();
    if (formId) { var f = document.getElementById(formId); if (f) f.submit(); }
});
document.getElementById('mmConfirmOverlay').addEventListener('click', function(e) { if (e.target === this) mmConfirmClose(); });

// ===== DRAG & DROP REORDER =====
Sortable.create(document.getElementById('menuSortable'), {
    handle: '.sort-handle',
    animation: 180,
    ghostClass: 'mm-sortable-ghost',
    onEnd: function() {
        var orders = {};
        document.querySelectorAll('#menuSortable .mm-item-card').forEach(function(el, idx) { orders[el.dataset.id] = idx + 1; });
        var form = new FormData();
        form.append('action', 'save_order');
        Object.keys(orders).forEach(function(k){ form.append('orders[' + k + ']', orders[k]); });
        fetch(window.location.pathname, { method:'POST', body:form })
            .then(function(r){ return r.text(); })
            .then(function(res) {
                try {
                    var data = JSON.parse(res);
                    if (data.success) {
                        // Single toast — drag & drop saved
                        showToast('Menu order saved!', 'success');
                    }
                } catch(e) {}
            });
    }
});
</script>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>