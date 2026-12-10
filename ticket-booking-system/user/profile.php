<?php
/**
 * User Profile Settings
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

// Access guard
requireLogin();

$userId = getCurrentUserId();

// Fetch current user details
$stmt = $conn->prepare("SELECT name, email, phone FROM users WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Process profile update or password edit POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        setFlashMessage('error', 'Security check failed. Please try again.');
        header('Location: profile.php');
        exit();
    }

    $action = isset($_POST['action']) ? sanitize($_POST['action']) : '';

    // 1. Update Profile Info
    if ($action === 'update_info') {
        $name = sanitize($_POST['name']);
        $email = sanitize($_POST['email']);
        $phone = sanitize($_POST['phone']);

        if (empty($name) || empty($email) || empty($phone)) {
            setFlashMessage('error', 'All fields are required.');
            header('Location: profile.php');
            exit();
        }

        // Email uniqueness check
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $checkStmt->bind_param("si", $email, $userId);
        $checkStmt->execute();
        if ($checkStmt->get_result()->num_rows > 0) {
            setFlashMessage('error', 'This email is already in use by another account.');
            header('Location: profile.php');
            exit();
        }

        // Update database
        $updateStmt = $conn->prepare("UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?");
        $updateStmt->bind_param("sssi", $name, $email, $phone, $userId);
        
        if ($updateStmt->execute()) {
            // Update active session metadata
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;

            setFlashMessage('success', 'Profile information updated successfully.');
        } else {
            setFlashMessage('error', 'Failed to update profile info. Please try again.');
        }
        header('Location: profile.php');
        exit();
    }

    // 2. Change Password
    if ($action === 'change_password') {
        $currentPassword = $_POST['current_password'];
        $newPassword = $_POST['new_password'];
        $confirmPassword = $_POST['confirm_password'];

        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            setFlashMessage('error', 'All password fields are required.');
            header('Location: profile.php');
            exit();
        }

        if ($newPassword !== $confirmPassword) {
            setFlashMessage('error', 'New passwords do not match.');
            header('Location: profile.php');
            exit();
        }

        // Verify current password first
        $verifyStmt = $conn->prepare("SELECT password FROM users WHERE id = ? LIMIT 1");
        $verifyStmt->bind_param("i", $userId);
        $verifyStmt->execute();
        $storedHash = $verifyStmt->get_result()->fetch_assoc()['password'];

        if (!password_verify($currentPassword, $storedHash)) {
            setFlashMessage('error', 'Incorrect current password.');
            header('Location: profile.php');
            exit();
        }

        // Hash new password and save
        $hashedNew = password_hash($newPassword, PASSWORD_BCRYPT);
        $changeStmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $changeStmt->bind_param("si", $hashedNew, $userId);

        if ($changeStmt->execute()) {
            setFlashMessage('success', 'Password changed successfully.');
        } else {
            setFlashMessage('error', 'Failed to update password. Try again.');
        }
        header('Location: profile.php');
        exit();
    }
}

$pageTitle = 'Profile Settings';
require_once '../includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <div class="page-header-content animate-fadeIn">
            <h1>Account Settings</h1>
            <div class="breadcrumb">
                <a href="<?php echo SITE_URL; ?>">Home</a>
                <i class="fas fa-chevron-right"></i>
                <a href="dashboard.php">Dashboard</a>
                <i class="fas fa-chevron-right"></i>
                <span>Profile</span>
            </div>
        </div>
    </div>
</div>

<section class="section" style="padding: 40px 0 80px;">
    <div class="container">
        <div class="profile-grid">
            <!-- Profile Sidebar card -->
            <div class="animate-fadeInUp">
                <div class="booking-card" style="padding: 30px; text-align: center; margin-bottom: 30px;">
                    <div class="profile-avatar-large">
                        <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                    </div>
                    <h3 style="margin-bottom: 4px; font-family: var(--font-heading); font-size: 1.25rem;"><?php echo htmlspecialchars($user['name']); ?></h3>
                    <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 20px;"><?php echo htmlspecialchars($user['email']); ?></p>
                    <span class="badge badge-primary"><?php echo ucfirst(getCurrentUserRole()); ?></span>
                </div>
            </div>

            <!-- Profile forms -->
            <div class="animate-fadeInUp" style="animation-delay: 0.1s;">
                <!-- Profile Information Card -->
                <div class="booking-card" style="padding: 30px; margin-bottom: 30px;">
                    <h3 style="margin-bottom: 24px; font-family: var(--font-heading);"><i class="fas fa-user-edit" style="color: var(--primary-light); margin-right: 8px;"></i> Profile Information</h3>
                    
                    <form action="" method="POST">
                        <?php echo csrfField(); ?>
                        <input type="hidden" name="action" value="update_info">

                        <div class="form-group">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" name="name" id="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required autocomplete="name">
                        </div>

                        <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="form-group">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" name="email" id="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required autocomplete="email">
                            </div>

                            <div class="form-group">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" name="phone" id="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" required autocomplete="tel">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" style="margin-top: 10px;"><i class="fas fa-save"></i> Save Changes</button>
                    </form>
                </div>

                <!-- Password modification card -->
                <div class="booking-card" style="padding: 30px;">
                    <h3 style="margin-bottom: 24px; font-family: var(--font-heading);"><i class="fas fa-key" style="color: var(--primary-light); margin-right: 8px;"></i> Change Password</h3>
                    
                    <form action="" method="POST">
                        <?php echo csrfField(); ?>
                        <input type="hidden" name="action" value="change_password">

                        <div class="form-group">
                            <label for="current_password" class="form-label">Current Password</label>
                            <div class="form-icon-input">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="current_password" id="current_password" class="form-control" required placeholder="••••••••">
                            </div>
                        </div>

                        <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="form-group">
                                <label for="new_password" class="form-label">New Password</label>
                                <div class="form-icon-input">
                                    <i class="fas fa-lock"></i>
                                    <input type="password" name="new_password" id="new_password" class="form-control" required placeholder="••••••••">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="confirm_password" class="form-label">Confirm New Password</label>
                                <div class="form-icon-input">
                                    <i class="fas fa-lock"></i>
                                    <input type="password" name="confirm_password" id="confirm_password" class="form-control" required placeholder="••••••••">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" style="margin-top: 10px;"><i class="fas fa-key"></i> Update Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
