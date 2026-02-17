<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Purchases;
use App\Models\PurchaseReturn;
use App\Models\Sales;
use App\Models\SalesReturn;

class SalesPurchaseChart extends ChartWidget
{



   protected static ?string $heading = 'Sales & Purchases Analysis';
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full'; // Chart ko pura width dene ke liye

    
    protected function getData(): array
{
        $sales = Sales::where('status', 'Completed')
        ->when(!auth()->user()->hasRole('Super Admin'), function($q){
            $q->where('business_id', auth()->user()->business_id);
        })->sum('grand_total');
        $saleReturns = SalesReturn::where('status', 'Completed')
         ->when(!auth()->user()->hasRole('Super Admin'), function($q){
            $q->where('business_id', auth()->user()->business_id);
        })->sum('grand_total');
        $netSales = $sales - $saleReturns;

        $purchases = Purchases::where('status', 'Completed')
         ->when(!auth()->user()->hasRole('Super Admin'), function($q){
            $q->where('business_id', auth()->user()->business_id);
        })->sum('grand_total');
        $purchaseReturns = PurchaseReturn::where('status', 'Completed')
         ->when(!auth()->user()->hasRole('Super Admin'), function($q){
            $q->where('business_id', auth()->user()->business_id);
        })->sum('grand_total');
        
        $netPurchases = $purchases - $purchaseReturns;

    return [
        'labels' => ['Sales', 'Purchase'],

        'datasets' => [
            [
                'label' => 'Gross',
                'data' => [$sales, $purchases],
                'backgroundColor' => '#3b82f6', // Blue (Total)
            ],
            [
                'label' => 'Return',
                'data' => [$saleReturns, $purchaseReturns],
                'backgroundColor' => '#ef4444', // Soft Red
            ],
            [
                'label' => 'Net',
                'data' => [$netSales, $netPurchases],
                'backgroundColor' => '#22c55e', // Green (Most important)
            ],
        ],
    ];
}


    protected function getType(): string
    {
        return 'bar'; // Bar chart comparison ke liye best hai
    }
}
