<?php
// =====================================================
// NEW DAWN SPRINGS - GET REVIEWS (AJAX ENDPOINT)
// Returns reviews for a specific product
// =====================================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');

require_once '../includes/config.php';
require_once '../includes/functions.php';

$response = [
    'success' => false,
    'data' => [],
    'average_rating' => 0,
    'total_reviews' => 0,
    'rating_distribution' => [
        5 => 0,
        4 => 0,
        3 => 0,
        2 => 0,
        1 => 0
    ],
    'message' => ''
];

// Get product ID from request
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;
$offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;

if($product_id <= 0) {
    $response['message'] = 'Product ID is required';
    echo json_encode($response);
    exit();
}

// Get total count of approved reviews
$count_query = "SELECT COUNT(*) as total FROM reviews WHERE product_id = $product_id AND status = 'approved'";
$count_result = mysqli_query($conn, $count_query);
$total_reviews = mysqli_fetch_assoc($count_result)['total'];

// Get average rating
$avg_query = "SELECT AVG(rating) as avg_rating FROM reviews WHERE product_id = $product_id AND status = 'approved'";
$avg_result = mysqli_query($conn, $avg_query);
$avg_data = mysqli_fetch_assoc($avg_result);
$average_rating = round($avg_data['avg_rating'] ?? 0, 1);

// Get rating distribution
$dist_query = "SELECT rating, COUNT(*) as count 
               FROM reviews 
               WHERE product_id = $product_id AND status = 'approved' 
               GROUP BY rating";
$dist_result = mysqli_query($conn, $dist_query);

while($dist = mysqli_fetch_assoc($dist_result)) {
    $response['rating_distribution'][intval($dist['rating'])] = intval($dist['count']);
}

// Get reviews with user information
$reviews_query = "SELECT r.*, u.full_name 
                  FROM reviews r 
                  LEFT JOIN users u ON r.user_id = u.user_id 
                  WHERE r.product_id = $product_id AND r.status = 'approved'
                  ORDER BY r.created_at DESC 
                  LIMIT $limit OFFSET $offset";
$reviews_result = mysqli_query($conn, $reviews_query);

$reviews = [];

while($review = mysqli_fetch_assoc($reviews_result)) {
    // Check if user has purchased this product (verified purchase)
    $verified_query = "SELECT oi.order_item_id 
                       FROM order_items oi 
                       JOIN orders o ON oi.order_id = o.order_id 
                       WHERE oi.product_id = $product_id 
                       AND o.user_id = " . ($review['user_id'] ?? 0) . "
                       AND o.status = 'completed' 
                       LIMIT 1";
    $verified_result = mysqli_query($conn, $verified_query);
    $verified_purchase = mysqli_num_rows($verified_result) > 0;
    
    $reviews[] = [
        'review_id' => $review['review_id'],
        'user_id' => $review['user_id'],
        'user_name' => htmlspecialchars($review['full_name'] ?? 'Anonymous User'),
        'rating' => intval($review['rating']),
        'title' => htmlspecialchars($review['title'] ?? ''),
        'comment' => nl2br(htmlspecialchars($review['comment'])),
        'verified_purchase' => $verified_purchase,
        'helpful_count' => intval($review['helpful_count'] ?? 0),
        'date' => date('d M Y', strtotime($review['created_at'])),
        'full_date' => date('F d, Y', strtotime($review['created_at'])),
        'time_ago' => timeAgo($review['created_at'])
    ];
}

$response['success'] = true;
$response['data'] = $reviews;
$response['average_rating'] = $average_rating;
$response['total_reviews'] = $total_reviews;
$response['has_more'] = ($offset + $limit) < $total_reviews;

echo json_encode($response);
?>