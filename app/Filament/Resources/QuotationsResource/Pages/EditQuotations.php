<?php

namespace App\Filament\Resources\QuotationsResource\Pages;

use App\Filament\Resources\QuotationsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditQuotations extends EditRecord
{
    protected static string $resource = QuotationsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

     protected function getRedirectUrl(): string 
    {
        return $this->getResource()::getUrl('index');
    }
}
