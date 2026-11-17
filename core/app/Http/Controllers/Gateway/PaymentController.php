<?php

namespace App\Http\Controllers\Gateway;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Lib\FormProcessor;
use App\Models\AdminNotification;
use App\Models\Booking;
use App\Models\Deposit;
use App\Models\GatewayCurrency;
use App\Models\Owner;
use App\Models\OwnerNotification;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Plan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Razorpay\Api\Api;

class PaymentController extends Controller
{
    protected $razorpay;

    public function __construct()
    {
        $key = trim((string) (config('razorpay.key') ?: env('RAZORPAY_KEY', '')));
        $secret = trim((string) (config('razorpay.secret') ?: env('RAZORPAY_SECRET', '')));
        if ($key !== '' && $secret !== '') {
            $this->razorpay = new Api($key, $secret);
        }
    }

    public function vendorWebhook(Request $request, $gateway, $owner_id)
    {
        $vendorGateway = \App\Models\OwnerPaymentGateway::where('owner_id', $owner_id)
            ->where('gateway_name', $gateway)
            ->where('is_active', 1)
            ->first();

        if (!$vendorGateway) {
            return response()->json(['status' => 'error', 'message' => 'Gateway not active or found'], 404);
        }

        // Group 2 (FA-120/PAY-12, FA-046): the old code hardcoded
        // "$isValid = true" and then credited whatever amount and booking
        // id the request body claimed — anyone could forge a webhook and
        // mark any booking paid. Now the Razorpay webhook signature
        // (HMAC-SHA256 over the raw body) is verified against the vendor's
        // configured webhook secret, and the payment is fetched from
        // Razorpay before anything is credited. No secret configured means
        // the webhook is refused, not accepted.
        $verify = app(\App\Services\RazorpayVerifyService::class);
        $credentials = (array) ($vendorGateway->credentials ?? []);
        $webhookSecret = (string) ($credentials['webhook_secret'] ?? '');
        if ($webhookSecret === '') {
            \Illuminate\Support\Facades\Log::warning("Vendor webhook refused: no webhook secret configured for gateway {$gateway}, owner {$owner_id}");
            return response()->json(['status' => 'error', 'message' => 'Webhook secret not configured'], 400);
        }

        try {
            $verify->verifyWebhookSignature(
                $request->getContent(),
                (string) $request->header('X-Razorpay-Signature', ''),
                $webhookSecret
            );
        } catch (\App\Services\RazorpayVerifyException $e) {
            return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 400);
        }

        // Only a captured payment settles a booking. Other events
        // (payment.failed, order.paid, ...) are acknowledged, not acted on.
        if ($request->input('event') !== 'payment.captured') {
            return response()->json(['status' => 'success']);
        }

        $transactionId = $request->input('payload.payment.entity.id');
        $bookingId = $request->input('payload.payment.entity.notes.booking_id');
        if (!$transactionId || !$bookingId) {
            \Illuminate\Support\Facades\Log::warning("Vendor webhook ignored: missing payment id or booking reference (gateway {$gateway}, owner {$owner_id})");
            return response()->json(['status' => 'success']);
        }

        // Fetch the payment from Razorpay: the amount and the captured
        // status come from Razorpay, never from the webhook body. The
        // vendor's own keys are tried first; the platform keys are the
        // fallback (the platform creates the orders, so most payments live
        // in the platform account). If no account knows the payment, it is
        // logged and acknowledged without crediting anything; if the fetch
        // itself fails, it is a 500 so Razorpay retries the webhook.
        $vendorKey = (string) ($credentials['key_id'] ?? $credentials['key'] ?? '');
        $vendorSecret = (string) ($credentials['key_secret'] ?? $credentials['secret'] ?? '');
        $attempts = [];
        if ($vendorKey !== '' && $vendorSecret !== '') {
            $attempts[] = $verify->api($vendorKey, $vendorSecret);
        }
        $attempts[] = null; // platform keys (the service default)
        $payment = null;
        $lastErrorNotFound = false;
        foreach ($attempts as $api) {
            try {
                $payment = $verify->fetchPayment($transactionId, $api);
                break;
            } catch (\App\Services\RazorpayNotFoundException $e) {
                $lastErrorNotFound = true;
            } catch (\App\Services\RazorpayVerifyException $e) {
                $lastErrorNotFound = false;
            }
        }
        if ($payment === null) {
            if ($lastErrorNotFound) {
                \Illuminate\Support\Facades\Log::warning("Vendor webhook ignored: unknown payment {$transactionId} (gateway {$gateway}, owner {$owner_id})");
                return response()->json(['status' => 'success']);
            }
            return response()->json(['status' => 'error', 'message' => 'Could not verify the payment with Razorpay'], 500);
        }

