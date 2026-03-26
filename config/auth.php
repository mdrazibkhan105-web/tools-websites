<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'use_strict_mode' => true,
        'cookie_secure'   => false,
    ]);
}

require_once __DIR__ . '/database.php';

function getClientIP() {
    $ip_keys = [
        'HTTP_CF_CONNECTING_IP',
        'HTTP_X_REAL_IP',
        'HTTP_X_FORWARDED_FOR',
        'REMOTE_ADDR'
    ];
    foreach ($ip_keys as $key) {
        if (!empty($_SERVER[$key])) {
            $ip = trim(explode(',', $_SERVER[$key])[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) {
                return $ip;
            }
        }
    }
    return '127.0.0.1';
}

function isIPBlocked($ip) {
    $db   = getDB();
    $stmt = $db->prepare("SELECT id FROM ip_blocks WHERE ip_address = ?");
    $stmt->bind_param("s", $ip);
    $stmt->execute();
    return $stmt->get_result()->num_rows > 0;
}

function checkBruteForce($ip) {
    $db     = getDB();
    $window = date('Y-m-d H:i:s', strtotime('-15 minutes'));
    $stmt   = $db->prepare("SELECT COUNT(*) as cnt FROM login_attempts WHERE ip_address = ? AND attempted_at > ?");
    $stmt->bind_param("ss", $ip, $window);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    return $row['cnt'] >= 5;
}

function recordLoginAttempt($ip, $email) {
    $db   = getDB();
    $stmt = $db->prepare("INSERT INTO login_attempts (ip_address, email) VALUES (?, ?)");
    $stmt->bind_param("ss", $ip, $email);
    $stmt->execute();
}

function clearLoginAttempts($ip) {
    $db   = getDB();
    $stmt = $db->prepare("DELETE FROM login_attempts WHERE ip_address = ?");
    $stmt->bind_param("s", $ip);
    $stmt->execute();
}

function createSession($userId, $ip) {
    $db      = getDB();
    $token   = bin2hex(random_bytes(32));
    $ua      = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $expires = date('Y-m-d H:i:s', strtotime('+24 hours'));
    $stmt    = $db->prepare("INSERT INTO user_sessions (user_id, session_token, ip_address, user_agent, expires_at) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $userId, $token, $ip, $ua, $expires);
    $stmt->execute();
    return $token;
}

function validateSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start([
            'cookie_httponly' => true,
            'cookie_samesite' => 'Lax',
            'use_strict_mode' => true,
            'cookie_secure'   => false,
        ]);
    }

    if (empty($_SESSION['token']) || empty($_SESSION['user_id'])) {
        return false;
    }

    $db    = getDB();
    $token = $_SESSION['token'];
    $uid   = (int) $_SESSION['user_id'];
    $now   = date('Y-m-d H:i:s');

    $stmt = $db->prepare("
        SELECT s.*, u.name, u.email, u.role, u.is_active 
        FROM user_sessions s 
        JOIN users u ON s.user_id = u.id 
        WHERE s.session_token = ? 
          AND s.user_id = ? 
          AND s.expires_at > ?
    ");
    $stmt->bind_param("sis", $token, $uid, $now);
    $stmt->execute();
    $sess = $stmt->get_result()->fetch_assoc();

    if (!$sess || !$sess['is_active']) {
        destroySession();
        return false;
    }

    return $sess;
}

function requireLogin() {
    $sess = validateSession();
    if (!$sess) {
        header('Location: /admin/login');
        exit;
    }
    return $sess;
}

function requireAdmin() {
    $sess = requireLogin();
    if ($sess['role'] !== 'administrator') {
        header('Location: /admin/dashboard');
        exit;
    }
    return $sess;
}

function destroySession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!empty($_SESSION['token'])) {
        $db    = getDB();
        $token = $_SESSION['token'];
        $stmt  = $db->prepare("DELETE FROM user_sessions WHERE session_token = ?");
        $stmt->bind_param("s", $token);
        $stmt->execute();
    }
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
    session_destroy();
}

function logActivity($userId, $action, $details = '', $ip = '') {
    $db = getDB();
    if (!$ip) {
        $ip = getClientIP();
    }
    $stmt = $db->prepare("INSERT INTO activity_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $userId, $action, $details, $ip);
    $stmt->execute();
}

function getSetting($key, $default = '') {
    $db   = getDB();
    $stmt = $db->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ?");
    $stmt->bind_param("s", $key);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    return $row ? $row['setting_value'] : $default;
}

function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}