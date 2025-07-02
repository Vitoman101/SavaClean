<?php

namespace App\Filament\Resources\BookingAssignmentResource\Pages;

use App\Filament\Resources\BookingAssignmentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBookingAssignments extends ListRecords
{
    protected static string $resource = BookingAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
