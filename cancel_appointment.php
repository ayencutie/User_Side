<?php
// cancel_appointment.php
header('Content-Type: application/json; charset=utf-8');
require 'db.php';
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$user_id = intval($input['user_id'] ?? 0);
$appointment_id = intval($input['appointment_id'] ?? 0);

if (!$user_id || !$appointment_id) { http_response_code(400); echo json_encode(['error'=>'Missing']); exit; }

$s = $pdo->prepare("SELECT status FROM appointments WHERE id = :id AND user_id = :u");
$s->execute(['id'=>$appointment_id, 'u'=>$user_id]);
$row = $s->fetch();
if (!$row) { http_response_code(404); echo json_encode(['error'=>'Not found']); exit; }
if ($row['status'] === 'Canceled') { echo json_encode(['success'=>false,'message'=>'Already canceled']); exit; }

$u = $pdo->prepare("UPDATE appointments SET status='Canceled' WHERE id = :id AND user_id = :u");
$u->execute(['id'=>$appointment_id,'u'=>$user_id]);

$m = $pdo->prepare("INSERT INTO messages (user_id, title, body) VALUES (:u, :t, :b)");
$m->execute([
  'u'=>$user_id,
  't'=>'Appointment canceled',
  'b'=>"Your appointment (ID {$appointment_id}) has been canceled by you."
]);

echo json_encode(['success'=>true]);
