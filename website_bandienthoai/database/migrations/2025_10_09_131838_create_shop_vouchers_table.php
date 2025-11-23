<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::create('shop_vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('voucher_code', 500)->unique();
            $table->string('voucher_name', 500);
            $table->text('description')->nullable();
            $table->unsignedInteger('uses')->default(0);
            $table->unsignedInteger('max_uses')->default(0);
            $table->unsignedInteger('max_uses_user')->default(0);
            $table->tinyInteger('type')->default(1);
            $table->double('discount_amount')->default(0);
            $table->boolean('is_fixed')->default(true);
            // Fixed timestamp
            $table->timestamp('start_date')->nullable()->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('end_date')->nullable()->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('shop_vouchers');
    }
};
