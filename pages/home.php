 <?php
// =====================================================
// NEW DAWN SPRINGS - HOMEPAGE
// =====================================================

session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';

$page_title = 'New Dawn Springs - Pure Water, Real Impact';
require_once '../includes/header.php';

// Get featured products (first 4 products)
$featured_query = "SELECT * FROM products WHERE stock_quantity > 0 LIMIT 4";
$featured_result = mysqli_query($conn, $featured_query);

// Get impact stats
$impact_query = "SELECT SUM(total_amount) as total_revenue FROM orders WHERE status = 'completed'";
$impact_result = mysqli_query($conn, $impact_query);
$total_revenue = mysqli_fetch_assoc($impact_result)['total_revenue'] ?? 0;
$total_impact = $total_revenue * 0.20;

// Get total bottles sold
$bottles_query = "SELECT SUM(quantity) as total_bottles FROM order_items 
                  JOIN orders ON order_items.order_id = orders.order_id 
                  WHERE orders.status = 'completed'";
$bottles_result = mysqli_query($conn, $bottles_query);
$total_bottles = mysqli_fetch_assoc($bottles_result)['total_bottles'] ?? 0;

// Get total lives impacted (estimate)
$lives_impacted = round($total_bottles / 30);

// Get recent reviews
$reviews_query = "SELECT r.*, u.full_name 
                  FROM reviews r 
                  JOIN users u ON r.user_id = u.user_id 
                  WHERE r.status = 'approved' 
                  ORDER BY r.created_at DESC LIMIT 3";
$reviews_result = mysqli_query($conn, $reviews_query);
?>

<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-3 fw-bold mb-3">Pure Spring Water.<br>Real Community Impact.</h1>
                <p class="lead mb-4">Every bottle you purchase supports education and healthcare in Goroka District. Refresh yourself while helping others rise.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="products.php" class="btn btn-light btn-lg">
                        <i class="fas fa-shopping-bag"></i> Shop Now
                    </a>
                    <a href="impact.php" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-heart"></i> See Our Impact
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-4 mt-lg-0">
                <img src="../assets/images/logo/logo-white.png" alt="New Dawn Springs" class="img-fluid" style="max-width: 300px;">
            </div>
        </div>
    </div>
</div>

<!-- Impact Stats Banner -->
<div class="container mt-4">
    <div class="row text-center">
        <div class="col-md-3 col-6 mb-3">
            <div class="stat-card">
                <div class="stat-number">K<?php echo number_format($total_impact, 0); ?>+</div>
                <div class="stat-label">Impact Funds Generated</div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format($total_bottles); ?>+</div>
                <div class="stat-label">Bottles Sold</div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format($lives_impacted); ?>+</div>
                <div class="stat-label">Lives Impacted</div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="stat-card">
                <div class="stat-number">20%</div>
                <div class="stat-label">Goes to Impact</div>
            </div>
        </div>
    </div>
</div>

<!-- Featured Products -->
<div class="container mt-5">
    <div class="text-center mb-4">
        <h2>Our Spring Waters</h2>
        <p class="text-muted">Pure, refreshing, and purpose-driven</p>
    </div>
    
    <div class="row">
        <?php if(mysqli_num_rows($featured_result) > 0): ?>
            <?php while($product = mysqli_fetch_assoc($featured_result)): 
                $impact_info = getImpactBadge($product['impact_category']);
            ?>
            <div class="col-md-3 col-6 mb-4">
                <div class="product-card">
                    <div class="product-img">
                        <img src="<?php echo getProductImage($product['capacity']); ?>" 
                             alt="<?php echo $product['product_name']; ?>">
                    </div>
                    <div class="product-info text-center">
                        <span class="impact-badge <?php echo $impact_info['class']; ?> mb-2">
                            <?php echo $impact_info['icon']; ?> <?php echo $impact_info['text']; ?>
                        </span>
                        <h5 class="product-title"><?php echo $product['product_name']; ?></h5>
                        <p class="text-muted small"><?php echo $product['capacity']; ?></p>
                        <div class="product-price">K<?php echo number_format($product['price'], 2); ?></div>
                        <button class="btn btn-primary btn-sm w-100 add-to-cart mt-2" data-product-id="<?php echo $product['product_id']; ?>">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
    
    <div class="text-center mt-2 mb-5">
        <a href="products.php" class="btn btn-outline-primary">View All Products <i class="fas fa-arrow-right"></i></a>
    </div>
</div>

