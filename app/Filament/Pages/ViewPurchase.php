<?php

namespace App\Filament\Resources\PurchasesResource\Pages;

use Filament\Resources\Pages\Page;
use App\Filament\Resources\PurchasesResource;
use App\Models\Purchases;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Mail;
use App\Mail\PurchaseInvoiceMail;


class ViewPurchase extends Page
{
    protected static string $resource = PurchasesResource::class;

    protected static string $view = 'filament.pages.view-purchase';

    public Purchases $record;

    public function mount(Purchases $record)
    {
        $this->record = $record->load([
            'business',
            'supplier',
            'purchaseitems.product',
        ]);

         if(!auth()->user()->hasRole('Super Admin')){
        if($record->business_id !== auth()->user()->business_id)
        {
            abort(403, 'Unauthorized access');

        }
    }
        $this->record = $record;

}
     

        public function sendInvoiceEmail()
        {
            $purchase = $this->record;
            if(!$purchase->supplier?->email){
                Notification::make()
                ->title('Customer email not found')
                ->danger()
                ->send();
                return;
            }
            
            Mail::to($purchase->supplier?->email)
            ->send(new PurchaseInvoiceMail($purchase));
            Notification::make()
            ->title('Invoice sent successfully')
            ->success()
            ->send();
        }
}
