<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('shop_products', function (Blueprint $table) {
            $table->id();
            $table->string('product_code', 50);
            $table->string('product_name', 500);
            $table->string('image', 500);
            $table->text('short_description');
            $table->longText('full_description');
            $table->decimal('price', 10, 2);
            $table->decimal('promotion_price', 10, 2)->nullable();
            $table->string('quantity', 10);
            $table->decimal('weight', 8, 2)->default(0);
            $table->boolean('status_active')->default(true);
            $table->boolean('status_featured')->default(false);
            // Fixed: Chỉ định tên bảng rõ ràng
            $table->foreignId('category_id')->constrained('shop_categories')->onDelete('cascade');
            $table->foreignId('supplier_id')->constrained('shop_suppliers')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('shop_products');
    }
};
