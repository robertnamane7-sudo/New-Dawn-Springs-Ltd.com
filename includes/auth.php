<?php
// =====================================================
// NEW DAWN SPRINGS - AUTHENTICATION CHECKS
// =====================================================

require_once __DIR__ . '/session.php';
require_once __DIR__ . '/config.php';

// ===== USER AUTHENTICATION =====
function loginUser($email, $password) {
    global $conn;
    
    $email = sanitize($email);
    $query = "SELECT * FROM users WHERE email = '$email' AND status = 'active'";
    $result = mysqli_query($conn, $query);
    
    if(mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        if(password_verify($password, $user['password'])) {
            setUserSession($user['user_id'], $user['full_name'], $user['email'], $user['role']);
            logActivity($user['user_id'], 'User logged in');
            return true;
        }
    }
    return false;
}

function registerUser($full_name, $email, $phone, $location, $password) {
    global $conn;
    
    // Check if email already exists
    $check_query = "SELECT user_id FROM users WHERE email = '$email'";
    $check_result = mysqli_query($conn, $check_query);
    if(mysqli_num_rows($check_result) > 0) {
        return ['success' => false, 'message' => 'Email already registered'];
    }
    
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $created_at = date('Y-m-d H:i:s');
    $status = 'active';
    $role = 'user';
    
    $query = "INSERT INTO users (full_name, email, phone, location, password, role, status, created_at) 
              VALUES ('$full_name', '$email', '$phone', '$location', '$hashed_password', '$role', '$status', '$created_at')";
    
    if(mysqli_query($conn, $query)) {
        $user_id = mysqli_insert_id($conn);
        setUserSession($user_id, $full_name, $email, $role);
        logActivity($user_id, 'User registered');
        return ['success' => true, 'message' => 'Registration successful'];
    }
    
    return ['success' => false, 'message' => 'Registration failed. Please try again.'];
}

// ===== ADMIN AUTHENTICATION =====
function loginAdmin($username, $password) {
    // For now, hardcoded admin check
    // In production, store admin credentials in database with hashed password
    if($username === 'admin' && $password === 'newdawn2024') {
        setAdminSession($username);
        return true;
    }
    return false;
}

// ===== PROTECTED PAGE CHECKS =====
function requireLogin() {
    if(!isLoggedIn()) {
        redirectWithMessage('../user/login.php', 'Please login to access this page', 'warning');
        exit();
    }
}

function requireAdmin() {
    if(!isAdmin()) {
        redirectWithMessage('../admin/login.php', 'Admin access required', 'danger');
        exit();
    }
}

function requireGuest() {
    if(isLoggedIn()) {
        redirect('../index.php');
        exit();
    }
}

// ===== PASSWORD RESET FUNCTIONS =====
function generatePasswordResetToken($email) {
    global $conn;
    $token = bin2hex(random_bytes(32));
    $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
    
    $query = "UPDATE users SET reset_token = '$token', reset_expires = '$expires' WHERE email = '$email'";
    if(mysqli_query($conn, $query) && mysqli_affected_rows($conn) > 0) {
        return $token;
    }
    return false;
}

function verifyResetToken($token) {
    global $conn;
    $now = date('Y-m-d H:i:s');
    $query = "SELECT user_id FROM users WHERE reset_token = '$token' AND reset_expires > '$now'";
    $result = mysqli_query($conn, $query);
    return mysqli_num_rows($result) == 1;
}

function resetPassword($token, $new_password) {
    global $conn;
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $query = "UPDATE users SET password = '$hashed_password', reset_token = NULL, reset_expires = NULL 
              WHERE reset_token = '$token'";
    return mysqli_query($conn, $query);
}

// ===== SESSION VALIDITY =====
function validateUserSession() {
    if(isLoggedIn()) {
        // Check if session is still valid (optional: check user still exists in DB)
        global $conn;
        $user_id = $_SESSION['user_id'];
        $query = "SELECT status FROM users WHERE user_id = $user_id";
        $result = mysqli_query($conn, $query);
        
        if($row = mysqli_fetch_assoc($result)) {
            if($row['status'] !== 'active') {
                destroyUserSession();
                redirectWithMessage('../user/login.php', 'Your account has been deactivated', 'danger');
            }
        } else {
            destroyUserSession();
            redirectWithMessage('../user/login.php', 'Session expired. Please login again', 'warning');
        }
    }
}

// Call this on every protected page
function checkAuth() {
    validateUserSession();
}
?>