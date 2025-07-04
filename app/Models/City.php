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
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the bookings for the city.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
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
}
