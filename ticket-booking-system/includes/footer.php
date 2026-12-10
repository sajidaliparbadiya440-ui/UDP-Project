<?php
$isAdminPage = (basename(dirname($_SERVER['PHP_SELF'])) === 'admin' || strpos($_SERVER['PHP_SELF'], '/admin/') !== false);
?>

<?php if ($isAdminPage): ?>
        </div><!-- /.admin-content -->
    </div><!-- /#adminMain -->

    <!-- Admin JavaScript -->
    <script src="<?php echo SITE_URL; ?>/assets/js/admin.js"></script>
    <script src="<?php echo SITE_URL; ?>/assets/js/validation.js"></script>
    <?php if (isset($extraJS)): ?>
        <script src="<?php echo SITE_URL; ?>/assets/js/<?php echo $extraJS; ?>"></script>
    <?php endif; ?>
</body>
</html>
<?php return; ?>
<?php endif; ?>

    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <!-- About -->
                <div class="footer-col">
                    <div class="footer-logo">
                        <i class="fas fa-ticket-alt"></i>
                        <span>Ticket<strong>Book</strong></span>
                    </div>
                    <p class="footer-about">Your one-stop destination for booking tickets to the best events. Movies, concerts, sports, and more — all at your fingertips.</p>
                    <div class="footer-social">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="<?php echo SITE_URL; ?>">Home</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/user/movies.php">Movies</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/user/events.php">Browse Events</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/user/contact.php">Contact Us</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/auth/login.php">Login</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/auth/register.php">Register</a></li>
                    </ul>
                </div>

                <!-- Event Categories -->
                <div class="footer-col">
                    <h4>Categories</h4>
                    <ul>
                        <li><a href="<?php echo SITE_URL; ?>/user/movies.php"><i class="fas fa-film"></i> Movies</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/user/events.php?category=2"><i class="fas fa-music"></i> Concerts</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/user/events.php?category=3"><i class="fas fa-futbol"></i> Sports</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/user/events.php?category=4"><i class="fas fa-masks-theater"></i> Theater</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/user/events.php?category=5"><i class="fas fa-graduation-cap"></i> College Events</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="footer-col">
                    <h4>Contact Us</h4>
                    <ul class="footer-contact">
                        <li><i class="fas fa-map-marker-alt"></i> University Campus, Main Road</li>
                        <li><i class="fas fa-phone"></i> +91 98765 43210</li>
                        <li><i class="fas fa-envelope"></i> info@ticketbook.com</li>
                        <li><i class="fas fa-clock"></i> Mon - Sat: 9AM - 6PM</li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> TicketBook. All Rights Reserved. | College Project</p>
            </div>
        </div>
    </footer>

    <!-- Rule-Based Virtual Assistant Chatbot (No AI API required) -->
    <?php require_once __DIR__ . '/chatbot.php'; ?>

    <!-- Main JavaScript -->
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
    <script src="<?php echo SITE_URL; ?>/assets/js/validation.js"></script>
    <?php if (isset($extraJS)): ?>
        <script src="<?php echo SITE_URL; ?>/assets/js/<?php echo $extraJS; ?>"></script>
    <?php endif; ?>
</body>
</html>
