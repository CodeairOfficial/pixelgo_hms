<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\ResortBooking;
use App\Models\ResortBookingActivity;
use App\Models\ResortPackage;
use App\Models\ResortActivity;
use App\Models\ResortSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Razorpay\Api\Api;

class ResortBookingController extends Controller
{
    /**
     * List all resort bookings with filters.
     */
    public function index(Request $request)
    {
        $pageTitle = 'Resort Bookings';

        $bookings = ResortBooking::currentOwner()
            ->with('user', 'package')
            ->when($request->status !== null && $request->status !== '', function ($q) use ($request) {
                $q->where('status', (int) $request->status);
            })
            ->when($request->date_from, function ($q) use ($request) {
                $q->whereDate('date', '>=', $request->date_from);
            })
            ->when($request->date_to, function ($q) use ($request) {
                $q->whereDate('date', '<=', $request->date_to);
            })
            ->when($request->search, function ($q) use ($request) {
                $q->where(function ($inner) use ($request) {
                    $inner->where('booking_number', 'like', "%{$request->search}%")
                          ->orWhere('guest_name', 'like', "%{$request->search}%")
                          ->orWhereHas('user', function ($uq) use ($request) {
                              $uq->where('firstname', 'like', "%{$request->search}%")
                                 ->orWhere('lastname', 'like', "%{$request->search}%");
                          });
                });
            })
            ->latest()
            ->paginate(getPaginate());

        $statusMap = ResortBooking::statusMap();

        return view('owner.resort.booking.index', compact('pageTitle', 'bookings', 'statusMap'));
    }

    /**
     * Show create booking form.
     */
    public function create()
    {
        $pageTitle  = 'New Resort Booking';
        $packages   = ResortPackage::currentOwner()->active()->get();
        $activities = ResortActivity::currentOwner()->active()->get();

        return view('owner.resort.booking.create', compact('pageTitle', 'packages', 'activities'));
    }

