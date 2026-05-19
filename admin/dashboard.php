<?php
// =====================================================
// NEW DAWN SPRINGS - ADMIN DASHBOARD
// =====================================================

session_start();
require_once '../includes/config.php';

// Check if admin is logged in
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Get statistics for dashboard
// Total products
$products_query = "SELECT COUNT(*) as total FROM products";
$products_result = mysqli_query($conn, $products_query);
$total_products = mysqli_fetch_assoc($products_result)['total'];

// Total orders
$orders_query = "SELECT COUNT(*) as total, SUM(total_amount) as revenue FROM orders";
$orders_result = mysqli_query($conn, $orders_query);
$orders_data = mysqli_fetch_assoc($orders_result);
$total_orders = $orders_data['total'];
$total_revenue = $orders_data['revenue'] ?? 0;

// Total users
$users_query = "SELECT COUNT(*) as total FROM users";
$users_result = mysqli_query($conn, $users_query);
$total_users = mysqli_fetch_assoc($users_result)['total'];

// Total impact funds generated (assuming 20% of revenue goes to impact)
$total_impact = $total_revenue * 0.20;

// Recent orders (last 5)
$recent_orders_query = "SELECT o.*, u.full_name FROM orders o 
                        LEFT JOIN users u ON o.user_id = u.user_id 
                        ORDER BY o.order_date DESC LIMIT 5";
$recent_orders = mysqli_query($conn, $recent_orders_query);

// Low stock products (less than 50 units)
$low_stock_query = "SELECT * FROM products WHERE stock_quantity < 50 ORDER BY stock_quantity ASC LIMIT 10";
$low_stock_products = mysqli_query($conn, $low_stock_query);
$low_stock_count = mysqli_num_rows($low_stock_products);

$page_title = 'Admin Dashboard';
require_once '../includes/admin-header.php';
?>

<!-- Dashboard Header -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
    <h1 class="h2">Dashboard</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="reports.php" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-download"></i> Export Report
            </a>
        </div>
        <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle">
            <i class="fas fa-calendar"></i> This Week
        </button>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-primary h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-white-50">Total Revenue</h6>
                        <h2 class="mb-0">K<?php echo number_format($total_revenue, 2); ?></h2>
                    </div>
                    <div class="display-4">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
                <small class="text-white-50">Lifetime sales</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-success h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-white-50">Total Orders</h6>
                        <h2 class="mb-0"><?php echo $total_orders; ?></h2>
                    </div>
                    <div class="display-4">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>
                <small class="text-white-50">Completed orders</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-info h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-white-50">Impact Funds</h6>
                        <h2 class="mb-0">K<?php echo number_format($total_impact, 2); ?></h2>
                    </div>
                    <div class="display-4">
                        <i class="fas fa-heart"></i>
                    </div>
                </div>
                <small class="text-white-50">Education + Medical</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-warning h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-white-50">Low Stock</h6>
                        <h2 class="mb-0"><?php echo $low_stock_count; ?></h2>
                    </div>
                    <div class="display-4">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
                <small class="text-white-50">Products below 50 units</small>
            </div>
        </div>
    </div>
</div>

<!-- Second Row Stats -->
<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-box"></i> Products Overview</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <h3><?php echo $total_products; ?></h3>
                        <p class="text-muted mb-0">Total Products</p>
                    </div>
                    <div class="col-6">
                        <h3><?php echo $total_users; ?></h3>
                        <p class="text-muted mb-0">Registered Users</p>
                    </div>
                </div>
                <hr>
                <div class="d-grid gap-2">
                    <a href="products/index.php" class="btn btn-outline-primary">
                        <i class="fas fa-plus-circle"></i> Manage Products
                    </a>
                    <a href="products/add.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add New Product
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-clock"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="orders/index.php" class="btn btn-outline-success">
                        <i class="fas fa-eye"></i> View All Orders
                    </a>
                    <a href="impact/index.php" class="btn btn-outline-info">
                        <i class="fas fa-chart-bar"></i> Impact Reports
                    </a>
                    <a href="users/index.php" class="btn btn-outline-secondary">
                        <i class="fas fa-users"></i> Manage Users
                    </a>
                    <a href="../index.php" class="btn btn-link" target="_blank">
                        <i class="fas fa-external-link-alt"></i> View Website
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders Table -->
<div class="card mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="fas fa-recent"></i> Recent Orders</h5>
    </div>
    <div class="card-body">
        <?php if(mysqli_num_rows($recent_orders) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($order = mysqli_fetch_assoc($recent_orders)): ?>
                        <tr>
                            <td>#<?php echo $order['order_id']; ?></td>
                            <td><?php echo htmlspecialchars($order['full_name']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                            <td>K<?php echo number_format($order['total_amount'], 2); ?></td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $order['status'] == 'completed' ? 'success' : 
                                        ($order['status'] == 'pending' ? 'warning' : 'secondary'); 
                                ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="orders/view.php?id=<?php echo $order['order_id']; ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted text-center">No orders yet.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Low Stock Alert -->
<?php if($low_stock_count > 0): ?>
<div class="card border-warning">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Low Stock Alert</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Capacity</th>
                        <th>Current Stock</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($product = mysqli_fetch_assoc($low_stock_products)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($product['product_name']); ?></td>
                        <td><?php echo $product['capacity']; ?></td>
                        <td>
                            <span class="badge bg-danger"><?php echo $product['stock_quantity']; ?> units</span>
                        </td>
                        <td>
                            <a href="products/edit.php?id=<?php echo $product['product_id']; ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Restock
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once '../includes/admin-footer.php'; ?>