<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run()
    {
        // Role admin: Gán full access
        $admin = Role::firstOrCreate(['name' => 'administrator']);
        $admin->givePermissionTo('all-permissions'); // Chỉ cần 1 permission này

        // Role customer
        Role::firstOrCreate(['name' => 'customer']);

        // Role staff
        $staff = Role::firstOrCreate(['name' => 'staff']);
        $staff->givePermissionTo([
            'backend-view',
            'categories-view',
            'categories-create',
            'categories-edit',
            'categories-delete',
            'products-view',
            'products-create',
            'products-edit',
            'products-delete',
            'news-view',
            'news-create',
            'news-edit',
            'news-delete',
            'orders-view',
            'orders-edit',
            'orders-delete',
        ]);
    }
}
