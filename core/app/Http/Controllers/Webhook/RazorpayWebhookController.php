<?php

namespace App\Http\Controllers\Webhook;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Deposit;
use App\Models\Booking;
use App\Models\ResortBooking;
use App\Models\Restaurant\RestaurantOrder;
use App\Models\BarOrder;
use App\Models\RazorpayTransfer;
use App\Models\EventBooking;
use App\Models\OwnerFeature;
use Razorpay\Api\Api;

class RazorpayWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $signature = $request->header('x-razorpay-signature');
        $secret = config('razorpay.webhook_secret', env('RAZORPAY_WEBHOOK_SECRET'));

        if (!$secret) {
            Log::error('Razorpay Webhook: Secret not configured.');
            return response()->json(['status' => 'error', 'message' => 'Webhook secret not configured'], 500);
        }

        try {
            $api = new Api(config('razorpay.key'), config('razorpay.secret'));
            $api->utility->verifyWebhookSignature($payload, $signature, $secret);
        } catch (\Exception $e) {
            Log::error('Razorpay Webhook Signature Verification Failed: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 400);
        }

        $data = json_decode($payload, true);
        $event = $data['event'] ?? '';

        if ($event === 'payment.captured') {
            try {
                $this->processPaymentCaptured($data);
                return response()->json(['status' => 'success']);
            } catch (\Exception $e) {
                Log::error('Razorpay Webhook Processing Failed: ' . $e->getMessage() . ' Trace: ' . $e->getTraceAsString());
                return response()->json(['status' => 'error', 'message' => 'Internal Server Error'], 500);
            }
        }

        return response()->json(['status' => 'success', 'message' => 'Event ignored']);
    }

    private function processPaymentCaptured(array $data)
    {
        $payment = $data['payload']['payment']['entity'] ?? [];
        $order = $data['payload']['order']['entity'] ?? [];
        
        $receipt = $order['receipt'] ?? $payment['notes']['receipt'] ?? '';
        
        $paymentId = $payment['id'] ?? null;
        $orderId = $payment['order_id'] ?? null;
        $amount = ($payment['amount'] ?? 0) / 100;
        
        Log::info('Razorpay Webhook Payment Captured', [
            'payment_id' => $paymentId,
            'order_id' => $orderId,
            'receipt' => $receipt,
            'amount' => $amount
        ]);

        if (empty($receipt)) {
            Log::warning('Razorpay Webhook: No receipt found in payload.');
            return;
        }

        DB::beginTransaction();
        try {
            if (str_starts_with($receipt, 'restaurant_')) {
                $this->processRestaurantOrder($receipt, $paymentId, $amount);
            } elseif (str_starts_with($receipt, 'bar_')) {
                $this->processBarOrder($receipt, $paymentId, $amount);
            } elseif (str_starts_with($receipt, 'resort_')) {
                $this->processResortBooking($receipt, $paymentId, $amount);
            } elseif (str_starts_with($receipt, 'booking_') || str_starts_with($receipt, 'b_')) {
                $this->processHotelBooking($receipt, $orderId, $paymentId, $amount);
            } elseif (str_starts_with($receipt, 'banquet_') || str_starts_with($receipt, 'eb_')) {
                $this->processEventBooking($receipt, $paymentId, $amount);
            } elseif (str_starts_with($receipt, 'feature_')) {
                $this->processOwnerFeature($receipt, $paymentId, $amount);
            } else {
                $this->processDeposit($receipt, $paymentId, $amount);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    private function processRestaurantOrder($receipt, $paymentId, $amount)
    {
        $idParts = explode('_', $receipt);
        $orderId = $idParts[1] ?? null;
        if (!$orderId) return;

        $order = RestaurantOrder::find($orderId);
        if (!$order || $order->status === 'paid') return;

        $due = (float)$order->grand_total - (float)$order->paid_amount;
        if ($due > 0) {
            \App\Models\Restaurant\RestaurantOrderPayment::firstOrCreate([
                'reference' => $paymentId
            ], [
                'vendor_id' => $order->vendor_id,
                'order_id' => $order->id,
                'method' => 'razorpay',
                'amount' => $due,
            ]);

            $paid = (float) $order->paid_amount + (float) $due;
            $order->paid_amount = $paid;
            if ($paid >= (float) $order->grand_total) {
                $order->status = 'paid';
                $order->paid_at = now();
            }
            $order->save();
        }
    }

    private function processBarOrder($receipt, $paymentId, $amount)
    {
        $idParts = explode('_', $receipt);
        $orderId = $idParts[1] ?? null;
        if (!$orderId) return;

        $order = BarOrder::find($orderId);
        if (!$order || $order->payment_status === 'paid') return;

        $order->payment_status = 'paid';
        $order->payment_method = 'razorpay';
        $order->save();

        $transfer = RazorpayTransfer::where('booking_id', $order->id)->where('status', 'pending')->latest()->first();
        if ($transfer) {
            $transfer->status = 'processed';
            $transfer->processed_at = now();
            $transfer->save();
        }
    }

    private function processResortBooking($receipt, $paymentId, $amount)
    {
        $idParts = explode('_', $receipt);
        $bookingId = $idParts[1] ?? null;
        if (!$bookingId) return;

        $booking = ResortBooking::find($bookingId);
        if (!$booking || $booking->payment_status === 'paid') return;

        $booking->paid_amount = $booking->total_amount;
        $booking->payment_status = 'paid';
        $booking->payment_method = 'razorpay';
        if ($booking->status === ResortBooking::PENDING) {
            $booking->status = ResortBooking::CONFIRMED;
        }
        $booking->save();

        $transfer = RazorpayTransfer::where('booking_id', $booking->id)->where('status', 'pending')->latest()->first();
        if ($transfer) {
            $transfer->status = 'processed';
            $transfer->processed_at = now();
            $transfer->save();
        }
    }

    private function processHotelBooking($receipt, $orderId, $paymentId, $amount)
    {
        if ($orderId) {
            $deposit = Deposit::where('btc_wallet', $orderId)->where('status', Status::PAYMENT_INITIATE)->first();
            if ($deposit) {
                $this->verifyAndProcessBookingDeposit($deposit, $paymentId);
                return;
            }
        }
        
        $deposit = Deposit::where('trx', $receipt)->where('status', Status::PAYMENT_INITIATE)->first();
        if ($deposit) {
            $this->verifyAndProcessBookingDeposit($deposit, $paymentId);
        }
    }
    
    private function verifyAndProcessBookingDeposit($deposit, $paymentId)
    {
        $booking = Booking::find($deposit->booking_id);
        if (!$booking) return;

        $deposit->detail = json_encode([
            'payment_id' => $paymentId,
            'verified_by' => 'webhook',
            'verified_at' => now(),
        ]);
        $deposit->status = Status::PAYMENT_SUCCESS;
        $deposit->save();

        $booking->save(); 
        $booking->createPaymentLog(
            $deposit->amount, 
            'BOOKING_PAYMENT_RECEIVED', 
            'Razorpay', 
            true, 
            $booking->owner_id
        );
    }

    private function processEventBooking($receipt, $paymentId, $amount)
    {
        $idParts = explode('_', $receipt);
        $bookingId = $idParts[1] ?? null;
        if (!$bookingId) return;

        if (!class_exists('\App\Models\EventBooking')) return;
        
        $booking = \App\Models\EventBooking::find($bookingId);
        if (!$booking || $booking->payment_status === 'paid') return;

        $booking->payment_status = 'paid';
        $booking->payment_method = 'razorpay';
        $booking->save();

        $transfer = RazorpayTransfer::where('booking_id', $booking->id)->where('status', 'pending')->latest()->first();
        if ($transfer) {
            $transfer->status = 'processed';
            $transfer->processed_at = now();
            $transfer->save();
        }
    }
    
    private function processOwnerFeature($receipt, $paymentId, $amount)
    {
        $idParts = explode('_', $receipt);
        $ownerId = $idParts[1] ?? null;
        if (!$ownerId) return;
        
        if (!class_exists('\App\Models\OwnerFeature')) return;
        
        $feature = \App\Models\OwnerFeature::where('owner_id', $ownerId)->where('status', 'pending')->latest()->first();
        if ($feature) {
            $feature->status = 'active';
            $feature->save();
        }
    }

    private function processDeposit($receipt, $paymentId, $amount)
    {
        $deposit = Deposit::where('trx', $receipt)->where('status', Status::PAYMENT_INITIATE)->first();
        
        if ($deposit) {
            $details = $deposit->detail ?? [];
            if (is_object($details)) {
                $details = (array) $details;
            } elseif (is_string($details)) {
                $details = json_decode($details, true) ?? [];
            }
            
            $details['payment_id'] = $paymentId;
            $details['verified_by'] = 'webhook';
            
            $deposit->detail = $details;
            $deposit->status = Status::PAYMENT_SUCCESS;
            $deposit->save();

            \App\Http\Controllers\Gateway\PaymentController::userDataUpdate($deposit);
        }
    }
}
