<?php
require_once '../config/config.php';
header('Content-Type: application/json');
if (!isLoggedIn()) { http_response_code(401); echo json_encode(['success'=>false,'message'=>'Unauthorized']); exit; }
$uid    = (int)$_SESSION['user_id'];
$action = sanitize($_GET['action'] ?? '');
if ($action === 'remove') {
    $sid = (int)($_GET['id'] ?? 0);
    $ok  = $sid ? dbExecute('DELETE FROM user_skills WHERE id=? AND user_id=?','ii',$sid,$uid) : false;
    echo json_encode(['success' => (bool)$ok]); exit;
}
if ($action === 'list') {
    $skills = dbFetchAll('SELECT * FROM user_skills WHERE user_id=? ORDER BY level DESC','i',$uid);
    echo json_encode(['success'=>true,'skills'=>$skills]); exit;
}
echo json_encode(['success'=>false,'message'=>'Unknown action']);
