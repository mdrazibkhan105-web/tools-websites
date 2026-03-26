<?php
$db = getDB();

// Footer settings
$footerAbout     = getSetting('footer_about',     'Your ultimate AI-powered toolkit for freelancers and professionals.');
$footerCopyright = getSetting('footer_copyright', 'All rights reserved.');
$footerEmail     = getSetting('footer_email',      '');
$logoType        = getSetting('logo_type',         'text');
$logoImage       = getSetting('logo_image',        '');
$logoText        = getSetting('logo_text',         'Tools');

// Quick Links — dynamic from footer_quicklinks table
$footerLinks = [];
$qlCheck = $db->query("SHOW TABLES LIKE 'footer_quicklinks'");
if ($qlCheck && $qlCheck->num_rows > 0) {
    $qlRows = $db->query("SELECT link_label, link_url FROM footer_quicklinks ORDER BY sort_order ASC, id ASC");
    if ($qlRows) $footerLinks = $qlRows->fetch_all(MYSQLI_ASSOC);
}

// Our Tools — dynamic from footer_tools table
$footerTools = [];
$ftCheck = $db->query("SHOW TABLES LIKE 'footer_tools'");
if ($ftCheck && $ftCheck->num_rows > 0) {
    $ftRows = $db->query("SELECT * FROM footer_tools ORDER BY sort_order ASC, id ASC LIMIT 8");
    if ($ftRows) {
        foreach ($ftRows->fetch_all(MYSQLI_ASSOC) as $row) {
            $footerTools[] = [
                'name' => $row['tool_name'] ?? $row['name'] ?? '',
                'url'  => $row['tool_url']  ?? $row['url']  ?? '#',
            ];
        }
    }
}
// Fallback to tool_cards if footer_tools is empty
if (empty($footerTools)) {
    $tcCheck = $db->query("SHOW TABLES LIKE 'tool_cards'");
    if ($tcCheck && $tcCheck->num_rows > 0) {
        $tcRows = $db->query("SELECT title AS name, link AS url FROM tool_cards WHERE is_active=1 ORDER BY sort_order ASC LIMIT 6");
        if ($tcRows) $footerTools = $tcRows->fetch_all(MYSQLI_ASSOC);
    }
}

// Footer custom codes (active only)
$footerCustomCodes = [];
$ccCheck = $db->query("SHOW TABLES LIKE 'custom_codes'");
if ($ccCheck && $ccCheck->num_rows > 0) {
    $ccRows = $db->query("SELECT * FROM custom_codes WHERE location='footer' AND is_active=1 ORDER BY id ASC");
    if ($ccRows) {
        foreach ($ccRows->fetch_all(MYSQLI_ASSOC) as $row) {
            $combinedCode = '';
            if (isset($row['code'])) {
                $combinedCode = $row['code'];
            } else {
                if (!empty($row['css']))  $combinedCode .= '<style>' . $row['css'] . '</style>';
                if (!empty($row['html'])) $combinedCode .= $row['html'];
                if (!empty($row['js']))   $combinedCode .= '<script>(function(){' . $row['js'] . '})();</script>';
            }
            $footerCustomCodes[] = ['code' => $combinedCode, 'type' => $row['type'] ?? 'html'];
        }
    }
}

// Current logged-in user for chat widget
global $sess;
if (!isset($sess)) $sess = validateSession();
$chatUserName  = htmlspecialchars($sess['name']  ?? 'Guest', ENT_QUOTES);
$chatUserEmail = htmlspecialchars($sess['email'] ?? '',       ENT_QUOTES);
$chatUserId    = (int)($sess['user_id'] ?? 0);
$isLoggedIn    = !empty($sess);

// Identify if the current page is the Contact page
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$isContactPage = (trim($requestUri, '/') === 'contact');

// ============================================================
// DYNAMIC CHAT WIDGET SETTINGS FOR DESKTOP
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
   FOOTER — FULLY RESPONSIVE
   ============================================================ */
