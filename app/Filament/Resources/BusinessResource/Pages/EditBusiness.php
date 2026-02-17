<?php

namespace App\Filament\Resources\BusinessResource\Pages;

use App\Filament\Resources\BusinessResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class EditBusiness extends EditRecord
{
    protected static string $resource = BusinessResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $user = User::find($this->record->user_id);
        // dd($user);

        $user->update([
            'name' => $data['name'] ?? $user->name,
            'email' => $data['email'] ?? $user->email,
            'password' => !empty($data['password']) ? Hash::make($data['password']) : $user->password,
        ]);

        $data['user_id'] = $user->id;
        return $data;
    }

    // protected function afterSave(): void
    // {
    //     $business = $this->record;

    //     $business->user->update([
    //         'business_id' => $business->id,
    //     ]);

    // }

    protected function getRedirectUrl(): string 
    {
      return  $this->getResource()::getUrl('index');
    }
}
