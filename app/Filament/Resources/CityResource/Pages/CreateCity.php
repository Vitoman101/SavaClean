<?php

namespace App\Filament\Resources\CityResource\Pages;

use App\Filament\Resources\CityResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Cache;

class CreateCity extends CreateRecord
{
    protected static string $resource = CityResource::class;

    protected function afterCreate(): void
    {
        // Clear the cities cache after creating a new city
        Cache::forget('cities_active'); // This is the correct cache key!
        Cache::forget('cities_availability'); // Also clear availability cache
    }
}
