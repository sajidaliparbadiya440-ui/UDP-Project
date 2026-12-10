<?php
/**
 * Admin Delete Event Handler
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

// Access guard
requireAdmin();

$eventId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($eventId <= 0) {
    setFlashMessage('error', 'Select an event to delete.');
    header('Location: manage_events.php');
    exit();
}

// Perform cascade checks or delete directly.
// (Foreign Keys constraints will cascade delete bookings and payments due to schema cascade settings, or restrict if set to set null)
// In setup.sql: bookings foreign key for events is set to ON DELETE CASCADE, and payments foreign key for bookings is ON DELETE CASCADE.
// This is perfect because deleting an event cleans up all dependencies cleanly.

$stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
$stmt->bind_param("i", $eventId);

if ($stmt->execute()) {
    setFlashMessage('success', 'Event and all its associated bookings deleted successfully.');
} else {
    setFlashMessage('error', 'Failed to delete the event show.');
}

$redirectTo = (isset($_GET['from']) && $_GET['from'] === 'movies') ? 'manage_movies.php' : 'manage_events.php';
header('Location: ' . $redirectTo);
exit();
?>
