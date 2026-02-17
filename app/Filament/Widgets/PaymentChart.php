<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class PaymentChart extends ChartWidget
{
    protected static ?string $heading = 'Monthly Cash Flow (Payment Sent & Payment Received)';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $height = 420;

    protected function SuperAdmin()
    {
        return auth()->user()->hasRole('Super Admin');
    }

    protected function getData(): array
    {
        $businessId = auth()->user()?->business_id;
        $year = now()->year;


        $sale = DB::table('pyamentsales')
        ->join('sales', 'sales.id', '=', 'pyamentsales.sales_id')
        ->when(!$this->SuperAdmin(), function($q) use ($businessId){
        $q->where('sales.business_id', $businessId);
        })
        ->whereYear('pyamentsales.payment_date', $year)
        ->selectRaw('MONTH(pyamentsales.payment_date) as month, SUM(pyamentsales.amount) as total')
        ->groupBy('month')
        ->pluck('total','month')
        ->toArray();

        $salereturn = DB::table('sales_return_payments')
        ->join('sales_returns', 'sales_returns.id', '=', 'sales_return_payments.sale_return_id')
        ->when(!$this->SuperAdmin(), function($q) use ($businessId){
            $q->where('sales_returns.business_id', $businessId);
        })
        ->whereYear('sales_return_payments.payment_date', $year)
        ->selectRaw('MONTH(sales_return_payments.payment_date) as month, SUM(sales_return_payments.amount) as total')
        ->groupBy('month')
        ->pluck('total', 'month')
        ->toArray();


        $purchases = DB::table('purchasepayments')
        ->join('purchases', 'purchases.id', '=', 'purchasepayments.purchase_id')
        ->when(!$this->SuperAdmin(), function($q) use ($businessId){
         $q->where('purchases.business_id', $businessId);
        })
        ->whereYear('purchasepayments.payment_date', $year)
        ->selectRaw('MONTH(purchasepayments.payment_date) as month, SUM(purchasepayments.amount) as total')
        ->groupBy('month')
        ->pluck('total', 'month')
        ->toArray();

        $purchasereturns = DB::table('purchase_return_pyaments')
        ->join('purchase_returns', 'purchase_returns.id', '=', 'purchase_return_pyaments.purchase_return_id')
         ->when(!$this->SuperAdmin(), function($q) use ($businessId){
        $q->where('purchase_returns.business_id', $businessId);

         })
        ->whereYear('purchase_return_pyaments.payment_date', $year)
        ->selectRaw('MONTH(purchase_return_pyaments.payment_date) as month, SUM(purchase_return_pyaments.amount) as total')
        ->groupBy('month')
        ->pluck('total', 'month')
        ->toArray();


       
        $sentData = [];
        $receivedData = [];
        $labels = [];

        for ($i = 1; $i <= 12; $i++) {
            $receivedData[] = ($sale[$i] ?? 0) - ($salereturn[$i] ?? 0);
            $sentData[] = ($purchases[$i] ?? 0) - ($purchasereturns[$i] ?? 0);
            $labels[] = str_pad($i, 2, '0', STR_PAD_LEFT) . '-' . $year;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Payment Sent',
                    'data' => $sentData,
                    'borderColor' => '#f97316',
                    'backgroundColor' => 'transparent',
                    'pointBackgroundColor' => '#f97316',
                    'pointBorderColor' => '#f97316',
                    'borderWidth' => 3,
                    'tension' => 0.4,
                    'fill' => false,
                ],
                [
                    'label' => 'Payment Received',
                    'data' => $receivedData,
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
