<?php

namespace App\Http\Controllers;

use App\Models\BusinessPlan;
use App\Models\Owner;
use App\Models\OwnerSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Razorpay\Api\Api;

/**
 * Public Razorpay checkout endpoint for owner subscription purchases.
 *
 * The mobile vendor app calls /api/owner/subscriptions/initiate, gets back a
 * one-time token, and launches /subscription/checkout/{token} in the device
 * browser. The hosted page renders Razorpay JS checkout using the cached
 * order details. After payment, the JS handler POSTs the razorpay fields
 * back to /subscription/checkout/{token}/verify, which validates the
 * signature and creates the OwnerSubscription on success.
 *
 * The token is the only credential here — it was minted server-side at
 * initiate time, scoped to a single owner+plan+amount and expires in 30
 * minutes, so we don't need a session here.
 */
class SubscriptionCheckoutController extends Controller
{
    public function show(string $token)
    {
        $pending = Cache::get('owner_sub_pending:' . $token);
        if (!$pending) {
            return view('subscription.checkout_expired');
        }

        $owner = Owner::find($pending['owner_id']);
        $plan = BusinessPlan::find($pending['plan_id']);
        if (!$owner || !$plan) {
            return view('subscription.checkout_expired');
        }

        return view('subscription.checkout', [
            'token'    => $token,
            'pending'  => $pending,
            'owner'    => $owner,
            'plan'     => $plan,
            'key'      => trim((string) (config('razorpay.key') ?: env('RAZORPAY_KEY'))),
        ]);
    }

    public function verify(Request $request, string $token)
    {
        $request->validate([
            'razorpay_payment_id'  => 'required|string',
            'razorpay_order_id'    => 'required|string',
            'razorpay_signature'   => 'required|string',
        ]);

        $pending = Cache::get('owner_sub_pending:' . $token);
        if (!$pending) {
            return response()->json(['status' => 'error', 'message' => 'Payment session expired.'], 410);
        }
        if ($pending['razorpay_order_id'] !== $request->razorpay_order_id) {
            return response()->json(['status' => 'error', 'message' => 'Order id mismatch.'], 422);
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
            return response()->json(['status' => 'error', 'message' => 'Signature verification failed.'], 422);
        }

        // Group 2 (FA-062/X2, FA-419/PAY-49): the order id and signature
        // were already bound to the server-side pending purchase; now the
        // payment itself is fetched from Razorpay and must be captured
        // for exactly the pending amount before anything is activated.
        try {
            app(\App\Services\RazorpayVerifyService::class)->confirmPayment(
                $request->razorpay_order_id,
                $request->razorpay_payment_id,
                $request->razorpay_signature,
                (int) round((float) $pending['amount'] * 100),
                ['sub_' . $pending['owner_id'] . '_'],
                (int) round((float) $pending['amount'] * 100),
                $api,
            );
        } catch (\App\Services\RazorpayVerifyException $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 422);
        }

        $owner = Owner::findOrFail($pending['owner_id']);
        $plan = BusinessPlan::findOrFail($pending['plan_id']);

        if (!empty($pending['subscription_id'])) {
            $subscription = OwnerSubscription::findOrFail($pending['subscription_id']);
            $actionType = $pending['action_type'] ?? 'both';
            $extraOutlets = (int) ($pending['extra_outlets'] ?? 0);

            if ($actionType == 'duration' || $actionType == 'both') {
                $baseDate = ($subscription->expires_at && $subscription->expires_at->isFuture()) ? $subscription->expires_at : now();
                $subscription->expires_at = $plan->billing_cycle == 'yearly' ? $baseDate->addYear() : $baseDate->addMonth();
            }
            if ($actionType == 'outlets' || $actionType == 'both') {
                $subscription->outlets += $extraOutlets;
                
                $modes = is_array($owner->business_modes) ? $owner->business_modes : (json_decode($owner->business_modes, true) ?? []);
                $allowedOutlets = is_array($owner->allowed_outlets) ? $owner->allowed_outlets : (json_decode($owner->allowed_outlets, true) ?? []);
                foreach ((array) $plan->modes as $m) {
                    if (!in_array($m, $modes)) {
                        $modes[] = $m;
                    }
                    $allowedOutlets[$m] = ($allowedOutlets[$m] ?? 0) + $extraOutlets;
                }
                $owner->business_modes = array_values(array_unique($modes));
                $owner->allowed_outlets = $allowedOutlets;
                $owner->save();
            }
            $subscription->status = 1;
            $subscription->save();
        } else {
            $subscription = new OwnerSubscription();
            $subscription->owner_id         = $owner->id;
            $subscription->business_plan_id = $plan->id;
            $subscription->modes            = $plan->modes;
            $subscription->outlets          = (int) $pending['outlets'];
            $subscription->price            = (float) $pending['amount'];
            $subscription->expires_at       = $plan->billing_cycle == 'yearly' ? now()->addYear() : now()->addMonth();
            $subscription->status           = 1;
            $subscription->save();

            $modes = is_array($owner->business_modes) ? $owner->business_modes : (json_decode($owner->business_modes, true) ?? []);
            $allowedOutlets = is_array($owner->allowed_outlets) ? $owner->allowed_outlets : (json_decode($owner->allowed_outlets, true) ?? []);
            foreach ((array) $plan->modes as $m) {
                if (!in_array($m, $modes)) {
                    $modes[] = $m;
                }
                $allowedOutlets[$m] = ($allowedOutlets[$m] ?? 0) + (int) $pending['outlets'];
            }
            $owner->business_modes = array_values(array_unique($modes));
            $owner->allowed_outlets = $allowedOutlets;
            $owner->save();
        }

        $transaction = new \App\Models\Transaction();
        $transaction->owner_id = $owner->id;
        $transaction->amount = (float) $pending['amount'];
        $transaction->post_balance = $owner->balance;
        $transaction->charge = 0;
        $transaction->trx_type = '-';
        $transaction->details = 'Subscription Plan: ' . $plan->name . ' (' . $pending['outlets'] . ' Outlets via Razorpay)';
        $transaction->trx = getTrx();
        $transaction->remark = 'plan_subscription';
        $transaction->save();

        if (class_exists(\App\Models\Reseller::class)) {
            \App\Models\Reseller::creditCommission($owner, (float) $pending['amount'], $transaction->trx);
        }

        if (!empty($pending['deposit_trx'])) {
            $dep = \App\Models\Deposit::where('trx', $pending['deposit_trx'])->first();
            if ($dep && $dep->status == \App\Constants\Status::PAYMENT_INITIATE) {
                $dep->status = \App\Constants\Status::PAYMENT_SUCCESS;
                $dep->save();
            }
        }

        Cache::forget('owner_sub_pending:' . $token);

        return response()->json([
            'status'        => 'success',
            'subscription'  => $subscription,
        ]);
    }
}
