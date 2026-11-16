<?php

namespace App\Http\Controllers\Api;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Lib\FormProcessor;
use App\Models\AdminNotification;
use App\Models\Booking;
use App\Models\Deposit;
use App\Models\GatewayCurrency;
use App\Models\Owner;
use App\Models\PaymentLog;
use App\Models\RazorpayTransfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Razorpay\Api\Api as RazorpayApi;

class PaymentController extends Controller
{
    public function methods($bookingId)
    {
        $booking = Booking::active()->where('user_id', auth()->id())->find($bookingId);

        if (!$booking) {
            $notify[] = 'Booking not found';
            return responseError('validation_error', $notify);
        }

        $gatewayCurrency = GatewayCurrency::whereHas('method', function ($gate) {
            $gate->where('status', Status::ENABLE);
        })->with('method')->orderby('name')->get();

        // Group 1 (FA-106): fetch only safe columns. The full model carries
        // the vendor's stored gateway credentials and must never reach a guest.
        // Group 10 (G3): only UPI and bank transfer are real
        // vendor-configured gateways — the other seven names were never
        // backed by any payment flow, so they are not offered here.
        $vendorGateways = \App\Models\OwnerPaymentGateway::where('owner_id', $booking->owner_id)
                            ->where('is_active', 1)
                            ->whereIn('gateway_name', ['upi', 'bank_transfer'])
                            ->get(['id', 'gateway_name', 'is_active']);

        $notify[] = 'Payment Methods';

        return responseSuccess('payment_methods', $notify, [
            'booking' => $booking,
            'methods' => $gatewayCurrency,
            'vendor_gateways' => $vendorGateways,
            'image_path' => getFilePath('gateway')
        ]);
    }

    public function paymentInsert(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|gt:0',
            'method_code' => 'required',
            'currency' => 'required',
            'booking_id'  => 'required',
            'is_vendor_gateway' => 'nullable|boolean',
            'transaction_id' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $user = auth()->user();
        $booking = Booking::active()->where('user_id', $user->id)->where('id', $request->booking_id)->first();

        if (!$booking) {
            $notify[] = 'Booking not found';
            return responseError('validation_error', $notify);
        }

        if ($request->amount > $booking->due_amount) {
            $notify[] = 'Amount should be less than or equal to due amount';
            return responseError('validation_error', $notify);
        }

        if ($request->is_vendor_gateway) {
            $vendorGateway = \App\Models\OwnerPaymentGateway::where('owner_id', $booking->owner_id)
                ->where('gateway_name', $request->method_code)
                ->where('is_active', 1)
                ->first();
                
            if (!$vendorGateway) {
                $notify[] = 'Invalid vendor gateway';
                return responseError('validation_error', $notify);
            }
            
            $paymentProofPath = null;
            if ($request->hasFile('payment_proof')) {
                $paymentProofPath = fileUploader($request->payment_proof, getFilePath('payment_proofs'));
            }

            // Save to PaymentLog directly instead of Deposit
            $paymentLog = new \App\Models\PaymentLog();
            $paymentLog->booking_id = $booking->id;
            $paymentLog->amount = $request->amount;
            $paymentLog->type = 'RECEIVED';
            $paymentLog->gateway_name = $request->method_code;
            $paymentLog->transaction_id = $request->transaction_id;
            $paymentLog->payment_proof = $paymentProofPath;
            
            if (in_array($request->method_code, ['upi', 'bank_transfer'])) {
                $paymentLog->status = 'pending';
                $paymentLog->save();

                $notify[] = 'Manual payment submitted successfully. Waiting for vendor approval.';
                return responseSuccess('payment_submitted', $notify, [
                    'payment_log' => $paymentLog,
                    'status' => 'pending'
                ]);
            }

            // Group 10 (G3): no other vendor gateway exists. The old
            // code answered 'vendor_payment_initiated' with just the
            // gateway name and "Proceed to gateway" — no checkout URL,
            // no order, nothing the app could actually open — so the
            // payment silently went nowhere. Reject it clearly instead.
            // (Group 1, FA-106: the full gateway record carries the
            // vendor's stored credentials and must never be returned.)
            $notify[] = 'This vendor gateway is not supported. Please pay by UPI, bank transfer, or Razorpay.';
            return responseError('validation_error', $notify);
        }

        $gate = GatewayCurrency::whereHas('method', function ($gate) {
            $gate->where('status', Status::ENABLE);
        })->where('method_code', $request->method_code)->where('currency', $request->currency)->first();
        if (!$gate) {
            $notify[] = 'Invalid gateway';
            return responseError('validation_error', $notify);
        }

        if ($gate->min_amount > $request->amount || $gate->max_amount < $request->amount) {
            $notify[] =  'Please follow payment limit';
            return responseError('validation_error', $notify);
        }

        $charge = $gate->fixed_charge + ($request->amount * $gate->percent_charge / 100);
        $payable = $request->amount + $charge;
        $finalAmount = $payable * $gate->rate;

        $data = new Deposit();
        $data->from_api = 1;
        $data->user_id = $user->id;
        $data->owner_id = $booking->owner_id;
        $data->booking_id = $booking->id;
        $data->method_code = $gate->method_code;
        $data->method_currency = strtoupper($gate->currency);
        $data->amount = $request->amount;
        $data->charge = $charge;
        $data->rate = $gate->rate;
        $data->final_amount = $finalAmount;
        $data->btc_amount = 0;
        $data->btc_wallet = "";
        $data->success_url = $request->success_url ?? route('vendor.request');
        $data->failed_url = $request->failed_url ?? route('home');
        $data->trx = getTrx();
        $data->save();

        $data->load('gateway', 'gateway.form');
        $notify[] =  'Payment initiated';

        return responseSuccess('payment_initiated', $notify, [
            'deposit' => $data,
            // Group 10 (W53): the old link carried encrypt($data->id),
            // which has no expiry and is not bound to anything — anyone
            // with the link could open another guest's deposit confirm
            // forever. A 30-minute signed URL replaces it; the 'signed'
            // middleware on the route proves the server minted it.
            'redirect_url' => \Illuminate\Support\Facades\URL::temporarySignedRoute(
                'deposit.app.confirm',
                now()->addMinutes(30),
                ['deposit' => $data->id]
            ),
        ]);
    }

