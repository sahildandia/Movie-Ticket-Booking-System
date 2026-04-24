# WhatsApp Booking Notifications Setup Guide

## Overview
Customers will automatically receive WhatsApp notifications containing their booking confirmation details after completing payment.

## Components Added

### 1. **WhatsApp Configuration** (`config/whatsapp_config.php`)
- Stores Twilio credentials
- WhatsApp environment settings

### 2. **WhatsApp Service** (`includes/WhatsAppNotificationService.php`)
- Handles all WhatsApp messaging logic
- Formats and sends confirmation messages via Twilio

### 3. **Updated Registration Form** (`register.php`)
- Now captures mobile number during user registration
- Validates phone number format (Indian 10-digit format supported)

### 4. **Updated Database Schema** (`update_schema.php`)
- Adds `mobile_number` column to `users` table

### 5. **Updated Booking Process** (`process_booking.php`)
- Automatically sends WhatsApp notification after successful payment

---

## Step-by-Step Setup

### Step 1: Update Database
1. Run the update script:
   ```
   http://localhost/movie/update_schema.php
   ```
   This will add the `mobile_number` column to the users table.

### Step 2: Create Twilio Account
1. Visit **https://www.twilio.com/try-twilio**
2. Sign up for a free account
3. Verify your email and phone number
4. Log in to the **Twilio Console**

### Step 3: Get Twilio Credentials
1. In Twilio Console, go to **Account Settings** → Copy your **Account SID**
2. Go to **Auth Tokens** → Copy your **Auth Token**
3. Note down these credentials - you'll need them next

### Step 4: Setup WhatsApp on Twilio
1. In Twilio Console, navigate to **Messaging** → **Services** (or **Try It Out**)
2. Create a new Messaging Service
3. Add WhatsApp as a channel
4. Complete the WhatsApp Business Account setup or use Sandbox
5. Get your **WhatsApp Number** (format: `whatsapp:+1234567890`)

### Step 5: Configure Credentials
1. Edit `config/whatsapp_config.php`
2. Replace the following:

```php
// Your Twilio Account SID (from https://www.twilio.com/console)
define('TWILIO_ACCOUNT_SID', 'ACxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx');

// Your Twilio Auth Token (from https://www.twilio.com/console)
define('TWILIO_AUTH_TOKEN', 'your_auth_token_here');

// Your Twilio WhatsApp Number
define('TWILIO_WHATSAPP_FROM', 'whatsapp:+1234567890');

// Enable WhatsApp notifications
define('WHATSAPP_ENABLED', true);

// For testing, keep TEST_MODE true until you verify everything works
define('WHATSAPP_TEST_MODE', true);

// Update with your test phone number (format: whatsapp:+919876543210)
define('WHATSAPP_TEST_NUMBER', 'whatsapp:+919876543210');
```

### Step 6: Test Mode Setup
**Important**: During testing, you need to:
1. Add your phone number as a "verified" test number in Twilio WhatsApp Sandbox
2. In Twilio Console → **Messaging** → **Sandbox**
3. Join the sandbox by sending a message to the sandbox number

**Test Message**: Send the exact join message from Twilio to the sandbox WhatsApp number

### Step 7: Test the Integration
1. Register a new user with your phone number (format: `9876543210` for Indian numbers)
2. Complete a booking and payment
3. You should receive a WhatsApp message within seconds

### Step 8: Enable Production (Optional)
Once verified and working:
1. Get a **WhatsApp Business Account** from Meta/Facebook
2. Switch from `TWILIO_WHATSAPP_FROM` sandbox number to your verified number
3. Set `WHATSAPP_TEST_MODE` to `false`
4. Verify with your actual customer numbers

---

## Notification Message Format

Customers receive messages like:

```
🎬 *Booking Confirmed!*

*DUNE: PART TWO*

🏛️ Theatre: Grand Cinema
🚪 Screen: Screen 1 (Dolby)
📅 Date: 22 Apr 2026
🕐 Time: 06:08 PM
🪑 Seats: B2

*Total Amount: ₹1.00*
Booking ID: *BKG65ABC123D*

✅ Show your booking ID at the ticket counter.
📲 Keep this reference safe!

_Enjoy the movie!_ 🍿🎥
```

---

## Troubleshooting

| Issue | Solution |
|-------|----------|
| **Message not sending** | 1. Check if `WHATSAPP_ENABLED` is `true` 2. Verify credentials are correct 3. Check internet connection |
| **Invalid credentials error** | Verify Account SID and Auth Token from Twilio Console - copy without spaces |
| **Phone number not recognized** | Ensure number is in correct format (e.g., `9876543210` for 10 digits). Test mode requires verified number |
| **"Sandbox user not found"** | You need to join the Twilio WhatsApp Sandbox first (send join message) |
| **Messages go to test number in test mode** | This is expected - set `WHATSAPP_TEST_MODE` to `false` to send to actual numbers |

---

## Free Tier Limitations

- **100 messages/day** during trial period
- Can only send to **verified test numbers** in sandbox mode
- After 30 days of inactivity, credentials may be revoked
- For production: You'll need a **WhatsApp Business Account** (approved by Meta)

---

## Production Checklist

- [ ] Set `WHATSAPP_ENABLED` = `true`
- [ ] Set `WHATSAPP_TEST_MODE` = `false`
- [ ] Use actual WhatsApp Business Account number in `TWILIO_WHATSAPP_FROM`
- [ ] Have WhatsApp Business Account verified by Meta
- [ ] Test with real customer number
- [ ] Monitor Twilio logs for delivery status
- [ ] Update support documentation with WhatsApp confirmation details

---

## API Documentation

### SendBookingConfirmation()
Sends WhatsApp booking confirmation message

**Parameters:**
```php
WhatsAppNotificationService::sendBookingConfirmation(
    $phoneNumber,      // User's phone number (e.g., "9876543210" or "+919876543210")
    $movieTitle,       // Movie name
    $theatreName,      // Theatre name
    $screenName,       // Screen name
    $showDate,         // Formatted date (e.g., "22 Apr 2026")
    $showTime,         // Formatted time (e.g., "06:08 PM")
    $seats,            // Seat numbers (e.g., "B2, B3")
    $amount,           // Total amount in rupees
    $bookingId         // Booking reference ID
);
```

**Returns:**
```php
[
    'success' => true/false,
    'message' => 'Status message',
    'message_sid' => 'Unique message ID' // Only if success
]
```

### SendBookingCancellation()
Sends WhatsApp cancellation notification

**Parameters:**
```php
WhatsAppNotificationService::sendBookingCancellation(
    $phoneNumber,      // User's phone number
    $bookingId,        // Booking reference ID
    $refundAmount      // Refund amount in rupees
);
```

---

## Support Channels

- **Twilio Docs**: https://www.twilio.com/docs/whatsapp
- **Twilio Support**: https://support.twilio.com
- **Meta WhatsApp Business**: https://business.facebook.com

---

**Last Updated**: April 2026
**Version**: 1.0
