<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AvailabilityCacheService;
use App\Services\CleanerAssignmentService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{
    private AvailabilityCacheService $cacheService;

    public function __construct(AvailabilityCacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }

    /**
     * Get available time slots for a specific date
     */
    public function getAvailableTimeSlots(Request $request): JsonResponse
    {
        $request->validate([
            'date' => 'required|date|after:today|before_or_equal:' . now()->addMonth()->format('Y-m-d'),
            'hours' => 'integer|min:2|max:8',
            'city_id' => 'required|exists:cities,id'
        ]);

        $date = $request->date;
        $hours = $request->get('hours', 3); // Default to 3 hours
        $cityId = $request->city_id;

        // Use cached availability with city filtering
        $availability = $this->cacheService->getTimeSlotAvailability($date, $hours, $cityId);

        return response()->json([
            'success' => true,
            'date' => $date,
            'availability' => $availability,
            'message' => 'Availability checked successfully'
        ]);
    }

}