<?php
/**
 * Admin Create Event Form
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

// Access guard
requireAdmin();

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        setFlashMessage('error', 'Security check failed. Try again.');
        header('Location: add_event.php');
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
        header('Location: add_event.php');
        exit();
    }

    // Default image if empty
    if (empty($image)) {
        $image = 'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?w=600';
    }

    $stmt = $conn->prepare("INSERT INTO events (title, description, category_id, venue_id, event_date, event_time, price, total_seats, available_seats, image, status, featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active', ?)");
    
    // Set available_seats equal to total_seats initially
    $stmt->bind_param("ssiissdiiisi", $title, $description, $categoryId, $venueId, $eventDate, $eventTime, $price, $totalSeats, $totalSeats, $image, $featured);

    if ($stmt->execute()) {
        setFlashMessage('success', 'New event created and published successfully.');
        header('Location: manage_events.php');
        exit();
    } else {
        setFlashMessage('error', 'Failed to create event. Try again.');
    }
}

// Fetch categories and venues for select options
$categoriesResult = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
$venuesResult = $conn->query("SELECT id, name, capacity FROM venues ORDER BY name ASC");

$pageTitle = 'Add Event';
require_once '../includes/admin_header.php';
?>

<div class="admin-page-header">
    <div>
        <h1>Add New Event</h1>
        <p>Schedule a new event show. It will display immediately on the booking site.</p>
    </div>
    <a href="manage_events.php" class="admin-btn admin-btn-outline"><i class="fas fa-arrow-left"></i> Back to List</a>
</div>

<!-- Event Add Form Card -->
<div class="admin-form-card animate-fadeInUp">
    <h2><i class="fas fa-calendar-plus" style="color: var(--primary-light);"></i> Schedule Event Details</h2>
    
    <form action="" method="POST" class="admin-form">
        <?php echo csrfField(); ?>

        <div class="form-group">
            <label for="title" class="form-label">Event Title *</label>
            <input type="text" name="title" id="title" class="form-control" placeholder="e.g. Annual Tech Hackathon" required>
        </div>

        <div class="form-group">
            <label for="description" class="form-label">Event Description *</label>
            <textarea name="description" id="description" class="form-control" placeholder="Write full show details, terms, schedule, guest speakers, etc." required></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="category_id" class="form-label">Event Category *</label>
                <select name="category_id" id="category_id" class="form-control" required>
                    <option value="">Select Category</option>
                    <?php while ($cat = $categoriesResult->fetch_assoc()): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="venue_id" class="form-label">Venue Location *</label>
                <select name="venue_id" id="venue_id" class="form-control" required>
                    <option value="">Select Venue</option>
                    <?php while ($ven = $venuesResult->fetch_assoc()): ?>
                        <option value="<?php echo $ven['id']; ?>"><?php echo htmlspecialchars($ven['name']); ?> (Capacity: <?php echo $ven['capacity']; ?>)</option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="event_date" class="form-label">Event Date *</label>
                <input type="date" name="event_date" id="event_date" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="form-group">
                <label for="event_time" class="form-label">Event Time *</label>
                <input type="time" name="event_time" id="event_time" class="form-control" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="price" class="form-label">Ticket Price (₹) *</label>
                <input type="number" name="price" id="price" class="form-control" min="0" step="0.01" placeholder="e.g. 150.00 (Enter 0 for free)" required>
            </div>

            <div class="form-group">
                <label for="total_seats" class="form-label">Total Seats Capacity *</label>
                <input type="number" name="total_seats" id="total_seats" class="form-control" min="1" placeholder="e.g. 200" required>
            </div>
        </div>

        <div class="form-group">
            <label for="image" class="form-label">Event Image URL</label>
            <input type="url" name="image" id="image" class="form-control" placeholder="https://images.unsplash.com/photo-...">
        </div>

        <div class="form-group">
            <label class="form-check" style="justify-content: flex-start; gap: 10px; margin-top: 10px;">
                <input type="checkbox" name="featured" value="1">
                <span>Feature this event on home landing page hero carousel</span>
            </label>
        </div>

        <button type="submit" class="admin-btn admin-btn-primary" style="margin-top: 15px;"><i class="fas fa-save"></i> Publish Event</button>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
