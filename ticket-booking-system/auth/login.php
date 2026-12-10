<?php
/**
 * Login Page
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: ' . SITE_URL . '/admin/index.php');
    } else {
        header('Location: ' . SITE_URL . '/user/dashboard.php');
    }
    exit();
}

$pageTitle = 'Login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | <?php echo SITE_NAME; ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Stylesheets -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/auth.css">
</head>
<body class="auth-body-container">
    <div class="auth-page">
        <!-- Flash Container -->
        <div class="flash-container">
            <?php displayFlashMessages(); ?>
        </div>

        <div class="auth-container animate-fadeIn">
            <!-- Left Side - Illustration -->
            <div class="auth-illustration">
                <div class="auth-illustration-content">
                    <i class="fas fa-ticket-alt auth-icon"></i>
                    <h2>Welcome Back!</h2>
                    <p>Access your dashboard, browse events, and manage your booked tickets with ease.</p>
                </div>
            </div>

            <!-- Right Side - Form -->
            <div class="auth-form-wrapper">
                <div class="auth-form-header">
                    <a href="<?php echo SITE_URL; ?>" class="nav-logo">
                        <i class="fas fa-ticket-alt"></i>
                        <span>Ticket<strong>Book</strong></span>
                    </a>
                    <h1>Sign In</h1>
                    <p>Please enter your credentials to login.</p>
                </div>

                <form action="auth_handler.php" method="POST" id="loginForm" class="auth-form">
                    <?php echo csrfField(); ?>
                    <input type="hidden" name="action" value="login">

                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="form-icon-input">
                            <i class="fas fa-envelope"></i>
                            <input type="email" name="email" id="email" class="form-control" placeholder="name@example.com" required autocomplete="email">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div class="form-icon-input">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required autocomplete="current-password">
                            <button type="button" class="toggle-password" tabindex="-1">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="form-check">
                            <input type="checkbox" name="remember_me">
                            <span>Remember me</span>
                        </label>
                        <!-- <a href="#" class="forgot-link">Forgot Password?</a> -->
                    </div>

                    <button type="submit" class="btn btn-primary auth-submit">Login</button>
                </form>

                <div class="auth-switch">
                    Don't have an account? <a href="register.php">Register here</a>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript files -->
    <script src="<?php echo SITE_URL; ?>/assets/js/validation.js"></script>
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
