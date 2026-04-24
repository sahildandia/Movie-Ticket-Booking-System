<?php
// Twilio WhatsApp Configuration
// Get free Twilio account at: https://www.twilio.com/try-twilio

// ========================================
// CONFIGURE THESE VALUES
// ========================================

// Twilio Account SID (from https://www.twilio.com/console)
define('TWILIO_ACCOUNT_SID', 'ACeb40211a914f7b0a62aa2207d7c7bc20');

// Twilio Auth Token (from https://www.twilio.com/console)
define('TWILIO_AUTH_TOKEN', '7b82207cfaa3751e320db906b5d228b5');

// Twilio WhatsApp Phone Number (format: +1234567890)
// This is your Twilio sandbox or verified WhatsApp number
define('TWILIO_WHATSAPP_FROM', 'whatsapp:+14155238886');

// Enable/Disable WhatsApp notifications
define('WHATSAPP_ENABLED', true); // Set to true after configuring Twilio

// Optional: Set to true for testing with sample numbers
define('WHATSAPP_TEST_MODE', false);

// Test phone number (format: whatsapp:+919876543210)
define('WHATSAPP_TEST_NUMBER', 'whatsapp:+919419754582');

// ========================================
// SETUP INSTRUCTIONS
// ========================================
/*
1. Go to https://www.twilio.com/try-twilio
2. Sign up for a free account
3. In the Twilio Console, navigate to "Messaging" > "Services"
4. Create a new Messaging Service and add WhatsApp
5. Copy your Account SID and Auth Token
6. Update the constants above
7. Set WHATSAPP_ENABLED to true

For production, you'll need a WhatsApp Business Account verified by Meta/Facebook.

FREE TIER LIMITATIONS:
- Limited to sending messages to verified test numbers
- Max 100 messages per day during trial
- Use WhatsApp Business Account for unlimited production use
*/
?>
