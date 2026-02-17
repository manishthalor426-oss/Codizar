<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Expense;
use Illuminate\Support\Facades\DB;

class TodayExpensevsprofitchart extends ChartWidget
{
    protected static ?string $heading = 'Today Expense & Profit';

    protected function getData(): array
    {
           $businessId = auth()->user()->business_id;
           $SuperAdmin = auth()->user()->hasRole('Super Admin');

        $todayExpense = Expense::query()
            ->when(! $SuperAdmin, function ($q) use ($businessId) {
                $q->where('business_id', $businessId);
            })
            ->whereDate('Date', today())
            ->sum('Amount');


       $salesprofit = DB::table('salesitems')
       ->join('sales', 'sales.id', '=', 'salesitems.sale_id')
       ->where('sales.status', 'Completed')
       ->when(!$SuperAdmin, function($q) use ($businessId){
        $q->where('sales.business_id', $businessId);
       })
       ->selectRaw('SUM((salesitems.unit_price - salesitems.cost_price) * salesitems.quantity) as profit')
       ->whereDate('sales.date', today())
       ->value('profit') ?? 0;

       $salesreturnprofit = DB::table('sales_return_items')
       ->join('sales_returns', 'sales_returns.id', 'sales_return_items.sales_return_id')
       ->where('sales_returns.status', 'Completed')
       ->when(!$SuperAdmin, function($q) use ($businessId){
        $q->where('sales_returns.business_id', $businessId);
       })
       ->selectRaw('SUM((sales_return_items.unit_price - sales_return_items.cost_price) * sales_return_items.quantity) as profit')
       ->whereDate('sales_returns.date', today())
       ->value('profit') ?? 0;

       $netsale = (float)$salesprofit - (float)$salesreturnprofit;
       $profit = $netsale - $todayExpense;


             return [
            'datasets' => [
                [
                    'label' => 'Today',
                    'data' => [$todayExpense,  $profit],
                ],
            ],
            'labels' => ['Expense', 'Profit'],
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
