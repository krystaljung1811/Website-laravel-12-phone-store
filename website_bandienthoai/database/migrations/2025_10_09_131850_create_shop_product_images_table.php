<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('shop_product_images', function (Blueprint $table) {
            $table->id();
            // Fixed: Chỉ định tên bảng
            $table->foreignId('product_id')->constrained('shop_products')->onDelete('cascade');
            $table->string('image', 500);
        });
    }

    public function down()
    {
        Schema::dropIfExists('shop_product_images');
    }
};
