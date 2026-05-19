<?php
// =====================================================
// NEW DAWN SPRINGS - PROFILE PAGE (FINAL)
// =====================================================

session_start();

// Database connection
$conn = mysqli_connect('localhost', 'root', '', 'new_dawn_springs');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user details
$sql = "SELECT * FROM users WHERE user_id = '$user_id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

// Get user's reviews
$reviews_sql = "SELECT r.*, p.product_name, p.capacity 
                FROM reviews r 
                JOIN products p ON r.product_id = p.product_id 
                WHERE r.user_id = '$user_id' 
                ORDER BY r.date_posted DESC";
$reviews_result = mysqli_query($conn, $reviews_sql);

// Get user's impact summary
$impact_sql = "SELECT 
                    COALESCE(SUM(CASE WHEN fund_type = 'Education' THEN amount ELSE 0 END), 0) as total_education,
                    COALESCE(SUM(CASE WHEN fund_type = 'Medical' THEN amount ELSE 0 END), 0) as total_medical,
                    COALESCE(SUM(amount), 0) as total_impact,
                    COUNT(DISTINCT purchase_id) as total_orders
               FROM impact_records 
               WHERE user_id = '$user_id'";
$impact_result = mysqli_query($conn, $impact_sql);
$impact = mysqli_fetch_assoc($impact_result);

// Get total bottles purchased
$bottles_sql = "SELECT COALESCE(SUM(quantity), 0) as total_bottles 
                FROM purchase_items pi
                JOIN purchases p ON pi.purchase_id = p.purchase_id
                WHERE p.user_id = '$user_id'";
$bottles_result = mysqli_query($conn, $bottles_sql);
$bottles = mysqli_fetch_assoc($bottles_result);

