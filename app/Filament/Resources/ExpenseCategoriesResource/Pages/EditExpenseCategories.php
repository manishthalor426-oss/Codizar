<?php

namespace App\Filament\Resources\ExpenseCategoriesResource\Pages;

use App\Filament\Resources\ExpenseCategoriesResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditExpenseCategories extends EditRecord
{
    protected static string $resource = ExpenseCategoriesResource::class;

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
