<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventBooking;
use App\Models\AdminNotification;
use App\Models\EventVenue;
use App\Models\EventPackage;
use App\Models\Owner;
use App\Models\RazorpayTransfer;
use Carbon\Carbon;
use Razorpay\Api\Api as RazorpayApi;

class EventBookingController extends Controller
{
    public function index()
    {
        
        $owner_id = getOwnerParentId();
        if (!$owner_id && auth()->user()) {
            $owner_id = auth()->user()->id;
        }
        if (!$owner_id && auth()->user()) {
            $owner_id = auth()->user()->id;
        }
        $bookings = EventBooking::where('owner_id', $owner_id)->with('venue', 'package')->latest()->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['bookings' => $bookings]);
    }

    public function create()
    {
        
        $owner_id = getOwnerParentId();
        $venues = EventVenue::where('owner_id', $owner_id)->where('status', 1)->get();
        $packages = EventPackage::where('owner_id', $owner_id)->where('status', 1)->get();
        return responseSuccess('success', ['Data fetched successfully'], ['venues' => $venues, 'packages' => $packages]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'venue_id' => 'required|exists:event_venues,id',
            'package_id' => 'nullable|exists:event_packages,id',
            'event_name' => 'required|string|max:255',
            'event_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'guest_count' => 'required|integer|min:1',
            'hall_price' => 'required|numeric|min:0',
            'catering_price' => 'nullable|numeric|min:0',
            'decoration_price' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
        ]);

        $owner_id = getOwnerParentId();

        // Check for double booking
        $conflict = EventBooking::where('venue_id', $request->venue_id)
            ->where('event_date', $request->event_date)
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                      ->orWhereBetween('end_time', [$request->start_time, $request->end_time]);
            })
            ->exists();

        if ($conflict) {
            return responseError('validation_error', ['The selected venue is already booked for this time slot.']);
            return back()->withNotify($notify)->withInput();
        }

        $subtotal = $request->hall_price + ($request->catering_price ?? 0) + ($request->decoration_price ?? 0);
        $discount = $request->discount ?? 0;
        $tax = ($subtotal - $discount) * 0.18; // 18% GST default
        $total = ($subtotal - $discount) + $tax;

        $booking = new EventBooking();
        $booking->owner_id = $owner_id;
        $booking->booking_number = 'BEO-' . strtoupper(uniqid());
        $booking->invoice_number = 'INV-E-' . strtoupper(uniqid());
        $booking->venue_id = $request->venue_id;
        $booking->package_id = $request->package_id;
        $booking->event_name = $request->event_name;
        $booking->event_date = $request->event_date;
        $booking->start_time = $request->start_time;
        $booking->end_time = $request->end_time;
        $booking->guest_count = $request->guest_count;
        $booking->hall_price = $request->hall_price;
        $booking->catering_price = $request->catering_price ?? 0;
        $booking->decoration_price = $request->decoration_price ?? 0;
        $booking->subtotal = $subtotal;
        $booking->discount = $discount;
        $booking->tax = $tax;
        $booking->total_amount = $total;
        $booking->paid_amount = 0;
        $booking->status = 'pending';
        $booking->save();

        return responseSuccess('success', ['Event Booking created successfully.']);
        return redirect()->route('owner.features.events.bookings.index')->withNotify($notify);
    }

    public function beo($id)
    {

        $owner_id = getOwnerParentId();
        $booking = EventBooking::where('owner_id', $owner_id)->with('venue', 'package')->findOrFail($id);
        return responseSuccess('success', ['Data fetched successfully'], ['booking' => $booking]);
    }

    /**
     * Create a Razorpay order against the outstanding due on this booking.
     * Uses the platform admin's Razorpay keys exclusively; vendor's
     * razorpay_account_id is attached as a Route transfer destination.
     */
    public function initiateRazorpay($id)
    {
        $owner_id = getOwnerParentId() ?? auth()->user()->id;
        $booking = EventBooking::where('owner_id', $owner_id)->findOrFail($id);

        $due = max(0, (float) $booking->total_amount - (float) $booking->paid_amount);
        if ($due <= 0) {
            return responseError('validation_error', ['No amount due for this booking.']);
        }

        $key    = config('razorpay.key', env('RAZORPAY_KEY'));
        $secret = config('razorpay.secret', env('RAZORPAY_SECRET'));

        if (!$key || !$secret) {
            return responseError('validation_error', ['Razorpay is not configured by the platform admin.']);
        }

        try {
            $api = new RazorpayApi($key, $secret);

            $orderData = [
                'receipt'  => 'eb_' . $booking->id . '_' . substr((string) now()->timestamp, -8),
                'amount'   => (int) round($due * 100),
                'currency' => 'INR',
                'notes'    => [
                    'event_booking_id' => $booking->id,
                    'booking_number'   => $booking->booking_number,
                ],
            ];

            $vendor = Owner::find($booking->owner_id);
            // Shared split resolver (commission + franchise two-transfer):
            // a blocked franchise outlet throws here, before any order.
            $split = (new \App\Services\RazorpayVerifyService())->buildSplitTransfers(
                $due, $vendor, function_exists('getCurrentOutletId') ? getCurrentOutletId() : null,
                $booking->id, ['event_booking_id' => $booking->id]
            );
            if ($split['blocked'] !== null) {
                \App\Services\RazorpayVerifyService::recordUnlinkedPayable($split, $booking->id);
                throw new \RuntimeException($split['blocked']);
            }
            $platformFee = $split['platform_fee'];
            $vendorAmount = $split['vendor_amount'];
            if (!empty($split['transfers'])) {
                $orderData['transfers'] = $split['transfers'];
            }

            $splitAttached = false;
            try {
                $order = $api->order->create($orderData);
                $splitAttached = isset($orderData['transfers']);
            } catch (\Throwable $e) {
                if (isset($orderData['transfers'])) {
                    // Route split rejected: fail loudly, never collect the
                    // vendor's share without the split. No order is created
                    // and no money moves; the admin notification below is
                    // the manual-review task.
                    \Illuminate\Support\Facades\Log::error("Razorpay Route split rejected for " . 'event booking #' . $booking->id . " (vendor #" . ($vendor->id ?? 0) . "): " . $e->getMessage() . '. Order NOT created.');
                    try {
                        $adminNotification = new AdminNotification();
                        $adminNotification->owner_id = $vendor->id ?? 0;
                        $adminNotification->title = 'Manual review: Razorpay Route split rejected for ' . 'event booking #' . $booking->id . ' (vendor #' . ($vendor->id ?? 0) . '). Guest must retry after the vendor linked account is fixed.';
                        $adminNotification->save();
                    } catch (\Throwable $notifyError) {
                        \Illuminate\Support\Facades\Log::warning('Could not queue Route split manual-review notification: ' . $notifyError->getMessage());
                    }
                    throw $e;
                } else {
                    throw $e;
                }
            }

            if ($splitAttached) {
                foreach ($split['rows'] as $row) {
                    RazorpayTransfer::create([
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

            return responseSuccess('event_razorpay_initiated',
                ['Razorpay order created'],
                ['razorpay' => [
                    'order_id'       => $order['id'],
                    'amount'         => $due,
                    'amount_paise'   => (int) round($due * 100),
                    'currency'       => 'INR',
                    'key'            => $key,
                    'split_attached' => $splitAttached,
                    'platform_fee'   => $platformFee,
                    'vendor_amount'  => $vendorAmount,
                    'vendor_linked'  => $vendor && $vendor->razorpay_account_id ? true : false,
                    'description'    => 'Event booking ' . $booking->booking_number,
                ], 'booking_number' => $booking->booking_number]
            );
        } catch (\Throwable $e) {
            return responseError('validation_error', [$e->getMessage()]);
        }
    }

    /**
     * Verify the Razorpay signature returned by the native checkout and mark
     * the event booking as paid + confirmed.
     *
     * Group 2 (FA-016/PAY-33, FA-061/X1, FA-062/X2, X3): the old code
     * verified the signature alone and set paid_amount to the full total.
     * Now the payment is fetched from Razorpay, must be captured, must
     * belong to an order our server created for THIS event booking
     * (receipt "eb_{id}_..." or "banquet_{id}_..."), and exactly the
     * confirmed amount is credited. Confirmed flips only on full payment.
     */
    public function verifyRazorpay(Request $request, $id)
    {
        $request->validate([
            'razorpay_order_id'   => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature'  => 'required|string',
        ]);

        $owner_id = getOwnerParentId() ?? auth()->user()->id;
        $booking = EventBooking::where('owner_id', $owner_id)->findOrFail($id);

        $due = max(0, (float) $booking->total_amount - (float) $booking->paid_amount);
        if ($due <= 0) {
            return responseError('validation_error', ['No amount due for this booking.']);
        }

        $verify = app(\App\Services\RazorpayVerifyService::class);

        if ($verify->alreadyCredited($request->razorpay_payment_id)) {
            return responseError('validation_error', ['This payment has already been processed'], 422);
        }

        try {
            $confirmed = $verify->confirmPayment(
                $request->razorpay_order_id,
                $request->razorpay_payment_id,
                $request->razorpay_signature,
                (int) round($due * 100),
                ['eb_' . $booking->id . '_', 'banquet_' . $booking->id . '_'],
            );
        } catch (\App\Services\RazorpayVerifyException $e) {
            return responseError('validation_error', [$e->getMessage()], 422);
        }

        $booking->paid_amount = (float) $booking->paid_amount + $confirmed['amount'];
        if ((float) $booking->paid_amount >= (float) $booking->total_amount) {
            $booking->status = 'confirmed';
        }
        $booking->save();

        app(\App\Services\RazorpayVerifyService::class)->syncPaymentTransfers(
            $request->razorpay_payment_id,
            $booking->id,
            null,
            $api
        );

        return responseSuccess('event_razorpay_verified', ['Payment verified'], [
            'booking_id' => $booking->id,
            'status'     => $booking->status,
        ]);
    }
}
