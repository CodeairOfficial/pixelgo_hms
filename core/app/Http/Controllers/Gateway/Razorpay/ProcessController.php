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
            
            $orderData = [
                'receipt' => $deposit->trx,
                'amount' => round($deposit->final_amount * 100),
                'currency' => $deposit->method_currency,
                'payment_capture' => '0'
            ];

            // If this is a Customer paying a Vendor Booking
            if ($deposit->booking_id && $deposit->owner_id) {
                // Determine commission
                $vendor = \App\Models\Owner::find($deposit->owner_id);
                if ($vendor && $vendor->razorpay_account_id) {
                    $commissionType = gs('platform_commission_type');
                    $commissionValue = gs('platform_commission_value');
                    
                    if ($commissionType == 'percentage') {
                        $platform_fee = ($deposit->final_amount * $commissionValue) / 100;
                    } else {
                        $platform_fee = $commissionValue;
                    }
                    
                    // Vendor gets the rest
                    $vendor_amount = $deposit->final_amount - $platform_fee;

                    if ($vendor_amount > 0) {
                        $orderData['transfers'] = [
                            [
                                'account' => $vendor->razorpay_account_id,
                                'amount' => round($vendor_amount * 100),
                                'currency' => $deposit->method_currency,
                                'notes' => [
                                    'deposit_id' => $deposit->id,
                                    'booking_id' => $deposit->booking_id,
                                ],
                                'on_hold' => 0
                            ]
                        ];
                    }
                }
            }

            $order = $api->order->create($orderData);
            
            // If split happened, log it in razorpay_transfers table
            if (isset($orderData['transfers'])) {
                \App\Models\RazorpayTransfer::create([
                    'payment_log_id' => 0, // 0 for initial deposit intent
                    'booking_id' => $deposit->booking_id,
                    'owner_id' => $deposit->owner_id,
                    'transfer_id' => null, // Available after webhook/capture
                    'amount' => $vendor_amount,
                    'platform_fee_retained' => $platform_fee,
                    'status' => 'pending' // Pending capture
                ]);
            }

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
            PaymentController::userDataUpdate($deposit);
            
            // Mark associated transfers as processed
            $transferRecord = \App\Models\RazorpayTransfer::where('booking_id', $deposit->booking_id)
                ->where('owner_id', $deposit->owner_id)
                ->where('status', 'pending')
                ->latest()
                ->first();
                
            if ($transferRecord) {
                $transferRecord->status = 'processed';
                $transferRecord->processed_at = now();
                $transferRecord->save();
            }

            $notify[] = ['success', 'Transaction was successful'];


            return redirect($deposit->success_url)->withNotify($notify);
        } else {
            $notify[] = ['error', "Invalid Request"];
            return back()->withNotify($notify);
        }

    }
}
