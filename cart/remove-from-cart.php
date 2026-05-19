<?php
// =====================================================
// NEW DAWN SPRINGS - REMOVE FROM CART
// =====================================================

session_start();

$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;

if ($product_id > 0 && isset($_SESSION['cart'][$product_id])) {
    unset($_SESSION['cart'][$product_id]);
    
    // Update cart count
    $_SESSION['cart_count'] = array_sum(array_column($_SESSION['cart'], 'quantity'));
    
    echo "success";
} else {
    echo "error";
}
?>