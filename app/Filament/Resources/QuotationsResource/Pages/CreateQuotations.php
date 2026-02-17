<?php

namespace App\Filament\Resources\QuotationsResource\Pages;

use App\Filament\Resources\QuotationsResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateQuotations extends CreateRecord
{
    protected static string $resource = QuotationsResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['business_id'] = $data['business_id'] ?? auth()->user()?->business_id;
        return $data;
    }

     protected function getRedirectUrl(): string 
    {
        return $this->getResource()::getUrl('index');
    }
}
