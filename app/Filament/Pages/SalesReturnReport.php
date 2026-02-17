<?php

namespace App\Filament\Pages;
use Filament\Forms;
use Filament\Forms\Form;
use App\Models\Customer;
use App\Models\SalesReturn;
use Filament\Pages\Page;
use App\Models\Business;


class SalesReturnReport extends Page
{
   protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static string $view = 'filament.pages.sales-return-report';

    protected static ?string $navigationGroup = 'Reports';

    protected static ?string $navigationLabel = 'Sales Return Reports';

    protected static ?int $navigationSort = 6;


     public $str_data;
    public $end_date;
    public $status;
    public $payment_status;
    public $customer_id;
    public $business_id;

    public function mount()
    {
        $this->str_data = now()->startOfMonth()->toDateString();
        $this->end_date = now()->endOfMonth()->toDateString();
    }

    public function getFormSchema(): array
    {
        return [
            Forms\Components\Card::make([
                Forms\Components\Select::make('business_id')
                ->label(false)
                ->prefixIcon('heroicon-o-briefcase')
                ->placeholder('- - - Select business - - -')
                ->options(Business::pluck('name', 'id'))
                ->reactive()
                ->afterStateUpdated(function(callable $set){
                    $set('customer_id', null);
                })
                ->visible(fn() => auth()->user()->hasRole('Super Admin'))
                ->columnSpanfull(),
                Forms\Components\DatePicker::make('str_data')
         ->label('Start Date')->columnSpan(2),
         Forms\Components\DatePicker::make('end_date')
         ->label('End Date')->columnSpan(2),
         Forms\Components\Select::make('customer_id')
         ->label('Customers')
         ->options(function(callable $get){
           $q = Customer::query();
           if(auth()->user()->hasRole('Super Admin')){
            if($get('business_id')){
                $q->where('business_id', $get('business_id'));
            }
           }else{
               $q->where('business_id', auth()->user()?->business_id);
           }
            return $q->pluck('name', 'id');
         })

         ->columnSpan(2),
          Forms\Components\Select::make('status')->label('Status')
                ->options([
                     'Pending' => 'Pending',
                    'Shipped' => 'Shipped',
                    'Completed' => 'Completed',
                ])->columnSpan(3),
                Forms\Components\Select::make('payment_status')->label('Payment Status')
                ->options([
                    'paid' => 'Paid',
                    'partial' => 'Partial',
                    'unpaid' => 'Unpaid',
                ])->columnSpan(3),
                Forms\Components\Actions::make([
                   Forms\Components\Actions\Action::make('filter')->label('Filter Report')
                ->icon('heroicon-o-adjustments-horizontal'),
                ])->alignStart(),
            ])->columns(6)
        ];
    }
   

   public function Salesreturnreport()
   {
      return SalesReturn::query()
      ->when(!auth()->user()->hasRole('Super Admin'), function($q){
        $q->where('business_id', auth()->user()->business_id);
      })
      ->when(auth()->user()->hasRole('Super Admin') and $this->business_id, function($q){
        $q->where('business_id', $this->business_id);
      })
      ->when($this->str_data, fn($q) => $q->whereDate('date', '>=', $this->str_data))
      ->when($this->end_date, fn($q) => $q->whereDate('date', '<=', $this->end_date))
      ->when($this->customer_id, fn($q) => $q->where('customer_id', $this->customer_id))
      ->when($this->status, fn($q) => $q->where('status', $this->status))
      ->when($this->payment_status, fn($q) => $q->where('payment_status', $this->payment_status))->get();

   }


    
}
