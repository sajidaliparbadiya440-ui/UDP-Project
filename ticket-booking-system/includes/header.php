<?php
/**
 * Common Header - User Pages
 * Ticket Booking System
 */

// Determine current page for active nav highlighting
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$currentDir = basename(dirname($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="TicketBook - Your one-stop destination for booking tickets to movies, concerts, sports, theater, and college events.">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | ' . SITE_NAME : SITE_NAME . ' - Book Your Experience'; ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    
    <?php if (isset($extraCSS)): ?>
        <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/<?php echo $extraCSS; ?>">
    <?php endif; ?>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="container nav-container">
            <!-- Logo -->
            <a href="<?php echo SITE_URL; ?>" class="nav-logo">
                <i class="fas fa-ticket-alt"></i>
                <span>Ticket<strong>Book</strong></span>
            </a>

            <!-- Nav Links -->
            <ul class="nav-links" id="navLinks">
                <li><a href="<?php echo SITE_URL; ?>" class="<?php echo ($currentPage === 'index' && $currentDir !== 'admin') ? 'active' : ''; ?>"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="<?php echo SITE_URL; ?>/user/movies.php" class="<?php echo in_array($currentPage, ['movies','movie_detail']) ? 'active' : ''; ?>"><i class="fas fa-film"></i> Movies</a></li>
                <li><a href="<?php echo SITE_URL; ?>/user/events.php" class="<?php echo $currentPage === 'events' ? 'active' : ''; ?>"><i class="fas fa-calendar-alt"></i> Events</a></li>
                
                <?php if (isLoggedIn()): ?>
                    <li><a href="<?php echo SITE_URL; ?>/user/dashboard.php" class="<?php echo $currentPage === 'dashboard' ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/user/my_bookings.php" class="<?php echo $currentPage === 'my_bookings' ? 'active' : ''; ?>"><i class="fas fa-ticket-alt"></i> My Bookings</a></li>
                <?php endif; ?>
                
                <li><a href="<?php echo SITE_URL; ?>/user/contact.php" class="<?php echo $currentPage === 'contact' ? 'active' : ''; ?>"><i class="fas fa-envelope"></i> Contact</a></li>
            </ul>

            <!-- Auth Buttons / User Menu -->
            <div class="nav-auth">
                <?php if (isLoggedIn()): ?>
                    <div class="user-dropdown">
                        <button class="user-dropdown-btn" id="userDropdownBtn">
                            <div class="user-avatar">
                                <?php echo strtoupper(substr(getCurrentUserName(), 0, 1)); ?>
                            </div>
                            <span class="user-name"><?php echo getCurrentUserName(); ?></span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="dropdown-menu" id="userDropdownMenu">
                            <a href="<?php echo SITE_URL; ?>/user/profile.php"><i class="fas fa-user"></i> My Profile</a>
                            <a href="<?php echo SITE_URL; ?>/user/my_bookings.php"><i class="fas fa-ticket-alt"></i> My Bookings</a>
                            <?php if (isAdmin()): ?>
                                <a href="<?php echo SITE_URL; ?>/admin/"><i class="fas fa-cog"></i> Admin Panel</a>
                            <?php endif; ?>
                            <hr>
                            <a href="<?php echo SITE_URL; ?>/auth/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?php echo SITE_URL; ?>/auth/login.php" class="btn btn-outline-light btn-sm">Login</a>
                    <a href="<?php echo SITE_URL; ?>/auth/register.php" class="btn btn-primary btn-sm">Register</a>
                <?php endif; ?>
            </div>

            <!-- Mobile Menu Toggle -->
            <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>

    <!-- Flash Messages -->
    <div class="flash-container">
        <?php displayFlashMessages(); ?>
    </div>

    <!-- Main Content -->
    <main>
