<?php

namespace App\Http\Controllers;

use App\Models\BookingAssignment;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class HealthCheckController extends Controller
{
    /**
     * General health check endpoint
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 'healthy',
            'timestamp' => now()->toISOString(),
            'services' => [
                'database' => $this->checkDatabase(),
                'scheduler' => $this->checkScheduler(),
                'assignments' => $this->checkAssignments(),
            ]
        ]);
    }

    /**
     * Scheduler-specific health check
     */
    public function scheduler(): JsonResponse
    {
        $schedulerHealth = $this->checkScheduler();
        
        return response()->json([
            'scheduler_status' => $schedulerHealth['status'],
            'last_run' => $schedulerHealth['last_run'],
            'pending_expired' => $schedulerHealth['pending_expired'],
            'timestamp' => now()->toISOString(),
        ], $schedulerHealth['status'] === 'healthy' ? 200 : 503);
    }

    /**
     * Check database connectivity
     */
    private function checkDatabase(): array
    {
        try {
            \DB::connection()->getPdo();
            return ['status' => 'healthy'];
        } catch (\Exception $e) {
            return ['status' => 'unhealthy', 'error' => $e->getMessage()];
        }
    }

    /**
     * Check if scheduler is running properly
     */
    private function checkScheduler(): array
    {
        try {
            // Check when the last expired assignment was processed
            $lastProcessedExpired = Cache::get('last_expired_assignment_check');
            $pendingExpired = BookingAssignment::where('status', 'pending')
                ->where('token_expires_at', '<', now()->subMinutes(2))
                ->count();

            $isHealthy = true;
            $issues = [];

            // If there are expired assignments older than 2 minutes, scheduler might be down
            if ($pendingExpired > 0) {
                $isHealthy = false;
                $issues[] = "Found {$pendingExpired} expired assignments not processed";
            }

            // Check if scheduler heartbeat is recent (should update every minute)
            if (!$lastProcessedExpired || $lastProcessedExpired < now()->subMinutes(3)) {
                $isHealthy = false;
                $issues[] = "Scheduler heartbeat missing or stale";
            }

            return [
                'status' => $isHealthy ? 'healthy' : 'unhealthy',
                'last_run' => $lastProcessedExpired ? $lastProcessedExpired->toISOString() : null,
                'pending_expired' => $pendingExpired,
                'issues' => $issues,
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'unhealthy',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Check assignment system health
     */
    private function checkAssignments(): array
    {
        try {
            $pendingCount = BookingAssignment::where('status', 'pending')->count();
            $recentAssignments = BookingAssignment::where('created_at', '>', now()->subHour())->count();
            
            return [
                'status' => 'healthy',
                'pending_assignments' => $pendingCount,
                'recent_assignments' => $recentAssignments,
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'unhealthy',
                'error' => $e->getMessage()
            ];
        }
    }
}