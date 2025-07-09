<?php

namespace App\Filament\Widgets;

use App\Models\CommissionRecord;
use App\Models\MonthlyInvoice;
use App\Services\BillingService;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class BillingStatsWidget extends BaseWidget
{
    protected static ?int $sort = 3;

    protected function getStats(): array
    {
        $currentMonth = now()->month;
        $currentYear = now()->year;
        $lastMonth = now()->subMonth();
        
        $billingService = app(BillingService::class);
        $currentStats = $billingService->getMonthlyStats($currentMonth, $currentYear);
        $lastMonthStats = $billingService->getMonthlyStats($lastMonth->month, $lastMonth->year);

        // Calculate growth percentages
        $commissionGrowth = $lastMonthStats['total_commission'] > 0 
            ? (($currentStats['total_commission'] - $lastMonthStats['total_commission']) / $lastMonthStats['total_commission']) * 100 
            : 0;

        $jobsGrowth = $lastMonthStats['completed_bookings'] > 0 
            ? (($currentStats['completed_bookings'] - $lastMonthStats['completed_bookings']) / $lastMonthStats['completed_bookings']) * 100 
            : 0;

        return [
            Stat::make('This Month Commission', '$' . number_format($currentStats['total_commission'], 2))
                ->description($commissionGrowth > 0 ? '+' . number_format($commissionGrowth, 1) . '% from last month' : number_format($commissionGrowth, 1) . '% from last month')
                ->descriptionIcon($commissionGrowth > 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($commissionGrowth > 0 ? 'success' : 'danger'),

            Stat::make('This Month Jobs', $currentStats['completed_bookings'])
                ->description($jobsGrowth > 0 ? '+' . number_format($jobsGrowth, 1) . '% from last month' : number_format($jobsGrowth, 1) . '% from last month')
                ->descriptionIcon($jobsGrowth > 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($jobsGrowth > 0 ? 'success' : 'danger'),

            Stat::make('Pending Commissions', CommissionRecord::where('status', 'pending')->count())
                ->description('Awaiting processing')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Generated Invoices', MonthlyInvoice::where('status', 'generated')->count())
                ->description('Ready to send')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('info'),
        ];
    }
}