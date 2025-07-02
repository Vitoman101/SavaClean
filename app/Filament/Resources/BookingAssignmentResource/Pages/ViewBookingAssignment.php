<?php

namespace App\Filament\Resources\BookingAssignmentResource\Pages;

use App\Filament\Resources\BookingAssignmentResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewBookingAssignment extends ViewRecord
{
    protected static string $resource = BookingAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}