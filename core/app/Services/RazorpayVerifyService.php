<?php

namespace App\Services;

use App\Constants\Status;
use App\Models\Booking;
use App\Models\Deposit;
use App\Models\PaymentLog;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api as RazorpayApi;

/**
 * One place for every Razorpay payment-confirmation decision (Stage 1
 * Group 2: FA-061/X1 unbound order, FA-062/X2 no payment fetch, X3
 * idempotency, FA-046/PAY-08 and FA-120/PAY-12 missing signature checks).
 *
 * Rule: a verify endpoint must never trust a client-supplied amount, order
 * id, or transaction id. It calls confirmPayment(), which verifies the
 * checkout signature, fetches the payment AND the order from Razorpay, and
 * only then returns the confirmed amount. The caller credits exactly that
 * amount and nothing else.
 *
 * Binding: the Razorpay order's receipt is set server-side at order
 * creation (it embeds the local entity id, e.g. "b_12_..." for booking 12).
 * confirmPayment() requires the fetched order's receipt to start with one
 * of the caller-supplied prefixes, so an order minted for another booking
 * (or for no booking, e.g. the public create-order endpoint's "rcpt_..."
 * orders) can never settle this booking. Where a column already exists
 * (resort_bookings.razorpay_order_id, Deposit.btc_wallet) the caller also
 * requires the presented order id to equal the stored one.
 */
class RazorpayVerifyException extends \RuntimeException {}

/** The requested payment/order does not exist in this Razorpay account. */
class RazorpayNotFoundException extends RazorpayVerifyException {}

class RazorpayVerifyService
{
    public function api(?string $key = null, ?string $secret = null): RazorpayApi
    {
        $key = trim((string) ($key ?? config('razorpay.key') ?: env('RAZORPAY_KEY', '')));
        $secret = trim((string) ($secret ?? config('razorpay.secret') ?: env('RAZORPAY_SECRET', '')));
        if ($key === '' || $secret === '') {
            throw new RazorpayVerifyException('Razorpay is not configured.');
        }
        return new RazorpayApi($key, $secret);
    }

    /**
     * Verify the checkout signature for (order, payment). Throws on failure.
     */
    public function verifySignature(string $orderId, string $paymentId, string $signature, ?RazorpayApi $api = null): void
    {
        try {
            ($api ?? $this->api())->utility->verifyPaymentSignature([
                'razorpay_order_id' => $orderId,
                'razorpay_payment_id' => $paymentId,
                'razorpay_signature' => $signature,
            ]);
        } catch (RazorpayVerifyException $e) {
            throw $e;
        } catch (\Throwable $e) {
            throw new RazorpayVerifyException('Signature verification failed.');
        }
    }

    /**
     * Fetch one payment from Razorpay. Returns the payment array (amount in
     * paise, status, order_id). Throws RazorpayNotFoundException when the
     * payment does not exist in this account, RazorpayVerifyException for
     * any other fetch failure.
     */
    public function fetchPayment(string $paymentId, ?RazorpayApi $api = null): array
    {
        try {
            return ($api ?? $this->api())->payment->fetch($paymentId)->toArray();
        } catch (\Throwable $e) {
            throw $this->wrapFetchError($e, 'payment');
        }
    }

    /** Fetch one order from Razorpay. Returns the order array. */
    public function fetchOrder(string $orderId, ?RazorpayApi $api = null): array
    {
        try {
            return ($api ?? $this->api())->order->fetch($orderId)->toArray();
        } catch (\Throwable $e) {
            throw $this->wrapFetchError($e, 'order');
        }
    }

    /**
     * A 404 from Razorpay means "no such payment/order in this account" —
     * a distinct outcome from an auth/network failure, so callers that
     * must decide between "ignore" and "retry" can tell them apart.
     * Razorpay also answers a fetch of an unknown id with 400 "The id
     * provided does not exist" — that is the same outcome, not a retryable
     * failure, so it maps to not-found as well.
     */
    protected function wrapFetchError(\Throwable $e, string $what): RazorpayVerifyException
    {
        if ($e instanceof RazorpayVerifyException) {
            return $e;
        }
        if (method_exists($e, 'getHttpStatusCode') && $e->getHttpStatusCode() === 404) {
            return new RazorpayNotFoundException("No such {$what} in this Razorpay account.");
        }
        if (method_exists($e, 'getHttpStatusCode') && $e->getHttpStatusCode() === 400
            && str_contains((string) $e->getMessage(), 'does not exist')) {
            return new RazorpayNotFoundException("No such {$what} in this Razorpay account.");
        }
        return new RazorpayVerifyException("Could not fetch the {$what} from Razorpay.");
    }

