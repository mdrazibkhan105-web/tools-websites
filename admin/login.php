<?php
// ============================================================
// admin/login.php
// High-Security Admin Login with Google Authenticator 2FA
// Step 1: Email + Password  →  Step 2: 2FA OTP (if enabled)
// Features: Strict IP Lockout, Dynamic Fonts, Custom Header Codes
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'use_strict_mode' => true,
        'cookie_secure'   => false,
    ]);
}

// Prevent browser back-button after logout / cache snooping
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: Thu, 01 Jan 1970 00:00:00 GMT');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

// ---------------------------------------------------------------
// Safe security event logger — works with ANY security_events schema
// ---------------------------------------------------------------
if (!function_exists('logSecurityEvent')) {
function logSecurityEvent($db, $userId, $eventType, $details, $ip, $status = 'ok') {
    $db->query("CREATE TABLE IF NOT EXISTS security_events (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        event_type VARCHAR(50) NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    static $seCols = null;
    if ($seCols === null) {
        $seCols = [];
        $r = $db->query("SHOW COLUMNS FROM security_events");
        if ($r) { while ($c = $r->fetch_assoc()) $seCols[] = $c['Field']; }
    }

    $cols = ['user_id', 'event_type'];
    $vals = [(int)$userId, "'" . $db->real_escape_string($eventType) . "'"];

    foreach (['details','description','note','message','info'] as $cn) {
        if (in_array($cn, $seCols)) {
            $cols[] = $cn;
            $vals[] = "'" . $db->real_escape_string($details) . "'";
            break;
        }
    }
    if (in_array('ip_address', $seCols)) {
        $cols[] = 'ip_address';
        $vals[] = "'" . $db->real_escape_string($ip) . "'";
    }
    if (in_array('status', $seCols)) {
        $enumRes = $db->query("SHOW COLUMNS FROM security_events WHERE Field='status'");
        $enumRow = $enumRes ? $enumRes->fetch_assoc() : null;
        $allowed = ['ok','failed','warning'];
        if ($enumRow && preg_match_all("/'([^']+)'/", $enumRow['Type'], $m)) {
            $allowed = $m[1];
        }
        $statusMap = ['ok'=>'ok','success'=>'ok','failed'=>'failed','fail'=>'failed','warning'=>'warning','warn'=>'warning'];
        $mapped = $statusMap[$status] ?? $status;
        if (!in_array($mapped, $allowed) && !empty($allowed)) {
            $mapped = $allowed[0]; 
        }
        if (in_array($mapped, $allowed)) {
            $cols[] = 'status';
            $vals[] = "'" . $mapped . "'";
        }
    }

    $db->query("INSERT INTO security_events (" . implode(', ', $cols) . ") VALUES (" . implode(', ', $vals) . ")");
}
}

// Already logged in → redirect
if (validateSession()) {
    header('Location: /admin/dashboard');
    exit;
}

// ---------------------------------------------------------------
// TOTP helpers (inline — no extra lib required)
// ---------------------------------------------------------------
function _base32decode($b32) {
    $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    $b32 = strtoupper(rtrim($b32, '='));
    $binary = '';
    foreach (str_split($b32) as $char) {
        $pos = strpos($alphabet, $char);
        if ($pos === false) continue;
        $binary .= str_pad(decbin($pos), 5, '0', STR_PAD_LEFT);
    }
    $bytes = '';
    foreach (str_split($binary, 8) as $byte) {
        if (strlen($byte) === 8) $bytes .= chr(bindec($byte));
    }
    return $bytes;
}
function _verifyTOTP($secret, $otp, $window = 1) {
    $key = _base32decode($secret);
    $ts  = (int)floor(time() / 30);
    for ($i = -$window; $i <= $window; $i++) {
        $t = pack('N*', 0) . pack('N*', $ts + $i);
        $h = hash_hmac('sha1', $t, $key, true);
        $offset = ord($h[19]) & 0x0F;
        $code = (
            ((ord($h[$offset])     & 0x7F) << 24) |
            ((ord($h[$offset + 1]) & 0xFF) << 16) |
            ((ord($h[$offset + 2]) & 0xFF) << 8)  |
             (ord($h[$offset + 3]) & 0xFF)
        ) % 1000000;
        if (str_pad($code, 6, '0', STR_PAD_LEFT) === str_pad($otp, 6, '0', STR_PAD_LEFT)) {
            return true;
        }
    }
    return false;
}

// ---------------------------------------------------------------
// Load dynamic settings from database
// ---------------------------------------------------------------
$db_temp = getDB();
function getSettingVal($key, $default) {
    global $db_temp;
    $k = $db_temp->real_escape_string($key);
    $r = $db_temp->query("SELECT setting_value FROM site_settings WHERE setting_key='$k' LIMIT 1");
    if ($r) { $row = $r->fetch_assoc(); if ($row) return $row['setting_value']; }
    return $default;
}

$maxAttempts    = max(1, (int)getSettingVal('login_attempts_max', '5'));
$lockoutMinutes = max(1, (int)getSettingVal('lockout_duration', '15'));
$sessionTimeout = max(5, (int)getSettingVal('session_timeout', '1440'));
$forceHttps     = getSettingVal('force_https', '0') === '1';
$maintenanceMode= getSettingVal('maintenance_mode', '0') === '1';

// Dynamic UI Settings (Site Name & Logo)
$siteName  = getSettingVal('site_name', 'Tools Platform');
$logoImage = getSettingVal('logo_image', '');

// Dynamic Font Family
$siteFont = getSettingVal('site_font', 'Poppins');
$fontUrl  = ($siteFont === 'Noto Serif Armenian')
    ? 'https://fonts.googleapis.com/css2?family=Noto+Serif+Armenian:wght@400;600;700;800;900&display=swap'
    : 'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap';
$fontFamily = ($siteFont === 'Noto Serif Armenian') ? "'Noto Serif Armenian', serif" : "'Poppins', sans-serif";

// Fetch active custom codes for admin_header
$adminHeaderCodes = [];
$hcCheck = $db_temp->query("SHOW TABLES LIKE 'custom_codes'");
if ($hcCheck && $hcCheck->num_rows > 0) {
    $hRes = $db_temp->query("SELECT * FROM custom_codes WHERE location='admin_header' AND is_active=1 ORDER BY id ASC");
    if ($hRes) {
        foreach ($hRes->fetch_all(MYSQLI_ASSOC) as $row) {
            $combinedCode = '';
            if (isset($row['code']) && $row['code'] !== null) {
                $combinedCode = $row['code'];
            } else {
                if (!empty($row['css']))  $combinedCode .= '<style>' . $row['css'] . '</style>';
                if (!empty($row['html'])) $combinedCode .= $row['html'];
                if (!empty($row['js']))   $combinedCode .= '<script>(function(){' . $row['js'] . '})();</script>';
            }
            if (!empty(trim($combinedCode))) $adminHeaderCodes[] = $combinedCode;
        }
    }
}

// Force HTTPS redirect if enabled
if ($forceHttps && (!isset($_SERVER['HTTPS']) || $_SERVER['HTTPS'] !== 'on')) {
    $redirect = 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    header('Location: ' . $redirect, true, 301);
    exit;
}

// Maintenance mode notice
$maintenanceBanner = $maintenanceMode ? 'Site is currently under maintenance. Only administrators can log in.' : '';

// ---------------------------------------------------------------
// IP / Brute-force helpers & Block Check
// ---------------------------------------------------------------
$ip      = getClientIP();
$error   = '';
$blocked = isIPBlocked($ip, $lockoutMinutes);

// If blocked naturally via core auth.php checks or custom DB checks
if (!$blocked) {
    // Check login attempts manually to enforce strict lockout on both steps
    $w = date('Y-m-d H:i:s', strtotime("-{$lockoutMinutes} minutes"));
    $s2 = $db_temp->prepare("SELECT COUNT(*) AS c FROM login_attempts WHERE ip_address = ? AND attempted_at > ?");
    $s2->bind_param("ss", $ip, $w);
    $s2->execute();
    $cnt = $s2->get_result()->fetch_assoc()['c'];
    if ($cnt >= $maxAttempts) {
        $blocked = true;
    }
}

// Handle blocked OTP/Login Redirect URL logic
if (!empty($_GET['blocked']) && $_GET['blocked'] === 'otp') {
    $blocked = true;
    $blockedReason = 'otp';
} elseif ($blocked) {
    $blockedReason = 'login';
}

// Determine current step
$step = $_SESSION['_2fa_pending_user_id'] ?? null ? '2fa' : 'login';

// ---------------------------------------------------------------
// POST — Step 1: Email + Password
// ---------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$blocked && isset($_POST['step']) && $_POST['step'] === 'login') {

    if (empty($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            recordLoginAttempt($ip, $email);
            
            // Check remaining attempts dynamically
            $w = date('Y-m-d H:i:s', strtotime("-{$lockoutMinutes} minutes"));
            $s2 = $db_temp->prepare("SELECT COUNT(*) AS c FROM login_attempts WHERE ip_address = ? AND attempted_at > ?");
            $s2->bind_param("ss", $ip, $w);
            $s2->execute();
            $cnt = $s2->get_result()->fetch_assoc()['c'];
            $remaining = max(0, $maxAttempts - $cnt);

            if ($remaining <= 0) {
                header('Location: /admin/login?blocked=login&wait=' . $lockoutMinutes);
                exit;
            } else {
                $error = "Invalid email or password. {$remaining} attempt(s) remaining before lockout.";
            }
        } else {
            $db   = getDB();
            $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND is_active = 1 LIMIT 1");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();

            if ($user && password_verify($password, $user['password'])) {
                clearLoginAttempts($ip); // Successful login clears all bad attempts

                $uid       = (int)$user['id'];
                $role      = strtolower(trim($user['role'] ?? 'user'));
                $is2faRole = in_array($role, ['administrator','admin']);
                
                $tfaRow = null;
                $site2faRes = $db->query("SHOW TABLES LIKE 'site_2fa'");
                if ($site2faRes && $site2faRes->num_rows > 0) {
                    $tfaRow = $db->query("SELECT secret FROM site_2fa WHERE enabled=1 LIMIT 1")->fetch_assoc();
                }
                if (!$tfaRow) {
                    $tfaQ = $db->prepare("SELECT secret FROM user_2fa WHERE user_id = ? AND enabled = 1 LIMIT 1");
                    $tfaQ->bind_param("i", $uid);
                    $tfaQ->execute();
                    $tfaRow = $tfaQ->get_result()->fetch_assoc();
                }

                if ($tfaRow && $is2faRole) {
                    session_regenerate_id(true);
                    $_SESSION['_2fa_pending_user_id'] = $uid;
                    $_SESSION['_2fa_secret']          = $tfaRow['secret'];
                    $_SESSION['_2fa_ip']              = $ip;
                    $_SESSION['_2fa_user']            = $user;
                    $_SESSION['_2fa_attempts']        = 0;
                    $step = '2fa';
                } else {
                    session_regenerate_id(true);
                    $token = createSession($user['id'], $ip);
                    $_SESSION['user_id']        = $user['id'];
                    $_SESSION['token']          = $token;
                    $_SESSION['role']           = $user['role'];
                    $_SESSION['login_time']     = time();
                    $_SESSION['session_timeout']= $sessionTimeout * 60;
                    logActivity($user['id'], 'login', 'User logged in (no 2FA)', $ip);
                    logSecurityEvent($db, $user['id'], 'admin_login', 'Admin login success: ' . ($user['name'] ?? $email), $ip, 'ok');

                    // Set session to trigger fireworks on dashboard
                    $_SESSION['show_fireworks'] = true;
                    header('Location: /admin/dashboard');
                    exit;
                }
            } else {
                recordLoginAttempt($ip, $email);
                
                $w = date('Y-m-d H:i:s', strtotime("-{$lockoutMinutes} minutes"));
                $s2 = $db_temp->prepare("SELECT COUNT(*) AS c FROM login_attempts WHERE ip_address = ? AND attempted_at > ?");
                $s2->bind_param("ss", $ip, $w);
                $s2->execute();
                $cnt = $s2->get_result()->fetch_assoc()['c'];
                $remaining = max(0, $maxAttempts - $cnt);

                if ($remaining <= 0) {
                    header('Location: /admin/login?blocked=login&wait=' . $lockoutMinutes);
                    exit;
                } else {
                    $error = "Invalid email or password. {$remaining} attempt(s) remaining before lockout.";
                }
            }
        }
    }
}

