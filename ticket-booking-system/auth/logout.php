<?php
/**
 * Logout Page
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

// Unset session variables
$_SESSION = array();

// Destroy session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy session
session_destroy();

// Start a new session to set flash message
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
setFlashMessage('info', 'You have been successfully logged out.');

header('Location: ' . SITE_URL . '/auth/login.php');
exit();
?>
