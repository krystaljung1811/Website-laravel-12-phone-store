<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Update shop_products.price and promotion_price
        DB::statement("ALTER TABLE `shop_products` MODIFY `price` DECIMAL(16,2) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE `shop_products` MODIFY `promotion_price` DECIMAL(16,2) NULL");

        // Update shop_order_items.price
        DB::statement("ALTER TABLE `shop_order_items` MODIFY `price` DECIMAL(16,2) NOT NULL DEFAULT 0");
    }

    public function down()
    {
        DB::statement("ALTER TABLE `shop_products` MODIFY `price` DECIMAL(10,2) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE `shop_products` MODIFY `promotion_price` DECIMAL(10,2) NULL");
        DB::statement("ALTER TABLE `shop_order_items` MODIFY `price` DECIMAL(10,2) NOT NULL DEFAULT 0");
    }
};
