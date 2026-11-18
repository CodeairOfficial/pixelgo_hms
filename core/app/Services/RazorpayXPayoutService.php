<?php

namespace App\Services;

use App\Models\AdminNotification;
use App\Models\VendorPayout;
use Illuminate\Support\Facades\Log;

/**
 * RazorpayX Payouts (Phase 2b): vendor settlement via the Payouts API.
 *
 * The platform collects the full payment through the normal gateway,
 * then pays each vendor share with one POST /v1/payouts call. Raw HTTP
 * (via RazorpayXHttpClient) because the Razorpay PHP SDK has no
 * Payout/Contact classes. No live keys exist; config values are
 * env-backed and empty by default, so a misconfigured call fails
 * fast instead of moving money.
 *
 * Idempotency: every payout carries X-Payout-Idempotency = the payout
 * row's reference_id (vp_<id>), reused on every retry of that row.
 * Enforced by guardRowPayout(): a row that already has a live payout
 * (queued/processing/processed) is never POSTed again, and a key that
 * is not the row's reference_id is refused. A failed send (no pout_…
 * exists) may be retried with the SAME key, never a fresh one.
 */
class RazorpayXPayoutService
{
    public const PURPOSE = 'vendor bill';
    public const MIN_AMOUNT_PAISE = 100; // ₹1
    public const MAX_REFERENCE_ID = 40;
    public const MAX_NARRATION = 30;
    public const MAX_IDEMPOTENCY_KEY = 36;

    /** Razorpay statuses mapped onto local ones (approval workflow is off, so scheduled/rejected are defensive). */
    private const STATUS_MAP = [
        'pending' => VendorPayout::STATUS_PENDING,
        'queued' => VendorPayout::STATUS_QUEUED,
        'scheduled' => VendorPayout::STATUS_QUEUED,
        'processing' => VendorPayout::STATUS_PROCESSING,
        'processed' => VendorPayout::STATUS_PROCESSED,
        'reversed' => VendorPayout::STATUS_REVERSED,
        'failed' => VendorPayout::STATUS_FAILED,
        'cancelled' => VendorPayout::STATUS_CANCELLED,
        'rejected' => VendorPayout::STATUS_MANUAL_REVIEW,
    ];

    public function __construct(private ?RazorpayXHttpClient $http = null)
    {
        $this->http ??= new RazorpayXHttpClient();
    }

    /** POST /v1/contacts. $contact: name, email, contact (phone), type=vendor, reference_id. */
    public function createContact(array $contact): array
    {
        foreach (['name', 'contact', 'type', 'reference_id'] as $field) {
            if (empty($contact[$field])) {
                throw new RazorpayXPayoutException("Contact field '{$field}' is required.");
            }
        }
        return $this->http->post('/contacts', $contact);
    }

    /**
     * POST /v1/fund_accounts. $account is ['bank_account' => [name, ifsc,
     * account_number]] or ['vpa' => [address]]; account_type follows.
     * Fund accounts are immutable — a corrected detail means a new fa_….
     */
    public function createFundAccount(string $contactId, array $account): array
    {
        if ($contactId === '') {
            throw new RazorpayXPayoutException('contact_id is required.');
        }
        if (isset($account['vpa'])) {
            $payload = ['contact_id' => $contactId, 'account_type' => 'vpa', 'vpa' => $account['vpa']];
        } elseif (isset($account['bank_account'])) {
            $payload = ['contact_id' => $contactId, 'account_type' => 'bank_account', 'bank_account' => $account['bank_account']];
        } else {
            throw new RazorpayXPayoutException('Fund account needs bank_account or vpa details.');
        }
        return $this->http->post('/fund_accounts', $payload);
    }

    /** POST /v1/payouts to an existing fund account. $payload amount is integer paise. */
    public function createPayout(array $payload, string $idempotencyKey, ?VendorPayout $row = null): array
    {
        $this->validatePayoutPayload($payload);
        $this->validateIdempotencyKey($idempotencyKey);
        $this->guardRowPayout($row, $idempotencyKey);
        return $this->sendPayout($payload, $idempotencyKey, $row);
    }

