<?php
// update_appointment.php
header('Content-Type: application/json; charset=utf-8');
require 'db.php';
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$user_id = intval($input['user_id'] ?? 0);
$appointment_id = intval($input['appointment_id'] ?? 0);
$date = $input['date'] ?? '';
$start_time = $input['start_time'] ?? '';
$end_time = $input['end_time'] ?? '';

if (!$user_id || !$appointment_id || !$date || !$start_time || !$end_time) {
  http_response_code(400); echo json_encode(['error'=>'Missing']); exit;
}

$s = $pdo->prepare("SELECT status FROM appointments WHERE id = :id AND user_id = :u");
$s->execute(['id'=>$appointment_id,'u'=>$user_id]);
$row = $s->fetch();
if (!$row) { http_response_code(404); echo json_encode(['error'=>'Not found']); exit; }
if ($row['status'] !== 'Pending') {
  http_response_code(403); echo json_encode(['error'=>'Only Pending appointments can be edited']); exit;
}

// check overlap excluding this appointment
$stmt = $pdo->prepare("
  SELECT COUNT(*) as cnt FROM appointments
  WHERE date = :date
    AND id <> :id
    AND (
      (start_time <= :start_time AND end_time > :start_time) OR
      (start_time < :end_time AND end_time >= :end_time) OR
      (start_time >= :start_time AND end_time <= :end_time)
    )
    AND status <> 'Canceled'
");
$stmt->execute(['date'=>$date, 'start_time'=>$start_time, 'end_time'=>$end_time, 'id'=>$appointment_id]);
$res = $stmt->fetch();
if ($res && $res['cnt'] > 0) {
  http_response_code(409); echo json_encode(['error'=>'Time slot taken']); exit;
}

$u = $pdo->prepare("UPDATE appointments SET date=:d, start_time=:st, end_time=:et WHERE id = :id AND user_id = :u");
$u->execute(['d'=>$date,'st'=>$start_time,'et'=>$end_time,'id'=>$appointment_id,'u'=>$user_id]);

$m = $pdo->prepare("INSERT INTO messages (user_id, title, body) VALUES (:u, :t, :b)");
$m->execute(['u'=>$user_id, 't'=>'Appointment updated', 'b'=>"Your appointment (ID {$appointment_id}) was updated. New: {$date} ".date("g:i A", strtotime($start_time)).". Status remains Pending."]);

echo json_encode(['success'=>true]);
