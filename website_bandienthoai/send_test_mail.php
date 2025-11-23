<?php
// One-off test script to send a simple email using the app's mail settings.
// Usage: php send_test_mail.php you@example.com

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Mail;

$to = $argv[1] ?? null;
if (! $to) {
    echo "Usage: php send_test_mail.php you@example.com\n";
    exit(1);
}

try {
    Mail::raw('This is a test email from send_test_mail.php', function ($message) use ($to) {
        $message->to($to)->subject('Test email from Samsung Shop');
    });
    echo "Mail sent (no exception thrown). Check recipient inbox or mail logs.\n";
} catch (Exception $e) {
    echo "Exception while sending mail:\n" . $e->getMessage() . "\n";
    echo "Trace:\n" . $e->getTraceAsString() . "\n";
}
