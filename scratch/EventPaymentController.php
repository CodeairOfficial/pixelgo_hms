<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventBooking;
use App\Models\Owner;
use App\Models\RazorpayTransfer;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\DB;

class EventPaymentController extends Controller
{
    protected $razorpay;

    public function __construct()
    {
        
        // Fetch keys from Database (Super Admin settings)
        $key = null;
        $secret = null;
        try {
            $razorpayGateway = \App\Models\GatewayCurrency::whereHas('method', function ($gate) {
                $gate->where('alias', 'razorpay');
            })->first();

            if ($razorpayGateway && $razorpayGateway->gateway_parameter) {
                $razorAcc = json_decode($razorpayGateway->gateway_parameter);
                $key = $razorAcc->key_id ?? null;
                $secret = $razorAcc->key_secret ?? null;
            }
        } catch (\Exception $e) {
            // Ignore DB errors in constructor
        }

        // Fallback to .env if DB not configured
        if (!$key || !$secret) {
            
        // Fetch keys from Database (Super Admin settings)
        $key = null;
        $secret = null;
        try {
            $razorpayGateway = \App\Models\GatewayCurrency::whereHas('method', function ($gate) {
                $gate->where('alias', 'razorpay');
            })->first();

            if ($razorpayGateway && $razorpayGateway->gateway_parameter) {
                $razorAcc = json_decode($razorpayGateway->gateway_parameter);
                $key = $razorAcc->key_id ?? null;
                $secret = $razorAcc->key_secret ?? null;
            }
        } catch (\Exception $e) {
            // Ignore DB errors in constructor
        }

        // Fallback to .env if DB not configured
        if (!$key || !$secret) {
            $key = trim((string) (config('razorpay.key') ?: env('RAZORPAY_KEY', '')));
            $secret = trim((string) (config('razorpay.secret') ?: env('RAZORPAY_SECRET', '')));
        }

        }

        if ($key && $secret) {
            $this->razorpay = new Api($key, $secret);
        }
    }

    public function quotation($booking_number)
    {
        $pageTitle = 'Banquet Event Quotation & Invoice';
        $booking = EventBooking::where('booking_number', $booking_number)->with('venue', 'package')->firstOrFail();
        $moduleSetting = \App\Models\OwnerBusinessSetting::where('owner_id', $booking->owner_id)->where('hotel_id', $booking->hotel_id)->where('module', 'events')->first();
        
        return view('vendor.events.public_beo', compact('pageTitle', 'booking', 'moduleSetting'));
    }

    public function initiatePayment(Request $request)
    {
        $request->validate([
            'booking_number' => 'required|exists:event_bookings,booking_number',
        ]);

        $booking = EventBooking::where('booking_number', $request->booking_number)->firstOrFail();

        $due = (float) $booking->total_amount - (float) $booking->paid_amount;
        if ($due <= 0) {
            $notify[] = ['error', 'No payment due for this booking.'];
            return back()->withNotify($notify);
        }

        $vendor = Owner::find($booking->owner_id);
        
        $orderData = [
            'receipt' => 'banquet_' . $booking->id . '_' . time(),
            'amount' => round($due * 100),
            'currency' => 'INR',
            'notes' => ['event_booking_id' => $booking->id],
        ];

        if ($vendor && $vendor->razorpay_account_id) {
            $commissionType = gs('platform_commission_type');
            $commissionValue = gs('platform_commission_value');
            
            $platform_fee = $commissionType == 'percentage' 
                ? ($due * $commissionValue) / 100 
                : $commissionValue;

            $vendor_amount = $due - $platform_fee;

            if ($vendor_amount > 0) {
                $orderData['transfers'] = [
                    [
                        'account' => $vendor->razorpay_account_id,
                        'amount' => round($vendor_amount * 100),
                        'currency' => 'INR',
                        'notes' => [
                            'event_booking_id' => $booking->id,
                        ],
                        'on_hold' => 0
                    ]
                ];
            }
        }

        $rzpOrder = $this->razorpay->order->create($orderData);

        if (isset($orderData['transfers'])) {
            RazorpayTransfer::create([
                'payment_log_id' => 0,
                'booking_id' => $booking->id,
                'owner_id' => $vendor->id,
                'amount' => $vendor_amount,
                'platform_fee_retained' => $platform_fee,
                'status' => 'pending'
            ]);
        }

        return view('vendor.events.payment_checkout', compact('booking', 'rzpOrder', 'due'));
    }

    public function verifyPayment(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:event_bookings,id',
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
        ]);

        $booking = EventBooking::findOrFail($request->booking_id);

        $attributes = [
            'razorpay_order_id' => $request->razorpay_order_id,
            'razorpay_payment_id' => $request->razorpay_payment_id,
            'razorpay_signature' => $request->razorpay_signature,
        ];

        try {
            $this->razorpay->utility->verifyPaymentSignature($attributes);
        } catch (\Throwable $e) {
            $notify[] = ['error', 'Signature verification failed'];
            return redirect()->route('event.quotation', $booking->booking_number)->withNotify($notify);
        }

        $due = (float) $booking->total_amount - (float) $booking->paid_amount;
        
        $booking->paid_amount = $booking->total_amount;
        $booking->status = 'confirmed';
        $booking->save();

        $transferRecord = RazorpayTransfer::where('booking_id', $booking->id)
            ->where('status', 'pending')
            ->latest()
            ->first();
            
        if ($transferRecord) {
            $transferRecord->status = 'processed';
            $transferRecord->processed_at = now();
            $transferRecord->save();
        }

        $notify[] = ['success', 'Booking payment successful. Your event is confirmed.'];
        return redirect()->route('event.quotation', $booking->booking_number)->withNotify($notify);
    }
}
