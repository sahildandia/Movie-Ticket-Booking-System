<?php
require_once 'config/database.php';

function ensureRazorpayColumns($pdo) {
    try {
        // Check if column exists
        $stmt = $pdo->query("SHOW COLUMNS FROM bookings LIKE 'razorpay_payment_id'");
        if ($stmt->rowCount() == 0) {
            $sql = "ALTER TABLE bookings 
                    ADD COLUMN razorpay_payment_id VARCHAR(255) NULL,
                    ADD COLUMN razorpay_order_id VARCHAR(255) NULL,
                    ADD COLUMN razorpay_signature VARCHAR(255) NULL";
            $pdo->exec($sql);
        }
    } catch (PDOException $e) {
        // Ignore error if column exists or permission denied
    }
}

ensureRazorpayColumns($pdo);
?>