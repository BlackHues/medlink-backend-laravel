<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobSession extends Model
{
    protected $fillable = [
        'job_requirement_id',
        'doctor_id',
        'hospital_id',
        'session_date',
        'start_time',
        'end_time',
        'status',
        'payment_amount',
        'payment_status',
        'notes',
        'hospital_confirmed',
        'doctor_confirmed',
        'approved_at',
        'check_in_time',
        'check_in_latitude',
        'check_in_longitude',
        'check_in_verified',
        'current_latitude',
        'current_longitude',
        'location_updated_at',
    ];

    protected $casts = [
        'session_date' => 'date',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'payment_amount' => 'decimal:2',
        'hospital_confirmed' => 'boolean',
        'doctor_confirmed' => 'boolean',
        'approved_at' => 'datetime',
        'check_in_time' => 'datetime',
        'check_in_latitude' => 'decimal:8',
        'check_in_longitude' => 'decimal:8',
        'check_in_verified' => 'boolean',
        'current_latitude' => 'decimal:8',
        'current_longitude' => 'decimal:8',
        'location_updated_at' => 'datetime',
    ];

    /**
     * Get the job requirement
     */
    public function jobRequirement()
    {
        return $this->belongsTo(JobRequirement::class);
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

    /**
     * Get payments for this session
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get ratings for this session
     */
    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    /**
     * Get attendance record for this session
     */
    public function attendance()
    {
        return $this->hasOne(Attendance::class);
    }

    /**
     * Get disputes for this session
     */
    public function disputes()
    {
        return $this->hasMany(Dispute::class);
    }
}




