<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class City extends Model
{
    protected $fillable = [
        'name',
        'country_code',
        'is_active',
        'sort_order',
        'basic_cleaning_price_per_hour',
        'deep_cleaning_price_per_hour',
        'currency',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'basic_cleaning_price_per_hour' => 'decimal:2',
        'deep_cleaning_price_per_hour' => 'decimal:2',
    ];

    /**
     * Get the bookings for the city.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get the cleaners assigned to the city.
     */
    public function assignedCleaners(): HasMany
    {
        return $this->hasMany(User::class)->where('role', 'cleaner');
    }

    /**
     * Get the country flag emoji based on country code
     */
    public function getFlagAttribute(): string
    {
        $countryCode = strtoupper($this->country_code);
        $flag = '';
        
        // Convert country code to flag emoji
        foreach (str_split($countryCode) as $char) {
            $flag .= mb_chr(0x1F1E6 - ord('A') + ord($char));
        }
        
        return $flag;
    }

    /**
     * Get formatted display name with flag
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->flag . ' ' . $this->name;
    }

    /**
     * Scope to get only active cities
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to order by sort order and name
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Get pricing for a specific service type
     */
    public function getPriceForService(string $serviceType): float
    {
        return match($serviceType) {
            'basic' => $this->basic_cleaning_price_per_hour,
            'deep' => $this->deep_cleaning_price_per_hour,
            default => $this->basic_cleaning_price_per_hour,
        };
    }

    /**
     * Get all service pricing for this city
     */
    public function getServicePricing(): array
    {
        return [
            'basic' => [
                'name' => 'Basic Cleaning',
                'price' => $this->basic_cleaning_price_per_hour,
                'icon' => '🧹'
            ],
            'deep' => [
                'name' => 'Deep Cleaning',
                'price' => $this->deep_cleaning_price_per_hour,
                'icon' => '✨'
            ],
        ];
    }
}
