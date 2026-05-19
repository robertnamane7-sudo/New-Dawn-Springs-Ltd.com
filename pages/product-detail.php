<?php
// =====================================================
// NEW DAWN SPRINGS - PRODUCT DETAIL PAGE (FINAL)
// =====================================================

session_start();

// Database connection
$conn = mysqli_connect('localhost', 'root', '', 'new_dawn_springs');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get product ID from URL
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    header("Location: products.php");
    exit();
}

// Fetch product details
$sql = "SELECT * FROM products WHERE product_id = '$product_id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    header("Location: products.php");
    exit();
}

$product = mysqli_fetch_assoc($result);

// Get average rating
$rating_sql = "SELECT AVG(rating) as avg_rating, COUNT(*) as review_count FROM reviews WHERE product_id = '$product_id'";
$rating_result = mysqli_query($conn, $rating_sql);
$rating_data = mysqli_fetch_assoc($rating_result);
$avg_rating = round($rating_data['avg_rating'], 1);
$review_count = $rating_data['review_count'];

// Fetch reviews
$reviews_sql = "SELECT r.*, u.full_name, u.profile_photo 
                FROM reviews r 
                JOIN users u ON r.user_id = u.user_id 
                WHERE r.product_id = '$product_id' 
                ORDER BY r.date_posted DESC";
$reviews_result = mysqli_query($conn, $reviews_sql);

// Set badge based on impact category
if ($product['impact_category'] == 'Education') {
    $badge_class = 'bg-success';
    $badge_text = '🌱 K' . $product['impact_amount'] . ' to Education Fund';
    $impact_desc = 'Your purchase helps keep children in school by contributing to school fees, books, and materials.';
} elseif ($product['impact_category'] == 'Medical') {
    $badge_class = 'bg-danger';
    $badge_text = '🏥 K' . $product['impact_amount'] . ' to Medical Support';
    $impact_desc = 'Your purchase helps mothers access life-saving medical care including cancer treatment, childbirth support, and surgeries.';
} else {
    $badge_class = 'bg-primary';
    $badge_text = '🌱🏥 K' . $product['impact_amount'] . ' to Both Funds';
    $impact_desc = 'Your purchase supports both Education and Medical initiatives in the Goroka District.';
}

