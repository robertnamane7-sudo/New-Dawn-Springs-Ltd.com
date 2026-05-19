<?php
require_once '../includes/config.php';
require_once '../includes/admin_auth.php';
requireAdmin();

$stmt = $pdo->query("SELECT r.*, u.full_name, p.product_name FROM reviews r JOIN users u ON r.user_id = u.user_id JOIN products p ON r.product_id = p.product_id ORDER BY r.date_posted DESC");
$reviews = $stmt->fetchAll();
?>
<!DOCTYPE html>... (similar structure)
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 p-0 sidebar"><?php include 'sidebar.php'; ?></div>
        <div class="col-md-10 p-4">
            <h2>Customer Reviews</h2>
            <table class="table table-bordered">
                <thead><tr><th>Product</th><th>Customer</th><th>Rating</th><th>Review</th><th>Date</th><th>Action</th></tr></thead>
                <tbody>
                <?php foreach($reviews as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['product_name']) ?></td>
                    <td><?= htmlspecialchars($r['full_name']) ?></td>
                    <td><?= str_repeat('★', $r['rating']) . str_repeat('☆', 5-$r['rating']) ?></td>
                    <td><?= htmlspecialchars($r['comment']) ?></td>
                    <td><?= date('d M Y', strtotime($r['date_posted'])) ?></td>
                    <td><a href="delete_review.php?id=<?= $r['review_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this review?')">Delete</a></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>