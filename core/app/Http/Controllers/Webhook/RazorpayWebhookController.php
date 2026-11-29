<?php

namespace App\Http\Controllers\Webhook;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\BarOrder;
use App\Models\Booking;
use App\Models\Deposit;
use App\Models\EventBooking;
use App\Models\OwnerFeature;
use App\Models\RazorpayPaymentOrder;
use App\Models\RazorpayWebhookEvent;
use App\Models\ResortBooking;
use App\Models\Restaurant\RestaurantOrder;
use App\Services\Payments\RazorpayVerificationService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RazorpayWebhookController extends Controller
{
    public function __construct(private readonly RazorpayVerificationService $verifier)
    {
    }

    public function handle(Request $request)
    {
        $payload   = $request->getContent();
        $signature = (string) $request->header('x-razorpay-signature', '');
        $secret    = (string) config('razorpay.webhook_secret', env('RAZORPAY_WEBHOOK_SECRET'));

        if ($secret === '') {
            Log::error('Razorpay Webhook: Secret not configured.');
            return response()->json(['status' => 'error', 'message' => 'Webhook secret not configured'], 500);
        }

        if (!$this->verifier->verifyWebhookHmac($payload, $signature, $secret)) {
            Log::warning('Razorpay Webhook Signature Verification Failed');
            return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 400);
        }

        $data = json_decode($payload, true);
        if (!is_array($data)) {
            return response()->json(['status' => 'error', 'message' => 'Invalid JSON payload'], 400);
        }

        $eventType   = (string) ($data['event'] ?? '');
        $payment     = $data['payload']['payment']['entity'] ?? [];
        $paymentId   = $payment['id'] ?? null;
        $orderId     = $payment['order_id'] ?? ($data['payload']['order']['entity']['id'] ?? null);
        $payloadHash = hash('sha256', $payload);

        $eventId = trim((string) $request->header('X-Razorpay-Event-Id', ''));
        if ($eventId === '') {
            $eventId = $eventType . ':' . ($paymentId ?? $orderId ?? $payloadHash);
        }

        // Durable database-level idempotency check
        try {
            $webhookEvent = RazorpayWebhookEvent::create([
                'event_id'     => $eventId,
                'event_type'   => $eventType,
                'payment_id'   => $paymentId,
                'order_id'     => $orderId,
                'payload_hash' => $payloadHash,
                'status'       => 'processing',
            ]);
        } catch (QueryException $e) {
            $existing = RazorpayWebhookEvent::where('event_id', $eventId)->first();
            if ($existing) {
                if (!hash_equals((string) $existing->payload_hash, $payloadHash)) {
                    return response()->json([
                        'status'  => 'error',
                        'message' => 'Conflicting duplicate webhook event payload.',
                    ], 409);
                }
                return response()->json([
                    'status'    => 'success',
                    'duplicate' => true,
                    'message'   => 'Event already processed',
                ]);
            }
            throw $e;
        }

        try {
            if ($eventType === 'payment.captured') {
                $this->processPaymentCaptured($data);
                $webhookEvent->status = 'processed';
            } elseif ($eventType === 'payment.failed') {
                $this->processPaymentFailed($data);
                $webhookEvent->status = 'processed';
            } elseif ($eventType === 'refund.processed') {
                $this->processRefundProcessed($data);
                $webhookEvent->status = 'processed';
            } else {
                $webhookEvent->status = 'ignored';
            }

            $webhookEvent->processed_at = now();
            $webhookEvent->save();

            return response()->json(['status' => 'success']);
        } catch (\Throwable $e) {
            $webhookEvent->status = 'failed';
            $webhookEvent->error_message = $e->getMessage();
            $webhookEvent->save();

            Log::error('Razorpay Webhook Processing Failed: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    private function processPaymentCaptured(array $data): void
    {
        $payment   = $data['payload']['payment']['entity'] ?? [];
        $order     = $data['payload']['order']['entity'] ?? [];
        $receipt   = (string) ($order['receipt'] ?? $payment['notes']['receipt'] ?? '');
        $paymentId = (string) ($payment['id'] ?? '');
        $orderId   = (string) ($payment['order_id'] ?? '');
        $currency  = strtoupper((string) ($payment['currency'] ?? 'INR'));
        $amount    = round(((int) ($payment['amount'] ?? 0)) / 100, 2);

        if ($paymentId === '' || $amount <= 0 || ($payment['status'] ?? 'captured') !== 'captured') {
            throw new \InvalidArgumentException('Invalid or uncaptured payment entity in webhook payload.');
        }

        DB::transaction(function () use ($receipt, $orderId, $paymentId, $amount, $currency) {
            // Prefer authoritative RazorpayPaymentOrder lookup when available
            if ($orderId !== '') {
                $rzpOrder = RazorpayPaymentOrder::where('razorpay_order_id', $orderId)->lockForUpdate()->first();
                if ($rzpOrder && class_exists($rzpOrder->payable_type)) {
                    $payable = ($rzpOrder->payable_type)::find($rzpOrder->payable_id);
                    if ($payable) {
                        $this->verifier->settleCapturedPayment($payable, $orderId, $paymentId, $amount, $currency);
                        return;
                    }
                }
            }

            if ($receipt === '') {
                return;
            }

            if (str_starts_with($receipt, 'restaurant_')) {
                $orderModel = RestaurantOrder::find($this->extractId($receipt));
                if ($orderModel) {
                    $this->verifier->settleCapturedPayment($orderModel, $orderId ?: $receipt, $paymentId, $amount, $currency);
                }
            } elseif (str_starts_with($receipt, 'bar_')) {
                $barOrder = BarOrder::find($this->extractId($receipt));
                if ($barOrder) {
                    $this->verifier->settleCapturedPayment($barOrder, $orderId ?: $receipt, $paymentId, $amount, $currency);
                }
            } elseif (str_starts_with($receipt, 'resort_')) {
                $resortBooking = ResortBooking::find($this->extractId($receipt));
                if ($resortBooking) {
                    $this->verifier->settleCapturedPayment($resortBooking, $orderId ?: $receipt, $paymentId, $amount, $currency);
                }
            } elseif (str_starts_with($receipt, 'booking_') || str_starts_with($receipt, 'b_')) {
                $this->processHotelBooking($receipt, $orderId, $paymentId, $amount, $currency);
            } elseif (str_starts_with($receipt, 'banquet_') || str_starts_with($receipt, 'eb_')) {
                if (class_exists(EventBooking::class)) {
                    $eventBooking = EventBooking::find($this->extractId($receipt));
                    if ($eventBooking) {
                        $this->verifier->settleCapturedPayment($eventBooking, $orderId ?: $receipt, $paymentId, $amount, $currency);
                    }
                }
            } elseif (str_starts_with($receipt, 'feature_')) {
                $this->processOwnerFeature($receipt);
            } else {
                $this->processDeposit($receipt, $paymentId, $amount);
            }
        });
    }

    private function processHotelBooking(string $receipt, string $orderId, string $paymentId, float $amount, string $currency): void
    {
        if ($orderId !== '') {
            $deposit = Deposit::where('btc_wallet', $orderId)->where('status', Status::PAYMENT_INITIATE)->lockForUpdate()->first();
            if ($deposit) {
                $this->verifyAndProcessBookingDeposit($deposit, $paymentId, $amount, $currency, $orderId);
                return;
            }
        }

        $deposit = Deposit::where('trx', $receipt)->where('status', Status::PAYMENT_INITIATE)->lockForUpdate()->first();
        if ($deposit) {
            $this->verifyAndProcessBookingDeposit($deposit, $paymentId, $amount, $currency, $orderId ?: $receipt);
            return;
        }

        // Direct b_{id}_{ts} receipt
        $bookingId = $this->extractId($receipt);
        if ($bookingId) {
            $booking = Booking::find($bookingId);
            if ($booking) {
                $this->verifier->settleCapturedPayment($booking, $orderId ?: $receipt, $paymentId, $amount, $currency);
            }
        }
    }

    private function verifyAndProcessBookingDeposit(Deposit $deposit, string $paymentId, float $amount, string $currency, string $orderId): void
    {
        $booking = Booking::find($deposit->booking_id);
        if (!$booking) {
            return;
        }

        if ($deposit->method_currency && strtoupper($deposit->method_currency) !== strtoupper($currency)) {
            throw new \InvalidArgumentException('Currency mismatch against deposit.');
        }

        $deposit->detail = json_encode([
            'payment_id'      => $paymentId,
            'captured_amount' => $amount,
            'verified_by'     => 'webhook',
            'verified_at'     => now(),
        ]);
        $deposit->status = Status::PAYMENT_SUCCESS;
        $deposit->save();

        $this->verifier->settleCapturedPayment($booking, $orderId, $paymentId, $amount, $currency);
    }

    private function processPaymentFailed(array $data): void
    {
        $payment = $data['payload']['payment']['entity'] ?? [];
        $orderId = (string) ($payment['order_id'] ?? '');
        if ($orderId === '') {
            return;
        }

        DB::transaction(function () use ($orderId, $payment) {
            $rzpOrder = RazorpayPaymentOrder::where('razorpay_order_id', $orderId)->lockForUpdate()->first();
            if ($rzpOrder && in_array($rzpOrder->status, [
                RazorpayPaymentOrder::STATUS_CREATED,
                RazorpayPaymentOrder::STATUS_PENDING,
                RazorpayPaymentOrder::STATUS_AUTHORIZED,
            ], true)) {
                $this->verifier->assertValidTransition($rzpOrder->status, RazorpayPaymentOrder::STATUS_FAILED);
                $rzpOrder->razorpay_payment_id = $payment['id'] ?? $rzpOrder->razorpay_payment_id;
                $rzpOrder->status = RazorpayPaymentOrder::STATUS_FAILED;
                $rzpOrder->save();
            }
        });
    }

    private function processRefundProcessed(array $data): void
    {
        $refund    = $data['payload']['refund']['entity'] ?? [];
        $paymentId = (string) ($refund['payment_id'] ?? '');
        if ($paymentId === '') {
            return;
        }

        DB::transaction(function () use ($paymentId) {
            $rzpOrder = RazorpayPaymentOrder::where('razorpay_payment_id', $paymentId)->lockForUpdate()->first();
            if ($rzpOrder && in_array($rzpOrder->status, [
                RazorpayPaymentOrder::STATUS_CAPTURED,
                RazorpayPaymentOrder::STATUS_PARTIALLY_PAID,
            ], true)) {
                $this->verifier->assertValidTransition($rzpOrder->status, RazorpayPaymentOrder::STATUS_REFUNDED);
                $rzpOrder->status = RazorpayPaymentOrder::STATUS_REFUNDED;
                $rzpOrder->save();
            }
        });
    }

    private function processOwnerFeature(string $receipt): void
    {
        $ownerId = $this->extractId($receipt);
        if (!$ownerId || !class_exists(OwnerFeature::class)) {
            return;
        }

        $feature = OwnerFeature::where('owner_id', $ownerId)->where('status', 'pending')->latest()->first();
        if ($feature) {
            $feature->status = 'active';
            $feature->save();
        }
    }

    private function processDeposit(string $receipt, string $paymentId, float $amount): void
    {
        $deposit = Deposit::where('trx', $receipt)->where('status', Status::PAYMENT_INITIATE)->lockForUpdate()->first();
        if (!$deposit) {
            return;
        }

        if ($amount + 0.01 < (float) $deposit->final_amount) {
            throw new \InvalidArgumentException('Captured deposit amount is less than expected final amount.');
        }

        $details = $deposit->detail ?? [];
        if (is_object($details)) {
            $details = (array) $details;
        } elseif (is_string($details)) {
            $details = json_decode($details, true) ?? [];
        }

        $details['payment_id']      = $paymentId;
        $details['captured_amount'] = $amount;
        $details['verified_by']     = 'webhook';

        $deposit->detail = $details;
        $deposit->status = Status::PAYMENT_SUCCESS;
        $deposit->save();

        \App\Http\Controllers\Gateway\PaymentController::userDataUpdate($deposit);
    }

    private function extractId(string $receipt): ?int
    {
        $parts = explode('_', $receipt);
        return isset($parts[1]) && is_numeric($parts[1]) ? (int) $parts[1] : null;
    }
}
