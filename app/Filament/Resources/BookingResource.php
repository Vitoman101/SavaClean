<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BookingResource\Pages;
use App\Models\Booking;
use App\Models\BookingAssignment;
use App\Models\User;
use App\Services\TelegramNotificationService;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Notifications\Notification;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationGroup = 'Business Management';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Customer Information')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->label('Customer')
                            ->relationship('user', 'first_name')
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->first_name . ' ' . $record->last_name . ' (' . $record->email . ')')
                            ->searchable(['first_name', 'last_name', 'email'])
                            ->required()
                            ->createOptionForm([
                                Forms\Components\TextInput::make('first_name')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('last_name')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('email')
                                    ->email()
                                    ->required()
                                    ->unique()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('phone')
                                    ->tel()
                                    ->maxLength(255),
                                Forms\Components\Select::make('role')
                                    ->options([
                                        'client' => 'Client',
                                        'cleaner' => 'Cleaner',
                                    ])
                                    ->default('client')
                                    ->required(),
                            ])
                            ->columnSpan(2),
                        Forms\Components\Select::make('city_id')
                            ->label('City')
                            ->relationship('city', 'name')
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->display_name)
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('phone')
                            ->tel()
                            ->required()
                            ->maxLength(255),
                    ])->columns(3),
                    
                Forms\Components\Section::make('Service Details')
                    ->schema([
                        Forms\Components\Select::make('service_type')
                            ->required()
                            ->options([
                                'basic' => 'Basic Cleaning',
                                'deep' => 'Deep Cleaning',
                                'moveinout' => 'Move In/Out Cleaning',
                            ]),
                        Forms\Components\DatePicker::make('date')
                            ->required(),
                        Forms\Components\TimePicker::make('time')
                            ->required(),
                        Forms\Components\TextInput::make('hours')
                            ->numeric()
                            ->required()
                            ->label('Duration (hours)'),
                    ])->columns(2),
                    
                Forms\Components\Section::make('Location')
                    ->schema([
                        Forms\Components\TextInput::make('address')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ]),
                    
                Forms\Components\Section::make('Pricing & Status')
                    ->schema([
                        Forms\Components\TextInput::make('price_per_hour')
                            ->numeric()
                            ->prefix('$')
                            ->required()
                            ->label('Price per Hour'),
                        Forms\Components\TextInput::make('total_price')
                            ->numeric()
                            ->prefix('$')
                            ->required(),
                        Forms\Components\Select::make('cleaner_id')
                            ->label('Assigned Cleaner')
                            ->relationship('cleaner', 'first_name')
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->first_name . ' ' . $record->last_name)
                            ->searchable(['first_name', 'last_name'])
                            ->preload()
                            ->reactive()
                            ->options(function ($record) {
                                if (!$record || !$record->exists) {
                                    return \App\Models\User::where('role', 'cleaner')
                                        ->get()
                                        ->mapWithKeys(fn ($cleaner) => [$cleaner->id => $cleaner->name]);
                                }
                                return static::getCleanerOptionsWithAvailability($record);
                            })
                            ->afterStateUpdated(function ($state, $old, Forms\Set $set, $record) {
                                if ($state && $state !== $old && $record && $record->exists) {
                                    static::handleManualCleanerAssignment($record, $state);
                                }
                            }),
                        Forms\Components\Select::make('status')
                            ->required()
                            ->options([
                                'pending' => 'Pending',
                                'pending_assignment' => 'Finding Cleaner',
                                'assigned' => 'Cleaner Assigned',
                                'confirmed' => 'Confirmed',
                                'in_progress' => 'In Progress',
                                'completed' => 'Completed',
                                'cancelled' => 'Cancelled',
                            ])
                            ->default('pending'),
                        Forms\Components\Toggle::make('terms_accepted')
                            ->label('Terms Accepted')
                            ->default(true),
                        Forms\Components\Textarea::make('instructions')
                            ->maxLength(1000)
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Customer (User)')
                    ->searchable()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('city.display_name')
                    ->label('City')
                    ->searchable(['cities.name'])
                    ->sortable('city_id'),
                    
                Tables\Columns\TextColumn::make('name')
                    ->label('Booking Name')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('service_type')
                    ->label('Service')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'basic' => 'gray',
                        'deep' => 'info',
                        'moveinout' => 'warning',
                        default => 'gray',
                    }),
                    
                Tables\Columns\TextColumn::make('date')
                    ->date()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('time'),
                
                Tables\Columns\TextColumn::make('cleaner.name')
                    ->label('Cleaner')
                    ->searchable()
                    ->sortable()
                    ->placeholder('Not assigned'),
                    
                Tables\Columns\TextColumn::make('total_price')
                    ->money('USD')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'pending_assignment' => 'gray',
                        'assigned' => 'info',
                        'confirmed' => 'success',
                        'in_progress' => 'primary',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
                    
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('city_id')
                    ->label('City')
                    ->relationship('city', 'name')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->display_name)
                    ->preload(),
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'pending_assignment' => 'Finding Cleaner',
                        'assigned' => 'Cleaner Assigned',
                        'confirmed' => 'Confirmed',
                        'in_progress' => 'In Progress',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ]),
                Tables\Filters\SelectFilter::make('service_type')
                    ->options([
                        'basic' => 'Basic Cleaning',
                        'deep' => 'Deep Cleaning',
                        'moveinout' => 'Move In/Out Cleaning',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('assign_cleaner')
                    ->label('Assign Cleaner')
                    ->icon('heroicon-o-user-plus')
                    ->visible(fn ($record) => in_array($record->status, ['pending', 'pending_assignment']))
                    ->form(function ($record) {
                        return [
                            Forms\Components\Select::make('cleaner_id')
                                ->label('Select Cleaner')
                                ->options(static::getCleanerOptionsWithAvailability($record))
                                ->required()
                        ];
                    })
                    ->action(function ($record, array $data) {
                        static::handleManualCleanerAssignment($record, $data['cleaner_id']);
                    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordAction('edit');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBookings::route('/'),
            'create' => Pages\CreateBooking::route('/create'),
            'edit' => Pages\EditBooking::route('/{record}/edit'),
        ];
    }
    
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'pending')->count();
    }

    /**
     * Handle manual cleaner assignment through Filament
     */
    protected static function handleManualCleanerAssignment(Booking $booking, int $cleanerId): void
    {
        try {
            // Check if this cleaner already rejected this booking
            if ($booking->hasCleanerRejected($cleanerId)) {
                Notification::make()
                    ->title('Assignment Not Allowed')
                    ->body('This cleaner has already rejected this booking. They will still receive the notification, but consider choosing a different cleaner.')
                    ->warning()
                    ->send();
            }

            // Cancel any existing pending assignments
            BookingAssignment::where('booking_id', $booking->id)
                ->where('status', 'pending')
                ->update(['status' => 'cancelled']);

            // Create new assignment
            $assignment = BookingAssignment::create([
                'booking_id' => $booking->id,
                'cleaner_id' => $cleanerId,
                'status' => 'pending',
                'assigned_at' => now(),
            ]);

            // Update booking status
            $booking->update([
                'status' => 'assigned',
                'assignment_attempts' => $booking->assignment_attempts + 1,
            ]);

            // Send Telegram notification
            try {
                $telegramService = new TelegramNotificationService();
                $telegramService->sendAssignmentNotification($assignment);
                
                Notification::make()
                    ->title('Cleaner Assigned Successfully')
                    ->body('Notification sent to cleaner via Telegram')
                    ->success()
                    ->send();
            } catch (\Exception $e) {
                Notification::make()
                    ->title('Assignment Created')
                    ->body('But failed to send Telegram notification: ' . $e->getMessage())
                    ->warning()
                    ->send();
            }

        } catch (\Exception $e) {
            Notification::make()
                ->title('Assignment Failed')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    /**
     * Get cleaner options with availability indicators
     */
    protected static function getCleanerOptionsWithAvailability(Booking $booking): array
    {
        $bookingDate = $booking->date instanceof Carbon ? $booking->date : Carbon::parse($booking->date);
        $bookingTime = Carbon::parse($booking->time);
        $dayOfWeek = strtolower($bookingDate->format('l'));

        $allCleaners = User::where('role', 'cleaner')->get();
        $options = [];

        foreach ($allCleaners as $cleaner) {
            $status = static::getCleanerAvailabilityStatus($cleaner, $booking, $bookingDate, $bookingTime, $dayOfWeek);
            $label = static::formatCleanerLabel($cleaner, $status);
            // Use cleaner ID as key to ensure each cleaner appears only once
            $options[$cleaner->id] = $label;
        }

        // Sort so available cleaners appear first
        uasort($options, function ($a, $b) {
            $aAvailable = str_starts_with($a, '✅');
            $bAvailable = str_starts_with($b, '✅');
            
            if ($aAvailable && !$bAvailable) return -1;
            if (!$aAvailable && $bAvailable) return 1;
            return 0;
        });

        return $options;
    }

    /**
     * Get cleaner availability status
     */
    protected static function getCleanerAvailabilityStatus(User $cleaner, Booking $booking, Carbon $bookingDate, Carbon $bookingTime, string $dayOfWeek): string
    {
        // Priority 1: Check if cleaner already rejected this booking (highest priority)
        if ($booking->hasCleanerRejected($cleaner->id)) {
            return 'rejected';
        }

        // Priority 2: Check if cleaner has availability set for this day
        $availability = $cleaner->cleanerAvailabilities()
            ->where('day_of_week', $dayOfWeek)
            ->where('is_available', true)
            ->first();

        if (!$availability) {
            return 'no_availability';
        }

        // Priority 3: Check if booking time fits within availability
        $bookingEndTime = $bookingTime->copy()->addHours($booking->hours ?? 2);
        $availableFrom = Carbon::parse($availability->from_time);
        $availableTo = Carbon::parse($availability->to_time);

        // Check if booking starts before availability window
        if ($bookingTime->lt($availableFrom)) {
            return 'time_conflict';
        }
        
        // Handle midnight spanning jobs
        if ($bookingEndTime->format('H:i:s') >= $bookingTime->format('H:i:s')) {
            // Normal job (doesn't span midnight)
            if ($bookingEndTime->gt($availableTo)) {
                return 'time_conflict';
            }
        } else {
            // Job spans midnight - cleaner must work until at least 23:59:59
            if ($availableTo->format('H:i:s') < '23:59:59') {
                return 'time_conflict';
            }
        }

        // Priority 4: Check for conflicting bookings with smart 1-hour buffer
        $conflictingBooking = $cleaner->assignedBookings()
            ->where('date', $bookingDate->format('Y-m-d'))
            ->where('status', '!=', 'cancelled')
            ->where('status', '!=', 'completed')
            ->where('id', '!=', $booking->id) // Exclude current booking
            ->where(function ($query) use ($bookingTime, $bookingEndTime, $dayOfWeek) {
                // Smart buffer logic: only apply buffer if existing job doesn't end at availability cutoff
                $query->where(function ($subQuery) use ($bookingTime, $bookingEndTime, $dayOfWeek) {
                    // Case 1: Direct time overlap (no buffer needed)
                    $subQuery->where(function ($directOverlap) use ($bookingTime, $bookingEndTime) {
                        $directOverlap->whereRaw('time < ?', [$bookingEndTime->format('H:i:s')])
                                   ->whereRaw('ADDTIME(time, SEC_TO_TIME(hours * 3600)) > ?', [$bookingTime->format('H:i:s')]);
                    })
                    // Case 2: Buffer conflicts, but only if existing job doesn't end at availability cutoff
                    ->orWhere(function ($bufferConflict) use ($bookingTime, $bookingEndTime, $dayOfWeek) {
                        $bufferConflict->whereRaw('ADDTIME(time, SEC_TO_TIME((hours + 1) * 3600)) > ?', [$bookingTime->format('H:i:s')])
                                      ->whereRaw('time <= ?', [$bookingEndTime->format('H:i:s')])
                                      // Only apply buffer if existing job doesn't end exactly at cleaner's availability end
                                      ->whereRaw('ADDTIME(time, SEC_TO_TIME(hours * 3600)) != (
                                          SELECT to_time 
                                          FROM cleaner_availabilities ca 
                                          WHERE ca.user_id = bookings.cleaner_id 
                                          AND ca.day_of_week = ? 
                                          AND ca.is_available = true 
                                          LIMIT 1
                                      )', [$dayOfWeek]);
                    });
                });
            })
            ->first();

        if ($conflictingBooking) {
            $conflictTime = Carbon::parse($conflictingBooking->time)->format('g:i A');
            $conflictEndTime = Carbon::parse($conflictingBooking->time)->addHours($conflictingBooking->hours ?? 2)->format('g:i A');
            return "busy_$conflictTime-$conflictEndTime";
        }

        // Priority 5: Check for pending assignments (soft lock)
        $hasPendingAssignment = static::hasConflictingPendingAssignment($cleaner->id, $bookingDate, $bookingTime, $booking->hours ?? 2);
        if ($hasPendingAssignment) {
            return 'pending_assignment';
        }

        // Priority 6: Available (lowest priority, default)
        return 'available';
    }

    /**
     * Format cleaner label with status indicator
     */
    protected static function formatCleanerLabel(User $cleaner, string $status): string
    {
        $name = $cleaner->first_name . ' ' . $cleaner->last_name;

        return match ($status) {
            'available' => "✅ $name (Available)",
            'rejected' => "❌ $name (Already rejected)",
            'no_availability' => "⚠️ $name (No availability set)",
            'time_conflict' => "⚠️ $name (Outside available hours)",
            'pending_assignment' => "🕐 $name (Has pending assignment)",
            default => str_starts_with($status, 'busy_') 
                ? "⚠️ $name (Busy " . substr($status, 5) . ")"
                : "⚠️ $name (Unavailable)",
        };
    }

    /**
     * Check if cleaner has conflicting pending assignments for the given time slot
     */
    protected static function hasConflictingPendingAssignment(int $cleanerId, Carbon $bookingDate, Carbon $bookingTime, int $hours): bool
    {
        $bookingEndTime = $bookingTime->copy()->addHours($hours);
        
        return BookingAssignment::where('cleaner_id', $cleanerId)
            ->where('status', 'pending')
            ->whereHas('booking', function ($query) use ($bookingDate, $bookingTime, $bookingEndTime) {
                $query->where('date', $bookingDate->format('Y-m-d'))
                    ->where('status', '!=', 'cancelled')
                    ->where('status', '!=', 'completed')
                    ->where(function ($timeQuery) use ($bookingTime, $bookingEndTime) {
                        // Direct overlap check
                        $timeQuery->where(function ($directOverlap) use ($bookingTime, $bookingEndTime) {
                            $directOverlap->whereRaw('time < ?', [$bookingEndTime->format('H:i:s')])
                                         ->whereRaw('ADDTIME(time, SEC_TO_TIME(hours * 3600)) > ?', [$bookingTime->format('H:i:s')]);
                        })
                        // Buffer overlap check
                        ->orWhere(function ($bufferOverlap) use ($bookingTime, $bookingEndTime) {
                            $bufferOverlap->whereRaw('ADDTIME(time, SEC_TO_TIME((hours + 1) * 3600)) > ?', [$bookingTime->format('H:i:s')])
                                         ->whereRaw('time <= ?', [$bookingEndTime->format('H:i:s')]);
                        });
                    });
            })
            ->exists();
    }
}
