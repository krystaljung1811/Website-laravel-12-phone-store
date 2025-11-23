<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ShopSupplier;

class ShopSuppliersSeeder extends Seeder
{
    public function run()
    {
        ShopSupplier::create([
            'supplier_code' => 'SUP8',
            'supplier_name' => 'Samsung',
            'image' => 'suppliers/samsung.jpg',
        ]);
    }
}
