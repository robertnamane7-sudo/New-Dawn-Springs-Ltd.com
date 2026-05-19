<?php
// =====================================================
// NEW DAWN SPRINGS - API: GET ALL PRODUCTS
// Parameters (optional): category, sort, limit, page
// Returns: list of products with pagination
// =====================================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../includes/config.php';

// Get parameters
$category = isset($_GET['category']) ? sanitize($_GET['category']) : '';
$sort = isset($_GET['sort']) ? sanitize($_GET['sort']) : 'price_asc';
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 100;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Build base query
$sql = "SELECT * FROM products WHERE stock_quantity > 0";

// Apply category filter
if($category == 'education') {
    $sql .= " AND impact_category IN ('Education', 'Both')";
} elseif($category == 'medical') {
    $sql .= " AND impact_category IN ('Medical', 'Both')";
}

// Apply sorting
switch($sort) {
    case 'price_asc':
        $sql .= " ORDER BY price ASC";
        break;
    case 'price_desc':
        $sql .= " ORDER BY price DESC";
        break;
    case 'name_asc':
        $sql .= " ORDER BY product_name ASC";
        break;
    case 'name_desc':
        $sql .= " ORDER BY product_name DESC";
        break;
    case 'impact_high':
        $sql .= " ORDER BY impact_amount DESC";
        break;
    default:
        $sql .= " ORDER BY price ASC";
}

// Get total count before pagination
$count_sql = str_replace("SELECT *", "SELECT COUNT(*) as total", $sql);
$count_result = mysqli_query($conn, $count_sql);
$total_count = mysqli_fetch_assoc($count_result)['total'];

// Add pagination
$sql .= " LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $sql);

$products = [];

while($product = mysqli_fetch_assoc($result)) {
    // Format impact info
    if($product['impact_category'] == 'Education') {
        $impact_icon = '🌱';
        $impact_color = 'success';
    } elseif($product['impact_category'] == 'Medical') {
        $impact_icon = '🏥';
        $impact_color = 'danger';
    } else {
        $impact_icon = '🌱🏥';
        $impact_color = 'primary';
    }
    
    // Image path
    $image_name = strtolower(str_replace('ml', 'ml', $product['capacity']));
    $image_path = "../assets/images/products/{$image_name}.jpg";
    $fallback_path = "../assets/images/products/placeholder.jpg";
    
    $products[] = [
        'product_id' => $product['product_id'],
        'product_name' => $product['product_name'],
        'description' => substr($product['description'], 0, 100) . '...',
        'capacity' => $product['capacity'],
        'price' => floatval($product['price']),
        'stock_quantity' => intval($product['stock_quantity']),
        'impact_category' => $product['impact_category'],
        'impact_amount' => floatval($product['impact_amount']),
        'impact_icon' => $impact_icon,
        'impact_color' => $impact_color,
        'image_url' => file_exists($image_path) ? $image_path : $fallback_path,
        'in_stock' => $product['stock_quantity'] > 0
    ];
}

$response = [
    'success' => true,
    'data' => [
        'products' => $products,
        'pagination' => [
            'current_page' => $page,
            'per_page' => $limit,
            'total' => $total_count,
            'total_pages' => ceil($total_count / $limit)
        ]
    ]
];

echo json_encode($response);
?>