<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ShopProduct;
use App\Models\ShopCategory;
use App\Models\ShopSupplier;

class ShopProductsSamsungSeeder extends Seeder
{
    public function run()
    {
        $supplier = ShopSupplier::where('supplier_code', 'SUP8')->first();
        $category = ShopCategory::where('category_code', 'DM002')->first();

        ShopProduct::create([
            'product_code' => 'SP001',
            'product_name' => 'Samsung Galaxy Z Fold6',
            'image' => 'products/galaxy_zfold6.jpg',
            'short_description' => 'Điện thoại gập cao cấp',
            'full_description' => 'Màn hình gập 7.6 inch, chip Snapdragon 8 Gen 3',
            'price' => 40000000,
            'quantity' => '10',
            'weight' => 0.25,
            'status_active' => true,
            'status_featured' => true,
            'category_id' => $category->id,
            'supplier_id' => $supplier->id,
        ]);

        ShopProduct::create([
            'product_code' => 'SP002',
            'product_name' => 'Samsung Galaxy S24 Ultra',
            'image' => 'products/galaxy_s24ultra.jpg',
            'short_description' => 'Flagship mạnh mẽ',
            'full_description' => 'Camera 200MP, pin 5000mAh',
            'price' => 30000000,
            'quantity' => '15',
            'weight' => 0.23,
            'status_active' => true,
            'category_id' => $category->id,
            'supplier_id' => $supplier->id,
        ]);
    }
}
