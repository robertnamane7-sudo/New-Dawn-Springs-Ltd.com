<?php
// =====================================================
// NEW DAWN SPRINGS - SESSION MANAGEMENT
// =====================================================

// Start session if not already started
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set session timeout to 2 hours
ini_set('session.gc_maxlifetime', 7200);

// Regenerate session ID periodically to prevent fixation
if(!isset($_SESSION['last_regeneration'])) {
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
} elseif(time() - $_SESSION['last_regeneration'] > 1800) {
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}

// Session timeout check
if(isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 7200)) {
    // Session expired
    session_unset();
    session_destroy();
    session_start();
}
$_SESSION['last_activity'] = time();

// Function to set user session
function setUserSession($user_id, $full_name, $email, $role = 'user') {
    $_SESSION['user_id'] = $user_id;
    $_SESSION['full_name'] = $full_name;
    $_SESSION['user_email'] = $email;
    $_SESSION['user_role'] = $role;
    $_SESSION['logged_in'] = true;
    $_SESSION['login_time'] = time();
}

// Function to set admin session
function setAdminSession($username) {
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_username'] = $username;
    $_SESSION['admin_login_time'] = time();
}

// Function to destroy user session
function destroyUserSession() {
    unset($_SESSION['user_id']);
    unset($_SESSION['full_name']);
    unset($_SESSION['user_email']);
    unset($_SESSION['user_role']);
    unset($_SESSION['logged_in']);
    unset($_SESSION['login_time']);
}

// Function to destroy admin session
function destroyAdminSession() {
    unset($_SESSION['admin_logged_in']);
    unset($_SESSION['admin_username']);
    unset($_SESSION['admin_login_time']);
}

// Function to destroy all sessions
function destroyAllSessions() {
    $_SESSION = array();
    if(ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}
?>