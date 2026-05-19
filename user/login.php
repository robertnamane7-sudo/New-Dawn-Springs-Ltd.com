<?php
// =====================================================
// NEW DAWN SPRINGS - LOGIN PAGE (HOMEPAGE STYLE)
// =====================================================

session_start();

// Database connection
$conn = mysqli_connect('localhost', 'root', '', 'new_dawn_springs');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$error = '';
$success = '';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

// Process login form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password";
    } else {
        $email = mysqli_real_escape_string($conn, $email);
        
        $sql = "SELECT user_id, full_name, email, password FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $sql);
        
        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);
            
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email'] = $user['email'];
                
                if (!isset($_SESSION['cart'])) {
                    $_SESSION['cart'] = [];
                    $_SESSION['cart_count'] = 0;
                }
                
                header("Location: profile.php");
                exit();
            } else {
                $error = "Invalid email or password";
            }
        } else {
            $error = "Invalid email or password";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - New Dawn Springs</title>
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
        
        /* Navbar matching homepage */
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
        
        .btn-join {
            background-color: #2C5F8A;
            border-radius: 25px;
            color: white !important;
            padding: 8px 20px !important;
        }
        
        .btn-join:hover {
            background-color: #1e4463;
            transform: translateY(-2px);
        }
        
        /* Impact banner */
        .impact-banner {
            background: linear-gradient(90deg, #2C5F8A, #E76F51);
            color: white;
            text-align: center;
            padding: 8px;
            font-size: 14px;
        }
        
        /* Login Card */
        .login-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-top: 40px;
            margin-bottom: 40px;
        }
        
        .card-header-custom {
            background: linear-gradient(135deg, #2C5F8A, #1e4463);
            color: white;
            text-align: center;
            padding: 30px;
            border-radius: 16px 16px 0 0;
        }
        
        .btn-login {
            background-color: #2C5F8A;
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 25px;
            transition: all 0.3s;
        }
        
        .btn-login:hover {
            background-color: #1e4463;
            transform: translateY(-2px);
        }
        
        .form-control {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #ddd;
        }
        
        .form-control:focus {
            border-color: #2C5F8A;
            box-shadow: 0 0 0 0.2rem rgba(44, 95, 138, 0.25);
        }
        
        /* Footer matching homepage */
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

<!-- Navbar (Same as homepage) -->
<nav class="navbar navbar-expand-lg navbar-light bg-white">
    <div class="container">
        <a class="navbar-brand" href="../index.php">
           <img src="../assets/images/logo/logo.png" alt="New Dawn Springs" style="height: 60px;">            <span class="fw-bold text-dark ms-2">New Dawn Springs</span>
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
                <li class="nav-item"><a class="nav-link" href="register.php" class="btn-join">Join Us</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Impact Banner -->
<div class="impact-banner">
    <i class="fas fa-seedling"></i> Every bottle supports Education & Medical Care in Goroka <i class="fas fa-heart text-danger"></i>
</div>

<!-- Login Content -->
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="login-card">
                <div class="card-header-custom">
<img src="../assets/images/logo/logo.png" alt="New Dawn Springs" height="90" class="mb-3">                  <h3 class="mb-0">Welcome Back</h3>
                    <p class="mb-0 mt-2">Login to continue your impact journey</p>
                </div>
                <div class="card-body p-4">
                    
                    <?php if($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if(isset($_GET['registered']) && $_GET['registered'] == 1): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> Registration successful! Please login.
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                <i class="fas fa-envelope"></i> Email Address
                            </label>
                            <input type="email" name="email" class="form-control" placeholder="Enter your email" required autofocus>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fas fa-lock"></i> Password
                            </label>
                            <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-login w-100">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <p class="mb-0">Don't have an account? 
                            <a href="register.php" class="text-decoration-none fw-bold" style="color: #2C5F8A;">Register here</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer (Same as homepage) -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <img src="../assets/images/logo/logo-white.png" alt="New Dawn Springs" height="40" class="mb-3" onerror="this.style.display='none'">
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