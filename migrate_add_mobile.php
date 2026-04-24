<?php
/**
 * Migration: Add mobile_number column to users table
 * Safe migration that checks if column exists before adding
 */

require_once 'config/database.php';

try {
    // Check if mobile_number column already exists
    $check_stmt = $pdo->query("DESCRIBE users");
    $columns = $check_stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (in_array('mobile_number', $columns)) {
        echo "✓ Column 'mobile_number' already exists in 'users' table.<br>";
    } else {
        // Add the column
        $pdo->exec("ALTER TABLE users ADD COLUMN mobile_number VARCHAR(20) NULL AFTER password");
        echo "✓ Successfully added 'mobile_number' column to 'users' table.<br>";
    }
    
    echo "<br>Migration completed successfully!<br>";
    echo "<a href='index.php'>Back to Home</a>";
    
} catch (PDOException $e) {
    die("Migration failed: " . $e->getMessage());
}
?>
