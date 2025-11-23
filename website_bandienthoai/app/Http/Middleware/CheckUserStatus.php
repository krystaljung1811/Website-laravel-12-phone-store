<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserStatus
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && ! Auth::user()->status) {
            Auth::logout();
            return redirect()->route('login')
                ->with('error', 'Tài khoản chưa được kích hoạt. Vui lòng kiểm tra email để xác thực.');
        }

        return $next($request);
    }
}
