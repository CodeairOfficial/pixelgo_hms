<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\BusinessPlan;
use App\Models\OwnerSubscription;
use App\Models\Deposit;
use App\Models\Transaction;
use App\Constants\Status;
use Illuminate\Http\Request;
use Razorpay\Api\Api;

use App\Models\GatewayCurrency;
use App\Models\Plan;

class SubscriptionController extends Controller
{
    public function index()
    {
        $pageTitle = 'My Subscriptions & Billing';
        $owner = authOwner();
        
        $subscriptions = OwnerSubscription::where('owner_id', $owner->id)
                            ->with('businessPlan')
                            ->orderBy('id', 'desc')
                            ->get();
                            
        $availablePlans = BusinessPlan::where('status', 1)->orderBy('id', 'desc')->get();

        $deposits = Deposit::where('status', '!=', Status::PAYMENT_INITIATE)
                        ->where('booking_id', 0)
                        ->where('owner_id', getOwnerParentId())
                        ->with('gateway')
                        ->latest()
                        ->paginate(getPaginate());

        $gatewayCurrency = GatewayCurrency::whereHas('method', function ($gate) {
            $gate->where('status', Status::ENABLE);
        })->with('method')->orderby('name')->get();

        $pendingPayment = Deposit::pending()->where('owner_id', getOwnerParentId())->latest()->first();

        return view('owner.subscriptions.index', compact('pageTitle', 'subscriptions', 'availablePlans', 'deposits', 'gatewayCurrency', 'pendingPayment'));
    }

