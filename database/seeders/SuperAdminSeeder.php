<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    

      $superAdminRole = Role::firstOrCreate([
            'name'=> 'Super Admin',
        ]);

        $superAdminUser = User::firstOrCreate([
             'name'  => 'Super Admin',
             'email' => 'admin@codizar.com',
             'password' => bcrypt('manish@321'),
        ]);

         if(! $superAdminUser->hasRole('Super Admin')){
            $superAdminUser->assignRole($superAdminRole);
         }
    }
}
