<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log; // Thêm Log facade
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use App\Mail\EmailVerification;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => ['required', 'string', 'max:191', 'unique:' . User::class],
            'first_name' => ['required', 'string', 'max:191'],
            'last_name' => ['required', 'string', 'max:191'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:191', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'username.unique' => 'Username đã tồn tại, vui lòng chọn username khác.',
            'email.unique' => 'Email đã tồn tại, vui lòng sử dụng email khác.',
        ]);

        $user = User::create([
            'username' => $request->username,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'status' => 0,
            'active_code' => Str::random(60),
        ]);

        try {
            // Build verification URL and queue email so worker will send it asynchronously.
            $verificationUrl = route('verification.verify', ['id' => $user->id, 'hash' => sha1($user->active_code)]);
            // Use (id, username, firstName, lastName, verificationUrl) signature
            $mailable = new EmailVerification($user->id, $user->username, $user->first_name, $user->last_name, $verificationUrl);
            Mail::to($user->email)->queue($mailable);
            Log::info('Verification email queued for: ' . $user->email . ' (user_id=' . $user->id . ')');
        } catch (\Exception $e) {
            Log::error('Queueing verification email failed: ' . $e->getMessage());
        }

        return redirect()->route('login')->with('success', 'Đăng ký thành công! Vui lòng kiểm tra email để kích hoạt tài khoản.');
    }
}
