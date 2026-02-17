<?php

namespace App\Filament\Resources\SalesReturnPaymentResource\Pages;

use App\Filament\Resources\SalesReturnPaymentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSalesReturnPayments extends ListRecords
{
    protected static string $resource = SalesReturnPaymentResource::class;

    // protected function getHeaderActions(): array
    // {
    //     return [
    //         Actions\CreateAction::make(),
    //     ];
    // }
}
