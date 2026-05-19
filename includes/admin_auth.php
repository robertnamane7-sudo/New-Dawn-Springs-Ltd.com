<?php
// ==========================================================
// ADMIN AUTHENTICATION - Must be included in all admin pages
// ==========================================================

require_once __DIR__ . '/config.php';

function isAdmin() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function requireAdmin() {
    if (!isAdmin()) {
        header("Location: " . SITE_URL . "/admin/login.php");
        exit();
    }
}

function adminLogout() {
    unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_email'], $_SESSION['user_role']);
    session_destroy();
    header("Location: " . SITE_URL . "/admin/login.php");
    exit();
}
?>