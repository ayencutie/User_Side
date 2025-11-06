<?php
header('Content-Type: application/json');
require 'db.php';

// Kunin ang user_id mula sa query (?user_id=1)
$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

if ($user_id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid user ID']);
    exit;
}

try {
    // Kunin lahat ng appointments ng user
    $stmt = $pdo->prepare("
        SELECT id, service, date, start_time, end_time, status 
        FROM appointments 
        WHERE user_id = ? 
        ORDER BY date DESC, start_time ASC
    ");
    $stmt->execute([$user_id]);
    $appointments = $stmt->fetchAll();

    echo json_encode($appointments);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database query failed: ' . $e->getMessage()]);
}
?>
