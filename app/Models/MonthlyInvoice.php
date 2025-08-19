<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\URL;

class MonthlyInvoice extends Model
{
    protected $fillable = [
        'cleaner_id',
        'invoice_number',
        'month',
        'year',
        'total_earnings',
        'total_commission',
        'total_jobs',
        'currency',
        'status',
        'generated_at',
        'sent_at',
        'viewed_at',
        'paid_at',
    ];

    protected $casts = [
        'total_earnings' => 'decimal:2',
        'total_commission' => 'decimal:2',
        'generated_at' => 'datetime',
        'sent_at' => 'datetime',
        'viewed_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function cleaner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cleaner_id');
    }

    public function lineItems(): HasMany
    {
        return $this->hasMany(InvoiceLineItem::class);
    }

    public function getSignedUrlAttribute(): string
    {
        return URL::temporarySignedRoute(
            'invoice.view',
            now()->addDays(30),
            ['invoice' => $this->id]
        );
    }

    public function getMonthNameAttribute(): string
    {
        return date('F', mktime(0, 0, 0, $this->month, 1));
    }

    public function getPeriodAttribute(): string
    {
        return $this->month_name . ' ' . $this->year;
    }

    public function markAsViewed(): void
    {
        if ($this->status !== 'viewed' && $this->status !== 'paid') {
            $this->update([
                'viewed_at' => $this->viewed_at ?? now(),
                'status' => 'viewed'
            ]);
        }
    }

    public function formatPrice($amount): string
    {
        $currencySymbols = [
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£'
        ];
        
        $symbol = $currencySymbols[$this->currency] ?? $this->currency;
        return $symbol . number_format($amount, 2);
    }
}
