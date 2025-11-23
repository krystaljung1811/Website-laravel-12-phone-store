<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Narrow the user type so static analyzers (Intelephense) know
        // that hasRole() exists on the returned object.
        $user = Auth::user();
        if (!Auth::check() || !($user instanceof User) || !$user->hasRole('administrator')) {
            // Nếu không phải admin, chuyển hướng hoặc trả về lỗi
            abort(403, 'Bạn không có quyền truy cập trang này.');
        }

        return $next($request);
    }
}
