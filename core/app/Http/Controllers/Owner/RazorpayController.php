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

        try {
            // Verify Razorpay payment signature
            $api = new Api(config('razorpay.key'), config('razorpay.secret'));
            
            $attributes = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature
            ];

            $api->utility->verifyPaymentSignature($attributes);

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

            // Enable autopay if requested
            if ($request->has('enable_autopay')) {
                $owner->auto_payment = 1;
                $owner->razorpay_customer_id = $request->razorpay_payment_id;
                $owner->save();
            }

            $successMessage = $isWalletTopUp 
                ? 'Wallet top-up of ' . showAmount($deposit->amount) . ' completed successfully!' 
                : 'Subscription payment completed successfully! Your subscription has been extended.';

            $notify[] = ['success', $successMessage];
            return to_route('owner.subscriptions.index')->withNotify($notify);

        } catch (\Exception $e) {
            $deposit->status = Status::PAYMENT_REJECT;
            $deposit->save();

            $notify[] = ['error', 'Payment verification failed: ' . $e->getMessage()];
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
