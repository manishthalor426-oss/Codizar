<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;


class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $permissions = 
    [

              // User permission
                 'user.view', 'user.create', 'user.edit', 'user.delete',

             //business
                'business.view', 'business.create', 'business.edit', 'business.delete',

            // Customer permission
               'view customer', 'create customer', 'edit customer', 'delete customer',

           // Supplier permission
              'supplier.view', 'supplier.create', 'supplier.edit', 'supplier.delete',

           // Category permission
              'category.view', 'category.edit', 'category.create', 'category.delete',

            // Expense category permission
              'exp-category.view', 'exp-category.create', 'exp-category.edit',
              'exp-category.delete',

            // Expense permission
              'Expense.view', 'Expense.create', 'Expense.edit', 'Expense.delete',

            // Product permission
              'product.view', 'product.create', 'product.edit', 'product.delete',

            // Purchse permission
              'Purchase.view', 'Purchase.create', 'Purchase.edit', 'Purchase.delete',

            // Purchase Return permission
              'PurchaseReturn.view', 'PurchaseReturn.create', 'PurchaseReturn.edit', 'PurchaseReturn.delete',

            // Quotation permission
              'Quotation.view', 'Quotation.create', 'Quotation.edit', 'Quotation.delete',

            // Sale permission
               'Sale.view', 'Sale.create', 'Sale.edit', 'Sale.delete',

            // Sale return permission
               'SaleReturn.view', 'SaleReturn.create', 'SaleReturn.edit','SaleReturn.delete',

             //  Adjustment permission
               'Adjustment.view', 'Adjustment.create', 'Adjustment.edit', 'Adjustment.delete',                            

    ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }
    }
    
}
