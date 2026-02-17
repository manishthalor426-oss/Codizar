<?php

namespace App\Filament\Resources\CustomersResource\Pages;

use App\Filament\Resources\CustomersResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateCustomers extends CreateRecord
{
    protected static string $resource = CustomersResource::class;

    protected function getRedirectUrl(): string 
    {
        return $this->getResource()::getUrl('index');
    }

        protected function mutateFormDataBeforeCreate(array $data): array 
        {
            $data['business_id'] = $data['business_id'] ?? auth()->user()?->business_id;
            return $data; 
        }
    
}
