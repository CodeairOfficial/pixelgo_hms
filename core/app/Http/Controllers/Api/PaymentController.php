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

        // Phase 1 defect (f): the guest app read gw['credentials']
        // ['upi_id'], but this endpoint never sends credentials, so the
        // Pay via App button launched a UPI intent with an empty payee.
        // Return the UPI id as its own top-level field instead — never
        // credentials. Outlet first (franchisee payee per outlet),
        // owner fallback; no silent pixelgo@upi fallback here.
        $upiId = null;
        $upiName = null;
        $upiOutletId = \App\Services\RazorpayVerifyService::outletIdForBooking($booking);
        $upiOwner = Owner::find($booking->owner_id);
        if ($upiOutletId) {
            $upiOutlet = \App\Models\BusinessOutlet::find($upiOutletId);
            if ($upiOutlet && $upiOutlet->upi_id) {
                $upiId = $upiOutlet->upi_id;
                $upiName = $upiOutlet->upi_name;
                if ($upiOutlet->owner_id) {
                    $upiOwner = Owner::find($upiOutlet->owner_id) ?: $upiOwner;
                }
            }
        }
        if (!$upiId && $upiOwner) {
            $upiId = $upiOwner->upi_id ?: null;
            $upiName = $upiOwner->upi_name ?: null;
        }

        // Phase 3: dynamic QR for hotel bookings, same pattern as Bar
        // (tr=BAR{id}) and POS (tr=RESTO{id}), with a booking
        // reference. No silent platform VPA fallback: when no UPI id
        // exists the guest gets an explicit message instead.
        $upiUri = null;
        $upiQrUrl = null;
        if ($upiId) {
            $upiUri = 'upi://pay?pa=' . $upiId . '&pn=' . urlencode($upiName ?: 'PixelGo HMS')
                . '&am=' . number_format((float) $booking->due_amount, 2, '.', '')
                . '&tr=BOOK' . $booking->id . '&tn=Booking' . $booking->id . '&cu=INR';
            $upiQrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=' . urlencode($upiUri);
        }

        // Phase 5: a vendor-owned Razorpay gateway, when active with an
        // active subscription, is the merchant of record for this
        // booking — the guest app shows the vendor business name on
        // checkout instead of the platform name.
        $vendorGateway = null;
        $vendorOwner = Owner::find($booking->owner_id);
        if ($vendorOwner) {
            $vg = \App\Services\VendorGatewayService::vendorRazorpayGateway($vendorOwner);
            if ($vg && \App\Services\VendorGatewayService::subscriptionActive($vendorOwner)) {
                $vendorGateway = [
                    'gateway' => 'razorpay',
                    'vendor_owned' => true,
                    'merchant_name' => \App\Services\VendorGatewayService::merchantName($vendorOwner),
                    'gateway_id' => $vg->id,
                ];
            }
        }

        return responseSuccess('payment_methods', $notify, [
            'booking' => $booking,
            'methods' => $gatewayCurrency,
            'vendor_gateways' => $vendorGateways,
            'vendor_gateway' => $vendorGateway,
            'upi_id' => $upiId,
            'upi_name' => $upiName,
            'upi_uri' => $upiUri,
            'upi_qr_url' => $upiQrUrl,
            'upi_message' => $upiId ? null : 'UPI payment is not set up for this hotel yet. Please pay by Razorpay or ask the hotel.',
            'outlet_id' => $upiOutletId,
            'upi_payee_owner_id' => $upiOwner?->id,
            'image_path' => getFilePath('gateway')
        ]);
    }

    /**
     * Phase 3: UTR format + duplicate check for manual payments.
     * UPI references are 12 digits; bank references (IMPS/NEFT/RTGS)
     * are 12 to 22 letters or digits. Returns an error message, or
     * null when the reference is usable. A well-formed UTR still
     * proves nothing on its own: vendor approval stays the only
     * confirm path, so a fake 12 digit number stays pending.
     */
    public static function validateManualUtr(?string $utr, string $methodCode): ?string
    {
        if ($utr === null || trim($utr) === '') {
            return null;
        }
        $utr = trim($utr);
        $ok = $methodCode === 'upi'
            ? (bool) preg_match('/^\d{12}$/', $utr)
            : (bool) preg_match('/^[A-Za-z0-9]{12,22}$/', $utr);
        if (!$ok) {
            return $methodCode === 'upi'
                ? 'Enter the 12 digit UPI transaction reference (UTR).'
                : 'Enter a valid bank transaction reference (12 to 22 letters or digits).';
        }
        if (PaymentLog::where('transaction_id', $utr)->exists()) {
            return 'This transaction reference has already been used for another payment.';
        }
        return null;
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

            // Phase 3: UTR format + duplicate check. Reject any UTR
            // already used on any booking.
            $utrError = self::validateManualUtr($request->transaction_id, (string) $request->method_code);
            if ($utrError !== null) {
                $notify[] = $utrError;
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

        $vendor = Owner::find($booking->owner_id);
        $verify = app(\App\Services\RazorpayVerifyService::class);
        $vendorService = app(\App\Services\VendorGatewayService::class);

        // Phase 5: vendor-owned gateway first. When the vendor linked
        // their OWN Razorpay account (and holds an active subscription,
        // the commission model for money that never touches the
        // platform account), the order is created against the vendor
        // keys with NO transfers — the full amount lands in the vendor
        // account. A failure here never kills checkout: it falls back
        // to the platform gateway (Option 3) with a clear message.
        $fallbackToPlatform = false;
        $fallbackMessage = null;
        $vendorGateway = $vendor ? \App\Services\VendorGatewayService::vendorRazorpayGateway($vendor) : null;
        if ($vendor && $vendorGateway && \App\Services\VendorGatewayService::subscriptionActive($vendor)) {
            try {
                $credentials = (array) ($vendorGateway->credentials ?? []);
                $order = $vendorService->createVendorOrder($vendorGateway, [
                    'receipt'  => 'b_' . $booking->id . '_' . substr((string) now()->timestamp, -8),
                    'amount'   => (int) round($amount * 100),
                    'currency' => 'INR',
                    'notes'    => [
                        'booking_id'     => $booking->id,
                        'booking_number' => $booking->booking_number,
                        'user_id'        => $user->id,
                    ],
                ]);
                return responseSuccess('razorpay_initiated', ['Razorpay order created'], [
                    'razorpay' => [
                        'order_id'       => is_array($order) ? ($order['id'] ?? '') : ($order->id ?? ''),
                        'amount'         => $amount,
                        'amount_paise'   => (int) round($amount * 100),
                        'currency'       => 'INR',
                        'key'            => (string) ($credentials['key_id'] ?? $credentials['key'] ?? ''),
                        'vendor_gateway' => true,
                        'gateway_id'     => $vendorGateway->id,
                        'merchant_name'  => \App\Services\VendorGatewayService::merchantName($vendor),
                        'split_attached' => false,
                        'fallback_triggered' => false,
                        'fallback_to_platform' => false,
                        'platform_fee'   => 0.0,
                        'vendor_amount'  => $amount,
                        'vendor_linked'  => true,
                        'description'    => 'Booking ' . ($booking->booking_number ?? $booking->id),
                    ],
                ]);
            } catch (\App\Services\RazorpayVerifyException $e) {
                \Illuminate\Support\Facades\Log::warning('Vendor-owned gateway failed, falling back to platform gateway', [
                    'booking_id' => $booking->id, 'owner_id' => $vendor->id, 'error' => $e->getMessage(),
                ]);
                $fallbackToPlatform = true;
                $fallbackMessage = 'The hotel payment gateway is unavailable, so this payment uses the platform gateway.';
            }
        }

        if (!$key || !$secret) {
            return responseError('validation_error', ['Razorpay is not configured by the platform admin.']);
        }

        try {
            $api = new RazorpayApi($key, $secret);

            // Route split via the shared service (single place for the
            // split math, the transfer record, and the Route-rejection
            // rule: a rejected split retries once as a plain order with
            // the split rows still recorded (pending) for the RazorpayX
            // payout autopilot — never a silent non-split order that
            // strands the vendor's share in PixelGo's account.
            $splitResult = $verify->createOrderWithSplit([
                'receipt'  => 'b_' . $booking->id . '_' . substr((string) now()->timestamp, -8),
                'amount'   => (int) round($amount * 100),
                'currency' => 'INR',
                'notes'    => [
                    'booking_id'     => $booking->id,
                    'booking_number' => $booking->booking_number,
                    'user_id'        => $user->id,
                ],
            ], $vendor, $amount, $booking->id, $api, \App\Services\RazorpayVerifyService::outletIdForBooking($booking));

            $order = $splitResult['order'];
            $splitAttached = $splitResult['split_attached'];
            $fallbackTriggered = $splitResult['fallback_triggered'];
            $platformFee = $splitResult['platform_fee'];
            $vendorAmount = $splitResult['vendor_amount'];

            return responseSuccess('razorpay_initiated', ['Razorpay order created'], [
                'razorpay' => [
                    'order_id'       => $order['id'],
                    'amount'         => $amount,
                    'amount_paise'   => (int) round($amount * 100),
                    'currency'       => 'INR',
                    'key'            => $key,
                    'vendor_gateway' => false,
                    'split_attached' => $splitAttached,
                    'fallback_triggered' => $fallbackTriggered,
                    'fallback_to_platform' => $fallbackToPlatform,
                    'fallback_message' => $fallbackMessage,
                    'platform_fee'   => $platformFee,
                    'vendor_amount'  => $vendorAmount,
                    'vendor_linked'  => $vendor && $vendor->razorpay_account_id ? true : false,
                    'description'    => 'Booking ' . ($booking->booking_number ?? $booking->id),
                ],
            ]);
        } catch (\Throwable $e) {
            return responseError('validation_error', [$e->getMessage()],
                $fallbackToPlatform ? ['fallback_to_platform' => true, 'fallback_message' => $fallbackMessage] : null);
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

        // Phase 5: the payment is verified against the keys that
        // created its order — the vendor's own keys for a vendor
        // gateway order, the platform keys otherwise. The order is
        // looked up in the vendor account first; a signature made
        // under the vendor keys can only verify there.
        $resolved = ['api' => null, 'gateway' => null];
        $vendor = Owner::find($booking->owner_id);
        if ($vendor) {
            try {
                $resolved = app(\App\Services\VendorGatewayService::class)->resolveApiForOrder($request->razorpay_order_id, $vendor);
            } catch (\App\Services\RazorpayVerifyException $e) {
                // No account knows this order (or no keys are
                // configured): confirmPayment below throws the same
                // as before, as a 422, instead of a 500 here.
                $resolved = ['api' => null, 'gateway' => null];
            }
        }

        try {
            $confirmed = $verify->confirmPayment(
                $request->razorpay_order_id,
                $request->razorpay_payment_id,
                $request->razorpay_signature,
                (int) round($due * 100),
                ['b_' . $booking->id . '_'],
                null,
                $resolved['api'],
            );
        } catch (\App\Services\RazorpayVerifyException $e) {
            return responseError('validation_error', [$e->getMessage()], 422);
        }

        $log = null;
        $vendorGatewayId = $resolved['gateway']?->id;
        \Illuminate\Support\Facades\DB::transaction(function () use ($booking, $confirmed, &$log, $vendorGatewayId) {
            $log = new PaymentLog();
            $log->booking_id     = $booking->id;
            $log->amount         = $confirmed['amount'];
            $log->type           = 'RECEIVED';
            $log->gateway_name   = 'razorpay';
            $log->transaction_id = $confirmed['payment_id'];
            $log->status         = 'completed';
            // Phase 5: which vendor gateway row this payment went
            // through, so a later refund runs against the vendor keys.
            if ($vendorGatewayId && \Illuminate\Support\Facades\Schema::hasColumn('payment_logs', 'owner_payment_gateway_id')) {
                $log->owner_payment_gateway_id = $vendorGatewayId;
            }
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
