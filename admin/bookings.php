<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

// Handle Cancel
if (isset($_GET['cancel_id'])) {
    $id = $_GET['cancel_id'];
    $stmt = $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ?");
    $stmt->execute([$id]);
    redirect('bookings.php?msg=cancelled');
}

require_once '../includes/header.php'; 
?>

<style>
.admin-page-header {
    background: linear-gradient(135deg, var(--primary-color) 0%, #8b0000 100%);
    padding: 50px 0;
    color: white;
    margin-bottom: 40px;
}

.admin-page-title {
    font-size: 2.2rem;
    font-weight: 700;
    margin: 0;
}

.admin-page-card {
    background: linear-gradient(135deg, #1a1a1a 0%, #141414 100%);
    border: 1px solid #2a2a2a;
    border-radius: 12px;
    margin-bottom: 30px;
}

.admin-page-card .card-body {
    padding: 30px;
}

.admin-page-table {
    background: #0a0a0a !important;
    margin: 0 !important;
    border-collapse: separate;
    border-spacing: 0;
}

.admin-page-table thead th {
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

.admin-page-table tbody tr {
    border: 1px solid #2a2a2a !important;
    border-bottom: 1px solid #2a2a2a !important;
    transition: all 0.3s ease;
    background-color: #141414 !important;
}

.admin-page-table tbody tr:nth-child(odd) {
    background-color: #141414 !important;
}

.admin-page-table tbody tr:nth-child(even) {
    background-color: #1a1a1a !important;
}

.admin-page-table tbody tr:hover {
    background: rgba(229, 9, 20, 0.15) !important;
    border-left: 4px solid var(--primary-color);
    transform: scale(1.01);
    box-shadow: 0 8px 20px rgba(229, 9, 20, 0.25);
}

.admin-page-table tbody td {
    padding: 22px 18px !important;
    color: #ffffff !important;
    vertical-align: middle;
    font-weight: 500;
    font-size: 0.95rem !important;
    border: none !important;
    background: inherit;
}

.status-success {
    background: rgba(74, 222, 128, 0.15);
    color: #4ade80;
    border-color: #4ade80;
}

.status-danger {
    background: rgba(255, 107, 107, 0.15);
    color: #ff6b6b;
    border-color: #ff6b6b;
}

.btn-cancel-booking {
    background: rgba(255, 107, 107, 0.15);
    color: #ff6b6b;
    border: 1.5px solid #ff6b6b;
}

.btn-cancel-booking:hover {
    background: rgba(255, 107, 107, 0.25);
    color: #ff5252;
    border-color: #ff5252;
}

@media (max-width: 768px) {
    .admin-page-table {
        font-size: 0.85rem;
    }
    
    .admin-page-table thead th,
    .admin-page-table tbody td {
        padding: 12px 10px !important;
    }
}
</style>

<div class="admin-page-header">
    <div class="container">
        <h1 class="admin-page-title"><i class="fas fa-list me-3"></i>All Bookings</h1>
    </div>
</div>

<div class="container">
    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'cancelled'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Booking cancelled successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="admin-page-card">
        <div class="card-body">
            <table class="table table-striped table-hover admin-page-table">
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>User</th>
                        <th>Movie</th>
                        <th>Theatre / Screen</th>
                        <th>Showtime</th>
                        <th>Seats</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT b.*, u.name as user_name, m.title as movie_title, t.name as theatre_name, s.screen_name, st.show_date, st.show_time,
                            GROUP_CONCAT(bs.seat_number SEPARATOR ', ') as seats
                            FROM bookings b 
                            JOIN users u ON b.user_id = u.id 
                            JOIN showtimes st ON b.showtime_id = st.id 
                            JOIN movies m ON st.movie_id = m.id 
                            JOIN screens s ON st.screen_id = s.id 
                            JOIN theatres t ON s.theatre_id = t.id 
                            LEFT JOIN booking_seats bs ON bs.booking_id = b.id
                            GROUP BY b.id
                            ORDER BY b.booking_time DESC";
                    $stmt = $pdo->query($sql);
                    while($row = $stmt->fetch()):
                    ?>
                        <tr>
                            <td style="color: var(--primary-color); font-weight: 700; font-family: 'Courier New', monospace;"><?php echo $row['booking_uid']; ?></td>
                            <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['movie_title']); ?></td>
                            <td><?php echo htmlspecialchars($row['theatre_name'] . ' - ' . $row['screen_name']); ?></td>
                            <td><?php echo date('M d, h:i A', strtotime($row['show_date'] . ' ' . $row['show_time'])); ?></td>
                            <td><small><?php echo $row['seats']; ?></small></td>
                            <td style="color: #4ade80; font-weight: 700; font-size: 1.05rem;"><?php echo formatPrice($row['total_amount']); ?></td>
                            <td>
                                <span class="badge <?php echo ($row['status'] == 'confirmed' ? 'status-success' : 'status-danger'); ?>" style="padding: 8px 14px; border: 1.5px solid; border-radius: 25px;">
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                                <?php if ($row['status'] == 'confirmed'): ?>
                                    <a href="bookings.php?cancel_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-cancel-booking ms-2" onclick="return confirm('Cancel this booking?')">Cancel</a>
                                <?php endif; ?>
                            </td>
                            <td style="color: #bfbfbf;"><?php echo date('M d, Y H:i', strtotime($row['booking_time'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>