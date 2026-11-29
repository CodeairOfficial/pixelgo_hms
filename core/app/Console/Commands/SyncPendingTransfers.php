<?php

namespace App\Console\Commands;

use App\Models\PaymentLog;
use App\Models\RazorpayTransfer;
use App\Services\RazorpayVerifyService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * Phase 1: scheduled retry of pending transfers. A pending transfer
 * used to wait for a guest to hit a verify endpoint; this command
 * re-syncs proof from Razorpay every 15 minutes instead. Transfers
 * with no PaymentLog / payment id are skipped (nothing to fetch
 * proof from yet).
 */
class SyncPendingTransfers extends Command
{
    protected $signature = 'transfers:sync-pending';
    protected $description = 'Sync proof for pending Razorpay Route transfers from Razorpay.';

    public function handle(): int
    {
        $service = app(RazorpayVerifyService::class);
        $transfers = RazorpayTransfer::whereIn('status', ['pending', 'manual_review'])
            ->where('payment_log_id', '>', 0)
            ->get();

        $synced = 0;
        $skipped = 0;
        foreach ($transfers as $transfer) {
            $log = PaymentLog::find($transfer->payment_log_id);
            $paymentId = $log?->transaction_id;
            if (!$paymentId) {
                $skipped++;
                continue;
            }
            try {
                $service->syncTransfer($transfer, (string) $paymentId, (int) $transfer->payment_log_id);
                $synced++;
            } catch (\Throwable $e) {
                Log::warning('Scheduled pending-transfer sync failed for transfer #' . $transfer->id . ': ' . $e->getMessage());
            }
        }

        $this->info("Synced {$synced} pending transfer(s), skipped {$skipped} without a payment id.");

        return self::SUCCESS;
    }
}
