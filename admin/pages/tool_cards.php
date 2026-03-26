<?php
$sess        = requireAdmin();
$pageTitle   = 'Tool Cards';
$currentPath = 'tool-cards';
$db          = getDB();

// ============================================================
// NOTE: Run this SQL once to add tool_type column if not exists:
// ALTER TABLE tool_cards ADD COLUMN IF NOT EXISTS tool_type VARCHAR(20) NOT NULL DEFAULT 'free';
// ============================================================

// ============================================================
// POST HANDLER — PRG pattern (no browser re-submit on refresh)
// ============================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id        = (int)($_POST['id']         ?? 0);
        $title     = trim($_POST['title']       ?? '');
        $desc      = trim($_POST['description'] ?? '');
        $icon      = trim($_POST['icon']        ?? 'bi-tools');
        $link      = trim($_POST['link']        ?? '#');
        $color     = trim($_POST['color']       ?? '#25ABE1');
        $order     = (int)($_POST['sort_order'] ?? 0);
        $active    = isset($_POST['is_active']) ? 1 : 0;
        $toolType  = in_array($_POST['tool_type'] ?? '', ['free','premium']) ? $_POST['tool_type'] : 'free';

        // Auto-add tool_type column if it does not exist
        $colCheck = $db->query("SHOW COLUMNS FROM tool_cards LIKE 'tool_type'");
        if ($colCheck && $colCheck->num_rows === 0) {
            $db->query("ALTER TABLE tool_cards ADD COLUMN tool_type VARCHAR(20) NOT NULL DEFAULT 'free'");
        }

        if ($title) {
            if ($id > 0) {
                $stmt = $db->prepare("UPDATE tool_cards SET title=?,description=?,icon=?,link=?,color=?,sort_order=?,is_active=?,tool_type=? WHERE id=?");
                $stmt->bind_param('sssssiisi', $title, $desc, $icon, $link, $color, $order, $active, $toolType, $id);
            } else {
                $stmt = $db->prepare("INSERT INTO tool_cards (title,description,icon,link,color,sort_order,is_active,tool_type) VALUES(?,?,?,?,?,?,?,?)");
                $stmt->bind_param('sssssiis', $title, $desc, $icon, $link, $color, $order, $active, $toolType);
            }
            if ($stmt->execute()) {
                logActivity($sess['user_id'], 'tool_card_saved', 'Tool card saved: '.$title);
                $notifyType = ($id > 0) ? 'updated' : 'created';
                header('Location: /admin/tool-cards?notify=card_'.$notifyType.'&card_title='.urlencode($title)); exit;
            }
        }
        header('Location: /admin/tool-cards'); exit;
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $deletedTitle = '';
        if ($id > 0) {
            $row = $db->query("SELECT title FROM tool_cards WHERE id=$id")->fetch_assoc();
            $deletedTitle = $row ? urlencode($row['title']) : '';
            $db->query("DELETE FROM tool_cards WHERE id=$id");
            logActivity($sess['user_id'], 'tool_card_deleted', 'Tool card deleted ID: '.$id);
        }
        header('Location: /admin/tool-cards?notify=card_deleted&card_title='.$deletedTitle); exit;
    }

    if ($action === 'toggle') {
        $id  = (int)($_POST['id']        ?? 0);
        $val = (int)($_POST['is_active'] ?? 0);
        if ($id > 0) {
            $db->query("UPDATE tool_cards SET is_active=$val WHERE id=$id");
        }
        $statusLabel = $val ? 'activated' : 'deactivated';
        header('Location: /admin/tool-cards?notify=card_toggled&status='.$statusLabel); exit;
    }
}

// Auto-add tool_type column if it does not exist (safe migration — runs once)
$colCheck = $db->query("SHOW COLUMNS FROM tool_cards LIKE 'tool_type'");
if ($colCheck && $colCheck->num_rows === 0) {
    $db->query("ALTER TABLE tool_cards ADD COLUMN tool_type VARCHAR(20) NOT NULL DEFAULT 'free'");
}

// Load all cards
$cards       = $db->query("SELECT * FROM tool_cards ORDER BY sort_order ASC, id ASC")->fetch_all(MYSQLI_ASSOC);
// Ensure tool_type key exists in every row (safe fallback for any PHP version)
foreach ($cards as &$c) {
    if (!isset($c['tool_type'])) $c['tool_type'] = 'free';
}
unset($c);
$totalCards  = count($cards);
$activeCards = count(array_filter($cards, fn($c) => $c['is_active'] == 1));
$inactCards  = $totalCards - $activeCards;

// ============================================================
// Notification from redirect (PRG pattern)
// ============================================================
$tcNotifyMsg  = '';
$tcNotifyType = 'success';
if (isset($_GET['notify'])) {
    $n  = $_GET['notify'];
    $ct = htmlspecialchars(urldecode($_GET['card_title'] ?? ''));
    $st = htmlspecialchars($_GET['status'] ?? '');
    if ($n === 'card_created') { $tcNotifyType = 'success'; $tcNotifyMsg = 'Tool card <strong>"'.$ct.'"</strong> added successfully.'; }
    if ($n === 'card_updated') { $tcNotifyType = 'success'; $tcNotifyMsg = 'Tool card <strong>"'.$ct.'"</strong> updated successfully.'; }
    if ($n === 'card_deleted') { $tcNotifyType = 'danger';  $tcNotifyMsg = 'Tool card <strong>"'.$ct.'"</strong> deleted.'; }
    if ($n === 'card_toggled') { $tcNotifyType = 'info';    $tcNotifyMsg = 'Tool card status changed to <strong>'.$st.'</strong>.'; }
}

