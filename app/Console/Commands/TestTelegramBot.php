<?php

namespace App\Console\Commands;

use App\Services\TelegramNotificationService;
use Illuminate\Console\Command;

class TestTelegramBot extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'telegram:test {chat_id}';

    /**
     * The console command description.
     */
    protected $description = 'Test Telegram bot by sending a message to a chat ID';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $chatId = $this->argument('chat_id');
        
        $message = "🧹 *SavaClean Bot Test*\n\n" .
                   "Hello! This is a test message from SavaClean Bot.\n" .
                   "If you receive this, the bot is working correctly!\n\n" .
                   "_Bot configured successfully_ ✅";

        $telegramService = new TelegramNotificationService();
        
        try {
            $success = $telegramService->sendTelegramMessage($chatId, $message);
            
            if ($success) {
                $this->info("✅ Test message sent successfully to chat ID: {$chatId}");
            } else {
                $this->error("❌ Failed to send test message");
            }
        } catch (\Exception $e) {
            $this->error("❌ Error: " . $e->getMessage());
        }
    }
}