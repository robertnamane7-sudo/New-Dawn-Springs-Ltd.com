<?php
require_once '../includes/config.php';

echo "<h1>✅ Database Test</h1>";

// Test connection
if ($conn) {
    echo "<p style='color:green'>✓ Database connected successfully</p>";
} else {
    echo "<p style='color:red'>✗ Database connection failed</p>";
}

// Test products query
$result = mysqli_query($conn, "SELECT * FROM products");
if ($result) {
    echo "<p>✓ Products table has " . mysqli_num_rows($result) . " records</p>";
    
    while($row = mysqli_fetch_assoc($result)) {
        echo "<p>• " . $row['product_name'] . " - K" . $row['price'] . " (Impact: K" . $row['impact_amount'] . " to " . $row['impact_category'] . ")</p>";
    }
}

// Test users query
$result = mysqli_query($conn, "SELECT * FROM users");
if ($result) {
    echo "<p>✓ Users table has " . mysqli_num_rows($result) . " records</p>";
}

echo "<hr>";
echo "<p><strong>Next step:</strong> Create header.php and footer.php</p>";
?>