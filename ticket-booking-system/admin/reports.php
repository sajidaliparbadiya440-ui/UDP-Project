<?php
/**
 * Admin Reports & Analytics
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

// Access guard
requireAdmin();

// Set date filters (default last 30 days)
$startDate = isset($_GET['start_date']) ? sanitize($_GET['start_date']) : date('Y-m-d', strtotime('-30 days'));
$endDate = isset($_GET['end_date']) ? sanitize($_GET['end_date']) : date('Y-m-d');

// 1. Fetch sales performance summary for the date range
$salesQuery = "SELECT COUNT(*) as bookings_count, SUM(num_tickets) as tickets_count, SUM(total_amount) as total_revenue 
               FROM bookings 
               WHERE status = 'confirmed' AND DATE(booking_date) BETWEEN ? AND ?";
$stmt = $conn->prepare($salesQuery);
$stmt->bind_param("ss", $startDate, $endDate);
$stmt->execute();
$salesSummary = $stmt->get_result()->fetch_assoc();

$bookingsCount = $salesSummary['bookings_count'] ?? 0;
$ticketsCount = $salesSummary['tickets_count'] ?? 0;
$totalRevenue = $salesSummary['total_revenue'] ?? 0.00;

// 2. Fetch sales by Event category for the date range
$catQuery = "SELECT c.name as category_name, SUM(b.total_amount) as revenue, SUM(b.num_tickets) as tickets 
             FROM bookings b
             JOIN events e ON b.event_id = e.id
             JOIN categories c ON e.category_id = c.id
             WHERE b.status = 'confirmed' AND DATE(b.booking_date) BETWEEN ? AND ?
             GROUP BY c.id
             ORDER BY revenue DESC";
$stmt = $conn->prepare($catQuery);
$stmt->bind_param("ss", $startDate, $endDate);
$stmt->execute();
$categorySalesResult = $stmt->get_result();

// 3. Fetch sales by Event listing performance for the date range
$eventQuery = "SELECT e.title, e.event_date, v.name as venue_name, SUM(b.total_amount) as revenue, SUM(b.num_tickets) as tickets 
               FROM bookings b
               JOIN events e ON b.event_id = e.id
               LEFT JOIN venues v ON e.venue_id = v.id
               WHERE b.status = 'confirmed' AND DATE(b.booking_date) BETWEEN ? AND ?
               GROUP BY e.id
               ORDER BY revenue DESC LIMIT 10";
$stmt = $conn->prepare($eventQuery);
$stmt->bind_param("ss", $startDate, $endDate);
$stmt->execute();
$eventSalesResult = $stmt->get_result();

$pageTitle = 'Reports & Analytics';
require_once '../includes/admin_header.php';
?>

<div class="admin-page-header">
    <div>
        <h1>Reports & Analytics</h1>
        <p>Analyze transaction logs, sales volumes, categories breakdowns, and run date range filters.</p>
    </div>
    <!-- Print action -->
    <button onclick="window.print()" class="admin-btn admin-btn-outline no-print"><i class="fas fa-print"></i> Print Report Page</button>
</div>

<!-- Date range filter box (no-print) -->
<div class="admin-table-card no-print animate-fadeInUp" style="padding: 20px; margin-bottom: 30px;">
    <form action="" method="GET" style="display: flex; gap: 20px; align-items: flex-end; flex-wrap: wrap;">
        <div class="admin-filter-group" style="flex: 1; min-width: 200px;">
            <label for="start_date">Start Date</label>
            <input type="date" name="start_date" id="start_date" class="form-control" value="<?php echo $startDate; ?>">
        </div>

        <div class="admin-filter-group" style="flex: 1; min-width: 200px;">
            <label for="end_date">End Date</label>
            <input type="date" name="end_date" id="end_date" class="form-control" value="<?php echo $endDate; ?>">
        </div>

        <div style="flex-shrink: 0;">
            <button type="submit" class="admin-btn admin-btn-primary" style="padding: 11px 24px;"><i class="fas fa-filter"></i> Filter</button>
            <a href="reports.php" class="admin-btn admin-btn-outline" style="padding: 11px 24px;"><i class="fas fa-sync-alt"></i> Reset</a>
        </div>
    </form>
</div>

<!-- Date Range Summary Badge (print-friendly) -->
<div style="margin-bottom: 25px; font-weight: 500; font-size: 1.05rem;" class="animate-fadeInUp">
    Report Scope Range: <strong style="color: var(--primary-light);"><?php echo formatDate($startDate); ?></strong> to <strong style="color: var(--primary-light);"><?php echo formatDate($endDate); ?></strong>
</div>

<!-- Financial Stats Cards -->
<div class="report-summary-grid animate-fadeInUp" style="margin-bottom: 30px; animation-delay: 0.1s;">
    <div class="report-card">
        <h4>Total Revenue Earned</h4>
        <div class="value green"><?php echo formatCurrency($totalRevenue); ?></div>
    </div>
    
    <div class="report-card">
        <h4>Total Tickets Booked</h4>
        <div class="value purple"><?php echo $ticketsCount; ?> Seat(s)</div>
    </div>

    <div class="report-card">
        <h4>Total Bookings Made</h4>
        <div class="value orange"><?php echo $bookingsCount; ?> Order(s)</div>
    </div>
</div>

<div class="charts-grid animate-fadeInUp" style="animation-delay: 0.2s;">
    <!-- Sales by Categories table card -->
    <div class="admin-table-card">
        <div class="admin-table-header">
            <h3><i class="fas fa-chart-pie"></i> Sales breakdown by Categories</h3>
        </div>

        <?php if ($categorySalesResult && $categorySalesResult->num_rows > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Category Name</th>
                        <th>Tickets Sold</th>
                        <th>Total Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $categorySalesResult->fetch_assoc()): ?>
                        <tr>
                            <td><strong style="color: #FFFFFE;"><?php echo htmlspecialchars($row['category_name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['tickets']); ?> unit(s)</td>
                            <td><strong style="color: #00E676;"><?php echo formatCurrency($row['revenue']); ?></strong></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="admin-empty">
                <i class="fas fa-exclamation-triangle"></i>
                <h3>No category transactions recorded.</h3>
            </div>
        <?php endif; ?>
    </div>

    <!-- Sales by events list table card -->
    <div class="admin-table-card" style="grid-column: 1 / -1;">
        <div class="admin-table-header">
            <h3><i class="fas fa-trophy"></i> Top 10 Performing Events</h3>
        </div>

        <?php if ($eventSalesResult && $eventSalesResult->num_rows > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Event Title</th>
                        <th>Show Date</th>
                        <th>Venue Location</th>
                        <th>Tickets Sold</th>
                        <th>Revenue Earned</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $eventSalesResult->fetch_assoc()): ?>
                        <tr>
                            <td><strong style="color: #FFFFFE;"><?php echo htmlspecialchars($row['title']); ?></strong></td>
                            <td><?php echo formatDate($row['event_date']); ?></td>
                            <td><?php echo htmlspecialchars($row['venue_name'] ?: 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($row['tickets']); ?> unit(s)</td>
                            <td><strong style="color: #00E676;"><?php echo formatCurrency($row['revenue']); ?></strong></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="admin-empty">
                <i class="fas fa-exclamation-circle"></i>
                <h3>No event bookings transactions recorded.</h3>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
