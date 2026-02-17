<?php

namespace App\Filament\Resources\SalesReturnResource\Pages;

use App\Filament\Resources\SalesReturnResource;
use Filament\Actions;
use App\Models\Product;
use App\Models\Salesitems;
use Filament\Resources\Pages\EditRecord;

class EditSalesReturn extends EditRecord
{
    protected static string $resource = SalesReturnResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected string $oldStatus;
    protected $olditems;


    protected function mutateFormDataBeforeSave(array $data): array
{
    $this->oldStatus = $this->record->status;
    $this->olditems = $this->record->salereturnitmes()->get();
    return $data;
}



protected function afterSave(): void
{
    $newStatus = $this->record->status;
    $newitems = $this->record->salereturnitmes()->get();



      
      //isame yadi new item Completed ho ga tbhi product bhade ga 

    if(($this->oldStatus === 'Pending' || $this->oldStatus === 'Shipped') && $newStatus === 'Completed')
    {
      foreach($newitems as $item)
      {
        $product = Product::find($item->product_id);
        $saleItem = Salesitems::find($item->salesitem_id);

        if(!$product || !$saleItem) continue;



        $saleItem->returned_quantity += $item->quantity;
        $product->quantity += $item->quantity;
        $product->save();
        $saleItem->save();
      }
    }
   

   // or isame yadi pending or shipped me se koi ake bhi hota hai to product - me honge

    if($this->oldStatus === 'Completed' && ($newStatus === 'Pending' || $newStatus === 'Shipped'))
      {
        foreach($this->olditems as $item)
        {
            $product = Product::find($item->product_id);
            $saleItem = Salesitems::find($item->salesitem_id);

            if(!$product || !$saleItem) continue;
            $saleItem->returned_quantity -= $item->quantity;
            $product->quantity -= $item->quantity;
            $product->save();
            $saleItem->save();
        }    
      }  



}

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
