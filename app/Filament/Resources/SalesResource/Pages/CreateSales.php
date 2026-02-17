<?php

namespace App\Filament\Resources\SalesResource\Pages;

use App\Filament\Resources\SalesResource;
use Filament\Actions;
use App\Models\Product;
use Filament\Resources\Pages\CreateRecord;

class CreateSales extends CreateRecord
{
    protected static string $resource = SalesResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array 
    {
        $data['business_id'] = $data['business_id'] ?? auth()->user()?->business_id;
        $data['created_by'] = auth()->user()?->id;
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

        $sales = $this->record;

       if($sales->paid_amount > 0){
        $sales->payments()->create([
             'reference'    => 'INV/' .$sales->reference,
            'payment_date' => $sales->date,
            'due_amount'   => $sales->due_amount,
            'amount'       => $sales->paid_amount,
            'method'       => $sales->sales_method,
        ]);
       }

        $items = $sales->saleitmes()->get();

    foreach($items as $item){
        $product = \App\Models\Product::find($item['product_id']);

       if($sales->status === 'Completed' || $sales->status === 'Shipped'){
        $product->quantity -= (int)$item['quantity'];
            $product->save();

       }  
    }

    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
