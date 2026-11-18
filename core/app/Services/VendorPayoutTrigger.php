<?php

namespace App\Services;

use App\Models\AdminNotification;
use App\Models\Owner;
use App\Models\RazorpayTransfer;
use App\Models\VendorPayout;
use Illuminate\Support\Facades\Log;

/**
 * RazorpayX autopilot trigger (Phase 3): payment confirmation →
 * vendor_payouts rows. Called from the payment.captured webhook
 * handlers, inside the same DB transaction, AFTER
 * syncPaymentTransfers() — only `pending` split rows settle here.
 *
 * Vendor-owned-gateway orders never trigger a platform payout: the
 * vendor-gateway order path creates no RazorpayTransfer rows at all,
 * and this trigger additionally skips any row with no platform
 * Route account recorded (razorpay_account_id empty) — money the
 * platform never collected is never paid out by the platform.
 *
 * Idempotency: a transfer that already has ANY payout row never
 * gets a second one from the trigger (duplicate webhooks are a
 * no-op). Retries of terminal failed/reversed rows go only through
 * retryFailedPayout() — a NEW row, never a re-POST.
 *
 * This class creates rows only; it never calls Razorpay and never
 * dispatches jobs — the caller dispatches ExecuteVendorPayout after
 * the webhook transaction commits, so a slow payout can never 500
 * the payment.captured webhook.
 */
class VendorPayoutTrigger
{
    public function __construct(private ?RazorpayXPayoutService $payouts = null)
    {
        $this->payouts ??= new RazorpayXPayoutService();
    }

    /**
     * Create one pending vendor_payouts row per pending platform
     * split row for the entity. Returns the created rows (empty when
     * nothing was due, already triggered, or skipped).
     */
    public function triggerForPayment(string $paymentId, int $entityId, string $entityType): array
    {
        $created = [];
        $transfers = RazorpayTransfer::where('booking_id', $entityId)
            ->where('status', 'pending')
            ->get();

        foreach ($transfers as $transfer) {
            $row = $this->createPayoutForTransfer($transfer, $paymentId, $entityType);
            if ($row) {
                $created[] = $row;
            }
        }

        return $created;
    }

    /**
     * Create the one pending payout row for a single pending split
     * row (or null when it must not be created). Shared by the
     * webhook trigger and the payouts:reconcile-missing scan, so both
     * paths have the same idempotency: a transfer that already has
     * ANY payout row never gets a second one from here — retries of
     * terminal failures go only through retryFailedPayout().
     */
    public function createPayoutForTransfer(RazorpayTransfer $transfer, string $paymentId, string $entityType): ?VendorPayout
    {
        // Vendor-gateway gate: no platform Route account on the
        // row means the platform never collected this money.
        if (empty($transfer->razorpay_account_id)) {
            Log::warning('Vendor payout skipped: transfer #' . $transfer->id . ' has no platform Razorpay account (vendor-owned gateway or unlinked).', [
                'booking_id' => $transfer->booking_id, 'owner_id' => $transfer->owner_id,
            ]);
            return null;
        }
        // Any payout row already exists for this transfer: the
        // webhook is a duplicate (or the row was already retried)
        // — never create a second row from the trigger.
        if (VendorPayout::where('razorpay_transfer_id', $transfer->id)->exists()) {
            return null;
        }

        $owner = $transfer->owner_id ? Owner::find($transfer->owner_id) : null;
        $row = VendorPayout::create([
            'razorpay_transfer_id' => $transfer->id,
            'booking_id' => $transfer->booking_id,
            'entity_type' => $entityType,
            'owner_id' => $transfer->owner_id,
            'transfer_role' => $transfer->transfer_role ?: 'vendor',
            'amount' => $transfer->amount,
            'platform_fee_retained' => $transfer->platform_fee_retained,
            'currency' => 'INR',
            'mode' => $this->payouts->modeForAmount((float) $transfer->amount, $owner?->upi_id),
            'purpose' => RazorpayXPayoutService::PURPOSE,
            // Spec §7 Q4: Razorpay minimum is ₹1 — a smaller share
            // cannot be sent; surface it for manual review instead
            // of leaving it silently pending.
            'status' => ((float) $transfer->amount < 1)
                ? VendorPayout::STATUS_MANUAL_REVIEW
                : VendorPayout::STATUS_PENDING,
            'last_error' => ((float) $transfer->amount < 1)
                ? 'Vendor share below the ₹1 Razorpay minimum; held for manual review.'
                : null,
            'reference_id' => 'vp_tmp_' . uniqid(),
            'payment_id' => $paymentId,
        ]);
        $row->reference_id = $row->referenceId();
        $row->save();

        if ($row->status === VendorPayout::STATUS_MANUAL_REVIEW) {
            $this->notifyAdmin($row, 'Manual review: vendor payout #' . $row->id . ' for transfer #' . $transfer->id . ' is below the ₹1 Razorpay minimum.');
        } else {
            Log::info('Vendor payout row created for transfer #' . $transfer->id . '.', [
                'payout_id' => $row->id, 'owner_id' => $row->owner_id, 'amount' => $row->amount,
            ]);
        }
        return $row;
    }

