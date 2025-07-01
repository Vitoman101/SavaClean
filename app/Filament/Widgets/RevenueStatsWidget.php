<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class RevenueStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        // Calculate revenue metrics
        $totalRevenue = Booking::where('status', 'completed')->sum('total_price');
        $monthlyRevenue = Booking::where('status', 'completed')
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('total_price');
        
        $lastMonthRevenue = Booking::where('status', 'completed')
            ->whereMonth('created_at', Carbon::now()->subMonth()->month)
            ->whereYear('created_at', Carbon::now()->subMonth()->year)
            ->sum('total_price');
            
        $revenueChange = $lastMonthRevenue > 0 
            ? round((($monthlyRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1)
            : 0;
            
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $completedBookings = Booking::where('status', 'completed')->count();
        
        return [
            Stat::make('Total Revenue', '$' . number_format($totalRevenue, 2))
                ->description('All time earnings')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success'),
                
            Stat::make('Monthly Revenue', '$' . number_format($monthlyRevenue, 2))
                ->description($revenueChange >= 0 ? "{$revenueChange}% increase" : "{$revenueChange}% decrease")
                ->descriptionIcon($revenueChange >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($revenueChange >= 0 ? 'success' : 'danger'),
                
            Stat::make('Total Bookings', number_format($totalBookings))
                ->description('All bookings created')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('info'),
                
            Stat::make('Pending Bookings', number_format($pendingBookings))
                ->description("{$completedBookings} completed")
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
        ];
    }
}