        if (($payment['status'] ?? null) !== 'captured') {
            return response()->json(['status' => 'success']);
        }
        // The payment must provably belong to this booking: the booking
        // reference Razorpay itself returns on the fetched payment must
        // equal the one in the webhook body. A signed body that merely
        // claims a booking id is not enough — the claim has to match the
        // payment's own record, or nothing is credited.
        $fetchedBookingId = $payment['notes']['booking_id'] ?? null;
        if ($fetchedBookingId === null || (string) $fetchedBookingId !== (string) $bookingId) {
            \Illuminate\Support\Facades\Log::warning("Vendor webhook ignored: payment {$transactionId} is not for booking {$bookingId} (gateway {$gateway}, owner {$owner_id})");
            return response()->json(['status' => 'success']);
        }
        $amount = (int) ($payment['amount'] ?? 0) / 100;
        if ($amount <= 0) {
            return response()->json(['status' => 'success']);
        }

        $booking = Booking::where('id', $bookingId)->where('owner_id', $owner_id)->first();
        if ($booking) {
            // Check if payment log already exists
            $existingLog = \App\Models\PaymentLog::where('transaction_id', $transactionId)->first();

            if (!$existingLog) {
                $paymentLog = new \App\Models\PaymentLog();
                $paymentLog->booking_id = $booking->id;
                $paymentLog->amount = $amount;
                $paymentLog->type = 'RECEIVED';
                $paymentLog->gateway_name = $gateway;
                $paymentLog->transaction_id = $transactionId;
                $paymentLog->status = 'completed';
                // Phase 5: the payment went through this vendor gateway
                // row, so a later refund runs against the vendor keys.
                if (\Illuminate\Support\Facades\Schema::hasColumn('payment_logs', 'owner_payment_gateway_id')) {
                    $paymentLog->owner_payment_gateway_id = $vendorGateway->id;
                }
                $paymentLog->save();

                $booking->paid_amount += $amount;
                $booking->save();
            }
        }

