<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BookingAssignmentResource\Pages;
use App\Models\BookingAssignment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BookingAssignmentResource extends Resource
{
    protected static ?string $model = BookingAssignment::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'Business Management';
    protected static ?string $navigationLabel = 'Cleaner Assignments';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Assignment Details')
                    ->schema([
                        Forms\Components\Select::make('booking_id')
                            ->label('Booking')
                            ->relationship('booking', 'id')
                            ->getOptionLabelFromRecordUsing(fn ($record) => "#{$record->id} - {$record->name} ({$record->date->format('M j, Y')})")
                            ->searchable()
                            ->required(),
                        Forms\Components\Select::make('cleaner_id')
                            ->label('Cleaner')
                            ->relationship('cleaner', 'first_name')
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->first_name . ' ' . $record->last_name)
                            ->searchable()
                            ->required(),
                        Forms\Components\Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'accepted' => 'Accepted',
                                'rejected' => 'Rejected',
                                'expired' => 'Expired',
                            ])
                            ->required(),
                    ])->columns(3),
                    
                Forms\Components\Section::make('Timing & Response')
                    ->schema([
                        Forms\Components\DateTimePicker::make('assigned_at')
                            ->label('Assigned At')
                            ->required(),
                        Forms\Components\DateTimePicker::make('responded_at')
                            ->label('Responded At'),
                        Forms\Components\DateTimePicker::make('token_expires_at')
                            ->label('Token Expires At'),
                    ])->columns(3),
                    
                Forms\Components\Section::make('Additional Information')
                    ->schema([
                        Forms\Components\TextInput::make('confirmation_token')
                            ->label('Confirmation Token')
                            ->disabled(),
                        Forms\Components\Textarea::make('rejection_reason')
                            ->label('Rejection Reason')
                            ->maxLength(500),
                        Forms\Components\Textarea::make('notes')
                            ->maxLength(1000),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('booking.id')
                    ->label('Booking #')
                    ->sortable()
                    ->url(fn ($record) => BookingResource::getUrl('edit', ['record' => $record->booking_id])),
                    
                Tables\Columns\TextColumn::make('booking.name')
                    ->label('Customer')
                    ->searchable()
                    ->limit(20),
                    
                Tables\Columns\TextColumn::make('cleaner.name')
                    ->label('Cleaner')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'accepted' => 'success',
                        'rejected' => 'danger',
                        'expired' => 'gray',
                        default => 'gray',
                    }),
                    
                Tables\Columns\TextColumn::make('assigned_at')
                    ->label('Assigned')
                    ->dateTime()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('responded_at')
                    ->label('Responded')
                    ->dateTime()
                    ->placeholder('No response'),
                    
                Tables\Columns\TextColumn::make('token_expires_at')
                    ->label('Expires')
                    ->dateTime()
                    ->color(fn ($record) => $record->token_expires_at && $record->token_expires_at < now() ? 'danger' : 'gray'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'accepted' => 'Accepted',
                        'rejected' => 'Rejected',
                        'expired' => 'Expired',
                    ]),
                Tables\Filters\Filter::make('expired')
                    ->label('Expired Assignments')
                    ->query(fn ($query) => $query->where('token_expires_at', '<', now())),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->defaultSort('assigned_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBookingAssignments::route('/'),
            'create' => Pages\CreateBookingAssignment::route('/create'),
            'view' => Pages\ViewBookingAssignment::route('/{record}'),
            'edit' => Pages\EditBookingAssignment::route('/{record}/edit'),
        ];
    }
    
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'pending')->count();
    }
}