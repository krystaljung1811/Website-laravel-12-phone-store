<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PasswordResetOtp extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'otp',
        'expires_at',
        'attempts',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    // Kiểm tra OTP hợp lệ (chưa hết hạn, attempts < 3)
    public function isValid(string $inputOtp): bool
    {
        if ($this->attempts >= 3 || $this->expires_at->lt(Carbon::now())) {
            return false;
        }

        if ($this->otp === $inputOtp) {
            $this->increment('attempts');
            $this->save();
            return true;
        }

        $this->increment('attempts');
        $this->save();
        return false;
    }

    // Xóa OTP sau khi dùng thành công
    public function deleteAfterUse(): void
    {
        $this->delete();
    }
}
