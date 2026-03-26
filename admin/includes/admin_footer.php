</div><!-- end page-body -->
</div><!-- end main-content -->

<!-- ===== JQUERY — required for all admin UI ===== -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

<!-- ===== CUSTOM CONFIRM POPUP ===== -->
<div id="confirmOverlay" style="
    display:none;
    position:fixed;top:0;left:0;width:100%;height:100%;
    background:rgba(14,79,114,0.5);
    backdrop-filter:blur(8px);
    -webkit-backdrop-filter:blur(8px);
    z-index:99999;
    align-items:center;
    justify-content:center;
">
    <div id="confirmBox" style="
        background:#fff;
        border-radius:22px;
        width:100%;max-width:400px;
        margin:20px;
        box-shadow:0 30px 70px rgba(0,0,0,0.25);
        overflow:hidden;
        transform:scale(0.85) translateY(20px);
        transition:transform 0.3s cubic-bezier(0.34,1.56,0.64,1), opacity 0.3s;
        opacity:0;
    ">
        <!-- Top Color Bar -->
        <div id="confirmTopBar" style="height:5px;width:100%;"></div>

        <!-- Icon + Title -->
        <div style="padding:32px 28px 20px;text-align:center;">
            <div id="confirmIconWrap" style="
                width:64px;height:64px;border-radius:18px;
                display:flex;align-items:center;justify-content:center;
                font-size:28px;margin:0 auto 16px;
            "></div>
            <div id="confirmTitle" style="font-size:18px;font-weight:800;color:#1a1a2e;margin-bottom:6px;"></div>
            <div id="confirmSubtitle" style="font-size:13px;color:#6c757d;line-height:1.6;"></div>
        </div>

        <!-- Divider -->
        <div style="height:1px;background:#f0f4f8;margin:0 28px;"></div>

        <!-- Buttons -->
        <div style="padding:20px 28px;display:flex;gap:12px;">
            <button id="confirmNoBtn" type="button" style="
                flex:1;padding:13px;border-radius:12px;
                background:#f0f4f8;border:none;
                font-size:14px;font-weight:700;color:#6c757d;
                cursor:pointer;transition:all 0.2s;
                display:flex;align-items:center;justify-content:center;gap:8px;
            " onmouseover="this.style.background='#e2e8f0';this.style.color='#444'"
               onmouseout="this.style.background='#f0f4f8';this.style.color='#6c757d'">
                <i class="bi bi-x-circle-fill"></i> Cancel
            </button>
            <button id="confirmYesBtn" type="button" style="
                flex:1;padding:13px;border-radius:12px;
                border:none;font-size:14px;font-weight:700;
                color:#fff;cursor:pointer;transition:all 0.2s;
                display:flex;align-items:center;justify-content:center;gap:8px;
            " onmouseover="this.style.opacity='0.88';this.style.transform='translateY(-2px)'"
               onmouseout="this.style.opacity='1';this.style.transform='translateY(0)'">
                <i class="bi bi-check-circle-fill"></i>
                <span id="confirmYesText">Confirm</span>
            </button>
        </div>
    </div>
</div>

<script>
// ===== CUSTOM CONFIRM POPUP — NO REASON FIELD =====
var confirmCallback = null;

function showConfirm(options) {
    var title     = options.title     || 'Are you sure?';
    var subtitle  = options.subtitle  || 'This action cannot be undone.';
    var yesText   = options.yesText   || 'Confirm';
    var yesColor  = options.yesColor  || '#dc3545';
    var iconBg    = options.iconBg    || '#fde8e8';
    var iconColor = options.iconColor || '#dc3545';
    var icon      = options.icon      || 'bi-trash-fill';
    var barColor  = options.barColor  || yesColor;

    confirmCallback = options.callback || null;

    $('#confirmTopBar').css('background', 'linear-gradient(90deg,' + barColor + ', ' + barColor + '88)');
    $('#confirmIconWrap').css('background', iconBg).html('<i class="bi ' + icon + '" style="color:' + iconColor + ';font-size:26px;"></i>');
    $('#confirmTitle').text(title);
    $('#confirmSubtitle').text(subtitle);
    $('#confirmYesBtn').css('background', 'linear-gradient(135deg,' + yesColor + ',' + yesColor + 'cc)');
    $('#confirmYesText').text(yesText);

    $('#confirmOverlay').css('display', 'flex');
    setTimeout(function(){
        $('#confirmBox').css({
            'transform': 'scale(1) translateY(0)',
            'opacity': '1'
        });
    }, 10);
}

