<?php

namespace App\Filament\Resources\AdjustmentsResource\Pages;

use App\Filament\Resources\AdjustmentsResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Product;

class CreateAdjustments extends CreateRecord
{
    protected static string $resource = AdjustmentsResource::class;

    // protected function afterCreate(): void
    // {
    //     $adjustment = $this->record;

    //     foreach ($adjustment->items as $item) {
    //         $product = Product::find($item->product_id);
    //         if (!$product) continue;

    //         if ($item->type === 'addition') {
    //             $product->quantity += (int)$item->quantity;
    //         } elseif ($item->type === 'subtraction') {
    //             if ($product->quantity < $item->quantity) {
    //                 throw new \Exception("Stock not enough for product ID: {$item->product_id}");
    //             }
    //             $product->quantity -= (int)$item->quantity;
    //         }

    //         $product->save();
    //     }
    // }

// protected function afterCreate(): void
// {
//     $adjustment = $this->record;

//     foreach ($adjustment->items as $item) {
//         $product = Product::find($item->product_id);
//         if (!$product) continue;

//         if ($item->type === 'addition') {
//             $product->quantity += (int)$item->quantity;
//         } elseif ($item->type === 'subtraction') {
//             $product->quantity -= (int)$item->quantity;
//         }

//         $product->save();
//     }
// }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['business_id'] = $data['business_id'] ?? auth()->user()?->business_id;
        $data['created_by'] = $data['business_id'] ?? auth()->user()->id;
        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
