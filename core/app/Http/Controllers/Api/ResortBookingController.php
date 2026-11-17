<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ResortPackage;
use App\Models\AdminNotification;
use App\Models\ResortActivity;
use App\Models\ResortBooking;
use App\Models\ResortBookingActivity;
use App\Models\Owner;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Razorpay\Api\Api;

class ResortBookingController extends Controller
{
    /**
     * GET /api/public/resorts/{ownerId}
     * A2: resort detail for the app — packages with capacity and kids
     * pricing, plus the resort settings the date picker needs.
     */
    public function detail($ownerId)
    {
        $owner = Owner::where('status', 1)->findOrFail($ownerId);
        $modes = is_array($owner->business_modes) ? $owner->business_modes : json_decode($owner->business_modes, true) ?? [];
        if (!in_array('resort', array_map('strtolower', $modes))) {
            return response()->json(['status' => 'error', 'message' => 'Resort not found'], 404);
        }

        $packages = ResortPackage::where('owner_id', $ownerId)->where('status', 1)->get()
            ->map(function ($p) {
                $p->capacity_effective = $p->capacity > 0 ? (int) $p->capacity : (int) config('marketplace.resort.default_capacity', 10);
                $p->kids_price_factor_effective = $p->kids_price_factor !== null
                    ? (float) $p->kids_price_factor
                    : (float) config('marketplace.resort.kids_price_factor', 0);
                return $p;
            });
        $activities = ResortActivity::where('owner_id', $ownerId)->where('status', 1)->get();
        $setting = \App\Models\ResortSetting::where('owner_id', $ownerId)->first();

        return response()->json([
            'status' => 'success',
            'data' => [
                'resort' => $owner,
                'packages' => $packages,
                'activities' => $activities,
                'setting' => $setting,
                'kids_price_factor_default' => (float) config('marketplace.resort.kids_price_factor', 0),
            ],
        ]);
    }

    /**
     * GET /api/public/resorts/{ownerId}/availability?package_id=&date=
     * A2: capacity-aware availability for one package on one date —
     * remaining guest places after confirmed bookings, plus the
     * per-night resolved price the date picker shows.
     */
    public function availability(Request $request, $ownerId)
    {
        $request->validate([
            'package_id' => 'required|integer|exists:resort_packages,id',
            'date' => 'required|date|after_or_equal:today',
        ]);

        $package = ResortPackage::where('owner_id', $ownerId)->where('id', $request->package_id)->where('status', 1)->firstOrFail();
        $date = \Carbon\Carbon::parse($request->date);

        $capacity = $package->capacity > 0 ? (int) $package->capacity : (int) config('marketplace.resort.default_capacity', 10);
        $bookedGuests = (int) ResortBooking::where('resort_package_id', $package->id)
            ->where('date', $date->toDateString())
            ->whereIn('status', [ResortBooking::CONFIRMED, ResortBooking::CHECKED_IN])
            ->sum(\Illuminate\Support\Facades\DB::raw('total_adults + total_kids'));

        $resolver = app(\App\Services\PricingResolver::class);
        $resolved = $resolver->resolveRate((float) $package->price, 'resort_package', (int) $package->id, (int) $ownerId, $date);

        return response()->json([
            'status' => 'success',
            'data' => [
                'package_id' => $package->id,
                'package_name' => $package->name,
                'package_type' => $package->type,
                'date' => $date->toDateString(),
                'capacity' => $capacity,
                'booked_guests' => $bookedGuests,
                'remaining_places' => max(0, $capacity - $bookedGuests),
                'is_full' => $bookedGuests >= $capacity,
                'price_per_adult' => $resolved->finalRate,
                'price_breakdown' => $resolved->toArray(),
                'kids_price_factor' => $package->kids_price_factor !== null
                    ? (float) $package->kids_price_factor
                    : (float) config('marketplace.resort.kids_price_factor', 0),
            ],
        ]);
    }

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
        $packages = ResortPackage::where('owner_id', $ownerId)->where('status', 1)->get()
            ->map(function ($p) {
                $p->capacity_effective = $p->capacity > 0 ? (int) $p->capacity : (int) config('marketplace.resort.default_capacity', 10);
                $p->kids_price_factor_effective = $p->kids_price_factor !== null
                    ? (float) $p->kids_price_factor
                    : (float) config('marketplace.resort.kids_price_factor', 0);
                return $p;
            });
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
            'checkout_date' => 'nullable|date|after:date',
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

