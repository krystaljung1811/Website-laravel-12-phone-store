<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * We'll run a raw ALTER TABLE statement to change the column precision
     * to DECIMAL(16,2). This avoids the need for the doctrine/dbal package.
     *
     * Note: Adjust the table/column names if your schema differs.
     *
     * @return void
     */
    public function up()
    {
        // Use DB::statement to alter column precision directly
        DB::statement("ALTER TABLE `shop_orders` MODIFY `total_amount` DECIMAL(16,2) NOT NULL DEFAULT 0");
    }

    /**
     * Reverse the migrations.
     *
     * Revert the column back to DECIMAL(10,2) to match previous schema.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("ALTER TABLE `shop_orders` MODIFY `total_amount` DECIMAL(10,2) NOT NULL DEFAULT 0");
    }
};
