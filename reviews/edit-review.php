<?php
// =====================================================
// NEW DAWN SPRINGS - EDIT REVIEW (FINAL)
// =====================================================

session_start();

// Database connection
$conn = mysqli_connect('localhost', 'root', '', 'new_dawn_springs');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../user/login.php");
    exit();
}

$review_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($review_id <= 0) {
    header("Location: ../user/profile.php");
    exit();
}

// Fetch review
$sql = "SELECT r.*, p.product_name, p.product_id 
        FROM reviews r 
        JOIN products p ON r.product_id = p.product_id 
        WHERE r.review_id = '$review_id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    header("Location: ../user/profile.php");
    exit();
}

$review = mysqli_fetch_assoc($result);

// Check if user owns this review
if ($review['user_id'] != $_SESSION['user_id']) {
    $_SESSION['error'] = "You can only edit your own reviews";
    header("Location: ../user/profile.php");
    exit();
}

// Process update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
    $comment = trim($_POST['comment']);
    
    $errors = [];
    
    if ($rating < 1 || $rating > 5) {
        $errors[] = "Please select a rating";
    }
    
    if (empty($comment)) {
        $errors[] = "Please write a review comment";
    }
    
    if (empty($errors)) {
        $comment_escaped = mysqli_real_escape_string($conn, $comment);
        $update_sql = "UPDATE reviews SET rating = '$rating', comment = '$comment_escaped', last_updated = NOW() 
                       WHERE review_id = '$review_id'";
        
        if (mysqli_query($conn, $update_sql)) {
            header("Location: ../pages/product-detail.php?id=" . $review['product_id'] . "&review=updated");
            exit();
        }
    }
}

$page_title = 'Edit Review';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Review - New Dawn Springs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%); }
        .navbar { background-color: white !important; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 15px 0; }
        .navbar-brand img { height: 60px; }
        .impact-banner { background: linear-gradient(90deg, #2C5F8A, #E76F51); color: white; text-align: center; padding: 8px; font-size: 14px; }
        .review-card { border: none; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); margin: 40px 0; }
        .btn-update { background-color: #2C5F8A; border: none; border-radius: 25px; padding: 12px; }
        .btn-update:hover { background-color: #1e4463; transform: translateY(-2px); }
        .rating-star { cursor: pointer; font-size: 24px; color: #ddd; transition: color 0.2s; }
        .rating-star.selected, .rating-star:hover { color: #F4A261; }
        footer { background-color: #1a2b3c; color: white; margin-top: 60px; padding: 40px 0 20px; }
        footer a { color: rgba(255,255,255,0.7); text-decoration: none; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white">
    <div class="container">
        <a class="navbar-brand" href="../index.php"><img src="../assets/images/logo/logo.png" alt="New Dawn Springs"><span class="fw-bold text-dark ms-2">New Dawn Springs</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="../pages/products.php">Our Waters</a></li>
                <li class="nav-item"><a class="nav-link" href="../pages/impact.php">Our Impact</a></li>
                <li class="nav-item"><a class="nav-link" href="../pages/about.php">Mission</a></li>
                <li class="nav-item"><a class="nav-link" href="profile.php"><i class="fas fa-user-circle"></i> <?php echo $_SESSION['user_name']; ?></a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="impact-banner"><i class="fas fa-seedling"></i> Every bottle supports Education & Medical Care in Goroka <i class="fas fa-heart text-danger"></i></div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="review-card card">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0">Edit Your Review</h4>
                    <p class="mb-0">for <?php echo htmlspecialchars($review['product_name']); ?></p>
                </div>
                <div class="card-body p-4">
                    
                    <?php if(!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach($errors as $error): ?>
                                <div><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-4 text-center">
                            <label class="form-label fw-bold d-block mb-2">Your Rating</label>
                            <div class="rating-container">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <i class="rating-star far fa-star" data-value="<?php echo $i; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <input type="hidden" name="rating" id="rating" value="<?php echo $review['rating']; ?>" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Your Review</label>
                            <textarea name="comment" class="form-control" rows="5" required><?php echo htmlspecialchars($review['comment']); ?></textarea>
                        </div>
                        
                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-primary btn-update flex-grow-1">Update Review</button>
                            <a href="../pages/product-detail.php?id=<?php echo $review['product_id']; ?>" class="btn btn-secondary flex-grow-1">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<footer>
    <div class="container"><div class="row"><div class="col-md-4 mb-4"><h5 class="text-white">New Dawn Springs</h5><p class="text-white-50">Pure spring water from the Goroka Highlands.</p></div><div class="col-md-3 mb-4"><h5 class="text-white">Quick Links</h5><ul class="list-unstyled"><li><a href="../index.php">Home</a></li><li><a href="../pages/products.php">Our Waters</a></li><li><a href="../pages/impact.php">Our Impact</a></li><li><a href="../pages/about.php">Our Mission</a></li></ul></div><div class="col-md-5 mb-4"><h5 class="text-white">Our Promise</h5><p class="text-white-50">"When parents have income and children stay in school, a new dawn truly begins."</p><p class="text-white-50">"No mother should die because she couldn't afford treatment."</p></div></div><hr><div class="text-center text-white-50"><small>&copy; 2025 New Dawn Springs. All rights reserved.</small></div></div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function() {
    let selectedRating = <?php echo $review['rating']; ?>;
    
    // Initialize stars
    function updateStars(rating) {
        $('.rating-star').each(function() {
            let value = $(this).data('value');
            if (value <= rating) {
                $(this).removeClass('far').addClass('fas');
            } else {
                $(this).removeClass('fas').addClass('far');
            }
        });
    }
    
    updateStars(selectedRating);
    
    $('.rating-star').click(function() {
        selectedRating = $(this).data('value');
        $('#rating').val(selectedRating);
        updateStars(selectedRating);
    });
    
    $('.rating-star').hover(
        function() { updateStars($(this).data('value')); },
        function() { updateStars(selectedRating); }
    );
});
</script>
</body>
</html>