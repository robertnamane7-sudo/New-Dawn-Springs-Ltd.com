<?php
// =====================================================
// NEW DAWN SPRINGS - UPDATE CART QUANTITY
// =====================================================

session_start();
require_once '../includes/config.php';

$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;

if ($product_id > 0 && isset($_SESSION['cart'][$product_id])) {
    
    // Check stock availability
    $sql = "SELECT stock_quantity FROM products WHERE product_id = '$product_id'";
    $result = mysqli_query($conn, $sql);
    $product = mysqli_fetch_assoc($result);
    
    if ($quantity > $product['stock_quantity']) {
        $quantity = $product['stock_quantity'];
    }
    
    if ($quantity > 0) {
        $_SESSION['cart'][$product_id]['quantity'] = $quantity;
    } else {
        unset($_SESSION['cart'][$product_id]);
    }
    
    // Update cart count
    $_SESSION['cart_count'] = array_sum(array_column($_SESSION['cart'], 'quantity'));
    
    echo "success";
} else {
    echo "error";
}
?>