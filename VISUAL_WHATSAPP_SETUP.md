# WhatsApp API Setup - Visual Guide with Screenshots

## 📸 Step-by-Step What You'll See

---

## **STEP 1: Sign Up for Twilio Account**

Visit: **https://www.twilio.com/try-twilio**

### You'll see:
```
┌─────────────────────────────────────────┐
│  TWILIO - Start creating for free        │
├─────────────────────────────────────────┤
│                                          │
│  Email Address         [_____________]  │
│                                          │
│  Password              [_____________]  │
│                                          │
│  Full Name             [_____________]  │
│                                          │
│  Company Name          [_____________]  │
│                                          │
│  [✓] I agree to Terms                   │
│                                          │
│          [CREATE ACCOUNT BUTTON]         │
│                                          │
└─────────────────────────────────────────┘
```

### What to do:
1. Fill all fields
2. Click "Create Account"
3. Verify your email (check inbox)
4. Verify your phone number (SMS or Call)

---

## **STEP 2: Twilio Console Home Page**

After login, visit: **https://www.twilio.com/console**

### You'll see:
```
┌──────────────────────────────────────────────────┐
│  ☰  TWILIO CONSOLE                        [NAME] │
├──────────────────────────────────────────────────┤
│                                                   │
│  YOUR ACCOUNT                                     │
│  ┌────────────────────────────────────────────┐  │
│  │  Account SID                               │  │
│  │  ACxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx        │  │
│  │  [COPY BUTTON]                             │  │
│  │                                            │  │
│  │  Auth Token                                │  │
│  │  xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx         │  │
│  │  [COPY BUTTON]                             │  │
│  └────────────────────────────────────────────┘  │
│                                                   │
│  📊 Usage This Month                             │
│  Messages: 0                                      │
│                                                   │
└──────────────────────────────────────────────────┘
```

### What to do:
1. **Copy Account SID** (long code starting with AC)
2. **Copy Auth Token** (the string below SID)
3. Save both in a text file - you'll need them!

---

## **STEP 3: Go to Messaging Section**

In left menu, click: **Messaging** → **Services**

### You'll see:
```
┌──────────────────────────────────────────────────┐
│  ☰  MESSAGING                                    │
│  ├─ Overview                                     │
│  ├─ Try it out                                   │
│  ├─ Virtual Phone                                │
│  ├─ Services          ← CLICK HERE               │
│  ├─ Senders                                      │
│  └─ Content Template Builder                     │
│                                                   │
│         MAIN AREA:                                │
│    [+ Create Messaging Service]  [Button]        │
│                                                   │
│    No services yet                                │
│                                                   │
└──────────────────────────────────────────────────┘
```

### What to do:
1. Click "**Create Messaging Service**" button

---

## **STEP 4: Create Messaging Service (What You're Seeing)**

This is where the screenshot you showed comes in!

### Form Fields:
```
┌─────────────────────────────────────────────────┐
│  Step 1 (ACTIVE)  Step 2  Step 3  Step 4        │
│  Create Messaging Service                       │
├─────────────────────────────────────────────────┤
│                                                  │
│  Name your Messaging Service                    │
│  ┌────────────────────────────────────────────┐ │
│  │ Messaging Service friendly name            │ │
│  │ [_____________________________________]    │ │
│  │ (Example: Movie Booking WhatsApp)          │ │
│  └────────────────────────────────────────────┘ │
│                                                  │
│  What do you want to use this for?              │
│  ┌────────────────────────────────────────────┐ │
│  │ Select what you want to use Messaging for: │ │
│  │                                            │ │
│  │ [Notify my users ▼]  ← SELECT THIS         │ │
│  │                                            │ │
│  └────────────────────────────────────────────┘ │
│                                                  │
│              [Cancel]  [Create Messaging Service]│
│                                                  │
└─────────────────────────────────────────────────┘
```

### What to do:
1. **Type Name**: `Movie Booking WhatsApp` or similar
2. **Select Purpose**: Choose "**Notify my users**"
3. Click "**Create Messaging Service**"

---

## **STEP 5: Add WhatsApp Channel**

After creating, you'll see new page:

### You'll see:
```
┌─────────────────────────────────────────────────┐
│  Step 1 ✓  Step 2 (ACTIVE)  Step 3  Step 4     │
│  Add senders                                    │
├─────────────────────────────────────────────────┤
│                                                  │
│  What channels do you want?                     │
│                                                  │
│  ☐ Email                                        │
│  ☐ Voice                                        │
│  ☐ SMS                                          │
│  ☑ WhatsApp              ← CHECK THIS           │
│  ☐ Facebook Messenger                           │
│                                                  │
│              [Continue]                         │
│                                                  │
└─────────────────────────────────────────────────┘
```

### What to do:
1. **Check the WhatsApp checkbox** ☑
2. Click "**Continue**"

---

## **STEP 6: WhatsApp Setup Options**

Next screen for WhatsApp:

