<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Sales;
use App\Models\SalesReturn;

class TodaySaleschart extends ChartWidget
{
     protected static ?string $heading = 'Today Sales Overview';

    protected function getData(): array
    {
        $businessId = auth()->user()->business_id;

        $todaySale = Sales::where('status', 'Completed')
            ->when(!auth()->user()->hasRole('Super Admin'), function ($q) use ($businessId) {
                $q->where('business_id', $businessId);
            })
            ->whereDate('date', today())
            ->sum('grand_total');

        $todayReturn = SalesReturn::where('status', 'Completed')
            ->when(!auth()->user()->hasRole('Super Admin'), function ($q) use ($businessId) {
                $q->where('business_id', $businessId);
            })
            ->whereDate('date', today())
            ->sum('grand_total');

        $todayNet = $todaySale - $todayReturn;

        return [
            'datasets' => [
                [
                    'label' => 'Today',
                    'data' => [$todaySale, $todayReturn, $todayNet],
                ],
            ],
            'labels' => ['Sale', 'Return', 'Net'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
{
    return [
        'datasets' => [
            'bar' => [
                'barThickness' => 70,        // 👈 pole ki width (default se kam)
                'maxBarThickness' => 80,
                'categoryPercentage' => 0.7, // column spacing control
                'barPercentage' => 0.7,
            ],
        ],
    ];
}
}
