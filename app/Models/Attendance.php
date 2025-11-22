<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'job_session_id',
        'doctor_id',
        'hospital_id',
        'check_in_method',
        'check_in_time',
        'check_in_latitude',
        'check_in_longitude',
        'check_in_qr_code',
        'check_in_notes',
        'check_out_method',
        'check_out_time',
        'check_out_latitude',
        'check_out_longitude',
        'check_out_qr_code',
        'check_out_notes',
        'status',
        'hospital_verified',
        'verification_notes',
    ];

    protected $casts = [
        'check_in_time' => 'datetime',
        'check_out_time' => 'datetime',
        'check_in_latitude' => 'decimal:8',
        'check_in_longitude' => 'decimal:8',
        'check_out_latitude' => 'decimal:8',
        'check_out_longitude' => 'decimal:8',
        'hospital_verified' => 'boolean',
    ];

    /**
     * Get the job session
     */
    public function jobSession()
    {
        return $this->belongsTo(JobSession::class);
    }

    /**
     * Get the doctor
     */
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    /**
     * Get the hospital
     */
    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }
}

