<?php
// =====================================================
// NEW DAWN SPRINGS - SUBMIT REVIEW (FINAL)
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

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $user_id = $_SESSION['user_id'];
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
    $comment = trim($_POST['comment']);
    
    $errors = [];
    
    // Validation
    if ($rating < 1 || $rating > 5) {
        $errors[] = "Please select a rating (1-5 stars)";
    }
    
    if (empty($comment)) {
        $errors[] = "Please write a review comment";
    }
    
    if (strlen($comment) < 5) {
        $errors[] = "Review must be at least 5 characters";
    }
    
    // Check if user already reviewed this product
    $check_sql = "SELECT review_id FROM reviews WHERE user_id = '$user_id' AND product_id = '$product_id'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
        $errors[] = "You have already reviewed this product. You can edit your existing review.";
    }
    
    // If no errors, insert review
    if (empty($errors)) {
        $comment_escaped = mysqli_real_escape_string($conn, $comment);
        
        $sql = "INSERT INTO reviews (user_id, product_id, rating, comment) 
                VALUES ('$user_id', '$product_id', '$rating', '$comment_escaped')";
        
        if (mysqli_query($conn, $sql)) {
            // Success - redirect back to product page
            header("Location: ../pages/product-detail.php?id=$product_id&review=success");
            exit();
        } else {
            $error_msg = "Database error: " . mysqli_error($conn);
            header("Location: ../pages/product-detail.php?id=$product_id&error=" . urlencode($error_msg));
            exit();
        }
    } else {
        // Errors - redirect back with error message
        $error_string = implode("|", $errors);
        header("Location: ../pages/product-detail.php?id=$product_id&error=" . urlencode($error_string));
        exit();
    }
    
} else {
    // Not a POST request
    header("Location: ../pages/products.php");
    exit();
}

mysqli_close($conn);
?>