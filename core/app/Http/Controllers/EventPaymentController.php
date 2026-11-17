<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventBooking;
use App\Models\AdminNotification;
use App\Models\Owner;
use App\Models\RazorpayTransfer;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\DB;

class EventPaymentController extends Controller
{
    protected $razorpay;

    public function __construct()
    {
        $key = config('razorpay.key', env('RAZORPAY_KEY'));
        $secret = config('razorpay.secret', env('RAZORPAY_SECRET'));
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

        // Group 2 (FA-178/PAY-30): the Razorpay client is null when the
        // platform keys are not configured; fail with a clean message
        // instead of a fatal on a null client.
        if (!$this->razorpay) {
            $notify[] = ['error', 'Razorpay is not configured by the platform admin.'];
            return back()->withNotify($notify);
        }

        $vendor = Owner::find($booking->owner_id);

        $orderData = [
            'receipt' => 'banquet_' . $booking->id . '_' . time(),
            'amount' => round($due * 100),
            'currency' => 'INR',
            'notes' => ['event_booking_id' => $booking->id],
        ];

        // Phase 2 unlinked-vendor rule: a blocked checkout records
        // the vendor share as a payable row (manual_review, no
        // transfer_id). The old comment here claimed the row was
        // recorded, but row creation below was gated on splitAttached,
        // so an unlinked vendor's payable vanished entirely.
        // Shared split resolver (commission + franchise two-transfer).
        $split = (new \App\Services\RazorpayVerifyService())->buildSplitTransfers(
            $due, $vendor, function_exists('getCurrentOutletId') ? getCurrentOutletId() : null,
            $booking->id, ['event_booking_id' => $booking->id]
        );
        if ($split['blocked'] !== null) {
            \App\Services\RazorpayVerifyService::recordUnlinkedPayable($split, $booking->id);
            $notify[] = ['error', $split['blocked']];
            return back()->withNotify($notify);
        }
        $platform_fee = $split['platform_fee'];
        $vendor_amount = $split['vendor_amount'];
        if (!empty($split['transfers'])) {
            $orderData['transfers'] = $split['transfers'];
        }

        $splitAttached = false;
        try {
            $rzpOrder = $this->razorpay->order->create($orderData);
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
                $notify[] = ['error', 'Payment gateway could not attach the vendor split. Please ask the vendor to fix their linked Razorpay account and try again.'];
                return back()->withNotify($notify);
            } else {
                throw $e;
            }
        }

        if ($vendor && $vendor_amount > 0 && $splitAttached) {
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

        // Group 2 (FA-044/PAY-31, FA-061/X1, FA-062/X2, X3): the old code
        // verified the signature alone and set paid_amount to the full
        // total. Now the payment is fetched from Razorpay, must be
        // captured, must belong to an order our server created for THIS
        // event booking (receipt "banquet_{id}_..." or "eb_{id}_..."), and
        // exactly the confirmed amount is credited. Confirmed flips only
        // on full payment.
        $due = (float) $booking->total_amount - (float) $booking->paid_amount;
        if ($due <= 0) {
            $notify[] = ['error', 'No payment due for this booking.'];
            return redirect()->route('event.quotation', $booking->booking_number)->withNotify($notify);
        }

        $verify = app(\App\Services\RazorpayVerifyService::class);

        if ($verify->alreadyCredited($request->razorpay_payment_id)) {
            $notify[] = ['error', 'This payment has already been processed.'];
            return redirect()->route('event.quotation', $booking->booking_number)->withNotify($notify);
        }

        try {
            $confirmed = $verify->confirmPayment(
                $request->razorpay_order_id,
                $request->razorpay_payment_id,
                $request->razorpay_signature,
                (int) round($due * 100),
                ['banquet_' . $booking->id . '_', 'eb_' . $booking->id . '_'],
            );
        } catch (\App\Services\RazorpayVerifyException $e) {
            $notify[] = ['error', $e->getMessage()];
            return redirect()->route('event.quotation', $booking->booking_number)->withNotify($notify);
        }

        // Group 10 (FA-044): the credit, the payment log and the
        // transfer update now happen in one transaction. Before this,
        // verifyPayment credited paid_amount but wrote NO PaymentLog at
        // all — a confirmed banquet payment was invisible in every
        // report, ledger and owner payout view that reads payment_logs.
        // (payment_logs.booking_id is NOT NULL, so a banquet log carries
        // booking_id 0 — the same sentinel the RazorpayTransfer rows
        // already use — and the real link is event_booking_id.)
        DB::transaction(function () use ($booking, $confirmed, $request) {
            $booking->paid_amount = (float) $booking->paid_amount + $confirmed['amount'];
            if ((float) $booking->paid_amount >= (float) $booking->total_amount) {
                $booking->status = 'confirmed';
            }
            $booking->save();

            $paymentLog = \App\Models\PaymentLog::create([
                'owner_id'        => $booking->owner_id,
                'booking_id'      => 0,
                'event_booking_id' => $booking->id,
                'amount'          => $confirmed['amount'],
                'transaction_id'  => $request->razorpay_payment_id,
                'status'          => 'completed',
                'gateway_name'    => 'razorpay',
                'type'            => 'RECEIVED',
                'payment_system'  => 'razorpay',
            ]);

            app(\App\Services\RazorpayVerifyService::class)->syncPaymentTransfers(
                $request->razorpay_payment_id,
                $booking->id,
                $paymentLog->id,
                $this->razorpay
            );
        });

        $notify[] = ['success', 'Booking payment successful. Your event is confirmed.'];
        return redirect()->route('event.quotation', $booking->booking_number)->withNotify($notify);
    }
}