    /**
     * Failed-payout retry (Phase 3 decision, extended Phase 4):
     * a genuinely failed, reversed, or manual-review payout is
     * re-paid as a NEW vendor_payouts row for the same transfer
     * (retry_of links the dead row), with its own reference_id /
     * idempotency key. Only one active row per transfer may exist.
     * A manual-review row is still active, so it is superseded as
     * cancelled first — otherwise it would stay active beside the
     * new row and could be retried again. Returns the new pending
     * row; the caller dispatches ExecuteVendorPayout for it.
     *
     * @throws RazorpayXPayoutException when the row is not a
     *   retryable terminal failure, or an active row already exists.
     */
    public function retryFailedPayout(VendorPayout $failed): VendorPayout
    {
        if (!in_array($failed->status, [VendorPayout::STATUS_FAILED, VendorPayout::STATUS_REVERSED, VendorPayout::STATUS_MANUAL_REVIEW], true)) {
            throw new RazorpayXPayoutException('Only a failed, reversed or manual-review payout can be retried; payout #' . $failed->id . ' is ' . $failed->status . '.');
        }
        if ($failed->status === VendorPayout::STATUS_MANUAL_REVIEW) {
            $failed->status = VendorPayout::STATUS_CANCELLED;
            $failed->last_error = ($failed->last_error ?? '') . ' Superseded by manual retry.';
            $failed->save();
        }
        if ($failed->razorpay_transfer_id && VendorPayout::activeForTransfer((int) $failed->razorpay_transfer_id)) {
            throw new RazorpayXPayoutException('Transfer #' . $failed->razorpay_transfer_id . ' already has an active payout row; retry is refused.');
        }

        $row = VendorPayout::create([
            'razorpay_transfer_id' => $failed->razorpay_transfer_id,
            'booking_id' => $failed->booking_id,
            'entity_type' => $failed->entity_type,
            'owner_id' => $failed->owner_id,
            'transfer_role' => $failed->transfer_role,
            'amount' => $failed->amount,
            'platform_fee_retained' => $failed->platform_fee_retained,
            'currency' => $failed->currency ?: 'INR',
            'mode' => $failed->mode ?: 'IMPS',
            // Fall back to the constants: a model loaded without these
            // columns set (DB defaults fill them on insert, but the
            // in-memory copy still reads null) must not insert nulls.
            'purpose' => $failed->purpose ?: RazorpayXPayoutService::PURPOSE,
            'status' => VendorPayout::STATUS_PENDING,
            'retry_of' => $failed->id,
            'reference_id' => 'vp_tmp_' . uniqid(),
            'payment_id' => $failed->payment_id,
        ]);
        $row->reference_id = $row->referenceId();
        $row->save();

        Log::info('Vendor payout retry row created.', [
            'payout_id' => $row->id, 'retry_of' => $failed->id, 'transfer_id' => $failed->razorpay_transfer_id,
        ]);
        return $row;
    }

    private function notifyAdmin(VendorPayout $row, string $title): void
    {
        Log::error($title);
        try {
            $note = new AdminNotification();
            $note->owner_id = $row->owner_id ?? 0;
            $note->title = $title;
            $note->save();
        } catch (\Throwable $e) {
            Log::warning('Could not queue vendor-payout admin notification: ' . $e->getMessage());
        }
    }
}
