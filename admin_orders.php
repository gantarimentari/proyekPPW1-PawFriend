<?php
include_once("config.php");
session_start();
// Cek jika bukan admin, redirect (opsional, tambahkan jika ada sistem role)
// if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) { header('Location: login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Daftar Order Masuk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f8f9fa; }
    .order-table th, .order-table td { vertical-align: middle; }
    .order-detail-table { font-size: 0.95em; }
  </style>
</head>
<body>
<div class="container py-4">
  <h2 class="mb-4">Daftar Order Masuk</h2>
  <table class="table table-bordered table-hover order-table bg-white">
    <thead class="table-light">
      <tr>
        <th>ID Order</th>
        <th>User</th>
        <th>Tanggal</th>
        <th>Status</th>
        <th>Total</th>
        <th>Detail</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $sql = "SELECT o.*, u.name FROM orders o JOIN users u ON o.id = u.id ORDER BY o.order_id DESC";
      $result = $conn->query($sql);
      while ($order = $result->fetch_assoc()):
      ?>
      <tr>
        <td><?= $order['order_id'] ?></td>
        <td><?= htmlspecialchars($order['name']) ?></td>
        <td><?= date('d-m-Y H:i', strtotime($order['create_at'] ?? $order['order_date'] ?? 'now')) ?></td>
        <td><?= $order['status'] == 0 ? 'Baru' : ($order['status'] == 1 ? 'Diproses' : 'Selesai') ?></td>
        <td>Rp <?= number_format($order['total_price'],0,',','.') ?></td>
        <td>
          <table class="table table-sm order-detail-table">
            <thead>
              <tr>
                <th>Produk/Service</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody>
            <?php
            $q = "SELECT od.*, p.name AS product_name, s.name AS service_name FROM order_detail od
                  LEFT JOIN products p ON od.product_id = p.product_id
                  LEFT JOIN services s ON od.service_id = s.service_id
                  WHERE od.order_id = ?";
            $stmt = $conn->prepare($q);
            $stmt->bind_param("i", $order['order_id']);
            $stmt->execute();
            $details = $stmt->get_result();
            while ($d = $details->fetch_assoc()):
              $nama = $d['product_id'] ? $d['product_name'] : $d['service_name'];
            ?>
              <tr>
                <td><?= htmlspecialchars($nama) ?></td>
                <td><?= $d['quantity'] ?></td>
                <td>Rp <?= number_format($d['price'],0,',','.') ?></td>
                <td>Rp <?= number_format($d['price'] * $d['quantity'],0,',','.') ?></td>
              </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html> 