<?php

namespace App\Console\Commands;

use App\Jobs\ExecuteVendorPayout;
use App\Models\VendorPayout;
use App\Services\VendorPayoutTrigger;
use Illuminate\Console\Command;

/**
 * Phase 3 failed-payout retry (extended Phase 4: manual-review rows
 * too — the source row is superseded as cancelled first, see
 * VendorPayoutTrigger::retryFailedPayout): a genuinely failed,
 * reversed or manual-review payout is re-paid as a NEW
 * vendor_payouts row (retry_of links the dead row) with a fresh
 * idempotency key — Razorpay would replay the original payout under
 * the old key. Usage:
 *   php artisan payouts:retry <payout_id>
 */
class RetryVendorPayout extends Command
{
    protected $signature = 'payouts:retry {payout : The vendor_payouts id of the failed, reversed or manual-review payout}';
    protected $description = 'Retry a failed, reversed or manual-review vendor payout as a new payout row.';

    public function handle(): int
    {
        $row = VendorPayout::find((int) $this->argument('payout'));
        if (!$row) {
            $this->error('No vendor payout with that id.');
            return self::FAILURE;
        }

        try {
            $retry = app(VendorPayoutTrigger::class)->retryFailedPayout($row);
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
            return self::FAILURE;
        }

        ExecuteVendorPayout::dispatch($retry->id);
        $this->info("Retry payout #{$retry->id} created for failed payout #{$row->id} (transfer #{$row->razorpay_transfer_id}) and dispatched.");

        return self::SUCCESS;
    }
}
