<?php
require_once '../includes/config.php';
require_once '../includes/admin_auth.php';
requireAdmin();

$stmt = $pdo->query("SELECT p.*, u.full_name, u.email FROM purchases p JOIN users u ON p.user_id = u.user_id ORDER BY p.purchase_date DESC");
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Orders - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>/* same as dashboard */</style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 p-0 sidebar"><?php include 'sidebar.php'; ?></div>
        <div class="col-md-10 p-4">
            <h2>Orders</h2>
            <div class="card shadow-sm">
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr><th>Order ID</th><th>Customer</th><th>Email</th><th>Date</th><th>Total</th><th>Status</th><th>Items</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($orders as $order): ?>
                            <tr>
                                <td>#<?= $order['purchase_id'] ?></td>
                                <td><?= htmlspecialchars($order['full_name']) ?></td>
                                <td><?= htmlspecialchars($order['email']) ?></td>
                                <td><?= date('d M Y, h:i a', strtotime($order['purchase_date'])) ?></td>
                                <td>K<?= number_format($order['total_amount'], 2) ?></td>
                                <td><span class="badge bg-<?= $order['payment_status'] == 'Completed' ? 'success' : 'warning' ?>"><?= $order['payment_status'] ?></span></td>
                                <td><button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#orderItemsModal" data-order-id="<?= $order['purchase_id'] ?>">View Items</button></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for order items -->
<div class="modal fade" id="orderItemsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5>Order Items</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body" id="orderItemsContent">Loading...</div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $('#orderItemsModal').on('show.bs.modal', function(e) {
        const orderId = $(e.relatedTarget).data('order-id');
        $.get('ajax_order_items.php?order_id=' + orderId, function(data) {
            $('#orderItemsContent').html(data);
        });
    });
</script>
</body>
</html>