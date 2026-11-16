<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ResortPackage;
use App\Models\ResortActivity;
use App\Models\ResortBooking;
use App\Models\ResortBookingActivity;
use App\Models\Owner;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Razorpay\Api\Api;

class ResortBookingController extends Controller
{
    public function getResorts()
    {
        $owners = Owner::where('status', 1)->get()->filter(function($owner) {
            $modes = is_array($owner->business_modes) ? $owner->business_modes : json_decode($owner->business_modes, true) ?? [];
            return in_array('resort', array_map('strtolower', $modes));
        })->values();

        return response()->json([
            'status' => 'success',
            'data' => [
                'resorts' => $owners
            ]
        ]);
    }

    public function getPackages($ownerId)
    {
        $packages = ResortPackage::where('owner_id', $ownerId)->where('status', 1)->get();
        $activities = ResortActivity::where('owner_id', $ownerId)->where('status', 1)->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'packages' => $packages,
                'activities' => $activities
            ]
        ]);
    }

    public function book(Request $request)
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'resort_package_id' => 'required|integer|exists:resort_packages,id',
            'date' => 'required|date|after_or_equal:today',
            'total_adults' => 'required|integer|min:1',
            'total_kids' => 'nullable|integer|min:0',
            'activities' => 'nullable|array',
            'activities.*.id' => 'required|integer|exists:resort_activities,id',
            'activities.*.qty' => 'required|integer|min:1',
        ]);

        $package = ResortPackage::where('owner_id', $request->owner_id)
                                ->where('id', $request->resort_package_id)
                                ->where('status', 1)
                                ->firstOrFail();

        $totalAmount = $package->price * $request->total_adults;
        
        // Kids logic: maybe half price or free? Assume free for now or fixed price. 
        // We'll keep it simple: package price is per adult.
        
        $activitiesTotal = 0;
        $activitiesData = [];

        if ($request->activities) {
            foreach ($request->activities as $act) {
                $activity = ResortActivity::where('owner_id', $request->owner_id)
                                          ->where('id', $act['id'])
                                          ->where('status', 1)
                                          ->first();
                if ($activity) {
                    $itemTotal = $activity->price * $act['qty'];
                    $activitiesTotal += $itemTotal;
                    $activitiesData[] = [
                        'activity_id' => $activity->id,
                        'qty' => $act['qty'],
                        'unit_price' => $activity->price,
                        'total_price' => $itemTotal
                    ];
                }
            }
        }

        $totalAmount += $activitiesTotal;

        $booking = new ResortBooking();
        $booking->booking_number = Str::uuid();
        $booking->owner_id = $request->owner_id;
        $booking->user_id = auth()->id();
        $booking->resort_package_id = $package->id;
        $booking->date = $request->date;
        $booking->total_adults = $request->total_adults;
        $booking->total_kids = $request->total_kids ?? 0;
        $booking->total_amount = $totalAmount;
        $booking->status = 0; // Pending payment
        $booking->save();

        foreach ($activitiesData as $data) {
            $bookingActivity = new ResortBookingActivity();
            $bookingActivity->resort_booking_id = $booking->id;
            $bookingActivity->resort_activity_id = $data['activity_id'];
            $bookingActivity->qty = $data['qty'];
            $bookingActivity->unit_price = $data['unit_price'];
            $bookingActivity->total_price = $data['total_price'];
            $bookingActivity->save();
        }

        // Razorpay Integration
        $key = config('razorpay.key', env('RAZORPAY_KEY'));
        $secret = config('razorpay.secret', env('RAZORPAY_SECRET'));
        $api = new Api($key, $secret);

        $vendor = Owner::find($request->owner_id);
        
        $orderData = [
            'receipt' => 'resort_' . $booking->id . '_' . time(),
            'amount' => round($totalAmount * 100),
            'currency' => 'INR',
            'notes' => ['resort_booking_id' => $booking->id],
        ];

        if ($vendor && $vendor->razorpay_account_id) {
            $commissionType = gs('platform_commission_type');
            $commissionValue = gs('platform_commission_value');
            
            $platform_fee = $commissionType == 'percentage' 
                ? ($totalAmount * $commissionValue) / 100 
                : $commissionValue;

            $vendor_amount = $totalAmount - $platform_fee;

            if ($vendor_amount > 0) {
                $orderData['transfers'] = [
                    [
                        'account' => $vendor->razorpay_account_id,
                        'amount' => round($vendor_amount * 100),
                        'currency' => 'INR',
                        'notes' => [
                            'resort_booking_id' => $booking->id,
                        ],
                        'on_hold' => 0
                    ]
                ];
            }
        }

        $splitAttached = false;
        $fallbackTriggered = false;
        try {
            $rzpOrder = $api->order->create($orderData);
            $splitAttached = isset($orderData['transfers']);
        } catch (\Throwable $e) {
            if (isset($orderData['transfers'])) {
                \Illuminate\Support\Facades\Log::warning("Razorpay Route transfer failed for vendor {$vendor->id}: " . $e->getMessage() . ". Retrying without transfers.");
                unset($orderData['transfers']);
                $rzpOrder = $api->order->create($orderData);
                $splitAttached = false;
                $fallbackTriggered = true;
            } else {
                throw $e;
            }
        }

        // Group 2 (FA-061/X1, FA-395/PAY-13): persist the order id on the
        // booking so verify can require the presented order id to be the one
        // this booking created. resort_bookings already has the column.
        $booking->razorpay_order_id = $rzpOrder->id;
        $booking->save();

        if ($splitAttached || $fallbackTriggered) {
            \App\Models\RazorpayTransfer::create([
                'payment_log_id' => 0,
                'booking_id' => $booking->id,
                'owner_id' => $vendor->id,
                'amount' => $vendor_amount,
                'platform_fee_retained' => $platform_fee,
                'status' => $fallbackTriggered ? 'manual_review' : 'pending'
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Resort package booking initiated. Please complete payment.',
            'data' => [
                'booking' => $booking,
                'rzp_order_id' => $rzpOrder->id,
                'amount' => $totalAmount,
                'currency' => 'INR',
                'razorpay_key' => $key
            ]
        ]);
    }

    public function verifyOnlinePayment(Request $request)
    {
        $request->validate([
            'resort_booking_id' => 'required|exists:resort_bookings,id',
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
        ]);

        $booking = ResortBooking::where('user_id', auth()->id())->findOrFail($request->resort_booking_id);

        $due = (float) $booking->total_amount - (float) $booking->paid_amount;
        if ($due <= 0) {
            return response()->json(['status' => 'error', 'message' => 'No payment due on this booking'], 400);
        }

        // Group 2 (FA-061/X1, FA-074/PAY-14, FA-062/X2, X3): the old code
        // verified the signature alone, flipped status to paid, and never
        // set paid_amount. Now the order must be the one stored on this
        // booking, the payment must be fetched from Razorpay and captured,
        // and exactly the confirmed amount is credited.
        if ($booking->razorpay_order_id && $booking->razorpay_order_id !== $request->razorpay_order_id) {
            return response()->json(['status' => 'error', 'message' => 'Order id does not match this booking'], 422);
        }

        $verify = app(\App\Services\RazorpayVerifyService::class);

        if ($verify->alreadyCredited($request->razorpay_payment_id)) {
            return response()->json(['status' => 'error', 'message' => 'This payment has already been processed'], 422);
        }

        try {
            $confirmed = $verify->confirmPayment(
                $request->razorpay_order_id,
                $request->razorpay_payment_id,
                $request->razorpay_signature,
                (int) round($due * 100),
                ['resort_' . $booking->id . '_', 'rb_' . $booking->id . '_'],
            );
        } catch (\App\Services\RazorpayVerifyException $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 422);
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($booking, $request, $confirmed) {
            $booking->razorpay_order_id = $request->razorpay_order_id;
            $booking->razorpay_payment_id = $request->razorpay_payment_id;
            $booking->paid_amount = (float) $booking->paid_amount + $confirmed['amount'];
            if ((float) $booking->paid_amount >= (float) $booking->total_amount) {
                $booking->status = 1; // Paid and active, only once fully paid
            }
            $booking->save();

            app(\App\Services\RazorpayVerifyService::class)->syncPaymentTransfers(
                $request->razorpay_payment_id,
                $booking->id,
                null,
                $api
            );
        });

        return response()->json(['status' => 'success', 'message' => 'Resort booking payment verified successfully']);
    }
}
