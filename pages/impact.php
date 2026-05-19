<?php
// =====================================================
// NEW DAWN SPRINGS - OUR IMPACT PAGE
// =====================================================

$page_title = 'Our Impact';
require_once '../includes/config.php';

// Get total impact statistics
$sql = "SELECT 
            COALESCE(SUM(CASE WHEN fund_type = 'Education' THEN amount ELSE 0 END), 0) as total_education,
            COALESCE(SUM(CASE WHEN fund_type = 'Medical' THEN amount ELSE 0 END), 0) as total_medical,
            COALESCE(SUM(amount), 0) as total_impact,
            COUNT(DISTINCT user_id) as total_contributors
        FROM impact_records";
$result = mysqli_query($conn, $sql);
$stats = mysqli_fetch_assoc($result);

// Get total bottles sold
$bottles_sold = 0;
$sql = "SELECT SUM(quantity) as total FROM purchase_items";
$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    $bottles = mysqli_fetch_assoc($result);
    $bottles_sold = $bottles['total'] ?? 0;
}

require_once '../includes/header.php';
?>

<!-- Hero Section -->
<div class="row mb-5">
    <div class="col-12 text-center">
        <h1 class="display-4 fw-bold">Our Impact</h1>
        <p class="lead">Every bottle creates ripples of change in Goroka District</p>
    </div>
</div>

<!-- Impact Numbers -->
<div class="row mb-5">
    <div class="col-md-3 mb-3">
        <div class="card text-center shadow-sm border-0">
            <div class="card-body">
                <div class="display-1">💧</div>
                <h2 class="fw-bold text-primary"><?php echo number_format($bottles_sold); ?></h2>
                <p class="text-muted">Bottles Sold</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center shadow-sm border-0">
            <div class="card-body">
                <div class="display-1">🌱</div>
                <h2 class="fw-bold text-success">K<?php echo number_format($stats['total_education'], 2); ?></h2>
                <p class="text-muted">Education Fund Raised</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center shadow-sm border-0">
            <div class="card-body">
                <div class="display-1">🏥</div>
                <h2 class="fw-bold text-danger">K<?php echo number_format($stats['total_medical'], 2); ?></h2>
                <p class="text-muted">Medical Support Raised</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center shadow-sm border-0">
            <div class="card-body">
                <div class="display-1">👥</div>
                <h2 class="fw-bold text-primary"><?php echo number_format($stats['total_contributors']); ?></h2>
                <p class="text-muted">Community Contributors</p>
            </div>
        </div>
    </div>
</div>

<!-- Mission Statement -->
<div class="row mb-5">
    <div class="col-12">
        <div class="card bg-dark text-white text-center">
            <div class="card-body p-5">
                <blockquote class="blockquote mb-0">
                    <p class="fs-3">"When parents have income and children stay in school, a new dawn truly begins."</p>
                    <p class="fs-3 mt-3">"No mother should die because she couldn't afford treatment."</p>
                    <footer class="blockquote-footer text-white-50 mt-3">New Dawn Springs Mission</footer>
                </blockquote>
            </div>
        </div>
    </div>
</div>

<!-- Education Fund Section -->
<div class="row mb-4">
    <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="display-4 me-3">🌱</div>
                    <div>
                        <h3 class="mb-0 text-success">Education Fund</h3>
                    </div>
                </div>
                <p>Every bottle contributes to the <strong>Community Education Fund</strong>, helping children in Aratiufa and surrounding villages stay in school.</p>
                <h5>What Your Support Provides:</h5>
                <ul>
                    <li>📚 School fees for primary and secondary students</li>
                    <li>✏️ Textbooks and learning materials</li>
                    <li>🎒 School uniforms and bags</li>
                    <li>🏫 Classroom improvements and resources</li>
                </ul>
                <div class="alert alert-success mt-3">
                    <strong>K<?php echo number_format($stats['total_education'], 2); ?></strong> raised so far
                </div>
            </div>
        </div>
    </div>
    
    <!-- Medical Support Section -->
    <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="display-4 me-3">🏥</div>
                    <div>
                        <h3 class="mb-0 text-danger">Medical Support</h3>
                    </div>
                </div>
                <p>Your purchases support the <strong>Community Health Support Fund</strong>, providing critical medical care for mothers and families in crisis.</p>
                <h5>What Your Support Provides:</h5>
                <ul>
                    <li>🏥 Emergency medical treatment for mothers</li>
                    <li>💊 Cancer treatment support</li>
                    <li>👶 Childbirth complication care</li>
                    <li>🩺 Preventive health awareness campaigns</li>
                </ul>
                <div class="alert alert-danger mt-3">
                    <strong>K<?php echo number_format($stats['total_medical'], 2); ?></strong> raised so far
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Community Stories Section -->
<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-center mb-4">Stories of Hope</h2>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center">
                <div class="display-4">👧</div>
                <h5>Maria's Story</h5>
                <p class="text-muted">"Thanks to the Education Fund, my daughter Maria can stay in school. She dreams of becoming a teacher one day."</p>
                <small class="text-success">- Anna, Aratiufa Village</small>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center">
                <div class="display-4">👵</div>
                <h5>Grandma Rose</h5>
                <p class="text-muted">"The Medical Support helped me get treatment for my illness. I am grateful to everyone who buys New Dawn Springs."</p>
                <small class="text-danger">- Rose, Goroka</small>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center">
                <div class="display-4">👨‍🌾</div>
                <h5>Local Employment</h5>
                <p class="text-muted">"Working at New Dawn Springs gave me stable income. Now I can support my family and send my children to school."</p>
                <small class="text-primary">- Michael, Bottling Team</small>
            </div>
        </div>
    </div>
</div>

<!-- Call to Action -->
<div class="row mt-4">
    <div class="col-12 text-center">
        <div class="card bg-primary text-white">
            <div class="card-body p-5">
                <h3>Be Part of the Change</h3>
                <p>Every bottle you purchase creates hope for a family in Goroka District.</p>
                <a href="products.php" class="btn btn-light btn-lg mt-3">
                    <i class="fas fa-shopping-bag"></i> Shop Now
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>