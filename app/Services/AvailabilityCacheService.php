<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AvailabilityCacheService
{
    /**
     * Cache duration for availability data (5 minutes)
     */
    private const CACHE_TTL = 300;

    /**
     * Get cached cleaner availability for a specific date/time
     */
    public function getCleanerAvailability(string $date, int $hours): array
    {
        $cacheKey = "cleaner_availability_{$date}_{$hours}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($date, $hours) {
            return $this->calculateCleanerAvailability($date, $hours);
        });
    }

    /**
     * Get cached time slot availability for booking form
     */
    public function getTimeSlotAvailability(string $date, int $hours): array
    {
        $cacheKey = "time_slot_availability_{$date}_{$hours}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($date, $hours) {
            return $this->calculateTimeSlotAvailability($date, $hours);
        });
    }

    /**
     * Get cached list of available cleaners for assignment
     */
    public function getAvailableCleaners(string $date, string $time, int $hours): array
    {
        $cacheKey = "available_cleaners_{$date}_{$time}_{$hours}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($date, $time, $hours) {
            return $this->calculateAvailableCleaners($date, $time, $hours);
        });
    }

    /**
     * Invalidate availability cache for a specific date
     */
    public function invalidateAvailabilityCache(string $date): void
    {
        // Remove all cached availability data for this date
        $patterns = [
            "cleaner_availability_{$date}_*",
            "time_slot_availability_{$date}_*",
            "available_cleaners_{$date}_*",
        ];

        foreach ($patterns as $pattern) {
            // Get all cache keys matching pattern
            $keys = Cache::getRedis()->keys($pattern);
            if (!empty($keys)) {
                Cache::getRedis()->del($keys);
            }
        }
    }

    /**
     * Invalidate all cleaner-related cache
     */
    public function invalidateAllCleanerCache(): void
    {
        $patterns = [
            'cleaner_availability_*',
            'time_slot_availability_*',
            'available_cleaners_*',
            'cities_active',
            'service_types',
        ];

        foreach ($patterns as $pattern) {
            $keys = Cache::getRedis()->keys($pattern);
            if (!empty($keys)) {
                Cache::getRedis()->del($keys);
            }
        }
    }

    /**
     * Calculate cleaner availability (uncached)
     */
    private function calculateCleanerAvailability(string $date, int $hours): array
    {
        $carbonDate = Carbon::parse($date);
        $dayOfWeek = strtolower($carbonDate->format('l'));

        // Get all cleaners with their availability
        $cleaners = User::where('role', 'cleaner')
            ->with(['cleanerAvailabilities' => function ($query) use ($dayOfWeek) {
                $query->where('day_of_week', $dayOfWeek)
                      ->where('is_available', true);
            }])
            ->get();

        $availability = [];

        foreach ($cleaners as $cleaner) {
            $cleanerAvailability = $cleaner->cleanerAvailabilities->first();
            
            if (!$cleanerAvailability) {
                $availability[$cleaner->id] = ['available' => false, 'reason' => 'no_schedule'];
                continue;
            }

            // Check for existing bookings with conflicts
            $hasConflict = $this->hasBookingConflict($cleaner->id, $date, $hours, $dayOfWeek);
            
            $availability[$cleaner->id] = [
                'available' => !$hasConflict,
                'reason' => $hasConflict ? 'booking_conflict' : 'available',
                'availability_window' => [
                    'from' => $cleanerAvailability->from_time,
                    'to' => $cleanerAvailability->to_time,
                ]
            ];
        }

        return $availability;
    }

    /**
     * Calculate time slot availability for booking form
     */
    private function calculateTimeSlotAvailability(string $date, int $hours): array
    {
        $availableTimes = [
            '8:00 AM', '9:00 AM', '10:00 AM', '11:00 AM',
            '12:00 PM', '1:00 PM', '2:00 PM', '3:00 PM',
            '4:00 PM', '5:00 PM'
        ];

        $availability = [];
        $carbonDate = Carbon::parse($date);
        $dayOfWeek = strtolower($carbonDate->format('l'));

        foreach ($availableTimes as $timeSlot) {
            $time = Carbon::parse($timeSlot);
            $endTime = $time->copy()->addHours($hours);

            // Count available cleaners for this time slot
            $availableCleaners = User::where('role', 'cleaner')
                ->whereHas('cleanerAvailabilities', function ($query) use ($dayOfWeek, $time, $endTime) {
                    $query->where('day_of_week', $dayOfWeek)
                        ->where('is_available', true)
                        ->whereTime('from_time', '<=', $time->format('H:i:s'))
                        ->whereTime('to_time', '>=', $endTime->format('H:i:s'));
                })
                ->whereDoesntHave('assignedBookings', function ($query) use ($date, $time, $hours, $dayOfWeek) {
                    $endTime = $time->copy()->addHours($hours);
                    
                    $query->where('date', $date)
                        ->where('status', '!=', 'cancelled')
                        ->where('status', '!=', 'completed')
                        ->where(function ($q) use ($time, $endTime, $dayOfWeek) {
                            // Smart buffer logic: only apply buffer if existing job doesn't end at availability cutoff
                            $q->where(function ($subQuery) use ($time, $endTime, $dayOfWeek) {
                                // Case 1: Direct time overlap (no buffer needed)
                                $subQuery->where(function ($directOverlap) use ($time, $endTime) {
                                    $directOverlap->whereRaw('time < ?', [$endTime->format('H:i:s')])
                                               ->whereRaw('ADDTIME(time, SEC_TO_TIME(hours * 3600)) > ?', [$time->format('H:i:s')]);
                                })
                                // Case 2: Buffer conflicts, but only if existing job doesn't end at availability cutoff
                                ->orWhere(function ($bufferConflict) use ($time, $endTime, $dayOfWeek) {
                                    $bufferConflict->whereRaw('ADDTIME(time, SEC_TO_TIME((hours + 1) * 3600)) > ?', [$time->format('H:i:s')])
                                                  ->whereRaw('time < ?', [$endTime->addHour()->format('H:i:s')])
                                                  // Only apply buffer if existing job doesn't end exactly at cleaner's availability end
                                                  ->whereRaw('ADDTIME(time, SEC_TO_TIME(hours * 3600)) != (
                                                      SELECT to_time 
                                                      FROM cleaner_availabilities ca 
                                                      WHERE ca.user_id = bookings.cleaner_id 
                                                      AND ca.day_of_week = ? 
                                                      AND ca.is_available = true 
                                                      LIMIT 1
                                                  )', [$dayOfWeek]);
                                });
                            });
                        });
                })
                ->count();

            $availability[$timeSlot] = $availableCleaners > 0;
        }

        return $availability;
    }

    /**
     * Calculate available cleaners for assignment
     */
    private function calculateAvailableCleaners(string $date, string $time, int $hours): array
    {
        $carbonDate = Carbon::parse($date);
        $carbonTime = Carbon::parse($time);
        $dayOfWeek = strtolower($carbonDate->format('l'));

        return User::where('role', 'cleaner')
            ->whereHas('cleanerAvailabilities', function ($query) use ($dayOfWeek, $carbonTime, $hours) {
                $endTime = $carbonTime->copy()->addHours($hours);
                $query->where('day_of_week', $dayOfWeek)
                    ->where('is_available', true)
                    ->whereTime('from_time', '<=', $carbonTime->format('H:i:s'))
                    ->whereTime('to_time', '>=', $endTime->format('H:i:s'));
            })
            ->whereDoesntHave('assignedBookings', function ($query) use ($date, $carbonTime, $hours, $dayOfWeek) {
                $endTime = $carbonTime->copy()->addHours($hours);
                
                $query->where('date', $date)
                    ->where('status', '!=', 'cancelled')
                    ->where('status', '!=', 'completed')
                    ->where(function ($q) use ($carbonTime, $endTime, $dayOfWeek) {
                        // Smart buffer logic implementation
                        $q->where(function ($subQuery) use ($carbonTime, $endTime, $dayOfWeek) {
                            $subQuery->where(function ($directOverlap) use ($carbonTime, $endTime) {
                                $directOverlap->whereRaw('time < ?', [$endTime->format('H:i:s')])
                                           ->whereRaw('ADDTIME(time, SEC_TO_TIME(hours * 3600)) > ?', [$carbonTime->format('H:i:s')]);
                            })
                            ->orWhere(function ($bufferConflict) use ($carbonTime, $endTime, $dayOfWeek) {
                                $bufferConflict->whereRaw('ADDTIME(time, SEC_TO_TIME((hours + 1) * 3600)) > ?', [$carbonTime->format('H:i:s')])
                                              ->whereRaw('time < ?', [$endTime->addHour()->format('H:i:s')])
                                              ->whereRaw('ADDTIME(time, SEC_TO_TIME(hours * 3600)) != (
                                                  SELECT to_time 
                                                  FROM cleaner_availabilities ca 
                                                  WHERE ca.user_id = bookings.cleaner_id 
                                                  AND ca.day_of_week = ? 
                                                  AND ca.is_available = true 
                                                  LIMIT 1
                                              )', [$dayOfWeek]);
                            });
                        });
                    });
            })
            ->orderBy('last_assigned_at', 'asc')
            ->get()
            ->toArray();
    }

    /**
     * Check if cleaner has booking conflicts
     */
    private function hasBookingConflict(int $cleanerId, string $date, int $hours, string $dayOfWeek): bool
    {
        // This is a simplified version - you'd implement the full smart buffer logic here
        $conflictCount = DB::table('bookings')
            ->where('cleaner_id', $cleanerId)
            ->where('date', $date)
            ->whereNotIn('status', ['cancelled', 'completed'])
            ->count();

        return $conflictCount > 0;
    }

    /**
     * Cache static data like cities and service types
     */
    public function getCachedCities(): array
    {
        return Cache::remember('cities_active', 3600, function () { // 1 hour cache
            return \App\Models\City::active()
                ->ordered()
                ->get(['id', 'name', 'country_code'])
                ->map(function ($city) {
                    return [
                        'id' => $city->id,
                        'name' => $city->name,
                        'country_code' => $city->country_code,
                        'flag' => $city->flag,
                        'display_name' => $city->display_name,
                    ];
                })
                ->toArray();
        });
    }

    /**
     * Cache service types
     */
    public function getCachedServiceTypes(): array
    {
        return Cache::remember('service_types', 3600, function () { // 1 hour cache
            return [
                'basic' => ['name' => 'Basic Cleaning', 'price' => 30, 'icon' => '🧹'],
                'deep' => ['name' => 'Deep Cleaning', 'price' => 45, 'icon' => '✨'],
                'moveinout' => ['name' => 'Move-in/Move-out', 'price' => 50, 'icon' => '📦'],
            ];
        });
    }
}