<?php

use Illuminate\Support\Facades\Route;
use App\Models\EmailVerification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpVerificationMail;

// Debug routes for OTP testing
Route::prefix('debug')->group(function () {
    
    // Check OTP status for an email
    Route::get('/otp-status/{email}', function ($email) {
        $verification = EmailVerification::where('email', $email)
            ->orderBy('created_at', 'desc')
            ->first();
        
        if (!$verification) {
            return response()->json([
                'status' => false,
                'message' => 'No OTP found for this email',
            ]);
        }
        
        return response()->json([
            'status' => true,
            'email' => $verification->email,
            'otp' => $verification->otp,
            'type' => $verification->type,
            'verified' => $verification->verified,
            'expires_at' => $verification->expires_at,
            'is_expired' => $verification->isExpired(),
            'created_at' => $verification->created_at,
        ]);
    });
    
    // Test email sending
    Route::get('/test-email/{email}', function ($email) {
        try {
            $otp = EmailVerification::generateOtp();
            Mail::to($email)->send(new OtpVerificationMail($otp, 'Test User', 'doctor'));
            
            return response()->json([
                'status' => true,
                'message' => 'Test email sent successfully',
                'otp' => $otp,
                'mail_config' => [
                    'mailer' => config('mail.default'),
                    'from_address' => config('mail.from.address'),
                    'from_name' => config('mail.from.name'),
                    'host' => config('mail.mailers.smtp.host'),
                    'port' => config('mail.mailers.smtp.port'),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to send email',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ], 500);
        }
    });
    
    // Check mail configuration
    Route::get('/mail-config', function () {
        return response()->json([
            'default_mailer' => config('mail.default'),
            'from_address' => config('mail.from.address'),
            'from_name' => config('mail.from.name'),
            'smtp_host' => config('mail.mailers.smtp.host'),
            'smtp_port' => config('mail.mailers.smtp.port'),
            'smtp_username' => config('mail.mailers.smtp.username') ? '***' : null,
            'smtp_password' => config('mail.mailers.smtp.password') ? '***' : null,
            'log_channel' => config('mail.mailers.log.channel'),
        ]);
    });
    
    // View recent OTPs
    Route::get('/recent-otps', function () {
        $otps = EmailVerification::orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($otp) {
                return [
                    'email' => $otp->email,
                    'otp' => $otp->otp,
                    'type' => $otp->type,
                    'verified' => $otp->verified,
                    'expires_at' => $otp->expires_at,
                    'is_expired' => $otp->isExpired(),
                    'created_at' => $otp->created_at,
                ];
            });
        
        return response()->json([
            'status' => true,
            'count' => $otps->count(),
            'otps' => $otps,
        ]);
    });
});
