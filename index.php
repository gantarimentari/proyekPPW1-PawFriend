<?php
include_once("config.php");
session_start();

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
    $_SESSION['cart_count'] = 0;
}

$cart_count = 0;
$booking_count = 0;
if (isset($_SESSION['id'])) {
  $user_id = $_SESSION['id'];
  // Hitung produk di cart (cek tabel terlebih dahulu)
  $cartTableExists = @$conn->query("SHOW TABLES LIKE 'cart_table'");
  if ($cartTableExists && $cartTableExists->num_rows > 0) {
    $stmt = $conn->prepare("SELECT SUM(quantity) as total FROM cart_table WHERE user_id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $cart_count = $result['total'] ?? 0;
  } else {
    $cart_count = 0;
  }
  // Hitung jumlah booking layanan (cek tabel terlebih dahulu)
  $bookingTableExists = @$conn->query("SHOW TABLES LIKE 'booking'");
  if ($bookingTableExists && $bookingTableExists->num_rows > 0) {
    $stmt2 = $conn->prepare("SELECT COUNT(*) as total FROM booking WHERE user_id=?");
    $stmt2->bind_param("i", $user_id);
    $stmt2->execute();
    $result2 = $stmt2->get_result()->fetch_assoc();
    $booking_count = $result2['total'] ?? 0;
  } else {
    $booking_count = 0;
  }
}
$total_cart = $cart_count + $booking_count;

// Debugging
// echo "<pre>";
// echo "Session Status Debug:\n";
// var_dump($_SESSION);
// echo "</pre>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PawFriend</title>
  <!-- ini untuk icon -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet">

  <link rel="icon" type="image/png" href="assets/logoPawfriend.png">
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  
  <!--google font link-->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Bangers&family=Carter+One&family=Nunito+Sans:wght@400;700&display=swap"
    rel="stylesheet">

</head>
<body id="top">
  <header  class="navbar navbar-expand-lg d-flex  position-fixed" data-header>
      <nav class="container ">

        <a class="logo navbar-brand">
          <img src="assets/logoPawfriend.png" alt="logo">PawFriend
        </a>

        <!-- Cart and Account Icons (Always Visible) -->


        <div class="header-actions d-flex order-lg-3">
          <?php if(isset($_SESSION['id'])): ?>
          <!-- Dropdown user -->
          <a href="profile.php">
            <button class="action-btn " type="button"   aria-label="User Profile">
              <i class="bi bi-person"></i>
            </button>
            
          </a>

          <!-- Cart Icon -->
          <a href="checkout.php" class="action-btn position-relative" aria-label="Shopping Cart">
            <i class="bi bi-cart"></i>
            <span class="cart-badge position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                <?php echo $total_cart; ?>
            </span>
          </a>
          <?php endif; ?>

          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
          </button>
        </div>


      

        <div class="collapse navbar-collapse me-auto" id="navbarNav">
          <ul class="navbar-nav mx-auto" >
              <li class="nav-item"><a href="#" class="nav-link">Home</a></li>
              <li class="nav-item"><a href="#aboutus" class="nav-link">About Us</a></li>
              <li class="nav-item"><a href="#shop" class="nav-link">Products</a></li>
              <li class="nav-item"><a href="#services" class="nav-link">Services</a></li>
              <li class="nav-item"><a href="#contact" class="nav-link">Contact</a></li>
          </ul>
          <div class="d-flex justify-content-center">
            <?php if(isset($_SESSION['id'])): ?>
              <div class="dropdown">
                <button class="btn btn-login fw-bold rounded-pill px-4 py-2 dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                  <?php echo htmlspecialchars($_SESSION['email']); ?>
                </button>
                <ul class="dropdown-menu" aria-labelledby="userDropdown">
                  
                  <li><hr class="dropdown-divider"></li>
                  <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                </ul>
              </div>
            <?php else: ?>
              <a href="login.php">
                <button class="btn btn-login fw-bold rounded-pill px-4 py-2">Login</button>
              </a>
            <?php endif; ?>
          </div>
        </div>
        

      </nav>
  </header>
  <main>
    <div class="warna">
      <section class="satu">
        <div class="row align-items-center">

          <div class="text col-lg-6 text-center ">
            <h1>EVERYTHING FOR YOUR PET,<br>ALL IN ONE PLACE</h1>
            <p>From grooming to goodies — explore trusted pet care services and shop for your furry friends' daily needs.</p>
            
            <div class="btn-2">
              <button class="btn-2 btn-book">Book Now</button>
              <button class="btn-2 btn-shop">Shop Now</button>
            </div>           
          
          </div>

          <div class="col-lg-6 text-center">
              <img class="kucing-kardus img-fluid" src="assets/patpat.png" alt="Kucing dalam kardus">
          </div>
          
        </div>              
      </section>
    </div>
    <section class="dua about-section " id="aboutus">
        <figure class="icon-paw d-none d-md-block">
            <img src="assets/catfree.png" alt="Kucing lucu">
        </figure>

        <div  class="container">
            <div class="row d-flex justify-content-center align-items-center">
            
              
                <div class="col-lg-6 text-center">
                    <figure class="gbr_cat" >
                      <img  src="assets/bapakkucing.png" alt="Ilustrasi  kucing" class="foto-kucing">
                    </figure>
                </div>

                <div class="kiri col-lg-6 text-lg-start">
                  <a class="logo1 navbar-brand">
                    <img src="assets/logoPawfriend.png" alt="logo">PawFriend
                  </a>
                    <div class="kiri-bawah ">
                        <h2>Your Pet's Second Home</h2>
                        <p>Pawfriend adalah ruang nyaman untuk mengadopsi hewan, memenuhi kebutuhan harian mereka, dan merawat mereka dengan sepenuh hati.</p>
                    </div>

                    <ul class="pawfriend-cta-list list-unstyled"> 
                      <li>✔ Petshop lengkap & praktis</li>
                      <li>✔ Petcase nyaman untuk penitipan</li>
                      <li>✔ Area healing & bermain untuk si kesayangan</li>
                      <li>✔ Lebih dari 20 produk & layanan siap pakai</li>
                    </ul>    
                </div>
                  

              </div>
            
        </div>
        
    </section>
    <section class="tiga section-category" aria-label="category">
      <div class="container">
        <h2 class="text-center fw-bold">
          Available For
        </h2>

        <div class="categories-wrapper">
          <button class="nav-arrow left-arrow" aria-label="Previous categories">
            <i class="bi bi-chevron-left"></i>
          </button>
          
          <div class="categories-container">
            <div class="category-card">
              <div class="content-wrapper">
                <img src="assets/category/c_cat.png" alt="Cat Category">
                <h3 class="card-title">
                  Cat
                </h3>
              </div>
            </div>

            <div class="category-card">
              <div class="content-wrapper">
                <img src="assets/category/c_dog.jpg" alt="Dog Category">
                <h3 class="card-title">
                  Dog
                </h3>
              </div>
            </div>

            <div class="category-card">
              <div class="content-wrapper">
                <img src="assets/category/c_rabbit.jpg" alt="Rabbit Category">
                <h3 class="card-title">
                  Rabbit
                </h3>
              </div>
            </div>
          </div>

          <button class="nav-arrow right-arrow" aria-label="Next categories">
            <i class="bi bi-chevron-right"></i>
          </button>
        </div>
      </div>
    </section>

    <section class="empat section-product" id="shop" aria-label="product">
      <div class="container">
        <h2 class="section-title text-center  fw-bold" >
          Katalog Product
        </h2>
        <!-- Search Form -->
        <form method="GET" class="mb-4 d-flex justify-content-center">
          <input type="text" name="search" class="form-control w-50 me-2" placeholder="Cari produk..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
          <button type="submit" class="btn btn-primary">Cari</button>
        </form>
        <?php
        // Pagination & Search Logic
        $limit = 8;
        $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
        $offset = ($page - 1) * $limit;
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $where = "WHERE is_archived=0";
        if ($search !== '') {
          $search_sql = mysqli_real_escape_string($conn, $search);
          $where .= " AND (name LIKE '%$search_sql%' OR description LIKE '%$search_sql%')";
        }
        // Pastikan tabel products ada agar tidak fatal error
        $products_missing = false;
        $result = null;
        $total_pages = 0;
        $tableCheck = @$conn->query("SHOW TABLES LIKE 'products'");
        if ($tableCheck && $tableCheck->num_rows > 0) {
          // Hitung total produk
          $count_result = $conn->query("SELECT COUNT(*) as total FROM products $where");
          $total_products = $count_result->fetch_assoc()['total'] ?? 0;
          $total_pages = ($limit > 0) ? (int)ceil($total_products / $limit) : 0;
          // Query produk sesuai search & pagination
          $result = $conn->query("SELECT * FROM products $where ORDER BY product_id DESC LIMIT $limit OFFSET $offset");
        } else {
          $products_missing = true;
        }
        ?>
        <div class="row g-3">
        <?php
        if ($products_missing) {
          echo '<div class="col-12 text-center text-muted">Tabel produk belum tersedia. Silakan inisialisasi database.</div>';
        } else {
          if ($result->num_rows === 0) {
            echo '<div class="col-12 text-center text-muted">Produk tidak ditemukan.</div>';
          }
          while ($row = $result->fetch_assoc()) {
            $img = $row['image'] ? 'assets/product/' . htmlspecialchars($row['image']) : 'assets/product/default.jpg';
        ?>
          <div class="col-md-6 col-lg-3">
            <div class="product-card">
              <div class="card-banner img-holder" style="--width: 360; --height: 360;">
                <img src="<?php echo $img; ?>" width="360" height="360" loading="lazy"
                  alt="<?php echo htmlspecialchars($row['name']); ?>" class="img-cover default">
              </div>
              <div class="card-content">
                <h3 class="card-title">
                  <a href="#"><?php echo htmlspecialchars($row['name']); ?></a>
                </h3>
                <div class="price-cart">
                  <data class="price" value="<?php echo $row['price']; ?>">Rp <?php echo number_format($row['price'],0,',','.'); ?></data>
                  <?php if(isset($_SESSION['id'])): ?>
                  <div class="quantity-controls">
                    <button class="quantity-btn minus" data-product-id="<?php echo $row['product_id']; ?>">
                      <i class="bi bi-dash"></i>
                    </button>
                    <span class="quantity">0</span>
                    <button class="quantity-btn plus" data-product-id="<?php echo $row['product_id']; ?>">
                      <i class="bi bi-plus"></i>
                    </button>
                  </div>
                  <?php else: ?>
                  <button class="btn btn-login fw-bold rounded-pill px-3 py-1" onclick="showLoginAlert()">Login to Buy</button>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        <?php }
          }
        ?>
        </div>
        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <nav aria-label="Product pagination" class="mt-4">
          <ul class="pagination justify-content-center">
            <?php
            $query_params = $_GET;
            for ($i = 1; $i <= $total_pages; $i++):
              $query_params['page'] = $i;
              $query_str = http_build_query($query_params);
            ?>
              <li class="page-item<?php if ($i == $page) echo ' active'; ?>">
                <a class="page-link" href="?<?php echo $query_str; ?>"><?php echo $i; ?></a>
              </li>
            <?php endfor; ?>
          </ul>
        </nav>
        <?php endif; ?>
      </div>
    </section>
    <section class="lima section offer" id="services" aria-label="offer">
      <div class="container" >
          <h2 class="section-title text-center fw-bold mb-5">
            Our Services
          </h2>
          <div class="row g-4">
          <?php
          $services_missing = false;
          $servicesCheck = @$conn->query("SHOW TABLES LIKE 'services'");
          if ($servicesCheck && $servicesCheck->num_rows > 0) {
            $result = $conn->query("SELECT * FROM services ORDER BY service_id DESC");
            while ($row = $result->fetch_assoc()):
          ?>
            <div class="col-md-6 col-lg-4">
              <div class="service-card">
                <div class="service-img">
                  <img src="assets/services/<?php echo $row['image'] ? htmlspecialchars($row['image']) : 'default.jpg'; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="img-fluid">
                </div>
                <div class="service-content p-4">
                  <h3 class="service-title"><?php echo htmlspecialchars($row['name']); ?></h3>
                  <p class="service-desc"><?php echo htmlspecialchars($row['description']); ?></p>
                  <div class="service-price mb-3">Rp <?php echo number_format($row['price'],0,',','.'); ?></div>
                  <?php if(isset($_SESSION['id'])): ?>
                  <button class="btn-book w-100" data-bs-toggle="modal" data-bs-target="#bookingModal" data-service="<?php echo htmlspecialchars($row['name']); ?>">Book Now</button>
                  <?php else: ?>
                  <button class="btn-book w-100" onclick="showLoginAlert()">Login to Book</button>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endwhile; }
          else {
            echo '<div class="col-12 text-center text-muted">Tabel layanan belum tersedia. Silakan inisialisasi database.</div>';
          }
          ?>
          </div>
      </div>
      <!-- Modal Container -->
      <div id="modalContainer"></div>
    </section>
    <section class="enam">
      <div class="container">
          <h2 class="section-title text-center fw-bold">Customer Testimonial</h2>       
          <div class="testimonial-wrapper">
            <button class="nav-arrow left-arrow" aria-label="Previous testimonials">
              <i class="bi bi-chevron-left"></i>
            </button>
            
            <div class="testimonial-container">
              <div class="testimonial-card">
                <div class="content-wrapper">
                  <img src="assets/tetimoni/rina.png" alt="customer rina" class="fitur-cus">
                  <h3>Rina</h3>
                  <p>"Grooming di PawFriend cepat, bersih, dan stafnya ramah!"</p>
                </div>
              </div>

              <div class="testimonial-card">
                <div class="content-wrapper">
                  <img src="assets/tetimoni/andi.png" alt="customer andi" class="fitur-cus">
                  <h3>Andi</h3>
                  <p>"Perawatan di PawFriend bikin anabulku makin sehat dan bahagia!"</p>
                </div>
              </div>

              <div class="testimonial-card">
                <div class="content-wrapper">
                  <img src="assets/tetimoni/budi.png" alt="customer budi" class="fitur-cus">
                  <h3>Budi</h3>
                  <p>"PawFriend selalu jadi andalan untuk vaksin dan check-up anjingku."</p>
                </div>
              </div>

              <div class="testimonial-card">
                <div class="content-wrapper">
                  <img src="assets/tetimoni/andin.png" alt="customer andin" class="fitur-cus">
                  <h3>Andin</h3>
                  <p>"Pelayanan PetCare dari PawFriend bener-bener terbaik! Anjingku suka banget ke sana."</p>
                </div>
              </div>
            </div>

            <button class="nav-arrow right-arrow" aria-label="Next testimonials">
              <i class="bi bi-chevron-right"></i>
            </button>
          </div>
      </div>    
    </section>
    <section class="tujuh" id="faq">
      <div class="container">
        <h2 class="text-center">Frequently Asked Questions</h2>
        <div class="row justify-content-center ">
          <div class="col-lg-8">
            <div class="accordion" id="faqAccordion">
              <!-- FAQ Item 1 -->
              <div class="accordion-item bg-transparent border-light">
                <h2 class="accordion-header">
                  <button class="accordion-button question bg-transparent collapsed " type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                    Apa itu PawFriend?
                  </button>
                </h2>
                <div id="faq1" class="accordion-collapse collapse " data-bs-parent="#faqAccordion">
                  <div class="accordion-body answer">
                    Paw friend adalah platform yang menyediakan berbagai kebutuhan untuk hewan peliharaan, mulai dari produk (makanan, mainan, aksesoris) hingga layanan (grooming, konsultasi dokter hewan, penitipan, dll.)
                  </div>
                </div>
              </div>  
              
              <!-- FAQ Item 2 -->
              <div class="accordion-item bg-transparent border-light">
                <h2 class="accordion-header">
                  <button class="accordion-button question bg-transparent  collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                    Hewan apa saja yang didukung oleh layanan Pawfriend?
                  </button>
                </h2>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body answer">
                    Saat ini, Pawfriend melayani kebutuhan anjing, kucing, kelinci, dan beberapa hewan kecil lainnya. Kami terus menambah dukungan untuk hewan lain berdasarkan permintaan pengguna.
                  </div>
                </div>
              </div>
              
              <!-- FAQ Item 3 -->
              <div class="accordion-item bg-transparent border-light">
                <h2 class="accordion-header">
                  <button class="accordion-button question bg-transparent  collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                    Apakah Pawfriend hanya menjual produk?
                  </button>
                </h2>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body answer">
                    Tidak. Selain menjual produk, Pawfriend juga menyediakan berbagai layanan petcare
                  </div>
                </div>
              </div>
              
              <!-- FAQ Item 4 -->
              <div class="accordion-item bg-transparent border-light">
                <h2 class="accordion-header">
                  <button class="accordion-button question bg-transparent  collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                    Apakah dokter hewan di Pawfriend terpercaya?
                  </button>
                </h2>
                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body answer">
                    Ya, semua dokter hewan yang bekerja sama dengan Pawfriend telah memiliki sertifikasi resmi dan pengalaman dalam merawat berbagai jenis hewan peliharaan
                  </div>
                </div>
              </div>
              
            
            </div>
          </div>
        </div>
      </div>
    </section> 
    <section class="cta-section">
      
      <div class="container">
        <div class="row align-items-center justify-content-center text-center">
          <div class="col-md-4 mb-4 mb-md-0">
            <img src="assets/cta/kucing hitam.png" alt="kucing hitam" class="img-fluid">
          </div>
          <div class="col-md-4 mb-4 mb-md-0">
            <h3>Bulan Peduli Hewan!</h3>
            <p>Dapatkan <strong>starter kit gratis</strong> untuk setiap Layanan Grooming sepanjang bulan ini</p>
          </div>
          <div class="col-md-4">
            <div class="cta-button-container">
              <img src="assets/cta/kucing tangan2.png" alt="kucing tangan" class="paw-hand">
              <?php if(isset($_SESSION['id'])): ?>
                <button class="btn btn-adopt" data-bs-toggle="modal" data-bs-target="#bookingModal" data-service="Pet Spa & Grooming">Book Now</button>
              <?php else: ?>
                <button class="btn btn-adopt" onclick="showLoginAlert()">Book Now</button>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </section>
  
    <!-- Footer -->
    <footer>
      <div class="container">
        <div class="row g-4 justify-content-between ">
          <section class="col-md-4">
            <h3>About PawFriend</h3>
            <p>PawFriend adalah platform layanan petcare yang menyediakan perawatan terbaik untuk hewan peliharaan, mulai dari grooming hingga konsultasi kesehatan.</p>
          </section>
          <section class="col-md-4">
            <h3 id="contact">Contact Information</h3>
            <p><i class="bi bi-envelope me-2"></i> info@pawfriend.com</p>
            <p><i class="bi bi-telephone me-2"></i> +(62) 8123 4444 33</p>
            <p><i class="bi bi-geo-alt me-2"></i> Jl. Godean Km. 5, Ambarketawang, Gamping, Sleman</p>
          </section>
          <section class="col-md-2">
            <h3>Legal Pages</h3>
            <ul class="list-unstyled">
              <li><a href="#">Terms of use</a></li>
              <li><a href="#">Disclaimer</a></li>
              <li><a href="#">Privacy policy</a></li>
              <li><a href="#">Cookie policy</a></li>
            </ul>
          </section>
        </div>
      </div>
    </footer>
  
    
  </main>
  
  <!-- Back to Top Button -->
  <a href="#top" class="back-top-btn" aria-label="back to top" data-back-top-btn>
    <ion-icon name="chevron-up" aria-hidden="true"></ion-icon>
  </a>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script.js" defer></script>
  
  <script>
    function showLoginAlert() {
      alert('Please login first to add items to cart');
      window.location.href = 'login.php';
    }

    // Handle quantity buttons
    document.querySelectorAll('.quantity-btn').forEach(button => {
      button.addEventListener('click', function() {
        const productId = this.dataset.productId;
        const isPlus = this.classList.contains('plus');
        const quantitySpan = this.parentElement.querySelector('.quantity');
        let quantity = parseInt(quantitySpan.textContent);
        
        if (isPlus) {
          quantity++;
        } else if (quantity > 0) {
          quantity--;
        }
        
        quantitySpan.textContent = quantity;
        
        // Update cart via AJAX (selalu kirim, meski quantity 0 untuk hapus)
          updateCart(productId, quantity);
      });
    });

    // AJAX untuk update cart ke server
    function updateCart(productId, quantity) {
      fetch('update_cart.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `product_id=${productId}&quantity=${quantity}`
      })
      .then(response => response.json())
      .then(data => {
        // Debug: tampilkan response
        // alert(JSON.stringify(data));
        if (data.success) {
          // Update cart badge di header
          const cartBadge = document.querySelector('.cart-badge');
          if (cartBadge) {
            cartBadge.textContent = data.cart_count;
          }
        } else {
          alert('Gagal update cart: ' + (data.message || 'Unknown error'));
        }
      })
      .catch(error => {
        alert('Error AJAX: ' + error);
        console.error('Error:', error);
      });
    }
  </script>
</body>
</html>