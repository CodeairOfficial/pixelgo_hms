<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Booking;
use App\Models\GatewayCurrency;
use App\Models\Deposit;
use App\Services\LoyaltyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Get payment history
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function history(Request $request)
    {
        $user = $request->user();
        
        $status = $request->input('status');
        $limit = $request->input('limit', 20);
        $page = $request->input('page', 1);
        
        $query = Payment::where('user_id', $user->id)
            ->with(['booking.hotel']);
        
        if ($status) {
            $query->where('status', $status);
        }
        
        $payments = $query->orderBy('created_at', 'desc')
            ->paginate($limit, ['*'], 'page', $page);
        
        return response()->json([
            'success' => true,
            'message' => 'Payment history retrieved successfully',
            'data' => [
                'payments' => $payments->items(),
                'pagination' => [
                    'total' => $payments->total(),
                    'per_page' => $payments->perPage(),
                    'current_page' => $payments->currentPage(),
                    'last_page' => $payments->lastPage(),
                    'has_more_pages' => $payments->hasMorePages(),
                ]
            ]
        ]);
    }

    /**
     * Get available payment methods
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function methods(Request $request)
    {
        $user = $request->user();
        
        // Get active payment gateways
        $gateways = GatewayCurrency::whereHas('method', function($query) {
                $query->where('status', 1);
            })
            ->with('method')
            ->orderBy('name')
            ->get();
        
        // Get manual payment methods
        $manualMethods = [
            [
                'code' => 'cash',
                'name' => 'Cash',
                'description' => 'Pay with cash at hotel',
                'min_amount' => 0,
                'max_amount' => 10000,
                'currency' => 'INR',
            ],
            [
                'code' => 'bank_transfer',
                'name' => 'Bank Transfer',
                'description' => 'Direct bank transfer',
                'min_amount' => 0,
                'max_amount' => 50000,
                'currency' => 'INR',
            ],
            [
                'code' => 'upi',
                'name' => 'UPI',
                'description' => 'Unified Payments Interface',
                'min_amount' => 0,
                'max_amount' => 100000,
                'currency' => 'INR',
            ],
        ];
        
        return response()->json([
            'success' => true,
            'message' => 'Payment methods retrieved successfully',
            'data' => [
                'gateways' => $gateways,
                'manual_methods' => $manualMethods,
            ]
        ]);
    }

    /**
     * Create payment
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'booking_id' => 'required|exists:bookings,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'payment_method_code' => 'nullable|string',
            'transaction_id' => 'nullable|string',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        
        // Verify booking belongs to user
        $booking = Booking::where('id', $request->booking_id)
            ->where('user_id', $user->id)
            ->first();
        
        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found or does not belong to you'
            ], 404);
        }
        
        // Check if amount is valid
        $dueAmount = $booking->total_amount - $booking->paid_amount;
        if ($request->amount > $dueAmount) {
            return response()->json([
                'success' => false,
                'message' => 'Amount exceeds due amount. Due amount: ' . $dueAmount
            ], 400);
        }
        
        DB::beginTransaction();
        
        try {
            // Create payment record
            $payment = new Payment();
            $payment->user_id = $user->id;
            $payment->booking_id = $booking->id;
            $payment->amount = $request->amount;
            $payment->payment_method = $request->payment_method;
            $payment->payment_method_code = $request->payment_method_code;
            $payment->transaction_id = $request->transaction_id;
            $payment->notes = $request->notes;
            $payment->status = 'pending';
            
            // If it's a gateway payment, create deposit record
            if (in_array($request->payment_method, ['gateway', 'online'])) {
                $deposit = new Deposit();
                $deposit->user_id = $user->id;
                $deposit->method_code = $request->payment_method_code;
                $deposit->amount = $request->amount;
                $deposit->charge = 0;
                $deposit->rate = 1;
                $deposit->final_amo = $request->amount;
                $deposit->btc_amo = 0;
                $deposit->btc_wallet = '';
                $deposit->trx = generateTrx();
                $deposit->try = 0;
                $deposit->status = 0;
                $deposit->save();
                
                $payment->deposit_id = $deposit->id;
            }
            
            $payment->save();
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Payment created successfully',
                'data' => [
                    'payment' => $payment,
                    'booking' => $booking
                ]
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create payment',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get payment detail
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function detail(Request $request, $id)
    {
        $user = $request->user();
        
        $payment = Payment::where('user_id', $user->id)
            ->where('id', $id)
            ->with(['booking.hotel', 'booking.roomType', 'deposit'])
            ->first();
        
        if (!$payment) {
            return response()->json([
                'success' => false,
                'message' => 'Payment not found'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Payment detail retrieved successfully',
            'data' => [
                'payment' => $payment
            ]
        ]);
    }

    /**
     * Verify payment
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function verify(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'transaction_id' => 'required|string',
            'payment_proof' => 'nullable|image|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        
        $payment = Payment::where('user_id', $user->id)
            ->where('id', $id)
            ->where('status', 'pending')
            ->first();
        
        if (!$payment) {
            return response()->json([
                'success' => false,
                'message' => 'Payment not found or already processed'
            ], 404);
        }
        
        DB::beginTransaction();
        
        try {
            // Update payment
            $payment->transaction_id = $request->transaction_id;
            $payment->status = 'completed';
            $payment->paid_at = now();
            
            // Handle payment proof upload
            if ($request->hasFile('payment_proof')) {
                $path = $request->file('payment_proof')->store('payments/proofs', 'public');
                $payment->payment_proof = $path;
            }
            
            $payment->save();
            
            // Update booking paid amount
            $booking = $payment->booking;
            $booking->paid_amount += $payment->amount;
            
            // If fully paid, update booking status
            if ($booking->paid_amount >= $booking->total_amount) {
                $booking->status = 'confirmed';
            }

            $booking->save();

            DB::commit();

            if ($payment->status === 'completed' && $booking->user_id) {
                $user = $booking->user ?? \App\Models\User::find($booking->user_id);
                app(LoyaltyService::class)->awardSafely(
                    $user,
                    (float) $payment->amount,
                    'Booking #' . $booking->id . ' payment'
                );
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Payment verified successfully',
                'data' => [
                    'payment' => $payment,
                    'booking' => $booking
                ]
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to verify payment',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}