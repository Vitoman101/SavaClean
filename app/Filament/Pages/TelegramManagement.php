<?php

namespace App\Filament\Pages;

use App\Models\User;
use App\Services\TelegramNotificationService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Http;

class TelegramManagement extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    protected static ?string $navigationGroup = 'User Management';
    protected static ?int $navigationSort = 4;
    protected static string $view = 'filament.pages.telegram-management';
    protected static ?string $title = 'Telegram Management';

    public array $telegramUsers = [];

    protected function getHeaderActions(): array
    {
        return [
            Action::make('fetchTelegramUsers')
                ->label('Fetch Latest Data')
                ->icon('heroicon-o-arrow-path')
                ->action('fetchTelegramUsers'),
        ];
    }

    public function fetchTelegramUsers()
    {
        $botToken = config('services.telegram.bot_token');
        $response = Http::get("https://api.telegram.org/bot{$botToken}/getUpdates", [
            'limit' => 100,
        ]);

        if (!$response->successful()) {
            Notification::make()
                ->title('Error')
                ->body('Failed to fetch Telegram data')
                ->danger()
                ->send();
            return;
        }

        $updates = $response->json()['result'] ?? [];
        $uniqueChats = [];
        $yesterday = time() - 86400; // 24 hours ago

        foreach ($updates as $update) {
            if (isset($update['message'])) {
                $message = $update['message'];
                $chatId = $message['chat']['id'];
                $from = $message['from'];
                $date = $message['date'];
                
                // Only include users from last 24 hours
                if ($date >= $yesterday && !isset($uniqueChats[$chatId])) {
                    $uniqueChats[$chatId] = [
                        'chat_id' => $chatId,
                        'name' => trim(($from['first_name'] ?? '') . ' ' . ($from['last_name'] ?? '')),
                        'username' => $from['username'] ?? null,
                        'last_message' => $message['text'] ?? '',
                        'date' => date('Y-m-d H:i', $date),
                    ];
                }
            }
        }

        // Check assignment status
        foreach ($uniqueChats as &$user) {
            $assignedUser = User::where('telegram_phone', $user['chat_id'])->first();
            $user['assigned_to'] = $assignedUser ? $assignedUser->first_name . ' ' . $assignedUser->last_name : null;
        }

        $this->telegramUsers = array_values($uniqueChats);
        
        Notification::make()
            ->title('Success')
            ->body('Fetched ' . count($this->telegramUsers) . ' users from last 24 hours')
            ->success()
            ->send();
    }

    public function assignUser($chatId)
    {
        $this->mountAction('assignUserAction', ['chatId' => $chatId]);
    }

    public function unassignUser($chatId)
    {
        User::where('telegram_phone', $chatId)->update(['telegram_phone' => null]);
        
        Notification::make()
            ->title('Success')
            ->body('Telegram ID unassigned')
            ->success()
            ->send();
            
        $this->fetchTelegramUsers();
    }

    public function sendTestMessage($chatId)
    {
        $service = new TelegramNotificationService();
        $success = $service->sendTelegramMessage($chatId, "🧹 Test message from SavaClean admin!");
        
        if ($success) {
            Notification::make()
                ->title('Success')
                ->body('Test message sent')
                ->success()
                ->send();
        } else {
            Notification::make()
                ->title('Error')
                ->body('Failed to send test message')
                ->danger()
                ->send();
        }
    }

    protected function getActions(): array
    {
        return [
            Action::make('assignUserAction')
                ->modalHeading('Assign Telegram ID to Cleaner')
                ->form([
                    Select::make('cleaner_id')
                        ->label('Select Cleaner')
                        ->options(
                            User::where('role', 'cleaner')
                                ->whereNull('telegram_phone')
                                ->get()
                                ->pluck('name', 'id')
                        )
                        ->required()
                ])
                ->action(function (array $data, array $arguments) {
                    $cleaner = User::find($data['cleaner_id']);
                    $cleaner->update(['telegram_phone' => $arguments['chatId']]);
                    
                    Notification::make()
                        ->title('Success')
                        ->body("Assigned to {$cleaner->name}")
                        ->success()
                        ->send();
                        
                    $this->fetchTelegramUsers();
                }),
        ];
    }
}