    /**
     * Composite autopilot call: one POST /v1/payouts creates the contact,
     * the fund account and the payout. $payload carries the normal payout
     * fields plus fund_account: {account_type, bank_account, contact}.
     */
    public function createCompositePayout(array $payload, string $idempotencyKey, ?VendorPayout $row = null): array
    {
        $this->validatePayoutPayload($payload);
        $this->validateIdempotencyKey($idempotencyKey);
        $this->guardRowPayout($row, $idempotencyKey);
        if (empty($payload['fund_account']['contact']) || empty($payload['fund_account']['bank_account'])) {
            throw new RazorpayXPayoutException('Composite payout needs fund_account.contact and fund_account.bank_account.');
        }
        return $this->sendPayout($payload, $idempotencyKey, $row);
    }

    /** GET /v1/payouts/:payout_id. */
    public function fetchPayout(string $payoutId): array
    {
        if ($payoutId === '') {
            throw new RazorpayXPayoutException('payout_id is required.');
        }
        return $this->http->get('/payouts/' . $payoutId);
    }

    /** POST /v1/payouts/:payout_id/cancel — queued payouts only. */
    public function cancelPayout(string $payoutId): array
    {
        if ($payoutId === '') {
            throw new RazorpayXPayoutException('payout_id is required.');
        }
        return $this->http->post('/payouts/' . $payoutId . '/cancel');
    }

    /**
     * Rail routing (spec §1.6): UPI only with a VPA and share ≤ ₹1 lakh;
     * IMPS ≤ ₹5 lakh; NEFT above. Modes are UPPERCASE (Razorpay is
     * case-sensitive here).
     */
    public function modeForAmount(float $amountRupees, ?string $vpa = null): string
    {
        if ($vpa !== null && $vpa !== '' && $amountRupees <= 100000) {
            return 'UPI';
        }
        if ($amountRupees <= 500000) {
            return 'IMPS';
        }
        return 'NEFT';
    }

    public function toPaise(float $rupees): int
    {
        return (int) round($rupees * 100);
    }

    /** Payout payload for a row against an existing fund account. */
    public function buildPayoutPayload(VendorPayout $row, string $fundAccountId, ?string $vpa = null): array
    {
        return [
            'account_number' => (string) config('razorpay.x_account_number'),
            'fund_account_id' => $fundAccountId,
            'amount' => $this->toPaise((float) $row->amount),
            'currency' => $row->currency ?: 'INR',
            'mode' => $this->modeForAmount((float) $row->amount, $vpa),
            'purpose' => self::PURPOSE,
            'queue_if_low_balance' => true,
            'reference_id' => $row->referenceId(),
            'narration' => 'PixelGo payout',
        ];
    }

    /** Composite payload for a row: contact + bank fund account + payout in one call. */
    public function buildCompositePayload(VendorPayout $row, array $contact, array $bankAccount): array
    {
        $payload = $this->buildPayoutPayload($row, '');
        unset($payload['fund_account_id']);
        $payload['fund_account'] = [
            'account_type' => 'bank_account',
            'bank_account' => $bankAccount,
            'contact' => $contact,
        ];
        return $payload;
    }

