<?php
/**
 * Admin Manage Venues CRUD
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

// Access guard
requireAdmin();

$action = isset($_GET['action']) ? sanitize($_GET['action']) : 'list';
$venueId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Process Add/Edit form submission POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        setFlashMessage('error', 'Security check failed. Try again.');
        header('Location: manage_venues.php');
        exit();
    }

    $name = sanitize($_POST['name']);
    $location = sanitize($_POST['location']);
    $capacity = (int)$_POST['capacity'];
    $description = sanitize($_POST['description']);
    $image = sanitize($_POST['image']);

    if (empty($name) || empty($location) || $capacity <= 0) {
        setFlashMessage('error', 'Venue Name, Location, and Capacity are required.');
        header('Location: manage_venues.php' . ($venueId > 0 ? "?action=edit&id=$venueId" : "?action=add"));
        exit();
    }

    if (empty($image)) {
        $image = 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=600';
    }

    if ($venueId > 0) {
        // Edit Operation
        $stmt = $conn->prepare("UPDATE venues SET name = ?, location = ?, capacity = ?, description = ?, image = ? WHERE id = ?");
        $stmt->bind_param("ssissi", $name, $location, $capacity, $description, $image, $venueId);
        if ($stmt->execute()) {
            setFlashMessage('success', 'Venue coordinates updated successfully.');
        } else {
            setFlashMessage('error', 'Failed to update venue details.');
        }
    } else {
        // Add Operation
        $stmt = $conn->prepare("INSERT INTO venues (name, location, capacity, description, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiss", $name, $location, $capacity, $description, $image);
        if ($stmt->execute()) {
            setFlashMessage('success', 'New venue location registered successfully.');
        } else {
            setFlashMessage('error', 'Failed to register new venue.');
        }
    }
    header('Location: manage_venues.php');
    exit();
}

// Delete action handler
if ($action === 'delete' && $venueId > 0) {
    $stmt = $conn->prepare("DELETE FROM venues WHERE id = ?");
    $stmt->bind_param("i", $venueId);
    if ($stmt->execute()) {
        setFlashMessage('success', 'Venue location deleted successfully.');
    } else {
        setFlashMessage('error', 'Failed to delete venue. Make sure it is not hosting active events.');
    }
    header('Location: manage_venues.php');
    exit();
}

// Load edit data if action is edit
$editVenue = null;
if ($action === 'edit' && $venueId > 0) {
    $stmt = $conn->prepare("SELECT * FROM venues WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $venueId);
    $stmt->execute();
    $editVenue = $stmt->get_result()->fetch_assoc();
}

// Fetch all venues list
$venuesResult = $conn->query("SELECT * FROM venues ORDER BY name ASC");

$pageTitle = 'Manage Venues';
require_once '../includes/admin_header.php';
?>

<div class="admin-page-header">
    <div>
        <h1>Manage Venues</h1>
        <p>Register campus grounds, audit halls capacities, and configure show venues.</p>
    </div>
    <?php if ($action === 'list'): ?>
        <a href="?action=add" class="admin-btn admin-btn-primary"><i class="fas fa-plus"></i> Add New Venue</a>
    <?php else: ?>
        <a href="manage_venues.php" class="admin-btn admin-btn-outline"><i class="fas fa-arrow-left"></i> Back to List</a>
    <?php endif; ?>
</div>

<!-- Add/Edit form UI panel -->
<?php if (in_array($action, ['add', 'edit'])): ?>
    <div class="admin-form-card animate-fadeInUp">
        <h2><i class="fas fa-building" style="color: var(--primary-light);"></i> <?php echo $action === 'edit' ? 'Edit Venue Coordinates' : 'Register New Campus Venue'; ?></h2>
        
        <form action="?id=<?php echo $venueId; ?>" method="POST" class="admin-form">
            <?php echo csrfField(); ?>

            <div class="form-group">
                <label for="name" class="form-label">Venue Name *</label>
                <input type="text" name="name" id="name" class="form-control" value="<?php echo $editVenue ? htmlspecialchars($editVenue['name']) : ''; ?>" placeholder="e.g. Block B Seminar Hall" required>
            </div>

            <div class="form-group">
                <label for="location" class="form-label">Location Address *</label>
                <input type="text" name="location" id="location" class="form-control" value="<?php echo $editVenue ? htmlspecialchars($editVenue['location']) : ''; ?>" placeholder="e.g. 2nd Floor, Science Wing" required>
            </div>

            <div class="form-group">
                <label for="capacity" class="form-label">Total Seating Capacity *</label>
                <input type="number" name="capacity" id="capacity" class="form-control" value="<?php echo $editVenue ? htmlspecialchars($editVenue['capacity']) : ''; ?>" placeholder="e.g. 150" min="1" required>
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Description Details</label>
                <textarea name="description" id="description" class="form-control" placeholder="Write features like audio-visual aids, central AC availability, stage size, etc."><?php echo $editVenue ? htmlspecialchars($editVenue['description']) : ''; ?></textarea>
            </div>

            <div class="form-group">
                <label for="image" class="form-label">Venue Picture URL</label>
                <input type="url" name="image" id="image" class="form-control" value="<?php echo $editVenue ? htmlspecialchars($editVenue['image']) : ''; ?>" placeholder="https://images.unsplash.com/...">
            </div>

            <button type="submit" class="admin-btn admin-btn-primary" style="margin-top: 15px;"><i class="fas fa-save"></i> Save Venue</button>
        </form>
    </div>
<?php else: ?>
    <!-- List UI Panel -->
    <div class="admin-table-card animate-fadeInUp">
        <div class="admin-table-header">
            <h3><i class="fas fa-building"></i> Registered Campus Venues</h3>
        </div>

        <?php if ($venuesResult && $venuesResult->num_rows > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Thumbnail</th>
                        <th>Venue Name</th>
                        <th>Location Coordinates</th>
                        <th>Max Seating Capacity</th>
                        <th>Description Remarks</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($venue = $venuesResult->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <img src="<?php echo htmlspecialchars($venue['image']); ?>" alt="Venue Thumb" style="width: 60px; height: 40px; object-fit: cover; border-radius: 6px;">
                            </td>
                            <td><strong style="color: #FFFFFE;"><?php echo htmlspecialchars($venue['name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($venue['location']); ?></td>
                            <td><strong style="color: #00E676;"><?php echo htmlspecialchars($venue['capacity']); ?> Seats</strong></td>
                            <td><?php echo truncateText(htmlspecialchars($venue['description'] ?: 'N/A'), 80); ?></td>
                            <td style="text-align: right;">
                                <div class="admin-actions" style="justify-content: flex-end;">
                                    <a href="?action=edit&id=<?php echo $venue['id']; ?>" class="admin-btn admin-btn-outline admin-btn-sm" title="Edit Venue"><i class="fas fa-edit"></i> Edit</a>
                                    
                                    <button onclick="confirmDelete('?action=delete&id=<?php echo $venue['id']; ?>', 'Are you sure you want to delete this venue? It will remove any active dependencies.')" 
                                            class="admin-btn admin-btn-danger admin-btn-sm" 
                                            title="Delete Venue">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="admin-empty">
                <i class="fas fa-hotel"></i>
                <h3>No Registered Venues Found</h3>
                <p>Register first venue details to assign to show schedules.</p>
                <a href="?action=add" class="admin-btn admin-btn-primary"><i class="fas fa-plus"></i> Add First Venue</a>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
