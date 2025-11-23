<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use App\Models\SocialLogin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Lỗi xác thực Google: ' . $e->getMessage());
        }

        // Tìm user theo email, hoặc tạo mới
        $user = User::where('email', $googleUser->getEmail())->first();

        if (!$user) {
            // Tạo user mới nếu chưa tồn tại
            $user = User::create([
                'username' => Str::slug($googleUser->getName() . '_' . Str::random(4)), // Tạo username tạm, bạn có thể chỉnh
                'first_name' => explode(' ', $googleUser->getName())[0] ?? 'User',
                'last_name' => explode(' ', $googleUser->getName())[1] ?? '',
                'email' => $googleUser->getEmail(),
                'email_verified_at' => now(), // Google đã verify email
                'password' => Hash::make(Str::random(16)), // Password tạm, không dùng cho login thường
                'status' => 1, // Active
            ]);

            // Gán role mặc định 'customer' (giả sử bạn có role này)
            $user->assignRole('customer'); // Sử dụng Spatie

            // Lưu social login
            SocialLogin::create([
                'user_id' => $user->id,
                'provider' => 'google',
                'provider_id' => $googleUser->getId(),
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'avatar' => $googleUser->getAvatar(),
            ]);
        } else {
            // Cập nhật social login nếu chưa có
            $socialLogin = SocialLogin::where('provider', 'google')
                ->where('provider_id', $googleUser->getId())
                ->where('user_id', $user->id)
                ->first();

            if (!$socialLogin) {
                SocialLogin::create([
                    'user_id' => $user->id,
                    'provider' => 'google',
                    'provider_id' => $googleUser->getId(),
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'avatar' => $googleUser->getAvatar(),
                ]);
            }

            // Nếu user bị khóa, không cho login
            if (!$user->status) {
                return redirect()->route('login')->with('error', 'Tài khoản của bạn đã bị khóa.');
            }
        }

        // Login user
        Auth::login($user, $request->filled('remember'));

        $request->session()->regenerate();
        $request->session()->flash('login_success', 'Đăng nhập bằng Google thành công!');

        return redirect()->intended(route('dashboard', absolute: false) ?? route('frontend.home'));
    }
}