// ---------------------------------------------------------------
// POST — Step 2: 2FA OTP verification
// ---------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$blocked && isset($_POST['step']) && $_POST['step'] === '2fa') {

    if (empty($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } elseif (empty($_SESSION['_2fa_pending_user_id'])) {
        session_destroy();
        header('Location: /admin/login');
        exit;
    } else {
        $otp = preg_replace('/\D/', '', $_POST['otp_code'] ?? '');

        if (strlen($otp) !== 6) {
            $error = 'Please enter the 6-digit code from your authenticator app.';
        } elseif (_verifyTOTP($_SESSION['_2fa_secret'], $otp)) {
            $user = $_SESSION['_2fa_user'];
            $db   = getDB();

            // Clear any bad attempts upon successful OTP verification
            clearLoginAttempts($ip);

            unset($_SESSION['_2fa_pending_user_id'], $_SESSION['_2fa_secret'],
                  $_SESSION['_2fa_ip'], $_SESSION['_2fa_user'], $_SESSION['_2fa_attempts']);

            session_regenerate_id(true);
            $token = createSession($user['id'], $ip);
            $_SESSION['user_id']        = $user['id'];
            $_SESSION['token']          = $token;
            $_SESSION['role']           = $user['role'];
            $_SESSION['login_time']     = time();
            $_SESSION['session_timeout']= $sessionTimeout * 60;
            
            logActivity($user['id'], 'login', 'Admin login with 2FA verified', $ip);
            logSecurityEvent($db, $user['id'], '2fa_login', '2FA OTP approved: ' . ($user['name'] ?? $user['email']), $ip, 'ok');

            // Set session to trigger fireworks on dashboard
            $_SESSION['show_fireworks'] = true;
            header('Location: /admin/dashboard');
            exit;
        } else {
            $_SESSION['_2fa_attempts'] = ($_SESSION['_2fa_attempts'] ?? 0) + 1;
            
            // Record as a brute-force attempt so IP lockout applies across the board
            recordLoginAttempt($ip, '2fa_failed_attempt');

            if ($_SESSION['_2fa_attempts'] >= $maxAttempts) {
                $db  = getDB();
                $uid = (int)($_SESSION['_2fa_pending_user_id'] ?? 0);
                if ($uid) {
                    logSecurityEvent($db, $uid, '2fa_failed', 'Too many wrong OTP attempts (blocked after ' . $maxAttempts . ')', $ip, 'failed');
                    recordLoginAttempt($ip, '2fa_otp_block'); // Final nail in the coffin
                }
                session_destroy();
                header('Location: /admin/login?blocked=otp&wait=' . $lockoutMinutes);
                exit;
            }
            $remaining = $maxAttempts - $_SESSION['_2fa_attempts'];
            $error = "Invalid OTP code. {$remaining} attempt(s) remaining before lockout.";
            $step  = '2fa';
        }
    }
}

