<?php

namespace App\Filament\Resources\SalesResource\Pages;
use Filament\Resources\Pages\Page;
use App\Filament\Resources\SalesResource;
use App\Models\Sales;
use Illuminate\Support\Facades\Mail;
use App\Mail\SalesInvoiceMail;
use Filament\Notifications\Notification;

class InvoiceSales extends Page
{

    protected static string $resource = SalesResource::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.invoice-sales';

   public Sales $record;
   public bool $isEmail = false;


    public function mount(Sales $record)
    {
        if(!auth()->user()->hasRole('Super Admin')){

        if($record->business_id !== auth()->user()->business_id){
            abort(403, 'Unauthorized access');
            }
        }
        $this->record = $record;

    }

    public function sendInvoiceEmail()
{
    $sale = $this->record;

    if (!$sale->customer?->email) {
        Notification::make()
            ->title('Customer email not found')
            ->danger()
            ->send();
        return;
    }

    Mail::to($sale->customer->email)
        ->send(new SalesInvoiceMail($sale));

    Notification::make()
        ->title('Invoice sent successfully')
        ->success()
        ->send();
}

}
