<?php
include_once("config.php");
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}
$user_id = $_SESSION['id'];
$data = json_decode(file_get_contents('php://input'), true);

$service_id = intval($data['service_id'] ?? 0);
$pet_name = $data['petName'] ?? '';
$pet_type = $data['petType'] ?? '';
$booking_date = $data['date'] ?? '';
$booking_time = $data['time'] ?? '';
$notes = $data['notes'] ?? '';

// Pastikan booking_time formatnya HH:MM:SS
if (strlen($booking_time) === 5) {
    $booking_time .= ':00';
}

if (!$service_id || !$pet_name || !$pet_type || !$booking_date || !$booking_time) {
    echo json_encode(['success' => false, 'message' => 'Incomplete data']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO booking (user_id, service_id, pet_name, pet_type, booking_date, booking_time, note) VALUES (?, ?, ?, ?, ?, ?, ?)");
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => $conn->error]);
    exit;
}
$stmt->bind_param("iisssss", $user_id, $service_id, $pet_name, $pet_type, $booking_date, $booking_time, $notes);
if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => $conn->error]);
}
exit; 