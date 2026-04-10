<?php

namespace App\Http\Controllers\Api;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Lib\FormProcessor;
use App\Models\AdminNotification;
use App\Models\Booking;
use App\Models\Deposit;
use App\Models\GatewayCurrency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PaymentController extends Controller
{
    public function methods($bookingId)
    {
        $booking = Booking::active()->where('user_id', auth()->id())->find($bookingId);

        if (!$booking) {
            $notify[] = 'Booking not found';
            return responseError('validation_error', $notify);
        }

        $gatewayCurrency = GatewayCurrency::whereHas('method', function ($gate) {
            $gate->where('status', Status::ENABLE);
        })->with('method')->orderby('name')->get();

        $vendorGateways = \App\Models\OwnerPaymentGateway::where('owner_id', $booking->owner_id)
                            ->where('is_active', 1)
                            ->get();

        $notify[] = 'Payment Methods';

        return responseSuccess('payment_methods', $notify, [
            'booking' => $booking,
            'methods' => $gatewayCurrency,
            'vendor_gateways' => $vendorGateways,
            'image_path' => getFilePath('gateway')
        ]);
    }

    public function paymentInsert(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|gt:0',
            'method_code' => 'required',
            'currency' => 'required',
            'booking_id'  => 'required',
            'is_vendor_gateway' => 'nullable|boolean',
            'transaction_id' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $user = auth()->user();
        $booking = Booking::active()->where('user_id', $user->id)->where('id', $request->booking_id)->first();

        if (!$booking) {
            $notify[] = 'Booking not found';
            return responseError('validation_error', $notify);
        }

        if ($request->amount > $booking->due_amount) {
            $notify[] = 'Amount should be less than or equal to due amount';
            return responseError('validation_error', $notify);
        }

        if ($request->is_vendor_gateway) {
            $vendorGateway = \App\Models\OwnerPaymentGateway::where('owner_id', $booking->owner_id)
                ->where('gateway_name', $request->method_code)
                ->where('is_active', 1)
                ->first();
                
            if (!$vendorGateway) {
                $notify[] = 'Invalid vendor gateway';
                return responseError('validation_error', $notify);
            }
            
            $paymentProofPath = null;
            if ($request->hasFile('payment_proof')) {
                $paymentProofPath = fileUploader($request->payment_proof, getFilePath('payment_proofs'));
            }

            // Save to PaymentLog directly instead of Deposit
            $paymentLog = new \App\Models\PaymentLog();
            $paymentLog->booking_id = $booking->id;
            $paymentLog->amount = $request->amount;
            $paymentLog->type = 'RECEIVED';
            $paymentLog->gateway_name = $request->method_code;
            $paymentLog->transaction_id = $request->transaction_id;
            $paymentLog->payment_proof = $paymentProofPath;
            
            if (in_array($request->method_code, ['upi', 'bank_transfer'])) {
                $paymentLog->status = 'pending';
                $paymentLog->save();
                
                $notify[] = 'Manual payment submitted successfully. Waiting for vendor approval.';
                return responseSuccess('payment_submitted', $notify, [
                    'payment_log' => $paymentLog,
                    'status' => 'pending'
                ]);
            } else {
                // For other automated vendor gateways, logic will redirect to checkout view
                // For API we'll just return the gateway details so the app can handle it
                return responseSuccess('vendor_payment_initiated', ['Proceed to gateway'], [
                    'gateway' => $vendorGateway,
                    'amount' => $request->amount,
                    'booking' => $booking
                ]);
            }
        }

        $gate = GatewayCurrency::whereHas('method', function ($gate) {
            $gate->where('status', Status::ENABLE);
        })->where('method_code', $request->method_code)->where('currency', $request->currency)->first();
        if (!$gate) {
            $notify[] = 'Invalid gateway';
            return responseError('validation_error', $notify);
        }

        if ($gate->min_amount > $request->amount || $gate->max_amount < $request->amount) {
            $notify[] =  'Please follow payment limit';
            return responseError('validation_error', $notify);
        }

        $charge = $gate->fixed_charge + ($request->amount * $gate->percent_charge / 100);
        $payable = $request->amount + $charge;
        $finalAmount = $payable * $gate->rate;

        $data = new Deposit();
        $data->from_api = 1;
        $data->user_id = $user->id;
        $data->owner_id = $booking->owner_id;
        $data->booking_id = $booking->id;
        $data->method_code = $gate->method_code;
        $data->method_currency = strtoupper($gate->currency);
        $data->amount = $request->amount;
        $data->charge = $charge;
        $data->rate = $gate->rate;
        $data->final_amount = $finalAmount;
        $data->btc_amount = 0;
        $data->btc_wallet = "";
        $data->success_url = $request->success_url ?? route('vendor.request');
        $data->failed_url = $request->failed_url ?? route('home');
        $data->trx = getTrx();
        $data->save();

        $data->load('gateway', 'gateway.form');
        $notify[] =  'Payment initiated';

        return responseSuccess('payment_initiated', $notify, [
            'deposit' => $data,
            'redirect_url' => route('deposit.app.confirm', encrypt($data->id))
        ]);
    }
}
