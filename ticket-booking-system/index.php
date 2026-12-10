<?php
/**
 * Landing / Home Page
 * Ticket Booking System - College Project
 */

require_once 'config/database.php';
require_once 'config/session.php';
require_once 'includes/functions.php';

// Get movies category ID
$moviesCatResult = $conn->query("SELECT id FROM categories WHERE name = 'Movies' LIMIT 1");
$moviesCatId = $moviesCatResult && $moviesCatResult->num_rows > 0 ? $moviesCatResult->fetch_assoc()['id'] : 1;

// Fetch now-showing movies
$nowShowingQuery = "SELECT e.*, md.genre, md.language, md.duration_mins, md.rating, md.imdb_score, v.name as venue_name
                    FROM events e
                    LEFT JOIN movie_details md ON e.id = md.event_id
                    LEFT JOIN venues v ON e.venue_id = v.id
                    WHERE e.status = 'active' AND e.category_id = $moviesCatId AND e.event_date >= CURDATE()
                    ORDER BY e.featured DESC, e.event_date ASC LIMIT 6";
$nowShowingResult = $conn->query($nowShowingQuery);

// Fetch featured events (non-movie)
$query = "SELECT e.*, c.name as category_name, c.icon as category_icon, v.name as venue_name, v.location as venue_location 
          FROM events e
          LEFT JOIN categories c ON e.category_id = c.id
          LEFT JOIN venues v ON e.venue_id = v.id
          WHERE e.status = 'active' AND e.featured = 1 AND e.event_date >= CURDATE() AND e.category_id != $moviesCatId
          ORDER BY e.event_date ASC LIMIT 6";
$featured_result = $conn->query($query);

// Fetch all categories
$categories_result = $conn->query("SELECT * FROM categories LIMIT 5");

// Count stats
$events_count = $conn->query("SELECT COUNT(*) as count FROM events WHERE status = 'active'")->fetch_assoc()['count'];
$bookings_count = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'confirmed'")->fetch_assoc()['count'];
$users_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'")->fetch_assoc()['count'];
$venues_count = $conn->query("SELECT COUNT(*) as count FROM venues")->fetch_assoc()['count'];
$movies_count = $conn->query("SELECT COUNT(*) as count FROM events WHERE category_id = $moviesCatId AND status = 'active'")->fetch_assoc()['count'];

$pageTitle = 'Home';
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-grid"></div>
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge animate-fadeInDown">
                <i class="fas fa-bullhorn"></i>
                <span>Movies & College Event Season is Live!</span>
            </div>
            <h1 class="animate-fadeInUp">Book Your Next <span class="text-gradient">Memorable Experience</span></h1>
            <p class="hero-desc animate-fadeInUp">Discover movies, college fests, live concerts, sports tournaments & theatrical performances. Book tickets instantly and experience the magic!</p>
            <div class="hero-actions animate-fadeInUp">
                <a href="<?php echo SITE_URL; ?>/user/movies.php" class="btn btn-primary btn-lg"><i class="fas fa-film"></i> Browse Movies</a>
                <a href="<?php echo SITE_URL; ?>/user/events.php" class="btn btn-outline-light btn-lg"><i class="fas fa-calendar-alt"></i> Browse Events</a>
            </div>
            
            <div class="hero-stats animate-fadeInUp">
                <div class="hero-stat">
                    <div class="hero-stat-value" data-counter="<?php echo $movies_count; ?>" data-suffix="+">0+</div>
                    <div class="hero-stat-label">Movies Showing</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-value" data-counter="<?php echo $events_count; ?>" data-suffix="+">0+</div>
                    <div class="hero-stat-label">Active Events</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-value" data-counter="<?php echo $bookings_count; ?>" data-suffix="+">0+</div>
                    <div class="hero-stat-label">Tickets Booked</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Floating Decorative Shapes -->
    <div class="hero-shapes">
        <div class="hero-shape hero-shape-1"></div>
        <div class="hero-shape hero-shape-2"></div>
        <div class="hero-shape hero-shape-3"></div>
    </div>
