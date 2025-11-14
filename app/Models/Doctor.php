<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Doctor extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        // Basic Details
        'name',
        'phone_number',
        'email',
        'password',
        'profile_photo',

        // Professional Details
        'professional_achievements',
        'medical_council_reg_no',
        'qualifications',
        'specialization',
        'experience',
        'current_hospital',
        'current_location',
        'preferred_work_type',
        'preferred_location',

        // Uploaded Documents
        'degree_certificate',
        'id_proof',
        'medical_registration_certificate',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get all job applications by this doctor
     */
    public function jobApplications()
    {
        return $this->hasMany(JobApplication::class);
    }

    /**
     * Get all job sessions for this doctor
     */
    public function jobSessions()
    {
        return $this->hasMany(JobSession::class);
    }

    /**
     * Get all payments received by this doctor
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get all ratings received by this doctor
     */
    public function ratings()
    {
        return $this->hasMany(Rating::class, 'doctor_id');
    }
}
