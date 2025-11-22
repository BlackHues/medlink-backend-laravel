<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Hospital extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone_number',
        'address',
        'logo_path',
        'latitude',
        'longitude',
        'license_number',
        'license_status',
        'license_verified_at',
        'license_document',
        'verification_status',
        'verification_notes',
        'verified_at',
        'verified_by',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'license_verified_at' => 'datetime',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    /**
     * Get all job requirements posted by this hospital
     */
    public function jobRequirements()
    {
        return $this->hasMany(JobRequirement::class);
    }

    /**
     * Get all job sessions for this hospital
     */
    public function jobSessions()
    {
        return $this->hasMany(JobSession::class);
    }

    /**
     * Get all payments made by this hospital
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get all ratings given by this hospital
     */
    public function ratings()
    {
        return $this->hasMany(Rating::class, 'hospital_id');
    }

    /**
     * Get all attendance records for this hospital
     */
    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Get all disputes involving this hospital
     */
    public function disputes()
    {
        return $this->hasMany(Dispute::class);
    }

    /**
     * Get the admin who verified this hospital
     */
    public function verifiedBy()
    {
        return $this->belongsTo(Admin::class, 'verified_by');
    }

    /**
     * Get notifications for this hospital
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class, 'user_id')
            ->where('user_type', 'hospital')
            ->orderBy('created_at', 'desc');
    }

    /**
     * Get unread notifications count
     */
    public function unreadNotificationsCount()
    {
        return $this->notifications()->where('is_read', false)->count();
    }

    /**
     * Check if hospital is verified (approved)
     */
    public function isVerified(): bool
    {
        return $this->verification_status === 'approved';
    }

    /**
     * Check if hospital verification is pending
     */
    public function isPendingVerification(): bool
    {
        return $this->verification_status === 'pending';
    }

    /**
     * Check if hospital verification is rejected
     */
    public function isRejected(): bool
    {
        return $this->verification_status === 'rejected';
    }
}