    /**
     * Initiate a native Razorpay order for a booking the guest is paying.
     * Mirrors the vendor-side split flow: uses the platform admin's
     * RAZORPAY_KEY/SECRET and routes the vendor's slice to their linked
     * account via Razorpay Route transfers.
     */
    public function razorpayInit(Request $request, $bookingId)
    {
        $request->validate([
            'amount' => 'required|numeric|gt:0',
        ]);

        $user = auth()->user();
        $booking = Booking::active()->where('user_id', $user->id)->where('id', $bookingId)->first();

        if (!$booking) {
            return responseError('validation_error', ['Booking not found']);
        }

        $amount = (float) $request->amount;
        if ($amount > (float) $booking->due_amount) {
            return responseError('validation_error', ['Amount should be less than or equal to due amount']);
        }

        $key    = config('razorpay.key', env('RAZORPAY_KEY'));
        $secret = config('razorpay.secret', env('RAZORPAY_SECRET'));

        if (!$key || !$secret) {
            return responseError('validation_error', ['Razorpay is not configured by the platform admin.']);
        }

        try {
            $api = new RazorpayApi($key, $secret);

            $orderData = [
                'receipt'  => 'b_' . $booking->id . '_' . substr((string) now()->timestamp, -8),
                'amount'   => (int) round($amount * 100),
                'currency' => 'INR',
                'notes'    => [
                    'booking_id'     => $booking->id,
                    'booking_number' => $booking->booking_number,
                    'user_id'        => $user->id,
                ],
            ];

            $vendor        = Owner::find($booking->owner_id);
            $platformFee   = 0.0;
            $vendorAmount  = 0.0;
            $splitAttached = false;

            if ($vendor && $vendor->razorpay_account_id) {
                $commissionType  = gs('platform_commission_type');
                $commissionValue = (float) gs('platform_commission_value');

                $platformFee  = $commissionType === 'percentage'
                    ? ($amount * $commissionValue) / 100
                    : $commissionValue;
                $vendorAmount = $amount - $platformFee;

                if ($vendorAmount > 0) {
                    $orderData['transfers'] = [[
                        'account'  => $vendor->razorpay_account_id,
                        'amount'   => (int) round($vendorAmount * 100),
                        'currency' => 'INR',
                        'notes'    => [
                            'booking_id' => $booking->id,
                        ],
                        'on_hold'  => 0,
                    ]];
                    $splitAttached = true;
                }
            }

            $splitAttached = false;
            $fallbackTriggered = false;
            try {
                $order = $api->order->create($orderData);
                $splitAttached = isset($orderData['transfers']);
            } catch (\Throwable $e) {
                if (isset($orderData['transfers'])) {
                    \Illuminate\Support\Facades\Log::warning("Razorpay Route transfer failed for vendor {$vendor->id} (account: {$vendor->razorpay_account_id}): " . $e->getMessage() . ". Retrying without transfers.");
                    unset($orderData['transfers']);
                    $order = $api->order->create($orderData);
                    $splitAttached = false;
                    $fallbackTriggered = true;
                } else {
                    throw $e;
                }
            }

            if ($splitAttached || $fallbackTriggered) {
                RazorpayTransfer::create([
                    'payment_log_id'        => 0,
                    'booking_id'            => $booking->id,
                    'owner_id'              => $vendor->id,
                    'amount'                => $vendorAmount,
                    'platform_fee_retained' => $platformFee,
                    'status'                => $fallbackTriggered ? 'manual_review' : 'pending',
                ]);
            }

            return responseSuccess('razorpay_initiated', ['Razorpay order created'], [
                'razorpay' => [
                    'order_id'       => $order['id'],
                    'amount'         => $amount,
                    'amount_paise'   => (int) round($amount * 100),
                    'currency'       => 'INR',
                    'key'            => $key,
                    'split_attached' => $splitAttached,
                    'platform_fee'   => $platformFee,
                    'vendor_amount'  => $vendorAmount,
                    'vendor_linked'  => $vendor && $vendor->razorpay_account_id ? true : false,
                    'description'    => 'Booking ' . ($booking->booking_number ?? $booking->id),
                ],
            ]);
        } catch (\Throwable $e) {
            return responseError('validation_error', [$e->getMessage()]);
        }
    }

