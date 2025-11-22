<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $fillable = [
        'job_session_id',
        'hospital_id',
        'doctor_id',
        'rating',
        'review',
        'rated_by',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    /**
     * Get the job session
     */
    public function jobSession()
    {
        return $this->belongsTo(JobSession::class);
    }

    /**
     * Get the hospital
     */
    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    /**
     * Get the doctor
     */
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}




