<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $fillable = [
        'job_requirement_id',
        'doctor_id',
        'status',
        'cover_letter',
        'proposed_rate',
        'available_date',
    ];

    protected $casts = [
        'available_date' => 'date',
        'proposed_rate' => 'decimal:2',
    ];

    /**
     * Get the job requirement this application is for
     */
    public function jobRequirement()
    {
        return $this->belongsTo(JobRequirement::class);
    }

    /**
     * Get the doctor who applied
     */
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}






