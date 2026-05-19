<?php
// =====================================================
// NEW DAWN SPRINGS - HEADER
// Includes navbar, logo, and site-wide styling
// =====================================================

// Start output buffering to prevent header issues
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Get current page for active menu highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' . SITE_NAME : SITE_NAME; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
    
    <!-- Custom CSS -->
    <link href="<?php echo SITE_URL; ?>/assets/css/custom.css" rel="stylesheet">
    
    <!-- Simplified Favicon – works on all pages (place favicon.ico in project root) -->
    <link rel="icon" type="image/x-icon" href="/new-dawn-springs/favicon.ico">
    
    <style>
        /* Quick inline styles - will be moved to custom.css later */
        .navbar-brand img {
            height: 50px;
            transition: transform 0.3s;
        }
        .navbar-brand img:hover {
            transform: scale(1.05);
        }
        .nav-link.active {
            font-weight: bold;
            color: #2C5F8A !important;
            border-bottom: 2px solid #2C5F8A;
        }
        .cart-badge {
            background-color: #E76F51;
            color: white;
            border-radius: 50%;
            padding: 2px 8px;
            font-size: 12px;
            margin-left: 5px;
        }
        .impact-tag {
            font-size: 12px;
            background-color: #f8f9fa;
            padding: 2px 8px;
            border-radius: 20px;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm sticky-top">
        <div class="container">
            <!-- Logo and Brand -->
            <a class="navbar-brand" href="<?php echo SITE_URL; ?>/index.php">
                <img src="<?php echo SITE_URL; ?>/assets/images/logo/logo.png" alt="New Dawn Springs" class="d-inline-block align-text-top" style="height: 60px;">
                <span class="fw-bold text-dark ms-2">New Dawn Springs</span>
            </a>
            
            <!-- Mobile Toggle Button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Navigation Links -->
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'index.php' || $current_page == 'home.php') ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/index.php">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'products.php' || $current_page == 'product-detail.php') ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/pages/products.php">
                            <i class="fas fa-tint"></i> Our Waters
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'impact.php') ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/pages/impact.php">
                            <i class="fas fa-heart"></i> Our Impact
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/pages/about.php">
                            <i class="fas fa-leaf"></i> Mission
                        </a>
                    </li>
                    
                    <!-- Cart Icon (visible to everyone) -->
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="<?php echo SITE_URL; ?>/cart/cart.php">
                            <i class="fas fa-shopping-cart"></i> Cart
                            <?php
                            // Show cart count if items exist in session
                            if(isset($_SESSION['cart_count']) && $_SESSION['cart_count'] > 0) {
                                echo '<span class="cart-badge">' . $_SESSION['cart_count'] . '</span>';
                            }
                            ?>
                        </a>
                    </li>
                    
                    <!-- User Menu (changes based on login status) -->
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <!-- Logged In User -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/user/profile.php">
                                    <i class="fas fa-id-card"></i> My Profile
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/user/order-history.php">
                                    <i class="fas fa-history"></i> Order History
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="<?php echo SITE_URL; ?>/user/logout.php">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <!-- Guest User -->
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($current_page == 'login.php') ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/user/login.php">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-primary text-white px-3 ms-2 <?php echo ($current_page == 'register.php') ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/user/register.php" style="background-color: #2C5F8A; border-radius: 25px;">
                                <i class="fas fa-user-plus"></i> Join Us
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Impact Banner (small reminder on every page) -->
    <div class="impact-banner bg-dark text-white text-center py-2" style="background: linear-gradient(90deg, #2C5F8A, #E76F51);">
        <small>
            <i class="fas fa-seedling"></i> Every bottle supports Education & Medical Care in Goroka 
            <i class="fas fa-heart text-danger"></i>
        </small>
    </div>
    
    <!-- Main Content Container -->
    <main class="container my-4">
        <!-- Review success/error messages -->
        <?php if(isset($_SESSION['review_success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> <?php echo $_SESSION['review_success']; unset($_SESSION['review_success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if(isset($_SESSION['review_errors'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php foreach($_SESSION['review_errors'] as $error): ?>
                    <div><i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?></div>
                <?php endforeach; unset($_SESSION['review_errors']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>