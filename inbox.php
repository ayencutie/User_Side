<?php
// inbox.php
header('Content-Type: application/json; charset=utf-8');
require 'db.php';
$user_id = intval($_GET['user_id'] ?? 0);
if (!$user_id) { echo json_encode([]); exit; }

$stmt = $pdo->prepare("SELECT id, title, body, is_read, created_at FROM messages WHERE user_id = :u ORDER BY created_at DESC");
$stmt->execute(['u'=>$user_id]);
$rows = $stmt->fetchAll();
echo json_encode($rows);
