<?php
// =====================================================
// NEW DAWN SPRINGS - PROCESS PAYMENT
// Saves order to database, updates stock, creates impact records
// =====================================================

session_start();
require_once '../includes/config.php';

// Redirect if not logged in
if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = 'cart/checkout.php';
    header("Location: ../user/login.php");
    exit();
}

// Redirect if cart is empty
if (empty($_SESSION['cart'])) {
    header("Location: ../cart/cart.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$cart_items = $_SESSION['cart'];

// Calculate totals
$subtotal = 0;
$total_impact_education = 0;
$total_impact_medical = 0;
$items_data = [];

foreach ($cart_items as $item) {
    $item_total = $item['price'] * $item['quantity'];
    $subtotal += $item_total;
    
    $impact_total = $item['impact_amount'] * $item['quantity'];
    
    if ($item['impact_category'] == 'Education') {
        $total_impact_education += $impact_total;
    } elseif ($item['impact_category'] == 'Medical') {
        $total_impact_medical += $impact_total;
    } else {
        // Split Both funds equally
        $total_impact_education += $impact_total / 2;
        $total_impact_medical += $impact_total / 2;
    }
    
    $items_data[] = [
        'product_id' => $item['product_id'],
        'quantity' => $item['quantity'],
        'price' => $item['price'],
        'subtotal' => $item_total,
        'impact_amount' => $item['impact_amount'],
        'impact_category' => $item['impact_category']
    ];
}

// Start transaction
mysqli_begin_transaction($conn);

try {
    
    // 1. Insert into purchases table
    $sql = "INSERT INTO purchases (user_id, total_amount, payment_status) 
            VALUES ('$user_id', '$subtotal', 'Completed')";
    
    if (!mysqli_query($conn, $sql)) {
        throw new Exception("Failed to create purchase: " . mysqli_error($conn));
    }
    
    $purchase_id = mysqli_insert_id($conn);
    
    // 2. Insert into purchase_items table
    foreach ($items_data as $item) {
        $product_id = $item['product_id'];
        $quantity = $item['quantity'];
        $subtotal_item = $item['subtotal'];
        
        $sql = "INSERT INTO purchase_items (purchase_id, product_id, quantity, subtotal) 
                VALUES ('$purchase_id', '$product_id', '$quantity', '$subtotal_item')";
        
        if (!mysqli_query($conn, $sql)) {
            throw new Exception("Failed to add purchase item: " . mysqli_error($conn));
        }
        
        // 3. Update product stock
        $sql = "UPDATE products 
                SET stock_quantity = stock_quantity - '$quantity' 
                WHERE product_id = '$product_id' AND stock_quantity >= '$quantity'";
        
        if (!mysqli_query($conn, $sql) || mysqli_affected_rows($conn) == 0) {
            throw new Exception("Insufficient stock for product ID: $product_id");
        }
    }
    
    // 4. Insert into impact_records
    // Education Fund contributions
    if ($total_impact_education > 0) {
        $sql = "INSERT INTO impact_records (purchase_id, user_id, amount, fund_type) 
                VALUES ('$purchase_id', '$user_id', '$total_impact_education', 'Education')";
        if (!mysqli_query($conn, $sql)) {
            throw new Exception("Failed to record Education impact: " . mysqli_error($conn));
        }
    }
    
    // Medical Fund contributions
    if ($total_impact_medical > 0) {
        $sql = "INSERT INTO impact_records (purchase_id, user_id, amount, fund_type) 
                VALUES ('$purchase_id', '$user_id', '$total_impact_medical', 'Medical')";
        if (!mysqli_query($conn, $sql)) {
            throw new Exception("Failed to record Medical impact: " . mysqli_error($conn));
        }
    }
    
    // Commit transaction
    mysqli_commit($conn);
    
    // Store order details in session for confirmation page
    $_SESSION['last_order'] = [
        'purchase_id' => $purchase_id,
        'total' => $subtotal,
        'impact_education' => $total_impact_education,
        'impact_medical' => $total_impact_medical,
        'items' => $cart_items
    ];
    
    // Clear the cart
    unset($_SESSION['cart']);
    $_SESSION['cart_count'] = 0;
    
    // Redirect to confirmation page
    header("Location: confirmation.php");
    exit();
    
} catch (Exception $e) {
    // Rollback transaction on error
    mysqli_rollback($conn);
    
    $_SESSION['payment_error'] = $e->getMessage();
    header("Location: ../cart/checkout.php?error=1");
    exit();
}
?>