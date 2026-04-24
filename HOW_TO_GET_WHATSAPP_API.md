# WhatsApp API Setup Guide - Step by Step

## Overview
We're using **Twilio** to send WhatsApp messages. Twilio provides a free trial that works perfectly for testing.

---

## 🎯 Complete Setup Steps

### **STEP 1: Create Twilio Account (FREE)**

1. Visit: **https://www.twilio.com/try-twilio**
2. Click "**Sign Up**"
3. Fill in your details:
   - **Email**: Your email address
   - **Password**: Create a strong password
   - **Full Name**: Your name
   - **Company**: Your company/project name
4. Click "**Create Account**"
5. **Verify your email** - Check your inbox and click verification link

---

### **STEP 2: Verify Phone Number**

1. After email verification, you'll be asked to verify a phone number
2. Enter your **mobile number** (with country code, e.g., +919876543210)
3. Choose "**SMS**" or "**Call**"
4. You'll receive a code - enter it
5. Click "**Verify**"
6. ✅ Account is now ready!

---

### **STEP 3: Get Your Account Credentials**

Once you're logged in:

1. Go to **Twilio Console**: https://www.twilio.com/console
2. On the homepage, you'll see:
   - **Account SID**: Copy this (looks like: `ACxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx`)
   - **Auth Token**: Copy this (long string)
3. Save these somewhere safe - you'll need them!

**Screenshot location:**
```
Dashboard → Your Account
┌─────────────────────────────────────┐
│ Account SID: ACxxxxxxxxxxxx          │
│ Auth Token: xxxxxxxxxxxxxxx          │
└─────────────────────────────────────┘
```

---

### **STEP 4: Setup WhatsApp Messaging Service**

1. In Twilio Console, go to: **Messaging** → **Services**
2. Click "**Create Messaging Service**"
3. Give it a name: `Movie Booking WhatsApp`
4. Click "**Create**"
5. Now you'll see the service created

---

### **STEP 5: Add WhatsApp Channel**

1. In the Messaging Service you just created, click "**Add Channel**"
2. Select "**WhatsApp**"
3. Choose "**WhatsApp Sandbox**" (for testing - FREE)
   - Or "**Connected WhatsApp Business Account**" (for production)
4. Click "**Add WhatsApp**"
5. You'll get a **Sandbox Sender Number** (example: `whatsapp:+14155238886`)
6. **Copy this number** - this is your WHATSAPP_SENDER_ID

---

### **STEP 6: Join WhatsApp Sandbox (Important for Testing)**

1. In the WhatsApp Sandbox settings, you'll see:
   ```
   SANDBOX SETUP INSTRUCTIONS
   Send the message below to the WhatsApp number shown
   ```

2. **Send this exact message** (copy-paste from Twilio):
   - To: The WhatsApp number shown (e.g., +14155238886)
   - Message: Usually something like "join {code}" (Twilio provides the exact text)

3. **How to send:**
   - Open WhatsApp on your phone
   - Search for the sandbox number
   - Send the exact join message
   - You'll get a confirmation ✅

4. **Now your number is verified in the sandbox!**

---

### **STEP 7: Update Your Configuration File**

Now you have all the credentials. Update your file:

**File to Edit:** `config/whatsapp_config.php`

```php
<?php
// Twilio WhatsApp Configuration

// Your Twilio Account SID (from Twilio Console - Home page)
define('TWILIO_ACCOUNT_SID', 'ACxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx');

// Your Twilio Auth Token (from Twilio Console - Home page)
define('TWILIO_AUTH_TOKEN', 'your_auth_token_here_copy_from_console');

// Your WhatsApp Sandbox Number (from Messaging Service → WhatsApp)
// Format should be: whatsapp:+14155238886
define('TWILIO_WHATSAPP_FROM', 'whatsapp:+14155238886');

// Enable WhatsApp notifications (set to true once configured)
define('WHATSAPP_ENABLED', true);

// Test mode - sends to test number only (safer for testing)
define('WHATSAPP_TEST_MODE', true);

// Your test WhatsApp number (your verified phone from Step 6)
// Format: whatsapp:+919876543210 (Indian number example)
define('WHATSAPP_TEST_NUMBER', 'whatsapp:+919876543210');
?>
```

