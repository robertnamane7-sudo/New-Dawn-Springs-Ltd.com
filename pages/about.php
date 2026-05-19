<?php
// =====================================================
// NEW DAWN SPRINGS - ABOUT / MISSION PAGE
// =====================================================

$page_title = 'Our Mission';
require_once '../includes/config.php';
require_once '../includes/header.php';
?>

<!-- Hero Section -->
<div class="row mb-5">
    <div class="col-12 text-center">
        <img src="../assets/images/logo/logo.png" alt="New Dawn Springs" style="max-width: 200px; margin-bottom: 20px;">
        <h1 class="display-4 fw-bold">Our Mission</h1>
        <p class="lead">Refresh. Rise. Renew.</p>
    </div>
</div>

<!-- Mission Statement -->
<div class="row mb-5">
    <div class="col-12">
        <div class="card bg-light text-center p-5">
            <blockquote class="blockquote mb-0">
                <p class="fs-2 fst-italic">"When parents have income and children stay in school, a new dawn truly begins."</p>
                <p class="fs-2 fst-italic mt-3">"No mother should die because she couldn't afford treatment."</p>
                <footer class="blockquote-footer mt-3">New Dawn Springs Core Mission</footer>
            </blockquote>
        </div>
    </div>
</div>

<!-- Our Story -->
<div class="row mb-5">
    <div class="col-md-6">
        <h2>Our Story</h2>
        <p>New Dawn Springs was born from a vision to bring more than just clean water to the people of Goroka District. We saw a community where parents struggled to find stable income, where children missed school because fees couldn't be paid, and where mothers suffered silently because they couldn't afford medical care.</p>
        <p>We believed that a simple bottle of water could carry something more—hope, opportunity, and a chance for a new dawn.</p>
        <p>Today, every bottle of New Dawn Springs represents a commitment to our community: creating local jobs, supporting education, and providing medical care for those who need it most.</p>
    </div>
    <div class="col-md-6">
        <h2>Our Promise</h2>
        <ul class="list-unstyled">
            <li class="mb-3">
                <i class="fas fa-tint text-primary fa-2x float-start me-3"></i>
                <strong>Pure Water from Goroka Highlands</strong><br>
                Sourced from natural springs, bottled with care.
            </li>
            <li class="mb-3">
                <i class="fas fa-briefcase text-success fa-2x float-start me-3"></i>
                <strong>Local Employment</strong><br>
                Creating jobs in water collection, bottling, and distribution.
            </li>
            <li class="mb-3">
                <i class="fas fa-graduation-cap text-success fa-2x float-start me-3"></i>
                <strong>Education Fund</strong><br>
                Keeping children in school through fee assistance and materials.
            </li>
            <li class="mb-3">
                <i class="fas fa-heartbeat text-danger fa-2x float-start me-3"></i>
                <strong>Medical Support</strong><br>
                Helping mothers access life-saving healthcare.
            </li>
        </ul>
    </div>
</div>

<!-- Values Section -->
<div class="row mb-5">
    <div class="col-12 text-center mb-4">
        <h2>Our Values</h2>
    </div>
    <div class="col-md-4 text-center mb-3">
        <div class="display-1">💧</div>
        <h4>Purity</h4>
        <p class="text-muted">Clean, natural spring water from the highlands</p>
    </div>
    <div class="col-md-4 text-center mb-3">
        <div class="display-1">🤝</div>
        <h4>Community</h4>
        <p class="text-muted">Working together for a better Goroka</p>
    </div>
    <div class="col-md-4 text-center mb-3">
        <div class="display-1">🌅</div>
        <h4>Hope</h4>
        <p class="text-muted">Every bottle brings a new dawn</p>
    </div>
</div>

<!-- Team Section -->
<div class="row mb-5">
    <div class="col-12 text-center mb-4">
        <h2>Our Team</h2>
        <p class="text-muted">Passionate about serving our community</p>
    </div>
    
    <!-- Team Member 1: Robert Namane -->
    <div class="col-md-4 text-center mb-4">
        <img src="../assets/images/team/robert.jpg" 
             alt="Robert Namane" 
             class="rounded-circle mx-auto mb-3"
             style="width: 160px; height: 160px; object-fit: cover; border: 3px solid #2b6e3c;"
             onerror="this.src='../assets/images/team/placeholder-team.jpg'">
        <h5 class="mt-2 mb-1">Robert Namane</h5>
        <p class="text-primary fw-bold">Founder & CEO</p>
        <p class="text-muted small">Visionary leader driving community impact through clean water initiatives.</p>
    </div>
    
    <!-- Team Member 2: Joseph Abaia -->
    <div class="col-md-4 text-center mb-4">
        <img src="../assets/images/team/joseph.jpg" 
             alt="Joseph Abaia" 
             class="rounded-circle mx-auto mb-3"
             style="width: 160px; height: 160px; object-fit: cover; border: 3px solid #2b6e3c;"
             onerror="this.src='../assets/images/team/placeholder-team.jpg'">
        <h5 class="mt-2 mb-1">Joseph Abaia</h5>
        <p class="text-primary fw-bold">Technical Director</p>
        <p class="text-muted small">Ensuring pure, safe spring water from source to bottle.</p>
    </div>
    
    <!-- Team Member 3: Wesly Kil -->
    <div class="col-md-4 text-center mb-4">
        <img src="../assets/images/team/wesly.jpg" 
             alt="Wesly Kil" 
             class="rounded-circle mx-auto mb-3"
             style="width: 160px; height: 160px; object-fit: cover; border: 3px solid #2b6e3c;"
             onerror="this.src='../assets/images/team/placeholder-team.jpg'">
        <h5 class="mt-2 mb-1">Wesly Kil</h5>
        <p class="text-primary fw-bold">Creative Director</p>
        <p class="text-muted small">Bringing the New Dawn story to life through design and media.</p>
    </div>
</div><!-- Call to Action -->
<div class="row">
    <div class="col-12 text-center">
        <div class="card bg-primary text-white">
            <div class="card-body p-5">
                <h3>Join Our Mission</h3>
                <p>Every bottle you purchase creates impact. Every drop brings hope.</p>
                <a href="products.php" class="btn btn-light btn-lg mt-3">
                    <i class="fas fa-shopping-bag"></i> Shop Now
                </a>
                <a href="impact.php" class="btn btn-outline-light btn-lg mt-3 ms-2">
                    <i class="fas fa-heart"></i> See Our Impact
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>