function hideConfirm() {
    $('#confirmBox').css({
        'transform': 'scale(0.9) translateY(10px)',
        'opacity': '0'
    });
    setTimeout(function(){
        $('#confirmOverlay').css('display', 'none');
        $('#confirmBox').css({
            'transform': 'scale(0.85) translateY(20px)',
            'opacity': '0'
        });
        confirmCallback = null;
    }, 250);
}

// Cancel button
$('#confirmNoBtn').on('click', function(){ hideConfirm(); });

// Confirm button — NO reason field
$('#confirmYesBtn').on('click', function(){
    if (confirmCallback) confirmCallback(true);
    hideConfirm();
});

// Click outside to close
$('#confirmOverlay').on('click', function(e){
    if ($(e.target).is('#confirmOverlay')) hideConfirm();
});

// ESC key to close
$(document).on('keydown', function(e){
    if (e.key === 'Escape' && $('#confirmOverlay').is(':visible')) hideConfirm();
});

// ===== GLOBAL DELETE BUTTON HANDLER =====
// Supports data-form="formId" OR closest form
$(document).on('click', '.btn-confirm-delete', function(e){
    e.preventDefault();
    e.stopPropagation();
    var $btn   = $(this);
    var name   = $btn.data('name') || '';
    var label  = name ? 'Delete "' + name + '"' : 'Delete Item';
    var formId = $btn.data('form') || '';
    var $form  = formId ? $('#' + formId) : $btn.closest('form');

    showConfirm({
        title:    label,
        subtitle: 'This will permanently delete the item. This action cannot be undone.',
        yesText:  'Yes, Delete',
        yesColor: '#dc3545',
        iconBg:   '#fde8e8',
        iconColor:'#dc3545',
        icon:     'bi-trash3-fill',
        barColor: '#dc3545',
        callback: function(confirmed) {
            if (confirmed && $form.length) {
                $form.off('submit').submit();
            }
        }
    });
});

// ===== GLOBAL EDIT CONFIRMATION HANDLER =====
$(document).on('click', '.btn-confirm-edit', function(e){
    e.preventDefault();
    e.stopPropagation();
    var href = $(this).attr('href') || $(this).data('href');
    var name = $(this).data('name') || 'this item';

    showConfirm({
        title:    'Edit "' + name + '"',
        subtitle: 'You are about to edit this item.',
        yesText:  'Yes, Edit',
        yesColor: '#FBA504',
        iconBg:   '#fff4e0',
        iconColor:'#FBA504',
        icon:     'bi-pencil-fill',
        barColor: '#FBA504',
        callback: function(confirmed) {
            if (confirmed && href) window.location.href = href;
        }
    });
});

// ===== SIDEBAR TOGGLE =====
// Handled by admin_header.php (sbToggleBtn) — do not duplicate here

// ===== AUTO DISMISS ALERTS =====
setTimeout(function(){
    $('.alert').not('.alert-permanent').fadeOut(500);
}, 4000);

// ===== MODAL SYSTEM =====
$(document).on('click', '[data-modal]', function(){
    var id = $(this).data('modal');
    $('#' + id).addClass('show');
});
$(document).on('click', '.modal-close, .modal-dismiss', function(){
    $(this).closest('.modal-overlay').removeClass('show');
});
// Only catch .modal-overlay — NOT .pm-modal-overlay (pages_manager uses its own)
$(document).on('click', '.modal-overlay:not(.pm-modal-overlay)', function(e){
    if ($(e.target).is(this)) $(this).removeClass('show');
});

// ===== NOTIFICATION BELL =====
// Handled by admin_header.php (notifDrop) — do not duplicate here

// ===== BLOCK BROWSER CONFIRM POPUP ON REFRESH =====
if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
}
</script>

</body>
</html>