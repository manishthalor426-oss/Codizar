<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use App\Models\Purchases;
use App\Models\PurchaseReturn;
use App\Models\Sales;
use App\Models\pyamentsales;
use App\Models\SalesReturnPayment;
use App\Models\SalesReturn;
use App\Models\Business;
use App\Models\purchasepayments;
use App\Models\PurchaseReturnPyaments;
use Illuminate\Support\Collection;

class PaymentsReport extends Page
{

    protected static string $view = 'filament.pages.payments-report';

     protected static ?string $navigationIcon = 'heroicon-o-chart-bar';


      protected static ?string $navigationGroup = 'Reports';

    protected static ?string $navigationLabel = 'Payments Report';

    protected static ?int $navigationSort = 2;

    public $str_data;
    public $end_date;
    public $business_id;
    public $Sale_payment = null;
    public $sales_method;




    public function mount()
    {
        $this->str_data = now()->startOfMonth()->toDateString();
        $this->end_date = now()->endOfMonth()->toDateString();
    }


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
              Forms\Components\Select::make('Sale_payment')
              ->label('Payment')
            ->options([
                'sales' => 'Sales',
                'salereturn' => 'Sale Return',
                'purchase' => 'Purchase',
                'purchasereturn' => 'Purchase Return',
            ]),
             Forms\Components\Select::make('sales_method')
             ->label('Payment Method')
            ->options([
                'Cash' => 'Cash',
                'Credit Card' => 'Credit Card',
                'Bank Transfer' => 'Bank Transfer',
                'Cheque' => 'Cheque',
                'Other' => 'Other',
            ]),
          
             Forms\Components\Actions::make([
                Forms\Components\Actions\Action::make('filter')
                ->label('Filter Report')
                ->icon('heroicon-o-adjustments-horizontal'),
               ])->alignStart(),
        ])->columns(2)
    ];
    }

 public function paymentReport()
{
    if($this->Sale_payment === 'sales'){

    return pyamentsales::with('sales')
     ->when($this->str_data, fn($q) => $q->whereDate('payment_date', '>=', $this->str_data))
    ->when($this->end_date, fn($q) => $q->whereDate('payment_date', '<=', $this->end_date))
    ->when($this->sales_method, fn($q) => $q->where('method', $this->sales_method))
    ->whereHas('sales', function($q){
 if (!auth()->user()->hasRole('Super Admin')) {
        $q->where('business_id', auth()->user()->business_id);
    }

    if (auth()->user()->hasRole('Super Admin') && $this->business_id) {
        $q->where('business_id', $this->business_id);
    }
    })->get();
}elseif ($this->Sale_payment === 'salereturn') {
    return SalesReturnPayment::with('salesreturn')
     ->when($this->str_data, fn($q) => $q->whereDate('payment_date', '>=', $this->str_data))
    ->when($this->end_date, fn($q) => $q->whereDate('payment_date', '<=', $this->end_date))
    ->when($this->sales_method, fn($q) => $q->where('method', $this->sales_method))
    ->whereHas('salesreturn', function($q){
 if (!auth()->user()->hasRole('Super Admin')) {
        $q->where('business_id', auth()->user()->business_id);
    }

    if (auth()->user()->hasRole('Super Admin') && $this->business_id) {
        $q->where('business_id', $this->business_id);
    }
    })->get();
}elseif($this->Sale_payment === 'purchase'){
    return purchasepayments::with('purchase')
    ->when($this->str_data, fn($q) => $q->whereDate('payment_date', '>=', $this->str_data))
    ->when($this->end_date, fn($q) => $q->whereDate('payment_date', '<=', $this->end_date))
    ->when($this->sales_method, fn($q) => $q->where('method', $this->sales_method))
    ->whereHas('purchase', function($q){
 if (!auth()->user()->hasRole('Super Admin')) {
        $q->where('business_id', auth()->user()->business_id);
    }

    if (auth()->user()->hasRole('Super Admin') && $this->business_id) {
        $q->where('business_id', $this->business_id);
    }
    })->get();

}elseif($this->Sale_payment === 'purchasereturn'){
    return PurchaseReturnPyaments::with('purchasereturn')
    ->when($this->str_data, fn($q) => $q->whereDate('payment_date', '>=', $this->str_data))
    ->when($this->end_date, fn($q) => $q->whereDate('payment_date', '<=', $this->end_date))
    ->when($this->sales_method, fn($q) => $q->where('method', $this->sales_method))
    ->whereHas('purchasereturn', function($q){
 if (!auth()->user()->hasRole('Super Admin')) {
        $q->where('business_id', auth()->user()->business_id);
    }

    if (auth()->user()->hasRole('Super Admin') && $this->business_id) {
        $q->where('business_id', $this->business_id);
    }
    })->get();
}

}



}
