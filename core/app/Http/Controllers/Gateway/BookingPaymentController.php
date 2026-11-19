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
        $key = config('razorpay.key') ?: env('RAZORPAY_KEY');
        $secret = config('razorpay.secret') ?: env('RAZORPAY_SECRET');
        
        if (!$key || !$secret) {
            try {
                $rzpGateway = \App\Models\Gateway::where('code', 110)->orWhereRaw('LOWER(alias) = ?', ['razorpay'])->first();
                if ($rzpGateway && !empty($rzpGateway->gateway_parameters)) {
                    $params = json_decode(json_encode($rzpGateway->gateway_parameters), true);
                    $key = $key ?: ($params['key_id']['value'] ?? null);
                    $secret = $secret ?: ($params['key_secret']['value'] ?? null);
                }
            } catch (\Throwable $t) {}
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

                $payableAmount = (float) $booking->due_amount;

                // Defensive: if due_amount is <= 0 or less than ₹1 (e.g. because paid_amount was recorded prematurely
                // during booking creation before online checkout), charge the full intended booking amount.
                if ($payableAmount < 1.0) {
                    $hasSuccessfulDeposit = Deposit::where('booking_id', $booking->id)->where('status', 1)->exists();
                    if (!$hasSuccessfulDeposit && (float) $booking->total_amount >= 1.0) {
                        $payableAmount = (float) ($booking->paid_amount > 0 ? $booking->paid_amount : $booking->total_amount);
                        $booking->paid_amount = 0;
                        $booking->save();
                    }
                }

                if ($payableAmount <= 0) {
                    return response()->json(['error' => 'No payment required'], 400);
                }

                $vendor = Owner::find($booking->owner_id);
                $verifyService = app(\App\Services\RazorpayVerifyService::class);
                $splitResult = $verifyService->createOrderWithSplit([
                    'receipt' => 'booking_' . $booking->id . '_' . time(),
                    'amount' => (int) round($payableAmount * 100),
                    'currency' => $request->currency,
                    'notes' => [
                        'booking_id' => $booking->id,
                    ],
                ], $vendor, $payableAmount, $booking->id, $this->razorpay, \App\Services\RazorpayVerifyService::outletIdForBooking($booking));

                $orderId = $splitResult['order_id'];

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
                $deposit->btc_wallet = $orderId; 
                $deposit->trx = getTrx();
                $deposit->status = Status::PAYMENT_INITIATE;
                $deposit->save();

                session()->put('Track', $deposit->trx);

                $confirmRoute = auth()->guard('owner')->check() ? 'booking.payment.confirm' : 'booking.payment.public.confirm';
                return response()->json([
                    'success' => true,
                    'trx' => $deposit->trx,
                    'order_id' => $orderId,
                    'split_attached' => $splitResult['split_attached'],
                    'fallback_triggered' => $splitResult['fallback_triggered'],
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
                'razorpay_key' => config('razorpay.key', env('RAZORPAY_KEY')),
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
            'razorpay_key' => config('razorpay.key', env('RAZORPAY_KEY')),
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
    $request->validate([
        'razorpay_order_id' => 'required|string',
        'razorpay_payment_id' => 'required|string',
        'razorpay_signature' => 'required|string',
    ]);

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

        // Group 2 (FA-046/PAY-08, FA-061/X1, FA-062/X2): the old code did
        // NO signature check and NO gateway check at all — any caller who
        // knew an order id could mark the deposit paid. Now the checkout
        // signature is verified, the payment is fetched from Razorpay and
        // must be captured for exactly the deposit amount, and the order
        // must be the one this deposit created (receipt "booking_{id}_...").
        $verify = app(\App\Services\RazorpayVerifyService::class);
        try {
            $confirmed = $verify->confirmPayment(
                $request->razorpay_order_id,
                $request->razorpay_payment_id,
                $request->razorpay_signature,
                (int) round((float) $deposit->final_amount * 100),
                ['booking_' . $booking->id . '_'],
                (int) round((float) $deposit->final_amount * 100),
            );
        } catch (\App\Services\RazorpayVerifyException $e) {
            // Group 6: a failed payment still notifies the guest (in-app
            // row + email + push — no legacy notify() runs on this path).
            \App\Jobs\SendNotification::notifyGuest($booking->user_id ?? null, 'payment_failed', [
                'booking_id' => $booking->id,
                'booking_number' => $booking->booking_number,
            ], 'all');
            return response()->json(['error' => $e->getMessage()], 422);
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

            // Credit exactly what Razorpay confirmed, not the deposit amount.
            $booking->paid_amount = (float) $booking->paid_amount + $confirmed['amount'];
            $booking->save();

            $paymentLog = $booking->createPaymentLog(
                $confirmed['amount'],
                'BOOKING_PAYMENT_RECEIVED',
                'Razorpay',
                true,
                $booking->owner_id
            );

            // Group 2 & Issue 2: sync transfer execution proof from Razorpay.
            // The payment_log_id links the transfer row to the log created
            // above; without it the row kept payment_log_id 0 forever.
            $verify->syncPaymentTransfers($request->razorpay_payment_id, $booking->id, $paymentLog->id ?? null, $this->razorpay);

            $user = auth()->user();
            if ($user) {
                notify($user, 'DIRECT_PAYMENT_SUCCESSFUL', [
                    'booking_number' => $booking->booking_number,
                    'amount' => showAmount($confirmed['amount'], currencyFormat: false),
                    'charge' => showAmount($deposit->charge, currencyFormat: false),
                    'method_name' => 'Razorpay',
                    'method_currency' => $deposit->method_currency,
                    'method_amount' => showAmount($deposit->final_amount, currencyFormat: false),
                    'trx' => $deposit->trx,
                ]);
            }

            DB::commit();

            // Group 10 (W33/W34): a web booking is created PENDING
            // (unpaid) at selection time. Now that the payment is
            // verified and credited, activate it: re-check availability
            // and assign real rooms. When no room is free anymore the
            // booking stays pending (paid) for the vendor to assign or
            // refund — never overbooked, never silently activated.
            // The response says so honestly; the summary page shows
            // the pending state instead of "Booking Confirmed!".
            $freshBooking = $booking->fresh();
            $activated = \App\Http\Controllers\Guest\BookingController::activatePendingBooking($freshBooking);

            // Group 6: guest triggers. Legacy notify() above already sent
            // the DIRECT_PAYMENT_SUCCESSFUL email+push, so these are
            // in-app rows only ('database' channel — no duplicate
            // email/push). booking_confirmed only when the stay actually
            // activated; payment_received whenever the money landed.
            \App\Jobs\SendNotification::notifyGuest($freshBooking->user_id, 'payment_received', [
                'booking_id' => $freshBooking->id,
                'booking_number' => $freshBooking->booking_number,
                'amount' => showAmount($confirmed['amount'], currencyFormat: false),
            ]);
            if ($activated) {
                \App\Jobs\SendNotification::notifyGuest($freshBooking->user_id, 'booking_confirmed', [
                    'booking_id' => $freshBooking->id,
                    'booking_number' => $freshBooking->booking_number,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => $activated
                    ? 'Payment successful'
                    : 'Payment successful. Your booking is confirmed as paid; the hotel will assign your room shortly.',
                'booking_activated' => $activated,
                'booking_number' => $freshBooking->booking_number,
                'booking_status' => (int) $freshBooking->status,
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
