<?php

namespace App\Http\Controllers\Gateway;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Deposit;
use App\Models\Owner;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;

class BookingPaymentController extends Controller
{
    protected $razorpay;

    public function __construct()
        {
            
        // Fetch keys from Database (Super Admin settings)
        $key = null;
        $secret = null;
        try {
            $razorpayGateway = \App\Models\GatewayCurrency::whereHas('method', function ($gate) {
                $gate->where('alias', 'razorpay');
            })->first();

            if ($razorpayGateway && $razorpayGateway->gateway_parameter) {
                $razorAcc = json_decode($razorpayGateway->gateway_parameter);
                $key = $razorAcc->key_id ?? null;
                $secret = $razorAcc->key_secret ?? null;
            }
        } catch (\Exception $e) {
            // Ignore DB errors in constructor
        }

        // Fallback to .env if DB not configured
        if (!$key || !$secret) {
            
        // Fetch keys from Database (Super Admin settings)
        $key = null;
        $secret = null;
        try {
            $razorpayGateway = \App\Models\GatewayCurrency::whereHas('method', function ($gate) {
                $gate->where('alias', 'razorpay');
            })->first();

            if ($razorpayGateway && $razorpayGateway->gateway_parameter) {
                $razorAcc = json_decode($razorpayGateway->gateway_parameter);
                $key = $razorAcc->key_id ?? null;
                $secret = $razorAcc->key_secret ?? null;
            }
        } catch (\Exception $e) {
            // Ignore DB errors in constructor
        }

        // Fallback to .env if DB not configured
        if (!$key || !$secret) {
            $key = trim((string) (config('razorpay.key') ?: env('RAZORPAY_KEY', '')));
            $secret = trim((string) (config('razorpay.secret') ?: env('RAZORPAY_SECRET', '')));
        }

        }

            
            if (!$key || !$secret) {
                Log::error('Razorpay credentials not configured');
            }
            
            $this->razorpay = new Api($key, $secret);
        }

    public function initiate(Request $request)
        {
            try {
                $request->validate([
                    'booking_id' => 'required|exists:bookings,id',
                    'gateway' => 'required|in:razorpay',
                    'currency' => 'required|in:INR',
                ]);
                
                $booking = Booking::findOrFail($request->booking_id);
                




                $payableAmount = $booking->paid_amount;

                if ($payableAmount <= 0) {
                    return response()->json(['error' => 'No payment required'], 400);
                }

                $order = $this->razorpay->order->create([
                    'receipt' => 'booking_' . $booking->id . '_' . time(),
                    'amount' => round($payableAmount * 100), 
                    'currency' => $request->currency,
                    'notes' => [
                        'booking_id' => $booking->id,
                    ],
                ]);


                $deposit = new Deposit();
                $deposit->user_id = auth()->id() ?? ($booking->user_id ?? 0);
                $deposit->owner_id = $booking->owner_id;
                $deposit->booking_id = $booking->id;
                $deposit->method_code = 101;
                $deposit->method_currency = $request->currency;
                $deposit->amount = $payableAmount;
                $deposit->charge = 0;
                $deposit->rate = 1;
                $deposit->final_amount = $payableAmount;
                $deposit->btc_wallet = $order->id; 
                $deposit->trx = getTrx();
                $deposit->status = Status::PAYMENT_INITIATE;
                $deposit->save();

                session()->put('Track', $deposit->trx);

                $confirmRoute = auth()->guard('owner')->check() ? 'booking.payment.confirm' : 'booking.payment.public.confirm';
                return response()->json([
                    'success' => true,
                    'trx' => $deposit->trx,
                    'order_id' => $order->id,
                    'redirect_url' => route($confirmRoute, ['trx' => $deposit->trx]),
                ]);
                
            } catch (\Exception $e) {
                Log::error('Payment initiation error: ' . $e->getMessage(), [
                    'booking_id' => $request->booking_id ?? null,
                    'trace' => $e->getTraceAsString()
                ]);
                
                return response()->json([
                    'error' => 'Failed to initiate payment: ' . $e->getMessage()
                ], 500);
            }
        }



