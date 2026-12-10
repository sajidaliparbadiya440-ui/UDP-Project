<?php
/**
 * Admin - Add New Movie
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

requireAdmin();

// Get movies category ID
$moviesCatResult = $conn->query("SELECT id FROM categories WHERE name = 'Movies' LIMIT 1");
$moviesCatId = $moviesCatResult ? $moviesCatResult->fetch_assoc()['id'] : 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        setFlashMessage('error', 'Security check failed. Try again.');
        header('Location: add_movie.php');
        exit();
    }

    // Basic event fields
    $title       = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $venueId     = (int)$_POST['venue_id'];
    $eventDate   = sanitize($_POST['event_date']);
    $eventTime   = sanitize($_POST['event_time']);
    $price       = (float)$_POST['price'];
    $totalSeats  = (int)$_POST['total_seats'];
    $image       = sanitize($_POST['image']);
    $featured    = isset($_POST['featured']) ? 1 : 0;

    // Movie-specific fields
    $genre        = sanitize($_POST['genre'] ?? '');
    $language     = sanitize($_POST['language'] ?? '');
    $durationMins = (int)($_POST['duration_mins'] ?? 0);
    $director     = sanitize($_POST['director'] ?? '');
    $castInfo     = sanitize($_POST['cast_info'] ?? '');
    $rating       = sanitize($_POST['rating'] ?? 'U/A');
    $imdbScore    = (float)($_POST['imdb_score'] ?? 0);
    $trailerUrl   = sanitize($_POST['trailer_url'] ?? '');

    if (empty($title) || empty($description) || $venueId <= 0 || empty($eventDate) || empty($eventTime) || $totalSeats <= 0) {
        setFlashMessage('error', 'All required fields must be filled.');
        header('Location: add_movie.php');
        exit();
    }

    if (empty($image)) {
        $image = 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=600';
    }

    // Insert event
    $stmt = $conn->prepare("INSERT INTO events (title, description, category_id, venue_id, event_date, event_time, price, total_seats, available_seats, image, status, featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active', ?)");
    $stmt->bind_param("ssiissdiiisi", $title, $description, $moviesCatId, $venueId, $eventDate, $eventTime, $price, $totalSeats, $totalSeats, $image, $featured);

    if ($stmt->execute()) {
        $newEventId = $conn->insert_id;

        // Convert YouTube watch URL to embed URL
        if (!empty($trailerUrl) && strpos($trailerUrl, 'youtube.com/watch') !== false) {
            preg_match('/[?&]v=([^&]+)/', $trailerUrl, $matches);
            if (!empty($matches[1])) {
                $trailerUrl = 'https://www.youtube.com/embed/' . $matches[1];
            }
        } elseif (!empty($trailerUrl) && strpos($trailerUrl, 'youtu.be/') !== false) {
            $parts = explode('youtu.be/', $trailerUrl);
            if (!empty($parts[1])) {
                $trailerUrl = 'https://www.youtube.com/embed/' . explode('?', $parts[1])[0];
            }
        }

        // Insert movie_details
        $mdStmt = $conn->prepare("INSERT INTO movie_details (event_id, genre, language, duration_mins, director, cast_info, rating, imdb_score, trailer_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $mdStmt->bind_param("ississsds", $newEventId, $genre, $language, $durationMins, $director, $castInfo, $rating, $imdbScore, $trailerUrl);
        $mdStmt->execute();

        setFlashMessage('success', 'Movie "' . $title . '" added and published successfully!');
        header('Location: manage_movies.php');
        exit();
    } else {
        setFlashMessage('error', 'Failed to add movie. Try again.');
    }
}

$venuesResult = $conn->query("SELECT id, name, capacity FROM venues ORDER BY name ASC");

$pageTitle = 'Add Movie';
require_once '../includes/admin_header.php';
?>

<div class="admin-page-header">
    <div>
        <h1><i class="fas fa-film" style="color: var(--primary-light);"></i> Add New Movie</h1>
        <p>Schedule a new movie show with all cinematic details. It will display on the Movies page immediately.</p>
    </div>
    <a href="manage_movies.php" class="admin-btn admin-btn-outline"><i class="fas fa-arrow-left"></i> Back to Movies</a>
</div>

<div class="admin-form-card animate-fadeInUp">
    <form action="" method="POST" class="admin-form">
        <?php echo csrfField(); ?>

        <h3 style="color: var(--primary-light); margin-bottom: 20px; font-size: 1rem; text-transform: uppercase; letter-spacing: 1px;">
            <i class="fas fa-info-circle"></i> Basic Show Details
        </h3>

        <div class="form-group">
            <label for="title" class="form-label">Movie Title *</label>
            <input type="text" name="title" id="title" class="form-control" placeholder="e.g. Avengers: Secret Wars" required>
        </div>

        <div class="form-group">
            <label for="description" class="form-label">Movie Synopsis / Description *</label>
            <textarea name="description" id="description" class="form-control" rows="4" placeholder="Write the full plot summary, highlights, and why viewers shouldn't miss it..." required></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="venue_id" class="form-label">Screen / Venue *</label>
                <select name="venue_id" id="venue_id" class="form-control" required>
                    <option value="">Select Screen/Venue</option>
                    <?php while ($ven = $venuesResult->fetch_assoc()): ?>
                        <option value="<?php echo $ven['id']; ?>"><?php echo htmlspecialchars($ven['name']); ?> (<?php echo $ven['capacity']; ?> seats)</option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="rating" class="form-label">Certification Rating</label>
                <select name="rating" id="rating" class="form-control">
                    <option value="U">U (Universal)</option>
                    <option value="U/A" selected>U/A (Parental Guidance)</option>
                    <option value="A">A (Adults Only)</option>
                    <option value="S">S (Restricted)</option>
                    <option value="PG-13">PG-13</option>
                    <option value="R">R (Restricted US)</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="event_date" class="form-label">Show Date *</label>
                <input type="date" name="event_date" id="event_date" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <div class="form-group">
                <label for="event_time" class="form-label">Show Time *</label>
                <input type="time" name="event_time" id="event_time" class="form-control" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="price" class="form-label">Ticket Price (₹) *</label>
                <input type="number" name="price" id="price" class="form-control" min="0" step="0.01" placeholder="e.g. 250.00" required>
            </div>
            <div class="form-group">
                <label for="total_seats" class="form-label">Total Seats *</label>
                <input type="number" name="total_seats" id="total_seats" class="form-control" min="1" placeholder="e.g. 300" required>
            </div>
        </div>

        <div class="form-group">
            <label for="image" class="form-label">Movie Poster / Banner URL</label>
            <input type="url" name="image" id="image" class="form-control" placeholder="https://images.unsplash.com/photo-... or direct movie poster URL">
            <small style="color: var(--text-muted);">Paste a direct image URL. If left blank, a default movie image will be used.</small>
        </div>

        <hr style="border-color: var(--border-light); margin: 28px 0;">

        <h3 style="color: var(--primary-light); margin-bottom: 20px; font-size: 1rem; text-transform: uppercase; letter-spacing: 1px;">
            <i class="fas fa-film"></i> Movie-Specific Details
        </h3>

        <div class="form-row">
            <div class="form-group">
                <label for="genre" class="form-label">Genre(s)</label>
                <input type="text" name="genre" id="genre" class="form-control" placeholder="e.g. Action, Sci-Fi, Adventure">
                <small style="color: var(--text-muted);">Separate multiple genres with commas.</small>
            </div>
            <div class="form-group">
                <label for="language" class="form-label">Language(s)</label>
                <input type="text" name="language" id="language" class="form-control" placeholder="e.g. Hindi, English">
                <small style="color: var(--text-muted);">Separate multiple languages with commas.</small>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="duration_mins" class="form-label">Duration (minutes)</label>
                <input type="number" name="duration_mins" id="duration_mins" class="form-control" min="1" placeholder="e.g. 148">
            </div>
            <div class="form-group">
                <label for="imdb_score" class="form-label">IMDb Score</label>
                <input type="number" name="imdb_score" id="imdb_score" class="form-control" min="0" max="10" step="0.1" placeholder="e.g. 8.5">
            </div>
        </div>

        <div class="form-group">
            <label for="director" class="form-label">Director</label>
            <input type="text" name="director" id="director" class="form-control" placeholder="e.g. Christopher Nolan">
        </div>

        <div class="form-group">
            <label for="cast_info" class="form-label">Cast (Starring)</label>
            <input type="text" name="cast_info" id="cast_info" class="form-control" placeholder="e.g. Robert Downey Jr., Scarlett Johansson, Chris Evans">
            <small style="color: var(--text-muted);">Separate actor names with commas.</small>
        </div>

        <div class="form-group">
            <label for="trailer_url" class="form-label">YouTube Trailer URL</label>
            <input type="url" name="trailer_url" id="trailer_url" class="form-control" placeholder="e.g. https://www.youtube.com/watch?v=VIDEO_ID">
            <small style="color: var(--text-muted);">YouTube watch URLs will be auto-converted to embed format.</small>
        </div>

        <div class="form-group">
            <label class="form-check" style="justify-content: flex-start; gap: 10px; margin-top: 10px;">
                <input type="checkbox" name="featured" value="1">
                <span>Feature this movie on the home page and top of movies listing</span>
            </label>
        </div>

        <div style="display: flex; gap: 12px; margin-top: 20px;">
            <button type="submit" class="admin-btn admin-btn-primary"><i class="fas fa-film"></i> Publish Movie</button>
            <a href="manage_movies.php" class="admin-btn admin-btn-outline">Cancel</a>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
