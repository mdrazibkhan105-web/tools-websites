<?php
$sess        = requireAdmin();
$pageTitle   = 'Users';
$currentPath = 'users';
$db          = getDB();

// ===== Ensure Required Tables =====
$db->query("CREATE TABLE IF NOT EXISTS `user_page_permissions` (
    `id` int NOT NULL AUTO_INCREMENT,
    `user_id` int NOT NULL,
    `page_id` int NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `unique_user_page` (`user_id`,`page_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$db->query("CREATE TABLE IF NOT EXISTS `user_ip_alerts` (
    `id`         int NOT NULL AUTO_INCREMENT,
    `user_id`    int NOT NULL,
    `old_ip`     varchar(45) NOT NULL DEFAULT '',
    `new_ip`     varchar(45) NOT NULL,
    `is_read`    tinyint(1)  NOT NULL DEFAULT 0,
    `created_at` datetime    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// ===== Directory for Avatar Uploads =====
$uploadDir = __DIR__ . '/../../public/images/avatars/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

// ===== POST Actions =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // ---- Save User ----
    if ($action === 'save_user') {
        $id            = (int)($_POST['id']       ?? 0);
        $name          = trim($_POST['name']      ?? '');
        $email         = trim($_POST['email']     ?? '');
        $role          = in_array($_POST['role'] ?? '', ['administrator','user']) ? $_POST['role'] : 'user';
        $active        = isset($_POST['is_active']) ? 1 : 0;
        $password      = $_POST['password'] ?? '';
        $allowed_pages = isset($_POST['allowed_pages']) ? array_map('intval', $_POST['allowed_pages']) : [];
        $imagePath     = null;
        $successMsg    = '';

        if (!$name || !$email) {
            $saveErr = 'Name and email are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $saveErr = 'Invalid email address.';
        } else {
            // Password Policy Validation (Only if provided)
            if ($password) {
                if (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
                    $saveErr = 'Password must be at least 8 characters, containing 1 uppercase letter and 1 number.';
                    goto done_save;
                }
            } elseif ($id == 0) {
                $saveErr = 'Password is required for new users.';
                goto done_save;
            }

            // Handle Profile Image Upload (Original quality kept)
            if (!empty($_FILES['profile_image']['name'])) {
                $file = $_FILES['profile_image'];
                $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                if ($file['error'] === UPLOAD_ERR_OK && in_array($ext, $allowedExt)) {
                    $fname = 'avatar_' . time() . '_' . rand(1000,9999) . '.' . $ext;
                    if (move_uploaded_file($file['tmp_name'], $uploadDir . $fname)) {
                        $imagePath = '/public/images/avatars/' . $fname;
                    }
                } else {
                    $saveErr = 'Invalid image format or upload error.';
                    goto done_save;
                }
            }

            // Database Insertion / Update
            if ($id > 0) {
                $qry = "UPDATE users SET name=?, email=?, role=?, is_active=?";
                $types = "sssi";
                $params = [$name, $email, $role, $active];

                if ($password) {
                    $qry .= ", password=?";
                    $types .= "s";
                    $params[] = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
                }
                if ($imagePath !== null) {
                    $qry .= ", profile_image=?";
                    $types .= "s";
                    $params[] = $imagePath;
                }
                $qry .= " WHERE id=?";
                $types .= "i";
                $params[] = $id;

                $stmt = $db->prepare($qry);
                $stmt->bind_param($types, ...$params);
                $stmt->execute();
                $successMsg = 'User profile updated successfully.';
            } else {
                $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
                $img = $imagePath ?? '';
                $stmt = $db->prepare("INSERT INTO users (name, email, role, is_active, password, profile_image) VALUES (?,?,?,?,?,?)");
                $stmt->bind_param("sssiss", $name, $email, $role, $active, $hash, $img);
                if (!$stmt->execute()) { $saveErr = 'Email may already exist.'; goto done_save; }
                $id = $db->insert_id;
                $successMsg = 'New user account created successfully.';
            }

            // Always delete old permissions first
            $db->query("DELETE FROM user_page_permissions WHERE user_id=$id");

            if ($role === 'administrator') {
                // Admin gets ALL pages automatically
                $allPgRows = $db->query("SELECT id FROM pages WHERE is_active=1")->fetch_all(MYSQLI_ASSOC);
                foreach ($allPgRows as $pg) {
                    $pgid = (int)$pg['id'];
                    $db->query("INSERT IGNORE INTO user_page_permissions (user_id, page_id) VALUES ($id, $pgid)");
                }
            } else {
                // User gets only selected pages
                foreach ($allowed_pages as $page_id) {
                    $pid = (int)$page_id;
                    if ($pid > 0) {
                        $db->query("INSERT IGNORE INTO user_page_permissions (user_id, page_id) VALUES ($id, $pid)");
                    }
                }
            }

            logActivity($sess['user_id'], 'user_saved', "User: $email");
            header('Location: /admin/users?saved=' . urlencode($successMsg));
            exit;
        }
        done_save:;
    }

    // ---- Delete User (never admins) ----
    if ($action === 'delete_user') {
        $id   = (int)$_POST['id'];
        $urow = $db->query("SELECT role, name, profile_image FROM users WHERE id=$id")->fetch_assoc();
        if (!$urow || $urow['role'] === 'administrator') {
            $saveErr = 'Administrator accounts cannot be deleted.';
        } elseif ($id == $sess['user_id']) {
            $saveErr = 'You cannot delete your own account.';
        } else {
            $uName = $urow['name'];
            $uImg  = $urow['profile_image'] ?? '';
            
            // Delete user image from the server directory dynamically (Skip default demo avatar)
            if (!empty($uImg) && $uImg !== '/public/images/avatars/avatar_1774199696_9312.png') {
                $imgFilePath = __DIR__ . '/../..' . $uImg;
                if (file_exists($imgFilePath) && is_file($imgFilePath)) {
                    unlink($imgFilePath);
                }
            }

            $db->query("DELETE FROM users WHERE id=$id AND role='user'");
            $db->query("DELETE FROM user_page_permissions WHERE user_id=$id");
            $db->query("DELETE FROM user_ip_alerts WHERE user_id=$id");
            logActivity($sess['user_id'], 'user_deleted', "User ID: $id");
            header('Location: /admin/users?saved=' . urlencode("User account ($uName) permanently deleted."));
            exit;
        }
    }

    // ---- Toggle Active/Inactive (user role only) ----
    if ($action === 'toggle_user') {
        $id   = (int)$_POST['id'];
        $urow = $db->query("SELECT role FROM users WHERE id=$id")->fetch_assoc();
        if ($urow && $urow['role'] !== 'administrator' && $id != $sess['user_id']) {
            $db->query("UPDATE users SET is_active=NOT is_active WHERE id=$id AND role='user'");
            logActivity($sess['user_id'], 'user_toggled', "Toggled status for user ID: $id");
            header('Location: /admin/users?saved=' . urlencode("User account status successfully updated."));
            exit;
        }
        header('Location: /admin/users');
        exit;
    }

    // ---- Block IP from Users table ----
    if ($action === 'block_user_ip') {
        $target_uid = (int)$_POST['target_user_id'];
        $urow = $db->query("SELECT role FROM users WHERE id=$target_uid")->fetch_assoc();
        if ($urow && $urow['role'] !== 'administrator') {
            $iprow = $db->query("SELECT ip_address FROM user_sessions WHERE user_id=$target_uid ORDER BY created_at DESC LIMIT 1")->fetch_assoc();
            $ip    = $iprow['ip_address'] ?? '';
            if ($ip && filter_var($ip, FILTER_VALIDATE_IP)) {
                $uid    = (int)$sess['user_id'];
                $reason = 'Blocked from Users page';
                $stmt   = $db->prepare("INSERT INTO ip_blocks (ip_address, reason, blocked_by) VALUES (?,?,?) ON DUPLICATE KEY UPDATE reason=VALUES(reason), blocked_by=VALUES(blocked_by)");
                $stmt->bind_param("ssi", $ip, $reason, $uid);
                $stmt->execute();
                logActivity($uid, 'ip_blocked', "Blocked IP $ip for user ID $target_uid");
                header('Location: /admin/users?saved=' . urlencode("IP Address $ip has been blocked successfully."));
                exit;
            }
        }
        header('Location: /admin/users');
        exit;
    }

    // ---- Block IP from Alert ----
    if ($action === 'block_alert_ip') {
        $alert_id  = (int)$_POST['alert_id'];
        $alert_row = $db->query("SELECT * FROM user_ip_alerts WHERE id=$alert_id")->fetch_assoc();
        if ($alert_row) {
            $ip  = $alert_row['new_ip'];
            $uid = (int)$sess['user_id'];
            if ($ip && filter_var($ip, FILTER_VALIDATE_IP)) {
                $reason = 'Blocked — IP change alert #'.$alert_id;
                $stmt   = $db->prepare("INSERT INTO ip_blocks (ip_address, reason, blocked_by) VALUES (?,?,?) ON DUPLICATE KEY UPDATE reason=VALUES(reason), blocked_by=VALUES(blocked_by)");
                $stmt->bind_param("ssi", $ip, $reason, $uid);
                $stmt->execute();
                logActivity($uid, 'ip_blocked', "Alert block: IP $ip");
            }
            $db->query("UPDATE user_ip_alerts SET is_read=1 WHERE id=$alert_id");
        }
        header('Location: /admin/users?saved=' . urlencode("Suspicious IP address blocked successfully.") . '&tab=alert');
        exit;
    }

    // ---- Dismiss single alert ----
    if ($action === 'dismiss_alert') {
        $aid = (int)$_POST['alert_id'];
        $db->query("UPDATE user_ip_alerts SET is_read=1 WHERE id=$aid");
        header('Location: /admin/users?saved=' . urlencode("Security alert dismissed.") . '&tab=alert');
        exit;
    }

    // ---- Dismiss all alerts ----
    if ($action === 'dismiss_all_alerts') {
        $db->query("UPDATE user_ip_alerts SET is_read=1");
        header('Location: /admin/users?saved=' . urlencode("All security alerts dismissed.") . '&tab=alert');
        exit;
    }

    // ---- Unblock IP ----
    if ($action === 'unblock_ip') {
        $bid  = (int)$_POST['block_id'];
        $brow = $db->query("SELECT ip_address FROM ip_blocks WHERE id=$bid")->fetch_assoc();
        $ip   = $brow['ip_address'] ?? '';
        $db->query("DELETE FROM ip_blocks WHERE id=$bid");
        logActivity($sess['user_id'], 'ip_unblocked', "Unblocked IP: $ip");
        header('Location: /admin/users?saved=' . urlencode("IP Address unblocked successfully.") . '&tab=blocked');
        exit;
    }
}

// ===== Auto-generate IP Change Alerts =====
// Find users who logged in from more than one distinct IP
$multiIPSessions = $db->query("
    SELECT user_id, ip_address, MIN(created_at) AS first_seen
    FROM user_sessions
    GROUP BY user_id, ip_address
    ORDER BY user_id ASC, first_seen ASC
")->fetch_all(MYSQLI_ASSOC);

$userIPHistory = [];
foreach ($multiIPSessions as $s) {
    $userIPHistory[$s['user_id']][] = $s['ip_address'];
}
foreach ($userIPHistory as $uid => $ipList) {
    $uniqueIPs = array_unique($ipList);
    if (count($uniqueIPs) <= 1) continue;
    $firstIP   = $uniqueIPs[0];
    foreach (array_slice($uniqueIPs, 1) as $newIP) {
        if ($newIP === $firstIP) continue;
        $eFirst  = addslashes($firstIP);
        $eNew    = addslashes($newIP);
        $exists  = $db->query("SELECT id FROM user_ip_alerts WHERE user_id=$uid AND old_ip='$eFirst' AND new_ip='$eNew' LIMIT 1")->fetch_assoc();
        if (!$exists) {
            $db->query("INSERT INTO user_ip_alerts (user_id, old_ip, new_ip, is_read) VALUES ($uid,'$eFirst','$eNew',0)");
        }
    }
}

// ===== Fetch All Data =====
$users = $db->query("
    SELECT u.*,
           (SELECT s.ip_address FROM user_sessions s WHERE s.user_id=u.id ORDER BY s.created_at DESC LIMIT 1) AS last_ip,
           (SELECT COUNT(*) FROM ip_blocks ib JOIN user_sessions s2 ON ib.ip_address=s2.ip_address WHERE s2.user_id=u.id) AS is_ip_blocked
    FROM users u
    ORDER BY u.created_at DESC
")->fetch_all(MYSQLI_ASSOC);

$allPages = $db->query("SELECT id, title, slug, page_type FROM pages WHERE is_active=1 ORDER BY title ASC")->fetch_all(MYSQLI_ASSOC);

$alertsUnread = $db->query("
    SELECT a.*, u.name AS user_name, u.email AS user_email, u.profile_image, u.role
    FROM user_ip_alerts a JOIN users u ON a.user_id=u.id
    WHERE a.is_read=0 ORDER BY a.created_at DESC
")->fetch_all(MYSQLI_ASSOC);

$alertsAll = $db->query("
    SELECT a.*, u.name AS user_name, u.email AS user_email, u.profile_image, u.role
    FROM user_ip_alerts a JOIN users u ON a.user_id=u.id
    ORDER BY a.is_read ASC, a.created_at DESC LIMIT 100
")->fetch_all(MYSQLI_ASSOC);

$blockedIPUsers = $db->query("
    SELECT ib.*, u2.name AS blocker_name,
           (SELECT u.name FROM user_sessions s JOIN users u ON s.user_id=u.id WHERE s.ip_address=ib.ip_address ORDER BY s.created_at DESC LIMIT 1) AS aff_name,
           (SELECT u.email FROM user_sessions s JOIN users u ON s.user_id=u.id WHERE s.ip_address=ib.ip_address ORDER BY s.created_at DESC LIMIT 1) AS aff_email,
           (SELECT u.profile_image FROM user_sessions s JOIN users u ON s.user_id=u.id WHERE s.ip_address=ib.ip_address ORDER BY s.created_at DESC LIMIT 1) AS aff_image,
           (SELECT u.role FROM user_sessions s JOIN users u ON s.user_id=u.id WHERE s.ip_address=ib.ip_address ORDER BY s.created_at DESC LIMIT 1) AS aff_role
    FROM ip_blocks ib LEFT JOIN users u2 ON ib.blocked_by=u2.id
    ORDER BY ib.created_at DESC
")->fetch_all(MYSQLI_ASSOC);

// Stats
$totalUsers    = count($users);
$totalAdmins   = count(array_filter($users, fn($u) => $u['role'] === 'administrator'));
$totalRegUsers = count(array_filter($users, fn($u) => $u['role'] === 'user'));
$totalActive   = count(array_filter($users, fn($u) => $u['is_active'] == 1));
$totalInactive = count(array_filter($users, fn($u) => $u['is_active'] == 0));
$totalBlocked  = count(array_filter($users, fn($u) => $u['is_ip_blocked'] > 0));
$totalAlerts   = count($alertsUnread);

// Perms map
$permsRes     = $db->query("SELECT user_id, page_id FROM user_page_permissions");
$userPermsMap = [];
while ($row = $permsRes->fetch_assoc()) {
    $userPermsMap[$row['user_id']][] = (int)$row['page_id'];
}

// Which tab to auto-open?
$autoTab = $_GET['tab'] ?? 'all';

// Avatar helper
function uAvatar(string $name, string $img, string $role, int $sz = 38): string {
    $i   = strtoupper(substr($name ?: 'U', 0, 1));
    $clr = ($role === 'administrator') ? 'linear-gradient(135deg,#FBA504,#e8940a)' : 'linear-gradient(135deg,#25ABE1,#0e4f72)';
    $ringCss = ($role === 'administrator') ? 'border: 2px solid #FBA504; box-shadow: 0 2px 8px rgba(251,165,4,0.3); padding: 2px;' : 'border: 1px solid #e4eaf0;';

    if (!empty($img)) {
        return '<img src="'.htmlspecialchars($img).'" alt="'.htmlspecialchars($name).'"
                     style="width:'.$sz.'px;height:'.$sz.'px;border-radius:50%;object-fit:cover;flex-shrink:0;'.$ringCss.'">';
    }
    return '<div style="width:'.$sz.'px;height:'.$sz.'px;border-radius:50%;background:'.$clr.';
                        display:flex;align-items:center;justify-content:center;
                        font-size:'.round($sz*.38).'px;font-weight:800;color:#fff;
                        flex-shrink:0;'.$ringCss.'">'
           .htmlspecialchars($i).'</div>';
}

include __DIR__ . '/../includes/admin_header.php';
?>

<style>
:root{--u-yellow:#FBA504;--u-yd:#e8940a;--u-blue:#25ABE1;--u-navy:#0e4f72;--u-green:#22c55e;--u-red:#ef4444;--u-orange:#f97316;--u-shadow:0 4px 24px rgba(14,79,114,.08)}

/* Page header */
.u-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:14px}
.u-header h1{font-size:24px;font-weight:900;color:var(--u-navy);display:flex;align-items:center;gap:10px}
.u-bc{display:flex;align-items:center;gap:6px;font-size:12px;color:#6c757d;margin-top:4px}
.u-bc a{color:var(--u-blue);text-decoration:none}

/* Add button */
.btn-add-user{display:inline-flex;align-items:center;gap:8px;padding:10px 22px;background:var(--u-yellow);color:#fff;border:none;border-radius:12px;font-size:14px;font-weight:700;cursor:pointer;transition:all .25s;box-shadow:0 4px 16px rgba(251,165,4,.3)}
.btn-add-user:hover{background:var(--u-yd);transform:translateY(-2px);box-shadow:0 8px 24px rgba(251,165,4,.4)}

/* Stats grid — 7 columns on desktop: all cards in ONE single row */
.u-stats-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:9px;margin-bottom:22px}

/* Stat card — horizontal: icon left, number+label right */
.u-stat-card{
    background:#fff;border-radius:12px;
    padding:14px 13px;
    border:1.5px solid #e4eaf0;
    box-shadow:0 2px 10px rgba(14,79,114,.07);
    cursor:pointer;transition:all .22s;
    position:relative;overflow:hidden;
    display:flex;align-items:center;gap:11px;
    min-width:0;
}
/* Left accent stripe */
.u-stat-card::before{
    content:'';position:absolute;
    top:0;left:0;bottom:0;width:3px;
    background:var(--cc,#25ABE1);
    border-radius:11px 0 0 11px;
}
.u-stat-card:hover{
    transform:translateY(-2px);
    box-shadow:0 5px 18px rgba(14,79,114,.11);
    border-color:var(--cc,#25ABE1);
}
.u-stat-card.active{
    border-color:var(--cc,#25ABE1);
    box-shadow:0 4px 14px rgba(0,0,0,.08);
    background:linear-gradient(135deg,#fff,#f8fcff);
}
/* Icon box — left */
.u-stat-icon{
    width:40px;height:40px;border-radius:11px;
    display:flex;align-items:center;justify-content:center;
    font-size:17px;flex-shrink:0;
    transition:all .22s;position:relative;
}
.u-stat-card:hover .u-stat-icon{
    transform:scale(1.08);
    box-shadow:0 0 0 3px rgba(0,0,0,.04);
}
/* Right content */
.u-stat-info{flex:1;min-width:0}
.u-stat-val{font-size:22px;font-weight:900;line-height:1}
.u-stat-lbl{font-size:10px;color:#6c757d;margin-top:3px;font-weight:700;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
/* Alert pulsing badge on icon */
.u-alert-badge{
    position:absolute;top:-3px;right:-3px;
    min-width:15px;height:15px;border-radius:50px;
    background:var(--u-red);color:#fff;
    font-size:8px;font-weight:900;
    display:flex;align-items:center;justify-content:center;
    padding:0 3px;border:1.5px solid #fff;
    animation:aBadge 1.8s infinite;z-index:2;
}
@keyframes aBadge{0%,100%{box-shadow:0 0 0 0 rgba(239,68,68,.4)}50%{box-shadow:0 0 0 5px rgba(239,68,68,0)}}

/* Sections */
.u-section{margin-bottom:20px}
.u-hidden{display:none!important}

/* Table card */
.u-tcard{background:#fff;border-radius:18px;border:1px solid #e4eaf0;box-shadow:var(--u-shadow);overflow:hidden}
.u-thead-row{padding:18px 22px;border-bottom:1px solid #f0f4f8;display:flex;align-items:center;justify-content:space-between;background:linear-gradient(135deg,#fafcff,#fff);flex-wrap:wrap;gap:10px}
.u-ttitle{font-size:15px;font-weight:800;color:var(--u-navy);display:flex;align-items:center;gap:8px}
.u-search{display:flex;align-items:center;gap:7px;background:#f4f7fb;border:1.5px solid #e4eaf0;border-radius:9px;padding:6px 12px;min-width:200px;transition:border .2s}
.u-search:focus-within{border-color:var(--u-blue);background:#fff}
.u-search i{color:#aab4c4;font-size:13px}
.u-search input{border:none;background:transparent;outline:none;font-size:12px;color:#1a1a2e;width:100%}

/* Table */
.u-twrap{overflow-x:auto;-webkit-overflow-scrolling:touch}
.u-table{width:100%;border-collapse:collapse}
.u-table thead th{background:#f4f7fb;padding:10px 14px;text-align:left;font-size:10px;font-weight:800;color:#8a94a6;text-transform:uppercase;letter-spacing:.7px;border-bottom:2px solid #e4eaf0;white-space:nowrap}
.u-table tbody td{padding:13px 14px;border-bottom:1px solid #f4f7fb;font-size:13px;vertical-align:middle;white-space:nowrap}
.u-table tbody tr{transition:background .15s}
.u-table tbody tr:hover{background:#fafcff}
.u-table tbody tr:last-child td{border-bottom:none}
.u-table .alert-new{background:rgba(249,115,22,.04)!important}
.u-table .alert-new:hover{background:rgba(249,115,22,.08)!important}

/* User cell */
.u-ucell{display:flex;align-items:center;gap:10px}
.u-uname{font-size:13px;font-weight:700;color:#1a1a2e}
.u-uemail{font-size:11px;color:#8a94a6;margin-top:1px}

/* Badges */
.ubg{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:50px;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap}
.ubg-admin  {background:rgba(251,165,4,.12);color:var(--u-yellow);border:1px solid rgba(251,165,4,.25)}
.ubg-user   {background:rgba(37,171,225,.1); color:var(--u-blue);  border:1px solid rgba(37,171,225,.2)}
.ubg-active {background:rgba(34,197,94,.1);  color:var(--u-green); border:1px solid rgba(34,197,94,.2)}
.ubg-off    {background:rgba(239,68,68,.08); color:var(--u-red);   border:1px solid rgba(239,68,68,.2)}
.ubg-block  {background:rgba(239,68,68,.12); color:var(--u-red);   border:1px solid rgba(239,68,68,.3)}
.ubg-alert  {background:rgba(249,115,22,.1); color:var(--u-orange);border:1px solid rgba(249,115,22,.2)}

/* IP chip */
.ipc{display:inline-flex;align-items:center;gap:5px;background:#1a1a2e;color:#e2e8f0;padding:4px 10px;border-radius:7px;font-size:11px;font-family:'Courier New',monospace;font-weight:700;white-space:nowrap}
.ipc.red{background:rgba(239,68,68,.1);color:var(--u-red);border:1px solid rgba(239,68,68,.25)}
.ipc.org{background:rgba(249,115,22,.1);color:var(--u-orange);border:1px solid rgba(249,115,22,.25)}

/* Toggle */
.utgl{position:relative;display:inline-block;width:42px;height:22px}
.utgl input{opacity:0;width:0;height:0;position:absolute}
.uslider{position:absolute;cursor:pointer;inset:0;border-radius:22px;transition:background .3s;border:1.5px solid rgba(0,0,0,.07)}
.uslider::before{content:'';position:absolute;width:16px;height:16px;border-radius:50%;left:2px;top:50%;transform:translateY(-50%);background:#fff;box-shadow:0 2px 5px rgba(0,0,0,.2);transition:left .3s}
.utgl input:checked+.uslider{background:var(--u-green);border-color:rgba(34,197,94,.3)}
.utgl input:not(:checked)+.uslider{background:#cbd5e1}
.utgl input:checked+.uslider::before{left:22px}

/* Action buttons */
.uacts{display:flex;align-items:center;gap:5px;flex-wrap:nowrap}
.ubtn-edit   {display:inline-flex;align-items:center;gap:4px;padding:5px 10px;background:#e8f6fd;color:var(--u-blue);border:1.5px solid rgba(37,171,225,.25);border-radius:7px;font-size:11px;font-weight:700;cursor:pointer;transition:all .2s}
.ubtn-edit:hover{background:var(--u-blue);color:#fff;border-color:var(--u-blue)}
.ubtn-blk    {display:inline-flex;align-items:center;gap:4px;padding:5px 10px;background:rgba(249,115,22,.08);color:var(--u-orange);border:1.5px solid rgba(249,115,22,.2);border-radius:7px;font-size:11px;font-weight:700;cursor:pointer;transition:all .2s}
.ubtn-blk:hover{background:var(--u-orange);color:#fff}
.ubtn-unblk  {display:inline-flex;align-items:center;gap:4px;padding:5px 10px;background:rgba(34,197,94,.08);color:var(--u-green);border:1.5px solid rgba(34,197,94,.2);border-radius:7px;font-size:11px;font-weight:700;cursor:pointer;transition:all .2s}
.ubtn-unblk:hover{background:var(--u-green);color:#fff}
.ubtn-del    {display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:rgba(239,68,68,.08);color:var(--u-red);border:1.5px solid rgba(239,68,68,.2);border-radius:7px;font-size:13px;cursor:pointer;transition:all .2s}
.ubtn-del:hover{background:var(--u-red);color:#fff}
.ubtn-dim    {display:inline-flex;align-items:center;gap:4px;padding:5px 10px;background:#f4f7fb;color:#6c757d;border:1.5px solid #e4eaf0;border-radius:7px;font-size:11px;font-weight:700;cursor:pointer;transition:all .2s}
.ubtn-dim:hover{background:#e8edf4;color:var(--u-navy)}

/* Perms */
.ppill{font-size:10px;font-weight:700;padding:2px 8px;border-radius:50px;background:#f4f7fb;color:#4a5568;border:1px solid #e4eaf0;white-space:nowrap}
.ppill-all{background:rgba(34,197,94,.1);color:var(--u-green);border-color:rgba(34,197,94,.2)}

/* Empty */
.uempty{text-align:center;padding:50px 20px;color:#6c757d}
.uempty i{font-size:44px;display:block;margin-bottom:12px;opacity:.2}
.uempty p{font-size:14px;font-weight:600;color:#4a5568;margin-bottom:4px}

/* ===== MODAL ===== */
.u-mo{position:fixed;inset:0;background:rgba(14,79,114,.45);backdrop-filter:blur(5px);z-index:9999;display:none;align-items:center;justify-content:center;padding:20px}
.u-mo.show{display:flex}
.u-mbox{background:#fff;border-radius:22px;width:100%;max-width:680px;max-height:92vh;overflow-y:auto;box-shadow:0 30px 80px rgba(0,0,0,.2);animation:moIn .3s cubic-bezier(.34,1.56,.64,1)}
@keyframes moIn{from{opacity:0;transform:translateY(40px) scale(.97)}to{opacity:1;transform:translateY(0) scale(1)}}
.u-mh{padding:22px 28px 16px;border-bottom:1px solid #f0f4f8;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;background:#fff;z-index:2;border-radius:22px 22px 0 0}
.u-mh h2{font-size:18px;font-weight:900;color:var(--u-navy);display:flex;align-items:center;gap:9px}
.u-mx{width:34px;height:34px;border-radius:9px;border:1.5px solid #e4eaf0;background:#f4f7fb;color:#6c757d;font-size:17px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .2s}
.u-mx:hover{background:#fef2f2;border-color:var(--u-red);color:var(--u-red)}
.u-mb{padding:24px 28px}
.u-mf{padding:16px 28px;border-top:1px solid #f0f4f8;background:#fafcff;display:flex;gap:10px;justify-content:flex-end;position:sticky;bottom:0;border-radius:0 0 22px 22px}
.ufl{display:block;font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.5px;color:var(--u-navy);margin-bottom:7px}
.ufl span{color:var(--u-red);margin-left:2px}
.ufc{width:100%;padding:11px 14px;border:1.5px solid #e4eaf0;border-radius:10px;font-size:13px;outline:none;background:#fafcff;color:#1a1a2e;transition:border .2s,box-shadow .2s;font-family:inherit}
.ufc:focus{border-color:var(--u-blue);background:#fff;box-shadow:0 0 0 3px rgba(37,171,225,.1)}
.ufc::placeholder{color:#b0bac9}
.ufg{margin-bottom:18px}
.u2c{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.pbox{border:1.5px solid #e4eaf0;border-radius:12px;overflow:hidden;max-height:220px;overflow-y:auto}
.pbox::-webkit-scrollbar{width:4px}
.pbox::-webkit-scrollbar-thumb{background:#e4eaf0;border-radius:2px}
.pitem{display:flex;align-items:center;gap:10px;padding:10px 14px;border-bottom:1px solid #f4f7fb;cursor:pointer;transition:background .15s}
.pitem:last-child{border-bottom:none}
.pitem:hover{background:#f4f7fb}
.pitem input{width:15px;height:15px;accent-color:var(--u-blue);cursor:pointer;flex-shrink:0}
.pname{font-size:12px;font-weight:600;color:#1a1a2e}
.pslug{font-size:11px;color:#8a94a6;font-family:'Courier New',monospace}
.ptyp{margin-left:auto;font-size:10px;font-weight:700;padding:2px 8px;border-radius:50px;background:#f0f4f8;color:#6c757d}
.uckrow{display:flex;align-items:center;gap:10px;padding:10px 14px;background:#f4f7fb;border-radius:10px;cursor:pointer}
.uckrow input{width:16px;height:16px;accent-color:var(--u-green);cursor:pointer}
.uckl{font-size:13px;font-weight:700;color:var(--u-navy);cursor:pointer;user-select:none}
.ubtn-save{display:inline-flex;align-items:center;gap:8px;padding:11px 26px;background:var(--u-yellow);color:#fff;border:none;border-radius:12px;font-size:14px;font-weight:700;cursor:pointer;transition:all .25s;box-shadow:0 4px 16px rgba(251,165,4,.3)}
.ubtn-save:hover{background:var(--u-yd);transform:translateY(-1px)}
.ubtn-cnl{display:inline-flex;align-items:center;gap:8px;padding:11px 20px;background:#f4f7fb;color:#6c757d;border:1.5px solid #e4eaf0;border-radius:12px;font-size:14px;font-weight:700;cursor:pointer;transition:all .2s}
.ubtn-cnl:hover{background:#e8edf4;color:var(--u-navy)}

/* Password Requirements Box (Desktop Row, Mobile Column) */
.u-pwd-rules { 
    background: #f8fafc; border: 1px solid #ecf2f7; border-radius: 8px; 
    padding: 10px 14px; margin-top: 8px; 
    display: flex; flex-direction: row; gap: 15px; justify-content: space-between; align-items: center; 
}
.u-pwd-rule { font-size: 11px; color: #6c757d; display: flex; align-items: center; gap: 6px; transition: color 0.2s; font-weight:600; white-space: nowrap; }
.u-pwd-rule i { font-size: 10px; transition: color 0.2s; }
.u-pwd-rule.ok { color: var(--u-green); }
.u-pwd-rule.ok i { color: var(--u-green); }
.u-pwd-rule.invalid { color: var(--u-red); }
.u-pwd-rule.invalid i { color: var(--u-red); }

/* Responsive */
@media(max-width:1400px){.u-stats-grid{grid-template-columns:repeat(7,1fr);gap:7px}}
@media(max-width:1100px){.u-stats-grid{grid-template-columns:repeat(4,1fr);gap:8px}}
@media(max-width:991px) {.u-stats-grid{grid-template-columns:repeat(4,1fr);gap:7px}}
@media(max-width:767px) {
    .u-stats-grid{grid-template-columns:repeat(3,1fr);gap:7px}
    .u-header{flex-direction:row;align-items:center;justify-content:space-between;flex-wrap:nowrap}
    .u-header h1{font-size:18px}
    .btn-add-user{width:auto;padding:8px 12px;font-size:12px;justify-content:center;white-space:nowrap}
    .u-thead-row{flex-direction:column;align-items:flex-start}
    .u-search{min-width:100%;width:100%}
    .u-mb{padding:18px}.u-mh{padding:18px}.u-mf{padding:14px 18px;flex-wrap:wrap}
    .ubtn-save,.ubtn-cnl{flex:1;justify-content:center}
    .u2c{grid-template-columns:1fr}
    .u-pwd-rules { flex-direction: column; align-items: flex-start; gap: 8px; }
}
@media(max-width:480px){
    .u-stats-grid{grid-template-columns:repeat(2,1fr);gap:6px}
    .u-stat-val{font-size:16px}
    .u-stat-icon{width:30px;height:30px;font-size:13px}
    .u-stat-lbl{font-size:9px}
    .u-header h1{font-size:16px}
}

/* ===== CUSTOM CONFIRM DIALOG (replaces browser confirm/alert) ===== */
.u-confirm-overlay{
    position:fixed;inset:0;background:rgba(14,79,114,.45);
    backdrop-filter:blur(5px);z-index:99999;
    display:none;align-items:center;justify-content:center;padding:20px;
}
.u-confirm-overlay.show{display:flex; animation:moIn .25s ease;}
.u-confirm-box{
    background:#fff;border-radius:18px;
    width:100%;max-width:380px;
    box-shadow:0 24px 64px rgba(0,0,0,.18);
    overflow:hidden;
}
.u-confirm-icon{
    width:56px;height:56px;border-radius:50%;
    display:flex;align-items:center;justify-content:center;
    font-size:24px;margin:0 auto 12px;
}
.u-confirm-body{padding:28px 24px 20px;text-align:center}
.u-confirm-title{font-size:16px;font-weight:900;color:#1a1a2e;margin-bottom:6px}
.u-confirm-msg{font-size:13px;color:#6c757d;line-height:1.6}
.u-confirm-actions{
    padding:16px 20px;border-top:1px solid #f0f4f8;
    display:flex;gap:10px;background:#fafcff;
}
.u-conf-yes{
    flex:1;padding:11px;border:none;border-radius:10px;
    font-size:13px;font-weight:700;cursor:pointer;
    transition:all .2s;display:flex;align-items:center;justify-content:center;gap:6px;
}
.u-conf-no{
    padding:11px 20px;border-radius:10px;font-size:13px;font-weight:700;
    cursor:pointer;background:#f4f7fb;color:#6c757d;
    border:1.5px solid #e4eaf0;transition:all .2s;
}
.u-conf-no:hover{background:#e8edf4;color:#1a1a2e}
</style>

<?php /* Flash messages — shown via JS toast, URL cleaned immediately */ ?>
<?php
$flashMsg  = '';
$flashType = 'success';
if (isset($_GET['saved']) && !isset($_GET['tab']))   { $flashMsg = htmlspecialchars(urldecode($_GET['saved'])); if ($flashMsg === '1') $flashMsg = 'Changes saved successfully.'; }
elseif (isset($_GET['saved']) && isset($_GET['tab'])){ $flashMsg = htmlspecialchars(urldecode($_GET['saved'])); }
elseif (isset($_GET['deleted']))                     { $flashMsg = 'User deleted successfully.'; }
elseif (isset($_GET['unblocked']))                   { $flashMsg = 'IP address unblocked successfully.'; }
elseif (isset($_GET['blocked_alert']))               { $flashMsg = 'IP blocked from alert.'; }
elseif (!empty($saveErr))                            { $flashMsg = htmlspecialchars($saveErr); $flashType = 'error'; }
?>
<?php if ($flashMsg): ?>
<script>
document.addEventListener('DOMContentLoaded', function(){
    // Show toast
    if(typeof showToast === 'function') {
        showToast(<?= json_encode($flashMsg) ?>, <?= json_encode($flashType) ?>);
    }
    // Clean URL — remove all query params except tab
    var tab = new URLSearchParams(window.location.search).get('tab');
    var clean = '/admin/users' + (tab ? '?tab=' + encodeURIComponent(tab) : '');
    history.replaceState(null, '', clean);
});
</script>
<?php endif; ?>

<div class="u-confirm-overlay" id="uConfirmOverlay">
    <div class="u-confirm-box">
        <div class="u-confirm-body">
            <div class="u-confirm-icon" id="uConfirmIcon">⚠️</div>
            <div class="u-confirm-title" id="uConfirmTitle">Are you sure?</div>
            <div class="u-confirm-msg"   id="uConfirmMsg">This action cannot be undone.</div>
        </div>
        <div class="u-confirm-actions">
            <button class="u-conf-yes" id="uConfirmYes">Confirm</button>
            <button class="u-conf-no"  id="uConfirmNo" onclick="uConfirmClose()">Cancel</button>
        </div>
    </div>
</div>

<div class="u-header">
    <div>
        <h1><i class="bi bi-people-fill" style="color:var(--u-yellow)"></i> Users</h1>
        <div class="u-bc">
            <a href="/admin/dashboard">Dashboard</a>
            <i class="bi bi-chevron-right" style="font-size:10px"></i> Users
        </div>
    </div>
    <button class="btn-add-user" onclick="openAddModal()">
        <i class="bi bi-person-plus-fill"></i> Add User
    </button>
</div>

<div class="u-stats-grid">

    <div class="u-stat-card" id="card-all" style="--cc:#25ABE1" onclick="switchTab('all')">
        <div class="u-stat-icon" style="background:rgba(37,171,225,.1);color:var(--u-blue)">
            <i class="bi bi-people-fill"></i>
        </div>
        <div class="u-stat-info">
            <div class="u-stat-val" style="color:var(--u-blue)"><?= $totalUsers ?></div>
            <div class="u-stat-lbl">All Users</div>
        </div>
    </div>

    <div class="u-stat-card" id="card-user" style="--cc:#25ABE1" onclick="switchTab('user')">
        <div class="u-stat-icon" style="background:rgba(37,171,225,.08);color:var(--u-blue)">
            <i class="bi bi-person-fill"></i>
        </div>
        <div class="u-stat-info">
            <div class="u-stat-val" style="color:var(--u-blue)"><?= $totalRegUsers ?></div>
            <div class="u-stat-lbl">Users</div>
        </div>
    </div>

    <div class="u-stat-card" id="card-admin" style="--cc:#FBA504" onclick="switchTab('admin')">
        <div class="u-stat-icon" style="background:rgba(251,165,4,.1);color:var(--u-yellow)">
            <i class="bi bi-shield-fill"></i>
        </div>
        <div class="u-stat-info">
            <div class="u-stat-val" style="color:var(--u-yellow)"><?= $totalAdmins ?></div>
            <div class="u-stat-lbl">Admin</div>
        </div>
    </div>

    <div class="u-stat-card" id="card-active" style="--cc:#22c55e" onclick="switchTab('active')">
        <div class="u-stat-icon" style="background:rgba(34,197,94,.1);color:var(--u-green)">
            <i class="bi bi-person-check-fill"></i>
        </div>
        <div class="u-stat-info">
            <div class="u-stat-val" style="color:var(--u-green)"><?= $totalActive ?></div>
            <div class="u-stat-lbl">Active</div>
        </div>
    </div>

    <div class="u-stat-card" id="card-inactive" style="--cc:#ef4444" onclick="switchTab('inactive')">
        <div class="u-stat-icon" style="background:rgba(239,68,68,.08);color:var(--u-red)">
            <i class="bi bi-person-x-fill"></i>
        </div>
        <div class="u-stat-info">
            <div class="u-stat-val" style="color:var(--u-red)"><?= $totalInactive ?></div>
            <div class="u-stat-lbl">Inactive</div>
        </div>
    </div>

    <div class="u-stat-card" id="card-blocked" style="--cc:#ef4444" onclick="switchTab('blocked')">
        <div class="u-stat-icon" style="background:rgba(239,68,68,.1);color:var(--u-red)">
            <i class="bi bi-slash-circle-fill"></i>
        </div>
        <div class="u-stat-info">
            <div class="u-stat-val" style="color:var(--u-red)"><?= $totalBlocked ?></div>
            <div class="u-stat-lbl">IP Blocked</div>
        </div>
    </div>

    <div class="u-stat-card" id="card-alert" style="--cc:#f97316" onclick="switchTab('alert')">
        <div class="u-stat-icon" style="background:rgba(249,115,22,.1);color:var(--u-orange);position:relative;">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <?php if ($totalAlerts > 0): ?>
            <div class="u-alert-badge"><?= $totalAlerts ?></div>
            <?php endif; ?>
        </div>
        <div class="u-stat-info">
            <div class="u-stat-val" style="color:var(--u-orange)"><?= $totalAlerts ?></div>
            <div class="u-stat-lbl">Alert</div>
        </div>
    </div>

</div>

<div class="u-section u-tcard" id="section-users">
    <div class="u-thead-row">
        <div class="u-ttitle">
            <i class="bi bi-people-fill" style="color:var(--u-blue)"></i>
            <span id="tblTitle">All Users</span>
            <span id="tblCount" style="font-size:12px;font-weight:500;color:#8a94a6">(<?= $totalUsers ?> total)</span>
        </div>
        <div class="u-search">
            <i class="bi bi-search"></i>
            <input type="text" id="usrSearch" placeholder="Search users..." oninput="filterUserRows(this.value)">
        </div>
    </div>
    <div class="u-twrap">
        <table class="u-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Role</th>
                    <th>Last IP</th>
                    <th>Status</th>
                    <th>Page Access</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="usrBody">
            <?php if (empty($users)): ?>
            <tr><td colspan="8"><div class="uempty"><i class="bi bi-people"></i><p>No users found</p></div></td></tr>
            <?php else: ?>
            <?php foreach ($users as $idx => $u):
                $isCur    = ($u['id'] == $sess['user_id']);
                $isAdm    = ($u['role'] === 'administrator');
                $uPerms   = $userPermsMap[$u['id']] ?? [];
                $pCnt     = count($uPerms);
                $tPgCnt   = count($allPages);
                $lip      = $u['last_ip'] ?? '';
                $isBlocked= ($u['is_ip_blocked'] > 0);
            ?>
            <tr
                data-role="<?= $isAdm ? 'admin' : 'user' ?>"
                data-st="<?= $u['is_active'] ? 'active' : 'inactive' ?>"
                data-blk="<?= $isBlocked ? '1' : '0' ?>"
                data-s="<?= htmlspecialchars(strtolower($u['name'].' '.$u['email'].' '.$lip)) ?>"
            >
                <td><div style="width:24px;height:24px;border-radius:6px;background:#f4f7fb;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:800;color:#6c757d"><?= $idx+1 ?></div></td>
                <td>
                    <div class="u-ucell">
                        <?= uAvatar($u['name'], $u['profile_image']??'', $u['role'], 38) ?>
                        <div>
                            <div class="u-uname">
                                <?= htmlspecialchars($u['name']) ?>
                                <?php if ($isCur): ?><span style="font-size:10px;background:#e8f6fd;color:var(--u-blue);padding:1px 6px;border-radius:4px;margin-left:4px;font-weight:700">You</span><?php endif; ?>
                            </div>
                            <div class="u-uemail"><?= htmlspecialchars($u['email']) ?></div>
                        </div>
                    </div>
                </td>
                <td><span class="ubg <?= $isAdm ? 'ubg-admin' : 'ubg-user' ?>"><i class="bi bi-<?= $isAdm ? 'shield-fill' : 'person-fill' ?>"></i><?= $isAdm ? 'Admin' : 'User' ?></span></td>
                <td>
                    <?php if ($lip): ?>
                    <div class="ipc <?= $isBlocked ? 'red' : '' ?>">
                        <i class="bi bi-<?= $isBlocked ? 'slash-circle' : 'globe' ?>"></i>
                        <?= htmlspecialchars($lip) ?>
                    </div>
                    <?php else: ?><span style="font-size:11px;color:#aab4c4">—</span><?php endif; ?>
                </td>
                <td>
                    <?php if (!$isAdm && !$isCur): ?>
                    <form method="POST" style="display:inline-flex;align-items:center;gap:8px">
                        <input type="hidden" name="action" value="toggle_user">
                        <input type="hidden" name="id" value="<?= $u['id'] ?>">
                        <label class="utgl" title="Toggle status">
                            <input type="checkbox" <?= $u['is_active'] ? 'checked' : '' ?> onchange="this.closest('form').submit()">
                            <span class="uslider"></span>
                        </label>
                        <span style="font-size:11px;font-weight:700;color:<?= $u['is_active'] ? 'var(--u-green)' : 'var(--u-red)' ?>">
                            <?= $u['is_active'] ? 'Active' : 'Inactive' ?>
                        </span>
                    </form>
                    <?php else: ?>
                    <span class="ubg <?= $u['is_active'] ? 'ubg-active' : 'ubg-off' ?>"><?= $u['is_active'] ? 'Active' : 'Inactive' ?></span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($isAdm): ?>
                    <span class="ppill ppill-all"><i class="bi bi-infinity" style="margin-right:3px"></i>Full Access</span>
                    <?php elseif ($pCnt === 0): ?>
                    <span class="ubg ubg-off"><i class="bi bi-lock-fill"></i> No Access</span>
                    <?php elseif ($pCnt >= $tPgCnt && $tPgCnt > 0): ?>
                    <span class="ppill ppill-all"><i class="bi bi-check-all" style="margin-right:3px"></i>All Pages</span>
                    <?php else: ?>
                    <span class="ppill"><i class="bi bi-file-earmark-check" style="margin-right:3px"></i><?= $pCnt ?>/<?= $tPgCnt ?></span>
                    <?php endif; ?>
                </td>
                <td><div style="font-size:12px;color:#6c757d;white-space:nowrap"><i class="bi bi-calendar3" style="margin-right:3px"></i><?= date('M j, Y', strtotime($u['created_at'])) ?></div></td>
                <td>
                    <div class="uacts">
                        <button class="ubtn-edit"
                            onclick="openEditModal(<?= htmlspecialchars(json_encode([
                                'id'=>$u['id'],'name'=>$u['name'],'email'=>$u['email'],
                                'role'=>$u['role'],'is_active'=>(int)$u['is_active'],
                                'allowed_pages'=>$uPerms, 'profile_image'=>$u['profile_image'] ?? ''
                            ])) ?>)">
                            <i class="bi bi-pencil-fill"></i> Edit
                        </button>
                        <?php if (!$isAdm && !$isCur): ?>
                        <?php if ($lip && !$isBlocked): ?>
                        <form method="POST" id="fBlockIp_<?= $u['id'] ?>" style="display:inline">
                            <input type="hidden" name="action" value="block_user_ip">
                            <input type="hidden" name="target_user_id" value="<?= $u['id'] ?>">
                            <button type="button" class="ubtn-blk js-confirm"
                                data-form="fBlockIp_<?= $u['id'] ?>"
                                data-title="Block IP Address"
                                data-msg="Block IP <?= htmlspecialchars($lip) ?>? This user will be unable to login."
                                data-icon="bi-ban"
                                data-bg="#fef3c7"
                                data-color="#d97706"
                                data-label="Block IP">
                                <i class="bi bi-ban"></i> Block IP
                            </button>
                        </form>
                        <?php elseif ($isBlocked): ?>
                        <span class="ubg ubg-block"><i class="bi bi-slash-circle"></i> IP Blocked</span>
                        <?php endif; ?>
                        <form method="POST" id="fDelUser_<?= $u['id'] ?>" style="display:inline">
                            <input type="hidden" name="action" value="delete_user">
                            <input type="hidden" name="id"     value="<?= $u['id'] ?>">
                            <button type="button" class="ubtn-del js-confirm" title="Delete"
                                data-form="fDelUser_<?= $u['id'] ?>"
                                data-title="Delete User"
                                data-msg="Permanently delete <?= htmlspecialchars($u['name']) ?>? This cannot be undone."
                                data-icon="bi-trash3-fill"
                                data-bg="#fef2f2"
                                data-color="#ef4444"
                                data-label="Delete">
                                <i class="bi bi-trash3-fill"></i>
                            </button>
                        </form>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="u-section u-tcard u-hidden" id="section-alert">
    <div class="u-thead-row">
        <div class="u-ttitle">
            <i class="bi bi-exclamation-triangle-fill" style="color:var(--u-orange)"></i>
            IP Change Alerts
            <?php if ($totalAlerts > 0): ?><span style="background:rgba(249,115,22,.1);color:var(--u-orange);border:1px solid rgba(249,115,22,.2);padding:2px 10px;border-radius:50px;font-size:11px;font-weight:800"><?= $totalAlerts ?> new</span><?php endif; ?>
        </div>
        <?php if (!empty($alertsAll)): ?>
        <form method="POST" style="display:inline">
            <input type="hidden" name="action" value="dismiss_all_alerts">
            <button type="submit" class="ubtn-dim"><i class="bi bi-check-all"></i> Dismiss All</button>
        </form>
        <?php endif; ?>
    </div>
    <div style="padding:11px 18px;background:rgba(249,115,22,.06);border-bottom:1px solid rgba(249,115,22,.12);font-size:12px;color:#92400e;display:flex;align-items:flex-start;gap:8px">
        <i class="bi bi-info-circle-fill" style="color:var(--u-orange);flex-shrink:0;margin-top:1px"></i>
        Detected when a user logs in from a <strong>different IP</strong> than their first known login IP. Block the suspicious IP directly from this table.
    </div>
    <div class="u-twrap">
        <table class="u-table">
            <thead>
                <tr><th>#</th><th>User</th><th>First IP (Normal)</th><th>New IP (Alert)</th><th>Detected</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php if (empty($alertsAll)): ?>
            <tr><td colspan="7"><div class="uempty"><i class="bi bi-shield-check"></i><p>No alerts</p><span style="font-size:12px;color:#aab4c4">All users log in from their usual IP</span></div></td></tr>
            <?php else: ?>
            <?php foreach ($alertsAll as $idx => $al): ?>
            <tr class="<?= !$al['is_read'] ? 'alert-new' : '' ?>">
                <td><div style="width:24px;height:24px;border-radius:6px;background:#f4f7fb;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:800;color:#6c757d"><?= $idx+1 ?></div></td>
                <td>
                    <div class="u-ucell">
                        <?= uAvatar($al['user_name'], $al['profile_image']??'', $al['role']??'user', 34) ?>
                        <div>
                            <div class="u-uname"><?= htmlspecialchars($al['user_name']) ?></div>
                            <div class="u-uemail"><?= htmlspecialchars($al['user_email']) ?></div>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="ipc">
                        <i class="bi bi-circle-fill" style="font-size:7px;color:var(--u-green)"></i>
                        <?= htmlspecialchars($al['old_ip']) ?: '—' ?>
                    </div>
                </td>
                <td>
                    <div class="ipc org">
                        <i class="bi bi-exclamation-triangle-fill" style="font-size:9px"></i>
                        <?= htmlspecialchars($al['new_ip']) ?>
                    </div>
                </td>
                <td><div style="font-size:12px;color:#6c757d;white-space:nowrap"><i class="bi bi-clock" style="margin-right:3px"></i><?= date('M j, Y H:i', strtotime($al['created_at'])) ?></div></td>
                <td>
                    <?php if (!$al['is_read']): ?>
                    <span class="ubg ubg-alert"><i class="bi bi-exclamation-circle-fill"></i> New Alert</span>
                    <?php else: ?>
                    <span class="ubg" style="background:#f4f7fb;color:#6c757d;border-color:#e4eaf0"><i class="bi bi-check-circle"></i> Reviewed</span>
                    <?php endif; ?>
                </td>
                <td>
                    <div class="uacts">
                        <form method="POST" id="fAlertBlk_<?= $al['id'] ?>" style="display:inline">
                            <input type="hidden" name="action"   value="block_alert_ip">
                            <input type="hidden" name="alert_id" value="<?= $al['id'] ?>">
                            <button type="button" class="ubtn-blk js-confirm"
                                data-form="fAlertBlk_<?= $al['id'] ?>"
                                data-title="Block IP Address"
                                data-msg="Block IP <?= htmlspecialchars($al['new_ip']) ?> from this alert?"
                                data-icon="bi-ban"
                                data-bg="#fef3c7"
                                data-color="#d97706"
                                data-label="Block IP">
                                <i class="bi bi-ban"></i> Block IP
                            </button>
                        </form>
                        <?php if (!$al['is_read']): ?>
                        <form method="POST" style="display:inline">
                            <input type="hidden" name="action"   value="dismiss_alert">
                            <input type="hidden" name="alert_id" value="<?= $al['id'] ?>">
                            <button type="submit" class="ubtn-dim"><i class="bi bi-x-lg"></i> Dismiss</button>
                        </form>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="u-section u-tcard u-hidden" id="section-blocked">
    <div class="u-thead-row">
        <div class="u-ttitle">
            <i class="bi bi-slash-circle-fill" style="color:var(--u-red)"></i>
            IP Blocked Users
            <span style="background:rgba(239,68,68,.1);color:var(--u-red);border:1px solid rgba(239,68,68,.2);padding:2px 10px;border-radius:50px;font-size:11px;font-weight:800"><?= count($blockedIPUsers) ?></span>
        </div>
        <div class="u-search">
            <i class="bi bi-search"></i>
            <input type="text" placeholder="Search..." oninput="filterBlocked(this.value)">
        </div>
    </div>
    <div class="u-twrap">
        <table class="u-table" id="blkTable">
            <thead>
                <tr><th>#</th><th>Blocked IP</th><th>Affected User</th><th>Reason</th><th>Blocked By</th><th>Date</th><th>Unblock</th></tr>
            </thead>
            <tbody>
            <?php if (empty($blockedIPUsers)): ?>
            <tr><td colspan="7"><div class="uempty"><i class="bi bi-shield-check"></i><p>No blocked IPs</p><span style="font-size:12px;color:#aab4c4">All IP addresses are currently allowed</span></div></td></tr>
            <?php else: ?>
            <?php foreach ($blockedIPUsers as $idx => $b): ?>
            <tr data-bs="<?= htmlspecialchars(strtolower($b['ip_address'].' '.($b['aff_name']??'').' '.($b['reason']??''))) ?>">
                <td><div style="width:24px;height:24px;border-radius:6px;background:#f4f7fb;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:800;color:#6c757d"><?= $idx+1 ?></div></td>
                <td>
                    <div class="ipc red"><i class="bi bi-slash-circle"></i><?= htmlspecialchars($b['ip_address']) ?></div>
                </td>
                <td>
                    <?php if ($b['aff_name']): ?>
                    <div class="u-ucell">
                        <?= uAvatar($b['aff_name'], $b['aff_image']??'', $b['aff_role']??'user', 30) ?>
                        <div>
                            <div class="u-uname" style="font-size:12px"><?= htmlspecialchars($b['aff_name']) ?></div>
                            <div class="u-uemail"><?= htmlspecialchars($b['aff_email']??'') ?></div>
                        </div>
                    </div>
                    <?php else: ?><span style="font-size:12px;color:#aab4c4">Unknown</span><?php endif; ?>
                </td>
                <td><span style="font-size:12px;color:#6c757d;background:#f4f7fb;padding:3px 9px;border-radius:6px;border:1px solid #e4eaf0;max-width:160px;display:inline-block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="<?= htmlspecialchars($b['reason']??'') ?>"><?= htmlspecialchars($b['reason']??'—') ?></span></td>
                <td><span style="font-size:12px;font-weight:600;color:#4a5568"><?= htmlspecialchars($b['blocker_name']??'System') ?></span></td>
                <td>
                    <div style="font-size:12px;color:#6c757d;white-space:nowrap">
                        <i class="bi bi-calendar3" style="margin-right:3px"></i><?= date('M j, Y', strtotime($b['created_at'])) ?>
                        <div style="font-size:10px;color:#aab4c4"><?= date('H:i', strtotime($b['created_at'])) ?></div>
                    </div>
                </td>
                <td>
                    <form method="POST" id="fUnblk_<?= $b['id'] ?>" style="display:inline">
                        <input type="hidden" name="action"   value="unblock_ip">
                        <input type="hidden" name="block_id" value="<?= $b['id'] ?>">
                        <button type="button" class="ubtn-unblk js-confirm"
                            data-form="fUnblk_<?= $b['id'] ?>"
                            data-title="Unblock IP Address"
                            data-msg="Unblock IP <?= htmlspecialchars($b['ip_address']) ?>? This user will regain access."
                            data-icon="bi-shield-check"
                            data-bg="#f0fdf4"
                            data-color="#16a34a"
                            data-label="Unblock">
                            <i class="bi bi-shield-check"></i> Unblock
                        </button>
                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="u-mo" id="uModal" onclick="handleMoClick(event)">
    <div class="u-mbox">
        <div class="u-mh">
            <h2 id="moTitle"><i class="bi bi-person-plus-fill" style="color:var(--u-yellow)"></i> Add New User</h2>
            <button class="u-mx" onclick="closeMo()"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="u-mb">
            <form method="POST" id="uForm" enctype="multipart/form-data">
                <input type="hidden" name="action" value="save_user">
                <input type="hidden" name="id" id="moUid" value="0">

                <!-- Avatar Upload Section with New Professional Default Avatar -->
                <div style="text-align:center; margin-bottom:20px;">
                    <div style="position:relative; display:inline-block;">
                        <img id="moAvatarPreview" src="" alt="Profile Preview"
                             style="width:84px;height:84px;border-radius:50%;object-fit:cover;border:3px solid var(--u-yellow);box-shadow:0 4px 14px rgba(251,165,4,0.3);background:#f8fafc;">
                        <label for="moAvatarInput" style="position:absolute;bottom:0;right:0;background:linear-gradient(135deg,var(--u-yellow),var(--u-yd));color:#fff;width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;border:2px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,0.2);transition:transform .2s;">
                            <i class="bi bi-camera-fill" style="font-size:13px;"></i>
                        </label>
                        <input type="file" id="moAvatarInput" name="profile_image" style="display:none;" accept="image/jpeg,image/png,image/gif,image/webp" onchange="previewMoAvatar(this)">
                    </div>
                    <div style="font-size:11px;color:#8a94a6;margin-top:6px;font-weight:600;">Upload Profile Image (Optional)</div>
                </div>

                <div class="u2c">
                    <div class="ufg">
                        <label class="ufl" for="moName">Full Name <span>*</span></label>
                        <input type="text" class="ufc" id="moName" name="name" placeholder="e.g. John Doe" required autocomplete="off">
                    </div>
                    <div class="ufg">
                        <label class="ufl" for="moEmail">Email Address <span>*</span></label>
                        <input type="email" class="ufc" id="moEmail" name="email" placeholder="e.g. john@example.com" required autocomplete="off">
                    </div>
                </div>

                <div class="u2c">
                    <div class="ufg">
                        <label class="ufl" for="moRole">Role</label>
                        <select class="ufc" id="moRole" name="role" onchange="onRoleChange()">
                            <option value="user">User</option>
                            <option value="administrator">Administrator</option>
                        </select>
                    </div>
                    <div class="ufg">
                        <label class="ufl">Status</label>
                        <label class="uckrow" for="moActive" style="margin-top:0;">
                            <input type="checkbox" id="moActive" name="is_active" value="1" checked>
                            <span class="uckl">Active Account</span>
                        </label>
                    </div>
                </div>

                <!-- Password Full Width Row -->
                <div class="ufg">
                    <label class="ufl" for="moPass">Password <span id="passNote">*</span></label>
                    <div style="position:relative;">
                        <input type="password" class="ufc" id="moPass" name="password" placeholder="••••••••" autocomplete="new-password" oninput="checkMoPwdStrength(this.value)" style="padding-right:40px; width:100%;">
                        <i class="bi bi-eye-slash" id="moPassToggle" onclick="togglePasswordVisibility()" style="position:absolute; right:14px; top:50%; transform:translateY(-50%); cursor:pointer; font-size:16px; color:#8a94a6; transition:color 0.2s;"></i>
                    </div>
                    <div style="font-size:11px;color:#8a94a6;margin-top:4px" id="passHintTxt">Required for new user</div>
                    
                    <!-- Password Requirements Checklist (Horizontal on Desktop) -->
                    <div class="u-pwd-rules" id="moPwdRules">
                        <div class="u-pwd-rule" id="mrule-len"><i class="bi bi-circle"></i> At least 8 characters</div>
                        <div class="u-pwd-rule" id="mrule-upper"><i class="bi bi-circle"></i> 1 uppercase letter (A–Z)</div>
                        <div class="u-pwd-rule" id="mrule-num"><i class="bi bi-circle"></i> 1 number (0–9)</div>
                    </div>
                </div>

                <div id="permSec">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px">
                        <label class="ufl" style="margin-bottom:0"><i class="bi bi-lock-fill" style="color:var(--u-yellow);margin-right:5px"></i>Page Access Permissions</label>
                        <div style="display:flex;gap:8px">
                            <button type="button" onclick="selAll(true)" style="font-size:11px;font-weight:700;padding:4px 10px;background:rgba(34,197,94,.1);color:var(--u-green);border:1px solid rgba(34,197,94,.2);border-radius:6px;cursor:pointer"><i class="bi bi-check-all"></i> All</button>
                            <button type="button" onclick="selAll(false)" style="font-size:11px;font-weight:700;padding:4px 10px;background:rgba(239,68,68,.08);color:var(--u-red);border:1px solid rgba(239,68,68,.2);border-radius:6px;cursor:pointer"><i class="bi bi-x-circle"></i> None</button>
                        </div>
                    </div>
                    <div style="font-size:12px;color:#6c757d;margin-bottom:10px;background:#fff8e8;border:1px solid rgba(251,165,4,.25);border-radius:8px;padding:9px 12px">
                        <i class="bi bi-info-circle-fill" style="color:var(--u-yellow);margin-right:5px"></i>
                        Pages <strong>not selected</strong> will show a locked page to this user.
                    </div>
                    <?php if (empty($allPages)): ?>
                    <div style="padding:20px;text-align:center;font-size:13px;color:#8a94a6">No pages available yet.</div>
                    <?php else: ?>
                    <div class="pbox" id="permBox">
                        <?php foreach ($allPages as $pg): ?>
                        <label class="pitem" for="pp_<?= $pg['id'] ?>">
                            <input type="checkbox" name="allowed_pages[]" value="<?= $pg['id'] ?>" id="pp_<?= $pg['id'] ?>" class="pck">
                            <div>
                                <div class="pname"><?= htmlspecialchars($pg['title']) ?></div>
                                <div class="pslug">/<?= htmlspecialchars($pg['slug']) ?></div>
                            </div>
                            <span class="ptyp"><?= htmlspecialchars(ucfirst($pg['page_type'])) ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <div id="adminNote" style="display:none;padding:13px 16px;background:rgba(251,165,4,.08);border:1px solid rgba(251,165,4,.25);border-radius:10px;font-size:13px;color:#92600a">
                    <i class="bi bi-shield-fill-check" style="color:var(--u-yellow);margin-right:7px"></i>
                    Administrator accounts receive <strong>full access</strong> to all pages automatically.
                </div>
            </form>
        </div>
        <div class="u-mf">
            <button type="button" class="ubtn-cnl" onclick="closeMo()"><i class="bi bi-x-lg"></i> Cancel</button>
            <button type="button" class="ubtn-save" onclick="submitForm()"><i class="bi bi-save-fill"></i> Save User</button>
        </div>
    </div>
</div>

<script>
// Highly accurate flat avatar matching your provided image style
var DEMO_AVATAR = '/public/images/avatars/avatar_1774199696_9312.png';

// ===== AVATAR PREVIEW FUNCTION =====
function previewMoAvatar(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('moAvatarPreview').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// ===== PASSWORD VISIBILITY TOGGLE =====
function togglePasswordVisibility() {
    var pwd = document.getElementById('moPass');
    var ico = document.getElementById('moPassToggle');
    if (pwd.type === 'password') {
        pwd.type = 'text';
        ico.classList.replace('bi-eye-slash', 'bi-eye');
        ico.style.color = 'var(--u-blue)';
    } else {
        pwd.type = 'password';
        ico.classList.replace('bi-eye', 'bi-eye-slash');
        ico.style.color = '#8a94a6';
    }
}

function resetPasswordToggle() {
    var pwd = document.getElementById('moPass');
    var ico = document.getElementById('moPassToggle');
    if(pwd) pwd.type = 'password';
    if(ico) {
        ico.classList.remove('bi-eye');
        ico.classList.add('bi-eye-slash');
        ico.style.color = '#8a94a6';
    }
}

// ===== PASSWORD POLICY VALIDATION =====
var pwdValid = true;
function checkMoPwdStrength(val) {
    var isNew = parseInt(document.getElementById('moUid').value) === 0;
    
    // If editing user and password is empty, it's valid (will keep old password)
    if (!isNew && val.length === 0) {
        document.getElementById('mrule-len').className = 'u-pwd-rule';
        document.getElementById('mrule-upper').className = 'u-pwd-rule';
        document.getElementById('mrule-num').className = 'u-pwd-rule';
        document.getElementById('mrule-len').innerHTML = '<i class="bi bi-circle"></i> At least 8 characters';
        document.getElementById('mrule-upper').innerHTML = '<i class="bi bi-circle"></i> 1 uppercase letter (A–Z)';
        document.getElementById('mrule-num').innerHTML = '<i class="bi bi-circle"></i> 1 number (0–9)';
        pwdValid = true;
        document.getElementById('moPass').style.borderColor = '';
        return;
    }

    var hasLen   = val.length >= 8;
    var hasUpper = /[A-Z]/.test(val);
    var hasNum   = /[0-9]/.test(val);

    function setR(id, ok) {
        var el = document.getElementById(id);
        el.className = 'u-pwd-rule ' + (ok ? 'ok' : 'invalid');
        var textNode = el.innerText.replace(/.*(?=At least|1 uppercase|1 number)/, '').trim();
        el.innerHTML = '<i class="bi ' + (ok ? 'bi-check-circle-fill' : 'bi-x-circle-fill') + '"></i> ' + textNode;
    }

    setR('mrule-len', hasLen);
    setR('mrule-upper', hasUpper);
    setR('mrule-num', hasNum);

    pwdValid = hasLen && hasUpper && hasNum;
    document.getElementById('moPass').style.borderColor = pwdValid ? 'var(--u-green)' : 'var(--u-red)';
}

// ===== CUSTOM CONFIRM DIALOG — uses data-* attributes =====
var _confirmFormId = null;

function uConfirmClose() {
    document.getElementById('uConfirmOverlay').classList.remove('show');
    _confirmFormId = null;
}

// Delegate click for all .js-confirm buttons
document.addEventListener('click', function(e) {
    var btn = e.target.closest('.js-confirm');
    if (!btn) return;

    _confirmFormId = btn.getAttribute('data-form');
    var title      = btn.getAttribute('data-title') || 'Are you sure?';
    var msg        = btn.getAttribute('data-msg')   || 'This action cannot be undone.';
    var iconClass  = btn.getAttribute('data-icon')  || 'bi-question-circle';
    var iconBg     = btn.getAttribute('data-bg')    || '#f4f7fb';
    var iconColor  = btn.getAttribute('data-color') || '#6c757d';
    var label      = btn.getAttribute('data-label') || 'Confirm';

    // Populate dialog
    document.getElementById('uConfirmTitle').textContent = title;
    document.getElementById('uConfirmMsg').textContent   = msg;

    var ico = document.getElementById('uConfirmIcon');
    ico.style.background = iconBg;
    ico.style.color      = iconColor;
    ico.innerHTML        = '<i class="bi ' + iconClass + '"></i>';

    var yBtn = document.getElementById('uConfirmYes');
    yBtn.textContent          = label;
    yBtn.style.background     = iconColor;
    yBtn.style.color          = '#fff';
    yBtn.style.border         = 'none';

    document.getElementById('uConfirmOverlay').classList.add('show');
});

// Yes — submit the target form
document.getElementById('uConfirmYes').addEventListener('click', function() {
    var formId = _confirmFormId;  // Save BEFORE close (close sets it to null)
    uConfirmClose();
    if (formId) {
        var f = document.getElementById(formId);
        if (f) f.submit();
    }
});

// Close on overlay background click
document.getElementById('uConfirmOverlay').addEventListener('click', function(e) {
    if (e.target === this) uConfirmClose();
});

var curFilter = 'all';

// ===== TAB / FILTER =====
function switchTab(type) {
    curFilter = type;
    document.querySelectorAll('.u-stat-card').forEach(function(c){ c.classList.remove('active'); });
    var card = document.getElementById('card-' + type);
    if (card) card.classList.add('active');

    // Show/hide sections
    document.getElementById('section-users').classList.add('u-hidden');
    document.getElementById('section-alert').classList.add('u-hidden');
    document.getElementById('section-blocked').classList.add('u-hidden');

    if (type === 'blocked') {
        document.getElementById('section-blocked').classList.remove('u-hidden');
    } else if (type === 'alert') {
        document.getElementById('section-alert').classList.remove('u-hidden');
    } else {
        document.getElementById('section-users').classList.remove('u-hidden');
        applyFilter();
    }

    var ttl = {all:'All Users',user:'Regular Users',admin:'Administrators',active:'Active Users',inactive:'Inactive Users'};
    var el = document.getElementById('tblTitle');
    if (el && ttl[type]) el.textContent = ttl[type];
}

function applyFilter() {
    var rows   = document.querySelectorAll('#usrBody tr[data-role]');
    var search = (document.getElementById('usrSearch').value || '').toLowerCase().trim();
    var vis    = 0;
    rows.forEach(function(row) {
        var role = row.getAttribute('data-role');
        var st   = row.getAttribute('data-st');
        var s    = row.getAttribute('data-s') || '';
        var ok   = true;
        if (curFilter === 'user')     ok = role === 'user';
        if (curFilter === 'admin')    ok = role === 'admin';
        if (curFilter === 'active')   ok = st   === 'active';
        if (curFilter === 'inactive') ok = st   === 'inactive';
        var ms = !search || s.indexOf(search) !== -1;
        row.style.display = (ok && ms) ? '' : 'none';
        if (ok && ms) vis++;
    });
    var cnt = document.getElementById('tblCount');
    if (cnt) cnt.textContent = '(' + vis + ' total)';
}

function filterUserRows(v){ applyFilter(); }

function filterBlocked(q) {
    q = q.toLowerCase().trim();
    document.querySelectorAll('#blkTable tbody tr[data-bs]').forEach(function(r){
        var t = r.getAttribute('data-bs') || '';
        r.style.display = (!q || t.indexOf(q) !== -1) ? '' : 'none';
    });
}

// ===== MODAL =====
function openAddModal() {
    document.getElementById('moUid').value   = 0;
    document.getElementById('moName').value  = '';
    document.getElementById('moEmail').value = '';
    document.getElementById('moPass').value  = '';
    document.getElementById('moRole').value  = 'user';
    document.getElementById('moActive').checked = true;
    document.getElementById('passHintTxt').textContent = 'Required for new user';
    document.getElementById('passNote').style.display  = 'inline';
    document.getElementById('moTitle').innerHTML = '<i class="bi bi-person-plus-fill" style="color:var(--u-yellow)"></i> Add New User';
    
    // Reset Avatar to Base64 Demo
    document.getElementById('moAvatarInput').value = '';
    document.getElementById('moAvatarPreview').src = DEMO_AVATAR;
    
    resetPasswordToggle();
    checkMoPwdStrength(''); // reset rules
    selAll(false);
    onRoleChange();
    document.getElementById('uModal').classList.add('show');
    document.body.style.overflow = 'hidden';
    setTimeout(function(){ document.getElementById('moName').focus(); }, 300);
}

function openEditModal(d) {
    document.getElementById('moUid').value   = d.id;
    document.getElementById('moName').value  = d.name;
    document.getElementById('moEmail').value = d.email;
    document.getElementById('moPass').value  = '';
    document.getElementById('moRole').value  = d.role;
    document.getElementById('moActive').checked = d.is_active == 1;
    document.getElementById('passHintTxt').textContent = 'Leave blank to keep current';
    document.getElementById('passNote').style.display  = 'none';
    document.getElementById('moTitle').innerHTML = '<i class="bi bi-pencil-fill" style="color:var(--u-yellow)"></i> Edit: ' + esc(d.name);
    
    // Set Avatar (Original if exists, else Demo)
    document.getElementById('moAvatarInput').value = '';
    if(d.profile_image) {
        document.getElementById('moAvatarPreview').src = d.profile_image;
    } else {
        document.getElementById('moAvatarPreview').src = DEMO_AVATAR;
    }

    document.querySelectorAll('.pck').forEach(function(cb){
        cb.checked = d.allowed_pages && d.allowed_pages.indexOf(parseInt(cb.value)) !== -1;
    });
    
    resetPasswordToggle();
    checkMoPwdStrength(''); // reset rules to default (valid for edit)
    onRoleChange();
    document.getElementById('uModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeMo() {
    document.getElementById('uModal').classList.remove('show');
    document.body.style.overflow = '';
}
function handleMoClick(e){ if (e.target === document.getElementById('uModal')) closeMo(); }
document.addEventListener('keydown', function(e){ if (e.key === 'Escape') closeMo(); });

function onRoleChange() {
    var r = document.getElementById('moRole').value;
    document.getElementById('permSec').style.display  = r === 'user'          ? 'block' : 'none';
    document.getElementById('adminNote').style.display = r === 'administrator' ? 'block' : 'none';
}

function selAll(v){ document.querySelectorAll('.pck').forEach(function(cb){ cb.checked = v; }); }

function submitForm() {
    var n  = document.getElementById('moName').value.trim();
    var em = document.getElementById('moEmail').value.trim();
    var id = parseInt(document.getElementById('moUid').value);
    var pw = document.getElementById('moPass').value;
    var ne = document.getElementById('moName');
    var ee = document.getElementById('moEmail');
    var pe = document.getElementById('moPass');
    
    ne.style.borderColor = ''; ee.style.borderColor = ''; pe.style.borderColor = '';
    
    if (!n)           { ne.style.borderColor = 'var(--u-red)'; ne.focus(); return; }
    if (!em)          { ee.style.borderColor = 'var(--u-red)'; ee.focus(); return; }
    if (id===0 && !pw){ pe.style.borderColor = 'var(--u-red)'; pe.focus(); return; }
    
    if (!pwdValid) {
        pe.style.borderColor = 'var(--u-red)'; pe.focus();
        if(typeof showToast === 'function') {
            showToast('Please fulfill all password requirements.', 'error');
        }
        return;
    }
    
    document.getElementById('uForm').submit();
}

['moName','moEmail','moPass'].forEach(function(id){
    var el = document.getElementById(id);
    if (el) el.addEventListener('input', function(){ this.style.borderColor=''; });
});

function esc(s){ return (s+'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }

// Auto open correct tab on page load
(function(){
    var tab = '<?= $autoTab ?>';
    if (tab && tab !== 'all') switchTab(tab);
    else switchTab('all');
})();
</script>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>