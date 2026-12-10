<?php
/**
 * Cancel Booking Controller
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
    header('Location: my_bookings.php');
    exit();
}

$userId = getCurrentUserId();

// Fetch booking record. Ensure they own the booking or are admin.
$query = "SELECT * FROM bookings WHERE booking_ref = ? " . (!isAdmin() ? "AND user_id = ?" : "") . " LIMIT 1";
$stmt = $conn->prepare($query);
if (!isAdmin()) {
    $stmt->bind_param("si", $bookingRef, $userId);
} else {
    $stmt->bind_param("s", $bookingRef);
}
$stmt->execute();
$bookingResult = $stmt->get_result();

if ($bookingResult->num_rows === 0) {
    setFlashMessage('error', 'Booking record not found.');
    header('Location: my_bookings.php');
    exit();
}

$booking = $bookingResult->fetch_assoc();

// Check if booking is already cancelled
if ($booking['status'] === 'cancelled') {
    setFlashMessage('warning', 'This booking is already cancelled.');
    header('Location: my_bookings.php');
    exit();
}

// Fetch event details to check date
$eventId = $booking['event_id'];
$eventQuery = "SELECT event_date FROM events WHERE id = ? LIMIT 1";
$eventStmt = $conn->prepare($eventQuery);
$eventStmt->bind_param("i", $eventId);
$eventStmt->execute();
$event = $eventStmt->get_result()->fetch_assoc();

if (!$event) {
    setFlashMessage('error', 'Associated event not found.');
    header('Location: my_bookings.php');
    exit();
}

// Don't allow cancellation for past events
if (strtotime($event['event_date']) < strtotime(date('Y-m-d'))) {
    setFlashMessage('error', 'You cannot cancel bookings for past events.');
    header('Location: my_bookings.php');
    exit();
}

// Database Transaction
$conn->begin_transaction();

try {
    // 1. Restore seat capacity back to event
    $numTickets = (int)$booking['num_tickets'];
    $restoreSeatsQuery = "UPDATE events SET available_seats = available_seats + ? WHERE id = ?";
    $restoreStmt = $conn->prepare($restoreSeatsQuery);
    $restoreStmt->bind_param("ii", $numTickets, $eventId);
    $restoreStmt->execute();

    // 2. Set booking status to cancelled
    $updateBookingQuery = "UPDATE bookings SET status = 'cancelled' WHERE id = ?";
    $updateBookingStmt = $conn->prepare($updateBookingQuery);
    $updateBookingStmt->bind_param("i", $booking['id']);
    $updateBookingStmt->execute();

    // 3. Set payment status to failed (or refunded)
    $updatePaymentQuery = "UPDATE payments SET status = 'failed' WHERE booking_id = ?";
    $updatePaymentStmt = $conn->prepare($updatePaymentQuery);
    $updatePaymentStmt->bind_param("i", $booking['id']);
    $updatePaymentStmt->execute();

    $conn->commit();
    setFlashMessage('success', 'Booking cancelled successfully. Seats have been restored.');

} catch (Exception $e) {
    $conn->rollback();
    setFlashMessage('error', 'Failed to cancel booking: ' . $e->getMessage());
}

header('Location: my_bookings.php');
exit();
?>
