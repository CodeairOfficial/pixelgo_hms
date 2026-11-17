<?php

namespace App\Http\Controllers\Api\Owner\Resort;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use App\Models\AdminNotification;
use App\Models\RazorpayTransfer;
use App\Models\ResortBooking;
use App\Models\ResortBookingActivity;
use App\Models\ResortPackage;
use App\Models\ResortActivity;
use App\Models\ResortSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Razorpay\Api\Api as RazorpayApi;

class ResortBookingApiController extends Controller
{
    /**
     * List bookings with optional filters.
     */
    public function index(Request $request)
    {
        $bookings = ResortBooking::currentOwner()
            ->with('user', 'package')
            ->when($request->status !== null && $request->status !== '', function ($q) use ($request) {
                $q->where('status', (int) $request->status);
            })
            ->when($request->filter, function ($q) use ($request) {
                match($request->filter) {
                    'active'    => $q->active(),
                    'pending'   => $q->pending(),
                    'today'     => $q->today()->whereIn('status', [ResortBooking::CONFIRMED, ResortBooking::CHECKED_IN]),
                    'upcoming'  => $q->upcoming()->whereIn('status', [ResortBooking::CONFIRMED, ResortBooking::PENDING]),
                    'completed' => $q->completed(),
                    'cancelled' => $q->cancelled(),
                    default     => $q,
                };
            })
            ->when($request->search, function ($q) use ($request) {
                $q->where(function ($inner) use ($request) {
                    $inner->where('booking_number', 'like', "%{$request->search}%")
                          ->orWhere('guest_name', 'like', "%{$request->search}%");
                });
            })
            ->latest()
            ->paginate(getPaginate());

        $mapped = $bookings->getCollection()->map(function ($b) {
            return [
                'id'              => $b->id,
                'booking_number'  => $b->booking_number,
                'guest_name'      => $b->guest_display_name,
                'guest_phone'     => $b->guest_display_phone,
                'package_name'    => optional($b->package)->name,
                'package_type'    => optional($b->package)->type,
                'date'            => $b->date,
                'checkout_date'   => $b->checkout_date,
                'total_adults'    => $b->total_adults,
                'total_kids'      => $b->total_kids,
                'total_amount'    => $b->total_amount,
                'paid_amount'     => $b->paid_amount,
                'total_due'       => $b->total_due,
                'payment_method'  => $b->payment_method,
                'payment_status'  => $b->payment_status,
                'status'          => $b->status,
                'status_label'    => $b->status_label,
                'status_badge'    => $b->status_badge,
                'source'          => $b->source,
                'notes'           => $b->notes,
                'arrived_at'      => $b->arrived_at,
                'completed_at'    => $b->completed_at,
                'created_at'      => $b->created_at,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data'   => [
                'bookings'   => $mapped,
                'pagination' => [
                    'total'        => $bookings->total(),
                    'per_page'     => $bookings->perPage(),
                    'current_page' => $bookings->currentPage(),
                    'last_page'    => $bookings->lastPage(),
                ],
            ],
        ]);
    }

