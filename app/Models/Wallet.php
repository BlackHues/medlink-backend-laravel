<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    protected $fillable = [
        'doctor_id',
        'balance',
        'pending_balance',
        'total_earned',
        'is_active',
        'currency',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'pending_balance' => 'decimal:2',
        'total_earned' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Get the doctor
     */
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    /**
     * Get all transactions for this wallet
     */
    public function transactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }

    /**
     * Add funds to wallet
     */
    public function credit($amount, $description = 'Payment received')
    {
        $this->balance += $amount;
        $this->total_earned += $amount;
        $this->save();

        WalletTransaction::create([
            'wallet_id' => $this->id,
            'doctor_id' => $this->doctor_id,
            'type' => 'credit',
            'amount' => $amount,
            'balance_before' => $this->balance - $amount,
            'balance_after' => $this->balance,
            'description' => $description,
            'status' => 'completed',
        ]);

        return $this;
    }

    /**
     * Deduct funds from wallet
     */
    public function debit($amount, $description = 'Withdrawal')
    {
        if ($this->balance < $amount) {
            throw new \Exception('Insufficient balance');
        }

        $balanceBefore = $this->balance;
        $this->balance -= $amount;
        $this->save();

        WalletTransaction::create([
            'wallet_id' => $this->id,
            'doctor_id' => $this->doctor_id,
            'type' => 'debit',
            'amount' => $amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $this->balance,
            'description' => $description,
            'status' => 'completed',
        ]);

        return $this;
    }
}