    /**
     * Full confirmation for a checkout verify. Throws RazorpayVerifyException
     * with a safe message on any failure; nothing is credited then.
     *
     * @param int   $maxAmountPaise   most that may be credited (remaining due, paise)
     * @param array $receiptPrefixes  the fetched order's receipt must start with one of these
     * @param int|null $exactAmountPaise when set, the payment must equal this exactly (fixed-price flows)
     *
     * @return array{payment_id:string, order_id:string, amount_paise:int, amount:float}
     */
    public function confirmPayment(
        string $orderId,
        string $paymentId,
        string $signature,
        int $maxAmountPaise,
        array $receiptPrefixes,
        ?int $exactAmountPaise = null,
        ?RazorpayApi $api = null,
    ): array {
        $api ??= $this->api();

        $this->verifySignature($orderId, $paymentId, $signature, $api);

        $payment = $this->fetchPayment($paymentId, $api);
        if (($payment['status'] ?? null) !== 'captured') {
            throw new RazorpayVerifyException('Payment is not captured.');
        }
        if (($payment['order_id'] ?? null) !== $orderId) {
            throw new RazorpayVerifyException('Payment does not belong to this order.');
        }
        $amountPaise = (int) ($payment['amount'] ?? 0);
        if ($amountPaise <= 0) {
            throw new RazorpayVerifyException('Payment amount is zero.');
        }
        if ($exactAmountPaise !== null && $amountPaise !== $exactAmountPaise) {
            throw new RazorpayVerifyException('Payment amount does not match the amount due.');
        }
        if ($amountPaise > $maxAmountPaise) {
            throw new RazorpayVerifyException('Payment amount exceeds the amount due.');
        }

        $order = $this->fetchOrder($orderId, $api);
        if ((int) ($order['amount'] ?? -1) !== $amountPaise) {
            throw new RazorpayVerifyException('Payment amount does not match the order amount.');
        }
        $receipt = (string) ($order['receipt'] ?? '');
        foreach ($receiptPrefixes as $prefix) {
            if ($prefix !== '' && str_starts_with($receipt, $prefix)) {
                return [
                    'payment_id' => $paymentId,
                    'order_id' => $orderId,
                    'amount_paise' => $amountPaise,
                    'amount' => $amountPaise / 100,
                ];
            }
        }
        throw new RazorpayVerifyException('Order does not belong to this booking.');
    }

    /**
     * X3 idempotency: has this Razorpay payment id already been credited as
     * a completed razorpay PaymentLog anywhere in the system?
     */
    public function alreadyCredited(string $paymentId): bool
    {
        return PaymentLog::where('transaction_id', $paymentId)
            ->where('gateway_name', 'razorpay')
            ->where('status', 'completed')
            ->exists();
    }

    /**
     * Verify a Razorpay webhook signature (HMAC-SHA256 over the raw payload,
     * constant-time compare). Pure function of ($payload, $signature,
     * $secret): it does not need the platform API keys, only the webhook
     * secret configured for that gateway. Throws on failure.
     */
    public function verifyWebhookSignature(string $payload, string $signature, string $secret): void
    {
        if ($secret === '' || $signature === '') {
            throw new RazorpayVerifyException('Webhook signature verification failed.');
        }
        $expected = hash_hmac('sha256', $payload, $secret);
        if (!hash_equals($expected, $signature)) {
            throw new RazorpayVerifyException('Webhook signature verification failed.');
        }
    }

    /**
     * Group 3 (FA-060): create a Razorpay refund for a captured payment.
     * $amountPaise is paise; omit it for a full refund. Returns the refund
     * array. Throws RazorpayVerifyException on any failure. This method
     * records nothing itself: callers must confirm the refund (fetchRefund)
     * and record it (recordConfirmedRefund) before marking anything
     * refunded.
     */
    public function createRefund(string $paymentId, ?int $amountPaise = null, ?RazorpayApi $api = null): array
    {
        try {
            $params = $amountPaise !== null ? ['amount' => $amountPaise] : [];
            return ($api ?? $this->api())->payment->fetch($paymentId)->refund($params)->toArray();
        } catch (\Throwable $e) {
            Log::warning('Razorpay refund failed', ['payment_id' => $paymentId, 'error' => $e->getMessage()]);
            throw $this->wrapRefundError($e);
        }
    }

