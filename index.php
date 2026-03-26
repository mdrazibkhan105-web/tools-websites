<?php
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax','use_strict_mode'=>true]);
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';

// ALL frontend pages require login
$sess = validateSession();
if (!$sess) {
    header('Location: /admin/login');
    exit;
}

$route = trim($_GET['route'] ?? '', '/');

if ($route === '' || $route === 'home') {
    include __DIR__ . '/includes/page_home.php';
} elseif ($route === 'about') {
    include __DIR__ . '/includes/page_about.php';
} elseif ($route === 'contact') {
    include __DIR__ . '/includes/page_contact.php';
} else {
    $db   = getDB();
    $slug = $route; // keep original for page_dynamic.php
    $stmt = $db->prepare("SELECT * FROM pages WHERE slug = ? AND is_active = 1 LIMIT 1");
    $stmt->bind_param("s", $slug);
    $stmt->execute();
    $page = $stmt->get_result()->fetch_assoc();

    if ($page) {
        // Pass slug and page to page_dynamic.php
        $currentSlug = $slug;
        include __DIR__ . '/includes/page_dynamic.php';
    } else {
        http_response_code(404);
        include __DIR__ . '/includes/page_404.php';
    }
}