    /**
     * Process new booking creation (walk-in or linked guest).
     */
    public function store(Request $request)
    {
        $request->validate([
            'resort_package_id' => 'required|integer|exists:resort_packages,id',
            'date'              => 'required|date|after_or_equal:today',
            'checkout_date'     => 'nullable|date|after_or_equal:date',
            'total_adults'      => 'required|integer|min:1',
            'total_kids'        => 'nullable|integer|min:0',
            'payment_method'    => 'required|in:cash,razorpay,bank_transfer',
            'guest_type'        => 'required|in:existing,walkin',
            'user_id'           => 'required_if:guest_type,existing|nullable|integer',
            'guest_name'        => 'required_if:guest_type,walkin|nullable|string|max:255',
            'guest_phone'       => 'required_if:guest_type,walkin|nullable|string|max:20',
            'guest_email'       => 'nullable|email|max:255',
            'notes'             => 'nullable|string|max:1000',
            'activities'        => 'nullable|array',
            'activities.*.id'   => 'required|integer|exists:resort_activities,id',
            'activities.*.qty'  => 'required|integer|min:1',
            'paid_amount'       => 'nullable|numeric|min:0',
            'customer_gstin'    => 'nullable|string|max:15',
            'place_of_supply'   => 'nullable|string|max:2',
        ]);

        $package = ResortPackage::currentOwner()->where('id', $request->resort_package_id)->firstOrFail();

        // Calculate totals
        $totalAmount = $package->price * $request->total_adults;
        $activitiesData = [];

        if ($request->activities) {
            foreach ($request->activities as $act) {
                $activity = ResortActivity::currentOwner()->where('id', $act['id'])->first();
                if ($activity) {
                    $itemTotal = $activity->price * $act['qty'];
                    $totalAmount += $itemTotal;
                    $activitiesData[] = [
                        'activity_id' => $activity->id,
                        'qty'         => $act['qty'],
                        'unit_price'  => $activity->price,
                        'total_price' => $itemTotal,
                    ];
                }
            }
        }

        // Apply tax from resort settings
        $resortSetting = ResortSetting::currentOwner()->first();
        $taxPercentage = $resortSetting ? $resortSetting->tax_percentage : 0;
        
        $packagePrice = (float) $package->price;
        $gstRate = \App\Lib\TaxHelper::computeRoomGstRate($packagePrice, $taxPercentage);
        $taxAmount = ($totalAmount * $gstRate) / 100;
        
        $splits = \App\Lib\TaxHelper::computeGstSplit($totalAmount, $gstRate, 'intra');
        $cgstAmount = $splits['cgst'];
        $sgstAmount = $splits['sgst'];
        
        $subtotal = $totalAmount;
        $totalAmount += $taxAmount;

        $requestedGuests = (int) $request->total_adults + (int) ($request->total_kids ?? 0);

        try {
            $booking = app(\App\Services\Booking\ResortAvailabilityService::class)->reserveWithLock(
                (int) getOwnerParentId(),
                (int) $request->resort_package_id,
                (string) $request->date,
                $request->checkout_date,
                $requestedGuests,
                function (ResortPackage $package) use ($request, $activitiesData, $totalAmount, $taxAmount, $cgstAmount, $sgstAmount, $resortSetting) {
                    $booking = new ResortBooking();
                    $booking->booking_number    = 'RB-' . strtoupper(Str::random(8));
                    $booking->owner_id          = getOwnerParentId();
                    $booking->gst_invoice_number = \App\Lib\TaxHelper::generateGstInvoiceNumber(ResortBooking::class, getOwnerParentId(), 'GST');
                    $booking->hotel_id          = getCurrentHotelId() ?: null;
                    $booking->resort_package_id = $package->id;
                    $booking->date              = $request->date;
                    $booking->checkout_date     = $package->type === 'overnight' ? $request->checkout_date : null;
                    $booking->total_adults      = $request->total_adults;
                    $booking->total_kids        = $request->total_kids ?? 0;
                    $booking->total_amount      = $totalAmount;
                    $booking->tax_amount        = $taxAmount;
                    $booking->cgst_amount       = $cgstAmount;
                    $booking->sgst_amount       = $sgstAmount;
                    $booking->igst_amount       = 0;
                    $booking->customer_gstin    = $request->customer_gstin;
                    $booking->place_of_supply   = $request->place_of_supply;
                    $booking->hsn_code          = '996311';
                    $booking->payment_method    = $request->payment_method;
                    $booking->source            = 'dashboard';
                    $booking->notes             = $request->notes;

                    if ($request->guest_type === 'existing' && $request->user_id) {
                        $booking->user_id = $request->user_id;
                    } else {
                        $booking->guest_name  = $request->guest_name;
                        $booking->guest_phone = $request->guest_phone;
                        $booking->guest_email = $request->guest_email;
                    }

                    $paidAmount = $request->paid_amount ?? 0;
                    $booking->paid_amount = $paidAmount;

                    if ($request->payment_method === 'cash' || $request->payment_method === 'bank_transfer') {
                        $autoConfirm = $resortSetting && $resortSetting->auto_confirm_bookings;
                        if ($autoConfirm || $paidAmount >= $totalAmount) {
                            $booking->status = ResortBooking::CONFIRMED;
                            $booking->confirmed_by = authOwner()->id;
                            $booking->payment_status = $paidAmount >= $totalAmount ? 'paid' : ($paidAmount > 0 ? 'partial' : 'unpaid');
                        } else {
                            $booking->status = ResortBooking::PENDING;
                            $booking->payment_status = $paidAmount > 0 ? 'partial' : 'unpaid';
                        }
                    } else {
                        $booking->status = ResortBooking::PENDING;
                        $booking->payment_status = 'unpaid';
                        if (\Illuminate\Support\Facades\Schema::hasColumn('resort_bookings', 'expires_at')) {
                            $booking->expires_at = now()->addMinutes(\App\Services\Booking\ResortAvailabilityService::HOLD_MINUTES);
                        }
                    }

                    $booking->save();
                    $this->saveBookingActivities($booking, $activitiesData);
                    return $booking;
                }
            );
        } catch (\InvalidArgumentException $e) {
            $notify[] = ['error', $e->getMessage()];
            return back()->withNotify($notify)->withInput();
        }

        if ($request->payment_method === 'cash' || $request->payment_method === 'bank_transfer') {
            $notify[] = ['success', 'Resort booking created successfully'];
            return redirect()->route('owner.resort.booking.detail', $booking->id)->withNotify($notify);
        }

        // Create Razorpay order
        try {
            $rzpData = $this->createRazorpayOrder($booking);
            return view('owner.resort.booking.razorpay_checkout', [
                'pageTitle' => 'Complete Payment',
                'booking'   => $booking,
                'rzpData'   => $rzpData,
            ]);
        } catch (\Throwable $e) {
            $notify[] = ['warning', 'Booking created but Razorpay order failed. Record payment manually.'];
            return redirect()->route('owner.resort.booking.detail', $booking->id)->withNotify($notify);
        }
    }

    /**
     * Full booking detail view.
     */
    public function detail($id)
    {
        $booking = ResortBooking::currentOwner()
            ->with('user', 'package', 'bookingActivities.activity', 'hotel', 'confirmedByStaff')
            ->findOrFail($id);

        $pageTitle = 'Booking #' . $booking->booking_number;

        return view('owner.resort.booking.detail', compact('pageTitle', 'booking'));
    }