.site-footer {
    background: #0e4f72;
    color: #fff;
    padding: 60px 0 0;
    overflow-x: hidden;
}
.footer-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
}
.footer-grid {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr 1fr;
    gap: 40px;
    margin-bottom: 40px;
}
@media (max-width: 900px) {
    .footer-grid { grid-template-columns: 1fr 1fr; gap: 28px; }
}
@media (max-width: 540px) {
    .footer-grid { grid-template-columns: 1fr; gap: 24px; }
    .site-footer  { padding: 36px 0 0; }
    .footer-container { padding: 0 16px; }
}
.footer-col-title {
    font-size: 15px; font-weight: 800;
    margin-bottom: 18px; color: #FBA504; letter-spacing: 0.5px;
}
.footer-link-list {
    list-style: none; padding: 0; margin: 0;
    display: flex; flex-direction: column; gap: 10px;
}
.footer-link-list a {
    color: rgba(255,255,255,0.7); text-decoration: none;
    font-size: 14px; display: flex; align-items: center;
    gap: 6px; transition: color 0.2s;
}
.footer-link-list a:hover { color: #FBA504; }
.footer-link-list .fl-icon { font-size: 11px; }

/* Bottom bar */
.footer-bottom {
    border-top: 1px solid rgba(255,255,255,0.1);
    padding: 20px 0;
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 12px;
}
.footer-bottom p { color: rgba(255,255,255,0.5); font-size: 13px; margin: 0; }
.footer-bottom-links { display: flex; gap: 12px; flex-wrap: wrap; }
.footer-bottom-links a {
    color: rgba(255,255,255,0.4); font-size: 12px; text-decoration: none; transition: color 0.2s;
}
.footer-bottom-links a:hover { color: rgba(255,255,255,0.7); }

/* Typing dots */
.cw-typing-dots { display:inline-flex; gap:3px; align-items:center; }
.cw-typing-dots span { width:6px; height:6px; background:#6c757d; border-radius:50%; animation:cwDot 1.2s infinite; }
.cw-typing-dots span:nth-child(2) { animation-delay:.2s; }
.cw-typing-dots span:nth-child(3) { animation-delay:.4s; }
@keyframes cwDot { 0%,80%,100%{transform:scale(.8);opacity:.5} 40%{transform:scale(1.2);opacity:1} }
</style>

<footer class="site-footer">
    <div class="footer-container">
        <div class="footer-grid">

            <!-- Brand Column -->
            <div>
                <a href="/" style="display:inline-flex;align-items:center;gap:10px;text-decoration:none;margin-bottom:16px;">
                    <?php if (($logoType === 'image' || $logoType === 'both') && !empty($logoImage)): ?>
                        <img src="<?= htmlspecialchars($logoImage) ?>"
                             alt="<?= htmlspecialchars($logoText) ?>"
                             style="height:38px;max-width:140px;object-fit:contain;">
                    <?php endif; ?>
                    <?php if ($logoType !== 'image'): ?>
                        <span style="font-size:22px;font-weight:900;color:#fff;letter-spacing:-0.5px;">
                            <?= htmlspecialchars($logoText) ?>
                        </span>
                    <?php endif; ?>
                </a>
                <?php if (!empty($footerAbout)): ?>
                <p style="color:rgba(255,255,255,0.65);font-size:14px;line-height:1.8;margin-bottom:20px;">
                    <?= htmlspecialchars($footerAbout) ?>
                </p>
                <?php endif; ?>
            </div>

            <!-- Quick Links Column -->
            <div>
                <h4 class="footer-col-title">Quick Links</h4>
                <ul class="footer-link-list">
                    <?php if (!empty($footerLinks)): ?>
                        <?php foreach ($footerLinks as $fl): ?>
                        <li>
                            <a href="<?= htmlspecialchars($fl['link_url'] ?? $fl['url'] ?? '#') ?>">
                                <i class="bi bi-chevron-right fl-icon"></i>
                                <?= htmlspecialchars($fl['link_label'] ?? $fl['label'] ?? '') ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                    <li style="color:rgba(255,255,255,0.3);font-size:13px;">No links configured.</li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Our Tools Column -->
            <div>
                <h4 class="footer-col-title">Our Tools</h4>
                <ul class="footer-link-list">
                    <?php if (!empty($footerTools)): ?>
                        <?php foreach ($footerTools as $t): ?>
                        <li>
                            <a href="<?= htmlspecialchars($t['url'] ?? '#') ?>">
                                <i class="bi bi-tools fl-icon"></i>
                                <?= htmlspecialchars($t['name'] ?? '') ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                    <li style="color:rgba(255,255,255,0.3);font-size:13px;">No tools configured.</li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Contact Column -->
            <div>
                <h4 class="footer-col-title">Contact</h4>
                <?php if (!empty($footerEmail)): ?>
                <p style="color:rgba(255,255,255,0.7);font-size:14px;margin-bottom:10px;">
                    <i class="bi bi-envelope-fill" style="margin-right:8px;color:#25ABE1;"></i>
                    <a href="mailto:<?= htmlspecialchars($footerEmail) ?>"
                       style="color:rgba(255,255,255,0.7);text-decoration:none;">
                        <?= htmlspecialchars($footerEmail) ?>
                    </a>
                </p>
                <?php endif; ?>
                <a href="/contact"
                   style="display:inline-flex;align-items:center;gap:8px;margin-top:10px;
                          background:rgba(37,171,225,0.15);color:#7dd8f5;
                          border:1px solid rgba(37,171,225,0.3);padding:8px 16px;
                          border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;
                          transition:all 0.2s;"
                   onmouseover="this.style.background='rgba(37,171,225,0.25)'"
                   onmouseout="this.style.background='rgba(37,171,225,0.15)'">
                    <i class="bi bi-headset"></i> Contact Support
                </a>
            </div>

        </div>

        <div class="footer-bottom">
            <p>
                &copy; <?= date('Y') ?> <?= htmlspecialchars(getSetting('site_name', 'Tools')) ?>.
                <?= htmlspecialchars($footerCopyright) ?>
            </p>
            <div class="footer-bottom-links">
                <a href="/privacy">Privacy Policy</a>
                <a href="/terms">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>

<!-- FOOTER CUSTOM CODES INJECTION -->
<?php foreach ($footerCustomCodes as $cc): ?>
<?php if (!empty(trim($cc['code']))): ?>
<?= $cc['code'] ?>
<?php endif; ?>
<?php endforeach; ?>


<!-- ============================================================
     DYNAMIC DEXTOP LIVE CHAT WIDGET
     ============================================================ -->
<?php if ($isLoggedIn && !defined('CT_HIDE_CHAT_WIDGET') && !$isContactPage): ?>
<style>
/* Hide Desktop Floating Chat entirely on Tablets and Mobile Devices */
@media (max-width: 991px) {
    #cwBtn, #cwBox {
        display: none !important;
    }
}
@keyframes cwPulse {
    0%,100% { box-shadow:0 6px 24px rgba(0,0,0,0.2); }
    50%      { box-shadow:0 6px 36px rgba(0,0,0,0.3), 0 0 0 8px rgba(37,171,225,0.15); }
}
/* When Desktop Chat is Open - Red Close (X) Hover Effect */
#cwBtn { transition: all 0.3s ease; }
#cwBtn i { transition: transform 0.3s ease; }
#cwBtn.chat-open { background: linear-gradient(135deg, #ef4444, #b91c1c) !important; box-shadow: 0 6px 18px rgba(239,68,68,0.4) !important; }
#cwBtn.chat-open i { transform: rotate(90deg) scale(1.1); }
</style>

<!-- Chat Toggle Button -->
<div id="cwBtn"
     onclick="cwToggle()"
     style="position:fixed;bottom:28px;right:28px;z-index:9000;
            width:<?= $cwTogSize ?>px;height:<?= $cwTogSize ?>px;border-radius:50%;
            background:<?= $cwTogBg ?>;
            box-shadow:0 6px 24px rgba(0,0,0,0.2);
            display:flex;align-items:center;justify-content:center;
            cursor:pointer;
            animation:cwPulse 2.5s infinite;">
    <i class="bi <?= $cwTogIcon ?>" id="cwIcon" style="font-size:26px;color:#fff;"></i>
    <div id="cwBadge"
         style="display:none;position:absolute;top:-4px;right:-4px;
                width:18px;height:18px;background:#dc3545;
                border-radius:50%;font-size:10px;font-weight:700;
                color:#fff;align-items:center;justify-content:center;border:2px solid #fff;">!</div>
</div>

<!-- Dynamic Chat Box -->
<div id="cwBox"
     style="display:none;position:fixed;bottom:96px;right:28px;z-index:9001;
            width:<?= $cwBoxWidth ?>px;height:480px;flex-direction:column;
            background:#fff;border-radius:<?= $cwBoxRadius ?>px;overflow:hidden;
            box-shadow:0 20px 60px rgba(0,0,0,0.2); border:1px solid <?= $cwInpBorder ?>;">

    <!-- Header -->
    <div style="background:<?= $cwHdrBg ?>;padding:16px 18px;display:flex;align-items:center;gap:12px;flex-shrink:0;">
        <div style="width:40px;height:40px;border-radius:50%;background:<?= $cwHdrIconBg ?>;display:flex;align-items:center;justify-content:center;font-size:18px;color:#fff;">
            <i class="bi <?= $cwHdrIcon ?>"></i>
        </div>
        <div style="flex:1;min-width:0;">
            <div style="font-size:15px;font-weight:800;color:#fff;"><?= $cwTitle ?></div>
            <div style="font-size:12px;color:rgba(255,255,255,0.75);">
                <span style="width:7px;height:7px;background:#4ade80;border-radius:50%;display:inline-block;margin-right:5px;"></span>
                <?= $cwSubtitle ?>
            </div>
        </div>
        <button onclick="cwToggle()"
                style="background:rgba(255,255,255,0.15);border:none;border-radius:8px;
                       width:32px;height:32px;color:#fff;font-size:16px;cursor:pointer;
                       display:flex;align-items:center;justify-content:center;">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <!-- Messages -->
    <div id="cwMessages"
         style="flex:1;overflow-y:auto;padding:16px;display:flex;flex-direction:column;gap:10px;
                background:<?= $cwBodyBg ?>;scroll-behavior:smooth;">
        <div class="cw-msg-placeholder" style="text-align:center;padding:30px 10px;color:#adb5bd;">
            <i class="bi bi-chat-heart" style="font-size:32px;display:block;margin-bottom:8px;margin-top:70px;opacity:0.5;"></i>
            <div style="font-size:13px;">Hello, <?= $chatUserName ?>! How can we help?</div>
        </div>
    </div>

    <!-- Typing indicator -->
    <div id="cwTypingBar"
         style="display:none;padding:8px 16px;font-size:12px;color:#6c757d;
                background:<?= $cwBodyBg ?>;border-top:1px solid <?= $cwInpBorder ?>;">
        Support is typing
        <span class="cw-typing-dots"><span></span><span></span><span></span></span>
    </div>

    <!-- Input -->
    <div style="padding:12px 14px;background:<?= $cwFooterBg ?>;border-top:1px solid <?= $cwInpBorder ?>;display:flex;gap:8px;flex-shrink:0;">
        <input type="text" id="cwInput"
               placeholder="<?= $cwPlaceholder ?>"
               style="flex:1;border:1px solid <?= $cwInpBorder ?>;border-radius:12px;
                      padding:9px 14px;font-size:13px;outline:none;background:<?= $cwBodyBg ?>;"
               onfocus="this.style.borderColor='<?= $cwInpFocus ?>'" onblur="this.style.borderColor='<?= $cwInpBorder ?>'"
               onkeydown="if(event.key==='Enter')cwSend()"
               oninput="cwSendTyping()">
        <button id="cwSendBtn" onclick="cwSend()"
                style="width:40px;height:40px;border-radius:12px;
                       background:<?= $cwSendBtnBg ?>;
                       border:none;color:#fff;font-size:17px;cursor:pointer;
                       display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="bi bi-send-fill"></i>
        </button>
    </div>
</div>

<script>
(function () {
    var AJAX_URL  = '/admin/chat-ajax';
    var cwKey     = localStorage.getItem('cw_key') || null;
    var cwOpen    = false;
    var cwPoll    = null;
    var cwLastId  = 0;
    var cwSending = false;
    var cwTypTimer = null;

    if (!cwKey) {
        cwKey = 'cw_<?= $chatUserId ?>_' + Math.random().toString(36).substr(2, 9) + '_' + Date.now();
        localStorage.setItem('cw_key', cwKey);
    }

    window.cwToggle = function () {
        cwOpen = !cwOpen;
        var box  = document.getElementById('cwBox');
        var icon = document.getElementById('cwIcon');
        var btn  = document.getElementById('cwBtn');
        
        box.style.display = cwOpen ? 'flex' : 'none';
        if (cwOpen) {
            btn.classList.add('chat-open');
            icon.className = 'bi bi-x-lg';
            document.getElementById('cwBadge').style.display = 'none';
            cwLoadHistory();
            if (!cwPoll) cwPoll = setInterval(cwPollMessages, 3000);
        } else {
            btn.classList.remove('chat-open');
            icon.className = 'bi <?= $cwTogIcon ?>';
            if (cwPoll) { clearInterval(cwPoll); cwPoll = null; }
        }
    };

    function cwLoadHistory() {
        var fd = new FormData();
        fd.append('action', 'load_history');
        fd.append('session_key', cwKey);
        fetch(AJAX_URL, { method: 'POST', body: fd })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (!data.ok || !data.messages || data.messages.length === 0) return;
                var container = document.getElementById('cwMessages');
                container.innerHTML = '';
                cwLastId = 0;
                data.messages.forEach(function (m) {
                    cwAppend(m.message, m.sender, m.time, m.admin_name || '');
                    cwLastId = Math.max(cwLastId, m.id);
                });
                cwScroll();
            });
    }

    function cwPollMessages() {
        if (!cwOpen) return;
        var fd = new FormData();
        fd.append('action', 'get_messages');
        fd.append('session_key', cwKey);
        fd.append('last_id', cwLastId);
        fetch(AJAX_URL, { method: 'POST', body: fd })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (!data.ok || !data.messages) return;
                data.messages.forEach(function (m) {
                    if (m.id > cwLastId && m.sender === 'admin') {
                        cwAppend(m.message, 'admin', m.time, m.admin_name || 'Support');
                        cwLastId = m.id;
                        cwScroll();
                        if (!cwOpen) document.getElementById('cwBadge').style.display = 'flex';
                    } else if (m.id > cwLastId) {
                        cwLastId = m.id;
                    }
                });
                var typBar = document.getElementById('cwTypingBar');
                if (typBar) typBar.style.display = data.admin_typing ? '' : 'none';
            });
    }

    window.cwSendTyping = function () {
        if (!cwKey) return;
        if (cwTypTimer) clearTimeout(cwTypTimer);
        var fd = new FormData();
        fd.append('action', 'user_typing');
        fd.append('session_key', cwKey);
        fetch(AJAX_URL, { method: 'POST', body: fd });
        cwTypTimer = setTimeout(function () {
            var fd2 = new FormData();
            fd2.append('action', 'user_stop_typing');
            fd2.append('session_key', cwKey);
            fetch(AJAX_URL, { method: 'POST', body: fd2 });
        }, 2000);
    };

    window.cwSend = function () {
        if (cwSending) return;
        var input   = document.getElementById('cwInput');
        var msg     = input.value.trim();
        if (!msg) return;
        cwSending = true;
        var sendBtn = document.getElementById('cwSendBtn');
        sendBtn.style.opacity = '0.5';
        sendBtn.disabled = true;
        cwAppend(msg, 'user', nowTime(), '');
        input.value = '';
        cwScroll();
        var fd = new FormData();
        fd.append('action', 'send');
        fd.append('session_key', cwKey);
        fd.append('message', msg);
        fetch(AJAX_URL, { method: 'POST', body: fd })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (!data.ok && data.blocked) {
                    cwAppend('You have been blocked from this chat.', 'admin', nowTime(), 'System');
                }
                cwLoadHistory();
            })
            .finally(function () {
                cwSending = false;
                sendBtn.style.opacity = '1';
                sendBtn.disabled = false;
            });
    };

    function cwAppend(text, sender, time, adminName) {
        var container   = document.getElementById('cwMessages');
        var placeholder = container.querySelector('.cw-msg-placeholder');
        if (placeholder) container.innerHTML = '';
        var wrap = document.createElement('div');
        wrap.style.cssText = 'display:flex;flex-direction:column;max-width:85%;' +
            (sender === 'user'
                ? 'align-self:flex-end;align-items:flex-end;'
                : 'align-self:flex-start;align-items:flex-start;');
        var senderLabel = sender === 'admin'
            ? '<div style="font-size:10px;color:#25ABE1;font-weight:700;margin-bottom:3px;padding:0 4px;"><i class="bi bi-headset" style="margin-right:3px;"></i>' + escH(adminName || 'Support') + '</div>'
            : '';
            
        // Map dynamic database values perfectly to JS bubbles
        var bs = sender==='user' 
            ? 'background:<?= $cwUserBg ?>;color:<?= $cwUserClr ?>;border-radius:16px 16px 4px 16px;' 
            : 'background:<?= $cwAdminBg ?>;color:<?= $cwAdminClr ?>;border:1px solid <?= $cwInpBorder ?>;border-radius:16px 16px 16px 4px;';
            
        wrap.innerHTML = senderLabel +
            '<div style="' + bs + 'padding:9px 13px;font-size:13px;line-height:1.5;word-break:break-word;max-width:100%;box-shadow:0 2px 8px rgba(0,0,0,0.06);">' + escH(text) + '</div>' +
            '<div style="font-size:10px;color:#aaa;margin-top:3px;padding:0 4px;">' + (time || '') + '</div>';
        container.appendChild(wrap);
    }

    function cwScroll() { var m = document.getElementById('cwMessages'); if (m) m.scrollTop = m.scrollHeight; }
    function nowTime()  { var d = new Date(); return String(d.getHours()).padStart(2,'0') + ':' + String(d.getMinutes()).padStart(2,'0'); }
    function escH(s)    { return String(s || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
})();
</script>
<?php endif; // end isLoggedIn ?>

</body>
</html>