### You'll see:
```
┌─────────────────────────────────────────────────┐
│  Step 1 ✓  Step 2 ✓  Step 3 (ACTIVE)  Step 4   │
│  Set up integration                             │
├─────────────────────────────────────────────────┤
│                                                  │
│  How do you want to send WhatsApp messages?     │
│                                                  │
│  Option 1:                                      │
│  ○ WhatsApp Sandbox                             │
│    (For testing - FREE)(Recommended for start) │
│                                                  │
│  Option 2:                                      │
│  ○ Connected WhatsApp Business Account          │
│    (For production - requires Meta approval)    │
│                                                  │
│              [Continue]                          │
│                                                  │
└─────────────────────────────────────────────────┘
```

### What to do:
1. **Select "WhatsApp Sandbox"** ← For testing
2. Click "**Continue**"

---

## **STEP 7: Sandbox Phone Number (You Get This!)**

After selecting Sandbox:

### You'll see:
```
┌─────────────────────────────────────────────────┐
│  Step 1 ✓  Step 2 ✓  Step 3 ✓  Step 4          │
│  Add compliance info                            │
├─────────────────────────────────────────────────┤
│                                                  │
│  Your WhatsApp Sandbox Number:                  │
│  ┌────────────────────────────────────────────┐ │
│  │ whatsapp:+14155238886                      │ │
│  │ [COPY BUTTON]                               │ │
│  └────────────────────────────────────────────┘ │
│                                                  │
│  IMPORTANT: Send join message from your phone   │
│  ┌────────────────────────────────────────────┐ │
│  │ To join the sandbox, send this message:   │ │
│  │                                            │ │
│  │ WhatsApp to: +14155238886                  │ │
│  │                                            │ │
│  │ Send message:                              │ │
│  │ "join code-code"                           │ │
│  │ (Exact message shown - copy it!)           │ │
│  │                                            │ │
│  └────────────────────────────────────────────┘ │
│                                                  │
│              [Complete Setup]                    │
│                                                  │
└─────────────────────────────────────────────────┘
```

### What to do:
1. **Copy your sandbox number**: `whatsapp:+14155238886` (example)
2. **Copy the join code** (unique code provided)
3. **Open WhatsApp on your phone**
4. Send the exact message to the number shown

---

## **STEP 8: Join the Sandbox (On Your Phone)**

### On your phone:
```
WhatsApp:
1. Tap "New Chat" or "New Message"
2. Add contact: +14155238886 (the sandbox number)
3. Send the exact message Twilio provided
   Example: "join hello-codes" 
4. Wait for confirmation message ✓

You should receive:
"You have successfully joined the Twilio WhatsApp Sandbox."
```

---

## **STEP 9: Complete Setup**

After sandboxing successfully:

### You'll see confirmation:
```
┌─────────────────────────────────────────────────┐
│  ✓ WhatsApp Sandbox Active                     │
│                                                  │
│  Your Sandbox Sender:                           │
│  whatsapp:+14155238886                         │ 
│                                                  │
│  Your Verified Numbers:                         │
│  ☑ +919876543210 (Your phone number)            │
│                                                  │
│  Ready to send messages!                        │
│                                                  │
└─────────────────────────────────────────────────┘
```

---

## **STEP 10: Update Your Config File**

Now update: `config/whatsapp_config.php`

### With your credentials:

```php
<?php
// From Twilio Console (Step 2)
define('TWILIO_ACCOUNT_SID', 'ACxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx');
define('TWILIO_AUTH_TOKEN', 'your_auth_token_from_console');

// From WhatsApp Setup (Step 7)
define('TWILIO_WHATSAPP_FROM', 'whatsapp:+14155238886');

// Enable notifications
define('WHATSAPP_ENABLED', true);

// For testing
define('WHATSAPP_TEST_MODE', true);

// Your phone number (verified in Step 8)
define('WHATSAPP_TEST_NUMBER', 'whatsapp:+919876543210');
?>
```

---

## **SUMMARY: What You'll Get**

After all steps, you'll have:

| Item | Example | Where to Find |
|------|---------|---------------|
| **Account SID** | `ACxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx` | Twilio Console Home |
| **Auth Token** | `xxxxxxxxxxxxxx` | Twilio Console Home |
| **Sandbox Sender** | `whatsapp:+14155238886` | Messaging Service Settings |
| **Your Test Number** | `whatsapp:+919876543210` | After joining sandbox |

---

## **Quick Checklist**

- [ ] Account created at twilio.com/try-twilio
- [ ] Email verified
- [ ] Phone verified
- [ ] Copied Account SID
- [ ] Copied Auth Token  
- [ ] Created Messaging Service
- [ ] Added WhatsApp (Sandbox)
- [ ] Copied Sandbox Sender Number
- [ ] Sent join message from phone
- [ ] Received sandbox confirmation
- [ ] Updated config/whatsapp_config.php
- [ ] Set WHATSAPP_ENABLED = true
- [ ] Ready to test!

---

## **Testing Your Setup**

Once everything is configured:

1. **Register a new user** with your phone number
2. **Book a movie** and complete payment
3. **Check WhatsApp** - message should arrive in seconds!

### If message doesn't arrive:
1. Check internet connection
2. Verify credentials are correct (no spaces)
3. Make sure phone was verified in sandbox (Step 8)
4. Check Twilio logs for errors
5. Ensure WHATSAPP_ENABLED is set to true

---

**Status**: ✅ All credentials explained with visuals
**Cost**: FREE (100 messages/day for 30 days)
**Time**: ~15-20 minutes to complete all steps
