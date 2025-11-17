<?php
include_once("config.php");
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}
$user_id = $_SESSION['id'];
file_put_contents('debug_userid.log', 'user_id: ' . $user_id . PHP_EOL, FILE_APPEND);

// Ambil produk di cart
$cart_products = [];
$sql = "SELECT c.*, p.price FROM cart_table c JOIN products p ON c.product_id = p.product_id WHERE c.user_id=? AND c.product_id IS NOT NULL";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'SQL Error: ' . $conn->error]);
    exit;
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $cart_products[] = $row;
}
// Ambil booking layanan
$bookings = [];
$sql = "SELECT b.*, s.price FROM booking b JOIN services s ON b.service_id = s.service_id WHERE b.user_id=?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'SQL Error: ' . $conn->error]);
    exit;
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $bookings[] = $row;
}
if (empty($cart_products) && empty($bookings)) {
    echo json_encode(['success' => false, 'message' => 'Keranjang kosong']);
    exit;
}
// Hitung total
$total = 0;
foreach($cart_products as $p) $total += $p['price'] * $p['quantity'];
foreach($bookings as $b) $total += $b['price'];
// Simpan ke tabel orders
$stmt = $conn->prepare("INSERT INTO orders (user_id, total_price, status) VALUES (?, ?, 0)");
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'SQL Error: ' . $conn->error]);
    exit;
}
$stmt->bind_param("ii", $user_id, $total);
if (!$stmt->execute()) {
    echo json_encode(['success' => false, 'message' => $conn->error]);
    exit;
}
$order_id = $conn->insert_id;
// Simpan detail produk
foreach($cart_products as $p) {
    $stmt = $conn->prepare("INSERT INTO order_detail (order_id, product_id, service_id, quantity, price) VALUES (?, ?, NULL, ?, ?)");
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'SQL Error: ' . $conn->error]);
        exit;
    }
    $stmt->bind_param("iiii", $order_id, $p['product_id'], $p['quantity'], $p['price']);
    $stmt->execute();
    // Update stok produk
    $update_stok = $conn->prepare("UPDATE products SET stock = stock - ? WHERE product_id = ?");
    $update_stok->bind_param("ii", $p['quantity'], $p['product_id']);
    $update_stok->execute();
}
// Simpan detail booking
foreach($bookings as $b) {
    $quantity = 1;
    $stmt = $conn->prepare("INSERT INTO order_detail (order_id, product_id, service_id, quantity, price, booking_date, booking_time) VALUES (?, NULL, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'SQL Error: ' . $conn->error]);
        exit;
    }
    $stmt->bind_param("iiisss", $order_id, $b['service_id'], $quantity, $b['price'], $b['booking_date'], $b['booking_time']);
    $stmt->execute();
}
// Hapus cart dan booking user
$conn->query("DELETE FROM cart_table WHERE user_id=$user_id");
$conn->query("DELETE FROM booking WHERE user_id=$user_id");
echo json_encode(['success' => true]);
exit; 