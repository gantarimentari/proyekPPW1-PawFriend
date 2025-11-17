<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include_once("config.php");

// Cek apakah user sudah login
if (!isset($_SESSION['id'])) {
  // Redirect ke halaman login
  header("Location: login.php");
  exit;
}
$user_id = $_SESSION['id'];
// $_SESSION['user_id'] = $row['id']; // atau sesuai nama kolom ID user


// Ambil produk di cart
$cart_products = [];
$sql = "SELECT c.*, p.name, p.price, p.image 
        FROM cart_table c 
        JOIN products p ON c.product_id = p.product_id 
        WHERE c.user_id = ? AND c.product_id IS NOT NULL";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
if (isset($stmt) && !$stmt->execute()) {
    file_put_contents('cart_error.log', $stmt->error . PHP_EOL, FILE_APPEND);
}
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $cart_products[] = $row;
}

// Ambil service di cart
$cart_services = [];
$sql = "SELECT c.*, s.name, s.price, s.image 
        FROM cart_table c 
        JOIN services s ON c.service_id = s.service_id 
        WHERE c.user_id = ? AND c.service_id IS NOT NULL";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
if (isset($stmt) && !$stmt->execute()) {
    file_put_contents('cart_error.log', $stmt->error . PHP_EOL, FILE_APPEND);
}
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $cart_services[] = $row;
}

// Ambil booking layanan dari tabel booking
$bookings = [];
if (isset($_SESSION['id'])) {
    $user_id = $_SESSION['id'];
    $sql = "SELECT b.*, s.name AS service_name, s.price, s.image FROM booking b JOIN services s ON b.service_id = s.service_id WHERE b.user_id = ? ORDER BY b.booking_date, b.booking_time";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
}

