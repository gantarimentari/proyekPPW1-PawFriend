<?php
// Koneksi database
include 'config.php';

// Handler logic di sini, sebelum HTML
if (isset($_POST['delete_product_id'])) {
  $id = intval($_POST['delete_product_id']);
  $conn->query("UPDATE products SET is_archived=1 WHERE product_id=$id");
  header("Location: admin_manage.php");
  exit();
}
// Edit produk
if (isset($_POST['edit_product_id'])) {
  $id = intval($_POST['edit_product_id']);
  $name = $_POST['edit_product_name'];
  $desc = $_POST['edit_product_desc'];
  $price = intval($_POST['edit_product_price']);
  $stock = intval($_POST['edit_product_stock']);
  $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, stock=? WHERE product_id=?");
  $stmt->bind_param("ssiii", $name, $desc, $price, $stock, $id);
  $stmt->execute();
  header("Location: admin_manage.php");
  exit();
}
// Hapus service
if (isset($_POST['delete_service_id'])) {
  $id = intval($_POST['delete_service_id']);
  $conn->query("DELETE FROM services WHERE service_id=$id");
  header("Location: admin_manage.php");
  exit();
}
// Edit service
if (isset($_POST['edit_service_id'])) {
  $id = intval($_POST['edit_service_id']);
  $name = $_POST['edit_service_name'];
  $desc = $_POST['edit_service_desc'];
  $price = intval($_POST['edit_service_price']);
  $stmt = $conn->prepare("UPDATE services SET name=?, description=?, price=? WHERE service_id=?");
  $stmt->bind_param("ssii", $name, $desc, $price, $id);
  $stmt->execute();
  header("Location: admin_manage.php");
  exit();
}
// Handler restore produk
if (isset($_POST['restore_product_id'])) {
  $id = intval($_POST['restore_product_id']);
  $conn->query("UPDATE products SET is_archived=0 WHERE product_id=$id");
  header("Location: admin_manage.php");
  exit();
}

include_once("config.php");
session_start();

// Cek login admin (bisa disesuaikan sesuai sistem loginmu)
// if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
//     header('Location: login.php');
//     exit;
// }

$message = '';
$product_image_url = '';
$service_image_url = '';

// Handle tambah produk
if (isset($_POST['submit_product'])) {
    $name = trim($_POST['product_name']);
    $desc = trim($_POST['product_desc']);
    $price = intval($_POST['product_price']);
    $stock = intval($_POST['product_stock']);
    $image = '';
    $upload_dir = 'assets/product/';
    if ($name && $desc && $price > 0 && $stock >= 0) {
        // Handle upload gambar
        if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
            $allowed = ['jpg','jpeg','png','gif'];
            $file_name = $_FILES['product_image']['name'];
            $file_tmp = $_FILES['product_image']['tmp_name'];
            $file_size = $_FILES['product_image']['size'];
            $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                $message = 'Format gambar harus JPG, JPEG, PNG, atau GIF!';
            } elseif ($file_size > 2*1024*1024) {
                $message = 'Ukuran gambar maksimal 2MB!';
            } else {
                $new_name = uniqid('prod_', true) . '.' . $ext;
                if (move_uploaded_file($file_tmp, $upload_dir . $new_name)) {
                    $image = $new_name;
                    $product_image_url = $upload_dir . $new_name;
                } else {
                    $message = 'Gagal upload gambar!';
                }
            }
        }
        if ($message === '') {
            $stmt = $conn->prepare("INSERT INTO products (name, description, price, stock, image) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssiis", $name, $desc, $price, $stock, $image);
            if ($stmt->execute()) {
                $message = 'Produk berhasil ditambahkan!';
            } else {
                $message = 'Gagal tambah produk: ' . $conn->error;
            }
        }
    } else {
        $message = 'Semua field produk wajib diisi!';
    }
}

