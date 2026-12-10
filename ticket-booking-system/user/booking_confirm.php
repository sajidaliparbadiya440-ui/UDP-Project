<?php
/**
 * Booking Confirmation & Digital Ticket Page
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

// Access guard
requireLogin();

$bookingRef = isset($_GET['ref']) ? sanitize($_GET['ref']) : '';
if (empty($bookingRef)) {
    setFlashMessage('error', 'Booking reference not provided.');
    header('Location: ' . SITE_URL . '/user/dashboard.php');
    exit();
}

$userId = getCurrentUserId();

// Fetch booking details with event and venue.
// Ensure users can only view their own bookings unless they are admin.
$query = "SELECT b.*, e.title as event_title, e.event_date, e.event_time, e.price as ticket_price,
                 v.name as venue_name, v.location as venue_location,
                 u.name as customer_name, u.email as customer_email,
                 p.method as payment_method, p.transaction_id, p.payment_date
          FROM bookings b
          JOIN events e ON b.event_id = e.id
          LEFT JOIN venues v ON e.venue_id = v.id
          JOIN users u ON b.user_id = u.id
          LEFT JOIN payments p ON p.booking_id = b.id
          WHERE b.booking_ref = ? " . (!isAdmin() ? "AND b.user_id = ?" : "") . " LIMIT 1";

$stmt = $conn->prepare($query);
if (!isAdmin()) {
    $stmt->bind_param("si", $bookingRef, $userId);
} else {
    $stmt->bind_param("s", $bookingRef);
}
$stmt->execute();
$bookingResult = $stmt->get_result();

if ($bookingResult->num_rows === 0) {
    setFlashMessage('error', 'Booking transaction record not found.');
    header('Location: ' . SITE_URL . '/user/dashboard.php');
    exit();
}

$booking = $bookingResult->fetch_assoc();

$pageTitle = 'Booking Confirmed';
require_once '../includes/header.php';
?>

<!-- Page Header (no-print) -->
<div class="page-header no-print">
    <div class="container">
        <div class="page-header-content animate-fadeIn">
            <h1>Booking Confirmed</h1>
            <div class="breadcrumb">
                <a href="<?php echo SITE_URL; ?>">Home</a>
                <i class="fas fa-chevron-right"></i>
                <a href="dashboard.php">Dashboard</a>
                <i class="fas fa-chevron-right"></i>
                <span>Ticket Receipt</span>
            </div>
        </div>
    </div>
</div>

<section class="booking-section">
    <div class="container">
        <!-- Success indicators (no-print) -->
        <div class="confirmation-wrapper no-print animate-fadeInUp">
            <div class="confirmation-icon">
                <i class="fas fa-check"></i>
            </div>
            <h2>Order Booking Confirmed!</h2>
            <p>Your transaction has been processed successfully. Below is your official e-ticket.</p>
            <div class="confirmation-ref"><?php echo htmlspecialchars($booking['booking_ref']); ?></div>
        </div>

        <!-- Printable Ticket Card -->
        <div class="booking-card animate-fadeInUp" style="max-width: 750px; margin: 0 auto; padding: 0; overflow: hidden; border: 1px solid var(--border);">
            <!-- Ticket Header -->
            <div style="background: var(--gradient-primary); padding: 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                <div class="nav-logo" style="color: white; font-size: 1.5rem;">
                    <i class="fas fa-ticket-alt" style="color: white;"></i>
                    <span>Ticket<strong>Book</strong></span>
                </div>
                <div style="text-align: right; color: white;">
                    <span style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; display: block; opacity: 0.8;">Booking Reference</span>
                    <strong style="font-size: 1.25rem; font-family: var(--font-heading);"><?php echo htmlspecialchars($booking['booking_ref']); ?></strong>
                </div>
            </div>

            <!-- Ticket Details Body -->
            <div style="padding: 30px; background: rgba(255,255,255,0.01);">
                <div class="event-detail-grid" style="grid-template-columns: 1.5fr 1fr; gap: 30px; border-bottom: 1px dashed var(--border); padding-bottom: 30px;">
                    <!-- Event Info -->
                    <div>
                        <span style="font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted); font-weight: 600; display: block; margin-bottom: 6px;">Event Title</span>
                        <h2 style="font-size: 1.5rem; margin-bottom: 15px; font-family: var(--font-heading);"><?php echo htmlspecialchars($booking['event_title']); ?></h2>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div>
                                <span style="font-size: 0.75rem; color: var(--text-muted); display: block;">Date</span>
                                <strong style="font-size: 0.95rem;"><?php echo formatDate($booking['event_date']); ?></strong>
                            </div>
                            <div>
                                <span style="font-size: 0.75rem; color: var(--text-muted); display: block;">Time</span>
                                <strong style="font-size: 0.95rem;"><?php echo formatTime($booking['event_time']); ?></strong>
                            </div>
                        </div>

                        <div style="margin-top: 15px;">
                            <span style="font-size: 0.75rem; color: var(--text-muted); display: block;">Venue Location</span>
                            <strong style="font-size: 0.95rem;"><?php echo htmlspecialchars($booking['venue_name']); ?></strong>
                            <p style="font-size: 0.8rem; color: var(--text-secondary); margin-top: 2px;"><?php echo htmlspecialchars($booking['venue_location']); ?></p>
                        </div>
                    </div>

                    <!-- Customer & Ticket details -->
                    <div>
                        <span style="font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted); font-weight: 600; display: block; margin-bottom: 6px;">Attendee</span>
                        <strong style="font-size: 1.1rem; display: block; margin-bottom: 15px;"><?php echo htmlspecialchars($booking['customer_name']); ?></strong>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div>
                                <span style="font-size: 0.75rem; color: var(--text-muted); display: block;">Quantity</span>
                                <strong style="font-size: 1.2rem; color: var(--primary-light);"><?php echo htmlspecialchars($booking['num_tickets']); ?> ticket(s)</strong>
                            </div>
                            <div>
                                <span style="font-size: 0.75rem; color: var(--text-muted); display: block;">Base Price</span>
                                <strong style="font-size: 0.95rem;"><?php echo formatCurrency($booking['ticket_price']); ?></strong>
                            </div>
                        </div>

                        <?php if (!empty($booking['seats'])): ?>
                            <div style="margin-top: 15px; padding: 10px 14px; background: rgba(108, 99, 255, 0.12); border: 1px solid rgba(108, 99, 255, 0.35); border-radius: var(--radius-sm);">
                                <span style="font-size: 0.75rem; color: var(--text-muted); display: block; text-transform: uppercase; font-weight: 700; margin-bottom: 4px;">
                                    <i class="fas fa-couch" style="color: var(--primary-light);"></i> Allocated Seats
                                </span>
                                <strong style="font-size: 1.15rem; color: var(--accent-green); letter-spacing: 1px; font-family: monospace;">
                                    <?php echo htmlspecialchars($booking['seats']); ?>
                                </strong>
                            </div>
                        <?php endif; ?>

                        <!-- Barcode Simulation for premium feel -->
                        <div style="margin-top: 20px; text-align: center; background: white; padding: 10px; border-radius: var(--radius-sm);">
                            <div style="font-family: monospace; font-size: 1.8rem; letter-spacing: 5px; color: black; line-height: 1;">||||| | ||| || |||</div>
                            <span style="font-size: 0.75rem; color: #4A4C6A; display: block; margin-top: 4px;"><?php echo htmlspecialchars($booking['booking_ref']); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Receipt details footer -->
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; padding-top: 25px;">
                    <div>
                        <span style="font-size: 0.75rem; color: var(--text-muted); display: block;">Payment Mode</span>
                        <strong style="font-size: 0.9rem; text-transform: uppercase;"><?php echo htmlspecialchars($booking['payment_method'] ?? 'N/A'); ?></strong>
                    </div>
                    <div>
                        <span style="font-size: 0.75rem; color: var(--text-muted); display: block;">Transaction ID</span>
                        <strong style="font-size: 0.85rem; word-break: break-all;"><?php echo htmlspecialchars($booking['transaction_id'] ?? 'N/A'); ?></strong>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-size: 0.75rem; color: var(--text-muted); display: block;">Total Paid</span>
                        <strong style="font-size: 1.2rem; color: var(--accent-green); font-family: var(--font-heading);"><?php echo formatCurrency($booking['total_amount']); ?></strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick actions buttons (no-print) -->
        <div class="no-print text-center" style="margin-top: 40px; display: flex; justify-content: center; gap: 15px; flex-wrap: wrap;">
            <button onclick="printTicket()" class="btn btn-outline-light"><i class="fas fa-print"></i> Print Ticket Receipt</button>
            <a href="dashboard.php" class="btn btn-outline"><i class="fas fa-tachometer-alt"></i> Go to Dashboard</a>
            <a href="events.php" class="btn btn-primary"><i class="fas fa-search"></i> Book More Events</a>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