include __DIR__.'/../includes/admin_header.php';
?>
<style>
:root{--tc-brand:#25ABE1;--tc-navy:#0e4f72;--tc-yellow:#FBA504;--tc-yellow2:#e8940a;--tc-green:#22c55e;--tc-red:#ef4444;--tc-border:#e4eaf2;--tc-white:#ffffff;--tc-text:#0d1b2a;--tc-sub:#5a6a80;}

/* ===== PAGE HEADER ===== */
.tc-header{display:flex;align-items:center;justify-content:space-between;flex-wrap:nowrap;gap:12px;margin-bottom:20px;}
.tc-header-left{display:flex;align-items:center;gap:14px;flex:1;min-width:0;}
.tc-header h1{font-size:22px;font-weight:900;color:var(--tc-text);margin:0 0 4px;display:flex;align-items:center;gap:9px;white-space:nowrap;}
.tc-header h1 i{color:var(--tc-yellow);}
.tc-breadcrumb{font-size:12px;color:var(--tc-sub);display:flex;align-items:center;gap:6px;}
.tc-breadcrumb a{color:var(--tc-brand);text-decoration:none;font-weight:600;}

/* Add Button — desktop full */
.tc-btn-yellow{display:inline-flex;align-items:center;gap:8px;padding:10px 20px;background:linear-gradient(135deg,var(--tc-yellow),var(--tc-yellow2));color:#fff;border:none;border-radius:12px;font-size:14px;font-weight:700;cursor:pointer;transition:all .22s;box-shadow:0 5px 18px rgba(251,165,4,.30);white-space:nowrap;flex-shrink:0;}
.tc-btn-yellow:hover{transform:translateY(-2px);box-shadow:0 9px 26px rgba(251,165,4,.40);}
/* Add Button — compact for mobile */
.tc-btn-yellow-compact{display:none;align-items:center;gap:6px;padding:8px 13px;background:linear-gradient(135deg,var(--tc-yellow),var(--tc-yellow2));color:#fff;border:none;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;transition:all .22s;box-shadow:0 4px 14px rgba(251,165,4,.30);white-space:nowrap;flex-shrink:0;}
.tc-btn-yellow-compact:hover{transform:translateY(-1px);box-shadow:0 7px 18px rgba(251,165,4,.40);}
.tc-btn-light{display:inline-flex;align-items:center;gap:8px;padding:10px 20px;background:#f4f7fb;color:var(--tc-text);border:1.5px solid var(--tc-border);border-radius:12px;font-size:14px;font-weight:700;cursor:pointer;transition:all .2s;}
.tc-btn-light:hover{background:#e8edf2;}

/* Stat Cards */
.tc-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:22px;}
.tc-stat-card{background:var(--tc-white);border:1.5px solid var(--tc-border);border-radius:13px;padding:13px 14px;cursor:pointer;transition:all .22s;position:relative;overflow:hidden;box-shadow:0 1px 6px rgba(0,0,0,.04);display:flex;align-items:center;gap:12px;}
.tc-stat-card.no-click{cursor:default;}
.tc-stat-card::after{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:var(--tc-accent,var(--tc-brand));border-radius:13px 13px 0 0;opacity:0;transition:opacity .22s;}
.tc-stat-card:not(.no-click):hover,.tc-stat-card.active{border-color:var(--tc-accent,var(--tc-brand));box-shadow:0 6px 22px rgba(0,0,0,.09);transform:translateY(-2px);}
.tc-stat-card:not(.no-click):hover::after,.tc-stat-card.active::after{opacity:1;}
.tc-stat-card.active{background:#f8fcff;}
.tc-stat-icon{width:38px;height:38px;border-radius:10px;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:17px;}
.tc-stat-val{font-size:22px;font-weight:900;line-height:1;margin-bottom:2px;}
.tc-stat-label{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--tc-sub);line-height:1.2;}
.tc-pagelist-val{font-size:18px;font-weight:900;line-height:1;margin-bottom:2px;color:var(--tc-navy);}

/* Table card */
.tc-card{background:var(--tc-white);border:1.5px solid var(--tc-border);border-radius:18px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.05);margin-bottom:20px;}
.tc-card-header{padding:15px 20px;border-bottom:1.5px solid var(--tc-border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;background:linear-gradient(135deg,#f8fafc,var(--tc-white));}
.tc-card-header h3{font-size:15px;font-weight:800;color:var(--tc-text);margin:0;display:flex;align-items:center;gap:8px;}
.tc-card-header h3 i{color:var(--tc-brand);}
.tc-badge{background:#e8f6fd;color:var(--tc-brand);font-size:11px;font-weight:700;padding:2px 10px;border-radius:50px;}

/* Filter bar */
.tc-filter-bar{padding:9px 20px;background:#f0f7ff;border-bottom:1.5px solid var(--tc-border);display:none;align-items:center;gap:10px;font-size:13px;font-weight:600;color:var(--tc-navy);}
.tc-filter-bar.show{display:flex;}
.tc-clear-filter{margin-left:auto;background:none;border:1.5px solid var(--tc-border);color:var(--tc-sub);cursor:pointer;border-radius:8px;padding:4px 12px;font-size:12px;font-weight:600;transition:all .2s;}
.tc-clear-filter:hover{background:var(--tc-red);color:#fff;border-color:var(--tc-red);}

/* Table */
.tc-table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch;}
.tc-table{width:100%;border-collapse:collapse;min-width:700px;}
.tc-table thead th{padding:11px 14px;background:#f8fafc;font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.6px;color:var(--tc-sub);border-bottom:1.5px solid var(--tc-border);white-space:nowrap;}
.tc-table tbody tr{border-bottom:1px solid #f0f4f8;transition:background .15s;}
.tc-table tbody tr:hover{background:#f8fcff;}
.tc-table td{padding:13px 14px;vertical-align:middle;font-size:13px;color:var(--tc-text);}
.tc-icon-cell{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:21px;}
.tc-title-main{font-size:14px;font-weight:700;color:var(--tc-navy);}
.tc-title-desc{font-size:11px;color:var(--tc-sub);margin-top:2px;max-width:190px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
.tc-color-dot{width:20px;height:20px;border-radius:6px;border:1px solid rgba(0,0,0,.1);display:inline-block;flex-shrink:0;}

/* Tool type badge */
.tc-type-badge{display:inline-flex;align-items:center;gap:4px;padding:3px 9px;border-radius:50px;font-size:11px;font-weight:700;}
.tc-type-free{background:#dcfce7;color:#16a34a;}
.tc-type-premium{background:#fef3c7;color:#b45309;}

/* Toggle switch */
.tc-toggle-wrap{display:flex;align-items:center;gap:8px;}
.tc-toggle{position:relative;width:44px;height:24px;flex-shrink:0;}
.tc-toggle input{opacity:0;width:0;height:0;}
.tc-toggle-slider{position:absolute;inset:0;background:var(--tc-red);border-radius:24px;cursor:pointer;transition:background .25s;}
.tc-toggle-slider::before{content:'';position:absolute;width:18px;height:18px;border-radius:50%;background:#fff;top:3px;left:3px;transition:transform .25s;box-shadow:0 1px 4px rgba(0,0,0,.2);}
.tc-toggle input:checked+.tc-toggle-slider{background:var(--tc-green);}
.tc-toggle input:checked+.tc-toggle-slider::before{transform:translateX(20px);}
.tc-toggle-label{font-size:12px;font-weight:700;}
.tc-toggle-label.is-active{color:var(--tc-green);}
.tc-toggle-label.is-inactive{color:var(--tc-red);}

/* Action buttons */
.tc-actions{display:flex;gap:5px;justify-content:center;}
.tc-btn{display:inline-flex;align-items:center;gap:5px;padding:7px 11px;border-radius:9px;font-size:12px;font-weight:700;cursor:pointer;border:none;text-decoration:none;transition:all .2s;}
.tc-btn-edit{background:#fff4e0;color:#b45309;}
.tc-btn-edit:hover{background:var(--tc-yellow);color:#fff;}
.tc-btn-del{background:#fef2f2;color:var(--tc-red);}
.tc-btn-del:hover{background:var(--tc-red);color:#fff;}

/* Pagination */
.tc-pagination{display:flex;align-items:center;justify-content:center;gap:6px;padding:16px 20px;border-top:1.5px solid var(--tc-border);flex-wrap:wrap;}
.tc-page-btn{width:36px;height:36px;border-radius:9px;border:1.5px solid var(--tc-border);background:var(--tc-white);font-size:13px;font-weight:700;cursor:pointer;color:var(--tc-text);display:flex;align-items:center;justify-content:center;transition:all .2s;}
.tc-page-btn:hover{border-color:var(--tc-brand);color:var(--tc-brand);background:#e8f6fd;}
.tc-page-btn.active{background:var(--tc-brand);color:#fff;border-color:var(--tc-brand);}
.tc-page-btn:disabled{opacity:.4;cursor:default;pointer-events:none;}
.tc-page-info{font-size:12px;color:var(--tc-sub);font-weight:600;padding:0 6px;}

/* Modal */
.tc-modal-overlay{display:none;position:fixed;inset:0;z-index:99990;background:rgba(14,79,114,.45);backdrop-filter:blur(5px);align-items:center;justify-content:center;padding:20px;overflow-y:auto;}
.tc-modal-overlay.open{display:flex;}
.tc-modal{background:var(--tc-white);width:100%;max-width:820px;border-radius:22px;box-shadow:0 40px 100px rgba(0,0,0,.25);animation:tcModalIn .3s cubic-bezier(.34,1.56,.64,1) both;max-height:92vh;overflow-y:auto;display:flex;flex-direction:column;}
@keyframes tcModalIn{from{opacity:0;transform:scale(.93) translateY(30px);}to{opacity:1;transform:scale(1) translateY(0);}}
.tc-modal-header{padding:20px 28px;background:linear-gradient(135deg,var(--tc-navy),var(--tc-brand));border-radius:22px 22px 0 0;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:2;flex-shrink:0;}
.tc-modal-header h3{color:#fff;font-size:17px;font-weight:800;margin:0;display:flex;align-items:center;gap:9px;}
.tc-modal-header p{color:rgba(255,255,255,.75);font-size:12px;margin:4px 0 0;}
.tc-modal-close{width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,.15);border:none;color:#fff;cursor:pointer;font-size:18px;display:flex;align-items:center;justify-content:center;transition:background .2s;flex-shrink:0;}
.tc-modal-close:hover{background:rgba(255,255,255,.28);}
.tc-modal-body{padding:26px 28px;flex:1;display:grid;grid-template-columns:1fr 210px;gap:22px;}
.tc-modal-footer{padding:14px 28px;border-top:1.5px solid var(--tc-border);display:flex;justify-content:flex-end;gap:10px;background:#fafbfc;border-radius:0 0 22px 22px;position:sticky;bottom:0;z-index:2;flex-shrink:0;}

/* Form */
.tc-form-group{display:flex;flex-direction:column;gap:5px;margin-bottom:14px;}
.tc-form-group:last-child{margin-bottom:0;}
.tc-form-label{font-size:11px;font-weight:700;color:var(--tc-text);text-transform:uppercase;letter-spacing:.5px;}
.tc-form-label a{font-weight:400;text-transform:none;color:var(--tc-brand);font-size:11px;}
.tc-form-control{width:100%;padding:9px 13px;border:1.5px solid var(--tc-border);border-radius:10px;font-size:14px;color:var(--tc-text);background:#fff;transition:border-color .2s,box-shadow .2s;outline:none;font-family:inherit;}
.tc-form-control:focus{border-color:var(--tc-brand);box-shadow:0 0 0 3px rgba(37,171,225,.12);}
.tc-form-grid-2{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
.tc-check-label{display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px;font-weight:600;color:var(--tc-text);}
.tc-check-label input[type=checkbox]{width:16px;height:16px;accent-color:var(--tc-brand);}

/* Tool Type custom dropdown */
.tc-type-select-wrap{position:relative;}
.tc-type-custom-select{border:1.5px solid var(--tc-border);border-radius:10px;background:#fff;cursor:pointer;user-select:none;transition:border-color .2s,box-shadow .2s;}
.tc-type-custom-select:focus-within,.tc-type-custom-select.open{border-color:var(--tc-brand);box-shadow:0 0 0 3px rgba(37,171,225,.12);}
.tc-type-trigger{display:flex;align-items:center;gap:10px;padding:9px 13px;min-height:42px;}
.tc-type-trigger-icon{width:28px;height:28px;border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0;}
.tc-type-trigger-label{font-size:14px;font-weight:600;color:var(--tc-text);flex:1;}
.tc-type-trigger-arrow{color:var(--tc-sub);font-size:11px;transition:transform .2s;}
.tc-type-custom-select.open .tc-type-trigger-arrow{transform:rotate(180deg);}
.tc-type-dropdown{display:none;position:absolute;top:calc(100% + 5px);left:0;right:0;background:#fff;border:1.5px solid var(--tc-border);border-radius:12px;overflow:hidden;box-shadow:0 12px 40px rgba(0,0,0,.14);z-index:9999;animation:tcDropIn .18s ease both;}
@keyframes tcDropIn{from{opacity:0;transform:translateY(-6px);}to{opacity:1;transform:translateY(0);}}
.tc-type-custom-select.open .tc-type-dropdown{display:block;}
.tc-type-option{display:flex;align-items:center;gap:12px;padding:12px 14px;cursor:pointer;transition:background .15s;border-bottom:1px solid #f0f4f8;}
.tc-type-option:last-child{border-bottom:none;}
.tc-type-option:hover{background:#f8fafc;}
.tc-type-option.selected{background:#f0f9ff;}
.tc-type-option-icon{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:17px;flex-shrink:0;}
.tc-type-option-text{flex:1;}
.tc-type-option-title{font-size:14px;font-weight:700;color:var(--tc-text);line-height:1.2;}
.tc-type-option-desc{font-size:11px;color:var(--tc-sub);margin-top:2px;}
.tc-type-option-check{color:var(--tc-brand);font-size:14px;display:none;}
.tc-type-option.selected .tc-type-option-check{display:block;}

/* Preview panel */
.tc-preview-panel{background:#f4f7fb;border:1.5px solid var(--tc-border);border-radius:14px;padding:16px;height:fit-content;position:sticky;top:80px;}
.tc-preview-label{font-size:10px;font-weight:800;color:var(--tc-brand);text-transform:uppercase;letter-spacing:.8px;margin-bottom:12px;display:flex;align-items:center;gap:5px;}
.tc-preview-card{background:#fff;border-radius:14px;padding:16px;border:1px solid var(--tc-border);box-shadow:0 4px 18px rgba(0,0,0,.06);display:flex;flex-direction:column;gap:9px;position:relative;}
.tc-preview-icon{width:46px;height:46px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;}
.tc-preview-title{font-size:13px;font-weight:800;color:var(--tc-navy);}
.tc-preview-desc{font-size:11px;color:var(--tc-sub);line-height:1.5;}
.tc-preview-btn{display:inline-flex;align-items:center;gap:5px;padding:6px 12px;border-radius:9px;color:#fff;font-size:11px;font-weight:700;width:fit-content;margin-top:2px;}
.tc-preview-link{font-size:10px;color:var(--tc-sub);font-family:monospace;padding:3px 7px;background:#f0f4f8;border-radius:5px;word-break:break-all;}
/* Lock badge in preview */
.tc-preview-lock{position:absolute;top:10px;right:10px;width:26px;height:26px;border-radius:50%;background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;display:flex;align-items:center;justify-content:center;font-size:12px;box-shadow:0 2px 8px rgba(245,158,11,.4);}

/* ===== TOAST NOTIFICATION — Bottom-right corner, screenshot-style ===== */
#tcToastContainer{
    position:fixed;bottom:28px;right:28px;left:auto;
    z-index:9999999;pointer-events:none;
    display:flex;flex-direction:column;gap:10px;align-items:flex-end;
    max-width:380px;width:calc(100vw - 56px);
}
.tc-toast{
    display:flex;align-items:center;gap:0;
    padding:14px 16px 14px 0;border-radius:12px;font-size:14px;font-weight:600;color:#1a2533;
    background:#ffffff;box-shadow:0 4px 24px rgba(0,0,0,.13),0 1px 6px rgba(0,0,0,.07);
    pointer-events:auto;
    animation:tcToastIn .38s cubic-bezier(.34,1.56,.64,1) both;
    min-width:260px;max-width:380px;width:100%;
    position:relative;border:1.5px solid #e4eaf2;overflow:hidden;
}
.tc-toast::before{content:'';display:block;width:5px;position:absolute;left:0;top:0;bottom:0;border-radius:12px 0 0 12px;}
.tc-toast-inner{display:flex;align-items:center;gap:11px;flex:1;padding-left:17px;}
.tc-toast-icon-wrap{width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;}
.tc-toast-text{flex:1;font-size:13.5px;font-weight:600;color:#1a2533;line-height:1.45;white-space:normal;word-break:break-word;}
.tc-toast-close{background:none;border:none;cursor:pointer;color:#a0aec0;font-size:15px;padding:4px 8px 4px 4px;line-height:1;display:flex;align-items:center;justify-content:center;flex-shrink:0;border-radius:6px;transition:color .18s,background .18s;}
.tc-toast-close:hover{color:#5a6a80;background:#f0f4f8;}
.tc-toast.tc-toast-success::before{background:#22c55e;}
.tc-toast.tc-toast-success .tc-toast-icon-wrap{background:#dcfce7;color:#16a34a;}
.tc-toast.tc-toast-danger::before{background:#ef4444;}
.tc-toast.tc-toast-danger .tc-toast-icon-wrap{background:#fef2f2;color:#ef4444;}
.tc-toast.tc-toast-info::before{background:#25ABE1;}
.tc-toast.tc-toast-info .tc-toast-icon-wrap{background:#e8f6fd;color:#0e4f72;}
.tc-toast.tc-toast-warning::before{background:#FBA504;}
.tc-toast.tc-toast-warning .tc-toast-icon-wrap{background:#fff4e0;color:#b45309;}
.tc-toast.tc-toast-hide{animation:tcToastOut .3s ease both;}
@keyframes tcToastIn{from{opacity:0;transform:translateX(60px) scale(.95);}to{opacity:1;transform:translateX(0) scale(1);}}
@keyframes tcToastOut{from{opacity:1;transform:translateX(0) scale(1);}to{opacity:0;transform:translateX(30px) scale(.96);}}

/* ===== RESPONSIVE ===== */
@media(max-width:1024px){
    .tc-stats{grid-template-columns:repeat(2,1fr);}
    .tc-modal-body{grid-template-columns:1fr;}
    .tc-preview-panel{position:static;}
}
@media(max-width:768px){
    .tc-stats{grid-template-columns:repeat(2,1fr);}
    .tc-modal{max-width:100%;border-radius:16px;}
    .tc-modal-header{border-radius:16px 16px 0 0;padding:16px 18px;}
    .tc-modal-footer{border-radius:0 0 16px 16px;padding:12px 18px;}
    .tc-modal-body{padding:18px;}
    .tc-form-grid-2{grid-template-columns:1fr;}
    #tcToastContainer{right:16px;bottom:20px;max-width:320px;width:calc(100vw - 32px);}
    .tc-toast{min-width:0;max-width:320px;font-size:13px;}
}
@media(max-width:480px){
    /* Show compact add button on mobile, hide full desktop button */
    .tc-btn-yellow{display:none;}
    .tc-btn-yellow-compact{display:inline-flex;}
    .tc-header h1{font-size:17px;}
    .tc-stats{grid-template-columns:1fr 1fr;}
    #tcToastContainer{right:10px;left:10px;bottom:14px;max-width:100%;width:auto;align-items:stretch;}
    .tc-toast{min-width:0;max-width:100%;font-size:13px;border-radius:10px;padding:12px 12px 12px 0;}
    .tc-toast-icon-wrap{width:30px;height:30px;font-size:14px;}
    .tc-toast-text{font-size:13px;}
}
</style>

<!-- Toast Container -->
<div id="tcToastContainer"></div>

<!-- ============================================================
     MODAL — centered card popup
============================================================ -->
<div id="tcModal" class="tc-modal-overlay">
    <div class="tc-modal">
        <div class="tc-modal-header">
            <div>
                <h3><i class="bi bi-grid-3x3-gap-fill"></i> <span id="tcModalTitle">Add Tool Card</span></h3>
                <p>Fill in the details — live preview updates on the right</p>
            </div>
            <button onclick="tcCloseModal()" class="tc-modal-close"><i class="bi bi-x-lg"></i></button>
        </div>
        <form method="POST" id="tcForm">
            <div class="tc-modal-body">
                <div>
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id"     id="tcCardId" value="0">
                    <!-- Hidden input synced by custom tool type dropdown -->
                    <input type="hidden" name="tool_type" id="tcToolTypeHidden" value="free">

                    <div class="tc-form-grid-2">
                        <div class="tc-form-group">
                            <label class="tc-form-label">Title <span style="color:var(--tc-red)">*</span></label>
                            <input type="text" name="title" id="tcTitle" class="tc-form-control" required placeholder="e.g. Image Converter" oninput="tcUpdatePreview()">
                        </div>
                        <div class="tc-form-group">
                            <label class="tc-form-label">Bootstrap Icon <a href="https://icons.getbootstrap.com" target="_blank" style="margin-left:5px;">Browse ↗</a></label>
                            <div style="display:flex;gap:7px;align-items:center;">
                                <span id="tcIconInline" style="font-size:22px;color:var(--tc-brand);min-width:26px;text-align:center;"><i class="bi bi-tools"></i></span>
                                <input type="text" name="icon" id="tcIcon" class="tc-form-control" value="bi-tools" placeholder="bi-tools" oninput="tcUpdatePreview()">
                            </div>
                        </div>
                    </div>

                    <div class="tc-form-group">
                        <label class="tc-form-label">Description</label>
                        <textarea name="description" id="tcDesc" class="tc-form-control" rows="2" placeholder="Short description for the tool card..." oninput="tcUpdatePreview()" style="resize:vertical;"></textarea>
                    </div>

                    <div class="tc-form-grid-2">
                        <div class="tc-form-group">
                            <label class="tc-form-label">Link URL</label>
                            <input type="text" name="link" id="tcLink" class="tc-form-control" value="#" placeholder="/tools/image-converter" oninput="tcUpdatePreview()">
                        </div>
                        <div class="tc-form-group">
                            <label class="tc-form-label">Card Color</label>
                            <div style="display:flex;gap:7px;align-items:center;">
                                <input type="color" id="tcColorPicker" value="#25ABE1" style="width:42px;height:38px;padding:3px;border:1px solid #e4eaf0;border-radius:8px;cursor:pointer;flex-shrink:0;" oninput="document.getElementById('tcColorText').value=this.value;tcUpdatePreview()">
                                <input type="text" name="color" id="tcColorText" class="tc-form-control" value="#25ABE1" placeholder="#25ABE1" oninput="if(/^#[0-9a-fA-F]{6}$/.test(this.value)){document.getElementById('tcColorPicker').value=this.value;tcUpdatePreview();}">
                            </div>
                        </div>
                    </div>

                    <!-- Tool Type — Custom Dropdown (Free / Premium) -->
                    <div class="tc-form-group">
                        <label class="tc-form-label">Tool Type</label>
                        <div class="tc-type-select-wrap">
                            <div class="tc-type-custom-select" id="tcTypeSelect" onclick="tcToggleTypeSelect()">
                                <div class="tc-type-trigger">
                                    <div class="tc-type-trigger-icon" id="tcTypeTriggerIcon" style="background:#dcfce7;color:#16a34a;">
                                        <i class="bi bi-unlock-fill"></i>
                                    </div>
                                    <span class="tc-type-trigger-label" id="tcTypeTriggerLabel">Free Tools</span>
                                    <i class="bi bi-chevron-down tc-type-trigger-arrow"></i>
                                </div>
                                <div class="tc-type-dropdown">
                                    <!-- Free Option -->
                                    <div class="tc-type-option selected" data-value="free" onclick="tcSelectType('free',this)">
                                        <div class="tc-type-option-icon" style="background:#dcfce7;color:#16a34a;">
                                            <i class="bi bi-unlock-fill"></i>
                                        </div>
                                        <div class="tc-type-option-text">
                                            <div class="tc-type-option-title">Free Tools</div>
                                            <div class="tc-type-option-desc">Accessible to all users — no lock icon on frontend</div>
                                        </div>
                                        <i class="bi bi-check2 tc-type-option-check"></i>
                                    </div>
                                    <!-- Premium Option -->
                                    <div class="tc-type-option" data-value="premium" onclick="tcSelectType('premium',this)">
                                        <div class="tc-type-option-icon" style="background:#fef3c7;color:#d97706;">
                                            <i class="bi bi-lock-fill"></i>
                                        </div>
                                        <div class="tc-type-option-text">
                                            <div class="tc-type-option-title">Premium Tools</div>
                                            <div class="tc-type-option-desc">Shows a lock icon on top-right of the card in frontend</div>
                                        </div>
                                        <i class="bi bi-check2 tc-type-option-check"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="font-size:11px;color:var(--tc-sub);margin-top:5px;">
                            <i class="bi bi-info-circle" style="color:var(--tc-brand);"></i>
                            Selecting <strong>Premium Tools</strong> will show a
                            <i class="bi bi-lock-fill" style="color:#d97706;font-size:10px;"></i>
                            lock icon on the card corner in the Home page tool section.
                        </div>
                    </div>

                    <div class="tc-form-grid-2">
                        <div class="tc-form-group">
                            <label class="tc-form-label">Sort Order</label>
                            <input type="number" name="sort_order" id="tcOrder" class="tc-form-control" value="0" min="0">
                        </div>
                        <div class="tc-form-group">
                            <label class="tc-form-label">Status</label>
                            <div style="margin-top:6px;">
                                <label class="tc-check-label">
                                    <input type="checkbox" name="is_active" value="1" id="tcActive" checked>
                                    Active — show on site
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Live Preview Panel -->
                <div class="tc-preview-panel">
                    <div class="tc-preview-label"><i class="bi bi-eye"></i> Live Preview</div>
                    <div class="tc-preview-card">
                        <!-- Lock icon — shown only when tool_type = premium -->
                        <div id="tcPrevLock" class="tc-preview-lock" style="display:none;">
                            <i class="bi bi-lock-fill"></i>
                        </div>
                        <div id="tcPrevIcon" class="tc-preview-icon" style="background:#25ABE122;color:#25ABE1;"><i class="bi bi-tools"></i></div>
                        <div id="tcPrevTitle" class="tc-preview-title">Card Title</div>
                        <div id="tcPrevDesc"  class="tc-preview-desc"  style="display:none;"></div>
                        <div id="tcPrevBtn"   class="tc-preview-btn"   style="background:#25ABE1;">Use Tool <i class="bi bi-arrow-right"></i></div>
                        <div id="tcPrevLink"  class="tc-preview-link">#</div>
                    </div>
                    <div style="margin-top:10px;padding:9px;background:#fff;border-radius:9px;border:1px solid var(--tc-border);">
                        <div style="font-size:10px;font-weight:700;color:var(--tc-sub);text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px;">Details</div>
                        <div style="font-size:11px;color:var(--tc-text);display:flex;flex-direction:column;gap:3px;">
                            <div><strong>Icon:</strong> <span id="tcStatIcon" style="font-family:monospace;font-size:10px;">bi-tools</span></div>
                            <div><strong>Color:</strong> <span id="tcStatColor" style="font-family:monospace;font-size:10px;">#25ABE1</span></div>
                            <div><strong>Type:</strong> <span id="tcStatType" style="font-size:11px;font-weight:700;color:#16a34a;">Free Tools</span></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tc-modal-footer">
                <button type="button" onclick="tcCloseModal()" class="tc-btn-light"><i class="bi bi-x-circle"></i> Cancel</button>
                <button type="submit" class="tc-btn-yellow"><i class="bi bi-save-fill"></i> Save Tool Card</button>
            </div>
        </form>
    </div>
</div>

<!-- Hidden forms for delete / toggle -->
<?php foreach ($cards as $c): ?>
<form method="POST" id="tcDelForm_<?= $c['id'] ?>" style="display:none;">
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="id"     value="<?= (int)$c['id'] ?>">
</form>
<form method="POST" id="tcToggleForm_<?= $c['id'] ?>" style="display:none;">
    <input type="hidden" name="action"    value="toggle">
    <input type="hidden" name="id"        value="<?= (int)$c['id'] ?>">
    <input type="hidden" name="is_active" id="tcToggleVal_<?= $c['id'] ?>" value="<?= (int)$c['is_active'] ?>">
</form>
<?php endforeach; ?>

<!-- ============================================================
     PAGE HEADER
============================================================ -->
<div class="tc-header">
    <div class="tc-header-left">
        <div>
            <h1><i class="bi bi-grid-3x3-gap-fill"></i> Tool Cards</h1>
            <div class="tc-breadcrumb">
                <a href="/admin/dashboard">Dashboard</a>
                <i class="bi bi-chevron-right" style="font-size:10px;"></i>
                Tool Cards
            </div>
        </div>
    </div>
    <!-- Desktop: full button -->
    <button class="tc-btn-yellow" onclick="tcShowAddModal()">
        <i class="bi bi-plus-circle-fill"></i> Add Tool Card
    </button>
    <!-- Mobile (<=480px): compact button -->
    <button class="tc-btn-yellow-compact" onclick="tcShowAddModal()">
        <i class="bi bi-plus-circle-fill"></i> Add Card
    </button>
</div>

<!-- ============================================================
     STAT CARDS
============================================================ -->
<div class="tc-stats">
    <div class="tc-stat-card active" style="--tc-accent:#25ABE1;" onclick="tcFilterTable('all',this)">
        <div class="tc-stat-icon" style="background:#e8f6fd;color:#25ABE1;"><i class="bi bi-grid-3x3-gap-fill"></i></div>
        <div><div class="tc-stat-val" style="color:#25ABE1;"><?= $totalCards ?></div><div class="tc-stat-label">Total Tools</div></div>
    </div>
    <div class="tc-stat-card" style="--tc-accent:#22c55e;" onclick="tcFilterTable('active',this)">
        <div class="tc-stat-icon" style="background:#dcfce7;color:#22c55e;"><i class="bi bi-toggle-on"></i></div>
        <div><div class="tc-stat-val" style="color:#22c55e;"><?= $activeCards ?></div><div class="tc-stat-label">Active Tools</div></div>
    </div>
    <div class="tc-stat-card" style="--tc-accent:#ef4444;" onclick="tcFilterTable('inactive',this)">
        <div class="tc-stat-icon" style="background:#fef2f2;color:#ef4444;"><i class="bi bi-toggle-off"></i></div>
        <div><div class="tc-stat-val" style="color:#ef4444;"><?= $inactCards ?></div><div class="tc-stat-label">Deactivate Tools</div></div>
    </div>
    <div class="tc-stat-card no-click" style="--tc-accent:#8b5cf6;">
        <div class="tc-stat-icon" style="background:#f0e8fd;color:#8b5cf6;"><i class="bi bi-list-ol"></i></div>
        <div>
            <div class="tc-pagelist-val"><span id="tcCurrentPage">1</span>/<span id="tcTotalPages">1</span></div>
            <div class="tc-stat-label">Page List</div>
        </div>
    </div>
</div>

<!-- ============================================================
     TABLE
============================================================ -->
<div class="tc-card">
    <div class="tc-card-header">
        <h3>
            <i class="bi bi-table"></i> All Tool Cards
            <span class="tc-badge" id="tcTotalBadge"><?= $totalCards ?> total</span>
        </h3>
        <div style="position:relative;">
            <i class="bi bi-search" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:#a0aec0;font-size:13px;"></i>
            <input type="text" id="tcSearch" placeholder="Search tool cards..."
                style="padding:8px 12px 8px 32px;border:1.5px solid var(--tc-border);border-radius:10px;font-size:13px;outline:none;width:200px;transition:border-color .2s;"
                oninput="tcSearchTable(this.value)"
                onfocus="this.style.borderColor='var(--tc-brand)'"
                onblur="this.style.borderColor='var(--tc-border)'">
        </div>
    </div>

    <div class="tc-filter-bar" id="tcFilterBar">
        <i class="bi bi-funnel-fill" style="color:var(--tc-brand);"></i>
        <span id="tcFilterText">Showing all</span>
        <button class="tc-clear-filter" onclick="tcFilterTable('all',document.querySelector('.tc-stat-card'))">
            <i class="bi bi-x"></i> Clear Filter
        </button>
    </div>

    <?php if (empty($cards)): ?>
    <div style="text-align:center;padding:60px 24px;color:var(--tc-sub);">
        <i class="bi bi-grid-3x3-gap" style="font-size:50px;display:block;margin-bottom:14px;opacity:.25;"></i>
        <div style="font-size:16px;font-weight:700;margin-bottom:8px;">No tool cards yet</div>
        <p style="font-size:14px;">Click "Add Tool Card" to create your first card.</p>
    </div>
    <?php else: ?>
    <div class="tc-table-wrap">
        <table class="tc-table">
            <thead>
                <tr>
                    <th style="width:40px;">#</th>
                    <th style="width:52px;">Icon</th>
                    <th>Title &amp; Description</th>
                    <th style="width:110px;">Type</th>
                    <th>Color</th>
                    <th>Link</th>
                    <th style="width:62px;text-align:center;">Order</th>
                    <th style="width:112px;">Status</th>
                    <th style="width:98px;text-align:center;">Actions</th>
                </tr>
            </thead>
            <tbody id="tcTableBody">
                <?php foreach ($cards as $idx => $c):
                    $isActive  = ($c['is_active'] == 1);
                    $safeColor = htmlspecialchars($c['color'] ?? '#25ABE1');
                    $safeIcon  = htmlspecialchars($c['icon']  ?? 'bi-tools');
                    $toolType  = $c['tool_type'] ?? 'free';
                ?>
                <tr data-active="<?= $isActive?'1':'0' ?>"
                    data-search="<?= strtolower(htmlspecialchars($c['title'].' '.($c['description']??''))) ?>"
                    data-idx="<?= $idx ?>">
                    <td style="color:var(--tc-sub);font-weight:700;" class="tc-row-num"><?= $idx+1 ?></td>
                    <td>
                        <div class="tc-icon-cell" style="background:<?= $safeColor ?>22;color:<?= $safeColor ?>;">
                            <i class="bi <?= $safeIcon ?>"></i>
                        </div>
                    </td>
                    <td>
                        <div class="tc-title-main"><?= htmlspecialchars($c['title']) ?></div>
                        <?php if (!empty($c['description'])): ?>
                        <div class="tc-title-desc"><?= htmlspecialchars(mb_strimwidth($c['description'],0,55,'…')) ?></div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($toolType === 'premium'): ?>
                        <span class="tc-type-badge tc-type-premium"><i class="bi bi-lock-fill"></i> Premium</span>
                        <?php else: ?>
                        <span class="tc-type-badge tc-type-free"><i class="bi bi-unlock-fill"></i> Free</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <span class="tc-color-dot" style="background:<?= $safeColor ?>;"></span>
                            <span style="font-size:11px;color:var(--tc-sub);font-family:monospace;"><?= $safeColor ?></span>
                        </div>
                    </td>
                    <td>
                        <code style="background:#f0f4f8;padding:2px 7px;border-radius:5px;font-size:11px;color:var(--tc-navy);">
                            <?= htmlspecialchars($c['link'] ?? '#') ?>
                        </code>
                    </td>
                    <td style="text-align:center;font-weight:700;color:var(--tc-navy);"><?= (int)$c['sort_order'] ?></td>
                    <td>
                        <div class="tc-toggle-wrap">
                            <label class="tc-toggle">
                                <input type="checkbox" <?= $isActive?'checked':'' ?>
                                    onchange="tcToggleCard(<?= (int)$c['id'] ?>,this.checked)">
                                <span class="tc-toggle-slider"></span>
                            </label>
                            <span class="tc-toggle-label <?= $isActive?'is-active':'is-inactive' ?>"
                                  id="tcLbl_<?= (int)$c['id'] ?>">
                                <?= $isActive?'Active':'Inactive' ?>
                            </span>
                        </div>
                    </td>
                    <td>
                        <div class="tc-actions">
                            <button class="tc-btn tc-btn-edit" title="Edit"
                                onclick='tcEditCard(<?= json_encode($c) ?>)'>
                                <i class="bi bi-pencil-fill"></i>
                            </button>
                            <button class="tc-btn tc-btn-del" title="Delete"
                                onclick="tcConfirmDelete(<?= (int)$c['id'] ?>,'<?= addslashes($c['title']) ?>')">
                                <i class="bi bi-trash3-fill"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="tc-pagination" id="tcPagination"></div>
    <?php endif; ?>
</div>

<script>
var TC_PER_PAGE = 10;
var tcCurPage   = 1;
var tcFilter    = 'all';
var tcSearchStr = '';

function tcGetVisible() {
    return Array.from(document.querySelectorAll('#tcTableBody tr[data-active]')).filter(function(row){
        var a = row.getAttribute('data-active');
        var s = row.getAttribute('data-search');
        var mf = tcFilter==='all' || (tcFilter==='active'&&a==='1') || (tcFilter==='inactive'&&a==='0');
        var ms = !tcSearchStr || s.indexOf(tcSearchStr)!==-1;
        return mf && ms;
    });
}

function tcRenderPage(page) {
    tcCurPage = page;
    var vis   = tcGetVisible();
    var total = vis.length;
    var tp    = Math.max(1, Math.ceil(total/TC_PER_PAGE));
    if (tcCurPage > tp) tcCurPage = tp;
    var start = (tcCurPage-1)*TC_PER_PAGE;
    var end   = start+TC_PER_PAGE;
    document.querySelectorAll('#tcTableBody tr[data-active]').forEach(function(r){ r.style.display='none'; });
    vis.forEach(function(row, i){
        if (i>=start && i<end) {
            row.style.display='';
            row.querySelector('.tc-row-num').textContent = i+1;
        }
    });
    document.getElementById('tcCurrentPage').textContent = tcCurPage;
    document.getElementById('tcTotalPages').textContent  = tp;
    document.getElementById('tcTotalBadge').textContent  = total+' shown';
    tcRenderPagination(tp);
}

function tcRenderPagination(tp) {
    var pag = document.getElementById('tcPagination');
    if (!pag) return;
    if (tp<=1) { pag.innerHTML=''; return; }
    var h = '';
    h += '<button class="tc-page-btn" onclick="tcRenderPage('+(tcCurPage-1)+')" '+(tcCurPage<=1?'disabled':'')+' title="Prev"><i class="bi bi-chevron-left"></i></button>';
    var range=[], prev=0;
    for (var i=1;i<=tp;i++) { if(i===1||i===tp||(i>=tcCurPage-2&&i<=tcCurPage+2)) range.push(i); }
    range.forEach(function(p){
        if (prev && p-prev>1) h+='<span class="tc-page-info">…</span>';
        h+='<button class="tc-page-btn'+(p===tcCurPage?' active':'')+'" onclick="tcRenderPage('+p+')">'+p+'</button>';
        prev=p;
    });
    h += '<button class="tc-page-btn" onclick="tcRenderPage('+(tcCurPage+1)+')" '+(tcCurPage>=tp?'disabled':'')+' title="Next"><i class="bi bi-chevron-right"></i></button>';
    h += '<span class="tc-page-info">Page '+tcCurPage+' of '+tp+'</span>';
    pag.innerHTML = h;
}

function tcFilterTable(filter, card) {
    tcFilter=''; tcSearchStr='';
    document.getElementById('tcSearch').value='';
    document.querySelectorAll('.tc-stat-card:not(.no-click)').forEach(function(c){ c.classList.remove('active'); });
    if (card && !card.classList.contains('no-click')) card.classList.add('active');
    tcFilter = filter;
    var bar = document.getElementById('tcFilterBar');
    if (filter==='all') { bar.classList.remove('show'); }
    else {
        bar.classList.add('show');
        var l={'active':'Active Tools','inactive':'Deactivated Tools'};
        document.getElementById('tcFilterText').textContent='Filtered: '+(l[filter]||filter);
    }
    tcRenderPage(1);
}

function tcSearchTable(val) { tcSearchStr=val.toLowerCase().trim(); tcRenderPage(1); }

function tcToggleCard(id, isActive) {
    var val=isActive?1:0;
    document.getElementById('tcToggleVal_'+id).value=val;
    var lbl=document.getElementById('tcLbl_'+id);
    if (lbl) { lbl.textContent=isActive?'Active':'Inactive'; lbl.className='tc-toggle-label '+(isActive?'is-active':'is-inactive'); }
    document.querySelectorAll('#tcTableBody tr[data-active]').forEach(function(row){
        if (row.querySelector('input[onchange*="tcToggleCard('+id+',"]')) row.setAttribute('data-active',val);
    });
    // Submit — redirect will show the single toast notification via ?notify=card_toggled
    document.getElementById('tcToggleForm_'+id).submit();
}

function tcShowAddModal() {
    tcResetForm();
    document.getElementById('tcModalTitle').textContent='Add Tool Card';
    document.getElementById('tcModal').classList.add('open');
    setTimeout(function(){document.getElementById('tcTitle').focus();},200);
}

function tcEditCard(card) {
    tcResetForm();
    document.getElementById('tcCardId').value      = card.id;
    document.getElementById('tcTitle').value       = card.title||'';
    document.getElementById('tcDesc').value        = card.description||'';
    document.getElementById('tcIcon').value        = card.icon||'bi-tools';
    document.getElementById('tcLink').value        = card.link||'#';
    document.getElementById('tcColorText').value   = card.color||'#25ABE1';
    document.getElementById('tcColorPicker').value = card.color||'#25ABE1';
    document.getElementById('tcOrder').value       = card.sort_order||0;
    document.getElementById('tcActive').checked    = (card.is_active==1);
    document.getElementById('tcModalTitle').textContent = 'Edit: '+card.title;
    // Set tool type
    tcSetToolType((card.tool_type === 'premium') ? 'premium' : 'free');
    tcUpdatePreview();
    document.getElementById('tcModal').classList.add('open');
    setTimeout(function(){document.getElementById('tcTitle').focus();},200);
}

function tcCloseModal() { document.getElementById('tcModal').classList.remove('open'); }
document.getElementById('tcModal').addEventListener('click',function(e){ if(e.target===this) tcCloseModal(); });

function tcResetForm() {
    document.getElementById('tcCardId').value      = 0;
    document.getElementById('tcTitle').value       = '';
    document.getElementById('tcDesc').value        = '';
    document.getElementById('tcIcon').value        = 'bi-tools';
    document.getElementById('tcLink').value        = '#';
    document.getElementById('tcColorText').value   = '#25ABE1';
    document.getElementById('tcColorPicker').value = '#25ABE1';
    document.getElementById('tcOrder').value       = 0;
    document.getElementById('tcActive').checked    = true;
    tcSetToolType('free');
    tcUpdatePreview();
}

// ── Tool Type Custom Dropdown ──
var tcTypeConfigs = {
    'free':    { label:'Free Tools',    iconBg:'#dcfce7', iconClr:'#16a34a', icon:'bi-unlock-fill', statClr:'#16a34a' },
    'premium': { label:'Premium Tools', iconBg:'#fef3c7', iconClr:'#d97706', icon:'bi-lock-fill',   statClr:'#d97706' }
};

function tcToggleTypeSelect() {
    var sel = document.getElementById('tcTypeSelect');
    sel.classList.toggle('open');
    if (sel.classList.contains('open')) {
        setTimeout(function() {
            document.addEventListener('click', tcCloseTypeSelectOutside, { once: true });
        }, 10);
    }
}
function tcCloseTypeSelectOutside(e) {
    var sel = document.getElementById('tcTypeSelect');
    if (sel && !sel.contains(e.target)) sel.classList.remove('open');
}

function tcSetToolType(value) {
    var cfg = tcTypeConfigs[value] || tcTypeConfigs['free'];
    document.getElementById('tcToolTypeHidden').value            = value;
    document.getElementById('tcTypeTriggerIcon').style.background = cfg.iconBg;
    document.getElementById('tcTypeTriggerIcon').style.color      = cfg.iconClr;
    document.getElementById('tcTypeTriggerIcon').innerHTML        = '<i class="bi '+cfg.icon+'"></i>';
    document.getElementById('tcTypeTriggerLabel').textContent     = cfg.label;
    document.getElementById('tcStatType').textContent             = cfg.label;
    document.getElementById('tcStatType').style.color             = cfg.statClr;
    document.querySelectorAll('.tc-type-option').forEach(function(o){
        o.classList.toggle('selected', o.getAttribute('data-value') === value);
    });
    document.getElementById('tcTypeSelect').classList.remove('open');
    // Update lock icon in live preview
    var lock = document.getElementById('tcPrevLock');
    if (lock) lock.style.display = (value === 'premium') ? 'flex' : 'none';
}

function tcSelectType(value, optionEl) {
    tcSetToolType(value);
    event.stopPropagation();
    tcUpdatePreview();
}

function tcUpdatePreview() {
    var title = document.getElementById('tcTitle').value || 'Card Title';
    var desc  = document.getElementById('tcDesc').value  || '';
    var icon  = document.getElementById('tcIcon').value  || 'bi-tools';
    var link  = document.getElementById('tcLink').value  || '#';
    var color = document.getElementById('tcColorText').value || '#25ABE1';
    if (!icon.startsWith('bi-')) icon = 'bi-'+icon.replace(/^bi-?/,'');
    document.getElementById('tcPrevIcon').style.background = color+'22';
    document.getElementById('tcPrevIcon').style.color      = color;
    document.getElementById('tcPrevIcon').innerHTML        = '<i class="bi '+icon+'"></i>';
    document.getElementById('tcIconInline').innerHTML      = '<i class="bi '+icon+'" style="color:'+color+'"></i>';
    document.getElementById('tcPrevTitle').textContent     = title;
    var de = document.getElementById('tcPrevDesc');
    if (desc) { de.style.display=''; de.textContent=desc; } else { de.style.display='none'; }
    document.getElementById('tcPrevBtn').style.background  = color;
    document.getElementById('tcPrevLink').textContent      = link;
    document.getElementById('tcStatIcon').textContent      = icon;
    document.getElementById('tcStatColor').textContent     = color;
    document.getElementById('tcStatColor').style.color     = color;
}

function tcConfirmDelete(id, name) {
    var o = document.createElement('div');
    o.style.cssText='position:fixed;inset:0;z-index:999997;background:rgba(14,79,114,.45);backdrop-filter:blur(5px);display:flex;align-items:center;justify-content:center;padding:16px;';
    o.innerHTML='<div style="background:#fff;border-radius:20px;padding:30px 26px;max-width:400px;width:100%;box-shadow:0 30px 80px rgba(0,0,0,.25);text-align:center;">'
        +'<div style="width:52px;height:52px;border-radius:50%;background:#fef2f2;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;"><i class="bi bi-trash3" style="font-size:22px;color:#ef4444;"></i></div>'
        +'<h3 style="font-size:17px;font-weight:800;color:#0d1b2a;margin:0 0 8px;">Delete Tool Card?</h3>'
        +'<p style="font-size:13px;color:#5a6a80;margin:0 0 20px;">Delete <strong>"'+name+'"</strong>? This cannot be undone.</p>'
        +'<div style="display:flex;gap:10px;justify-content:center;">'
        +'<button onclick="this.closest(\'div[style]\').remove()" style="padding:10px 22px;background:#f4f7fb;border:1.5px solid #e4eaf2;border-radius:11px;font-size:14px;font-weight:700;cursor:pointer;color:#0d1b2a;">Cancel</button>'
        +'<button id="tcDelBtn_'+id+'" style="padding:10px 22px;background:linear-gradient(135deg,#ef4444,#dc2626);border:none;border-radius:11px;font-size:14px;font-weight:700;cursor:pointer;color:#fff;">Yes, Delete</button>'
        +'</div></div>';
    document.body.appendChild(o);
    document.getElementById('tcDelBtn_'+id).addEventListener('click', function(){ o.remove(); document.getElementById('tcDelForm_'+id).submit(); });
    o.addEventListener('click', function(e){ if(e.target===this) this.remove(); });
}

// ===== TOAST NOTIFICATION — Bottom-right corner, screenshot-style =====
var _tcToastTimer   = null;
var _tcCurrentToast = null;

function tcGetToastIcon(type) {
    if (type === 'success') return '<i class="bi bi-check-circle-fill"></i>';
    if (type === 'danger')  return '<i class="bi bi-trash3-fill"></i>';
    if (type === 'info')    return '<i class="bi bi-toggles"></i>';
    if (type === 'warning') return '<i class="bi bi-exclamation-triangle-fill"></i>';
    return '<i class="bi bi-bell-fill"></i>';
}

function tcDismissToast() {
    if (!_tcCurrentToast) return;
    var t = _tcCurrentToast;
    _tcCurrentToast = null;
    if (_tcToastTimer) { clearTimeout(_tcToastTimer); _tcToastTimer = null; }
    t.classList.add('tc-toast-hide');
    setTimeout(function() { if (t && t.parentNode) t.parentNode.removeChild(t); }, 350);
}

function tcShowToast(message, type) {
    var container = document.getElementById('tcToastContainer');
    if (!container) return;
    // Remove previous toast immediately (no delay — prevents race condition)
    if (_tcCurrentToast) {
        if (_tcToastTimer) { clearTimeout(_tcToastTimer); _tcToastTimer = null; }
        var old = _tcCurrentToast;
        _tcCurrentToast = null;
        if (old && old.parentNode) old.parentNode.removeChild(old);
    }
    var resolvedType = type || 'success';
    var iconHtml     = tcGetToastIcon(resolvedType);
    var toast        = document.createElement('div');
    toast.className  = 'tc-toast tc-toast-' + resolvedType;
    toast.innerHTML  =
        '<div class="tc-toast-inner">' +
            '<div class="tc-toast-icon-wrap">' + iconHtml + '</div>' +
            '<div class="tc-toast-text">' + message + '</div>' +
        '</div>' +
        '<button class="tc-toast-close" aria-label="Dismiss"><i class="bi bi-x-lg"></i></button>';
    container.appendChild(toast);
    _tcCurrentToast = toast;
    toast.querySelector('.tc-toast-close').addEventListener('click', function() { tcDismissToast(); });
    // Auto-dismiss after 2.5 seconds
    _tcToastTimer = setTimeout(function() { tcDismissToast(); }, 2500);
}

// ===== Clean URL — prevents browser re-submit and re-toast on refresh =====
if (window.history && window.history.replaceState) {
    window.history.replaceState({}, document.title, window.location.pathname);
}

// ===== Fire notification from redirect ?notify= param (placed after all JS defined) =====
<?php if ($tcNotifyMsg): ?>
tcShowToast(<?= json_encode($tcNotifyMsg) ?>, <?= json_encode($tcNotifyType) ?>);
<?php endif; ?>

document.addEventListener('DOMContentLoaded', function() { tcRenderPage(1); });
</script>

<?php include __DIR__.'/../includes/admin_footer.php'; ?>