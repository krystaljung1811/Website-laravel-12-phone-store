<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log; // Thêm Log facade
use App\Mail\EmailVerification;

class EmailVerificationNotificationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        if ($request->user()->status) {
            return redirect()->intended(RouteServiceProvider::HOME);
        }

        // Debug: Log để kiểm tra
        Log::info('Resending email for: ' . $request->user()->email);
        try {
            // Pass the User model directly; EmailVerification constructor accepts User instances.
            Mail::to($request->user()->email)->queue(new EmailVerification($request->user()));
            Log::info('Email queued for resend: ' . $request->user()->email);
        } catch (\Exception $e) {
            Log::error('Email resend queue failed: ' . $e->getMessage());
            throw $e;
        }

        return back()->with('status', 'verification-link-sent');
    }
}
