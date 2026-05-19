<?php
// =====================================================
// NEW DAWN SPRINGS - REGISTER PAGE (HOMEPAGE STYLE)
// =====================================================

session_start();

// Database connection
$conn = mysqli_connect('localhost', 'root', '', 'new_dawn_springs');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$error = '';
$form_data = [];

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

// Process registration form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $full_name = trim($_POST['full_name']);
    $gender = $_POST['gender'];
    $address = trim($_POST['address']);
    $contact = trim($_POST['contact']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    $form_data = [
        'full_name' => $full_name,
        'gender' => $gender,
        'address' => $address,
        'contact' => $contact,
        'email' => $email
    ];
    
    $errors = [];
    
    if (empty($full_name)) $errors[] = "Full name is required";
    if (empty($gender)) $errors[] = "Gender is required";
    if (empty($address)) $errors[] = "Address is required";
    if (empty($contact)) $errors[] = "Contact number is required";
    if (empty($email)) $errors[] = "Email is required";
    if (empty($password)) $errors[] = "Password is required";
    
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (!empty($password) && $password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }
    
    if (!empty($password) && strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }
    
    if (!empty($contact) && !preg_match('/^[0-9]{7,8}$/', $contact)) {
        $errors[] = "Contact number must be 7-8 digits";
    }
    
    if (empty($errors)) {
        $email_escaped = mysqli_real_escape_string($conn, $email);
        $check_sql = "SELECT user_id FROM users WHERE email = '$email_escaped'";
        $check_result = mysqli_query($conn, $check_sql);
        
        if (mysqli_num_rows($check_result) > 0) {
            $errors[] = "Email already registered. Please login instead.";
        }
    }
    
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $full_name_escaped = mysqli_real_escape_string($conn, $full_name);
        $address_escaped = mysqli_real_escape_string($conn, $address);
        $contact_escaped = mysqli_real_escape_string($conn, $contact);
        
        $sql = "INSERT INTO users (full_name, gender, address, contact, email, password) 
                VALUES ('$full_name_escaped', '$gender', '$address_escaped', '$contact_escaped', '$email_escaped', '$hashed_password')";
        
        if (mysqli_query($conn, $sql)) {
            header("Location: login.php?registered=1");
            exit();
        } else {
            $error = "Registration failed. Please try again.";
        }
    } else {
        $error = implode("<br>", $errors);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - New Dawn Springs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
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
            height: 45px;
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
        
        .register-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin: 40px 0;
        }
        
        .card-header-custom {
            background: linear-gradient(135deg, #2C5F8A, #1e4463);
            color: white;
            text-align: center;
            padding: 25px;
            border-radius: 16px 16px 0 0;
        }
        
        .btn-register {
            background-color: #2C5F8A;
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 25px;
            transition: all 0.3s;
        }
        
        .btn-register:hover {
            background-color: #1e4463;
            transform: translateY(-2px);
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
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white">
    <div class="container">
        <a class="navbar-brand" href="../index.php">
         <img src="../assets/images/logo/logo.png" alt="New Dawn Springs" style="height: 60px;">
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
                <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="impact-banner">
    <i class="fas fa-seedling"></i> Every bottle supports Education & Medical Care in Goroka <i class="fas fa-heart text-danger"></i>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="register-card">
                <div class="card-header-custom">
                   <img src="../assets/images/logo/logo.png" alt="New Dawn Springs" height="90" class="mb-3">                   <h3 class="mb-0">Create Account</h3>
                    <p class="mb-0 mt-2">Join us in making a difference</p>
                </div>
                <div class="card-body p-4">
                    
                    <?php if($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">Full Name *</label>
                                <input type="text" name="full_name" class="form-control" 
                                       value="<?php echo htmlspecialchars($form_data['full_name'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">Gender *</label>
                                <div class="d-flex gap-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="gender" value="Male" 
                                               <?php echo (($form_data['gender'] ?? '') == 'Male') ? 'checked' : ''; ?> required>
                                        <label class="form-check-label">Male</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="gender" value="Female"
                                               <?php echo (($form_data['gender'] ?? '') == 'Female') ? 'checked' : ''; ?>>
                                        <label class="form-check-label">Female</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="gender" value="Other"
                                               <?php echo (($form_data['gender'] ?? '') == 'Other') ? 'checked' : ''; ?>>
                                        <label class="form-check-label">Other</label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">Address *</label>
                                <textarea name="address" class="form-control" rows="2" required><?php echo htmlspecialchars($form_data['address'] ?? ''); ?></textarea>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Contact Number *</label>
                                <input type="tel" name="contact" class="form-control" 
                                       value="<?php echo htmlspecialchars($form_data['contact'] ?? ''); ?>" required>
                                <small class="text-muted">7-8 digits only</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Email *</label>
                                <input type="email" name="email" class="form-control" 
                                       value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Password *</label>
                                <input type="password" name="password" class="form-control" required>
                                <small class="text-muted">Minimum 6 characters</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Confirm Password *</label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="alert alert-light bg-light mt-2 p-3 text-center">
                            <i class="fas fa-heart text-danger"></i>
                            <small>By registering, you join our mission: 
                            "When parents have income and children stay in school, a new dawn truly begins."</small>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-register w-100">
                            <i class="fas fa-user-plus"></i> Create Account
                        </button>
                    </form>
                    
                    <div class="text-center mt-3">
                        <p class="mb-0">Already have an account? 
                            <a href="login.php" class="text-decoration-none fw-bold" style="color: #2C5F8A;">Login here</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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
</body>
</html>