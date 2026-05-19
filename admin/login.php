<?php
// ==========================================================
// ADMIN LOGIN - FIXED VERSION (No external dependencies)
// ==========================================================

session_start();

// Database connection
$conn = mysqli_connect('localhost', 'root', '', 'new_dawn_springs');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Redirect if already logged in as admin
if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
    header("Location: index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = "Please enter email and password";
    } else {
        // Escape email to prevent SQL injection
        $email = mysqli_real_escape_string($conn, $email);
        
        $sql = "SELECT user_id, full_name, email, password, role FROM users WHERE email = '$email' AND role = 'admin'";
        $result = mysqli_query($conn, $sql);
        
        if (mysqli_num_rows($result) == 1) {
            $admin = mysqli_fetch_assoc($result);
            
            if (password_verify($password, $admin['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $admin['user_id'];
                $_SESSION['user_name'] = $admin['full_name'];
                $_SESSION['user_email'] = $admin['email'];
                $_SESSION['user_role'] = $admin['role'];
                header("Location: index.php");
                exit();
            } else {
                $error = "Invalid credentials";
            }
        } else {
            $error = "Invalid credentials or not an admin account";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - New Dawn Springs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #2C5F8A, #1e4463);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .admin-login-card {
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            border: none;
        }
        .btn-primary {
            background-color: #2C5F8A;
            border: none;
        }
        .btn-primary:hover {
            background-color: #1e4463;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card admin-login-card">
                <div class="card-header bg-primary text-white text-center py-3 rounded-top">
                    <i class="fas fa-shield-alt fa-2x mb-2"></i>
                    <h4 class="mb-0">Admin Portal</h4>
                    <small>New Dawn Springs</small>
                </div>
                <div class="card-body p-4">
                    <?php if($error): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Login to Dashboard</button>
                    </form>
                    <div class="text-center mt-3">
                        <small class="text-muted">Default: admin@newdawnsprings.com / password123</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>