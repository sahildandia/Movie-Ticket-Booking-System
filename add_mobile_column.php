<?php
require_once 'config/database.php';

try {
    // Check if mobile_number column exists
    $result = $pdo->query("SHOW COLUMNS FROM users LIKE 'mobile_number'");
    $column_exists = $result->rowCount() > 0;
    
    if ($column_exists) {
        echo "<h2 style='color: green;'>✅ Column already exists!</h2>";
        echo "<p>The 'mobile_number' column is present in the users table.</p>";
    } else {
        echo "<h2>Adding mobile_number column...</h2>";
        
        $sql = "ALTER TABLE users ADD COLUMN mobile_number VARCHAR(20) NULL AFTER password";
        $pdo->exec($sql);
        
        echo "<h2 style='color: green;'>✅ Success!</h2>";
        echo "<p>The 'mobile_number' column has been added to the users table.</p>";
    }
    
    // Also add razorpay columns to bookings if they don't exist
    $result = $pdo->query("SHOW COLUMNS FROM bookings LIKE 'razorpay_payment_id'");
    if ($result->rowCount() == 0) {
        echo "<h3>Adding Razorpay columns to bookings...</h3>";
        $sql = "ALTER TABLE bookings 
                ADD COLUMN razorpay_payment_id VARCHAR(255) NULL,
                ADD COLUMN razorpay_order_id VARCHAR(255) NULL,
                ADD COLUMN razorpay_signature VARCHAR(255) NULL";
        $pdo->exec($sql);
        echo "<p style='color: green;'>✅ Razorpay columns added!</p>";
    }
    
    echo "<br><br>";
    echo "<h3>Database Schema Updated Successfully!</h3>";
    echo "<p><a href='register.php' style='padding: 10px 20px; background: #e50914; color: white; text-decoration: none; border-radius: 5px;'>Go to Register</a></p>";
    
} catch (PDOException $e) {
    echo "<h2 style='color: red;'>❌ Error: " . $e->getMessage() . "</h2>";
    echo "<p>Please try the manual method below.</p>";
}
?>

<hr>
<h3>Manual Method - Copy & Paste in PHPMyAdmin:</h3>

<p><strong>Step 1:</strong> Open PHPMyAdmin: <a href="http://localhost/phpmyadmin" target="_blank">http://localhost/phpmyadmin</a></p>

<p><strong>Step 2:</strong> Select your database (example: movie_db)</p>

<p><strong>Step 3:</strong> Go to <strong>SQL</strong> tab</p>

<p><strong>Step 4:</strong> Copy & Paste this command:</p>

<pre style="background: #f0f0f0; padding: 15px; border-radius: 5px; overflow-x: auto;">
ALTER TABLE users ADD COLUMN mobile_number VARCHAR(20) NULL AFTER password;
</pre>

<p><strong>Step 5:</strong> Click <strong>Execute</strong></p>

<p style="color: green; font-weight: bold;">✅ Done! Refresh this page and try registering.</p>
