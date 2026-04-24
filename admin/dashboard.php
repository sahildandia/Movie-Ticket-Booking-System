<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

// Stats
$stats = [
    'movies' => $pdo->query("SELECT COUNT(*) FROM movies")->fetchColumn(),
    'theatres' => $pdo->query("SELECT COUNT(*) FROM theatres")->fetchColumn(),
    'bookings' => $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn(),
    'revenue' => $pdo->query("SELECT SUM(total_amount) FROM bookings WHERE status='confirmed'")->fetchColumn() ?: 0
];

require_once '../includes/header.php'; 
?>

<style>
.admin-dashboard {
    background: linear-gradient(135deg, var(--bg-color) 0%, #0a0a0a 100%);
    min-height: 100vh;
}

.dashboard-header {
    background: linear-gradient(135deg, var(--primary-color) 0%, #8b0000 100%);
    padding: 50px 0;
    color: white;
    margin-bottom: 40px;
}

.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.header-title {
    font-size: 2.5rem;
    font-weight: 700;
}

.header-subtitle {
    color: rgba(255, 255, 255, 0.9);
    font-size: 1rem;
}

.stat-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
    margin-bottom: 40px;
}

.stat-card {
    background: linear-gradient(135deg, #1a1a1a 0%, #141414 100%);
    border: 1px solid #2a2a2a;
    border-radius: 12px;
    padding: 30px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    animation: slideInUp 0.5s ease-out;
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-color), #ff3d3d);
}

.stat-card:hover {
    transform: translateY(-8px);
    border-color: var(--primary-color);
    box-shadow: 0 20px 50px rgba(229, 9, 20, 0.25);
}

.stat-icon {
    width: 70px;
    height: 70px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    margin-bottom: 20px;
    background: rgba(229, 9, 20, 0.1);
    color: var(--primary-color);
    border: 2px solid rgba(229, 9, 20, 0.2);
}

.stat-label {
    font-size: 0.85rem;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin-bottom: 12px;
    font-weight: 700;
}

.stat-value {
    font-size: 2.8rem;
    font-weight: 700;
    color: #ffffff;
    margin-bottom: 10px;
}

.stat-change {
    font-size: 0.9rem;
    color: #4ade80;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 5px;
}

.main-content {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 30px;
    margin-top: 40px;
}

.sidebar-menu {
    height: fit-content;
    position: sticky;
    top: 100px;
    background: linear-gradient(135deg, #1a1a1a 0%, #141414 100%);
    border: 1px solid #2a2a2a;
    border-radius: 12px;
    padding: 25px;
}

.sidebar-title {
    font-size: 0.9rem;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin-bottom: 20px;
    font-weight: 700;
}

.menu-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 15px 18px;
    margin-bottom: 10px;
    border-radius: 10px;
    color: #bbb;
    text-decoration: none;
    transition: all 0.3s ease;
    border-left: 3px solid transparent;
    font-weight: 500;
}

.menu-item:hover {
    color: var(--primary-color);
    background: rgba(229, 9, 20, 0.1);
    border-left-color: var(--primary-color);
}

.menu-item.active {
    color: var(--primary-color);
    background: rgba(229, 9, 20, 0.15);
    border-left-color: var(--primary-color);
}

.menu-item i {
    width: 20px;
    text-align: center;
}

.content-section {
    background: linear-gradient(135deg, #1a1a1a 0%, #141414 100%);
    border: 1px solid #2a2a2a;
    border-radius: 12px;
    padding: 30px;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 2px solid #2a2a2a;
}

.section-title {
    font-size: 1.7rem;
    font-weight: 700;
    color: #ffffff;
    margin: 0;
}

.view-all-link {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 700;
    transition: all 0.3s ease;
    font-size: 0.95rem;
    display: flex;
    align-items: center;
    gap: 8px;
}

.view-all-link:hover {
    color: #ff3d3d;
}

.bookings-table {
    margin: 0;
    background: #0a0a0a !important;
    border-collapse: separate;
    border-spacing: 0;
}

.bookings-table thead th {
    background: #0a0a0a !important;
    border: none !important;
    border-bottom: 3px solid var(--primary-color) !important;
    color: var(--primary-color) !important;
    font-weight: 700 !important;
    text-transform: uppercase;
    font-size: 0.95rem !important;
    letter-spacing: 2px;
    padding: 22px 18px !important;
}

.bookings-table tbody {
    background: #0a0a0a !important;
}

.bookings-table tbody tr {
    border: 1px solid #2a2a2a !important;
    border-bottom: 1px solid #2a2a2a !important;
    transition: all 0.3s ease;
    background-color: #141414 !important;
}

.bookings-table tbody tr:first-child {
    border-top: 1px solid #2a2a2a !important;
}

.bookings-table tbody tr:nth-child(odd) {
    background-color: #141414 !important;
}

.bookings-table tbody tr:nth-child(even) {
    background-color: #1a1a1a !important;
}

.bookings-table tbody tr:hover {
    background: rgba(229, 9, 20, 0.15) !important;
    border-left: 4px solid var(--primary-color);
    transform: scale(1.01);
    box-shadow: 0 8px 20px rgba(229, 9, 20, 0.25);
}

.bookings-table tbody td {
    padding: 22px 18px !important;
    color: #ffffff !important;
    vertical-align: middle !important;
    font-weight: 500;
    font-size: 0.95rem !important;
    border: none !important;
    background: inherit;
}

.booking-id-cell {
    font-weight: 700 !important;
    color: var(--primary-color) !important;
    font-family: 'Courier New', monospace;
    letter-spacing: 0.5px;
    font-size: 0.9rem !important;
}

.user-cell {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #ffffff !important;
    font-weight: 600;
    font-size: 0.95rem;
}

.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-color), #8b0000);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 0.95rem;
    flex-shrink: 0;
    box-shadow: 0 2px 8px rgba(229, 9, 20, 0.3);
}

