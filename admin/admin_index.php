<?php
require_once '../includes/config.php';
require_once '../includes/admin_auth.php';
requireAdmin();

// Fetch dashboard statistics using PDO
// Total orders
$stmt = $pdo->query("SELECT COUNT(*) as total_orders FROM purchases");
$total_orders = $stmt->fetch()['total_orders'];

// Total customers (users with role 'user')
$stmt = $pdo->query("SELECT COUNT(*) as total_customers FROM users WHERE role = 'user'");
$total_customers = $stmt->fetch()['total_customers'];

// Total reviews
$stmt = $pdo->query("SELECT COUNT(*) as total_reviews FROM reviews");
$total_reviews = $stmt->fetch()['total_reviews'];

// Total sales revenue
$stmt = $pdo->query("SELECT SUM(total_amount) as total_sales FROM purchases WHERE payment_status = 'Completed'");
$total_sales = $stmt->fetch()['total_sales'] ?? 0;

// Sales data for the last 7 days (for chart)
$stmt = $pdo->query("
    SELECT DATE(purchase_date) as date, SUM(total_amount) as daily_sales 
    FROM purchases 
    WHERE purchase_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY DATE(purchase_date)
    ORDER BY date ASC
");
$sales_data = $stmt->fetchAll();
$chart_labels = [];
$chart_values = [];
foreach ($sales_data as $row) {
    $chart_labels[] = date('M j', strtotime($row['date']));
    $chart_values[] = (float)$row['daily_sales'];
}
// Ensure 7 days (fill missing with 0)
for ($i = 0; $i < 7; $i++) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $found = false;
    foreach ($sales_data as $row) {
        if ($row['date'] == $date) { $found = true; break; }
    }
    if (!$found) {
        array_unshift($chart_labels, date('M j', strtotime($date)));
        array_unshift($chart_values, 0);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - New Dawn Springs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .sidebar { background: #2C5F8A; min-height: 100vh; }
        .sidebar a { color: white; text-decoration: none; display: block; padding: 15px; transition: 0.3s; }
        .sidebar a:hover { background: #1e4463; }
        .sidebar .active { background: #1e4463; font-weight: bold; }
        .card-stats { border-radius: 12px; border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.08); transition: 0.2s; }
        .card-stats:hover { transform: translateY(-5px); }
        .stats-icon { font-size: 2rem; opacity: 0.5; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 p-0 sidebar">
            <div class="text-center py-4">
                <img src="../assets/images/logo/logo-white.png" alt="Logo" height="50">
                <h5 class="text-white mt-2">Admin Panel</h5>
            </div>
            <nav>
                <a href="index.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a>
                <a href="customers.php"><i class="fas fa-users"></i> Customers</a>
                <a href="reviews.php"><i class="fas fa-star"></i> Reviews</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </div>
        
        <!-- Main content -->
        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-chart-line"></i> Dashboard</h2>
                <div>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></div>
            </div>
            
            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card card-stats bg-white p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted">Total Sales</h6>
                                <h3 class="mb-0">K<?= number_format($total_sales, 2) ?></h3>
                            </div>
                            <div class="stats-icon text-success"><i class="fas fa-dollar-sign"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-stats bg-white p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted">Orders</h6>
                                <h3 class="mb-0"><?= $total_orders ?></h3>
                            </div>
                            <div class="stats-icon text-primary"><i class="fas fa-shopping-bag"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-stats bg-white p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted">Customers</h6>
                                <h3 class="mb-0"><?= $total_customers ?></h3>
                            </div>
                            <div class="stats-icon text-info"><i class="fas fa-users"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-stats bg-white p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted">Reviews</h6>
                                <h3 class="mb-0"><?= $total_reviews ?></h3>
                            </div>
                            <div class="stats-icon text-warning"><i class="fas fa-star"></i></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sales Chart -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5>Sales Trend (Last 7 Days)</h5>
                </div>
                <div class="card-body">
                    <canvas id="salesChart" height="100"></canvas>
                </div>
            </div>
            
            <!-- Recent Orders Table -->
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between">
                    <h5>Recent Orders</h5>
                    <a href="orders.php" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>Order ID</th><th>Customer</th><th>Total</th><th>Date</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $pdo->query("SELECT p.*, u.full_name FROM purchases p JOIN users u ON p.user_id = u.user_id ORDER BY p.purchase_date DESC LIMIT 5");
                            while($order = $stmt->fetch()):
                            ?>
                            <tr>
                                <td>#<?= $order['purchase_id'] ?></td>
                                <td><?= htmlspecialchars($order['full_name']) ?></td>
                                <td>K<?= number_format($order['total_amount'], 2) ?></td>
                                <td><?= date('d M Y', strtotime($order['purchase_date'])) ?></td>
                                <td><span class="badge bg-success"><?= $order['payment_status'] ?></span></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($chart_labels) ?>,
            datasets: [{
                label: 'Daily Sales (Kina)',
                data: <?= json_encode($chart_values) ?>,
                borderColor: '#2C5F8A',
                backgroundColor: 'rgba(44, 95, 138, 0.1)',
                fill: true,
                tension: 0.3
            }]
        },
        options: { responsive: true, maintainAspectRatio: true }
    });
</script>
</body>
</html>