        // ── A2: capacity + date validation ────────────────────────
        $capacity = $package->capacity > 0 ? (int) $package->capacity : (int) config('marketplace.resort.default_capacity', 10);
        $totalGuests = (int) $request->total_adults + (int) ($request->total_kids ?? 0);
        if ($totalGuests > $capacity) {
            return response()->json([
                'status' => 'error',
                'message' => "This package takes at most {$capacity} guests; you asked for {$totalGuests}. Please pick a larger package or fewer guests.",
                'data' => ['capacity' => $capacity, 'requested_guests' => $totalGuests],
            ], 422);
        }

        $date = \Carbon\Carbon::parse($request->date);
        $isOvernight = $package->type === 'overnight';
        if ($isOvernight && !$request->checkout_date) {
            return response()->json([
                'status' => 'error',
                'message' => 'Overnight packages need a checkout date.',
            ], 422);
        }
        $checkoutDate = $request->checkout_date ? \Carbon\Carbon::parse($request->checkout_date) : null;
        $nights = $isOvernight ? max(1, $date->diffInDays($checkoutDate)) : 1;

        // Date capacity: guests already booked (confirmed/checked-in) on
        // this date must leave room for this party.
        $bookedGuests = (int) ResortBooking::where('resort_package_id', $package->id)
            ->where('date', $date->toDateString())
            ->whereIn('status', [ResortBooking::CONFIRMED, ResortBooking::CHECKED_IN])
            ->sum(\Illuminate\Support\Facades\DB::raw('total_adults + total_kids'));
        if ($bookedGuests + $totalGuests > $capacity) {
            return response()->json([
                'status' => 'error',
                'message' => "Only " . max(0, $capacity - $bookedGuests) . " places are left for {$date->toDateString()}. Please pick another date.",
                'data' => ['capacity' => $capacity, 'remaining_places' => max(0, $capacity - $bookedGuests)],
            ], 422);
        }

        // ── A2: per-night pricing through the resolver ────────────
        // The package price is the per-adult nightly rate; each night is
        // resolved separately (seasonal / muhurat / demand / discounts)
        // and summed, so a weekend night prices differently from a
        // weekday night instead of a flat multiply.
        $resolver = app(\App\Services\PricingResolver::class);
        $nightlyRates = [];
        $perAdultTotal = 0.0;
        for ($i = 0; $i < $nights; $i++) {
            $night = $date->copy()->addDays($i);
            $resolved = $resolver->resolveRate((float) $package->price, 'resort_package', (int) $package->id, (int) $request->owner_id, $night);
            $nightlyRates[] = ['date' => $night->toDateString(), 'rate' => $resolved->finalRate];
            $perAdultTotal += $resolved->finalRate;
        }

        // ── A2: kids pricing ──────────────────────────────────────
        // Config-driven factor (default 0.0 = free, roadmap §7.20).
        // A package may override it per package.
        $kidsFactor = $package->kids_price_factor !== null
            ? (float) $package->kids_price_factor
            : (float) config('marketplace.resort.kids_price_factor', 0);
        $kidsTotal = round((int) ($request->total_kids ?? 0) * $perAdultTotal * $kidsFactor, 2);

        $totalAmount = round((int) $request->total_adults * $perAdultTotal + $kidsTotal, 2);
        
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
        $booking->checkout_date = $checkoutDate?->toDateString();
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

