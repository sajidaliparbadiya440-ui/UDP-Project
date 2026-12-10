<?php
/**
 * User Dashboard
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

// Access guard
requireLogin();

$userId = getCurrentUserId();

// Fetch overall user statistics
$stmt = $conn->prepare("SELECT COUNT(*) as total_bookings, SUM(total_amount) as total_spent FROM bookings WHERE user_id = ? AND status = 'confirmed'");
$stmt->bind_param("i", $userId);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();
$totalBookings = $stats['total_bookings'] ?? 0;
$totalSpent = $stats['total_spent'] ?? 0.00;

// Fetch upcoming bookings count
$stmt = $conn->prepare("SELECT COUNT(*) as upcoming_count 
                        FROM bookings b
                        JOIN events e ON b.event_id = e.id
                        WHERE b.user_id = ? AND b.status = 'confirmed' AND e.event_date >= CURDATE()");
$stmt->bind_param("i", $userId);
$stmt->execute();
$upcomingStats = $stmt->get_result()->fetch_assoc();
$upcomingBookings = $upcomingStats['upcoming_count'] ?? 0;

// Fetch recent bookings list
$stmt = $conn->prepare("SELECT b.*, e.title, e.event_date, e.event_time, v.name as venue_name 
                        FROM bookings b
                        JOIN events e ON b.event_id = e.id
                        LEFT JOIN venues v ON e.venue_id = v.id
                        WHERE b.user_id = ?
                        ORDER BY b.booking_date DESC LIMIT 5");
$stmt->bind_param("i", $userId);
$stmt->execute();
$recentBookingsResult = $stmt->get_result();

$pageTitle = 'Dashboard';
require_once '../includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <div class="page-header-content animate-fadeIn">
            <h1>User Dashboard</h1>
            <div class="breadcrumb">
                <a href="<?php echo SITE_URL; ?>">Home</a>
                <i class="fas fa-chevron-right"></i>
                <span>Dashboard</span>
            </div>
        </div>
    </div>
</div>

<section class="dashboard-section">
    <div class="container">
        <!-- Welcome banner -->
        <div class="dashboard-welcome animate-fadeInUp">
            <h2>Hello, <?php echo htmlspecialchars(getCurrentUserName()); ?>!</h2>
            <p>Welcome to your personal dashboard. Here you can track your tickets, booking stats, and account settings.</p>
        </div>

        <!-- Stat cards -->
        <div class="dashboard-stats animate-fadeInUp">
            <div class="dash-stat-card">
                <div class="dash-stat-icon purple">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                <div class="dash-stat-info">
                    <h3><?php echo $totalBookings; ?></h3>
                    <p>Total Bookings</p>
                </div>
            </div>

            <div class="dash-stat-card">
                <div class="dash-stat-icon green">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="dash-stat-info">
                    <h3><?php echo $upcomingBookings; ?></h3>
                    <p>Upcoming Events</p>
                </div>
            </div>

            <div class="dash-stat-card">
                <div class="dash-stat-icon orange">
                    <i class="fas fa-wallet"></i>
                </div>
                <div class="dash-stat-info">
                    <h3><?php echo formatCurrency($totalSpent); ?></h3>
                    <p>Total Spent</p>
                </div>
            </div>
        </div>

        <!-- Quick actions & Bookings -->
        <div class="event-detail-grid">
            <!-- Recent Bookings Table -->
            <div class="animate-fadeInUp" style="animation-delay: 0.1s;">
                <div class="booking-card" style="padding: 24px; margin-bottom: 30px;">
                    <h3 style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
                        <span><i class="fas fa-history" style="color: var(--primary-light); margin-right: 8px;"></i> Recent Booking Activity</span>
                        <a href="my_bookings.php" class="btn btn-outline-light btn-sm">View All</a>
                    </h3>

                    <?php if ($recentBookingsResult && $recentBookingsResult->num_rows > 0): ?>
                        <div class="table-container">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Ref Code</th>
                                        <th>Event Name</th>
                                        <th>Date</th>
                                        <th>Tickets</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($booking = $recentBookingsResult->fetch_assoc()): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($booking['booking_ref']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($booking['title']); ?></td>
                                            <td><?php echo formatDate($booking['event_date']); ?></td>
                                            <td><?php echo htmlspecialchars($booking['num_tickets']); ?></td>
                                            <td><?php echo formatCurrency($booking['total_amount']); ?></td>
                                            <td><?php echo getStatusBadge($booking['status']); ?></td>
                                            <td>
                                                <a href="booking_confirm.php?ref=<?php echo $booking['booking_ref']; ?>" class="btn btn-primary btn-sm"><i class="fas fa-eye"></i> View</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-receipt"></i>
                            <h3>No bookings made yet</h3>
                            <p>Browse through our categories and secure your tickets for upcoming events.</p>
                            <a href="events.php" class="btn btn-primary btn-sm">Find Events</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Profile & Quick Links -->
            <div class="animate-fadeInUp" style="animation-delay: 0.2s;">
                <div class="event-info-card">
                    <h2>Quick Shortcuts</h2>
                    <div class="event-info-list" style="margin-bottom: 30px;">
                        <a href="events.php" class="event-info-item" style="color: var(--text-primary);">
                            <i class="fas fa-search"></i>
                            <div>
                                <span class="info-value">Browse Events</span>
                                <span class="info-label">Search, filter & find events</span>
                            </div>
                        </a>
                        <a href="profile.php" class="event-info-item" style="color: var(--text-primary); margin-top: 10px;">
                            <i class="fas fa-user-cog"></i>
                            <div>
                                <span class="info-value">Account Profile Settings</span>
                                <span class="info-label">Edit information & update password</span>
                            </div>
                        </a>
                        <a href="my_bookings.php" class="event-info-item" style="color: var(--text-primary); margin-top: 10px;">
                            <i class="fas fa-ticket-alt"></i>
                            <div>
                                <span class="info-value">My Reservation Tickets</span>
                                <span class="info-label">Check active or cancel upcoming tickets</span>
                            </div>
                        </a>
                        <?php if (isAdmin()): ?>
                            <a href="<?php echo SITE_URL; ?>/admin/" class="event-info-item" style="color: var(--text-primary); margin-top: 10px;">
                                <i class="fas fa-users-cog"></i>
                                <div>
                                    <span class="info-value">Administrative Portal</span>
                                    <span class="info-label">Manage users, CRUD events & run reports</span>
                                </div>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
