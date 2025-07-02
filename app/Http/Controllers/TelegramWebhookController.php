<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class TelegramWebhookController extends Controller
{
    /**
     * Handle incoming Telegram webhook
     */
    public function handle(Request $request): Response
    {
        $update = $request->all();
        
        // Log the update for debugging
        Log::info('Telegram webhook received', ['update' => $update]);
        
        // Send welcome message for /start command only
        if (isset($update['message']) && isset($update['message']['text'])) {
            $messageText = $update['message']['text'];
            $chatId = $update['message']['chat']['id'];
            
            if ($messageText === '/start') {
                $welcomeMessage = "🧹 *Welcome to SavaClean Bot*\n\n" .
                                "This is a *notification-only* bot for job assignments.\n\n" .
                                "📋 You will receive job notifications here\n" .
                                "✅ Use ACCEPT/REJECT buttons only\n" .
                                "🚫 Please do not send messages\n\n" .
                                "_You're all set! Wait for job notifications._";
                
                \Illuminate\Support\Facades\Http::post("https://api.telegram.org/bot" . config('services.telegram.bot_token') . "/sendMessage", [
                    'chat_id' => $chatId,
                    'text' => $welcomeMessage,
                    'parse_mode' => 'Markdown'
                ]);
            }
        }
        
        // Return 200 OK to acknowledge receipt
        return response('OK', 200);
    }
}