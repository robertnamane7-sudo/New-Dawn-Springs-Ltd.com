<?php
// =====================================================
// NEW DAWN SPRINGS - DELETE REVIEW (FINAL)
// =====================================================

session_start();

// Database connection
$conn = mysqli_connect('localhost', 'root', '', 'new_dawn_springs');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../user/login.php");
    exit();
}

$review_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product_id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;

if ($review_id <= 0) {
    header("Location: ../user/profile.php");
    exit();
}

// Fetch review to check ownership
$sql = "SELECT user_id FROM reviews WHERE review_id = '$review_id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    header("Location: ../user/profile.php");
    exit();
}

$review = mysqli_fetch_assoc($result);

// Check if user owns this review
if ($review['user_id'] != $_SESSION['user_id']) {
    header("Location: ../user/profile.php");
    exit();
}

// Delete the review
$delete_sql = "DELETE FROM reviews WHERE review_id = '$review_id'";
mysqli_query($conn, $delete_sql);

// Redirect back to product page or profile
if ($product_id > 0) {
    header("Location: ../pages/product-detail.php?id=$product_id&review=deleted");
} else {
    header("Location: ../user/profile.php");
}
exit();
?>