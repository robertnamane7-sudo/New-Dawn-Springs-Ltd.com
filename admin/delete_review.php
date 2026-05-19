<?php
require_once '../includes/config.php';
require_once '../includes/admin_auth.php';
requireAdmin();

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("DELETE FROM reviews WHERE review_id = ?");
$stmt->execute([$id]);
header("Location: reviews.php?deleted=1");
exit();
?>