<?php
// =====================================================
// NEW DAWN SPRINGS - API: GET SINGLE PRODUCT
// Parameters: id (required)
// Returns: product details including image, price, impact info
// =====================================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../includes/config.php';

$response = [
    'success' => false,
    'data' => null,
    'message' => ''
];

// Check if product ID is provided
if(!isset($_GET['id']) || empty($_GET['id'])) {
    $response['message'] = 'Product ID is required';
    echo json_encode($response);
    exit();
}

$product_id = intval($_GET['id']);

// Fetch product from database
$query = "SELECT * FROM products WHERE product_id = $product_id";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 0) {
    $response['message'] = 'Product not found';
    echo json_encode($response);
    exit();
}

$product = mysqli_fetch_assoc($result);

// Format impact badge info
$impact_badge = '';
$impact_icon = '';
$impact_desc = '';

if($product['impact_category'] == 'Education') {
    $impact_badge = 'bg-success';
    $impact_icon = '🌱';
    $impact_desc = 'Supports education in Goroka District';
} elseif($product['impact_category'] == 'Medical') {
    $impact_badge = 'bg-danger';
    $impact_icon = '🏥';
    $impact_desc = 'Supports maternal healthcare';
} else {
    $impact_badge = 'bg-primary';
    $impact_icon = '🌱🏥';
    $impact_desc = 'Supports both Education & Medical care';
}

// Construct image path
$image_name = strtolower(str_replace('ml', 'ml', $product['capacity']));
$image_path = "../assets/images/products/{$image_name}.jpg";
$fallback_path = "../assets/images/products/placeholder.jpg";

$response['success'] = true;
$response['data'] = [
    'product_id' => $product['product_id'],
    'product_name' => $product['product_name'],
    'description' => $product['description'],
    'capacity' => $product['capacity'],
    'price' => floatval($product['price']),
    'stock_quantity' => intval($product['stock_quantity']),
    'impact_category' => $product['impact_category'],
    'impact_amount' => floatval($product['impact_amount']),
    'impact_badge' => $impact_badge,
    'impact_icon' => $impact_icon,
    'impact_description' => $impact_desc,
    'image_url' => file_exists($image_path) ? $image_path : $fallback_path,
    'in_stock' => $product['stock_quantity'] > 0
];

echo json_encode($response);
?>