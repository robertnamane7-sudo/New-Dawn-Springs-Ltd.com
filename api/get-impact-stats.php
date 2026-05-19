<?php
// =====================================================
// NEW DAWN SPRINGS - API: GET IMPACT STATS
// Returns: total_impact_funds, education_funds, medical_funds, 
//          bottles_sold, lives_impacted
// =====================================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../includes/config.php';

// Initialize response array
$response = [
    'success' => true,
    'data' => [
        'total_impact_funds' => 0,
        'education_funds' => 0,
        'medical_funds' => 0,
        'bottles_sold' => 0,
        'lives_impacted' => 0,
        'students_supported' => 0,
        'mothers_helped' => 0
    ],
    'last_updated' => date('Y-m-d H:i:s')
];

// Get total revenue from orders
$revenue_query = "SELECT SUM(total_amount) as total_revenue FROM orders WHERE status = 'completed'";
$revenue_result = mysqli_query($conn, $revenue_query);
$revenue_data = mysqli_fetch_assoc($revenue_result);
$total_revenue = $revenue_data['total_revenue'] ?? 0;

// Impact is 20% of revenue
$total_impact = $total_revenue * 0.20;

// Get impact distribution from products (assuming 50/50 split for Both category)
$education_query = "SELECT SUM(impact_amount) as edu_total FROM products WHERE impact_category IN ('Education', 'Both')";
$edu_result = mysqli_query($conn, $education_query);
$edu_data = mysqli_fetch_assoc($edu_result);
$education_funds = $edu_data['edu_total'] ?? 0;

$medical_query = "SELECT SUM(impact_amount) as med_total FROM products WHERE impact_category IN ('Medical', 'Both')";
$med_result = mysqli_query($conn, $medical_query);
$med_data = mysqli_fetch_assoc($med_result);
$medical_funds = $med_data['med_total'] ?? 0;

// Get bottles sold (from order_items)
$bottles_query = "SELECT SUM(quantity) as total_bottles FROM order_items 
                  JOIN orders ON order_items.order_id = orders.order_id 
                  WHERE orders.status = 'completed'";
$bottles_result = mysqli_query($conn, $bottles_query);
$bottles_data = mysqli_fetch_assoc($bottles_result);
$bottles_sold = $bottles_data['total_bottles'] ?? 0;

// Calculate lives impacted (estimated: 1 bottle = 1 day of support for a child)
$lives_impacted = round($bottles_sold / 30); // ~1 month of support per 30 bottles

// Students supported (Education fund / 200 Kina per student per term)
$students_supported = round($education_funds / 200);

// Mothers helped (Medical fund / 150 Kina per maternal care package)
$mothers_helped = round($medical_funds / 150);

$response['data'] = [
    'total_impact_funds' => round($total_impact, 2),
    'education_funds' => round($education_funds, 2),
    'medical_funds' => round($medical_funds, 2),
    'bottles_sold' => (int)$bottles_sold,
    'lives_impacted' => (int)$lives_impacted,
    'students_supported' => (int)$students_supported,
    'mothers_helped' => (int)$mothers_helped
];

echo json_encode($response);
?>