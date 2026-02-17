<?php

namespace App\Filament\Resources\PurchaseReturnResource\Pages;


use Filament\Resources\Pages\Page;

use App\Filament\Resources\PurchaseReturnResource;
use App\Models\PurchaseReturn;

class ViewPurchaseReturn extends Page
{
    protected static string $resource = PurchaseReturnResource::class;
    
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.view-purchase-return';

    public PurchaseReturn $record;

    public function mount(PurchaseReturn $record)
    {
        $this->record = $record->load([
            'business',
            'supplier',
            'purchasreturneitems.product',
        ]);
    }
}
