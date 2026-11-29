<?php

namespace App\Http\Controllers\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Feature;
use App\Models\FeaturePurchaseLog;
use App\Models\OwnerFeature;
use App\Models\Deposit;
use Illuminate\Http\Request;
use Razorpay\Api\Api;

class OwnerFeatureController extends Controller
{
    protected $razorpay;

    public function __construct()
    {
        $this->razorpay = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
    }

    public function checkout(Request $request)
    {
        $owner = authOwner();
        if ($owner->status != Status::USER_ACTIVE) {
            $notify[] = ['error', 'Inactive vendor'];
            return back()->withNotify($notify);
        }

        $featuresInput = $request->get('features', []);
        $features = Feature::whereIn('id', array_keys($featuresInput))->where('enabled', true)->get();

        $total = 0;
        $purchaseItems = [];
        foreach ($features as $feature) {
            $sel = $featuresInput[$feature->id] ?? [];
            if (!isset($sel['selected'])) {
                continue;
            }
            $qty = max(1, intval($sel['quantity'] ?? 1));
            $amount = $feature->price_amount * $qty;
            $total += $amount;
            $purchaseItems[] = ['feature_id' => $feature->id, 'quantity' => $qty, 'amount' => $amount];
        }

        if ($total <= 0) {
            $notify[] = ['error', 'Invalid selection'];
            return back()->withNotify($notify);
        }

        $order = $this->razorpay->order->create([
            'receipt' => 'feature_' . $owner->id . '_' . time(),
            'amount' => round($total * 100),
            'currency' => gs('cur_text'),
            'notes' => ['owner_id' => $owner->id],
        ]);

        $deposit = new Deposit();
        $deposit->owner_id = $owner->id;
        $deposit->method_code = 0;
        $deposit->method_currency = gs('cur_text');
        $deposit->amount = $total;
        $deposit->charge = 0;
        $deposit->rate = 1;
        $deposit->final_amount = $total;
        $deposit->btc_amount = 0;
        $deposit->btc_wallet = $order->id;
        $deposit->trx = getTrx();
        $deposit->pay_for_month = 0;
        $deposit->detail = ['type' => 'feature_purchase', 'items' => $purchaseItems];
        $deposit->status = Status::PAYMENT_INITIATE;
        $deposit->success_url = route('owner.features.success');
        $deposit->failed_url = route('owner.deposit.index');
        $deposit->save();

        foreach ($purchaseItems as $item) {
            FeaturePurchaseLog::create([
                'owner_id' => $owner->id,
                'feature_id' => $item['feature_id'],
                'quantity' => $item['quantity'],
                'amount' => $item['amount'],
                'deposit_id' => $deposit->id,
                'status' => 'initiated',
            ]);
        }

        session()->put('Track', $deposit->trx);
        return to_route('owner.features.razorpay.confirm', ['trx' => $deposit->trx]);
    }

    public function razorpayConfirm(Request $request, $trx)
    {
        $deposit = Deposit::where('trx', $trx)
            ->where('owner_id', authOwner()->id)
            ->where('status', Status::PAYMENT_INITIATE)
            ->firstOrFail();

        $pageTitle = 'Razorpay Payment Confirmation';
        $successUrl = route('owner.features.success');
        $verifyUrl = route('owner.features.razorpay.verify');
        return view('owner.payment.razorpay', compact('deposit', 'pageTitle', 'successUrl', 'verifyUrl'));
    }

    public function verify(Request $request)
    {
        $request->validate([
            'razorpay_order_id' => 'required',
            'razorpay_payment_id' => 'required',
            'razorpay_signature' => 'required',
        ]);

        $owner = authOwner();
        try {
            // Group 2 (FA-062/X2, PAY-53): the old code verified the
            // signature only when NOT in local test mode (the
            // RAZORPAY_TEST_MODE bypass skipped verification entirely), and
            // never fetched the payment. The bypass is removed: the
            // signature is always verified, the payment is fetched from
            // Razorpay and must be captured for exactly the deposit amount,
            // and the order must be the one stored on this deposit.
            $attributes = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
            ];
            $this->razorpay->utility->verifyPaymentSignature($attributes);

            $deposit = Deposit::where('btc_wallet', $request->razorpay_order_id)
                ->where('owner_id', $owner->id)
                ->where('status', Status::PAYMENT_INITIATE)
                ->firstOrFail();

            app(\App\Services\RazorpayVerifyService::class)->confirmPayment(
                $request->razorpay_order_id,
                $request->razorpay_payment_id,
                $request->razorpay_signature,
                (int) round((float) $deposit->final_amount * 100),
                ['feature_' . $owner->id . '_'],
                (int) round((float) $deposit->final_amount * 100),
            );

            $deposit->detail = ['type' => 'feature_purchase', 'payment_id' => $request->razorpay_payment_id];
            $deposit->status = Status::PAYMENT_SUCCESS;
            $deposit->save();

            $items = FeaturePurchaseLog::where('deposit_id', $deposit->id)->get();
            foreach ($items as $log) {
                $log->status = 'paid';
                $log->save();
                $existing = OwnerFeature::where('owner_id', $owner->id)->where('feature_id', $log->feature_id)->first();
                if ($existing) {
                    $existing->quantity += $log->quantity;
                    $existing->active = 1;
                    $existing->activated_at = now();
                    $existing->save();
                } else {
                    OwnerFeature::create([
                        'owner_id' => $owner->id,
                        'feature_id' => $log->feature_id,
                        'quantity' => $log->quantity,
                        'active' => 1,
                        'activated_at' => now(),
                    ]);
                }
                $log->status = 'activated';
                $log->save();
            }

            notify($owner, 'FEATURE_PURCHASED', [
                'amount' => showAmount($deposit->amount),
                'trx' => $deposit->trx
            ]);

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            \Log::error('Feature Payment Verification Error: ' . $e->getMessage());
            return response()->json(['status' => 'failure']);
        }
    }

    public function success()
    {
        $notify[] = ['success', 'Feature added'];
        return to_route('owner.deposit.index')->withNotify($notify);
    }

}

