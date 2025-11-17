<?php
include_once("config.php");
header('Content-Type: application/json');

// Matikan error output ke browser
error_reporting(0);
ini_set('display_errors', 0);

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);
if (!isset($input['name']) || !$input['name']) {
    echo json_encode(['success' => false, 'message' => 'No service name provided']);
    exit;
}
$name = $input['name'];

$stmt = $conn->prepare("SELECT service_id FROM services WHERE name = ? LIMIT 1");
$stmt->bind_param("s", $name);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    echo json_encode(['success' => true, 'service_id' => $row['service_id']]);
    exit;
} else {
    echo json_encode(['success' => false, 'message' => 'Service not found']);
    exit;
} 