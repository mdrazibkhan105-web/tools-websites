<?php
// ============================================================
// clear-notifications.php — Mark all notifications as read
// File: admin/pages/clear_notifications.php
// ============================================================
$sess = requireAdmin();
$db   = getDB();

// Mark all system notifications as read
$db->query("UPDATE notifications SET is_read=1 WHERE is_read=0");

// Mark all chat sessions as read
$db->query("UPDATE chat_sessions SET is_read=1 WHERE is_read=0");

// Mark all support tickets as read
$tktExists = $db->query("SHOW TABLES LIKE 'support_tickets'")->num_rows > 0;
if ($tktExists) {
    $db->query("UPDATE support_tickets SET is_read=1 WHERE is_read=0");
}

if (function_exists('logActivity')) {
    logActivity($sess['user_id'], 'notifications_cleared', 'All notifications marked as read');
}

header('Location: /admin/dashboard?saved=1');
exit;