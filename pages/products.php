<?php
// =====================================================
// NEW DAWN SPRINGS - PRODUCTS PAGE (FINAL CLEAN VERSION)
// =====================================================

session_start();

// Database connection
$conn = mysqli_connect('localhost', 'root', '', 'new_dawn_springs');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get filter parameters
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'price_asc';

// Build query
$sql = "SELECT * FROM products WHERE stock_quantity > 0";

if ($category_filter == 'education') {
    $sql .= " AND impact_category IN ('Education', 'Both')";
} elseif ($category_filter == 'medical') {
    $sql .= " AND impact_category IN ('Medical', 'Both')";
}

switch ($sort) {
    case 'price_asc': $sql .= " ORDER BY price ASC"; break;
    case 'price_desc': $sql .= " ORDER BY price DESC"; break;
    case 'name_asc': $sql .= " ORDER BY product_name ASC"; break;
    default: $sql .= " ORDER BY price ASC";
}

$result = mysqli_query($conn, $sql);
$product_count = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Waters - New Dawn Springs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
        }
        .navbar {
            background-color: white !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 15px 0;
        }
        .navbar-brand img {
            height: 60px;
        }
        .impact-banner {
            background: linear-gradient(90deg, #2C5F8A, #E76F51);
            color: white;
            text-align: center;
            padding: 8px;
            font-size: 14px;
        }
        .product-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: all 0.3s;
            height: 100%;
            background: white;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        }
        .product-img {
            height: 200px;
            object-fit: contain;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 16px 16px 0 0;
        }
        .btn-add-cart {
            background-color: #2C5F8A;
            border: none;
            transition: all 0.3s;
            border-radius: 25px;
        }
        .btn-add-cart:hover {
            background-color: #1e4463;
            transform: translateY(-2px);
        }
        .badge-impact {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-block;
        }
        .badge-education { background-color: #28a745; color: white; }
        .badge-medical { background-color: #dc3545; color: white; }
        .badge-both { background: linear-gradient(90deg, #28a745, #dc3545); color: white; }
        footer {
            background-color: #1a2b3c;
            color: white;
            margin-top: 60px;
            padding: 40px 0 20px;
        }
        footer a { color: rgba(255,255,255,0.7); text-decoration: none; }
        footer a:hover { color: #F4A261; }
        .btn-outline-primary:hover { background-color: #2C5F8A; border-color: #2C5F8A; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white">
    <div class="container">
        <a class="navbar-brand" href="../index.php">
            <img src="../assets/images/logo/logo.png" alt="New Dawn Springs">
            <span class="fw-bold text-dark ms-2">New Dawn Springs</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link active" href="products.php">Our Waters</a></li>
                <li class="nav-item"><a class="nav-link" href="impact.php">Our Impact</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">Mission</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="../user/profile.php"><i class="fas fa-user-circle"></i> <?php echo $_SESSION['user_name']; ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="../user/logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="../user/login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-primary text-white ms-2" href="../user/register.php" style="border-radius: 25px;">Join Us</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Impact Banner -->
<div class="impact-banner">
    <i class="fas fa-seedling"></i> Every bottle supports Education & Medical Care in Goroka <i class="fas fa-heart text-danger"></i>
</div>

<div class="container my-4">
    <!-- Page Header -->
    <div class="text-center mb-4">
        <h1 class="display-5 fw-bold">Our Waters</h1>
        <p class="lead">Pure spring water from the Goroka Highlands</p>
        <p class="text-muted">Every bottle supports Education & Medical care in Aratiufa</p>
    </div>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="btn-group">
                <a href="products.php" class="btn btn-outline-primary <?php echo ($category_filter == '') ? 'active' : ''; ?>">All</a>
                <a href="products.php?category=education" class="btn btn-outline-success <?php echo ($category_filter == 'education') ? 'active' : ''; ?>">🌱 Education Fund</a>
                <a href="products.php?category=medical" class="btn btn-outline-danger <?php echo ($category_filter == 'medical') ? 'active' : ''; ?>">🏥 Medical Support</a>
            </div>
        </div>
        <div class="col-md-6 text-md-end">
            <div class="btn-group">
                <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">Sort by</button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="?<?php echo $category_filter ? "category=$category_filter&" : ''; ?>sort=price_asc">Price: Low to High</a></li>
                    <li><a class="dropdown-item" href="?<?php echo $category_filter ? "category=$category_filter&" : ''; ?>sort=price_desc">Price: High to Low</a></li>
                    <li><a class="dropdown-item" href="?<?php echo $category_filter ? "category=$category_filter&" : ''; ?>sort=name_asc">Name A-Z</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="row">
        <?php if($product_count > 0): ?>
            <?php while($product = mysqli_fetch_assoc($result)): 
                
                // Set badge based on impact category
                if($product['impact_category'] == 'Education') {
                    $badge_class = 'badge-education';
                    $badge_text = '🌱 K' . $product['impact_amount'] . ' to Education';
                } elseif($product['impact_category'] == 'Medical') {
                    $badge_class = 'badge-medical';
                    $badge_text = '🏥 K' . $product['impact_amount'] . ' to Medical';
                } else {
                    $badge_class = 'badge-both';
                    $badge_text = '🌱🏥 K' . $product['impact_amount'] . ' to Both';
                }
                
                // Set image path based on capacity (250ml, 500ml, 1L, 5L)
                $capacity_for_image = strtolower($product['capacity']);
                $image_file = "../assets/images/products/" . $capacity_for_image . ".jpg";
                
                // If file doesn't exist, use placeholder
                if (!file_exists($image_file)) {
                    $image_file = "../assets/images/products/placeholder.jpg";
                }
            ?>
            <div class="col-md-3 mb-4">
                <div class="product-card card">
                    <img src="<?php echo $image_file; ?>" class="product-img" alt="<?php echo $product['product_name']; ?>">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold"><?php echo $product['product_name']; ?></h5>
                        <p class="text-muted"><?php echo $product['capacity']; ?></p>
                        <h3 class="text-primary">K<?php echo number_format($product['price'], 2); ?></h3>
                        <div class="mb-2">
                            <span class="badge-impact <?php echo $badge_class; ?>"><?php echo $badge_text; ?></span>
                        </div>
                        <p class="small text-muted"><?php echo substr($product['description'], 0, 60); ?>...</p>
                        <div class="d-grid gap-2">
                            <a href="product-detail.php?id=<?php echo $product['product_id']; ?>" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-info-circle"></i> View Details
                            </a>
                            <?php if(isset($_SESSION['user_id'])): ?>
                                <button class="btn btn-add-cart btn-primary btn-sm add-to-cart" data-product-id="<?php echo $product['product_id']; ?>">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            <?php else: ?>
                                <a href="../user/login.php" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-lock"></i> Login to Purchase
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-tint fa-4x text-muted mb-3"></i>
                <h3>No products found</h3>
                <p>Check back soon for our refreshing spring water!</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5 class="text-white">New Dawn Springs</h5>
                <p class="text-white-50">Pure spring water from the Goroka Highlands. Every drop brings hope to Aratiufa and beyond.</p>
            </div>
            <div class="col-md-3 mb-4">
                <h5 class="text-white">Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="../index.php">Home</a></li>
                    <li><a href="products.php">Our Waters</a></li>
                    <li><a href="impact.php">Our Impact</a></li>
                    <li><a href="about.php">Our Mission</a></li>
                </ul>
            </div>
            <div class="col-md-5 mb-4">
                <h5 class="text-white">Our Promise</h5>
                <p class="text-white-50">"When parents have income and children stay in school, a new dawn truly begins."</p>
                <p class="text-white-50">"No mother should die because she couldn't afford treatment."</p>
            </div>
        </div>
        <hr class="bg-white-50">
        <div class="text-center text-white-50">
            <small>&copy; 2025 New Dawn Springs. All rights reserved.</small>
        </div>
    </div>
</footer>

<!-- jQuery and Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    // Add to cart functionality
    $('.add-to-cart').click(function() {
        var productId = $(this).data('product-id');
        var button = $(this);
        
        $.ajax({
            url: '../cart/add-to-cart.php',
            type: 'POST',
            data: { product_id: productId, quantity: 1 },
            success: function(response) {
                if (response.trim() == 'success') {
                    button.html('<i class="fas fa-check"></i> Added!');
                    setTimeout(function() {
                        button.html('<i class="fas fa-cart-plus"></i> Add to Cart');
                    }, 1500);
                    alert('Product added to cart!');
                } else if (response.trim() == 'out_of_stock') {
                    alert('Sorry, this product is out of stock!');
                } else {
                    alert('Error adding to cart. Please try again.');
                }
            },
            error: function() {
                alert('Error connecting to server.');
            }
        });
    });
});
</script>

</body>
</html>