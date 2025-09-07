<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CommissionRecord extends Model
{
    protected $fillable = [
        'booking_id',
        'cleaner_id',
        'total_amount',
        'platform_commission',
        'cleaner_earnings',
        'commission_rate',
        'currency',
        'status',
        'processed_at',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'platform_commission' => 'decimal:2',
        'cleaner_earnings' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'processed_at' => 'datetime',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function cleaner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cleaner_id');
    }

    public function invoiceLineItems(): HasMany
    {
        return $this->hasMany(InvoiceLineItem::class);
    }

    public static function createFromBooking(Booking $booking): self
    {
        $commissionRate = 20.00;
        $totalAmount = $booking->total_price;
        $platformCommission = $totalAmount * ($commissionRate / 100);
        $cleanerEarnings = $totalAmount - $platformCommission;
        $currency = $booking->city ? $booking->city->currency : 'USD';

        return self::create([
            'booking_id' => $booking->id,
            'cleaner_id' => $booking->cleaner_id,
            'total_amount' => $totalAmount,
            'platform_commission' => $platformCommission,
            'cleaner_earnings' => $cleanerEarnings,
            'commission_rate' => $commissionRate,
            'currency' => $currency,
            'status' => 'pending',
        ]);
    }
}
