<?php
/**
 * Event Detail Page
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

$eventId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($eventId <= 0) {
    setFlashMessage('error', 'Invalid event selected.');
    header('Location: ' . SITE_URL . '/user/events.php');
    exit();
}

// Fetch event details with category & venue
$query = "SELECT e.*, c.name as category_name, c.icon as category_icon, v.name as venue_name, v.location as venue_location, v.capacity as venue_capacity
          FROM events e
          LEFT JOIN categories c ON e.category_id = c.id
          LEFT JOIN venues v ON e.venue_id = v.id
          WHERE e.id = ? LIMIT 1";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $eventId);
$stmt->execute();
$eventResult = $stmt->get_result();

if ($eventResult->num_rows === 0) {
    setFlashMessage('error', 'Event not found or has been removed.');
    header('Location: ' . SITE_URL . '/user/events.php');
    exit();
}

$event = $eventResult->fetch_assoc();

// Determine seat availability indicators
$availableSeats = (int)$event['available_seats'];
$totalSeats = (int)$event['total_seats'];
$seatStatus = 'normal';
if ($availableSeats <= 0) {
    $seatStatus = 'sold-out';
} elseif ($availableSeats <= ($totalSeats * 0.15)) {
    // Less than 15% seats remaining
    $seatStatus = 'low';
}

$pageTitle = $event['title'];
require_once '../includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <div class="page-header-content animate-fadeIn">
            <h1><?php echo htmlspecialchars($event['title']); ?></h1>
            <div class="breadcrumb">
                <a href="<?php echo SITE_URL; ?>">Home</a>
                <i class="fas fa-chevron-right"></i>
                <a href="<?php echo SITE_URL; ?>/user/events.php">Events</a>
                <i class="fas fa-chevron-right"></i>
                <span>Details</span>
            </div>
        </div>
    </div>
</div>

<section class="event-detail">
    <div class="container">
        <div class="event-detail-grid">
            <!-- Left Side: Main event details -->
            <div class="animate-fadeInUp">
                <img src="<?php echo htmlspecialchars($event['image']); ?>" alt="<?php echo htmlspecialchars($event['title']); ?>" class="event-image-large">
                
                <div style="margin-top: 30px;">
                    <span class="badge badge-primary" style="margin-bottom: 15px;">
                        <i class="fas <?php echo $event['category_icon'] ?? 'fa-tag'; ?>"></i> 
                        <?php echo htmlspecialchars($event['category_name']); ?>
                    </span>
                    
                    <h2 style="font-size: 2rem; margin-bottom: 20px; font-family: var(--font-heading);">About the Event</h2>
                    <p style="color: var(--text-secondary); font-size: 1.05rem; line-height: 1.8; white-space: pre-line;">
                        <?php echo htmlspecialchars($event['description']); ?>
                    </p>
                </div>
            </div>

            <!-- Right Side: Sticky summary and Booking info -->
            <div class="animate-fadeInUp" style="animation-delay: 0.1s;">
                <div class="event-info-card">
                    <h2>Event Details</h2>
                    
                    <div class="event-info-list">
                        <!-- Date -->
                        <div class="event-info-item">
                            <i class="fas fa-calendar-alt"></i>
                            <div>
                                <span class="info-label">Date</span>
                                <span class="info-value"><?php echo formatDate($event['event_date']); ?></span>
                            </div>
                        </div>

                        <!-- Time -->
                        <div class="event-info-item">
                            <i class="fas fa-clock"></i>
                            <div>
                                <span class="info-label">Time</span>
                                <span class="info-value"><?php echo formatTime($event['event_time']); ?></span>
                            </div>
                        </div>

                        <!-- Venue -->
                        <div class="event-info-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <span class="info-label">Venue</span>
                                <span class="info-value"><?php echo htmlspecialchars($event['venue_name']); ?></span>
                            </div>
                        </div>

                        <!-- Location detail -->
                        <div class="event-info-item">
                            <i class="fas fa-compass"></i>
                            <div>
                                <span class="info-label">Location Address</span>
                                <span class="info-value" style="font-size: 0.85rem; color: var(--text-secondary);"><?php echo htmlspecialchars($event['venue_location']); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Availability alerts -->
                    <?php if ($seatStatus === 'sold-out'): ?>
                        <div class="seats-indicator sold-out">
                            <i class="fas fa-times-circle"></i>
                            <span>Sold Out! No seats available.</span>
                        </div>
                    <?php elseif ($seatStatus === 'low'): ?>
                        <div class="seats-indicator low">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span>Selling Fast! Only <?php echo $availableSeats; ?> seats left!</span>
                        </div>
                    <?php else: ?>
                        <div class="seats-indicator">
                            <i class="fas fa-check-circle"></i>
                            <span>Tickets Available (<?php echo $availableSeats; ?> seats remaining)</span>
                        </div>
                    <?php endif; ?>

                    <!-- Price -->
                    <div class="event-price-large">
                        <span style="font-size: 0.9rem; color: var(--text-muted); font-weight: 500; display: block; margin-bottom: 4px;">Ticket Price</span>
                        <?php echo formatCurrency($event['price']); ?>
                        <small>/ ticket</small>
                    </div>

                    <!-- CTA Actions -->
                    <?php if ($event['status'] !== 'active'): ?>
                        <button class="btn btn-secondary btn-block btn-lg" disabled>Event <?php echo ucfirst($event['status']); ?></button>
                    <?php elseif ($seatStatus === 'sold-out'): ?>
                        <button class="btn btn-secondary btn-block btn-lg" disabled><i class="fas fa-ban"></i> Sold Out</button>
                    <?php else: ?>
                        <a href="book_ticket.php?id=<?php echo $event['id']; ?>" class="btn btn-primary btn-block btn-lg"><i class="fas fa-shopping-cart"></i> Book Tickets Now</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
