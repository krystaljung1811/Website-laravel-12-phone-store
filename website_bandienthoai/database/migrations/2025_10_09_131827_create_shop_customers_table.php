<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('shop_customers', function (Blueprint $table) {
            $table->id();
            // Fixed: Chỉ định tên bảng
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('code', 255);
            $table->string('company', 255)->nullable();
            $table->string('phone', 25)->nullable();
            $table->string('billing_address', 500)->nullable();
            $table->string('shipping_address', 500)->nullable();
            $table->string('city', 255)->nullable();
            $table->string('state', 255)->nullable();
            $table->string('postal_code', 15)->nullable();
            $table->string('country', 255)->nullable();
            $table->tinyInteger('status')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('shop_customers');
    }
};
