<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$booking_uid = isset($_GET['booking_id']) ? sanitizeInput($_GET['booking_id']) : '';

if (empty($booking_uid)) {
    redirect('index.php');
}

// Fetch Booking Details
$sql = "SELECT b.*, m.title as movie_title, t.name as theatre_name, s.screen_name, st.show_date, st.show_time 
        FROM bookings b 
        JOIN showtimes st ON b.showtime_id = st.id 
        JOIN movies m ON st.movie_id = m.id 
        JOIN screens s ON st.screen_id = s.id 
        JOIN theatres t ON s.theatre_id = t.id 
        WHERE b.booking_uid = ? AND b.user_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$booking_uid, $_SESSION['user_id']]);
$booking = $stmt->fetch();

if (!$booking) {
    die("Booking not found or access denied.");
}

// Fetch Seats
$seat_stmt = $pdo->prepare("SELECT seat_number FROM booking_seats WHERE booking_id = ?");
$seat_stmt->execute([$booking['id']]);
$seats = $seat_stmt->fetchAll(PDO::FETCH_COLUMN);

require_once 'includes/header.php'; 
?>

<style>
.ticket-header {
    background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
    padding: 20px;
    border-radius: 12px 12px 0 0;
    text-align: center;
    color: white;
    margin-bottom: 0;
}

.ticket-header h3 {
    font-size: 1.8rem;
    font-weight: 700;
    margin: 0;
}

.ticket-card {
    background: linear-gradient(135deg, #1a1a1a 0%, #141414 100%);
    border: 2px solid #2a2a2a;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 10px 40px rgba(229, 9, 20, 0.2);
}

.ticket-body {
    padding: 40px 35px;
}

.ticket-title {
    font-size: 2.2rem;
    font-weight: 700;
    color: #ffffff;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 15px;
    text-shadow: 0 2px 8px rgba(0, 0, 0, 0.5);
}

.booking-id-section {
    margin-bottom: 30px;
    padding: 15px;
    background: rgba(229, 9, 20, 0.1);
    border: 1px solid rgba(229, 9, 20, 0.3);
    border-radius: 8px;
    text-align: center;
}

.booking-id-label {
    color: #888888;
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 5px;
}

.booking-id-value {
    color: var(--primary-color);
    font-size: 1.3rem;
    font-weight: 700;
    font-family: 'Courier New', monospace;
}

.ticket-details {
    margin-bottom: 30px;
}

.detail-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}

.detail-item {
    padding: 15px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid #2a2a2a;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.detail-item:hover {
    background: rgba(229, 9, 20, 0.1);
    border-color: rgba(229, 9, 20, 0.3);
}

.detail-label {
    color: #888888;
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 8px;
}

.detail-value {
    color: #ffffff;
    font-size: 1.1rem;
    font-weight: 700;
}

.seats-section {
    padding: 20px;
    background: rgba(229, 9, 20, 0.1);
    border: 2px solid rgba(229, 9, 20, 0.3);
    border-radius: 8px;
    margin-bottom: 30px;
    text-align: center;
}

.seats-label {
    color: #888888;
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 10px;
}

.seats-value {
    color: var(--primary-color);
    font-size: 1.8rem;
    font-weight: 700;
    font-family: 'Courier New', monospace;
    letter-spacing: 3px;
}

.total-section {
    text-align: center;
    padding: 25px;
    background: linear-gradient(135deg, rgba(74, 222, 128, 0.15), rgba(34, 197, 94, 0.1));
    border: 2px solid rgba(74, 222, 128, 0.3);
    border-radius: 8px;
    margin-bottom: 30px;
}

.total-label {
    color: #888888;
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 10px;
}

.total-amount {
    color: #4ade80;
    font-size: 2.5rem;
    font-weight: 700;
    font-family: 'Courier New', monospace;
}

.qr-code-section {
    text-align: center;
    padding: 25px;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid #2a2a2a;
    border-radius: 8px;
    margin-bottom: 30px;
}

.qr-code-section img {
    max-width: 180px;
    height: auto;
    background: white;
    padding: 10px;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
}

