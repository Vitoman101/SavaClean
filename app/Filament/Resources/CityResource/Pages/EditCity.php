<?php

namespace App\Filament\Resources\CityResource\Pages;

use App\Filament\Resources\CityResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Cache;

class EditCity extends EditRecord
{
    protected static string $resource = CityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->after(function () {
                    // Clear cache after deleting a city
                    Cache::forget('cities_active');
                    Cache::forget('cities_availability');
                }),
        ];
    }

    protected function afterSave(): void
    {
        // Clear the cities cache after editing a city
        Cache::forget('cities_active');
        Cache::forget('cities_availability');
    }
}
