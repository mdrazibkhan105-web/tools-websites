<?php
$sess        = requireLogin();
$pageTitle   = 'FAQs Manager';
$currentPath = 'faqs';
$db          = getDB();

// ===== Handle POST Actions =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id       = (int)($_POST['id']         ?? 0);
        $question = trim($_POST['question']    ?? '');
        $answer   = trim($_POST['answer']      ?? '');
        $order    = (int)($_POST['sort_order'] ?? 0);
        $active   = isset($_POST['is_active']) ? 1 : 0;
        if ($question && $answer) {
            if ($id > 0) {
                $stmt = $db->prepare("UPDATE faqs SET question=?,answer=?,sort_order=?,is_active=? WHERE id=?");
                $stmt->bind_param("ssiii", $question, $answer, $order, $active, $id);
                $stmt->execute();
                logActivity($sess['user_id'], 'faq_saved', substr($question, 0, 50));
                header('Location: /admin/faqs?notify=faq_updated&faq_q=' . urlencode(mb_strimwidth($question, 0, 50, '…'))); exit;
            } else {
                $stmt = $db->prepare("INSERT INTO faqs (question,answer,sort_order,is_active) VALUES(?,?,?,?)");
                $stmt->bind_param("ssii", $question, $answer, $order, $active);
                $stmt->execute();
                logActivity($sess['user_id'], 'faq_saved', substr($question, 0, 50));
                header('Location: /admin/faqs?notify=faq_created&faq_q=' . urlencode(mb_strimwidth($question, 0, 50, '…'))); exit;
            }
        }
        header('Location: /admin/faqs'); exit;
    }

    if ($action === 'delete') {
        $id = (int)$_POST['id'];
        $db->query("DELETE FROM faqs WHERE id=$id");
        logActivity($sess['user_id'], 'faq_deleted', "ID: $id");
        header('Location: /admin/faqs?notify=faq_deleted'); exit;
    }

    if ($action === 'toggle') {
        $id         = (int)$_POST['id'];
        $new_status = (int)$_POST['new_status'];
        $stmt       = $db->prepare("UPDATE faqs SET is_active=? WHERE id=?");
        $stmt->bind_param("ii", $new_status, $id);
        $stmt->execute();
        $statusLabel = $new_status ? 'activated' : 'deactivated';
        header('Location: /admin/faqs?notify=faq_toggled&status=' . $statusLabel); exit;
    }
}

// Fetch all FAQs
$faqs         = $db->query("SELECT * FROM faqs ORDER BY sort_order ASC, id ASC")->fetch_all(MYSQLI_ASSOC);
$totalFaqs    = count($faqs);
$activeFaqs   = count(array_filter($faqs, fn($f) => $f['is_active'] == 1));
$inactiveFaqs = $totalFaqs - $activeFaqs;

include __DIR__ . '/../includes/admin_header.php';

// ===== Notification message from redirect (PRG pattern) =====
$fqNotifyMsg  = '';
$fqNotifyType = 'success';
if (isset($_GET['notify'])) {
    $n  = $_GET['notify'];
    $fq = htmlspecialchars(urldecode($_GET['faq_q'] ?? ''));
    $st = htmlspecialchars($_GET['status'] ?? '');
    if ($n === 'faq_created') { $fqNotifyType = 'success'; $fqNotifyMsg = 'FAQ added successfully' . ($fq ? ': <strong>"' . $fq . '"</strong>' : '.'); }
    if ($n === 'faq_updated') { $fqNotifyType = 'success'; $fqNotifyMsg = 'FAQ updated successfully' . ($fq ? ': <strong>"' . $fq . '"</strong>' : '.'); }
    if ($n === 'faq_deleted') { $fqNotifyType = 'danger';  $fqNotifyMsg = 'FAQ has been deleted successfully.'; }
    if ($n === 'faq_toggled') { $fqNotifyType = 'info';    $fqNotifyMsg = 'FAQ status changed to <strong>' . $st . '</strong>.'; }
}
?>
<style>
:root{--fq-yellow:#FBA504;--fq-yd:#e8940a;--fq-blue:#25ABE1;--fq-navy:#0e4f72;--fq-green:#22c55e;--fq-red:#ef4444;--fq-border:#e4eaf2;--fq-white:#fff;--fq-text:#0d1b2a;--fq-sub:#5a6a80;}

/* ===== PAGE HEADER ===== */
.fq-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:nowrap;gap:12px;}
.fq-header-left{display:flex;align-items:center;gap:14px;flex:1;min-width:0;}
.fq-header h1{font-size:22px;font-weight:900;color:var(--fq-text);display:flex;align-items:center;gap:10px;margin:0 0 4px;white-space:nowrap;}
.fq-header h1 i{color:var(--fq-yellow);}
.fq-breadcrumb{display:flex;align-items:center;gap:6px;font-size:12px;color:var(--fq-sub);}
.fq-breadcrumb a{color:var(--fq-blue);text-decoration:none;font-weight:600;}

