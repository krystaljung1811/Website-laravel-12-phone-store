<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('shop_product_variants', function (Blueprint $table) {
            // Mở rộng độ lớn để lưu giá trị hàng trăm triệu
            $table->decimal('price_adjustment', 15, 2)->default(0)->change();

            // Nếu bạn đã có cột final_price (tùy code controller), thì sửa luôn:
            if (Schema::hasColumn('shop_product_variants', 'final_price')) {
                $table->decimal('final_price', 15, 2)->nullable()->change();
            }
        });
    }

    public function down()
    {
        Schema::table('shop_product_variants', function (Blueprint $table) {
            $table->decimal('price_adjustment', 15, 2)->default(0)->change();

            if (Schema::hasColumn('shop_product_variants', 'final_price')) {
                $table->decimal('final_price', 15, 2)->nullable()->change();
            }
        });
    }
};
