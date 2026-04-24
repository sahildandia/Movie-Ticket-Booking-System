<?php
require_once 'config/database.php';
require_once 'config/razorpay_config.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    header('HTTP/1.1 401 Unauthorized');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $showtime_id = isset($data['showtime_id']) ? (int)$data['showtime_id'] : 0;
    $selected_seats = isset($data['selected_seats']) ? explode(',', $data['selected_seats']) : [];
    
    if (empty($selected_seats) || $showtime_id == 0) {
        echo json_encode(['error' => 'Invalid booking data']);
        exit;
    }
    
    // Calculate Amount
    $stmt = $pdo->prepare("SELECT ticket_price FROM showtimes WHERE id = ?");
    $stmt->execute([$showtime_id]);
    $showtime = $stmt->fetch();
    
    if (!$showtime) {
        echo json_encode(['error' => 'Showtime not found']);
        exit;
    }

    // Check availability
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
        echo json_encode(['error' => 'Seats already booked: ' . implode(', ', $existing_seats)]);
        exit;
    }
    
    $amount = count($selected_seats) * $showtime['ticket_price'] * 100; // Amount in paise
    
    // Create Razorpay Order using cURL (avoiding composer dependency for simplicity in this setup)
    $orderData = [
        'receipt'         => 'rcpt_' . uniqid(),
        'amount'          => $amount,
        'currency'        => 'INR',
        'payment_capture' => 1 // Auto capture
    ];
    
    $ch = curl_init();
    
    curl_setopt($ch, CURLOPT_URL, 'https://api.razorpay.com/v1/orders');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($orderData));
    curl_setopt($ch, CURLOPT_USERPWD, RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    
    $result = curl_exec($ch);
    
    if (curl_errno($ch)) {
        echo json_encode(['error' => 'Curl error: ' . curl_error($ch)]);
    } else {
        $response = json_decode($result, true);
        if (isset($response['id'])) {
            echo json_encode(['order_id' => $response['id'], 'amount' => $amount]);
        } else {
            echo json_encode(['error' => 'Razorpay Error: ' . ($response['error']['description'] ?? 'Unknown error')]);
        }
    }
    
    curl_close($ch);
}
?>