/* Add Button — desktop full */
.btn-add-faq{display:inline-flex;align-items:center;gap:8px;padding:10px 20px;background:linear-gradient(135deg,var(--fq-yellow),var(--fq-yd));color:#fff;border:none;border-radius:12px;font-size:14px;font-weight:700;cursor:pointer;transition:all .25s;box-shadow:0 5px 18px rgba(251,165,4,.30);white-space:nowrap;flex-shrink:0;}
.btn-add-faq:hover{transform:translateY(-2px);box-shadow:0 9px 26px rgba(251,165,4,.40);}

/* Add Button — compact for tablet/mobile */
.btn-add-faq-compact{display:none;align-items:center;gap:6px;padding:8px 14px;background:linear-gradient(135deg,var(--fq-yellow),var(--fq-yd));color:#fff;border:none;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;transition:all .25s;box-shadow:0 4px 14px rgba(251,165,4,.30);white-space:nowrap;flex-shrink:0;}
.btn-add-faq-compact:hover{transform:translateY(-1px);box-shadow:0 7px 18px rgba(251,165,4,.40);}

/* Stat Cards */
.fq-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:22px;}
.fq-stat-card{background:var(--fq-white);border:1.5px solid var(--fq-border);border-radius:13px;padding:13px 14px;cursor:pointer;transition:all .22s;position:relative;overflow:hidden;box-shadow:0 1px 6px rgba(0,0,0,.04);display:flex;align-items:center;gap:12px;}
.fq-stat-card.no-click{cursor:default;}
.fq-stat-card::after{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:var(--fq-accent,var(--fq-blue));border-radius:13px 13px 0 0;opacity:0;transition:opacity .22s;}
.fq-stat-card:not(.no-click):hover,.fq-stat-card.fq-active{border-color:var(--fq-accent,var(--fq-blue));box-shadow:0 6px 22px rgba(0,0,0,.09);transform:translateY(-2px);}
.fq-stat-card:not(.no-click):hover::after,.fq-stat-card.fq-active::after{opacity:1;}
.fq-stat-card.fq-active{background:#f8fcff;}
.fq-stat-icon{width:38px;height:38px;border-radius:10px;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:17px;}
.fq-stat-val{font-size:22px;font-weight:900;line-height:1;margin-bottom:2px;}
.fq-stat-lbl{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--fq-sub);line-height:1.2;}
.fq-pagelist-val{font-size:18px;font-weight:900;line-height:1;margin-bottom:2px;color:var(--fq-navy);}

/* Filter bar */
.fq-filter-bar{padding:9px 20px;background:#f0f7ff;border-bottom:1.5px solid var(--fq-border);display:none;align-items:center;gap:10px;font-size:13px;font-weight:600;color:var(--fq-navy);}
.fq-filter-bar.show{display:flex;}
.fq-clear-filter{margin-left:auto;background:none;border:1.5px solid var(--fq-border);color:var(--fq-sub);cursor:pointer;border-radius:8px;padding:4px 12px;font-size:12px;font-weight:600;transition:all .2s;}
.fq-clear-filter:hover{background:var(--fq-red);color:#fff;border-color:var(--fq-red);}

/* Table Card */
.fq-table-card{background:var(--fq-white);border:1.5px solid var(--fq-border);border-radius:18px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.05);margin-bottom:20px;}
.fq-table-header{padding:15px 20px;border-bottom:1.5px solid var(--fq-border);display:flex;align-items:center;justify-content:space-between;background:linear-gradient(135deg,#f8fafc,var(--fq-white));flex-wrap:wrap;gap:12px;}
.fq-table-header h3{font-size:15px;font-weight:800;color:var(--fq-text);display:flex;align-items:center;gap:8px;margin:0;}
.fq-table-header h3 i{color:var(--fq-yellow);}
.fq-badge{background:#e8f6fd;color:var(--fq-blue);font-size:11px;font-weight:700;padding:2px 10px;border-radius:50px;}

.fq-search-box{display:flex;align-items:center;gap:8px;background:#f4f7fb;border:1.5px solid var(--fq-border);border-radius:10px;padding:7px 14px;min-width:200px;transition:border .2s;}
.fq-search-box:focus-within{border-color:var(--fq-blue);background:#fff;}
.fq-search-box i{color:#aab4c4;font-size:13px;}
.fq-search-box input{border:none;background:transparent;outline:none;font-size:13px;color:var(--fq-text);width:100%;}

/* Table */
.fq-table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch;}
.fq-table{width:100%;border-collapse:collapse;min-width:540px;}
.fq-table thead th{background:#f8fafc;padding:11px 15px;text-align:left;font-size:11px;font-weight:800;color:var(--fq-sub);text-transform:uppercase;letter-spacing:.6px;border-bottom:1.5px solid var(--fq-border);white-space:nowrap;}
.fq-table tbody td{padding:13px 15px;border-bottom:1px solid #f0f4f8;font-size:13px;vertical-align:middle;}
.fq-table tbody tr{transition:background .15s;}
.fq-table tbody tr:hover{background:#f8fcff;}
.fq-table tbody tr:last-child td{border-bottom:none;}

.order-badge{display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:8px;background:#f0f4f8;font-size:12px;font-weight:800;color:var(--fq-navy);border:1.5px solid var(--fq-border);}
.fq-q-cell strong{font-size:13px;font-weight:700;color:var(--fq-text);display:block;margin-bottom:3px;line-height:1.4;}
.fq-ans-preview{font-size:12px;color:var(--fq-sub);line-height:1.5;}

/* Toggle */
.fq-toggle-wrap{display:flex;align-items:center;gap:8px;}
.fq-toggle{position:relative;display:inline-block;width:44px;height:24px;flex-shrink:0;}
.fq-toggle input{opacity:0;width:0;height:0;position:absolute;}
.fq-toggle-slider{position:absolute;cursor:pointer;inset:0;background:var(--fq-red);border-radius:24px;transition:background .3s;}
.fq-toggle-slider::before{content:'';position:absolute;width:18px;height:18px;border-radius:50%;left:3px;top:3px;background:#fff;box-shadow:0 1px 4px rgba(0,0,0,.2);transition:transform .3s cubic-bezier(.4,0,.2,1);}
.fq-toggle input:checked+.fq-toggle-slider{background:var(--fq-green);}
.fq-toggle input:checked+.fq-toggle-slider::before{transform:translateX(20px);}
.fq-toggle-lbl{font-size:12px;font-weight:700;}
.fq-toggle-lbl.active{color:var(--fq-green);}
.fq-toggle-lbl.inactive{color:var(--fq-red);}

/* Action buttons */
.fq-actions{display:flex;align-items:center;gap:6px;}
.btn-edit-faq{display:inline-flex;align-items:center;gap:5px;padding:6px 11px;background:#fff4e0;color:#b45309;border:1.5px solid rgba(251,165,4,.25);border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;transition:all .2s;}
.btn-edit-faq:hover{background:var(--fq-yellow);color:#fff;border-color:var(--fq-yellow);}
.btn-del-faq{display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;background:#fef2f2;color:var(--fq-red);border:1.5px solid rgba(239,68,68,.2);border-radius:8px;font-size:14px;cursor:pointer;transition:all .2s;}
.btn-del-faq:hover{background:var(--fq-red);color:#fff;border-color:var(--fq-red);}

/* Pagination */
.fq-pagination{display:flex;align-items:center;justify-content:center;gap:6px;padding:16px 20px;border-top:1.5px solid var(--fq-border);flex-wrap:wrap;}
.fq-page-btn{width:36px;height:36px;border-radius:9px;border:1.5px solid var(--fq-border);background:var(--fq-white);font-size:13px;font-weight:700;cursor:pointer;color:var(--fq-text);display:flex;align-items:center;justify-content:center;transition:all .2s;}
.fq-page-btn:hover{border-color:var(--fq-blue);color:var(--fq-blue);background:#e8f6fd;}
.fq-page-btn.active{background:var(--fq-blue);color:#fff;border-color:var(--fq-blue);}
.fq-page-btn:disabled{opacity:.4;cursor:default;pointer-events:none;}
.fq-page-info{font-size:12px;color:var(--fq-sub);font-weight:600;padding:0 6px;}

/* Empty */
.fq-empty{text-align:center;padding:60px 24px;color:var(--fq-sub);}
.fq-empty i{font-size:50px;display:block;margin-bottom:14px;opacity:.2;}
.fq-empty p{font-size:15px;font-weight:600;margin-bottom:6px;color:#4a5568;}

/* Modal */
.fq-modal-overlay{position:fixed;inset:0;background:rgba(14,79,114,.42);backdrop-filter:blur(5px);z-index:9999;display:none;align-items:center;justify-content:center;padding:20px;overflow-y:auto;}
.fq-modal-overlay.show{display:flex;}
.fq-modal{background:#fff;border-radius:20px;width:100%;max-width:700px;max-height:92vh;overflow-y:auto;box-shadow:0 40px 100px rgba(0,0,0,.22);animation:fqIn .3s cubic-bezier(.34,1.56,.64,1);}
@keyframes fqIn{from{opacity:0;transform:scale(.93) translateY(30px);}to{opacity:1;transform:scale(1) translateY(0);}}
.fq-modal-header{padding:20px 26px;background:linear-gradient(135deg,var(--fq-navy),var(--fq-blue));border-radius:20px 20px 0 0;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:2;}
.fq-modal-header h2{color:#fff;font-size:17px;font-weight:800;margin:0;display:flex;align-items:center;gap:9px;}
.fq-modal-header p{color:rgba(255,255,255,.75);font-size:12px;margin:3px 0 0;}
.fq-modal-close{width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,.15);border:none;color:#fff;font-size:18px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .2s;flex-shrink:0;}
.fq-modal-close:hover{background:rgba(255,255,255,.28);}
.fq-modal-body{padding:24px 26px;}

.fq-form-group{margin-bottom:18px;}
.fq-form-label{display:block;font-size:11px;font-weight:800;color:var(--fq-text);text-transform:uppercase;letter-spacing:.5px;margin-bottom:7px;}
.fq-form-label span{color:var(--fq-red);margin-left:2px;}
.fq-form-ctrl{width:100%;padding:10px 14px;border:1.5px solid var(--fq-border);border-radius:10px;font-size:14px;outline:none;background:#fafcff;color:var(--fq-text);transition:border .2s,box-shadow .2s;font-family:inherit;}
.fq-form-ctrl:focus{border-color:var(--fq-blue);background:#fff;box-shadow:0 0 0 3px rgba(37,171,225,.1);}
.fq-form-ctrl::placeholder{color:#b0bac9;}
textarea.fq-form-ctrl{resize:vertical;min-height:100px;line-height:1.6;}
.fq-two-col{display:grid;grid-template-columns:1fr 1fr;gap:16px;}

/* Preview */
.fq-preview-section{background:linear-gradient(135deg,#f4f7fb,#eef2f8);border:1px solid var(--fq-border);border-radius:14px;padding:18px;margin-bottom:18px;}
.fq-preview-label{font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.8px;color:var(--fq-sub);margin-bottom:12px;display:flex;align-items:center;gap:6px;}
.fq-preview-label i{color:var(--fq-yellow);}
.fq-preview-item{background:#fff;border-radius:12px;border:1px solid var(--fq-border);overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,.05);}
.fq-preview-q{padding:12px 15px;display:flex;align-items:center;justify-content:space-between;}
.fq-preview-q-text{font-size:13px;font-weight:700;color:var(--fq-navy);flex:1;}
.fq-preview-icon{width:26px;height:26px;border-radius:50%;background:var(--fq-yellow);color:#fff;display:flex;align-items:center;justify-content:center;font-size:12px;flex-shrink:0;}
.fq-preview-a{padding:11px 15px 13px;font-size:12px;color:#4a5568;line-height:1.6;border-top:1px solid #f0f4f8;}

/* Modal footer */
.fq-modal-footer{padding:15px 26px;border-top:1.5px solid var(--fq-border);display:flex;align-items:center;justify-content:flex-end;gap:10px;background:#fafbfc;border-radius:0 0 20px 20px;position:sticky;bottom:0;z-index:2;}
.btn-save-faq{display:inline-flex;align-items:center;gap:8px;padding:10px 24px;background:linear-gradient(135deg,var(--fq-yellow),var(--fq-yd));color:#fff;border:none;border-radius:12px;font-size:14px;font-weight:700;cursor:pointer;transition:all .25s;box-shadow:0 4px 16px rgba(251,165,4,.30);}
.btn-save-faq:hover{transform:translateY(-1px);box-shadow:0 6px 20px rgba(251,165,4,.40);}
.btn-cancel-modal{display:inline-flex;align-items:center;gap:8px;padding:10px 18px;background:#f4f7fb;color:var(--fq-sub);border:1.5px solid var(--fq-border);border-radius:12px;font-size:14px;font-weight:700;cursor:pointer;transition:all .2s;}
.btn-cancel-modal:hover{background:#e8edf4;color:var(--fq-navy);}

/* Checkbox */
.fq-check-wrap{display:flex;align-items:center;gap:10px;padding:11px 14px;background:#f4f7fb;border-radius:10px;border:1.5px solid var(--fq-border);cursor:pointer;transition:border .2s,background .2s;}
.fq-check-wrap:hover{border-color:var(--fq-green);background:rgba(34,197,94,.04);}
.fq-check-wrap input[type="checkbox"]{width:17px;height:17px;accent-color:var(--fq-green);cursor:pointer;}
.fq-check-lbl{font-size:13px;font-weight:700;color:var(--fq-navy);cursor:pointer;user-select:none;}

/* ===== TOAST NOTIFICATION — Bottom-right corner, screenshot-style ===== */
#fqToastContainer{
    position:fixed;
    bottom:28px;
    right:28px;
    left:auto;
    z-index:9999999;
    pointer-events:none;
    display:flex;
    flex-direction:column;
    gap:10px;
    align-items:flex-end;
    max-width:380px;
    width:calc(100vw - 56px);
}
.fq-toast{
    display:flex;
    align-items:center;
    gap:0;
    padding:14px 16px 14px 0;
    border-radius:12px;
    font-size:14px;
    font-weight:600;
    color:#1a2533;
    background:#ffffff;
    box-shadow:0 4px 24px rgba(0,0,0,.13),0 1px 6px rgba(0,0,0,.07);
    pointer-events:auto;
    animation:fqToastIn .38s cubic-bezier(.34,1.56,.64,1) both;
    min-width:260px;
    max-width:380px;
    width:100%;
    position:relative;
    border:1.5px solid #e4eaf2;
    overflow:hidden;
}
/* Colored left accent bar */
.fq-toast::before{
    content:'';
    display:block;
    width:5px;
    position:absolute;
    left:0;top:0;bottom:0;
    border-radius:12px 0 0 12px;
}
.fq-toast-inner{display:flex;align-items:center;gap:11px;flex:1;padding-left:17px;}
.fq-toast-icon-wrap{
    width:34px;height:34px;
    border-radius:50%;
    display:flex;align-items:center;justify-content:center;
    font-size:16px;
    flex-shrink:0;
}
.fq-toast-text{flex:1;font-size:13.5px;font-weight:600;color:#1a2533;line-height:1.45;white-space:normal;word-break:break-word;}
.fq-toast-close{
    background:none;border:none;cursor:pointer;
    color:#a0aec0;font-size:15px;
    padding:4px 8px 4px 4px;
    line-height:1;
    display:flex;align-items:center;justify-content:center;
    flex-shrink:0;border-radius:6px;
    transition:color .18s,background .18s;
}
.fq-toast-close:hover{color:#5a6a80;background:#f0f4f8;}

/* Type colors */
.fq-toast.fq-toast-success::before{background:#22c55e;}
.fq-toast.fq-toast-success .fq-toast-icon-wrap{background:#dcfce7;color:#16a34a;}
.fq-toast.fq-toast-danger::before{background:#ef4444;}
.fq-toast.fq-toast-danger .fq-toast-icon-wrap{background:#fef2f2;color:#ef4444;}
.fq-toast.fq-toast-info::before{background:#25ABE1;}
.fq-toast.fq-toast-info .fq-toast-icon-wrap{background:#e8f6fd;color:#0e4f72;}
.fq-toast.fq-toast-warning::before{background:#FBA504;}
.fq-toast.fq-toast-warning .fq-toast-icon-wrap{background:#fff4e0;color:#b45309;}

.fq-toast.fq-toast-hide{animation:fqToastOut .3s ease both;}
@keyframes fqToastIn{from{opacity:0;transform:translateX(60px) scale(.95);}to{opacity:1;transform:translateX(0) scale(1);}}
@keyframes fqToastOut{from{opacity:1;transform:translateX(0) scale(1);}to{opacity:0;transform:translateX(30px) scale(.96);}}

/* ===== RESPONSIVE ===== */
@media(max-width:1024px){
    .fq-stats{grid-template-columns:repeat(2,1fr);}
    /* Show compact add button, hide desktop full button */
    .btn-add-faq{display:none;}
    .btn-add-faq-compact{display:inline-flex;}
}
@media(max-width:767px){
    .fq-stats{grid-template-columns:repeat(2,1fr);}
    .fq-header h1{font-size:17px;}
    .fq-header h1 i{font-size:18px;}
    .fq-modal{max-height:95vh;border-radius:16px;}
    .fq-modal-header{border-radius:16px 16px 0 0;padding:16px 18px;}
    .fq-modal-footer{border-radius:0 0 16px 16px;padding:12px 18px;flex-wrap:wrap;}
    .btn-save-faq,.btn-cancel-modal{flex:1;justify-content:center;}
    .fq-modal-body{padding:18px;}
    .fq-table-header{flex-direction:column;align-items:flex-start;}
    .fq-search-box{min-width:100%;width:100%;}
    .fq-two-col{grid-template-columns:1fr;}
    .fq-table thead th:nth-child(1),.fq-table tbody td:nth-child(1){display:none;}
    /* Toast responsive — tablet */
    #fqToastContainer{right:16px;bottom:20px;max-width:320px;width:calc(100vw - 32px);}
    .fq-toast{min-width:0;max-width:320px;font-size:13px;}
}
@media(max-width:480px){
    .fq-stats{grid-template-columns:1fr 1fr;}
    .fq-header h1{font-size:15px;}
    /* Toast responsive — mobile */
    #fqToastContainer{right:10px;left:10px;bottom:14px;max-width:100%;width:auto;align-items:stretch;}
    .fq-toast{min-width:0;max-width:100%;font-size:13px;border-radius:10px;padding:12px 12px 12px 0;}
    .fq-toast-icon-wrap{width:30px;height:30px;font-size:14px;}
    .fq-toast-text{font-size:13px;}
}
</style>

<!-- Toast Container -->
<div id="fqToastContainer"></div>

<!-- Hidden forms -->
<?php foreach ($faqs as $faq): ?>
<form method="POST" id="fqDelForm_<?= $faq['id'] ?>" style="display:none;">
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="id"     value="<?= (int)$faq['id'] ?>">
</form>
<form method="POST" id="fqTogForm_<?= $faq['id'] ?>" style="display:none;">
    <input type="hidden" name="action"     value="toggle">
    <input type="hidden" name="id"         value="<?= (int)$faq['id'] ?>">
    <input type="hidden" name="new_status" id="fqTogVal_<?= $faq['id'] ?>" value="<?= $faq['is_active'] ? 0 : 1 ?>">
</form>
<?php endforeach; ?>

<!-- ===== PAGE HEADER ===== -->
<div class="fq-header">
    <div class="fq-header-left">
        <div>
            <h1><i class="bi bi-question-circle-fill"></i> FAQs Manager</h1>
            <div class="fq-breadcrumb">
                <a href="/admin/dashboard">Dashboard</a>
                <i class="bi bi-chevron-right" style="font-size:10px;"></i>
                FAQs
            </div>
        </div>
    </div>
    <!-- Desktop: full button (hidden on tablet/mobile via CSS) -->
    <button class="btn-add-faq" onclick="fqOpenAdd()">
        <i class="bi bi-plus-circle-fill"></i> Add New FAQ
    </button>
    <!-- Tablet / Mobile: compact button (shown only on <=1024px via CSS) -->
    <button class="btn-add-faq-compact" onclick="fqOpenAdd()">
        <i class="bi bi-plus-circle-fill"></i> Add FAQ
    </button>
</div>

<!-- ===== STAT CARDS ===== -->
<div class="fq-stats">
    <!-- Total — clickable -->
    <div class="fq-stat-card fq-active" style="--fq-accent:#25ABE1;" onclick="fqFilter('all',this)">
        <div class="fq-stat-icon" style="background:#e8f6fd;color:#25ABE1;"><i class="bi bi-collection-fill"></i></div>
        <div><div class="fq-stat-val" style="color:#25ABE1;"><?= $totalFaqs ?></div><div class="fq-stat-lbl">Total FAQs</div></div>
    </div>
    <!-- Active — clickable -->
    <div class="fq-stat-card" style="--fq-accent:#22c55e;" onclick="fqFilter('active',this)">
        <div class="fq-stat-icon" style="background:#dcfce7;color:#22c55e;"><i class="bi bi-check-circle-fill"></i></div>
        <div><div class="fq-stat-val" style="color:#22c55e;"><?= $activeFaqs ?></div><div class="fq-stat-lbl">Active FAQs</div></div>
    </div>
    <!-- Inactive — clickable -->
    <div class="fq-stat-card" style="--fq-accent:#ef4444;" onclick="fqFilter('inactive',this)">
        <div class="fq-stat-icon" style="background:#fef2f2;color:#ef4444;"><i class="bi bi-x-circle-fill"></i></div>
        <div><div class="fq-stat-val" style="color:#ef4444;"><?= $inactiveFaqs ?></div><div class="fq-stat-lbl">Inactive FAQs</div></div>
    </div>
    <!-- Page List — NOT clickable -->
    <div class="fq-stat-card no-click" style="--fq-accent:#8b5cf6;">
        <div class="fq-stat-icon" style="background:#f0e8fd;color:#8b5cf6;"><i class="bi bi-list-ol"></i></div>
        <div>
            <div class="fq-pagelist-val"><span id="fqCurPage">1</span>/<span id="fqTotPages">1</span></div>
            <div class="fq-stat-lbl">Page List</div>
        </div>
    </div>
</div>

<!-- ===== TABLE CARD ===== -->
<div class="fq-table-card">
    <div class="fq-table-header">
        <h3>
            <i class="bi bi-list-ul"></i> All FAQs
            <span class="fq-badge" id="fqBadge"><?= $totalFaqs ?> total</span>
        </h3>
        <div class="fq-search-box">
            <i class="bi bi-search"></i>
            <input type="text" id="fqSearchInput" placeholder="Search FAQs..." oninput="fqSearch(this.value)">
        </div>
    </div>

    <!-- Filter bar -->
    <div class="fq-filter-bar" id="fqFilterBar">
        <i class="bi bi-funnel-fill" style="color:#25ABE1;"></i>
        <span id="fqFilterText">Showing all</span>
        <button class="fq-clear-filter" onclick="fqFilter('all',document.querySelector('.fq-stat-card'))">
            <i class="bi bi-x"></i> Clear Filter
        </button>
    </div>

    <div class="fq-table-wrap">
        <table class="fq-table">
            <thead>
                <tr>
                    <th style="width:40px;">#</th>
                    <th style="width:56px;">Order</th>
                    <th>Question &amp; Answer</th>
                    <th style="width:130px;">Status</th>
                    <th style="width:115px;">Actions</th>
                </tr>
            </thead>
            <tbody id="fqTableBody">
                <?php if (empty($faqs)): ?>
                <tr>
                    <td colspan="5">
                        <div class="fq-empty">
                            <i class="bi bi-question-circle"></i>
                            <p>No FAQs added yet</p>
                            <span>Click "Add New FAQ" to create your first FAQ</span>
                        </div>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($faqs as $idx => $faq): ?>
                <tr data-active="<?= ($faq['is_active']==1)?'1':'0' ?>"
                    data-faq-search="<?= htmlspecialchars(strtolower($faq['question'].' '.$faq['answer'])) ?>"
                    data-idx="<?= $idx ?>">
                    <td style="color:var(--fq-sub);font-weight:700;" class="fq-row-num"><?= $idx+1 ?></td>
                    <td><div class="order-badge"><?= (int)$faq['sort_order'] ?></div></td>
                    <td>
                        <div class="fq-q-cell">
                            <strong><?= htmlspecialchars($faq['question']) ?></strong>
                            <div class="fq-ans-preview">
                                <?= htmlspecialchars(mb_substr($faq['answer'],0,90)) ?><?= mb_strlen($faq['answer'])>90?'…':'' ?>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="fq-toggle-wrap">
                            <label class="fq-toggle">
                                <input type="checkbox" <?= $faq['is_active']?'checked':'' ?>
                                    onchange="fqToggle(<?= (int)$faq['id'] ?>,this.checked)">
                                <span class="fq-toggle-slider"></span>
                            </label>
                            <span class="fq-toggle-lbl <?= $faq['is_active']?'active':'inactive' ?>"
                                  id="fqLbl_<?= (int)$faq['id'] ?>">
                                <?= $faq['is_active']?'Active':'Inactive' ?>
                            </span>
                        </div>
                    </td>
                    <td>
                        <div class="fq-actions">
                            <button class="btn-edit-faq" onclick="fqOpenEdit(<?= (int)$faq['id'] ?>)">
                                <i class="bi bi-pencil-fill"></i> Edit
                            </button>
                            <button class="btn-del-faq" title="Delete"
                                onclick="fqConfirmDel(<?= (int)$faq['id'] ?>,'<?= addslashes(htmlspecialchars($faq['question'])) ?>')">
                                <i class="bi bi-trash3-fill"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="fq-pagination" id="fqPagination"></div>
</div>

<!-- ===== MODAL ===== -->
<div class="fq-modal-overlay" id="fqModalOverlay">
    <div class="fq-modal">
        <div class="fq-modal-header">
            <div>
                <h2 id="fqModalTitle"><i class="bi bi-plus-circle-fill"></i> Add New FAQ</h2>
                <p>Fill in question and answer — preview updates live below</p>
            </div>
            <button class="fq-modal-close" onclick="fqCloseModal()"><i class="bi bi-x-lg"></i></button>
        </div>

        <div class="fq-modal-body">
            <form method="POST" id="fqModalForm">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" id="fqModalId" value="0">

                <div class="fq-form-group">
                    <label class="fq-form-label" for="fqModalQ">Question <span>*</span></label>
                    <input type="text" class="fq-form-ctrl" id="fqModalQ" name="question"
                           placeholder="e.g. How do I get started?" required
                           oninput="fqUpdatePreview()" autocomplete="off">
                </div>

                <div class="fq-form-group">
                    <label class="fq-form-label" for="fqModalA">Answer <span>*</span></label>
                    <textarea class="fq-form-ctrl" id="fqModalA" name="answer" rows="4"
                              placeholder="Write a clear and helpful answer..."
                              required oninput="fqUpdatePreview()"></textarea>
                </div>

                <!-- Live Preview -->
                <div class="fq-preview-section">
                    <div class="fq-preview-label"><i class="bi bi-eye-fill"></i> Live Preview — How it looks on the website</div>
                    <div class="fq-preview-item">
                        <div class="fq-preview-q">
                            <div class="fq-preview-q-text" id="fqPrevQ">Your question will appear here...</div>
                            <div class="fq-preview-icon"><i class="bi bi-chevron-down"></i></div>
                        </div>
                        <div class="fq-preview-a" id="fqPrevA">Your answer will appear here...</div>
                    </div>
                </div>

                <div class="fq-two-col">
                    <div class="fq-form-group">
                        <label class="fq-form-label" for="fqModalOrder">Sort Order</label>
                        <input type="number" class="fq-form-ctrl" id="fqModalOrder" name="sort_order" value="0" min="0" placeholder="0">
                        <div style="font-size:11px;color:var(--fq-sub);margin-top:5px;">Lower number = shown first</div>
                    </div>
                    <div class="fq-form-group">
                        <label class="fq-form-label">Status</label>
                        <label class="fq-check-wrap" for="fqModalActive">
                            <input type="checkbox" id="fqModalActive" name="is_active" value="1" checked>
                            <span class="fq-check-lbl">Active — Visible on website</span>
                        </label>
                    </div>
                </div>
            </form>
        </div>

        <div class="fq-modal-footer">
            <button class="btn-cancel-modal" type="button" onclick="fqCloseModal()"><i class="bi bi-x-lg"></i> Cancel</button>
            <button class="btn-save-faq" type="button" onclick="fqSubmitForm()"><i class="bi bi-save-fill"></i> Save FAQ</button>
        </div>
    </div>
</div>

<script>
var allFaqsData = <?= json_encode($faqs) ?>;

// ===== PAGINATION =====
var FQ_PER   = 10;
var fqPage   = 1;
var fqFilter_= 'all';
var fqSearch_= '';

function fqGetVis() {
    return Array.from(document.querySelectorAll('#fqTableBody tr[data-active]')).filter(function(r){
        var a=r.getAttribute('data-active'), s=r.getAttribute('data-faq-search');
        var mf=fqFilter_==='all'||(fqFilter_==='active'&&a==='1')||(fqFilter_==='inactive'&&a==='0');
        var ms=!fqSearch_||s.indexOf(fqSearch_)!==-1;
        return mf&&ms;
    });
}

function fqRenderPage(p) {
    fqPage=p;
    var vis=fqGetVis(), total=vis.length, tp=Math.max(1,Math.ceil(total/FQ_PER));
    if(fqPage>tp) fqPage=tp;
    var st=(fqPage-1)*FQ_PER, en=st+FQ_PER;
    document.querySelectorAll('#fqTableBody tr[data-active]').forEach(function(r){r.style.display='none';});
    vis.forEach(function(r,i){
        if(i>=st&&i<en){r.style.display=''; var n=r.querySelector('.fq-row-num'); if(n) n.textContent=i+1;}
    });
    document.getElementById('fqCurPage').textContent=fqPage;
    document.getElementById('fqTotPages').textContent=tp;
    document.getElementById('fqBadge').textContent=total+' shown';
    fqRenderPag(tp);
}

function fqRenderPag(tp) {
    var pag=document.getElementById('fqPagination');
    if(!pag) return;
    if(tp<=1){pag.innerHTML='';return;}
    var h='';
    h+='<button class="fq-page-btn" onclick="fqRenderPage('+(fqPage-1)+')" '+(fqPage<=1?'disabled':'')+' title="Prev"><i class="bi bi-chevron-left"></i></button>';
    var range=[],prev=0;
    for(var i=1;i<=tp;i++){if(i===1||i===tp||(i>=fqPage-2&&i<=fqPage+2))range.push(i);}
    range.forEach(function(p){
        if(prev&&p-prev>1)h+='<span class="fq-page-info">…</span>';
        h+='<button class="fq-page-btn'+(p===fqPage?' active':'')+'" onclick="fqRenderPage('+p+')">'+p+'</button>';
        prev=p;
    });
    h+='<button class="fq-page-btn" onclick="fqRenderPage('+(fqPage+1)+')" '+(fqPage>=tp?'disabled':'')+' title="Next"><i class="bi bi-chevron-right"></i></button>';
    h+='<span class="fq-page-info">Page '+fqPage+' of '+tp+'</span>';
    pag.innerHTML=h;
}

function fqFilter(f,card){
    fqFilter_=f; fqSearch_=''; document.getElementById('fqSearchInput').value='';
    document.querySelectorAll('.fq-stat-card:not(.no-click)').forEach(function(c){c.classList.remove('fq-active');});
    if(card&&!card.classList.contains('no-click')) card.classList.add('fq-active');
    var bar=document.getElementById('fqFilterBar');
    if(f==='all'){bar.classList.remove('show');}
    else{bar.classList.add('show');var l={active:'Active FAQs',inactive:'Inactive FAQs'};document.getElementById('fqFilterText').textContent='Filtered: '+(l[f]||f);}
    fqRenderPage(1);
}

function fqSearch(v){fqSearch_=v.toLowerCase().trim();fqRenderPage(1);}

function fqToggle(id,isActive){
    var newVal=isActive?1:0;
    document.getElementById('fqTogVal_'+id).value=newVal;
    var lbl=document.getElementById('fqLbl_'+id);
    if(lbl){lbl.textContent=isActive?'Active':'Inactive';lbl.className='fq-toggle-lbl '+(isActive?'active':'inactive');}
    document.querySelectorAll('#fqTableBody tr[data-active]').forEach(function(r){
        if(r.querySelector('input[onchange*="fqToggle('+id+',"]')) r.setAttribute('data-active',isActive?'1':'0');
    });
    document.getElementById('fqTogForm_'+id).submit();
}

function fqOpenAdd(){
    document.getElementById('fqModalId').value=0;
    document.getElementById('fqModalQ').value='';
    document.getElementById('fqModalA').value='';
    document.getElementById('fqModalOrder').value=0;
    document.getElementById('fqModalActive').checked=true;
    document.getElementById('fqPrevQ').textContent='Your question will appear here...';
    document.getElementById('fqPrevA').textContent='Your answer will appear here...';
    document.getElementById('fqModalTitle').innerHTML='<i class="bi bi-plus-circle-fill"></i> Add New FAQ';
    document.getElementById('fqModalOverlay').classList.add('show');
    document.body.style.overflow='hidden';
    setTimeout(function(){document.getElementById('fqModalQ').focus();},250);
}

function fqOpenEdit(id){
    var faq=allFaqsData.find(function(f){return f.id==id;});
    if(!faq) return;
    document.getElementById('fqModalId').value=faq.id;
    document.getElementById('fqModalQ').value=faq.question;
    document.getElementById('fqModalA').value=faq.answer;
    document.getElementById('fqModalOrder').value=faq.sort_order;
    document.getElementById('fqModalActive').checked=(faq.is_active==1);
    document.getElementById('fqPrevQ').textContent=faq.question||'Your question will appear here...';
    document.getElementById('fqPrevA').textContent=faq.answer||'Your answer will appear here...';
    document.getElementById('fqModalTitle').innerHTML='<i class="bi bi-pencil-fill"></i> Edit FAQ';
    document.getElementById('fqModalOverlay').classList.add('show');
    document.body.style.overflow='hidden';
    setTimeout(function(){document.getElementById('fqModalQ').focus();},250);
}

function fqCloseModal(){document.getElementById('fqModalOverlay').classList.remove('show');document.body.style.overflow='';}
document.getElementById('fqModalOverlay').addEventListener('click',function(e){if(e.target===this)fqCloseModal();});
document.addEventListener('keydown',function(e){if(e.key==='Escape')fqCloseModal();});

function fqUpdatePreview(){
    var q=document.getElementById('fqModalQ').value.trim();
    var a=document.getElementById('fqModalA').value.trim();
    document.getElementById('fqPrevQ').textContent=q||'Your question will appear here...';
    document.getElementById('fqPrevA').textContent=a||'Your answer will appear here...';
}

function fqSubmitForm(){
    var qEl=document.getElementById('fqModalQ'),aEl=document.getElementById('fqModalA');
    var q=qEl.value.trim(),a=aEl.value.trim();
    if(!q){qEl.style.borderColor='var(--fq-red)';qEl.style.boxShadow='0 0 0 3px rgba(239,68,68,.1)';qEl.focus();return;}
    if(!a){aEl.style.borderColor='var(--fq-red)';aEl.style.boxShadow='0 0 0 3px rgba(239,68,68,.1)';aEl.focus();return;}
    document.getElementById('fqModalForm').submit();
}

['fqModalQ','fqModalA'].forEach(function(id){
    var el=document.getElementById(id);
    if(el) el.addEventListener('input',function(){this.style.borderColor='';this.style.boxShadow='';});
});

function fqConfirmDel(id, name) {
    var o=document.createElement('div');
    o.style.cssText='position:fixed;inset:0;z-index:99997;background:rgba(14,79,114,.45);backdrop-filter:blur(5px);display:flex;align-items:center;justify-content:center;padding:16px;';
    o.innerHTML='<div style="background:#fff;border-radius:20px;padding:30px 26px;max-width:400px;width:100%;box-shadow:0 30px 80px rgba(0,0,0,.25);text-align:center;"><div style="width:52px;height:52px;border-radius:50%;background:#fef2f2;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;"><i class="bi bi-trash3" style="font-size:22px;color:#ef4444;"></i></div><h3 style="font-size:17px;font-weight:800;color:#0d1b2a;margin:0 0 8px;">Delete FAQ?</h3><p style="font-size:13px;color:#5a6a80;margin:0 0 20px;">Delete <strong>"'+name.substring(0,55)+(name.length>55?'…':'')+'"</strong>? This cannot be undone.</p><div style="display:flex;gap:10px;justify-content:center;"><button onclick="this.closest(\'div[style]\').remove()" style="padding:10px 22px;background:#f4f7fb;border:1.5px solid #e4eaf2;border-radius:11px;font-size:14px;font-weight:700;cursor:pointer;color:#0d1b2a;">Cancel</button><button id="fqDelBtn_'+id+'" style="padding:10px 22px;background:linear-gradient(135deg,#ef4444,#dc2626);border:none;border-radius:11px;font-size:14px;font-weight:700;cursor:pointer;color:#fff;">Yes, Delete</button></div></div>';
    document.body.appendChild(o);
    document.getElementById('fqDelBtn_'+id).addEventListener('click',function(){o.remove();document.getElementById('fqDelForm_'+id).submit();});
    o.addEventListener('click',function(e){if(e.target===this)this.remove();});
}

// ===== TOAST NOTIFICATION — Bottom-right corner, screenshot-style =====
// type: 'success' | 'danger' | 'info' | 'warning'
var _fqToastTimer   = null;
var _fqCurrentToast = null;

function fqGetToastIcon(type) {
    if (type === 'success') return '<i class="bi bi-check-circle-fill"></i>';
    if (type === 'danger')  return '<i class="bi bi-trash3-fill"></i>';
    if (type === 'info')    return '<i class="bi bi-toggles"></i>';
    if (type === 'warning') return '<i class="bi bi-exclamation-triangle-fill"></i>';
    return '<i class="bi bi-bell-fill"></i>';
}

function fqDismissToast() {
    if (!_fqCurrentToast) return;
    var t = _fqCurrentToast;
    _fqCurrentToast = null;
    if (_fqToastTimer) { clearTimeout(_fqToastTimer); _fqToastTimer = null; }
    t.classList.add('fq-toast-hide');
    setTimeout(function() { if (t && t.parentNode) t.parentNode.removeChild(t); }, 350);
}

function fqShowToast(message, type) {
    var container = document.getElementById('fqToastContainer');
    if (!container) return;
    // Remove previous toast immediately (no delay — prevents clearing new one)
    if (_fqCurrentToast) {
        if (_fqToastTimer) { clearTimeout(_fqToastTimer); _fqToastTimer = null; }
        var old = _fqCurrentToast;
        _fqCurrentToast = null;
        if (old && old.parentNode) old.parentNode.removeChild(old);
    }
    var resolvedType = type || 'success';
    var iconHtml = fqGetToastIcon(resolvedType);
    var toast = document.createElement('div');
    toast.className = 'fq-toast fq-toast-' + resolvedType;
    toast.innerHTML =
        '<div class="fq-toast-inner">' +
            '<div class="fq-toast-icon-wrap">' + iconHtml + '</div>' +
            '<div class="fq-toast-text">' + message + '</div>' +
        '</div>' +
        '<button class="fq-toast-close" aria-label="Dismiss">' +
            '<i class="bi bi-x-lg"></i>' +
        '</button>';
    container.appendChild(toast);
    _fqCurrentToast = toast;
    toast.querySelector('.fq-toast-close').addEventListener('click', function() { fqDismissToast(); });
    // Auto-dismiss after 3 seconds
    _fqToastTimer = setTimeout(function() { fqDismissToast(); }, 3000);
}

// ===== CLEAN URL on load — prevents browser re-submit and re-show on refresh =====
if (window.history && window.history.replaceState) {
    window.history.replaceState({}, document.title, window.location.pathname);
}

// ===== Fire notification if redirected with ?notify= param =====
<?php if ($fqNotifyMsg): ?>
fqShowToast(<?= json_encode($fqNotifyMsg) ?>, <?= json_encode($fqNotifyType) ?>);
<?php endif; ?>

// Init
document.addEventListener('DOMContentLoaded', function() { fqRenderPage(1); });
</script>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>