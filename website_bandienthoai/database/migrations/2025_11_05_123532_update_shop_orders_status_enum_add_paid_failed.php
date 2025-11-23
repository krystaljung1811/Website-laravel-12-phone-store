<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Thêm 'paid' và 'failed' vào enum bằng cách tạo enum mới tạm thời
        DB::statement("ALTER TABLE `shop_orders` MODIFY `status` ENUM('pending', 'confirmed', 'shipped', 'delivered', 'cancelled', 'paid', 'failed') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE `shop_orders` MODIFY `status` ENUM('pending', 'confirmed', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending'");
    }
};
