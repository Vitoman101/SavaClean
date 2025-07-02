<?php

namespace App\Console\Commands;

use App\Services\TelegramNotificationService;
use Illuminate\Console\Command;

class SendWelcomeMessage extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'telegram:welcome {chat_id}';

    /**
     * The console command description.
     */
    protected $description = 'Send welcome message to a specific chat ID';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $chatId = $this->argument('chat_id');
        
        $welcomeMessage = "🧹 *Welcome to SavaClean Bot*\n\n" .
                         "This is a *notification-only* bot for job assignments.\n\n" .
                         "📋 You will receive job notifications here\n" .
                         "✅ Use ACCEPT/REJECT buttons only\n" .
                         "🚫 Please do not send messages\n\n" .
                         "_You're all set! Wait for job notifications._";

        $telegramService = new TelegramNotificationService();
        
        try {
            $success = $telegramService->sendTelegramMessage($chatId, $welcomeMessage);
            
            if ($success) {
                $this->info("✅ Welcome message sent successfully to chat ID: {$chatId}");
            } else {
                $this->error("❌ Failed to send welcome message");
            }
        } catch (\Exception $e) {
            $this->error("❌ Error: " . $e->getMessage());
        }
    }
}