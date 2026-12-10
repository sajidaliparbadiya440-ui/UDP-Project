<?php
/**
 * Movie Detail Page
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: movies.php');
    exit();
}

// Fetch movie with details
$stmt = $conn->prepare("SELECT e.*, c.name as category_name, v.name as venue_name, v.location as venue_location, v.capacity,
                               md.genre, md.language, md.duration_mins, md.director, md.cast_info, md.rating, md.imdb_score, md.trailer_url
                        FROM events e
                        LEFT JOIN categories c ON e.category_id = c.id
                        LEFT JOIN venues v ON e.venue_id = v.id
                        LEFT JOIN movie_details md ON e.id = md.event_id
                        WHERE e.id = ? AND e.status = 'active'");
$stmt->bind_param("i", $id);
$stmt->execute();
$movie = $stmt->get_result()->fetch_assoc();

if (!$movie) {
    setFlashMessage('error', 'Movie not found or no longer available.');
    header('Location: movies.php');
    exit();
}

// Check if it's actually a movie category
$moviesCatResult = $conn->query("SELECT id FROM categories WHERE name = 'Movies' LIMIT 1");
$moviesCatId = $moviesCatResult ? $moviesCatResult->fetch_assoc()['id'] : 1;

// Fetch related movies
$relatedResult = $conn->query("SELECT e.*, md.genre, md.imdb_score, md.rating 
                                FROM events e 
                                LEFT JOIN movie_details md ON e.id = md.event_id
                                WHERE e.category_id = $moviesCatId AND e.id != $id AND e.status = 'active' AND e.event_date >= CURDATE()
                                ORDER BY e.featured DESC LIMIT 4");

$soldOut = ((int)$movie['available_seats'] <= 0);
$pageTitle = htmlspecialchars($movie['title']);
require_once '../includes/header.php';
?>

<!-- Movie Detail Hero -->
<div class="movie-detail-hero">
    <div class="movie-detail-bg" style="background-image: url('<?php echo htmlspecialchars($movie['image']); ?>')"></div>
    <div class="movie-detail-overlay"></div>
    <div class="container">
        <div class="movie-detail-content">
            <div class="movie-detail-poster">
                <img src="<?php echo htmlspecialchars($movie['image']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>">
                <?php if (!empty($movie['imdb_score']) && $movie['imdb_score'] > 0): ?>
                    <div class="movie-imdb-big"><i class="fas fa-star"></i> <?php echo number_format($movie['imdb_score'],1); ?>/10</div>
                <?php endif; ?>
            </div>
            <div class="movie-detail-info">
                <div class="movie-breadcrumb">
                    <a href="<?php echo SITE_URL; ?>">Home</a>
                    <i class="fas fa-chevron-right"></i>
                    <a href="<?php echo SITE_URL; ?>/user/movies.php">Movies</a>
                    <i class="fas fa-chevron-right"></i>
                    <span><?php echo htmlspecialchars($movie['title']); ?></span>
                </div>

                <?php if (!empty($movie['rating'])): ?>
                    <span class="cert-label"><?php echo htmlspecialchars($movie['rating']); ?></span>
                <?php endif; ?>

                <h1><?php echo htmlspecialchars($movie['title']); ?></h1>

                <!-- Genre Tags -->
                <?php if (!empty($movie['genre'])): ?>
                    <div class="movie-genre-tags" style="margin: 12px 0;">
                        <?php foreach (explode(',', $movie['genre']) as $g): ?>
                            <span class="genre-tag"><?php echo trim(htmlspecialchars($g)); ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Quick Info Row -->
                <div class="movie-quick-info">
                    <?php if (!empty($movie['language'])): ?>
                        <div class="movie-quick-item">
                            <i class="fas fa-globe"></i>
                            <div>
                                <small>Language</small>
                                <span><?php echo htmlspecialchars($movie['language']); ?></span>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($movie['duration_mins']) && $movie['duration_mins'] > 0): ?>
                        <div class="movie-quick-item">
                            <i class="fas fa-clock"></i>
                            <div>
                                <small>Duration</small>
                                <span><?php echo floor($movie['duration_mins']/60); ?>h <?php echo $movie['duration_mins']%60; ?>m</span>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="movie-quick-item">
                        <i class="fas fa-calendar-alt"></i>
                        <div>
                            <small>Show Date</small>
                            <span><?php echo formatDate($movie['event_date']); ?></span>
                        </div>
                    </div>
                    <div class="movie-quick-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <small>Show Time</small>
                            <span><?php echo formatTime($movie['event_time']); ?></span>
                        </div>
                    </div>
                    <div class="movie-quick-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <small>Venue</small>
                            <span><?php echo htmlspecialchars($movie['venue_name'] ?? 'TBA'); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Price and Booking -->
                <div class="movie-booking-bar">
                    <div class="movie-price-big">
                        <span class="price-label">Ticket Price</span>
                        <span class="price-value"><?php echo formatCurrency($movie['price']); ?></span>
                        <span class="price-per">per person</span>
                    </div>
                    <div class="movie-seats-status">
                        <?php if ($soldOut): ?>
                            <span class="seats-badge soldout"><i class="fas fa-times-circle"></i> Sold Out</span>
                        <?php elseif ($movie['available_seats'] < 50): ?>
                            <span class="seats-badge fast-filling"><i class="fas fa-fire"></i> <?php echo $movie['available_seats']; ?> seats left — Fast Filling!</span>
                        <?php else: ?>
                            <span class="seats-badge available"><i class="fas fa-check-circle"></i> <?php echo $movie['available_seats']; ?> seats available</span>
                        <?php endif; ?>
                    </div>
                    <?php if (!$soldOut): ?>
                        <?php if (isLoggedIn()): ?>
                            <a href="book_ticket.php?id=<?php echo $movie['id']; ?>" class="btn btn-primary btn-lg booking-btn">
                                <i class="fas fa-ticket-alt"></i> Book Tickets
                            </a>
                        <?php else: ?>
                            <a href="<?php echo SITE_URL; ?>/auth/login.php" class="btn btn-primary btn-lg booking-btn">
                                <i class="fas fa-sign-in-alt"></i> Login to Book
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <button class="btn btn-outline-light btn-lg" disabled>Sold Out</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Movie Details Body -->
<section class="section" style="padding: 50px 0 80px;">
    <div class="container">
        <div class="movie-detail-body">

            <!-- Left Column: Story + Trailer -->
            <div class="movie-detail-main">
                <!-- Synopsis -->
                <div class="detail-card">
                    <h2><i class="fas fa-align-left" style="color: var(--primary-light);"></i> About the Movie</h2>
                    <p style="line-height: 1.8; color: var(--text-secondary); font-size: 1.05rem;">
                        <?php echo nl2br(htmlspecialchars($movie['description'])); ?>
                    </p>
                </div>

                <!-- Trailer -->
                <?php if (!empty($movie['trailer_url'])): ?>
                <div class="detail-card">
                    <h2><i class="fab fa-youtube" style="color: #FF0000;"></i> Watch Trailer</h2>
                    <div class="trailer-container">
                        <iframe src="<?php echo htmlspecialchars($movie['trailer_url']); ?>" 
                                title="Movie Trailer" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen></iframe>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Cast & Crew -->
                <?php if (!empty($movie['cast_info']) || !empty($movie['director'])): ?>
                <div class="detail-card">
                    <h2><i class="fas fa-users" style="color: var(--primary-light);"></i> Cast & Crew</h2>
                    <?php if (!empty($movie['director'])): ?>
                        <div class="crew-item">
                            <span class="crew-label">Director</span>
                            <span class="crew-value"><?php echo htmlspecialchars($movie['director']); ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($movie['cast_info'])): ?>
                        <div class="crew-item" style="margin-top: 12px;">
                            <span class="crew-label">Starring</span>
                            <div class="cast-list">
                                <?php foreach (explode(',', $movie['cast_info']) as $actor): ?>
                                    <span class="cast-chip"><?php echo trim(htmlspecialchars($actor)); ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Right Column: Venue Info + Related -->
            <div class="movie-detail-sidebar">
                <!-- Venue Info -->
                <div class="detail-card">
                    <h3><i class="fas fa-map-marker-alt" style="color: var(--primary-light);"></i> Venue Details</h3>
                    <div class="venue-info-box">
                        <div class="venue-name"><?php echo htmlspecialchars($movie['venue_name'] ?? 'TBA'); ?></div>
                        <div class="venue-location"><i class="fas fa-location-dot"></i> <?php echo htmlspecialchars($movie['venue_location'] ?? ''); ?></div>
                        <?php if (!empty($movie['capacity'])): ?>
                            <div class="venue-capacity"><i class="fas fa-users"></i> Capacity: <?php echo number_format($movie['capacity']); ?> seats</div>
                        <?php endif; ?>
                        <div class="venue-show-time">
                            <i class="fas fa-calendar-check"></i>
                            <?php echo formatDate($movie['event_date']); ?> at <?php echo formatTime($movie['event_time']); ?>
                        </div>
                    </div>
                </div>

                <!-- Book Widget -->
                <?php if (!$soldOut): ?>
                <div class="detail-card" style="background: linear-gradient(135deg, rgba(108,99,255,0.2), rgba(108,99,255,0.05)); border-color: rgba(108,99,255,0.3);">
                    <h3><i class="fas fa-ticket-alt" style="color: var(--primary-light);"></i> Quick Book</h3>
                    <div style="text-align: center; padding: 10px 0;">
                        <div class="movie-price-big" style="margin-bottom: 16px;">
                            <span class="price-value"><?php echo formatCurrency($movie['price']); ?></span>
                            <span class="price-per">/ ticket</span>
                        </div>
                        <?php if (isLoggedIn()): ?>
                            <a href="book_ticket.php?id=<?php echo $movie['id']; ?>" class="btn btn-primary" style="width: 100%; padding: 14px;">
                                <i class="fas fa-ticket-alt"></i> Book Now
                            </a>
                        <?php else: ?>
                            <a href="<?php echo SITE_URL; ?>/auth/login.php" class="btn btn-primary" style="width: 100%; padding: 14px;">
                                <i class="fas fa-sign-in-alt"></i> Login to Book
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Related Movies -->
        <?php if ($relatedResult && $relatedResult->num_rows > 0): ?>
        <div style="margin-top: 60px;">
            <div class="section-header" style="margin-bottom: 24px;">
                <span class="section-subtitle"><i class="fas fa-film"></i> More Movies</span>
                <h2 class="section-title" style="font-size: 1.6rem;">You Might Also Like</h2>
            </div>
            <div class="movies-grid">
                <?php while ($rel = $relatedResult->fetch_assoc()): ?>
                    <div class="movie-card animate-on-scroll">
                        <a href="movie_detail.php?id=<?php echo $rel['id']; ?>" class="movie-card-link">
                            <div class="movie-card-poster">
                                <img src="<?php echo htmlspecialchars($rel['image']); ?>" alt="<?php echo htmlspecialchars($rel['title']); ?>">
                                <div class="movie-card-overlay">
                                    <span class="btn btn-primary btn-sm"><i class="fas fa-play"></i> View</span>
                                </div>
                                <?php if (!empty($rel['imdb_score']) && $rel['imdb_score'] > 0): ?>
                                    <div class="movie-imdb-badge"><i class="fas fa-star"></i> <?php echo number_format($rel['imdb_score'],1); ?></div>
                                <?php endif; ?>
                                <?php if (!empty($rel['rating'])): ?>
                                    <div class="movie-cert-badge"><?php echo htmlspecialchars($rel['rating']); ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="movie-card-info">
                                <h3 class="movie-card-title"><?php echo htmlspecialchars($rel['title']); ?></h3>
                                <div class="movie-card-footer">
                                    <div class="movie-price"><?php echo formatCurrency($rel['price']); ?></div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
