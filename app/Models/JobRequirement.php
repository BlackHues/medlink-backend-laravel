<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobRequirement extends Model
{
    protected $fillable = [
        'hospital_id',
        'department',
        'work_type',
        'required_sessions',
        'description',
        'location_name',
        'latitude',
        'longitude',
        'address',
        'salary_range_min',
        'salary_range_max',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'salary_range_min' => 'decimal:2',
        'salary_range_max' => 'decimal:2',
    ];

    /**
     * Get the hospital that posted this requirement
     */
    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    /**
     * Get applications for this job requirement
     */
    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }

    /**
     * Get sessions for this job requirement
     */
    public function sessions()
    {
        return $this->hasMany(JobSession::class);
    }
}

