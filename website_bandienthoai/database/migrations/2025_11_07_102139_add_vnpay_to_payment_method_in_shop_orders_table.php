<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('shop_orders', function (Blueprint $table) {
            // ✅ Alter ENUM để thêm 'vnpay' (giả sử ENUM gốc là ['cash','card','transfer','momo'])
            $table->enum('payment_method', ['cash', 'card', 'transfer', 'momo', 'vnpay'])->change()
                ->default('cash');  // Giữ default nếu có
        });
    }

    public function down()
    {
        Schema::table('shop_orders', function (Blueprint $table) {
            // Rollback: Xóa 'vnpay' khỏi ENUM
            $table->enum('payment_method', ['cash', 'card', 'transfer', 'momo'])->change()
                ->default('cash');
        });
    }
};
