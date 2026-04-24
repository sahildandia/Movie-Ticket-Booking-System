<?php
$host = '127.0.0.1'; // Use IP address to avoid IPv6 resolution issues on Windows
$db_name = 'movie_booking_db'; // Default name, user can change if needed
$username = 'root';
$password = '';
$port = 3308; // UPDATED: MySQL server is listening on port 3308 based on my.ini

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db_name;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // If the database doesn't exist, try to create it (for initial setup convenience)
    try {
        $pdo = new PDO("mysql:host=$host;port=$port", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name`");
        $pdo->exec("USE `$db_name`");
        
        // You might want to run the sql file here if tables don't exist, but typically that's a separate install step.
    } catch (PDOException $ex) {
        die("Connection failed: " . $ex->getMessage());
    }
}
?>