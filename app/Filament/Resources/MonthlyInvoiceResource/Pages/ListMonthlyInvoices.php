<?php

namespace App\Filament\Resources\MonthlyInvoiceResource\Pages;

use App\Filament\Resources\MonthlyInvoiceResource;
use App\Models\User;
use App\Services\BillingService;
use Filament\Actions;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Carbon;

class ListMonthlyInvoices extends ListRecords
{
    protected static string $resource = MonthlyInvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('generate_invoices')
                ->label('Generate Monthly Invoices')
                ->icon('heroicon-o-document-plus')
                ->color('success')
                ->form([
                    Select::make('month')
                        ->label('Month')
                        ->options([
                            1 => 'January',
                            2 => 'February',
                            3 => 'March',
                            4 => 'April',
                            5 => 'May',
                            6 => 'June',
                            7 => 'July',
                            8 => 'August',
                            9 => 'September',
                            10 => 'October',
                            11 => 'November',
                            12 => 'December',
                        ])
                        ->default(now()->subMonth()->month)
                        ->required(),
                    Select::make('year')
                        ->label('Year')
                        ->options([
                            2024 => '2024',
                            2025 => '2025',
                            2026 => '2026',
                        ])
                        ->default(now()->subMonth()->year)
                        ->required(),
                    Select::make('cleaner_id')
                        ->label('Cleaner (Optional - leave empty for all cleaners)')
                        ->relationship('cleaner', 'first_name')
                        ->searchable()
                        ->preload()
                        ->getSearchResultsUsing(fn (string $search): array => 
                            User::where('role', 'cleaner')
                                ->where(function ($query) use ($search) {
                                    $query->where('first_name', 'like', "%{$search}%")
                                        ->orWhere('last_name', 'like', "%{$search}%")
                                        ->orWhere('email', 'like', "%{$search}%");
                                })
                                ->limit(50)
                                ->pluck('first_name', 'id')
                                ->toArray()
                        ),
                ])
                ->action(function (array $data): void {
                    $billingService = app(BillingService::class);
                    
                    if (isset($data['cleaner_id'])) {
                        // Generate for specific cleaner
                        $cleaner = User::find($data['cleaner_id']);
                        try {
                            $invoice = $billingService->generateMonthlyInvoice(
                                $cleaner,
                                $data['month'],
                                $data['year']
                            );
                            
                            Notification::make()
                                ->title('Invoice Generated')
                                ->body("Invoice {$invoice->invoice_number} generated for {$cleaner->name}")
                                ->success()
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('Error')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    } else {
                        // Generate for all cleaners
                        $cleaners = $billingService->getCleanersWithCompletedBookings(
                            $data['month'],
                            $data['year']
                        );
                        
                        $generated = 0;
                        $errors = [];
                        
                        foreach ($cleaners as $cleaner) {
                            try {
                                $billingService->generateMonthlyInvoice(
                                    $cleaner,
                                    $data['month'],
                                    $data['year']
                                );
                                $generated++;
                            } catch (\Exception $e) {
                                $errors[] = "{$cleaner->name}: {$e->getMessage()}";
                            }
                        }
                        
                        $message = "Generated {$generated} invoices";
                        if (!empty($errors)) {
                            $message .= " with " . count($errors) . " errors";
                        }
                        
                        Notification::make()
                            ->title('Bulk Invoice Generation')
                            ->body($message)
                            ->success()
                            ->send();
                    }
                }),
            Actions\CreateAction::make(),
        ];
    }
}
