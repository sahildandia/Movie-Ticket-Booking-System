<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('../login.php');
}

if (isset($_GET['id'])) {
    $booking_uid = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    // Fetch booking to check time constraints
    $sql = "SELECT b.id, st.show_date, st.show_time 
            FROM bookings b 
            JOIN showtimes st ON b.showtime_id = st.id 
            WHERE b.booking_uid = ? AND b.user_id = ?";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$booking_uid, $user_id]);
    $booking = $stmt->fetch();

    if ($booking) {
        $show_datetime = strtotime($booking['show_date'] . ' ' . $booking['show_time']);
        $current_time = time();
        $time_diff = $show_datetime - $current_time;

        // Check if show is more than 2 hours away (2 * 3600 seconds)
        if ($time_diff > 7200) {
            $update = $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ?");
            if ($update->execute([$booking['id']])) {
                // Determine redirect based on role (though this file is in user folder, admin might use a similar logic or separate file)
                // Since this is specific to user cancellation logic:
                header("Location: dashboard.php?msg=cancelled");
                exit;
            } else {
                echo "Error cancelling booking.";
            }
        } else {
            echo "<script>alert('Cancellation is only allowed 2 hours before showtime.'); window.location.href='dashboard.php';</script>";
        }
    } else {
        echo "Booking not found.";
    }
} else {
    redirect('dashboard.php');
}
?>