<!-- Mission Statement -->
<div class="container-fluid bg-light py-5 my-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h2 class="mb-3">More Than Just Water</h2>
                <p class="lead">New Dawn Springs was born from a vision to bring hope to Goroka District.</p>
                <p>We believe that a simple bottle of water can carry something more—hope, opportunity, and a chance for a new dawn. Every purchase directly supports:</p>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-graduation-cap text-success me-2"></i> 
                        <strong>Education Fund</strong> - Keeping children in school
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-heartbeat text-danger me-2"></i> 
                        <strong>Medical Support</strong> - Helping mothers access healthcare
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-briefcase text-primary me-2"></i> 
                        <strong>Local Employment</strong> - Creating jobs in our community
                    </li>
                </ul>
                <a href="about.php" class="btn btn-primary mt-2">Learn Our Story <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="card text-center p-3">
                            <i class="fas fa-school fa-3x text-success mb-2"></i>
                            <h4>Education</h4>
                            <p class="small text-muted">School fees, supplies & materials</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card text-center p-3">
                            <i class="fas fa-hospital-user fa-3x text-danger mb-2"></i>
                            <h4>Medical</h4>
                            <p class="small text-muted">Maternal & child healthcare</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card text-center p-3">
                            <i class="fas fa-hand-holding-heart fa-3x text-primary mb-2"></i>
                            <h4>Community</h4>
                            <p class="small text-muted">Local jobs & economic growth</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card text-center p-3">
                            <i class="fas fa-leaf fa-3x text-info mb-2"></i>
                            <h4>Sustainability</h4>
                            <p class="small text-muted">Eco-friendly practices</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Customer Reviews -->
<div class="container my-5">
    <div class="text-center mb-4">
        <h2>What Our Customers Say</h2>
        <p class="text-muted">Real stories from our community</p>
    </div>
    
    <div class="row">
        <?php if(mysqli_num_rows($reviews_result) > 0): ?>
            <?php while($review = mysqli_fetch_assoc($reviews_result)): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="mb-2">
                            <?php echo displayStars($review['rating']); ?>
                        </div>
                        <p class="card-text">"<?php echo htmlspecialchars(substr($review['comment'], 0, 120)); ?>"</p>
                        <div class="mt-3">
                            <strong><?php echo htmlspecialchars($review['full_name']); ?></strong>
                            <small class="text-muted d-block"><?php echo timeAgo($review['created_at']); ?></small>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center">
                <p class="text-muted">No reviews yet. Be the first to share your experience!</p>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="text-center mt-3">
        <a href="products.php" class="btn btn-outline-primary">Shop Now & Leave a Review</a>
    </div>
</div>

<!-- Call to Action -->
<div class="container my-5">
    <div class="card bg-primary text-white text-center p-5">
        <div class="card-body">
            <h3 class="mb-3">Join Our Mission</h3>
            <p class="lead mb-4">Every bottle you purchase creates impact. Every drop brings hope.</p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="products.php" class="btn btn-light btn-lg">
                    <i class="fas fa-shopping-bag"></i> Shop Now
                </a>
                <a href="contact.php" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-envelope"></i> Contact Us
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Newsletter Section -->
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            <h3>Stay Updated</h3>
            <p class="text-muted">Subscribe to receive impact stories and updates from Goroka</p>
            <form id="newsletter-form" class="row g-2 justify-content-center">
                <div class="col-md-6">
                    <input type="email" class="form-control" id="newsletter-email" placeholder="Your email address" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-paper-plane"></i> Subscribe
                    </button>
                </div>
            </form>
            <small class="text-muted mt-2 d-block">We respect your privacy. Unsubscribe anytime.</small>
        </div>
    </div>
</div>
<!-- JavaScript for homepage -->
<script>
$(document).ready(function() {
    // Newsletter subscription
    $('#newsletter-form').on('submit', function(e) {
        e.preventDefault();
        let email = $('#newsletter-email').val();
        let button = $(this).find('button');
        let originalText = button.html();
        
        button.html('<i class="fas fa-spinner fa-spin"></i> Subscribing...');
        button.prop('disabled', true);
        
        $.ajax({
            url: '../subscribe.php',
            type: 'POST',
            data: { email: email },
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    showToast('success', 'Thank you for subscribing!');
                    $('#newsletter-email').val('');
                } else {
                    showToast('error', response.message || 'Subscription failed');
                }
                button.html(originalText);
                button.prop('disabled', false);
            },
            error: function() {
                showToast('error', 'Something went wrong. Please try again.');
                button.html(originalText);
                button.prop('disabled', false);
            }
        });
    });
    
    // Toast function
    function showToast(type, message) {
        if($('.toast-container').length === 0) {
            $('body').append('<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1100;"></div>');
        }
        
        let bgClass = type === 'success' ? 'bg-success' : 'bg-danger';
        let icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
        
        let toast = $(`
            <div class="toast align-items-center text-white ${bgClass} border-0 mb-2" role="alert" data-bs-autohide="true" data-bs-delay="3000">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas ${icon} me-2"></i> ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        `);
        
        $('.toast-container').append(toast);
        let bsToast = new bootstrap.Toast(toast);
        bsToast.show();
        
        toast.on('hidden.bs.toast', function() {
            $(this).remove();
        });
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>

 