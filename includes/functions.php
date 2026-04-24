<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function formatPrice($price) {
    return '₹' . number_format($price, 2);
}

function sanitizeInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}
?>