<?php
$sess      = requireLogin();
$pageTitle = 'My Profile';
$currentPath = 'profile';
$db        = getDB();

$uid = (int)$sess['user_id'];
$isAdmin = ($sess['role'] === 'administrator');

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];

function verifyCsrf($token) {
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        return false;
    }
    return true;
}

$rateLimitKey = 'profile_attempts_' . $uid;
if (!isset($_SESSION[$rateLimitKey])) {
    $_SESSION[$rateLimitKey] = ['count' => 0, 'window_start' => time()];
}
$rateData = &$_SESSION[$rateLimitKey];
if (time() - $rateData['window_start'] > 60) {
    $rateData = ['count' => 0, 'window_start' => time()];
}

$uploadDir = __DIR__ . '/../../public/images/avatars/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rateData['count']++;
    if ($rateData['count'] > 10) {
        header('Location: /admin/profile?err=' . urlencode('Too many attempts. Please wait a minute.'));
        exit;
    }
    $postedToken = trim($_POST['csrf_token'] ?? '');
    if (!verifyCsrf($postedToken)) {
        header('Location: /admin/profile?err=' . urlencode('Security token mismatch. Please try again.'));
        exit;
    }
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    $csrfToken = $_SESSION['csrf_token'];
    $action = trim($_POST['action'] ?? '');

    if ($action === 'update_profile') {
        $stmt = $db->prepare("SELECT password, profile_image, email FROM users WHERE id=?");
        $stmt->bind_param("i", $uid);
        $stmt->execute();
        $currentUser = $stmt->get_result()->fetch_assoc();

        $updates = []; $types = ""; $params = [];

        $name = trim(strip_tags($_POST['name'] ?? ''));
        $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
        if (strlen($name) < 2 || strlen($name) > 80) {
            header('Location: /admin/profile?err=' . urlencode('Name must be 2–80 characters.'));
            exit;
        }
        $updates[] = "name=?"; $types .= "s"; $params[] = $name;
        $_SESSION['name'] = $name;

        // Admin Only Email Update
        if ($isAdmin && !empty($_POST['new_email'])) {
            $newEmail = trim($_POST['new_email']);
            if (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
                header('Location: /admin/profile?err=' . urlencode('Invalid new email address.'));
                exit;
            }
            $chk = $db->prepare("SELECT id FROM users WHERE email=? AND id != ?");
            $chk->bind_param("si", $newEmail, $uid);
            $chk->execute();
            if ($chk->get_result()->fetch_assoc()) {
                header('Location: /admin/profile?err=' . urlencode('This email is already in use.'));
                exit;
            }
            $updates[] = "email=?"; $types .= "s"; $params[] = $newEmail;
        }

        if (!empty($_FILES['profile_image']['name'])) {
            $file = $_FILES['profile_image'];
            $allowedMime = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $allowedExt  = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext         = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $finfo       = finfo_open(FILEINFO_MIME_TYPE);
            $realMime    = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if ($file['error'] !== UPLOAD_ERR_OK || !in_array($realMime, $allowedMime) || !in_array($ext, $allowedExt)) {
                header('Location: /admin/profile?err=' . urlencode('Invalid image. Only JPG, PNG, GIF, WEBP allowed.'));
                exit;
            }
            if ($file['size'] > 5 * 1024 * 1024) { 
                header('Location: /admin/profile?err=' . urlencode('Image must be under 5MB.'));
                exit;
            }

            $fname = 'avatar_' . $uid . '_' . time() . '.' . $ext;
            if (move_uploaded_file($file['tmp_name'], $uploadDir . $fname)) {
                $imagePath = '/public/images/avatars/' . $fname;
                $oldImg = $currentUser['profile_image'];
                if (!empty($oldImg) && $oldImg !== '/public/images/avatars/avatar_1774199696_9312.png') {
                    $oldImgPath = __DIR__ . '/../..' . $oldImg;
                    if (file_exists($oldImgPath) && is_file($oldImgPath)) unlink($oldImgPath);
                }
                $updates[] = "profile_image=?"; $types .= "s"; $params[] = $imagePath;
                $_SESSION['profile_image'] = $imagePath;
            }
        }

        $oldPass  = $_POST['old_password'] ?? '';
        $newPass  = $_POST['new_password'] ?? '';
        $confPass = $_POST['confirm_password'] ?? '';

        if (!empty($oldPass) || !empty($newPass) || !empty($confPass)) {
            if (!password_verify($oldPass, $currentUser['password'])) {
                header('Location: /admin/profile?err=' . urlencode('Current password incorrect.'));
                exit;
            }
            if (strlen($newPass) < 8 || !preg_match('/[A-Z]/', $newPass) || !preg_match('/[0-9]/', $newPass)) {
                header('Location: /admin/profile?err=' . urlencode('Password must be 8+ chars, with 1 uppercase & 1 number.'));
                exit;
            }
            if ($newPass !== $confPass) {
                header('Location: /admin/profile?err=' . urlencode('Passwords do not match.'));
                exit;
            }
            $hash = password_hash($newPass, PASSWORD_BCRYPT, ['cost' => 12]);
            $updates[] = "password=?"; $types .= "s"; $params[] = $hash;
            $db->prepare("DELETE FROM user_sessions WHERE user_id=? AND session_token != ?")->bind_param("is", $uid, session_id()) || null;
            logActivity($uid, 'password_changed', 'Password changed via profile');
        }

        $qry = "UPDATE users SET " . implode(', ', $updates) . " WHERE id=?";
        $types .= "i"; $params[] = $uid;
        $stmt = $db->prepare($qry); $stmt->bind_param($types, ...$params); $stmt->execute();
        logActivity($uid, 'profile_updated', 'Profile updated successfully');
        header('Location: /admin/profile?saved=1'); exit;
    }
    header('Location: /admin/profile'); exit;
}

