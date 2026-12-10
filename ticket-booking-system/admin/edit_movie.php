<?php
/**
 * Admin - Edit Movie
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: manage_movies.php'); exit(); }

// Fetch existing movie data
$stmt = $conn->prepare("SELECT e.*, md.genre, md.language, md.duration_mins, md.director, md.cast_info, md.rating, md.imdb_score, md.trailer_url
                        FROM events e LEFT JOIN movie_details md ON e.id = md.event_id WHERE e.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$movie = $stmt->get_result()->fetch_assoc();
if (!$movie) { setFlashMessage('error', 'Movie not found.'); header('Location: manage_movies.php'); exit(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        setFlashMessage('error', 'Security check failed.');
        header("Location: edit_movie.php?id=$id");
        exit();
    }

    $title        = sanitize($_POST['title']);
    $description  = sanitize($_POST['description']);
    $venueId      = (int)$_POST['venue_id'];
    $eventDate    = sanitize($_POST['event_date']);
    $eventTime    = sanitize($_POST['event_time']);
    $price        = (float)$_POST['price'];
    $totalSeats   = (int)$_POST['total_seats'];
    $image        = sanitize($_POST['image']);
    $featured     = isset($_POST['featured']) ? 1 : 0;
    $genre        = sanitize($_POST['genre'] ?? '');
    $language     = sanitize($_POST['language'] ?? '');
    $durationMins = (int)($_POST['duration_mins'] ?? 0);
    $director     = sanitize($_POST['director'] ?? '');
    $castInfo     = sanitize($_POST['cast_info'] ?? '');
    $rating       = sanitize($_POST['rating'] ?? 'U/A');
    $imdbScore    = (float)($_POST['imdb_score'] ?? 0);
    $trailerUrl   = sanitize($_POST['trailer_url'] ?? '');

    if (empty($image)) $image = $movie['image'];

    // Convert YouTube URL to embed
    if (!empty($trailerUrl) && strpos($trailerUrl, 'youtube.com/watch') !== false) {
        preg_match('/[?&]v=([^&]+)/', $trailerUrl, $matches);
        if (!empty($matches[1])) $trailerUrl = 'https://www.youtube.com/embed/' . $matches[1];
    } elseif (!empty($trailerUrl) && strpos($trailerUrl, 'youtu.be/') !== false) {
        $parts = explode('youtu.be/', $trailerUrl);
        if (!empty($parts[1])) $trailerUrl = 'https://www.youtube.com/embed/' . explode('?', $parts[1])[0];
    }

    // Update event
    $stmt = $conn->prepare("UPDATE events SET title=?, description=?, venue_id=?, event_date=?, event_time=?, price=?, total_seats=?, image=?, featured=?, updated_at=NOW() WHERE id=?");
    $stmt->bind_param("ssissdsiii", $title, $description, $venueId, $eventDate, $eventTime, $price, $totalSeats, $image, $featured, $id);
    $stmt->execute();

    // Upsert movie_details
    $chk = $conn->query("SELECT id FROM movie_details WHERE event_id = $id");
    if ($chk && $chk->num_rows > 0) {
        $mdStmt = $conn->prepare("UPDATE movie_details SET genre=?, language=?, duration_mins=?, director=?, cast_info=?, rating=?, imdb_score=?, trailer_url=? WHERE event_id=?");
        $mdStmt->bind_param("ssissssdi", $genre, $language, $durationMins, $director, $castInfo, $rating, $imdbScore, $trailerUrl, $id);
    } else {
        $mdStmt = $conn->prepare("INSERT INTO movie_details (genre, language, duration_mins, director, cast_info, rating, imdb_score, trailer_url, event_id) VALUES (?,?,?,?,?,?,?,?,?)");
        $mdStmt->bind_param("ssissssdi", $genre, $language, $durationMins, $director, $castInfo, $rating, $imdbScore, $trailerUrl, $id);
    }
    $mdStmt->execute();

    setFlashMessage('success', 'Movie updated successfully!');
    header('Location: manage_movies.php');
    exit();
}

$venuesResult = $conn->query("SELECT id, name, capacity FROM venues ORDER BY name ASC");

$pageTitle = 'Edit Movie';
require_once '../includes/admin_header.php';
?>

<div class="admin-page-header">
    <div>
        <h1><i class="fas fa-film" style="color: var(--primary-light);"></i> Edit Movie</h1>
        <p>Update movie show details, cast, trailer and screening information.</p>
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
            <label class="form-label">Movie Title *</label>
            <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($movie['title']); ?>" required>
        </div>

        <div class="form-group">
            <label class="form-label">Synopsis *</label>
            <textarea name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($movie['description']); ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Screen / Venue *</label>
                <select name="venue_id" class="form-control" required>
                    <?php while ($ven = $venuesResult->fetch_assoc()): ?>
                        <option value="<?php echo $ven['id']; ?>" <?php echo $ven['id'] == $movie['venue_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($ven['name']); ?> (<?php echo $ven['capacity']; ?> seats)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Certification Rating</label>
                <select name="rating" class="form-control">
                    <?php foreach (['U', 'U/A', 'A', 'S', 'PG-13', 'R'] as $r): ?>
                        <option value="<?php echo $r; ?>" <?php echo ($movie['rating'] ?? 'U/A') === $r ? 'selected' : ''; ?>><?php echo $r; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Show Date *</label>
                <input type="date" name="event_date" class="form-control" value="<?php echo $movie['event_date']; ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Show Time *</label>
                <input type="time" name="event_time" class="form-control" value="<?php echo $movie['event_time']; ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Ticket Price (₹) *</label>
                <input type="number" name="price" class="form-control" value="<?php echo $movie['price']; ?>" min="0" step="0.01" required>
            </div>
            <div class="form-group">
                <label class="form-label">Total Seats *</label>
                <input type="number" name="total_seats" class="form-control" value="<?php echo $movie['total_seats']; ?>" min="1" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Movie Poster URL</label>
            <input type="url" name="image" class="form-control" value="<?php echo htmlspecialchars($movie['image']); ?>">
            <?php if (!empty($movie['image'])): ?>
                <div style="margin-top:10px;">
                    <img src="<?php echo htmlspecialchars($movie['image']); ?>" style="height:80px; border-radius:8px; border:1px solid var(--border-light);">
                </div>
            <?php endif; ?>
        </div>

        <hr style="border-color: var(--border-light); margin: 28px 0;">

        <h3 style="color: var(--primary-light); margin-bottom: 20px; font-size: 1rem; text-transform: uppercase; letter-spacing: 1px;">
            <i class="fas fa-film"></i> Movie-Specific Details
        </h3>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Genre(s)</label>
                <input type="text" name="genre" class="form-control" value="<?php echo htmlspecialchars($movie['genre'] ?? ''); ?>" placeholder="Action, Sci-Fi, Drama">
            </div>
            <div class="form-group">
                <label class="form-label">Language(s)</label>
                <input type="text" name="language" class="form-control" value="<?php echo htmlspecialchars($movie['language'] ?? ''); ?>" placeholder="Hindi, English">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Duration (minutes)</label>
                <input type="number" name="duration_mins" class="form-control" value="<?php echo $movie['duration_mins'] ?? ''; ?>" min="1">
            </div>
            <div class="form-group">
                <label class="form-label">IMDb Score</label>
                <input type="number" name="imdb_score" class="form-control" value="<?php echo $movie['imdb_score'] ?? ''; ?>" min="0" max="10" step="0.1">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Director</label>
            <input type="text" name="director" class="form-control" value="<?php echo htmlspecialchars($movie['director'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label class="form-label">Cast (Starring)</label>
            <input type="text" name="cast_info" class="form-control" value="<?php echo htmlspecialchars($movie['cast_info'] ?? ''); ?>" placeholder="Actor1, Actor2, ...">
        </div>

        <div class="form-group">
            <label class="form-label">YouTube Trailer URL</label>
            <input type="url" name="trailer_url" class="form-control" value="<?php echo htmlspecialchars($movie['trailer_url'] ?? ''); ?>">
            <small style="color: var(--text-muted);">Paste YouTube watch or embed URL.</small>
        </div>

        <div class="form-group">
            <label class="form-check" style="justify-content: flex-start; gap: 10px; margin-top: 10px;">
                <input type="checkbox" name="featured" value="1" <?php echo $movie['featured'] ? 'checked' : ''; ?>>
                <span>Feature this movie on home page and top of movies listing</span>
            </label>
        </div>

        <div style="display:flex; gap:12px; margin-top:20px;">
            <button type="submit" class="admin-btn admin-btn-primary"><i class="fas fa-save"></i> Save Changes</button>
            <a href="manage_movies.php" class="admin-btn admin-btn-outline">Cancel</a>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
