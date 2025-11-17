<?php
include_once("config.php");
session_start();

// Redirect if not logged in
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// Get user data
$user_id = $_SESSION['id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle form submission for profile update
$update_success = false;
$update_error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_profile') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    
    // Validation
    if (empty($name)) {
        $update_error = "Name is required";
    } elseif (empty($phone)) {
        $update_error = "Phone number is required";
    } elseif (empty($address)) {
        $update_error = "Address is required";
    } else {
        // Update user profile
        $update_stmt = $conn->prepare("UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?");
        $update_stmt->bind_param("sssi", $name, $phone, $address, $user_id);
        
        if ($update_stmt->execute()) {
            $update_success = true;
            // Refresh user data
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            // Redirect to profile.php to exit edit mode and show success message
            header("Location: profile.php?updated=1");
            exit();
        } else {
            $update_error = "Failed to update profile";
        }
        $update_stmt->close();
    }
}

// Check if in edit mode
$edit_mode = isset($_GET['edit']) && $_GET['edit'] === 'true';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - PawFriend</title>
    <link rel="icon" type="image/png" href="assets/logoPawfriend.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="profile.css">
    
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

    <!-- index Content -->
    <index class="profile-page">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!-- Success/Error Messages -->
                    <?php if (isset($_GET['updated']) && $_GET['updated'] == 1): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle"></i> Profile updated successfully!
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($update_error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle"></i> <?php echo $update_error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (!$edit_mode): ?>
                    <!-- Profile View Mode -->
                    <div class="profile-card">
                        <div class="profile-header">
                            <div class="profile-avatar">
                                <i class="bi bi-person-circle"></i>
                            </div>
                            <h1 class="profile-name"><?php echo htmlspecialchars($user['name']); ?></h1>
                            <p class="profile-email"><?php echo htmlspecialchars($user['email']); ?></p>
                        </div>
                        
                        <div class="profile-details">
                            <div class="detail-item">
                                <div class="detail-label">Full Name:</div>
                                <div class="detail-value"><?php echo htmlspecialchars($user['name']); ?></div>
                            </div>
                            
                            <div class="detail-item">
                                <div class="detail-label">Email:</div>
                                <div class="detail-value"><?php echo htmlspecialchars($user['email']); ?></div>
                            </div>
                            
                            <div class="detail-item">
                                <div class="detail-label">Phone:</div>
                                <div class="detail-value"><?php echo htmlspecialchars($user['phone']); ?></div>
                            </div>
                            
                            <div class="detail-item">
                                <div class="detail-label">Address:</div>
                                <div class="detail-value"><?php echo nl2br(htmlspecialchars($user['address'])); ?></div>
                            </div>
                            
                            <div class="detail-item">
                                <div class="detail-label">Member Since:</div>
                                <div class="detail-value"><?php echo date('d F Y', strtotime($user['created_at'] ?? 'now')); ?></div>
                            </div>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="?edit=true" class="btn btn-edit">
                                <i class="bi bi-pencil"></i> Edit Profile
                            </a>
                            <div class=" btn-logout d-flex order-lg-3">
                            <a href="logout.php" class="btn btn-outline-danger">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                    <!-- Profile Edit Mode -->
                    <div class="profile-card">
                        <div class="profile-header">
                            <h2><i class="bi bi-person-gear"></i> Edit Profile</h2>
                            <p>Update your personal information</p>
                        </div>
                        
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="update_profile">
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="name" name="name" 
                                           value="<?php echo htmlspecialchars($user['name']); ?>" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" 
                                           value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                                    <small class="text-muted">Email cannot be changed</small>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" 
                                           value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="created_at" class="form-label">Registration Date</label>
                                    <input type="text" class="form-control" id="created_at" 
                                           value="<?php echo date('d F Y', strtotime($user['created_at'] ?? 'now')); ?>" readonly>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="address" class="form-label">Address</label>
                                <textarea class="form-control" id="address" name="address" rows="3" required><?php echo htmlspecialchars($user['address']); ?></textarea>
                            </div>

                            <div class="text-center d-flex justify-content-center gap-2">
                                <button type="submit" class="btn btn-edit">
                                    <i class="bi bi-check-lg"></i> Save Changes
                                </button>
                                <a href="profile.php" class="btn btn-cancel">
                                    <i class="bi bi-x-lg"></i> Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                    
                    <?php endif; ?>
                </div>

            </div>
        </div>
        
    </index>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
