<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'use_strict_mode' => true,
        'cookie_secure'   => false,
    ]);
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

$path = trim($_GET['path'] ?? '', '/');

// Public routes
if ($path === 'login') {
    include __DIR__ . '/login.php';
    exit;
}
if ($path === 'logout') {
    destroySession();
    header('Location: /admin/login');
    exit;
}

// Chat AJAX
if ($path === 'chat-ajax') {
    require_once __DIR__ . '/../config/database.php';
    $sess = validateSession() ?: [];
    include __DIR__ . '/pages/chat_ajax.php';
    exit;
}

// Ticket AJAX
if ($path === 'ticket-ajax') {
    require_once __DIR__ . '/../config/database.php';
    $sess = validateSession() ?: [];
    include __DIR__ . '/pages/ticket_ajax.php';
    exit;
}

// Clear notifications
if ($path === 'clear-notifications') {
    $sess = requireLogin();
    if ($sess['role'] === 'administrator') {
        getDB()->query("UPDATE notifications SET is_read=1");
    }
    header('Location: /admin/dashboard');
    exit;
}

// All other routes require login
$sess = requireLogin();

// Page map
$adminPages = [
    'dashboard'          => 'dashboard.php',
    'users'              => 'users.php',
    'pages'              => 'pages_manager.php',
    'menu-manager'       => 'menu_manager.php',
    'tool-cards'         => 'tool_cards.php',
    'faqs'               => 'faqs.php',
    'settings'           => 'settings.php',
    'ip-manager'         => 'ip_manager.php',
    'activity-logs'      => 'activity_logs.php',
    'profile'            => 'profile.php',
    'chat-management'    => 'chat_management.php',
    'content-management' => 'content_management.php',
    'tools-management'   => 'tools_management.php', // <--- New Page Added
];

// Security: Pages ONLY accessible by Administrator
$adminOnlyPages = [
    'users', 'ip-manager', 'settings', 'pages', 'menu-manager', 
    'tool-cards', 'faqs', 'content-management'
];

if (in_array($path, $adminOnlyPages) && $sess['role'] !== 'administrator') {
    header('Location: /admin/dashboard');
    exit;
}

if (isset($adminPages[$path])) {
    $file = __DIR__ . '/pages/' . $adminPages[$path];
    if (file_exists($file)) {
        include $file;
    } else {
        echo "<div style='padding:40px;text-align:center;font-family:sans-serif;'>
            <h2 style='color:#dc3545;'>Page file not found: {$adminPages[$path]}</h2>
            <a href='/admin/dashboard' style='color:#25ABE1;'>← Back to Dashboard</a>
        </div>";
    }
} else {
    header('Location: /admin/dashboard');
    exit;
}