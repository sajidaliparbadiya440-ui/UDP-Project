<?php
/**
 * Auth Form Handler
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . SITE_URL);
    exit();
}

// Verify CSRF Token
if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
    setFlashMessage('error', 'Security verification failed. Please try again.');
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}

$action = isset($_POST['action']) ? trim($_POST['action']) : '';

if ($action === 'login') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    // Search user
    $stmt = $conn->prepare("SELECT id, name, email, password, role, is_active FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Check if user is active
        if ($user['is_active'] == 0) {
            setFlashMessage('error', 'Your account has been deactivated. Please contact support.');
            header('Location: login.php');
            exit();
        }

        // Verify password
        if (password_verify($password, $user['password'])) {
            // Set sessions
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];

            setFlashMessage('success', "Welcome back, {$user['name']}!");

            // Redirect based on role
            if ($user['role'] === 'admin') {
                header('Location: ' . SITE_URL . '/admin/index.php');
            } else {
                header('Location: ' . SITE_URL . '/user/dashboard.php');
            }
            exit();
        }
    }

    setFlashMessage('error', 'Invalid email or password.');
    header('Location: login.php');
    exit();
}

if ($action === 'register') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    // Validation checks
    if (empty($name) || empty($email) || empty($phone) || empty($password)) {
        setFlashMessage('error', 'All fields are required.');
        header('Location: register.php');
        exit();
    }

    if ($password !== $confirmPassword) {
        setFlashMessage('error', 'Passwords do not match.');
        header('Location: register.php');
        exit();
    }

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        setFlashMessage('error', 'An account with this email address already exists.');
        header('Location: register.php');
        exit();
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Insert user
    $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, 'user')");
    $stmt->bind_param("ssss", $name, $email, $phone, $hashedPassword);

    if ($stmt->execute()) {
        setFlashMessage('success', 'Registration successful! You can now log in.');
        header('Location: login.php');
        exit();
    } else {
        setFlashMessage('error', 'Something went wrong. Please try again.');
        header('Location: register.php');
        exit();
    }
}

// Default redirect
header('Location: ' . SITE_URL);
exit();
?>
