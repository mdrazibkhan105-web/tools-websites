<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax','use_strict_mode'=>true]);
}
header('Content-Type: application/json');

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';

$db     = getDB();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

$currentUser = validateSession();
$isLoggedIn  = !empty($currentUser);
$isAdmin     = $isLoggedIn && $currentUser['role'] === 'administrator';

function getOrCreateSession($db, $sessionKey, $currentUser) {
    $k   = $db->real_escape_string($sessionKey);
    $row = $db->query("SELECT * FROM chat_sessions WHERE session_key='$k' LIMIT 1")->fetch_assoc();
    if ($row) return $row;

    $visitorName  = $db->real_escape_string($currentUser['name']  ?? 'Unknown User');
    $visitorEmail = $db->real_escape_string($currentUser['email'] ?? '');
    $userId       = (int)($currentUser['user_id'] ?? 0);
    $ip           = $db->real_escape_string($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1');

    $db->query("INSERT INTO chat_sessions
        (session_key, user_id, visitor_name, visitor_email, visitor_ip, is_blocked, is_read, created_at, last_message_at)
        VALUES ('$k', $userId, '$visitorName', '$visitorEmail', '$ip', 0, 0, NOW(), NOW())");

    return $db->query("SELECT * FROM chat_sessions WHERE session_key='$k' LIMIT 1")->fetch_assoc();
}

if ($action === 'send') {
    if (!$isLoggedIn) { echo json_encode(['ok'=>false,'error'=>'Please log in to use chat.']); exit; }
    $sessionKey = trim($_POST['session_key'] ?? '');
    $message    = trim($_POST['message'] ?? '');
    if (empty($sessionKey) || empty($message)) { echo json_encode(['ok'=>false,'error'=>'Missing data.']); exit; }
    $session = getOrCreateSession($db, $sessionKey, $currentUser);
    if (!$session) { echo json_encode(['ok'=>false,'error'=>'Session error.']); exit; }
    if ($session['is_blocked']) { echo json_encode(['ok'=>false,'blocked'=>true,'error'=>'You have been blocked.']); exit; }
    $sid = (int)$session['id'];
    $msg = $db->real_escape_string($message);
    $db->query("INSERT INTO chat_messages (session_id, sender, message, is_read, created_at) VALUES ($sid,'user','$msg',0,NOW())");
    $db->query("UPDATE chat_sessions SET last_message_at=NOW(), is_read=0 WHERE id=$sid");
    echo json_encode(['ok'=>true, 'session_key'=>$sessionKey]); exit;
}

if ($action === 'get_messages') {
    if (!$isLoggedIn) { echo json_encode(['ok'=>false,'error'=>'Not logged in.']); exit; }
    $sessionKey = trim($_POST['session_key'] ?? '');
    $lastId     = (int)($_POST['last_id'] ?? 0);
    if (empty($sessionKey)) { echo json_encode(['ok'=>false,'error'=>'No session key.']); exit; }
    $k       = $db->real_escape_string($sessionKey);
    $session = $db->query("SELECT * FROM chat_sessions WHERE session_key='$k' LIMIT 1")->fetch_assoc();
    if (!$session) { echo json_encode(['ok'=>true,'messages'=>[]]); exit; }
    $sid  = (int)$session['id'];

    $adminTyping = false;
    $adminTypCol = $db->query("SHOW COLUMNS FROM chat_sessions LIKE 'admin_typing_at'")->num_rows > 0;
    if ($adminTypCol) {
        $atRow = $db->query("SELECT admin_typing_at FROM chat_sessions WHERE id=$sid")->fetch_assoc();
        if ($atRow && !empty($atRow['admin_typing_at'])) {
            $diff = time() - strtotime($atRow['admin_typing_at']);
            $adminTyping = ($diff < 5);
        }
    }

    $msgs = $db->query("
        SELECT cm.*, u.name as admin_uname
        FROM chat_messages cm
        LEFT JOIN users u ON (cm.sender='admin' AND u.role='administrator' AND u.id=(
            SELECT user_id FROM chat_sessions WHERE id=$sid LIMIT 1
        ))
        WHERE cm.session_id=$sid AND cm.id > $lastId
        ORDER BY cm.id ASC
    ")->fetch_all(MYSQLI_ASSOC);

    $adminUser = $db->query("SELECT name FROM users WHERE role='administrator' ORDER BY id ASC LIMIT 1")->fetch_assoc();
    $adminName = $adminUser['name'] ?? 'Support';

    if (!empty($msgs)) {
        $db->query("UPDATE chat_messages SET is_read=1 WHERE session_id=$sid AND sender='admin' AND is_read=0");
    }
    $formatted = [];
    foreach ($msgs as $m) {
        $formatted[] = [
            'id'         => (int)$m['id'],
            'sender'     => $m['sender'],
            'message'    => $m['message'],
            'admin_name' => $m['sender']==='admin' ? $adminName : '',
            'time'       => date('H:i', strtotime($m['created_at'])),
        ];
    }
    echo json_encode(['ok'=>true,'messages'=>$formatted,'admin_typing'=>$adminTyping]); exit;
}

if ($action === 'load_history') {
    if (!$isLoggedIn) { echo json_encode(['ok'=>false,'messages'=>[]]); exit; }
    $sessionKey = trim($_POST['session_key'] ?? '');
    if (empty($sessionKey)) { echo json_encode(['ok'=>true,'messages'=>[]]); exit; }
    $k       = $db->real_escape_string($sessionKey);
    $session = $db->query("SELECT * FROM chat_sessions WHERE session_key='$k' LIMIT 1")->fetch_assoc();
    if (!$session) { echo json_encode(['ok'=>true,'messages'=>[],'new_session'=>true]); exit; }
    $sid = (int)$session['id'];
    $adminUser = $db->query("SELECT name FROM users WHERE role='administrator' ORDER BY id ASC LIMIT 1")->fetch_assoc();
    $adminName = $adminUser['name'] ?? 'Support Team';
    $msgs = $db->query("SELECT * FROM chat_messages WHERE session_id=$sid ORDER BY id ASC")->fetch_all(MYSQLI_ASSOC);
    $formatted = [];
    foreach ($msgs as $m) {
        $formatted[] = [
            'id'         => (int)$m['id'],
            'sender'     => $m['sender'],
            'message'    => $m['message'],
            'admin_name' => $m['sender']==='admin' ? $adminName : '',
            'time'       => date('H:i', strtotime($m['created_at'])),
        ];
    }
    echo json_encode(['ok'=>true,'messages'=>$formatted,'visitor_name'=>$session['visitor_name']]); exit;
}

if ($action === 'admin_sessions') {
    if (!$isLoggedIn) { echo json_encode(['ok'=>false,'error'=>'Unauthorized.']); exit; }
    
    $search = $db->real_escape_string(trim($_POST['search'] ?? ''));
    $filter = trim($_POST['filter'] ?? 'all');
    $where  = "1=1";
    
    if (!$isAdmin) {
        // User can only see their own sessions
        $uid = (int)$currentUser['user_id'];
        $where .= " AND cs.user_id = $uid";
    } else {
        if ($search) {
            $where .= " AND (cs.visitor_name LIKE '%$search%' OR cs.visitor_email LIKE '%$search%' OR cs.visitor_ip LIKE '%$search%')";
        }
        if ($filter === 'new')     $where .= " AND cs.is_read=0 AND cs.is_blocked=0";
        if ($filter === 'blocked') $where .= " AND cs.is_blocked=1";
    }

    $sessions = $db->query("
        SELECT cs.*,
               (SELECT COUNT(*) FROM chat_messages WHERE session_id=cs.id AND sender='user' AND is_read=0) as unread_count,
               (SELECT message FROM chat_messages WHERE session_id=cs.id ORDER BY id DESC LIMIT 1) as last_msg,
               u.profile_image AS user_avatar,
               u.name AS user_db_name,
               u.role AS user_role
        FROM chat_sessions cs
        LEFT JOIN users u ON cs.user_id = u.id
        WHERE $where
        ORDER BY cs.last_message_at DESC
    ")->fetch_all(MYSQLI_ASSOC);
    
    foreach ($sessions as &$s) {
        if (!empty($s['user_avatar'])) {
            $img = trim($s['user_avatar']);
            $s['user_avatar'] = (strpos($img, 'http') === 0) ? $img : '/' . ltrim($img, '/');
        } else {
            $s['user_avatar'] = '';
        }
    }
    unset($s);
    echo json_encode(['ok'=>true,'sessions'=>$sessions]); exit;
}

if ($action === 'admin_get_messages') {
    if (!$isLoggedIn) { echo json_encode(['ok'=>false,'error'=>'Unauthorized.']); exit; }
    $sid = (int)($_POST['session_id'] ?? 0);
    if (!$sid) { echo json_encode(['ok'=>false,'error'=>'No session ID.']); exit; }

    $session = $db->query("SELECT cs.*, u.profile_image AS user_avatar, u.role AS user_role
                            FROM chat_sessions cs
                            LEFT JOIN users u ON cs.user_id = u.id
                            WHERE cs.id=$sid LIMIT 1")->fetch_assoc();
    if (!$session) { echo json_encode(['ok'=>false,'error'=>'Session not found.']); exit; }

    if (!$isAdmin && $session['user_id'] != $currentUser['user_id']) {
        echo json_encode(['ok'=>false,'error'=>'Unauthorized.']); exit;
    }

    if ($isAdmin) {
        $db->query("UPDATE chat_messages SET is_read=1 WHERE session_id=$sid AND sender='user'");
        $db->query("UPDATE chat_sessions SET is_read=1 WHERE id=$sid");
    } else {
        $db->query("UPDATE chat_messages SET is_read=1 WHERE session_id=$sid AND sender='admin'");
    }

    $userAvatar = '';
    if (!empty($session['user_avatar'])) {
        $img = trim($session['user_avatar']);
        $userAvatar = (strpos($img, 'http') === 0) ? $img : '/' . ltrim($img, '/');
    }

    $adminUser = $db->query("SELECT name, profile_image FROM users WHERE role='administrator' ORDER BY id ASC LIMIT 1")->fetch_assoc();
    $adminName = $adminUser['name'] ?? 'Support';
    $adminAvatarRaw = trim($adminUser['profile_image'] ?? '');
    $adminAvatar = '';
    if ($adminAvatarRaw !== '') {
        $adminAvatar = (strpos($adminAvatarRaw, 'http') === 0) ? $adminAvatarRaw : '/' . ltrim($adminAvatarRaw, '/');
    }

    $msgs = $db->query("SELECT * FROM chat_messages WHERE session_id=$sid ORDER BY id ASC")->fetch_all(MYSQLI_ASSOC);

    $userTyping = false;
    $utCol = $db->query("SHOW COLUMNS FROM chat_sessions LIKE 'user_typing_at'")->num_rows > 0;
    if ($utCol) {
        $utRow = $db->query("SELECT user_typing_at FROM chat_sessions WHERE id=$sid")->fetch_assoc();
        if ($utRow && !empty($utRow['user_typing_at'])) {
            $userTyping = (time() - strtotime($utRow['user_typing_at'])) < 5;
        }
    }
    
    $adminTyping = false;
    $atCol = $db->query("SHOW COLUMNS FROM chat_sessions LIKE 'admin_typing_at'")->num_rows > 0;
    if ($atCol) {
        $atRow = $db->query("SELECT admin_typing_at FROM chat_sessions WHERE id=$sid")->fetch_assoc();
        if ($atRow && !empty($atRow['admin_typing_at'])) {
            $adminTyping = (time() - strtotime($atRow['admin_typing_at'])) < 5;
        }
    }

    $formatted = [];
    foreach ($msgs as $m) {
        $isAdm = ($m['sender'] === 'admin');
        $formatted[] = [
            'id'           => (int)$m['id'],
            'sender'       => $m['sender'],
            'message'      => $m['message'],
            'admin_name'   => $isAdm ? $adminName   : '',
            'admin_avatar' => $isAdm ? $adminAvatar : '',
            'user_avatar'  => $isAdm ? ''           : $userAvatar,
            'time'         => date('H:i', strtotime($m['created_at'])),
        ];
    }
    echo json_encode(['ok'=>true,'messages'=>$formatted,'session'=>$session,'user_typing'=>$userTyping, 'admin_typing'=>$adminTyping,
                      'admin_avatar'=>$adminAvatar,'user_avatar'=>$userAvatar]); exit;
}

if ($action === 'admin_reply') {
    if (!$isLoggedIn) { echo json_encode(['ok'=>false,'error'=>'Unauthorized.']); exit; }
    $sid     = (int)($_POST['session_id'] ?? 0);
    $message = trim($_POST['message'] ?? '');
    if (!$sid || empty($message)) { echo json_encode(['ok'=>false,'error'=>'Missing data.']); exit; }
    
    $session = $db->query("SELECT * FROM chat_sessions WHERE id=$sid LIMIT 1")->fetch_assoc();
    if (!$isAdmin && $session['user_id'] != $currentUser['user_id']) {
        echo json_encode(['ok'=>false,'error'=>'Unauthorized.']); exit;
    }
    
    $msg       = $db->real_escape_string($message);
    $sender    = $isAdmin ? 'admin' : 'user';
    
    $db->query("INSERT INTO chat_messages (session_id, sender, message, is_read, created_at) VALUES ($sid,'$sender','$msg',0,NOW())");
    $db->query("UPDATE chat_sessions SET last_message_at=NOW() WHERE id=$sid");
    
    if ($isAdmin) {
        $adminId  = (int)($currentUser['user_id'] ?? $currentUser['id'] ?? 0);
        $adminRow = $db->query("SELECT profile_image FROM users WHERE id=$adminId LIMIT 1")->fetch_assoc();
        $adminAvatarRaw = trim($adminRow['profile_image'] ?? '');
        $adminAvatar = '';
        if ($adminAvatarRaw !== '') {
            $adminAvatar = (strpos($adminAvatarRaw, 'http') === 0) ? $adminAvatarRaw : '/' . ltrim($adminAvatarRaw, '/');
        }
        echo json_encode(['ok'=>true,'admin_name'=>$currentUser['name'] ?? 'Support','admin_avatar'=>$adminAvatar,'time'=>date('H:i')]); exit;
    } else {
        echo json_encode(['ok'=>true,'time'=>date('H:i')]); exit;
    }
}

if ($action === 'admin_send_to_user') {
    if (!$isLoggedIn) { echo json_encode(['ok'=>false,'error'=>'Unauthorized.']); exit; }
    
    $userId  = $_POST['user_id'] ?? 0;
    $message = trim($_POST['message'] ?? '');
    if (!$userId || empty($message)) { echo json_encode(['ok'=>false,'error'=>'Missing data.']); exit; }

    if (!$isAdmin) {
        // User sending new message to Admin
        $uId = (int)$currentUser['user_id'];
        $session = $db->query("SELECT * FROM chat_sessions WHERE user_id=$uId ORDER BY id DESC LIMIT 1")->fetch_assoc();
        if (!$session) {
            $vName  = $db->real_escape_string($currentUser['name']  ?? 'User');
            $vEmail = $db->real_escape_string($currentUser['email'] ?? '');
            $sKey   = 'user_init_'.$uId.'_'.time();
            $db->query("INSERT INTO chat_sessions (session_key,user_id,visitor_name,visitor_email,visitor_ip,is_blocked,is_read,created_at,last_message_at)
                        VALUES ('$sKey',$uId,'$vName','$vEmail','admin',0,0,NOW(),NOW())");
            $session = $db->query("SELECT * FROM chat_sessions WHERE user_id=$uId ORDER BY id DESC LIMIT 1")->fetch_assoc();
        }
        $sid = (int)$session['id'];
        $msg = $db->real_escape_string($message);
        $db->query("INSERT INTO chat_messages (session_id,sender,message,is_read,created_at) VALUES ($sid,'user','$msg',0,NOW())");
        $db->query("UPDATE chat_sessions SET last_message_at=NOW(), is_read=0 WHERE id=$sid");
        echo json_encode(['ok'=>true,'session_id'=>$sid]); exit;
        
    } else {
        // Admin sending new message to user
        $user = $db->query("SELECT * FROM users WHERE id=" . (int)$userId)->fetch_assoc();
        if (!$user) { echo json_encode(['ok'=>false,'error'=>'User not found.']); exit; }

        $uId = (int)$userId;
        $session = $db->query("SELECT * FROM chat_sessions WHERE user_id=$uId ORDER BY id DESC LIMIT 1")->fetch_assoc();
        if (!$session) {
            $vName  = $db->real_escape_string($user['name']  ?? 'User');
            $vEmail = $db->real_escape_string($user['email'] ?? '');
            $sKey   = 'admin_init_'.$uId.'_'.time();
            $db->query("INSERT INTO chat_sessions (session_key,user_id,visitor_name,visitor_email,visitor_ip,is_blocked,is_read,created_at,last_message_at)
                        VALUES ('$sKey',$uId,'$vName','$vEmail','admin',0,0,NOW(),NOW())");
            $session = $db->query("SELECT * FROM chat_sessions WHERE user_id=$uId ORDER BY id DESC LIMIT 1")->fetch_assoc();
        }
        $sid = (int)$session['id'];
        $msg = $db->real_escape_string($message);
        $db->query("INSERT INTO chat_messages (session_id,sender,message,is_read,created_at) VALUES ($sid,'admin','$msg',0,NOW())");
        $db->query("UPDATE chat_sessions SET last_message_at=NOW(), is_read=0 WHERE id=$sid");
        echo json_encode(['ok'=>true,'session_id'=>$sid]); exit;
    }
}

if ($action === 'get_users_list') {
    if (!$isAdmin) { echo json_encode(['ok'=>false,'error'=>'Unauthorized.']); exit; }
    $currentAdminId = (int)($currentUser['user_id'] ?? $currentUser['id'] ?? 0);
    $users = $db->query("
        SELECT id, name, email, role, profile_image
        FROM users
        WHERE is_active=1
          AND NOT (role='administrator' AND id=$currentAdminId)
        ORDER BY role DESC, name ASC
    ")->fetch_all(MYSQLI_ASSOC);
    foreach ($users as &$u) {
        $img = trim($u['profile_image'] ?? '');
        if ($img !== '') {
            $u['avatar'] = (strpos($img, 'http') === 0) ? $img : '/' . ltrim($img, '/');
        } else {
            $u['avatar'] = '';
        }
        unset($u['profile_image']);
    }
    unset($u);
    echo json_encode(['ok'=>true,'users'=>$users]); exit;
}

if ($action === 'toggle_block') {
    if (!$isAdmin) { echo json_encode(['ok'=>false,'error'=>'Unauthorized.']); exit; }
    $sid = (int)($_POST['session_id'] ?? 0);
    $db->query("UPDATE chat_sessions SET is_blocked = NOT is_blocked WHERE id=$sid");
    $row = $db->query("SELECT is_blocked FROM chat_sessions WHERE id=$sid")->fetch_assoc();
    echo json_encode(['ok'=>true,'is_blocked'=>(int)$row['is_blocked']]); exit;
}

if ($action === 'delete_session') {
    if (!$isAdmin) { echo json_encode(['ok'=>false,'error'=>'Unauthorized.']); exit; }
    $sid = (int)($_POST['session_id'] ?? 0);
    $db->query("DELETE FROM chat_messages WHERE session_id=$sid");
    $db->query("DELETE FROM chat_sessions WHERE id=$sid");
    echo json_encode(['ok'=>true]); exit;
}

if ($action === 'user_typing') {
    if (!$isLoggedIn) { echo json_encode(['ok'=>false]); exit; }
    $sid = (int)($_POST['session_id'] ?? 0);
    $db->query("UPDATE chat_sessions SET user_typing_at=NOW() WHERE id=$sid");
    echo json_encode(['ok'=>true]); exit;
}
if ($action === 'user_stop_typing') {
    if (!$isLoggedIn) { echo json_encode(['ok'=>false]); exit; }
    $sid = (int)($_POST['session_id'] ?? 0);
    $db->query("UPDATE chat_sessions SET user_typing_at=NULL WHERE id=$sid");
    echo json_encode(['ok'=>true]); exit;
}
if ($action === 'admin_typing') {
    if (!$isAdmin) { echo json_encode(['ok'=>false]); exit; }
    $sid = (int)($_POST['session_id'] ?? 0);
    $db->query("UPDATE chat_sessions SET admin_typing_at=NOW() WHERE id=$sid");
    echo json_encode(['ok'=>true]); exit;
}
if ($action === 'admin_stop_typing') {
    if (!$isAdmin) { echo json_encode(['ok'=>false]); exit; }
    $sid = (int)($_POST['session_id'] ?? 0);
    $db->query("UPDATE chat_sessions SET admin_typing_at=NULL WHERE id=$sid");
    echo json_encode(['ok'=>true]); exit;
}

if ($action === 'admin_stats') {
    if (!$isAdmin) { echo json_encode(['ok'=>false,'error'=>'Unauthorized.']); exit; }
    $totalSessions = $db->query("SELECT COUNT(*) as c FROM chat_sessions")->fetch_assoc()['c'] ?? 0;
    $newChats      = $db->query("SELECT COUNT(*) as c FROM chat_sessions WHERE is_read=0 AND is_blocked=0")->fetch_assoc()['c'] ?? 0;
    $blockedChats  = $db->query("SELECT COUNT(*) as c FROM chat_sessions WHERE is_blocked=1")->fetch_assoc()['c'] ?? 0;

    $totalTickets = $db->query("SELECT COUNT(*) as c FROM support_tickets")->fetch_assoc()['c'] ?? 0;
    $newTickets   = $db->query("SELECT COUNT(*) as c FROM support_tickets WHERE is_read=0 AND is_blocked=0")->fetch_assoc()['c'] ?? 0;
    $blockedTkts  = $db->query("SELECT COUNT(*) as c FROM support_tickets WHERE is_blocked=1")->fetch_assoc()['c'] ?? 0;

    echo json_encode([
        'ok'=>true,
        'total_sessions'=>$totalSessions,
        'new_chats'=>$newChats,
        'blocked_chats'=>$blockedChats,
        'total_tickets'=>$totalTickets,
        'new_tickets'=>$newTickets,
        'blocked_tickets'=>$blockedTkts,
    ]); exit;
}

echo json_encode(['ok'=>false,'error'=>'Unknown action.']);