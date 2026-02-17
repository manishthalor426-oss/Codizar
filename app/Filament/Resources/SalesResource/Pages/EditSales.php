<?php

namespace App\Filament\Resources\SalesResource\Pages;

use App\Filament\Resources\SalesResource;
use Filament\Actions;
use App\Models\Product;
use Filament\Resources\Pages\EditRecord;

class EditSales extends EditRecord
{
    protected static string $resource = SalesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
{
    $oldStatus = $this->record->status;
    $newStatus = $data['status'];

    foreach ($data['items'] as $item) {

        $product = Product::find($item['product_id']);
        if (! $product) continue;

        // CASE 1: Pending → Completed / Shipped  (Stock Kam)
        if ($oldStatus === 'Pending' && $newStatus !== 'Pending') {
            $product->quantity -= $item['quantity'];
        }

        // CASE 2: Completed / Shipped → Pending (Stock Wapas Add)
        if ($oldStatus !== 'Pending' && $newStatus === 'Pending') {
            $product->quantity += $item['quantity'];
        }

        $product->save();
    }
        return $data;
    
}



    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
