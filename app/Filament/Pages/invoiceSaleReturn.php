<?php


namespace App\Filament\Resources\SalesReturnResource\Pages;

use Filament\Resources\Pages\Page;
use App\Filament\Resources\SalesReturnResource;
use App\Models\SalesReturn;
use Illuminate\Support\Facades\Mail;
use App\Mail\SalesReturnInvoice;
use Filament\Notifications\Notification;

class invoiceSaleReturn extends Page
{
    protected static string $resource = SalesReturnResource::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

        protected static string $view = 'filament.pages.invoice-sale-return';


    public SalesReturn $record;

    public function mount(SalesReturn $record){

        if(!auth()->user()->hasRole('Super Admin')){
       if($record->business_id !== auth()->user()->business_id)
        {
            abort(403, 'Unauthorized access');
        }
    }
        $this->record = $record;
    }

    public function sendInvoiceEmail(){
        $saleReturn = $this->record;
        if(!$saleReturn->customer?->email){
            Notification::make()
            ->title('Customer email not found')
            ->danger()
            ->send();
            return;
}
 
 Mail::to($saleReturn->customer->email)
 ->send(new SalesReturnInvoice($saleReturn));
  Notification::make()
        ->title('Invoice sent successfully')
        ->success()
        ->send();

    }


}
