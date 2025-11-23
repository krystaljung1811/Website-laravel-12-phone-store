<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Cập nhật enum để thêm 'paid', 'failed', 'completed'
        DB::statement("ALTER TABLE `shop_orders` MODIFY `status` ENUM('pending', 'paid', 'failed', 'confirmed', 'shipped', 'delivered', 'completed', 'cancelled') DEFAULT 'pending'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `shop_orders` MODIFY `status` ENUM('pending', 'confirmed', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending'");
    }
};
