<?php
// =====================================================
// NEW DAWN SPRINGS - API: GET PRODUCT REVIEWS
// Parameters: product_id (required), limit (optional)
// Returns: list of reviews for a product
// =====================================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../includes/config.php';

$response = [
    'success' => false,
    'data' => [],
    'average_rating' => 0,
    'total_reviews' => 0,
    'message' => ''
];

// Check if product ID is provided
if(!isset($_GET['product_id']) || empty($_GET['product_id'])) {
    $response['message'] = 'Product ID is required';
    echo json_encode($response);
    exit();
}

$product_id = intval($_GET['product_id']);
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;

// Fetch reviews for this product
$query = "SELECT r.*, u.full_name 
          FROM reviews r 
          LEFT JOIN users u ON r.user_id = u.user_id 
          WHERE r.product_id = $product_id AND r.status = 'approved'
          ORDER BY r.created_at DESC 
          LIMIT $limit";

$result = mysqli_query($conn, $query);
$reviews = [];

while($review = mysqli_fetch_assoc($result)) {
    $reviews[] = [
        'review_id' => $review['review_id'],
        'user_name' => htmlspecialchars($review['full_name']),
        'rating' => intval($review['rating']),
        'comment' => htmlspecialchars($review['comment']),
        'date' => date('d M Y', strtotime($review['created_at']))
    ];
}

// Get average rating and total count
$stats_query = "SELECT AVG(rating) as avg_rating, COUNT(*) as total 
                FROM reviews 
                WHERE product_id = $product_id AND status = 'approved'";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

$response['success'] = true;
$response['data'] = $reviews;
$response['average_rating'] = round($stats['avg_rating'] ?? 0, 1);
$response['total_reviews'] = intval($stats['total'] ?? 0);

// Add rating distribution
$dist_query = "SELECT rating, COUNT(*) as count 
               FROM reviews 
               WHERE product_id = $product_id AND status = 'approved' 
               GROUP BY rating 
               ORDER BY rating DESC";
$dist_result = mysqli_query($conn, $dist_query);
$distribution = [5=>0, 4=>0, 3=>0, 2=>0, 1=>0];

while($dist = mysqli_fetch_assoc($dist_result)) {
    $distribution[intval($dist['rating'])] = intval($dist['count']);
}

$response['rating_distribution'] = $distribution;

echo json_encode($response);
?>