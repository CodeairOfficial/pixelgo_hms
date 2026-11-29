<?php

namespace App\Http\Controllers\Gateway\Razorpay;

use App\Constants\Status;
use App\Models\Deposit;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Gateway\PaymentController;
use Illuminate\Http\Request;
use Razorpay\Api\Api;


class ProcessController extends Controller
{
    /*
     * RazorPay Gateway
     */

    public static function process($deposit)
    {
        $razorAcc = json_decode($deposit->gatewayCurrency()->gateway_parameter);

        //  API request and response for creating an order
        $api_key = $razorAcc->key_id;
        $api_secret = $razorAcc->key_secret;

        try {
            $api = new Api($api_key, $api_secret);

            $vendor = ($deposit->booking_id && $deposit->owner_id) ? \App\Models\Owner::find($deposit->owner_id) : null;
            $verify = app(\App\Services\RazorpayVerifyService::class);
            // Franchise outlet for this booking: without it the split
            // takes the single-owner path and the brand share is
            // silently skipped. Receipt stays $deposit->trx, so the
            // snapshot guard in createOrderWithSplit is unchanged.
            $booking = $deposit->booking_id ? \App\Models\Booking::find($deposit->booking_id) : null;
            $splitResult = $verify->createOrderWithSplit([
                'receipt' => $deposit->trx,
                'amount' => (int) round($deposit->final_amount * 100),
                'currency' => $deposit->method_currency,
                'payment_capture' => 1,
            ], $vendor, (float) $deposit->final_amount, $deposit->booking_id ?? 0, $api, $booking ? \App\Services\RazorpayVerifyService::outletIdForBooking($booking) : null);

            $order = $splitResult['order'];

        } catch (\Exception $e) {
            $send['error'] = true;
            $send['message'] = $e->getMessage();
            return json_encode($send);
        }


        $deposit->btc_wallet = $order->id;
        $deposit->save();

        $val['key'] = $razorAcc->key_id;
        $val['amount'] = round($deposit->final_amount * 100);
        $val['currency'] = $deposit->method_currency;
        $val['order_id'] = $order['id'];
        $val['buttontext'] = "Pay with Razorpay";
        $val['name'] = currentAuth()['user']->username;
        $val['description'] = "Payment By Razorpay";
        $val['image'] = siteLogo();
        $val['prefill.name'] = currentAuth()['user']->firstname . ' ' . currentAuth()['user']->lastname;
        $val['prefill.email'] = currentAuth()['user']->email;
        $val['prefill.contact'] = currentAuth()['user']->mobileNumber;
        $val['theme.color'] = "#2ecc71";
        $send['val'] = $val;

        $send['method'] = 'POST';


        $alias = $deposit->gateway->alias;

        $send['url'] = route('ipn.'.$alias) . '?order_id=' . encrypt($deposit->btc_wallet);
        $send['custom'] = $deposit->trx;
        $send['checkout_js'] = "https://checkout.razorpay.com/v1/checkout.js";
        $send['view'] = 'user.payment.'.$alias;

        return json_encode($send);
    }

    public function ipn(Request $request)
    {

        $orderId = decrypt($request->order_id);
        $deposit = Deposit::where('btc_wallet', $orderId)->orderBy('id', 'DESC')->first();
        $razorAcc = json_decode($deposit->gatewayCurrency()->gateway_parameter);


        if (!$deposit) {
            $notify[] = ['error', 'Invalid request'];
        }

        $sig = hash_hmac('sha256', $orderId . "|" . $request->razorpay_payment_id, $razorAcc->key_secret);
        
        $currentDetail = $deposit->detail;
        if (is_object($currentDetail)) {
            $currentDetail = (array) $currentDetail;
        } elseif (!is_array($currentDetail)) {
            $currentDetail = [];
        }
        
        $deposit->detail = array_merge($currentDetail, $request->all());
        $deposit->save();

        if ($sig == $request->razorpay_signature && $deposit->status == Status::PAYMENT_INITIATE) {
            // Defensive Site 4: ensure payment is captured if created under manual capture
            try {
                $api = new Api($razorAcc->key_id, $razorAcc->key_secret);
                $payment = $api->payment->fetch($request->razorpay_payment_id);
                if (($payment['status'] ?? '') === 'authorized') {
                    $payment->capture([
                        'amount'   => (int) round($deposit->final_amount * 100),
                        'currency' => $deposit->method_currency,
                    ]);
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Razorpay IPN payment capture check failed: ' . $e->getMessage());
            }

            PaymentController::userDataUpdate($deposit);
            
            // Mark associated transfers as processed with proof (Issue 2)
            app(\App\Services\RazorpayVerifyService::class)->syncPaymentTransfers(
                $request->razorpay_payment_id,
                $deposit->booking_id,
                null,
                $api ?? null
            );

            $notify[] = ['success', 'Transaction was successful'];


            return redirect($deposit->success_url)->withNotify($notify);
        } else {
            $notify[] = ['error', "Invalid Request"];
            return back()->withNotify($notify);
        }

    }
}
