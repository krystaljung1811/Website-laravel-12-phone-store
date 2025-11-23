<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        // Permissions hiện tại
        Permission::firstOrCreate(['name' => 'backend-view']);
        Permission::firstOrCreate(['name' => 'suppliers-view']);

        // Permissions mới cho Categories
        Permission::firstOrCreate(['name' => 'categories-view']);
        Permission::firstOrCreate(['name' => 'categories-create']);
        Permission::firstOrCreate(['name' => 'categories-edit']);
        Permission::firstOrCreate(['name' => 'categories-delete']);

        // Permissions mới cho Products
        Permission::firstOrCreate(['name' => 'products-view']);
        Permission::firstOrCreate(['name' => 'products-create']);
        Permission::firstOrCreate(['name' => 'products-edit']);
        Permission::firstOrCreate(['name' => 'products-delete']);

        // Permissions mới cho News
        Permission::firstOrCreate(['name' => 'news-view']);
        Permission::firstOrCreate(['name' => 'news-create']);
        Permission::firstOrCreate(['name' => 'news-edit']);
        Permission::firstOrCreate(['name' => 'news-delete']);

        Permission::firstOrCreate(['name' => 'orders-view']);   // Xem danh sách & chi tiết
        Permission::firstOrCreate(['name' => 'orders-edit']);   // Cập nhật trạng thái, giao hàng
        Permission::firstOrCreate(['name' => 'orders-delete']); // Xóa đơn hàng

        // Permission đặc biệt cho full access
        Permission::firstOrCreate(['name' => 'all-permissions']);
    }
}
