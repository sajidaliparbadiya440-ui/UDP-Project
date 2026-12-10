<?php
/**
 * User Booking History
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

// Access guard
requireLogin();

$userId = getCurrentUserId();

// Filter logic
$statusFilter = isset($_GET['status']) ? sanitize($_GET['status']) : 'all';

$queryParts = ["b.user_id = ?"];
$params = [$userId];
$types = "i";

if ($statusFilter !== 'all') {
    $queryParts[] = "b.status = ?";
    $params[] = $statusFilter;
    $types .= "s";
}

$whereSQL = "WHERE " . implode(" AND ", $queryParts);

// Query history
$query = "SELECT b.*, e.title as event_title, e.event_date, e.event_time, v.name as venue_name 
          FROM bookings b
          JOIN events e ON b.event_id = e.id
          LEFT JOIN venues v ON e.venue_id = v.id
          $whereSQL
          ORDER BY b.booking_date DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$bookingsResult = $stmt->get_result();

$pageTitle = 'My Bookings';
require_once '../includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <div class="page-header-content animate-fadeIn">
            <h1>My Bookings</h1>
            <div class="breadcrumb">
                <a href="<?php echo SITE_URL; ?>">Home</a>
                <i class="fas fa-chevron-right"></i>
                <a href="dashboard.php">Dashboard</a>
                <i class="fas fa-chevron-right"></i>
                <span>History</span>
            </div>
        </div>
    </div>
</div>

<section class="section" style="padding: 40px 0 80px;">
    <div class="container">
        <!-- Status filter options -->
        <div class="filters-bar animate-fadeInUp" style="justify-content: space-between; align-items: center;">
            <h3 style="font-family: var(--font-heading); font-size: 1.2rem; margin-bottom: 0;">
                <i class="fas fa-history" style="color: var(--primary-light); margin-right: 8px;"></i> Booking History
            </h3>
            
            <div class="filter-group" style="flex: 0; min-width: 200px;">
                <select name="status" id="statusFilter" class="form-control" onchange="window.location.href='?status=' + this.value">
                    <option value="all" <?php echo $statusFilter === 'all' ? 'selected' : ''; ?>>All Booking Records</option>
                    <option value="confirmed" <?php echo $statusFilter === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                    <option value="pending" <?php echo $statusFilter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="cancelled" <?php echo $statusFilter === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                </select>
            </div>
        </div>

        <!-- Bookings listing -->
        <div class="animate-fadeInUp" style="animation-delay: 0.1s;">
            <?php if ($bookingsResult && $bookingsResult->num_rows > 0): ?>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Ref Code</th>
                                <th>Booking Date</th>
                                <th>Event Title</th>
                                <th>Show Timing</th>
                                <th>Venue</th>
                                <th>Tickets</th>
                                <th>Total Paid</th>
                                <th>Status</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($booking = $bookingsResult->fetch_assoc()): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($booking['booking_ref']); ?></strong></td>
                                    <td><?php echo date('M d, Y', strtotime($booking['booking_date'])); ?></td>
                                    <td><?php echo htmlspecialchars($booking['event_title']); ?></td>
                                    <td>
                                        <div style="font-size: 0.85rem; font-weight: 500;"><?php echo formatDate($booking['event_date']); ?></div>
                                        <div style="font-size: 0.75rem; color: var(--text-muted);"><?php echo formatTime($booking['event_time']); ?></div>
                                    </td>
                                    <td><?php echo htmlspecialchars($booking['venue_name']); ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($booking['num_tickets']); ?></strong>
                                        <?php if (!empty($booking['seats'])): ?>
                                            <div style="font-size: 0.75rem; color: var(--primary-light); font-weight: 600; margin-top: 2px;" title="Assigned Seats">
                                                <i class="fas fa-couch"></i> <?php echo htmlspecialchars($booking['seats']); ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong style="color: var(--accent-green);"><?php echo formatCurrency($booking['total_amount']); ?></strong></td>
                                    <td><?php echo getStatusBadge($booking['status']); ?></td>
                                    <td style="text-align: right;">
                                        <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                            <a href="booking_confirm.php?ref=<?php echo $booking['booking_ref']; ?>" class="btn btn-outline-light btn-sm" title="View Ticket"><i class="fas fa-eye"></i> View</a>
                                            
                                            <!-- Allow Cancellation only for Confirmed bookings in the future -->
                                            <?php if ($booking['status'] === 'confirmed' && strtotime($booking['event_date']) >= strtotime(date('Y-m-d'))): ?>
                                                <button onclick="confirmAction('cancel_booking.php?ref=<?php echo $booking['booking_ref']; ?>', 'Are you sure you want to cancel this booking? This will restore the ticket capacity for others.')" class="btn btn-danger btn-sm" title="Cancel Booking"><i class="fas fa-times"></i> Cancel</button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-receipt"></i>
                    <h3>No bookings found</h3>
                    <p>No transactions match the selected filter status.</p>
                    <a href="events.php" class="btn btn-primary btn-sm">Browse Active Events</a>
                </div>
            <?php endif; ?>
        </div>

    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
