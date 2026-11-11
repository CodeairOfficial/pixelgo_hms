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
     * Group 2 (FA-084/PAY-60): the old code marked any payment complete on
     * a client-supplied transaction id, credited the booking, and awarded
     * loyalty — with no gateway check of any kind. Now there are two
     * paths and only one completes anything:
     *  - Gateway path (razorpay_order_id + razorpay_payment_id +
     *    razorpay_signature): the signature is verified, the payment is
     *    fetched from Razorpay and must be captured for exactly this
     *    payment row's amount, and the payment id must not already be
     *    credited elsewhere. Only then is the row completed.
     *  - Manual path (transaction id and/or proof only): the proof is
     *    stored and the row STAYS pending for a human to approve. It is
     *    never completed, never credited, and never earns loyalty here.
     *
     * NOTE (pre-existing, blocks live verification): App\Models\Payment
     * does not exist and there is no `payments` table, so this whole
     * controller currently fatals on the Payment load. The v1 payment
     * flow is a rebuild-or-delete decision for Group 5; this fix makes
     * the verify safe for the day the model exists again.
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function verify(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'transaction_id' => 'required|string',
            'razorpay_order_id' => 'nullable|string',
            'razorpay_payment_id' => 'nullable|string',
            'razorpay_signature' => 'nullable|string',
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

        $isGateway = $request->filled('razorpay_order_id')
            && $request->filled('razorpay_payment_id')
            && $request->filled('razorpay_signature');

        if (!$isGateway) {
            // Manual proof only: record it, keep the payment pending.
            if ($request->hasFile('payment_proof')) {
                $payment->payment_proof = $request->file('payment_proof')->store('payments/proofs', 'public');
            }
            $payment->transaction_id = $request->transaction_id;
            $payment->save();

            return response()->json([
                'success' => true,
                'message' => 'Payment proof submitted. It stays pending until the vendor verifies it manually.',
                'data' => ['payment' => $payment]
            ]);
        }

        // Gateway path: the same payment id must not already be credited.
        if (Payment::where('transaction_id', $request->razorpay_payment_id)
            ->where('status', 'completed')->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'This payment has already been processed'
            ], 422);
        }

        // Gateway path: signature + payment fetch + captured + exact
        // amount, using the service primitives directly. confirmPayment()
        // is not used here because there is no receipt to bind to — the
        // v1 create flow (PAY-59) never creates a Razorpay order — so the
        // receipt check would always fail. The exact-amount + captured
        // checks are what stop a smaller payment settling this row; the
        // payment's order id must still match the presented order id, and
        // the order's amount must equal the payment's amount.
        $verify = app(\App\Services\RazorpayVerifyService::class);
        try {
            $verify->verifySignature(
                $request->razorpay_order_id,
                $request->razorpay_payment_id,
                $request->razorpay_signature
            );
            $fetched = $verify->fetchPayment($request->razorpay_payment_id);
            $fetchedOrder = $verify->fetchOrder($request->razorpay_order_id);
        } catch (\App\Services\RazorpayVerifyException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }

        $expectedPaise = (int) round((float) $payment->amount * 100);
        if (($fetched['status'] ?? null) !== 'captured'
            || ($fetched['order_id'] ?? null) !== $request->razorpay_order_id
            || (int) ($fetched['amount'] ?? 0) !== $expectedPaise
            || (int) ($fetchedOrder['amount'] ?? -1) !== $expectedPaise) {
            return response()->json([
                'success' => false,
                'message' => 'Payment amount does not match the amount due'
            ], 422);
        }

        DB::beginTransaction();

        try {
            // Update payment
            $payment->transaction_id = $request->razorpay_payment_id;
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