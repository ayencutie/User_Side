<?php
// book_appointment.php
header('Content-Type: application/json');
require 'db.php'; // <-- gamit ang PDO connection mo ($pdo)

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Read raw JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON data']);
    exit;
}

// Extract fields
$user_id    = $input['user_id'] ?? null;
$service    = $input['service'] ?? '';
$date       = $input['date'] ?? '';
$start_time = $input['start_time'] ?? '';
$end_time   = $input['end_time'] ?? '';

// Validate required fields
if (!$user_id || !$service || !$date || !$start_time || !$end_time) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields']);
    exit;
}

try {
    // Check if the slot is already taken
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE date = ? AND start_time = ? AND service = ?");
    $stmt->execute([$date, $start_time, $service]);
    $exists = $stmt->fetchColumn();

    if ($exists > 0) {
        http_response_code(409);
        echo json_encode(['error' => 'This time slot is already booked.']);
        exit;
    }

    // Insert new appointment
    $stmt = $pdo->prepare("
        INSERT INTO appointments (user_id, service, date, start_time, end_time, status)
        VALUES (?, ?, ?, ?, ?, 'Pending')
    ");
    $stmt->execute([$user_id, $service, $date, $start_time, $end_time]);

    echo json_encode(['success' => true, 'message' => 'Appointment booked successfully.']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