.amount-cell {
    color: #4ade80 !important;
    font-weight: 700 !important;
    font-size: 1.1rem !important;
}

.status-badge {
    padding: 8px 16px;
    border-radius: 25px;
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    width: fit-content;
    display: inline-block;
    border: 1.5px solid;
}

.status-badge.confirmed {
    background: rgba(74, 222, 128, 0.15);
    color: #4ade80;
    border-color: #4ade80;
}

.status-badge.pending {
    background: rgba(251, 191, 36, 0.15);
    color: #fbbf24;
    border-color: #fbbf24;
}

.status-badge.cancelled {
    background: rgba(255, 107, 107, 0.15);
    color: #ff6b6b;
    border-color: #ff6b6b;
}

.date-cell {
    color: #bfbfbf !important;
    font-size: 0.9rem !important;
    font-weight: 500;
}

.table-responsive {
    background-color: transparent !important;
}

@media (max-width: 768px) {
    .header-content {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    
    .stat-cards {
        grid-template-columns: 1fr;
    }
    
    .main-content {
        grid-template-columns: 1fr;
    }
    
    .sidebar-menu {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        position: static;
        height: auto;
    }
    
    .menu-item {
        margin-bottom: 0;
    }
    
    .bookings-table {
        font-size: 0.85rem;
    }
    
    .bookings-table thead th,
    .bookings-table tbody td {
        padding: 10px;
    }
}
</style>

<div class="admin-dashboard">
    <div class="dashboard-header">
        <div class="container">
            <div class="header-content">
                <div>
                    <h1 class="header-title"><i class="fas fa-tachometer-alt me-3"></i>Admin Dashboard</h1>
                    <p class="header-subtitle">Welcome back! Here's what's happening with your cinema.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Statistics Cards -->
        <div class="stat-cards">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-film"></i>
                </div>
                <div class="stat-label">Total Movies</div>
                <div class="stat-value"><?php echo $stats['movies']; ?></div>
                <div class="stat-change"><i class="fas fa-arrow-up"></i> Movies in system</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-landmark"></i>
                </div>
                <div class="stat-label">Total Theatres</div>
                <div class="stat-value"><?php echo $stats['theatres']; ?></div>
                <div class="stat-change"><i class="fas fa-arrow-up"></i> Active locations</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                <div class="stat-label">Total Bookings</div>
                <div class="stat-value"><?php echo $stats['bookings']; ?></div>
                <div class="stat-change"><i class="fas fa-arrow-up"></i> All time</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-label">Total Revenue</div>
                <div class="stat-value"><?php echo formatPrice($stats['revenue']); ?></div>
                <div class="stat-change"><i class="fas fa-arrow-up"></i> Confirmed bookings</div>
            </div>
        </div>

        <!-- Main Content Section -->
        <div class="main-content">
            <!-- Sidebar Menu -->
            <aside class="sidebar-menu">
                <div class="sidebar-title">Management</div>
                <a href="dashboard.php" class="menu-item active">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
                <a href="movies.php" class="menu-item">
                    <i class="fas fa-film"></i>
                    <span>Movies</span>
                </a>
                <a href="theatres.php" class="menu-item">
                    <i class="fas fa-landmark"></i>
                    <span>Theatres</span>
                </a>
                <a href="screens.php" class="menu-item">
                    <i class="fas fa-door-open"></i>
                    <span>Screens</span>
                </a>
                <a href="showtimes.php" class="menu-item">
                    <i class="fas fa-clock"></i>
                    <span>Showtimes</span>
                </a>
                <a href="bookings.php" class="menu-item">
                    <i class="fas fa-list"></i>
                    <span>Bookings</span>
                </a>
            </aside>

            <!-- Recent Bookings Section -->
            <div class="content-section">
                <div class="section-header">
                    <div>
                        <h2 class="section-title"><i class="fas fa-history me-2"></i>Recent Bookings</h2>
                    </div>
                    <a href="bookings.php" class="view-all-link">
                        <span>View All</span> <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                
                <div class="table-responsive" style="background: #0a0a0a !important;">
                    <table class="table bookings-table" style="background-color: #0a0a0a !important;">
                        <thead style="background-color: #0a0a0a !important;">
                            <tr>
                                <th>Booking ID</th>
                                <th>User</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody style="background-color: #0a0a0a !important;">
                            <?php
                            $stmt = $pdo->query("SELECT b.*, u.name as user_name FROM bookings b JOIN users u ON b.user_id = u.id ORDER BY b.booking_time DESC LIMIT 8");
                            if ($stmt->rowCount() > 0) {
                                while ($row = $stmt->fetch()) {
                                    $initials = strtoupper(substr($row['user_name'], 0, 1));
                                    $date = date('M d, Y • h:i A', strtotime($row['booking_time']));
                                    echo "<tr>
                                        <td class='booking-id-cell'>{$row['booking_uid']}</td>
                                        <td>
                                            <div class='user-cell'>
                                                <div class='user-avatar'>$initials</div>
                                                <span>" . htmlspecialchars($row['user_name']) . "</span>
                                            </div>
                                        </td>
                                        <td class='amount-cell'>" . formatPrice($row['total_amount']) . "</td>
                                        <td><span class='status-badge " . strtolower($row['status']) . "'>" . strtoupper($row['status']) . "</span></td>
                                        <td class='date-cell'>$date</td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center' style='color: #999; padding: 40px;'>No bookings yet</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>