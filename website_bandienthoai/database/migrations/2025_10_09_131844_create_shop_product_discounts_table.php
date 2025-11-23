<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::create('shop_product_discounts', function (Blueprint $table) {
            $table->id();
            // Chỉ 1 dòng product_id, không duplicate
            $table->foreignId('product_id')->constrained('shop_products')->onDelete('cascade');
            $table->string('discount_name', 500);
            $table->double('discount_amount')->default(0);
            $table->boolean('is_fixed')->default(false);
            // Fixed timestamp nullable + default
            $table->timestamp('start_date')->nullable()->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('end_date')->nullable()->default(DB::raw('CURRENT_TIMESTAMP'));
        });
    }

    public function down()
    {
        Schema::dropIfExists('shop_product_discounts');
    }
};
