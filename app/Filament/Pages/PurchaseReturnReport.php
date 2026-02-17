<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use App\Models\Business;
use App\Models\PurchaseReturn;
use App\Models\supplier;


class PurchaseReturnReport extends Page
{

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Purchase Return  Report';
    protected static ?int $navigationSort = 4;
    protected static ?string $navigationGroup = 'Reports';
    protected static string $view = 'filament.pages.purchase-return-report';

    public $supplier_id;
    public $str_data;
    public $end_date;
    public $status;
    public $payment_status;
    public $business_id;


    public function mount()
    {
        $this->str_data = now()->startOfMonth()->toDateString();
        $this->end_date = now()->endOfMonth()->toDateString();
    }

    public function getFormSchema(): array
    {
        return[
             Forms\Components\Card::make([
                 Forms\Components\Select::make('business_id')
                 ->label(false)
                 ->reactive()
                 ->placeholder('Select business...')
                 ->options(Business::pluck('name', 'id'))
                 ->prefixIcon('heroicon-o-briefcase')
                 ->visible(fn () => auth()->user()->hasRole('Super Admin'))
                 ->columnSpanfull(),
                 Forms\Components\DatePicker::make('str_data')
                 ->label('Start Date')->columnSpan(2),
                 Forms\Components\DatePicker::make('end_date')
                 ->label('End Date')->columnSpan(2),
                 Forms\Components\Select::make('supplier_id')
                 ->label('Supplier')
                 ->options(function(callable $get){
                    $query = supplier::query();
                     if(auth()->user()->hasRole('Super Admin')){
                        if($get('business_id')){
                            $query->where('business_id', $get('business_id'));
                        }
                     }else{
                        $query->where('business_id', auth()->user()->business_id);
                     }
                     return $query->pluck('name', 'id');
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

    public function PurchaseReturn()
    {
        return PurchaseReturn::query()
        ->when(!auth()->user()->hasRole('Super Admin'), function($q){
            $q->where('business_id', auth()->user()->business_id);
        })
        ->when(auth()->user()->hasRole('Super Admin') and $this->business_id, function($q){
            $q->where('business_id', $this->business_id);
        })
        ->when($this->str_data,  fn($q) => $q->whereDate('date', '>=', $this->str_data))
        ->when($this->end_date, fn($q) => $q->whereDate('date', '<=', $this->end_date))
        ->when($this->supplier_id, fn($q) => $q->where('supplier_id', $this->supplier_id))
        ->when($this->status, fn($q) => $q->where('status', $this->status))
        ->when($this->payment_status, fn($q) => $q->where('payment_status', $this->payment_status))->get();
    }
   
}
