<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Providers\RouteServiceProvider; // Sửa namespace

class VerifyEmailController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $user = User::find($request->route('id'));

        if (!$user || hash('sha1', $user->active_code) !== $request->route('hash')) {
            return redirect()->route('login')->with('error', 'Link xác thực không hợp lệ hoặc đã hết hạn.');
        }

        if ($user->status) {
            // Already verified — send to the success page
            return redirect()->route('verification.success');
        }

        $user->update([
            'status' => 1,
            'active_code' => null,
        ]);

        event(new Verified($user));

        // Redirect to a friendly success page where the user can click to login
        return redirect()->route('verification.success');
    }
}
