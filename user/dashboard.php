<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('../login.php');
}

require_once '../includes/header.php'; 
?>

<style>
.dashboard-header {
    background: linear-gradient(135deg, var(--primary-color) 0%, #8b0000 100%);
    padding: 60px 0;
    color: white;
    margin-bottom: 40px;
    border-radius: 0 0 15px 15px;
}

.dashboard-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin: 0;
}

.dashboard-subtitle {
    font-size: 1.1rem;
    opacity: 0.9;
    margin-top: 10px;
}

.booking-card {
    background: linear-gradient(135deg, #1a1a1a 0%, #161616 100%);
    border: 1px solid #333;
    border-radius: 12px;
    padding: 30px;
    margin-bottom: 25px;
    transition: all 0.3s ease;
    animation: slideIn 0.5s ease-out;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.booking-card:hover {
    border-color: var(--primary-color);
    box-shadow: 0 20px 50px rgba(229, 9, 20, 0.25);
    transform: translateY(-8px);
}

.booking-header {
    display: flex;
    justify-content: space-between;
    align-items: start;
    margin-bottom: 25px;
    padding-bottom: 20px;
    border-bottom: 2px solid #333;
}

.booking-id {
    font-size: 0.8rem;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    font-weight: 700;
}

.booking-title {
    font-size: 1.7rem;
    font-weight: 700;
    color: #ffffff;
    margin: 10px 0 0 0;
}

.status-badge {
    padding: 12px 20px;
    border-radius: 25px;
    font-size: 0.85rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    display: inline-block;
    border: 1.5px solid;
}

.status-badge.confirmed {
    background: rgba(74, 222, 128, 0.15);
    color: #4ade80;
    border-color: #4ade80;
}

.status-badge.cancelled {
    background: rgba(255, 107, 107, 0.15);
    color: #ff6b6b;
    border-color: #ff6b6b;
}

.booking-details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 25px;
    margin-bottom: 25px;
}

.detail-item {
    display: flex;
    flex-direction: column;
}

.detail-label {
    font-size: 0.8rem;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 10px;
    font-weight: 700;
}

.detail-value {
    font-size: 1.15rem;
    color: #ffffff;
    font-weight: 600;
}

.detail-value.amount {
    color: #4ade80;
    font-size: 1.5rem;
    font-weight: 700;
}

.booking-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.btn-action {
    padding: 11px 22px;
    border-radius: 8px;
    border: none;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.95rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-view {
    background: linear-gradient(135deg, var(--primary-color) 0%, #8b0000 100%);
    color: white;
}

.btn-view:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(229, 9, 20, 0.4);
    color: white;
}

.btn-cancel {
    background: rgba(255, 107, 107, 0.15);
    color: #ff6b6b;
    border: 1.5px solid #ff6b6b;
}

.btn-cancel:hover {
    background: rgba(255, 107, 107, 0.25);
    border-color: #ff5252;
    color: #ff5252;
}

.empty-state {
    text-align: center;
    padding: 80px 20px;
}

.empty-icon {
    font-size: 5rem;
    color: var(--primary-color);
    opacity: 0.4;
    margin-bottom: 20px;
}

.empty-title {
    font-size: 1.8rem;
    color: #ffffff;
    margin-bottom: 15px;
    font-weight: 700;
}

.empty-text {
    color: #aaa;
    margin-bottom: 30px;
    font-size: 1.1rem;
}

.btn-book-now {
    background: linear-gradient(135deg, var(--primary-color) 0%, #8b0000 100%);
    color: white;
    padding: 12px 30px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
}

.btn-book-now:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(229, 9, 20, 0.3);
    color: white;
}

@media (max-width: 768px) {
    .dashboard-title {
        font-size: 1.8rem;
    }
    
    .booking-card {
        padding: 20px;
    }
    
    .booking-header {
        flex-direction: column;
    }
    
    .booking-details {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="dashboard-header">
    <div class="container">
        <h1 class="dashboard-title"><i class="fas fa-ticket-alt me-3"></i>My Bookings</h1>
        <p class="dashboard-subtitle">Manage and view all your movie ticket bookings</p>
    </div>
</div>

<div class="container">
    <?php
    $sql = "SELECT b.*, m.title as movie_title, t.name as theatre_name, s.screen_name, st.show_date, st.show_time,
            GROUP_CONCAT(bs.seat_number SEPARATOR ', ') as seats
            FROM bookings b 
            JOIN showtimes st ON b.showtime_id = st.id 
            JOIN movies m ON st.movie_id = m.id 
            JOIN screens s ON st.screen_id = s.id 
            JOIN theatres t ON s.theatre_id = t.id 
            LEFT JOIN booking_seats bs ON bs.booking_id = b.id
            WHERE b.user_id = ?
            GROUP BY b.id
            ORDER BY b.booking_time DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_SESSION['user_id']]);
    
    if ($stmt->rowCount() > 0):
        while($row = $stmt->fetch()):
            $show_time = strtotime($row['show_date'] . ' ' . $row['show_time']);
            $can_cancel = $row['status'] == 'confirmed' && ($show_time - time() > 7200);
    ?>
        <div class="booking-card">
            <div class="booking-header">
                <div>
                    <div class="booking-id"># <?php echo htmlspecialchars($row['booking_uid']); ?></div>
                    <div class="booking-title"><?php echo htmlspecialchars($row['movie_title']); ?></div>
                </div>
                <span class="status-badge <?php echo strtolower($row['status']); ?>">
                    <i class="fas fa-<?php echo ($row['status'] == 'confirmed' ? 'check-circle' : 'times-circle'); ?> me-2"></i>
                    <?php echo ucfirst($row['status']); ?>
                </span>
            </div>
            
            <div class="booking-details">
                <div class="detail-item">
                    <div class="detail-label"><i class="fas fa-landmark me-2"></i>Theatre</div>
                    <div class="detail-value"><?php echo htmlspecialchars($row['theatre_name']); ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label"><i class="fas fa-door-open me-2"></i>Screen</div>
                    <div class="detail-value"><?php echo htmlspecialchars($row['screen_name']); ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label"><i class="fas fa-calendar-alt me-2"></i>Show Date & Time</div>
                    <div class="detail-value"><?php echo date('M d, Y • h:i A', strtotime($row['show_date'] . ' ' . $row['show_time'])); ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label"><i class="fas fa-chair me-2"></i>Seats</div>
                    <div class="detail-value"><?php echo htmlspecialchars($row['seats']); ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label"><i class="fas fa-rupee-sign me-2"></i>Amount Paid</div>
                    <div class="detail-value amount"><?php echo formatPrice($row['total_amount']); ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label"><i class="fas fa-clock me-2"></i>Booked On</div>
                    <div class="detail-value"><?php echo date('M d, Y • h:i A', strtotime($row['booking_time'])); ?></div>
                </div>
            </div>
            
            <div class="booking-actions">
                <a href="../booking_success.php?booking_id=<?php echo htmlspecialchars($row['booking_uid']); ?>" class="btn-action btn-view">
                    <i class="fas fa-eye me-2"></i>View Ticket
                </a>
                <?php if ($can_cancel): ?>
                    <a href="cancel_booking.php?id=<?php echo htmlspecialchars($row['booking_uid']); ?>" 
                       class="btn-action btn-cancel" 
                       onclick="return confirm('Are you sure you want to cancel this booking? You will receive a refund.');">
                        <i class="fas fa-times me-2"></i>Cancel Booking
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php 
        endwhile; 
    else: 
    ?>
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-inbox"></i>
            </div>
            <div class="empty-title">No Bookings Yet</div>
            <p class="empty-text">You haven't booked any movie tickets yet. Start your adventure now!</p>
            <a href="../index.php" class="btn-book-now">
                <i class="fas fa-search me-2"></i>Browse Movies
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>