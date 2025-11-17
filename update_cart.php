<?php
include_once("config.php");
session_start();

header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Pastikan user sudah login
if (!isset($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$user_id = $_SESSION['id'];
$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : null;
$service_id = isset($_POST['service_id']) ? intval($_POST['service_id']) : null;
$quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 0;

if (!$product_id && !$service_id) {
    echo json_encode(['success' => false, 'message' => 'No product or service specified']);
    exit;
}

// Hapus jika quantity 0
if ($quantity == 0) {
    if ($product_id) {
        $stmt = $conn->prepare("DELETE FROM cart_table WHERE user_id=? AND product_id=?");
        $stmt->bind_param("ii", $user_id, $product_id);
        if (!$stmt->execute()) {
            die('SQL Error (DELETE product): ' . $stmt->error);
        }
    } else {
        $stmt = $conn->prepare("DELETE FROM cart_table WHERE user_id=? AND service_id=?");
        $stmt->bind_param("ii", $user_id, $service_id);
        if (!$stmt->execute()) {
            die('SQL Error (DELETE service): ' . $stmt->error);
        }
    }
} else {
    // Cek apakah sudah ada di cart_table
    if ($product_id) {
        $check = $conn->prepare("SELECT * FROM cart_table WHERE user_id=? AND product_id=?");
        $check->bind_param("ii", $user_id, $product_id);
    } else {
        $check = $conn->prepare("SELECT * FROM cart_table WHERE user_id=? AND service_id=?");
        $check->bind_param("ii", $user_id, $service_id);
    }
    $check->execute();
    $result = $check->get_result();

    if ($result && $result->num_rows > 0) {
        // Update quantity
        if ($product_id) {
            $update = $conn->prepare("UPDATE cart_table SET quantity=? WHERE user_id=? AND product_id=?");
            $update->bind_param("iii", $quantity, $user_id, $product_id);
            if (!$update->execute()) {
                die('SQL Error (UPDATE product): ' . $update->error);
            }
        } else {
            $update = $conn->prepare("UPDATE cart_table SET quantity=? WHERE user_id=? AND service_id=?");
            $update->bind_param("iii", $quantity, $user_id, $service_id);
            if (!$update->execute()) {
                die('SQL Error (UPDATE service): ' . $update->error);
            }
        }
    } else {
        // Insert new
        $insert = $conn->prepare("INSERT INTO cart_table (user_id, product_id, service_id, quantity) VALUES (?, ?, ?, ?)");
        $insert->bind_param("iiii", $user_id, $product_id, $service_id, $quantity);
        if (!$insert->execute()) {
            die('SQL Error (INSERT): ' . $insert->error);
        }
    }
}

// Hitung total cart dari database
$count = $conn->prepare("SELECT SUM(quantity) as total FROM cart_table WHERE user_id=?");
$count->bind_param("i", $user_id);
$count->execute();
$count_result = $count->get_result()->fetch_assoc();
$cart_count = $count_result['total'] ?? 0;

echo json_encode([
    'success' => true,
    'cart_count' => $cart_count
]);
exit;

// Jika ingin juga menghitung booking_cart:
$booking_count = 0;
if (isset($_SESSION['booking_cart'])) {
    foreach ($_SESSION['booking_cart'] as $item) {
        $booking_count += $item['qty'];
    }
}
$total_cart = $cart_count + $booking_count;

// Kembalikan response ke JS
echo json_encode([
    'success' => true,
    'cart_count' => $cart_count,
    'booking_count' => $booking_count,
    'total_cart' => $total_cart
]); 