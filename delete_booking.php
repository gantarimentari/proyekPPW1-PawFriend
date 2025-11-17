<?php
include_once("config.php");
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}
$user_id = $_SESSION['id'];
$booking_id = intval($_POST['booking_id'] ?? 0);
if (!$booking_id) {
    echo json_encode(['success' => false, 'message' => 'No booking_id']);
    exit;
}
// Hapus booking milik user
$stmt = $conn->prepare("DELETE FROM booking WHERE booking_id=? AND user_id=?");
$stmt->bind_param("ii", $booking_id, $user_id);
if ($stmt->execute()) {
    // Hitung ulang cart_count (produk + booking)
    $cart_count = 0;
    $booking_count = 0;
    $stmt1 = $conn->prepare("SELECT SUM(quantity) as total FROM cart_table WHERE user_id=?");
    $stmt1->bind_param("i", $user_id);
    $stmt1->execute();
    $result1 = $stmt1->get_result()->fetch_assoc();
    $cart_count = $result1['total'] ?? 0;
    $stmt2 = $conn->prepare("SELECT COUNT(*) as total FROM booking WHERE user_id=?");
    $stmt2->bind_param("i", $user_id);
    $stmt2->execute();
    $result2 = $stmt2->get_result()->fetch_assoc();
    $booking_count = $result2['total'] ?? 0;
    $total_cart = $cart_count + $booking_count;
    echo json_encode(['success' => true, 'cart_count' => $total_cart]);
} else {
    echo json_encode(['success' => false, 'message' => $conn->error]);
}
exit; 