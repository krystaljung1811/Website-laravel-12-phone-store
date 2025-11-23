<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PasswordResetOtp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OtpVerificationController extends Controller
{
    public function create(Request $request): View
    {
        return view('auth.otp-verify', ['email' => $request->email]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'string', 'size:6'],
        ]);

        $otpRecord = PasswordResetOtp::where('email', $request->email)->first();

        if (!$otpRecord || !$otpRecord->isValid($request->otp)) {
            return back()->withErrors(['otp' => 'OTP không hợp lệ hoặc hết hạn. Thử lại.']);
        }

        // Xóa OTP sau khi dùng thành công
        $otpRecord->deleteAfterUse();

        // Redirect đến trang reset password với email
        return redirect()->route('password.reset', ['email' => $request->email])
            ->with('status', 'OTP xác nhận thành công!');
    }
}
