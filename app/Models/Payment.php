<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'job_session_id',
        'hospital_id',
        'doctor_id',
        'amount',
        'commission_percentage',
        'commission_amount',
        'doctor_amount',
        'status',
        'payment_method',
        'transaction_id',
        'payment_details',
        'escrow_date',
        'release_date',
        'refund_date',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'commission_percentage' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'doctor_amount' => 'decimal:2',
        'escrow_date' => 'datetime',
        'release_date' => 'datetime',
        'refund_date' => 'datetime',
        'payment_details' => 'array',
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

    /**
     * Get disputes related to this payment
     */
    public function disputes()
    {
        return $this->hasMany(Dispute::class);
    }

    /**
     * Get wallet transactions for this payment
     */
    public function walletTransactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }
}