</section>

<!-- Categories Section -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle"><i class="fas fa-tags"></i> Categories</span>
            <h2 class="section-title">Browse by Category</h2>
            <p class="section-desc">Find events based on your interests and preferences</p>
        </div>

        <div class="categories-grid">
            <?php if ($categories_result && $categories_result->num_rows > 0): ?>
                <?php while ($cat = $categories_result->fetch_assoc()): ?>
                    <a href="<?php echo SITE_URL; ?>/user/events.php?category=<?php echo $cat['id']; ?>" class="category-card animate-on-scroll">
                        <div class="category-icon">
                            <i class="fas <?php echo $cat['icon']; ?>"></i>
                        </div>
                        <h3><?php echo $cat['name']; ?></h3>
                        <p><?php echo truncateText($cat['description'], 45); ?></p>
                    </a>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center">No categories found.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- NOW SHOWING MOVIES Section -->
<?php if ($nowShowingResult && $nowShowingResult->num_rows > 0): ?>
<section class="section" style="padding: 50px 0; background: linear-gradient(180deg, rgba(108,99,255,0.06) 0%, transparent 100%); border-top: 1px solid var(--border-light);">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle"><i class="fas fa-film"></i> Cinema</span>
            <h2 class="section-title">Now Showing Movies</h2>
            <p class="section-desc">Latest blockbusters & premieres screening now. Reserve your seats before they sell out!</p>
        </div>

        <div class="now-showing-strip">
            <?php while ($movie = $nowShowingResult->fetch_assoc()): ?>
                <a href="<?php echo SITE_URL; ?>/user/movie_detail.php?id=<?php echo $movie['id']; ?>" class="now-showing-card">
                    <div class="now-showing-poster">
                        <img src="<?php echo htmlspecialchars($movie['image']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>">
                        <div class="now-showing-overlay">
                            <span class="btn btn-primary btn-sm"><i class="fas fa-ticket-alt"></i> Book</span>
                        </div>
                        <?php if (!empty($movie['imdb_score']) && $movie['imdb_score'] > 0): ?>
                            <div class="imdb-badge"><i class="fas fa-star"></i> <?php echo number_format($movie['imdb_score'], 1); ?></div>
                        <?php endif; ?>
                        <?php if (!empty($movie['rating'])): ?>
                            <div class="cert-badge"><?php echo htmlspecialchars($movie['rating']); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="now-showing-info">
                        <h4><?php echo htmlspecialchars($movie['title']); ?></h4>
                        <span class="now-showing-meta">
                            <?php if (!empty($movie['language'])): ?>
                                <i class="fas fa-globe"></i> <?php echo htmlspecialchars(explode(',', $movie['language'])[0]); ?>
                            <?php endif; ?>
                            <?php if (!empty($movie['duration_mins']) && $movie['duration_mins'] > 0): ?>
                                &bull; <?php echo $movie['duration_mins']; ?>m
                            <?php endif; ?>
                        </span>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>

        <div class="text-center" style="margin-top: 36px;">
            <a href="<?php echo SITE_URL; ?>/user/movies.php" class="btn btn-outline"><i class="fas fa-film"></i> View All Movies</a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Featured EVENTS Section -->
