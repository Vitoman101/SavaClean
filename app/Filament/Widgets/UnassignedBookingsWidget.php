<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class UnassignedBookingsWidget extends BaseWidget
{
    protected static ?int $sort = 1;
    protected int | string | array $columnSpan = 'full';
    protected static ?string $heading = '⚠️ Unassigned Bookings Requiring Attention';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Booking::query()
                    ->where('status', 'pending_assignment')
                    ->orderBy('date', 'asc')
                    ->orderBy('time', 'asc')
            )
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Customer')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Phone')
                    ->copyable(),
                Tables\Columns\TextColumn::make('date')
                    ->date()
                    ->sortable()
                    ->color(fn ($record) => $record->date < now() ? 'danger' : 'warning'),
                Tables\Columns\TextColumn::make('time')
                    ->time(),
                Tables\Columns\TextColumn::make('service_type_name')
                    ->label('Service'),
                Tables\Columns\TextColumn::make('assignment_attempts')
                    ->label('Attempts')
                    ->badge()
                    ->color(fn ($record) => $record->assignment_attempts >= $record->max_assignment_attempts ? 'danger' : 'warning'),
                Tables\Columns\TextColumn::make('rejected_cleaner_ids')
                    ->label('Rejected By')
                    ->formatStateUsing(fn ($state) => is_array($state) ? count($state) . ' cleaners' : '0 cleaners'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Booked')
                    ->dateTime()
                    ->since(),
            ])
            ->actions([
                Tables\Actions\Action::make('assign')
                    ->label('Manually Assign')
                    ->icon('heroicon-o-user-plus')
                    ->url(fn ($record) => route('filament.admin.resources.bookings.edit', $record))
                    ->color('primary'),
                Tables\Actions\Action::make('contact')
                    ->label('Call Customer')
                    ->icon('heroicon-o-phone')
                    ->url(fn ($record) => 'tel:' . $record->phone)
                    ->color('warning'),
            ])
            ->emptyStateHeading('No unassigned bookings!')
            ->emptyStateDescription('All bookings have been successfully assigned to cleaners.')
            ->emptyStateIcon('heroicon-o-check-circle');
    }
}