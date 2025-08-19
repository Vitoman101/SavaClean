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
    public function getTimeSlotAvailability(string $date, int $hours, ?int $cityId = null): array
    {
        $cacheKey = $cityId ? "time_slot_availability_{$date}_{$hours}_{$cityId}" : "time_slot_availability_{$date}_{$hours}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($date, $hours, $cityId) {
            return $this->calculateTimeSlotAvailability($date, $hours, $cityId);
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
        // Generate all possible cache keys for this date and remove them
        $hoursOptions = [2, 3, 4, 5]; // Supported hours in the app
        
        foreach ($hoursOptions as $hours) {
            // Remove time slot availability cache
            $timeSlotKey = "time_slot_availability_{$date}_{$hours}";
            Cache::forget($timeSlotKey);
            
            // Remove cleaner availability cache
            $cleanerKey = "cleaner_availability_{$date}_{$hours}";
            Cache::forget($cleanerKey);
            
            // Remove available cleaners cache for all possible times
            $times = ['8:00 AM', '9:00 AM', '10:00 AM', '11:00 AM', '12:00 PM', '1:00 PM', '2:00 PM', '3:00 PM', '4:00 PM', '5:00 PM', '6:00 PM', '7:00 PM', '8:00 PM'];
            foreach ($times as $time) {
                $availableKey = "available_cleaners_{$date}_{$time}_{$hours}";
                Cache::forget($availableKey);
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
    private function calculateTimeSlotAvailability(string $date, int $hours, ?int $cityId = null): array
    {
        $availableTimes = [
            '8:00 AM', '9:00 AM', '10:00 AM', '11:00 AM',
            '12:00 PM', '1:00 PM', '2:00 PM', '3:00 PM',
            '4:00 PM', '5:00 PM', '6:00 PM', '7:00 PM',
            '8:00 PM'
        ];

        $availability = [];
        $carbonDate = Carbon::parse($date);
        $dayOfWeek = strtolower($carbonDate->format('l'));

        foreach ($availableTimes as $timeSlot) {
            $time = Carbon::parse($timeSlot);
            $endTime = $time->copy()->addHours($hours);

            // Count available cleaners for this time slot (with city filtering)
            $availableCleaners = User::where('role', 'cleaner')
                ->when($cityId, function ($query) use ($cityId) {
                    $query->where('city_id', $cityId)->whereNotNull('city_id');
                })
                ->whereHas('cleanerAvailabilities', function ($query) use ($dayOfWeek, $time, $endTime) {
                    $query->where('day_of_week', $dayOfWeek)
                        ->where('is_available', true)
                        ->whereTime('from_time', '<=', $time->format('H:i:s'));
                        
                    // Handle jobs that don't span midnight (end time is after start time)
                    if ($endTime->format('H:i:s') >= $time->format('H:i:s')) {
                        $query->whereTime('to_time', '>=', $endTime->format('H:i:s'));
                    } else {
                        // Job spans midnight - cleaner must work until at least midnight (23:59:59)
                        $query->whereTime('to_time', '>=', '23:59:59');
                    }
                })
                ->where(function ($cleanerQuery) use ($date, $time, $hours, $dayOfWeek) {
                    $endTime = $time->copy()->addHours($hours);
                    
                    // First check: no assigned bookings for this cleaner at this time (including buffer)
                    $cleanerQuery->whereDoesntHave('assignedBookings', function ($assignedQuery) use ($date, $time, $endTime, $dayOfWeek) {
                        $assignedQuery->where('date', $date)
                            ->whereNotIn('status', ['cancelled', 'completed'])
                            ->where(function ($timeQuery) use ($time, $endTime, $dayOfWeek) {
                                // Direct overlap check
                                $timeQuery->where(function ($directOverlap) use ($time, $endTime) {
                                    $directOverlap->whereRaw('time < ?', [$endTime->format('H:i:s')])
                                                 ->whereRaw('ADDTIME(time, SEC_TO_TIME(hours * 3600)) > ?', [$time->format('H:i:s')]);
                                })
                                // Buffer overlap check - existing booking + 1 hour buffer blocks new booking
                                // BUT only if existing booking doesn't end exactly at cleaner's availability cutoff
                                ->orWhere(function ($bufferOverlap) use ($time, $endTime, $dayOfWeek) {
                                    $bufferOverlap->whereRaw('ADDTIME(time, SEC_TO_TIME((hours + 1) * 3600)) > ?', [$time->format('H:i:s')])
                                                 ->whereRaw('time <= ?', [$endTime->format('H:i:s')])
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
            
            // Apply soft locking by checking for pending unassigned bookings
            $conflictingUnassignedBookings = $this->getPendingBookingConflicts($date, $time, $hours);
                
            // Subtract conflicting unassigned bookings from available cleaners
            $availableCleaners = max(0, $availableCleaners - $conflictingUnassignedBookings);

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
                    ->whereTime('from_time', '<=', $carbonTime->format('H:i:s'));
                    
                // Handle jobs that don't span midnight (end time is after start time)
                if ($endTime->format('H:i:s') >= $carbonTime->format('H:i:s')) {
                    $query->whereTime('to_time', '>=', $endTime->format('H:i:s'));
                } else {
                    // Job spans midnight - cleaner must work until at least midnight (23:59:59)
                    $query->whereTime('to_time', '>=', '23:59:59');
                }
            })
            ->whereDoesntHave('assignedBookings', function ($query) use ($date, $carbonTime, $hours, $dayOfWeek) {
                $endTime = $carbonTime->copy()->addHours($hours);
                
                $query->where('date', $date)
                    ->whereNotIn('status', ['cancelled', 'completed'])
                    ->where(function ($q) use ($carbonTime, $endTime, $dayOfWeek) {
                        // Smart buffer logic implementation
                        $q->where(function ($subQuery) use ($carbonTime, $endTime, $dayOfWeek) {
                            $subQuery->where(function ($directOverlap) use ($carbonTime, $endTime) {
                                $directOverlap->whereRaw('time < ?', [$endTime->format('H:i:s')])
                                           ->whereRaw('ADDTIME(time, SEC_TO_TIME(hours * 3600)) > ?', [$carbonTime->format('H:i:s')]);
                            })
                            ->orWhere(function ($bufferConflict) use ($carbonTime, $endTime, $dayOfWeek) {
                                $bufferConflict->whereRaw('ADDTIME(time, SEC_TO_TIME((hours + 1) * 3600)) > ?', [$carbonTime->format('H:i:s')])
                                              ->whereRaw('time <= ?', [$endTime->format('H:i:s')])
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
     * Get count of pending unassigned bookings that conflict with the given time slot
     */
    public function getPendingBookingConflicts(string $date, Carbon $time, int $hours): int
    {
        $endTime = $time->copy()->addHours($hours);
        
        return \App\Models\Booking::where('date', $date)
            ->whereNull('cleaner_id') // Pending bookings with no cleaner assigned
            ->whereNotIn('status', ['cancelled', 'completed'])
            ->where(function ($timeQuery) use ($time, $endTime) {
                // Direct overlap check
                $timeQuery->where(function ($directOverlap) use ($time, $endTime) {
                    $directOverlap->whereRaw('time < ?', [$endTime->format('H:i:s')])
                                 ->whereRaw('ADDTIME(time, SEC_TO_TIME(hours * 3600)) > ?', [$time->format('H:i:s')]);
                })
                // Buffer overlap check - existing booking + 1 hour buffer blocks new booking
                // For unassigned bookings, we apply buffer conservatively since we don't know which cleaner
                ->orWhere(function ($bufferOverlap) use ($time, $endTime) {
                    $bufferOverlap->whereRaw('ADDTIME(time, SEC_TO_TIME((hours + 1) * 3600)) > ?', [$time->format('H:i:s')])
                                 ->whereRaw('time <= ?', [$endTime->format('H:i:s')]);
                });
            })
            ->count();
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
            ];
        });
    }
}