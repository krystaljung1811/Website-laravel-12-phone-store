<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Mail\ForgotPasswordMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ], [
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không hợp lệ.',
            'email.exists' => 'Email không tồn tại.',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email không tồn tại.']);
        }

        // Tạo mật khẩu tạm thời (8 ký tự random)
        $tempPassword = Str::random(8);
        $hashedTempPassword = Hash::make($tempPassword);

        // Update mật khẩu tạm cho user
        $user->update([
            'password' => $hashedTempPassword,
        ]);

        try {
            // Gửi email với mật khẩu tạm
            Mail::to($user->email)->send(new ForgotPasswordMail($user, $tempPassword));

            return back()->with('status', 'Mật khẩu tạm thời đã được gửi qua email!');
        } catch (\Exception $e) {
            // Log lỗi nếu gửi mail fail
            Log::error('Gửi email quên mật khẩu thất bại: ' . $e->getMessage());

            return back()->withErrors(['email' => 'Lỗi gửi email. Vui lòng thử lại sau.']);
        }
    }
}
