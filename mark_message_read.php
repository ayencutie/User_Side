<?php
// mark_message_read.php
header('Content-Type: application/json; charset=utf-8');
require 'db.php';
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$user_id = intval($input['user_id'] ?? 0);
$msg_id = intval($input['message_id'] ?? 0);
if (!$user_id || !$msg_id) { http_response_code(400); echo json_encode(['error'=>'Missing']); exit; }

$u = $pdo->prepare("UPDATE messages SET is_read = 1 WHERE id = :id AND user_id = :u");
$u->execute(['id'=>$msg_id,'u'=>$user_id]);
echo json_encode(['success'=>true]);
