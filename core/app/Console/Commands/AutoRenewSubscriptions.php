<?php

namespace App\Console\Commands;

use App\Constants\Status;
use App\Models\Deposit;
use App\Models\Owner;
use App\Models\Transaction;
use Illuminate\Console\Command;
use Razorpay\Api\Api;
use Carbon\Carbon;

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
            try {
                $this->renewSubscription($owner);
                $this->info("Successfully renewed subscription for owner: {$owner->username}");
            } catch (\Exception $e) {
                $this->error("Failed to renew subscription for owner {$owner->username}: " . $e->getMessage());
                $this->markAutoPayFailed($owner);
            }
        }

        $this->info('Auto-renewal process completed.');
    }

    private function renewSubscription($owner)
    {
        $monthlyAmount = gs('bill_per_month');
        
        try {
            $api = new Api(config('razorpay.key'), config('razorpay.secret'));
            
            // Create payment for 1 month subscription
            $paymentData = [
                'amount' => $monthlyAmount * 100, // Amount in paise
                'currency' => 'INR',
                'customer_id' => $owner->razorpay_customer_id,
                'description' => 'Auto-renewal subscription payment',
                'notes' => [
                    'owner_id' => $owner->id,
                    'auto_renewal' => true
                ]
            ];

            // Create payment (this would typically use saved payment method)
            $payment = $api->payment->create($paymentData);
            
            if ($payment['status'] === 'captured' || $payment['status'] === 'authorized') {
                // Create deposit record
                $deposit = new Deposit();
                $deposit->owner_id = $owner->id;
                $deposit->method_code = 0;
                $deposit->method_currency = gs('cur_text');
                $deposit->amount = $monthlyAmount;
                $deposit->charge = 0;
                $deposit->rate = 1;
                $deposit->final_amount = $monthlyAmount;
                $deposit->btc_amo = 0;
                $deposit->btc_wallet = '';
                $deposit->trx = getTrx();
                $deposit->pay_for_month = 1;
                $deposit->status = Status::PAYMENT_SUCCESS;
                $deposit->save();

                // Extend subscription
                $owner->expire_at = $owner->expire_at->addMonth();
                $owner->save();

                // Create transaction record
                $transaction = new Transaction();
                $transaction->owner_id = $owner->id;
                $transaction->amount = $monthlyAmount;
                $transaction->post_balance = $owner->balance;
                $transaction->charge = 0;
                $transaction->trx_type = '-';
                $transaction->details = 'Auto-renewal subscription payment via Razorpay';
                $transaction->trx = $deposit->trx;
                $transaction->remark = 'auto_subscription_payment';
                $transaction->save();

                // Send notification
                notify($owner, 'AUTO_SUBSCRIPTION_RENEWED', [
                    'amount' => showAmount($monthlyAmount, currencyFormat: false),
                    'expire_at' => showDateTime($owner->expire_at, 'd M, Y'),
                    'trx' => $transaction->trx
                ]);
            } else {
                throw new \Exception('Payment failed with status: ' . $payment['status']);
            }
        } catch (\Exception $e) {
            throw $e;
        }
    }

    private function markAutoPayFailed($owner)
    {
        // Disable autopay after failure
        $owner->auto_payment = 0;
        $owner->save();

        // Send failure notification
        notify($owner, 'AUTO_SUBSCRIPTION_FAILED', [
            'username' => $owner->username,
            'expire_at' => showDateTime($owner->expire_at, 'd M, Y')
        ]);
    }
}
