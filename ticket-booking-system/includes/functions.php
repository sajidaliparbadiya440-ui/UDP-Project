<?php
/**
 * Helper Functions
 * Ticket Booking System - College Project
 */

/**
 * Sanitize user input
 */
function sanitize($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    $data = $conn->real_escape_string($data);
    return $data;
}

/**
 * Generate unique booking reference
 */
function generateBookingRef() {
    $year = date('Y');
    $random = str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT);
    return "TKT-{$year}-{$random}";
}

/**
 * Generate unique transaction ID
 */
function generateTransactionId($method) {
    $prefix = strtoupper($method);
    $date = date('Ymd');
    $random = str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);
    return "TXN-{$prefix}-{$date}-{$random}";
}

/**
 * Format date for display
 */
function formatDate($date) {
    return date('M d, Y', strtotime($date));
}

/**
 * Format time for display
 */
function formatTime($time) {
    return date('h:i A', strtotime($time));
}

/**
 * Format currency
 */
function formatCurrency($amount) {
    return '₹' . number_format($amount, 2);
}

/**
 * Set flash message
 */
function setFlashMessage($type, $message) {
    $_SESSION['flash_' . $type] = $message;
}

/**
 * Get and clear flash message
 */
function getFlashMessage($type) {
    $key = 'flash_' . $type;
    if (isset($_SESSION[$key])) {
        $message = $_SESSION[$key];
        unset($_SESSION[$key]);
        return $message;
    }
    return null;
}

/**
 * Display flash messages
 */
function displayFlashMessages() {
    $types = ['success', 'error', 'warning', 'info'];
    foreach ($types as $type) {
        $message = getFlashMessage($type);
        if ($message) {
            $iconMap = [
                'success' => 'fa-check-circle',
                'error' => 'fa-exclamation-circle',
                'warning' => 'fa-exclamation-triangle',
                'info' => 'fa-info-circle'
            ];
            $icon = $iconMap[$type] ?? 'fa-info-circle';
            echo '<div class="alert alert-' . $type . '" id="flash-alert">';
            echo '<i class="fas ' . $icon . '"></i>';
            echo '<span>' . $message . '</span>';
            echo '<button class="alert-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>';
            echo '</div>';
        }
    }
}

/**
 * Get status badge HTML
 */
function getStatusBadge($status) {
    $badges = [
        'active' => '<span class="badge badge-success">Active</span>',
        'confirmed' => '<span class="badge badge-success">Confirmed</span>',
        'pending' => '<span class="badge badge-warning">Pending</span>',
        'cancelled' => '<span class="badge badge-danger">Cancelled</span>',
        'completed' => '<span class="badge badge-info">Completed</span>',
        'success' => '<span class="badge badge-success">Success</span>',
        'failed' => '<span class="badge badge-danger">Failed</span>',
    ];
    return $badges[$status] ?? '<span class="badge">' . ucfirst($status) . '</span>';
}

/**
 * Truncate text
 */
function truncateText($text, $length = 100) {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

/**
 * Generate CSRF token
 */
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Get CSRF hidden input field
 */
function csrfField() {
    return '<input type="hidden" name="csrf_token" value="' . generateCSRFToken() . '">';
}

/**
 * Time ago format
 */
function timeAgo($datetime) {
    $now = new DateTime();
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    if ($diff->y > 0) return $diff->y . ' year' . ($diff->y > 1 ? 's' : '') . ' ago';
    if ($diff->m > 0) return $diff->m . ' month' . ($diff->m > 1 ? 's' : '') . ' ago';
    if ($diff->d > 0) return $diff->d . ' day' . ($diff->d > 1 ? 's' : '') . ' ago';
    if ($diff->h > 0) return $diff->h . ' hour' . ($diff->h > 1 ? 's' : '') . ' ago';
    if ($diff->i > 0) return $diff->i . ' minute' . ($diff->i > 1 ? 's' : '') . ' ago';
    return 'Just now';
}
?>
