<?php
/**
 * Admin Manage Users
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

// Access guard
requireAdmin();

// Toggle user status active/inactive handler
if (isset($_GET['action']) && $_GET['action'] === 'toggle_active') {
    $targetUserId = (int)$_GET['id'];
    $currentActive = (int)$_GET['current'];
    $newActive = ($currentActive === 1) ? 0 : 1;

    // Prevent self blocking
    if ($targetUserId === (int)getCurrentUserId()) {
        setFlashMessage('error', 'You cannot deactivate your own account.');
    } else {
        $stmt = $conn->prepare("UPDATE users SET is_active = ? WHERE id = ?");
        $stmt->bind_param("ii", $newActive, $targetUserId);
        if ($stmt->execute()) {
            setFlashMessage('success', 'User account status updated successfully.');
        } else {
            setFlashMessage('error', 'Failed to update user account status.');
        }
    }
    header('Location: manage_users.php');
    exit();
}

// Toggle user role handler (admin/user)
if (isset($_GET['action']) && $_GET['action'] === 'toggle_role') {
    $targetUserId = (int)$_GET['id'];
    $currentRole = sanitize($_GET['current']);
    $newRole = ($currentRole === 'admin') ? 'user' : 'admin';

    // Prevent self role change
    if ($targetUserId === (int)getCurrentUserId()) {
        setFlashMessage('error', 'You cannot change your own role privileges.');
    } else {
        $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->bind_param("si", $newRole, $targetUserId);
        if ($stmt->execute()) {
            setFlashMessage('success', 'User role privilege modified successfully.');
        } else {
            setFlashMessage('error', 'Failed to change user role.');
        }
    }
    header('Location: manage_users.php');
    exit();
}

// Fetch all users list
$usersResult = $conn->query("SELECT * FROM users ORDER BY created_at DESC");

$pageTitle = 'Manage Users';
require_once '../includes/admin_header.php';
?>

<div class="admin-page-header">
    <div>
        <h1>Manage Users</h1>
        <p>Manage college member profiles, toggle administrative roles, or suspend account accesses.</p>
    </div>
</div>

<!-- Users table card -->
<div class="admin-table-card animate-fadeInUp">
    <div class="admin-table-header">
        <h3><i class="fas fa-users"></i> Registered Members</h3>
    </div>

    <?php if ($usersResult && $usersResult->num_rows > 0): ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>User Profile</th>
                    <th>Email Address</th>
                    <th>Phone Number</th>
                    <th>Role Privilege</th>
                    <th>Registered On</th>
                    <th>Account Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($user = $usersResult->fetch_assoc()): ?>
                    <?php 
                        $isSelf = ((int)$user['id'] === (int)getCurrentUserId());
                    ?>
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div class="sidebar-avatar" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                    <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                                </div>
                                <div style="font-weight: 600; color: #FFFFFE;">
                                    <?php echo htmlspecialchars($user['name']); ?> <?php echo $isSelf ? '<span style="font-size: 0.75rem; color:#6B6D8A;">(You)</span>' : ''; ?>
                                </div>
                            </div>
                        </td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['phone'] ?: 'N/A'); ?></td>
                        <td>
                            <span class="admin-badge <?php echo ($user['role'] === 'admin') ? 'admin-badge-danger' : 'admin-badge-info'; ?>">
                                <?php echo ucfirst($user['role']); ?>
                            </span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                        <td>
                            <span class="admin-badge <?php echo ($user['is_active'] == 1) ? 'admin-badge-success' : 'admin-badge-danger'; ?>">
                                <?php echo ($user['is_active'] == 1) ? 'Active' : 'Suspended'; ?>
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div class="admin-actions" style="justify-content: flex-end;">
                                <?php if (!$isSelf): ?>
                                    <!-- Toggle Role -->
                                    <button onclick="confirmAction('manage_users.php?action=toggle_role&id=<?php echo $user['id']; ?>&current=<?php echo $user['role']; ?>', 'Are you sure you want to change this user\'s access privilege to <?php echo ($user['role'] === 'admin') ? 'User' : 'Admin'; ?>?')" 
                                            class="admin-btn admin-btn-outline admin-btn-sm" 
                                            title="Change Role">
                                        <i class="fas fa-user-shield"></i> Privilege
                                    </button>

                                    <!-- Toggle Status -->
                                    <button onclick="confirmAction('manage_users.php?action=toggle_active&id=<?php echo $user['id']; ?>&current=<?php echo $user['is_active']; ?>', 'Are you sure you want to <?php echo ($user['is_active'] == 1) ? 'Deactivate' : 'Activate'; ?> this account access?')" 
                                            class="admin-btn <?php echo ($user['is_active'] == 1) ? 'admin-btn-danger' : 'admin-btn-success'; ?> admin-btn-sm" 
                                            title="Toggle Active Status">
                                        <i class="fas <?php echo ($user['is_active'] == 1) ? 'fa-user-slash' : 'fa-user-check'; ?>"></i> <?php echo ($user['is_active'] == 1) ? 'Block' : 'Unblock'; ?>
                                    </button>
                                <?php else: ?>
                                    <span style="font-size: 0.8rem; color: #6B6D8A; font-style: italic;">No overrides allowed</span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="admin-empty">
            <i class="fas fa-users-slash"></i>
            <h3>No Members Found</h3>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