// Function to get profile photo
function getProfilePhoto($photo) {
    if ($photo && file_exists("../" . $photo)) {
        return "../" . $photo;
    }
    return "https://ui-avatars.com/api/?background=2C5F8A&color=fff&size=200&name=" . urlencode($_SESSION['user_name'] ?? 'User');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - New Dawn Springs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%); }
        .navbar { background-color: white !important; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 15px 0; }
        .navbar-brand img { height: 60px; }
        .nav-link { font-weight: 500; color: #333 !important; }
        .nav-link:hover { color: #2C5F8A !important; }
        .impact-banner { background: linear-gradient(90deg, #2C5F8A, #E76F51); color: white; text-align: center; padding: 8px; font-size: 14px; }
        .profile-header { background: linear-gradient(135deg, #2C5F8A, #1e4463); border-radius: 16px 16px 0 0; padding: 30px; text-align: center; }
        .profile-avatar { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid white; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
        .stat-card { background: white; border-radius: 12px; padding: 20px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); transition: transform 0.3s; height: 100%; }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-icon { font-size: 40px; margin-bottom: 10px; }
        .stat-number { font-size: 28px; font-weight: bold; margin: 10px 0; }
        .section-card { background: white; border-radius: 12px; padding: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 25px; }
        .section-title { font-size: 20px; font-weight: bold; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #2C5F8A; display: inline-block; }
        .review-item { border-bottom: 1px solid #eee; padding: 15px 0; }
        .review-item:last-child { border-bottom: none; }
        .rating-stars { color: #F4A261; margin-bottom: 8px; }
        .btn-edit { background-color: #2C5F8A; border: none; padding: 10px 25px; border-radius: 25px; color: white; transition: all 0.3s; }
        .btn-edit:hover { background-color: #1e4463; transform: translateY(-2px); color: white; }
        .info-row { padding: 10px 0; border-bottom: 1px solid #f0f0f0; }
        .info-label { font-weight: 600; width: 120px; display: inline-block; color: #555; }
        .info-value { color: #333; }
        footer { background-color: #1a2b3c; color: white; margin-top: 60px; padding: 40px 0 20px; }
        footer a { color: rgba(255,255,255,0.7); text-decoration: none; }
        footer a:hover { color: #F4A261; }
        @media (max-width: 768px) { .profile-avatar { width: 80px; height: 80px; } .stat-number { font-size: 20px; } }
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
                <li class="nav-item"><a class="nav-link" href="../pages/products.php">Our Waters</a></li>
                <li class="nav-item"><a class="nav-link" href="../pages/impact.php">Our Impact</a></li>
                <li class="nav-item"><a class="nav-link" href="../pages/about.php">Mission</a></li>
                <li class="nav-item"><a class="nav-link" href="profile.php"><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?></a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="impact-banner">
    <i class="fas fa-seedling"></i> Every bottle supports Education & Medical Care in Goroka <i class="fas fa-heart text-danger"></i>
</div>

<div class="container">
    <!-- Profile Header -->
    <div class="profile-header">
        <img src="<?php echo getProfilePhoto($user['profile_photo'] ?? null); ?>" class="profile-avatar mb-3" alt="Profile Photo">
        <h2 class="text-white mb-1"><?php echo htmlspecialchars($user['full_name']); ?></h2>
        <p class="text-white-50 mb-3"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($user['email']); ?></p>
        <a href="edit-profile.php" class="btn btn-edit"><i class="fas fa-edit"></i> Edit Profile</a>
    </div>
    
    <!-- Stats Row -->
    <div class="row mt-4">
        <div class="col-md-3 mb-3"><div class="stat-card"><div class="stat-icon">💧</div><div class="stat-number"><?php echo number_format($bottles['total_bottles'] ?? 0); ?></div><div class="text-muted">Bottles Purchased</div></div></div>
        <div class="col-md-3 mb-3"><div class="stat-card"><div class="stat-icon">🌱</div><div class="stat-number text-success">K<?php echo number_format($impact['total_education'] ?? 0, 2); ?></div><div class="text-muted">Education Fund</div></div></div>
        <div class="col-md-3 mb-3"><div class="stat-card"><div class="stat-icon">🏥</div><div class="stat-number text-danger">K<?php echo number_format($impact['total_medical'] ?? 0, 2); ?></div><div class="text-muted">Medical Support</div></div></div>
        <div class="col-md-3 mb-3"><div class="stat-card"><div class="stat-icon">📦</div><div class="stat-number"><?php echo number_format($impact['total_orders'] ?? 0); ?></div><div class="text-muted">Total Orders</div></div></div>
    </div>
    
    <!-- Personal Information -->
    <div class="section-card">
        <h4 class="section-title"><i class="fas fa-user-circle"></i> Personal Information</h4>
        <div class="row mt-3">
            <div class="col-md-6">
                <div class="info-row"><span class="info-label"><i class="fas fa-user"></i> Full Name:</span><span class="info-value"><?php echo htmlspecialchars($user['full_name']); ?></span></div>
                <div class="info-row"><span class="info-label"><i class="fas fa-venus-mars"></i> Gender:</span><span class="info-value"><?php echo htmlspecialchars($user['gender']); ?></span></div>
                <div class="info-row"><span class="info-label"><i class="fas fa-phone"></i> Contact:</span><span class="info-value"><?php echo htmlspecialchars($user['contact']); ?></span></div>
            </div>
            <div class="col-md-6">
                <div class="info-row"><span class="info-label"><i class="fas fa-envelope"></i> Email:</span><span class="info-value"><?php echo htmlspecialchars($user['email']); ?></span></div>
                <div class="info-row"><span class="info-label"><i class="fas fa-map-marker-alt"></i> Address:</span><span class="info-value"><?php echo htmlspecialchars($user['address']); ?></span></div>
                <div class="info-row"><span class="info-label"><i class="fas fa-calendar"></i> Member Since:</span><span class="info-value"><?php echo date('F d, Y', strtotime($user['reg_date'])); ?></span></div>
            </div>
        </div>
    </div>
    
    <!-- My Reviews -->
    <div class="section-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <h4 class="section-title mb-3 mb-md-0"><i class="fas fa-star"></i> My Reviews</h4>
        </div>
        
        <?php if(mysqli_num_rows($reviews_result) > 0): ?>
            <div class="mt-3">
                <?php while($review = mysqli_fetch_assoc($reviews_result)): ?>
                    <div class="review-item">
                        <div class="d-flex justify-content-between align-items-start flex-wrap">
                            <div>
                                <h6 class="mb-1"><?php echo htmlspecialchars($review['product_name']); ?> (<?php echo $review['capacity']; ?>)</h6>
                                <div class="rating-stars">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <?php if($i <= $review['rating']): ?>
                                            <i class="fas fa-star"></i>
                                        <?php else: ?>
                                            <i class="far fa-star"></i>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                </div>
                                <p class="mb-1"><?php echo htmlspecialchars($review['comment']); ?></p>
                                <small class="text-muted"><i class="fas fa-calendar-alt"></i> <?php echo date('F d, Y', strtotime($review['date_posted'])); ?></small>
                            </div>
                            <div class="mt-2 mt-sm-0">
                                <a href="../reviews/edit-review.php?id=<?php echo $review['review_id']; ?>" class="btn btn-sm btn-outline-secondary me-1"><i class="fas fa-edit"></i></a>
                                <a href="../reviews/delete-review.php?id=<?php echo $review['review_id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this review?')"><i class="fas fa-trash"></i></a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-4">
                <i class="fas fa-star fa-3x text-muted mb-3"></i>
                <p class="text-muted">You haven't written any reviews yet.</p>
                <a href="../pages/products.php" class="btn btn-primary btn-sm">
                    <i class="fas fa-shopping-bag"></i> Browse Products & Write a Review
                </a>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Impact Message -->
    <div class="text-center mt-3">
        <p class="text-muted small"><i class="fas fa-heart text-danger"></i> Thank you for being part of our mission to bring hope to Goroka District.</p>
    </div>
</div>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4"><h5 class="text-white">New Dawn Springs</h5><p class="text-white-50">Pure spring water from the Goroka Highlands. Every drop brings hope to Aratiufa and beyond.</p></div>
            <div class="col-md-3 mb-4"><h5 class="text-white">Quick Links</h5><ul class="list-unstyled"><li><a href="../index.php">Home</a></li><li><a href="../pages/products.php">Our Waters</a></li><li><a href="../pages/impact.php">Our Impact</a></li><li><a href="../pages/about.php">Our Mission</a></li></ul></div>
            <div class="col-md-5 mb-4"><h5 class="text-white">Our Promise</h5><p class="text-white-50">"When parents have income and children stay in school, a new dawn truly begins."</p><p class="text-white-50">"No mother should die because she couldn't afford treatment."</p></div>
        </div>
        <hr class="bg-white-50">
        <div class="text-center text-white-50"><small>&copy; 2025 New Dawn Springs. All rights reserved.</small></div>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>