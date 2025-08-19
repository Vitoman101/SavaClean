<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MonthlyInvoiceResource\Pages;
use App\Filament\Resources\MonthlyInvoiceResource\RelationManagers;
use App\Models\MonthlyInvoice;
use App\Models\User;
use App\Services\BillingService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\URL;

class MonthlyInvoiceResource extends Resource
{
    protected static ?string $model = MonthlyInvoice::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Billing';

    protected static ?string $navigationLabel = 'Monthly Invoices';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('cleaner_id')
                    ->relationship('cleaner', 'first_name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\TextInput::make('invoice_number')
                    ->required()
                    ->unique(ignoreRecord: true),
                Forms\Components\Select::make('month')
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
                    ->required(),
                Forms\Components\TextInput::make('year')
                    ->numeric()
                    ->required()
                    ->default(date('Y')),
                Forms\Components\TextInput::make('total_earnings')
                    ->numeric()
                    ->required(),
                Forms\Components\TextInput::make('total_commission')
                    ->numeric()
                    ->required(),
                Forms\Components\TextInput::make('total_jobs')
                    ->numeric()
                    ->required(),
                Forms\Components\Select::make('currency')
                    ->options([
                        'USD' => 'USD ($)',
                        'EUR' => 'EUR (€)',
                        'GBP' => 'GBP (£)',
                    ])
                    ->default('USD')
                    ->required(),
                Forms\Components\Select::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'generated' => 'Generated',
                        'sent' => 'Sent',
                        'viewed' => 'Viewed',
                        'paid' => 'Paid',
                    ])
                    ->default('draft')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('cleaner.name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('period')
                    ->label('Period')
                    ->sortable(['year', 'month']),
                Tables\Columns\TextColumn::make('total_jobs')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_earnings')
                    ->money(fn ($record) => $record->currency ?? 'USD')
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_commission')
                    ->money(fn ($record) => $record->currency ?? 'USD')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'generated' => 'warning',
                        'sent' => 'info',
                        'viewed' => 'primary',
                        'paid' => 'success',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('generated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('viewed_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('paid_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'generated' => 'Generated',
                        'sent' => 'Sent',
                        'viewed' => 'Viewed',
                        'paid' => 'Paid',
                    ]),
                Tables\Filters\SelectFilter::make('cleaner')
                    ->relationship('cleaner', 'first_name')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('month')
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
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('view_invoice')
                    ->label('View Invoice')
                    ->icon('heroicon-o-eye')
                    ->url(fn (MonthlyInvoice $record): string => $record->signed_url)
                    ->openUrlInNewTab(),
                Tables\Actions\Action::make('copy_link')
                    ->label('Get Link')
                    ->icon('heroicon-o-link')
                    ->action(function (MonthlyInvoice $record) {
                        $url = $record->signed_url;
                        Notification::make()
                            ->title('Invoice Link')
                            ->body($url)
                            ->persistent()
                            ->success()
                            ->send();
                    }),
                Tables\Actions\Action::make('mark_paid')
                    ->label('Mark as Paid')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (MonthlyInvoice $record): bool => $record->status !== 'paid')
                    ->action(function (MonthlyInvoice $record): void {
                        // Update all commission records for this invoice to paid
                        $record->lineItems->each(function ($lineItem) {
                            $lineItem->commissionRecord->update([
                                'status' => 'paid',
                                'processed_at' => now(),
                            ]);
                        });
                        
                        // Update invoice status
                        $record->update([
                            'status' => 'paid',
                            'paid_at' => now(),
                        ]);
                        
                        Notification::make()
                            ->title('Invoice Marked as Paid')
                            ->body("All {$record->total_jobs} commission records have been marked as paid.")
                            ->success()
                            ->send();
                    }),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMonthlyInvoices::route('/'),
            'create' => Pages\CreateMonthlyInvoice::route('/create'),
            'edit' => Pages\EditMonthlyInvoice::route('/{record}/edit'),
        ];
    }
}
