<?php

namespace App\Console\Commands;

use App\Jobs\ExecuteVendorPayout;
use App\Models\BarOrder;
use App\Models\Booking;
use App\Models\EventBooking;
use App\Models\PaymentLog;
use App\Models\RazorpayTransfer;
use App\Models\ResortBooking;
use App\Models\Restaurant\RestaurantOrder;
use App\Models\VendorPayout;
use App\Services\VendorPayoutTrigger;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Phase 4 reconciliation safety net (hourly, same schedule as the
 * poller): a payment.captured webhook whose trigger failed mid-loop
 * leaves a pending RazorpayTransfer row with NO vendor_payouts row
 * — money the platform collected but never scheduled to pay out.
 * The poller cannot see it (it only scans vendor_payouts rows), so
 * this scan finds those orphans, creates the missing payout row
 * through the same trigger path (same idempotency: any existing
 * payout row for the transfer means "not an orphan") and dispatches
 * the job. Orphans are logged loudly — one should never exist.
 */
class ReconcileMissingPayouts extends Command
{
    protected $signature = 'payouts:reconcile-missing';
    protected $description = 'Create missing RazorpayX payout rows for pending transfers and dispatch them.';

    public function handle(): int
    {
        $trigger = app(VendorPayoutTrigger::class);
        $orphans = RazorpayTransfer::where('status', 'pending')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))->from('vendor_payouts')
                    ->whereColumn('vendor_payouts.razorpay_transfer_id', 'razorpay_transfers.id');
            })
            ->get();

        $created = 0;
        $dispatched = 0;
        foreach ($orphans as $transfer) {
            Log::warning('Payout reconciliation: transfer #' . $transfer->id . ' (booking #' . $transfer->booking_id . ', ₹' . $transfer->amount . ') has no payout row; creating one.');
            $log = $transfer->payment_log_id ? PaymentLog::find($transfer->payment_log_id) : null;
            try {
                $row = $trigger->createPayoutForTransfer(
                    $transfer,
                    (string) ($log?->transaction_id ?? ''),
                    $this->entityTypeFor($transfer)
                );
            } catch (\Throwable $e) {
                Log::error('Payout reconciliation failed for transfer #' . $transfer->id . ': ' . $e->getMessage());
                continue;
            }
            if (!$row) {
                continue; // Skipped: vendor-gateway row, or a payout row appeared meanwhile.
            }
            $created++;
            if ($row->status === VendorPayout::STATUS_PENDING) {
                ExecuteVendorPayout::dispatch($row->id);
                $dispatched++;
            }
        }

        $this->info("Reconciled {$created} missing payout row(s), dispatched {$dispatched} job(s).");

        return self::SUCCESS;
    }

    /**
     * entity_type is display-only (payout execution never reads it)
     * and no transfer column stores it, so it is resolved by which
     * entity table holds the booking id.
     * shortcut: ids collide across entity tables, so a rare orphan
     * can be mislabelled here; upgrade by storing entity_type on
     * razorpay_transfers at split time if that ever matters.
     */
    private function entityTypeFor(RazorpayTransfer $transfer): string
    {
        if (EventBooking::find($transfer->booking_id)) {
            return 'event_booking';
        }
        if (Booking::find($transfer->booking_id)) {
            return 'booking';
        }
        if (RestaurantOrder::find($transfer->booking_id)) {
            return 'restaurant_order';
        }
        if (ResortBooking::find($transfer->booking_id)) {
            return 'resort_booking';
        }
        if (BarOrder::find($transfer->booking_id)) {
            return 'bar_order';
        }
        return 'booking';
    }
}
