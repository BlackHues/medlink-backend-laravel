<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dispute extends Model
{
    protected $fillable = [
        'job_session_id',
        'payment_id',
        'hospital_id',
        'doctor_id',
        'raised_by',
        'dispute_type',
        'title',
        'description',
        'evidence',
        'status',
        'resolved_by',
        'resolution_notes',
        'resolved_at',
        'outcome',
        'refund_amount',
        'additional_payment',
    ];

    protected $casts = [
        'evidence' => 'array',
        'resolved_at' => 'datetime',
        'refund_amount' => 'decimal:2',
        'additional_payment' => 'decimal:2',
    ];

    /**
     * Get the job session
     */
    public function jobSession()
    {
        return $this->belongsTo(JobSession::class);
    }

    /**
     * Get the payment
     */
    public function payment()
    {
        return $this->belongsTo(Payment::class);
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

    /**
     * Get the admin who resolved the dispute
     */
    public function resolver()
    {
        return $this->belongsTo(Admin::class, 'resolved_by');
    }
}

