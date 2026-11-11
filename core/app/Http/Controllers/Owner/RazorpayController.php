<?php

namespace App\Http\Controllers\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Models\Owner;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Razorpay\Api\Api;

class RazorpayController extends Controller
{
    public function confirm($trx)
    {
        $deposit = Deposit::where('trx', $trx)
            ->where('owner_id', getOwnerParentId())
            ->where('status', Status::PAYMENT_INITIATE)
            ->firstOrFail();

        $pageTitle = 'Razorpay Payment';
        $successUrl = route('owner.subscriptions.index');
        return view('owner.payment.razorpay', compact('deposit', 'pageTitle', 'successUrl'));
    }

    public function callback(Request $request)
    {
        $request->validate([
            'razorpay_payment_id' => 'required',
            'razorpay_order_id' => 'required',
            'razorpay_signature' => 'required',
            'trx' => 'required'
        ]);

        $deposit = Deposit::where('trx', $request->trx)
            ->where('owner_id', getOwnerParentId())
            ->where('status', Status::PAYMENT_INITIATE)
            ->firstOrFail();

        // Group 2 (FA-050/PAY-38, FA-061/X1, FA-062/X2): the old code
        // verified the signature alone and never checked that the presented
        // order id is the order this deposit created, nor that Razorpay
        // actually captured the deposit amount. Now the order must match
        // the one stored on the deposit (when stored), the payment must be
        // fetched from Razorpay and captured for exactly the deposit's
        // final amount, and the order receipt must be this deposit's trx.
        if ($deposit->btc_wallet && $deposit->btc_wallet !== $request->razorpay_order_id) {
            $notify[] = ['error', 'Order id does not match this deposit'];
            return to_route('owner.subscriptions.index')->withNotify($notify);
        }

        try {
            app(\App\Services\RazorpayVerifyService::class)->confirmPayment(
                $request->razorpay_order_id,
                $request->razorpay_payment_id,
                $request->razorpay_signature,
                (int) round((float) $deposit->final_amount * 100),
                [$deposit->trx],
                (int) round((float) $deposit->final_amount * 100),
            );
        } catch (\App\Services\RazorpayVerifyException $e) {
            $deposit->status = Status::PAYMENT_REJECT;
            $deposit->save();

            $notify[] = ['error', 'Payment verification failed: ' . $e->getMessage()];
            return to_route('owner.subscriptions.index')->withNotify($notify);
        }

        try {
            // Mutations run in one transaction: a failure after the deposit
            // flips to success must roll back instead of leaving a paid
            // deposit marked rejected by the catch below.
            \Illuminate\Support\Facades\DB::transaction(function () use ($deposit, $request) {
                // Payment successful - update deposit
                $deposit->status = Status::PAYMENT_SUCCESS;
                $deposit->save();

                $owner = Owner::find($deposit->owner_id);

                $isWalletTopUp = ($deposit->pay_for_month == 0 || $deposit->pay_for_month === null);

                if ($isWalletTopUp) {
                    // Wallet Top-up: Add amount to owner's wallet balance
                    $owner->balance += $deposit->amount;
                    $owner->save();

                    // Create transaction record
                    $transaction = new Transaction();
                    $transaction->owner_id = $owner->id;
                    $transaction->amount = $deposit->amount;
                    $transaction->post_balance = $owner->balance;
                    $transaction->charge = 0;
                    $transaction->trx_type = '+';
                    $transaction->details = 'Wallet top-up via Razorpay';
                    $transaction->trx = $deposit->trx;
                    $transaction->remark = 'wallet_topup';
                    $transaction->save();
                } else {
                    // Subscription Payment: Extend subscription
                    $owner->expire_at = $owner->expire_at->addMonths($deposit->pay_for_month);
                    $owner->save();

                    // Create transaction record
                    $transaction = new Transaction();
                    $transaction->owner_id = $owner->id;
                    $transaction->amount = $deposit->amount;
                    $transaction->post_balance = $owner->balance;
                    $transaction->charge = $deposit->charge;
                    $transaction->trx_type = '-';
                    $transaction->details = 'Subscription payment via Razorpay';
                    $transaction->trx = $deposit->trx;
                    $transaction->remark = 'subscription_payment';
                    $transaction->save();

                    // Send notification
                    try {
                        notify($owner, 'BILL_PAYMENT_COMPLETED', [
                            'amount_per_month' => showAmount($deposit->amount / max($deposit->pay_for_month, 1), currencyFormat: false),
                            'total_month' => $deposit->pay_for_month,
                            'amount' => showAmount($deposit->amount, currencyFormat: false),
                            'charge' => showAmount($transaction->charge, currencyFormat: false),
                            'final_amount' => showAmount($deposit->final_amount, currencyFormat: false),
                            'expire_at' => showDateTime($owner->expire_at, 'd M, Y'),
                            'trx' => $transaction->trx
                        ]);
                    } catch (\Exception $e) {
                        // Notification failure should not block payment success
                    }
                }

                // Credit Reseller Commission
                try {
                    \App\Models\Reseller::creditCommission($owner, $deposit->amount, $deposit->trx);
                } catch (\Exception $e) {
                    // Commission failure should not block payment success
                }

                // Enable autopay if requested. Group 2 (X8): a Razorpay
                // payment id is NOT a customer id and must never be stored
                // as one; autopay via a stored customer stays unwired until
                // a real customer is created at checkout.
                if ($request->has('enable_autopay')) {
                    $owner->auto_payment = 1;
                    $owner->save();
                }
            });

            $isWalletTopUp = ($deposit->pay_for_month == 0 || $deposit->pay_for_month === null);
            $successMessage = $isWalletTopUp
                ? 'Wallet top-up of ' . showAmount($deposit->amount) . ' completed successfully!'
                : 'Subscription payment completed successfully! Your subscription has been extended.';

            $notify[] = ['success', $successMessage];
            return to_route('owner.subscriptions.index')->withNotify($notify);

        } catch (\Exception $e) {
            $notify[] = ['error', 'Payment processing failed: ' . $e->getMessage()];
            return to_route('owner.subscriptions.index')->withNotify($notify);
        }
    }

    public function createOrder(Request $request)
    {
        $deposit = Deposit::where('trx', $request->trx)
            ->where('owner_id', getOwnerParentId())
            ->where('status', Status::PAYMENT_INITIATE)
            ->firstOrFail();

        try {
            $api = new Api(config('razorpay.key'), config('razorpay.secret'));
            
            $orderData = [
                'receipt' => $deposit->trx,
                'amount' => $deposit->final_amount * 100, // Amount in paise
                'currency' => 'INR',
                'notes' => [
                    'owner_id' => $deposit->owner_id,
                    'pay_for_month' => $deposit->pay_for_month
                ]
            ];

            $razorpayOrder = $api->order->create($orderData);

            // Group 2 (FA-413/PAY-37): store the order id on the deposit so
            // the callback can require the presented order id to be this one.
            $deposit->btc_wallet = $razorpayOrder['id'];
            $deposit->save();

            return response()->json([
                'success' => true,
                'order_id' => $razorpayOrder['id'],
                'amount' => $deposit->final_amount,
                'currency' => 'INR',
                'key' => config('razorpay.key')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create Razorpay order: ' . $e->getMessage()
            ]);
        }
    }
}