---

### **STEP 8: Test It Works**

1. In your movie system, register a new user
2. Use your phone number during registration
3. Complete a movie booking with payment
4. **Check your WhatsApp** - you should get a message! 📱

**Expected message:**
```
🎬 *Booking Confirmed!*

*MOVIE TITLE*

🏛️ Theatre: Theatre Name
🚪 Screen: Screen 1
📅 Date: 22 Apr 2026
🕐 Time: 06:08 PM
🪑 Seats: B2

*Total Amount: ₹500.00*
Booking ID: *BKG123ABC456*
```

---

## 📊 Free Trial Details

| Feature | Free Tier |
|---------|-----------|
| Messages/Day | 100 |
| Trial Period | 30 days |
| Test Sandbox | ✅ Yes |
| Inbound Messages | ✅ Yes |
| Cost | FREE |
| Credit Card | Not needed |

---

## 🚀 Complete Credentials Checklist

Fill in these credentials (you'll get them from Twilio):

```
TWILIO_ACCOUNT_SID = ___________________________
TWILIO_AUTH_TOKEN = ___________________________
TWILIO_WHATSAPP_FROM = whatsapp:+_______________
YOUR_TEST_PHONE = +___________ (your phone number)
```

---

## ✅ Verification Steps

After getting credentials, verify everything:

1. **Account SID & Token** → https://www.twilio.com/console
   - Both should be visible on home page
   
2. **WhatsApp Sandbox Number** → https://www.twilio.com/console/messaging/services
   - Create/edit your service to see the number
   
3. **Your Test Number** → Must be verified (sent join message)
   - Verify at: https://www.twilio.com/console/messaging/services → WhatsApp

---

## 🆘 Common Issues & Solutions

### **Issue: "Sandbox user not found"**
**Solution:** You need to send the join message first (Step 6)

### **Issue: "Invalid credentials"**
**Solution:** 
- Make sure you copied Account SID and Auth Token correctly
- No extra spaces before/after
- From the correct Twilio page

### **Issue: "Invalid phone number"**
**Solution:** 
- Use format: `+919876543210` (with country code)
- Or just `9876543210` (system adds +91 for Indian numbers)

### **Issue: "Message quota exceeded"**
**Solution:** 
- You've sent 100+ messages in a day
- Wait 24 hours or upgrade to paid plan

### **Issue: "Not sending to my real number"**
**Solution:**
- Set `WHATSAPP_TEST_MODE = false` in config
- Must have WhatsApp Business Account for this

---

## 📱 WhatsApp Numbers You Need

| Number | Purpose | How to Get |
|--------|---------|-----------|
| **Sandbox Sender** | Testing only | Step 5 (Twilio provides) |
| **Your Test Number** | Your personal phone | Step 6 (you join sandbox) |
| **Business Number** | For production | Meta WhatsApp Business Account |

---

## 🎬 Next Steps After Setup

1. ✅ Create Twilio account
2. ✅ Get Account SID & Auth Token
3. ✅ Setup WhatsApp Sandbox
4. ✅ Join the sandbox with your number
5. ✅ Update `config/whatsapp_config.php`
6. ✅ Test with a booking
7. 🚀 Deploy to production (optional)

---

## 📞 Getting Help

- **Twilio Support**: https://support.twilio.com
- **WhatsApp Integration Docs**: https://www.twilio.com/docs/whatsapp
- **Twilio Status Page**: https://status.twilio.com

---

## 💡 Pro Tips

1. **Always test in sandbox first** before moving to production
2. **Keep credentials private** - never share Account SID or Auth Token
3. **Monitor your usage** - https://www.twilio.com/console/usage
4. **For production**, get a WhatsApp Business Account from Meta
5. **Add error handling** to catch failed messages

---

## Production Setup (After Testing Works)

When you're ready for real customers:

1. Upgrade Twilio account to paid
2. Get **WhatsApp Business Account** approved by Meta
3. Link your business number to Twilio
4. Set `WHATSAPP_TEST_MODE = false`
5. Update sender number to your business WhatsApp number
6. Deploy to production

---

**Status**: ✅ Ready to implement
**Version**: 1.0
**Last Updated**: April 2026
