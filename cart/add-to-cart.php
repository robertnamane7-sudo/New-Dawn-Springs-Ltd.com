<?php
// =====================================================
// NEW DAWN SPRINGS - ADD TO CART (FINAL WORKING VERSION)
// =====================================================

session_start();

// Database connection
$conn = mysqli_connect('localhost', 'root', '', 'new_dawn_springs');

if (!$conn) {
    echo "db_error";
    exit();
}

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Get product ID and quantity from POST
$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

// Validate quantity
if ($quantity < 1) {
    $quantity = 1;
}

if ($product_id > 0) {
    
    // Check if product exists and has stock
    $sql = "SELECT product_id, product_name, price, impact_amount, impact_category, stock_quantity 
            FROM products 
            WHERE product_id = '$product_id'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);
        
        // Check stock availability
        $current_qty_in_cart = isset($_SESSION['cart'][$product_id]) ? $_SESSION['cart'][$product_id]['quantity'] : 0;
        $new_total_qty = $current_qty_in_cart + $quantity;
        
        if ($new_total_qty > $product['stock_quantity']) {
            echo "out_of_stock";
            exit();
        }
        
        // Add or update cart
        if (isset($_SESSION['cart'][$product_id])) {
            // Update existing item
            $_SESSION['cart'][$product_id]['quantity'] += $quantity;
        } else {
            // Add new item
            $_SESSION['cart'][$product_id] = [
                'product_id' => $product['product_id'],
                'name' => $product['product_name'],
                'price' => (float)$product['price'],
                'quantity' => $quantity,
                'impact_amount' => (float)$product['impact_amount'],
                'impact_category' => $product['impact_category']
            ];
        }
        
        // Recalculate total cart count
        $cart_count = 0;
        foreach ($_SESSION['cart'] as $item) {
            $cart_count += $item['quantity'];
        }
        $_SESSION['cart_count'] = $cart_count;
        
        echo "success";
        
    } else {
        echo "product_not_found";
    }
    
} else {
    echo "invalid_product";
}

mysqli_close($conn);
?>