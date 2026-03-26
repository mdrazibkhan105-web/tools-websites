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

$db->query("CREATE TABLE IF NOT EXISTS support_tickets (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    ticket_number VARCHAR(20)  NOT NULL UNIQUE,
    user_id       INT          DEFAULT NULL,
    visitor_name  VARCHAR(150) DEFAULT NULL,
    visitor_email VARCHAR(150) DEFAULT NULL,
    visitor_ip    VARCHAR(64)  DEFAULT NULL,
    subject       VARCHAR(255) NOT NULL,
    category      VARCHAR(100) DEFAULT 'General',
    priority      ENUM('low','medium','high','urgent') DEFAULT 'medium',
    message       TEXT         NOT NULL,
    admin_reply   TEXT         DEFAULT NULL,
    status        ENUM('open','in_progress','resolved','closed') DEFAULT 'open',
    is_read       TINYINT(1)   DEFAULT 0,
    is_blocked    TINYINT(1)   DEFAULT 0,
    blocked_at    DATETIME     DEFAULT NULL,
    blocked_by    INT          DEFAULT NULL,
    blocked_reason VARCHAR(255) DEFAULT NULL,
    created_at    DATETIME     DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$cols     = $db->query("SHOW COLUMNS FROM support_tickets")->fetch_all(MYSQLI_ASSOC);
$colNames = array_column($cols, 'Field');
if (!in_array('visitor_ip',     $colNames)) $db->query("ALTER TABLE support_tickets ADD COLUMN visitor_ip VARCHAR(64) DEFAULT NULL AFTER visitor_email");
if (!in_array('is_blocked',     $colNames)) $db->query("ALTER TABLE support_tickets ADD COLUMN is_blocked TINYINT(1) DEFAULT 0 AFTER is_read");
if (!in_array('blocked_at',     $colNames)) $db->query("ALTER TABLE support_tickets ADD COLUMN blocked_at DATETIME DEFAULT NULL AFTER is_blocked");
if (!in_array('blocked_by',     $colNames)) $db->query("ALTER TABLE support_tickets ADD COLUMN blocked_by INT DEFAULT NULL AFTER blocked_at");
if (!in_array('blocked_reason', $colNames)) $db->query("ALTER TABLE support_tickets ADD COLUMN blocked_reason VARCHAR(255) DEFAULT NULL AFTER blocked_by");

function generateTicketNumber($db) {
    $prefix = 'TKT'; $date = date('ymd');
    do {
        $rand = strtoupper(substr(md5(uniqid()), 0, 5));
        $num  = $prefix.'-'.$date.'-'.$rand;
        $exists = $db->query("SELECT id FROM support_tickets WHERE ticket_number='".$db->real_escape_string($num)."' LIMIT 1")->num_rows;
    } while ($exists > 0);
    return $num;
}

function getVisitorIp() {
    foreach (['HTTP_CF_CONNECTING_IP','HTTP_X_FORWARDED_FOR','HTTP_CLIENT_IP','REMOTE_ADDR'] as $k) {
        if (!empty($_SERVER[$k])) return trim(explode(',',$_SERVER[$k])[0]);
    }
    return '0.0.0.0';
}

function isUserBlockedFromTickets($db, $userId, $email) {
    if ($userId > 0) {
        $r = $db->query("SELECT id FROM support_tickets WHERE user_id=$userId AND is_blocked=1 LIMIT 1");
        if ($r && $r->num_rows > 0) return true;
    }
    if (!empty($email)) {
        $e = $db->real_escape_string($email);
        $r = $db->query("SELECT id FROM support_tickets WHERE visitor_email='$e' AND is_blocked=1 LIMIT 1");
        if ($r && $r->num_rows > 0) return true;
    }
    return false;
}

if ($action === 'submit') {
    if (!$isLoggedIn) { echo json_encode(['ok'=>false,'error'=>'Please log in to submit a ticket.']); exit; }
    $userId = (int)($currentUser['user_id'] ?? 0);
    $vEmail = $currentUser['email'] ?? '';
    if (isUserBlockedFromTickets($db, $userId, $vEmail)) {
        echo json_encode(['ok'=>false,'error'=>'Your account has been blocked from submitting tickets.']); exit;
    }
    $subject  = trim($_POST['subject']  ?? '');
    $category = trim($_POST['category'] ?? 'General');
    $priority = trim($_POST['priority'] ?? 'medium');
    $message  = trim($_POST['message']  ?? '');
    if (empty($subject)||empty($message)) { echo json_encode(['ok'=>false,'error'=>'Subject and message are required.']); exit; }
    $valid = ['low','medium','high','urgent'];
    if (!in_array($priority,$valid)) $priority = 'medium';
    $ticketNum = generateTicketNumber($db);
    $vName = $db->real_escape_string($currentUser['name'] ?? '');
    $eEml  = $db->real_escape_string($vEmail);
    $vIp   = $db->real_escape_string(getVisitorIp());
    $eSub  = $db->real_escape_string($subject);
    $eCat  = $db->real_escape_string($category);
    $ePri  = $db->real_escape_string($priority);
    $eMsg  = $db->real_escape_string($message);
    $eNum  = $db->real_escape_string($ticketNum);
    $db->query("INSERT INTO support_tickets (ticket_number,user_id,visitor_name,visitor_email,visitor_ip,subject,category,priority,message,status,is_read,created_at)
        VALUES ('$eNum',$userId,'$vName','$eEml','$vIp','$eSub','$eCat','$ePri','$eMsg','open',0,NOW())");
    if ($db->error) { echo json_encode(['ok'=>false,'error'=>'Database error: '.$db->error]); exit; }
    logActivity($userId,'ticket_submitted','Ticket submitted: '.$ticketNum);
    $adminMsg = $db->real_escape_string('New support ticket from '.($currentUser['name']??'User').': '.$subject);
    $db->query("INSERT INTO notifications (type,title,message,is_read,created_at) VALUES ('ticket','New Support Ticket','$adminMsg',0,NOW())");
    echo json_encode(['ok'=>true,'ticket_number'=>$ticketNum]); exit;
}

if ($action === 'my_tickets') {
    if (!$isLoggedIn) { echo json_encode(['ok'=>false,'tickets'=>[]]); exit; }
    $uid = (int)($currentUser['user_id'] ?? 0);
    $tickets = $db->query("
        SELECT t.*, u.profile_image AS user_avatar, u.role AS user_role
        FROM support_tickets t
        LEFT JOIN users u ON t.user_id = u.id
        WHERE t.user_id=$uid 
        ORDER BY t.created_at DESC
    ")->fetch_all(MYSQLI_ASSOC);
    echo json_encode(['ok'=>true,'tickets'=>$tickets]); exit;
}

if ($action === 'admin_list') {
    if (!$isAdmin) { echo json_encode(['ok'=>false,'error'=>'Unauthorized.']); exit; }
    $status      = $db->real_escape_string(trim($_POST['status']       ?? ''));
    $priority    = $db->real_escape_string(trim($_POST['priority']     ?? ''));
    $search      = $db->real_escape_string(trim($_POST['search']       ?? ''));
    $blockFilter = trim($_POST['block_filter'] ?? '');
    $where = "1=1";
    if ($blockFilter === 'blocked') { $where .= " AND t.is_blocked=1"; }
    else                            { $where .= " AND t.is_blocked=0"; }
    if ($status)   $where .= " AND t.status='$status'";
    if ($priority) $where .= " AND t.priority='$priority'";
    if ($search)   $where .= " AND (t.subject LIKE '%$search%' OR t.visitor_name LIKE '%$search%' OR t.visitor_email LIKE '%$search%' OR t.ticket_number LIKE '%$search%' OR t.visitor_ip LIKE '%$search%')";
    $tickets = $db->query("
        SELECT t.*, u.name AS user_name_db, u.profile_image AS user_avatar,
               u.email AS user_email_db, u.role AS user_role,
               ba.name AS blocked_by_name
        FROM support_tickets t
        LEFT JOIN users u  ON t.user_id    = u.id
        LEFT JOIN users ba ON t.blocked_by = ba.id
        WHERE $where
        ORDER BY FIELD(t.priority,'urgent','high','medium','low'), FIELD(t.status,'open','in_progress','resolved','closed'), t.created_at DESC
    ")->fetch_all(MYSQLI_ASSOC);
    foreach ($tickets as &$t) {
        if (empty($t['visitor_name'])  && !empty($t['user_name_db']))  $t['visitor_name']  = $t['user_name_db'];
        if (empty($t['visitor_email']) && !empty($t['user_email_db'])) $t['visitor_email'] = $t['user_email_db'];
    }
    unset($t);
    echo json_encode(['ok'=>true,'tickets'=>$tickets]); exit;
}

if ($action === 'admin_view') {
    if (!$isAdmin) { echo json_encode(['ok'=>false,'error'=>'Unauthorized.']); exit; }
    $id = (int)($_POST['ticket_id'] ?? 0);
    $db->query("UPDATE support_tickets SET is_read=1 WHERE id=$id");
    echo json_encode(['ok'=>true]); exit;
}

if ($action === 'admin_status') {
    if (!$isAdmin) { echo json_encode(['ok'=>false,'error'=>'Unauthorized.']); exit; }
    $id = (int)($_POST['ticket_id'] ?? 0);
    $st = $db->real_escape_string(trim($_POST['status'] ?? 'open'));
    if (!in_array($st,['open','in_progress','resolved','closed'])) $st = 'open';
    $db->query("UPDATE support_tickets SET status='$st',updated_at=NOW() WHERE id=$id");
    echo json_encode(['ok'=>true]); exit;
}

// User and Admin can reply to a ticket
if ($action === 'admin_reply') {
    if (!$isLoggedIn) { echo json_encode(['ok'=>false,'error'=>'Unauthorized.']); exit; }
    $id    = (int)($_POST['ticket_id'] ?? 0);
    $reply = $db->real_escape_string(trim($_POST['reply']  ?? ''));
    $st    = $db->real_escape_string(trim($_POST['status'] ?? 'open'));

    if (!$id || empty($reply)) { echo json_encode(['ok'=>false,'error'=>'Missing data.']); exit; }
    
    // Authorization Check
    $tkt = $db->query("SELECT user_id, message, admin_reply FROM support_tickets WHERE id=$id LIMIT 1")->fetch_assoc();
    if (!$tkt) { echo json_encode(['ok'=>false,'error'=>'Ticket not found.']); exit; }

    if (!$isAdmin && $tkt['user_id'] != $currentUser['user_id']) {
        echo json_encode(['ok'=>false,'error'=>'Unauthorized.']); exit;
    }

    if ($isAdmin) {
        if (!in_array($st,['open','in_progress','resolved','closed'])) $st = 'in_progress';
        $db->query("UPDATE support_tickets SET admin_reply='$reply',status='$st',updated_at=NOW() WHERE id=$id");
        logActivity($currentUser['user_id']??0,'ticket_replied','Admin replied to ticket #'.$id);
    } else {
        // User is appending a reply to their ticket message
        $newMsg = $tkt['message'] . "\n\n--- User Reply ---\n" . $reply;
        $db->query("UPDATE support_tickets SET message='$newMsg', is_read=0, updated_at=NOW() WHERE id=$id");
        logActivity($currentUser['user_id']??0,'ticket_replied','User replied to ticket #'.$id);
    }

    echo json_encode(['ok'=>true]); exit;
}

if ($action === 'admin_block_user') {
    if (!$isAdmin) { echo json_encode(['ok'=>false,'error'=>'Unauthorized.']); exit; }
    $ticketId = (int)($_POST['ticket_id'] ?? 0);
    $reason   = $db->real_escape_string(trim($_POST['reason'] ?? 'Blocked by administrator'));
    $adminId  = (int)($currentUser['user_id'] ?? 0);
    if (!$ticketId) { echo json_encode(['ok'=>false,'error'=>'Invalid ticket ID.']); exit; }
    $tkt = $db->query("SELECT user_id,visitor_email FROM support_tickets WHERE id=$ticketId")->fetch_assoc();
    if (!$tkt) { echo json_encode(['ok'=>false,'error'=>'Ticket not found.']); exit; }
    $uid   = (int)($tkt['user_id'] ?? 0);
    $email = $db->real_escape_string($tkt['visitor_email'] ?? '');
    if ($uid > 0)         $db->query("UPDATE support_tickets SET is_blocked=1,blocked_at=NOW(),blocked_by=$adminId,blocked_reason='$reason' WHERE user_id=$uid");
    elseif (!empty($email)) $db->query("UPDATE support_tickets SET is_blocked=1,blocked_at=NOW(),blocked_by=$adminId,blocked_reason='$reason' WHERE visitor_email='$email'");
    else                  $db->query("UPDATE support_tickets SET is_blocked=1,blocked_at=NOW(),blocked_by=$adminId,blocked_reason='$reason' WHERE id=$ticketId");
    logActivity($adminId,'ticket_user_blocked','Blocked user for ticket #'.$ticketId);
    echo json_encode(['ok'=>true,'message'=>'User blocked from submitting tickets.']); exit;
}

if ($action === 'admin_unblock_user') {
    if (!$isAdmin) { echo json_encode(['ok'=>false,'error'=>'Unauthorized.']); exit; }
    $ticketId = (int)($_POST['ticket_id'] ?? 0);
    if (!$ticketId) { echo json_encode(['ok'=>false,'error'=>'Invalid ticket ID.']); exit; }
    $tkt = $db->query("SELECT user_id,visitor_email FROM support_tickets WHERE id=$ticketId")->fetch_assoc();
    if (!$tkt) { echo json_encode(['ok'=>false,'error'=>'Ticket not found.']); exit; }
    $uid   = (int)($tkt['user_id'] ?? 0);
    $email = $db->real_escape_string($tkt['visitor_email'] ?? '');
    if ($uid > 0)           $db->query("UPDATE support_tickets SET is_blocked=0,blocked_at=NULL,blocked_by=NULL,blocked_reason=NULL WHERE user_id=$uid");
    elseif (!empty($email)) $db->query("UPDATE support_tickets SET is_blocked=0,blocked_at=NULL,blocked_by=NULL,blocked_reason=NULL WHERE visitor_email='$email'");
    else                    $db->query("UPDATE support_tickets SET is_blocked=0,blocked_at=NULL,blocked_by=NULL,blocked_reason=NULL WHERE id=$ticketId");
    logActivity($currentUser['user_id']??0,'ticket_user_unblocked','Unblocked user for ticket #'.$ticketId);
    echo json_encode(['ok'=>true,'message'=>'User has been unblocked.']); exit;
}

if ($action === 'admin_delete') {
    if (!$isAdmin) { echo json_encode(['ok'=>false,'error'=>'Unauthorized.']); exit; }
    $id = (int)($_POST['ticket_id'] ?? 0);
    $db->query("DELETE FROM support_tickets WHERE id=$id");
    echo json_encode(['ok'=>true]); exit;
}

if ($action === 'admin_bulk') {
    if (!$isAdmin) { echo json_encode(['ok'=>false,'error'=>'Unauthorized.']); exit; }
    $rawIds = trim($_POST['ids'] ?? '');
    if (empty($rawIds)) { echo json_encode(['ok'=>false,'error'=>'No IDs.']); exit; }
    $ids = array_filter(array_map('intval', explode(',', $rawIds)));
    if (empty($ids)) { echo json_encode(['ok'=>false,'error'=>'Invalid IDs.']); exit; }
    $idList = implode(',', $ids);
    $db->query("DELETE FROM support_tickets WHERE id IN ($idList)");
    echo json_encode(['ok'=>true,'deleted'=>count($ids)]); exit;
}

if ($action === 'admin_create_ticket') {
    if (!$isAdmin) { echo json_encode(['ok'=>false,'error'=>'Unauthorized.']); exit; }
    $userId   = (int)($_POST['user_id']  ?? 0);
    $subject  = trim($_POST['subject']   ?? '');
    $category = trim($_POST['category']  ?? 'General');
    $priority = trim($_POST['priority']  ?? 'medium');
    $message  = trim($_POST['message']   ?? '');
    $email    = trim($_POST['email']     ?? '');
    if (empty($subject)||empty($message)) { echo json_encode(['ok'=>false,'error'=>'Subject and message required.']); exit; }
    $vName = ''; $vEmail = $email;
    if ($userId > 0) {
        $uRow = $db->query("SELECT name,email FROM users WHERE id=$userId")->fetch_assoc();
        if ($uRow) { $vName = $uRow['name']; $vEmail = $vEmail ?: $uRow['email']; }
    }
    $ticketNum = generateTicketNumber($db);
    $eNum = $db->real_escape_string($ticketNum); $eName = $db->real_escape_string($vName);
    $eEml = $db->real_escape_string($vEmail);    $eSub  = $db->real_escape_string($subject);
    $eCat = $db->real_escape_string($category);  $ePri  = $db->real_escape_string($priority);
    $eMsg = $db->real_escape_string($message);   $uId   = $userId > 0 ? $userId : 'NULL';
    $db->query("INSERT INTO support_tickets (ticket_number,user_id,visitor_name,visitor_email,subject,category,priority,message,status,is_read,created_at) VALUES ('$eNum',$uId,'$eName','$eEml','$eSub','$eCat','$ePri','$eMsg','open',1,NOW())");
    if ($db->error) { echo json_encode(['ok'=>false,'error'=>'DB error: '.$db->error]); exit; }
    logActivity($currentUser['user_id']??0,'admin_ticket_created','Admin created ticket: '.$ticketNum);
    echo json_encode(['ok'=>true,'ticket_number'=>$ticketNum]); exit;
}

echo json_encode(['ok'=>false,'error'=>'Unknown action.']);