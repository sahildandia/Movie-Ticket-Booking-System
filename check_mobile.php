<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Get user data including mobile number
$stmt = $pdo->prepare("SELECT id, name, email, mobile_number FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

?>
<!DOCTYPE html>
<html>
<head>
    <title>Mobile Number Check</title>
    <style>
        body { font-family: Arial; max-width: 800px; margin: 50px auto; background: #1a1a1a; color: #fff; }
        .box { background: #222; padding: 20px; border-radius: 8px; border-left: 4px solid #e50914; }
        .success { color: #4ade80; }
        .error { color: #ff6b6b; }
        .warning { color: #fbbf24; }
        code { background: #333; padding: 5px 10px; border-radius: 3px; display: inline-block; margin: 10px 0; }
        a { color: #00d4ff; text-decoration: none; }
    </style>
</head>
<body>
    <h1>📱 Mobile Number Check</h1>
    
    <div class="box">
        <h2>Your Account Information</h2>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <p><strong>Mobile Number:</strong> 
            <?php 
            if (!empty($user['mobile_number'])) {
                echo '<span class="success">✓ ' . htmlspecialchars($user['mobile_number']) . '</span>';
            } else {
                echo '<span class="error">✗ NOT SET</span>';
            }
            ?>
        </p>
    </div>

    <div class="box">
        <h2>What will happen during booking:</h2>
        <?php if (!empty($user['mobile_number'])) { 
            // Simulate formatting
            $phone = $user['mobile_number'];
            $phone = preg_replace('/[^0-9+]/', '', $phone);
            
            if (strlen($phone) === 10 && strpos($phone, '+') === false) {
                $phone = '+91' . $phone;
            }
            
            if (strpos($phone, '+') === false) {
                $phone = '+' . $phone;
            }
            
            $formatted = 'whatsapp:' . $phone;
            ?>
            <p class="success">✓ WhatsApp message will be sent to:</p>
            <code><?php echo htmlspecialchars($formatted); ?></code>
            <p>After you complete a booking and payment, you'll receive a confirmation message on WhatsApp.</p>
        <?php } else { ?>
            <p class="error">❌ No mobile number is set!</p>
            <p>You need to:</p>
            <ol>
                <li>Go to your profile/dashboard</li>
                <li>Update your mobile number (10 digits, e.g., 9876543210)</li>
                <li>Then book a ticket - you'll receive WhatsApp confirmation</li>
            </ol>
        <?php } ?>
    </div>

    <div class="box">
        <p><a href="user/dashboard.php">← Back to Dashboard</a></p>
    </div>

</body>
</html>
