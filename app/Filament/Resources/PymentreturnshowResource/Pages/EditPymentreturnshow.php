<?php

namespace App\Filament\Resources\PymentreturnshowResource\Pages;

use App\Filament\Resources\PymentreturnshowResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPymentreturnshow extends EditRecord
{
    protected static string $resource = PymentreturnshowResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
