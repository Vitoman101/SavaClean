<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'cleaner_id',
        'address',
        'date',
        'time',
        'hours',
        'service_type',
        'price_per_hour',
        'total_price',
        'name',
        'phone',
        'email',
        'instructions',
        'status',
        'terms_accepted',
    ];

    protected $casts = [
        'date' => 'date',
        'price_per_hour' => 'decimal:2',
        'total_price' => 'decimal:2',
        'terms_accepted' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cleaner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cleaner_id');
    }

    public function getServiceTypeNameAttribute(): string
    {
        return match($this->service_type) {
            'basic' => 'Basic Cleaning',
            'deep' => 'Deep Cleaning',
            'moveinout' => 'Move-in/Move-out',
            default => 'Unknown Service'
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'Pending',
            'confirmed' => 'Confirmed',
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            default => 'Unknown'
        };
    }
}