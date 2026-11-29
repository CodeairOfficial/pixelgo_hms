<?php

namespace App\Console\Commands;

use App\Constants\Status;
use App\Models\Owner;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class AutoRenewSubscriptions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscription:auto-renew';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically renew subscriptions for owners with autopay enabled';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting auto-renewal process...');
        
        // Find owners whose subscriptions expire today and have autopay enabled
        $expiredOwners = Owner::where('auto_payment', 1)
            ->whereNotNull('razorpay_customer_id')
            ->whereDate('expire_at', '<=', now())
            ->where('status', Status::USER_ACTIVE)
            ->get();

        $this->info("Found {$expiredOwners->count()} owners for auto-renewal");

        foreach ($expiredOwners as $owner) {
            $this->renewSubscription($owner);
        }

        $this->info('Auto-renewal process completed.');
    }

    /**
     * Group 3 (FA-207): the old version called a payment-create method
     * which does not exist in the Razorpay SDK, so every run failed and
     * then DISABLED the owner's autopay for a charge that was never made.
     * No checkout in this codebase stores a saved card token, so there is
     * nothing real to charge against. Until Razorpay Subscriptions with a
     * saved payment method is built (see shortcut below), this command
     * renews nothing: it only reports the due owners so they can renew
     * manually, and leaves their subscription and autopay untouched.
     *
     * shortcut: real auto-renew needs Razorpay Subscriptions (plan +
     * subscription created at checkout, saved card token stored, charge
     * on subscription.charged webhook); build that before re-enabling
     * automatic charging here.
     */
    private function renewSubscription($owner)
    {
        $message = "Auto-renew skipped for owner {$owner->username} (id {$owner->id}): no saved payment method on file; subscription expires {$owner->expire_at}. Owner must renew manually.";
        $this->warn($message);
        Log::warning('Auto-renew skipped: no saved payment method.', [
            'owner_id' => $owner->id,
            'expire_at' => (string) $owner->expire_at,
        ]);
    }
}
