<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\CommissionRecord;
use App\Models\MonthlyInvoice;
use App\Models\InvoiceLineItem;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class BillingService
{
    public function createCommissionRecord(Booking $booking): CommissionRecord
    {
        if ($booking->commissionRecord) {
            return $booking->commissionRecord;
        }

        return CommissionRecord::createFromBooking($booking);
    }

    public function generateMonthlyInvoice(User $cleaner, int $month, int $year): MonthlyInvoice
    {
        $existingInvoice = MonthlyInvoice::where('cleaner_id', $cleaner->id)
            ->where('month', $month)
            ->where('year', $year)
            ->first();

        if ($existingInvoice) {
            return $existingInvoice;
        }

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        $commissionRecords = CommissionRecord::where('cleaner_id', $cleaner->id)
            ->whereHas('booking', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('date', [$startDate, $endDate])
                    ->where('status', 'completed');
            })
            ->with('booking')
            ->get();

        if ($commissionRecords->isEmpty()) {
            throw new \Exception('No completed bookings found for this period');
        }

        $totalEarnings = $commissionRecords->sum('cleaner_earnings');
        $totalCommission = $commissionRecords->sum('platform_commission');
        $totalJobs = $commissionRecords->count();
        
        // Determine the most common currency for this cleaner's work in this period
        $currencyGroups = $commissionRecords->groupBy('currency');
        $dominantCurrency = $currencyGroups->sortByDesc(function($group) {
            return $group->count();
        })->keys()->first() ?: 'USD';

        $invoice = MonthlyInvoice::create([
            'cleaner_id' => $cleaner->id,
            'invoice_number' => $this->generateInvoiceNumber($cleaner->id, $month, $year),
            'month' => $month,
            'year' => $year,
            'total_earnings' => $totalEarnings,
            'total_commission' => $totalCommission,
            'total_jobs' => $totalJobs,
            'currency' => $dominantCurrency,
            'status' => 'generated',
            'generated_at' => now(),
        ]);

        foreach ($commissionRecords as $record) {
            InvoiceLineItem::create([
                'monthly_invoice_id' => $invoice->id,
                'booking_id' => $record->booking_id,
                'commission_record_id' => $record->id,
                'service_type' => $record->booking->service_type,
                'service_date' => $record->booking->date,
                'amount' => $record->total_amount,
                'commission_amount' => $record->platform_commission,
                'cleaner_earnings' => $record->cleaner_earnings,
            ]);
        }

        return $invoice;
    }

    public function generateInvoiceNumber(int $cleanerId, int $month, int $year): string
    {
        return sprintf('INV-%d-%d%02d', $cleanerId, $year, $month);
    }

    public function getCleanersWithCompletedBookings(int $month, int $year): Collection
    {
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        return User::where('role', 'cleaner')
            ->whereHas('assignedBookings', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('date', [$startDate, $endDate])
                    ->where('status', 'completed');
            })
            ->with(['assignedBookings' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('date', [$startDate, $endDate])
                    ->where('status', 'completed');
            }])
            ->get();
    }

    public function processCompletedBooking(Booking $booking): void
    {
        if ($booking->status !== 'completed') {
            throw new \Exception('Booking must be completed to process commission');
        }

        if (!$booking->cleaner_id) {
            throw new \Exception('Booking must have an assigned cleaner');
        }

        $this->createCommissionRecord($booking);
    }

    public function getMonthlyStats(int $month, int $year): array
    {
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        $completedBookings = Booking::whereBetween('date', [$startDate, $endDate])
            ->where('status', 'completed')
            ->whereNotNull('cleaner_id')
            ->count();

        $totalRevenue = Booking::whereBetween('date', [$startDate, $endDate])
            ->where('status', 'completed')
            ->sum('total_price');

        $totalCommission = CommissionRecord::whereHas('booking', function ($query) use ($startDate, $endDate) {
            $query->whereBetween('date', [$startDate, $endDate])
                ->where('status', 'completed');
        })->sum('platform_commission');

        $totalCleanerEarnings = CommissionRecord::whereHas('booking', function ($query) use ($startDate, $endDate) {
            $query->whereBetween('date', [$startDate, $endDate])
                ->where('status', 'completed');
        })->sum('cleaner_earnings');

        return [
            'completed_bookings' => $completedBookings,
            'total_revenue' => $totalRevenue,
            'total_commission' => $totalCommission,
            'total_cleaner_earnings' => $totalCleanerEarnings,
            'cleaners_with_jobs' => $this->getCleanersWithCompletedBookings($month, $year)->count(),
        ];
    }
}