<?php

namespace App\Filament\Resources\BusinessResource\Pages;

use App\Filament\Resources\BusinessResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class CreateBusiness extends CreateRecord
{
    protected static string $resource = BusinessResource::class;



public function afterCreate()
{
    $business = $this->record;

    $password = $this->form->getState()['password'] ?? null;

    $user = User::create([
        'name' => $business->name,
        'email' => $business->email,
        'password' => Hash::make($password ?: 'manish@32123'),
        'business_id' => $business->id,
    ]);

    if(class_exists(\Spatie\Permission\Models\Role::class)){
        $user->assignRole('Business');
    }

    $business->update([
        'user_id'  => $user->id,
    ]);
}

protected function getRedirectUrl(): string 
{
    return $this->getResource()::getUrl('index');
}

}                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 


