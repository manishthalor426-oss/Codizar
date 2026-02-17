<?php

namespace App\Filament\Resources\SalesReturnPaymentResource\Pages;

use App\Filament\Resources\SalesReturnPaymentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSalesReturnPayment extends EditRecord
{
    protected static string $resource = SalesReturnPaymentResource::class;

    // protected function getHeaderActions(): array
    // {
    //     return [
    //         Actions\DeleteAction::make(),
    //     ];
    // }
}
