<?php

namespace App\Filament\Resources\MonthlyInvoiceResource\Pages;

use App\Filament\Resources\MonthlyInvoiceResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateMonthlyInvoice extends CreateRecord
{
    protected static string $resource = MonthlyInvoiceResource::class;
}
