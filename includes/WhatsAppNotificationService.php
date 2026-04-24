<?php
require_once 'config/whatsapp_config.php';

class WhatsAppNotificationService {
    
    /**
     * Send WhatsApp booking confirmation message
     * 
     * @param string $phoneNumber User's phone number (format: +919876543210 or 9876543210)
     * @param string $movieTitle Movie name
     * @param string $theatreName Theatre name
     * @param string $screenName Screen name
     * @param string $showDate Show date (format: d M Y)
     * @param string $showTime Show time (format: h:i A)
     * @param string $seats Seat numbers (format: "A1, A2, B3")
     * @param string $amount Total amount paid
     * @param string $bookingId Booking reference ID
     * 
     * @return array Response with success status and message
     */
    public static function sendBookingConfirmation($phoneNumber, $movieTitle, $theatreName, $screenName, $showDate, $showTime, $seats, $amount, $bookingId) {
        
        // Check if WhatsApp is enabled
        if (!WHATSAPP_ENABLED) {
            return [
                'success' => true,
                'message' => 'WhatsApp notification service is disabled',
                'test_mode' => true
            ];
        }
        
        // Format phone number - ensure it's in WhatsApp format
        $formattedNumber = self::formatPhoneNumber($phoneNumber);
        
        if (empty($formattedNumber)) {
            return [
                'success' => false,
                'message' => 'Invalid phone number format'
            ];
        }
        
        // Use test number if in test mode
        if (WHATSAPP_TEST_MODE) {
            $formattedNumber = WHATSAPP_TEST_NUMBER;
        }
        
        // Compose the message
        $message = self::composeBookingMessage($movieTitle, $theatreName, $screenName, $showDate, $showTime, $seats, $amount, $bookingId);
        
        // Send via Twilio
        return self::sendViaTwilio($formattedNumber, $message);
    }
    
    /**
     * Send booking cancellation notification
     */
    public static function sendBookingCancellation($phoneNumber, $bookingId, $refundAmount) {
        
        if (!WHATSAPP_ENABLED) {
            return [
                'success' => true,
                'message' => 'WhatsApp notification service is disabled'
            ];
        }
        
        $formattedNumber = self::formatPhoneNumber($phoneNumber);
        if (empty($formattedNumber)) {
            return [
                'success' => false,
                'message' => 'Invalid phone number'
            ];
        }
        
        if (WHATSAPP_TEST_MODE) {
            $formattedNumber = WHATSAPP_TEST_NUMBER;
        }
        
        $message = "🎬 *Booking Cancelled*\n\n";
        $message .= "Your booking has been cancelled.\n\n";
        $message .= "Booking ID: $bookingId\n";
        $message .= "Refund Amount: ₹" . number_format($refundAmount, 2) . "\n\n";
        $message .= "The refund will be credited to your original payment method within 3-5 business days.\n\n";
        $message .= "_Thank you for choosing us!_";
        
        return self::sendViaTwilio($formattedNumber, $message);
    }
    
    /**
     * Format phone number to WhatsApp format
     */
    private static function formatPhoneNumber($phone) {
        if (empty($phone)) {
            return null;
        }
        
        // Remove spaces, dashes, parentheses
        $phone = preg_replace('/[^0-9+]/', '', $phone);
        
        // If it's an Indian number (10 digits) without country code, add +91
        if (strlen($phone) === 10 && strpos($phone, '+') === false) {
            $phone = '+91' . $phone;
        }
        
        // Ensure it starts with +
        if (strpos($phone, '+') === false) {
            $phone = '+' . $phone;
        }
        
        // WhatsApp format needs "whatsapp:" prefix
        return 'whatsapp:' . $phone;
    }
    
    /**
     * Compose booking confirmation message
     */
    private static function composeBookingMessage($movie, $theatre, $screen, $date, $time, $seats, $amount, $bookingId) {
        $message = "🎬 *Booking Confirmed!*\n\n";
        $message .= "*$movie*\n\n";
        $message .= "🏛️ Theatre: $theatre\n";
        $message .= "🚪 Screen: $screen\n";
        $message .= "📅 Date: $date\n";
        $message .= "🕐 Time: $time\n";
        $message .= "🪑 Seats: $seats\n\n";
        $message .= "*Total Amount: ₹" . number_format($amount, 2) . "*\n";
        $message .= "Booking ID: *$bookingId*\n\n";
        $message .= "✅ Show your booking ID at the ticket counter.\n";
        $message .= "📲 Keep this reference safe!\n\n";
        $message .= "_Enjoy the movie!_ 🍿🎥";
        
        return $message;
    }
    
    /**
     * Send message via Twilio WhatsApp API (using cURL - no SDK required)
     */
    private static function sendViaTwilio($toNumber, $message) {
        return self::sendViaTwilioCurl($toNumber, $message);
    }
    
    /**
     * Fallback: Send message via Twilio using cURL (if SDK not installed)
     */
    private static function sendViaTwilioCurl($toNumber, $message) {
        try {
            $ch = curl_init();
            
            $url = 'https://api.twilio.com/2010-04-01/Accounts/' . TWILIO_ACCOUNT_SID . '/Messages.json';
            
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_USERPWD, TWILIO_ACCOUNT_SID . ':' . TWILIO_AUTH_TOKEN);
            
            $post_data = [
                'From' => TWILIO_WHATSAPP_FROM,
                'To' => $toNumber,
                'Body' => $message
            ];
            
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post_data));
            
            $response = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($http_code === 201 || $http_code === 200) {
                $response_data = json_decode($response, true);
                return [
                    'success' => true,
                    'message' => 'WhatsApp notification sent successfully (via cURL)',
                    'message_sid' => $response_data['sid'] ?? null
                ];
            } else {
                $error_response = json_decode($response, true);
                return [
                    'success' => false,
                    'message' => 'Failed to send WhatsApp notification',
                    'error' => $error_response['message'] ?? 'Unknown error',
                    'http_code' => $http_code
                ];
            }
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error sending WhatsApp notification: ' . $e->getMessage()
            ];
        }
    }
}
?>
