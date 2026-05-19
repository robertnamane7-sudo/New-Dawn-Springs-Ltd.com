<?php
// =====================================================
// NEW DAWN SPRINGS - EDIT PROFILE WITH PHOTO UPLOAD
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
$success = '';
$error = '';

// Fetch current user data
$sql = "SELECT * FROM users WHERE user_id = '$user_id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

// Process update form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $full_name = trim($_POST['full_name']);
    $gender = $_POST['gender'];
    $address = trim($_POST['address']);
    $contact = trim($_POST['contact']);
    $email = trim($_POST['email']);
    
    $errors = [];
    
    // Validation
    if (empty($full_name)) $errors[] = "Full name is required";
    if (empty($gender)) $errors[] = "Gender is required";
    if (empty($address)) $errors[] = "Address is required";
    if (empty($contact)) $errors[] = "Contact number is required";
    if (empty($email)) $errors[] = "Email is required";
    
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (!empty($contact) && !preg_match('/^[0-9]{7,8}$/', $contact)) {
        $errors[] = "Contact number must be 7-8 digits";
    }
    
    // Check if email already exists for another user
    if (empty($errors)) {
        $email_escaped = mysqli_real_escape_string($conn, $email);
        $check_sql = "SELECT user_id FROM users WHERE email = '$email_escaped' AND user_id != '$user_id'";
        $check_result = mysqli_query($conn, $check_sql);
        
        if (mysqli_num_rows($check_result) > 0) {
            $errors[] = "Email already in use by another account";
        }
    }
    
    // Handle profile photo upload
    $profile_photo = $user['profile_photo']; // Keep existing by default
    
    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['profile_photo']['name'];
        $fileext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $filesize = $_FILES['profile_photo']['size'];
        
        // Validate file
        if (!in_array($fileext, $allowed)) {
            $errors[] = "Only JPG, PNG, GIF, and WEBP images are allowed";
        }
        
        if ($filesize > 2 * 1024 * 1024) { // 2MB limit
            $errors[] = "File size must be less than 2MB";
        }
        
        if (empty($errors)) {
            // Generate unique filename
            $new_filename = "user_" . $user_id . "_" . time() . "." . $fileext;
            $upload_path = "../assets/uploads/profiles/" . $new_filename;
            
            // Delete old photo if exists
            if ($user['profile_photo'] && file_exists("../" . $user['profile_photo'])) {
                unlink("../" . $user['profile_photo']);
            }
            
            // Upload new photo
            if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $upload_path)) {
                $profile_photo = "assets/uploads/profiles/" . $new_filename;
            } else {
                $errors[] = "Failed to upload image. Check folder permissions.";
            }
        }
    }
    
    // Update if no errors
    if (empty($errors)) {
        $full_name_escaped = mysqli_real_escape_string($conn, $full_name);
        $address_escaped = mysqli_real_escape_string($conn, $address);
        $contact_escaped = mysqli_real_escape_string($conn, $contact);
        $profile_photo_escaped = mysqli_real_escape_string($conn, $profile_photo);
        
        $update_sql = "UPDATE users SET 
                       full_name = '$full_name_escaped',
                       gender = '$gender',
                       address = '$address_escaped',
                       contact = '$contact_escaped',
                       email = '$email_escaped',
                       profile_photo = '$profile_photo_escaped'
                       WHERE user_id = '$user_id'";
        
        if (mysqli_query($conn, $update_sql)) {
            $_SESSION['user_name'] = $full_name;
            $success = "Profile updated successfully!";
            
            // Refresh user data
            $result = mysqli_query($conn, "SELECT * FROM users WHERE user_id = '$user_id'");
            $user = mysqli_fetch_assoc($result);
        } else {
            $error = "Update failed: " . mysqli_error($conn);
        }
    } else {
        $error = implode("<br>", $errors);
    }
}

