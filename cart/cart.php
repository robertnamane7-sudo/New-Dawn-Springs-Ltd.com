<?php
// =====================================================
// NEW DAWN SPRINGS - SHOPPING CART
// =====================================================

session_start();

// Database connection
$conn = mysqli_connect('localhost', 'root', '', 'new_dawn_springs');

$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$cart_count = $_SESSION['cart_count'] ?? 0;

// Calculate totals
$subtotal = 0;
$total_impact_education = 0;
$total_impact_medical = 0;

foreach ($cart_items as $item) {
    $item_total = $item['price'] * $item['quantity'];
    $subtotal += $item_total;
    
    $impact_total = $item['impact_amount'] * $item['quantity'];
    
    if ($item['impact_category'] == 'Education') {
        $total_impact_education += $impact_total;
    } elseif ($item['impact_category'] == 'Medical') {
        $total_impact_medical += $impact_total;
    } else {
        $total_impact_education += $impact_total / 2;
        $total_impact_medical += $impact_total / 2;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - New Dawn Springs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%); }
        .navbar { background-color: white !important; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 15px 0; }
        .navbar-brand img { height: 60px; }
        .impact-banner { background: linear-gradient(90deg, #2C5F8A, #E76F51); color: white; text-align: center; padding: 8px; font-size: 14px; }
        .cart-card { border: none; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .btn-checkout { background-color: #2C5F8A; border: none; border-radius: 25px; padding: 12px; font-weight: 600; }
        .btn-checkout:hover { background-color: #1e4463; transform: translateY(-2px); }
        .quantity-input { width: 60px; text-align: center; }
        footer { background-color: #1a2b3c; color: white; margin-top: 60px; padding: 40px 0 20px; }
        footer a { color: rgba(255,255,255,0.7); text-decoration: none; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white">
    <div class="container">
        <a class="navbar-brand" href="../index.php"><img src="../assets/images/logo/logo.png" alt="New Dawn Springs"><span class="fw-bold text-dark ms-2">New Dawn Springs</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="../pages/products.php">Our Waters</a></li>
                <li class="nav-item"><a class="nav-link" href="../pages/impact.php">Our Impact</a></li>
                <li class="nav-item"><a class="nav-link" href="../pages/about.php">Mission</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="../user/profile.php"><i class="fas fa-user-circle"></i> <?php echo $_SESSION['user_name']; ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="../user/logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="../user/login.php">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="impact-banner"><i class="fas fa-seedling"></i> Every bottle supports Education & Medical Care in Goroka <i class="fas fa-heart text-danger"></i></div>

<div class="container my-4">
    <h1 class="display-5 fw-bold mb-4"><i class="fas fa-shopping-cart"></i> Shopping Cart</h1>
    
    <?php if (empty($cart_items)): ?>
        <div class="text-center py-5"><i class="fas fa-shopping-cart fa-5x text-muted mb-4"></i><h3>Your cart is empty</h3><a href="../pages/products.php" class="btn btn-primary mt-3">Continue Shopping</a></div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="cart-card card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light"><tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th></th></tr></thead>
                                <tbody>
                                    <?php foreach ($cart_items as $id => $item): ?>
                                    <tr id="cart-item-<?php echo $id; ?>">
                                        <td><strong><?php echo $item['name']; ?></strong><br><small class="text-muted"><?php echo ($item['impact_category'] == 'Education') ? '🌱 Education Fund' : (($item['impact_category'] == 'Medical') ? '🏥 Medical Support' : '🌱🏥 Both Funds'); ?></small></td>
                                        <td>K<?php echo number_format($item['price'], 2); ?></td>
                                        <td><input type="number" class="form-control quantity-input update-qty" data-id="<?php echo $id; ?>" value="<?php echo $item['quantity']; ?>" min="1" style="width: 70px;"></td>
                                        <td class="subtotal-<?php echo $id; ?>">K<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                        <td><button class="btn btn-sm btn-danger remove-item" data-id="<?php echo $id; ?>"><i class="fas fa-trash"></i></button></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="cart-card card">
                    <div class="card-body">
                        <h5>Order Summary</h5>
                        <div class="d-flex justify-content-between mb-2"><span>Subtotal:</span><strong>K<?php echo number_format($subtotal, 2); ?></strong></div>
                        <div class="d-flex justify-content-between mb-2"><span>Shipping:</span><span class="text-success">FREE</span></div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3"><span><strong>Total:</strong></span><strong class="text-primary fs-4">K<?php echo number_format($subtotal, 2); ?></strong></div>
                        <div class="alert alert-success"><i class="fas fa-heart text-danger"></i> <strong>Your Impact</strong><br>🌱 Education: K<?php echo number_format($total_impact_education, 2); ?><br>🏥 Medical: K<?php echo number_format($total_impact_medical, 2); ?></div>
                        <a href="checkout.php" class="btn btn-checkout btn-primary w-100">Proceed to Checkout</a>
                        <a href="../pages/products.php" class="btn btn-outline-secondary w-100 mt-2">Continue Shopping</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<footer>
    <div class="container"><div class="row"><div class="col-md-4 mb-4"><h5 class="text-white">New Dawn Springs</h5><p class="text-white-50">Pure spring water from the Goroka Highlands.</p></div><div class="col-md-3 mb-4"><h5 class="text-white">Quick Links</h5><ul class="list-unstyled"><li><a href="../index.php">Home</a></li><li><a href="../pages/products.php">Our Waters</a></li><li><a href="../pages/impact.php">Our Impact</a></li><li><a href="../pages/about.php">Our Mission</a></li></ul></div><div class="col-md-5 mb-4"><h5 class="text-white">Our Promise</h5><p class="text-white-50">"When parents have income and children stay in school, a new dawn truly begins."</p><p class="text-white-50">"No mother should die because she couldn't afford treatment."</p></div></div><hr><div class="text-center text-white-50"><small>&copy; 2025 New Dawn Springs. All rights reserved.</small></div></div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function() {
    $('.update-qty').change(function() {
        var id = $(this).data('id');
        var qty = $(this).val();
        $.ajax({ url: 'update-cart.php', type: 'POST', data: { product_id: id, quantity: qty }, success: function(response) { if(response == 'success') location.reload(); } });
    });
    $('.remove-item').click(function() {
        if(confirm('Remove item from cart?')) {
            var id = $(this).data('id');
            $.ajax({ url: 'remove-from-cart.php', type: 'POST', data: { product_id: id }, success: function(response) { if(response == 'success') location.reload(); } });
        }
    });
});
</script>
</body>
</html>