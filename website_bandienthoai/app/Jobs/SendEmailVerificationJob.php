<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\EmailVerification;
use App\Models\User;

class SendEmailVerificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $userId;
    public $email;
    public $firstName;
    public $lastName;
    public $verificationUrl;

    /**
     * Create a new job instance.
     */
    public function __construct(int $userId, string $email, string $firstName = '', string $lastName = '', ?string $verificationUrl = null)
    {
        $this->userId = $userId;
        $this->email = $email;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->verificationUrl = $verificationUrl;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        // Double-check user still exists and email matches; if not, log and abort gracefully.
        try {
            $user = User::find($this->userId);
            if (!$user) {
                Log::warning("SendEmailVerificationJob: user id={$this->userId} not found; skipping.");
                return;
            }

            // If email changed, prefer current user email unless an explicit email was provided
            $to = $this->email ?: $user->email;

            // Build a mailable using primitives — include username for personalization
            $verification = $this->verificationUrl ?? route('verification.verify', ['id' => $user->id, 'hash' => sha1($user->active_code)]);
            $mailable = new EmailVerification($this->userId, $user->username ?? '', $this->firstName ?? $user->first_name ?? '', $this->lastName ?? $user->last_name ?? '', $verification);

            // Send the mail synchronously from within the queued job so Laravel's queue retry system handles failures.
            Mail::to($to)->send($mailable);

            Log::info("SendEmailVerificationJob: email sent to {$to} for user_id={$this->userId}");
        } catch (\Throwable $e) {
            // Let the exception bubble up so the queue worker can retry according to configured retry logic.
            Log::error('SendEmailVerificationJob error: ' . $e->getMessage());
            throw $e;
        }
    }
}
