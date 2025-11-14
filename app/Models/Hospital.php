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
}

