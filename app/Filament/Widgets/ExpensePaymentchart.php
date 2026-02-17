<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class ExpensePaymentchart extends ChartWidget
{
    // protected static ?string $heading = 'Chart';

     protected static ?string $heading = 'Monthly Cash Flow (Expense Payment)';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $height = 420;

    protected function Superadmin()
    {
        return auth()->user()->hasRole('Super Admin');
    }
    protected function getData(): array
    {
        $businessId = auth()->user()?->business_id;
        $year = now()->year;

        $amount = DB::table('expenses')
        ->when(!$this->Superadmin(), function($q) use ($businessId){
            $q->where('business_id', $businessId);
        })
        ->whereYear('Date', $year)
        ->selectRaw('MONTH(Date) as month, sum(Amount) as total')
        ->groupBy('month')
        ->pluck('total', 'month')
        ->toArray();
         
        $Sent   = [];
        $labels = [];

        for ($i = 1; $i <= 12; $i++) {
            $Sent[]   = ($amount[$i] ?? 0);
            $labels[] = str_pad($i, 2, '0', STR_PAD_LEFT) . '-' . $year;
        }
       return [
            'datasets' => [
               
                [
                    'label' => 'Expense',
                    'data' => $Sent,
                    'borderColor' => '#2563eb',
                    'backgroundColor' => 'transparent',
                    'pointBackgroundColor' => '#2563eb',
                    'pointBorderColor' => '#2563eb',
                    'borderWidth' => 3,
                    'tension' => 0.4,
                    'fill' => false,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'top',
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
