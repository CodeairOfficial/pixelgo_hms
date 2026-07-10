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

class SubscriptionController extends Controller
{
    public function index()
    {
        $pageTitle = 'My Subscriptions';
        $owner = authOwner();
        
        $subscriptions = OwnerSubscription::where('owner_id', $owner->id)
                            ->with('businessPlan')
                            ->orderBy('id', 'desc')
                            ->get();
                            
        $availablePlans = BusinessPlan::where('status', 1)->orderBy('id', 'desc')->get();

        return view('owner.subscriptions.index', compact('pageTitle', 'subscriptions', 'availablePlans'));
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

        if ($request->payment_method == 'wallet' && $totalPrice > 0) {
            $owner->balance -= $totalPrice;
            $owner->save();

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
}
