<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CityResource\Pages;
use App\Filament\Resources\CityResource\RelationManagers;
use App\Models\City;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CityResource extends Resource
{
    protected static ?string $model = City::class;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';
    
    protected static ?string $navigationGroup = 'Settings';
    
    protected static ?int $navigationSort = 10;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->label('City Name'),
                            
                        Forms\Components\Select::make('country_code')
                            ->required()
                            ->label('Country')
                            ->options([
                                // Western Europe
                                'DE' => '🇩🇪 Germany',
                                'FR' => '🇫🇷 France',
                                'ES' => '🇪🇸 Spain',
                                'IT' => '🇮🇹 Italy',
                                'GB' => '🇬🇧 United Kingdom',
                                'NL' => '🇳🇱 Netherlands',
                                'BE' => '🇧🇪 Belgium',
                                'CH' => '🇨🇭 Switzerland',
                                'AT' => '🇦🇹 Austria',
                                'IE' => '🇮🇪 Ireland',
                                'PT' => '🇵🇹 Portugal',
                                'LU' => '🇱🇺 Luxembourg',
                                
                                // Northern Europe
                                'SE' => '🇸🇪 Sweden',
                                'NO' => '🇳🇴 Norway',
                                'DK' => '🇩🇰 Denmark',
                                'FI' => '🇫🇮 Finland',
                                'IS' => '🇮🇸 Iceland',
                                
                                // Eastern Europe
                                'PL' => '🇵🇱 Poland',
                                'CZ' => '🇨🇿 Czech Republic',
                                'HU' => '🇭🇺 Hungary',
                                'SK' => '🇸🇰 Slovakia',
                                'RO' => '🇷🇴 Romania',
                                'BG' => '🇧🇬 Bulgaria',
                                'HR' => '🇭🇷 Croatia',
                                'SI' => '🇸🇮 Slovenia',
                                'EE' => '🇪🇪 Estonia',
                                'LV' => '🇱🇻 Latvia',
                                'LT' => '🇱🇹 Lithuania',
                                
                                // Southern Europe
                                'GR' => '🇬🇷 Greece',
                                'CY' => '🇨🇾 Cyprus',
                                'MT' => '🇲🇹 Malta',
                                
                                // Southeastern Europe
                                'RS' => '🇷🇸 Serbia',
                                'BA' => '🇧🇦 Bosnia and Herzegovina',
                                'ME' => '🇲🇪 Montenegro',
                                'MK' => '🇲🇰 North Macedonia',
                                'AL' => '🇦🇱 Albania',
                                'XK' => '🇽🇰 Kosovo',
                                
                                // Other European countries
                                'UA' => '🇺🇦 Ukraine',
                                'BY' => '🇧🇾 Belarus',
                                'MD' => '🇲🇩 Moldova',
                                'RU' => '🇷🇺 Russia',
                                'TR' => '🇹🇷 Turkey',
                                'GE' => '🇬🇪 Georgia',
                                'AM' => '🇦🇲 Armenia',
                                'AZ' => '🇦🇿 Azerbaijan',
                                'AD' => '🇦🇩 Andorra',
                                'MC' => '🇲🇨 Monaco',
                                'SM' => '🇸🇲 San Marino',
                                'VA' => '🇻🇦 Vatican City',
                                'LI' => '🇱🇮 Liechtenstein',
                            ])
                            ->searchable(),
                            
                        Forms\Components\TextInput::make('sort_order')
                            ->numeric()
                            ->default(0)
                            ->label('Sort Order')
                            ->helperText('Lower numbers appear first'),
                            
                        Forms\Components\Toggle::make('is_active')
                            ->default(true)
                            ->label('Active')
                            ->helperText('Only active cities appear in the booking form'),
                    ])->columns(2),
                    
                Forms\Components\Section::make('Service Pricing')
                    ->description('Set hourly rates for different service types in this city')
                    ->schema([
                        Forms\Components\TextInput::make('basic_cleaning_price_per_hour')
                            ->label('Basic Cleaning (per hour)')
                            ->numeric()
                            ->prefix('$')
                            ->default(30.00)
                            ->required()
                            ->minValue(10)
                            ->maxValue(200)
                            ->step(0.01)
                            ->helperText('Regular maintenance cleaning rate'),
                            
                        Forms\Components\TextInput::make('deep_cleaning_price_per_hour')
                            ->label('Deep Cleaning (per hour)')
                            ->numeric()
                            ->prefix('$')
                            ->default(45.00)
                            ->required()
                            ->minValue(15)
                            ->maxValue(300)
                            ->step(0.01)
                            ->helperText('Thorough cleaning of all areas'),
                            
                        Forms\Components\Select::make('currency')
                            ->label('Currency')
                            ->options([
                                'USD' => 'USD - US Dollar',
                                'EUR' => 'EUR - Euro',
                                'GBP' => 'GBP - British Pound',
                            ])
                            ->default('USD')
                            ->required()
                            ->helperText('Currency for all prices in this city'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('display_name')
                    ->label('City')
                    ->searchable(['name'])
                    ->sortable('name'),
                    
                Tables\Columns\TextColumn::make('country_code')
                    ->label('Country Code')
                    ->badge(),
                    
                Tables\Columns\TextColumn::make('bookings_count')
                    ->counts('bookings')
                    ->label('Total Bookings'),
                    
                Tables\Columns\TextColumn::make('assigned_cleaners_count')
                    ->counts('assignedCleaners')
                    ->label('Cleaners Assigned')
                    ->badge()
                    ->color(fn ($state): string => $state > 0 ? 'success' : 'danger'),
                    
                Tables\Columns\TextColumn::make('basic_cleaning_price_per_hour')
                    ->label('Basic Price')
                    ->money('USD')
                    ->toggleable(),
                    
                Tables\Columns\TextColumn::make('deep_cleaning_price_per_hour')
                    ->label('Deep Price')
                    ->money('USD')
                    ->toggleable(),
                    
                Tables\Columns\TextColumn::make('sort_order')
                    ->sortable(),
                    
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Active'),
                    
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('country_code')
                    ->label('Country')
                    ->options([
                        'DE' => '🇩🇪 Germany',
                        'FR' => '🇫🇷 France',
                        'ES' => '🇪🇸 Spain',
                        'IT' => '🇮🇹 Italy',
                        'GB' => '🇬🇧 United Kingdom',
                        'NL' => '🇳🇱 Netherlands',
                        'PL' => '🇵🇱 Poland',
                        'SE' => '🇸🇪 Sweden',
                        'NO' => '🇳🇴 Norway',
                        'CH' => '🇨🇭 Switzerland',
                    ]),
                    
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->after(function ($record) {
                        // Clear pricing cache when city is updated
                        \App\Http\Controllers\Api\CityPricingController::clearPricingCache($record->id);
                        \Illuminate\Support\Facades\Cache::forget('cities_active');
                        \Illuminate\Support\Facades\Cache::forget('cities_availability');
                    }),
                Tables\Actions\DeleteAction::make()
                    ->after(function () {
                        // Clear cache after deleting a city
                        \Illuminate\Support\Facades\Cache::forget('cities_active');
                        \Illuminate\Support\Facades\Cache::forget('cities_availability');
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->after(function () {
                            // Clear cache after bulk deleting cities
                            \Illuminate\Support\Facades\Cache::forget('cities_active');
                            \Illuminate\Support\Facades\Cache::forget('cities_availability');
                        }),
                ]),
            ])
            ->defaultSort('sort_order', 'asc')
            ->reorderable('sort_order');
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
            'index' => Pages\ListCities::route('/'),
            'create' => Pages\CreateCity::route('/create'),
            'edit' => Pages\EditCity::route('/{record}/edit'),
        ];
    }
}