        return response()->json(['status' => 'success']);
    }

    public function deposit()
    {
        if (currentAuth()['type'] == 'owner') {
            return redirect()->to(route('owner.subscriptions.index') . '#pills-wallet');
        }

        $gatewayCurrency = GatewayCurrency::whereHas('method', function ($gate) {
            $gate->where('status', Status::ENABLE);
        })->with('method')->orderby('name')->get();
        $pageTitle = 'Deposit Methods';

        $pendingPayment = null;
        $plans = collect([]);
        if (currentAuth()['type'] == 'owner') {
            $pageTitle = 'Subscription';
            $view = 'owner.payment.deposit';
            $pendingPayment = Deposit::pending()->where('owner_id', getOwnerParentId())->latest()->first();
            $plans = Plan::where('is_active', 1)->get();
        } else {
            abort('404');
        }

        return view($view, compact('gatewayCurrency', 'pageTitle', 'pendingPayment', 'plans'));
    }

    public function depositInsert(Request $request)
    {
        $currentAuth = currentAuth();
        $payFor = 'nullable';
        $amountValidation = 'required|numeric|gt:0';

        if ($currentAuth['type'] == 'owner') {
            if ($request->plan_id) {
                $payFor = 'nullable';
                $amountValidation = 'nullable';
            } elseif ($request->gateway == 'razorpay' && $request->amount > 0) {
                // Direct wallet top-up via Razorpay - use user-typed amount
                $payFor = 'nullable';
                $amountValidation = 'required|numeric|gt:0';
            } else {
                $payFor = 'required|integer|gt:0|lte:' . gs('maximum_payment_month');
                $amountValidation = 'nullable|numeric|gt:0';
            }
        }

        $request->validate([
            'amount'        => $amountValidation,
            'gateway'       => 'required',
            'currency'      => 'required',
            'pay_for_month' => $payFor,
            'plan_id'       => 'nullable|exists:plans,id'
        ]);

        $owner   = null;
        $booking = null;
        $amount  = $request->amount;
        $ownerId = 0;

        if ($currentAuth['type'] == 'owner') {
            $owner = authOwner();
            $ownerId = $owner->id;
            
            if ($request->plan_id) {
                $plan = Plan::findOrFail($request->plan_id);
                $amount = $plan->price;
            } elseif ($request->gateway == 'razorpay' && $request->amount > 0) {
                // Direct wallet top-up via Razorpay - use the user-typed amount as-is
                $amount = $request->amount;
            } else {
                $amount = $request->pay_for_month * gs('bill_per_month');
            }

            if ($request->gateway == -1) {
                if ($amount > $owner->balance) {
                    $notify[] = ['error', 'Insufficient balance'];
                    return back()->withNotify($notify);
                }

                $deposit = new Deposit();
                $deposit->owner_id        = $owner->id;
                $deposit->method_code     = -1;
                $deposit->method_currency = gs('cur_text');
                $deposit->amount          = $amount;
                $deposit->charge          = 0;
                $deposit->rate            = 1;
                $deposit->final_amount    = $amount;
                $deposit->btc_amount      = 0;
                $deposit->btc_wallet      = '';
                $deposit->trx             = getTrx();
                $deposit->pay_for_month   = $request->pay_for_month;
                $deposit->status          = Status::PAYMENT_SUCCESS;
                $deposit->save();

                session()->put('Track', $deposit->trx);

                $this->billPayByWalletBalance($request, $amount);

                $notify[] = ['success', 'Payment completed successfully'];
                return to_route('owner.dashboard')->withNotify($notify);
            }

            if ($request->gateway == 'razorpay') {
                return $this->processRazorpayPayment($request, $amount, $owner);
            }
        }

        $gate = GatewayCurrency::whereHas('method', function ($gate) {
            $gate->where('status', Status::ENABLE);
        })->where('method_code', $request->gateway)->where('currency', $request->currency)->first();
        if (!$gate) {
            $notify[] = ['error', 'Invalid gateway'];
            return back()->withNotify($notify);
        }

        if ($gate->min_amount > $amount || $gate->max_amount < $amount) {
            $notify[] = ['error', 'Please follow deposit limit'];
            return back()->withNotify($notify);
        }

        if ($currentAuth['type'] == 'user') {
            $bookingId = session()->get('booking_id');
            $booking = Booking::find($bookingId);
            $ownerId = $booking->owner_id;

            if ($amount > ($booking->total_amount - $booking->paid_amount)) {
                $notify[] = ['error', 'Amount should be less than or equal to payable amount'];
                return back()->withNotify($notify);
            }
        }

        $charge      = $gate->fixed_charge + ($amount * $gate->percent_charge / 100);
        $payable     = $amount + $charge;
        $finalAmount = $payable * $gate->rate;

        if ($currentAuth['type'] == 'owner') {
            $redirectTo = 'owner.deposit.confirm';
            $successURL = 'owner.payment.history';
            $failedURL = 'owner.deposit.index';
        } else {
            $redirectTo = $failedURL = 'user.deposit.confirm';
            $successURL = 'home';
        }

        $data = new Deposit();
        $data->user_id         = auth()->user() ? auth()->user()->id : 0;
        $data->owner_id        = $ownerId;
        $data->pay_for_month   = $request->pay_for_month ?? 0;
        
        if (isset($plan)) {
             $data->detail = ['plan_id' => $plan->id];
        }

        $data->booking_id      = $booking->id ?? 0;
        $data->method_code     = $gate->method_code;
        $data->method_currency = strtoupper($gate->currency);
        $data->amount          = $amount;
        $data->charge          = $charge;
        $data->rate            = $gate->rate;
        $data->final_amount    = $finalAmount;
        $data->btc_amount      = 0;
        $data->btc_wallet      = '';
        $data->trx             = getTrx();
        $data->success_url     = route($successURL);
        $data->failed_url      = route($failedURL);
        $data->save();

        session()->put('Track', $data->trx);
        return to_route($redirectTo);
    }

    private function billPayByWalletBalance($request, $amount)
    {
        $owner = authOwner();
        
        if ($request->plan_id) {
             $plan = Plan::findOrFail($request->plan_id);
             $owner->plan_id = $plan->id;
             $owner->expire_at = now()->addDays($plan->duration_days); 
             
             if ($owner->setup_step == 1) {
                 $owner->setup_step = 2;
             }
             $owner->save();
             
             $owner->balance -= $amount;
             $owner->save();
             
             $transaction                = new Transaction();
             $transaction->owner_id      = $owner->id;
             $transaction->amount        = $amount;
             $transaction->post_balance  = $owner->balance;
             $transaction->charge        = 0;
             $transaction->trx_type      = '-';
             $transaction->details       = 'Subscription Plan: ' . $plan->name;
             $transaction->trx           = getTrx();
             $transaction->remark        = 'plan_subscription';
             $transaction->save();
             
             notify($owner, 'PLAN_PURCHASED', [
                 'plan_name' => $plan->name,
                 'amount' => showAmount($amount),
                 'trx' => $transaction->trx
             ]);
             
             return;
        }

        $nextExpireDate = Carbon::parse($owner->expire_at)->addMonth($request->pay_for_month * 1)->subDay();

        $owner->balance -= $amount;
        $owner->expire_at = $nextExpireDate;
        $owner->save();

        $transaction                = new Transaction();
        $transaction->owner_id      = $owner->id;
        $transaction->amount        = $amount;
        $transaction->post_balance  = $owner->balance;
        $transaction->charge        = 0;
        $transaction->trx_type      = '-';
        $transaction->details       = 'Payment for ' . $request->pay_for_month . ' months';
        $transaction->trx           = getTrx();
        $transaction->remark        = 'monthly_bill_payment';
        $transaction->save();

        notify($owner, 'BILL_PAYMENT_COMPLETED', [
            'amount_per_month' => showAmount($transaction->amount / $request->pay_for_month, currencyFormat: false),
            'total_month'      => $request->pay_for_month,
            'amount'           => showAmount($transaction->amount, currencyFormat: false),
            'charge'           => showAmount($transaction->charge, currencyFormat: false),
            'final_amount'     => showAmount($transaction->amount, currencyFormat: false),
            'expire_at'        => showDateTime($owner->expire_at, 'd M, Y'),
            'trx'              => $transaction->trx
        ]);

        \App\Models\Reseller::creditCommission($owner, $amount, $transaction->trx);
    }

    // Group 10 (W53): the confirm link is a 30-minute temporary
    // signed URL minted by Api\PaymentController::paymentInsert — the
    // 'signed' middleware proves the server minted it. The old
    // encrypt($data->id) hash had no expiry and was not bound to a
    // session or device.
    public function appDepositConfirm($deposit)
    {
        $data = Deposit::where('id', $deposit)->where('status', Status::PAYMENT_INITIATE)->orderBy('id', 'DESC')->firstOrFail();
        $user = User::findOrFail($data->user_id);
        auth()->login($user);
        session()->put('Track', $data->trx);
        return to_route('user.deposit.confirm');
    }

    public function depositConfirm()
    {
        $track = session()->get('Track');
        $deposit = Deposit::where('trx', $track)->where('status', Status::PAYMENT_INITIATE)->orderBy('id', 'DESC')->with('gateway')->firstOrFail();

        if ($deposit->method_code >= 1000) {
            if ($deposit->user_id) {
                return to_route('user.deposit.manual.confirm');
            } else {
                return to_route('owner.deposit.manual.confirm');
            }
        }

        $dirName = $deposit->gateway->alias;
        $new = __NAMESPACE__ . '\\' . $dirName . '\\ProcessController';

        $data = $new::process($deposit);
        $data = json_decode($data);

        if (isset($data->error)) {
            $notify[] = ['error', $data->message];
            return back()->withNotify($notify);
        }
        if (isset($data->redirect)) {
            return redirect($data->redirect_url);
        }

        if (@$data->session) {
            $deposit->btc_wallet = $data->session->id;
            $deposit->save();
        }

        if (currentAuth()['type'] == 'owner') {
            $view = $data->view;
            $view = str_replace('user.', 'owner.', $view);
        } else {
            $view = "Template::" . $data->view;
        }

        $pageTitle = 'Payment Confirm';
        return view($view, compact('data', 'pageTitle', 'deposit'));
    }

    protected function processRazorpayPayment($request, $amount, $owner)
    {
        // Save to deposits table - Razorpay order will be created on the confirm page via AJAX
        $deposit = new Deposit();
        $deposit->owner_id = $owner->id;
        $deposit->method_code = 0; // Razorpay
        $deposit->method_currency = gs('cur_text');
        $deposit->amount = $amount;
        $deposit->charge = 0;
        $deposit->rate = 1;
        $deposit->final_amount = $amount;
        $deposit->btc_amount = 0;
        $deposit->btc_wallet = '';
        $deposit->trx = getTrx();
        $deposit->pay_for_month = $request->pay_for_month ?? 0;
        if ($request->plan_id) {
            $deposit->detail = ['plan_id' => $request->plan_id];
        }
        $deposit->status = Status::PAYMENT_INITIATE;
        $deposit->save();

        session()->put('Track', $deposit->trx);

        // Redirect to Razorpay confirmation page where checkout form will be shown
        return to_route('owner.deposit.razorpay.confirm', ['trx' => $deposit->trx]);
    }

    public function razorpayConfirm(Request $request, $trx)
    {
        $deposit = Deposit::where('trx', $trx)
            ->where('owner_id', authOwner()->id)
            ->where('status', Status::PAYMENT_INITIATE)
            ->firstOrFail();

        $pageTitle = 'Razorpay Payment Confirmation';
        
        $successUrl = route('owner.deposit.index');
        // Check if user is in onboarding flow
        if (authOwner()->setup_step == 1) {
             $successUrl = route('owner.onboarding.subdomain');
        }

        return view('owner.payment.razorpay', compact('deposit', 'pageTitle', 'successUrl'));
    }

    public function verifyRazorpayPayment(Request $request)
    {
        $request->validate([
            'razorpay_order_id' => 'required',
            'razorpay_payment_id' => 'required',
            'razorpay_signature' => 'required',
        ]);

        try {
            if (!$this->razorpay) {
                $key = trim((string) (config('razorpay.key') ?: env('RAZORPAY_KEY', '')));
                $secret = trim((string) (config('razorpay.secret') ?: env('RAZORPAY_SECRET', '')));
                $this->razorpay = new Api($key, $secret);
            }

            // Verify signature
            $attributes = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
            ];
            $this->razorpay->utility->verifyPaymentSignature($attributes);

            // Update deposit
            $deposit = Deposit::where('btc_wallet', $request->razorpay_order_id)
                ->where('status', Status::PAYMENT_INITIATE)
                ->firstOrFail();

            // Group 2 (PAY-42, extra: same hole class as the Group 2 list —
            // signature only, no payment fetch): the payment must be fetched
            // from Razorpay and captured for exactly the deposit amount, and
            // the order must be one this deposit created (receipt is the
            // deposit trx, or a subscription-checkout "sub_..." order tied
            // to the same deposit).
            app(\App\Services\RazorpayVerifyService::class)->confirmPayment(
                $request->razorpay_order_id,
                $request->razorpay_payment_id,
                $request->razorpay_signature,
                (int) round((float) $deposit->final_amount * 100),
                [$deposit->trx, 'sub_' . $deposit->owner_id . '_'],
                (int) round((float) $deposit->final_amount * 100),
            );

            // Store payment_id and signature in detail field, merging with existing details
            $details = $deposit->detail ?? [];
            if (is_object($details)) {
                $details = (array) $details;
            }
            
            $details['payment_id'] = $request->razorpay_payment_id;
            $details['signature'] = $request->razorpay_signature;
            
            $deposit->detail = $details;
            $deposit->status = Status::PAYMENT_SUCCESS;
            $deposit->save();

            // Update owner subscription and create transactions
            $this->userDataUpdate($deposit);

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            \Log::error('Razorpay Verification Error: ' . $e->getMessage());
            return response()->json(['status' => 'failure']);
        }
    }

    public function history()
    {
        $pageTitle = 'Payment History';
        $deposits = Deposit::where('owner_id', authOwner()->id)->latest()->paginate(10);
        return view('owner.payment.history', compact('pageTitle', 'deposits'));
    }

    public static function userDataUpdate($deposit, $isManual = null)
    {
        if ($deposit->status == Status::PAYMENT_INITIATE || $deposit->status == Status::PAYMENT_PENDING) {
            $deposit->status = Status::PAYMENT_SUCCESS;
            $deposit->save();

            $methodName = $deposit->methodName();

            // Check for BusinessPlan Subscription
            $businessPlanId = null;
            $outlets = 1;
            if (is_array($detail) && isset($detail['business_plan_id'])) {
                $businessPlanId = $detail['business_plan_id'];
                $outlets = $detail['outlets'] ?? 1;
            } elseif (is_object($detail) && isset($detail->business_plan_id)) {
                $businessPlanId = $detail->business_plan_id;
                $outlets = $detail->outlets ?? 1;
            }

            if ($businessPlanId) {
                $owner = Owner::find($deposit->owner_id);
                $plan = \App\Models\BusinessPlan::find($businessPlanId);
                if ($plan && $owner) {
                    $subscription = new \App\Models\OwnerSubscription();
                    $subscription->owner_id = $owner->id;
                    $subscription->business_plan_id = $plan->id;
                    $subscription->modes = $plan->modes;
                    $subscription->outlets = $outlets;
                    $subscription->price = $deposit->amount;
                    $subscription->expires_at = $plan->billing_cycle == 'yearly' ? now()->addYear() : now()->addMonth();
                    $subscription->status = 1;
                    $subscription->save();

                    $modes = is_array($owner->business_modes) ? $owner->business_modes : json_decode($owner->business_modes, true) ?? [];
                    $allowedOutlets = is_array($owner->allowed_outlets) ? $owner->allowed_outlets : json_decode($owner->allowed_outlets, true) ?? [];
                    foreach ($plan->modes as $m) {
                        if (!in_array($m, $modes)) {
                            $modes[] = $m;
                        }
                        $allowedOutlets[$m] = ($allowedOutlets[$m] ?? 0) + $outlets;
                    }
                    $owner->business_modes = array_values(array_unique($modes));
                    $owner->allowed_outlets = $allowedOutlets;
                    $owner->save();

                    $transaction = new Transaction();
                    $transaction->owner_id = $owner->id;
                    $transaction->amount = $deposit->amount;
                    $transaction->post_balance = $owner->balance;
                    $transaction->charge = $deposit->charge;
                    $transaction->trx_type = '-';
                    $transaction->details = 'Subscription Plan: ' . $plan->name . ' (' . $outlets . ' Outlets)';
                    $transaction->trx = $deposit->trx;
                    $transaction->remark = 'plan_subscription';
                    $transaction->save();

                    \App\Models\Reseller::creditCommission($owner, $deposit->amount, $deposit->trx);
                }
                return;
            }

            if ($planId) {
                 $owner = Owner::find($deposit->owner_id);
                 $plan = Plan::find($planId);
                 
                 $owner->plan_id = $plan->id;
                 $owner->expire_at = now()->addDays($plan->duration_days); 
                 
                 if ($owner->setup_step == 1) {
                     $owner->setup_step = 2;
                 }
                 
                 $owner->save();
                 
                 $owner->balance += $deposit->amount;
                 $owner->save();
                 
                 $transaction = new Transaction();
                 $transaction->owner_id = $owner->id;
                 $transaction->amount = $deposit->amount;
                 $transaction->post_balance = $owner->balance;
                 $transaction->charge = $deposit->charge;
                 $transaction->trx_type = '+';
                 $transaction->details = 'Payment via ' . $methodName;
                 $transaction->trx = $deposit->trx;
                 $transaction->remark = 'payment';
                 $transaction->save();
                 
                 $owner->balance -= $deposit->amount;
                 $owner->save();
                 
                 $transaction = new Transaction();
                 $transaction->owner_id = $owner->id;
                 $transaction->amount = $deposit->amount;
                 $transaction->post_balance = $owner->balance;
                 $transaction->charge = $deposit->charge;
                 $transaction->trx_type = '-';
                 $transaction->details = 'Subscription Plan: ' . $plan->name;
                 $transaction->trx = $deposit->trx;
                 $transaction->remark = 'plan_subscription';
                 $transaction->save();
                 
                 notify($owner, 'PLAN_PURCHASED', [
                     'plan_name' => $plan->name,
                     'amount' => showAmount($deposit->amount),
                     'trx' => $deposit->trx
                 ]);
                 
                 \App\Models\Reseller::creditCommission($owner, $deposit->amount, $deposit->trx);

                 return;
            }

            if ($deposit->pay_for_month != 0) {
                $owner = Owner::find($deposit->owner_id);
                $owner->balance += $deposit->amount;
                $owner->save();

                $transaction               = new Transaction();
                $transaction->owner_id     = $owner->id;
                $transaction->amount       = $deposit->amount;
                $transaction->post_balance = $owner->balance;
                $transaction->charge       = $deposit->charge;
                $transaction->trx_type     = '+';
                $transaction->details      = 'Payment via ' . $methodName;
                $transaction->trx          = $deposit->trx;
                $transaction->remark       = 'payment';
                $transaction->save();

                $nextExpireDate = Carbon::parse($owner->expire_at)->addMonth($deposit->pay_for_month)->subDay();

                $owner->expire_at = $nextExpireDate;
                $owner->balance -= $deposit->amount;
                $owner->save();

                $transaction               = new Transaction();
                $transaction->owner_id     = $owner->id;
                $transaction->amount       = $deposit->amount;
                $transaction->post_balance = $owner->balance;
                $transaction->charge       = $deposit->charge;
                $transaction->trx_type     = '-';
                $transaction->details      = 'Payment via ' . $methodName . ' for ' . $deposit->pay_for_month . ' months';
                $transaction->trx          = $deposit->trx;
                $transaction->remark       = 'monthly_bill_payment';
                $transaction->save();

                notify($owner, 'BILL_PAYMENT_COMPLETED', [
                    'amount_per_month' => showAmount($deposit->amount / $deposit->pay_for_month, currencyFormat: false),
                    'total_month'      => $deposit->pay_for_month,
                    'amount'           => showAmount($deposit->amount, currencyFormat: false),
                    'charge'           => showAmount($transaction->charge, currencyFormat: false),
                    'final_amount'     => showAmount($deposit->final_amount, currencyFormat: false),
                    'expire_at'        => showDateTime($owner->expire_at, 'd M, Y'),
                    'trx'              => $transaction->trx
                ]);

                \App\Models\Reseller::creditCommission($owner, $deposit->amount, $deposit->trx);
            } else {
                $user = User::find($deposit->user_id);
                $booking = Booking::find($deposit->booking_id);
                $booking->paid_amount += $deposit->amount;
                $booking->save();

                $booking->createPaymentLog($deposit->amount, 'BOOKING_PAYMENT_RECEIVED', @$deposit->gateway->name, true, $booking->owner_id);

                $owner = Owner::find($booking->owner_id);
                $owner->balance += $deposit->amount;
                $owner->save();

                $transaction               = new Transaction();
                $transaction->owner_id     = $owner->id;
                $transaction->user_id      = $user->id;
                $transaction->amount       = $deposit->amount;
                $transaction->post_balance = $owner->balance;
                $transaction->charge       = $deposit->charge;
                $transaction->trx_type     = '+';
                $transaction->details      = 'Payment for booking via ' . $methodName;
                $transaction->trx          = $deposit->trx;
                $transaction->remark       = 'booking_payment';
                $transaction->save();

                $ownerNotification = new OwnerNotification();
                $ownerNotification->owner_id  = $owner->id;
                $ownerNotification->user_id   = $user->id;
                $ownerNotification->title     = 'Payment for booking via ' . $methodName;
                $ownerNotification->click_url = urlPath('owner.report.payments.received') . '?search=' . $booking->booking_number;
                $ownerNotification->save();

                notify($user, $isManual ? 'PAYMENT_MANUAL_APPROVED' : 'DIRECT_PAYMENT_SUCCESSFUL', [
                    'booking_number' => $booking->booking_number,
                    'amount'         => showAmount($deposit->amount, currencyFormat: false),
                    'charge'         => showAmount($deposit->charge, currencyFormat: false),
                    'rate'           => showAmount($deposit->rate, currencyFormat: false),
                    'method_name'    => $methodName,
                    'method_currency' => $deposit->method_currency,
                    'method_amount'  => showAmount($deposit->final_amount, currencyFormat: false),
                    'trx'            => $deposit->trx,
                ]);
            }
        }
    }

    public function manualDepositConfirm()
    {
        $track = session()->get('Track');
        $data = Deposit::with('gateway')->where('status', Status::PAYMENT_INITIATE)->where('trx', $track)->first();
        abort_if(!$data, 404);
        if ($data->method_code > 999) {
            $pageTitle = 'Confirm Deposit';
            $method = $data->gatewayCurrency();
            $gateway = $method->method;

            if ($data->user_id) {
                return view('Template::user.payment.manual', compact('data', 'pageTitle', 'method', 'gateway'));
            } else {
                return view('owner.payment.manual', compact('data', 'pageTitle', 'method', 'gateway'));
            }
        }
        abort(404);
    }

    public function manualDepositUpdate(Request $request)
    {
        $track = session()->get('Track');
        $data = Deposit::with('gateway')->where('status', Status::PAYMENT_INITIATE)->where('trx', $track)->first();
        abort_if(!$data, 404);
        $gatewayCurrency = $data->gatewayCurrency();
        $gateway = $gatewayCurrency->method;
        $formData = $gateway->form->form_data;

        $formProcessor = new FormProcessor();
        $validationRule = $formProcessor->valueValidation($formData);
        $request->validate($validationRule);
        $userData = $formProcessor->processFormData($request, $formData);

        $data->detail = $userData;
        $data->status = Status::PAYMENT_PENDING;
        $data->save();

        $methodName = $data->methodName();

        if ($data->user_id) {
            $ownerNotification = new OwnerNotification();
            $ownerNotification->user_id = $data->user->id;
            $ownerNotification->title = 'Payment request from ' . $data->user->username;
            $ownerNotification->click_url = urlPath('owner.deposit.details', $data->id);
            $ownerNotification->save();

            $user    = User::find($data->user_id);
            $booking = Booking::find($data->booking_id);

            notify($user, 'PAYMENT_MANUAL_REQUEST', [
                'booking_number'  => $booking->booking_number,
                'amount'          => showAmount($data->amount, currencyFormat: false),
                'charge'          => showAmount($data->charge, currencyFormat: false),
                'rate'            => showAmount($data->rate, currencyFormat: false),
                'method_name'     => $methodName,
                'method_currency' => $data->method_currency,
                'method_amount'   => showAmount($data->final_amount, currencyFormat: false),
                'trx'             => $data->trx
            ]);

            $url = 'user.booking.all';
        } else {
            $adminNotification = new AdminNotification();
            $adminNotification->owner_id = $data->owner_id;
            $adminNotification->title = 'Monthly Bill payment request from ' . $data->owner->fullname;
            $adminNotification->click_url = urlPath('admin.deposit.details', $data->id);
            $adminNotification->save();

            $owner = $data->owner;

            notify($owner, 'BILL_PAYMENT_MANUAL', [
                'total_month'    => $data->pay_for_month,
                'amount'          => showAmount($data->amount, currencyFormat: false),
                'charge'          => showAmount($data->charge, currencyFormat: false),
                'rate'           => showAmount($data->rate, currencyFormat: false),
                'method_name'    => $methodName,
                'method_currency' => $data->method_currency,
                'method_amount'  => showAmount($data->final_amount, currencyFormat: false),
                'trx'            => $data->trx
            ]);

            $url = 'owner.payment.history';
        }

        $notify[] = ['success', 'Your payment request has been taken'];
        return to_route($url)->withNotify($notify);
    }
}
