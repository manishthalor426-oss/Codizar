<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Expense;
use App\Models\Purchases;
use App\Models\PurchaseReturn;
use App\Models\Sales;
use App\Models\SalesReturn;
use App\Models\Business;
use App\Models\pyamentsales;
use App\Models\SalesReturnPayment;
use App\Models\purchasepayments;
use App\Models\PurchaseReturnPyaments;
use Filament\Forms;
use Filament\Forms\Form;
use Illuminate\Support\Facades\DB;


class ProfitLossReport extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static string $view = 'filament.pages.profit-loss-report';

      protected static ?string $navigationGroup = 'Reports';

    protected static ?string $navigationLabel = 'Profit / Loss Reports';

    protected static ?int $navigationSort = 1;


    public $str_data;
    public $end_date;
    public $report = [];
    public $business_id;

    public function getFormSchema(): array
    {
        return 
     [
        Forms\Components\Card::make([
            Forms\Components\Select::make('business_id')
            ->label(false)
            ->placeholder('Select Business.....')
            ->options(Business::pluck('name', 'id'))
            ->reactive()
            ->visible(fn () => auth()->user()->hasRole('Super Admin'))
            ->columnSpanfull()
            ->prefixIcon('heroicon-o-briefcase'),
            Forms\Components\DatePicker::make('str_data')
            ->prefixIcon('heroicon-o-calendar-days')
            ->label('Start Date'),
            Forms\Components\DatePicker::make('end_date')
            ->label('End Date')
            ->prefixIcon('heroicon-o-calendar-days'),
            Forms\Components\Actions::make([
                Forms\Components\Actions\Action::make('filter')
                ->label('Filter Report')
                ->icon('heroicon-o-adjustments-horizontal')
                ->action('profitloss'),
               ])->alignStart(),
        ])->columns(2)
    ];
    }
 
 public function mount()
{
    $this->profitloss();
}
    public function profitloss()
    {
    
    $Sales = Sales::where('status', 'Completed')
    ->when(!auth()->user()->hasRole('Super Admin'), function($query){
        $query->where('business_id', auth()->user()->business_id);
    })
    ->when(auth()->user()->hasRole('Super Admin') and $this->business_id, function($query){
        $query->where('business_id', $this->business_id);
    })
    ->when($this->str_data, fn($q) => $q->whereDate('date', '>=', $this->str_data))
    ->when($this->end_date, fn($q) => $q->whereDate('date', '<=', $this->end_date));
    $Salesum   = $Sales->sum('grand_total');
    $Salecount = $Sales->count();

    $salesprofit = DB::table('salesitems')
       ->join('sales', 'sales.id', '=', 'salesitems.sale_id')
       ->where('sales.status', 'Completed')
       ->when(!auth()->user()->hasRole('Super Admin'), function($q){
        $q->where('sales.business_id', auth()->user()->business_id);
       })
        ->when(auth()->user()->hasRole('Super Admin') and $this->business_id, function($query){
        $query->where('sales.business_id', $this->business_id);
    })
    ->when($this->str_data, fn($q) => $q->whereDate('date', '>=', $this->str_data))
    ->when($this->end_date, fn($q) => $q->whereDate('date', '<=', $this->end_date))
       ->selectRaw('SUM((salesitems.unit_price - salesitems.cost_price) * salesitems.quantity) as profit')
       ->value('profit') ?? 0;

     $salesreturnprofit = DB::table('sales_return_items')
       ->join('sales_returns', 'sales_returns.id', 'sales_return_items.sales_return_id')
       ->where('sales_returns.status', 'Completed')
       ->when(! auth()->user()->hasRole('Super Admin'), function($q){
        $q->where('sales_returns.business_id', auth()->user()->business_id);
       })
        ->when(auth()->user()->hasRole('Super Admin') and $this->business_id, function($query){
        $query->where('sales_returns.business_id', $this->business_id);
    })
    ->when($this->str_data, fn($q) => $q->whereDate('date', '>=', $this->str_data))
    ->when($this->end_date, fn($q) => $q->whereDate('date', '<=', $this->end_date))
    ->selectRaw('SUM((sales_return_items.unit_price - sales_return_items.cost_price) * sales_return_items.quantity) as profit')
    ->value('profit') ?? 0;


   $SaleReturn = SalesReturn::where('status', 'Completed')
   ->when(!auth()->user()->hasRole('Super Admin'), function($q){
     $q->where('business_id', auth()->user()->business_id);
   })
   ->when(auth()->user()->hasRole('Super Admin') and $this->business_id, function($q){
    $q->where('business_id', $this->business_id);
   })
   ->when($this->str_data, fn($q) => $q->whereDate('date', '>=', $this->str_data))
   ->when($this->end_date, fn($q) => $q->whereDate('date', '<=', $this->end_date));

   $SaleReturn_sum = $SaleReturn->sum('grand_total');
   $SaleReturn_count = $SaleReturn->count();


   $purchase = Purchases::where('status', 'completed')
   ->when(!auth()->user()->hasRole('Super Admin'), function($q){
    $q->where('business_id', auth()->user()->business_id);
   })
   ->when(auth()->user()->hasRole('Super Admin') and $this->business_id, function($q){
    $q->where('business_id', $this->business_id);
   })
   ->when($this->str_data, fn($q) => $q->whereDate('purchase_date', '>=', $this->str_data))
   ->when($this->end_date, fn($q) => $q->whereDate('purchase_date', '<=', $this->end_date));

   $purchase_sum =  $purchase->sum('grand_total');
   $purchase_count = $purchase->count();

   $PurchaseReturn = PurchaseReturn::where('status', 'Completed')
   ->when(!auth()->user()->hasRole('Super Admin'), function($q){
    $q->where('business_id', auth()->user()->business_id);
   })
   ->when(auth()->user()->hasRole('Super Admin') and $this->business_id, function($q){
    $q->where('business_id', $this->business_id);
   })
   ->when($this->str_data, fn($q) => $q->whereDate('date', '>=', $this->str_data))
   ->when($this->end_date, fn($q) => $q->whereDate('date', '<=', $this->end_date));

   $PurchaseReturn_sum = $PurchaseReturn->sum('grand_total');
   $PurchaseReturn_count = $PurchaseReturn->count();


   $Expense = Expense::query()
    ->when(!auth()->user()->hasRole('Super Admin'), function($q){
    $q->where('business_id', auth()->user()->business_id);
   })
   ->when(auth()->user()->hasRole('Super Admin') and $this->business_id, function($q){
    $q->where('business_id', $this->business_id);
   })
   ->when($this->str_data, fn($q) => $q->whereDate('Date', '>=', $this->str_data))
   ->when($this->end_date, fn($q) => $q->whereDate('Date', '<=', $this->end_date))->sum('Amount');

   $totalsale = $Salesum - $SaleReturn_sum;
   $totalPurchase = $purchase_sum - $PurchaseReturn_sum;
   $profit = $salesprofit - $salesreturnprofit - $Expense;





   $saleReceived = pyamentsales::query()
    ->when($this->str_data, fn($q) => $q->whereDate('payment_date', '>=', $this->str_data))
    ->when($this->end_date, fn($q) => $q->whereDate('payment_date', '<=', $this->end_date))
   ->whereHas('sales', function($q) {
    if (!auth()->user()->hasRole('Super Admin')) {
        $q->where('business_id', auth()->user()->business_id);
    }

    if (auth()->user()->hasRole('Super Admin') && $this->business_id) {
        $q->where('business_id', $this->business_id);
    }

   
})->sum('amount');

   // dd($saleReceived);


$salereturnReceived = SalesReturnPayment::query()
->when($this->str_data, fn($q) => $q->whereDate('payment_date', '>=', $this->str_data))
->when($this->end_date, fn($q) => $q->whereDate('payment_date', '<=', $this->end_date))
->whereHas('salesreturn', function($q) {

    if (!auth()->user()->hasRole('Super Admin')) {
        $q->where('business_id', auth()->user()->business_id);
    }

    if (auth()->user()->hasRole('Super Admin') && $this->business_id) {
        $q->where('business_id', $this->business_id);
    }

    
})->sum('amount');

// dd($salereturnReceived);

$paymentReceived = $saleReceived - $salereturnReceived;



 $purchaseResevied = purchasepayments::query()
 ->when($this->str_data, fn($q) => $q->whereDate('payment_date', '>=', $this->str_data))
 ->when($this->end_date, fn($q) => $q->whereDate('payment_date', '<=', $this->end_date))
 ->whereHas('purchase', function($q) {
    if (!auth()->user()->hasRole('Super Admin')) {
        $q->where('business_id', auth()->user()->business_id);
    }

    if (auth()->user()->hasRole('Super Admin') && $this->business_id) {
        $q->where('business_id', $this->business_id);
    }
})->sum('amount');


$PurchaseReturnReseved = PurchaseReturnPyaments::query()
->when($this->str_data, fn($q) => $q->whereDate('payment_date', '>=', $this->str_data))
->when($this->end_date, fn($q) => $q->whereDate('payment_date', '<=', $this->end_date))
 ->whereHas('purchasereturn', function($q) {
    if (!auth()->user()->hasRole('Super Admin')) {
        $q->where('business_id', auth()->user()->business_id);
    }

    if (auth()->user()->hasRole('Super Admin') && $this->business_id) {
        $q->where('business_id', $this->business_id);
    }
})->sum('amount');

$paymentsent = $purchaseResevied - $PurchaseReturnReseved;

$paymentnet = $paymentReceived - $paymentsent;



     $this->report = [
        'sales' => 
        [
            'amount' => $Salesum,
            'count'  => $Salecount,
        ],
        'SalesReturn' => 
        [
            'amount'  => $SaleReturn_sum,
            'count'   => $SaleReturn_count,
        ],
        'purchase' =>
        [
            'amount' => $purchase_sum,
            'count'  => $purchase_count,
        ],
        'PurchaseReturn' =>
        [
            'amount' => $PurchaseReturn_sum,
            'count'  => $PurchaseReturn_count,
        ], 
        'profit' => $profit,

        'paymentResevied' => $paymentReceived,
        'paymentsent' => $paymentsent,
        'paymentnet' => $paymentnet,



        'Expense' => $Expense,
     ];
    }
}
