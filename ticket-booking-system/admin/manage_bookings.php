<?php
/**
 * Admin Manage Bookings
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

// Access guard
requireAdmin();

// Fetch all bookings with customer & event details
$query = "SELECT b.*, e.title as event_title, u.name as customer_name, u.email as customer_email, p.method as payment_method 
          FROM bookings b
          JOIN events e ON b.event_id = e.id
          JOIN users u ON b.user_id = u.id
          LEFT JOIN payments p ON p.booking_id = b.id
          ORDER BY b.booking_date DESC";
$bookingsResult = $conn->query($query);

$pageTitle = 'Manage Bookings';
require_once '../includes/admin_header.php';
?>

<div class="admin-page-header">
    <div>
        <h1>Manage Bookings</h1>
        <p>View all transactions, check payment modes, or cancel reservation tickets.</p>
    </div>
</div>

<!-- Bookings listing table -->
<div class="admin-table-card animate-fadeInUp">
    <div class="admin-table-header">
        <h3><i class="fas fa-ticket-alt"></i> All Event Registrations</h3>
    </div>

    <?php if ($bookingsResult && $bookingsResult->num_rows > 0): ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Ref Code</th>
                    <th>Customer Name</th>
                    <th>Event Title</th>
                    <th>Tickets</th>
                    <th>Amount Paid</th>
                    <th>Payment Mode</th>
                    <th>Registration Date</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($booking = $bookingsResult->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($booking['booking_ref']); ?></strong></td>
                        <td>
                            <div style="font-weight: 600; color: #FFFFFE;"><?php echo htmlspecialchars($booking['customer_name']); ?></div>
                            <div style="font-size: 0.75rem; color: #6B6D8A;"><?php echo htmlspecialchars($booking['customer_email']); ?></div>
                        </td>
                        <td><?php echo htmlspecialchars($booking['event_title']); ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($booking['num_tickets']); ?></strong>
                            <?php if (!empty($booking['seats'])): ?>
                                <div style="font-size: 0.72rem; color: #8B83FF; margin-top: 2px;">
                                    <i class="fas fa-couch"></i> <?php echo htmlspecialchars($booking['seats']); ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><strong style="color: #00E676;"><?php echo formatCurrency($booking['total_amount']); ?></strong></td>
                        <td><span style="text-transform: uppercase; font-size: 0.8rem; font-weight: 600;"><?php echo htmlspecialchars($booking['payment_method'] ?? 'N/A'); ?></span></td>
                        <td><?php echo date('M d, Y h:i A', strtotime($booking['booking_date'])); ?></td>
                        <td><?php echo getStatusBadge($booking['status']); ?></td>
                        <td style="text-align: right;">
                            <div class="admin-actions" style="justify-content: flex-end;">
                                <a href="../user/booking_confirm.php?ref=<?php echo $booking['booking_ref']; ?>" class="admin-btn admin-btn-outline admin-btn-sm" target="_blank" title="View Ticket Receipt"><i class="fas fa-eye"></i> View</a>
                                
                                <?php if ($booking['status'] === 'confirmed'): ?>
                                    <button onclick="confirmAction('../user/cancel_booking.php?ref=<?php echo $booking['booking_ref']; ?>', 'Are you sure you want to cancel this booking? This will restore seats and mark transaction as failed.')" 
                                            class="admin-btn admin-btn-danger admin-btn-sm" 
                                            title="Cancel Booking">
                                        <i class="fas fa-times"></i> Cancel
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="admin-empty">
            <i class="fas fa-receipt"></i>
            <h3>No Bookings Records Found</h3>
            <p>Once users start registering for scheduled event shows, their tickets will display here.</p>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
