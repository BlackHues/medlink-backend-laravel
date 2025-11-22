<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\JobSession;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Create payment and move to escrow
     */
    public function createEscrowPayment(Request $request)
    {
        try {
            $hospital = $request->user();

            $validated = $request->validate([
                'job_session_id' => 'required|exists:job_sessions,id',
                'amount' => 'required|numeric|min:0.01',
                'payment_method' => 'required|in:card,bank_transfer,wallet,other',
                'payment_details' => 'nullable|array',
                'commission_percentage' => 'nullable|numeric|min:0|max:100',
            ]);

            $session = JobSession::findOrFail($validated['job_session_id']);

            // Verify hospital owns this session
            if ($session->hospital_id !== $hospital->id) {
                return response()->json([
                    'message' => 'Unauthorized',
                ], 403);
            }

            // Check if payment already exists
            $existingPayment = Payment::where('job_session_id', $validated['job_session_id'])
                ->where('status', '!=', 'failed')
                ->first();

            if ($existingPayment) {
                return response()->json([
                    'message' => 'Payment already exists for this session',
                    'payment' => $existingPayment,
                ], 400);
            }

            $commissionPercentage = $validated['commission_percentage'] ?? 5.00; // Default 5%
            $commissionAmount = ($validated['amount'] * $commissionPercentage) / 100;
            $doctorAmount = $validated['amount'] - $commissionAmount;

            // Create payment in escrow
            $payment = Payment::create([
                'job_session_id' => $validated['job_session_id'],
                'hospital_id' => $hospital->id,
                'doctor_id' => $session->doctor_id,
                'amount' => $validated['amount'],
                'commission_percentage' => $commissionPercentage,
                'commission_amount' => $commissionAmount,
                'doctor_amount' => $doctorAmount,
                'status' => 'in_escrow',
                'payment_method' => $validated['payment_method'],
                'payment_details' => $validated['payment_details'] ?? null,
                'escrow_date' => now(),
                'transaction_id' => 'ESCROW_' . time() . '_' . $session->id,
            ]);

            // Update session payment status
            $session->update(['payment_status' => 'in_escrow']);

            // Update doctor's pending balance
            $wallet = Wallet::firstOrCreate(
                ['doctor_id' => $session->doctor_id],
                [
                    'balance' => 0.00,
                    'pending_balance' => 0.00,
                    'total_earned' => 0.00,
                    'is_active' => true,
                    'currency' => 'USD',
                ]
            );
            $wallet->pending_balance += $doctorAmount;
            $wallet->save();

            return response()->json([
                'message' => 'Payment moved to escrow successfully',
                'payment' => $payment->load(['jobSession', 'hospital', 'doctor']),
            ], 201);
        } catch (\Exception $e) {
            Log::error('Create escrow payment error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to create escrow payment: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Release payment from escrow to doctor (after job completion)
     */
    public function releasePayment(Request $request, $paymentId)
    {
        try {
            $user = $request->user();
            $userType = $this->getUserType($user);

            // Only hospital or admin can release payment
            if ($userType !== 'hospital' && $userType !== 'admin') {
                return response()->json([
                    'message' => 'Unauthorized',
                ], 403);
            }

            $payment = Payment::findOrFail($paymentId);

            // Verify hospital owns this payment
            if ($userType === 'hospital' && $payment->hospital_id !== $user->id) {
                return response()->json([
                    'message' => 'Unauthorized',
                ], 403);
            }

            if ($payment->status !== 'in_escrow') {
                return response()->json([
                    'message' => 'Payment is not in escrow',
                ], 400);
            }

            DB::beginTransaction();

            // Update payment status
            $payment->update([
                'status' => 'released',
                'release_date' => now(),
            ]);

            // Update session payment status
            $payment->jobSession->update(['payment_status' => 'paid']);

            // Move from pending to balance in wallet
            $wallet = Wallet::where('doctor_id', $payment->doctor_id)->firstOrFail();
            $wallet->pending_balance -= $payment->doctor_amount;
            $wallet->balance += $payment->doctor_amount;
            $wallet->total_earned += $payment->doctor_amount;
            $wallet->save();

            // Create wallet transaction
            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'doctor_id' => $payment->doctor_id,
                'payment_id' => $payment->id,
                'type' => 'credit',
                'amount' => $payment->doctor_amount,
                'balance_before' => $wallet->balance - $payment->doctor_amount,
                'balance_after' => $wallet->balance,
                'description' => "Payment released for job session #{$payment->job_session_id}",
                'status' => 'completed',
                'reference_id' => $payment->transaction_id,
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Payment released successfully',
                'payment' => $payment->load(['jobSession', 'hospital', 'doctor']),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Release payment error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to release payment: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Refund payment (in case of dispute or cancellation)
     */
    public function refundPayment(Request $request, $paymentId)
    {
        try {
            // Only admin can refund
            $admin = $request->user();
            if (!($admin instanceof \App\Models\Admin)) {
                return response()->json([
                    'message' => 'Unauthorized - Admin only',
                ], 403);
            }

            $payment = Payment::findOrFail($paymentId);

            if ($payment->status === 'refunded') {
                return response()->json([
                    'message' => 'Payment already refunded',
                ], 400);
            }

            DB::beginTransaction();

            // Update payment status
            $payment->update([
                'status' => 'refunded',
                'refund_date' => now(),
            ]);

            // Update session payment status
            $payment->jobSession->update(['payment_status' => 'refunded']);

            // Deduct from pending balance if in escrow
            if ($payment->status === 'in_escrow') {
                $wallet = Wallet::where('doctor_id', $payment->doctor_id)->first();
                if ($wallet) {
                    $wallet->pending_balance -= $payment->doctor_amount;
                    $wallet->save();
                }
            }

            DB::commit();

            return response()->json([
                'message' => 'Payment refunded successfully',
                'payment' => $payment->load(['jobSession', 'hospital', 'doctor']),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Refund payment error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to refund payment: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get payments for authenticated user
     */
    public function getMyPayments(Request $request)
    {
        try {
            $user = $request->user();
            $userType = $this->getUserType($user);

            $query = Payment::with(['jobSession', 'hospital', 'doctor']);

            if ($userType === 'doctor') {
                $query->where('doctor_id', $user->id);
            } else {
                $query->where('hospital_id', $user->id);
            }

            $payments = $query->orderBy('created_at', 'desc')->paginate(20);

            return response()->json([
                'payments' => $payments,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to get payments: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Helper to determine user type
     */
    private function getUserType($user)
    {
        if ($user instanceof \App\Models\Doctor) {
            return 'doctor';
        }
        if ($user instanceof \App\Models\Hospital) {
            return 'hospital';
        }
        return 'admin';
    }
}

