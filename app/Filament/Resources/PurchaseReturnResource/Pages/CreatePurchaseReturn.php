<?php

namespace App\Filament\Resources\PurchaseReturnResource\Pages;

use App\Filament\Resources\PurchaseReturnResource;
use Filament\Actions;
use App\Models\Product;
use App\Models\Purchaseitems;

use Filament\Resources\Pages\CreateRecord;

class CreatePurchaseReturn extends CreateRecord
{
    protected static string $resource = PurchaseReturnResource::class;

     protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['business_id'] = $data['business_id'] ?? auth()->user()?->business_id;
        $data['created_by'] = auth()->user()->id;

        $paid = (float)$data['paid_amount'] ?? 0;
        $total = (float)$data['grand_total'] ?? 0;

        $data['due_amount'] = max($total - $paid,0);

        if($data['due_amount'] == 0 && $paid > 0){
            $data['payment_status'] = 'Paid';
        }elseif ($paid == 0) {
            $data['payment_status']  = 'Unpaid';
        }else{
            $data['payment_status'] = 'Partial';
        }

        return $data;
    }


protected function afterCreate(): void
{
    $purchasereturn = $this->record;


    if($purchasereturn->paid_amount > 0){
        $purchasereturn->payments()->create([
            'reference' => 'INV/' .$purchasereturn->reference,
            'payment_date' => $purchasereturn->date,
            'due_amount'   => $purchasereturn->due_amount,
            'amount'       => $purchasereturn->paid_amount,
            'method'       => $purchasereturn->purchase_methode,
        ]);
    }
    

    $items = $purchasereturn->purchasreturneitems()->get();
    foreach($items as $item){
        $product =  Product::find($item['product_id']);
        $purchaseitems =  Purchaseitems::find($item['purchaseitem_id']);

        if(!$product || !$purchaseitems) continue;

       if($purchasereturn->status === 'Completed' || $purchasereturn->status === 'Shipped'){
        $purchaseitems->return_quantity  += (int)$item->quantity;
        $product->quantity -= (int)$item->quantity;
        $purchaseitems->save();
            $product->save();

       }  
    }

}

 protected function getRedirectUrl(): string
 {
    return $this->getResource()::getUrl('index');
 }
}
