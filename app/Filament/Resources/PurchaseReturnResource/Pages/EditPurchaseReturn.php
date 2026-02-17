<?php

namespace App\Filament\Resources\PurchaseReturnResource\Pages;

use App\Filament\Resources\PurchaseReturnResource;
use Filament\Actions;
use App\Models\Product;
use App\Models\Purchaseitems;
use Filament\Resources\Pages\EditRecord;

class EditPurchaseReturn extends EditRecord
{
    protected static string $resource = PurchaseReturnResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $olddata = $this->record->status;
        $newdata = $data['status'];

        foreach($data['items'] as $item){

            $product = Product::find($item['product_id']);
            $purchaseitems = Purchaseitems::find($item['purchaseitem_id']);


            if (! $product || !$purchaseitems) continue;

            if ($olddata === 'Pending' && $newdata !== 'Pending'){
                $purchaseitems->return_quantity += $item['quantity'];
                $product->quantity -= $item['quantity'];
            }

            if ($olddata !== 'Pending' && $newdata === 'Pending'){
                $purchaseitems->return_quantity -= $item['quantity'];
                $product->quantity += $item['quantity'];
            }

            $product->save();
            $purchaseitems->save();
        }

        return $data;
    }



    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
