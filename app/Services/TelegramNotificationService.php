<?php

namespace App\Services;

use App\Models\BookingAssignment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TelegramNotificationService
{
    private string $botToken;
    private string $baseUrl;

    public function __construct()
    {
        $this->botToken = config('services.telegram.bot_token');
        $this->baseUrl = "https://api.telegram.org/bot{$this->botToken}";
    }

    /**
     * Send booking assignment notification to cleaner via Telegram
     */
    public function sendAssignmentNotification(BookingAssignment $assignment): bool
    {
        try {
            $cleaner = $assignment->cleaner;
            $booking = $assignment->booking;

            // Generate confirmation token
            $token = Str::random(32);
            $assignment->update([
                'confirmation_token' => $token,
                'token_expires_at' => now()->addMinutes(15), // Token expires in 15 minutes
            ]);

            // Generate confirmation URLs - use savaclean.com for Telegram buttons
            $baseUrl = 'https://savaclean.com';
            $confirmUrl = $baseUrl . "/confirm-booking/{$token}";
            $rejectUrl = $baseUrl . "/reject-booking/{$token}";

            // Prepare message
            $message = $this->buildAssignmentMessage($booking, $confirmUrl, $rejectUrl);

            // Check if cleaner has valid Telegram ID
            if (!$cleaner->telegram_phone || $cleaner->telegram_phone === 'PLACEHOLDER_CHAT_ID') {
                Log::error("Cleaner #{$cleaner->id} ({$cleaner->first_name} {$cleaner->last_name}) has no Telegram ID set. Cannot send assignment notification.");
                
                // Notify admin about the missing Telegram ID
                $adminMessage = "⚠️ *SYSTEM ALERT*\n\n";
                $adminMessage .= "Failed to send assignment notification!\n\n";
                $adminMessage .= "Cleaner: {$cleaner->first_name} {$cleaner->last_name} (ID: #{$cleaner->id})\n";
                $adminMessage .= "Reason: No Telegram ID configured\n";
                $adminMessage .= "Booking: #{$booking->id} on {$booking->date->format('M j, Y')}\n\n";
                $adminMessage .= "Please configure the cleaner's Telegram ID in the admin panel.";
                
                // Send notification to admin if they have Telegram configured
                $admin = \App\Models\User::where('role', 'admin')
                    ->whereNotNull('telegram_phone')
                    ->where('telegram_phone', '!=', 'PLACEHOLDER_CHAT_ID')
                    ->first();
                    
                if ($admin) {
                    $this->sendTelegramMessage($admin->telegram_phone, $adminMessage);
                }
                
                return false;
            }

            // Send message via Telegram with inline keyboard buttons
            if ($cleaner->telegram_phone) {
                // Always use inline keyboard buttons with savaclean.com URLs
                $inlineKeyboard = [
                    [
                        ['text' => '✅ ACCEPT JOB', 'url' => $confirmUrl],
                        ['text' => '❌ REJECT JOB', 'url' => $rejectUrl]
                    ]
                ];
                return $this->sendTelegramMessage($cleaner->telegram_phone, $message, $inlineKeyboard);
            } else {
                Log::warning("Cleaner #{$cleaner->id} has no valid Telegram chat ID. Phone: {$cleaner->phone}");
                return false;
            }

        } catch (\Exception $e) {
            Log::error("Failed to send Telegram notification for assignment #{$assignment->id}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get currency symbol based on currency code
     */
    private function getCurrencySymbol(string $currencyCode): string
    {
        return match(strtoupper($currencyCode)) {
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'BAM' => 'KM', // Bosnia and Herzegovina convertible mark
            'RSD' => 'RSD', // Serbian dinar
            'HRK' => 'kn', // Croatian kuna
            'JPY' => '¥',
            'CAD' => 'C$',
            'AUD' => 'A$',
            'CHF' => 'CHF',
            default => $currencyCode, // Fallback to currency code if symbol not found
        };
    }

    /**
     * Build the assignment message text
     */
    private function buildAssignmentMessage($booking, string $confirmUrl, string $rejectUrl): string
    {
        $serviceType = match($booking->service_type) {
            'basic' => 'Basic Cleaning',
            'deep' => 'Deep Cleaning',
            default => 'Cleaning Service'
        };

        // Load city relation if not already loaded
        $booking->load('city');
        $cityName = $booking->city ? $booking->city->display_name : 'Unknown City';
        $currency = $booking->city ? $booking->city->currency : 'USD';
        $currencySymbol = $this->getCurrencySymbol($currency);

        $message = "🧹 *New Cleaning Assignment!*" . PHP_EOL . PHP_EOL;
        $message .= "🏙️ *City:* {$cityName}" . PHP_EOL;
        $message .= "📋 *Service:* {$serviceType}" . PHP_EOL;
        $message .= "📅 *Date:* " . $booking->date->format('l, M j, Y') . PHP_EOL;
        $message .= "⏰ *Time:* {$booking->time}" . PHP_EOL;
        $message .= "⏱️ *Duration:* {$booking->hours} hours" . PHP_EOL;
        $message .= "📍 *Address:* {$booking->address}" . PHP_EOL;
        $message .= "💰 *Payment:* {$currencySymbol}" . $booking->total_price . PHP_EOL . PHP_EOL;
        
        if ($booking->instructions) {
            $message .= "📝 *Instructions:* {$booking->instructions}" . PHP_EOL . PHP_EOL;
        }
        
        $message .= "⚡ *Please respond within 15 minutes*" . PHP_EOL;
        $message .= "_Use the buttons below to accept or reject this job_";
        
        return $message;
    }

    /**
     * Send message via Telegram Bot API
     */
    public function sendTelegramMessage(string $phoneNumber, string $message, ?array $inlineKeyboard = null): bool
    {
        try {
            // First, we need to get the chat_id for the phone number
            // For simplicity, we'll assume the phone number is the chat_id
            // In real implementation, you'd need to handle this properly
            
            $params = [
                'chat_id' => $phoneNumber,
                'text' => $message,
                'parse_mode' => 'Markdown',
                'disable_web_page_preview' => true,
            ];

            // Add inline keyboard if provided
            if ($inlineKeyboard) {
                $params['reply_markup'] = json_encode([
                    'inline_keyboard' => $inlineKeyboard
                ]);
            }
            
            $response = Http::post("{$this->baseUrl}/sendMessage", $params);

            if ($response->successful()) {
                Log::info("Telegram message sent successfully to {$phoneNumber}");
                return true;
            } else {
                Log::error("Failed to send Telegram message: " . $response->body());
                return false;
            }

        } catch (\Exception $e) {
            Log::error("Telegram API error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send reminder for pending assignments
     */
    public function sendReminder(BookingAssignment $assignment): bool
    {
        if (!$assignment->isPending() || $assignment->token_expires_at < now()) {
            return false;
        }

        $cleaner = $assignment->cleaner;
        $booking = $assignment->booking;

        // Use savaclean.com for Telegram button URLs
        $baseUrl = 'https://savaclean.com';
        $confirmUrl = $baseUrl . "/confirm-booking/{$assignment->confirmation_token}";
        $rejectUrl = $baseUrl . "/reject-booking/{$assignment->confirmation_token}";

        $message = "🔔 *REMINDER: Pending Job Assignment*" . PHP_EOL . PHP_EOL;
        $message .= "You have a pending cleaning job that expires soon!" . PHP_EOL . PHP_EOL;
        $message .= "📋 *Service:* {$booking->service_type}" . PHP_EOL;
        $message .= "📅 *Date:* " . $booking->date->format('M j, Y') . PHP_EOL;
        $message .= "⏰ *Time:* {$booking->time}" . PHP_EOL;
        $message .= "📍 *Location:* {$booking->address}" . PHP_EOL . PHP_EOL;
        $message .= "⏳ _Expires in " . \Carbon\Carbon::parse($assignment->token_expires_at)->diffForHumans() . "_" . PHP_EOL . PHP_EOL;
        $message .= "*Please respond now using the buttons below*";
        
        // Always use inline keyboard buttons with savaclean.com URLs
        $inlineKeyboard = [
            [
                ['text' => '✅ ACCEPT JOB', 'url' => $confirmUrl],
                ['text' => '❌ REJECT JOB', 'url' => $rejectUrl]
            ]
        ];
        
        return $this->sendTelegramMessage($cleaner->telegram_phone, $message, $inlineKeyboard);
    }

}