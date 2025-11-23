<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsActiveToShopVouchersTable extends Migration
{
    public function up()
    {
        Schema::table('shop_vouchers', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('end_date');
        });
    }

    public function down()
    {
        Schema::table('shop_vouchers', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
}
