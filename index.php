<?php
// =====================================================
// NEW DAWN SPRINGS - HOMEPAGE
// =====================================================

$page_title = 'Home';
require_once 'includes/config.php';
require_once 'includes/header.php';

?>

<!-- Hero Section -->
<div class="hero-section text-center">
    <div class="container">
        <img src="assets/images/logo/logo.png" alt="New Dawn Springs" style="max-width: 200px; margin-bottom: 20px;">
        <h1 class="display-4 fw-bold">Refresh. Rise. Renew.</h1>
        <p class="lead mt-3">Pure spring water from the highlands of Goroka.<br>Every drop brings hope to Aratiufa and beyond.</p>
        <hr class="my-4 w-50 mx-auto">
        <p class="fs-5 fst-italic">"No mother should die because she couldn't afford treatment."</p>
        <div class="mt-4">
            <a href="pages/products.php" class="btn btn-primary btn-lg px-4 me-2">
                <i class="fas fa-shopping-cart"></i> Shop Now
            </a>
            <a href="pages/impact.php" class="btn btn-outline-primary btn-lg px-4">
                <i class="fas fa-heart"></i> See Our Impact
            </a>
        </div>
    </div>
</div>

<!-- Featured Products Section -->
<div class="row mt-5">
    <div class="col-12 text-center mb-4">
        <h2 class="fw-bold">Our Waters</h2>
        <p class="text-muted">Pure hydration that gives back to the community</p>
    </div>
    
    <?php
    // Fetch products from database
    $sql = "SELECT * FROM products WHERE stock_quantity > 0 ORDER BY price ASC";
    $result = mysqli_query($conn, $sql);
    
    while($product = mysqli_fetch_assoc($result)):
        
        // Set badge class based on impact category
        $badge_class = '';
        $badge_text = '';
        if($product['impact_category'] == 'Education') {
            $badge_class = 'education-badge';
            $badge_text = '🌱 K' . $product['impact_amount'] . ' to Education';
        } elseif($product['impact_category'] == 'Medical') {
            $badge_class = 'medical-badge';
            $badge_text = '🏥 K' . $product['impact_amount'] . ' to Medical';
        } else {
            $badge_class = 'both-badge';
            $badge_text = '🌱🏥 K' . $product['impact_amount'] . ' to Both';
        }
    ?>
    <div class="col-md-3 mb-4">
        <div class="card h-100">
            <img src="assets/images/products/<?php echo strtolower(str_replace('ml', 'ml', $product['capacity'])); ?>.jpg" 
                 class="card-img-top" 
                 alt="<?php echo $product['product_name']; ?>"
                 onerror="this.src='assets/images/products/placeholder.jpg'">
            <div class="card-body text-center">
                <h5 class="card-title fw-bold"><?php echo $product['product_name']; ?></h5>
                <p class="card-text text-muted"><?php echo $product['capacity']; ?></p>
                <p class="display-6 fw-bold text-primary"><?php echo CURRENCY; ?><?php echo number_format($product['price'], 2); ?></p>
                <div class="mb-2">
                    <span class="<?php echo $badge_class; ?>"><?php echo $badge_text; ?></span>
                </div>
                <p class="small text-muted"><?php echo substr($product['description'], 0, 80); ?>...</p>
                <div class="d-grid gap-2">
                    <a href="pages/product-detail.php?id=<?php echo $product['product_id']; ?>" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-info-circle"></i> Details
                    </a>
                    <button class="btn btn-primary btn-sm add-to-cart" data-product-id="<?php echo $product['product_id']; ?>">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<!-- Impact Stats Preview -->
<div class="row mt-5 bg-light p-4 rounded">
    <div class="col-12 text-center mb-4">
        <h2 class="fw-bold">Your Impact So Far</h2>
        <p class="text-muted">Every purchase creates ripples of change</p>
    </div>
    <div class="col-md-4 text-center mb-3">
        <div class="display-1 text-success">🌱</div>
        <h3>Education Fund</h3>
        <p class="lead">Helping children stay in school</p>
        <p class="small text-muted">School fees, books, and materials</p>
    </div>
    <div class="col-md-4 text-center mb-3">
        <div class="display-1 text-danger">🏥</div>
        <h3>Medical Support</h3>
        <p class="lead">Helping mothers access care</p>
        <p class="small text-muted">Cancer, childbirth, surgeries</p>
    </div>
    <div class="col-md-4 text-center mb-3">
        <div class="display-1 text-primary">💧</div>
        <h3>Local Employment</h3>
        <p class="lead">Jobs in Goroka District</p>
        <p class="small text-muted">Collection, bottling, distribution</p>
    </div>
</div>

<!-- Mission Quote Section -->
<div class="row mt-4">
    <div class="col-12 text-center">
        <blockquote class="blockquote">
            <p class="fs-4 fst-italic">"When parents have income and children stay in school, a new dawn truly begins."</p>
            <footer class="blockquote-footer">New Dawn Springs <cite title="Source Title">Core Mission</cite></footer>
        </blockquote>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>