    /**
     * Booking detail.
     */
    public function detail($id)
    {
        $booking = ResortBooking::currentOwner()
            ->with('user', 'package', 'bookingActivities.activity')
            ->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data'   => [
                'booking' => [
                    'id'                  => $booking->id,
                    'booking_number'      => $booking->booking_number,
                    'guest_name'          => $booking->guest_display_name,
                    'guest_phone'         => $booking->guest_display_phone,
                    'guest_email'         => $booking->guest_display_email,
                    'package_name'        => optional($booking->package)->name,
                    'package_type'        => optional($booking->package)->type,
                    'date'                => $booking->date,
                    'checkout_date'       => $booking->checkout_date,
                    'total_adults'        => $booking->total_adults,
                    'total_kids'          => $booking->total_kids,
                    'total_amount'        => $booking->total_amount,
                    'paid_amount'         => $booking->paid_amount,
                    'total_due'           => $booking->total_due,
                    'payment_method'      => $booking->payment_method,
                    'payment_status'      => $booking->payment_status,
                    'status'              => $booking->status,
                    'status_label'        => $booking->status_label,
                    'source'              => $booking->source,
                    'notes'               => $booking->notes,
                    'cancellation_reason' => $booking->cancellation_reason,
                    'arrived_at'          => $booking->arrived_at,
                    'completed_at'        => $booking->completed_at,
                    'created_at'          => $booking->created_at,
                    'is_overnight'        => $booking->is_overnight,
                    'activities'          => $booking->bookingActivities->map(function ($ba) {
                        return [
                            'name'        => optional($ba->activity)->name,
                            'qty'         => $ba->qty,
                            'unit_price'  => $ba->unit_price,
                            'total_price' => $ba->total_price,
                        ];
                    }),
                ],
            ],
        ]);
    }

    /**
     * Create a new booking.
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
            'guest_name'        => 'nullable|string|max:255',
            'guest_phone'       => 'nullable|string|max:20',
            'guest_email'       => 'nullable|email|max:255',
            'notes'             => 'nullable|string|max:1000',
            'activities'        => 'nullable|array',
            'activities.*.id'   => 'required|integer|exists:resort_activities,id',
            'activities.*.qty'  => 'required|integer|min:1',
            'paid_amount'       => 'nullable|numeric|min:0',
        ]);

        $package = ResortPackage::currentOwner()->where('id', $request->resort_package_id)->firstOrFail();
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

        $resortSetting = ResortSetting::currentOwner()->first();
        $taxPct = $resortSetting ? $resortSetting->tax_percentage : 0;
        $totalAmount += ($totalAmount * $taxPct) / 100;

        $paidAmount = $request->paid_amount ?? 0;

        $booking = new ResortBooking();
        $booking->booking_number    = 'RB-' . strtoupper(Str::random(8));
        $booking->owner_id          = getOwnerParentId();
        // Coerce hotel_id=0 (no hotel context) to null — column is nullable
        // and ghost-row 0 would leak booking from any hotel scope.
        $hotelId = getCurrentHotelId();
        $booking->hotel_id          = $hotelId ?: null;
        $booking->resort_package_id = $package->id;
        $booking->date              = $request->date;
        $booking->checkout_date     = $package->type === 'overnight' ? $request->checkout_date : null;
        $booking->total_adults      = $request->total_adults;
        $booking->total_kids        = $request->total_kids ?? 0;
        $booking->total_amount      = $totalAmount;
        $booking->payment_method    = $request->payment_method;
        $booking->source            = 'app';
        $booking->notes             = $request->notes;
        $booking->guest_name        = $request->guest_name;
        $booking->guest_phone       = $request->guest_phone;
        $booking->guest_email       = $request->guest_email;
        $booking->paid_amount       = $paidAmount;
        $booking->payment_status    = $paidAmount >= $totalAmount ? 'paid' : ($paidAmount > 0 ? 'partial' : 'unpaid');

        $autoConfirm = $resortSetting && $resortSetting->auto_confirm_bookings;
        if ($request->payment_method !== 'razorpay' && ($autoConfirm || $paidAmount >= $totalAmount)) {
            $booking->status       = ResortBooking::CONFIRMED;
            $booking->confirmed_by = authOwner()->id;
        } else {
            $booking->status = ResortBooking::PENDING;
        }

        $booking->save();

        foreach ($activitiesData as $data) {
            ResortBookingActivity::create([
                'resort_booking_id'  => $booking->id,
                'resort_activity_id' => $data['activity_id'],
                'qty'                => $data['qty'],
                'unit_price'         => $data['unit_price'],
                'total_price'        => $data['total_price'],
            ]);
        }

        $payload = [
            'booking_id'     => $booking->id,
            'booking_number' => $booking->booking_number,
        ];

        if ($request->payment_method === 'razorpay') {
            try {
                $payload['razorpay'] = $this->createRazorpayOrder($booking, $totalAmount - $paidAmount);
            } catch (\Throwable $e) {
                $payload['razorpay_error'] = $e->getMessage();
            }
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Resort booking created successfully',
            'data'    => $payload,
        ]);
    }

    /**
     * Create a Razorpay order for an outstanding booking due, with a Route
     * transfer to the vendor's linked account when configured. Returns the
     * fields the client needs to launch checkout or share a payment link.
     */
    protected function createRazorpayOrder(ResortBooking $booking, float $due): array
    {
        if ($due <= 0) {
            throw new \RuntimeException('No amount due for this booking.');
        }

        $key    = config('razorpay.key', env('RAZORPAY_KEY'));
        $secret = config('razorpay.secret', env('RAZORPAY_SECRET'));

        if (!$key || !$secret) {
            throw new \RuntimeException('Razorpay is not configured by the platform admin.');
        }

        $api = new RazorpayApi($key, $secret);

        $orderData = [
            'receipt'  => 'rb_' . $booking->id . '_' . substr((string) now()->timestamp, -8),
            'amount'   => (int) round($due * 100),
            'currency' => 'INR',
            'notes'    => [
                'resort_booking_id' => $booking->id,
                'booking_number'    => $booking->booking_number,
            ],
        ];

        $vendor = Owner::find($booking->owner_id);
        // Shared split resolver (commission + franchise two-transfer):
        // a blocked franchise outlet throws here, before any order.
        $split = (new \App\Services\RazorpayVerifyService())->buildSplitTransfers(
            $due, $vendor, function_exists('getCurrentOutletId') ? getCurrentOutletId() : null,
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
                \Illuminate\Support\Facades\Log::error("Razorpay Route split rejected for " . 'resort booking #' . $booking->id . " (vendor #" . ($vendor->id ?? 0) . "): " . $e->getMessage() . '. Order NOT created.');
                try {
                    $adminNotification = new AdminNotification();
                    $adminNotification->owner_id = $vendor->id ?? 0;
                    $adminNotification->title = 'Manual review: Razorpay Route split rejected for ' . 'resort booking #' . $booking->id . ' (vendor #' . ($vendor->id ?? 0) . '). Guest must retry after the vendor linked account is fixed.';
                    $adminNotification->save();
                } catch (\Throwable $notifyError) {
                    \Illuminate\Support\Facades\Log::warning('Could not queue Route split manual-review notification: ' . $notifyError->getMessage());
                }
                throw $e;
            } else {
                throw $e;
            }
        }

        // Group 2 (FA-061/X1): persist the order id on the booking so
        // verify can require the presented order id to be this one.
        $booking->razorpay_order_id = $order['id'];
        $booking->save();

        // Settlement snapshot: outlet, agreement and transfer accounts
        // at creation (same shape as createOrderWithSplit).
        \App\Services\RazorpayVerifyService::storeResortSettlementSnapshot($booking, $split, $splitAttached);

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

        return [
            'order_id'           => $order['id'],
            'amount'             => $due,
            'amount_paise'       => (int) round($due * 100),
            'currency'           => 'INR',
            'key'                => $key,
            'split_attached'     => $splitAttached,
            'platform_fee'       => $platformFee,
            'vendor_amount'      => $vendorAmount,
            'vendor_linked'      => $vendor && $vendor->razorpay_account_id ? true : false,
            'description'        => 'Resort booking ' . $booking->booking_number,
        ];
    }

    /**
     * Create a Razorpay order for an already-existing booking (used when
     * settling outstanding dues from the record-payment dialog).
     */
    public function initiateRazorpay($id)
    {
        $booking = ResortBooking::currentOwner()->findOrFail($id);
        $due = max(0, (float) $booking->total_amount - (float) $booking->paid_amount);

        try {
            $payload = $this->createRazorpayOrder($booking, $due);
        } catch (\Throwable $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 422);
        }

        return response()->json([
            'status' => 'success',
            'data'   => ['razorpay' => $payload, 'booking_number' => $booking->booking_number],
        ]);
    }

    /**
     * Verify a Razorpay payment signature and mark the booking paid.
     *
     * Group 2 (FA-018/PAY-16, FA-061/X1, FA-062/X2, X3): the old code
     * verified the signature alone and set paid_amount to the full total.
     * Now the order must be the one stored on this booking, the payment
     * must be fetched from Razorpay and captured, and exactly the
     * confirmed amount is credited. Paid/confirmed flip only on full payment.
     */
    public function verifyRazorpay(Request $request, $id)
    {
        $request->validate([
            'razorpay_order_id'   => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature'  => 'required|string',
        ]);

        $booking = ResortBooking::currentOwner()->findOrFail($id);

        $due = (float) $booking->total_due;
        if ($due <= 0) {
            return response()->json(['status' => 'error', 'message' => 'No payment due on this booking'], 400);
        }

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
                ['rb_' . $booking->id . '_', 'resort_' . $booking->id . '_'],
            );
        } catch (\App\Services\RazorpayVerifyException $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 422);
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($booking, $request, $confirmed) {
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

            app(\App\Services\RazorpayVerifyService::class)->syncPaymentTransfers(
                $request->razorpay_payment_id,
                $booking->id,
                null,
                $api
            );
        });

        return response()->json(['status' => 'success', 'message' => 'Payment verified']);
    }

    /**
     * Confirm booking.
     */
    public function confirm($id)
    {
        $booking = ResortBooking::currentOwner()->where('status', ResortBooking::PENDING)->findOrFail($id);
        $booking->status = ResortBooking::CONFIRMED;
        $booking->confirmed_by = authOwner()->id;
        $booking->save();

        return response()->json(['status' => 'success', 'message' => 'Booking confirmed']);
    }

    /**
     * Mark arrived / checked-in.
     */
    public function arrive($id)
    {
        $booking = ResortBooking::currentOwner()->where('status', ResortBooking::CONFIRMED)->findOrFail($id);
        $booking->status = ResortBooking::CHECKED_IN;
        $booking->arrived_at = now();
        $booking->save();

        return response()->json(['status' => 'success', 'message' => $booking->is_overnight ? 'Guest checked in' : 'Guest arrived']);
    }

    /**
     * Mark completed / checked-out.
     */
    public function complete($id)
    {
        $booking = ResortBooking::currentOwner()->where('status', ResortBooking::CHECKED_IN)->findOrFail($id);
        $booking->status = ResortBooking::COMPLETED;
        $booking->completed_at = now();
        $booking->save();

        return response()->json(['status' => 'success', 'message' => $booking->is_overnight ? 'Guest checked out' : 'Experience completed']);
    }

    /**
     * Cancel booking.
     */
    public function cancel(Request $request, $id)
    {
        $request->validate(['cancellation_reason' => 'required|string|max:500']);

        $booking = ResortBooking::currentOwner()
            ->whereIn('status', [ResortBooking::PENDING, ResortBooking::CONFIRMED])
            ->findOrFail($id);

        $booking->status = ResortBooking::CANCELLED;
        $booking->cancellation_reason = $request->cancellation_reason;
        $booking->save();

        return response()->json(['status' => 'success', 'message' => 'Booking cancelled']);
    }

    /**
     * Record payment.
     */
    public function recordPayment(Request $request, $id)
    {
        $request->validate([
            'amount'         => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,razorpay,bank_transfer',
        ]);

        $booking = ResortBooking::currentOwner()->findOrFail($id);
        $newTotal = $booking->paid_amount + $request->amount;
        $booking->paid_amount     = min($newTotal, $booking->total_amount);
        $booking->payment_method  = $request->payment_method;
        $booking->payment_status  = $booking->paid_amount >= $booking->total_amount ? 'paid' : 'partial';
        $booking->save();

        return response()->json(['status' => 'success', 'message' => 'Payment recorded']);
    }

    /**
     * Dashboard stats.
     */
    public function stats()
    {
        $pending   = ResortBooking::currentOwner()->pending()->count();
        $active    = ResortBooking::currentOwner()->active()->count();
        $today     = ResortBooking::currentOwner()->today()->count();
        $completed = ResortBooking::currentOwner()->completed()->count();
        $revenue   = ResortBooking::currentOwner()->where('payment_status', 'paid')->sum('total_amount');

        return response()->json([
            'status' => 'success',
            'data'   => compact('pending', 'active', 'today', 'completed', 'revenue'),
        ]);
    }
}
