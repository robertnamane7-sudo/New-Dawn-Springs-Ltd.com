<?php
// =====================================================
// NEW DAWN SPRINGS - CHECKOUT PAGE
// =====================================================

$page_title = 'Checkout';
require_once '../includes/config.php';

// Redirect if not logged in
if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = 'cart/checkout.php';
    header("Location: ../user/login.php");
    exit();
}

// Redirect if cart is empty
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

$cart_items = $_SESSION['cart'];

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

require_once '../includes/header.php';
?>

<div class="row">
    <div class="col-12">
        <h1 class="display-5 fw-bold mb-4">
            <i class="fas fa-credit-card"></i> Checkout
        </h1>
    </div>
</div>

<div class="row">
    <!-- Order Summary -->
    <div class="col-lg-7 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Order Summary</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): ?>
                            <tr>
                                <td><?php echo $item['name']; ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td>K<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="fw-bold">
                                <td colspan="2">Total:</td>
                                <td>K<?php echo number_format($subtotal, 2); ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <div class="alert alert-success mt-3">
                    <i class="fas fa-heart text-danger"></i>
                    <strong>Your Impact from this Order:</strong><br>
                    🌱 Education Fund: K<?php echo number_format($total_impact_education, 2); ?><br>
                    🏥 Medical Support: K<?php echo number_format($total_impact_medical, 2); ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Payment Simulation -->
    <div class="col-lg-5 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-sim-card"></i> Payment Simulation</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    This is a simulated payment gateway. No real money will be charged.
                </div>
                
                <form action="../payments/process-payment.php" method="POST" id="checkoutForm">
                    <div class="mb-3">
                        <label class="form-label">Cardholder Name</label>
                        <input type="text" class="form-control" name="card_name" value="<?php echo $_SESSION['user_name']; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Card Number</label>
                        <input type="text" class="form-control" name="card_number" placeholder="4242 4242 4242 4242" value="4242424242424242" required>
                        <small class="text-muted">Test card: 4242 4242 4242 4242</small>
                    </div>
                    
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Expiry Date</label>
                            <input type="text" class="form-control" name="expiry" placeholder="MM/YY" value="12/26" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">CVV</label>
                            <input type="text" class="form-control" name="cvv" placeholder="123" value="123" required>
                        </div>
                    </div>
                    
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                        <label class="form-check-label" for="agreeTerms">
                            I agree that this purchase supports Education and Medical initiatives in Goroka District.
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="fas fa-check-circle"></i> Complete Order (K<?php echo number_format($subtotal, 2); ?>)
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#checkoutForm').on('submit', function(e) {
        if (!$('#agreeTerms').is(':checked')) {
            alert('Please agree to the terms to complete your purchase.');
            e.preventDefault();
            return false;
        }
        return true;
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>