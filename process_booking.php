<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/WhatsAppNotificationService.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

// Razorpay Config
require_once 'config/razorpay_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $showtime_id = isset($_POST['showtime_id']) ? (int)$_POST['showtime_id'] : 0;
    $selected_seats_str = isset($_POST['selected_seats']) ? $_POST['selected_seats'] : '';
    
    // Razorpay Data
    $razorpay_payment_id = $_POST['razorpay_payment_id'] ?? null;
    $razorpay_order_id = $_POST['razorpay_order_id'] ?? null;
    $razorpay_signature = $_POST['razorpay_signature'] ?? null;

    if (empty($selected_seats_str) || $showtime_id == 0 || !$razorpay_payment_id || !$razorpay_order_id || !$razorpay_signature) {
        die("Invalid booking request or payment failed. Please try again.");
    }

    // Verify Signature
    $generated_signature = hash_hmac('sha256', $razorpay_order_id . "|" . $razorpay_payment_id, RAZORPAY_KEY_SECRET);

    if ($generated_signature !== $razorpay_signature) {
        die("Payment verification failed. Please contact support if money was deducted.");
    }
    
    $selected_seats = explode(',', $selected_seats_str);
    $seat_count = count($selected_seats);
    
    // Fetch ticket price
    $stmt = $pdo->prepare("SELECT ticket_price FROM showtimes WHERE id = ?");
    $stmt->execute([$showtime_id]);
    $showtime = $stmt->fetch();
    
    if (!$showtime) {
        die("Showtime not found.");
    }
    
    $total_amount = $seat_count * $showtime['ticket_price'];
    $booking_uid = strtoupper(uniqid('BKG'));
    
    try {
        $pdo->beginTransaction();
        
        // 1. Check seat availability again (Concurrency check)
        $placeholders = str_repeat('?,', count($selected_seats) - 1) . '?';
        $check_sql = "SELECT bs.seat_number 
                      FROM booking_seats bs 
                      JOIN bookings b ON bs.booking_id = b.id 
                      WHERE b.showtime_id = ? AND b.status = 'confirmed' AND bs.seat_number IN ($placeholders)";
        
        $params = array_merge([$showtime_id], $selected_seats);
        $check_stmt = $pdo->prepare($check_sql);
        $check_stmt->execute($params);
        $existing_seats = $check_stmt->fetchAll(PDO::FETCH_COLUMN);
        
        if (!empty($existing_seats)) {
            // Some seats are already taken
            $pdo->rollBack();
            die("Error: The following seats were just booked by someone else: " . implode(', ', $existing_seats));
        }
        
        // 2. Create Booking
        $sql = "INSERT INTO bookings (user_id, showtime_id, booking_uid, total_amount, status, razorpay_payment_id, razorpay_order_id, razorpay_signature) VALUES (?, ?, ?, ?, 'confirmed', ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id, $showtime_id, $booking_uid, $total_amount, $razorpay_payment_id, $razorpay_order_id, $razorpay_signature]);
        $booking_id = $pdo->lastInsertId();
        
        // 3. Insert Seats
        $seat_sql = "INSERT INTO booking_seats (booking_id, seat_number) VALUES (?, ?)";
        $seat_stmt = $pdo->prepare($seat_sql);
        
        foreach ($selected_seats as $seat) {
            $seat_stmt->execute([$booking_id, trim($seat)]);
        }
        
        $pdo->commit();
        
        // Send WhatsApp notification (after successful commit)
        $user_stmt = $pdo->prepare("SELECT name, mobile_number FROM users WHERE id = ?");
        $user_stmt->execute([$user_id]);
        $user = $user_stmt->fetch();
        
        error_log("User retrieved for WhatsApp: " . json_encode($user));
        
        if ($user && !empty($user['mobile_number'])) {
            error_log("Mobile number found: " . $user['mobile_number']);
            
            // Fetch booking details for notification
            $detail_stmt = $pdo->prepare("
                SELECT 
                    m.title as movie_title, 
                    t.name as theatre_name, 
                    s.screen_name, 
                    st.show_date, 
                    st.show_time
                FROM showtimes st
                JOIN movies m ON st.movie_id = m.id
                JOIN screens s ON st.screen_id = s.id
                JOIN theatres t ON s.theatre_id = t.id
                WHERE st.id = ?
            ");
            $detail_stmt->execute([$showtime_id]);
            $booking_details = $detail_stmt->fetch();
            
            if ($booking_details) {
                $formatted_date = date('d M Y', strtotime($booking_details['show_date']));
                $formatted_time = date('h:i A', strtotime($booking_details['show_time']));
                $seats_str = implode(', ', $selected_seats);
                
                error_log("Sending WhatsApp to: " . $user['mobile_number']);
                
                // Send WhatsApp notification
                $whatsapp_result = WhatsAppNotificationService::sendBookingConfirmation(
                    $user['mobile_number'],
                    $booking_details['movie_title'],
                    $booking_details['theatre_name'],
                    $booking_details['screen_name'],
                    $formatted_date,
                    $formatted_time,
                    $seats_str,
                    $total_amount,
                    $booking_uid
                );
                
                error_log("WhatsApp notification response: " . json_encode($whatsapp_result));
            } else {
                error_log("Booking details not found for showtime_id: " . $showtime_id);
            }
        } else {
            error_log("WhatsApp not sent - no mobile number for user ID: " . $user_id . " | User data: " . json_encode($user));
        }
        
        // Redirect to success page
        redirect("booking_success.php?booking_id=$booking_uid");
        
    } catch (Exception $e) {
        // Only rollback if transaction is active
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        die("Booking failed: " . $e->getMessage());
    }
} else {
    redirect('index.php');
}
?>