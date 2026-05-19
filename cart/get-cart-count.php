<?php
// =====================================================
// NEW DAWN SPRINGS - GET CART COUNT
// =====================================================

session_start();

if (isset($_SESSION['cart_count'])) {
    echo $_SESSION['cart_count'];
} else {
    echo "0";
}
?>