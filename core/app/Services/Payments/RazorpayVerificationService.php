<?php

namespace App\Services\Payments;

use App\Constants\Status;
use App\Models\BarOrder;
use App\Models\Booking;
use App\Models\EventBooking;
use App\Models\PaymentLog;
use App\Models\RazorpayPaymentOrder;
use App\Models\RazorpayTransfer;
use App\Models\ResortBooking;
use App\Models\Restaurant\RestaurantOrder;
use App\Models\Restaurant\RestaurantOrderPayment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use Razorpay\Api\Api as RazorpayApi;
use RuntimeException;

/**
 * Authoritative Razorpay verification, state machine, and idempotent settlement service.
 */
class RazorpayVerificationService
{
    private const ALLOWED_TRANSITIONS = [
        RazorpayPaymentOrder::STATUS_CREATED => [
            RazorpayPaymentOrder::STATUS_PENDING,
            RazorpayPaymentOrder::STATUS_AUTHORIZED,
            RazorpayPaymentOrder::STATUS_CAPTURED,
            RazorpayPaymentOrder::STATUS_PARTIALLY_PAID,
            RazorpayPaymentOrder::STATUS_FAILED,
            RazorpayPaymentOrder::STATUS_CANCELLED,
        ],
        RazorpayPaymentOrder::STATUS_PENDING => [
            RazorpayPaymentOrder::STATUS_AUTHORIZED,
            RazorpayPaymentOrder::STATUS_CAPTURED,
            RazorpayPaymentOrder::STATUS_PARTIALLY_PAID,
            RazorpayPaymentOrder::STATUS_FAILED,
            RazorpayPaymentOrder::STATUS_CANCELLED,
        ],
        RazorpayPaymentOrder::STATUS_AUTHORIZED => [
            RazorpayPaymentOrder::STATUS_CAPTURED,
            RazorpayPaymentOrder::STATUS_PARTIALLY_PAID,
            RazorpayPaymentOrder::STATUS_FAILED,
            RazorpayPaymentOrder::STATUS_CANCELLED,
        ],
        RazorpayPaymentOrder::STATUS_PARTIALLY_PAID => [
            RazorpayPaymentOrder::STATUS_CAPTURED,
            RazorpayPaymentOrder::STATUS_REFUNDED,
        ],
        RazorpayPaymentOrder::STATUS_CAPTURED => [
            RazorpayPaymentOrder::STATUS_REFUNDED,
        ],
        RazorpayPaymentOrder::STATUS_FAILED => [],
        RazorpayPaymentOrder::STATUS_REFUNDED => [],
        RazorpayPaymentOrder::STATUS_CANCELLED => [],
    ];

    /** @var callable|null */
    private $paymentFetcher = null;

    public function setPaymentFetcher(?callable $fetcher): void
    {
        $this->paymentFetcher = $fetcher;
    }

    public function verifyCheckoutSignature(string $orderId, string $paymentId, string $signature, ?string $secret = null): bool
    {
        $secret = $secret ?? (string) config('razorpay.secret', env('RAZORPAY_SECRET'));
        if ($secret === '' || $orderId === '' || $paymentId === '' || $signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $orderId . '|' . $paymentId, $secret);
        return hash_equals($expected, $signature);
    }

    public function verifyWebhookHmac(string $payload, string $signature, ?string $secret = null): bool
    {
        $secret = $secret ?? (string) config('razorpay.webhook_secret', env('RAZORPAY_WEBHOOK_SECRET'));
        if ($secret === '' || $signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $payload, $secret);
        return hash_equals($expected, $signature);
    }

    public function assertValidTransition(string $from, string $to): void
    {
        if ($from === $to) {
            return;
        }

        $allowed = self::ALLOWED_TRANSITIONS[$from] ?? [];
        if (!in_array($to, $allowed, true)) {
            throw new InvalidArgumentException("Invalid payment state transition from {$from} to {$to}.");
        }
    }

