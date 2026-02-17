<?php

namespace App\Filament\Resources\PymentShowResource\Pages;

use App\Filament\Resources\PymentShowResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPymentShows extends ListRecords
{
    protected static string $resource = PymentShowResource::class;

    // protected function getHeaderActions(): array
    // {
    //     return [
    //         Actions\CreateAction::make(),
    //     ];
    // }
}
