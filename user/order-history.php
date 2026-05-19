<?php
// =====================================================
// NEW DAWN SPRINGS - ORDER HISTORY
// =====================================================

$page_title = 'Order History';
require_once '../includes/config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Get all orders with impact totals
$sql = "SELECT p.*, 
            COALESCE((SELECT SUM(amount) FROM impact_records WHERE purchase_id = p.purchase_id AND fund_type = 'Education'), 0) as education_impact,
            COALESCE((SELECT SUM(amount) FROM impact_records WHERE purchase_id = p.purchase_id AND fund_type = 'Medical'), 0) as medical_impact
        FROM purchases p 
        WHERE p.user_id = '$user_id' 
        ORDER BY p.purchase_date DESC";
$result = mysqli_query($conn, $sql);

require_once '../includes/header.php';
?>

<div class="row">
    <div class="col-12">
        <h1 class="display-5 fw-bold mb-4">
            <i class="fas fa-history"></i> My Order History
        </h1>
    </div>
</div>

<?php if (mysqli_num_rows($result) > 0): ?>
    <div class="row">
        <div class="col-12">
            <?php while ($order = mysqli_fetch_assoc($result)): ?>
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <strong>Order #<?php echo $order['purchase_id']; ?></strong>
                            </div>
                            <div class="col-md-4">
                                <i class="fas fa-calendar"></i> <?php echo date('F d, Y', strtotime($order['purchase_date'])); ?>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <span class="badge bg-success"><?php echo $order['payment_status']; ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Order Items</h6>
                                <?php
                                $items_sql = "SELECT pi.*, p.product_name 
                                             FROM purchase_items pi 
                                             JOIN products p ON pi.product_id = p.product_id 
                                             WHERE pi.purchase_id = " . $order['purchase_id'];
                                $items_result = mysqli_query($conn, $items_sql);
                                ?>
                                <ul class="list-unstyled">
                                    <?php while ($item = mysqli_fetch_assoc($items_result)): ?>
                                        <li><?php echo $item['quantity']; ?>x <?php echo $item['product_name']; ?> - K<?php echo number_format($item['subtotal'], 2); ?></li>
                                    <?php endwhile; ?>
                                </ul>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <h5>Total: K<?php echo number_format($order['total_amount'], 2); ?></h5>
                                <div class="mt-2">
                                    <small class="text-success">🌱 Education: K<?php echo number_format($order['education_impact'], 2); ?></small><br>
                                    <small class="text-danger">🏥 Medical: K<?php echo number_format($order['medical_impact'], 2); ?></small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
<?php else: ?>
    <div class="row">
        <div class="col-12 text-center py-5">
            <i class="fas fa-shopping-bag fa-5x text-muted mb-4"></i>
            <h3>No Orders Yet</h3>
            <p class="text-muted">You haven't placed any orders yet.</p>
            <a href="<?php echo SITE_URL; ?>/pages/products.php" class="btn btn-primary btn-lg mt-3">
                <i class="fas fa-shopping-cart"></i> Start Shopping
            </a>
        </div>
    </div>
<?php endif; ?>

<div class="row mt-3">
    <div class="col-12">
        <a href="profile.php" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Profile
        </a>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>