    /**
     * Confirm a pending booking.
     */
    public function confirm($id)
    {
        $booking = ResortBooking::currentOwner()->where('status', ResortBooking::PENDING)->findOrFail($id);
        $booking->status = ResortBooking::CONFIRMED;
        $booking->confirmed_by = authOwner()->id;
        $booking->save();

        $notify[] = ['success', 'Booking confirmed successfully'];
        return back()->withNotify($notify);
    }

    /**
     * Mark guest as arrived / checked-in.
     */
    public function arrive($id)
    {
        $booking = ResortBooking::currentOwner()->where('status', ResortBooking::CONFIRMED)->findOrFail($id);
        $booking->status = ResortBooking::CHECKED_IN;
        $booking->arrived_at = now();
        $booking->save();

        $label = $booking->is_overnight ? 'checked in' : 'marked as arrived';
        $notify[] = ['success', "Guest {$label} successfully"];
        return back()->withNotify($notify);
    }

    /**
     * Mark booking as completed (checked-out / experience finished).
     */
    public function complete($id)
    {
        $booking = ResortBooking::currentOwner()->where('status', ResortBooking::CHECKED_IN)->findOrFail($id);
        $booking->status = ResortBooking::COMPLETED;
        $booking->completed_at = now();
        $booking->save();

        $label = $booking->is_overnight ? 'Checked out' : 'Experience completed';
        $notify[] = ['success', "{$label} successfully"];
        return back()->withNotify($notify);
    }

    /**
     * Cancel booking with reason.
     */
    public function cancel(Request $request, $id)
    {
        $request->validate([
            'cancellation_reason' => 'required|string|max:500',
        ]);

        $booking = ResortBooking::currentOwner()
            ->whereIn('status', [ResortBooking::PENDING, ResortBooking::CONFIRMED])
            ->findOrFail($id);

        $booking->status = ResortBooking::CANCELLED;
        $booking->cancellation_reason = $request->cancellation_reason;
        $booking->save();

        $notify[] = ['success', 'Booking cancelled successfully'];
        return back()->withNotify($notify);
    }

    /**
     * Record a payment against a booking.
     */
    public function recordPayment(Request $request, $id)
    {
        $request->validate([
            'amount'         => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,razorpay,bank_transfer',
        ]);

        $booking = ResortBooking::currentOwner()->findOrFail($id);

        $newTotal = $booking->paid_amount + $request->amount;
        $booking->paid_amount = min($newTotal, $booking->total_amount);
        $booking->payment_method = $request->payment_method;

        if ($booking->paid_amount >= $booking->total_amount) {
            $booking->payment_status = 'paid';
        } else {
            $booking->payment_status = 'partial';
        }

        $booking->save();

        $notify[] = ['success', 'Payment of ' . showAmount($request->amount) . ' recorded successfully'];
        return back()->withNotify($notify);
    }

    /**
     * Initiate Razorpay order for owner-side payment.
     */
    public function initiateRazorpay($id)
    {
        $booking = ResortBooking::currentOwner()->findOrFail($id);
        $due = $booking->total_due;

        if ($due <= 0) {
            $notify[] = ['error', 'No amount due on this booking'];
            return back()->withNotify($notify);
        }

        try {
            $rzpData = $this->createRazorpayOrder($booking, $due);
            return view('owner.resort.booking.razorpay_checkout', [
                'pageTitle' => 'Complete Payment',
                'booking'   => $booking,
                'rzpData'   => $rzpData,
            ]);
        } catch (\Throwable $e) {
            $notify[] = ['error', 'Failed to create Razorpay order: ' . $e->getMessage()];
            return back()->withNotify($notify);
        }
    }