    /**
     * Fetch payment details from Razorpay API (or injected test fetcher) and
     * validate order association, currency, and captured status.
     *
     * @return array{payment_id:string,order_id:string,status:string,currency:string,captured_amount:float}
     */
    public function fetchAndValidatePayment(
        string $orderId,
        string $paymentId,
        string $expectedCurrency = 'INR',
        ?array $inlinePaymentEntity = null
    ): array {
        if ($inlinePaymentEntity !== null) {
            $payment = $inlinePaymentEntity;
        } elseif ($this->paymentFetcher !== null) {
            $payment = ($this->paymentFetcher)($paymentId);
        } else {
            $key    = (string) config('razorpay.key', env('RAZORPAY_KEY'));
            $secret = (string) config('razorpay.secret', env('RAZORPAY_SECRET'));
            if ($key === '' || $secret === '') {
                throw new RuntimeException('Razorpay credentials are not configured.');
            }
            $api = new RazorpayApi($key, $secret);
            $entity = $api->payment->fetch($paymentId);
            $payment = is_array($entity) ? $entity : $entity->toArray();
        }

        if (($payment['order_id'] ?? '') !== $orderId) {
            throw new InvalidArgumentException('Payment does not belong to the specified Razorpay order.');
        }

        if (strtoupper((string) ($payment['currency'] ?? '')) !== strtoupper($expectedCurrency)) {
            throw new InvalidArgumentException('Payment currency mismatch.');
        }

        if (($payment['status'] ?? '') !== 'captured') {
            throw new InvalidArgumentException('Payment is not captured.');
        }

        $amountPaise = (int) ($payment['amount'] ?? 0);
        if ($amountPaise <= 0) {
            throw new InvalidArgumentException('Captured payment amount must be positive.');
        }

        return [
            'payment_id'      => (string) ($payment['id'] ?? $paymentId),
            'order_id'        => (string) $payment['order_id'],
            'status'          => (string) $payment['status'],
            'currency'        => strtoupper((string) $payment['currency']),
            'captured_amount' => round($amountPaise / 100, 2),
        ];
    }

    /**
     * Settle a verified captured payment atomically and idempotently.
     *
     * @return array{already_settled:bool,captured_amount:float,payment_status:string}
     */
    public function settleCapturedPayment(
        Model $payable,
        string $orderId,
        string $paymentId,
        float $capturedAmount,
        string $currency = 'INR',
        ?int $actorId = null
    ): array {
        return DB::transaction(function () use ($payable, $orderId, $paymentId, $capturedAmount, $currency, $actorId) {
            // Lock payment order row if one exists
            $rzpOrder = RazorpayPaymentOrder::where('razorpay_order_id', $orderId)->lockForUpdate()->first();
            if ($rzpOrder) {
                if ((int) $rzpOrder->payable_id !== (int) $payable->getKey() || $rzpOrder->payable_type !== get_class($payable)) {
                    throw new InvalidArgumentException('Order does not match the target booking or order.');
                }
                if (strtoupper($rzpOrder->currency) !== strtoupper($currency)) {
                    throw new InvalidArgumentException('Currency mismatch against initiated order.');
                }
                if ($rzpOrder->razorpay_payment_id === $paymentId && in_array($rzpOrder->status, [
                    RazorpayPaymentOrder::STATUS_CAPTURED,
                    RazorpayPaymentOrder::STATUS_PARTIALLY_PAID,
                ], true)) {
                    return [
                        'already_settled' => true,
                        'captured_amount' => (float) $rzpOrder->captured_amount,
                        'payment_status'  => $rzpOrder->status,
                    ];
                }
                $this->assertValidTransition($rzpOrder->status, RazorpayPaymentOrder::STATUS_CAPTURED);
            }

            // Lock the target payable model
            $locked = $payable->newQuery()->whereKey($payable->getKey())->lockForUpdate()->firstOrFail();

            if ($locked instanceof Booking) {
                return $this->settleHotelBooking($locked, $rzpOrder, $paymentId, $capturedAmount);
            }
            if ($locked instanceof ResortBooking) {
                return $this->settleResortBooking($locked, $rzpOrder, $paymentId, $capturedAmount, $actorId);
            }
            if ($locked instanceof RestaurantOrder) {
                return $this->settleRestaurantOrder($locked, $rzpOrder, $paymentId, $capturedAmount);
            }
            if ($locked instanceof BarOrder) {
                return $this->settleBarOrder($locked, $rzpOrder, $paymentId, $capturedAmount);
            }
            if ($locked instanceof EventBooking) {
                return $this->settleEventBooking($locked, $rzpOrder, $paymentId, $capturedAmount);
            }

            throw new InvalidArgumentException('Unsupported payable entity type.');
        });
    }

