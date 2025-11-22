<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class EmailVerification extends Model
{
    protected $fillable = [
        'email',
        'otp',
        'type',
        'verified',
        'expires_at',
    ];

    protected $casts = [
        'verified' => 'boolean',
        'expires_at' => 'datetime',
    ];

    /**
     * Check if OTP is expired
     */
    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    /**
     * Mark as verified
     */
    public function markAsVerified(): void
    {
        $this->update(['verified' => true]);
    }

    /**
     * Generate a 6-digit OTP
     */
    public static function generateOtp(): string
    {
        return str_pad((string) rand(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    /**
     * Create or update OTP for email
     */
    public static function createOrUpdateOtp(string $email, string $type = 'doctor'): self
    {
        // Delete old unverified OTPs for this email
        self::where('email', $email)
            ->where('type', $type)
            ->where('verified', false)
            ->delete();

        // Create new OTP
        return self::create([
            'email' => $email,
            'otp' => self::generateOtp(),
            'type' => $type,
            'verified' => false,
            'expires_at' => Carbon::now()->addMinutes(10), // OTP expires in 10 minutes
        ]);
    }

    /**
     * Verify OTP
     */
    public static function verifyOtp(string $email, string $otp, string $type = 'doctor'): bool
    {
        $verification = self::where('email', $email)
            ->where('otp', $otp)
            ->where('type', $type)
            ->where('verified', false)
            ->first();

        if (!$verification) {
            return false;
        }

        if ($verification->isExpired()) {
            return false;
        }

        $verification->markAsVerified();
        return true;
    }

    /**
     * Check if OTP is valid for registration (can be verified or unverified, but not expired)
     */
    public static function isValidForRegistration(string $email, string $otp, string $type = 'doctor'): bool
    {
        $verification = self::where('email', $email)
            ->where('otp', $otp)
            ->where('type', $type)
            ->first();

        if (!$verification) {
            return false;
        }

        if ($verification->isExpired()) {
            return false;
        }

        // OTP is valid if it exists and is not expired (can be verified or unverified)
        return true;
    }
}
