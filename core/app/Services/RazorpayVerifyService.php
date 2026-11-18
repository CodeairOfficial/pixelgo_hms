<?php

namespace App\Services;

use App\Constants\Status;
use App\Models\AdminNotification;
use App\Models\Booking;
use App\Models\BusinessOutlet;
use App\Models\CommissionOverride;
use App\Models\Deposit;
use App\Models\FranchiseAgreement;
use App\Models\Owner;
use App\Models\PaymentLog;
use App\Models\RazorpayTransfer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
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
    public function recordConfirmedRefund(Deposit $deposit, string $refundId, float $amount, string $status = 'processed', ?RazorpayApi $api = null): bool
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

        // Group 3 & Issue 7: Reverse associated Razorpay Route transfers if present
        if ($deposit->booking_id) {
            $transfers = RazorpayTransfer::where('booking_id', $deposit->booking_id)
                ->whereIn('status', ['pending', 'processed', 'manual_review'])
                ->get();

            foreach ($transfers as $trf) {
                if (!$trf->transfer_id) {
                    // Nothing was ever executed at Razorpay for this row,
                    // so there is nothing to reverse. Leave the status
                    // alone: marking it reversed would be a lie.
                    continue;
                }
                $reversed = false;
                try {
                    $api ??= $this->api();
                    $trfObj = $api->transfer->fetch($trf->transfer_id);
                    $reversePaise = (int) round(min($amount, (float) $trf->amount) * 100);
                    if ($reversePaise > 0) {
                        $trfObj->reverse(['amount' => $reversePaise]);
                    }
                    $reversed = true;
                } catch (\Throwable $e) {
                    // Phase 1 defect fix: a failed reverse used to be
                    // only logged while the row was still marked
                    // reversed, so the vendor share could sit in the old
                    // linked account while the row claimed it was back.
                    // Keep it visibly failed and queue manual review.
                    Log::error('Razorpay Route transfer reversal FAILED: ' . $e->getMessage(), [
                        'transfer_id' => $trf->transfer_id,
                        'booking_id' => $deposit->booking_id,
                    ]);
                    $trf->status = 'reversal_failed';
                    $trf->save();
                    try {
                        $note = new AdminNotification();
                        $note->owner_id = $trf->owner_id ?? 0;
                        $note->title = 'Manual review: Razorpay transfer reversal failed for transfer ' . $trf->transfer_id
                            . ' (booking #' . $deposit->booking_id . ', Rs ' . number_format((float) $trf->amount, 2)
                            . '). The vendor share may still be in the linked account.';
                        $note->save();
                    } catch (\Throwable $notifyError) {
                        Log::warning('Could not queue transfer-reversal manual-review notification: ' . $notifyError->getMessage());
                    }
                }
                if ($reversed) {
                    $trf->status = 'reversed';
                    $trf->save();
                }
            }
        }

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
            // Phase 5: native-app Razorpay payments (razorpayInit /
            // razorpayVerify) never create a Deposit — they write a
            // PaymentLog. A booking paid through the vendor's OWN
            // gateway refunds against the vendor keys, resolved from
            // that log. Platform native-path bookings still return
            // null here (pre-existing gap, out of scope for Phase 5).
            return app(VendorGatewayService::class)->refundViaVendorGateway($booking, $amount);
        }
        $detail = $this->depositDetailArray($deposit);
        $paymentId = (string) ($detail['payment_id'] ?? '');
        if ($paymentId === '') {
            // A paid deposit with no Razorpay payment id cannot be
            // refunded through Razorpay, and returning null here would
            // let the caller cancel the booking with the money never
            // returned. Fail loudly instead: the booking stays active
            // and the refund goes to manual review.
            throw new RazorpayVerifyException('Paid deposit has no Razorpay payment id. Manual refund review required.');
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
            if ($this->recordConfirmedRefund($deposit, (string) $r['id'], (float) (($r['amount'] ?? 0) / 100), (string) $r['status'], $api)) {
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
        $this->recordConfirmedRefund($deposit, (string) $refund['id'], $refundAmount, (string) $confirmed['status'], $api);
        return $refund;
    }

    /**
     * Phase 1 defect fix: the single source of truth for the platform
     * commission. The service defaulted to percentage 10 when the
     * setting was missing while every inline builder read gs() with no
     * default and cut zero. All split callers must use this.
     * Phase 8 (A5): an active per-vendor / per-outlet override replaces
     * the global rate — outlet override beats vendor override beats
     * global. Pass the owner the money settles to, plus the outlet.
     * Returns [platform_fee, vendor_amount] in rupees.
     */
    public static function commissionFor(float $payable, ?int $ownerId = null, ?int $outletId = null): array
    {
        $commissionType = function_exists('gs') ? (gs('platform_commission_type') ?: 'percentage') : 'percentage';
        $commissionValue = function_exists('gs') ? (float) (gs('platform_commission_value') ?? 10) : 10.0;
        $override = $ownerId ? CommissionOverride::activeFor($ownerId, $outletId) : null;
        if ($override) {
            $commissionType = $override->commission_type;
            $commissionValue = (float) $override->commission_value;
        }
        if ($commissionType === 'percentage') {
            $platformFee = round(($payable * $commissionValue) / 100, 2);
        } else {
            $platformFee = round($commissionValue, 2);
        }
        return [$platformFee, max(0.0, round($payable - $platformFee, 2))];
    }

    /**
     * Shared split builder used by createOrderWithSplit() AND by all 7
     * inline builders, so every order creation site routes money the
     * same way. Returns the Razorpay transfer items plus one
     * RazorpayTransfer row per item (rows), the fee/amounts, the
     * agreement when franchise applies, and 'blocked' — a human
     * message when checkout must fail loud for this outlet (missing
     * agreement, franchisee/brand account not activated, zero brand
     * share). Callers must throw/502 on blocked, never create an
     * order without the split.
     *
     * Franchise math (plan default): platform fee first (global),
     * brand share from the vendor amount, franchisee gets the rest.
     * A franchisee outlet whose KYC is pending blocks Razorpay for
     * that outlet only; other outlets are unaffected (they resolve
     * through their own outlet id).
     *
     * Per-outlet payment setup (no agreement): an outlet with a
     * linked payment owner settles in a single transfer to that
     * owner only (role outlet_owner), with no brand share and no
     * brand transfer. With no link, the outlet's own owner is its
     * payment owner when that owner differs from the booking
     * vendor; otherwise the single-owner vendor behaviour below
     * applies unchanged.
     */
    public function buildSplitTransfers(float $payable, ?Owner $vendor, ?int $outletId, int $entityId, array $notes = []): array
    {
        $result = [
            'transfers' => [], 'rows' => [], 'platform_fee' => 0.0,
            'vendor_amount' => 0.0, 'franchisee_amount' => 0.0, 'brand_amount' => 0.0,
            'agreement' => null, 'outlet_id' => $outletId, 'blocked' => null,
            'payment_owner_id' => null, 'unlinked_payable' => null,
        ];
        if ($payable <= 0) {
            return $result;
        }

        if ($outletId) {
            $agreement = FranchiseAgreement::activeForOutlet($outletId);
            if (!$agreement && FranchiseAgreement::where('outlet_id', $outletId)->exists()) {
                // Franchise is configured for this outlet but no
                // agreement is active: fail loud, never silently pay
                // the full amount to one side.
                $result['blocked'] = 'No active franchise agreement for this outlet. Razorpay checkout is unavailable; please pay by UPI.';
                return $result;
            }
            if ($agreement) {
                $result['agreement'] = $agreement;
                $franchisee = Owner::find($agreement->franchisee_owner_id);
                $brand = Owner::find($agreement->brand_owner_id);
                if (!$franchisee || empty($franchisee->razorpay_account_id) || ($franchisee->kyc_status ?? '') !== 'activated') {
                    $result['blocked'] = 'This outlet is not activated for Razorpay payments yet. Please pay by UPI.';
                    return $result;
                }
                if (!$brand || empty($brand->razorpay_account_id)) {
                    $result['blocked'] = 'This outlet is not activated for Razorpay payments yet. Please pay by UPI.';
                    return $result;
                }
                // Phase 8: the franchisee is the vendor here, so a
                // franchisee override (not the brand's) sets the fee.
                [$platformFee, $vendorAmount] = self::commissionFor($payable, $franchisee->id, $outletId);
                $brandShare = $agreement->commission_type === 'percentage'
                    ? round(($vendorAmount * (float) $agreement->commission_value) / 100, 2)
                    : round((float) $agreement->commission_value, 2);
                if ($brandShare <= 0) {
                    $result['blocked'] = 'The franchise agreement for this outlet has no brand share. Razorpay checkout is unavailable; please pay by UPI.';
                    return $result;
                }
                $franchiseeAmount = max(0.0, round($vendorAmount - $brandShare, 2));
                if ($franchiseeAmount <= 0) {
                    $result['blocked'] = 'The franchise agreement for this outlet leaves no franchisee share. Razorpay checkout is unavailable; please pay by UPI.';
                    return $result;
                }
                $currency = 'INR';
                $result['platform_fee'] = $platformFee;
                $result['vendor_amount'] = $vendorAmount;
                $result['franchisee_amount'] = $franchiseeAmount;
                $result['brand_amount'] = $brandShare;
                $result['transfers'] = [
                    [
                        'account' => $franchisee->razorpay_account_id, 'amount' => (int) round($franchiseeAmount * 100),
                        'currency' => $currency,
                        'notes' => array_merge($notes, ['entity_id' => $entityId, 'owner_id' => $franchisee->id, 'transfer_role' => 'franchisee', 'franchise_agreement_id' => $agreement->id]),
                        'on_hold' => 0,
                    ],
                    [
                        'account' => $brand->razorpay_account_id, 'amount' => (int) round($brandShare * 100),
                        'currency' => $currency,
                        'notes' => array_merge($notes, ['entity_id' => $entityId, 'owner_id' => $brand->id, 'transfer_role' => 'brand', 'franchise_agreement_id' => $agreement->id]),
                        'on_hold' => 0,
                    ],
                ];
                $result['rows'] = [
                    ['owner_id' => $franchisee->id, 'account' => $franchisee->razorpay_account_id, 'amount' => $franchiseeAmount, 'role' => 'franchisee', 'platform_fee_retained' => $platformFee],
                    ['owner_id' => $brand->id, 'account' => $brand->razorpay_account_id, 'amount' => $brandShare, 'role' => 'brand', 'platform_fee_retained' => 0.0],
                ];
                return $result;
            }

            // Per-outlet payment setup, no franchise agreement: the
            // outlet settles only to its own linked payment owner —
            // one transfer, no brand share, no brand transfer. An
            // active agreement above always wins over this link.
            // Shared-owner variant: with no explicit link, the
            // outlet's own owner is its payment owner — the same
            // owner the UPI payee already switches to — when it
            // differs from the booking vendor. Otherwise the vendor
            // default below applies unchanged.
            $outlet = BusinessOutlet::find($outletId);
            $paymentOwnerId = $outlet ? (int) ($outlet->payment_owner_id ?: 0) : 0;
            if (!$paymentOwnerId && $outlet && (int) ($outlet->owner_id ?? 0) > 0
                && ($vendor === null || (int) $outlet->owner_id !== (int) $vendor->id)) {
                $paymentOwnerId = (int) $outlet->owner_id;
            }
            if ($outlet && $paymentOwnerId > 0) {
                $paymentOwner = Owner::find($paymentOwnerId);
                if (!$paymentOwner || (int) ($paymentOwner->parent_id ?? 0) !== 0) {
                    $result['blocked'] = 'The payment setup for this outlet is incomplete. Razorpay checkout is unavailable; please pay by UPI.';
                    return $result;
                }
                if (empty($paymentOwner->razorpay_account_id) || ($paymentOwner->kyc_status ?? '') !== 'activated') {
                    $result['blocked'] = 'This outlet is not activated for Razorpay payments yet. Please pay by UPI.';
                    return $result;
                }
                // Phase 8: the outlet payment owner is the vendor here.
                [$platformFee, $vendorAmount] = self::commissionFor($payable, $paymentOwner->id, $outletId);
                if ($vendorAmount > 0) {
                    $result['platform_fee'] = $platformFee;
                    $result['vendor_amount'] = $vendorAmount;
                    $result['franchisee_amount'] = $vendorAmount;
                    $result['payment_owner_id'] = $paymentOwner->id;
                    $result['transfers'] = [[
                        'account' => $paymentOwner->razorpay_account_id,
                        'amount' => (int) round($vendorAmount * 100),
                        'currency' => 'INR',
                        'notes' => array_merge($notes, ['entity_id' => $entityId, 'owner_id' => $paymentOwner->id, 'transfer_role' => 'outlet_owner']),
                        'on_hold' => 0,
                    ]];
                    $result['rows'] = [
                        ['owner_id' => $paymentOwner->id, 'account' => $paymentOwner->razorpay_account_id, 'amount' => $vendorAmount, 'role' => 'outlet_owner', 'platform_fee_retained' => $platformFee],
                    ];
                }
                return $result;
            }
        }

        // Single-owner path: one transfer to the vendor linked account.
        // Phase 2 unlinked-vendor rule: an unlinked vendor blocks
        // Razorpay checkout (the guest is offered UPI instead) and the
        // vendor share is recorded as a payable row by the caller —
        // never a silent non-split order holding the full amount.
        // Phase 8: per-vendor / per-outlet override for this vendor.
        [$platformFee, $vendorAmount] = self::commissionFor($payable, $vendor?->id, $outletId);
        if (!$vendor || empty($vendor->razorpay_account_id)) {
            $result['platform_fee'] = $platformFee;
            $result['vendor_amount'] = $vendorAmount;
            $result['blocked'] = 'This hotel is not activated for Razorpay payments yet. Please pay by UPI.';
            if ($vendor) {
                $result['unlinked_payable'] = [
                    'owner_id' => $vendor->id, 'amount' => $vendorAmount,
                    'platform_fee' => $platformFee,
                ];
            }
            return $result;
        }
        if ($vendorAmount > 0) {
            $result['platform_fee'] = $platformFee;
            $result['vendor_amount'] = $vendorAmount;
            $result['franchisee_amount'] = $vendorAmount;
            $result['transfers'] = [[
                'account' => $vendor->razorpay_account_id,
                'amount' => (int) round($vendorAmount * 100),
                'currency' => 'INR',
                'notes' => array_merge($notes, ['entity_id' => $entityId, 'owner_id' => $vendor->id]),
                'on_hold' => 0,
            ]];
            $result['rows'] = [
                ['owner_id' => $vendor->id, 'account' => $vendor->razorpay_account_id, 'amount' => $vendorAmount, 'role' => 'vendor', 'platform_fee_retained' => $platformFee],
            ];
        }
        return $result;
    }

    /**
     * Phase 2 unlinked-vendor rule: record the vendor share as a
     * payable row (status manual_review, no transfer_id) so a blocked
     * Razorpay checkout never silently holds money. Idempotent per
     * entity: a guest retrying checkout must not stack duplicate rows.
     */
    public static function recordUnlinkedPayable(array $split, int $entityId): void
    {
        $payable = $split['unlinked_payable'] ?? null;
        if (!$payable || empty($payable['owner_id']) || ($payable['amount'] ?? 0) <= 0) {
            return;
        }
        try {
            $exists = RazorpayTransfer::where('booking_id', $entityId)
                ->where('owner_id', $payable['owner_id'])
                ->where('status', 'manual_review')
                ->whereNull('transfer_id')
                ->exists();
            if ($exists) {
                return;
            }
            RazorpayTransfer::create([
                'payment_log_id' => 0,
                'booking_id' => $entityId,
                'owner_id' => $payable['owner_id'],
                'transfer_id' => null,
                'amount' => $payable['amount'],
                'platform_fee_retained' => $payable['platform_fee'] ?? 0.0,
                'status' => 'manual_review',
                'outlet_id' => $split['outlet_id'] ?? null,
                'transfer_role' => 'vendor',
            ]);
        } catch (\Throwable $e) {
            Log::warning('Could not record unlinked-vendor payable for entity #' . $entityId . ': ' . $e->getMessage());
        }
    }

    /**
     * Phase 3: vendor approval of a manual (UPI / bank transfer)
     * PaymentLog. Flips pending to completed AND credits
     * booking.paid_amount (capped at the remaining due) in one
     * transaction — the credit step did not exist before, so a
     * booking stayed due even after approval. Never auto-confirms
     * on UTR alone: only a vendor calling this decides. Returns the
     * amount credited. Throws when the payment is no longer pending.
     */
    public static function approveManualPaymentLog(PaymentLog $log, int $actionBy): float
    {
        if ($log->status !== 'pending') {
            throw new RazorpayVerifyException('Payment is no longer pending.');
        }
        $booking = $log->booking;
        if (!$booking) {
            throw new RazorpayVerifyException('Payment has no booking.');
        }
        $credit = 0.0;
        DB::transaction(function () use ($log, $booking, $actionBy, &$credit) {
            $log->status = 'completed';
            $log->action_by = $actionBy;
            $log->save();
            $credit = min((float) $log->amount, max(0.0, (float) $booking->due_amount));
            if ($credit > 0) {
                $booking->paid_amount = (float) $booking->paid_amount + $credit;
                $booking->save();
            }
        });
        return $credit;
    }

    /**
     * Phase 3: vendor rejection of a manual PaymentLog. The booking
     * stays due; the guest can pay again with a fresh reference.
     */
    public static function declineManualPaymentLog(PaymentLog $log, int $actionBy): void
    {
        if ($log->status !== 'pending') {
            throw new RazorpayVerifyException('Payment is no longer pending.');
        }
        $log->status = 'declined';
        $log->action_by = $actionBy;
        $log->save();
    }

    /**
     * Resolve the outlet a hotel booking belongs to: the stored
     * outlet_id first, else the outlet linked to the booking's hotel
     * (property_id / hotel_id), else null (single-owner path).
     */
    public static function outletIdForBooking(Booking $booking): ?int
    {
        $stored = (int) ($booking->getAttribute('outlet_id') ?? 0);
        if ($stored > 0) {
            return $stored;
        }
        $hotelId = (int) ($booking->getAttribute('hotel_id') ?? 0);
        if ($hotelId <= 0) {
            return null;
        }
        $outlet = \App\Models\BusinessOutlet::where('is_active', 1)
            ->where(function ($q) use ($hotelId) {
                $q->where('property_id', $hotelId)->orWhere('hotel_id', $hotelId);
            })
            ->orderBy('is_default', 'desc')
            ->first();
        return $outlet ? (int) $outlet->id : null;
    }

    /**
     * Plain-order fallback (RazorpayX Phase 2a): create the order with
     * the Route transfers attached; if Razorpay rejects the split
     * with a 4xx client error (Route disabled on the merchant),
     * retry once with NO transfers. A network failure or 5xx is
     * never retried — the first order may already exist.
     * The vendor share is not lost: callers still record the split
     * rows (status pending, transfer_id null) from
     * buildSplitTransfers(), and the payout autopilot settles those
     * rows via RazorpayX. A failure of the plain retry rethrows, and
     * an order with no transfers in the first place is never retried.
     * Returns [order, split_attached, fallback_triggered].
     */
    public static function createOrderWithRouteFallback($api, array $orderParams): array
    {
        $hasTransfers = isset($orderParams['transfers']);
        try {
            $order = $api->order->create($orderParams);
            return [$order, $hasTransfers, false];
        } catch (\Throwable $e) {
            // Retry ONLY a Razorpay client rejection of the split
            // (400/422, e.g. BAD_REQUEST_ERROR when Route is disabled).
            // A network failure or 5xx must never retry: the first
            // order may already exist, and a retry would duplicate it.
            if (!$hasTransfers || !self::isRouteRejection($e)) {
                throw $e;
            }
            Log::warning('Razorpay Route split rejected; retrying as plain order (vendor share settles via RazorpayX payouts).', [
                'receipt' => $orderParams['receipt'] ?? null,
                'error' => $e->getMessage(),
            ]);
            unset($orderParams['transfers']);
            $order = $api->order->create($orderParams);
            return [$order, false, true];
        }
    }

    /**
     * True only when Razorpay itself rejected the request with a
     * 4xx client error (the SDK surfaces these as
     * Razorpay\Api\Errors\Error with the HTTP status attached).
     */
    private static function isRouteRejection(\Throwable $e): bool
    {
        if (!$e instanceof \Razorpay\Api\Errors\Error) {
            return false;
        }
        $status = (int) $e->getHttpStatusCode();
        return $status >= 400 && $status < 500;
    }

    /**
     * Create a Razorpay Order with automatic Route split calculation,
     * transfer payload generation, and Route fallback protection (Issue 1 & Issue 8).
     *
     * RazorpayX Phase 2a: if Razorpay rejects the Route split (Route
     * disabled on the merchant), the order is retried ONCE as a plain
     * order with NO transfers, and the split rows are still recorded
     * (status pending, transfer_id null) for the payout autopilot.
     * The Route path is unchanged when Route works.
     *
     * If the split is blocked before any order exists (no linked
     * account, KYC not activated, no active franchise agreement),
     * buildSplitTransfers() returns no rows to record, so the order
     * is still NOT created: this method logs the block, queues a
     * manual-review task (AdminNotification), records the unlinked
     * payable where one exists, and throws RazorpayVerifyException.
     * Callers treat that as a gateway failure and offer the guest
     * UPI instead. No money is ever collected without a recorded split.
     *
     * @param array $orderParams base order parameters (receipt, amount in paise, currency)
     * @param \App\Models\Owner|null $vendor vendor model
     * @param float $payableAmount amount in rupees
     * @param int $entityId booking_id or order_id
     * @param ?RazorpayApi $api
     * @return array{order: mixed, order_id: string, split_attached: bool, fallback_triggered: bool, platform_fee: float, vendor_amount: float}
     */
    public function createOrderWithSplit(
        array $orderParams,
        ?Owner $vendor,
        float $payableAmount,
        int $entityId,
        ?RazorpayApi $api = null,
        ?int $outletId = null
    ): array {
        $api ??= $this->api();

        // One shared resolver: single-owner transfer, or the two
        // franchise transfers (franchisee + brand) when the outlet has
        // an active agreement. A blocked outlet throws before any
        // order exists, so the guest is offered UPI instead.
        $split = $this->buildSplitTransfers($payableAmount, $vendor, $outletId, $entityId, $orderParams['notes'] ?? []);
        if ($split['blocked'] !== null) {
            Log::error('Razorpay split blocked for outlet; order NOT created.', [
                'entity_id' => $entityId, 'outlet_id' => $outletId,
                'owner_id' => $vendor->id ?? null, 'reason' => $split['blocked'],
            ]);
            try {
                $note = new AdminNotification();
                $note->owner_id = $vendor->id ?? 0;
                $note->title = 'Manual review: Razorpay checkout blocked for entity #' . $entityId
                    . ' (outlet #' . ($outletId ?? 0) . '): ' . $split['blocked'];
                $note->save();
            } catch (\Throwable $notifyError) {
                Log::warning('Could not queue blocked-split manual-review notification: ' . $notifyError->getMessage());
            }
            // Phase 2: an unlinked vendor's share is recorded as a
            // payable row, so the blocked checkout holds nothing silently.
            self::recordUnlinkedPayable($split, $entityId);
            throw new RazorpayVerifyException($split['blocked']);
        }
        $platformFee = $split['platform_fee'];
        $vendorAmount = $split['vendor_amount'];
        if (!empty($split['transfers'])) {
            $orderParams['transfers'] = $split['transfers'];
        }

        // Defensive: always ensure payment_capture is 1 (auto-capture, Site 4)
        $orderParams['payment_capture'] = 1;

        // Route path first; on a Route rejection retry once as a plain
        // order (see createOrderWithRouteFallback). A blocked split
        // above already threw, so rows exist whenever transfers did.
        [$order, $splitAttached, $fallbackTriggered] = self::createOrderWithRouteFallback($api, $orderParams);

        $orderId = is_array($order) ? ($order['id'] ?? '') : ($order->id ?? '');

        // Persist one transfer row per split item, each storing the
        // account it was created against (snapshot, never re-read live),
        // the outlet and the agreement, so proof, refund reversal and
        // brand reporting can tell the two franchise sides apart.
        // Rows are recorded for plain orders too (split_attached
        // false): status pending, transfer_id null — the payout
        // autopilot consumes them via RazorpayX.
        if (!empty($split['rows'])) {
            foreach ($split['rows'] as $row) {
                RazorpayTransfer::create([
                    'payment_log_id' => 0,
                    'booking_id' => $entityId,
                    'owner_id' => $row['owner_id'],
                    'transfer_id' => null,
                    'amount' => $row['amount'],
                    'platform_fee_retained' => $row['platform_fee_retained'],
                    'status' => 'pending',
                    'outlet_id' => $outletId,
                    'franchise_agreement_id' => $split['agreement']?->id,
                    'transfer_role' => $row['role'],
                    'razorpay_account_id' => $row['account'],
                ]);
            }
        }

        // Settlement snapshot on hotel bookings: the resolved linked
        // accounts, outlet and agreement at creation. A mid-day bank
        // or agreement change must never reroute in-flight bookings.
        // Guarded by receipt prefix so an entity id from another table
        // (bar / restaurant order) can never snapshot the wrong booking.
        $receipt = (string) ($orderParams['receipt'] ?? '');
        if (($splitAttached || $split['agreement']) && (str_starts_with($receipt, 'b_') || str_starts_with($receipt, 'booking_'))) {
            try {
                $booking = Booking::find($entityId);
                if ($booking && Schema::hasColumn('bookings', 'payment_settlement_snapshot')) {
                    $booking->outlet_id = $outletId;
                    $booking->franchise_agreement_id = $split['agreement']?->id;
                    $booking->payment_settlement_snapshot = [
                        'outlet_id' => $outletId,
                        'franchise_agreement_id' => $split['agreement']?->id,
                        'transfers' => array_map(fn ($r) => [
                            'owner_id' => $r['owner_id'], 'account' => $r['account'],
                            'amount' => $r['amount'], 'role' => $r['role'],
                        ], $split['rows']),
                    ];
                    $booking->save();
                }
            } catch (\Throwable $e) {
                Log::warning('Could not store payment settlement snapshot for booking #' . $entityId . ': ' . $e->getMessage());
            }
        }

        return [
            'order' => $order,
            'order_id' => $orderId,
            'split_attached' => $splitAttached,
            'fallback_triggered' => $fallbackTriggered,
            'platform_fee' => $platformFee,
            'vendor_amount' => $vendorAmount,
            'franchisee_amount' => $split['franchisee_amount'],
            'brand_amount' => $split['brand_amount'],
            'agreement_id' => $split['agreement']?->id,
            'payment_owner_id' => $split['payment_owner_id'],
            'outlet_id' => $outletId,
        ];
    }

    /**
     * Store the settlement snapshot on a resort booking after one of
     * the inline order builders creates the Razorpay order. Same
     * shape as the snapshot createOrderWithSplit() writes on hotel
     * bookings: the resolved outlet, agreement and transfer
     * accounts/roles at creation, so a mid-day bank or agreement
     * change never reroutes in-flight bookings. Guarded: no-op
     * until the migration adding the columns has run; a snapshot
     * failure is logged and never breaks checkout.
     */
    public static function storeResortSettlementSnapshot(\App\Models\ResortBooking $booking, array $split, bool $splitAttached): void
    {
        if (!$splitAttached && !($split['agreement'] ?? null)) {
            return;
        }
        try {
            if (!Schema::hasColumn('resort_bookings', 'payment_settlement_snapshot')
                || !Schema::hasColumn('resort_bookings', 'franchise_agreement_id')) {
                return;
            }
            $booking->outlet_id = $split['outlet_id'];
            $booking->franchise_agreement_id = $split['agreement']?->id;
            $booking->payment_settlement_snapshot = [
                'outlet_id' => $split['outlet_id'],
                'franchise_agreement_id' => $split['agreement']?->id,
                'transfers' => array_map(fn ($r) => [
                    'owner_id' => $r['owner_id'], 'account' => $r['account'],
                    'amount' => $r['amount'], 'role' => $r['role'],
                ], $split['rows']),
            ];
            $booking->save();
        } catch (\Throwable $e) {
            Log::warning('Could not store payment settlement snapshot for resort booking #' . $booking->id . ': ' . $e->getMessage());
        }
    }

    /**
     * Sync transfer execution proof from Razorpay (Issue 2).
     * Fetches the transfer collection from Razorpay payment, populates transfer_id
     * (trf_...), sets status and processed_at, and links payment_log_id.
     */
    public function syncTransfer(
        RazorpayTransfer $transfer,
        string $paymentId,
        ?int $paymentLogId = null,
        ?RazorpayApi $api = null
    ): ?array {
        $api ??= $this->api();
        try {
            $payment = $api->payment->fetch($paymentId);
            $transfers = $payment->transfers();
            $items = [];
            if (is_array($transfers['items'] ?? null)) {
                $items = $transfers['items'];
            } elseif (method_exists($transfers, 'toArray')) {
                $arr = $transfers->toArray();
                $items = $arr['items'] ?? [];
            }

            if (!empty($items)) {
                $owner = $transfer->owner_id ? Owner::find($transfer->owner_id) : null;
                // Phase 1 defect fix: the proof must match the account
                // this transfer was created against (stored snapshot
                // first, then the owner's current account). The old code
                // fell back to the first transfer item when nothing
                // matched, so after an account switch proof could attach
                // to the wrong transfer. No match now means manual
                // review, never a guessed attach. Legacy rows with no
                // known account keep the old first-item behaviour.
                $expectedAccount = $transfer->razorpay_account_id
                    ?: ($owner?->razorpay_account_id);
                $matched = null;
                if ($transfer->transfer_id) {
                    foreach ($items as $item) {
                        if (($item['id'] ?? '') === $transfer->transfer_id) {
                            $matched = $item;
                            break;
                        }
                    }
                }
                if (!$matched && $expectedAccount) {
                    foreach ($items as $item) {
                        if (($item['recipient'] ?? '') === $expectedAccount) {
                            $matched = $item;
                            break;
                        }
                    }
                }
                if (!$matched && $expectedAccount) {
                    Log::warning("Razorpay transfer proof matched no recipient for transfer record {$transfer->id}; manual review.", [
                        'payment_id' => $paymentId, 'expected_account' => $expectedAccount,
                    ]);
                    $transfer->status = 'manual_review';
                    $transfer->save();
                    try {
                        $note = new AdminNotification();
                        $note->owner_id = $transfer->owner_id ?? 0;
                        $note->title = 'Manual review: Razorpay transfer proof matched no recipient for transfer #' . $transfer->id
                            . ' (booking #' . $transfer->booking_id . '). Proof was NOT attached to any transfer item.';
                        $note->save();
                    } catch (\Throwable $notifyError) {
                        Log::warning('Could not queue transfer-proof manual-review notification: ' . $notifyError->getMessage());
                    }
                    return null;
                }
                $matched ??= $items[0];

                $transfer->transfer_id = $matched['id'] ?? $transfer->transfer_id;
                $rzpStatus = strtolower((string) ($matched['status'] ?? 'processed'));
                $transfer->status = $rzpStatus;
                if ($rzpStatus === 'processed') {
                    $transfer->processed_at = now();
                }
                if ($paymentLogId) {
                    $transfer->payment_log_id = $paymentLogId;
                }
                $transfer->save();
                return $matched;
            } else {
                Log::info("No transfers found on Razorpay payment {$paymentId} for transfer record {$transfer->id}");
                if ($paymentLogId && $transfer->payment_log_id != $paymentLogId) {
                    $transfer->payment_log_id = $paymentLogId;
                    $transfer->save();
                }
            }
        } catch (\Throwable $e) {
            Log::warning("Failed to sync Razorpay transfer for payment {$paymentId}: " . $e->getMessage());
        }
        return null;
    }

    /**
     * Look up and sync the pending transfer(s) for a given payment /
     * entity. Syncs ALL pending/manual-review rows for the booking —
     * a franchise order carries two transfer items (franchisee +
     * brand) and both need proof, not just the latest one.
     */
    public function syncPaymentTransfers(
        string $paymentId,
        ?int $bookingId = null,
        ?int $paymentLogId = null,
        ?RazorpayApi $api = null
    ): ?RazorpayTransfer {
        $query = RazorpayTransfer::query();
        if ($bookingId !== null) {
            $query->where('booking_id', $bookingId);
        }

        $transfers = (clone $query)->whereIn('status', ['pending', 'manual_review'])->get();
        if ($transfers->isEmpty() && $bookingId !== null) {
            $transfers = (clone $query)->latest()->limit(1)->get();
        }

        $last = null;
        foreach ($transfers as $transfer) {
            $this->syncTransfer($transfer, $paymentId, $paymentLogId, $api);
            $last = $transfer;
        }

        return $last;
    }
}