    private function settleHotelBooking(Booking $booking, ?RazorpayPaymentOrder $rzpOrder, string $paymentId, float $capturedAmount): array
    {
        if ((int) $booking->status === Status::BOOKING_CANCELED) {
            throw new InvalidArgumentException('Cannot settle payment for a cancelled booking.');
        }

        if (!empty($booking->expires_at) && $booking->expires_at->isPast() && (int) $booking->status === Status::BOOKING_INITIATE) {
            throw new InvalidArgumentException('Booking hold has expired; inventory must be reacquired before payment.');
        }

        $existingLog = PaymentLog::where('booking_id', $booking->id)
            ->where('transaction_id', $paymentId)
            ->where('status', 'completed')
            ->first();

        if ($existingLog) {
            return [
                'already_settled' => true,
                'captured_amount' => (float) $existingLog->amount,
                'payment_status'  => 'captured',
            ];
        }

        $due = round((float) $booking->total_amount - (float) $booking->paid_amount, 2);
        if ($capturedAmount > $due + 0.01) {
            throw new InvalidArgumentException("Captured amount ({$capturedAmount}) exceeds remaining due ({$due}).");
        }

        $log = new PaymentLog();
        $log->booking_id     = $booking->id;
        $log->owner_id       = $booking->owner_id;
        $log->amount         = $capturedAmount;
        $log->type           = 'RECEIVED';
        $log->gateway_name   = 'razorpay';
        $log->transaction_id = $paymentId;
        $log->status         = 'completed';
        $log->save();

        $booking->paid_amount = round((float) $booking->paid_amount + $capturedAmount, 2);
        if ((int) $booking->status === Status::BOOKING_INITIATE && $booking->paid_amount > 0) {
            $booking->status = Status::BOOKING_ACTIVE;
        }
        $booking->save();

        $this->markOrderAndTransfer($rzpOrder, $booking->id, $log->id, $paymentId, $capturedAmount, (float) $booking->total_amount <= (float) $booking->paid_amount);

        DB::afterCommit(function () use ($booking) {
            try {
                app(\App\Services\EInvoice\EInvoiceService::class)->generateForBooking($booking->id);
            } catch (\Throwable $e) {
                Log::warning('E-invoice generation skipped after Razorpay settlement: ' . $e->getMessage());
            }
        });

        return [
            'already_settled' => false,
            'captured_amount' => $capturedAmount,
            'payment_status'  => ((float) $booking->paid_amount >= (float) $booking->total_amount) ? 'paid' : 'partial',
        ];
    }

    private function settleResortBooking(ResortBooking $booking, ?RazorpayPaymentOrder $rzpOrder, string $paymentId, float $capturedAmount, ?int $actorId): array
    {
        if ($booking->status === ResortBooking::CANCELLED) {
            throw new InvalidArgumentException('Cannot settle payment for a cancelled resort booking.');
        }

        $due = round((float) $booking->total_amount - (float) $booking->paid_amount, 2);
        if ($due <= 0) {
            return [
                'already_settled' => true,
                'captured_amount' => 0.0,
                'payment_status'  => 'paid',
            ];
        }

        if ($capturedAmount > $due + 0.01) {
            throw new InvalidArgumentException("Captured amount ({$capturedAmount}) exceeds remaining resort due ({$due}).");
        }

        $newPaid = round((float) $booking->paid_amount + $capturedAmount, 2);
        $isFullyPaid = $newPaid >= round((float) $booking->total_amount, 2);

        $booking->paid_amount    = $newPaid;
        $booking->payment_status = $isFullyPaid ? 'paid' : 'partial';
        $booking->payment_method = 'razorpay';
        if ($booking->status === ResortBooking::PENDING && $capturedAmount > 0) {
            $booking->status = ResortBooking::CONFIRMED;
            if ($actorId) {
                $booking->confirmed_by = $actorId;
            }
        }
        $booking->save();

        $this->markOrderAndTransfer($rzpOrder, $booking->id, 0, $paymentId, $capturedAmount, $isFullyPaid);

        return [
            'already_settled' => false,
            'captured_amount' => $capturedAmount,
            'payment_status'  => $booking->payment_status,
        ];
    }

    private function settleRestaurantOrder(RestaurantOrder $order, ?RazorpayPaymentOrder $rzpOrder, string $paymentId, float $capturedAmount): array
    {
        $existing = RestaurantOrderPayment::where('reference', $paymentId)->first();
        if ($existing) {
            return [
                'already_settled' => true,
                'captured_amount' => (float) $existing->amount,
                'payment_status'  => $order->status,
            ];
        }

        $due = round((float) $order->grand_total - (float) $order->paid_amount, 2);
        if ($due <= 0) {
            return [
                'already_settled' => true,
                'captured_amount' => 0.0,
                'payment_status'  => 'paid',
            ];
        }

        if ($capturedAmount > $due + 0.01) {
            throw new InvalidArgumentException("Captured amount ({$capturedAmount}) exceeds remaining restaurant due ({$due}).");
        }

        RestaurantOrderPayment::create([
            'vendor_id' => $order->vendor_id ?? $order->owner_id,
            'order_id'  => $order->id,
            'method'    => 'razorpay',
            'amount'    => $capturedAmount,
            'reference' => $paymentId,
        ]);

        $newPaid = round((float) $order->paid_amount + $capturedAmount, 2);
        $isFullyPaid = $newPaid >= round((float) $order->grand_total, 2);

        $order->paid_amount = $newPaid;
        if ($isFullyPaid) {
            $order->status  = 'paid';
            $order->paid_at = now();
        } else {
            $order->status = 'partial';
        }
        $order->save();

        $this->markOrderAndTransfer($rzpOrder, $order->id, 0, $paymentId, $capturedAmount, $isFullyPaid);

        return [
            'already_settled' => false,
            'captured_amount' => $capturedAmount,
            'payment_status'  => $order->status,
        ];
    }

