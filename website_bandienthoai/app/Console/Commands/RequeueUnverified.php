<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Mail\EmailVerification;
use Illuminate\Support\Facades\Mail;

class RequeueUnverified extends Command
{
    protected $signature = 'queue:requeue-unverified {--afterCommit : dispatch with afterCommit}';
    protected $description = 'Enqueue verification emails for users with status = 0 (unverified).';

    public function handle()
    {
        $users = User::where('status', 0)->get();
        $count = 0;

        foreach ($users as $user) {
            $verificationUrl = route('verification.verify', ['id' => $user->id, 'hash' => sha1($user->active_code)]);
            $mailable = new EmailVerification($user->id, $user->username ?? '', $user->first_name ?? '', $user->last_name ?? '', $verificationUrl);
            Mail::to($user->email)->queue($mailable);
            $count++;
        }

        $this->info("Queued $count verification mailables for unverified users.");
        return 0;
    }
}
