<?php
require_once '../config/config.php';
requireLogin();
$uid = (int)$_SESSION['user_id'];
$action = sanitize($_GET['action'] ?? '');
if ($action === 'mark_read') {
    dbExecute('UPDATE notifications SET is_read=1 WHERE user_id=?', 'i', $uid);
    redirect($_SERVER['HTTP_REFERER'] ?? APP_URL . '/user/dashboard.php');
}
if ($action === 'get_count') {
    header('Content-Type: application/json');
    echo json_encode(['count' => getUnreadCount($uid)]);
    exit;
}
redirect(APP_URL . '/user/dashboard.php');