    /**
     * Verify a Razorpay payment signature submitted by the customer app
     * after the native checkout returns success.
     *
     * Group 2 (FA-068/PAY-03, FA-061/X1, FA-062/X2, X3): the old code trusted
     * the signature alone and credited a client-supplied amount without
     * ever touching paid_amount. Now the payment is fetched from Razorpay,
     * must be captured, must belong to an order our server created for
     * THIS booking (receipt "b_{bookingId}_..."), and must not exceed the
     * remaining due. Exactly the confirmed amount is credited, and a
     * payment id can never be credited twice.
     */
    public function razorpayVerify(Request $request, $bookingId)
    {
        $request->validate([
            'razorpay_order_id'   => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature'  => 'required|string',
        ]);

        $user = auth()->user();
        $booking = Booking::active()->where('user_id', $user->id)->where('id', $bookingId)->first();

        if (!$booking) {
            return responseError('validation_error', ['Booking not found']);
        }

        $due = (float) $booking->due_amount;
        if ($due <= 0) {
            return responseError('validation_error', ['No payment due on this booking']);
        }

        $verify = app(\App\Services\RazorpayVerifyService::class);

        if ($verify->alreadyCredited($request->razorpay_payment_id)) {
            return responseError('validation_error', ['This payment has already been processed'], 422);
        }

        try {
            $confirmed = $verify->confirmPayment(
                $request->razorpay_order_id,
                $request->razorpay_payment_id,
                $request->razorpay_signature,
                (int) round($due * 100),
                ['b_' . $booking->id . '_'],
            );
        } catch (\App\Services\RazorpayVerifyException $e) {
            return responseError('validation_error', [$e->getMessage()], 422);
        }

        $log = null;
        \Illuminate\Support\Facades\DB::transaction(function () use ($booking, $confirmed, &$log) {
            $log = new PaymentLog();
            $log->booking_id     = $booking->id;
            $log->amount         = $confirmed['amount'];
            $log->type           = 'RECEIVED';
            $log->gateway_name   = 'razorpay';
            $log->transaction_id = $confirmed['payment_id'];
            $log->status         = 'completed';
            $log->save();

            $booking->paid_amount = (float) $booking->paid_amount + $confirmed['amount'];
            $booking->save();

            $transfer = RazorpayTransfer::where('booking_id', $booking->id)
                ->whereIn('status', ['pending', 'manual_review'])
                ->latest()
                ->first();
            if ($transfer) {
                $verify->syncTransfer($transfer, $confirmed['payment_id'], $log->id);
            }
        });

        // Sprint 7.3 — trigger e-invoice IRN generation. Wrapped in try so
        // an IRP error (or unconfigured provider) cannot break payment
        // verification. EInvoiceService is idempotent: if an IRN was already
        // generated for this booking it returns the existing log.
        try {
            app(\App\Services\EInvoice\EInvoiceService::class)
                ->generateForBooking($booking->id);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning(
                'E-invoice generation skipped after Razorpay verify: ' . $e->getMessage()
            );
        }

        // Group 7: loyalty earn on the legacy payment path the app actually
        // uses. The earn call used to live only in the v1 verify endpoint
        // the app never calls. 1 point per Rs 100 on the verified amount
        // (LoyaltyService::EARN_RATE). awardSafely: a loyalty failure must
        // never break a verified payment, and a re-verify of the same
        // payment id is rejected above (alreadyCredited), so points are
        // earned exactly once per payment.
        if ($booking->user_id) {
            app(\App\Services\LoyaltyService::class)->awardSafely(
                $booking->user ?? \App\Models\User::find($booking->user_id),
                (float) $confirmed['amount'],
                'Booking #' . $booking->id . ' payment',
                null,
                $booking->owner_id,
                $booking->hotel_id,
                $booking->outlet_id
            );
        }

        return responseSuccess('razorpay_verified', ['Payment verified'], [
            'payment_log_id' => $log->id,
            'booking_id'     => $booking->id,
        ]);
    }
}