// Ensure CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf_token'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login — <?= htmlspecialchars($siteName) ?></title>

<!-- Dynamic Font Implementation -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="<?= $fontUrl ?>" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Dynamic Admin Header Custom Code Injection -->
<?php foreach ($adminHeaderCodes as $ahc): ?>
<?= $ahc ?>
<?php endforeach; ?>

<style>
/* ============================================================
   ROOT VARIABLES & UI (Cyber/Tech Theme to Match Background)
   ============================================================ */
:root {
    --brand:  #00e5ff; /* Neon Cyan */
    --sub:    #0a192f; /* Deep Navy */
    --btn:    #00b4d8;
    --btn2:   #0077b6;
    --text:   #ffffff;
    --glass:  rgba(6, 15, 30, 0.70); /* Darker glass for contrast */
    --glassBorder: rgba(0, 229, 255, 0.25);
    --inputBg: rgba(0, 0, 0, 0.4);
    --inputBorder: rgba(0, 229, 255, 0.2);
    --inputFocus:  rgba(0, 229, 255, 0.15);
    --error:  rgba(255, 51, 102, 0.15);
    --errorBorder: rgba(255, 51, 102, 0.4);
}
* { margin:0; padding:0; box-sizing:border-box; }

/* Apply Dynamic Font Family everywhere */
body, input, button, textarea, select {
    font-family: <?= $fontFamily ?> !important;
}

