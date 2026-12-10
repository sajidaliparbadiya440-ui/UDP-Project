<?php
/**
 * Admin Header - Sidebar Navigation
 * Ticket Booking System
 */

$currentPage = basename($_SERVER['PHP_SELF'], '.php');

// Count unread messages for badge
$unreadQuery = $conn->query("SELECT COUNT(*) as count FROM contact_messages WHERE is_read = 0");
$unreadCount = $unreadQuery ? $unreadQuery->fetch_assoc()['count'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | Admin - ' . SITE_NAME : 'Admin Panel - ' . SITE_NAME; ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <!-- Admin Stylesheet -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/admin.css">
</head>
<body class="admin-body">
    <!-- Admin Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-header">
            <a href="<?php echo SITE_URL; ?>/admin/" class="sidebar-logo">
                <i class="fas fa-ticket-alt"></i>
                <span>Ticket<strong>Book</strong></span>
            </a>
            <button class="sidebar-close" id="sidebarClose"><i class="fas fa-times"></i></button>
        </div>

        <div class="sidebar-user">
            <div class="sidebar-avatar">
                <?php echo strtoupper(substr(getCurrentUserName(), 0, 1)); ?>
            </div>
            <div class="sidebar-user-info">
                <span class="sidebar-user-name"><?php echo getCurrentUserName(); ?></span>
                <span class="sidebar-user-role">Administrator</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section">
                <span class="nav-section-title">Main</span>
                <a href="<?php echo SITE_URL; ?>/admin/" class="nav-item <?php echo $currentPage === 'index' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </div>

            <div class="nav-section">
                <span class="nav-section-title">Management</span>
                <a href="<?php echo SITE_URL; ?>/admin/manage_movies.php" class="nav-item <?php echo in_array($currentPage, ['manage_movies', 'add_movie_page', 'edit_movie']) ? 'active' : ''; ?>">
                    <i class="fas fa-film"></i>
                    <span>Movies</span>
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/manage_events.php" class="nav-item <?php echo in_array($currentPage, ['manage_events', 'add_event', 'edit_event']) ? 'active' : ''; ?>">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Events</span>
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/manage_bookings.php" class="nav-item <?php echo $currentPage === 'manage_bookings' ? 'active' : ''; ?>">
                    <i class="fas fa-ticket-alt"></i>
                    <span>Bookings</span>
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/manage_users.php" class="nav-item <?php echo $currentPage === 'manage_users' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i>
                    <span>Users</span>
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/manage_venues.php" class="nav-item <?php echo $currentPage === 'manage_venues' ? 'active' : ''; ?>">
                    <i class="fas fa-building"></i>
                    <span>Venues</span>
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/manage_categories.php" class="nav-item <?php echo $currentPage === 'manage_categories' ? 'active' : ''; ?>">
                    <i class="fas fa-tags"></i>
                    <span>Categories</span>
                </a>
            </div>

            <div class="nav-section">
                <span class="nav-section-title">Analytics</span>
                <a href="<?php echo SITE_URL; ?>/admin/reports.php" class="nav-item <?php echo $currentPage === 'reports' ? 'active' : ''; ?>">
                    <i class="fas fa-chart-bar"></i>
                    <span>Reports</span>
                </a>
                <a href="<?php echo SITE_URL; ?>/admin/messages.php" class="nav-item <?php echo $currentPage === 'messages' ? 'active' : ''; ?>">
                    <i class="fas fa-envelope"></i>
                    <span>Messages</span>
                    <?php if ($unreadCount > 0): ?>
                        <span class="nav-badge"><?php echo $unreadCount; ?></span>
                    <?php endif; ?>
                </a>
            </div>

            <div class="nav-section">
                <span class="nav-section-title">Other</span>
                <a href="<?php echo SITE_URL; ?>" class="nav-item">
                    <i class="fas fa-external-link-alt"></i>
                    <span>View Website</span>
                </a>
                <a href="<?php echo SITE_URL; ?>/auth/logout.php" class="nav-item nav-logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </nav>
    </aside>

    <!-- Admin Main Content -->
    <div class="admin-main" id="adminMain">
        <!-- Top Bar -->
        <header class="admin-topbar">
            <button class="sidebar-toggle" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <div class="topbar-search">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search..." id="adminSearch">
            </div>
            <div class="topbar-right">
                <span class="topbar-date"><i class="fas fa-calendar"></i> <?php echo date('M d, Y'); ?></span>
                <a href="<?php echo SITE_URL; ?>/auth/logout.php" class="topbar-logout" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </header>

        <!-- Flash Messages -->
        <div class="admin-flash">
            <?php displayFlashMessages(); ?>
        </div>

        <!-- Page Content -->
        <div class="admin-content">
