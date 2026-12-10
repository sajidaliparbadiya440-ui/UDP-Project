<?php
/**
 * Admin Edit Event Form
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

// Access guard
requireAdmin();

$eventId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($eventId <= 0) {
    setFlashMessage('error', 'Select an event to edit.');
    header('Location: manage_events.php');
    exit();
}

// Fetch event details
$stmt = $conn->prepare("SELECT * FROM events WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $eventId);
$stmt->execute();
$eventResult = $stmt->get_result();

if ($eventResult->num_rows === 0) {
    setFlashMessage('error', 'Event record not found.');
    header('Location: manage_events.php');
    exit();
}

$event = $eventResult->fetch_assoc();

// Process form submission updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        setFlashMessage('error', 'Security check failed. Try again.');
        header('Location: edit_event.php?id=' . $eventId);
        exit();
    }

    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $categoryId = (int)$_POST['category_id'];
    $venueId = (int)$_POST['venue_id'];
    $eventDate = sanitize($_POST['event_date']);
    $eventTime = sanitize($_POST['event_time']);
    $price = (float)$_POST['price'];
    $totalSeats = (int)$_POST['total_seats'];
    $image = sanitize($_POST['image']);
    $featured = isset($_POST['featured']) ? 1 : 0;

    if (empty($title) || empty($description) || $categoryId <= 0 || $venueId <= 0 || empty($eventDate) || empty($eventTime) || $totalSeats <= 0) {
        setFlashMessage('error', 'All fields marked * are required.');
        header('Location: edit_event.php?id=' . $eventId);
        exit();
    }

    // Default image if empty
    if (empty($image)) {
        $image = 'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?w=600';
    }

    // Calculate new available seats capacity based on bookings difference
    $bookedSeats = (int)$event['total_seats'] - (int)$event['available_seats'];
    $newAvailableSeats = $totalSeats - $bookedSeats;
    
    // Check if new total capacity accommodates existing tickets booked
    if ($newAvailableSeats < 0) {
        setFlashMessage('error', "Cannot reduce total seats below seats already booked ({$bookedSeats} booked).");
        header('Location: edit_event.php?id=' . $eventId);
        exit();
    }

    $updateQuery = "UPDATE events SET title = ?, description = ?, category_id = ?, venue_id = ?, event_date = ?, event_time = ?, price = ?, total_seats = ?, available_seats = ?, image = ?, featured = ? WHERE id = ?";
    $updateStmt = $conn->prepare($updateQuery);
    $updateStmt->bind_param("ssiissdiiisi", $title, $description, $categoryId, $venueId, $eventDate, $eventTime, $price, $totalSeats, $newAvailableSeats, $image, $featured, $eventId);

    if ($updateStmt->execute()) {
        setFlashMessage('success', 'Event schedule updated successfully.');
        header('Location: manage_events.php');
        exit();
    } else {
        setFlashMessage('error', 'Failed to update event details.');
    }
}

// Fetch categories and venues for select options
$categoriesResult = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
$venuesResult = $conn->query("SELECT id, name, capacity FROM venues ORDER BY name ASC");

$pageTitle = 'Edit Event';
require_once '../includes/admin_header.php';
?>

<div class="admin-page-header">
    <div>
        <h1>Edit Event Schedule</h1>
        <p>Modify scheduling coordinates for "<?php echo htmlspecialchars($event['title']); ?>"</p>
    </div>
    <a href="manage_events.php" class="admin-btn admin-btn-outline"><i class="fas fa-arrow-left"></i> Back to List</a>
</div>

<!-- Event Add/Edit Form Card -->
<div class="admin-form-card animate-fadeInUp">
    <h2><i class="fas fa-calendar-edit" style="color: var(--primary-light);"></i> Modify Event details</h2>
    
    <form action="" method="POST" class="admin-form">
        <?php echo csrfField(); ?>

        <div class="form-group">
            <label for="title" class="form-label">Event Title *</label>
            <input type="text" name="title" id="title" class="form-control" value="<?php echo htmlspecialchars($event['title']); ?>" required>
        </div>

        <div class="form-group">
            <label for="description" class="form-label">Event Description *</label>
            <textarea name="description" id="description" class="form-control" required><?php echo htmlspecialchars($event['description']); ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="category_id" class="form-label">Event Category *</label>
                <select name="category_id" id="category_id" class="form-control" required>
                    <?php while ($cat = $categoriesResult->fetch_assoc()): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo ($event['category_id'] == $cat['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($cat['name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="venue_id" class="form-label">Venue Location *</label>
                <select name="venue_id" id="venue_id" class="form-control" required>
                    <?php while ($ven = $venuesResult->fetch_assoc()): ?>
                        <option value="<?php echo $ven['id']; ?>" <?php echo ($event['venue_id'] == $ven['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($ven['name']); ?> (Capacity: <?php echo $ven['capacity']; ?>)</option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="event_date" class="form-label">Event Date *</label>
                <input type="date" name="event_date" id="event_date" class="form-control" value="<?php echo $event['event_date']; ?>" required>
            </div>

            <div class="form-group">
                <label for="event_time" class="form-label">Event Time *</label>
                <input type="time" name="event_time" id="event_time" class="form-control" value="<?php echo $event['event_time']; ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="price" class="form-label">Ticket Price (₹) *</label>
                <input type="number" name="price" id="price" class="form-control" min="0" step="0.01" value="<?php echo $event['price']; ?>" required>
            </div>

            <div class="form-group">
                <label for="total_seats" class="form-label">Total Seats Capacity *</label>
                <input type="number" name="total_seats" id="total_seats" class="form-control" min="1" value="<?php echo $event['total_seats']; ?>" required>
                <span style="font-size: 0.75rem; color: var(--text-muted); margin-top: 4px; display: block;">Changing total capacity recalculates available seats based on tickets already sold.</span>
            </div>
        </div>

        <div class="form-group">
            <label for="image" class="form-label">Event Image URL</label>
            <input type="url" name="image" id="image" class="form-control" value="<?php echo htmlspecialchars($event['image']); ?>">
        </div>

        <div class="form-group">
            <label class="form-check" style="justify-content: flex-start; gap: 10px; margin-top: 10px;">
                <input type="checkbox" name="featured" value="1" <?php echo $event['featured'] ? 'checked' : ''; ?>>
                <span>Feature this event on home landing page hero carousel</span>
            </label>
        </div>

        <button type="submit" class="admin-btn admin-btn-primary" style="margin-top: 15px;"><i class="fas fa-save"></i> Save Changes</button>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
