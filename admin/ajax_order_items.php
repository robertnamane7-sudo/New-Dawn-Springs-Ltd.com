<?php
require_once '../includes/config.php';
require_once '../includes/admin_auth.php';
requireAdmin();

$order_id = (int)$_GET['order_id'];
$stmt = $pdo->prepare("SELECT pi.*, p.product_name FROM purchase_items pi JOIN products p ON pi.product_id = p.product_id WHERE pi.purchase_id = ?");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll();
echo '<ul class="list-group">';
foreach ($items as $item) {
    echo '<li class="list-group-item">' . htmlspecialchars($item['product_name']) . ' x ' . $item['quantity'] . ' = K' . number_format($item['subtotal'], 2) . '</li>';
}
echo '</ul>';
?>