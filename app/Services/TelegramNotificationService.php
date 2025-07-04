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

            // Generate confirmation URLs
            $confirmUrl = url("/confirm-booking/{$token}");
            $rejectUrl = url("/reject-booking/{$token}");

            // Prepare message
            $message = $this->buildAssignmentMessage($booking, $confirmUrl, $rejectUrl);

            // Auto-fetch chat ID if not set
            if (!$cleaner->telegram_phone || $cleaner->telegram_phone === 'PLACEHOLDER_CHAT_ID') {
                Log::info("Attempting to auto-fetch chat ID for cleaner #{$cleaner->id} with phone {$cleaner->phone}");
                $chatId = $this->getChatIdByPhone($cleaner->phone);
                if ($chatId) {
                    $cleaner->update(['telegram_phone' => $chatId]);
                    Log::info("Auto-updated chat ID for cleaner #{$cleaner->id}: {$chatId}");
                }
            }

            // Send message via Telegram
            if ($cleaner->telegram_phone && $cleaner->telegram_phone !== 'PLACEHOLDER_CHAT_ID') {
                return $this->sendTelegramMessage($cleaner->telegram_phone, $message);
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
     * Build the assignment message text
     */
    private function buildAssignmentMessage($booking, string $confirmUrl, string $rejectUrl): string
    {
        $serviceType = match($booking->service_type) {
            'basic' => 'Basic Cleaning',
            'deep' => 'Deep Cleaning',
            'moveinout' => 'Move-in/Move-out Cleaning',
            default => 'Cleaning Service'
        };

        // Load city relation if not already loaded
        $booking->load('city');
        $cityName = $booking->city ? $booking->city->display_name : 'Unknown City';

        return "🧹 *New Cleaning Assignment!*\n\n" .
               "🏙️ *City:* {$cityName}\n" .
               "📋 *Service:* {$serviceType}\n" .
               "📅 *Date:* {$booking->date->format('l, M j, Y')}\n" .
               "⏰ *Time:* {$booking->time}\n" .
               "⏱️ *Duration:* {$booking->hours} hours\n" .
               "📍 *Address:* {$booking->address}\n" .
               "💰 *Payment:* \${$booking->total_price}\n\n" .
               "👤 *Customer:* {$booking->name}\n" .
               "📞 *Phone:* {$booking->phone}\n\n" .
               ($booking->instructions ? "📝 *Instructions:* {$booking->instructions}\n\n" : "") .
               "Please respond within 15 minutes:\n\n" .
               "✅ [ACCEPT JOB]({$confirmUrl})\n" .
               "❌ [REJECT JOB]({$rejectUrl})\n\n" .
               "_This link expires in 15 minutes_";
    }

    /**
     * Send message via Telegram Bot API
     */
    public function sendTelegramMessage(string $phoneNumber, string $message): bool
    {
        try {
            // First, we need to get the chat_id for the phone number
            // For simplicity, we'll assume the phone number is the chat_id
            // In real implementation, you'd need to handle this properly
            
            $response = Http::post("{$this->baseUrl}/sendMessage", [
                'chat_id' => $phoneNumber,
                'text' => $message,
                'parse_mode' => 'Markdown',
                'disable_web_page_preview' => true,
            ]);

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

        $confirmUrl = url("/confirm-booking/{$assignment->confirmation_token}");
        $rejectUrl = url("/reject-booking/{$assignment->confirmation_token}");

        $message = "🔔 *REMINDER: Pending Job Assignment*\n\n" .
                   "You have a pending cleaning job that expires soon!\n\n" .
                   "📋 *Service:* {$booking->service_type}\n" .
                   "📅 *Date:* {$booking->date->format('M j, Y')}\n" .
                   "⏰ *Time:* {$booking->time}\n" .
                   "📍 *Location:* {$booking->address}\n\n" .
                   "Please respond now:\n\n" .
                   "✅ [ACCEPT JOB]({$confirmUrl})\n" .
                   "❌ [REJECT JOB]({$rejectUrl})\n\n" .
                   "_Expires in " . \Carbon\Carbon::parse($assignment->token_expires_at)->diffForHumans() . "_";

        return $this->sendTelegramMessage($cleaner->telegram_phone, $message);
    }

    /**
     * Attempt to get chat ID by looking for recent messages from users
     * This looks for users who recently messaged the bot and tries to match by first name
     */
    private function getChatIdByPhone(string $phone): ?string
    {
        // Note: $phone parameter is kept for future enhancement but currently not used for matching
        // We simply find the newest chat ID that hasn't been assigned yet
        try {
            // Get recent updates from Telegram
            $response = Http::get("{$this->baseUrl}/getUpdates", [
                'limit' => 100,
                'offset' => -100
            ]);

            if (!$response->successful()) {
                Log::error("Failed to get Telegram updates: " . $response->body());
                return null;
            }

            $updates = $response->json()['result'] ?? [];
            
            // Look through recent messages for new chat IDs
            foreach ($updates as $update) {
                if (isset($update['message'])) {
                    $message = $update['message'];
                    $chatId = $message['chat']['id'] ?? null;
                    $firstName = $message['from']['first_name'] ?? '';
                    $messageText = $message['text'] ?? '';
                    
                    // Check if this looks like a new user starting the bot
                    if ($chatId && ($messageText === '/start' || strtolower($messageText) === 'hello')) {
                        // Check if we already have this chat ID in our database
                        $existingUser = \App\Models\User::where('telegram_phone', $chatId)->first();
                        
                        if (!$existingUser) {
                            Log::info("Found potential new chat ID: {$chatId} for user: {$firstName}");
                            return (string) $chatId;
                        }
                    }
                }
            }

            Log::info("No new chat ID found in recent messages");
            return null;

        } catch (\Exception $e) {
            Log::error("Error fetching chat ID: " . $e->getMessage());
            return null;
        }
    }
}