<?php
/**
 * WhatsApp Configuration & Send Test Message
 * Debug script to verify Twilio integration
 */

require_once 'config/whatsapp_config.php';
require_once 'includes/WhatsAppNotificationService.php';

?>
<!DOCTYPE html>
<html>
<head>
    <title>WhatsApp Integration Test</title>
    <style>
        body { font-family: Arial; max-width: 800px; margin: 50px auto; background: #1a1a1a; color: #fff; }
        .config-box { background: #222; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #e50914; }
        .success { color: #4ade80; }
        .error { color: #ff6b6b; }
        .warning { color: #fbbf24; }
        input, textarea { background: #333; color: #fff; padding: 10px; border: 1px solid #444; border-radius: 4px; width: 100%; margin: 10px 0; }
        button { background: #e50914; color: #fff; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #cc0a11; }
        code { background: #333; padding: 2px 6px; border-radius: 3px; }
    </style>
</head>
<body>
    <h1>🧪 WhatsApp Integration Tester</h1>

    <div class="config-box">
        <h2>Current Configuration</h2>
        <p><strong>Account SID:</strong> <code><?php echo substr(TWILIO_ACCOUNT_SID, 0, 5) . "..."; ?></code></p>
        <p><strong>WhatsApp FROM:</strong> <code><?php echo TWILIO_WHATSAPP_FROM; ?></code></p>
        <p><strong>Status:</strong> 
            <?php if (WHATSAPP_ENABLED) { 
                echo '<span class="success">✓ Enabled</span>'; 
            } else { 
                echo '<span class="error">✗ Disabled</span>'; 
            } ?>
        </p>
        <p><strong>Test Mode:</strong> 
            <?php if (WHATSAPP_TEST_MODE) { 
                echo '<span class="warning">⚠ ON (using test number)</span>'; 
            } else { 
                echo '<span class="success">✓ OFF (using real numbers)</span>'; 
            } ?>
        </p>
    </div>

    <div class="config-box">
        <h2>Send Test Message</h2>
        <form method="POST">
            <label>Phone Number (with +91 or +1 prefix):</label>
            <input type="text" name="phone" placeholder="+919876543210" required>
            
            <label>Message:</label>
            <textarea name="message" rows="4" placeholder="Test message...">Hello! This is a test WhatsApp message from your movie booking system.</textarea>
            
            <button type="submit" name="test_send">Send Test Message</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_send'])) {
            $phone = $_POST['phone'] ?? '';
            $message = $_POST['message'] ?? '';
            
            if (empty($phone) || empty($message)) {
                echo '<p class="error">❌ Please enter both phone number and message</p>';
            } else {
                echo '<h3>Sending message...</h3>';
                
                // Test using Twilio API with cURL (no SDK needed)
                try {
                    // Format the phone number
                    $formattedPhone = $phone;
                    if (strlen($phone) === 10 && !str_contains($phone, '+')) {
                        $formattedPhone = '+91' . $phone;
                    }
                    if (!str_contains($formattedPhone, '+')) {
                        $formattedPhone = '+' . $formattedPhone;
                    }
                    $formattedPhone = 'whatsapp:' . $formattedPhone;
                    
                    echo '<p><strong>Formatted Number:</strong> <code>' . htmlspecialchars($formattedPhone) . '</code></p>';
                    echo '<p><strong>From:</strong> <code>' . htmlspecialchars(TWILIO_WHATSAPP_FROM) . '</code></p>';
                    echo '<p>Connecting to Twilio API...</p>';
                    
                    // Use cURL to send via Twilio REST API
                    $ch = curl_init();
                    $url = 'https://api.twilio.com/2010-04-01/Accounts/' . TWILIO_ACCOUNT_SID . '/Messages.json';
                    
                    curl_setopt($ch, CURLOPT_URL, $url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_USERPWD, TWILIO_ACCOUNT_SID . ':' . TWILIO_AUTH_TOKEN);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
                    
                    $post_data = [
                        'From' => TWILIO_WHATSAPP_FROM,
                        'To' => $formattedPhone,
                        'Body' => $message
                    ];
                    
                    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post_data));
                    
                    $response = curl_exec($ch);
                    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    $curl_error = curl_error($ch);
                    curl_close($ch);
                    
                    if ($curl_error) {
                        echo '<p class="error">❌ cURL Error: ' . htmlspecialchars($curl_error) . '</p>';
                    } elseif ($http_code === 201 || $http_code === 200) {
                        $response_data = json_decode($response, true);
                        echo '<p class="success">✅ Message sent successfully!</p>';
                        echo '<p><strong>Message SID:</strong> <code>' . htmlspecialchars($response_data['sid'] ?? 'N/A') . '</code></p>';
                        if (isset($response_data['status'])) {
                            echo '<p><strong>Status:</strong> <code>' . htmlspecialchars($response_data['status']) . '</code></p>';
                        }
                    } else {
                        echo '<p class="error">❌ HTTP Error ' . $http_code . '</p>';
                        $error_response = json_decode($response, true);
                        echo '<p><strong>Twilio Response:</strong></p>';
                        echo '<pre>' . htmlspecialchars(json_encode($error_response, JSON_PRETTY_PRINT)) . '</pre>';
                    }
                    
                } catch (Exception $e) {
                    echo '<p class="error">❌ Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
                }
            }
        }
        ?>
    </div>

    <div class="config-box">
        <h2>⚠️ Common Issues</h2>
        <ul>
            <li><strong>Twilio Sandbox Mode:</strong> If in sandbox, you can only message verified test numbers. Add your number in <a href="https://www.twilio.com/console/sms/whatsapp/sandbox" target="_blank">Twilio Sandbox Settings</a></li>
            <li><strong>Phone Number Format:</strong> Must be in international format like +919876543210 (India) or +14155238886 (US)</li>
            <li><strong>Sender Number:</strong> The <code>TWILIO_WHATSAPP_FROM</code> must be a verified WhatsApp number</li>
            <li><strong>Account Limits:</strong> Free tier has limits on message volume and verified numbers</li>
        </ul>
    </div>

    <div class="config-box">
        <h2>📋 Setup Checklist</h2>
        <ul>
            <li>☑️ Twilio account created</li>
            <li>☑️ Account SID and Auth Token filled in config</li>
            <li>☑️ WhatsApp channel added to Twilio (or using sandbox)</li>
            <li>☐ Recipient number verified in Twilio (if sandbox mode)</li>
            <li>☐ Send test message above to verify setup</li>
            <li>☐ Try booking a ticket to receive notification</li>
        </ul>
    </div>

</body>
</html>