<section class="section" style="background: rgba(255, 255, 255, 0.02); border-top: 1px solid var(--border-light); border-bottom: 1px solid var(--border-light);">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle"><i class="fas fa-star"></i> Featured</span>
            <h2 class="section-title">Upcoming Featured Events</h2>
            <p class="section-desc">Concerts, sports tournaments, college fests & theatrical performances you won't want to miss!</p>
        </div>

        <div class="events-grid">
            <?php if ($featured_result && $featured_result->num_rows > 0): ?>
                <?php while ($event = $featured_result->fetch_assoc()): ?>
                    <div class="card animate-on-scroll">
                        <div class="card-img-wrapper">
                            <span class="card-category badge badge-primary">
                                <i class="fas <?php echo $event['category_icon'] ?? 'fa-tag'; ?>"></i> 
                                <?php echo htmlspecialchars($event['category_name']); ?>
                            </span>
                            <img src="<?php echo htmlspecialchars($event['image']); ?>" alt="<?php echo htmlspecialchars($event['title']); ?>" class="card-img">
                        </div>
                        <div class="card-body">
                            <h3 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h3>
                            <p class="card-text"><?php echo truncateText(htmlspecialchars($event['description']), 90); ?></p>
                            
                            <div class="card-meta">
                                <div class="card-meta-item">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span><?php echo formatDate($event['event_date']); ?></span>
                                </div>
                                <div class="card-meta-item">
                                    <i class="fas fa-clock"></i>
                                    <span><?php echo formatTime($event['event_time']); ?></span>
                                </div>
                                <div class="card-meta-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span><?php echo htmlspecialchars($event['venue_name']); ?></span>
                                </div>
                            </div>
                            
                            <div class="card-footer">
                                <div class="card-price">
                                    <?php echo formatCurrency($event['price']); ?>
                                </div>
                                <a href="<?php echo SITE_URL; ?>/user/event_detail.php?id=<?php echo $event['id']; ?>" class="btn btn-primary btn-sm">Get Tickets</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state" style="grid-column: 1 / -1;">
                    <i class="fas fa-calendar-times"></i>
                    <h3>No Featured Events</h3>
                    <p>Check back soon for upcoming events!</p>
                    <a href="<?php echo SITE_URL; ?>/user/events.php" class="btn btn-primary btn-sm">Browse All Events</a>
                </div>
            <?php endif; ?>
        </div>
        
        <?php if ($featured_result && $featured_result->num_rows > 0): ?>
            <div class="text-center" style="margin-top: 50px;">
                <a href="<?php echo SITE_URL; ?>/user/events.php" class="btn btn-outline"><i class="fas fa-calendar-alt"></i> View All Events</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- How It Works Section -->
<section class="section" id="how-it-works">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle"><i class="fas fa-info-circle"></i> Guide</span>
            <h2 class="section-title">How It Works</h2>
            <p class="section-desc">Booking your tickets is simple, fast, and secure. Follow these three easy steps:</p>
        </div>

        <div class="steps-grid">
            <div class="step-card animate-on-scroll">
                <div class="step-number">1</div>
                <h3>Browse Events</h3>
                <p>Explore a wide variety of movies, fests, sports events, concert shows, and college activities happening in your campus.</p>
            </div>
            
            <div class="step-card animate-on-scroll" style="animation-delay: 0.2s;">
                <div class="step-number">2</div>
                <h3>Choose & Book</h3>
                <p>Select your favorite event, choose the number of tickets, pick your payment mode, and submit simulated transaction.</p>
            </div>
            
            <div class="step-card animate-on-scroll" style="animation-delay: 0.4s;">
                <div class="step-number">3</div>
                <h3>Get Your Ticket</h3>
                <p>Receive an instant confirmation reference code on-screen, download or print your physical ticket, and head to the venue!</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Grid Banner Section -->
<section class="section stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
                <div class="stat-value" data-counter="<?php echo $events_count; ?>">0</div>
                <div class="stat-label">Total Events</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-ticket-alt"></i></div>
                <div class="stat-value" data-counter="<?php echo $bookings_count; ?>">0</div>
                <div class="stat-label">Confirmed Bookings</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-value" data-counter="<?php echo $users_count; ?>">0</div>
                <div class="stat-label">Registered Members</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-building"></i></div>
                <div class="stat-value" data-counter="<?php echo $venues_count; ?>">0</div>
                <div class="stat-label">College Venues</div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
