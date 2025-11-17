<?php
include_once("config.php");
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['id'];
// Ambil semua order user
$sql = "SELECT * FROM orders WHERE user_id=? ORDER BY order_id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pesanan - PawFriend</title>
    <link rel="stylesheet" href="checkout.css">
    <link rel="stylesheet" href="order-history.css">
    <link rel="icon" type="image/png" href="assets/logoPawfriend.png">
    <style>
    body { background: #fdf6ec; }
    .order-history-card {
        border: 1px solid #f3e2c7;
        border-radius: 12px;
        background: #fffbe9;
        box-shadow: 0 2px 8px rgba(241, 100, 46, 0.07);
        padding: 24px;
        margin-bottom: 32px;
        transition: box-shadow 0.2s;
    }
    .order-history-card:hover {
        box-shadow: 0 6px 24px rgba(241, 100, 46, 0.13);
    }
    .order-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .order-id { font-weight: bold; color: #f1642e; }
    .order-date { color: #888; font-size: 0.98em; }
    .order-status {
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 0.95em;
        font-weight: bold;
        color: #fff;
        background: #f1642e;
        margin-left: 8px;
    }
    .order-status.selesai { background: #4CAF50; }
    .order-status.menunggu { background: #f1642e; }
    .order-total { font-size: 1.1em; font-weight: bold; color: #333; margin-bottom: 8px; }
    .order-detail-list { margin: 0; padding-left: 18px; }
    .order-detail-list li { margin-bottom: 4px; font-size: 1em; }
    .order-detail-list strong { color: #f1642e; }
    @media (max-width: 600px) {
      .order-history-card { padding: 14px; }
      .order-header { flex-direction: column; align-items: flex-start; gap: 4px; }
    }
    </style>
</head>
<body>
    <div class="container py-5">
        <h2 class="mb-4">Riwayat Pesanan Anda</h2>
        <?php if ($orders->num_rows == 0): ?>
            <p>Belum ada pesanan.</p>
        <?php else: ?>
            <?php while($order = $orders->fetch_assoc()): ?>
                <div class="order-history-card">
                    <div class="order-header">
                        <span class="order-id">#<?php echo $order['order_id']; ?></span>
                        <span class="order-date">Tanggal: <?php echo $order['order_date']; ?></span>
                        <span class="order-status <?php echo $order['status'] == 0 ? 'menunggu' : 'selesai'; ?>">
                          <?php echo $order['status'] == 0 ? 'Menunggu' : 'Selesai'; ?>
                        </span>
                    </div>
                    <div class="order-total">Total: Rp <?php echo number_format($order['total_price']); ?></div>
                    <div class="mt-2">
                        <strong>Detail:</strong>
                        <ul class="order-detail-list">
                        <?php
                        $stmt2 = $conn->prepare("SELECT od.*, p.name as product_name, s.name as service_name FROM order_detail od
                            LEFT JOIN products p ON od.product_id = p.product_id
                            LEFT JOIN services s ON od.service_id = s.service_id
                            WHERE od.order_id=?");
                        $stmt2->bind_param("i", $order['order_id']);
                        $stmt2->execute();
                        $details = $stmt2->get_result();
                        while($d = $details->fetch_assoc()):
                        ?>
                            <li>
                                <?php if ($d['product_id']): ?>
                                    Produk: <strong><?php echo htmlspecialchars($d['product_name']); ?></strong>
                                <?php elseif ($d['service_id']): ?>
                                    Layanan: <strong><?php echo htmlspecialchars($d['service_name']); ?></strong>
                                <?php endif; ?>
                                | Qty: <?php echo $d['quantity']; ?> | Harga: Rp <?php echo number_format($d['price']); ?>
                            </li>
                        <?php endwhile; ?>
                        </ul>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
        <a href="index.php" class="btn btn-primary mt-3">Kembali ke Beranda</a>
    </div>
</body>
</html> 