$stmt = $db->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $uid);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$myLogs  = (int)$db->query("SELECT COUNT(*) as c FROM activity_logs WHERE user_id=$uid")->fetch_assoc()['c'];
$myToday = (int)$db->query("SELECT COUNT(*) as c FROM activity_logs WHERE user_id=$uid AND DATE(created_at)=CURDATE()")->fetch_assoc()['c'];
$lastSessionRow = $db->query("SELECT created_at FROM user_sessions WHERE user_id=$uid ORDER BY created_at DESC LIMIT 1")->fetch_assoc();

$flashMsg  = '';
$flashType = 'success';
if (isset($_GET['saved'])) $flashMsg = 'Profile updated successfully.';
elseif (isset($_GET['err'])) { $flashMsg  = htmlspecialchars(urldecode($_GET['err'])); $flashType = 'error'; }

include __DIR__ . '/../includes/admin_header.php';
?>

<?php if ($flashMsg): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    showToast(<?= json_encode($flashMsg) ?>, <?= json_encode($flashType) ?>);
    history.replaceState(null, '', '/admin/profile');
});
</script>
<?php endif; ?>

<style>
:root { --pf-yellow: #FBA504; --pf-yd: #e8940a; --pf-blue: #25ABE1; --pf-navy: #0e4f72; --pf-green: #22c55e; --pf-red: #ef4444; --pf-border: #e4eaf0; --pf-shadow: 0 4px 24px rgba(14,79,114,0.07); }
.pf-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 28px; flex-wrap: wrap; gap: 14px; }
.pf-header h1 { font-size: 24px; font-weight: 900; color: var(--pf-navy); display: flex; align-items: center; gap: 10px; margin: 0; }
.pf-breadcrumb { display: flex; align-items: center; gap: 6px; font-size: 12px; color: #6c757d; margin-top: 5px; }
.pf-breadcrumb a { color: var(--pf-blue); text-decoration: none; }
.pf-layout { display: grid; grid-template-columns: 290px 1fr; gap: 24px; align-items: start; }
.pf-left-column { display: flex; flex-direction: column; gap: 20px; }
.pf-right-column { display: flex; flex-direction: column; }
.pf-card { background: #fff; border-radius: 20px; border: 1px solid var(--pf-border); box-shadow: var(--pf-shadow); overflow: hidden; margin-bottom: 0 !important; }
.pf-card-header { padding: 15px 22px; background: linear-gradient(135deg, #fafcff 0%, #fff 100%); border-bottom: 1px solid #f0f4f8; display: flex; align-items: center; gap: 10px; }
.pf-card-header h3 { margin: 0; font-size: 14px; font-weight: 800; color: var(--pf-navy); display: flex; align-items: center; gap: 8px; }
.pf-card-header h3 i { color: var(--pf-yellow); font-size: 16px; }
.pf-card-body { padding: 22px; }
.pf-avatar-wrap { text-align: center; padding: 28px 20px 22px; }
.pf-avatar-ring { position: relative; display: inline-block; margin-bottom: 18px; }
.pf-avatar-img, .pf-avatar-initials { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 4px solid var(--pf-yellow); box-shadow: 0 6px 24px rgba(251,165,4,0.25); display: block; }
.pf-avatar-initials { background: linear-gradient(135deg, var(--pf-blue), var(--pf-navy)); display: flex; align-items: center; justify-content: center; font-size: 38px; font-weight: 900; color: #fff; }
.pf-user-name { font-size: 18px; font-weight: 900; color: var(--pf-navy); margin-bottom: 7px; }
.pf-role-badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 14px; border-radius: 50px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; }
.pf-role-admin { background: rgba(251,165,4,0.12); color: var(--pf-yd); border: 1px solid rgba(251,165,4,0.3); }
.pf-role-user { background: rgba(37,171,225,0.1); color: var(--pf-blue); border: 1px solid rgba(37,171,225,0.25); }
.pf-user-email { margin-top: 12px; font-size: 13px; color: #6c757d; display: flex; align-items: center; justify-content: center; gap: 5px; word-break: break-all; }
.pf-user-joined { margin-top: 5px; font-size: 11px; color: #aab4c4; display: flex; align-items: center; justify-content: center; gap: 4px; }
.pf-stat-row { display: flex; align-items: center; justify-content: space-between; padding: 9px 0; border-bottom: 1px solid #f4f7fb; }
.pf-stat-row:last-child { border-bottom: none; }
.pf-stat-label { display: flex; align-items: center; gap: 7px; font-size: 13px; color: #6c757d; }
.pf-stat-val { font-size: 13px; font-weight: 800; }
.pf-security-banner { background: linear-gradient(135deg, rgba(14,79,114,0.04), rgba(37,171,225,0.06)); border: 1px solid rgba(37,171,225,0.2); border-radius: 12px; padding: 11px 14px; display: flex; align-items: flex-start; gap: 9px; margin-bottom: 24px; font-size: 12px; color: var(--pf-navy); }
.pf-security-banner i { color: var(--pf-blue); font-size: 16px; flex-shrink: 0; margin-top: 1px; }
.pf-form-group { margin-bottom: 20px; position: relative; }
.pf-label { display: block; font-size: 11.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; color: var(--pf-navy); margin-bottom: 8px; }
.pf-input { width: 100%; padding: 11px 14px; border: 1.5px solid var(--pf-border); border-radius: 10px; font-size: 13.5px; font-family: inherit; outline: none; background: #fafcff; color: #1a1a2e; transition: border 0.2s, box-shadow 0.2s; box-sizing: border-box; }
.pf-input-pwd { padding-right: 40px; }
.pf-input:focus { border-color: var(--pf-yellow); background: #fff; box-shadow: 0 0 0 3px rgba(251,165,4,0.1); }
.pf-input:disabled, .pf-input[readonly] { background: #f0f4f8; color: #8a94a6; cursor: not-allowed; border-color: #e4eaf0; }
.pf-hint { font-size: 11.5px; color: #8a94a6; margin-top: 6px; display: flex; align-items: flex-start; gap: 6px; line-height: 1.4; }
.pf-file-upload { display: flex; align-items: center; justify-content: space-between; gap: 10px; background: #fafcff; border: 1.5px dashed var(--pf-blue); border-radius: 10px; padding: 12px 16px; cursor: pointer; transition: all 0.2s; }
.pf-file-upload:hover { background: #f0f8ff; border-color: var(--pf-navy); }
.pf-file-upload input[type="file"] { display: none; }
.pf-file-text { font-size: 13px; font-weight: 700; color: var(--pf-navy); display: flex; align-items: center; gap: 8px; flex: 1; min-width: 0; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; }
.pf-separator { display: flex; align-items: center; text-align: center; margin: 30px 0; }
.pf-separator::before, .pf-separator::after { content: ''; flex: 1; border-bottom: 1px solid #e4eaf0; }
.pf-separator span { padding: 0 15px; font-size: 12px; font-weight: 800; color: #8a94a6; text-transform: uppercase; letter-spacing: 1px; white-space: nowrap; }
.pf-pwd-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 8px; }
.pf-pwd-rules { background: #f8fafc; border: 1px solid #ecf2f7; border-radius: 10px; padding: 12px 16px; margin-top: 15px; display: flex; flex-direction: column; gap: 8px; }
.pf-pwd-rule { display: flex; align-items: center; gap: 7px; font-size: 12.5px; color: #6c757d; font-weight: 600; line-height: 1.3; }
.pf-pwd-rule.ok { color: var(--pf-green); }
.pf-strength-bar-wrap { margin-top: 8px; display: flex; gap: 5px; width: 100%; }
.pf-strength-seg { flex: 1; height: 5px; border-radius: 5px; background: #e4eaf0; transition: background 0.3s; }
.pwd-toggle-icon { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #8a94a6; font-size: 16px; }
.btn-pf-save { display: flex; align-items: center; justify-content: center; width: 100%; gap: 10px; padding: 14px 24px; background: linear-gradient(135deg, var(--pf-yellow), var(--pf-yd)); color: #fff; border: none; border-radius: 12px; font-size: 15px; font-weight: 800; cursor: pointer; transition: all 0.25s; box-shadow: 0 4px 20px rgba(251,165,4,0.35); margin-top: 25px; }
.btn-pf-save:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(251,165,4,0.45); }
@media (max-width: 1100px) { .pf-layout { grid-template-columns: 260px 1fr; gap: 20px; } }
@media (max-width: 850px) { .pf-layout { display: flex; flex-direction: column; } .pf-left-column, .pf-right-column { display: contents; } .pf-card-avatar { order: 1; width: 100%; } .pf-card-stats { order: 2; width: 100%; } .pf-card-update { order: 3; width: 100%; } .pf-card-security { order: 4; width: 100%; } .pf-pwd-grid { grid-template-columns: 1fr; gap: 15px; } }
</style>

<div class="pf-header">
    <div>
        <h1><i class="bi bi-person-bounding-box" style="color:var(--pf-yellow);"></i> My Profile</h1>
        <div class="pf-breadcrumb"><a href="/admin/dashboard">Dashboard</a><i class="bi bi-chevron-right" style="font-size:10px;"></i>My Profile</div>
    </div>
</div>

<div class="pf-layout">
    <div class="pf-left-column">
        <div class="pf-card pf-card-avatar">
            <div class="pf-avatar-wrap">
                <div class="pf-avatar-ring">
                    <?php if (!empty($user['profile_image'])): ?>
                    <img src="<?= htmlspecialchars($user['profile_image']) ?>" class="pf-avatar-img" id="avatarPreview" alt="Profile photo">
                    <?php else: ?>
                    <div class="pf-avatar-initials" id="avatarPreviewInitials"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
                    <?php endif; ?>
                </div>
                <div class="pf-user-name" id="previewName"><?= htmlspecialchars($user['name']) ?></div>
                <span class="pf-role-badge <?= $isAdmin ? 'pf-role-admin' : 'pf-role-user' ?>">
                    <i class="bi bi-<?= $isAdmin ? 'shield-fill' : 'person-fill' ?>"></i> <?= ucfirst($user['role']) ?>
                </span>
                
                <!-- Email is shown here for BOTH admin and user under Member Since style -->
                <div class="pf-user-email">
                    <i class="bi bi-envelope-fill" style="color:var(--pf-blue);"></i>
                    <span id="previewEmail"><?= htmlspecialchars($user['email']) ?></span>
                </div>
                
                <div class="pf-user-joined"><i class="bi bi-calendar3"></i>Member since <?= date('M Y', strtotime($user['created_at'])) ?></div>
            </div>
        </div>

        <div class="pf-card pf-card-stats">
            <div class="pf-card-header"><h3><i class="bi bi-bar-chart-fill"></i> Activity Stats</h3></div>
            <div class="pf-card-body">
                <div class="pf-stat-row"><div class="pf-stat-label"><i class="bi bi-journal-text" style="color:var(--pf-blue);"></i> Total Actions</div><span class="pf-stat-val" style="color:var(--pf-blue);"><?= $myLogs ?></span></div>
                <div class="pf-stat-row"><div class="pf-stat-label"><i class="bi bi-calendar-day" style="color:var(--pf-yellow);"></i> Today</div><span class="pf-stat-val" style="color:var(--pf-yellow);"><?= $myToday ?></span></div>
                <div class="pf-stat-row"><div class="pf-stat-label"><i class="bi bi-clock-history" style="color:var(--pf-green);"></i> Last Login</div><span class="pf-stat-val" style="color:var(--pf-green);font-size:12px;"><?= $lastSessionRow ? date('M j, H:i', strtotime($lastSessionRow['created_at'])) : 'Now' ?></span></div>
            </div>
        </div>

        <div class="pf-card pf-card-security">
            <div class="pf-card-header"><h3><i class="bi bi-shield-check"></i> Security</h3></div>
            <div class="pf-card-body">
                <div class="pf-stat-row"><div class="pf-stat-label"><i class="bi bi-check-circle-fill" style="color:var(--pf-green);"></i> CSRF Protection</div><span style="font-size:11px;font-weight:800;color:var(--pf-green);">Active</span></div>
                <div class="pf-stat-row"><div class="pf-stat-label"><i class="bi bi-check-circle-fill" style="color:var(--pf-green);"></i> Rate Limiting</div><span style="font-size:11px;font-weight:800;color:var(--pf-green);">Active</span></div>
                <div class="pf-stat-row"><div class="pf-stat-label"><i class="bi bi-check-circle-fill" style="color:var(--pf-green);"></i> Strong Password</div><span style="font-size:11px;font-weight:800;color:var(--pf-green);">Enforced</span></div>
            </div>
        </div>
    </div>

    <div class="pf-right-column">
        <div class="pf-card pf-card-update">
            <div class="pf-card-header"><h3><i class="bi bi-gear-wide-connected"></i> Update Profile Information</h3></div>
            <div class="pf-card-body">
                <div class="pf-security-banner"><i class="bi bi-shield-lock-fill"></i><div>All inputs are sanitized securely. Old profile images are automatically removed. Strong passwords are dynamically enforced.</div></div>
                <form method="POST" enctype="multipart/form-data" autocomplete="off" id="masterProfileForm">
                    <input type="hidden" name="action" value="update_profile">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

                    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap:18px;">
                        <div class="pf-form-group" style="margin-bottom:0;">
                            <label class="pf-label">Full Name <span style="color:var(--pf-red);">*</span></label>
                            <input type="text" name="name" class="pf-input" required maxlength="80" minlength="2" value="<?= htmlspecialchars($user['name']) ?>" oninput="document.getElementById('previewName').innerText = this.value || 'Name'">
                        </div>
                        <?php if ($isAdmin): ?>
                        <div class="pf-form-group" style="margin-bottom:0;">
                            <label class="pf-label">Email Address (Current)</label>
                            <input type="email" class="pf-input" disabled value="<?= htmlspecialchars($user['email']) ?>">
                        </div>
                        <?php endif; ?>
                    </div>

                    <?php if ($isAdmin): ?>
                    <div style="height: 20px;"></div>
                    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap:18px;">
                        <div class="pf-form-group" style="margin-bottom:0;">
                            <label class="pf-label">New Email Address <span style="color:var(--pf-blue);font-size:9px;margin-left:5px;">(Admin Access)</span></label>
                            <input type="email" name="new_email" class="pf-input" placeholder="Enter new email address to change">
                        </div>
                        <div class="pf-form-group" style="margin-bottom:0;">
                            <label class="pf-label">Account Role</label>
                            <input type="text" class="pf-input" readonly value="<?= ucfirst($user['role']) ?>">
                        </div>
                    </div>
                    <?php endif; ?>

                    <div style="height: 20px;"></div>
                    <div class="pf-form-group">
                        <label class="pf-label">Profile Photo Upload</label>
                        <label class="pf-file-upload">
                            <div class="pf-file-text"><i class="bi bi-cloud-arrow-up-fill"></i><span id="fileNameText">Choose a new profile image...</span></div>
                            <input type="file" name="profile_image" id="avatarInput" accept="image/jpeg,image/png,image/gif,image/webp" onchange="previewAvatar(this)">
                        </label>
                        <div class="pf-hint"><i class="bi bi-image"></i> <span>High Quality JPG, PNG, WEBP. Max 5MB. <br><b>Old image will be permanently removed.</b></span></div>
                    </div>

                    <div class="pf-separator"><span>Security & Password</span></div>
                    <div style="background:#fffcf5; border:1px solid #fbe3b5; padding:12px 16px; border-radius:10px; margin-bottom:20px; font-size:12.5px; color:#a67c00; display:flex; align-items:flex-start; gap:8px;">
                        <i class="bi bi-info-circle-fill" style="margin-top:2px;"></i> <div><b>Optional:</b> Leave the password fields blank if you do not want to change your password.</div>
                    </div>

                    <div class="pf-pwd-grid">
                        <div class="pf-form-group" style="margin-bottom:0;">
                            <label class="pf-label">Current Password</label>
                            <div style="position:relative;"><input type="password" name="old_password" id="oldPwd" class="pf-input pf-input-pwd" autocomplete="new-password" placeholder="••••••••"><i class="bi bi-eye-slash pwd-toggle-icon" id="toggleOldPwd" onclick="toggleVisibility('oldPwd', 'toggleOldPwd')"></i></div>
                        </div>
                        <div class="pf-form-group" style="margin-bottom:0;">
                            <label class="pf-label">New Password</label>
                            <div style="position:relative;"><input type="password" name="new_password" id="newPwd" class="pf-input pf-input-pwd" minlength="8" autocomplete="new-password" placeholder="••••••••" oninput="checkPwdStrength(this.value); checkConfirm();"><i class="bi bi-eye-slash pwd-toggle-icon" id="toggleNewPwd" onclick="toggleVisibility('newPwd', 'toggleNewPwd')"></i></div>
                        </div>
                        <div class="pf-form-group" style="margin-bottom:0;">
                            <label class="pf-label">Confirm Password</label>
                            <div style="position:relative;"><input type="password" name="confirm_password" id="confPwd" class="pf-input pf-input-pwd" autocomplete="new-password" placeholder="••••••••" oninput="checkConfirm()"><i class="bi bi-eye-slash pwd-toggle-icon" id="toggleConfPwd" onclick="toggleVisibility('confPwd', 'toggleConfPwd')"></i></div>
                            <div class="pf-hint" id="confirmHint" style="margin-top:6px; min-height:18px;"></div>
                        </div>
                    </div>

                    <div style="margin-top: 15px;">
                        <div class="pf-strength-bar-wrap" id="strengthBar"><div class="pf-strength-seg" id="seg1"></div><div class="pf-strength-seg" id="seg2"></div><div class="pf-strength-seg" id="seg3"></div><div class="pf-strength-seg" id="seg4"></div></div>
                        <div class="pf-pwd-rules" id="pwdRules">
                            <div class="pf-pwd-rule" id="rule-len"><i class="bi bi-circle"></i> <span>At least 8 characters</span></div>
                            <div class="pf-pwd-rule" id="rule-upper"><i class="bi bi-circle"></i> <span>At least one uppercase letter (A–Z)</span></div>
                            <div class="pf-pwd-rule" id="rule-num"><i class="bi bi-circle"></i> <span>At least one number (0–9)</span></div>
                        </div>
                    </div>

                    <button type="submit" class="btn-pf-save"><i class="bi bi-save2-fill"></i> Save Profile</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewAvatar(input) {
    var fileText = document.getElementById('fileNameText');
    if (input.files && input.files[0]) {
        fileText.innerHTML = '<span>' + input.files[0].name + '</span>';
        var reader = new FileReader();
        reader.onload = function(e) {
            var img = document.getElementById('avatarPreview');
            var initials = document.getElementById('avatarPreviewInitials');
            if(img) { img.src = e.target.result; } 
            else if(initials) {
                var newImg = document.createElement('img');
                newImg.src = e.target.result; newImg.className = 'pf-avatar-img'; newImg.id = 'avatarPreview';
                initials.parentNode.replaceChild(newImg, initials);
            }
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        fileText.innerText = "Choose a new profile image...";
    }
}
function toggleVisibility(inputId, iconId) {
    var input = document.getElementById(inputId), icon = document.getElementById(iconId);
    if (input.type === 'password') { input.type = 'text'; icon.classList.replace('bi-eye-slash', 'bi-eye'); icon.style.color = 'var(--pf-blue)'; } 
    else { input.type = 'password'; icon.classList.replace('bi-eye', 'bi-eye-slash'); icon.style.color = '#8a94a6'; }
}
function checkPwdStrength(val) {
    var segs = [document.getElementById('seg1'), document.getElementById('seg2'), document.getElementById('seg3'), document.getElementById('seg4')];
    var rLen = document.getElementById('rule-len'), rUpr = document.getElementById('rule-upper'), rNum = document.getElementById('rule-num');
    var hasLen = val.length >= 8, hasUpper = /[A-Z]/.test(val), hasNum = /[0-9]/.test(val), hasSpec = /[^a-zA-Z0-9]/.test(val);
    function setRule(el, ok) { el.classList.toggle('ok', ok); el.querySelector('i').className = ok ? 'bi bi-check-circle-fill' : 'bi bi-circle'; }
    if (val.length > 0) { setRule(rLen, hasLen); setRule(rUpr, hasUpper); setRule(rNum, hasNum); } 
    else { setRule(rLen, false); setRule(rUpr, false); setRule(rNum, false); }
    var score = 0;
    if (hasLen) score++; if (hasUpper) score++; if (hasNum) score++; if (hasSpec && val.length >= 10) score++;
    var colors = ['#ef4444','#f97316','#FBA504','#22c55e'];
    var fgColor = score > 0 ? colors[score - 1] : '#e4eaf0';
    segs.forEach(function(s, i) { s.style.background = (i < score && val.length > 0) ? fgColor : '#e4eaf0'; });
}
function checkConfirm() {
    var np = document.getElementById('newPwd').value, cp = document.getElementById('confPwd').value, hint = document.getElementById('confirmHint');
    if (!cp && !np) { hint.innerHTML = ''; return; }
    if (!cp) { hint.innerHTML = ''; return; }
    if (np === cp) { hint.innerHTML = '<i class="bi bi-check-circle-fill" style="color:#22c55e;"></i> <span style="color:#22c55e;font-weight:700;">Passwords match</span>'; } 
    else { hint.innerHTML = '<i class="bi bi-x-circle-fill" style="color:#ef4444;"></i> <span style="color:#ef4444;font-weight:700;">Passwords do not match</span>'; }
}
</script>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>