        // Shared split resolver (commission + franchise two-transfer):
        // a blocked franchise outlet returns 502, before any order.
        $split = (new \App\Services\RazorpayVerifyService())->buildSplitTransfers(
            $totalAmount, $vendor, function_exists('getCurrentOutletId') ? getCurrentOutletId() : null,
            $booking->id, ['resort_booking_id' => $booking->id]
        );
        if ($split['blocked'] !== null) {
            \App\Services\RazorpayVerifyService::recordUnlinkedPayable($split, $booking->id);
            return response()->json(['status' => 'error', 'message' => $split['blocked']], 502);
        }
        $platform_fee = $split['platform_fee'];
        $vendor_amount = $split['vendor_amount'];
        if (!empty($split['transfers'])) {
            $orderData['transfers'] = $split['transfers'];
        }

        $splitAttached = false;
        try {
            $rzpOrder = $api->order->create($orderData);
            $splitAttached = isset($orderData['transfers']);
        } catch (\Throwable $e) {
            if (isset($orderData['transfers'])) {
                // Route split rejected: fail loudly, never collect the
                // vendor's share without the split. No order is created
                // and no money moves; the admin notification below is
                // the manual-review task.
                \Illuminate\Support\Facades\Log::error("Razorpay Route split rejected for " . 'resort booking #' . $booking->id . " (vendor #" . ($vendor->id ?? 0) . "): " . $e->getMessage() . '. Order NOT created.');
                try {
                    $adminNotification = new AdminNotification();
                    $adminNotification->owner_id = $vendor->id ?? 0;
                    $adminNotification->title = 'Manual review: Razorpay Route split rejected for ' . 'resort booking #' . $booking->id . ' (vendor #' . ($vendor->id ?? 0) . '). Guest must retry after the vendor linked account is fixed.';
                    $adminNotification->save();
                } catch (\Throwable $notifyError) {
                    \Illuminate\Support\Facades\Log::warning('Could not queue Route split manual-review notification: ' . $notifyError->getMessage());
                }
                return response()->json(['status' => 'error', 'message' => 'Payment gateway could not attach the vendor split. Please ask the vendor to fix their linked Razorpay account and try again.'], 502);
            } else {
                throw $e;
            }
        }

        // Group 2 (FA-061/X1, FA-395/PAY-13): persist the order id on the
        // booking so verify can require the presented order id to be the one
        // this booking created. resort_bookings already has the column.
        $booking->razorpay_order_id = $rzpOrder->id;
        $booking->save();

        // Settlement snapshot: outlet, agreement and transfer accounts
        // at creation (same shape as createOrderWithSplit).
        \App\Services\RazorpayVerifyService::storeResortSettlementSnapshot($booking, $split, $splitAttached);

        if ($splitAttached) {
            foreach ($split['rows'] as $row) {
                \App\Models\RazorpayTransfer::create([
                    'payment_log_id' => 0,
                    'booking_id' => $booking->id,
                    'owner_id' => $row['owner_id'],
                    'amount' => $row['amount'],
                    'platform_fee_retained' => $row['platform_fee_retained'],
                    'status' => 'pending',
                    'outlet_id' => $split['outlet_id'],
                    'franchise_agreement_id' => $split['agreement']?->id,
                    'transfer_role' => $row['role'],
                    'razorpay_account_id' => $row['account'],
                ]);
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Resort package booking initiated. Please complete payment.',
            'data' => [
                'booking' => $booking,
                'rzp_order_id' => $rzpOrder->id,
                'amount' => $totalAmount,
                'currency' => 'INR',
                'razorpay_key' => $key,
                'nights' => $nights,
                'checkout_date' => $checkoutDate?->toDateString(),
                'nightly_rates' => $nightlyRates,
                'kids_price_factor' => $kidsFactor,
                'kids_total' => $kidsTotal,
                'deep_link' => 'pixelgo://booking/' . $booking->booking_number,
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
