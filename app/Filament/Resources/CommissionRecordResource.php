<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CommissionRecordResource\Pages;
use App\Filament\Resources\CommissionRecordResource\RelationManagers;
use App\Models\CommissionRecord;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CommissionRecordResource extends Resource
{
    protected static ?string $model = CommissionRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationGroup = 'Billing';

    protected static ?string $navigationLabel = 'Commission Records';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('booking_id')
                    ->relationship('booking', 'id')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\Select::make('cleaner_id')
                    ->relationship('cleaner', 'first_name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\TextInput::make('total_amount')
                    ->numeric()
                    ->required(),
                Forms\Components\TextInput::make('commission_rate')
                    ->numeric()
                    ->suffix('%')
                    ->default(25.00)
                    ->required(),
                Forms\Components\TextInput::make('platform_commission')
                    ->numeric()
                    ->required(),
                Forms\Components\TextInput::make('cleaner_earnings')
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
                        'pending' => 'Pending',
                        'processed' => 'Processed',
                        'paid' => 'Paid',
                    ])
                    ->default('pending')
                    ->required(),
                Forms\Components\DateTimePicker::make('processed_at')
                    ->label('Processed At'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('booking.id')
                    ->label('Booking ID')
                    ->sortable(),
                Tables\Columns\TextColumn::make('cleaner.name')
                    ->label('Cleaner')
                    ->sortable()
                    ->searchable(['users.first_name', 'users.last_name']),
                Tables\Columns\TextColumn::make('booking.service_type')
                    ->label('Service Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'basic' => 'info',
                        'deep' => 'warning',
                        'moveinout' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'basic' => 'Basic',
                        'deep' => 'Deep',
                        'moveinout' => 'Move-in/out',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('total_amount')
                    ->money(fn ($record) => $record->currency ?? 'USD')
                    ->sortable(),
                Tables\Columns\TextColumn::make('platform_commission')
                    ->money(fn ($record) => $record->currency ?? 'USD')
                    ->sortable(),
                Tables\Columns\TextColumn::make('cleaner_earnings')
                    ->money(fn ($record) => $record->currency ?? 'USD')
                    ->sortable(),
                Tables\Columns\TextColumn::make('commission_rate')
                    ->suffix('%')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'processed' => 'info',
                        'paid' => 'success',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('booking.date')
                    ->label('Service Date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'processed' => 'Processed',
                        'paid' => 'Paid',
                    ]),
                Tables\Filters\SelectFilter::make('cleaner')
                    ->relationship('cleaner', 'first_name')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListCommissionRecords::route('/'),
            'create' => Pages\CreateCommissionRecord::route('/create'),
            'edit' => Pages\EditCommissionRecord::route('/{record}/edit'),
        ];
    }
}
