<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Mail;

config([
    'mail.default' => 'smtp',
    'mail.mailers.smtp.transport' => 'smtp',
    'mail.mailers.smtp.host' => 'smtp.taximail.com',
    'mail.mailers.smtp.port' => 587,
    'mail.mailers.smtp.encryption' => 'tls',
    'mail.mailers.smtp.username' => 'sm2318024',
    'mail.mailers.smtp.password' => '4Foc0aSjLwyXEig',
    'mail.from.address' => 'no-reply@txec.sosecure.co.th',
    'mail.from.name' => 'TXEC System',
]);

try {
    Mail::raw('This is a test OTP from TXEC System: 123456', function ($message) {
        $message->to('thanawit.san@mtsc.co.th')
                ->subject('TXEC Registration OTP');
    });
    echo "SMTP Email sent successfully.\n";
} catch (\Exception $e) {
    echo "Error sending email: " . $e->getMessage() . "\n";
}
