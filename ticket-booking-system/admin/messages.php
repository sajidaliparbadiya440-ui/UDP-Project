<?php
/**
 * Admin Manage Contact Messages
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

// Access guard
requireAdmin();

$action = isset($_GET['action']) ? sanitize($_GET['action']) : '';
$msgId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Mark as Read / Unread Handler
if ($action === 'toggle_read' && $msgId > 0) {
    $currentStatus = (int)$_GET['current'];
    $newStatus = ($currentStatus === 1) ? 0 : 1;

    $stmt = $conn->prepare("UPDATE contact_messages SET is_read = ? WHERE id = ?");
    $stmt->bind_param("ii", $newStatus, $msgId);
    if ($stmt->execute()) {
        setFlashMessage('success', 'Message marked ' . ($newStatus === 1 ? 'read' : 'unread') . ' successfully.');
    } else {
        setFlashMessage('error', 'Failed to update message status.');
    }
    header('Location: messages.php');
    exit();
}

// Delete Message Handler
if ($action === 'delete' && $msgId > 0) {
    $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
    $stmt->bind_param("i", $msgId);
    if ($stmt->execute()) {
        setFlashMessage('success', 'Contact message deleted successfully.');
    } else {
        setFlashMessage('error', 'Failed to delete the message.');
    }
    header('Location: messages.php');
    exit();
}

// Fetch all messages list
$messagesResult = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");

$pageTitle = 'Feedback Messages';
require_once '../includes/admin_header.php';
?>

<div class="admin-page-header">
    <div>
        <h1>Feedback Messages</h1>
        <p>Review contact forms inquiries, read feedbacks, and reply to college students.</p>
    </div>
</div>

<!-- Messages list card -->
<div class="admin-table-card animate-fadeInUp">
    <div class="admin-table-header">
        <h3><i class="fas fa-envelope"></i> Student Inquiries</h3>
    </div>

    <?php if ($messagesResult && $messagesResult->num_rows > 0): ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Sender Name</th>
                    <th>Email Address</th>
                    <th>Inquiry Subject</th>
                    <th>Message details</th>
                    <th>Submitted On</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($msg = $messagesResult->fetch_assoc()): ?>
                    <tr style="<?php echo ($msg['is_read'] == 0) ? 'background: rgba(108, 99, 255, 0.03);' : ''; ?>">
                        <td>
                            <div style="font-weight: 600; color: #FFFFFE;"><?php echo htmlspecialchars($msg['name']); ?></div>
                        </td>
                        <td><a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>" style="color: var(--primary-light);"><?php echo htmlspecialchars($msg['email']); ?></a></td>
                        <td><strong style="color: #FFFFFE;"><?php echo htmlspecialchars($msg['subject']); ?></strong></td>
                        <td style="max-width: 300px;"><?php echo nl2br(htmlspecialchars($msg['message'])); ?></td>
                        <td><?php echo date('M d, Y h:i A', strtotime($msg['created_at'])); ?></td>
                        <td>
                            <span class="admin-badge <?php echo ($msg['is_read'] == 1) ? 'admin-badge-success' : 'admin-badge-warning'; ?>">
                                <?php echo ($msg['is_read'] == 1) ? 'Read' : 'New / Unread'; ?>
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div class="admin-actions" style="justify-content: flex-end;">
                                <!-- Toggle read/unread -->
                                <a href="messages.php?action=toggle_read&id=<?php echo $msg['id']; ?>&current=<?php echo $msg['is_read']; ?>" 
                                   class="admin-btn admin-btn-outline admin-btn-sm" 
                                   title="Mark <?php echo ($msg['is_read'] == 1) ? 'Unread' : 'Read'; ?>">
                                    <i class="fas <?php echo ($msg['is_read'] == 1) ? 'fa-envelope' : 'fa-envelope-open'; ?>"></i>
                                </a>

                                <!-- Delete -->
                                <button onclick="confirmDelete('messages.php?action=delete&id=<?php echo $msg['id']; ?>', 'Are you sure you want to delete this message? This action is permanent.')" 
                                        class="admin-btn admin-btn-danger admin-btn-sm" 
                                        title="Delete Message">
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
            <i class="fas fa-mail-bulk"></i>
            <h3>No Feedback Messages</h3>
            <p>Any inquiry submissions sent via the Contact page will be routed here.</p>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
