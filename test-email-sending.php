<?php
/**
 * Quick Email Test Script
 * Run: php test-email-sending.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Mail;
use App\Mail\OtpVerificationMail;

echo "==========================================\n";
echo "Testing Email Sending\n";
echo "==========================================\n\n";

$testEmail = $argv[1] ?? 'arjunh2194@gmail.com';
$testOtp = '123456';

echo "Mail Configuration:\n";
echo "  Mailer: " . config('mail.default') . "\n";
echo "  From: " . config('mail.from.address') . "\n";
echo "  SMTP Host: " . config('mail.mailers.smtp.host') . "\n";
echo "  SMTP Port: " . config('mail.mailers.smtp.port') . "\n";
echo "  SMTP Username: " . config('mail.mailers.smtp.username') . "\n";
echo "  SMTP Password: " . (config('mail.mailers.smtp.password') ? 'SET' : 'NOT SET') . "\n\n";

echo "Sending test email to: $testEmail\n";
echo "Test OTP: $testOtp\n\n";

try {
    Mail::to($testEmail)->send(new OtpVerificationMail($testOtp, 'Test User', 'doctor'));
    
    echo "✅ Email sent successfully!\n";
    echo "\n";
    echo "If using 'log' mailer, check: storage/logs/laravel.log\n";
    echo "If using 'smtp' mailer, check your inbox!\n";
    
} catch (\Exception $e) {
    echo "❌ Failed to send email:\n";
    echo "Error: " . $e->getMessage() . "\n";
    echo "\n";
    echo "Stack trace:\n";
    echo $e->getTraceAsString() . "\n";
}

