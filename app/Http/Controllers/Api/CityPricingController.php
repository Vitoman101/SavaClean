<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\City;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CityPricingController extends Controller
{
    /**
     * Get pricing for a specific city
     */
    public function getPricing(Request $request, $cityId): JsonResponse
    {
        // Cache city pricing for 1 hour
        $pricing = Cache::remember("city_pricing_{$cityId}", 3600, function () use ($cityId) {
            $city = City::findOrFail($cityId);
            
            return [
                'city_id' => $city->id,
                'city_name' => $city->name,
                'currency' => $city->currency,
                'services' => [
                    [
                        'id' => 'basic',
                        'name' => 'Basic Cleaning',
                        'description' => 'Regular maintenance cleaning for your home',
                        'price' => $city->basic_cleaning_price_per_hour,
                        'icon' => '🧹'
                    ],
                    [
                        'id' => 'deep',
                        'name' => 'Deep Cleaning',
                        'description' => 'Thorough cleaning of all areas including hard-to-reach spots',
                        'price' => $city->deep_cleaning_price_per_hour,
                        'icon' => '✨'
                    ]
                ]
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $pricing
        ]);
    }

    /**
     * Clear pricing cache when prices are updated
     */
    public static function clearPricingCache($cityId): void
    {
        Cache::forget("city_pricing_{$cityId}");
    }
}