// Handle tambah service
if (isset($_POST['submit_service'])) {
    $name = trim($_POST['service_name']);
    $desc = trim($_POST['service_desc']);
    $price = intval($_POST['service_price']);
    $image = '';
    $upload_dir = 'assets/services/';
    if ($name && $desc && $price > 0) {
        // Handle upload gambar (kode baru, mirip produk)
        if (isset($_FILES['service_image']) && $_FILES['service_image']['error'] == 0) {
            $allowed = ['jpg','jpeg','png','gif'];
            $file_name = $_FILES['service_image']['name'];
            $file_tmp = $_FILES['service_image']['tmp_name'];
            $file_size = $_FILES['service_image']['size'];
            $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                $message = 'Format gambar harus JPG, JPEG, PNG, atau GIF!';
            } elseif ($file_size > 2*1024*1024) {
                $message = 'Ukuran gambar maksimal 2MB!';
            } else {
                $new_name = uniqid('serv_', true) . '.' . $ext;
                if (move_uploaded_file($file_tmp, $upload_dir . $new_name)) {
                    $image = $new_name;
                    $service_image_url = $upload_dir . $new_name;
                } else {
                    $message = 'Gagal upload gambar!';
                }
            }
        }
        if ($message === '') {
            $stmt = $conn->prepare("INSERT INTO services (name, description, price, image) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssis", $name, $desc, $price, $image);
            if ($stmt->execute()) {
                $message = 'Service berhasil ditambahkan!';
            } else {
                $message = 'Gagal tambah service: ' . $conn->error;
            }
        }
    } else {
        $message = 'Semua field service wajib diisi!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Tambah Produk & Service</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
    <link rel="icon" type="image/png" href="assets/logoPawfriend.png">
    <link rel="stylesheet" href="admin_manage.css">
</head>
<body>
<div class="container admin-container mt-5">
    <h2 class="mb-4 text-center">Admin: Tambah Produk & Service</h2>
    <?php if ($message): ?>
        <div class="alert alert-info text-center"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <ul class="nav nav-tabs mb-4" id="adminTab" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="produk-tab" data-bs-toggle="tab" data-bs-target="#produk" type="button" role="tab">Tambah Produk</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="service-tab" data-bs-toggle="tab" data-bs-target="#service" type="button" role="tab">Tambah Service</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="arsip-tab" data-bs-toggle="tab" data-bs-target="#arsip" type="button" role="tab">Produk Arsip</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="order-tab" data-bs-toggle="tab" data-bs-target="#order" type="button" role="tab">Order Masuk</button>
      </li>
    </ul>
    <div class="tab-content" id="adminTabContent">
      <div class="tab-pane fade show active" id="produk" role="tabpanel">
        <form method="POST" enctype="multipart/form-data" class="border p-4 rounded bg-light admin-form">
          <div class="mb-3">
            <label for="product_name" class="form-label">Nama Produk</label>
            <input type="text" class="form-control" id="product_name" name="product_name" required>
          </div>
          <div class="mb-3">
            <label for="product_desc" class="form-label">Deskripsi</label>
            <textarea class="form-control" id="product_desc" name="product_desc" required></textarea>
          </div>
          <div class="mb-3">
            <label for="product_price" class="form-label">Harga (Rp)</label>
            <input type="number" class="form-control" id="product_price" name="product_price" required>
          </div>
          <div class="mb-3">
            <label for="product_stock" class="form-label">Stok</label>
            <input type="number" class="form-control" id="product_stock" name="product_stock" required>
          </div>
          <div class="mb-3">
            <label for="product_image" class="form-label">Gambar Produk</label>
            <input type="file" class="form-control" id="product_image" name="product_image" accept="image/*" onchange="previewImage(event, 'imgPreview')">
            <div class="mt-2">
              <img id="imgPreview" src="#" alt="Preview" style="max-width:150px; display:none;" class="img-thumbnail">
            </div>
          </div>
          <button type="submit" name="submit_product" class="btn btn-primary w-100">Tambah Produk</button>
        </form>
        <?php if ($product_image_url): ?>
          <div class="text-center mt-3">
            <img src="<?php echo $product_image_url; ?>" alt="Produk" class="img-thumbnail" style="max-width:200px;">
          </div>
        <?php endif; ?>
        <h3 class="mt-5 mb-3">Daftar Produk</h3>
        <input type="text" class="form-control mb-3" id="searchProduct" placeholder="Cari produk...">
        <table class="admin-table" id="productTable">
          <thead>
            <tr>
              <th>Gambar</th>
              <th>Nama</th>
              <th>Deskripsi</th>
              <th>Harga</th>
              <th>Stok</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $result = $conn->query("SELECT * FROM products WHERE is_archived=0 ORDER BY product_id DESC");
            while ($row = $result->fetch_assoc()):
              $img = $row['image'] ? 'assets/product/' . htmlspecialchars($row['image']) : 'assets/product/default.jpg';
            ?>
            <tr>
              <td><img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>"></td>
              <td><?php echo htmlspecialchars($row['name']); ?></td>
              <td><?php echo htmlspecialchars($row['description']); ?></td>
              <td>Rp <?php echo number_format($row['price'],0,',','.'); ?></td>
              <td><?php echo $row['stock']; ?></td>
              <td>
                <button class="btn btn-edit" data-bs-toggle="modal" data-bs-target="#editProductModal<?php echo $row['product_id']; ?>">Edit</button>
                <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus produk ini?');">
                  <input type="hidden" name="delete_product_id" value="<?php echo $row['product_id']; ?>">
                  <button type="submit" class="btn btn-delete">Hapus</button>
                </form>
              </td>
            </tr>
            <!-- Modal Edit Produk -->
            <div class="modal fade admin-modal" id="editProductModal<?php echo $row['product_id']; ?>" tabindex="-1">
              <div class="modal-dialog">
                <div class="modal-content">
                  <form method="POST">
                    <div class="modal-header">
                      <h5 class="modal-title">Edit Produk</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <input type="hidden" name="edit_product_id" value="<?php echo $row['product_id']; ?>">
                      <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" name="edit_product_name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="edit_product_desc" required><?php echo htmlspecialchars($row['description']); ?></textarea>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" class="form-control" name="edit_product_price" value="<?php echo $row['price']; ?>" required>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" class="form-control" name="edit_product_stock" value="<?php echo $row['stock']; ?>" required>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                      <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
      <div class="tab-pane fade" id="service" role="tabpanel">
        <form method="POST" enctype="multipart/form-data" class="border p-4 rounded bg-light admin-form">
          <div class="mb-3">
            <label for="service_name" class="form-label">Nama Service</label>
            <input type="text" class="form-control" id="service_name" name="service_name" required>
          </div>
          <div class="mb-3">
            <label for="service_desc" class="form-label">Deskripsi</label>
            <textarea class="form-control" id="service_desc" name="service_desc" required></textarea>
          </div>
          <div class="mb-3">
            <label for="service_price" class="form-label">Harga (Rp)</label>
            <input type="number" class="form-control" id="service_price" name="service_price" required>
          </div>
          <div class="mb-3">
            <label for="service_image" class="form-label">Gambar Service</label>
            <input type="file" class="form-control" id="service_image" name="service_image" accept="image/*" onchange="previewImage(event, 'imgPreviewService')">
            <div class="mt-2">
              <img id="imgPreviewService" src="#" alt="Preview" style="max-width:150px; display:none;" class="img-thumbnail">
            </div>
          </div>
          <button type="submit" name="submit_service" class="btn btn-success w-100">Tambah Service</button>
        </form>
        <?php if ($service_image_url): ?>
          <div class="text-center mt-3">
            <img src="<?php echo $service_image_url; ?>" alt="Service" class="img-thumbnail" style="max-width:200px;">
          </div>
        <?php endif; ?>
        <h3 class="mt-5 mb-3">Daftar Service</h3>
        <input type="text" class="form-control mb-3" id="searchService" placeholder="Cari service...">
        <table class="admin-table" id="serviceTable">
          <thead>
            <tr>
              <th>Gambar</th>
              <th>Nama</th>
              <th>Deskripsi</th>
              <th>Harga</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $result = $conn->query("SELECT * FROM services ORDER BY service_id DESC");
            while ($row = $result->fetch_assoc()):
              $img = $row['image'] ? 'assets/services/' . htmlspecialchars($row['image']) : 'assets/services/default.jpg';
            ?>
            <tr>
              <td><img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>"></td>
              <td><?php echo htmlspecialchars($row['name']); ?></td>
              <td><?php echo htmlspecialchars($row['description']); ?></td>
              <td>Rp <?php echo number_format($row['price'],0,',','.'); ?></td>
              <td>
                <button class="btn btn-edit" data-bs-toggle="modal" data-bs-target="#editServiceModal<?php echo $row['service_id']; ?>">Edit</button>
                <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus service ini?');">
                  <input type="hidden" name="delete_service_id" value="<?php echo $row['service_id']; ?>">
                  <button type="submit" class="btn btn-delete">Hapus</button>
                </form>
              </td>
            </tr>
            <!-- Modal Edit Service -->
            <div class="modal fade admin-modal" id="editServiceModal<?php echo $row['service_id']; ?>" tabindex="-1">
              <div class="modal-dialog">
                <div class="modal-content">
                  <form method="POST">
                    <div class="modal-header">
                      <h5 class="modal-title">Edit Service</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <input type="hidden" name="edit_service_id" value="<?php echo $row['service_id']; ?>">
                      <div class="mb-3">
                        <label class="form-label">Nama Service</label>
                        <input type="text" class="form-control" name="edit_service_name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="edit_service_desc" required><?php echo htmlspecialchars($row['description']); ?></textarea>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" class="form-control" name="edit_service_price" value="<?php echo $row['price']; ?>" required>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                      <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
      <div class="tab-pane fade" id="arsip" role="tabpanel">
        <h3 class="mb-3">Produk Diarsipkan</h3>
        <table class="admin-table">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Deskripsi</th>
              <th>Harga</th>
              <th>Stok</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $arsip = $conn->query("SELECT * FROM products WHERE is_archived=1 ORDER BY product_id DESC");
            while ($row = $arsip->fetch_assoc()):
            ?>
            <tr>
              <td><?php echo htmlspecialchars($row['name']); ?></td>
              <td><?php echo htmlspecialchars($row['description']); ?></td>
              <td>Rp <?php echo number_format($row['price'],0,',','.'); ?></td>
              <td><?php echo $row['stock']; ?></td>
              <td>
                <form method="POST" style="display:inline;">
                  <input type="hidden" name="restore_product_id" value="<?php echo $row['product_id']; ?>">
                  <button type="submit" class="btn btn-success btn-sm">Restore</button>
                </form>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
      <div class="tab-pane fade" id="order" role="tabpanel">
        <h3 class="mb-4">Daftar Order Masuk</h3>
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
            $sql = "SELECT o.*, u.name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.order_id DESC";
            $result = $conn->query($sql);
            if (!$result) {
              echo '<tr><td colspan="6" class="text-danger">SQL Error: ' . htmlspecialchars($conn->error) . '</td></tr>';
            } else {
              while ($order = $result->fetch_assoc()):
            ?>
            <tr>
              <td><?= $order['order_id'] ?></td>
              <td><?= htmlspecialchars($order['name']) ?></td>
              <td><?= isset($order['created_at']) ? date('d-m-Y H:i', strtotime($order['created_at'])) : '-' ?></td>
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
                      <th>Nama Hewan</th>
                      <th>Tanggal Booking</th>
                      <th>Jam Booking</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php
                  $q = "SELECT od.*, p.name AS product_name, s.name AS service_name, b.pet_name, b.booking_date, b.booking_time
                        FROM order_detail od
                        LEFT JOIN products p ON od.product_id = p.product_id
                        LEFT JOIN services s ON od.service_id = s.service_id
                        LEFT JOIN booking b ON od.service_id = b.service_id AND b.user_id = ?
                        WHERE od.order_id = ?";
                  $stmt = $conn->prepare($q);
                  $stmt->bind_param("ii", $order['user_id'], $order['order_id']);
                  $stmt->execute();
                  $details = $stmt->get_result();
                  while ($d = $details->fetch_assoc()):
                    $nama = $d['product_id'] ? $d['product_name'] : $d['service_name'];
                    $pet_name = $d['pet_name'] ?? '-';
                    $booking_date = $d['booking_date'] ?? '-';
                    $booking_time = $d['booking_time'] ?? '-';
                  ?>
                    <tr>
                      <td><?= htmlspecialchars($nama) ?></td>
                      <td><?= $d['quantity'] ?></td>
                      <td>Rp <?= number_format($d['price'],0,',','.') ?></td>
                      <td>Rp <?= number_format($d['price'] * $d['quantity'],0,',','.') ?></td>
                      <td><?= htmlspecialchars($pet_name) ?></td>
                      <td><?= $booking_date ?></td>
                      <td><?= $booking_time ?></td>
                    </tr>
                  <?php endwhile; ?>
                  </tbody>
                </table>
              </td>
            </tr>
            <?php endwhile; } ?>
          </tbody>
        </table>
      </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function previewImage(event, id) {
  const imgPreview = document.getElementById(id);
  const file = event.target.files[0];
  if (file) {
    imgPreview.src = URL.createObjectURL(file);
    imgPreview.style.display = 'block';
  } else {
    imgPreview.src = '#';
    imgPreview.style.display = 'none';
  }
}
document.getElementById('searchProduct').addEventListener('keyup', function() {
  let filter = this.value.toLowerCase();
  let rows = document.querySelectorAll('#productTable tbody tr');
  rows.forEach(row => {
    let text = row.textContent.toLowerCase();
    row.style.display = text.includes(filter) ? '' : 'none';
  });
});
document.getElementById('searchService').addEventListener('keyup', function() {
  let filter = this.value.toLowerCase();
  let rows = document.querySelectorAll('#serviceTable tbody tr');
  rows.forEach(row => {
    let text = row.textContent.toLowerCase();
    row.style.display = text.includes(filter) ? '' : 'none';
  });
});
</script>
</body>
</html> 