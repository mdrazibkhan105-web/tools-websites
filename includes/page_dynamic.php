<?php
/**
 * page_dynamic.php
 * ---------------------------------------------------------------
 * Frontend dynamic page renderer with permission control.
 *
 * NOTE: This file is included by index.php which already sets:
 *   $page        - the page row from DB
 *   $sess        - the validated session array (never null here)
 *   $currentSlug - the slug string
 *
 * ACCESS RULES:
 *   - administrator role  -> ALWAYS full access, no check needed
 *   - user role           -> Must have a row in user_page_permissions
 *
 * Deploy to: includes/page_dynamic.php
 * ---------------------------------------------------------------
 */

// $page, $sess, $currentSlug are already set by index.php
if (empty($page) || empty($sess)) {
    header('Location: /');
    exit;
}

$db = getDB();

$pageTitle       = $page['title'] ?? '';
$pageSlug        = $page['slug']  ?? ($currentSlug ?? '');
$pageId          = (int)$page['id'];
$currentUserId   = (int)($sess['user_id'] ?? 0);
$currentUserRole = strtolower(trim($sess['role'] ?? ''));

// ---------------------------------------------------------------
// Ensure permissions table exists (safe guard)
// ---------------------------------------------------------------
$db->query("CREATE TABLE IF NOT EXISTS `user_page_permissions` (
    `id`      INT NOT NULL AUTO_INCREMENT,
    `user_id` INT NOT NULL,
    `page_id` INT NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `unique_user_page` (`user_id`, `page_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// ---------------------------------------------------------------
// Permission Check
// ---------------------------------------------------------------

// administrator -> always full access
if ($currentUserRole === 'administrator') {
    // Allowed — fall through to render
}
// regular user -> check user_page_permissions table
else {
    $permStmt = $db->prepare(
        "SELECT id FROM user_page_permissions WHERE user_id = ? AND page_id = ? LIMIT 1"
    );
    $permStmt->bind_param("ii", $currentUserId, $pageId);
    $permStmt->execute();
    $hasPerm = (bool)$permStmt->get_result()->fetch_assoc();

    if (!$hasPerm) {
        include __DIR__ . '/page_locked.php';
        exit;
    }
}

// ---------------------------------------------------------------
// Permission GRANTED — render the page
// ---------------------------------------------------------------
// Favicon is handled inside header.php directly via getSetting('favicon_image').
// No output-buffer or extra code needed here.
include __DIR__ . '/header.php';
?>

<article class="dynamic-page" data-slug="<?= htmlspecialchars($pageSlug) ?>">

    <?php if (!empty($page['content_css'])): ?>
    <style>
        <?= $page['content_css'] ?>
    </style>
    <?php endif; ?>

    <?php if (!empty($page['content_html'])): ?>
        <?= $page['content_html'] ?>
    <?php else: ?>
    <div style="padding:60px 20px;text-align:center;color:#6c757d;">
        <i class="bi bi-file-earmark-text" style="font-size:48px;opacity:0.3;display:block;margin-bottom:12px;"></i>
        <p style="font-size:16px;font-weight:600;">This page has no content yet.</p>
    </div>
    <?php endif; ?>

    <?php if (!empty($page['content_js'])): ?>
    <script>
    (function() {
        <?= $page['content_js'] ?>
    })();
    </script>
    <?php endif; ?>

</article>

<?php include __DIR__ . '/footer.php'; ?>