body {
    background: #030b17 url('/public/images/login-background.jpg') no-repeat center center / cover fixed;
    min-height: 100vh;
    color: var(--text);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    overflow-x: hidden;
    position: relative;
}

/* Semi-transparent dark overlay over the image to ensure form readability */
body::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(3,11,23,0.75) 0%, rgba(3,11,23,0.4) 100%);
    z-index: 0;
}

/* Main wrapper */
.login-wrap {
    width: 100%; max-width: 440px;
    position: relative; z-index: 1;
}

/* Card - Glassmorphism matched to cyber theme */
.login-card {
    background: var(--glass);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid var(--glassBorder);
    border-radius: 24px;
    padding: 48px 40px 40px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.6), inset 0 0 20px rgba(0, 229, 255, 0.05);
}

/* Logo & Site Name */
.login-logo { text-align: center; margin-bottom: 34px; }
.logo-icon {
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 16px;
}
.logo-icon img {
    max-width: 160px;
    max-height: 65px;
    object-fit: contain;
    filter: drop-shadow(0 4px 12px rgba(0,229,255,0.4));
}
.login-logo h1 { 
    font-size: 26px; font-weight: 800; letter-spacing: -0.5px; 
    text-shadow: 0 0 15px rgba(0, 229, 255, 0.5);
}

