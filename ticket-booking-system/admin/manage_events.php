<?php
/**
 * Admin Manage Events CRUD
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

// Access guard
requireAdmin();

// Fetch events list with category & venue details
$query = "SELECT e.*, c.name as category_name, v.name as venue_name 
          FROM events e
          LEFT JOIN categories c ON e.category_id = c.id
          LEFT JOIN venues v ON e.venue_id = v.id
          ORDER BY e.event_date ASC";
$eventsResult = $conn->query($query);

// Toggle status handler
if (isset($_GET['action']) && $_GET['action'] === 'toggle_status') {
    $eventId = (int)$_GET['id'];
    $currentStatus = sanitize($_GET['current']);
    $newStatus = ($currentStatus === 'active') ? 'cancelled' : 'active';

    $stmt = $conn->prepare("UPDATE events SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $newStatus, $eventId);
    if ($stmt->execute()) {
        setFlashMessage('success', "Event status changed to " . ucfirst($newStatus) . " successfully.");
    } else {
        setFlashMessage('error', 'Failed to toggle event status.');
    }
    header('Location: manage_events.php');
    exit();
}

$pageTitle = 'Manage Events';
require_once '../includes/admin_header.php';
?>

<div class="admin-page-header">
    <div>
        <h1>Manage Events</h1>
        <p>Add, edit, delete, or toggle statuses for movies, concerts, sports, theater and fests.</p>
    </div>
    <a href="add_event.php" class="admin-btn admin-btn-primary"><i class="fas fa-plus"></i> Add New Event</a>
</div>

<!-- Events management table card -->
<div class="admin-table-card animate-fadeInUp">
    <div class="admin-table-header">
        <h3><i class="fas fa-calendar-alt"></i> All Event Schedules</h3>
    </div>

    <?php if ($eventsResult && $eventsResult->num_rows > 0): ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Event Details</th>
                    <th>Category</th>
                    <th>Venue</th>
                    <th>Show Date/Time</th>
                    <th>Tickets Status</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($event = $eventsResult->fetch_assoc()): ?>
                    <?php 
                        $soldOut = ((int)$event['available_seats'] <= 0);
                        $featuredBadge = $event['featured'] ? '<span class="admin-badge admin-badge-info" style="font-size: 0.65rem; margin-top: 4px;">Featured</span>' : '';
                    ?>
                    <tr>
                        <td>
                            <img src="<?php echo htmlspecialchars($event['image']); ?>" alt="Event Thumbnail" style="width: 70px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid rgba(255,255,255,0.05);">
                        </td>
                        <td>
                            <div style="font-weight: 600; color: #FFFFFE;"><?php echo htmlspecialchars($event['title']); ?></div>
                            <?php echo $featuredBadge; ?>
                        </td>
                        <td><?php echo htmlspecialchars($event['category_name'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($event['venue_name'] ?? 'N/A'); ?></td>
                        <td>
                            <div style="font-size: 0.85rem; font-weight: 500;"><?php echo formatDate($event['event_date']); ?></div>
                            <div style="font-size: 0.75rem; color: #6B6D8A;"><?php echo formatTime($event['event_time']); ?></div>
                        </td>
                        <td>
                            <div style="font-weight: 600; color: <?php echo $soldOut ? '#FF6B6B' : '#00E676'; ?>;">
                                <?php echo $event['available_seats']; ?> / <?php echo $event['total_seats']; ?> Left
                            </div>
                            <span style="font-size: 0.75rem; color: #6B6D8A;"><?php echo ($event['total_seats'] - $event['available_seats']); ?> Booked</span>
                        </td>
                        <td><strong><?php echo formatCurrency($event['price']); ?></strong></td>
                        <td>
                            <?php echo getStatusBadge($event['status']); ?>
                        </td>
                        <td style="text-align: right;">
                            <div class="admin-actions" style="justify-content: flex-end;">
                                <a href="manage_events.php?action=toggle_status&id=<?php echo $event['id']; ?>&current=<?php echo $event['status']; ?>" 
                                   class="admin-btn <?php echo ($event['status'] === 'active') ? 'admin-btn-warning' : 'admin-btn-success'; ?> admin-btn-sm" 
                                   title="Toggle Status">
                                    <i class="fas <?php echo ($event['status'] === 'active') ? 'fa-ban' : 'fa-check'; ?>"></i>
                                </a>
                                
                                <a href="edit_event.php?id=<?php echo $event['id']; ?>" class="admin-btn admin-btn-outline admin-btn-sm" title="Edit Event"><i class="fas fa-edit"></i></a>
                                
                                <button onclick="confirmDelete('delete_event.php?id=<?php echo $event['id']; ?>', 'Are you sure you want to delete this event? This will remove all associated user bookings!')" 
                                        class="admin-btn admin-btn-danger admin-btn-sm" 
                                        title="Delete Event">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="admin-empty">
            <i class="fas fa-calendar-times"></i>
            <h3>No Scheduled Events Found</h3>
            <p>You haven't scheduled any event shows yet. Click "Add New Event" to get started.</p>
            <a href="add_event.php" class="admin-btn admin-btn-primary"><i class="fas fa-plus"></i> Add First Event</a>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
