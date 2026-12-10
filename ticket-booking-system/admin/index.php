<?php
/**
 * Admin Dashboard Index
 * Ticket Booking System - College Project
 */

require_once '../config/database.php';
require_once '../config/session.php';
require_once '../includes/functions.php';

// Access Guard: Admin only
requireAdmin();

// 1. Fetch general counts stats
$totalUsers = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'")->fetch_assoc()['count'];
$totalEvents = $conn->query("SELECT COUNT(*) as count FROM events")->fetch_assoc()['count'];
$totalBookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'confirmed'")->fetch_assoc()['count'];

$revenueQuery = $conn->query("SELECT SUM(total_amount) as total FROM bookings WHERE status = 'confirmed'");
$totalRevenue = $revenueQuery->fetch_assoc()['total'] ?? 0.00;

// 2. Fetch recent bookings list
$recentBookingsQuery = "SELECT b.*, e.title as event_title, u.name as customer_name 
                        FROM bookings b
                        JOIN events e ON b.event_id = e.id
                        JOIN users u ON b.user_id = u.id
                        ORDER BY b.booking_date DESC LIMIT 5";
$recentBookingsResult = $conn->query($recentBookingsQuery);

// 3. Chart data: Booking volume over time (Last 6 Months)
$monthsData = [];
$bookingCountsData = [];
for ($i = 5; $i >= 0; $i--) {
    $monthName = date('M Y', strtotime("-$i months"));
    $monthVal = date('Y-m', strtotime("-$i months"));
    
    $queryStr = "SELECT COUNT(*) as count FROM bookings WHERE status = 'confirmed' AND DATE_FORMAT(booking_date, '%Y-%m') = ?";
    $stmt = $conn->prepare($queryStr);
    $stmt->bind_param("s", $monthVal);
    $stmt->execute();
    $count = $stmt->get_result()->fetch_assoc()['count'] ?? 0;
    
    $monthsData[] = $monthName;
    $bookingCountsData[] = $count;
}

// 4. Chart data: Revenue distribution by category
$categoriesList = [];
$revenuePerCat = [];
$catQuery = "SELECT c.name, SUM(b.total_amount) as total 
             FROM bookings b 
             JOIN events e ON b.event_id = e.id 
             JOIN categories c ON e.category_id = c.id
             WHERE b.status = 'confirmed' 
             GROUP BY c.id";
$catResult = $conn->query($catQuery);
if ($catResult && $catResult->num_rows > 0) {
    while ($row = $catResult->fetch_assoc()) {
        $categoriesList[] = $row['name'];
        $revenuePerCat[] = (float)$row['total'];
    }
}

$pageTitle = 'Dashboard';
require_once '../includes/admin_header.php';
?>

<!-- Admin Dashboard Stats Grid -->
<div class="admin-stats-grid">
    <div class="admin-stat-card purple">
        <div class="admin-stat-icon"><i class="fas fa-users"></i></div>
        <div>
            <div class="admin-stat-value"><?php echo $totalUsers; ?></div>
            <div class="admin-stat-label">Total Users</div>
        </div>
    </div>
    
    <div class="admin-stat-card green">
        <div class="admin-stat-icon"><i class="fas fa-ticket-alt"></i></div>
        <div>
            <div class="admin-stat-value"><?php echo $totalBookings; ?></div>
            <div class="admin-stat-label">Tickets Booked</div>
        </div>
    </div>
    
    <div class="admin-stat-card orange">
        <div class="admin-stat-icon"><i class="fas fa-wallet"></i></div>
        <div>
            <div class="admin-stat-value"><?php echo formatCurrency($totalRevenue); ?></div>
            <div class="admin-stat-label">Total Revenue</div>
        </div>
    </div>

    <div class="admin-stat-card cyan">
        <div class="admin-stat-icon"><i class="fas fa-calendar-alt"></i></div>
        <div>
            <div class="admin-stat-value"><?php echo $totalEvents; ?></div>
            <div class="admin-stat-label">Events Hosted</div>
        </div>
    </div>