/* Form groups */
.form-group { margin-bottom: 20px; }
.input-wrap { position: relative; }
.input-wrap .inp-icon {
    position: absolute; left: 16px; top: 50%;
    transform: translateY(-50%); color: var(--brand); opacity: 0.8; font-size: 17px;
    pointer-events: none;
}
.form-input {
    width: 100%; padding: 14px 16px 14px 46px;
    background: var(--inputBg);
    border: 1.5px solid var(--inputBorder);
    border-radius: 13px; color: #fff; font-size: 15px;
    transition: all 0.3s ease; outline: none;
}
.form-input:focus {
    background: rgba(0, 229, 255, 0.05);
    border-color: var(--brand);
    box-shadow: 0 0 15px var(--inputFocus);
}
.form-input::placeholder { color: rgba(255,255,255,0.4); }
.form-input:-webkit-autofill {
    -webkit-box-shadow: 0 0 0 100px rgba(10,25,47,0.9) inset;
    -webkit-text-fill-color: #fff;
}

/* OTP input special */
.otp-input {
    font-size: 28px !important;
    letter-spacing: 14px;
    text-align: center;
    padding-left: 16px !important;
    font-weight: 800;
    color: var(--brand);
    text-shadow: 0 0 10px rgba(0,229,255,0.4);
}

