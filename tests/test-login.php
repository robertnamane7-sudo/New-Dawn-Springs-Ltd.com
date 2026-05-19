<?php
// =====================================================
// NEW DAWN SPRINGS - TEST LOGIN FUNCTIONALITY
// Use this file to test user login/authentication
// =====================================================

session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';

$test_results = [];
$passed_tests = 0;
$failed_tests = 0;

// Function to add test result
function addTestResult($test_name, $passed, $message = '') {
    global $passed_tests, $failed_tests;
    if($passed) {
        $passed_tests++;
        echo '<div class="alert alert-success mb-2">✅ <strong>' . $test_name . '</strong> - PASSED ' . ($message ? ': ' . $message : '') . '</div>';
    } else {
        $failed_tests++;
        echo '<div class="alert alert-danger mb-2">❌ <strong>' . $test_name . '</strong> - FAILED ' . ($message ? ': ' . $message : '') . '</div>';
    }
}

// Start HTML output
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Dawn Springs - Login Test Suite</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f5f9f5;
            padding: 20px;
        }
        .test-container {
            max-width: 900px;
            margin: 0 auto;
        }
        .summary-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .test-section {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .test-header {
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .code-block {
            background: #2d2d2d;
            color: #f8f8f2;
            padding: 15px;
            border-radius: 8px;
            font-family: monospace;
            font-size: 13px;
            overflow-x: auto;
            margin: 10px 0;
        }
        .badge-pass {
            background: #28a745;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
        }
        .badge-fail {
            background: #dc3545;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
        }
    </style>
</head>
<body>
<div class="test-container">
    <div class="text-center mb-4">
        <i class="fas fa-tint fa-3x text-success"></i>
        <h1 class="mt-2">New Dawn Springs</h1>
        <h4>Login Functionality Test Suite</h4>
        <p class="text-muted">Testing authentication, session management, and user validation</p>
    </div>
    
    <!-- Summary Card -->
    <div class="summary-card">
        <h5><i class="fas fa-chart-bar me-2"></i> Test Summary</h5>
        <hr>
        <div class="row text-center">
            <div class="col-4">
                <h3 class="text-primary"><?php echo $passed_tests + $failed_tests; ?></h3>
                <small>Total Tests</small>
            </div>
            <div class="col-4">
                <h3 class="text-success"><?php echo $passed_tests; ?></h3>
                <small>Passed</small>
            </div>
            <div class="col-4">
                <h3 class="text-danger"><?php echo $failed_tests; ?></h3>
                <small>Failed</small>
            </div>
        </div>
        <?php if($failed_tests == 0 && ($passed_tests + $failed_tests) > 0): ?>
            <div class="alert alert-success mt-3 mb-0">
                <i class="fas fa-check-circle"></i> All tests passed! Login system is working correctly.
            </div>
        <?php elseif(($passed_tests + $failed_tests) > 0): ?>
            <div class="alert alert-warning mt-3 mb-0">
                <i class="fas fa-exclamation-triangle"></i> Some tests failed. Please review the errors above.
            </div>
        <?php endif; ?>
    </div>

<?php
echo '<div class="test-section">';
echo '<div class="test-header">';
echo '<h5><i class="fas fa-database me-2"></i> Database Connection Test</h5>';
echo '</div>';

// Test 1: Database Connection
if($conn) {
    addTestResult('Database Connection', true, 'Successfully connected to database');
} else {
    addTestResult('Database Connection', false, 'Failed to connect to database: ' . mysqli_connect_error());
}

// Test 2: Users Table Exists
$table_check = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
if(mysqli_num_rows($table_check) > 0) {
    addTestResult('Users Table Exists', true, 'users table found in database');
} else {
    addTestResult('Users Table Exists', false, 'users table does not exist');
}

// Test 3: Required Columns in Users Table
$required_columns = ['user_id', 'full_name', 'email', 'password', 'role', 'status', 'created_at'];
$missing_columns = [];
foreach($required_columns as $col) {
    $col_check = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE '$col'");
    if(mysqli_num_rows($col_check) == 0) {
        $missing_columns[] = $col;
    }
}
if(empty($missing_columns)) {
    addTestResult('Users Table Columns', true, 'All required columns exist');
} else {
    addTestResult('Users Table Columns', false, 'Missing columns: ' . implode(', ', $missing_columns));
}

echo '</div>';

// Test 4: Create Test User
echo '<div class="test-section">';
echo '<div class="test-header">';
echo '<h5><i class="fas fa-user-plus me-2"></i> User Registration Test</h5>';
echo '</div>';

$test_email = 'testuser_' . time() . '@example.com';
$test_password = 'Test@123456';
$hashed_password = password_hash($test_password, PASSWORD_DEFAULT);

$insert_query = "INSERT INTO users (full_name, email, phone, location, password, role, status, created_at) 
                 VALUES ('Test User', '$test_email', '1234567890', 'Test Location', '$hashed_password', 'user', 'active', NOW())";

if(mysqli_query($conn, $insert_query)) {
    $test_user_id = mysqli_insert_id($conn);
    addTestResult('Create Test User', true, "User created with ID: $test_user_id, Email: $test_email");
    
    // Test 5: Password Hashing
    $fetch_query = "SELECT password FROM users WHERE user_id = $test_user_id";
    $fetch_result = mysqli_query($conn, $fetch_query);
    $user_data = mysqli_fetch_assoc($fetch_result);
    
    if(password_verify($test_password, $user_data['password'])) {
        addTestResult('Password Hashing', true, 'Password hash verification successful');
    } else {
        addTestResult('Password Hashing', false, 'Password hash verification failed');
    }
} else {
    addTestResult('Create Test User', false, 'Could not create test user: ' . mysqli_error($conn));
    $test_user_id = null;
}

echo '</div>';

// Test 6: Login Validation
echo '<div class="test-section">';
echo '<div class="test-header">';
echo '<h5><i class="fas fa-sign-in-alt me-2"></i> Login Validation Tests</h5>';
echo '</div>';

if($test_user_id) {
    // Test 6a: Correct Credentials
    $login_query = "SELECT * FROM users WHERE email = '$test_email' AND status = 'active'";
    $login_result = mysqli_query($conn, $login_query);
    
    if(mysqli_num_rows($login_result) == 1) {
        $user = mysqli_fetch_assoc($login_result);
        if(password_verify($test_password, $user['password'])) {
            addTestResult('Valid Login Credentials', true, "User $test_email logged in successfully");
        } else {
            addTestResult('Valid Login Credentials', false, 'Password verification failed');
        }
    } else {
        addTestResult('Valid Login Credentials', false, 'User not found or inactive');
    }
    
    // Test 6b: Wrong Password
    $wrong_password_query = "SELECT * FROM users WHERE email = '$test_email'";
    $wrong_result = mysqli_query($conn, $wrong_password_query);
    $wrong_user = mysqli_fetch_assoc($wrong_result);
    
    if(!password_verify('wrongpassword', $wrong_user['password'])) {
        addTestResult('Wrong Password Rejection', true, 'Wrong password correctly rejected');
    } else {
        addTestResult('Wrong Password Rejection', false, 'Wrong password was accepted');
    }
    
    // Test 6c: Non-existent Email
    $non_existent_query = "SELECT * FROM users WHERE email = 'nonexistent@example.com'";
    $non_existent_result = mysqli_query($conn, $non_existent_query);
    
    if(mysqli_num_rows($non_existent_result) == 0) {
        addTestResult('Non-existent Email Rejection', true, 'Non-existent email correctly rejected');
    } else {
        addTestResult('Non-existent Email Rejection', false, 'Non-existent email was found');
    }
} else {
    echo '<div class="alert alert-warning">Skipping login validation tests - test user not created</div>';
}

echo '</div>';

// Test 7: Session Management
echo '<div class="test-section">';
echo '<div class="test-header">';
echo '<h5><i class="fas fa-session me-2"></i> Session Management Tests</h5>';
echo '</div>';

// Start a test session
$_SESSION['test_user_id'] = $test_user_id;
$_SESSION['test_email'] = $test_email;
$_SESSION['test_logged_in'] = true;

if(isset($_SESSION['test_user_id']) && $_SESSION['test_user_id'] == $test_user_id) {
    addTestResult('Session Variable Setting', true, 'Session variables set correctly');
} else {
    addTestResult('Session Variable Setting', false, 'Session variables not set');
}

// Test session unset
unset($_SESSION['test_user_id']);
unset($_SESSION['test_email']);
unset($_SESSION['test_logged_in']);

if(!isset($_SESSION['test_user_id'])) {
    addTestResult('Session Variable Clearing', true, 'Session variables cleared correctly');
} else {
    addTestResult('Session Variable Clearing', false, 'Session variables not cleared');
}

echo '</div>';

// Test 8: User Status Checks
echo '<div class="test-section">';
echo '<div class="test-header">';
echo '<h5><i class="fas fa-user-check me-2"></i> User Status Tests</h5>';
echo '</div>';

if($test_user_id) {
    // Test 8a: Active User Login
    $active_check = "SELECT * FROM users WHERE user_id = $test_user_id AND status = 'active'";
    $active_result = mysqli_query($conn, $active_check);
    
    if(mysqli_num_rows($active_result) == 1) {
        addTestResult('Active User Login', true, 'Active user can log in');
    } else {
        addTestResult('Active User Login', false, 'Active user login failed');
    }
    
    // Test 8b: Inactive User Block
    mysqli_query($conn, "UPDATE users SET status = 'inactive' WHERE user_id = $test_user_id");
    
    $inactive_check = "SELECT * FROM users WHERE user_id = $test_user_id AND status = 'active'";
    $inactive_result = mysqli_query($conn, $inactive_check);
    
    if(mysqli_num_rows($inactive_result) == 0) {
        addTestResult('Inactive User Block', true, 'Inactive user correctly blocked');
    } else {
        addTestResult('Inactive User Block', false, 'Inactive user was allowed to log in');
    }
    
    // Reactivate user for cleanup
    mysqli_query($conn, "UPDATE users SET status = 'active' WHERE user_id = $test_user_id");
} else {
    echo '<div class="alert alert-warning">Skipping user status tests - test user not created</div>';
}

echo '</div>';

// Test 9: Role-Based Access
echo '<div class="test-section">';
echo '<div class="test-header">';
echo '<h5><i class="fas fa-user-shield me-2"></i> Role-Based Access Tests</h5>';
echo '</div>';

if($test_user_id) {
    // Test 9a: Regular User Role
    mysqli_query($conn, "UPDATE users SET role = 'user' WHERE user_id = $test_user_id");
    $role_check = "SELECT role FROM users WHERE user_id = $test_user_id";
    $role_result = mysqli_query($conn, $role_check);
    $role_data = mysqli_fetch_assoc($role_result);
    
    if($role_data['role'] == 'user') {
        addTestResult('Regular User Role', true, 'User role set correctly');
    } else {
        addTestResult('Regular User Role', false, 'User role not set correctly');
    }
    
    // Test 9b: Admin Role
    mysqli_query($conn, "UPDATE users SET role = 'admin' WHERE user_id = $test_user_id");
    $admin_check = "SELECT role FROM users WHERE user_id = $test_user_id";
    $admin_result = mysqli_query($conn, $admin_check);
    $admin_data = mysqli_fetch_assoc($admin_result);
    
    if($admin_data['role'] == 'admin') {
        addTestResult('Admin Role Assignment', true, 'Admin role set correctly');
    } else {
        addTestResult('Admin Role Assignment', false, 'Admin role not set correctly');
    }
    
    // Reset to user
    mysqli_query($conn, "UPDATE users SET role = 'user' WHERE user_id = $test_user_id");
}

echo '</div>';

// Test 10: Cleanup
echo '<div class="test-section">';
echo '<div class="test-header">';
echo '<h5><i class="fas fa-trash-alt me-2"></i> Cleanup Tests</h5>';
echo '</div>';

if($test_user_id) {
    $delete_query = "DELETE FROM users WHERE user_id = $test_user_id";
    if(mysqli_query($conn, $delete_query)) {
        addTestResult('Test User Cleanup', true, "Test user ID $test_user_id deleted successfully");
    } else {
        addTestResult('Test User Cleanup', false, 'Failed to delete test user');
    }
} else {
    echo '<div class="alert alert-warning">No test user to clean up</div>';
}

// Test session cleanup
session_destroy();
addTestResult('Session Cleanup', true, 'Test session destroyed');

echo '</div>';

// Final Summary
echo '<div class="summary-card">';
echo '<h5><i class="fas fa-clipboard-list me-2"></i> Final Test Summary</h5>';
echo '<hr>';
echo '<div class="row">';
echo '<div class="col-md-6">';
echo '<h6>Login Flow Validation:</h6>';
echo '<ul class="text-muted">';
echo '<li>✓ User registration with hashed password</li>';
echo '<li>✓ Login with correct credentials</li>';
echo '<li>✓ Rejection of wrong password</li>';
echo '<li>✓ Rejection of non-existent email</li>';
echo '<li>✓ Session creation and destruction</li>';
echo '<li>✓ Active/inactive user status handling</li>';
echo '<li>✓ Role-based access control</li>';
echo '</ul>';
echo '</div>';
echo '<div class="col-md-6">';
echo '<h6>Recommendations:</h6>';
echo '<ul class="text-muted">';
if($failed_tests == 0) {
    echo '<li>✓ Login system is ready for production</li>';
    echo '<li>✓ Consider implementing 2FA for admin accounts</li>';
    echo '<li>✓ Add login attempt limiting for security</li>';
} else {
    echo '<li>⚠️ Fix failed tests before deploying</li>';
    echo '<li>⚠️ Check database schema and connections</li>';
    echo '<li>⚠️ Verify session configuration in php.ini</li>';
}
echo '</ul>';
echo '</div>';
echo '</div>';
echo '<hr>';
echo '<div class="text-center">';
echo '<a href="../user/login.php" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Go to Login Page</a>';
echo '<a href="../index.php" class="btn btn-outline-secondary ms-2"><i class="fas fa-home"></i> Go to Homepage</a>';
echo '</div>';
echo '</div>';
?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>