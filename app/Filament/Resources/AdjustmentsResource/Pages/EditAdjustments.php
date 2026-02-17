<?php

namespace App\Filament\Resources\AdjustmentsResource\Pages;

use App\Filament\Resources\AdjustmentsResource;
use App\Models\Product;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\DB;

class EditAdjustments extends EditRecord
{
    protected static string $resource = AdjustmentsResource::class;

    protected function getRedirectUrl(): string
    {
        return static::$resource::getUrl('index');
    }
}
