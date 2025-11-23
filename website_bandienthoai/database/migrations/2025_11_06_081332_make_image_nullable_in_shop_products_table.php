<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('shop_products', function (Blueprint $table) {
            $table->string('image', 500)->nullable()->change();  // ✅ Làm nullable, cho phép null
        });
    }

    public function down()
    {
        Schema::table('shop_products', function (Blueprint $table) {
            $table->string('image', 500)->nullable(false)->change();  // Rollback nếu cần
        });
    }
};
