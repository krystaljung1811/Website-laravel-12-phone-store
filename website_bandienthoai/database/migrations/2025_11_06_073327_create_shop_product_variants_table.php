<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('shop_product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('shop_products')->onDelete('cascade');
            $table->string('color')->nullable(); // Ví dụ: 'Đen', 'Trắng'
            $table->string('ram_gb')->nullable(); // Ví dụ: '8GB', '12GB'
            $table->decimal('price_adjustment', 10, 2)->default(0); // Điều chỉnh giá cho variant (nếu có)
            $table->integer('quantity')->default(0); // Stock riêng cho variant
            $table->string('sku')->nullable(); // Mã SKU riêng nếu cần
            $table->timestamps();
        });

        // Index để query nhanh
        Schema::table('shop_product_variants', function (Blueprint $table) {
            $table->index(['product_id', 'color', 'ram_gb']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('shop_product_variants');
    }
};
