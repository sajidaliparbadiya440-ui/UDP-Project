<?php
/**
 * Browse Events (Concerts, Sports, Theater, College - excluding Movies)
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

// Get movies category ID to exclude
$moviesCatResult = $conn->query("SELECT id FROM categories WHERE name = 'Movies' LIMIT 1");
$moviesCatId = $moviesCatResult && $moviesCatResult->num_rows > 0 ? $moviesCatResult->fetch_assoc()['id'] : 1;

// Filter parameters
$search   = isset($_GET['search'])   ? sanitize($_GET['search'])   : '';
$category = isset($_GET['category']) ? (int)$_GET['category']      : 0;
$sort     = isset($_GET['sort'])     ? sanitize($_GET['sort'])      : 'date_asc';
$page     = isset($_GET['page'])     ? (int)$_GET['page']          : 1;
$limit    = 9;
$offset   = ($page - 1) * $limit;

// Base queries construction - exclude movies
$whereClauses = ["e.status = 'active'", "e.event_date >= CURDATE()", "e.category_id != $moviesCatId"];
$types  = "";
$params = [];

if (!empty($search)) {
    $whereClauses[] = "(e.title LIKE ? OR e.description LIKE ?)";
    $searchWildcard = "%{$search}%";
    $params[] = $searchWildcard;
    $params[] = $searchWildcard;
    $types .= "ss";
}

if ($category > 0) {
    $whereClauses[] = "e.category_id = ?";
    $params[] = $category;
    $types .= "i";
}

$whereSQL = "WHERE " . implode(" AND ", $whereClauses);

// Sorting logic
$orderSQL = "ORDER BY e.event_date ASC";
if ($sort === 'date_desc')   $orderSQL = "ORDER BY e.event_date DESC";
elseif ($sort === 'price_asc')  $orderSQL = "ORDER BY e.price ASC";
elseif ($sort === 'price_desc') $orderSQL = "ORDER BY e.price DESC";

// Get total count for pagination
$countQuery = "SELECT COUNT(*) as count FROM events e $whereSQL";
$countStmt = $conn->prepare($countQuery);
if (!empty($params)) $countStmt->bind_param($types, ...$params);
$countStmt->execute();
$totalCount = $countStmt->get_result()->fetch_assoc()['count'];
$totalPages = ceil($totalCount / $limit);

// Main Events query
$query = "SELECT e.*, c.name as category_name, c.icon as category_icon, v.name as venue_name, v.location as venue_location 
          FROM events e
          LEFT JOIN categories c ON e.category_id = c.id
          LEFT JOIN venues v ON e.venue_id = v.id
          $whereSQL
          $orderSQL
          LIMIT ? OFFSET ?";

$params[] = $limit;
$params[] = $offset;
$types .= "ii";

$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$eventsResult = $stmt->get_result();

// Fetch non-movie categories for filtering
$categoriesResult = $conn->query("SELECT * FROM categories WHERE id != $moviesCatId ORDER BY name ASC");

// Fetch all non-movie categories for tabs
$tabsResult = $conn->query("SELECT * FROM categories WHERE id != $moviesCatId ORDER BY id ASC");

$pageTitle = 'Browse Events';
require_once '../includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <div class="page-header-content animate-fadeIn">
            <h1><i class="fas fa-calendar-alt" style="color: var(--primary-light);"></i> Browse Events</h1>
            <p style="color: var(--text-muted); margin-top: 6px;">Concerts, Sports, Theater, College Fests & More</p>
            <div class="breadcrumb">
                <a href="<?php echo SITE_URL; ?>">Home</a>
                <i class="fas fa-chevron-right"></i>
                <span>Events</span>
            </div>
        </div>
    </div>
</div>

<!-- Category Tabs -->
<div style="background: rgba(255,255,255,0.02); border-bottom: 1px solid var(--border-light); padding: 0;">
    <div class="container">
        <div class="events-tabs">
            <a href="events.php" class="tab-btn <?php echo $category === 0 ? 'active' : ''; ?>">
                <i class="fas fa-th"></i> All Events
            </a>
            <?php 
            $tabsResult2 = $conn->query("SELECT * FROM categories WHERE id != $moviesCatId ORDER BY id ASC");
            if ($tabsResult2): while ($tab = $tabsResult2->fetch_assoc()): ?>
                <a href="events.php?category=<?php echo $tab['id']; ?>" class="tab-btn <?php echo $category === (int)$tab['id'] ? 'active' : ''; ?>">
                    <i class="fas <?php echo $tab['icon']; ?>"></i> <?php echo htmlspecialchars($tab['name']); ?>
                </a>
            <?php endwhile; endif; ?>
        </div>
    </div>
</div>

<section class="section" style="padding: 40px 0 80px;">
    <div class="container">
        <!-- Search and Filter Form -->
        <form action="" method="GET" class="filters-bar animate-fadeInUp">
            <!-- Search bar -->
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" name="search" id="eventSearch" placeholder="Search by title, keyword, etc." value="<?php echo htmlspecialchars($search); ?>">
            </div>

            <!-- Category Filter -->
            <div class="filter-group">
                <label for="categoryFilter">Category</label>
                <select name="category" id="categoryFilter" class="form-control">
                    <option value="0">All Categories</option>
                    <?php if ($categoriesResult && $categoriesResult->num_rows > 0): ?>
                        <?php while ($cat = $categoriesResult->fetch_assoc()): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo $category === (int)$cat['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </select>
            </div>

            <!-- Sorting -->
            <div class="filter-group">
                <label for="sortFilter">Sort By</label>
                <select name="sort" id="sortFilter" class="form-control" onchange="this.form.submit()">
                    <option value="date_asc" <?php echo $sort === 'date_asc' ? 'selected' : ''; ?>>Date: Upcoming First</option>
                    <option value="date_desc" <?php echo $sort === 'date_desc' ? 'selected' : ''; ?>>Date: Latest Scheduled</option>
                    <option value="price_asc" <?php echo $sort === 'price_asc' ? 'selected' : ''; ?>>Price: Low to High</option>
                    <option value="price_desc" <?php echo $sort === 'price_desc' ? 'selected' : ''; ?>>Price: High to Low</option>
                </select>
            </div>

            <!-- Filter submit button -->
            <div style="flex-shrink: 0;">
                <button type="submit" class="btn btn-primary" style="padding: 12px 24px;"><i class="fas fa-filter"></i> Apply</button>
                <?php if (!empty($search) || $category > 0 || $sort !== 'date_asc'): ?>
                    <a href="events.php" class="btn btn-outline-light" style="padding: 12px 24px;"><i class="fas fa-sync-alt"></i> Reset</a>
                <?php endif; ?>
            </div>
        </form>

        <!-- Events Grid -->
        <div class="events-grid">
            <?php if ($eventsResult && $eventsResult->num_rows > 0): ?>
                <?php while ($event = $eventsResult->fetch_assoc()): ?>
                    <div class="card event-card animate-on-scroll">
                        <div class="card-img-wrapper">
                            <span class="card-category badge badge-primary">
                                <i class="fas <?php echo $event['category_icon'] ?? 'fa-tag'; ?>"></i> 
                                <?php echo htmlspecialchars($event['category_name']); ?>
                            </span>
                            <img src="<?php echo htmlspecialchars($event['image']); ?>" alt="<?php echo htmlspecialchars($event['title']); ?>" class="card-img">
                        </div>
                        <div class="card-body">
                            <h3 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h3>
                            <p class="card-text"><?php echo truncateText(htmlspecialchars($event['description']), 100); ?></p>
                            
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
                                <a href="event_detail.php?id=<?php echo $event['id']; ?>" class="btn btn-primary btn-sm">Get Tickets</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state" style="grid-column: 1 / -1; width: 100%;">
                    <i class="fas fa-search-minus"></i>
                    <h3>No Events Found</h3>
                    <p>No active matches for "<strong><?php echo htmlspecialchars($search); ?></strong>" in the selected criteria. Try adjusting filters.</p>
                    <a href="events.php" class="btn btn-primary btn-sm">View All Events</a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo $category; ?>&sort=<?php echo $sort; ?>"><i class="fas fa-chevron-left"></i></a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i === $page): ?>
                        <span class="active"><?php echo $i; ?></span>
                    <?php else: ?>
                        <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo $category; ?>&sort=<?php echo $sort; ?>"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo $category; ?>&sort=<?php echo $sort; ?>"><i class="fas fa-chevron-right"></i></a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