// Function to get profile photo or default avatar
function getProfilePhoto($photo) {
    if ($photo && file_exists("../" . $photo)) {
        return "../" . $photo;
    }
    return "https://ui-avatars.com/api/?background=2C5F8A&color=fff&size=120&name=" . urlencode($_SESSION['user_name'] ?? 'User');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - New Dawn Springs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
            min-height: 100vh;
        }
        
        .navbar {
            background-color: white !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 15px 0;
        }
        
        .navbar-brand img {
            height: 60px;
        }
        
        .nav-link {
            font-weight: 500;
            color: #333 !important;
        }
        
        .nav-link:hover {
            color: #2C5F8A !important;
        }
        
        .impact-banner {
            background: linear-gradient(90deg, #2C5F8A, #E76F51);
            color: white;
            text-align: center;
            padding: 8px;
            font-size: 14px;
        }
        
        .profile-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin: 40px 0;
        }
        
        .card-header-custom {
            background: linear-gradient(135deg, #2C5F8A, #1e4463);
            color: white;
            padding: 25px;
            border-radius: 16px 16px 0 0;
        }
        
        .profile-photo-container {
            position: relative;
            display: inline-block;
            cursor: pointer;
        }
        
        .profile-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            transition: all 0.3s;
        }
        
        .profile-photo:hover {
            opacity: 0.8;
            transform: scale(1.02);
        }
        
        .photo-overlay {
            position: absolute;
            bottom: 5px;
            right: 5px;
            background: #2C5F8A;
            border-radius: 50%;
            padding: 8px;
            color: white;
            font-size: 12px;
            border: 2px solid white;
        }
        
        .btn-update {
            background-color: #2C5F8A;
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 25px;
            transition: all 0.3s;
        }
        
        .btn-update:hover {
            background-color: #1e4463;
            transform: translateY(-2px);
        }
        
        .btn-cancel {
            background-color: #6c757d;
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 25px;
            transition: all 0.3s;
        }
        
        .btn-cancel:hover {
            background-color: #5a6268;
        }
        
        .form-control {
            border-radius: 10px;
            padding: 10px 12px;
            border: 1px solid #ddd;
        }
        
        .form-control:focus {
            border-color: #2C5F8A;
            box-shadow: 0 0 0 0.2rem rgba(44, 95, 138, 0.25);
        }
        
        footer {
            background-color: #1a2b3c;
            color: white;
            margin-top: 60px;
            padding: 40px 0 20px;
        }
        
        footer a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
        }
        
        footer a:hover {
            color: #F4A261;
        }
        
        .image-preview {
            margin-top: 10px;
            display: none;
        }
        
        .image-preview img {
            max-width: 100px;
            border-radius: 10px;
        }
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
                <li class="nav-item"><a class="nav-link" href="profile.php">
                    <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                </a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="impact-banner">
    <i class="fas fa-seedling"></i> Every bottle supports Education & Medical Care in Goroka <i class="fas fa-heart text-danger"></i>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="profile-card">
                <div class="card-header-custom">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-user-edit fa-3x me-3"></i>
                        <div>
                            <h3 class="mb-0">Edit Profile</h3>
                            <p class="mb-0">Update your personal information and photo</p>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    
                    <?php if($success): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" enctype="multipart/form-data">
                        <!-- Profile Photo Section -->
                        <div class="text-center mb-4">
                            <label for="profile_photo_input" class="profile-photo-container" style="cursor: pointer;">
                                <img src="<?php echo getProfilePhoto($user['profile_photo'] ?? null); ?>" 
                                     class="profile-photo" 
                                     id="profilePhotoPreview"
                                     alt="Profile Photo">
                                <div class="photo-overlay">
                                    <i class="fas fa-camera"></i>
                                </div>
                            </label>
                            <input type="file" name="profile_photo" id="profile_photo_input" accept="image/*" style="display: none;">
                            <p class="text-muted small mt-2">Click photo to upload (Max 2MB)</p>
                        </div>
                        
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">Full Name *</label>
                                <input type="text" name="full_name" class="form-control" 
                                       value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">Gender *</label>
                                <div class="d-flex gap-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="gender" value="Male" 
                                               <?php echo ($user['gender'] == 'Male') ? 'checked' : ''; ?> required>
                                        <label class="form-check-label">Male</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="gender" value="Female"
                                               <?php echo ($user['gender'] == 'Female') ? 'checked' : ''; ?>>
                                        <label class="form-check-label">Female</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="gender" value="Other"
                                               <?php echo ($user['gender'] == 'Other') ? 'checked' : ''; ?>>
                                        <label class="form-check-label">Other</label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">Address *</label>
                                <textarea name="address" class="form-control" rows="2" required><?php echo htmlspecialchars($user['address']); ?></textarea>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Contact Number *</label>
                                <input type="tel" name="contact" class="form-control" 
                                       value="<?php echo htmlspecialchars($user['contact']); ?>" required>
                                <small class="text-muted">7-8 digits only</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Email *</label>
                                <input type="email" name="email" class="form-control" 
                                       value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-3 mt-4">
                            <button type="submit" class="btn btn-primary btn-update flex-grow-1">
                                <i class="fas fa-save"></i> Save Changes
                            </button>
                            <a href="profile.php" class="btn btn-secondary btn-cancel flex-grow-1">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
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
                    <li><a href="../pages/products.php">Our Waters</a></li>
                    <li><a href="../pages/impact.php">Our Impact</a></li>
                    <li><a href="../pages/about.php">Our Mission</a></li>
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
    // Preview image before upload
    document.getElementById('profile_photo_input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('profilePhotoPreview').src = event.target.result;
            }
            reader.readAsDataURL(file);
        }
    });
    
    // Trigger file input when clicking on photo
    document.querySelector('.profile-photo-container').addEventListener('click', function() {
        document.getElementById('profile_photo_input').click();
    });
</script>
</body>
</html>