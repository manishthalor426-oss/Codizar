<?php

namespace App\Filament\Resources\ExpenseCategoriesResource\Pages;

use App\Filament\Resources\ExpenseCategoriesResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateExpenseCategories extends CreateRecord
{
    protected static string $resource = ExpenseCategoriesResource::class;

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
