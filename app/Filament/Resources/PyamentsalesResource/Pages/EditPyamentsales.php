<?php

namespace App\Filament\Resources\PyamentsalesResource\Pages;

use App\Filament\Resources\PyamentsalesResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPyamentsales extends EditRecord
{
    protected static string $resource = PyamentsalesResource::class;

    // protected function getHeaderActions(): array
    // {
    //     return [
    //         Actions\DeleteAction::make(),
    //     ];
    // }
}
