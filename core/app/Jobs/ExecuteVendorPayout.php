<?php

namespace App\Jobs;

use App\Models\AdminNotification;
use App\Models\Owner;
use App\Models\VendorPayout;
use App\Services\RazorpayXPayoutException;
use App\Services\RazorpayXPayoutService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * RazorpayX autopilot execution (Phase 3): one queued job per
 * vendor_payouts row. Never runs inside the payment webhook — the
 * webhook only creates the row and dispatches this job.
 *
 * Resolves the vendor's RazorpayX contact + fund account (stored
 * ids reused; created via the service from the owner's stored
 * bank/UPI details when missing), then sends one payout. Bank
 * accounts go through the composite call when nothing is stored
 * yet (one call creates contact + fund account + payout); VPA uses
 * createContact + createFundAccount + createPayout.
 *
 * Transient failures (network / 5xx) throw so Laravel retries with
 * backoff; a still-processing payout is NEVER re-POSTed — the
 * service guard refuses any row that already has a payout id, and
 * this job returns early for such rows. Unfixable failures (no bank
 * details, 4xx validation) go to manual_review + AdminNotification
 * instead of burning retries.
 */
class ExecuteVendorPayout implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [60, 300, 900];
    public $timeout = 120;

    public function __construct(public int $payoutId)
    {
    }

    public function handle(RazorpayXPayoutService $service): void
    {
        $row = VendorPayout::find($this->payoutId);
        if (!$row) {
            Log::warning('ExecuteVendorPayout: payout row #' . $this->payoutId . ' no longer exists.');
            return;
        }
        if ($row->isTerminal()) {
            return;
        }
        // Already sent (queued/processing/processed, or a payout id
        // from any earlier attempt): never POST again — fetch status
        // via the poller/webhook instead.
        if (!empty($row->payout_id)) {
            Log::info('ExecuteVendorPayout: payout #' . $row->id . ' already has ' . $row->payout_id . '; not re-posting.');
            return;
        }
        if ((float) $row->amount < 1) {
            $this->toManualReview($row, 'Vendor share below the ₹1 Razorpay minimum.');
            return;
        }

        $owner = $row->owner_id ? Owner::find($row->owner_id) : null;
        if (!$owner) {
            $this->toManualReview($row, 'Vendor owner #' . $row->owner_id . ' not found; payout cannot be sent.');
            return;
        }

        $vpa = trim((string) ($owner->upi_id ?? ''));
        $hasBank = trim((string) ($owner->bank_account_number ?? '')) !== ''
            && trim((string) ($owner->bank_ifsc ?? '')) !== '';
        if ($vpa === '' && !$hasBank) {
            $this->toManualReview($row, 'Vendor owner #' . $owner->id . ' has no bank account or UPI id on file; payout cannot be sent.');
            return;
        }

        try {
            $this->send($row, $owner, $service, $vpa, $hasBank);
        } catch (RazorpayXPayoutException $e) {
            // 4xx: Razorpay rejected the request itself (bad fund
            // account, bad details) — retrying the same call cannot
            // fix it. 5xx / network (code 0): transient, rethrow so
            // Laravel retries with backoff.
            $code = $e->statusCode();
            if ($code >= 400 && $code < 500) {
                $this->toManualReview($row, 'RazorpayX rejected the payout: ' . $e->getMessage());
                return;
            }
            Log::warning('ExecuteVendorPayout: transient failure for payout #' . $row->id . '; will retry.', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    /** After all retries are exhausted with no payout sent: loud manual review, never silent. */
    public function failed(\Throwable $exception): void
    {
        $row = VendorPayout::find($this->payoutId);
        if (!$row || $row->isTerminal() || !empty($row->payout_id)) {
            return;
        }
        Log::error('ExecuteVendorPayout: payout #' . $row->id . ' failed after all retries: ' . $exception->getMessage());
        $this->toManualReview($row, 'Payout failed after all retries: ' . $exception->getMessage());
    }

    private function send(VendorPayout $row, Owner $owner, RazorpayXPayoutService $service, string $vpa, bool $hasBank): void
    {
        $name = $this->recipientName($owner);
        $phone = $this->recipientPhone($owner);

        // A contact cannot be created without a phone number; a retry
        // cannot fix that, so go straight to manual review.
        if (empty($owner->razorpay_contact_id) && empty($owner->razorpay_fund_account_id) && $phone === '') {
            $this->toManualReview($row, 'Vendor owner #' . $owner->id . ' has no mobile number on file; a RazorpayX contact cannot be created.');
            return;
        }

        if (!empty($owner->razorpay_fund_account_id)) {
            // Stored fund account: plain payout, no onboarding calls.
            $payload = $service->buildPayoutPayload($row, $owner->razorpay_fund_account_id, $vpa ?: null);
            $service->createPayout($payload, $row->referenceId(), $row);
            $row->contact_id = $owner->razorpay_contact_id ?: $row->contact_id;
            $row->fund_account_id = $owner->razorpay_fund_account_id;
            $row->save();
            return;
        }

        if (!empty($owner->razorpay_contact_id)) {
            $fundAccount = $service->createFundAccount($owner->razorpay_contact_id, $this->fundAccountDetails($name, $owner, $vpa));
            $owner->razorpay_fund_account_id = $fundAccount['id'];
            $owner->save();
            $payload = $service->buildPayoutPayload($row, $fundAccount['id'], $vpa ?: null);
            $service->createPayout($payload, $row->referenceId(), $row);
            return;
        }

        if ($vpa !== '') {
            $contact = $service->createContact($this->contactDetails($name, $owner, $phone));
            $fundAccount = $service->createFundAccount($contact['id'], ['vpa' => ['address' => $vpa]]);
            $owner->razorpay_contact_id = $contact['id'];
            $owner->razorpay_fund_account_id = $fundAccount['id'];
            $owner->save();
            $payload = $service->buildPayoutPayload($row, $fundAccount['id'], $vpa);
            $service->createPayout($payload, $row->referenceId(), $row);
            return;
        }

        // Bank account, nothing stored: one composite call creates
        // contact + fund account + payout together.
        $payload = $service->buildCompositePayload($row, $this->contactDetails($name, $owner, $phone), [
            'name' => $name,
            'ifsc' => trim((string) $owner->bank_ifsc),
            'account_number' => trim((string) $owner->bank_account_number),
        ]);
        $service->createCompositePayout($payload, $row->referenceId(), $row);
        // sendPayout() stored the nested contact/fund ids on the row;
        // persist them on the owner so the next payout reuses them.
        $row->refresh();
        if (!empty($row->contact_id) || !empty($row->fund_account_id)) {
            $owner->razorpay_contact_id = $row->contact_id ?: $owner->razorpay_contact_id;
            $owner->razorpay_fund_account_id = $row->fund_account_id ?: $owner->razorpay_fund_account_id;
            $owner->save();
        }
    }

    private function recipientName(Owner $owner): string
    {
        $name = trim((string) ($owner->fullname ?? $owner->username ?? ''));
        if ($name === '') {
            $name = 'Vendor';
        }
        if (strlen($name) < 3) {
            $name = 'Vendor ' . $owner->id;
        }
        return substr($name, 0, 50);
    }

    private function recipientPhone(Owner $owner): string
    {
        $digits = preg_replace('/\D/', '', (string) ($owner->mobileNumber ?? $owner->mobile ?? ''));
        if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            $digits = substr($digits, 2);
        }
        return $digits;
    }

    private function contactDetails(string $name, Owner $owner, string $phone): array
    {
        if ($phone === '') {
            throw new RazorpayXPayoutException('Vendor owner #' . $owner->id . ' has no mobile number on file; a RazorpayX contact cannot be created.');
        }
        $contact = [
            'name' => $name,
            'contact' => $phone,
            'type' => 'vendor',
            'reference_id' => 'owner_' . $owner->id,
        ];
        if (filter_var($owner->email ?? '', FILTER_VALIDATE_EMAIL)) {
            $contact['email'] = $owner->email;
        }
        return $contact;
    }

    private function fundAccountDetails(string $name, Owner $owner, string $vpa): array
    {
        if ($vpa !== '') {
            return ['vpa' => ['address' => $vpa]];
        }
        return ['bank_account' => [
            'name' => $name,
            'ifsc' => trim((string) $owner->bank_ifsc),
            'account_number' => trim((string) $owner->bank_account_number),
        ]];
    }

    private function toManualReview(VendorPayout $row, string $reason): void
    {
        $row->status = VendorPayout::STATUS_MANUAL_REVIEW;
        $row->last_error = $reason;
        $row->save();
        Log::error('Vendor payout #' . $row->id . ' needs manual review: ' . $reason);
        try {
            $note = new AdminNotification();
            $note->owner_id = $row->owner_id ?? 0;
            $note->title = 'Manual review: vendor payout #' . $row->id . ' (₹' . $row->amount . '): ' . $reason;
            $note->save();
        } catch (\Throwable $e) {
            Log::warning('Could not queue vendor-payout manual-review notification: ' . $e->getMessage());
        }
    }
}
