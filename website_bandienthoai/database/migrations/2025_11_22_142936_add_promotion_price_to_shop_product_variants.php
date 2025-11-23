<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('shop_product_variants', function (Blueprint $table) {
            $table->decimal('promotion_price', 15, 2)->nullable()->after('price_adjustment'); // Giá khuyến mãi riêng cho variant
        });
    }

    public function down()
    {
        Schema::table('shop_product_variants', function (Blueprint $table) {
            $table->dropColumn('promotion_price');
        });
    }
};
