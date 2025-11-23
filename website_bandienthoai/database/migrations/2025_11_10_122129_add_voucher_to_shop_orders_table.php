<?php
// Tạo file migration: php artisan make:migration add_voucher_to_shop_orders_table
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('shop_orders', function (Blueprint $table) {
            $table->string('voucher_code')->nullable()->after('notes');
            $table->decimal('discount_amount', 10, 2)->default(0)->after('voucher_code');
        });
    }

    public function down()
    {
        Schema::table('shop_orders', function (Blueprint $table) {
            $table->dropColumn(['voucher_code', 'discount_amount']);
        });
    }
};