    /**
     * Apply a Razorpay payout body (fetch or webhook) to a row.
     * Terminal rows never move backwards — the one exception is
     * processed → reversed (money came back after the fact). Returns
     * false when the update was ignored (unknown status, or a terminal
     * row that must stay put).
     */
    public function applyRemoteStatus(VendorPayout $payout, array $remote): bool
    {
        $razorpayStatus = strtolower((string) ($remote['status'] ?? ''));
        if (!isset(self::STATUS_MAP[$razorpayStatus])) {
            Log::warning('Unknown RazorpayX payout status ignored.', ['payout_id' => $remote['id'] ?? null, 'status' => $razorpayStatus]);
            return false;
        }
        $status = self::STATUS_MAP[$razorpayStatus];
        if ($payout->isTerminal()) {
            if (!($payout->status === VendorPayout::STATUS_PROCESSED && $status === VendorPayout::STATUS_REVERSED)) {
                return false;
            }
        }

        $payout->status = $status;
        // A row's payout_id never changes once set — a late or duplicate
        // remote body must not adopt a second pout_… id.
        if (empty($payout->payout_id)) {
            $payout->payout_id = $remote['id'] ?? null;
        }
        $payout->fund_account_id = $remote['fund_account_id'] ?? $payout->fund_account_id;
        if (!empty($remote['utr'])) {
            $payout->utr = $remote['utr'];
        }
        if (isset($remote['fees'])) {
            $payout->fees = (int) $remote['fees'];
        }
        if (isset($remote['tax'])) {
            $payout->tax = (int) $remote['tax'];
        }
        if (isset($remote['status_details'])) {
            $payout->status_details = $remote['status_details'];
            $payout->last_error = $remote['status_details']['description'] ?? $payout->last_error;
        }
        if ($status === VendorPayout::STATUS_PROCESSED) {
            $payout->processed_at = now();
        }
        if (in_array($status, [VendorPayout::STATUS_REVERSED, VendorPayout::STATUS_FAILED, VendorPayout::STATUS_CANCELLED], true)) {
            $payout->failed_at = now();
        }
        $payout->save();
        return true;
    }

    private function sendPayout(array $payload, string $idempotencyKey, ?VendorPayout $row): array
    {
        if ($row) {
            $row->attempts++;
            $row->save();
        }
        try {
            $response = $this->http->post('/payouts', $payload, $idempotencyKey);
        } catch (RazorpayXPayoutException $e) {
            // No pout_… exists: retryable with the SAME key, never a fresh one.
            if ($row) {
                $row->status = VendorPayout::STATUS_SEND_FAILED;
                $row->last_error = $e->getMessage();
                $row->save();
            }
            $this->audit($row, 'send_failed', ['reference_id' => $payload['reference_id'] ?? null, 'error' => $e->getMessage()]);
            throw $e;
        }
        if ($row) {
            $this->applyRemoteStatus($row, $response);
            // Gap (Phase 4): Razorpay can return a terminal failed /
            // reversed payout synchronously — no webhook will ever
            // arrive for it, so surface it here, loudly, right now.
            $row->refresh();
            if (in_array($row->status, [VendorPayout::STATUS_REVERSED, VendorPayout::STATUS_FAILED], true)) {
                $this->alertTerminalFailure($row);
            }
            if (!empty($response['contact']['id'] ?? null)) {
                $row->contact_id = $response['contact']['id'];
                $row->save();
            }
            if (!empty($response['fund_account']['id'] ?? null)) {
                $row->fund_account_id = $response['fund_account']['id'];
                $row->save();
            }
        }
        $this->audit($row, 'sent', ['reference_id' => $payload['reference_id'] ?? null, 'payout_id' => $response['id'] ?? null]);
        return $response;
    }

    /**
     * A payout that lands terminal failed/reversed at creation time
     * gets no webhook — raise the AdminNotification + error log here.
     * (applyRemoteStatus must NOT notify: the poller and the webhook
     * notify on their own paths, and would double-report.)
     */
    private function alertTerminalFailure(VendorPayout $row): void
    {
        $title = 'Vendor payout ' . $row->status . ': payout #' . $row->id . ' (₹' . $row->amount . ') for owner #' . $row->owner_id . '. ' . ($row->last_error ?? '');
        Log::error($title);
        try {
            $note = new AdminNotification();
            $note->owner_id = $row->owner_id ?? 0;
            $note->title = $title;
            $note->save();
        } catch (\Throwable $e) {
            Log::warning('Could not queue payout-failure admin notification: ' . $e->getMessage());
        }
    }

