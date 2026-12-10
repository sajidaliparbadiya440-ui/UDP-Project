<?php
/**
 * Movies Page - Cinematic Browse Experience
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

// Get Movies category ID
$moviesCatResult = $conn->query("SELECT id FROM categories WHERE name = 'Movies' LIMIT 1");
$moviesCatId = $moviesCatResult && $moviesCatResult->num_rows > 0 ? $moviesCatResult->fetch_assoc()['id'] : 1;

// Filter parameters
$search   = isset($_GET['search'])   ? sanitize($_GET['search'])   : '';
$genre    = isset($_GET['genre'])    ? sanitize($_GET['genre'])    : '';
$language = isset($_GET['language']) ? sanitize($_GET['language']) : '';
$sort     = isset($_GET['sort'])     ? sanitize($_GET['sort'])     : 'date_asc';
$page     = isset($_GET['page'])     ? (int)$_GET['page']         : 1;
$limit    = 8;
$offset   = ($page - 1) * $limit;

// Build WHERE
$whereClauses = ["e.status = 'active'", "e.category_id = $moviesCatId", "e.event_date >= CURDATE()"];
$params = [];
$types  = "";

if (!empty($search)) {
    $whereClauses[] = "(e.title LIKE ? OR e.description LIKE ?)";
    $wild = "%{$search}%";
    $params[] = $wild;
    $params[] = $wild;
    $types .= "ss";
}
if (!empty($genre)) {
    $whereClauses[] = "md.genre LIKE ?";
    $params[] = "%{$genre}%";
    $types .= "s";
}
if (!empty($language)) {
    $whereClauses[] = "md.language LIKE ?";
    $params[] = "%{$language}%";
    $types .= "s";
}

$whereSQL = "WHERE " . implode(" AND ", $whereClauses);

$orderSQL = "ORDER BY e.event_date ASC";
if ($sort === 'date_desc')   $orderSQL = "ORDER BY e.event_date DESC";
elseif ($sort === 'price_asc')  $orderSQL = "ORDER BY e.price ASC";
elseif ($sort === 'price_desc') $orderSQL = "ORDER BY e.price DESC";
elseif ($sort === 'rating')     $orderSQL = "ORDER BY md.imdb_score DESC";

// Count
$countQuery = "SELECT COUNT(*) as count FROM events e LEFT JOIN movie_details md ON e.id = md.event_id $whereSQL";
$countStmt = $conn->prepare($countQuery);
if (!empty($params)) $countStmt->bind_param($types, ...$params);
$countStmt->execute();
$totalCount = $countStmt->get_result()->fetch_assoc()['count'];
$totalPages = ceil($totalCount / $limit);

// Main query
$query = "SELECT e.*, md.genre, md.language, md.duration_mins, md.director, md.cast_info, md.rating, md.imdb_score, md.trailer_url,
                 v.name as venue_name, v.location as venue_location
          FROM events e
          LEFT JOIN movie_details md ON e.id = md.event_id
          LEFT JOIN venues v ON e.venue_id = v.id
          $whereSQL $orderSQL LIMIT ? OFFSET ?";

$allParams = array_merge($params, [$limit, $offset]);
$allTypes  = $types . "ii";

$stmt = $conn->prepare($query);
$stmt->bind_param($allTypes, ...$allParams);
$stmt->execute();
$moviesResult = $stmt->get_result();

// Fetch distinct genres and languages for filters
$genresResult    = $conn->query("SELECT DISTINCT md.genre FROM movie_details md WHERE md.genre IS NOT NULL ORDER BY md.genre ASC");
$languagesResult = $conn->query("SELECT DISTINCT md.language FROM movie_details md WHERE md.language IS NOT NULL ORDER BY md.language ASC");

// Fetch now-showing movies (today or soon, featured)
$nowShowingResult = $conn->query("SELECT e.*, md.genre, md.language, md.duration_mins, md.rating, md.imdb_score, v.name as venue_name
                                   FROM events e 
                                   LEFT JOIN movie_details md ON e.id = md.event_id
                                   LEFT JOIN venues v ON e.venue_id = v.id
                                   WHERE e.status = 'active' AND e.category_id = $moviesCatId AND e.event_date >= CURDATE()
                                   ORDER BY e.featured DESC, e.event_date ASC LIMIT 5");

$pageTitle = 'Movies';
require_once '../includes/header.php';
?>

<!-- Page Header -->
<div class="movies-hero">
    <div class="movies-hero-bg"></div>
    <div class="container">
        <div class="movies-hero-content animate-fadeIn">
            <span class="section-subtitle"><i class="fas fa-film"></i> Now Showing & Coming Soon</span>
            <h1>Book <span class="text-gradient">Movie Tickets</span></h1>
            <p>Experience the magic of cinema — latest blockbusters, IMAX, re-releases & premieres. Reserve your seats now!</p>
        </div>
    </div>
</div>

<!-- Now Showing Strip -->
<?php if ($nowShowingResult && $nowShowingResult->num_rows > 0): ?>
<section style="padding: 40px 0; background: rgba(108,99,255,0.04); border-bottom: 1px solid var(--border-light);">
    <div class="container">
        <div class="section-header" style="margin-bottom: 24px;">
            <span class="section-subtitle"><i class="fas fa-fire"></i> Featured</span>
            <h2 class="section-title" style="font-size: 1.6rem;">Now Showing</h2>
        </div>
        <div class="now-showing-strip">
            <?php while ($movie = $nowShowingResult->fetch_assoc()): ?>
                <a href="movie_detail.php?id=<?php echo $movie['id']; ?>" class="now-showing-card">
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
                                &bull; <i class="fas fa-clock"></i> <?php echo $movie['duration_mins']; ?>m
                            <?php endif; ?>
                        </span>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Filter Section -->
<section class="section" style="padding: 40px 0 80px;">
    <div class="container">
        <form action="" method="GET" class="filters-bar animate-fadeInUp" style="flex-wrap: wrap; gap: 12px;">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" name="search" id="movieSearch" placeholder="Search movies..." value="<?php echo htmlspecialchars($search); ?>">
            </div>

            <!-- Genre Filter -->
            <div class="filter-group">
                <label for="genreFilter">Genre</label>
                <select name="genre" id="genreFilter" class="form-control">
                    <option value="">All Genres</option>
                    <option value="Action" <?php echo $genre === 'Action' ? 'selected' : ''; ?>>Action</option>
                    <option value="Drama" <?php echo $genre === 'Drama' ? 'selected' : ''; ?>>Drama</option>
                    <option value="Comedy" <?php echo $genre === 'Comedy' ? 'selected' : ''; ?>>Comedy</option>
                    <option value="Sci-Fi" <?php echo $genre === 'Sci-Fi' ? 'selected' : ''; ?>>Sci-Fi</option>
                    <option value="Thriller" <?php echo $genre === 'Thriller' ? 'selected' : ''; ?>>Thriller</option>
                    <option value="Horror" <?php echo $genre === 'Horror' ? 'selected' : ''; ?>>Horror</option>
                    <option value="Romance" <?php echo $genre === 'Romance' ? 'selected' : ''; ?>>Romance</option>
                    <option value="Animated" <?php echo $genre === 'Animated' ? 'selected' : ''; ?>>Animated</option>
                </select>
            </div>

            <!-- Language Filter -->
            <div class="filter-group">
                <label for="langFilter">Language</label>
                <select name="language" id="langFilter" class="form-control">
                    <option value="">All Languages</option>
                    <option value="Hindi" <?php echo $language === 'Hindi' ? 'selected' : ''; ?>>Hindi</option>
                    <option value="English" <?php echo $language === 'English' ? 'selected' : ''; ?>>English</option>
                    <option value="Tamil" <?php echo $language === 'Tamil' ? 'selected' : ''; ?>>Tamil</option>
                    <option value="Telugu" <?php echo $language === 'Telugu' ? 'selected' : ''; ?>>Telugu</option>
                    <option value="Malayalam" <?php echo $language === 'Malayalam' ? 'selected' : ''; ?>>Malayalam</option>
                </select>
            </div>

            <!-- Sort -->
            <div class="filter-group">
                <label for="sortFilter">Sort By</label>
                <select name="sort" id="sortFilter" class="form-control" onchange="this.form.submit()">
                    <option value="date_asc"   <?php echo $sort === 'date_asc'   ? 'selected' : ''; ?>>Upcoming First</option>
                    <option value="date_desc"  <?php echo $sort === 'date_desc'  ? 'selected' : ''; ?>>Latest First</option>
                    <option value="price_asc"  <?php echo $sort === 'price_asc'  ? 'selected' : ''; ?>>Price: Low–High</option>
                    <option value="price_desc" <?php echo $sort === 'price_desc' ? 'selected' : ''; ?>>Price: High–Low</option>
                    <option value="rating"     <?php echo $sort === 'rating'     ? 'selected' : ''; ?>>IMDb Rating</option>
                </select>
            </div>

            <div style="flex-shrink:0; display:flex; gap:8px; align-items:flex-end;">
                <button type="submit" class="btn btn-primary" style="padding: 12px 24px;"><i class="fas fa-filter"></i> Filter</button>
                <?php if (!empty($search) || !empty($genre) || !empty($language) || $sort !== 'date_asc'): ?>
                    <a href="movies.php" class="btn btn-outline-light" style="padding: 12px 20px;"><i class="fas fa-sync-alt"></i></a>
                <?php endif; ?>
            </div>
        </form>

        <!-- Results Count -->
        <div style="margin-bottom: 20px; color: var(--text-muted); font-size: 0.9rem;">
            Showing <strong style="color: var(--text-primary);"><?php echo $totalCount; ?></strong> movies
            <?php if (!empty($search)): ?>
                for "<strong style="color: var(--primary-light);"><?php echo htmlspecialchars($search); ?></strong>"
            <?php endif; ?>
        </div>

        <!-- Movies Grid -->
        <div class="movies-grid">
            <?php if ($moviesResult && $moviesResult->num_rows > 0): ?>
                <?php while ($movie = $moviesResult->fetch_assoc()): ?>
                    <div class="movie-card animate-on-scroll">
                        <a href="movie_detail.php?id=<?php echo $movie['id']; ?>" class="movie-card-link">
                            <div class="movie-card-poster">
                                <img src="<?php echo htmlspecialchars($movie['image']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>">
                                <div class="movie-card-overlay">
                                    <span class="btn btn-primary btn-sm"><i class="fas fa-play"></i> View & Book</span>
                                </div>
                                <?php if (!empty($movie['imdb_score']) && $movie['imdb_score'] > 0): ?>
                                    <div class="movie-imdb-badge"><i class="fas fa-star"></i> <?php echo number_format($movie['imdb_score'], 1); ?></div>
                                <?php endif; ?>
                                <?php if (!empty($movie['rating'])): ?>
                                    <div class="movie-cert-badge"><?php echo htmlspecialchars($movie['rating']); ?></div>
                                <?php endif; ?>
                                <?php if ($movie['available_seats'] <= 0): ?>
                                    <div class="movie-soldout-badge">SOLD OUT</div>
                                <?php elseif ($movie['available_seats'] < 50): ?>
                                    <div class="movie-fast-badge">FAST FILLING</div>
                                <?php endif; ?>
                            </div>
                            <div class="movie-card-info">
                                <h3 class="movie-card-title"><?php echo htmlspecialchars($movie['title']); ?></h3>
                                <div class="movie-card-meta">
                                    <?php if (!empty($movie['genre'])): ?>
                                        <div class="movie-genres">
                                            <?php foreach (array_slice(explode(',', $movie['genre']), 0, 2) as $g): ?>
                                                <span class="genre-tag"><?php echo trim(htmlspecialchars($g)); ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="movie-meta-row">
                                        <?php if (!empty($movie['language'])): ?>
                                            <span><i class="fas fa-globe"></i> <?php echo htmlspecialchars(explode(',', $movie['language'])[0]); ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($movie['duration_mins']) && $movie['duration_mins'] > 0): ?>
                                            <span><i class="fas fa-clock"></i> <?php echo $movie['duration_mins']; ?> min</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="movie-meta-row">
                                        <span><i class="fas fa-calendar"></i> <?php echo formatDate($movie['event_date']); ?></span>
                                        <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($movie['venue_name'] ?? 'TBA'); ?></span>
                                    </div>
                                </div>
                                <div class="movie-card-footer">
                                    <div class="movie-price"><?php echo formatCurrency($movie['price']); ?></div>
                                    <div class="movie-seats-info">
                                        <span style="color: <?php echo $movie['available_seats'] > 0 ? 'var(--success)' : 'var(--danger)'; ?>">
                                            <?php echo $movie['available_seats']; ?> seats left
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state" style="grid-column: 1 / -1;">
                    <i class="fas fa-film"></i>
                    <h3>No Movies Found</h3>
                    <p>No movies match your search. Try different filters or check back soon!</p>
                    <a href="movies.php" class="btn btn-primary btn-sm">View All Movies</a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>&genre=<?php echo urlencode($genre); ?>&language=<?php echo urlencode($language); ?>&sort=<?php echo $sort; ?>"><i class="fas fa-chevron-left"></i></a>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i === $page): ?>
                        <span class="active"><?php echo $i; ?></span>
                    <?php else: ?>
                        <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&genre=<?php echo urlencode($genre); ?>&language=<?php echo urlencode($language); ?>&sort=<?php echo $sort; ?>"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>&genre=<?php echo urlencode($genre); ?>&language=<?php echo urlencode($language); ?>&sort=<?php echo $sort; ?>"><i class="fas fa-chevron-right"></i></a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
