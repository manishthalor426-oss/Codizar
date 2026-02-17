<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class BalanceSheetChart extends ChartWidget
{
    protected static ?string $heading = 'Chart';

   
    protected function getType(): string
    {
        return 'doughnut'; // 👈 Donut chart
    }

    protected function getData(): array
    {
        // // Example totals (apne table ke hisab se query badal sakte ho)
        // $assets = DB::table('assets')->sum('amount');
        // $liabilities = DB::table('liabilities')->sum('amount');
        // $equity = $assets - $liabilities;

        $assets = 10;
        $liabilities = 20;
        $equity = 10;

        return [
            'datasets' => [
                [
                    'data' => [
                        $assets,
                        $liabilities,
                        $equity,
                    ],
                    'backgroundColor' => [
                        '#3b82f6', // Blue - Assets
                        '#f43f5e', // Red - Liabilities
                        '#fb923c', // Orange - Equity
                    ],
                ],
            ],
            'labels' => [
                'Assets',
                'Liabilities',
                'Equity',
            ],
        ];
    }
}
