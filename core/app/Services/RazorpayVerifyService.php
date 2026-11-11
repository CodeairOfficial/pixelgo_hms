<?php

namespace App\Services;

use App\Models\PaymentLog;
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
}
