<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ShopCategory;

class ShopCategoriesSeeder extends Seeder
{
    public function run()
    {
        ShopCategory::create(['category_code' => 'DM002', 'category_name' => 'Điện thoại Samsung']);
    }
}
