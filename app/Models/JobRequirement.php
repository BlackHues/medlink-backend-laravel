<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobRequirement extends Model
{
    protected $fillable = [
        'hospital_id',
        'department', // Keep for backward compatibility
        'department_id', // New: Department reference
        'work_type',
        'required_sessions',
        'work_required_date',
        'start_time',
        'end_time',
        'duration_hours',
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
        'work_required_date' => 'date',
        'start_time' => 'string', // Store as time string (HH:MM)
        'end_time' => 'string', // Store as time string (HH:MM)
        'duration_hours' => 'decimal:2', // Allow decimals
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

    /**
     * Get the department for this job requirement
     */
    public function departmentRelation()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }
}

