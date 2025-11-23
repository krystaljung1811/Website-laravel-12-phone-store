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

class GitHubAuthController extends Controller
{
    public function redirectToGitHub()
    {
        return Socialite::driver('github')->redirect();
    }

    public function handleGitHubCallback(Request $request)
    {
        try {
            $githubUser = Socialite::driver('github')->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Lỗi xác thực GitHub: ' . $e->getMessage());
        }

        // Tìm user theo email (GitHub có thể không luôn cung cấp email trừ khi user công khai)
        $user = null;
        if ($githubUser->email) {
            $user = User::where('email', $githubUser->email)->first();
        }

        if (!$user) {
            // Tạo user mới
            $user = User::create([
                'username' => $this->generateUniqueUsername($githubUser->getName() ?? $githubUser->getNickname()),
                'first_name' => $githubUser->getName() ? explode(' ', $githubUser->getName())[0] ?? 'User' : 'User',
                'last_name' => $githubUser->getName() ? explode(' ', $githubUser->getName())[1] ?? '' : '',
                'email' => $githubUser->email ?? ($githubUser->getEmail() ?? 'github_' . $githubUser->getId() . '@temp.com'),  // Email tạm nếu thiếu
                'email_verified_at' => $githubUser->email ? now() : null,  // Chỉ verify nếu có email thật
                'avatar' => $githubUser->getAvatar(),  // GitHub cung cấp avatar
                'password' => Hash::make(Str::random(16)),
                'status' => 1,
            ]);

            $user->assignRole('customer');  // Spatie role

            // Lưu social login
            SocialLogin::create([
                'user_id' => $user->id,
                'provider' => 'github',
                'provider_id' => $githubUser->getId(),
                'name' => $githubUser->getName(),
                'email' => $githubUser->email,
                'avatar' => $githubUser->getAvatar(),
            ]);
        } else {
            // Cập nhật social login nếu chưa có
            $socialLogin = SocialLogin::where('provider', 'github')
                ->where('provider_id', $githubUser->getId())
                ->where('user_id', $user->id)
                ->first();

            if (!$socialLogin) {
                SocialLogin::create([
                    'user_id' => $user->id,
                    'provider' => 'github',
                    'provider_id' => $githubUser->getId(),
                    'name' => $githubUser->getName(),
                    'email' => $githubUser->email,
                    'avatar' => $githubUser->getAvatar(),
                ]);
            }

            if (!$user->status) {
                return redirect()->route('login')->with('error', 'Tài khoản bị khóa.');
            }
        }

        Auth::login($user, $request->filled('remember'));
        $request->session()->regenerate();
        $request->session()->flash('login_success', 'Đăng nhập bằng GitHub thành công!');

        return redirect()->intended(route('dashboard', absolute: false) ?? route('frontend.home'));
    }

    // Method helper cho username unique
    private function generateUniqueUsername($name)
    {
        $base = Str::slug($name ?? 'user');
        $username = $base;
        $counter = 1;
        while (User::where('username', $username)->exists()) {
            $username = $base . '_' . $counter++;
        }
        return $username;
    }
}
