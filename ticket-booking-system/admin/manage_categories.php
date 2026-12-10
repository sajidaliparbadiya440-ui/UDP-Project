<?php
/**
 * Admin Manage Categories CRUD
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

// Access guard
requireAdmin();

$action = isset($_GET['action']) ? sanitize($_GET['action']) : 'list';
$categoryId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Process Add/Edit form submission POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        setFlashMessage('error', 'Security check failed. Try again.');
        header('Location: manage_categories.php');
        exit();
    }

    $name = sanitize($_POST['name']);
    $icon = sanitize($_POST['icon']);
    $description = sanitize($_POST['description']);

    if (empty($name)) {
        setFlashMessage('error', 'Category Name is required.');
        header('Location: manage_categories.php' . ($categoryId > 0 ? "?action=edit&id=$categoryId" : "?action=add"));
        exit();
    }

    // Default icon if empty
    if (empty($icon)) {
        $icon = 'fa-tag';
    }

    if ($categoryId > 0) {
        // Edit Operation
        $stmt = $conn->prepare("UPDATE categories SET name = ?, icon = ?, description = ? WHERE id = ?");
        $stmt->bind_param("sssi", $name, $icon, $description, $categoryId);
        if ($stmt->execute()) {
            setFlashMessage('success', 'Category parameters updated successfully.');
        } else {
            setFlashMessage('error', 'Failed to update category details.');
        }
    } else {
        // Add Operation
        $stmt = $conn->prepare("INSERT INTO categories (name, icon, description) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $icon, $description);
        if ($stmt->execute()) {
            setFlashMessage('success', 'New category created successfully.');
        } else {
            setFlashMessage('error', 'Failed to create new category.');
        }
    }
    header('Location: manage_categories.php');
    exit();
}

// Delete action handler
if ($action === 'delete' && $categoryId > 0) {
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $categoryId);
    if ($stmt->execute()) {
        setFlashMessage('success', 'Category deleted successfully.');
    } else {
        setFlashMessage('error', 'Failed to delete category. Make sure no events are associated with it.');
    }
    header('Location: manage_categories.php');
    exit();
}

// Load edit data if action is edit
$editCategory = null;
if ($action === 'edit' && $categoryId > 0) {
    $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $categoryId);
    $stmt->execute();
    $editCategory = $stmt->get_result()->fetch_assoc();
}

// Fetch all categories list
$categoriesResult = $conn->query("SELECT * FROM categories ORDER BY name ASC");

$pageTitle = 'Manage Categories';
require_once '../includes/admin_header.php';
?>

<div class="admin-page-header">
    <div>
        <h1>Manage Categories</h1>
        <p>Edit ticket genres classifications, assign search tag icons, and structure browse pages.</p>
    </div>
    <?php if ($action === 'list'): ?>
        <a href="?action=add" class="admin-btn admin-btn-primary"><i class="fas fa-plus"></i> Add Category</a>
    <?php else: ?>
        <a href="manage_categories.php" class="admin-btn admin-btn-outline"><i class="fas fa-arrow-left"></i> Back to List</a>
    <?php endif; ?>
</div>

<!-- Add/Edit form UI panel -->
<?php if (in_array($action, ['add', 'edit'])): ?>
    <div class="admin-form-card animate-fadeInUp">
        <h2><i class="fas fa-tags" style="color: var(--primary-light);"></i> <?php echo $action === 'edit' ? 'Edit Category Details' : 'Create New Category Tag'; ?></h2>
        
        <form action="?id=<?php echo $categoryId; ?>" method="POST" class="admin-form">
            <?php echo csrfField(); ?>

            <div class="form-group">
                <label for="name" class="form-label">Category Name *</label>
                <input type="text" name="name" id="name" class="form-control" value="<?php echo $editCategory ? htmlspecialchars($editCategory['name']) : ''; ?>" placeholder="e.g. Movies, Music" required>
            </div>

            <div class="form-group">
                <label for="icon" class="form-label">FontAwesome Icon Class *</label>
                <input type="text" name="icon" id="icon" class="form-control" value="<?php echo $editCategory ? htmlspecialchars($editCategory['icon']) : 'fa-tag'; ?>" placeholder="e.g. fa-film, fa-music, fa-futbol" required>
                <span style="font-size: 0.75rem; color: var(--text-muted); margin-top: 4px; display: block;">Use standard FontAwesome class names (like `fa-film`, `fa-music`, `fa-futbol`, `fa-masks-theater`).</span>
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Description Details</label>
                <textarea name="description" id="description" class="form-control" placeholder="Write description overview for browse grids..."><?php echo $editCategory ? htmlspecialchars($editCategory['description']) : ''; ?></textarea>
            </div>

            <button type="submit" class="admin-btn admin-btn-primary" style="margin-top: 15px;"><i class="fas fa-save"></i> Save Category</button>
        </form>
    </div>
<?php else: ?>
    <!-- List UI Panel -->
    <div class="admin-table-card animate-fadeInUp">
        <div class="admin-table-header">
            <h3><i class="fas fa-tags"></i> Tag Categories</h3>
        </div>

        <?php if ($categoriesResult && $categoriesResult->num_rows > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Icon Icon</th>
                        <th>Category Name</th>
                        <th>Description Details</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($cat = $categoriesResult->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <div class="sidebar-avatar" style="width: 36px; height: 36px; font-size: 1rem; border-radius: 8px; background: rgba(108, 99, 255, 0.15); color: #8B83FF;">
                                    <i class="fas <?php echo htmlspecialchars($cat['icon']); ?>"></i>
                                </div>
                            </td>
                            <td><strong style="color: #FFFFFE;"><?php echo htmlspecialchars($cat['name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($cat['description'] ?: 'N/A'); ?></td>
                            <td style="text-align: right;">
                                <div class="admin-actions" style="justify-content: flex-end;">
                                    <a href="?action=edit&id=<?php echo $cat['id']; ?>" class="admin-btn admin-btn-outline admin-btn-sm" title="Edit Category"><i class="fas fa-edit"></i> Edit</a>
                                    
                                    <button onclick="confirmDelete('?action=delete&id=<?php echo $cat['id']; ?>', 'Are you sure you want to delete this category? Make sure no active events are scheduling under it.')" 
                                            class="admin-btn admin-btn-danger admin-btn-sm" 
                                            title="Delete Category">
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
                <i class="fas fa-tags"></i>
                <h3>No Registered Categories Found</h3>
                <p>Register first category genre tag to start scheduling event listings.</p>
                <a href="?action=add" class="admin-btn admin-btn-primary"><i class="fas fa-plus"></i> Add First Category</a>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
