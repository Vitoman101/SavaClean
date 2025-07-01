<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Widgets\ChartWidget;

class ServicesChart extends ChartWidget
{
    protected static ?string $heading = 'Popular Services';
    protected static string $color = 'warning';
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $services = Booking::selectRaw('service_type, COUNT(*) as count')
            ->groupBy('service_type')
            ->pluck('count', 'service_type')
            ->toArray();

        $labels = [];
        $data = [];
        $colors = [];

        foreach ($services as $service => $count) {
            $labels[] = ucfirst(str_replace('_', ' ', $service));
            $data[] = $count;
            $colors[] = match($service) {
                'standard' => '#6B7280',
                'deep' => '#3B82F6',
                'eco' => '#10B981',
                'ac_cleaning' => '#F59E0B',
                default => '#8B5CF6',
            };
        }

        return [
            'datasets' => [
                [
                    'data' => $data,
                    'backgroundColor' => $colors,
                    'borderWidth' => 0,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}