// Hitung total
$total_products = 0;
foreach($cart_products as $product) {
    $total_products += $product['price'] * $product['quantity'];
}
$total_services = 0;
foreach($cart_services as $service) {
    $total_services += $service['price'] * $service['quantity'];
}
$total_booking = 0;
foreach($bookings as $booking) {
    $total_booking += $booking['price'];
}
$total = $total_products + $total_booking;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - PawFriend</title>
    <link rel="icon" type="image/png" href="assets/logoPawfriend.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="checkout.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
    href="https://fonts.googleapis.com/css2?family=Bangers&family=Carter+One&family=Nunito+Sans:wght@400;700&display=swap"
    rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="navbar navbar-expand-lg " data-header>
        <nav class="container">
            <a class="logo navbar-brand" href="index.php">
                <img src="assets/logoPawfriend.png" alt="logo">PawFriend
            </a>
        </nav>
    </header>
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8">
                <div class="order-section mb-4">
                    <h2 class="section-title">Produk di Keranjang</h2>
                    <div class="products-list">
                      <?php if (count($cart_products) == 0): ?>
                        <p class="text-muted">Tidak ada produk di keranjang.</p>
                      <?php endif; ?>
                      <?php foreach($cart_products as $product): ?>
                        <div class="product-item">
                          <img src="assets/product/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image">
                          <div class="product-details">
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="price">Rp <?php echo number_format($product['price']); ?></p>
                            <div class="quantity">
                              <button class="quantity-btn minus" data-product-id="<?php echo $product['product_id']; ?>">-</button>
                              <span class="quantity-value" id="qty-<?php echo $product['product_id']; ?>"><?php echo $product['quantity']; ?></span>
                              <button class="quantity-btn plus" data-product-id="<?php echo $product['product_id']; ?>">+</button>
                            </div>
                          </div>
                          <div class="product-total" id="total-<?php echo $product['product_id']; ?>">
                            Rp <?php echo number_format($product['price'] * $product['quantity']); ?>
                          </div>
                        </div>
                      <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="order-section">
                    <h2 class="section-title">Layanan di Booking</h2>
                    <div class="services-list">
                      <?php if (count($bookings) == 0): ?>
                        <p class="text-muted">Tidak ada layanan di booking.</p>
                      <?php endif; ?>
                      <?php foreach($bookings as $booking): ?>
                        <div class="service-item" id="booking-<?php echo $booking['booking_id']; ?>">
                          <img src="assets/services/<?php echo htmlspecialchars($booking['image']); ?>" alt="<?php echo htmlspecialchars($booking['service_name']); ?>" class="service-image">
                          <div class="service-details">
                            <h3><?php echo htmlspecialchars($booking['service_name']); ?></h3>
                            <div><strong>Nama Hewan:</strong> <?php echo htmlspecialchars($booking['pet_name']); ?></div>
                            <div><strong>Jenis:</strong> <?php echo htmlspecialchars($booking['pet_type']); ?></div>
                            <div><strong>Tanggal:</strong> <?php echo htmlspecialchars($booking['booking_date']); ?></div>
                            <div><strong>Jam:</strong> <?php echo htmlspecialchars($booking['booking_time']); ?></div>
                            <?php if (!empty($booking['note'])): ?>
                              <div><strong>Catatan:</strong> <?php echo htmlspecialchars($booking['note']); ?></div>
                            <?php endif; ?>
                          </div>
                          <div class="service-total">
                            Rp <?php echo number_format($booking['price']); ?>
                            <button class="btn btn-danger btn-sm ms-2 btn-delete-booking" data-booking-id="<?php echo $booking['booking_id']; ?>" title="Batalkan layanan"><i class="bi bi-trash"></i></button>
                          </div>
                        </div>
                      <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="payment-summary">
                    <h2 class="summary-title">Ringkasan Pembayaran</h2>
                    <div class="summary-details">
                        <div class="summary-item">Total Produk <span>Rp <?php echo number_format($total_products); ?></span></div>
                        <div class="summary-item">Total Layanan <span>Rp <?php echo number_format($total_booking); ?></span></div>
                        <div class="summary-divider"></div>
                        <div class="summary-item total">Total <span>Rp <?php echo number_format($total); ?></span></div>
                    </div>
                    <form action="place_order.php" method="POST">
                        <!-- Input tersembunyi untuk total harga -->
                        <input type="hidden" name="total_harga" value="<?= $total_harga ?>">
                        <button type="submit" name="place_order" value="1" class="btn-payment" id="btnPlaceOrder" <?php if ($total == 0) echo 'disabled'; ?>>Bayar Sekarang</button>
                    </form>
                    
                    <form action="order_history.php" method="get" style="margin-top: 10px;">
                      <button type="submit" class="btn-history">Lihat Riwayat Pesanan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.querySelectorAll('.quantity-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        const productId = this.dataset.productId;
        const isPlus = this.classList.contains('plus');
        const qtySpan = document.getElementById('qty-' + productId);
        let qty = parseInt(qtySpan.textContent);
        const productItem = qtySpan.closest('.product-item');
        const productName = productItem.querySelector('h3').textContent;
        if (isPlus) {
          qty++;
          updateCartQty(productId, qty, qtySpan, productItem);
        } else {
          if (qty > 1) {
            qty--;
            updateCartQty(productId, qty, qtySpan, productItem);
          } else if (qty === 1) {
            if (confirm('Hapus ' + productName + ' dari keranjang?')) {
              // Set quantity to 0 (hapus)
              updateCartQty(productId, 0, qtySpan, productItem, true);
            }
          }
        }
      });
    });
    function updateCartQty(productId, qty, qtySpan, productItem, isDelete = false) {
      fetch('update_cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `product_id=${productId}&quantity=${qty}`
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          if (qty > 0) {
            qtySpan.textContent = qty;
            // Update total harga produk
            const price = parseInt(qtySpan.closest('.product-item').querySelector('.price').textContent.replace(/[^\d]/g, ''));
            document.getElementById('total-' + productId).textContent = 'Rp ' + (price * qty).toLocaleString('id-ID');
          } else if (isDelete) {
            // Hapus elemen produk dari halaman
            productItem.remove();
          }
          // Update total pembayaran
          updateTotalPembayaran();
          // Update badge cart di header
          const cartBadge = document.querySelector('.cart-badge');
          if (cartBadge) cartBadge.textContent = data.cart_count;
        } else {
          alert('Gagal update cart: ' + (data.message || 'Unknown error'));
        }
      });
    }
    function updateTotalPembayaran() {
      let total = 0;
      document.querySelectorAll('.product-total').forEach(el => {
        total += parseInt(el.textContent.replace(/[^\d]/g, ''));
      });
      document.querySelectorAll('.service-total').forEach(el => {
        total += parseInt(el.textContent.replace(/[^\d]/g, ''));
      });
      document.querySelector('.summary-item.total span').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }
    document.querySelectorAll('.btn-delete-booking').forEach(btn => {
      btn.addEventListener('click', function() {
        const bookingId = this.dataset.bookingId;
        if (confirm('Batalkan layanan ini?')) {
          fetch('delete_booking.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `booking_id=${bookingId}`
          })
          .then(res => res.json())
          .then(data => {
            if (data.success) {
              // Hapus card dari halaman
              const card = document.getElementById('booking-' + bookingId);
              if (card) card.remove();
              // Update total pembayaran
              updateTotalPembayaran();
              // Update badge cart di header
              const cartBadge = document.querySelector('.cart-badge');
              if (cartBadge && data.cart_count !== undefined) cartBadge.textContent = data.cart_count;
            } else {
              alert('Gagal hapus booking: ' + (data.message || 'Unknown error'));
            }
          });
        }
      });
    });
    document.getElementById('btnPlaceOrder').addEventListener('click', function() {
      if (confirm('Lanjutkan pembayaran dan simpan pesanan?')) {
        fetch('place_order.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: ''
        })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            alert('Pesanan berhasil disimpan! silahkan cek email anda untuk detail pesanan.');
            window.location.href = 'index.php';
          } else {
            alert('Gagal menyimpan pesanan: ' + (data.message || 'Unknown error'));
          }
        });
      }
    });
    </script>
</body>
</html>
