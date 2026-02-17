<?php

namespace App\Filament\Resources\PurchasesResource\Pages;

use App\Filament\Resources\PurchasesResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use App\Models\Product;

class EditPurchases extends EditRecord
{
    protected static string $resource = PurchasesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected $oldStatus;
    protected $oldItems;

    protected function mutateFormDataBeforeSave(array $data): array
{
     $this->oldStatus = $this->record->status;
    $this->oldItems = $this->record->purchaseitems ?? [];
    return $data;
}
protected function afterSave(): void
{
    $newStatus = $this->record->status;
    $newItems = $this->record->purchaseitems ?? [];

    if (($this->oldStatus === 'pending' || $this->oldStatus === 'ordered') 
        && $newStatus === 'completed') {
        foreach ($newItems as $item) {
            $product = Product::find($item['product_id']);
            if (!$product) continue;
            $product->quantity += $item['quantity'];
            $product->save();
        }
    }

    if ($this->oldStatus === 'completed' && ($newStatus === 'pending' || $newStatus === 'ordered')) {
        foreach ($this->oldItems as $item) {
            $product = Product::find($item['product_id']);
            if (!$product) continue;
            $product->quantity -= $item['quantity'];
            $product->save();
        }
    }
}



protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

}