// Set image path
$image_path = "../assets/images/products/" . strtolower($product['capacity']) . ".jpg";
if (!file_exists($image_path)) {
    $image_path = "../assets/images/products/placeholder.jpg";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['product_name']; ?> - New Dawn Springs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%); }
        .navbar { background-color: white !important; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 15px 0; }
        .navbar-brand img { height: 60px; }
        .impact-banner { background: linear-gradient(90deg, #2C5F8A, #E76F51); color: white; text-align: center; padding: 8px; font-size: 14px; }
        .product-image { height: 350px; object-fit: contain; background-color: #f8f9fa; padding: 20px; border-radius: 16px; width: 100%; }
        .btn-add-cart { background-color: #2C5F8A; border: none; border-radius: 25px; padding: 12px 30px; font-weight: 600; }
        .btn-add-cart:hover { background-color: #1e4463; transform: translateY(-2px); }
        .rating-star { cursor: pointer; font-size: 24px; color: #ddd; transition: color 0.2s; }
        .rating-star.selected, .rating-star:hover { color: #F4A261; }
        .review-item { border-bottom: 1px solid #eee; padding: 15px 0; }
        .review-item:last-child { border-bottom: none; }
        footer { background-color: #1a2b3c; color: white; margin-top: 60px; padding: 40px 0 20px; }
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
                <li class="nav-item"><a class="nav-link" href="products.php">Our Waters</a></li>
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

<div class="impact-banner">
    <i class="fas fa-seedling"></i> Every bottle supports Education & Medical Care in Goroka <i class="fas fa-heart text-danger"></i>
</div>

<div class="container my-4">
    
    <!-- Alert Messages -->
    <?php if(isset($_GET['review']) && $_GET['review'] == 'success'): ?>
        <div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle"></i> Thank you! Your review has been submitted.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    
    <?php if(isset($_GET['review']) && $_GET['review'] == 'updated'): ?>
        <div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle"></i> Your review has been updated.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    
    <?php if(isset($_GET['review']) && $_GET['review'] == 'deleted'): ?>
        <div class="alert alert-info alert-dismissible fade show"><i class="fas fa-info-circle"></i> Your review has been deleted.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    
    <?php if(isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars(urldecode($_GET['error'])); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    
    <!-- Product Details -->
    <div class="row">
        <div class="col-md-5 mb-4">
            <img src="<?php echo $image_path; ?>" class="product-image" alt="<?php echo $product['product_name']; ?>">
        </div>
        
        <div class="col-md-7">
            <h1 class="display-6 fw-bold"><?php echo $product['product_name']; ?></h1>
            <p class="text-muted"><?php echo $product['capacity']; ?> bottle</p>
            
            <div class="mb-3">
                <span class="badge <?php echo $badge_class; ?> fs-6 p-2"><?php echo $badge_text; ?></span>
            </div>
            
            <h2 class="text-primary mb-3">K<?php echo number_format($product['price'], 2); ?></h2>
            
            <div class="mb-3">
                <div class="d-flex align-items-center">
                    <div class="text-warning me-2">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <?php if($i <= round($avg_rating)): ?>
                                <i class="fas fa-star"></i>
                            <?php else: ?>
                                <i class="far fa-star"></i>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </div>
                    <span class="text-muted">(<?php echo $review_count; ?> reviews)</span>
                </div>
            </div>
            
            <p class="lead"><?php echo $product['description']; ?></p>
            
            <div class="alert alert-light border">
                <h6><i class="fas fa-heart text-danger"></i> Your Impact with This Purchase</h6>
                <p class="mb-0"><?php echo $impact_desc; ?></p>
                <hr>
                <p class="mb-0 small text-muted"><i class="fas fa-check-circle text-success"></i> K<?php echo number_format($product['impact_amount'], 2); ?> from this purchase goes to <?php echo $product['impact_category']; ?> initiatives</p>
            </div>
            
            <?php if($product['stock_quantity'] > 0): ?>
                <div class="row g-3 align-items-center mb-4">
                    <div class="col-auto">
                        <label class="col-form-label">Quantity:</label>
                    </div>
                    <div class="col-auto">
                        <input type="number" id="quantity" class="form-control" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>" style="width: 80px;">
                    </div>
                    <div class="col-auto">
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <button id="addToCartBtn" class="btn btn-primary btn-add-cart" data-product-id="<?php echo $product['product_id']; ?>">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </button>
                        <?php else: ?>
                            <a href="../user/login.php" class="btn btn-secondary btn-add-cart">Login to Purchase</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">Out of Stock</div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Reviews Section -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h4 class="mb-0"><i class="fas fa-star text-warning"></i> Customer Reviews</h4>
                </div>
                <div class="card-body">
                    
                    <!-- Write Review Button (Logged in users) -->
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <button class="btn btn-primary mb-4" id="showReviewFormBtn">
                            <i class="fas fa-pen"></i> Write a Review
                        </button>
                        
                        <!-- Review Form (Hidden by default) -->
                        <div id="reviewFormContainer" style="display: none;" class="mb-4">
                            <div class="card card-body bg-light">
                                <h5>Write Your Review</h5>
                                <form action="../reviews/submit-review.php" method="POST">
                                    <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                                    <div class="mb-3">
                                        <label class="form-label">Rating</label>
                                        <div class="rating-container">
                                            <?php for($i = 1; $i <= 5; $i++): ?>
                                                <i class="rating-star far fa-star" data-value="<?php echo $i; ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <input type="hidden" name="rating" id="rating" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Your Review</label>
                                        <textarea name="comment" class="form-control" rows="3" required placeholder="Share your experience with this product..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Submit Review</button>
                                    <button type="button" class="btn btn-secondary" id="hideReviewFormBtn">Cancel</button>
                                </form>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">Please <a href="../user/login.php">login</a> to write a review.</div>
                    <?php endif; ?>
                    
                    <!-- Existing Reviews -->
                    <?php if(mysqli_num_rows($reviews_result) > 0): ?>
                        <?php while($review = mysqli_fetch_assoc($reviews_result)): ?>
                            <div class="review-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <strong><?php echo htmlspecialchars($review['full_name']); ?></strong>
                                        <div class="text-warning">
                                            <?php for($i = 1; $i <= 5; $i++): ?>
                                                <?php if($i <= $review['rating']): ?>
                                                    <i class="fas fa-star"></i>
                                                <?php else: ?>
                                                    <i class="far fa-star"></i>
                                                <?php endif; ?>
                                            <?php endfor; ?>
                                        </div>
                                        <p class="mt-2"><?php echo htmlspecialchars($review['comment']); ?></p>
                                        <small class="text-muted">Posted on <?php echo date('F d, Y', strtotime($review['date_posted'])); ?></small>
                                    </div>
                                    <?php if(isset($_SESSION['user_id']) && $_SESSION['user_id'] == $review['user_id']): ?>
                                        <div>
                                            <a href="../reviews/edit-review.php?id=<?php echo $review['review_id']; ?>" class="btn btn-sm btn-outline-secondary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="../reviews/delete-review.php?id=<?php echo $review['review_id']; ?>&product_id=<?php echo $product['product_id']; ?>" 
                                               class="btn btn-sm btn-outline-danger"
                                               onclick="return confirm('Delete this review?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-center text-muted py-4">No reviews yet. Be the first to review this product!</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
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

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    // Show/hide review form
    $('#showReviewFormBtn').click(function() {
        $('#reviewFormContainer').slideDown();
        $(this).hide();
    });
    $('#hideReviewFormBtn').click(function() {
        $('#reviewFormContainer').slideUp();
        $('#showReviewFormBtn').show();
    });
    
    // Rating stars
    let selectedRating = 0;
    $('.rating-star').click(function() {
        selectedRating = $(this).data('value');
        $('#rating').val(selectedRating);
        $('.rating-star').removeClass('fas').addClass('far');
        for(let i = 1; i <= selectedRating; i++) {
            $('.rating-star[data-value="' + i + '"]').removeClass('far').addClass('fas');
        }
    });
    
    // Add to cart
    $('#addToCartBtn').click(function() {
        let productId = $(this).data('product-id');
        let quantity = $('#quantity').val();
        let button = $(this);
        
        $.ajax({
            url: '../cart/add-to-cart.php',
            type: 'POST',
            data: { product_id: productId, quantity: quantity },
            success: function(response) {
                if (response.trim() == 'success') {
                    button.html('<i class="fas fa-check"></i> Added!');
                    setTimeout(function() { button.html('<i class="fas fa-cart-plus"></i> Add to Cart'); }, 2000);
                    alert('Product added to cart!');
                } else if (response.trim() == 'out_of_stock') {
                    alert('Sorry, insufficient stock!');
                } else {
                    alert('Error adding to cart.');
                }
            }
        });
    });
});
</script>

</body>
</html>