    /**
     * Group 5 double-refund hardening: list the refunds Razorpay already
     * has for this payment. Returns the items array (each: id, amount in
     * paise, status). Throws RazorpayVerifyException on any failure —
     * callers must not create a refund blindly when this read fails, or
     * a retry could double-refund.
     */
    public function listRefunds(string $paymentId, ?RazorpayApi $api = null): array
    {
        try {
            $all = ($api ?? $this->api())->payment->fetch($paymentId)->refunds()->toArray();
            return is_array($all['items'] ?? null) ? $all['items'] : [];
        } catch (\Throwable $e) {
            Log::warning('Razorpay refund list failed', ['payment_id' => $paymentId, 'error' => $e->getMessage()]);
            throw $this->wrapRefundError($e);
        }
    }

    /** Fetch one refund back from Razorpay (the confirmation read). */
    public function fetchRefund(string $paymentId, string $refundId, ?RazorpayApi $api = null): array
    {
        try {
            return ($api ?? $this->api())->payment->fetch($paymentId)->fetchRefund($refundId)->toArray();
        } catch (\Throwable $e) {
            Log::warning('Razorpay refund fetch failed', ['payment_id' => $paymentId, 'refund_id' => $refundId, 'error' => $e->getMessage()]);
            throw new RazorpayVerifyException('Refund was not confirmed by Razorpay.');
        }
    }

    protected function wrapRefundError(\Throwable $e): RazorpayVerifyException
    {
        if ($e instanceof RazorpayVerifyException) {
            return $e;
        }
        if (method_exists($e, 'getHttpStatusCode') && $e->getHttpStatusCode() === 404) {
            return new RazorpayNotFoundException('No such payment in this Razorpay account.');
        }
        if (method_exists($e, 'getHttpStatusCode') && $e->getHttpStatusCode() === 400
            && str_contains((string) $e->getMessage(), 'does not exist')) {
            return new RazorpayNotFoundException('No such payment in this Razorpay account.');
        }
        return new RazorpayVerifyException('Could not create the refund in Razorpay.');
    }

    /** Deposit detail is cast to object; normalise it to an array for updates. */
    protected function depositDetailArray(Deposit $deposit): array
    {
        $detail = $deposit->detail;
        if (is_array($detail)) {
            return $detail;
        }
        if (is_object($detail)) {
            return json_decode(json_encode($detail), true) ?? [];
        }
        if (is_string($detail)) {
            return json_decode($detail, true) ?? [];
        }
        return [];
    }

    /**
     * Record a refund Razorpay already confirmed (webhook path, and the
     * tail of refundBookingDeposit). Idempotent: a refund id already in
     * the deposit detail is a no-op. The deposit flips to PAYMENT_REFUNDED
     * only once the cumulative refunded amount covers what was paid.
     * Returns true when a new refund was recorded.
     */
    public function recordConfirmedRefund(Deposit $deposit, string $refundId, float $amount, string $status = 'processed'): bool
    {
        $detail = $this->depositDetailArray($deposit);
        foreach ((array) ($detail['refunds'] ?? []) as $r) {
            if ((string) ($r['id'] ?? '') === $refundId) {
                return false;
            }
        }
        $already = 0.0;
        foreach ((array) ($detail['refunds'] ?? []) as $r) {
            $already += (float) ($r['amount'] ?? 0);
        }
        $detail['refunds'][] = [
            'id' => $refundId,
            'amount' => $amount,
            'at' => now()->toDateTimeString(),
            'status' => $status,
        ];
        if ($already + $amount >= (float) $deposit->amount - 0.009) {
            $deposit->status = Status::PAYMENT_REFUNDED;
            $detail['refund_id'] = $refundId;
            $detail['refunded_at'] = now()->toDateTimeString();
        }
        $deposit->detail = $detail;
        $deposit->save();

        $booking = $deposit->booking_id ? Booking::find($deposit->booking_id) : null;
        if ($booking) {
            $booking->createPaymentLog($amount, 'BOOKING_PAYMENT_RETURNED', 'Razorpay', true, $booking->owner_id);
        }
        return true;
    }