    /**
     * Verify Razorpay payment signature.
     *
     * Group 2 (FA-048/PAY-18, FA-061/X1, FA-062/X2, X3): the old code
     * verified the signature alone and set paid_amount to the full total.
     * Now the order must be the one stored on this booking, the payment
     * must be fetched from Razorpay and captured, and exactly the
     * confirmed amount is credited. Paid/confirmed flip only on full payment.
     */
    public function verifyRazorpay(Request $request)
    {
        $request->validate([
            'resort_booking_id'   => 'required|exists:resort_bookings,id',
            'razorpay_order_id'   => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature'  => 'required|string',
        ]);

        $booking = ResortBooking::currentOwner()->findOrFail($request->resort_booking_id);
        $detailRoute = redirect()->route('owner.resort.booking.detail', $booking->id);

        $due = (float) $booking->total_due;
        if ($due <= 0) {
            $notify[] = ['error', 'No payment due on this booking'];
            return $detailRoute->withNotify($notify);
        }

        if ($booking->razorpay_order_id && $booking->razorpay_order_id !== $request->razorpay_order_id) {
            $notify[] = ['error', 'Order id does not match this booking'];
            return $detailRoute->withNotify($notify);
        }

        $verify = app(\App\Services\RazorpayVerifyService::class);

        if ($verify->alreadyCredited($request->razorpay_payment_id)) {
            $notify[] = ['error', 'This payment has already been processed'];
            return $detailRoute->withNotify($notify);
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
            $notify[] = ['error', $e->getMessage()];
            return $detailRoute->withNotify($notify);
        }

        // Mark payment
        $booking->razorpay_order_id   = $request->razorpay_order_id;
        $booking->razorpay_payment_id = $request->razorpay_payment_id;
        $booking->paid_amount         = (float) $booking->paid_amount + $confirmed['amount'];
        $booking->payment_method      = 'razorpay';

        if ((float) $booking->paid_amount >= (float) $booking->total_amount) {
            $booking->payment_status = 'paid';
            if ($booking->status === ResortBooking::PENDING) {
                $booking->status       = ResortBooking::CONFIRMED;
                $booking->confirmed_by = authOwner()->id;
            }
        }

        $booking->save();

        // Group 2 & Issue 2: sync transfer execution proof from Razorpay
        app(\App\Services\RazorpayVerifyService::class)->syncPaymentTransfers(
            $request->razorpay_payment_id,
            $booking->id,
            null,
            $api
        );

        $notify[] = ['success', 'Payment verified successfully'];
        return $detailRoute->withNotify($notify);
    }

    /**
     * Generate booking invoice.
     */
    public function invoice($id)
    {
        $booking = ResortBooking::currentOwner()
            ->with('user', 'package', 'bookingActivities.activity', 'hotel')
            ->findOrFail($id);

        $pageTitle     = 'Invoice #' . $booking->booking_number;
        $resortSetting = ResortSetting::currentOwner()->first();

        return view('owner.resort.booking.invoice', compact('pageTitle', 'booking', 'resortSetting'));
    }

    // ── Private Helpers ─────────────────────────────────────────────

    private function saveBookingActivities(ResortBooking $booking, array $activitiesData)
    {
        foreach ($activitiesData as $data) {
            $ba = new ResortBookingActivity();
            $ba->resort_booking_id  = $booking->id;
            $ba->resort_activity_id = $data['activity_id'];
            $ba->qty                = $data['qty'];
            $ba->unit_price         = $data['unit_price'];
            $ba->total_price        = $data['total_price'];
            $ba->save();
        }
    }

    private function createRazorpayOrder(ResortBooking $booking, $amount = null)
    {
        $amount = $amount ?? $booking->total_amount;

        $key    = config('razorpay.key', env('RAZORPAY_KEY'));
        $secret = config('razorpay.secret', env('RAZORPAY_SECRET'));
        $api    = new Api($key, $secret);

        $vendor = \App\Models\Owner::find($booking->owner_id);

        $orderData = [
            'receipt'  => 'resort_' . $booking->id . '_' . time(),
            'amount'   => round($amount * 100),
            'currency' => 'INR',
            'notes'    => ['resort_booking_id' => $booking->id],
        ];

        // Razorpay Route split via the shared resolver (commission +
        // franchise two-transfer): a blocked franchise outlet throws
        // here, before any order is created.
        $split = (new \App\Services\RazorpayVerifyService())->buildSplitTransfers(
            $amount, $vendor, function_exists('getCurrentOutletId') ? getCurrentOutletId() : null,
            $booking->id, ['resort_booking_id' => $booking->id]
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

        // RazorpayX Phase 2a: Route path first; on a Route rejection
        // retry once as a plain order, rows still recorded below.
        [$rzpOrder, $splitAttached, $fallbackTriggered] = \App\Services\RazorpayVerifyService::createOrderWithRouteFallback($api, $orderData);

        // Group 2 (FA-061/X1): persist the order id on the booking so
        // verify can require the presented order id to be this one.
        $booking->razorpay_order_id = $rzpOrder->id;
        $booking->save();

        // Settlement snapshot: outlet, agreement and transfer accounts
        // at creation (same shape as createOrderWithSplit).
        \App\Services\RazorpayVerifyService::storeResortSettlementSnapshot($booking, $split, $splitAttached);

        // Record transfer (plain orders too: rows are the payout source)
        if (!empty($split['rows'])) {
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

        return [
            'order_id'     => $rzpOrder->id,
            'fallback_triggered' => $fallbackTriggered,
            'amount'       => $amount,
            'currency'     => 'INR',
            'razorpay_key' => $key,
        ];
    }
}
