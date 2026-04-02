<?php
// auth.php - Session protection
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Checks if the user is logged in.
 * Redirects to login page if not.
 */
function checkAuth()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

/**
 * Checks if the user is an admin.
 */
function isAdmin()
{
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'ADMIN';
}

/**
 * Restricts access to admins only.
 */
function checkAdmin()
{
    checkAuth();
    if (!isAdmin()) {
        die("Access Denied: Admin only.");
    }
}
?>