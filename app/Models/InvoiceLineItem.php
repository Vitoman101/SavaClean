<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceLineItem extends Model
{
    protected $fillable = [
        'monthly_invoice_id',
        'booking_id',
        'commission_record_id',
        'service_type',
        'service_date',
        'amount',
        'commission_amount',
        'cleaner_earnings',
    ];

    protected $casts = [
        'service_date' => 'date',
        'amount' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'cleaner_earnings' => 'decimal:2',
    ];

    public function monthlyInvoice(): BelongsTo
    {
        return $this->belongsTo(MonthlyInvoice::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function commissionRecord(): BelongsTo
    {
        return $this->belongsTo(CommissionRecord::class);
    }

    public function getServiceTypeDisplayAttribute(): string
    {
        return match($this->service_type) {
            'basic' => 'Basic Cleaning',
            'deep' => 'Deep Cleaning',
            'moveinout' => 'Move-in/Move-out Cleaning',
            default => ucfirst($this->service_type)
        };
    }
}