.ticket-footer {
    background: linear-gradient(135deg, #0a0a0a 0%, #0f0f0f 100%);
    border-top: 1px solid #2a2a2a;
    padding: 20px 35px;
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-print {
    background: linear-gradient(135deg, var(--primary-color), #8b0000);
    color: white;
    border: none;
    font-weight: 700;
    padding: 12px 28px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-print:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(229, 9, 20, 0.3);
    color: white;
}

.btn-home {
    background: rgba(23, 162, 184, 0.15);
    color: #17a2b8;
    border: 1.5px solid #17a2b8;
    font-weight: 700;
    padding: 12px 28px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-home:hover {
    background: rgba(23, 162, 184, 0.25);
    color: #20c997;
    border-color: #20c997;
}

@media print {
    .ticket-footer,
    .no-print {
        display: none !important;
    }
    
    .ticket-card {
        box-shadow: none;
        border: 1px solid #333;
    }
}

@media (max-width: 768px) {
    .detail-row {
        grid-template-columns: 1fr;
    }
    
    .ticket-body {
        padding: 25px 20px;
    }
    
    .ticket-title {
        font-size: 1.8rem;
    }
    
    .total-amount {
        font-size: 2rem;
    }
}
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="ticket-card" id="ticket-card">
                <div class="ticket-header">
                    <h3><i class="fas fa-check-circle"></i> Booking Confirmed!</h3>
                </div>
                
                <div class="ticket-body">
                    <!-- Movie Title -->
                    <div class="text-center mb-4">
                        <h2 class="ticket-title"><?php echo htmlspecialchars($booking['movie_title']); ?></h2>
                    </div>
                    
                    <!-- Booking ID -->
                    <div class="booking-id-section">
                        <div class="booking-id-label">Booking ID</div>
                        <div class="booking-id-value"><?php echo $booking_uid; ?></div>
                    </div>
                    
                    <!-- Theatre & Screen -->
                    <div class="ticket-details">
                        <div class="detail-row">
                            <div class="detail-item">
                                <div class="detail-label"><i class="fas fa-building me-2"></i>Theatre</div>
                                <div class="detail-value"><?php echo htmlspecialchars($booking['theatre_name']); ?></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label"><i class="fas fa-door-open me-2"></i>Screen</div>
                                <div class="detail-value"><?php echo htmlspecialchars($booking['screen_name']); ?></div>
                            </div>
                        </div>
                        
                        <!-- Date & Time -->
                        <div class="detail-row">
                            <div class="detail-item">
                                <div class="detail-label"><i class="fas fa-calendar me-2"></i>Date</div>
                                <div class="detail-value"><?php echo date('d M Y', strtotime($booking['show_date'])); ?></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label"><i class="fas fa-clock me-2"></i>Time</div>
                                <div class="detail-value"><?php echo date('h:i A', strtotime($booking['show_time'])); ?></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Seats -->
                    <div class="seats-section">
                        <div class="seats-label"><i class="fas fa-chair me-2"></i>Your Seats</div>
                        <div class="seats-value"><?php echo implode(', ', $seats); ?></div>
                    </div>
                    
                    <!-- Total Amount -->
                    <div class="total-section">
                        <div class="total-label">Total Amount</div>
                        <div class="total-amount">₹<?php echo number_format($booking['total_amount'], 2); ?></div>
                    </div>
                    
                    <!-- QR Code -->
                    <div class="qr-code-section no-print">
                        <p style="color: #888888; font-size: 0.85rem; margin-bottom: 15px; text-transform: uppercase; letter-spacing: 1px;">Scan this code at the theatre</p>
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=<?php echo $booking_uid; ?>" alt="QR Code">
                    </div>
                </div>
                
                <div class="ticket-footer no-print">
                    <button onclick="window.print()" class="btn-print">
                        <i class="fas fa-print"></i> Print Ticket
                    </button>
                    <a href="index.php" class="btn-home">
                        <i class="fas fa-home"></i> Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<?php require_once 'includes/footer.php'; ?>