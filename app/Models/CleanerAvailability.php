<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CleanerAvailability extends Model
{
    protected $fillable = [
        'user_id',
        'day_of_week',
        'from_time',
        'to_time',
        'is_available',
    ];

    protected $casts = [
        'from_time' => 'datetime:H:i',
        'to_time' => 'datetime:H:i',
        'is_available' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
