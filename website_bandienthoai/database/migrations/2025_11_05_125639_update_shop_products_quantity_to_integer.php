<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Convert string to integer (assume current data is numeric string)
        DB::statement('ALTER TABLE shop_products MODIFY quantity INTEGER DEFAULT 0');

        // Nếu cần reset/default, uncomment:
        // DB::table('shop_products')->update(['quantity' => 0]);
    }

    public function down()
    {
        DB::statement('ALTER TABLE shop_products MODIFY quantity VARCHAR(10)');
    }
};