/* Password toggle */
.toggle-pass {
    position: absolute; right: 14px; top: 50%;
    transform: translateY(-50%);
    background: none; border: none; color: rgba(255,255,255,0.5);
    font-size: 17px; cursor: pointer; transition: color 0.2s; padding: 4px;
}
.toggle-pass:hover { color: var(--brand); }

/* Buttons */
.btn-login {
    width: 100%; padding: 15px;
    background: linear-gradient(135deg, var(--btn), var(--btn2));
    border: none; border-radius: 13px;
    color: #fff; font-size: 15px; font-weight: 800;
    cursor: pointer; transition: all 0.3s ease;
    box-shadow: 0 8px 24px rgba(0, 180, 216, 0.3);
    letter-spacing: 0.5px; margin-top: 10px;
    display: flex; align-items: center; justify-content: center; gap: 8px;
    text-transform: uppercase;
}
.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 32px rgba(0, 229, 255, 0.5);
    filter: brightness(1.1);
}
.btn-login:active { transform: translateY(0); }
.btn-login:disabled { opacity: 0.7; transform: none; cursor: default; box-shadow: none; }

.btn-back {
    width: 100%; padding: 11px;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 11px; color: rgba(255,255,255,0.6);
    font-size: 13px; font-weight: 600; cursor: pointer;
    transition: all 0.2s; margin-top: 12px;
    display: flex; align-items: center; justify-content: center; gap: 7px;
    text-decoration: none;
}
.btn-back:hover { background: rgba(255,255,255,0.1); color: #fff; border-color: rgba(255,255,255,0.2); }

/* Alerts */
.alert-error {
    background: var(--error);
    border: 1px solid var(--errorBorder);
    border-radius: 12px; padding: 13px 16px;
    margin-bottom: 22px; font-size: 13px;
    display: flex; align-items: flex-start; gap: 10px; line-height: 1.5;
    color: #ffb3c1;
}
.alert-error i { font-size: 16px; margin-top: 1px; flex-shrink: 0; color: #ff3366; }
.alert-blocked {
    background: rgba(255,51,102,0.15);
    border: 1px solid rgba(255,51,102,0.4);
    border-radius: 14px; padding: 20px; text-align: center; line-height: 1.7;
}

/* 2FA info & Security Badge */
.security-badge {
    display: flex; align-items: center; justify-content: center;
    gap: 7px; margin-top: 24px; font-size: 11px; opacity: 0.5; color: var(--brand);
}

/* Spinner */
@keyframes spin { to { transform: rotate(360deg); } }
.spin { display: inline-block; animation: spin 0.8s linear infinite; }

/* Step Progress for 2FA only */
.steps-bar { display:flex; align-items:center; justify-content:center; gap:0; margin-bottom:28px; }
.step-item { display:flex; flex-direction:column; align-items:center; gap:5px; position:relative; }
.step-circle {
    width:36px; height:36px; border-radius:50%;
    display:flex; align-items:center; justify-content:center;
    font-size:14px; font-weight:800; border: 2px solid rgba(0,229,255,0.2);
    color: rgba(0,229,255,0.4); transition: all 0.3s; background: rgba(0,0,0,0.4);
}
.step-circle.done  { background:rgba(0,229,255,0.1); border-color:rgba(0,229,255,0.4); color:var(--brand); }
.step-circle.active{ background:rgba(0,229,255,0.2); border-color:var(--brand); color:#fff; box-shadow:0 0 15px rgba(0,229,255,0.4); }
.step-label { font-size:10px; font-weight:700; opacity:0.6; white-space:nowrap; text-transform: uppercase; letter-spacing: 1px; }
.step-label.active { opacity:1; color:var(--brand); text-shadow: 0 0 5px rgba(0,229,255,0.5); }
.step-line { width:60px; height:2px; background:rgba(0,229,255,0.1); margin-bottom:20px; flex-shrink:0; }
.step-line.done { background:rgba(0,229,255,0.5); box-shadow: 0 0 8px rgba(0,229,255,0.5); }

/* ---- RESPONSIVE ---- */
@media (max-width: 520px) {
    .login-card { padding: 36px 24px 32px; }
    .login-logo h1 { font-size: 24px; }
    .otp-input { font-size: 24px !important; letter-spacing: 10px; }
}
@media (max-width: 380px) {
    .login-card { padding: 28px 18px 26px; border-radius: 20px; }
    .logo-icon img { max-height: 50px; }
}
</style>
</head>
<body>

<div class="login-wrap">
  <div class="login-card">

    <!-- Dynamic Logo & Brand Name -->
    <div class="login-logo">
      <div class="logo-icon">
        <?php if (!empty($logoImage)): ?>
            <img src="<?= htmlspecialchars($logoImage) ?>" alt="<?= htmlspecialchars($siteName) ?>">
        <?php else: ?>
            <i class="bi bi-shield-lock-fill" style="color:var(--brand); font-size:40px;"></i>
        <?php endif; ?>
      </div>
      <h1><?= htmlspecialchars($siteName) ?></h1>
    </div>

    <!-- Maintenance Mode Banner -->
    <?php if (!empty($maintenanceBanner)): ?>
    <div style="background:rgba(251,165,4,0.12);border:1px solid rgba(251,165,4,0.3);border-radius:12px;padding:11px 15px;margin-bottom:18px;display:flex;align-items:center;gap:10px;">
        <i class="bi bi-cone-striped" style="color:#FBA504;font-size:18px;flex-shrink:0;"></i>
        <span style="font-size:12px;color:#fff;opacity:0.9;font-weight:600;"><?= htmlspecialchars($maintenanceBanner) ?></span>
    </div>
    <?php endif; ?>

    <?php if ($blocked): ?>
    <!-- BLOCKED STATE -->
    <div class="alert-blocked">
      <i class="bi bi-shield-x" style="font-size:32px;display:block;margin-bottom:10px;color:#ff3366;"></i>
      <strong style="font-size:16px;">Access Denied</strong><br>
      <span style="font-size:13px;opacity:0.8;color:#ffb3c1;">
        <?php if (!empty($blockedReason) && $blockedReason === 'otp'): ?>
          Too many invalid OTP attempts. Please wait <?= (int)($_GET['wait'] ?? $lockoutMinutes) ?> minute(s) before trying again.
        <?php else: ?>
          Too many failed login attempts. Please wait <?= $lockoutMinutes ?> minute(s) before trying again.
        <?php endif; ?>
      </span>
      <div style="margin-top:16px;">
        <a href="/admin/login" class="btn-back" style="display:inline-flex;width:auto;padding:9px 22px;">
          <i class="bi bi-arrow-left"></i> Try Again
        </a>
      </div>
    </div>

    <?php else: ?>

    <?php if ($error): ?>
    <div class="alert-error">
      <i class="bi bi-exclamation-triangle-fill"></i>
      <span><?= htmlspecialchars($error) ?></span>
    </div>
    <?php endif; ?>


    <?php if ($step === 'login'): ?>
    <!-- ============================================================
         STEP 1 — Clean UI (Email + Password only)
         ============================================================ -->

    <form method="POST" action="" id="loginForm" autocomplete="off">
      <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
      <input type="hidden" name="step" value="login">

      <div class="form-group">
        <div class="input-wrap">
          <i class="bi bi-envelope inp-icon"></i>
          <input type="email" name="email" class="form-input"
                 placeholder="Email Address"
                 value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>"
                 required autocomplete="off" maxlength="150" autofocus>
        </div>
      </div>

      <div class="form-group">
        <div class="input-wrap">
          <i class="bi bi-lock inp-icon"></i>
          <input type="password" name="password" class="form-input"
                 id="passInput" placeholder="Password"
                 required autocomplete="new-password" maxlength="100">
          <button type="button" class="toggle-pass" id="togglePass" tabindex="-1">
            <i class="bi bi-eye" id="eyeIcon"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn-login" id="loginBtn">
        Continue <i class="bi bi-arrow-right"></i>
      </button>
    </form>

    <?php elseif ($step === '2fa'): ?>
    <!-- ============================================================
         STEP 2 — Admin 2FA Only
         ============================================================ -->
    
    <div class="steps-bar">
      <div class="step-item">
        <div class="step-circle done"><i class="bi bi-check-lg"></i></div>
        <span class="step-label">Password</span>
      </div>
      <div class="step-line done"></div>
      <div class="step-item">
        <div class="step-circle active"><i class="bi bi-shield-lock-fill" style="font-size:14px;"></i></div>
        <span class="step-label active">2FA Code</span>
      </div>
    </div>

    <form method="POST" action="" id="otpForm" autocomplete="off">
      <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
      <input type="hidden" name="step" value="2fa">

      <div class="form-group">
        <div class="input-wrap">
          <input type="text" name="otp_code" class="form-input otp-input"
                 id="otpInput" placeholder="000000"
                 maxlength="6" pattern="[0-9]{6}"
                 inputmode="numeric" autocomplete="one-time-code"
                 required autofocus>
        </div>
        <p style="text-align:center;font-size:11px;color:var(--brand);opacity:0.8;margin-top:10px;text-transform:uppercase;letter-spacing:1px;">
          Code refreshes every 30 seconds
        </p>
      </div>

      <button type="submit" class="btn-login" id="otpBtn">
        <i class="bi bi-shield-check-fill"></i>
        Verify &amp; Sign In
      </button>
    </form>

    <a href="/admin/login" class="btn-back" onclick="clearPending()">
      <i class="bi bi-arrow-left"></i>
      Back to Login
    </a>

    <div class="security-badge">
      <i class="bi bi-shield-lock-fill"></i>
      Protected with 256-bit encryption &amp; 2FA
    </div>

    <?php endif; ?>
    <?php endif; // end blocked check ?>

  </div><!-- /login-card -->
</div><!-- /login-wrap -->

<script>
$(function () {
    // Password visibility toggle
    $('#togglePass').on('click', function () {
        var inp  = $('#passInput');
        var icon = $('#eyeIcon');
        if (inp.attr('type') === 'password') {
            inp.attr('type', 'text');
            icon.removeClass('bi-eye').addClass('bi-eye-slash');
        } else {
            inp.attr('type', 'password');
            icon.removeClass('bi-eye-slash').addClass('bi-eye');
        }
    });

    // Prevent browser back-button cache
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }

    // Login form submit — show loading state
    $('#loginForm').on('submit', function () {
        var btn = $('#loginBtn');
        btn.html('<span class="spin"><i class="bi bi-arrow-repeat"></i></span> Verifying...').prop('disabled', true);
    });

    // OTP form — only allow digits
    $('#otpInput').on('input', function () {
        this.value = this.value.replace(/\D/g, '').substring(0, 6);
        // Auto-submit when 6 digits entered
        if (this.value.length === 6) {
            var btn = $('#otpBtn');
            btn.html('<span class="spin"><i class="bi bi-arrow-repeat"></i></span> Verifying...').prop('disabled', true);
            $('#otpForm').submit();
        }
    });

    // OTP form submit — show loading
    $('#otpForm').on('submit', function () {
        var btn = $('#otpBtn');
        if (!btn.prop('disabled')) {
            btn.html('<span class="spin"><i class="bi bi-arrow-repeat"></i></span> Verifying...').prop('disabled', true);
        }
    });
});

function clearPending() {
    // Allows natural redirect
}

if ('Notification' in window) {
    Object.defineProperty(Notification, 'requestPermission', { value: function() {}, writable: false });
}
</script>
</body>
</html>