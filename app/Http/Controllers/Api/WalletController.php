<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    /**
     * Get doctor's wallet balance and info
     */
    public function getWallet(Request $request)
    {
        try {
            $doctor = $request->user();

            $wallet = Wallet::firstOrCreate(
                ['doctor_id' => $doctor->id],
                [
                    'balance' => 0.00,
                    'pending_balance' => 0.00,
                    'total_earned' => 0.00,
                    'is_active' => true,
                    'currency' => 'USD',
                ]
            );

            return response()->json([
                'wallet' => $wallet,
            ]);
        } catch (\Exception $e) {
            Log::error('Get wallet error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to get wallet: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get wallet transaction history
     */
    public function getTransactions(Request $request)
    {
        try {
            $doctor = $request->user();

            $wallet = Wallet::where('doctor_id', $doctor->id)->first();

            if (!$wallet) {
                return response()->json([
                    'transactions' => [],
                    'message' => 'No wallet found',
                ]);
            }

            $transactions = WalletTransaction::where('wallet_id', $wallet->id)
                ->with('payment')
                ->orderBy('created_at', 'desc')
                ->paginate(20);

            return response()->json([
                'transactions' => $transactions,
            ]);
        } catch (\Exception $e) {
            Log::error('Get transactions error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to get transactions: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Request withdrawal (placeholder - integrate with payment gateway)
     */
    public function requestWithdrawal(Request $request)
    {
        try {
            $doctor = $request->user();

            $validated = $request->validate([
                'amount' => 'required|numeric|min:1',
                'bank_account' => 'required|string|max:255',
                'bank_name' => 'required|string|max:255',
                'account_holder_name' => 'required|string|max:255',
            ]);

            $wallet = Wallet::where('doctor_id', $doctor->id)->firstOrFail();

            if ($wallet->balance < $validated['amount']) {
                return response()->json([
                    'message' => 'Insufficient balance',
                ], 400);
            }

            // Create withdrawal transaction (pending status)
            $transaction = WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'doctor_id' => $doctor->id,
                'type' => 'withdrawal',
                'amount' => $validated['amount'],
                'balance_before' => $wallet->balance,
                'balance_after' => $wallet->balance - $validated['amount'],
                'description' => "Withdrawal to {$validated['bank_name']}",
                'status' => 'pending',
                'notes' => json_encode([
                    'bank_account' => $validated['bank_account'],
                    'bank_name' => $validated['bank_name'],
                    'account_holder_name' => $validated['account_holder_name'],
                ]),
            ]);

            // Deduct from balance (will be reversed if withdrawal fails)
            $wallet->balance -= $validated['amount'];
            $wallet->save();

            // TODO: Integrate with payment gateway to process withdrawal
            // For now, just return success

            return response()->json([
                'message' => 'Withdrawal request submitted. Processing...',
                'transaction' => $transaction,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Withdrawal error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to process withdrawal: ' . $e->getMessage(),
            ], 500);
        }
    }
}

