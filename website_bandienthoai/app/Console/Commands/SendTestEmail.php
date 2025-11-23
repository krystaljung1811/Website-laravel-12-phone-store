<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\SimpleTestMail;

class SendTestEmail extends Command
{
    protected $signature = 'mail:test {to : recipient email} {--queue : dispatch to queue}';
    protected $description = 'Send a simple test email to verify SMTP and queue worker.';

    public function handle()
    {
        $to = $this->argument('to');
        $mailable = new SimpleTestMail();

        if ($this->option('queue')) {
            Mail::to($to)->queue($mailable);
            $this->info("Queued test mail to $to");
        } else {
            Mail::to($to)->send($mailable);
            $this->info("Sent test mail to $to");
        }

        return 0;
    }
}
