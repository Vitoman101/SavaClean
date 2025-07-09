<?php

namespace App\Observers;

use App\Models\Booking;
use App\Services\BillingService;

class BookingObserver
{
    public function __construct(
        private BillingService $billingService
    ) {}

    public function updated(Booking $booking): void
    {
        if ($booking->isDirty('status') && $booking->status === 'completed') {
            if ($booking->cleaner_id && !$booking->commissionRecord) {
                try {
                    $this->billingService->createCommissionRecord($booking);
                } catch (\Exception $e) {
                    \Log::error('Failed to create commission record for booking ' . $booking->id . ': ' . $e->getMessage());
                }
            }
        }
    }
}