    /** Every payout attempt writes an audit row; never breaks the payout itself. */
    private function audit(?VendorPayout $row, string $outcome, array $details): void
    {
        AuditLogger::log('vendor_payout_attempt', [
            'entity_type' => 'vendor_payout',
            'entity_id' => $row?->id,
            'details' => array_merge(['outcome' => $outcome], $details),
        ]);
    }

    private function validatePayoutPayload(array $payload): void
    {
        $accountNumber = (string) config('razorpay.x_account_number');
        if ($accountNumber === '') {
            throw new RazorpayXPayoutException('RAZORPAYX_ACCOUNT_NUMBER is not configured.');
        }
        if (($payload['account_number'] ?? null) !== $accountNumber) {
            throw new RazorpayXPayoutException('Payout account_number must be the platform RazorpayX account number.');
        }
        $amount = $payload['amount'] ?? 0;
        if (!is_numeric($amount) || (int) $amount < self::MIN_AMOUNT_PAISE) {
            throw new RazorpayXPayoutException('Payout amount must be at least ₹1 (100 paise).');
        }
        if (!in_array($payload['mode'] ?? '', ['IMPS', 'NEFT', 'RTGS', 'UPI'], true)) {
            throw new RazorpayXPayoutException('Payout mode must be IMPS, NEFT, RTGS or UPI (uppercase).');
        }
        if (($payload['purpose'] ?? '') !== self::PURPOSE) {
            throw new RazorpayXPayoutException("Payout purpose must be '" . self::PURPOSE . "'.");
        }
        if (($payload['queue_if_low_balance'] ?? false) !== true) {
            throw new RazorpayXPayoutException('Payouts must set queue_if_low_balance to true.');
        }
        if (strlen((string) ($payload['reference_id'] ?? '')) > self::MAX_REFERENCE_ID) {
            throw new RazorpayXPayoutException('Payout reference_id must be 40 characters or fewer.');
        }
        $narration = (string) ($payload['narration'] ?? '');
        if (strlen($narration) > self::MAX_NARRATION || preg_match('/[^A-Za-z0-9 ]/', $narration)) {
            throw new RazorpayXPayoutException('Payout narration must be 30 characters or fewer, letters/digits/spaces only.');
        }
    }

    /**
     * Row-level double-pay guard. A row that already has a payout id
     * (pout_…) is never POSTed again, whatever its status — a
     * still-processing payout must never be re-POSTed with a fresh
     * key, and a genuinely failed payout is re-paid only as a NEW
     * row (VendorPayoutTrigger::retryFailedPayout), never by
     * re-POSTing this one. The idempotency key must always be the
     * row's own reference_id. Rows with no payout yet (pending, or
     * send_failed after a failed attempt) pass.
     */
    private function guardRowPayout(?VendorPayout $row, string $idempotencyKey): void
    {
        if ($row === null) {
            return;
        }
        // Re-read the row: a stale in-memory copy (loaded while pending)
        // must not bypass the guard after another call already POSTed.
        // refresh() throws if the row was deleted; let it throw.
        $row->refresh();
        if ($idempotencyKey !== $row->referenceId()) {
            throw new RazorpayXPayoutException('Idempotency key must be the payout row reference_id (' . $row->referenceId() . ').');
        }
        // Gap 1 (Phase 3 re-QA): payout_id non-empty means Razorpay
        // already has a payout for this row — refuse the re-POST in
        // every status, including pending.
        if (!empty($row->payout_id)) {
            throw new RazorpayXPayoutException('Payout ' . $row->payout_id . ' already exists for this row; fetch its status instead of creating another payout.');
        }
    }

    private function validateIdempotencyKey(string $key): void
    {
        if (strlen($key) < 4 || strlen($key) > self::MAX_IDEMPOTENCY_KEY) {
            throw new RazorpayXPayoutException('X-Payout-Idempotency key must be 4–36 characters.');
        }
    }
}
