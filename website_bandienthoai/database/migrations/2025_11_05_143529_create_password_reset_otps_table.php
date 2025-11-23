<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('password_reset_otps', function (Blueprint $table) {
            $table->id();
            $table->string('email')->index();  // Email user
            $table->string('otp', 6);  // OTP 6 chữ số
            $table->timestamp('expires_at');  // Hết hạn sau 5 phút
            $table->integer('attempts')->default(0);  // Số lần thử (max 3)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('password_reset_otps');
    }
};
