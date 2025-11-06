<?php
header('Content-Type: application/json');
require 'db.php';

$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

if ($user_id <= 0) {
    echo json_encode([]);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT id, service, date, start_time, end_time, status
        FROM appointments
        WHERE user_id = ?
        ORDER BY date DESC, start_time ASC
    ");
    $stmt->execute([$user_id]);
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($appointments);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
