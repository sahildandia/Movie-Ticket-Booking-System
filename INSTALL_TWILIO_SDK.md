# Installing Twilio PHP SDK

## Quick Installation (Recommended)

### Option 1: Using Composer (Easiest)

#### Step 1: Install Composer
If you don't have Composer installed:

1. Download from: **https://getcomposer.org/download/**
2. Click "Windows Installer"
3. Run the installer and follow steps
4. Choose your PHP installation path
5. Finish installation

#### Step 2: Install Twilio SDK

Open **Command Prompt** or **PowerShell** in your project folder:

```bash
cd c:\xampppppppppppp\htdocs\movie
composer require twilio/sdk
```

Wait for it to complete - you'll see:
```
Using version ^6.43 for twilio/sdk
./composer.json has been created
Loading composer repositories with package information
...
Generating autoload files
```

✅ **Done!** This creates a `vendor` folder with Twilio library.

---

### Option 2: Manual Installation (If Composer doesn't work)

1. Download: **https://github.com/twilio/twilio-php/releases**
2. Download the `.zip` file
3. Extract to your project as a new folder called `twilio`
4. Manually include the autoload file in your code

---

## File Structure After Installation

```
movie/
├── vendor/
│   ├── twilio/
│   │   └── sdk/
│   │       ├── src/
│   │       └── ...
│   ├── autoload.php  ← Key file
│   └── ...
├── config/
│   ├── whatsapp_config.php
│   └── ...
├── includes/
│   ├── WhatsAppNotificationService.php  (Updated)
│   └── ...
└── ... other files
```

---

## Verify Installation

Check if `vendor/autoload.php` exists:

```bash
# PowerShell
Test-Path "c:\xampppppppppppp\htdocs\movie\vendor\autoload.php"
```

Output should be: `True`

---

## How It Works Now

Your `WhatsAppNotificationService.php` now:

1. ✅ **Checks if SDK is installed** - loads `vendor/autoload.php`
2. ✅ **Uses official SDK** - imports `Twilio\Rest\Client`
3. ✅ **Sends messages** - simple 3-line code instead of cURL
4. ✅ **Fallback to cURL** - if SDK not available, uses old method

---

## Example: Sending a Message Directly

If you want to test directly, create a file `test_whatsapp.php`:

```php
<?php
// Load Twilio SDK
require_once 'vendor/autoload.php';
use Twilio\Rest\Client;

// Your credentials
$sid    = "ACeb40211a914f7b0a62aa2207d7c7bc20";  // Your Account SID
$token  = "your_auth_token_here";                 // Your Auth Token
$twilio = new Client($sid, $token);

// Send message
try {
    $message = $twilio->messages->create(
        "whatsapp:+919876543210",  // TO number (your phone)
        array(
            "from" => "whatsapp:+14155238886",    // FROM (Twilio sandbox)
            "body" => "Hello! This is a test message from Twilio."
        )
    );
    
    echo "Message sent! SID: " . $message->sid;
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
```

Run it in browser: `http://localhost/movie/test_whatsapp.php`

---

## Troubleshooting Installation

| Problem | Solution |
|---------|----------|
| **"Composer not recognized"** | Restart Command Prompt after installing Composer |
| **"vendor folder not created"** | Make sure you're in the right folder (movie directory) |
| **"autoload.php not found"** | Run `composer require twilio/sdk` again |
| **"Download timeout"** | Check internet, or try: `composer require twilio/sdk --no-timeout` |
| **"Permission denied"** | Run PowerShell as Administrator |

---

## Code Now Uses SDK

**Before (cURL):**
```php
curl_setopt($ch, CURLOPT_URL, 'https://api.twilio.com/...');
curl_setopt($ch, CURLOPT_USERPWD, $sid . ':' . $token);
// ... 15+ lines of cURL code
```

**After (Twilio SDK):**
```php
$twilio = new Client($sid, $token);
$message = $twilio->messages->create($toNumber, array(
    "from" => $from,
    "body" => $message
));
```

Much cleaner! ✨

---

## Next Steps

1. ✅ Install Twilio SDK via Composer
2. ✅ Update your `config/whatsapp_config.php` with credentials
3. ✅ Update `process_booking.php` (already done - calls WhatsAppNotificationService)
4. ✅ Test by booking a movie
5. ✅ Check WhatsApp for message

---

## Support

- **Composer Docs**: https://getcomposer.org/doc/
- **Twilio-PHP Docs**: https://twilio-php.readthedocs.io/
- **Twilio Support**: https://support.twilio.com

---

**Status**: ✅ Ready to use official SDK
**Version**: 1.0
