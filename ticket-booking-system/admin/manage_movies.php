<?php
/**
 * Admin - Manage Movies
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

requireAdmin();

// Get movies category ID
$moviesCatResult = $conn->query("SELECT id FROM categories WHERE name = 'Movies' LIMIT 1");
$moviesCatId = $moviesCatResult ? $moviesCatResult->fetch_assoc()['id'] : 1;

// Toggle status
if (isset($_GET['action']) && $_GET['action'] === 'toggle_status') {
    $eventId = (int)$_GET['id'];
    $currentStatus = sanitize($_GET['current']);
    $newStatus = ($currentStatus === 'active') ? 'cancelled' : 'active';
    $stmt = $conn->prepare("UPDATE events SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $newStatus, $eventId);
    if ($stmt->execute()) setFlashMessage('success', "Movie status changed to " . ucfirst($newStatus) . ".");
    else setFlashMessage('error', 'Failed to toggle status.');
    header('Location: manage_movies.php');
    exit();
}

// Fetch movies with details
$query = "SELECT e.*, md.genre, md.language, md.duration_mins, md.rating, md.imdb_score,
                 v.name as venue_name
          FROM events e
          LEFT JOIN movie_details md ON e.id = md.event_id
          LEFT JOIN venues v ON e.venue_id = v.id
          WHERE e.category_id = $moviesCatId
          ORDER BY e.event_date ASC";
$moviesResult = $conn->query($query);

$pageTitle = 'Manage Movies';
require_once '../includes/admin_header.php';
?>

<div class="admin-page-header">
    <div>
        <h1><i class="fas fa-film" style="color: var(--primary-light);"></i> Manage Movies</h1>
        <p>Add, edit and manage all movie show listings and their details.</p>
    </div>
    <a href="add_movie.php" class="admin-btn admin-btn-primary"><i class="fas fa-plus"></i> Add New Movie</a>
</div>

<div class="admin-table-card animate-fadeInUp">
    <div class="admin-table-header">
        <h3><i class="fas fa-film"></i> All Movie Shows</h3>
        <a href="manage_events.php" class="admin-btn admin-btn-outline admin-btn-sm"><i class="fas fa-calendar-alt"></i> Manage Events</a>
    </div>

    <?php if ($moviesResult && $moviesResult->num_rows > 0): ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Poster</th>
                    <th>Movie Title</th>
                    <th>Genre / Language</th>
                    <th>Duration</th>
                    <th>Show Date & Time</th>
                    <th>IMDb</th>
                    <th>Seats</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($movie = $moviesResult->fetch_assoc()): ?>
                    <?php $soldOut = ((int)$movie['available_seats'] <= 0); ?>
                    <tr>
                        <td>
                            <img src="<?php echo htmlspecialchars($movie['image']); ?>" alt="Poster" style="width:60px; height:80px; object-fit:cover; border-radius:8px; border:1px solid rgba(255,255,255,0.08);">
                        </td>
                        <td>
                            <div style="font-weight:600; color:#FFFFFE; max-width:180px;"><?php echo htmlspecialchars($movie['title']); ?></div>
                            <?php if ($movie['featured']): ?>
                                <span class="admin-badge admin-badge-info" style="font-size:0.65rem; margin-top:4px;">Featured</span>
                            <?php endif; ?>
                            <?php if (!empty($movie['rating'])): ?>
                                <span class="admin-badge" style="font-size:0.65rem; margin-top:4px; background: rgba(255,165,0,0.15); color:#FFA500;"><?php echo htmlspecialchars($movie['rating']); ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="font-size:0.82rem; color: var(--primary-light);"><?php echo htmlspecialchars($movie['genre'] ?? '—'); ?></div>
                            <div style="font-size:0.78rem; color: var(--text-muted);"><?php echo htmlspecialchars($movie['language'] ?? '—'); ?></div>
                        </td>
                        <td>
                            <?php if (!empty($movie['duration_mins']) && $movie['duration_mins'] > 0): ?>
                                <span style="font-size:0.85rem;"><?php echo floor($movie['duration_mins']/60); ?>h <?php echo $movie['duration_mins']%60; ?>m</span>
                            <?php else: ?>
                                <span style="color: var(--text-muted);">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="font-size:0.85rem; font-weight:500;"><?php echo formatDate($movie['event_date']); ?></div>
                            <div style="font-size:0.75rem; color:#6B6D8A;"><?php echo formatTime($movie['event_time']); ?></div>
                        </td>
                        <td>
                            <?php if (!empty($movie['imdb_score']) && $movie['imdb_score'] > 0): ?>
                                <span style="color:#F5C518; font-weight:600;"><i class="fas fa-star"></i> <?php echo number_format($movie['imdb_score'],1); ?></span>
                            <?php else: ?>
                                <span style="color: var(--text-muted);">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="font-weight:600; color: <?php echo $soldOut ? '#FF6B6B' : '#00E676'; ?>;">
                                <?php echo $movie['available_seats']; ?> / <?php echo $movie['total_seats']; ?>
                            </div>
                            <span style="font-size:0.75rem; color:#6B6D8A;"><?php echo ($movie['total_seats'] - $movie['available_seats']); ?> booked</span>
                        </td>
                        <td><strong><?php echo formatCurrency($movie['price']); ?></strong></td>
                        <td><?php echo getStatusBadge($movie['status']); ?></td>
                        <td style="text-align:right;">
                            <div class="admin-actions" style="justify-content:flex-end;">
                                <a href="<?php echo SITE_URL; ?>/user/movie_detail.php?id=<?php echo $movie['id']; ?>" 
                                   class="admin-btn admin-btn-outline admin-btn-sm" target="_blank" title="View Movie Page">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="manage_movies.php?action=toggle_status&id=<?php echo $movie['id']; ?>&current=<?php echo $movie['status']; ?>"
                                   class="admin-btn <?php echo $movie['status'] === 'active' ? 'admin-btn-warning' : 'admin-btn-success'; ?> admin-btn-sm" title="Toggle Status">
                                    <i class="fas <?php echo $movie['status'] === 'active' ? 'fa-ban' : 'fa-check'; ?>"></i>
                                </a>
                                <a href="edit_movie.php?id=<?php echo $movie['id']; ?>" class="admin-btn admin-btn-outline admin-btn-sm" title="Edit Movie">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="confirmDelete('delete_event.php?id=<?php echo $movie['id']; ?>&from=movies', 'Delete this movie? All bookings will also be removed!')"
                                        class="admin-btn admin-btn-danger admin-btn-sm" title="Delete">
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
            <i class="fas fa-film"></i>
            <h3>No Movies Found</h3>
            <p>You haven't added any movies yet. Click "Add New Movie" to get started.</p>
            <a href="add_movie.php" class="admin-btn admin-btn-primary"><i class="fas fa-plus"></i> Add First Movie</a>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