    /**
     * Group 3 (FA-060): refund a booking's paid Razorpay deposit, once.
     *
     * Rule: nothing is marked refunded until Razorpay confirms the refund.
     * The refund is created, then fetched back from Razorpay; only a refund
     * Razorpay reports as processed/pending is recorded. Any Razorpay
     * failure throws RazorpayVerifyException and nothing is marked, so the
     * caller must leave the booking untouched and let the guest/owner retry.
     * Returns null when there is nothing refundable (no successful Razorpay
     * deposit, no stored payment id, or nothing left to refund). $amount is
     * the rupees to refund; null refunds everything still refundable.
     */
    public function refundBookingDeposit(Booking $booking, ?float $amount = null, ?RazorpayApi $api = null): ?array
    {
        $deposit = Deposit::where('booking_id', $booking->id)
            ->where('status', Status::PAYMENT_SUCCESS)
            ->latest()->first();
        if (!$deposit) {
            return null;
        }
        $detail = $this->depositDetailArray($deposit);
        $paymentId = (string) ($detail['payment_id'] ?? '');
        if ($paymentId === '') {
            return null;
        }
        $already = 0.0;
        foreach ((array) ($detail['refunds'] ?? []) as $r) {
            $already += (float) ($r['amount'] ?? 0);
        }
        $remaining = (float) $deposit->amount - $already;
        if ($remaining <= 0) {
            return null;
        }
        $refundAmount = $amount === null ? $remaining : min((float) $amount, $remaining);
        if ($refundAmount <= 0) {
            return null;
        }

        $api ??= $this->api();

        // Group 5 double-refund hardening: a refund created on an earlier
        // attempt may already exist at Razorpay even though our
        // confirmation fetch failed transiently (Group 3 G9 B4: the refund
        // was created, then the fetch hit cURL 52). Ask Razorpay first.
        // An existing processed/pending refund is recorded, never
        // re-created; a partial one only tops up the remainder. The list
        // call failing means we do not know what exists, so we throw
        // rather than create blindly.
        $latest = null;
        $newlyRecorded = 0.0;
        $newlyRecordedRefund = null;
        foreach ($this->listRefunds($paymentId, $api) as $r) {
            if (($r['id'] ?? '') === '' || !in_array($r['status'] ?? '', ['processed', 'pending'], true)) {
                continue;
            }
            if ($this->recordConfirmedRefund($deposit, (string) $r['id'], (float) (($r['amount'] ?? 0) / 100), (string) $r['status'])) {
                $newlyRecorded += (float) (($r['amount'] ?? 0) / 100);
                $newlyRecordedRefund = $r;
            }
            $latest = $r;
        }
        // Group 3 double-refund hardening (partial-amount retry): the
        // remaining-amount cap below stops a second FULL refund, but an
        // explicit-$amount retry would still top the deposit up to its
        // full amount — refunding the cancellation fee the hotel keeps
        // (proven by test: Rs 900 asked, Rs 1000 out). The caller
        // recomputes the identical $amount on retry because the booking
        // was left untouched, so refunds this call just learned about
        // that already cover the requested amount ARE this operation's
        // refund: return the newest one, create nothing.
        // shortcut: interleaved different-amount cancels after a failed
        // confirmation still rely on the remaining-amount cap below, not
        // on this guard (they ask for a different amount, so the equality
        // check does not fire).
        if ($amount !== null && $newlyRecordedRefund !== null
            && abs($newlyRecorded - (float) $amount) <= 0.009) {
            return $newlyRecordedRefund;
        }
        if ($latest !== null) {
            $detail = $this->depositDetailArray($deposit);
            $already = 0.0;
            foreach ((array) ($detail['refunds'] ?? []) as $r) {
                $already += (float) ($r['amount'] ?? 0);
            }
            $refundAmount = min($refundAmount, (float) $deposit->amount - $already);
            if ($refundAmount <= 0) {
                return $latest;
            }
        }

        $refund = $this->createRefund($paymentId, (int) round($refundAmount * 100), $api);
        $confirmed = $this->fetchRefund($paymentId, (string) ($refund['id'] ?? ''), $api);
        if (!in_array($confirmed['status'] ?? '', ['processed', 'pending'], true)) {
            throw new RazorpayVerifyException('Refund was not confirmed by Razorpay.');
        }
        $this->recordConfirmedRefund($deposit, (string) $refund['id'], $refundAmount, (string) $confirmed['status']);
        return $refund;
    }
}