    public function confirm($trx)
{

    try {
        $deposit = Deposit::where('trx', $trx)
            ->where('status', 0)
            ->firstOrFail();

        if (!$deposit) {
            Log::warning("Deposit not found for TRX: {$trx}");
            throw new \Exception("Deposit not found or not in PAYMENT_INITIATE status");
        }

        Log::info("Deposit found:", [
            'deposit_id' => $deposit->id ?? null,
            'user_id' => $deposit->user_id ?? null,
            'status' => $deposit->status ?? null,
            'amount' => $deposit->amount ?? null,
        ]);


        if (request()->wantsJson() || request()->ajax()) {
            Log::info("AJAX request detected, returning JSON response.");

            $authUser = auth()->user();
            return response()->json([
                'success' => true,
                'order_id' => $deposit->btc_wallet,
                'amount' => $deposit->amount,
                'currency' => $deposit->method_currency,
                'razorpay_key' => ((\App\Models\GatewayCurrency::whereHas('method', function($q){$q->where('alias','razorpay');})->first()) ? (json_decode(\App\Models\GatewayCurrency::whereHas('method', function($q){$q->where('alias','razorpay');})->first()->gateway_parameter)->key_id ?? config('razorpay.key', env('RAZORPAY_KEY'))) : config('razorpay.key', env('RAZORPAY_KEY'))),
                'business_name' => config('app.name', 'Hotel Booking'),
                'user_name' => ($authUser->fullname ?? $authUser->name ?? '') ?: '',
                'user_email' => $authUser->email ?? '',
                'user_mobile' => $authUser->mobile ?? '',
            ]);
        }

        return response()->json([
            'success' => true,
            'order_id' => $deposit->btc_wallet,
            'amount' => $deposit->amount,
            'currency' => $deposit->method_currency,
            'razorpay_key' => ((\App\Models\GatewayCurrency::whereHas('method', function($q){$q->where('alias','razorpay');})->first()) ? (json_decode(\App\Models\GatewayCurrency::whereHas('method', function($q){$q->where('alias','razorpay');})->first()->gateway_parameter)->key_id ?? config('razorpay.key', env('RAZORPAY_KEY'))) : config('razorpay.key', env('RAZORPAY_KEY'))),
            'business_name' => config('app.name', 'Hotel Booking'),
        ]);

    } catch (\Exception $e) {
        Log::error("Payment confirmation error: {$e->getMessage()}", [
            'trx' => $trx,
            'trace' => $e->getTraceAsString(),
        ]);

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json(['error' => 'Payment session not found'], 404);
        }

        return redirect()->route('owner.bookings.index')
            ->with('error', 'Payment session not found or expired');
    }
}

public function verify(Request $request)
{
    try {

        $deposit = Deposit::with('booking')
            ->where('btc_wallet', $request->razorpay_order_id)
            ->where('status', "0")
            ->first();

        if (!$deposit) {
            return response()->json(['error' => 'Deposit not found or already processed.'], 404);
        }

        $booking = Booking::find($deposit->booking_id);
        if (!$booking) {
            return response()->json(['error' => 'Associated booking not found.'], 404);
        }

        DB::beginTransaction();

        try {
            $deposit->detail = json_encode([
                'payment_id' => $request->razorpay_payment_id,
                'signature' => $request->razorpay_signature,
                'verified_at' => now(),
            ]);
            $deposit->status = 1;
            $deposit->save();


            $booking->save();

            $booking->createPaymentLog(
                $deposit->amount, 
                'BOOKING_PAYMENT_RECEIVED', 
                'Razorpay', 
                true, 
                $booking->owner_id
            );

            $user = auth()->user();
            if ($user) {
                notify($user, 'DIRECT_PAYMENT_SUCCESSFUL', [
                    'booking_number' => $booking->booking_number,
                    'amount' => showAmount($deposit->amount, currencyFormat: false),
                    'charge' => showAmount($deposit->charge, currencyFormat: false),
                    'method_name' => 'Razorpay',
                    'method_currency' => $deposit->method_currency,
                    'method_amount' => showAmount($deposit->final_amount, currencyFormat: false),
                    'trx' => $deposit->trx,
                ]);
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Payment successful'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Internal error during payment processing.'], 500);
        }

    } catch (\Exception $e) {
        return response()->json(['error' => 'Payment verification failed.'], 400);
    }
}
    private function completePayment($deposit)
    {
        $booking = Booking::find($deposit->booking_id);
        $user = auth()->user();
        $owner = Owner::find($booking->owner_id);

        $owner->balance += $deposit->amount;
        $owner->save();

        $transaction = new Transaction();
        $transaction->owner_id = $owner->id;
        $transaction->user_id = $user->id;
        $transaction->amount = $deposit->amount;
        $transaction->post_balance = $owner->balance;
        $transaction->charge = $deposit->charge;
        $transaction->trx_type = '+';
        $transaction->details = 'Payment for booking via Razorpay';
        $transaction->trx = $deposit->trx;
        $transaction->remark = 'booking_payment';
        $transaction->save();

        $booking->createPaymentLog(
            $deposit->amount, 
            'BOOKING_PAYMENT_RECEIVED', 
            'Razorpay', 
            true, 
            $owner->id
        );

        notify($user, 'DIRECT_PAYMENT_SUCCESSFUL', [
            'booking_number' => $booking->booking_number,
            'amount' => showAmount($deposit->amount, currencyFormat: false),
            'charge' => showAmount($deposit->charge, currencyFormat: false),
            'method_name' => 'Razorpay',
            'method_currency' => $deposit->method_currency,
            'method_amount' => showAmount($deposit->final_amount, currencyFormat: false),
            'trx' => $deposit->trx,
        ]);
    }
}
