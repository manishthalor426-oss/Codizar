<?php

namespace App\Filament\Resources\PurchasesResource\Pages;

use App\Filament\Resources\PurchasesResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
// use App\Models\Product;


class CreatePurchases extends CreateRecord
{
    protected static string $resource = PurchasesResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['business_id'] = $data['business_id'] ?? auth()->user()?->business_id;
        $data['created_by'] = auth()->user()->id;
        $paid = (float) ($data['paid_amount'] ?? 0);
        $total = (float) ($data['grand_total'] ?? 0);

        $data['due_amount'] = max($total - $paid,0);

        if($data['due_amount'] == 0 && $paid > 0){
            $data['payment_status'] = 'Paid';
        }elseif($paid == 0){
            $data['payment_status'] = 'Unpaid';
        }else{
            $data['payment_status'] = 'Partial';
        }
        return $data;
    }

        
protected function afterCreate(): void
{
    $purchase = $this->record;
    $sale = $this->record;


     if ($purchase->paid_amount > 0) {
        $purchase->payments()->create([
            'reference'    => 'INV/' .$purchase->reference,
            'payment_date' => $purchase->purchase_date,
            'due_amount'   => $purchase->due_amount,
            'amount'       => $purchase->paid_amount,
            'method'       => $purchase->purchase_methode,
        ]);
    }


    $items = $sale->purchaseitems()->get();

    // dd($items);


    foreach($items as $item){
        $product = \App\Models\Product::find($item['product_id']);

       if($sale->status === 'completed'){
        $product->quantity += (int)$item['quantity'];
            $product->save();

       }  
    }
}

protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
