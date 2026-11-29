<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\BusinessPlan;
use App\Models\OwnerSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Razorpay\Api\Api;

class SubscriptionController extends Controller
{
    public function index()
    {
        $owner = auth()->user();

        $subscriptions = OwnerSubscription::where('owner_id', $owner->id)
                            ->with('businessPlan')
                            ->orderBy('id', 'desc')
                            ->get();

        $availablePlans = BusinessPlan::where('status', 1)->orderBy('id', 'desc')->get();

        $razorpayActive = (bool) trim((string) (config('razorpay.key') ?: env('RAZORPAY_KEY')));

        return responseSuccess('subscriptions_data', ['Subscriptions fetched successfully'], [
            'subscriptions' => $subscriptions,
            'available_plans' => $availablePlans,
            'razorpay_active' => $razorpayActive,
        ]);
    }

    /**
     * Initiate a Razorpay checkout for a subscription purchase.
     * Returns the Razorpay order details and a hosted-checkout URL so the
     * mobile app can either drive the SDK directly or open the web checkout
     * via launchUrl.
     */
    public function initiate(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:business_plans,id',
            'outlets' => 'required|integer|min:1',
        ]);

        $owner = auth()->user();
        $plan = BusinessPlan::findOrFail($request->plan_id);
        $totalPrice = $plan->base_price + ($plan->additional_outlet_price * ($request->outlets - 1));

        // Free plans skip the gateway entirely.
        if ($totalPrice <= 0) {
            return $this->purchase($request);
        }

        // Resolve & sanitize Razorpay credentials. config('razorpay.*') reads
        // config/razorpay.php; env() is the fallback for very old installs
        // where the config file hasn't been published yet. trim() handles
        // copy-paste whitespace; rzp_test_/rzp_live_ key prefix is required.
        $key = trim((string) (config('razorpay.key') ?: env('RAZORPAY_KEY')));
        $secret = trim((string) (config('razorpay.secret') ?: env('RAZORPAY_SECRET')));
        if ($key === '' || $secret === '') {
            return responseError('gateway_unavailable', ['Razorpay is not configured. Set RAZORPAY_KEY and RAZORPAY_SECRET in .env and run `php artisan config:clear`.']);
        }
        if (!preg_match('/^rzp_(test|live)_[A-Za-z0-9]+$/', $key)) {
            return responseError('gateway_unavailable', ['Razorpay key looks malformed (expected rzp_test_… or rzp_live_…). Check your .env.']);
        }

        try {
            $api = new Api($key, $secret);
            $receipt = 'sub_' . $owner->id . '_' . time();
            $razorpayOrder = $api->order->create([
                'receipt'  => $receipt,
                'amount'   => (int) round($totalPrice * 100),
                'currency' => 'INR',
                'notes'    => [
                    'owner_id' => $owner->id,
                    'plan_id'  => $plan->id,
                    'outlets'  => $request->outlets,
                ],
            ]);
        } catch (\Razorpay\Api\Errors\BadRequestError $e) {
            \Illuminate\Support\Facades\Log::error('Razorpay BadRequest creating subscription order', [
                'message' => $e->getMessage(),
                'key_prefix' => substr($key, 0, 12),
            ]);
            return responseError('gateway_auth', ['Razorpay rejected the order: ' . $e->getMessage() . '. Verify the Key Id and Secret in .env match the same Razorpay account.']);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Razorpay order creation failed for subscription', [
                'exception' => get_class($e),
                'message'   => $e->getMessage(),
                'key_prefix' => substr($key, 0, 12),
            ]);
            return responseError('gateway_error', ['Failed to initiate Razorpay order: ' . $e->getMessage()]);
        }

        // Cache the pending purchase so verify can complete it without trusting
        // the client's request body for plan/outlets/amount.
        $token = bin2hex(random_bytes(16));
        Cache::put('owner_sub_pending:' . $token, [
            'owner_id'           => $owner->id,
            'plan_id'            => $plan->id,
            'outlets'            => (int) $request->outlets,
            'amount'             => $totalPrice,
            'razorpay_order_id'  => $razorpayOrder['id'],
        ], now()->addMinutes(30));

        return responseSuccess('subscription_initiated', ['Payment initiated'], [
            'token'             => $token,
            'razorpay_order_id' => $razorpayOrder['id'],
            'razorpay_key'      => $key,
            'amount'            => (float) $totalPrice,
            'currency'          => 'INR',
            'name'              => trim(($owner->firstname ?? '') . ' ' . ($owner->lastname ?? '')),
            'email'             => $owner->email,
            'contact'           => $owner->mobile ?? '',
            'plan_name'         => $plan->name,
            'checkout_url'      => url('/subscription/checkout/' . $token),
        ]);
    }

    /**
     * Verify a Razorpay payment and activate the subscription.
     */
    public function verify(Request $request)
    {
        $request->validate([
            'token'                => 'required|string',
            'razorpay_payment_id'  => 'required|string',
            'razorpay_order_id'    => 'required|string',
            'razorpay_signature'   => 'required|string',
        ]);

        $owner = auth()->user();
        $pending = Cache::get('owner_sub_pending:' . $request->token);
        if (!$pending || ($pending['owner_id'] ?? null) != $owner->id) {
            return responseError('invalid_token', ['Payment session expired or invalid.']);
        }
        if ($pending['razorpay_order_id'] !== $request->razorpay_order_id) {
            return responseError('order_mismatch', ['Order id does not match the pending payment.']);
        }

        $key = trim((string) (config('razorpay.key') ?: env('RAZORPAY_KEY')));
        $secret = trim((string) (config('razorpay.secret') ?: env('RAZORPAY_SECRET')));
        try {
            $api = new Api($key, $secret);
            $api->utility->verifyPaymentSignature([
                'razorpay_order_id'   => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature'  => $request->razorpay_signature,
            ]);
        } catch (\Throwable $e) {
            return responseError('signature_invalid', ['Razorpay signature verification failed.']);
        }

        // Group 2 (FA-062/X2, PAY-44): the order id and signature were
        // already bound to the server-side pending purchase; now the
        // payment itself is fetched from Razorpay and must be captured
        // for exactly the pending amount before anything is activated.
        try {
            app(\App\Services\RazorpayVerifyService::class)->confirmPayment(
                $request->razorpay_order_id,
                $request->razorpay_payment_id,
                $request->razorpay_signature,
                (int) round((float) $pending['amount'] * 100),
                ['sub_' . $owner->id . '_'],
                (int) round((float) $pending['amount'] * 100),
                $api,
            );
        } catch (\App\Services\RazorpayVerifyException $e) {
            return responseError('payment_invalid', [$e->getMessage()]);
        }

        $plan = BusinessPlan::findOrFail($pending['plan_id']);

        $subscription = $this->createActiveSubscription($owner, $plan, (int) $pending['outlets'], (float) $pending['amount']);

        Cache::forget('owner_sub_pending:' . $request->token);

        return responseSuccess('subscription_active', ['Subscription activated.'], [
            'subscription' => $subscription,
            'user'         => $owner->fresh(),
        ]);
    }

    /**
     * Legacy: create a subscription without going through Razorpay. Kept for
     * free plans / admin grants.
     */
    public function purchase(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:business_plans,id',
            'outlets' => 'required|integer|min:1',
        ]);

        $owner = auth()->user();
        $plan = BusinessPlan::findOrFail($request->plan_id);
        $totalPrice = $plan->base_price + ($plan->additional_outlet_price * ($request->outlets - 1));

        // Refuse direct creation for paid plans — caller must use Razorpay.
        if ($totalPrice > 0) {
            return responseError('payment_required', ['Paid plans must be purchased via Razorpay. Call /subscriptions/initiate first.']);
        }

        $subscription = $this->createActiveSubscription($owner, $plan, (int) $request->outlets, (float) $totalPrice);

        return responseSuccess('subscription_purchased', ['Subscription activated.'], [
            'subscription' => $subscription,
            'user'         => $owner->fresh(),
        ]);
    }

    protected function createActiveSubscription($owner, BusinessPlan $plan, int $outlets, float $price): OwnerSubscription
    {
        $subscription = new OwnerSubscription();
        $subscription->owner_id         = $owner->id;
        $subscription->business_plan_id = $plan->id;
        $subscription->modes            = $plan->modes;
        $subscription->outlets          = $outlets;
        $subscription->price            = $price;
        $subscription->expires_at       = $plan->billing_cycle == 'yearly' ? now()->addYear() : now()->addMonth();
        $subscription->status           = 1;
        $subscription->save();

        $modes = is_array($owner->business_modes) ? $owner->business_modes : (json_decode($owner->business_modes, true) ?? []);
        $allowedOutlets = is_array($owner->allowed_outlets) ? $owner->allowed_outlets : (json_decode($owner->allowed_outlets, true) ?? []);

        foreach ((array) $plan->modes as $m) {
            if (!in_array($m, $modes)) {
                $modes[] = $m;
            }
            $allowedOutlets[$m] = ($allowedOutlets[$m] ?? 0) + $outlets;
        }

        $owner->business_modes = array_values(array_unique($modes));
        $owner->allowed_outlets = $allowedOutlets;
        $owner->save();

        return $subscription;
    }
}
