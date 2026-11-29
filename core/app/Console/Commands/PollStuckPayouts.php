<?php

namespace App\Console\Commands;

use App\Jobs\ExecuteVendorPayout;
use App\Models\AdminNotification;
use App\Models\VendorPayout;
use App\Services\RazorpayXPayoutService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * Phase 3 reconciliation safety net (hourly): re-fetch every payout
 * stuck in queued/processing beyond the configured window, and
 * re-dispatch send_failed rows with the SAME idempotency key (the
 * service reuses the row's reference_id, so a retry can never
 * double-pay). Stuck or failed payouts are logged loudly and raise
 * an AdminNotification — nothing is silently unpaid.
 *
 * A payout in `processing` may legitimately sit there up to T+3
 * working days (NPCI deemed-success), so the alert threshold for
 * processing rows is 72h, not the poll window.
 */
class PollStuckPayouts extends Command
{
    protected $signature = 'payouts:poll-stuck';
    protected $description = 'Re-fetch stuck RazorpayX payouts and retry failed sends.';

    private const STUCK_ALERT_AFTER_HOURS = 72;

    public function handle(): int
    {
        $service = app(RazorpayXPayoutService::class);
        $stuckAfterHours = (int) config('razorpay.x_poll_stuck_after_hours', 24);
        $maxAttempts = (int) config('razorpay.x_max_send_attempts', 3);

        $stuck = VendorPayout::whereIn('status', [VendorPayout::STATUS_QUEUED, VendorPayout::STATUS_PROCESSING])
            ->whereNotNull('payout_id')
            ->where('updated_at', '<', now()->subHours($stuckAfterHours))
            ->get();

        $synced = 0;
        foreach ($stuck as $row) {
            try {
                $remote = $service->fetchPayout((string) $row->payout_id);
                $service->applyRemoteStatus($row, $remote);
                $synced++;
            } catch (\Throwable $e) {
                Log::warning('Stuck-payout poll failed for payout #' . $row->id . ' (' . $row->payout_id . '): ' . $e->getMessage());
                continue;
            }
            $row->refresh();
            // Age is measured from creation: applyRemoteStatus above
            // refreshes updated_at on every poll, so updated_at can
            // never show how long the payout has been stuck.
            if ($row->status === VendorPayout::STATUS_PROCESSING && $row->created_at < now()->subHours(self::STUCK_ALERT_AFTER_HOURS)) {
                $this->alertStuck($row, 'Vendor payout #' . $row->id . ' (' . $row->payout_id . ') has been processing for over 72 hours.');
            } elseif ($row->status === VendorPayout::STATUS_QUEUED) {
                Log::warning('Vendor payout #' . $row->id . ' (' . $row->payout_id . ') is still queued — check the RazorpayX balance / bank downtime.');
            }
            if ($row->isTerminal() && in_array($row->status, [VendorPayout::STATUS_REVERSED, VendorPayout::STATUS_FAILED], true)) {
                $this->alertStuck($row, 'Vendor payout ' . $row->status . ' (found by poller): payout #' . $row->id . ' (₹' . $row->amount . ') for owner #' . $row->owner_id . '. ' . ($row->last_error ?? ''));
            }
        }

        // Phase 4: the job retries with backoff 60/300/900s, so a
        // send_failed row younger than the longest backoff may still
        // have its own Laravel retry pending — re-dispatching it now
        // would run two jobs for one row (duplicate contact /
        // fund-account creation). Only rows whose last attempt is
        // older than the backoff window are re-dispatched. updated_at
        // is the last-attempt time: sendPayout() saves the row on
        // every failed send. Escalation (max attempts reached) is
        // not a re-send, so it is never delayed by the backoff.
        $backoffSeconds = max((new ExecuteVendorPayout(0))->backoff);
        $failedSends = VendorPayout::where('status', VendorPayout::STATUS_SEND_FAILED)
            ->whereNull('payout_id')
            ->get();

        $redispatched = 0;
        foreach ($failedSends as $row) {
            if ((int) $row->attempts >= $maxAttempts) {
                $row->status = VendorPayout::STATUS_MANUAL_REVIEW;
                $row->last_error = ($row->last_error ?? 'Send failed.') . ' Max send attempts (' . $maxAttempts . ') reached.';
                $row->save();
                Log::error('Vendor payout #' . $row->id . ' reached max send attempts; moved to manual review.');
                $this->alertStuck($row, 'Vendor payout #' . $row->id . ' (₹' . $row->amount . ') reached max send attempts and needs manual review.');
                continue;
            }
            if ($row->updated_at >= now()->subSeconds($backoffSeconds)) {
                continue;
            }
            ExecuteVendorPayout::dispatch($row->id);
            $redispatched++;
        }

        $this->info("Polled {$synced} stuck payout(s), re-dispatched {$redispatched} failed send(s).");

        return self::SUCCESS;
    }

    private function alertStuck(VendorPayout $row, string $title): void
    {
        Log::warning($title);
        try {
            $note = new AdminNotification();
            $note->owner_id = $row->owner_id ?? 0;
            $note->title = $title;
            $note->save();
        } catch (\Throwable $e) {
            Log::warning('Could not queue stuck-payout admin notification: ' . $e->getMessage());
        }
    }
}
