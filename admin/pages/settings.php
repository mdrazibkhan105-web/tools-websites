<?php
// ============================================================
// admin/pages/settings.php
// Tabs: General | Header Settings | Footer Settings | Security Guard
// ============================================================
$sess        = requireAdmin();
$pageTitle   = 'Site Settings';
$currentPath = 'settings';
$db          = getDB();

function saveSetting($db, $key, $value) {
    $k = $db->real_escape_string($key);
    $v = $db->real_escape_string($value);
    $db->query("INSERT INTO site_settings (setting_key,setting_value) VALUES ('$k','$v')
                ON DUPLICATE KEY UPDATE setting_value='$v'");
}

// Safe security event logger — fully auto-detects ALL existing columns
// Works with ANY schema — never throws Unknown column error
function logSecurityEvent($db, $userId, $eventType, $details, $ip, $status = 'ok') {
    // Step 1: Create table if it doesn't exist (minimal schema)
    $db->query("CREATE TABLE IF NOT EXISTS security_events (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        event_type VARCHAR(50) NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Step 2: Detect which columns actually exist in the table
    static $seCols = null;
    if ($seCols === null) {
        $seCols = [];
        $r = $db->query("SHOW COLUMNS FROM security_events");
        if ($r) { while ($c = $r->fetch_assoc()) $seCols[] = $c['Field']; }
    }

    // Step 3: Build INSERT using only existing columns
    $cols = ['user_id', 'event_type'];
    $vals = [(int)$userId, "'" . $db->real_escape_string($eventType) . "'"];

    // Text/details column — check multiple possible names
    $detailCol = null;
    foreach (['details','description','note','message','info'] as $cn) {
        if (in_array($cn, $seCols)) { $detailCol = $cn; break; }
    }
    if ($detailCol) {
        $cols[] = $detailCol;
        $vals[] = "'" . $db->real_escape_string($details) . "'";
    }

    // IP address column
    if (in_array('ip_address', $seCols)) {
        $cols[] = 'ip_address';
        $vals[] = "'" . $db->real_escape_string($ip) . "'";
    }

    // Status column — read actual ENUM values; skip column if value doesn't fit
    if (in_array('status', $seCols)) {
        $enumRes = $db->query("SHOW COLUMNS FROM security_events WHERE Field='status'");
        $enumRow = $enumRes ? $enumRes->fetch_assoc() : null;
        $allowed = ['ok','failed','warning'];
        if ($enumRow && preg_match_all("/'([^']+)'/", $enumRow['Type'], $m)) {
            $allowed = $m[1];
        }
        // Map common values to first allowed value if no match
        $statusMap = ['ok'=>'ok','success'=>'ok','failed'=>'failed','fail'=>'failed','warning'=>'warning','warn'=>'warning'];
        $mapped = $statusMap[$status] ?? $status;
        if (in_array($mapped, $allowed)) {
            $cols[] = 'status';
            $vals[] = "'" . $mapped . "'";
        } elseif (!empty($allowed)) {
            // Use first allowed value as safe default
            $cols[] = 'status';
            $vals[] = "'" . $allowed[0] . "'";
        }
        // If allowed is empty, skip status column entirely
    }

    $colList = implode(', ', $cols);
    $valList = implode(', ', $vals);
    $db->query("INSERT INTO security_events ($colList) VALUES ($valList)");
}

// Ensure all required tables exist + fix missing columns on existing tables
$db->query("CREATE TABLE IF NOT EXISTS custom_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    location ENUM('header','footer','admin_header') NOT NULL DEFAULT 'header',
    type ENUM('html','css_js') NOT NULL DEFAULT 'html',
    title VARCHAR(120) NOT NULL DEFAULT 'Untitled',
    code MEDIUMTEXT,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Add missing columns to custom_codes if they don't exist
$ccCols = [];
$ccColRes = $db->query("SHOW COLUMNS FROM custom_codes");
if ($ccColRes) { while ($c = $ccColRes->fetch_assoc()) $ccCols[] = $c['Field']; }
if (!in_array('type', $ccCols))     $db->query("ALTER TABLE custom_codes ADD COLUMN type ENUM('html','css_js') NOT NULL DEFAULT 'html' AFTER location");
if (!in_array('title', $ccCols))    $db->query("ALTER TABLE custom_codes ADD COLUMN title VARCHAR(120) NOT NULL DEFAULT 'Untitled' AFTER type");
if (!in_array('code', $ccCols))     $db->query("ALTER TABLE custom_codes ADD COLUMN code MEDIUMTEXT AFTER title");
if (!in_array('is_active', $ccCols))$db->query("ALTER TABLE custom_codes ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 1 AFTER code");

// Extend ENUM to include admin_header if not already present
$ccLocChk = $db->query("SHOW COLUMNS FROM custom_codes WHERE Field='location'")->fetch_assoc();
if ($ccLocChk && strpos($ccLocChk['Type'], 'admin_header') === false) {
    $db->query("ALTER TABLE custom_codes MODIFY location ENUM('header','footer','admin_header') NOT NULL DEFAULT 'header'");
}

$db->query("CREATE TABLE IF NOT EXISTS footer_tools (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tool_name VARCHAR(120) NOT NULL,
    tool_url VARCHAR(500) NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$ftCols = [];
$ftColRes = $db->query("SHOW COLUMNS FROM footer_tools");
if ($ftColRes) { while ($c = $ftColRes->fetch_assoc()) $ftCols[] = $c['Field']; }
if (!in_array('tool_name', $ftCols) && in_array('name', $ftCols)) {
    $db->query("ALTER TABLE footer_tools CHANGE COLUMN name tool_name VARCHAR(120) NOT NULL");
    $ftCols[] = 'tool_name';
}
if (!in_array('tool_url', $ftCols) && in_array('url', $ftCols)) {
    $db->query("ALTER TABLE footer_tools CHANGE COLUMN url tool_url VARCHAR(500) NOT NULL");
    $ftCols[] = 'tool_url';
}
if (!in_array('tool_name', $ftCols)) $db->query("ALTER TABLE footer_tools ADD COLUMN tool_name VARCHAR(120) NOT NULL DEFAULT '' AFTER id");
if (!in_array('tool_url', $ftCols))  $db->query("ALTER TABLE footer_tools ADD COLUMN tool_url VARCHAR(500) NOT NULL DEFAULT '' AFTER tool_name");
if (!in_array('sort_order', $ftCols))$db->query("ALTER TABLE footer_tools ADD COLUMN sort_order INT NOT NULL DEFAULT 0 AFTER tool_url");

$db->query("CREATE TABLE IF NOT EXISTS footer_quicklinks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    link_label VARCHAR(120) NOT NULL,
    link_url VARCHAR(500) NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Global 2FA table — one single 2FA secret for the entire site
$db->query("CREATE TABLE IF NOT EXISTS site_2fa (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    secret     VARCHAR(64) NOT NULL,
    enabled    TINYINT(1) NOT NULL DEFAULT 0,
    owner_id   INT NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
// Keep user_2fa for backward-compat with login.php
$db->query("CREATE TABLE IF NOT EXISTS user_2fa (
    user_id  INT PRIMARY KEY,
    secret   VARCHAR(64) NOT NULL,
    enabled  TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$db->query("CREATE TABLE IF NOT EXISTS security_events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    event_type VARCHAR(50) NOT NULL,
    details VARCHAR(255),
    ip_address VARCHAR(45),
    status ENUM('ok','failed','warning') DEFAULT 'ok',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$seCols2 = [];
$seColRes = $db->query("SHOW COLUMNS FROM security_events");
if ($seColRes) { while ($c = $seColRes->fetch_assoc()) $seCols2[] = $c["Field"]; }
if (!in_array("details", $seCols2))    $db->query("ALTER TABLE security_events ADD COLUMN details VARCHAR(255) DEFAULT NULL AFTER event_type");
if (!in_array("ip_address", $seCols2)) $db->query("ALTER TABLE security_events ADD COLUMN ip_address VARCHAR(45) DEFAULT NULL AFTER details");
if (!in_array("status", $seCols2))     $db->query("ALTER TABLE security_events ADD COLUMN status ENUM('ok','failed','warning') DEFAULT 'ok' AFTER ip_address");

// Logo upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_FILES['logo_file']['name'])) {
    $file = $_FILES['logo_file'];
    if ($file['error'] === 0) {
        $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['png','jpg','jpeg','gif','svg','webp'];
        if (in_array($ext, $allowed) && $file['size'] <= 2097152) {
            $dir = __DIR__ . '/../../public/images/';
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $fname = 'logo_' . time() . '.' . $ext;
            if (move_uploaded_file($file['tmp_name'], $dir . $fname)) {
                saveSetting($db, 'logo_image', '/public/images/' . $fname);
            }
        }
    }
}

// TOTP helpers
function base32decode($b32) {
    $a = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    $b32 = strtoupper(rtrim($b32, '='));
    $bin = '';
    foreach (str_split($b32) as $c) {
        $p = strpos($a, $c);
        if ($p === false) continue;
        $bin .= str_pad(decbin($p), 5, '0', STR_PAD_LEFT);
    }
    $bytes = '';
    foreach (str_split($bin, 8) as $byte) {
        if (strlen($byte) === 8) $bytes .= chr(bindec($byte));
    }
    return $bytes;
}
function verifyTOTP($secret, $otp, $w = 1) {
    $key = base32decode($secret);
    $ts  = floor(time() / 30);
    for ($i = -$w; $i <= $w; $i++) {
        $t = pack('N*', 0) . pack('N*', $ts + $i);
        $h = hash_hmac('sha1', $t, $key, true);
        $off = ord($h[19]) & 0x0F;
        $code = ((ord($h[$off]) & 0x7F) << 24 | (ord($h[$off+1]) & 0xFF) << 16 | (ord($h[$off+2]) & 0xFF) << 8 | (ord($h[$off+3]) & 0xFF)) % 1000000;
        if (str_pad($code, 6, '0', STR_PAD_LEFT) === str_pad($otp, 6, '0', STR_PAD_LEFT)) return true;
    }
    return false;
}
function generateTOTPSecret($l = 16) {
    $c = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    $s = '';
    for ($i = 0; $i < $l; $i++) $s .= $c[random_int(0, 31)];
    return $s;
}
function getTOTPUri($secret, $email, $site) {
    return 'otpauth://totp/' . rawurlencode($site) . ':' . rawurlencode($email) . '?secret=' . $secret . '&issuer=' . rawurlencode($site) . '&algorithm=SHA1&digits=6&period=30';
}

// ---------------------------------------------------------------
// POST handlers
// ---------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tab = $_POST['tab'] ?? 'general';

    // === Cache Management Block ===
    if ($tab === 'clear_cache') {
        $cache_type = $_POST['cache_type'] ?? 'all';
        $msg_code = 'cache_err';

        if (!function_exists('performRealCacheClear')) {
            function performRealCacheClear($dir) {
                if (!file_exists($dir) || !is_dir($dir)) return;
                $files = new RecursiveIteratorIterator(
                    new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
                    RecursiveIteratorIterator::CHILD_FIRST
                );
                foreach ($files as $fileinfo) {
                    $action = ($fileinfo->isDir() ? 'rmdir' : 'unlink');
                    @$action($fileinfo->getRealPath());
                }
            }
        }

        $paths = [
            'page' => [__DIR__ . '/../../cache/pages/', __DIR__ . '/../../cache/views/', __DIR__ . '/../../includes/cache/'],
            'image' => [__DIR__ . '/../../cache/images/', __DIR__ . '/../../public/images/tmp/', __DIR__ . '/../../public/images/cache/'],
            'db' => [__DIR__ . '/../../cache/db/']
        ];

        if ($cache_type === 'page' || $cache_type === 'all') {
            foreach ($paths['page'] as $p) performRealCacheClear($p);
            $msg_code = 'cache_page';
        }
        if ($cache_type === 'image' || $cache_type === 'all') {
            foreach ($paths['image'] as $p) performRealCacheClear($p);
            $msg_code = 'cache_image';
        }
        if ($cache_type === 'db' || $cache_type === 'all') {
            foreach ($paths['db'] as $p) performRealCacheClear($p);
            try { @$db->query("FLUSH TABLES"); } catch(Exception $e) {}
            try { @$db->query("RESET QUERY CACHE"); } catch(Exception $e) {}
            if ($cache_type === 'db') $msg_code = 'cache_db';
        }
        if ($cache_type === 'all') {
            $msg_code = 'cache_all';
        }

        if (function_exists('logActivity')) {
            logActivity($sess['user_id'], 'cache_cleared', "Real Cache type: $cache_type cleared completely");
        }
        
        header("Location: /admin/settings?tab=general&msg=$msg_code"); exit;
    }

    if ($tab === 'general') {
        if (isset($_POST['delete_logo']))    saveSetting($db, 'logo_image', '');
        if (isset($_POST['delete_favicon'])) saveSetting($db, 'favicon_image', '');
        foreach (['site_name','logo_type','logo_text','site_font'] as $k) {
            if (isset($_POST[$k])) saveSetting($db, $k, trim($_POST[$k]));
        }
        // Favicon upload
        if (!empty($_FILES['favicon_file']['name'])) {
            $fav = $_FILES['favicon_file'];
            if ($fav['error'] === 0) {
                $fext   = strtolower(pathinfo($fav['name'], PATHINFO_EXTENSION));
                $fallow = ['png','jpg','jpeg','gif','svg','webp','ico'];
                if (in_array($fext, $fallow) && $fav['size'] <= 1048576) {
                    $fdir = __DIR__ . '/../../public/images/';
                    if (!is_dir($fdir)) mkdir($fdir, 0755, true);
                    $ffname = 'favicon_' . time() . '.' . $fext;
                    if (move_uploaded_file($fav['tmp_name'], $fdir . $ffname)) {
                        saveSetting($db, 'favicon_image', '/public/images/' . $ffname);
                    }
                }
            }
        }
        if (function_exists('logActivity')) {
            logActivity($sess['user_id'], 'settings_general', 'General settings saved');
        }
        header('Location: /admin/settings?tab=general&msg=gen_saved'); exit;
    }

    if ($tab === 'navbar') {
        $keys = ['nav_bg_color','nav_text_color','nav_hover_color','nav_font_size','nav_font_weight',
                 'nav_dropdown_bg','nav_dropdown_text','nav_dropdown_hover_bg','nav_dropdown_hover_text',
                 'nav_arrow_icon','nav_btn_text','nav_btn_color','nav_btn_text_color',
                 'nav_btn_hover_bg','nav_btn_hover_text','nav_btn_size'];
        foreach ($keys as $k) saveSetting($db, $k, trim($_POST[$k] ?? ''));
        if (function_exists('logActivity')) {
            logActivity($sess['user_id'], 'settings_navbar', 'Header settings saved');
        }
        header('Location: /admin/settings?tab=navbar&msg=nav_saved'); exit;
    }

    if ($tab === 'footer') {
        foreach (['footer_about','footer_copyright','footer_email'] as $k) {
            saveSetting($db, $k, trim($_POST[$k] ?? ''));
        }
        if (function_exists('logActivity')) {
            logActivity($sess['user_id'], 'settings_footer', 'Footer settings saved');
        }
        header('Location: /admin/settings?tab=footer&msg=ftr_saved'); exit;
    }

    if ($tab === 'footer_tool_add') {
        $n = trim(strip_tags($_POST['tool_name'] ?? ''));
        $u = trim($_POST['tool_url'] ?? '');
        if ($n && $u) {
            $ne = $db->real_escape_string($n); $ue = $db->real_escape_string($u);
            $db->query("INSERT INTO footer_tools(tool_name,tool_url) VALUES('$ne','$ue')");
        }
        header('Location: /admin/settings?tab=footer&msg=tool_added'); exit;
    }
    if ($tab === 'footer_tool_edit') {
        $id = (int)($_POST['tool_id'] ?? 0);
        $n  = trim(strip_tags($_POST['tool_name'] ?? ''));
        $u  = trim($_POST['tool_url'] ?? '');
        if ($id && $n && $u) {
            $ne = $db->real_escape_string($n); $ue = $db->real_escape_string($u);
            $db->query("UPDATE footer_tools SET tool_name='$ne',tool_url='$ue' WHERE id=$id");
        }
        header('Location: /admin/settings?tab=footer&msg=tool_edited'); exit;
    }
    if ($tab === 'footer_tool_delete') {
        $id = (int)($_POST['tool_id'] ?? 0);
        if ($id) $db->query("DELETE FROM footer_tools WHERE id=$id");
        header('Location: /admin/settings?tab=footer&msg=tool_deleted'); exit;
    }

    if ($tab === 'ql_add') {
        $l = trim(strip_tags($_POST['link_label'] ?? ''));
        $u = trim($_POST['link_url'] ?? '');
        if ($l && $u) {
            $le = $db->real_escape_string($l); $ue = $db->real_escape_string($u);
            $db->query("INSERT INTO footer_quicklinks(link_label,link_url) VALUES('$le','$ue')");
        }
        header('Location: /admin/settings?tab=footer&msg=ql_added'); exit;
    }
    if ($tab === 'ql_edit') {
        $id = (int)($_POST['ql_id'] ?? 0);
        $l  = trim(strip_tags($_POST['link_label'] ?? ''));
        $u  = trim($_POST['link_url'] ?? '');
        if ($id && $l && $u) {
            $le = $db->real_escape_string($l); $ue = $db->real_escape_string($u);
            $db->query("UPDATE footer_quicklinks SET link_label='$le',link_url='$ue' WHERE id=$id");
        }
        header('Location: /admin/settings?tab=footer&msg=ql_edited'); exit;
    }
    if ($tab === 'ql_delete') {
        $id = (int)($_POST['ql_id'] ?? 0);
        if ($id) $db->query("DELETE FROM footer_quicklinks WHERE id=$id");
        header('Location: /admin/settings?tab=footer&msg=ql_deleted'); exit;
    }

    if ($tab === 'custom_code_save') {
        $rawLoc   = $_POST['location'] ?? 'header';
        $location = in_array($rawLoc, ['header','footer','admin_header']) ? $rawLoc : 'header';
        $type     = ($_POST['cc_type'] ?? '') === 'css_js' ? 'css_js' : 'html';
        $title    = trim(strip_tags($_POST['cc_title'] ?? 'Untitled'));
        $code     = preg_replace('/<\?(?:php|=).*?\?>/si', '', ($_POST['cc_code'] ?? ''));
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $edit_id   = (int)($_POST['edit_id'] ?? 0);
        if ($edit_id > 0) {
            $t = $db->real_escape_string($title); $c = $db->real_escape_string($code);
            $db->query("UPDATE custom_codes SET title='$t',type='$type',code='$c',is_active=$is_active WHERE id=$edit_id AND location='$location'");
        } else {
            $t = $db->real_escape_string($title); $c = $db->real_escape_string($code);
            $db->query("INSERT INTO custom_codes(location,type,title,code,is_active) VALUES('$location','$type','$t','$c',$is_active)");
        }
        if (function_exists('logActivity')) {
            logActivity($sess['user_id'], 'custom_code_saved', "Custom code saved for $location");
        }
        $tabMap = ['header'=>'navbar','footer'=>'footer','admin_header'=>'general'];
        $redirectTab = $tabMap[$location] ?? 'general';
        header("Location: /admin/settings?tab={$redirectTab}&msg=cc_saved"); exit;
    }
    if ($tab === 'custom_code_toggle') {
        $id     = (int)($_POST['code_id'] ?? 0);
        $rawLoc = $_POST['location'] ?? 'header';
        $loc    = in_array($rawLoc, ['header','footer','admin_header']) ? $rawLoc : 'header';
        if ($id) $db->query("UPDATE custom_codes SET is_active=1-is_active WHERE id=$id");
        $tabMap = ['header'=>'navbar','footer'=>'footer','admin_header'=>'general'];
        $redirectTab = $tabMap[$loc] ?? 'general';
        header("Location: /admin/settings?tab={$redirectTab}&msg=cc_toggled"); exit;
    }
    if ($tab === 'custom_code_delete') {
        $id     = (int)($_POST['code_id'] ?? 0);
        $rawLoc = $_POST['location'] ?? 'header';
        $loc    = in_array($rawLoc, ['header','footer','admin_header']) ? $rawLoc : 'header';
        if ($id) $db->query("DELETE FROM custom_codes WHERE id=$id");
        $tabMap = ['header'=>'navbar','footer'=>'footer','admin_header'=>'general'];
        $redirectTab = $tabMap[$loc] ?? 'general';
        header("Location: /admin/settings?tab={$redirectTab}&msg=cc_deleted"); exit;
    }

    if ($tab === 'security') {
        foreach (['login_attempts_max','lockout_duration','session_timeout','force_https','maintenance_mode'] as $k) {
            saveSetting($db, $k, trim($_POST[$k] ?? '0'));
        }
        $uid = (int)$sess['user_id'];
        logSecurityEvent($db, $uid, 'login_security', 'Login security settings updated', getClientIP(), 'ok');
        if (function_exists('logActivity')) {
            logActivity($sess['user_id'], 'settings_security', 'Security settings saved');
        }
        header('Location: /admin/settings?tab=security&msg=sec_saved'); exit;
    }

    if ($tab === '2fa_setup') {
        $uid  = (int)$sess['user_id'];
        $role = strtolower(trim($sess['role'] ?? ''));
        $existingOwner = $db->query("SELECT owner_id FROM site_2fa WHERE enabled=1 LIMIT 1")->fetch_assoc();
        $canSetup = ($role === 'administrator') && (!$existingOwner || (int)$existingOwner['owner_id'] === $uid);
        if (!$canSetup) {
            header('Location: /admin/settings?tab=security&tfa_error=noauth'); exit;
        }
        $secret = $_POST['tfa_secret'] ?? '';
        $otp    = preg_replace('/\D/', '', $_POST['tfa_otp'] ?? '');
        if ($secret && strlen($otp) === 6 && verifyTOTP($secret, $otp)) {
            $s = $db->real_escape_string($secret);
            $db->query("DELETE FROM site_2fa");
            $db->query("INSERT INTO site_2fa(secret,enabled,owner_id) VALUES('$s',1,$uid)");
            $adminRes = $db->query("SELECT id FROM users WHERE role IN ('administrator','admin')");
            if ($adminRes) {
                while ($aRow = $adminRes->fetch_assoc()) {
                    $aid = (int)$aRow['id'];
                    $db->query("INSERT INTO user_2fa(user_id,secret,enabled) VALUES($aid,'$s',1)
                                ON DUPLICATE KEY UPDATE secret='$s',enabled=1");
                }
            }
            $nm = $sess['name'] ?? 'Admin';
            if (function_exists('logActivity')) { logActivity($uid, '2fa_enabled', 'Global 2FA enabled by: ' . $nm); }
            logSecurityEvent($db, $uid, '2fa_enabled', 'Global 2FA activated by: ' . $nm, getClientIP(), 'ok');
            header('Location: /admin/settings?tab=security&msg=tfa_enabled'); exit;
        }
        header('Location: /admin/settings?tab=security&tfa_error=1'); exit;
    }

    if ($tab === '2fa_disable') {
        $uid  = (int)$sess['user_id'];
        $role = strtolower(trim($sess['role'] ?? ''));
        $ownerRow = $db->query("SELECT owner_id FROM site_2fa WHERE enabled=1 LIMIT 1")->fetch_assoc();
        $canDisable = ($role === 'administrator') && $ownerRow && ((int)$ownerRow['owner_id'] === $uid);
        if (!$canDisable) {
            header('Location: /admin/settings?tab=security&tfa_error=noauth'); exit;
        }
        $db->query("UPDATE site_2fa SET enabled=0");
        $db->query("UPDATE user_2fa SET enabled=0");
        $nm = $sess['name'] ?? 'Admin';
        if (function_exists('logActivity')) { logActivity($uid, '2fa_disabled', 'Global 2FA disabled by: ' . $nm); }
        logSecurityEvent($db, $uid, '2fa_disabled', 'Global 2FA disabled by: ' . $nm, getClientIP(), 'warning');
        header('Location: /admin/settings?tab=security&msg=tfa_disabled'); exit;
    }

    if ($tab === 'sec_event_delete') {
        $eid = (int)($_POST['event_id'] ?? 0);
        if ($eid) $db->query("DELETE FROM security_events WHERE id=$eid");
        header('Location: /admin/settings?tab=security&msg=sec_ev_deleted'); exit;
    }
}

// ---------------------------------------------------------------
// Load settings
// ---------------------------------------------------------------
$settings = [];
$rows = $db->query("SELECT setting_key,setting_value FROM site_settings")->fetch_all(MYSQLI_ASSOC);
foreach ($rows as $r) $settings[$r['setting_key']] = $r['setting_value'];
$s = function ($k, $d = '') use ($settings) { return htmlspecialchars($settings[$k] ?? $d); };

$activeTab       = $_GET['tab'] ?? 'general';
$headerCodes     = $db->query("SELECT * FROM custom_codes WHERE location='header' ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
$footerCodes     = $db->query("SELECT * FROM custom_codes WHERE location='footer' ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
$adminHeaderCodes = $db->query("SELECT * FROM custom_codes WHERE location='admin_header' ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
$footerToolsList = $db->query("SELECT * FROM footer_tools ORDER BY sort_order ASC,id ASC")->fetch_all(MYSQLI_ASSOC);
$quicklinksList  = $db->query("SELECT * FROM footer_quicklinks ORDER BY sort_order ASC,id ASC")->fetch_all(MYSQLI_ASSOC);

// ---------------------------------------------------------------
// Global 2FA data — one single 2FA for the entire site
// ---------------------------------------------------------------
$uid_current   = (int)$sess['user_id'];
$role_current  = strtolower(trim($sess['role'] ?? ''));

$site2fa_row   = $db->query("SELECT * FROM site_2fa ORDER BY id ASC LIMIT 1")->fetch_assoc();
$tfa_enabled   = !empty($site2fa_row['enabled']);
$tfa_owner_id  = (int)($site2fa_row['owner_id'] ?? 0);
$is_tfa_owner  = ($tfa_owner_id === $uid_current);

$can_setup_2fa   = ($role_current === 'administrator') && (!$tfa_enabled || $is_tfa_owner);
$can_disable_2fa = ($role_current === 'administrator') && $is_tfa_owner && $tfa_enabled;

// FIX: Generate fresh QR Code and Secret Key every time if 2FA is NOT active
if (!$tfa_enabled) {
    // Generate completely new secret every page load
    $tfa_secret = generateTOTPSecret();
    $ts_esc     = $db->real_escape_string($tfa_secret);
    
    // Wipe any old non-active secrets and insert the fresh one
    $db->query("DELETE FROM site_2fa");
    $db->query("INSERT INTO site_2fa(secret,enabled,owner_id) VALUES('$ts_esc',0,$uid_current)");
} else {
    // If enabled, fetch the saved secret so it works correctly
    $tfa_secret = $site2fa_row['secret'] ?? '';
}

$siteName4tfa  = $settings['site_name'] ?? 'ToolsAdmin';
$siteHost      = $_SERVER['HTTP_HOST'] ?? 'localhost';
$siteDomain    = preg_replace('/^www\./', '', $siteHost);
$userEmail4tfa = $siteDomain;
$adminName4tfa = $sess['name'] ?? 'Admin';
$totp_issuer   = $siteName4tfa . ' (' . $siteDomain . ')';
$totp_uri      = getTOTPUri($tfa_secret, $userEmail4tfa, $totp_issuer);

$owner_info = null;
if ($tfa_owner_id > 0) {
    $owner_info = $db->query("SELECT name, email FROM users WHERE id=$tfa_owner_id LIMIT 1")->fetch_assoc();
}

$secEvents = $db->query("
    SELECT se.*, u.name, u.email
    FROM security_events se
    JOIN users u ON se.user_id = u.id
    WHERE u.role IN ('administrator','admin')
      AND se.event_type IN ('login_security','2fa_enabled','2fa_disabled','2fa_login','admin_login','2fa_failed','login_failed')
    ORDER BY se.created_at DESC
    LIMIT 30
")->fetch_all(MYSQLI_ASSOC);



include __DIR__ . '/../includes/admin_header.php';

$aFont    = $settings['site_font'] ?? 'Poppins';
if ($aFont === 'Noto Serif Armenian') {
    $aFontUrl = 'https://fonts.googleapis.com/css2?family=Noto+Serif+Armenian:wght@400;600;700;800;900&display=swap';
    $aFontFam = "'Noto Serif Armenian', serif";
} else {
    $aFontUrl = 'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap';
    $aFontFam = "'Poppins', sans-serif";
}
?>
<link href="<?= $aFontUrl ?>" rel="stylesheet">
<style>
/* Apply font globally to entire admin panel */
*, body, html, .admin-wrapper, .admin-content, .admin-sidebar,
.admin-topbar, input, select, textarea, button, table, th, td {
    font-family: <?= $aFontFam ?> !important;
}

/* ============================================================
   CUSTOM TOAST NOTIFICATION STYLES (Bottom-Right)
   ============================================================ */
.toast-alert-container {
    position: fixed;
    bottom: 30px;
    right: 30px;
    z-index: 999999;
    display: flex;
    flex-direction: column;
    gap: 12px;
    pointer-events: none;
}
.toast-alert-box {
    background: #fff;
    border-radius: 12px;
    padding: 16px 20px;
    box-shadow: 0 10px 40px rgba(14, 79, 114, 0.15);
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 320px;
    max-width: 400px;
    border-left: 4px solid var(--sb);
    transform: translateX(120%);
    opacity: 0;
    pointer-events: auto;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}
.toast-alert-box.show {
    transform: translateX(0);
    opacity: 1;
}
.toast-alert-icon {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}
.toast-alert-content {
    flex: 1;
    min-width: 0;
}
.toast-alert-title {
    font-size: 14px;
    font-weight: 800;
    color: var(--sn);
    margin-bottom: 4px;
}
.toast-alert-msg {
    font-size: 12px;
    color: #6c757d;
    line-height: 1.4;
}
.toast-alert-close {
    background: none;
    border: none;
    font-size: 18px;
    color: #a0aec0;
    cursor: pointer;
    padding: 4px;
    transition: color 0.2s;
}
.toast-alert-close:hover {
    color: #ef4444;
}

/* Contextual Colors for Toast */
.toast-success { border-left-color: #22c55e; }
.toast-success .toast-alert-icon { background: rgba(34,197,94,0.15); color: #22c55e; }

.toast-info { border-left-color: #25ABE1; }
.toast-info .toast-alert-icon { background: rgba(37,171,225,0.15); color: #25ABE1; }

.toast-warning { border-left-color: #FBA504; }
.toast-warning .toast-alert-icon { background: rgba(251,165,4,0.15); color: #FBA504; }

.toast-danger { border-left-color: #ef4444; }
.toast-danger .toast-alert-icon { background: rgba(239,68,68,0.15); color: #ef4444; }

/* Mobile Toast Responsive */
@media(max-width: 480px) {
    .toast-alert-container {
        bottom: 20px;
        right: 20px;
        left: 20px;
    }
    .toast-alert-box {
        min-width: 100%;
        width: 100%;
        box-sizing: border-box;
    }
}
</style>

<!-- Container for dynamically injected toasts -->
<div id="toastAlertContainer" class="toast-alert-container"></div>

<script>
// Prevent URL refresh showing popups again (Wipes the URL param safely)
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const msgKey = urlParams.get('msg');
    
    if (msgKey) {
        const messageMap = {
            'gen_saved':     ['success', 'Settings Saved', 'General identity and font settings updated successfully.', 'bi-check-circle-fill'],
            'nav_saved':     ['success', 'Header Saved', 'Navbar and header configurations updated.', 'bi-check-circle-fill'],
            'ftr_saved':     ['success', 'Footer Saved', 'Footer content and configurations updated.', 'bi-check-circle-fill'],
            'tool_added':    ['success', 'Tool Added', 'New tool successfully added to the footer.', 'bi-plus-circle-fill'],
            'tool_edited':   ['info',    'Tool Updated', 'Footer tool details updated successfully.', 'bi-pencil-fill'],
            'tool_deleted':  ['danger',  'Tool Deleted', 'The footer tool has been removed.', 'bi-trash3-fill'],
            'ql_added':      ['success', 'Link Added', 'New quick link added to the footer.', 'bi-link-45deg'],
            'ql_edited':     ['info',    'Link Updated', 'Quick link details updated successfully.', 'bi-pencil-fill'],
            'ql_deleted':    ['danger',  'Link Deleted', 'The quick link has been removed.', 'bi-trash3-fill'],
            'cc_saved':      ['success', 'Code Saved', 'Custom code snippet has been saved.', 'bi-code-slash'],
            'cc_toggled':    ['info',    'Status Changed', 'Custom code activation status updated.', 'bi-toggle-on'],
            'cc_deleted':    ['danger',  'Code Deleted', 'Custom code snippet has been removed.', 'bi-trash3-fill'],
            'sec_saved':     ['success', 'Security Updated', 'Login security settings have been saved.', 'bi-shield-check'],
            'tfa_enabled':   ['success', '2FA Activated', 'Two-Factor Authentication is now active site-wide.', 'bi-shield-lock-fill'],
            'tfa_disabled':  ['warning', '2FA Disabled', 'Two-Factor Authentication has been removed.', 'bi-shield-slash-fill'],
            'sec_ev_deleted':['danger',  'Event Deleted', 'Security event log has been removed.', 'bi-trash3-fill'],
            'cache_page':    ['success', 'Page Cache Cleared', 'All cached HTML pages and content are cleared.', 'bi-file-earmark-check-fill'],
            'cache_image':   ['success', 'Image Cache Cleared', 'All cached images and media are cleared.', 'bi-image'],
            'cache_db':      ['success', 'DB Cache Cleared', 'Database query cache has been flushed.', 'bi-database-check'],
            'cache_all':     ['success', 'All Caches Cleared', 'Page, Image, and Database caches are completely cleared.', 'bi-lightning-charge-fill']
        };

        if (messageMap[msgKey]) {
            showToastAlert(...messageMap[msgKey]);
        }
        
        // Clean URL to stop popup looping on refresh
        if (window.history && window.history.replaceState) {
            const tab = urlParams.get('tab') || 'general';
            window.history.replaceState(null, '', '/admin/settings?tab=' + tab);
        }
    } else {
        if (window.history && window.history.replaceState) {
            window.history.replaceState(null, '', '/admin/settings?tab=<?= htmlspecialchars($activeTab) ?>');
        }
    }
});

let activeToastTimeout;
function showToastAlert(type, title, msg, icon) {
    const container = document.getElementById('toastAlertContainer');
    if (!container) return;
    container.innerHTML = ''; // Only one toast at a time to prevent stacking mess
    
    const toast = document.createElement('div');
    toast.className = `toast-alert-box toast-${type}`;
    toast.innerHTML = `
        <div class="toast-alert-icon"><i class="bi ${icon}"></i></div>
        <div class="toast-alert-content">
            <div class="toast-alert-title">${title}</div>
            <div class="toast-alert-msg">${msg}</div>
        </div>
        <button class="toast-alert-close" onclick="this.parentElement.classList.remove('show')"><i class="bi bi-x-lg"></i></button>
    `;
    
    container.appendChild(toast);
    requestAnimationFrame(() => requestAnimationFrame(() => toast.classList.add('show')));
    
    clearTimeout(activeToastTimeout);
    activeToastTimeout = setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 400);
    }, 4000);
}
</script>

<style>
/* ============================================================
   SETTINGS PAGE STYLES & RESPONSIVE FIXES
   ============================================================ */
:root {
    --sy:#FBA504; --syd:#e8940a; --sb:#25ABE1; --sn:#0e4f72;
    --sg:#22c55e; --sr:#ef4444;
    --bdr:#e4eaf0; --shd:0 4px 24px rgba(14,79,114,0.07);
}

.st-ph { display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; flex-wrap:wrap; gap:12px; }
.st-ph h1 { font-size:22px; font-weight:900; color:var(--sn); display:flex; align-items:center; gap:10px; margin:0; }
.st-bc { display:flex; align-items:center; gap:6px; font-size:12px; color:#6c757d; margin-top:4px; }
.st-bc a { color:var(--sb); text-decoration:none; }

.st-tg { display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin-bottom:24px; }
.st-tc {
    display:flex; align-items:center; gap:10px; padding:13px 14px;
    border-radius:12px; border:1px solid var(--bdr); cursor:pointer;
    text-decoration:none; transition:all 0.22s; background:#fff;
    box-shadow:var(--shd); position:relative; overflow:hidden;
}
.st-tc::before {
    content:''; position:absolute; top:0; left:0; bottom:0; width:5px;
    border-radius:12px 0 0 12px; opacity:0; transition:all 0.2s;
}
.st-tc:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(14,79,114,0.10); }

/* Tab Active Styles (Thick left border matching Image style) */
.tc-gen::before{background:var(--sb);} .tc-gen.act{border-color:var(--sb)!important;background:rgba(37,171,225,0.05);} .tc-gen.act::before{opacity:1;} .tc-gen .sti{background:rgba(37,171,225,0.12);color:var(--sb);}
.tc-nav::before{background:var(--sy);} .tc-nav.act{border-color:var(--sy)!important;background:rgba(251,165,4,0.05);} .tc-nav.act::before{opacity:1;} .tc-nav .sti{background:rgba(251,165,4,0.12);color:var(--syd);}
.tc-ftr::before{background:var(--sg);} .tc-ftr.act{border-color:var(--sg)!important;background:rgba(34,197,94,0.05);} .tc-ftr.act::before{opacity:1;} .tc-ftr .sti{background:rgba(34,197,94,0.12);color:var(--sg);}
.tc-sec::before{background:var(--sr);} .tc-sec.act{border-color:var(--sr)!important;background:rgba(239,68,68,0.05);} .tc-sec.act::before{opacity:1;} .tc-sec .sti{background:rgba(239,68,68,0.12);color:var(--sr);}

.sti { width:42px; height:42px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:18px; flex-shrink:0; }
.stl { font-size:12px; font-weight:800; color:var(--sn); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.std { font-size:11px; color:#8a94a6; margin-top:1px; }
.tca { font-size:12px; color:#bdc5d0; margin-left:auto; }

.sc { background:#fff; border-radius:14px; border:1px solid var(--bdr); box-shadow:var(--shd); overflow:hidden; margin-bottom:18px; width: 100%; box-sizing: border-box; }
.sc:last-child { margin-bottom:0; }
.sc-h { padding:13px 18px; background:linear-gradient(135deg,#fafcff,#fff); border-bottom:1px solid #f0f4f8; display:flex; align-items:center; justify-content:space-between; gap:10px; }
.sc-h h3 { margin:0; font-size:13px; font-weight:800; color:var(--sn); display:flex; align-items:center; gap:8px; }
.sc-h h3 i { color:var(--sy); }
.sc-b { padding:18px; }

/* 2 Column Layout for Desktop (Settings Page Only) */
.sg2-layout { display: flex; gap: 18px; align-items: flex-start; width: 100%; box-sizing: border-box; }
.left-col { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 18px; }
.right-col { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 18px; }

/* Grids */
.sg2 { display:grid; grid-template-columns:1fr 1fr; gap:18px; }
.sg3 { display:grid; grid-template-columns:1fr 1fr 1fr; gap:14px; }
.sfg { margin-bottom:14px; }
.sfg:last-child { margin-bottom:0; }
.sfl { display:block; font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:0.5px; color:var(--sn); margin-bottom:5px; }
.sfi, .sfs, .sft {
    width:100%; padding:9px 11px; border:1.5px solid var(--bdr); border-radius:9px;
    font-size:13px; font-family:inherit; outline:none; background:#fafcff;
    color:#1a1a2e; transition:border 0.2s,box-shadow 0.2s; box-sizing:border-box;
}
.sfi:focus,.sfs:focus,.sft:focus { border-color:var(--sy); background:#fff; box-shadow:0 0 0 3px rgba(251,165,4,0.10); }
.sh { font-size:11px; color:#8a94a6; margin-top:4px; }

/* Live Preview Bar - Desktop, Tablet, Mobile (Responsive 3 Column Layout) */
.prev-bar-wrapper {
    padding: 15px 20px; border-radius: 12px; margin-bottom: 12px;
    display: flex; align-items: center; justify-content: space-between; gap: 15px;
    transition: background 0.3s;
    flex-wrap: wrap; /* Allows stacking naturally without breaking bounds */
    position: relative;
    z-index: 10;
}
.prev-brand { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
.prev-links { display: flex; align-items: center; gap: 16px; white-space: nowrap; flex-shrink: 0; }
.prev-action { flex-shrink: 0; }

/* Buttons */
.btn-ys {
    display:inline-flex; align-items:center; gap:7px; padding:9px 22px;
    background:linear-gradient(135deg,var(--sy),var(--syd)); color:#fff; border:none;
    border-radius:10px; font-size:13px; font-weight:800; cursor:pointer;
    transition:all 0.22s; box-shadow:0 4px 14px rgba(251,165,4,0.3); letter-spacing:0.2px;
    font-family:inherit;
}
.btn-ys:hover { transform:translateY(-2px); box-shadow:0 8px 22px rgba(251,165,4,0.4); filter:brightness(1.05); }
.bsm { display:inline-flex; align-items:center; gap:5px; padding:5px 11px; border-radius:8px; font-size:12px; font-weight:700; cursor:pointer; border:none; transition:all 0.18s; text-decoration:none; font-family:inherit; }
.by { background:linear-gradient(135deg,#FBA504,#e8940a); color:#fff; box-shadow:0 2px 8px rgba(251,165,4,0.28); }
.by:hover { filter:brightness(1.08); transform:translateY(-1px); }
.be { background:rgba(37,171,225,0.10); color:#25ABE1; border:1px solid rgba(37,171,225,0.25); }
.be:hover { background:rgba(37,171,225,0.18); }
.bd { background:rgba(239,68,68,0.09); color:#ef4444; border:1px solid rgba(239,68,68,0.2); }
.bd:hover { background:rgba(239,68,68,0.18); transform:translateY(-1px); box-shadow:0 3px 10px rgba(239,68,68,0.15); }
.bd i { pointer-events:none; }
.tog-on  { background:rgba(34,197,94,0.12); color:#22c55e; border:1.5px solid rgba(34,197,94,0.3); border-radius:50px; padding:4px 12px; font-size:11px; font-weight:800; }
.tog-off { background:rgba(239,68,68,0.10); color:#ef4444; border:1.5px solid rgba(239,68,68,0.25); border-radius:50px; padding:4px 12px; font-size:11px; font-weight:800; }

/* Tables (Mobile Horizontal Scroll Fixed) */
.st { width:100%; border-collapse:collapse; font-size:13px; table-layout:auto; }
.st th { background:#f4f7fb; padding:10px 14px; font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:0.4px; color:var(--sn); border-bottom:2px solid var(--bdr); text-align:left; white-space:nowrap !important; }
.st td { padding:11px 14px; border-bottom:1px solid #f4f7fb; vertical-align:middle; color:#374151; white-space:nowrap !important; }
.st tr:last-child td { border-bottom:none; }
.st tr:hover td { background:#fafcff; }
.st td:last-child, .st th:last-child { text-align:left; }
.st-scroll { overflow-x:auto; -webkit-overflow-scrolling:touch; width: 100%; display: block; }

/* Code editor */
.ced { background:#1a1b2e; border-radius:10px; overflow:hidden; border:1px solid #2d2e45; }
.ced-top { background:#12132a; padding:7px 12px; display:flex; align-items:center; gap:7px; border-bottom:1px solid #2d2e45; }
.ced-dot { width:11px; height:11px; border-radius:50%; }
.ced-lang { margin-left:auto; font-size:11px; font-weight:700; color:#5a5b8a; text-transform:uppercase; letter-spacing:1px; }
.ced-ta { width:100%; min-height:150px; background:#1a1b2e; color:#a9b7ff; border:none; outline:none; resize:vertical; font-family:'Fira Code','Courier New',monospace; font-size:13px; line-height:1.7; padding:12px 14px; tab-size:2; box-sizing:border-box; caret-color:#FBA504; }
.ced-ta::placeholder { color:#3d3e5e; }

/* Modal */
.smo { display:none; position:fixed; inset:0; background:rgba(10,20,40,0.55); backdrop-filter:blur(4px); z-index:99999; align-items:center; justify-content:center; }
.smo.open { display:flex; }
.smd { background:#fff; border-radius:18px; box-shadow:0 24px 80px rgba(0,0,0,0.22); width:90%; max-width:680px; max-height:90vh; overflow-y:auto; animation:smoIn 0.23s ease; }
@keyframes smoIn { from{opacity:0;transform:translateY(-18px) scale(0.97)} to{opacity:1;transform:translateY(0) scale(1)} }
.smh { padding:14px 20px; border-bottom:1px solid var(--bdr); display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; background:#fff; z-index:2; border-radius:18px 18px 0 0; }
.smh h3 { font-size:14px; font-weight:900; color:var(--sn); display:flex; align-items:center; gap:8px; margin:0; }
.smb { padding:18px 20px; }
.smf { padding:12px 20px; border-top:1px solid var(--bdr); display:flex; justify-content:flex-end; gap:10px; position:sticky; bottom:0; background:#fff; border-radius:0 0 18px 18px; }
.smc { width:28px; height:28px; border-radius:50%; border:none; background:#f4f7fb; cursor:pointer; font-size:15px; display:flex; align-items:center; justify-content:center; transition:background 0.2s; color:#6c757d; }
.smc:hover { background:#e4eaf0; }
.stt { display:flex; gap:8px; margin-bottom:14px; }
.sttp { flex:1; padding:8px 12px; border-radius:9px; border:1.5px solid var(--bdr); background:#fafcff; cursor:pointer; text-align:center; font-size:12px; font-weight:800; color:#6c757d; transition:all 0.18s; }
.sttp.act { border-color:var(--sy); background:rgba(251,165,4,0.07); color:var(--syd); }

/* Cache Management Simple Cards */
.cache-row-card {
    display: flex; justify-content: space-between; align-items: center; gap: 12px;
    padding: 12px 16px; border: 1px solid var(--bdr); border-radius: 10px;
    background: #fafcff; margin-bottom: 12px; transition: all 0.2s ease;
}
.cache-row-card:last-child { margin-bottom: 0; }
.cache-row-card:hover { box-shadow: 0 4px 16px rgba(14,79,114,0.06); transform: translateY(-1px); }
.cache-info-box { flex: 1; min-width: 0; }
.cache-row-title { font-weight: 800; color: var(--sn); font-size: 13px; margin-bottom: 4px; display: flex; align-items: center; gap: 6px; }
.cache-row-desc { font-size: 11px; color: #6c757d; line-height: 1.4; }

/* Responsive Adjustments (Desktop, Tablet, Mobile) */
@media(max-width:1100px) { .st-tg { grid-template-columns:repeat(2,1fr); } }

@media(max-width:900px) {
    /* Tablet / Small Desktop adjustments */
    .sg2-layout { flex-direction: column; }
    .left-col, .right-col { width: 100%; }
    .sg2 { grid-template-columns:1fr; }
    .st-ph { flex-direction:column; align-items:flex-start; }
    .st-ph h1 { font-size:18px; }
}

@media(max-width:768px) {
    /* Tablet Layout */
    .st-tg { grid-template-columns:1fr 1fr; gap:10px; }
    .btn-ys { width:100%; justify-content:center; }
    .smd { width:96%; max-width:100%; border-radius:14px; }
    .sc-h { flex-wrap:wrap; gap:8px; padding:12px 14px; }
    .sg2 { grid-template-columns:1fr; gap:12px; }
    .sc-b { padding: 14px; }
    
    /* Live Preview Bar Fixes for Tablet */
    .prev-bar-wrapper { padding: 12px 16px; gap: 12px; justify-content: center; }
    .prev-links { gap: 10px; flex-wrap: wrap; justify-content: center; }
    .prev-brand span { font-size: 15px !important; }
    .prev-brand img { max-height: 22px !important; }
}

@media(max-width:480px) {
    /* Mobile Layout */
    .st-tg { grid-template-columns:1fr 1fr; gap:8px; } /* 2 Cards Per Row on Mobile */
    .st-tc { padding: 12px 10px; flex-direction: column; text-align: center; align-items: center; justify-content: center; }
    .st-tc::before { width: 4px; }
    .sti { margin-bottom: 4px; }
    .stl { font-size: 11px; white-space: normal; line-height: 1.3; }
    .std, .tca { display: none; }
    
    .sc-b { padding:12px 10px; }
    .cache-row-card { flex-direction: column; align-items: stretch; text-align: center; }
    .cache-row-title { justify-content: center; }
    .cache-row-card form, .cache-row-card button { width: 100%; justify-content: center; }
    
    /* Live Preview Bar Fixes for Mobile (Responsive 3 Column, scaled down) */
    .prev-bar-wrapper { padding: 10px; gap: 10px; flex-direction: column; align-items: center; justify-content: center; }
    .prev-brand { margin-bottom: 5px; }
    .prev-brand span { font-size: 14px !important; }
    .prev-brand img { max-height: 20px !important; }
    .prev-links { gap: 8px; flex-wrap: wrap; justify-content: center; }
    .pvl, .pvl-dd { font-size: 11px !important; }
    #prevBtn { padding: 6px 12px !important; font-size: 11px !important; }
}

/* ============================================================
   CUSTOM CONFIRM MODAL
   ============================================================ */
.cmodal-overlay { display:none; position:fixed; inset:0; z-index:99999; background:rgba(14,79,114,0.45); backdrop-filter:blur(3px); align-items:center; justify-content:center; padding:16px; }
.cmodal-overlay.show { display:flex; animation:cmFadeIn 0.22s ease; }
@keyframes cmFadeIn { from{opacity:0} to{opacity:1} }
.cmodal-box { background:#fff; border-radius:18px; padding:30px 28px 24px; max-width:400px; width:100%; box-shadow:0 20px 60px rgba(14,79,114,0.22); animation:cmSlideIn 0.22s ease; border-top:4px solid #ef4444; }
.cmodal-box.cm-warning { border-top-color:#FBA504; }
.cmodal-box.cm-success { border-top-color:#22c55e; }
.cmodal-box.cm-info    { border-top-color:#25ABE1; }
@keyframes cmSlideIn { from{transform:translateY(-18px);opacity:0} to{transform:translateY(0);opacity:1} }
.cmodal-icon { width:52px; height:52px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:22px; margin:0 auto 16px; background:rgba(239,68,68,0.1); color:#ef4444; }
.cmodal-box.cm-warning .cmodal-icon { background:rgba(251,165,4,0.1); color:#FBA504; }
.cmodal-box.cm-success .cmodal-icon { background:rgba(34,197,94,0.1); color:#22c55e; }
.cmodal-box.cm-info    .cmodal-icon { background:rgba(37,171,225,0.1); color:#25ABE1; }
.cmodal-title { font-size:16px; font-weight:900; color:#0e4f72; text-align:center; margin-bottom:8px; }
.cmodal-msg   { font-size:13px; color:#6c757d; text-align:center; line-height:1.6; margin-bottom:22px; }
.cmodal-btns  { display:flex; gap:10px; justify-content:center; flex-wrap:wrap; }
.cmodal-btn-cancel { padding:10px 24px; border-radius:10px; border:1.5px solid #e4eaf0; background:#f8fafc; color:#6c757d; font-size:13px; font-weight:700; cursor:pointer; transition:all 0.18s; }
.cmodal-btn-cancel:hover { background:#e4eaf0; color:#374151; }
.cmodal-btn-confirm { padding:10px 24px; border-radius:10px; border:none; background:linear-gradient(135deg,#ef4444,#dc2626); color:#fff; font-size:13px; font-weight:800; cursor:pointer; transition:all 0.18s; box-shadow:0 4px 14px rgba(239,68,68,0.3); }
.cmodal-box.cm-warning .cmodal-btn-confirm { background:linear-gradient(135deg,#FBA504,#e8940a); box-shadow:0 4px 14px rgba(251,165,4,0.3); }
.cmodal-box.cm-success .cmodal-btn-confirm { background:linear-gradient(135deg,#22c55e,#16a34a); box-shadow:0 4px 14px rgba(34,197,94,0.3); }
.cmodal-btn-confirm:hover { transform:translateY(-1px); }

@media(max-width:480px) {
    .cmodal-box { padding:22px 16px 18px; }
    .cmodal-btns { flex-direction:column; }
    .cmodal-btn-cancel, .cmodal-btn-confirm { width:100%; }
}
</style>

<div class="cmodal-overlay" id="cmModal" role="dialog" aria-modal="true" aria-labelledby="cmModalTitle">
    <div class="cmodal-box" id="cmModalBox">
        <div class="cmodal-icon" id="cmModalIcon">
            <i class="bi bi-trash3-fill"></i>
        </div>
        <div class="cmodal-title" id="cmModalTitle">Confirm Delete</div>
        <div class="cmodal-msg"   id="cmModalMsg">Are you sure you want to delete this item? This action cannot be undone.</div>
        <div class="cmodal-btns">
            <button class="cmodal-btn-cancel" type="button" onclick="cmModalClose()">
                <i class="bi bi-x-lg" style="margin-right:5px;"></i> Cancel
            </button>
            <button class="cmodal-btn-confirm" id="cmModalConfirmBtn" type="button" onclick="cmModalConfirm()">
                <i class="bi bi-trash3-fill" style="margin-right:5px;"></i> Delete
            </button>
        </div>
    </div>
</div>

<script>
var _cmPendingForm = null;
function openDeleteModal(btn) {
    var title   = btn.getAttribute('data-title') || 'Confirm Delete';
    var msg     = btn.getAttribute('data-msg')   || 'Are you sure you want to delete this item? This cannot be undone.';
    var type    = btn.getAttribute('data-type')  || 'danger';
    var icon    = btn.getAttribute('data-icon')  || 'bi bi-trash3-fill';
    var label   = btn.getAttribute('data-label') || 'Delete';
    var labelIco= btn.getAttribute('data-label-icon') || 'bi-trash3-fill';

    var box  = document.getElementById('cmModalBox');
    var iEl  = document.getElementById('cmModalIcon').querySelector('i');

    box.className = 'cmodal-box';
    if (type === 'warning') box.classList.add('cm-warning');
    else if (type === 'info') box.classList.add('cm-info');
    else if (type === 'success') box.classList.add('cm-success');

    document.getElementById('cmModalTitle').textContent = title;
    document.getElementById('cmModalMsg').textContent   = msg;
    iEl.className = icon;

    var confirmBtn = document.getElementById('cmModalConfirmBtn');
    confirmBtn.innerHTML = '<i class="bi ' + labelIco + '" style="margin-right:5px;"></i>' + label;

    _cmPendingForm = btn.closest('form');

    document.getElementById('cmModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function cmModalClose() {
    document.getElementById('cmModal').classList.remove('show');
    document.body.style.overflow = '';
    _cmPendingForm = null;
}
function cmModalConfirm() {
    var form = _cmPendingForm;
    cmModalClose();
    if (form) { form.submit(); }
}

document.addEventListener('click', function(e) {
    var btn = e.target.closest('[data-confirm-btn]');
    if (btn) {
        e.preventDefault();
        openDeleteModal(btn);
    }
});

document.getElementById('cmModal').addEventListener('click', function(e) {
    if (e.target === this) cmModalClose();
});
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') cmModalClose();
});
</script>

<div class="st-ph">
    <div>
        <h1><i class="bi bi-gear-wide-connected" style="color:var(--sy);"></i> Site Settings</h1>
        <div class="st-bc">
            <a href="/admin/dashboard">Dashboard</a>
            <i class="bi bi-chevron-right" style="font-size:10px;"></i>
            Settings
        </div>
    </div>
</div>

<div class="st-tg">
<?php
$tabs4 = [
    'general' => ['bi-gear-fill','General Settings','Identity & font','tc-gen'],
    'navbar'  => ['bi-layout-text-window-reverse','Header Settings','Navbar & code','tc-nav'],
    'footer'  => ['bi-layout-text-window','Footer Settings','Tools & links','tc-ftr'],
    'security'=> ['bi-shield-lock-fill','Security Guard','2FA & lockout','tc-sec'],
];
foreach ($tabs4 as $tk => [$ico,$lbl,$dsc,$cls]):
    $a = ($activeTab === $tk);
?>
<a href="/admin/settings?tab=<?= $tk ?>" class="st-tc <?= $cls ?> <?= $a ? 'act' : '' ?>">
    <div class="sti"><i class="bi <?= $ico ?>"></i></div>
    <div style="flex:1;min-width:0;">
        <div class="stl"><?= $lbl ?></div>
        <div class="std"><?= $dsc ?></div>
    </div>
    <i class="bi bi-chevron-right tca"></i>
</a>
<?php endforeach; ?>
</div>

<?php if ($activeTab === 'general'): ?>

<div class="sg2-layout">
    
    <div class="left-col">
        <form method="POST" enctype="multipart/form-data" id="form-general">
        <input type="hidden" name="tab" value="general">
        
        <div class="sc" style="margin-bottom:0;">
            <div class="sc-h"><h3><i class="bi bi-globe2"></i> Site Identity &amp; Logo</h3></div>
            <div class="sc-b">
                <div class="sfg">
                    <label class="sfl">Site Name</label>
                    <input type="text" name="site_name" class="sfi" value="<?= $s('site_name','Tools') ?>" placeholder="e.g. Tools Platform">
                </div>
                <div class="sfg">
                    <label class="sfl">Logo Display Type</label>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        <?php foreach (['text' => 'Text Only','image' => 'Image Only','both' => 'Image + Text'] as $v => $l): ?>
                        <label style="display:flex;align-items:center;gap:7px;padding:7px 13px;border-radius:9px;cursor:pointer;font-size:12px;font-weight:700;border:2px solid <?= $s('logo_type','text') === $v ? 'var(--sy)' : 'var(--bdr)' ?>;background:<?= $s('logo_type','text') === $v ? 'rgba(251,165,4,0.07)' : '#fff' ?>;">
                            <input type="radio" name="logo_type" value="<?= $v ?>" <?= $s('logo_type','text') === $v ? 'checked' : '' ?> style="accent-color:var(--sy);"><?= $l ?>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="sfg">
                    <label class="sfl">Logo Text</label>
                    <input type="text" name="logo_text" class="sfi" value="<?= $s('logo_text','Tools') ?>">
                </div>
                <div class="sfg">
                    <label class="sfl">Logo Image</label>
                    <?php $li = $settings['logo_image'] ?? ''; if (!empty($li)): ?>
                    <div style="display:flex;align-items:center;gap:10px;padding:10px;background:#f8fafc;border:1px solid var(--bdr);border-radius:9px;margin-bottom:9px;flex-wrap:wrap;">
                        <img src="<?= htmlspecialchars($li) ?>" alt="Logo" style="max-height:42px;max-width:140px;object-fit:contain;">
                        <div>
                            <div style="font-size:11px;color:#6c757d;margin-bottom:5px;word-break:break-all;"><?= htmlspecialchars($li) ?></div>
                            <button type="submit" name="delete_logo" value="1" class="bsm bd"><i class="bi bi-trash3"></i> Delete</button>
                        </div>
                    </div>
                    <?php endif; ?>
                    <input type="file" name="logo_file" class="sfi" accept=".png,.jpg,.jpeg,.gif,.svg,.webp">
                    <div class="sh">PNG recommended. Max 2MB.</div>
                </div>

                <div class="sfg" style="border-top:1px solid var(--bdr);padding-top:18px;margin-top:6px;">
                    <label class="sfl" style="display:flex;align-items:center;gap:6px;">
                        <i class="bi bi-stars" style="color:var(--sy);font-size:14px;"></i>
                        Favicon <span style="color:var(--sy)">(Site Icon)</span>
                    </label>
                    <div style="background:rgba(37,171,225,.05);border:1px solid rgba(37,171,225,.15);border-radius:9px;padding:10px 13px;margin-bottom:12px;font-size:12px;color:#0e4f72;line-height:1.6;">
                        <i class="bi bi-info-circle-fill" style="color:#25ABE1;margin-right:5px;"></i>
                        This icon appears in <strong>browser tabs</strong>, bookmarks, and <strong>Google search results</strong> as your site icon.
                    </div>
                    <?php $fav = $settings['favicon_image'] ?? ''; if (!empty($fav)): ?>
                    <div style="display:flex;align-items:center;gap:12px;padding:11px 14px;background:#f8fafc;border:1px solid var(--bdr);border-radius:9px;margin-bottom:10px;flex-wrap:wrap;">
                        <div style="width:40px;height:40px;background:#fff;border:1px solid var(--bdr);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <img src="<?= htmlspecialchars($fav) ?>" alt="Favicon" style="width:28px;height:28px;object-fit:contain;">
                        </div>
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:11px;color:#6c757d;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($fav) ?></div>
                        </div>
                        <button type="submit" name="delete_favicon" value="1" class="bsm bd" style="flex-shrink:0;">
                            <i class="bi bi-trash3"></i> Remove
                        </button>
                    </div>
                    <?php endif; ?>
                    <input type="file" name="favicon_file" class="sfi" accept=".png,.jpg,.jpeg,.gif,.svg,.webp,.ico">
                </div>
                
                <div style="margin-top:18px;">
                    <button type="submit" class="btn-ys"><i class="bi bi-save-fill"></i> Save General Settings</button>
                </div>
            </div>
        </div>
        </form> </div>

    <div class="right-col">
        <div class="sc" style="margin-bottom:0;">
            <div class="sc-h"><h3><i class="bi bi-type"></i> Website Font Family</h3></div>
            <div class="sc-b" style="padding-bottom:12px; padding-top:12px;">
                <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Noto+Serif+Armenian:wght@400;700&display=swap" rel="stylesheet">
                <?php foreach (['Poppins' => ["'Poppins',sans-serif",'Default','#25ABE1','#e8f6fd'],'Noto Serif Armenian' => ["'Noto Serif Armenian',serif",'Serif','#6c757d','#f0f0f0']] as $fn => [$ff,$badge,$bc,$bbg]): ?>
                <label style="display:block;cursor:pointer;padding:10px 14px;border-radius:11px;margin-bottom:8px;border:2px solid <?= $s('site_font','Poppins') === $fn ? 'var(--sy)' : 'var(--bdr)' ?>;background:<?= $s('site_font','Poppins') === $fn ? 'rgba(251,165,4,0.05)' : '#fff' ?>;">
                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:4px;">
                        <input type="radio" name="site_font" value="<?= $fn ?>" form="form-general" <?= $s('site_font','Poppins') === $fn ? 'checked' : '' ?> style="accent-color:var(--sy);width:15px;height:15px;">
                        <strong><?= $fn ?></strong>
                        <span style="font-size:10px;background:<?= $bbg ?>;color:<?= $bc ?>;padding:2px 7px;border-radius:50px;font-weight:700;"><?= $badge ?></span>
                    </div>
                    <div style="font-family:<?= $ff ?>;font-size:15px;font-weight:700;color:var(--sn);">AaBbCc 1234</div>
                </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="sc" style="margin-bottom:0;">
            <div class="sc-h">
                <h3><i class="bi bi-hdd-network" style="color:var(--sy);"></i> Cache Management</h3>
            </div>
            <div class="sc-b">
                
                <div class="cache-row-card">
                    <div class="cache-info-box">
                        <div class="cache-row-title"><i class="bi bi-file-earmark-code" style="color:var(--sb);"></i> Page Cache</div>
                        <div class="cache-row-desc">Clear cached pages and content</div>
                    </div>
                    <form method="POST" style="margin:0;">
                        <input type="hidden" name="tab" value="clear_cache">
                        <input type="hidden" name="cache_type" value="page">
                        <button type="button" class="btn-ys be" style="background:#fff; border:1.5px solid rgba(37,171,225,0.3); color:#25ABE1; font-size:12px; padding:7px 12px; box-shadow:none; white-space:nowrap;"
                            data-confirm-btn data-title="Clear Page Cache" data-msg="Are you sure you want to completely delete all cached page files from the server?" data-type="info" data-icon="bi bi-file-earmark-code" data-label="Clear Page Cache" data-label-icon="bi-eraser-fill">
                            <i class="bi bi-eraser-fill"></i> Clear Page Cache
                        </button>
                    </form>
                </div>

                <div class="cache-row-card">
                    <div class="cache-info-box">
                        <div class="cache-row-title"><i class="bi bi-image" style="color:var(--sy);"></i> Image Cache</div>
                        <div class="cache-row-desc">Clear cached images and media</div>
                    </div>
                    <form method="POST" style="margin:0;">
                        <input type="hidden" name="tab" value="clear_cache">
                        <input type="hidden" name="cache_type" value="image">
                        <button type="button" class="btn-ys" style="background:#fff; border:1.5px solid rgba(251,165,4,0.3); color:var(--syd); font-size:12px; padding:7px 12px; box-shadow:none; white-space:nowrap;"
                            data-confirm-btn data-title="Clear Image Cache" data-msg="Are you sure you want to delete all temporary image files and generated thumbnails?" data-type="warning" data-icon="bi bi-image" data-label="Clear Image Cache" data-label-icon="bi-eraser-fill">
                            <i class="bi bi-eraser-fill"></i> Clear Image Cache
                        </button>
                    </form>
                </div>

                <div class="cache-row-card">
                    <div class="cache-info-box">
                        <div class="cache-row-title"><i class="bi bi-database" style="color:var(--sg);"></i> Database Cache</div>
                        <div class="cache-row-desc">Clear database query cache</div>
                    </div>
                    <form method="POST" style="margin:0;">
                        <input type="hidden" name="tab" value="clear_cache">
                        <input type="hidden" name="cache_type" value="db">
                        <button type="button" class="btn-ys" style="background:#fff; border:1.5px solid rgba(34,197,94,0.3); color:var(--sg); font-size:12px; padding:7px 12px; box-shadow:none; white-space:nowrap;"
                            data-confirm-btn data-title="Clear DB Cache" data-msg="Are you sure you want to flush database queries and refresh table caches?" data-type="success" data-icon="bi bi-database" data-label="Clear DB Cache" data-label-icon="bi-eraser-fill">
                            <i class="bi bi-eraser-fill"></i> Clear DB Cache
                        </button>
                    </form>
                </div>

                <div class="cache-row-card" style="background:#fff5f5; border-color:#fecaca;">
                    <div class="cache-info-box">
                        <div class="cache-row-title" style="color:#ef4444;"><i class="bi bi-lightning-charge-fill"></i> All Cache</div>
                        <div class="cache-row-desc">Clear all cached data safely</div>
                    </div>
                    <form method="POST" style="margin:0;">
                        <input type="hidden" name="tab" value="clear_cache">
                        <input type="hidden" name="cache_type" value="all">
                        <button type="button" class="btn-ys bd" style="font-size:12px; padding:7px 12px; white-space:nowrap;"
                            data-confirm-btn data-title="Clear All Caches" data-msg="Are you sure you want to completely clear ALL caches (Pages, Images, DB)? This action will permanently remove temporary files." data-type="danger" data-icon="bi bi-lightning-charge-fill" data-label="Clear All Cache" data-label-icon="bi-trash3-fill">
                            <i class="bi bi-trash3-fill"></i> Clear All Cache
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div> </div> <div class="sc" style="margin-top:24px;">
    <div class="sc-h">
        <h3><i class="bi bi-code-slash"></i> Custom Code — Dashboard Header</h3>
        <button class="btn-ys bsm by" onclick="openCC('admin_header')">
            <i class="bi bi-plus-lg"></i> Add New Custom Code
        </button>
    </div>
    <div style="padding:10px 18px 11px;background:rgba(37,171,225,.04);border-bottom:1px solid var(--bdr);font-size:12px;color:#4b6580;line-height:1.6;">
        <i class="bi bi-info-circle" style="color:#25ABE1;margin-right:4px;"></i>
        Code injected here appears inside the <code style="background:#e8f6fd;padding:1px 5px;border-radius:4px;color:#0e4f72;">&lt;head&gt;</code>
        of the <strong>Admin Dashboard</strong>. Use for analytics, custom CSS, or tracking scripts.
    </div>
    <div class="sc-b" style="padding:0;">
        <?php if (empty($adminHeaderCodes)): ?>
        <div style="padding:28px 20px;text-align:center;color:#8a94a6;">
            <i class="bi bi-code-slash" style="font-size:28px;opacity:0.28;display:block;margin-bottom:8px;"></i>
            <div style="font-size:13px;font-weight:600;">No dashboard header codes yet.</div>
            <div style="font-size:12px;margin-top:4px;">Click <strong>Add New Custom Code</strong> to inject scripts into the admin panel head.</div>
        </div>
        <?php else: ?>
        <div class="st-scroll">
        <table class="st">
            <thead>
                <tr>
                    <th style="width:40px">#</th>
                    <th>Title</th>
                    <th style="width:90px">Type</th>
                    <th style="width:110px">Status</th>
                    <th style="width:110px">Date</th>
                    <th style="width:140px">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($adminHeaderCodes as $i => $cc): ?>
            <tr>
                <td style="color:#8a94a6;font-size:12px;"><?= $i + 1 ?></td>
                <td style="font-weight:700;"><?= htmlspecialchars($cc['title']) ?></td>
                <td>
                    <span style="background:rgba(37,171,225,.1);color:#25ABE1;padding:3px 10px;border-radius:50px;font-size:11px;font-weight:700;">
                        <?= strtoupper($cc['type']) ?>
                    </span>
                </td>
                <td>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="tab" value="custom_code_toggle">
                        <input type="hidden" name="code_id" value="<?= $cc['id'] ?>">
                        <input type="hidden" name="location" value="admin_header">
                        <button type="submit" class="bsm <?= $cc['is_active'] ? 'tog-on' : 'tog-off' ?>">
                            <i class="bi bi-<?= $cc['is_active'] ? 'check-circle-fill' : 'x-circle-fill' ?>"></i>
                            <?= $cc['is_active'] ? 'Active' : 'Inactive' ?>
                        </button>
                    </form>
                </td>
                <td style="font-size:12px;color:#8a94a6;"><?= date('M j, Y', strtotime($cc['created_at'])) ?></td>
                <td style="white-space:nowrap;">
                    <button class="bsm be"
                        onclick="editCC('admin_header',<?= $cc['id'] ?>,<?= htmlspecialchars(json_encode($cc['title'])) ?>,<?= htmlspecialchars(json_encode($cc['type'])) ?>,<?= htmlspecialchars(json_encode($cc['code'])) ?>,<?= $cc['is_active'] ?>)">
                        <i class="bi bi-pencil-fill"></i>
                    </button>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="tab" value="custom_code_delete">
                        <input type="hidden" name="code_id" value="<?= $cc['id'] ?>">
                        <input type="hidden" name="location" value="admin_header">
                        <button type="button" class="bsm bd"
                            data-confirm-btn
                            data-title="Delete Dashboard Header Code"
                            data-msg="Delete this dashboard header code? This cannot be undone."
                            data-type="danger"
                            data-icon="bi bi-trash3-fill"
                            data-label="Delete"
                            data-label-icon="bi-trash3-fill"
                            title="Delete">
                            <i class="bi bi-trash3-fill"></i> Delete
                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div><?php endif; ?>
    </div>
</div>

<?php endif; ?>


<?php if ($activeTab === 'navbar'): ?>
<form method="POST"><input type="hidden" name="tab" value="navbar">

<div id="prevBar" class="prev-bar-wrapper" style="background:<?= $s('nav_bg_color','#0e4f72') ?>;">
    
    <!-- Left: Dynamic Logo & Text -->
    <div class="prev-brand">
        <?php
        $lType = $settings['logo_type'] ?? 'text';
        $lImg  = $settings['logo_image'] ?? '';
        $lTxt  = $settings['logo_text'] ?? 'Tools';
        ?>
        <?php if($lType === 'image' || $lType === 'both'): ?>
            <?php if(!empty($lImg)): ?>
                <img src="<?= htmlspecialchars($lImg) ?>" style="max-height:26px; object-fit:contain;" alt="Logo">
            <?php else: ?>
                <div style="width:26px;height:26px;background:rgba(255,255,255,0.2);border-radius:4px;display:flex;align-items:center;justify-content:center;font-size:9px;color:#fff;font-weight:bold;">IMG</div>
            <?php endif; ?>
        <?php endif; ?>
        <?php if($lType === 'text' || $lType === 'both'): ?>
            <span id="prevLogoText" style="color:<?= $s('nav_text_color','#fff') ?>;font-size:17px;font-weight:800;"><?= htmlspecialchars($lTxt) ?></span>
        <?php endif; ?>
    </div>

    <!-- Center: Menus -->
    <div class="prev-links">
        <?php foreach (['Home','About','Tools','Contact'] as $mi): ?>
        <span class="pvl" style="color:<?= $s('nav_text_color','#fff') ?>;font-size:<?= $s('nav_font_size','15') ?>px;font-weight:<?= $s('nav_font_weight','600') ?>;"><?= $mi ?></span>
        <?php endforeach; ?>
        
        <!-- Dropdown Area (Hover Bridge Fix) -->
        <span class="pvl-dd" style="color:<?= $s('nav_text_color','#fff') ?>;font-size:<?= $s('nav_font_size','15') ?>px;cursor:pointer;position:relative;padding-bottom:10px;margin-bottom:-10px;" id="prevDdTrigger">
            More <i class="bi <?= $s('nav_arrow_icon', 'bi-chevron-down') ?>" id="prevArrowIco" style="font-size:11px;"></i>
            
            <div id="prevDd" style="display:none;position:absolute;top:100%;left:50%;transform:translateX(-50%);padding-top:10px;z-index:999;min-width:140px;text-align:left;">
                <div id="prevDdBg" style="background:<?= $s('nav_dropdown_bg','#ffffff') ?>;color:<?= $s('nav_dropdown_text','#1a1a2e') ?>;border-radius:10px;padding:8px 0;box-shadow:0 8px 24px rgba(0,0,0,0.15);">
                    <span style="display:block;padding:8px 16px;font-size:13px;transition:all 0.2s;cursor:pointer;" id="prevDdItem">Option Example</span>
                </div>
            </div>
        </span>
    </div>

    <!-- Right: Button -->
    <div class="prev-action">
        <a href="#" onclick="return false;" id="prevBtn"
           style="background:<?= $s('nav_btn_color','#FBA504') ?>;color:<?= $s('nav_btn_text_color','#fff') ?>;padding:8px 18px;border-radius:8px;font-size:13px;font-weight:700;text-decoration:none;display:inline-block;">
           <?= $s('nav_btn_text','Dashboard') ?>
        </a>
    </div>

</div>
<p style="font-size:11px;color:#6c757d;text-align:center;margin-top:-6px;margin-bottom:18px;">↑ Live preview updates as you type</p>

<div class="sg2">

<div class="sc">
    <div class="sc-h"><h3><i class="bi bi-menu-app"></i> Main Menu Settings</h3></div>
    <div class="sc-b">
        <div class="sg2">
            <?php $navF = ['nav_bg_color'=>['Navbar Background','#0e4f72'],'nav_text_color'=>['Menu Text Color','#ffffff'],'nav_hover_color'=>['Hover Color','#25ABE1']];
            foreach ($navF as $fk => [$fl, $fd]): ?>
            <div class="sfg"><label class="sfl"><?= $fl ?></label>
                <div style="display:flex;gap:7px;align-items:center;">
                    <input type="color" name="<?= $fk ?>" class="sfi" style="width:44px;height:38px;padding:3px;" value="<?= $s($fk,$fd) ?>" oninput="sT(this);uP()">
                    <input type="text" class="sfi txt_<?= $fk ?>" value="<?= $s($fk,$fd) ?>" oninput="sC(this,'<?= $fk ?>');uP()">
                </div>
            </div>
            <?php endforeach; ?>
            <div class="sfg"><label class="sfl">Font Size (px)</label>
                <input type="number" name="nav_font_size" class="sfi" value="<?= $s('nav_font_size','15') ?>" min="10" max="24" oninput="uP()">
            </div>
            <div class="sfg"><label class="sfl">Font Weight</label>
                <select name="nav_font_weight" class="sfs" onchange="uP()">
                    <?php foreach (['400'=>'Regular','500'=>'Medium','600'=>'Semi Bold','700'=>'Bold','800'=>'Extra Bold'] as $v => $l): ?>
                    <option value="<?= $v ?>" <?= $s('nav_font_weight','600') === $v ? 'selected' : '' ?>><?= $l ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="sfg" style="grid-column:1/-1"><label class="sfl">Dropdown Arrow Icon</label>
                <select name="nav_arrow_icon" class="sfs">
                    <?php foreach (['bi-chevron-down'=>'Chevron ▾','bi-caret-down-fill'=>'Caret ▼','bi-arrow-down-short'=>'Arrow ↓','bi-plus'=>'Plus +'] as $v => $l): ?>
                    <option value="<?= $v ?>" <?= $s('nav_arrow_icon','bi-chevron-down') === $v ? 'selected' : '' ?>><?= $l ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>
</div>

<div style="display:flex;flex-direction:column;gap:14px;">

    <div class="sc">
        <div class="sc-h"><h3><i class="bi bi-list-ul"></i> Dropdown Settings</h3></div>
        <div class="sc-b">
            <?php $ddF = [
                'nav_dropdown_bg'         => ['Background','#ffffff'],
                'nav_dropdown_text'       => ['Text Color','#1a1a2e'],
                'nav_dropdown_hover_bg'   => ['Hover Background','#f0f8ff'],
                'nav_dropdown_hover_text' => ['Hover Text Color','#25ABE1'],
            ];
            foreach ($ddF as $fk => [$fl, $fd]): ?>
            <div class="sfg"><label class="sfl"><?= $fl ?></label>
                <div style="display:flex;gap:7px;align-items:center;">
                    <input type="color" name="<?= $fk ?>" class="sfi" style="width:44px;height:38px;padding:3px;" value="<?= $s($fk,$fd) ?>" oninput="sT(this);uPDD()">
                    <input type="text" class="sfi txt_<?= $fk ?>" value="<?= $s($fk,$fd) ?>" oninput="sC(this,'<?= $fk ?>');uPDD()">
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="sc">
        <div class="sc-h"><h3><i class="bi bi-square"></i> Dashboard Button</h3></div>
        <div class="sc-b">
            <div class="sfg"><label class="sfl">Button Text</label>
                <input type="text" name="nav_btn_text" class="sfi" value="<?= $s('nav_btn_text','Dashboard') ?>" oninput="uP()">
            </div>
            <div class="sg2">
                <?php $btnF = [
                    'nav_btn_color'      => ['Background','#FBA504'],
                    'nav_btn_text_color' => ['Text Color','#ffffff'],
                    'nav_btn_hover_bg'   => ['Hover Background','#e8940a'],
                    'nav_btn_hover_text' => ['Hover Text Color','#ffffff'],
                ];
                foreach ($btnF as $fk => [$fl, $fd]): ?>
                <div class="sfg"><label class="sfl"><?= $fl ?></label>
                    <div style="display:flex;gap:7px;align-items:center;">
                        <input type="color" name="<?= $fk ?>" class="sfi" style="width:44px;height:38px;padding:3px;" value="<?= $s($fk,$fd) ?>" oninput="sT(this);uP()">
                        <input type="text" class="sfi txt_<?= $fk ?>" value="<?= $s($fk,$fd) ?>" oninput="sC(this,'<?= $fk ?>');uP()">
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="sfg"><label class="sfl">Button Size</label>
                <select name="nav_btn_size" class="sfs">
                    <?php foreach (['sm'=>'Small','md'=>'Medium','lg'=>'Large'] as $v => $l): ?>
                    <option value="<?= $v ?>" <?= $s('nav_btn_size','md') === $v ? 'selected' : '' ?>><?= $l ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>

</div></div><div style="margin-top:18px;margin-bottom:24px;">
    <button type="submit" class="btn-ys"><i class="bi bi-save-fill"></i> Save Header Settings</button>
</div>
</form>

<div class="sc">
    <div class="sc-h">
        <h3><i class="bi bi-code-slash"></i> Custom Code — Header</h3>
        <button class="btn-ys bsm by" onclick="openCC('header')"><i class="bi bi-plus-lg"></i> Add New Custom Code</button>
    </div>
    <div class="sc-b" style="padding:0;">
        <?php if (empty($headerCodes)): ?>
        <div style="padding:28px;text-align:center;color:#8a94a6;">
            <i class="bi bi-code-slash" style="font-size:28px;opacity:0.3;display:block;margin-bottom:8px;"></i>
            No custom header codes yet.
        </div>
        <?php else: ?>
        <div class="st-scroll"><table class="st"><thead><tr><th style="width:40px">#</th><th>Title</th><th style="width:90px">Type</th><th style="width:110px">Status</th><th style="width:100px">Date</th><th style="width:130px">Actions</th></tr></thead><tbody>
        <?php foreach ($headerCodes as $i => $cc): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td style="font-weight:700;"><?= htmlspecialchars($cc['title']) ?></td>
            <td><span style="background:rgba(37,171,225,0.1);color:#25ABE1;padding:3px 10px;border-radius:50px;font-size:11px;font-weight:700;"><?= strtoupper($cc['type']) ?></span></td>
            <td><form method="POST" style="display:inline;"><input type="hidden" name="tab" value="custom_code_toggle"><input type="hidden" name="code_id" value="<?= $cc['id'] ?>"><input type="hidden" name="location" value="header"><button type="submit" class="bsm <?= $cc['is_active'] ? 'tog-on' : 'tog-off' ?>"><i class="bi bi-<?= $cc['is_active'] ? 'check-circle-fill' : 'x-circle-fill' ?>"></i> <?= $cc['is_active'] ? 'Active' : 'Inactive' ?></button></form></td>
            <td style="font-size:12px;color:#8a94a6;"><?= date('M j, Y', strtotime($cc['created_at'])) ?></td>
            <td>
                <button class="bsm be" onclick="editCC('header',<?= $cc['id'] ?>,<?= htmlspecialchars(json_encode($cc['title'])) ?>,<?= htmlspecialchars(json_encode($cc['type'])) ?>,<?= htmlspecialchars(json_encode($cc['code'])) ?>,<?= $cc['is_active'] ?>)"><i class="bi bi-pencil-fill"></i></button>
                <form method="POST" style="display:inline;"><input type="hidden" name="tab" value="custom_code_delete"><input type="hidden" name="code_id" value="<?= $cc['id'] ?>"><input type="hidden" name="location" value="header"><button type="button" class="bsm bd"
    data-confirm-btn
    data-title="Delete Header Code"
    data-msg="Are you sure you want to delete this header code snippet? This action cannot be undone."
    data-type="danger"
    data-icon="bi bi-trash3-fill"
    data-label="Delete"
    data-label-icon="bi-trash3-fill"
    title="Delete"><i class="bi bi-trash3-fill"></i> Delete</button></form>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody></table>
        </div><?php endif; ?>
    </div>
</div>

<script>
function gV(n) { var e = document.querySelector('[name="'+n+'"]'); return e ? e.value : ''; }
function sT(p) { var t = document.querySelector('.txt_' + p.name); if (t) t.value = p.value; }
function sC(t, n) { var p = document.querySelector('[name="'+n+'"]'); if (p && /^#[0-9a-fA-F]{6}$/.test(t.value)) p.value = t.value; }

function uP() {
    var bar = document.getElementById('prevBar'); if (!bar) return;
    bar.style.background = gV('nav_bg_color');
    var tc = gV('nav_text_color'), fs = gV('nav_font_size') + 'px', fw = gV('nav_font_weight');
    
    // Update menu items
    bar.querySelectorAll('.pvl, .pvl-dd').forEach(function(e) { 
        e.style.color = tc; 
        e.style.fontSize = fs; 
        e.style.fontWeight = fw; 
    });
    
    // Update logo text dynamically in preview
    var logo = document.getElementById('prevLogoText'); 
    if (logo) {
        logo.style.color = tc;
    }
    
    // Update Button
    var btn = document.getElementById('prevBtn');
    if (btn) {
        btn.style.background = gV('nav_btn_color');
        btn.style.color = gV('nav_btn_text_color');
        btn.textContent = gV('nav_btn_text') || 'Dashboard';
    }
    
    // Update Dropdown arrow
    var arrow = document.getElementById('prevArrowIco');
    if (arrow) {
        arrow.className = 'bi ' + (gV('nav_arrow_icon') || 'bi-chevron-down');
    }
}

function uPDD() {
    var ddBg = document.getElementById('prevDdBg'); if (!ddBg) return;
    ddBg.style.background = gV('nav_dropdown_bg');
    ddBg.style.color = gV('nav_dropdown_text');
}

// Dropdown preview hover with smooth transparent bridge fix
var ddTrigger = document.getElementById('prevDdTrigger');
if (ddTrigger) {
    let hoverTimeout;
    
    ddTrigger.addEventListener('mouseenter', function() { 
        clearTimeout(hoverTimeout);
        document.getElementById('prevDd').style.display = 'block'; 
        uPDD(); 
    });
    
    ddTrigger.addEventListener('mouseleave', function() { 
        hoverTimeout = setTimeout(() => {
            document.getElementById('prevDd').style.display = 'none'; 
        }, 150); // slight delay prevents flickering
    });
    
    var ddItem = document.getElementById('prevDdItem');
    if (ddItem) {
        ddItem.addEventListener('mouseenter', function() { 
            this.style.background = gV('nav_dropdown_hover_bg'); 
            this.style.color = gV('nav_dropdown_hover_text'); 
        });
        ddItem.addEventListener('mouseleave', function() { 
            this.style.background = 'transparent'; 
            this.style.color = gV('nav_dropdown_text'); 
        });
    }
}
</script>
<?php endif; ?>


<?php if ($activeTab === 'footer'): ?>

<div class="sg2" style="margin-bottom:18px;align-items:start;">
    <div class="sc">
        <div class="sc-h"><h3><i class="bi bi-layout-text-window"></i> Footer Content</h3></div>
        <form method="POST"><input type="hidden" name="tab" value="footer">
        <div class="sc-b">
            <div class="sfg">
                <label class="sfl">Footer About Text</label>
                <textarea name="footer_about" class="sft" rows="3"><?= $s('footer_about') ?></textarea>
            </div>
            <div class="sfg">
                <label class="sfl">Copyright Text</label>
                <input type="text" name="footer_copyright" class="sfi" value="<?= $s('footer_copyright','All rights reserved.') ?>">
                <div class="sh">&copy; symbol is added automatically.</div>
            </div>
            <div class="sfg">
                <label class="sfl">Contact Email</label>
                <input type="email" name="footer_email" class="sfi" value="<?= $s('footer_email') ?>" placeholder="support@example.com">
            </div>
            <div style="margin-top:16px;">
                <button type="submit" class="btn-ys"><i class="bi bi-save-fill"></i> Save Footer Settings</button>
            </div>
        </div>
        </form>
    </div>

    <div class="sc" style="height:100%;">
        <div class="sc-h">
            <h3><i class="bi bi-code-slash"></i> Custom Code — Footer</h3>
            <button class="bsm by" onclick="openCC('footer')"><i class="bi bi-plus-lg"></i> Add New</button>
        </div>
        <div class="sc-b" style="padding:0;">
            <?php if (empty($footerCodes)): ?>
            <div style="padding:22px;text-align:center;color:#8a94a6;font-size:13px;">No custom footer codes yet.</div>
            <?php else: ?>
            <div class="st-scroll"><table class="st"><thead><tr><th>Title</th><th style="width:90px">Type</th><th style="width:110px">Status</th><th style="width:130px">Actions</th></tr></thead><tbody>
            <?php foreach ($footerCodes as $cc): ?>
            <tr>
                <td style="font-weight:700;"><?= htmlspecialchars($cc['title']) ?></td>
                <td><span style="background:rgba(34,197,94,0.1);color:#22c55e;padding:3px 10px;border-radius:50px;font-size:11px;font-weight:700;"><?= strtoupper($cc['type']) ?></span></td>
                <td><form method="POST" style="display:inline;"><input type="hidden" name="tab" value="custom_code_toggle"><input type="hidden" name="code_id" value="<?= $cc['id'] ?>"><input type="hidden" name="location" value="footer"><button type="submit" class="bsm <?= $cc['is_active'] ? 'tog-on' : 'tog-off' ?>"><i class="bi bi-<?= $cc['is_active'] ? 'check-circle-fill' : 'x-circle-fill' ?>"></i> <?= $cc['is_active'] ? 'Active' : 'Inactive' ?></button></form></td>
                <td>
                    <button class="bsm be" onclick="editCC('footer',<?= $cc['id'] ?>,<?= htmlspecialchars(json_encode($cc['title'])) ?>,<?= htmlspecialchars(json_encode($cc['type'])) ?>,<?= htmlspecialchars(json_encode($cc['code'])) ?>,<?= $cc['is_active'] ?>)"><i class="bi bi-pencil-fill"></i></button>
                    <form method="POST" style="display:inline;"><input type="hidden" name="tab" value="custom_code_delete"><input type="hidden" name="code_id" value="<?= $cc['id'] ?>"><input type="hidden" name="location" value="footer"><button type="button" class="bsm bd"
    data-confirm-btn
    data-title="Delete Footer Code"
    data-msg="Are you sure you want to delete this footer code snippet? This action cannot be undone."
    data-type="danger"
    data-icon="bi bi-trash3-fill"
    data-label="Delete"
    data-label-icon="bi-trash3-fill"
    title="Delete"><i class="bi bi-trash3-fill"></i> Delete</button></form>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody></table>
        </div><?php endif; ?>
        </div>
    </div>
</div>

<div class="sg2">
    <div class="sc">
        <div class="sc-h">
            <h3><i class="bi bi-link-45deg"></i> Quick Links</h3>
            <button class="btn-ys bsm by" onclick="document.getElementById('qlAddM').classList.add('open')">
                <i class="bi bi-plus-lg"></i> Add New Quick Link
            </button>
        </div>
        <div class="sc-b" style="padding:0;">
            <?php if (empty($quicklinksList)): ?>
            <div style="padding:22px;text-align:center;color:#8a94a6;font-size:13px;">
                <i class="bi bi-link-45deg" style="font-size:24px;opacity:0.3;display:block;margin-bottom:8px;"></i>
                No quick links yet. Click "Add New Quick Link" to start.
            </div>
            <?php else: ?>
            <div class="st-scroll"><table class="st"><thead><tr><th style="width:40px">#</th><th>Label</th><th>URL</th><th style="width:130px">Actions</th></tr></thead><tbody>
            <?php foreach ($quicklinksList as $i => $ql): ?>
            <tr>
                <td style="color:#8a94a6;font-size:12px;"><?= $i + 1 ?></td>
                <td style="font-weight:700;"><?= htmlspecialchars($ql['link_label']) ?></td>
                <td style="font-size:12px;color:#6c757d;max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($ql['link_url']) ?></td>
                <td style="white-space:nowrap;">
                    <button class="bsm be" onclick="openQLE(<?= $ql['id'] ?>,<?= htmlspecialchars(json_encode($ql['link_label'])) ?>,<?= htmlspecialchars(json_encode($ql['link_url'])) ?>)">
                        <i class="bi bi-pencil-fill"></i>
                    </button>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="tab" value="ql_delete">
                        <input type="hidden" name="ql_id" value="<?= $ql['id'] ?>">
                        <button type="button" class="bsm bd"
    data-confirm-btn
    data-title="Delete Quick Link"
    data-msg="Are you sure you want to remove this quick link from the footer?"
    data-type="danger"
    data-icon="bi bi-link-45deg"
    data-label="Delete"
    data-label-icon="bi-trash3-fill"
    title="Delete"><i class="bi bi-trash3-fill"></i> Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody></table>
        </div><?php endif; ?>
        </div>
    </div>

    <div class="sc">
        <div class="sc-h">
            <h3><i class="bi bi-tools"></i> Our Tools</h3>
            <button class="btn-ys bsm by" onclick="document.getElementById('ftAddM').classList.add('open')">
                <i class="bi bi-plus-lg"></i> Add New Tool
            </button>
        </div>
        <div class="sc-b" style="padding:0;">
            <?php if (empty($footerToolsList)): ?>
            <div style="padding:22px;text-align:center;color:#8a94a6;font-size:13px;">
                <i class="bi bi-tools" style="font-size:24px;opacity:0.3;display:block;margin-bottom:8px;"></i>
                No tools added yet.
            </div>
            <?php else: ?>
            <div class="st-scroll"><table class="st"><thead><tr><th style="width:40px">#</th><th>Tool Name</th><th>URL</th><th style="width:130px">Actions</th></tr></thead><tbody>
            <?php foreach ($footerToolsList as $i => $ft): ?>
            <tr>
                <td style="color:#8a94a6;font-size:12px;"><?= $i + 1 ?></td>
                <td style="font-weight:700;"><?= htmlspecialchars($ft['tool_name']) ?></td>
                <td style="font-size:12px;color:#6c757d;max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($ft['tool_url']) ?></td>
                <td style="white-space:nowrap;">
                    <button class="bsm be" onclick="openFTE(<?= $ft['id'] ?>,<?= htmlspecialchars(json_encode($ft['tool_name'])) ?>,<?= htmlspecialchars(json_encode($ft['tool_url'])) ?>)">
                        <i class="bi bi-pencil-fill"></i>
                    </button>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="tab" value="footer_tool_delete">
                        <input type="hidden" name="tool_id" value="<?= $ft['id'] ?>">
                        <button type="button" class="bsm bd"
    data-confirm-btn
    data-title="Delete Tool"
    data-msg="Are you sure you want to remove this tool from the footer?"
    data-type="danger"
    data-icon="bi bi-tools"
    data-label="Delete"
    data-label-icon="bi-trash3-fill"
    title="Delete"><i class="bi bi-trash3-fill"></i> Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody></table>
        </div><?php endif; ?>
        </div>
    </div>
</div>

<div id="qlAddM" class="smo"><div class="smd" style="max-width:460px;">
    <div class="smh"><h3><i class="bi bi-link-45deg"></i> Add Quick Link</h3><button class="smc" onclick="document.getElementById('qlAddM').classList.remove('open')">&times;</button></div>
    <form method="POST"><input type="hidden" name="tab" value="ql_add">
    <div class="smb">
        <div class="sfg"><label class="sfl">Label</label><input type="text" name="link_label" class="sfi" placeholder="e.g. About Us" required></div>
        <div class="sfg"><label class="sfl">URL</label><input type="text" name="link_url" class="sfi" placeholder="/about" required></div>
    </div>
    <div class="smf">
        <button type="button" onclick="document.getElementById('qlAddM').classList.remove('open')" style="background:#f4f7fb;color:#6c757d;padding:8px 18px;border:none;border-radius:9px;font-weight:700;cursor:pointer;">Cancel</button>
        <button type="submit" class="btn-ys"><i class="bi bi-save-fill"></i> Save Link</button>
    </div>
    </form>
</div></div>

<div id="qlEditM" class="smo"><div class="smd" style="max-width:460px;">
    <div class="smh"><h3><i class="bi bi-pencil-fill"></i> Edit Quick Link</h3><button class="smc" onclick="document.getElementById('qlEditM').classList.remove('open')">&times;</button></div>
    <form method="POST"><input type="hidden" name="tab" value="ql_edit"><input type="hidden" name="ql_id" id="qle_id">
    <div class="smb">
        <div class="sfg"><label class="sfl">Label</label><input type="text" name="link_label" id="qle_label" class="sfi" required></div>
        <div class="sfg"><label class="sfl">URL</label><input type="text" name="link_url" id="qle_url" class="sfi" required></div>
    </div>
    <div class="smf">
        <button type="button" onclick="document.getElementById('qlEditM').classList.remove('open')" style="background:#f4f7fb;color:#6c757d;padding:8px 18px;border:none;border-radius:9px;font-weight:700;cursor:pointer;">Cancel</button>
        <button type="submit" class="btn-ys"><i class="bi bi-save-fill"></i> Save Changes</button>
    </div>
    </form>
</div></div>

<div id="ftAddM" class="smo"><div class="smd" style="max-width:460px;">
    <div class="smh"><h3><i class="bi bi-tools"></i> Add Our Tool</h3><button class="smc" onclick="document.getElementById('ftAddM').classList.remove('open')">&times;</button></div>
    <form method="POST"><input type="hidden" name="tab" value="footer_tool_add">
    <div class="smb">
        <div class="sfg"><label class="sfl">Tool Name</label><input type="text" name="tool_name" class="sfi" placeholder="e.g. PDF Converter" required></div>
        <div class="sfg"><label class="sfl">Tool URL</label><input type="text" name="tool_url" class="sfi" placeholder="/tools/pdf-converter" required></div>
    </div>
    <div class="smf">
        <button type="button" onclick="document.getElementById('ftAddM').classList.remove('open')" style="background:#f4f7fb;color:#6c757d;padding:8px 18px;border:none;border-radius:9px;font-weight:700;cursor:pointer;">Cancel</button>
        <button type="submit" class="btn-ys"><i class="bi bi-save-fill"></i> Save Tool</button>
    </div>
    </form>
</div></div>

<div id="ftEditM" class="smo"><div class="smd" style="max-width:460px;">
    <div class="smh"><h3><i class="bi bi-pencil-fill"></i> Edit Tool</h3><button class="smc" onclick="document.getElementById('ftEditM').classList.remove('open')">&times;</button></div>
    <form method="POST"><input type="hidden" name="tab" value="footer_tool_edit"><input type="hidden" name="tool_id" id="fte_id">
    <div class="smb">
        <div class="sfg"><label class="sfl">Tool Name</label><input type="text" name="tool_name" id="fte_name" class="sfi" required></div>
        <div class="sfg"><label class="sfl">Tool URL</label><input type="text" name="tool_url" id="fte_url" class="sfi" required></div>
    </div>
    <div class="smf">
        <button type="button" onclick="document.getElementById('ftEditM').classList.remove('open')" style="background:#f4f7fb;color:#6c757d;padding:8px 18px;border:none;border-radius:9px;font-weight:700;cursor:pointer;">Cancel</button>
        <button type="submit" class="btn-ys"><i class="bi bi-save-fill"></i> Save Changes</button>
    </div>
    </form>
</div></div>

<script>
function openQLE(id, label, url) {
    document.getElementById('qle_id').value    = id;
    document.getElementById('qle_label').value = label;
    document.getElementById('qle_url').value   = url;
    document.getElementById('qlEditM').classList.add('open');
}
function openFTE(id, name, url) {
    document.getElementById('fte_id').value   = id;
    document.getElementById('fte_name').value = name;
    document.getElementById('fte_url').value  = url;
    document.getElementById('ftEditM').classList.add('open');
}
</script>
<?php endif; ?>


<?php if ($activeTab === 'security'): ?>

<style>
/* ---- Security Guard Tab Extra Styles ---- */
.sec-grid { display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:20px; align-items:start; }
.tfa-wrap { display:flex; flex-direction:column; gap:0; }

/* 2FA Status badge */
.tfa-active-badge {
    display:flex; align-items:center; gap:14px;
    background:linear-gradient(135deg,rgba(34,197,94,0.10),rgba(34,197,94,0.05));
    border:1.5px solid rgba(34,197,94,0.35); border-radius:14px;
    padding:16px 18px; margin-bottom:18px;
}
.tfa-active-icon {
    width:48px; height:48px; border-radius:12px;
    background:rgba(34,197,94,0.15); display:flex; align-items:center;
    justify-content:center; font-size:22px; color:#22c55e; flex-shrink:0;
}
.tfa-inactive-badge {
    display:flex; align-items:center; gap:14px;
    background:linear-gradient(135deg,rgba(239,68,68,0.08),rgba(239,68,68,0.03));
    border:1.5px solid rgba(239,68,68,0.25); border-radius:14px;
    padding:16px 18px; margin-bottom:18px;
}
.tfa-inactive-icon {
    width:48px; height:48px; border-radius:12px;
    background:rgba(239,68,68,0.12); display:flex; align-items:center;
    justify-content:center; font-size:22px; color:#ef4444; flex-shrink:0;
}

/* QR code container */
.qr-container {
    background:linear-gradient(135deg,#f0f4f8,#e8f0f8);
    border:1px solid #dde6f0; border-radius:16px;
    padding:22px; text-align:center; margin-bottom:18px;
}
.qr-inner {
    background:#fff; border-radius:14px; padding:14px;
    display:inline-block; box-shadow:0 8px 28px rgba(14,79,114,0.12);
    margin-bottom:14px;
}
.qr-inner img { width:180px; height:180px; display:block; }
.qr-fallback {
    width:180px; height:180px; background:#f4f7fb; border-radius:8px;
    display:none; align-items:center; justify-content:center;
    color:#8a94a6; font-size:12px; text-align:center; padding:10px;
    box-sizing:border-box;
}

/* Secret key box */
.secret-box {
    background:#12132a; border-radius:12px; padding:14px 16px;
    margin:14px 0; display:flex; align-items:center; gap:12px;
    flex-wrap:wrap;
}
.secret-key {
    font-family:'Fira Code','Courier New',monospace;
    font-size:15px; letter-spacing:5px; color:#a9b7ff;
    font-weight:700; flex:1; word-break:break-all;
    user-select:all;
}
.copy-btn {
    display:inline-flex; align-items:center; gap:5px;
    padding:6px 14px; background:rgba(37,171,225,0.18);
    color:#25ABE1; border:1px solid rgba(37,171,225,0.3);
    border-radius:8px; font-size:12px; font-weight:700;
    cursor:pointer; transition:all 0.18s; white-space:nowrap;
    font-family:inherit;
}
.copy-btn:hover { background:rgba(37,171,225,0.28); transform:translateY(-1px); }
.copy-btn.copied { background:rgba(34,197,94,0.18); color:#22c55e; border-color:rgba(34,197,94,0.3); }

/* OTP input */
.otp-input-row { display:flex; gap:10px; align-items:center; flex-wrap:wrap; margin-top:8px; }
.otp-input {
    width:160px; padding:12px 14px; border:2.5px solid var(--bdr);
    border-radius:12px; font-size:26px; letter-spacing:10px;
    text-align:center; font-weight:800; background:#fafcff;
    color:#0e4f72; outline:none; transition:border 0.2s, box-shadow 0.2s;
    font-family:'Courier New', monospace; box-sizing:border-box;
}
.otp-input:focus {
    border-color:#FBA504; background:#fff;
    box-shadow:0 0 0 4px rgba(251,165,4,0.12);
}
.otp-input.valid { border-color:#22c55e; box-shadow:0 0 0 4px rgba(34,197,94,0.12); }

/* Steps indicator */
.tfa-steps { display:flex; gap:0; margin-bottom:18px; }
.tfa-step {
    flex:1; padding:10px 8px; text-align:center;
    background:#f4f7fb; border:1px solid #e4eaf0;
    font-size:11px; font-weight:800; color:#8a94a6;
    position:relative;
}
.tfa-step:first-child { border-radius:10px 0 0 10px; }
.tfa-step:last-child  { border-radius:0 10px 10px 0; }
.tfa-step.done { background:rgba(34,197,94,0.10); color:#22c55e; border-color:rgba(34,197,94,0.3); }
.tfa-step.active { background:rgba(251,165,4,0.10); color:#e8940a; border-color:rgba(251,165,4,0.35); }
.tfa-step-num {
    display:block; width:20px; height:20px; border-radius:50%;
    background:#e4eaf0; color:#8a94a6; font-size:10px; font-weight:900;
    line-height:20px; margin:0 auto 4px;
}
.tfa-step.done .tfa-step-num  { background:#22c55e; color:#fff; }
.tfa-step.active .tfa-step-num { background:#FBA504; color:#fff; }

/* App badges */
.app-badges { display:flex; gap:8px; flex-wrap:wrap; margin-top:10px; }
.app-badge {
    display:inline-flex; align-items:center; gap:6px;
    padding:5px 12px; background:#f4f7fb;
    border:1px solid #e4eaf0; border-radius:8px;
    font-size:11px; font-weight:700; color:#374151;
}

/* Disable 2FA btn */
.btn-danger {
    display:inline-flex; align-items:center; gap:7px; padding:9px 22px;
    background:linear-gradient(135deg,#ef4444,#dc2626); color:#fff; border:none;
    border-radius:10px; font-size:13px; font-weight:800; cursor:pointer;
    transition:all 0.22s; box-shadow:0 4px 14px rgba(239,68,68,0.3);
    font-family:inherit;
}
.btn-danger:hover { transform:translateY(-2px); box-shadow:0 8px 22px rgba(239,68,68,0.4); }

@media(max-width:900px) { .sec-grid { grid-template-columns:1fr; } }
@media(max-width:480px) { .otp-input { width:140px; font-size:22px; letter-spacing:7px; } .secret-key { font-size:12px; letter-spacing:3px; } }
</style>

<div class="sec-grid">

<form method="POST">
<input type="hidden" name="tab" value="security">
<div class="sc">
    <div class="sc-h">
        <h3><i class="bi bi-shield-check" style="color:#25ABE1;"></i> Login Security</h3>
        <span style="font-size:11px;background:rgba(37,171,225,0.1);color:#25ABE1;padding:3px 10px;border-radius:50px;font-weight:700;">Settings</span>
    </div>
    <div class="sc-b">
        <div class="sg2">
            <div class="sfg">
                <label class="sfl"><i class="bi bi-exclamation-triangle" style="color:#FBA504;margin-right:4px;"></i> Max Login Attempts</label>
                <input type="number" name="login_attempts_max" class="sfi" value="<?= $s('login_attempts_max','5') ?>" min="1" max="20">
                <div class="sh">Lockout triggered after X failed attempts.</div>
            </div>
            <div class="sfg">
                <label class="sfl"><i class="bi bi-clock" style="color:#FBA504;margin-right:4px;"></i> Lockout Duration (min)</label>
                <input type="number" name="lockout_duration" class="sfi" value="<?= $s('lockout_duration','15') ?>" min="1" max="1440">
                <div class="sh">How long IP is blocked after lockout.</div>
            </div>
            <div class="sfg">
                <label class="sfl"><i class="bi bi-hourglass-split" style="color:#25ABE1;margin-right:4px;"></i> Session Timeout (min)</label>
                <input type="number" name="session_timeout" class="sfi" value="<?= $s('session_timeout','1440') ?>" min="5" max="10080">
                <div class="sh">Auto logout after inactivity.</div>
            </div>
            <div class="sfg">
                <label class="sfl"><i class="bi bi-lock" style="color:#22c55e;margin-right:4px;"></i> Force HTTPS</label>
                <select name="force_https" class="sfs">
                    <option value="0" <?= $s('force_https','0') === '0' ? 'selected' : '' ?>>⚠ Disabled</option>
                    <option value="1" <?= $s('force_https','0') === '1' ? 'selected' : '' ?>>✓ Enabled — Redirect to HTTPS</option>
                </select>
            </div>
            <div class="sfg" style="grid-column:1/-1">
                <label class="sfl"><i class="bi bi-cone-striped" style="color:#ef4444;margin-right:4px;"></i> Maintenance Mode</label>
                <select name="maintenance_mode" class="sfs">
                    <option value="0" <?= $s('maintenance_mode','0') === '0' ? 'selected' : '' ?>>✓ Off — Site is live</option>
                    <option value="1" <?= $s('maintenance_mode','0') === '1' ? 'selected' : '' ?>>⚠ On — Show maintenance page to visitors</option>
                </select>
                <div class="sh">Admins can still access the dashboard.</div>
            </div>
        </div>
        <div style="margin-top:18px;padding-top:14px;border-top:1px solid #f0f4f8;">
            <button type="submit" class="btn-ys"><i class="bi bi-save-fill"></i> Save Security Settings</button>
        </div>
    </div>
</div>
</form>

<div class="sc tfa-wrap">
    <div class="sc-h">
        <h3><i class="bi bi-shield-lock-fill" style="color:#ef4444;"></i> Two-Factor Authentication</h3>
        <?php if ($tfa_enabled): ?>
        <span style="background:rgba(34,197,94,0.12);color:#22c55e;padding:3px 10px;border-radius:50px;font-size:11px;font-weight:800;">
            <i class="bi bi-check-circle-fill"></i> Active — Site-Wide
        </span>
        <?php else: ?>
        <span style="background:rgba(239,68,68,0.10);color:#ef4444;padding:3px 10px;border-radius:50px;font-size:11px;font-weight:800;">
            <i class="bi bi-x-circle-fill"></i> Not Active
        </span>
        <?php endif; ?>
    </div>
    <div class="sc-b">

    <?php if ($tfa_enabled): ?>
        <?php if ($is_tfa_owner): ?>
        <div class="tfa-active-badge">
            <div class="tfa-active-icon"><i class="bi bi-shield-check-fill"></i></div>
            <div>
                <div style="font-weight:900;color:#15803d;font-size:14px;margin-bottom:2px;">2FA is Active &amp; Site-Wide Protected</div>
                <div style="font-size:12px;color:#6c757d;line-height:1.5;">
                    All administrator &amp; admin accounts require a 6-digit OTP code on every login.
                </div>
            </div>
        </div>

        <div style="background:#f4f7fb;border-radius:12px;padding:14px;margin-bottom:18px;">
            <div style="font-size:12px;font-weight:800;color:var(--sn);margin-bottom:10px;">
                <i class="bi bi-info-circle" style="color:#25ABE1;margin-right:5px;"></i> Active 2FA Details
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:12px;color:#6c757d;">
                <div>
                    <span style="font-weight:700;color:#374151;">Site / Domain:</span><br>
                    <span style="background:#e8f6fd;color:#0e4f72;padding:2px 8px;border-radius:6px;font-weight:700;font-size:12px;">
                        <?= htmlspecialchars($siteDomain) ?>
                    </span>
                </div>
                <div>
                    <span style="font-weight:700;color:#374151;">Site Name:</span><br>
                    <span style="color:#25ABE1;font-weight:700;"><?= htmlspecialchars($siteName4tfa) ?></span>
                </div>
                <div>
                    <span style="font-weight:700;color:#374151;">Issuer (in App):</span><br>
                    <span style="color:#15803d;font-weight:700;"><?= htmlspecialchars($totp_issuer) ?></span>
                </div>
                <div>
                    <span style="font-weight:700;color:#374151;">Activated By:</span><br>
                    <span style="font-weight:700;color:#374151;"><?= htmlspecialchars($owner_info['name'] ?? 'Administrator') ?></span>
                    <span style="display:block;font-size:11px;color:#8a94a6;"><?= htmlspecialchars($owner_info['email'] ?? '') ?></span>
                </div>
                <div style="grid-column:1/-1;">
                    <span style="font-weight:700;color:#374151;">Works With:</span><br>
                    <div style="display:flex;flex-wrap:wrap;gap:6px;margin-top:6px;">
                        <span style="background:rgba(66,133,244,0.1);color:#4285f4;padding:3px 10px;border-radius:50px;font-size:11px;font-weight:700;">
                            <i class="bi bi-google" style="margin-right:3px;"></i>Google Authenticator
                        </span>
                        <span style="background:rgba(0,188,242,0.1);color:#00bcf2;padding:3px 10px;border-radius:50px;font-size:11px;font-weight:700;">
                            <i class="bi bi-microsoft" style="margin-right:3px;"></i>Microsoft Authenticator
                        </span>
                        <span style="background:rgba(239,68,68,0.1);color:#ef4444;padding:3px 10px;border-radius:50px;font-size:11px;font-weight:700;">
                            <i class="bi bi-shield-check" style="margin-right:3px;"></i>Authy
                        </span>
                        <span style="background:rgba(34,197,94,0.1);color:#22c55e;padding:3px 10px;border-radius:50px;font-size:11px;font-weight:700;">
                            <i class="bi bi-unlock" style="margin-right:3px;"></i>FreeOTP
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div style="background:rgba(239,68,68,0.05);border:1px solid rgba(239,68,68,0.15);border-radius:11px;padding:14px;margin-bottom:16px;">
            <div style="font-size:12px;color:#dc2626;font-weight:700;margin-bottom:5px;">
                <i class="bi bi-exclamation-triangle-fill" style="margin-right:5px;"></i> Warning
            </div>
            <div style="font-size:12px;color:#6c757d;line-height:1.6;">
                Disabling 2FA will remove OTP protection for <strong>all</strong> administrator and admin accounts.
                Only do this if you are migrating to a new authenticator device.
            </div>
        </div>

        <form method="POST">
            <input type="hidden" name="tab" value="2fa_disable">
            <button type="button"
                    style="display:inline-flex;align-items:center;gap:8px;padding:10px 22px;background:linear-gradient(135deg,#ef4444,#dc2626);color:#fff;border:none;border-radius:10px;font-size:13px;font-weight:800;cursor:pointer;box-shadow:0 4px 14px rgba(239,68,68,0.3);"
                    data-confirm-btn
    data-title="Disable Site-Wide 2FA"
    data-msg="This will remove OTP protection from ALL administrator and admin accounts immediately. Only do this if you are migrating to a new authenticator device."
    data-type="warning"
    data-icon="bi bi-shield-x"
    data-label="Yes, Disable 2FA"
    data-label-icon="bi-shield-x">
                <i class="bi bi-shield-x"></i> Disable 2FA Protection
            </button>
        </form>

        <?php else: ?>
        <div class="tfa-active-badge">
            <div class="tfa-active-icon"><i class="bi bi-shield-check-fill"></i></div>
            <div>
                <div style="font-weight:900;color:#15803d;font-size:14px;margin-bottom:2px;">2FA is Active &amp; Protected</div>
                <div style="font-size:12px;color:#6c757d;line-height:1.5;">
                    Site-wide 2FA is enabled. Your login requires a 6-digit OTP code.
                </div>
            </div>
        </div>

        <div style="background:#f4f7fb;border-radius:12px;padding:14px;margin-bottom:14px;">
            <div style="font-size:12px;font-weight:800;color:var(--sn);margin-bottom:8px;">
                <i class="bi bi-info-circle" style="color:#25ABE1;margin-right:5px;"></i> 2FA Information
            </div>
            <div style="font-size:12px;color:#6c757d;line-height:1.7;">
                <div style="margin-bottom:6px;">
                    <span style="font-weight:700;color:#374151;">Domain:</span>
                    <span style="background:#e8f6fd;color:#0e4f72;padding:2px 8px;border-radius:6px;font-weight:700;margin-left:6px;">
                        <?= htmlspecialchars($siteDomain) ?>
                    </span>
                </div>
                <div style="margin-bottom:6px;">
                    <span style="font-weight:700;color:#374151;">Site:</span>
                    <span style="color:#25ABE1;font-weight:700;margin-left:6px;"><?= htmlspecialchars($siteName4tfa) ?></span>
                </div>
                <div>
                    <span style="font-weight:700;color:#374151;">Activated By:</span>
                    <span style="font-weight:700;margin-left:6px;"><?= htmlspecialchars($owner_info['name'] ?? 'Administrator') ?></span>
                </div>
            </div>
        </div>

        <div style="background:rgba(37,171,225,0.05);border:1.5px solid rgba(37,171,225,0.2);border-radius:11px;padding:13px;">
            <div style="font-size:12px;color:#0e4f72;font-weight:700;display:flex;align-items:center;gap:7px;">
                <i class="bi bi-lock-fill" style="color:#25ABE1;font-size:14px;"></i>
                Management Restricted
            </div>
            <div style="font-size:12px;color:#6c757d;margin-top:5px;line-height:1.6;">
                Only the administrator who originally activated 2FA can manage or disable it.
                You can use this site's 2FA code to log in — use your authenticator app
                (<strong>Google Authenticator</strong>, <strong>Authy</strong>, etc.) with the
                <strong><?= htmlspecialchars($totp_issuer) ?></strong> account.
            </div>
        </div>

        <?php endif; ?>

    <?php else: ?>
        <?php if ($can_setup_2fa): ?>
        <div class="tfa-inactive-badge">
            <div class="tfa-inactive-icon"><i class="bi bi-shield-exclamation"></i></div>
            <div>
                <div style="font-weight:900;color:#dc2626;font-size:14px;margin-bottom:2px;">2FA is Not Enabled</div>
                <div style="font-size:12px;color:#6c757d;line-height:1.5;">
                    Set up Google Authenticator to protect <strong>all</strong> admin logins site-wide.
                </div>
            </div>
        </div>

        <div class="tfa-steps">
            <div class="tfa-step done"><span class="tfa-step-num"><i class="bi bi-check" style="font-size:10px;"></i></span>Install App</div>
            <div class="tfa-step active"><span class="tfa-step-num">2</span>Scan QR</div>
            <div class="tfa-step"><span class="tfa-step-num">3</span>Verify Code</div>
            <div class="tfa-step"><span class="tfa-step-num">4</span>Activated</div>
        </div>

        <div style="margin-bottom:16px;">
            <div style="font-size:12px;font-weight:800;color:var(--sn);margin-bottom:8px;">
                <i class="bi bi-phone" style="color:#25ABE1;margin-right:5px;"></i>
                Step 1: Install an Authenticator App
            </div>
            <div class="app-badges">
                <span class="app-badge"><i class="bi bi-google" style="color:#4285f4;"></i> Google Authenticator</span>
                <span class="app-badge"><i class="bi bi-microsoft" style="color:#00bcf2;"></i> Microsoft Authenticator</span>
                <span class="app-badge"><i class="bi bi-shield-check" style="color:#ef4444;"></i> Authy</span>
                <span class="app-badge"><i class="bi bi-unlock" style="color:#22c55e;"></i> FreeOTP</span>
            </div>
        </div>

        <div style="font-size:12px;font-weight:800;color:var(--sn);margin-bottom:10px;">
            <i class="bi bi-qr-code" style="color:#25ABE1;margin-right:5px;"></i>
            Step 2: Scan QR Code with Your App
        </div>
        <div class="qr-container">
            <div class="qr-inner">
                <img id="tfa_qr_img"
                     src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=<?= rawurlencode($totp_uri) ?>"
                     alt="2FA QR Code"
                     style="width:180px;height:180px;display:block;"
                     onerror="this.style.display='none';document.getElementById('qrFallback').style.display='flex';">
                <div id="qrFallback" class="qr-fallback">
                    <span>
                        <i class="bi bi-exclamation-circle" style="display:block;font-size:24px;margin-bottom:6px;color:#FBA504;"></i>
                        Could not load QR.<br>Use manual key below.
                    </span>
                </div>
            </div>
            <div style="font-size:11px;color:#8a94a6;margin-top:6px;line-height:1.7;">
                Appears in app as:<br>
                <strong style="color:#0e4f72;"><?= htmlspecialchars($totp_issuer) ?></strong><br>
                <span style="color:#25ABE1;"><?= htmlspecialchars($userEmail4tfa) ?></span>
            </div>
        </div>

        <div style="font-size:12px;font-weight:800;color:var(--sn);margin-bottom:8px;">
            <i class="bi bi-key" style="color:#FBA504;margin-right:5px;"></i>
            Or Enter Key Manually
        </div>
        <div class="secret-box">
            <span class="secret-key" id="tfa_secret_display"><?= htmlspecialchars($tfa_secret) ?></span>
            <button type="button" class="copy-btn" id="copySecretBtn" onclick="copySecret()">
                <i class="bi bi-clipboard"></i> Copy Key
            </button>
        </div>
        <div style="font-size:11px;color:#8a94a6;margin-bottom:18px;">
            <i class="bi bi-info-circle" style="margin-right:3px;"></i>
            Type: <strong>TOTP</strong> &bull; Period: <strong>30s</strong> &bull; Digits: <strong>6</strong>
        </div>

        <div style="font-size:12px;font-weight:800;color:var(--sn);margin-bottom:10px;">
            <i class="bi bi-shield-check" style="color:#22c55e;margin-right:5px;"></i>
            Step 3: Enter Code to Activate Site-Wide 2FA
        </div>
        <form method="POST" id="tfa_activate_form">
            <input type="hidden" name="tab" value="2fa_setup">
            <input type="hidden" name="tfa_secret" value="<?= htmlspecialchars($tfa_secret) ?>">
            <div style="background:#f8fafc;border:1.5px solid #e4eaf0;border-radius:12px;padding:16px;">
                <div style="font-size:12px;color:#6c757d;margin-bottom:10px;line-height:1.5;">
                    Open your authenticator app and enter the <strong>6-digit code</strong> for
                    <strong><?= htmlspecialchars($totp_issuer) ?></strong>:
                </div>
                <div class="otp-input-row">
                    <input type="text" name="tfa_otp" id="otp_field" maxlength="6" pattern="[0-9]{6}"
                           class="otp-input" placeholder="000000" autocomplete="off"
                           inputmode="numeric" oninput="onOtpInput(this)" required>
                    <button type="submit" class="btn-ys" id="activateBtn" style="padding:12px 24px;font-size:14px;">
                        <i class="bi bi-shield-check"></i> Activate 2FA
                    </button>
                </div>
                <div style="font-size:11px;color:#8a94a6;margin-top:8px;">
                    <i class="bi bi-clock" style="margin-right:3px;"></i>
                    Code refreshes every 30 seconds. Enter the current code shown in your app.
                </div>
                <?php if (!empty($_GET['tfa_error']) && $_GET['tfa_error'] !== 'noauth'): ?>
                <div style="margin-top:10px;background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.25);border-radius:9px;padding:10px 14px;font-size:12px;color:#dc2626;font-weight:700;">
                    <i class="bi bi-x-circle-fill" style="margin-right:5px;"></i>
                    Invalid OTP code. Please check your authenticator app and try again.
                </div>
                <?php endif; ?>
            </div>
        </form>

        <?php else: ?>
        <div class="tfa-inactive-badge">
            <div class="tfa-inactive-icon"><i class="bi bi-shield-exclamation"></i></div>
            <div>
                <div style="font-weight:900;color:#dc2626;font-size:14px;margin-bottom:2px;">2FA is Not Enabled</div>
                <div style="font-size:12px;color:#6c757d;line-height:1.5;">
                    Site-wide 2FA is not yet active.
                </div>
            </div>
        </div>
        <div style="background:rgba(37,171,225,0.05);border:1.5px solid rgba(37,171,225,0.2);border-radius:11px;padding:14px;margin-top:10px;">
            <div style="font-size:12px;font-weight:800;color:#0e4f72;display:flex;align-items:center;gap:7px;">
                <i class="bi bi-info-circle-fill" style="color:#25ABE1;font-size:14px;"></i>
                Setup Restricted
            </div>
            <div style="font-size:12px;color:#6c757d;margin-top:6px;line-height:1.6;">
                Only an <strong>Administrator</strong> account can set up site-wide 2FA.
                Please contact your system administrator to enable 2FA protection.
            </div>
        </div>
        <?php endif; ?>

    <?php endif; ?>
    </div>
</div>

</div><div class="sc">
    <div class="sc-h">
        <h3><i class="bi bi-clock-history"></i> Recent Security Events</h3>
        <span style="font-size:11px;color:#8a94a6;">Administrator accounts only — Login &amp; 2FA events</span>
    </div>
    <div class="sc-b" style="padding:0;">
        <?php if (empty($secEvents)): ?>
        <div style="padding:28px;text-align:center;color:#8a94a6;font-size:13px;">
            <i class="bi bi-shield" style="font-size:32px;opacity:0.3;display:block;margin-bottom:10px;"></i>
            No security events recorded yet.<br>
            <span style="font-size:12px;opacity:0.7;">Events appear when admins log in, use 2FA, or change security settings.</span>
        </div>
        <?php else: ?>
        <div style="overflow-x:auto;">
        <table class="st">
            <thead><tr>
                <th>Time</th>
                <th>User</th>
                <th>Event Type</th>
                <th>Details</th>
                <th>IP Address</th>
                <th>Status</th>
                <th>Action</th>
            </tr></thead>
            <tbody>
            <?php foreach ($secEvents as $ev):
                // Human-readable event labels
                $evLabels = [
                    'admin_login'    => 'Admin Login',
                    '2fa_login'      => '2FA Login',
                    '2fa_enabled'    => '2FA Enabled',
                    '2fa_disabled'   => '2FA Disabled',
                    '2fa_failed'     => '2FA Failed',
                    'login_security' => 'Security Settings',
                    'login_failed'   => 'Login Failed',
                ];
                $evLabel = $evLabels[$ev['event_type']] ?? ucwords(str_replace('_',' ',$ev['event_type']));
                $evColors = [
                    'admin_login'    => ['rgba(37,171,225,0.10)','#25ABE1'],
                    '2fa_login'      => ['rgba(34,197,94,0.10)','#22c55e'],
                    '2fa_enabled'    => ['rgba(34,197,94,0.10)','#22c55e'],
                    '2fa_disabled'   => ['rgba(251,165,4,0.10)','#FBA504'],
                    '2fa_failed'     => ['rgba(239,68,68,0.10)','#ef4444'],
                    'login_security' => ['rgba(37,171,225,0.10)','#25ABE1'],
                    'login_failed'   => ['rgba(239,68,68,0.10)','#ef4444'],
                ];
                [$evBg,$evTxt] = $evColors[$ev['event_type']] ?? ['#f4f7fb','#374151'];
                // Status colors
                $evStatus = strtolower($ev['status'] ?? 'ok');
                $statusBg  = ($evStatus === 'ok')      ? 'rgba(34,197,94,0.12)'     : (($evStatus === 'failed')  ? 'rgba(239,68,68,0.12)'   : 'rgba(251,165,4,0.12)');
                $statusClr = ($evStatus === 'ok')      ? '#22c55e'                  : (($evStatus === 'failed')  ? '#ef4444'                : '#FBA504');
                $statusLbl = ($evStatus === 'ok')      ? 'Success'                  : (($evStatus === 'failed')  ? 'Failed'                 : 'Warning');
            ?>
            <tr>
                <td style="font-size:12px;color:#8a94a6;white-space:nowrap;">
                    <?= date('M j, Y', strtotime($ev['created_at'])) ?><br>
                    <span style="font-size:11px;"><?= date('H:i:s', strtotime($ev['created_at'])) ?></span>
                </td>
                <td>
                    <div style="font-weight:700;font-size:13px;"><?= htmlspecialchars($ev['name'] ?? 'Unknown') ?></div>
                    <div style="font-size:11px;color:#8a94a6;"><?= htmlspecialchars($ev['email'] ?? '') ?></div>
                </td>
                <td>
                    <span style="background:<?= $evBg ?>;color:<?= $evTxt ?>;padding:4px 10px;border-radius:50px;font-size:11px;font-weight:800;white-space:nowrap;">
                        <?= htmlspecialchars($evLabel) ?>
                    </span>
                </td>
                <td style="font-size:12px;color:#6c757d;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="<?= htmlspecialchars($ev['details'] ?? '') ?>">
                    <?= htmlspecialchars($ev['details'] ?? '—') ?>
                </td>
                <td style="font-size:12px;color:#374151;font-family:'Courier New',monospace;white-space:nowrap;">
                    <?php if (!empty($ev['ip_address'])): ?>
                        <span style="background:#f4f7fb;padding:2px 8px;border-radius:6px;border:1px solid #e4eaf0;font-size:11px;">
                            <?= htmlspecialchars($ev['ip_address']) ?>
                        </span>
                    <?php else: ?>
                        <span style="color:#c4c9d4;font-size:11px;">—</span>
                    <?php endif; ?>
                </td>
                <td>
                    <span style="background:<?= $statusBg ?>;color:<?= $statusClr ?>;padding:4px 12px;border-radius:50px;font-size:11px;font-weight:800;white-space:nowrap;">
                        <?= $statusLbl ?>
                    </span>
                </td>
                <td>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="tab" value="sec_event_delete">
                        <input type="hidden" name="event_id" value="<?= (int)$ev['id'] ?>">
                        <button type="button" class="bsm bd"
    data-confirm-btn
    data-title="Delete Security Event"
    data-msg="Are you sure you want to remove this security log entry? This cannot be undone."
    data-type="danger"
    data-icon="bi bi-shield-exclamation"
    data-label="Delete"
    data-label-icon="bi-trash3-fill"
    title="Delete">
                            <i class="bi bi-trash3-fill"></i>
                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php endif; ?>


<div id="ccModal" class="smo">
<div class="smd">
    <div class="smh">
        <h3><i class="bi bi-code-slash"></i> <span id="ccMTitle">Custom Code</span></h3>
        <button class="smc" onclick="closeCC()">&times;</button>
    </div>
    <form method="POST">
        <input type="hidden" name="tab" value="custom_code_save">
        <input type="hidden" name="location" id="cc_loc" value="header">
        <input type="hidden" name="edit_id" id="cc_eid" value="0">
        <input type="hidden" name="cc_type" id="cc_type" value="html">
    <div class="smb">
        <div class="sfg">
            <label class="sfl">Title / Label</label>
            <input type="text" name="cc_title" id="cc_title" class="sfi" placeholder="e.g. Google Analytics" required>
        </div>
        <div class="sfg">
            <label class="sfl">Widget Type</label>
            <div class="stt">
                <button type="button" class="sttp act" data-t="html" onclick="selT('html')"><i class="bi bi-filetype-html"></i> HTML Widget</button>
                <button type="button" class="sttp" data-t="css_js" onclick="selT('css_js')"><i class="bi bi-filetype-js"></i> HTML + CSS + JS</button>
            </div>
        </div>
        <div class="sfg">
            <label class="sfl">Code</label>
            <div class="ced">
                <div class="ced-top">
                    <div class="ced-dot" style="background:#ff5f56;"></div>
                    <div class="ced-dot" style="background:#ffbd2e;"></div>
                    <div class="ced-dot" style="background:#27c93f;"></div>
                    <span class="ced-lang" id="edLang">HTML</span>
                </div>
                <textarea name="cc_code" id="cc_code" class="ced-ta" placeholder="" onkeydown="htab(event)"></textarea>
            </div>
            <div class="sh"><i class="bi bi-shield-check"></i> PHP tags are stripped for security. Only HTML/CSS/JS allowed.</div>
        </div>
        <div class="sfg" style="display:flex;align-items:center;gap:10px;">
            <input type="checkbox" name="is_active" id="cc_active" value="1" checked style="width:17px;height:17px;accent-color:var(--sy);cursor:pointer;">
            <label for="cc_active" style="font-size:13px;font-weight:700;color:var(--sn);cursor:pointer;">Active — inject into page</label>
        </div>
    </div>
    <div class="smf">
        <button type="button" onclick="closeCC()" style="background:#f4f7fb;color:#6c757d;padding:8px 18px;border:none;border-radius:9px;font-weight:700;cursor:pointer;">Cancel</button>
        <button type="submit" class="btn-ys"><i class="bi bi-save-fill"></i> Save Custom Code</button>
    </div>
    </form>
</div>
</div>

<script>
// ============================================================
// SHARED JS — Settings Page
// No browser popups / notifications on any action
// ============================================================

// Close modals on backdrop click or ESC key
document.querySelectorAll('.smo').forEach(function(m) {
    m.addEventListener('click', function(e) { if (e.target === m) m.classList.remove('open'); });
});
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.smo.open').forEach(function(m) { m.classList.remove('open'); });
    }
});

// Custom Code modal
function openCC(loc, eid, title, type, code, active) {
    eid    = eid    || 0;
    title  = title  || '';
    type   = type   || 'html';
    code   = code   || '';
    active = (active === undefined) ? 1 : active;
    document.getElementById('cc_loc').value   = loc;
    document.getElementById('cc_eid').value   = eid;
    document.getElementById('cc_title').value = title;
    document.getElementById('cc_code').value  = code;
    document.getElementById('cc_active').checked = (active == 1);
    document.getElementById('ccMTitle').textContent = 'Custom Code — ' + (loc === 'footer' ? 'Footer' : (loc === 'admin_header' ? 'Dashboard Header' : 'Header'));
    document.querySelectorAll('.sttp').forEach(function(t) { t.classList.remove('act'); });
    var tt = document.querySelector('.sttp[data-t="' + type + '"]');
    if (tt) { tt.classList.add('act'); document.getElementById('cc_type').value = type; updLang(type); }
    document.getElementById('ccModal').classList.add('open');
}
function editCC(loc, id, title, type, code, active) { openCC(loc, id, title, type, code, active); }
function closeCC() { document.getElementById('ccModal').classList.remove('open'); }
function selT(t) {
    document.getElementById('cc_type').value = t;
    document.querySelectorAll('.sttp').forEach(function(b) { b.classList.remove('act'); });
    var bt = document.querySelector('.sttp[data-t="' + t + '"]');
    if (bt) bt.classList.add('act');
    updLang(t);
}
function updLang(t) {
    var l = document.getElementById('edLang');
    if (l) l.textContent = t === 'css_js' ? 'HTML / CSS / JS' : 'HTML';
}
function htab(e) {
    if (e.key === 'Tab') {
        e.preventDefault();
        var t = e.target, s = t.selectionStart;
        t.value = t.value.substring(0, s) + '  ' + t.value.substring(t.selectionEnd);
        t.selectionStart = t.selectionEnd = s + 2;
    }
}

// ---- 2FA: Copy secret key (no alert popup) ----
function copySecret() {
    var secretEl = document.getElementById('tfa_secret_display');
    var btn = document.getElementById('copySecretBtn');
    if (!secretEl || !btn) return;
    var txt = secretEl.textContent.trim();
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(txt).then(function() {
            btn.innerHTML = '<i class="bi bi-check-circle-fill"></i> Copied!';
            btn.classList.add('copied');
            setTimeout(function() {
                btn.innerHTML = '<i class="bi bi-clipboard"></i> Copy Key';
                btn.classList.remove('copied');
            }, 2500);
        }).catch(function() {
            fallbackCopy(txt, btn);
        });
    } else {
        fallbackCopy(txt, btn);
    }
}
function fallbackCopy(txt, btn) {
    var ta = document.createElement('textarea');
    ta.value = txt;
    ta.style.position = 'fixed'; ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    try {
        document.execCommand('copy');
        btn.innerHTML = '<i class="bi bi-check-circle-fill"></i> Copied!';
        btn.classList.add('copied');
        setTimeout(function() {
            btn.innerHTML = '<i class="bi bi-clipboard"></i> Copy Key';
            btn.classList.remove('copied');
        }, 2500);
    } catch(e) {}
    document.body.removeChild(ta);
}

// ---- 2FA: OTP input auto-format and visual validation ----
function onOtpInput(input) {
    // Only allow digits
    input.value = input.value.replace(/[^0-9]/g, '');
    var btn = document.getElementById('activateBtn');
    if (input.value.length === 6) {
        input.classList.add('valid');
        if (btn) btn.style.background = 'linear-gradient(135deg,#22c55e,#16a34a)';
    } else {
        input.classList.remove('valid');
        if (btn) btn.style.background = '';
    }
}

</script>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>