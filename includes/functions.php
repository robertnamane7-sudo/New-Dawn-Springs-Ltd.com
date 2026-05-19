<?php
// =====================================================
// NEW DAWN SPRINGS - HELPER FUNCTIONS
// =====================================================

// ===== SANITIZATION =====
function sanitize($input) {
    global $conn;
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    if($conn) {
        $input = mysqli_real_escape_string($conn, $input);
    }
    return $input;
}

// ===== VALIDATION FUNCTIONS =====
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validatePhone($phone) {
    return preg_match('/^[0-9]{7,15}$/', $phone);
}

function validatePassword($password) {
    return strlen($password) >= 6;
}

// ===== USER FUNCTIONS =====
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

function getUserName($user_id) {
    global $conn;
    $query = "SELECT full_name FROM users WHERE user_id = $user_id";
    $result = mysqli_query($conn, $query);
    if($row = mysqli_fetch_assoc($result)) {
        return $row['full_name'];
    }
    return 'Guest';
}

// ===== PRODUCT FUNCTIONS =====
function getProductById($product_id) {
    global $conn;
    $query = "SELECT * FROM products WHERE product_id = $product_id";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

function getProductImage($capacity) {
    $image_name = strtolower(str_replace('ml', 'ml', $capacity));
    $image_path = "../assets/images/products/{$image_name}.jpg";
    if(file_exists($image_path)) {
        return $image_path;
    }
    return "../assets/images/products/placeholder.jpg";
}

function isInStock($product_id) {
    global $conn;
    $query = "SELECT stock_quantity FROM products WHERE product_id = $product_id";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['stock_quantity'] > 0;
}

// ===== CART FUNCTIONS =====
function getCartCount($user_id = null) {
    global $conn;
    if(!$user_id && isLoggedIn()) {
        $user_id = $_SESSION['user_id'];
    }
    
    if($user_id) {
        $query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = $user_id";
        $result = mysqli_query($conn, $query);
        $row = mysqli_fetch_assoc($result);
        return $row['total'] ?? 0;
    }
    return 0;
}

function getCartTotal($user_id = null) {
    global $conn;
    if(!$user_id && isLoggedIn()) {
        $user_id = $_SESSION['user_id'];
    }
    
    if($user_id) {
        $query = "SELECT SUM(c.quantity * p.price) as total 
                  FROM cart c 
                  JOIN products p ON c.product_id = p.product_id 
                  WHERE c.user_id = $user_id";
        $result = mysqli_query($conn, $query);
        $row = mysqli_fetch_assoc($result);
        return $row['total'] ?? 0;
    }
    return 0;
}

// ===== IMPACT FUNCTIONS =====
function getImpactBadge($category) {
    switch($category) {
        case 'Education':
            return ['class' => 'bg-success', 'icon' => '🌱', 'text' => 'Supports Education'];
        case 'Medical':
            return ['class' => 'bg-danger', 'icon' => '🏥', 'text' => 'Supports Medical Care'];
        default:
            return ['class' => 'bg-primary', 'icon' => '🌱🏥', 'text' => 'Supports Both'];
    }
}

function calculateImpact($price, $category) {
    // 20% of price goes to impact
    $impact_amount = $price * 0.20;
    
    if($category == 'Education') {
        return ['amount' => $impact_amount, 'type' => 'Education Fund'];
    } elseif($category == 'Medical') {
        return ['amount' => $impact_amount, 'type' => 'Medical Support'];
    } else {
        return ['amount' => $impact_amount, 'type' => 'Both Funds'];
    }
}

// ===== ORDER FUNCTIONS =====
function createOrder($user_id, $total_amount, $payment_method) {
    global $conn;
    $order_date = date('Y-m-d H:i:s');
    $status = 'pending';
    
    $query = "INSERT INTO orders (user_id, order_date, total_amount, status, payment_method) 
              VALUES ($user_id, '$order_date', $total_amount, '$status', '$payment_method')";
    
    if(mysqli_query($conn, $query)) {
        return mysqli_insert_id($conn);
    }
    return false;
}

function addOrderItem($order_id, $product_id, $quantity, $price) {
    global $conn;
    $query = "INSERT INTO order_items (order_id, product_id, quantity, price) 
              VALUES ($order_id, $product_id, $quantity, $price)";
    return mysqli_query($conn, $query);
}

// ===== REDIRECT FUNCTIONS =====
function redirect($url) {
    header("Location: $url");
    exit();
}

function redirectWithMessage($url, $message, $type = 'success') {
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
    redirect($url);
}

// ===== FLASH MESSAGES =====
function displayFlashMessage() {
    if(isset($_SESSION['flash_message'])) {
        $type = $_SESSION['flash_type'] ?? 'success';
        $message = $_SESSION['flash_message'];
        echo "<div class='alert alert-$type alert-dismissible fade show' role='alert'>
                $message
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
    }
}

// ===== DATE FORMATTING =====
function formatDate($date, $format = 'd M Y') {
    return date($format, strtotime($date));
}

function timeAgo($datetime) {
    $time = strtotime($datetime);
    $now = time();
    $diff = $now - $time;
    
    if($diff < 60) return $diff . ' seconds ago';
    if($diff < 3600) return floor($diff/60) . ' minutes ago';
    if($diff < 86400) return floor($diff/3600) . ' hours ago';
    if($diff < 604800) return floor($diff/86400) . ' days ago';
    return date('d M Y', $time);
}

// ===== PRICE FORMATTING =====
function formatPrice($price) {
    return 'K' . number_format($price, 2);
}

// ===== RATING FUNCTIONS =====
function getAverageRating($product_id) {
    global $conn;
    $query = "SELECT AVG(rating) as avg_rating FROM reviews WHERE product_id = $product_id AND status = 'approved'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return round($row['avg_rating'] ?? 0, 1);
}

function displayStars($rating) {
    $full = floor($rating);
    $half = ($rating - $full) >= 0.5;
    $empty = 5 - $full - ($half ? 1 : 0);
    
    $stars = '';
    for($i = 0; $i < $full; $i++) {
        $stars .= '<i class="fas fa-star text-warning"></i>';
    }
    if($half) {
        $stars .= '<i class="fas fa-star-half-alt text-warning"></i>';
    }
    for($i = 0; $i < $empty; $i++) {
        $stars .= '<i class="far fa-star text-warning"></i>';
    }
    return $stars;
}

// ===== SECURITY FUNCTIONS =====
function generateCSRFToken() {
    if(!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// ===== LOGGING =====
function logActivity($user_id, $action) {
    global $conn;
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $timestamp = date('Y-m-d H:i:s');
    $query = "INSERT INTO user_logs (user_id, action, ip_address, created_at) 
              VALUES ($user_id, '$action', '$ip', '$timestamp')";
    mysqli_query($conn, $query);
}
?>