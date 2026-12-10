<?php
/**
 * Contact Us Page
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

// Submit message POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        setFlashMessage('error', 'Security check failed. Please try again.');
        header('Location: contact.php');
        exit();
    }

    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        setFlashMessage('error', 'All fields are required.');
        header('Location: contact.php');
        exit();
    }

    // Insert into contact messages
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $message);

    if ($stmt->execute()) {
        setFlashMessage('success', 'Thank you! Your message has been sent successfully. We will get back to you soon.');
    } else {
        setFlashMessage('error', 'Failed to send message. Please try again.');
    }
    header('Location: contact.php');
    exit();
}

$pageTitle = 'Contact Us';
require_once '../includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <div class="page-header-content animate-fadeIn">
            <h1>Contact Us</h1>
            <div class="breadcrumb">
                <a href="<?php echo SITE_URL; ?>">Home</a>
                <i class="fas fa-chevron-right"></i>
                <span>Contact</span>
            </div>
        </div>
    </div>
</div>

<section class="section" style="padding: 40px 0 80px;">
    <div class="container">
        <div class="contact-grid">
            <!-- Left Column: Contact details card -->
            <div class="animate-fadeInUp">
                <div class="section-header" style="text-align: left; margin-bottom: 30px;">
                    <span class="section-subtitle"><i class="fas fa-headset"></i> Support</span>
                    <h2 class="section-title" style="font-size: 2rem;">Get in Touch with Us</h2>
                    <p class="section-desc" style="margin: 0; font-size: 1rem;">Have questions about booking tickets or want to host your own event on campus? Send us a message!</p>
                </div>

                <div class="contact-info-cards">
                    <!-- Location -->
                    <div class="contact-info-card">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h4>Our Address</h4>
                            <p>TicketBook Office, Block A, Main Campus Ground Road, University Hall</p>
                        </div>
                    </div>

                    <!-- Call info -->
                    <div class="contact-info-card">
                        <i class="fas fa-phone-alt"></i>
                        <div>
                            <h4>Phone Support</h4>
                            <p>+91 98765 43210 (Mon - Sat, 9:00 AM - 6:00 PM)</p>
                        </div>
                    </div>

                    <!-- Email info -->
                    <div class="contact-info-card">
                        <i class="fas fa-envelope-open-text"></i>
                        <div>
                            <h4>Email Inquiries</h4>
                            <p>support@ticketbook.com | info@ticketbook.com</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Interactive contact form -->
            <div class="animate-fadeInUp" style="animation-delay: 0.1s;">
                <div class="booking-card" style="padding: 35px;">
                    <h3 style="margin-bottom: 24px; font-family: var(--font-heading);"><i class="fas fa-paper-plane" style="color: var(--primary-light); margin-right: 8px;"></i> Send Message</h3>
                    
                    <form action="" method="POST" id="contactForm">
                        <?php echo csrfField(); ?>

                        <div class="form-group">
                            <label for="contactName" class="form-label">Full Name</label>
                            <input type="text" name="name" id="contactName" class="form-control" placeholder="Your Name" required>
                        </div>

                        <div class="form-group">
                            <label for="contactEmail" class="form-label">Email Address</label>
                            <input type="email" name="email" id="contactEmail" class="form-control" placeholder="yourname@example.com" required>
                        </div>

                        <div class="form-group">
                            <label for="contactSubject" class="form-label">Subject</label>
                            <input type="text" name="subject" id="contactSubject" class="form-control" placeholder="What is this regarding?" required>
                        </div>

                        <div class="form-group">
                            <label for="contactMessage" class="form-label">Message Details</label>
                            <textarea name="message" id="contactMessage" class="form-control" placeholder="Write your message details here..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-paper-plane"></i> Send Inquiry</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
