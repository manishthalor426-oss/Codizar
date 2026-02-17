<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Sales;
use App\Models\SalesReturn;
use App\Models\Purchases;
use App\Models\Salesitems;
use App\Models\SalesReturnItem;
// use App\Models\Product;
use App\Models\PurchaseReturn;
use Illuminate\Support\Facades\DB;
use App\Models\Expense;


class FinanceStats extends StatsOverviewWidget
{

        public $revenue;
        public $sale;
        public $saleReturn;
        public $purchasereturn;
        public $business;
        public $salesprofit;
        public $salesreturnprofit;
        public $profit;
        public $todaySale = 0;
        public $todaySaleretun = 0;
        public $todayNet = 0;

        protected function currencySymbol($currency)
{

    return match (strtoupper($currency ?? '')) {
        'INR' => '₹',
        'USD' => '$',
        default => '₹',
    };
}

 
protected function SuperAdmin()
{
    return auth()->user()->hasRole('Super Admin');
}

public function profits()
{
    $businessId = auth()->user()->business_id;
   
       $salesprofit = DB::table('salesitems')
       ->join('sales', 'sales.id', '=', 'salesitems.sale_id')
       ->where('sales.status', 'Completed')
       ->when(!$this->SuperAdmin(), function($q) use ($businessId){
        $q->where('sales.business_id', $businessId);
       })
       ->selectRaw('SUM((salesitems.unit_price - salesitems.cost_price) * salesitems.quantity) as profit')
       ->value('profit') ?? 0;

       $salesreturnprofit = DB::table('sales_return_items')
       ->join('sales_returns', 'sales_returns.id', 'sales_return_items.sales_return_id')
       ->where('sales_returns.status', 'Completed')
       ->when(!$this->SuperAdmin(), function($q) use ($businessId){
        $q->where('sales_returns.business_id', $businessId);
       })
       ->selectRaw('SUM((sales_return_items.unit_price - sales_return_items.cost_price) * sales_return_items.quantity) as profit')
       ->value('profit') ?? 0;


       $ExpenseProfit = Expense::when(!$this->SuperAdmin(), function($q) use ($businessId){
        $q->where('business_id', $businessId);
    })
       ->whereDate('Date', '>=', now()->startOfMonth())
       ->sum('Amount');

 $totalsale = $salesprofit - $salesreturnprofit;
        
    return $totalsale - $ExpenseProfit;
}





public function mount()
{
    $businessId = auth()->user()->business_id;

    $currencyCode = auth()->user()?->business?->currency ?? 'INR';
    $this->business = $this->currencySymbol($currencyCode);

    $this->purchasereturn = PurchaseReturn::where('status', 'Completed')
    ->when(!$this->SuperAdmin(), function($q) use ($businessId){
        $q->where('business_id', $businessId);
    })->sum('grand_total');

    $this->sale = Sales::where('status', 'Completed')
     ->when(!$this->SuperAdmin(), function($q) use ($businessId){
        $q->where('business_id', $businessId);
    })->sum('grand_total');

     $this->saleReturn = SalesReturn::where('status', 'Completed')
      ->when(!$this->SuperAdmin(), function($q) use ($businessId){
        $q->where('business_id', $businessId);
    })->sum('grand_total');

   // $this->todaySale = Sales::where('status', 'Completed')
   // ->when(!$this->SuperAdmin(), function($q) use ($businessId){
   //  $q->where('business_id', $businessId);
   // })
   // ->whereDate('created_at', today())
   // ->sum('grand_total') ?? 0;


   // $this->todaySaleretun = SalesReturn::where('status', 'Completed')
   // ->when(!$this->SuperAdmin(), function($q) use ($businessId){
   //  $q->where('business_id', $businessId);
   // })
   // ->whereDate('created_at', today())
   // ->sum('grand_total');

   // $this->todayNet = $this->todaySale - $this->todaySaleretun;

    

    $this->revenue = $this->sale - $this->saleReturn;
    $this->profit = $this->profits();
}

       

      




    protected function getStats(): array
    {
        return [
            Stat::make('Revenue', "$this->business " . number_format($this->revenue,2))
                ->description('Revenue')
                ->icon('heroicon-o-chart-bar')
                ->color('warning')
                ->extraAttributes([
                    'class' => 'shadow-md hover:shadow-xl transition-all'
                ]),
                


            Stat::make('Sales Return', "$this->business " . number_format($this->saleReturn,2))
                ->description('SALES RETURN')
                ->icon('heroicon-o-arrow-uturn-left')
                ->color('warning')
                ->extraAttributes([
                    'class' => 'shadow-md hover:shadow-xl transition-all'
                ]),

            Stat::make('Purchases Return', "$this->business " . number_format($this->purchasereturn,2))
                ->description('PURCHASES RETURN')
                ->icon('heroicon-o-arrow-uturn-right')
                ->color('success')
                ->extraAttributes([
                    'class' => 'shadow-md hover:shadow-xl transition-all'
                ]),

            Stat::make('Profit', "$this->business " . number_format($this->profit,2))
                ->description('PROFIT')
                ->icon('heroicon-o-trophy')
                ->color('info')
                ->extraAttributes([
                    'class' => 'shadow-md hover:shadow-xl transition-all'
                ]),
        ];
    }
}
