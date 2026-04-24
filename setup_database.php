<?php
require_once 'config/database.php';

try {
    $sqlFile = 'database.sql';
    if (file_exists($sqlFile)) {
        $sql = file_get_contents($sqlFile);
        $pdo->exec($sql);
        echo "<h1>Database Setup Complete</h1>";
        echo "<p>Admin User: <code>admin@example.com</code></p>";
        echo "<p>Password: <code>admin123</code></p>";
        echo "<a href='index.php'>Go to Homepage</a>";
    } else {
        echo "Error: database.sql not found.";
    }
} catch (PDOException $e) {
    echo "Error setting up database: " . $e->getMessage();
}
?>