    public function purchase(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:business_plans,id',
            'outlets' => 'required|integer|min:1',
            'payment_method' => 'nullable|string'
        ]);

        $owner = authOwner();
        $plan = BusinessPlan::findOrFail($request->plan_id);
        
        $totalPrice = $plan->base_price + ($plan->additional_outlet_price * ($request->outlets - 1));

        if ($request->payment_method == 'razorpay' || $request->payment_method == 'online') {
            try {
                $key = trim((string) (config('razorpay.key') ?: env('RAZORPAY_KEY')));
                $secret = trim((string) (config('razorpay.secret') ?: env('RAZORPAY_SECRET')));
                if ($key === '' || $secret === '') {
                    $notify[] = ['error', 'Razorpay API credentials are not configured. Please use Wallet Balance.'];
                    return back()->withNotify($notify);
                }

                $api = new Api($key, $secret);
                
                $order = $api->order->create([
                    'receipt' => 'sub_' . $owner->id . '_' . time(),
                    'amount' => round($totalPrice * 100), // paise
                    'currency' => gs('cur_text') ?: 'INR',
                    'notes' => [
                        'owner_id' => $owner->id,
                        'business_plan_id' => $plan->id,
                        'outlets' => $request->outlets
                    ]
                ]);

                // Record deposit for tracking
                $deposit = new Deposit();
                $deposit->owner_id = $owner->id;
                $deposit->method_code = 0; // Razorpay
                $deposit->method_currency = gs('cur_text') ?: 'INR';
                $deposit->amount = $totalPrice;
                $deposit->charge = 0;
                $deposit->rate = 1;
                $deposit->final_amount = $totalPrice;
                $deposit->btc_amount = 0;
                $deposit->btc_wallet = $order->id;
                $deposit->trx = getTrx();
                $deposit->pay_for_month = 1;
                $deposit->detail = [
                    'business_plan_id' => $plan->id,
                    'outlets' => $request->outlets
                ];
                $deposit->status = Status::PAYMENT_INITIATE;
                $deposit->save();

                session()->put('Track', $deposit->trx);

                // Create clean checkout token and cache pending purchase details
                $token = bin2hex(random_bytes(16));
                \Illuminate\Support\Facades\Cache::put('owner_sub_pending:' . $token, [
                    'owner_id'           => $owner->id,
                    'plan_id'            => $plan->id,
                    'outlets'            => (int) $request->outlets,
                    'amount'             => $totalPrice,
                    'razorpay_order_id'  => $order->id,
                    'deposit_trx'        => $deposit->trx,
                ], now()->addMinutes(30));

                return redirect()->route('subscription.checkout', ['token' => $token]);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Razorpay online subscription initiation failed', ['error' => $e->getMessage()]);
                $notify[] = ['error', 'Unable to initiate Razorpay: ' . $e->getMessage()];
                return back()->withNotify($notify);
            }
        }

        // Wallet / Direct instant purchase
        if ($totalPrice > 0 && $owner->balance < $totalPrice && $request->payment_method == 'wallet') {
            $notify[] = ['error', 'Insufficient wallet balance. Please deposit funds or pay via Razorpay.'];
            return back()->withNotify($notify);
        }

        $walletPaid = false;
        if ($request->payment_method == 'wallet' && $totalPrice > 0) {
            $owner->balance -= $totalPrice;
            $owner->save();
            $walletPaid = true;

            $transaction = new Transaction();
            $transaction->owner_id = $owner->id;
            $transaction->amount = $totalPrice;
            $transaction->post_balance = $owner->balance;
            $transaction->charge = 0;
            $transaction->trx_type = '-';
            $transaction->details = 'Subscription Plan: ' . $plan->name . ' (' . $request->outlets . ' Outlets)';
            $transaction->trx = getTrx();
            $transaction->remark = 'plan_subscription';
            $transaction->save();
        }

        // Group 3 (FA-052): only a completed paid path may create the
        // subscription here — wallet deducted above, or a genuinely free
        // plan. Razorpay purchases return early above and are created only
        // by the verified checkout callback. Any other payment_method (or
        // none) with a price is refused, never silently granted.
        if ($totalPrice > 0 && !$walletPaid) {
            $notify[] = ['error', 'Please choose a payment method (Razorpay or wallet) to purchase this plan.'];
            return back()->withNotify($notify);
        }

        $subscription = new OwnerSubscription();
        $subscription->owner_id = $owner->id;
        $subscription->business_plan_id = $plan->id;
        $subscription->modes = $plan->modes;
        $subscription->outlets = $request->outlets;
        $subscription->price = $totalPrice;
        $subscription->expires_at = $plan->billing_cycle == 'yearly' ? now()->addYear() : now()->addMonth();
        $subscription->status = 1;
        $subscription->save();

        // Update owner's business modes
        $modes = is_array($owner->business_modes) ? $owner->business_modes : json_decode($owner->business_modes, true) ?? [];
        $allowedOutlets = is_array($owner->allowed_outlets) ? $owner->allowed_outlets : json_decode($owner->allowed_outlets, true) ?? [];
        
        foreach ($plan->modes as $m) {
            if (!in_array($m, $modes)) {
                $modes[] = $m;
            }
            $allowedOutlets[$m] = ($allowedOutlets[$m] ?? 0) + $request->outlets;
        }
        
        $owner->business_modes = array_values(array_unique($modes));
        $owner->allowed_outlets = $allowedOutlets;
        $owner->save();

        $notify[] = ['success', 'Subscription purchased successfully. You can now switch to these modules.'];
        return back()->withNotify($notify);
    }

    public function extend(Request $request, $id)
    {
        $request->validate([
            'action_type' => 'required|in:duration,outlets,both',
            'extra_outlets' => 'nullable|integer|min:0',
            'payment_method' => 'nullable|string'
        ]);

        $owner = authOwner();
        $subscription = OwnerSubscription::where('owner_id', $owner->id)->where('id', $id)->firstOrFail();
        $plan = $subscription->businessPlan ?: BusinessPlan::find($subscription->business_plan_id);
        if (!$plan) {
            $notify[] = ['error', 'Plan details not found for this subscription.'];
            return back()->withNotify($notify);
        }

        $extraOutlets = (int) ($request->extra_outlets ?? 0);
        if (($request->action_type == 'outlets' || $request->action_type == 'both') && $extraOutlets <= 0) {
            $notify[] = ['error', 'Please enter a valid number of extra outlets to add (minimum 1).'];
            return back()->withNotify($notify);
        }

        $totalPrice = 0;
        if ($request->action_type == 'duration' || $request->action_type == 'both') {
            $totalPrice += $plan->base_price + ($plan->additional_outlet_price * max(0, $subscription->outlets - 1));
        }
        if ($request->action_type == 'outlets' || $request->action_type == 'both') {
            $totalPrice += ($plan->additional_outlet_price * $extraOutlets);
        }

        // Check wallet balance
        if ($totalPrice > 0 && $owner->balance < $totalPrice && $request->payment_method == 'wallet') {
            $notify[] = ['error', 'Insufficient wallet balance (' . showAmount($owner->balance) . ' ' . gs('cur_text') . '). Please deposit funds or use online payment.'];
            return back()->withNotify($notify);
        }

        $walletPaid = false;
        if ($totalPrice > 0 && $request->payment_method == 'wallet') {
            $owner->balance -= $totalPrice;
            $owner->save();
            $walletPaid = true;

            $transaction = new Transaction();
            $transaction->owner_id = $owner->id;
            $transaction->amount = $totalPrice;
            $transaction->post_balance = $owner->balance;
            $transaction->charge = 0;
            $transaction->trx_type = '-';
            $transaction->details = 'Extended/Renewed Subscription: ' . $plan->name . ($extraOutlets > 0 ? " (+{$extraOutlets} Outlets)" : '');
            $transaction->trx = getTrx();
            $transaction->remark = 'plan_extension';
            $transaction->save();
        } elseif ($totalPrice > 0 && ($request->payment_method == 'razorpay' || $request->payment_method == 'online')) {
            try {
                $key = trim((string) (config('razorpay.key') ?: env('RAZORPAY_KEY')));
                $secret = trim((string) (config('razorpay.secret') ?: env('RAZORPAY_SECRET')));
                if ($key === '' || $secret === '') {
                    $notify[] = ['error', 'Razorpay API credentials are not configured. Please use Wallet Balance.'];
                    return back()->withNotify($notify);
                }

                $api = new \Razorpay\Api\Api($key, $secret);
                
                $order = $api->order->create([
                    'receipt' => 'ext_' . $owner->id . '_' . time(),
                    'amount' => round($totalPrice * 100), // paise
                    'currency' => gs('cur_text') ?: 'INR',
                    'notes' => [
                        'owner_id' => $owner->id,
                        'subscription_id' => $subscription->id,
                        'action_type' => $request->action_type,
                        'extra_outlets' => $extraOutlets
                    ]
                ]);

                $deposit = new Deposit();
                $deposit->owner_id = $owner->id;
                $deposit->method_code = 0;
                $deposit->method_currency = gs('cur_text') ?: 'INR';
                $deposit->amount = $totalPrice;
                $deposit->charge = 0;
                $deposit->rate = 1;
                $deposit->final_amount = $totalPrice;
                $deposit->btc_amount = 0;
                $deposit->btc_wallet = $order->id;
                $deposit->trx = getTrx();
                $deposit->pay_for_month = 1;
                $deposit->detail = [
                    'subscription_id' => $subscription->id,
                    'action_type' => $request->action_type,
                    'extra_outlets' => $extraOutlets
                ];
                $deposit->status = Status::PAYMENT_INITIATE;
                $deposit->save();

                session()->put('Track', $deposit->trx);

                $token = bin2hex(random_bytes(16));
                \Illuminate\Support\Facades\Cache::put('owner_sub_pending:' . $token, [
                    'owner_id'           => $owner->id,
                    'subscription_id'    => $subscription->id,
                    'plan_id'            => $plan->id,
                    'action_type'        => $request->action_type,
                    'extra_outlets'      => $extraOutlets,
                    'amount'             => $totalPrice,
                    'razorpay_order_id'  => $order->id,
                    'deposit_trx'        => $deposit->trx,
                ], now()->addMinutes(30));

                return redirect()->route('subscription.checkout', ['token' => $token]);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Razorpay extension initiation failed', ['error' => $e->getMessage()]);
                $notify[] = ['error', 'Unable to initiate online payment: ' . $e->getMessage()];
                return back()->withNotify($notify);
            }
        }

        // Group 3 (FA-051): only a completed paid path may apply the
        // extension — wallet deducted above, or a genuinely free plan.
        // Razorpay extensions return early above and are applied only by
        // the verified checkout callback. Any other payment_method (or
        // none) with a price is refused, never silently granted.
        if ($totalPrice > 0 && !$walletPaid) {
            $notify[] = ['error', 'Please choose a payment method (Razorpay or wallet) to extend this subscription.'];
            return back()->withNotify($notify);
        }

        // Apply duration extension
        if ($request->action_type == 'duration' || $request->action_type == 'both') {
            $baseDate = ($subscription->expires_at && $subscription->expires_at->isFuture()) ? $subscription->expires_at : now();
            $subscription->expires_at = $plan->billing_cycle == 'yearly' ? $baseDate->addYear() : $baseDate->addMonth();
        }

        // Apply outlet extension
        if ($request->action_type == 'outlets' || $request->action_type == 'both') {
            $subscription->outlets += $extraOutlets;
            
            $modes = is_array($owner->business_modes) ? $owner->business_modes : (json_decode($owner->business_modes, true) ?? []);
            $allowedOutlets = is_array($owner->allowed_outlets) ? $owner->allowed_outlets : (json_decode($owner->allowed_outlets, true) ?? []);
            
            $planModes = is_array($plan->modes) ? $plan->modes : (json_decode($plan->modes, true) ?? ['hotel']);
            foreach ($planModes as $m) {
                if (!in_array($m, $modes)) {
                    $modes[] = $m;
                }
                $allowedOutlets[$m] = ($allowedOutlets[$m] ?? 0) + $extraOutlets;
            }
            $owner->business_modes = array_values(array_unique($modes));
            $owner->allowed_outlets = $allowedOutlets;
            $owner->save();
        }

        $subscription->status = 1; // Make active
        $subscription->save();

        if (class_exists(\App\Models\Reseller::class) && $totalPrice > 0) {
            \App\Models\Reseller::creditCommission($owner, $totalPrice, getTrx());
        }

        $notify[] = ['success', 'Subscription successfully extended & active!'];
        return back()->withNotify($notify);
    }

    public function suspend(Request $request, $id)
    {
        $owner = authOwner();
        $subscription = OwnerSubscription::where('owner_id', $owner->id)->where('id', $id)->firstOrFail();
        $plan = $subscription->businessPlan ?: BusinessPlan::find($subscription->business_plan_id);
        $planModes = $plan ? (is_array($plan->modes) ? $plan->modes : (json_decode($plan->modes, true) ?? ['hotel'])) : ['hotel'];

        $allowedOutlets = is_array($owner->allowed_outlets) ? $owner->allowed_outlets : (json_decode($owner->allowed_outlets, true) ?? []);

        if ($subscription->status == 1) {
            // Suspend
            $subscription->status = 2;
            foreach ($planModes as $m) {
                $allowedOutlets[$m] = max(0, ($allowedOutlets[$m] ?? 0) - $subscription->outlets);
            }
            $subscription->save();
            $owner->allowed_outlets = $allowedOutlets;
            $owner->save();

            $notify[] = ['success', 'Subscription suspended. Outlets associated with this plan have been temporarily paused.'];
        } elseif ($subscription->status == 2) {
            // Resume
            if ($subscription->expires_at && $subscription->expires_at->isPast()) {
                $notify[] = ['error', 'This plan has expired while suspended. Please click Extend/Renew to reactivate it.'];
                return back()->withNotify($notify);
            }
            $subscription->status = 1;
            foreach ($planModes as $m) {
                $allowedOutlets[$m] = ($allowedOutlets[$m] ?? 0) + $subscription->outlets;
            }
            $subscription->save();
            $owner->allowed_outlets = $allowedOutlets;
            $owner->save();

            $notify[] = ['success', 'Subscription resumed and active!'];
        } else {
            $notify[] = ['error', 'Unable to toggle status on an expired plan. Please click Extend/Renew to activate.'];
        }

        return back()->withNotify($notify);
    }
}
