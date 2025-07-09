<?php

namespace App\Filament\Resources\CommissionRecordResource\Pages;

use App\Filament\Resources\CommissionRecordResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCommissionRecord extends EditRecord
{
    protected static string $resource = CommissionRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
