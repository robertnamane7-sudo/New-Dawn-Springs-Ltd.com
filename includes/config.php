<?php
// =====================================================
// NEW DAWN SPRINGS - DATABASE CONFIGURATION
// =====================================================

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Default XAMPP has no password
define('DB_NAME', 'new_dawn_springs');

// Site configuration
define('SITE_NAME', 'New Dawn Springs');
define('SITE_URL', 'http://localhost/new-dawn-springs');
define('CURRENCY', 'K');
define('ADMIN_EMAIL', 'admin@newdawnsprings.com');

// Create database connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to UTF-8
mysqli_set_charset($conn, "utf8mb4");

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// ===== FUNCTION DEFINITIONS (wrapped to prevent duplication with functions.php) =====

// Helper function to check if user is logged in
if (!function_exists('isLoggedIn')) {
    function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
}

// Helper function to redirect
if (!function_exists('redirect')) {
    function redirect($url) {
        header("Location: " . SITE_URL . "/" . $url);
        exit();
    }
}

// Helper function to display success/error messages
if (!function_exists('showMessage')) {
    function showMessage($message, $type = 'success') {
        $class = ($type == 'success') ? 'alert-success' : 'alert-danger';
        return "<div class='alert $class alert-dismissible fade show' role='alert'>
                    $message
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
    }
}

// NOTE: sanitize() function is NOT defined here - it lives ONLY in functions.php
?>