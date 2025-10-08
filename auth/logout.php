<?php
/**
 * User Logout
 * Destroys the session and redirects to login page
 */

require_once __DIR__ . '/../config/config.php';

// Unset all session variables
$_SESSION = array();

// Destroy the session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Destroy remember me cookie
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/');
}

// Destroy the session
session_destroy();

// Set flash message
session_start();
set_flash_message('success', 'You have been logged out successfully.');

// Redirect to login page
redirect(SITE_URL . '/auth/login.php');
?>