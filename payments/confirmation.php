<?php
// =====================================================
// NEW DAWN SPRINGS - ORDER CONFIRMATION
// =====================================================

$page_title = 'Order Confirmation';
require_once '../includes/config.php';

// Redirect if no recent order
if (!isset($_SESSION['last_order'])) {
    header("Location: ../index.php");
    exit();
}

$order = $_SESSION['last_order'];
$purchase_id = $order['purchase_id'];
$total = $order['total'];
$impact_education = $order['impact_education'];
$impact_medical = $order['impact_medical'];
$items = $order['items'];

require_once '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        
        <!-- Success Card -->
        <div class="card shadow-lg border-0 text-center">
            <div class="card-body p-5">
                <div class="mb-4">
                    <i class="fas fa-check-circle fa-5x text-success"></i>
                </div>
                <h1 class="display-5 fw-bold text-success">Thank You!</h1>
                <p class="lead">Your order has been placed successfully.</p>
                <p class="text-muted">Order #: <strong><?php echo $purchase_id; ?></strong></p>
            </div>
        </div>
        
        <!-- Order Details -->
        <div class="card shadow-sm mt-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-receipt"></i> Order Summary</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?php echo $item['name']; ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td>K<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="fw-bold">
                                <td colspan="2">Total Paid:</td>
                                <td>K<?php echo number_format($total, 2); ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Impact Summary -->
        <div class="card shadow-sm mt-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-heart"></i> Your Impact</h5>
            </div>
            <div class="card-body text-center">
                <div class="row">
                    <div class="col-6">
                        <div class="display-4 text-success">🌱</div>
                        <h4>Education Fund</h4>
                        <h3 class="text-success">K<?php echo number_format($impact_education, 2); ?></h3>
                        <p class="text-muted">Helping children stay in school</p>
                    </div>
                    <div class="col-6">
                        <div class="display-4 text-danger">🏥</div>
                        <h4>Medical Support</h4>
                        <h3 class="text-danger">K<?php echo number_format($impact_medical, 2); ?></h3>
                        <p class="text-muted">Supporting mothers' healthcare</p>
                    </div>
                </div>
                <hr>
                <p class="mb-0">
                    <i class="fas fa-seedling"></i>
                    Thank you for making a difference in Goroka District!
                </p>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="row mt-4">
            <div class="col-6">
                <a href="<?php echo SITE_URL; ?>/pages/products.php" class="btn btn-outline-primary w-100">
                    <i class="fas fa-shopping-bag"></i> Continue Shopping
                </a>
            </div>
            <div class="col-6">
                <a href="<?php echo SITE_URL; ?>/user/profile.php" class="btn btn-primary w-100">
                    <i class="fas fa-user"></i> View My Profile
                </a>
            </div>
        </div>
        
    </div>
</div>

<?php
// Clear the order session after displaying
unset($_SESSION['last_order']);
require_once '../includes/footer.php';
?>