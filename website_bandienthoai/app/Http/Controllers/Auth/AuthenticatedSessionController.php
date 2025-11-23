<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Handle an incoming authentication request.
     */
    public function create()
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();  // Giữ nguyên nếu LoginRequest có method authenticate, nhưng fix nếu không

        $request->session()->regenerate();

        $request->session()->flash('login_success', 'Đăng nhập thành công!');

        return redirect()->intended(route('dashboard', absolute: false) ?? route('frontend.home'));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $request->session()->flash('logged_out', 'Bạn đã đăng xuất thành công!');

        $notification = __($request->has('from') ? 'Đăng xuất thành công.' : 'Đăng xuất thành công.');

        return redirect('/frontend')->with('status', $notification);
    }
}
