<?php
$sess = requireLogin();
$pageTitle = 'Hero Section';
$currentPath = 'hero';
$db = getDB();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $subtitle = trim($_POST['subtitle'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $btn1_text = trim($_POST['btn1_text'] ?? '');
    $btn1_link = trim($_POST['btn1_link'] ?? '');
    $btn2_text = trim($_POST['btn2_text'] ?? '');
    $btn2_link = trim($_POST['btn2_link'] ?? '');
    
    $count = $db->query("SELECT COUNT(*) as c FROM hero_section")->fetch_assoc()['c'];
    if ($count > 0) {
        $stmt = $db->prepare("UPDATE hero_section SET title=?,subtitle=?,description=?,btn1_text=?,btn1_link=?,btn2_text=?,btn2_link=? LIMIT 1");
        $stmt->bind_param("sssssss",$title,$subtitle,$description,$btn1_text,$btn1_link,$btn2_text,$btn2_link);
    } else {
        $stmt = $db->prepare("INSERT INTO hero_section (title,subtitle,description,btn1_text,btn1_link,btn2_text,btn2_link) VALUES(?,?,?,?,?,?,?)");
        $stmt->bind_param("sssssss",$title,$subtitle,$description,$btn1_text,$btn1_link,$btn2_text,$btn2_link);
    }
    $stmt->execute();
    logActivity($sess['user_id'], 'hero_updated', 'Hero section updated');
    $msg = 'Hero section updated successfully.';
}

$hero = $db->query("SELECT * FROM hero_section LIMIT 1")->fetch_assoc();
include __DIR__ . '/../includes/admin_header.php';
?>
<?php if($msg): ?><div class="alert alert-success"><i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($msg) ?></div><?php endif; ?>
<div class="page-header">
  <div><h1>Hero Section</h1><div class="breadcrumb"><a href="/admin/dashboard">Dashboard</a> <i class="bi bi-chevron-right"></i> Hero Section</div></div>
</div>
<div class="card">
  <div class="card-header"><h3><i class="bi bi-layout-text-window-reverse" style="color:var(--brand);margin-right:8px;"></i> Edit Hero Content</h3></div>
  <div class="card-body">
    <form method="POST">
      <div class="form-group"><label class="form-label">Main Title</label><input type="text" name="title" class="form-control" value="<?= htmlspecialchars($hero['title']??'') ?>" required></div>
      <div class="form-group"><label class="form-label">Subtitle</label><input type="text" name="subtitle" class="form-control" value="<?= htmlspecialchars($hero['subtitle']??'') ?>"></div>
      <div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($hero['description']??'') ?></textarea></div>
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:16px;">
        <div class="form-group"><label class="form-label">Button 1 Text</label><input type="text" name="btn1_text" class="form-control" value="<?= htmlspecialchars($hero['btn1_text']??'') ?>"></div>
        <div class="form-group"><label class="form-label">Button 1 Link</label><input type="text" name="btn1_link" class="form-control" value="<?= htmlspecialchars($hero['btn1_link']??'') ?>"></div>
        <div class="form-group"><label class="form-label">Button 2 Text</label><input type="text" name="btn2_text" class="form-control" value="<?= htmlspecialchars($hero['btn2_text']??'') ?>"></div>
        <div class="form-group"><label class="form-label">Button 2 Link</label><input type="text" name="btn2_link" class="form-control" value="<?= htmlspecialchars($hero['btn2_link']??'') ?>"></div>
      </div>
      <button type="submit" class="btn btn-primary"><i class="bi bi-save-fill"></i> Save Hero Section</button>
      <a href="/" target="_blank" class="btn btn-light" style="margin-left:8px;"><i class="bi bi-eye"></i> Preview</a>
    </form>
  </div>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>