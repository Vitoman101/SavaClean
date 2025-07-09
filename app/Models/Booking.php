<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    /**
     * Default attribute values
     */
    protected $attributes = [
        'assignment_attempts' => 0,
        'max_assignment_attempts' => 3,
        'rejected_cleaner_ids' => '[]',
    ];

    protected $fillable = [
        'user_id',
        'city_id',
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
        'rejected_cleaner_ids',
        'assignment_attempts',
        'max_assignment_attempts',
    ];

    protected $casts = [
        'date' => 'date',
        'price_per_hour' => 'decimal:2',
        'total_price' => 'decimal:2',
        'terms_accepted' => 'boolean',
        'rejected_cleaner_ids' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cleaner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cleaner_id');
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(BookingAssignment::class);
    }

    public function currentAssignment(): HasOne
    {
        return $this->hasOne(BookingAssignment::class)->where('status', 'accepted')->latest();
    }

    public function pendingAssignment(): HasOne
    {
        return $this->hasOne(BookingAssignment::class)->where('status', 'pending')->latest();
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
            'pending_assignment' => 'Finding Cleaner',
            'assigned' => 'Cleaner Assigned',
            'confirmed' => 'Confirmed',
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            default => 'Unknown'
        };
    }

    /**
     * Check if cleaner has already rejected this booking
     */
    public function hasCleanerRejected(int $cleanerId): bool
    {
        $rejectedIds = $this->rejected_cleaner_ids ?? [];
        return in_array($cleanerId, $rejectedIds);
    }

    /**
     * Add cleaner to rejection list
     */
    public function addRejectedCleaner(int $cleanerId): void
    {
        $rejectedIds = $this->rejected_cleaner_ids ?? [];
        if (!in_array($cleanerId, $rejectedIds)) {
            $rejectedIds[] = $cleanerId;
            $this->update(['rejected_cleaner_ids' => $rejectedIds]);
        }
    }

    /**
     * Check if max assignment attempts reached
     */
    public function hasReachedMaxAttempts(): bool
    {
        return $this->assignment_attempts >= $this->max_assignment_attempts;
    }

    /**
     * Increment assignment attempts
     */
    public function incrementAssignmentAttempts(): void
    {
        $this->increment('assignment_attempts');
    }

    public function commissionRecord(): HasOne
    {
        return $this->hasOne(CommissionRecord::class);
    }
}