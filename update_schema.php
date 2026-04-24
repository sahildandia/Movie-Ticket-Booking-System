<?php
require_once 'config/database.php';

try {
    // Add payment columns to bookings
    $sql = "ALTER TABLE bookings 
            ADD COLUMN razorpay_payment_id VARCHAR(255) NULL,
            ADD COLUMN razorpay_order_id VARCHAR(255) NULL,
            ADD COLUMN razorpay_signature VARCHAR(255) NULL";
    
    $pdo->exec($sql);
    echo "Table 'bookings' updated successfully with payment columns.<br>";
} catch (PDOException $e) {
    echo "Note: Columns might already exist: " . $e->getMessage() . "<br>";
}

try {
    // Add mobile number to users table
    $sql = "ALTER TABLE users ADD COLUMN mobile_number VARCHAR(20) NULL";
    $pdo->exec($sql);
    echo "Table 'users' updated successfully with mobile_number column.<br>";
} catch (PDOException $e) {
    echo "Note: mobile_number column might already exist: " . $e->getMessage() . "<br>";
}

echo "<br><strong>Database schema updated!</strong>";
?>