    private function settleBarOrder(BarOrder $order, ?RazorpayPaymentOrder $rzpOrder, string $paymentId, float $capturedAmount): array
    {
        $due = round((float) $order->total_amount - (float) ($order->paid_amount ?? 0), 2);
        if ($due <= 0 && $order->payment_status === 'paid') {
            return [
                'already_settled' => true,
                'captured_amount' => 0.0,
                'payment_status'  => 'paid',
            ];
        }

        if ($capturedAmount > $due + 0.01) {
            throw new InvalidArgumentException("Captured amount ({$capturedAmount}) exceeds remaining bar order due ({$due}).");
        }

        $newPaid = round((float) ($order->paid_amount ?? 0) + $capturedAmount, 2);
        $isFullyPaid = $newPaid >= round((float) $order->total_amount, 2);

        $order->paid_amount    = $newPaid;
        $order->payment_status = $isFullyPaid ? 'paid' : 'partial';
        $order->payment_method = 'razorpay';
        $order->save();

        $this->markOrderAndTransfer($rzpOrder, $order->id, 0, $paymentId, $capturedAmount, $isFullyPaid);

        return [
            'already_settled' => false,
            'captured_amount' => $capturedAmount,
            'payment_status'  => $order->payment_status,
        ];
    }

    private function settleEventBooking(EventBooking $booking, ?RazorpayPaymentOrder $rzpOrder, string $paymentId, float $capturedAmount): array
    {
        $total = (float) ($booking->total_amount ?? 0);
        $alreadyPaid = (float) ($booking->paid_amount ?? 0);
        $due = round($total - $alreadyPaid, 2);

        if ($due <= 0 && $booking->payment_status === 'paid') {
            return [
                'already_settled' => true,
                'captured_amount' => 0.0,
                'payment_status'  => 'paid',
            ];
        }

        if ($total > 0 && $capturedAmount > $due + 0.01) {
            throw new InvalidArgumentException("Captured amount ({$capturedAmount}) exceeds remaining event due ({$due}).");
        }

        $newPaid = round($alreadyPaid + $capturedAmount, 2);
        $isFullyPaid = $total <= 0 || $newPaid >= round($total, 2);

        if (isset($booking->paid_amount) || \Illuminate\Support\Facades\Schema::hasColumn('event_bookings', 'paid_amount')) {
            $booking->paid_amount = $newPaid;
        }
        $booking->payment_status = $isFullyPaid ? 'paid' : 'partial';
        $booking->payment_method = 'razorpay';
        $booking->save();

        $this->markOrderAndTransfer($rzpOrder, $booking->id, 0, $paymentId, $capturedAmount, $isFullyPaid);

        return [
            'already_settled' => false,
            'captured_amount' => $capturedAmount,
            'payment_status'  => $booking->payment_status,
        ];
    }

    private function markOrderAndTransfer(
        ?RazorpayPaymentOrder $rzpOrder,
        int $bookingId,
        int $paymentLogId,
        string $paymentId,
        float $capturedAmount,
        bool $isFullyPaid
    ): void {
        if ($rzpOrder) {
            $rzpOrder->razorpay_payment_id = $paymentId;
            $rzpOrder->captured_amount     = round((float) $rzpOrder->captured_amount + $capturedAmount, 2);
            $rzpOrder->status              = $isFullyPaid
                ? RazorpayPaymentOrder::STATUS_CAPTURED
                : RazorpayPaymentOrder::STATUS_PARTIALLY_PAID;
            $rzpOrder->save();
        }

        $transfer = RazorpayTransfer::where('booking_id', $bookingId)
            ->where('status', 'pending')
            ->latest()
            ->first();
        if ($transfer) {
            if ($paymentLogId > 0) {
                $transfer->payment_log_id = $paymentLogId;
            }
            $transfer->status       = 'processed';
            $transfer->processed_at = now();
            $transfer->save();
        }
    }
}
