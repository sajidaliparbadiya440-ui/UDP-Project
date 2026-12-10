<?php
/**
 * Database Configuration
 * Ticket Booking System - College Project
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ticket_booking_db');

// Site settings
define('SITE_NAME', 'TicketBook');
define('SITE_URL', 'http://localhost/ticket-booking-system');

// Create database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8mb4
$conn->set_charset("utf8mb4");
?>
