<?php
require_once '../includes/config.php';
require_once '../includes/admin_auth.php';
requireAdmin();

$stmt = $pdo->query("SELECT user_id, full_name, email, contact, address, reg_date, role FROM users ORDER BY reg_date DESC");
$customers = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html><head><title>Customers</title>... (similar header)</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 p-0 sidebar"><?php include 'sidebar.php'; ?></div>
        <div class="col-md-10 p-4">
            <h2>Customers</h2>
            <table class="table table-striped">
                <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Contact</th><th>Joined</th><th>Role</th></tr></thead>
                <tbody>
                <?php foreach($customers as $c): ?>
                <tr><td><?= $c['user_id'] ?></td><td><?= htmlspecialchars($c['full_name']) ?></td><td><?= htmlspecialchars($c['email']) ?></td><td><?= htmlspecialchars($c['contact']) ?></td><td><?= date('d M Y', strtotime($c['reg_date'])) ?></td><td><?= $c['role'] ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>