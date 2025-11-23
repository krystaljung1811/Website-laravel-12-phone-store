<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('shop_product_variants', function (Blueprint $table) {
            $table->decimal('final_price', 15, 2)->nullable()->after('price_adjustment');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shop_product_variants', function (Blueprint $table) {
            $table->dropColumn('final_price');
        });
    }
};

