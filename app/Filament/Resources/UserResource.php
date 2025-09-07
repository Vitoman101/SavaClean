<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use App\Models\City;
use App\Services\TelegramNotificationService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;
use Filament\Notifications\Notification;

class UserResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'User Management';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Personal Information')
                    ->schema([
                        Forms\Components\TextInput::make('first_name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('last_name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->unique(User::class, 'email', ignoreRecord: true)
                            ->maxLength(255),
                        Forms\Components\TextInput::make('phone')
                            ->tel()
                            ->maxLength(255),
                    ])->columns(2),
                    
                Forms\Components\Section::make('Address Information')
                    ->schema([
                        Forms\Components\TextInput::make('address')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('city')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('zip_code')
                            ->maxLength(10),
                    ])->columns(3),
                    
                Forms\Components\Section::make('Account Settings')
                    ->schema([
                        Forms\Components\Select::make('role')
                            ->required()
                            ->options([
                                'client' => 'Client',
                                'cleaner' => 'Cleaner',
                                'admin' => 'Admin',
                            ])
                            ->default('client')
                            ->helperText('Admin: Full access, Client: Can book services, Cleaner: Can view assigned jobs')
                            ->reactive(),
                        Forms\Components\Select::make('city_id')
                            ->label('Assigned City')
                            ->options(fn() => City::active()->ordered()->pluck('name', 'id'))
                            ->searchable()
                            ->placeholder('Select a city')
                            ->helperText('Required for cleaners - determines which bookings they can be assigned to')
                            ->visible(fn(callable $get) => $get('role') === 'cleaner')
                            ->required(fn(callable $get) => $get('role') === 'cleaner'),
                        Forms\Components\TextInput::make('password')
                            ->password()
                            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $context): bool => $context === 'create')
                            ->minLength(8)
                            ->helperText('Leave blank to keep current password when editing'),
                        Forms\Components\TextInput::make('telegram_phone')
                            ->label('Telegram Phone')
                            ->tel()
                            ->placeholder('+1234567890')
                            ->helperText('Phone number for Telegram notifications (admins only)')
                            ->maxLength(20),
                        Forms\Components\DateTimePicker::make('email_verified_at')
                            ->label('Email Verified At')
                            ->helperText('Set this to mark email as verified'),
                    ])->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('name')
                    ->label('Name')
                    ->searchable(['first_name', 'last_name']),
                    
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('phone')
                    ->searchable()
                    ->toggleable(),
                    
                Tables\Columns\TextColumn::make('role')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'admin' => 'danger',
                        'cleaner' => 'warning',
                        'client' => 'success',
                        default => 'gray',
                    }),
                    
                Tables\Columns\TextColumn::make('city')
                    ->label('Registration City')
                    ->searchable()
                    ->toggleable(),
                    
                Tables\Columns\TextColumn::make('assignedCity.name')
                    ->label('Assigned City')
                    ->badge()
                    ->color('info')
                    ->searchable()
                    ->sortable()
                    ->toggleable()
                    ->placeholder('Not assigned'),
                    
                Tables\Columns\TextColumn::make('telegram_phone')
                    ->label('Telegram')
                    ->searchable()
                    ->toggleable()
                    ->placeholder('Not set'),
                    
                Tables\Columns\IconColumn::make('email_verified_at')
                    ->label('Verified')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->alignment('center')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('bookings_count')
                    ->label('Bookings')
                    ->counts('bookings')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->options([
                        'admin' => 'Admin',
                        'cleaner' => 'Cleaner', 
                        'client' => 'Client',
                    ]),
                Tables\Filters\Filter::make('verified')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('email_verified_at'))
                    ->label('Email Verified'),
                Tables\Filters\Filter::make('unverified')
                    ->query(fn (Builder $query): Builder => $query->whereNull('email_verified_at'))
                    ->label('Email Unverified'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\Action::make('fetch_telegram_id')
                    ->label('Fetch Telegram ID')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('info')
                    ->visible(fn (User $record): bool => $record->role === 'cleaner')
                    ->action(function (User $record) {
                        $telegramService = new TelegramNotificationService();
                        
                        if (!$record->phone) {
                            Notification::make()
                                ->title('Error')
                                ->body('Cleaner must have a phone number set to fetch Telegram ID')
                                ->danger()
                                ->send();
                            return;
                        }
                        
                        $chatId = $telegramService->getChatIdByPhone($record->phone);
                        
                        if ($chatId) {
                            $record->update(['telegram_phone' => $chatId]);
                            Notification::make()
                                ->title('Success')
                                ->body("Telegram chat ID found and updated: {$chatId}")
                                ->success()
                                ->send();
                        } else {
                            Notification::make()
                                ->title('Not Found')
                                ->body('No Telegram chat ID found. Make sure the cleaner has recently messaged the bot with /start or hello.')
                                ->warning()
                                ->send();
                        }
                    })
                    ->requiresConfirmation()
                    ->modalHeading('Fetch Telegram Chat ID')
                    ->modalDescription('This will attempt to find the Telegram chat ID for this cleaner by looking through recent bot messages. The cleaner must have recently sent /start or hello to the bot.')
                    ->modalSubmitActionLabel('Fetch ID'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('verify_emails')
                        ->label('Verify Emails')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(fn ($records) => $records->each->update(['email_verified_at' => now()]))
                        ->requiresConfirmation(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordAction('edit');
    }

    public static function getRelations(): array
    {
        return [
            UserResource\RelationManagers\BookingsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
    
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}
