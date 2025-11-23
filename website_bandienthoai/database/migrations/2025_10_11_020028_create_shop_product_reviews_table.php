<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('shop_product_reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');  // Đảm bảo có
            $table->unsignedBigInteger('customer_id');  // Đảm bảo có
            $table->integer('rating')->between(1, 5);
            $table->text('comment')->nullable();
            $table->timestamps();

            $table->foreign('product_id')->references('id')->on('shop_products')->onDelete('cascade');
            $table->foreign('customer_id')->references('id')->on('shop_customers')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('shop_product_reviews');
    }
};