</div>

<!-- Charts Grid -->
<div class="charts-grid">
    <!-- Chart: Booking over time -->
    <div class="chart-card">
        <h3><i class="fas fa-chart-line"></i> Bookings Volume Trend (Last 6 Months)</h3>
        <div class="chart-container">
            <canvas id="bookingsTrendChart"></canvas>
        </div>
    </div>

    <!-- Chart: Category revenue distribution -->
    <div class="chart-card">
        <h3><i class="fas fa-chart-pie"></i> Revenue by Category</h3>
        <div class="chart-container">
            <canvas id="categoryRevenueChart"></canvas>
        </div>
    </div>
</div>

<!-- Recent bookings table card -->
<div class="admin-table-card">
    <div class="admin-table-header">
        <h3><i class="fas fa-history"></i> Recent Event Registrations</h3>
        <a href="manage_bookings.php" class="admin-btn admin-btn-outline admin-btn-sm">View All Bookings</a>
    </div>

    <?php if ($recentBookingsResult && $recentBookingsResult->num_rows > 0): ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Ref Code</th>
                    <th>Customer</th>
                    <th>Event Title</th>
                    <th>Booking Date</th>
                    <th>Tickets</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($booking = $recentBookingsResult->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($booking['booking_ref']); ?></strong></td>
                        <td><?php echo htmlspecialchars($booking['customer_name']); ?></td>
                        <td><?php echo htmlspecialchars($booking['event_title']); ?></td>
                        <td><?php echo date('M d, Y h:i A', strtotime($booking['booking_date'])); ?></td>
                        <td><?php echo htmlspecialchars($booking['num_tickets']); ?></td>
                        <td><strong style="color: #00E676;"><?php echo formatCurrency($booking['total_amount']); ?></strong></td>
                        <td><?php echo getStatusBadge($booking['status']); ?></td>
                        <td>
                            <a href="../user/booking_confirm.php?ref=<?php echo $booking['booking_ref']; ?>" class="admin-btn admin-btn-outline admin-btn-sm" target="_blank"><i class="fas fa-eye"></i> Receipt</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="admin-empty">
            <i class="fas fa-receipt"></i>
            <h3>No Bookings Record Found</h3>
            <p>Once users make event registrations, their details will display here.</p>
        </div>
    <?php endif; ?>
</div>

<!-- Chart.js configuration scripts -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Line Chart
    const lineCtx = document.getElementById('bookingsTrendChart').getContext('2d');
    new Chart(lineCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($monthsData); ?>,
            datasets: [{
                label: 'Bookings Volume',
                data: <?php echo json_encode($bookingCountsData); ?>,
                borderColor: '#6C63FF',
                backgroundColor: 'rgba(108, 99, 255, 0.15)',
                borderWidth: 3,
                fill: true,
                tension: 0.3,
                pointBackgroundColor: '#8B83FF',
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                x: { grid: { color: 'rgba(255, 255, 255, 0.05)' }, ticks: { color: '#6B6D8A' } },
                y: { grid: { color: 'rgba(255, 255, 255, 0.05)' }, ticks: { color: '#6B6D8A', stepSize: 1 } }
            }
        }
    });

    // 2. Pie/Doughnut Chart
    const pieCtx = document.getElementById('categoryRevenueChart').getContext('2d');
    new Chart(pieCtx, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($categoriesList); ?>,
            datasets: [{
                data: <?php echo json_encode($revenuePerCat); ?>,
                backgroundColor: ['#6C63FF', '#FF6584', '#00D4FF', '#FF9100', '#00E676'],
                borderWidth: 1,
                borderColor: 'rgba(255, 255, 255, 0.1)'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { color: '#A7A9BE', font: { size: 10 } } }
            }
        }
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>
