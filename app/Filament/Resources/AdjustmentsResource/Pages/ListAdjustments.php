<?php

namespace App\Filament\Resources\AdjustmentsResource\Pages;

use App\Filament\Resources\AdjustmentsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdjustments extends ListRecords
{
    protected static string $resource = AdjustmentsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
            ->label('Add Adjustment'),
        ];
    }
}
