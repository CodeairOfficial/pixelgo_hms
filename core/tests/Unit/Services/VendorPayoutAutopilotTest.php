<?php

namespace Tests\Unit\Services;

use App\Jobs\ExecuteVendorPayout;
use App\Models\AdminNotification;
use App\Models\Owner;
use App\Models\RazorpayTransfer;
use App\Models\Restaurant\RestaurantOrder;
use App\Models\VendorPayout;
use App\Services\RazorpayXPayoutException;
use App\Services\RazorpayXPayoutService;
use App\Services\VendorPayoutTrigger;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

/**
 * RazorpayX Payouts (Phase 3): autopilot wiring. Trigger (webhook →
 * payout row → job dispatched), job execution, RazorpayX webhook,
 * polling command, failed-payout retry. All RazorpayX HTTP is faked
 * with Http::fake() — no live keys, no real money, no network to
 * Razorpay. Test doubles exist only here, in the tests.
 */
class VendorPayoutAutopilotTest extends TestCase
{
    private RazorpayXPayoutService $service;
    private VendorPayoutTrigger $trigger;
    private array $ownerIds = [];
    private array $entityIds = [];
    private array $payoutIds = [];

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'razorpay.key' => 'rzp_test_x_key',
            'razorpay.secret' => 'rzp_test_x_secret',
            'razorpay.webhook_secret' => 'test_gateway_secret',
            'razorpay.x_account_number' => '7878780080316316',
            'razorpay.x_webhook_secret' => 'test_x_secret',
            'razorpay.x_poll_stuck_after_hours' => 24,
            'razorpay.x_max_send_attempts' => 3,
        ]);
        $this->service = new RazorpayXPayoutService();
        $this->trigger = new VendorPayoutTrigger($this->service);
    }

    protected function tearDown(): void
    {
        VendorPayout::whereIn('id', $this->payoutIds)->delete();
        VendorPayout::whereIn('owner_id', $this->ownerIds)->delete();
        RazorpayTransfer::whereIn('booking_id', $this->entityIds)->delete();
        RestaurantOrder::whereIn('id', $this->entityIds)->delete();
        DB::table('restaurant_order_payments')->whereIn('order_id', $this->entityIds)->delete();
        AdminNotification::whereIn('owner_id', $this->ownerIds)->delete();
        Owner::whereIn('id', $this->ownerIds)->delete();
        parent::tearDown();
    }

    private function makeOwner(array $overrides = []): Owner
    {
        $owner = new Owner();
        $owner->firstname = 'Test';
        $owner->lastname = 'Vendor';
        $owner->username = 'testvendor_' . uniqid();
        $owner->email = 'testvendor_' . uniqid() . '@example.com';
        $owner->password = bcrypt('secret');
        $owner->mobile = '9000090000';
        $owner->dial_code = '';
        $owner->bank_account_number = '12345678901';
        $owner->bank_ifsc = 'HDFC0001234';
        foreach ($overrides as $key => $value) {
            $owner->$key = $value;
        }
        $owner->save();
        $this->ownerIds[] = $owner->id;
        return $owner;
    }

    private function makeTransfer(int $ownerId, int $entityId, float $amount = 900.0, string $status = 'pending', ?string $account = 'acc_test_vendor_123', string $role = 'vendor'): RazorpayTransfer
    {
        $this->entityIds[] = $entityId;
        return RazorpayTransfer::create([
            'payment_log_id' => 0,
            'booking_id' => $entityId,
            'owner_id' => $ownerId,
            'transfer_id' => null,
            'amount' => $amount,
            'platform_fee_retained' => 100.0,
            'status' => $status,
            'transfer_role' => $role,
            'razorpay_account_id' => $account,
        ]);
    }

    private function makeRow(int $ownerId, float $amount = 900.0, string $status = 'pending', ?string $payoutId = null): VendorPayout
    {
        $row = VendorPayout::create([
            'owner_id' => $ownerId,
            'booking_id' => 9991,
            'entity_type' => 'booking',
            'transfer_role' => 'vendor',
            'amount' => $amount,
            'platform_fee_retained' => 100.0,
            'currency' => 'INR',
            'mode' => 'IMPS',
            'status' => $status,
            'payout_id' => $payoutId,
            'reference_id' => 'vp_tmp_' . uniqid(),
            'payment_id' => 'pay_test_9991',
        ]);
        $row->reference_id = $row->referenceId();
        $row->save();
        $this->payoutIds[] = $row->id;
        return $row;
    }

    private function runJob(VendorPayout $row): void
    {
        (new ExecuteVendorPayout($row->id))->handle($this->service);
    }

    private function sign(string $rawBody, string $secret): string
    {
        return hash_hmac('sha256', $rawBody, $secret);
    }

    // ---- Trigger ----

    public function test_trigger_creates_one_pending_row_per_pending_transfer(): void
    {
        $owner = $this->makeOwner();
        $entityId = random_int(900000, 999999);
        $t1 = $this->makeTransfer($owner->id, $entityId, 900.0, 'pending', 'acc_test_vendor_123', 'franchisee');
        $t2 = $this->makeTransfer($owner->id, $entityId, 100.0, 'pending', 'acc_test_vendor_123', 'brand');

        $created = $this->trigger->triggerForPayment('pay_test_1', $entityId, 'booking');

        $this->assertCount(2, $created);
        $this->assertSame($t1->id, $created[0]->razorpay_transfer_id);
        $this->assertSame('pending', $created[0]->status);
        $this->assertSame('vp_' . $created[0]->id, $created[0]->reference_id);
        $this->assertSame(900.0, (float) $created[0]->amount);
        $this->assertSame('franchisee', $created[0]->transfer_role);
        $this->assertSame('pay_test_1', $created[0]->payment_id);
        $this->assertSame($t2->id, $created[1]->razorpay_transfer_id);
        $this->assertSame('brand', $created[1]->transfer_role);
        $this->payoutIds = array_merge($this->payoutIds, array_map(fn ($r) => $r->id, $created));
    }

    public function test_trigger_is_idempotent_on_duplicate_webhook(): void
    {
        $owner = $this->makeOwner();
        $entityId = random_int(900000, 999999);
        $this->makeTransfer($owner->id, $entityId);

        $first = $this->trigger->triggerForPayment('pay_test_1', $entityId, 'booking');
        $this->assertCount(1, $first);
        $this->payoutIds[] = $first[0]->id;

        // A duplicate payment.captured (Razorpay retries webhooks)
        // must not create a second payout row for the same transfer.
        $second = $this->trigger->triggerForPayment('pay_test_1', $entityId, 'booking');
        $this->assertCount(0, $second);
        $this->assertSame(1, VendorPayout::where('razorpay_transfer_id', $first[0]->razorpay_transfer_id)->count());
    }

    public function test_trigger_skips_vendor_gateway_rows_without_platform_account(): void
    {
        $owner = $this->makeOwner();
        $entityId = random_int(900000, 999999);
        // Vendor-owned gateway orders create no transfer rows at all;
        // a row with no platform Route account is the same situation
        // and must never trigger a platform payout.
        $this->makeTransfer($owner->id, $entityId, 900.0, 'pending', null);

        $created = $this->trigger->triggerForPayment('pay_test_1', $entityId, 'booking');

        $this->assertCount(0, $created);
        $this->assertSame(0, VendorPayout::where('booking_id', $entityId)->count());
    }

    public function test_trigger_skips_non_pending_transfers_and_transfers_with_a_payout_row(): void
    {
        $owner = $this->makeOwner();
        $entityId = random_int(900000, 999999);
        // Route-paid rows are no longer pending: already settled via Route.
        $this->makeTransfer($owner->id, $entityId, 900.0, 'processed');
        // Pending row whose payout already failed: the trigger must not
        // auto-create a second row — retries go through the retry path.
        $entityId2 = random_int(900000, 999999);
        $t2 = $this->makeTransfer($owner->id, $entityId2);
        $failed = $this->makeRow($owner->id, 900.0, 'failed', 'pout_failed_1');
        $failed->razorpay_transfer_id = $t2->id;
        $failed->save();

        $this->assertCount(0, $this->trigger->triggerForPayment('pay_test_1', $entityId, 'booking'));
        $this->assertCount(0, $this->trigger->triggerForPayment('pay_test_1', $entityId2, 'booking'));
    }

    public function test_trigger_marks_sub_rupee_share_for_manual_review(): void
    {
        $owner = $this->makeOwner();
        $entityId = random_int(900000, 999999);
        $this->makeTransfer($owner->id, $entityId, 0.50);

        $created = $this->trigger->triggerForPayment('pay_test_1', $entityId, 'booking');

        $this->assertCount(1, $created);
        $this->assertSame('manual_review', $created[0]->status);
        $this->assertStringContainsString('₹1', $created[0]->last_error);
        $this->payoutIds[] = $created[0]->id;
    }

    // ---- Job ----

    public function test_job_sends_plain_payout_with_stored_fund_account(): void
    {
        $owner = $this->makeOwner([
            'razorpay_contact_id' => 'cont_stored',
            'razorpay_fund_account_id' => 'fa_stored',
        ]);
        $row = $this->makeRow($owner->id);
        Http::fake([
            'api.razorpay.com/v1/payouts' => Http::response([
                'id' => 'pout_job_1', 'status' => 'processing', 'fund_account_id' => 'fa_stored',
                'fees' => 590, 'tax' => 106,
            ], 200),
        ]);

        $this->runJob($row);

        Http::assertSentCount(1);
        Http::assertSent(function ($request) use ($row) {
            return $request->url() === 'https://api.razorpay.com/v1/payouts'
                && $request->hasHeader('X-Payout-Idempotency', $row->referenceId())
                && $request->data()['fund_account_id'] === 'fa_stored';
        });
        $row->refresh();
        $this->assertSame('pout_job_1', $row->payout_id);
        $this->assertSame('processing', $row->status);
        $this->assertSame('cont_stored', $row->contact_id);
    }

    public function test_job_creates_contact_and_fund_account_for_vpa(): void
    {
        $owner = $this->makeOwner(['upi_id' => 'vendor@okhdfcbank']);
        $row = $this->makeRow($owner->id);
        Http::fake([
            'api.razorpay.com/v1/contacts' => Http::response(['id' => 'cont_vpa', 'entity' => 'contact', 'active' => true], 200),
            'api.razorpay.com/v1/fund_accounts' => Http::response(['id' => 'fa_vpa', 'entity' => 'fund_account', 'active' => true], 200),
            'api.razorpay.com/v1/payouts' => Http::response(['id' => 'pout_vpa', 'status' => 'processing'], 200),
        ]);

        $this->runJob($row);

        Http::assertSentCount(3);
        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.razorpay.com/v1/fund_accounts'
                && $request->data()['account_type'] === 'vpa'
                && $request->data()['vpa']['address'] === 'vendor@okhdfcbank';
        });
        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.razorpay.com/v1/payouts'
                && $request->data()['mode'] === 'UPI';
        });
        $row->refresh();
        $this->assertSame('pout_vpa', $row->payout_id);
        $this->assertSame('cont_vpa', $owner->fresh()->razorpay_contact_id);
        $this->assertSame('fa_vpa', $owner->fresh()->razorpay_fund_account_id);
    }

    public function test_job_uses_composite_for_bank_with_no_stored_ids(): void
    {
        $owner = $this->makeOwner();
        $row = $this->makeRow($owner->id);
        Http::fake([
            'api.razorpay.com/v1/payouts' => Http::response([
                'id' => 'pout_comp_job', 'status' => 'processing',
                'contact' => ['id' => 'cont_comp'], 'fund_account' => ['id' => 'fa_comp'],
            ], 200),
        ]);

        $this->runJob($row);

        Http::assertSentCount(1);
        Http::assertSent(function ($request) {
            $data = $request->data();
            return $request->url() === 'https://api.razorpay.com/v1/payouts'
                && $data['fund_account']['account_type'] === 'bank_account'
                && $data['fund_account']['bank_account']['ifsc'] === 'HDFC0001234';
        });
        $row->refresh();
        $this->assertSame('pout_comp_job', $row->payout_id);
        $this->assertSame('cont_comp', $owner->fresh()->razorpay_contact_id);
        $this->assertSame('fa_comp', $owner->fresh()->razorpay_fund_account_id);
    }

    public function test_job_transient_failure_throws_for_retry_and_marks_send_failed(): void
    {
        $owner = $this->makeOwner();
        $row = $this->makeRow($owner->id);
        Http::fake([
            'api.razorpay.com/v1/payouts' => Http::response([
                'error' => ['code' => 'SERVER_ERROR', 'description' => 'Something went wrong.'],
            ], 500),
        ]);

        try {
            $this->runJob($row);
            $this->fail('Expected RazorpayXPayoutException on transient failure');
        } catch (RazorpayXPayoutException $e) {
            $this->assertSame(500, $e->statusCode());
        }

        $row->refresh();
        $this->assertSame('send_failed', $row->status);
        $this->assertNull($row->payout_id);
        $this->assertSame(1, (int) $row->attempts);
    }

    public function test_job_never_reposts_a_row_that_already_has_a_payout(): void
    {
        $owner = $this->makeOwner();
        $row = $this->makeRow($owner->id, 900.0, 'processing', 'pout_already_sent');
        Http::fake();

        $this->runJob($row);

        Http::assertNothingSent();
        $this->assertSame('processing', $row->fresh()->status);
        $this->assertSame('pout_already_sent', $row->fresh()->payout_id);
    }

    public function test_job_with_no_bank_details_goes_to_manual_review_without_http(): void
    {
        $owner = $this->makeOwner(['bank_account_number' => null, 'bank_ifsc' => null, 'upi_id' => null]);
        $row = $this->makeRow($owner->id);
        Http::fake();

        $this->runJob($row);

        Http::assertNothingSent();
        $row->refresh();
        $this->assertSame('manual_review', $row->status);
        $this->assertStringContainsString('no bank account', $row->last_error);
        $this->assertSame(1, AdminNotification::where('owner_id', $owner->id)->count());
    }

    public function test_job_4xx_goes_to_manual_review_without_throwing(): void
    {
        $owner = $this->makeOwner();
        $row = $this->makeRow($owner->id);
        Http::fake([
            'api.razorpay.com/v1/payouts' => Http::response([
                'error' => ['code' => 'BAD_REQUEST_ERROR', 'description' => 'The fund account is not active.'],
            ], 400),
        ]);

        $this->runJob($row); // must not throw: retrying cannot fix a 4xx

        $row->refresh();
        $this->assertSame('manual_review', $row->status);
        $this->assertStringContainsString('not active', $row->last_error);
    }

    // ---- Gap 1: pending row with a payout id must never re-POST ----

    public function test_pending_row_with_payout_id_is_never_posted_again(): void
    {
        $owner = $this->makeOwner();
        $row = $this->makeRow($owner->id, 900.0, 'pending', 'pout_pending_1');
        Http::fake();

        try {
            $this->service->createPayout($this->service->buildPayoutPayload($row, 'fa_test_123'), $row->referenceId(), $row);
            $this->fail('Expected RazorpayXPayoutException on re-POST of a row with a payout id');
        } catch (RazorpayXPayoutException $e) {
            $this->assertStringContainsString('already exists', $e->getMessage());
        }

        Http::assertNothingSent();
        $this->assertSame('pout_pending_1', $row->fresh()->payout_id);
        $this->assertSame(0, (int) $row->fresh()->attempts);
    }

    // ---- Failed-payout retry: new row, fresh key ----

    public function test_retry_creates_new_row_with_retry_link_and_fresh_key(): void
    {
        $owner = $this->makeOwner();
        $entityId = random_int(900000, 999999);
        $transfer = $this->makeTransfer($owner->id, $entityId);
        $failed = $this->makeRow($owner->id, 900.0, 'failed', 'pout_failed_9');
        $failed->razorpay_transfer_id = $transfer->id;
        $failed->save();

        $retry = $this->trigger->retryFailedPayout($failed);
        $this->payoutIds[] = $retry->id;

        $this->assertSame('pending', $retry->status);
        $this->assertSame($failed->id, (int) $retry->retry_of);
        $this->assertSame($transfer->id, (int) $retry->razorpay_transfer_id);
        $this->assertSame('vp_' . $retry->id, $retry->reference_id);
        $this->assertNotSame($failed->reference_id, $retry->reference_id);
        $this->assertNull($retry->payout_id);

        // While the retry row is active, a second retry is refused…
        try {
            $this->trigger->retryFailedPayout($failed);
            $this->fail('Expected refusal while an active retry row exists');
        } catch (RazorpayXPayoutException $e) {
            $this->assertStringContainsString('already has an active payout', $e->getMessage());
        }
        // …and the trigger still creates nothing for the transfer.
        $this->assertCount(0, $this->trigger->triggerForPayment('pay_test_1', $entityId, 'booking'));
        $this->assertSame(2, VendorPayout::where('razorpay_transfer_id', $transfer->id)->count());
    }

    public function test_retry_refuses_non_terminal_rows(): void
    {
        $owner = $this->makeOwner();
        $pending = $this->makeRow($owner->id, 900.0, 'pending');

        try {
            $this->trigger->retryFailedPayout($pending);
            $this->fail('Expected refusal for a non-terminal row');
        } catch (RazorpayXPayoutException $e) {
            $this->assertStringContainsString('Only a failed, reversed or manual-review payout', $e->getMessage());
        }
    }

    public function test_retry_command_creates_retry_row_and_dispatches_job(): void
    {
        Queue::fake();
        $owner = $this->makeOwner();
        $failed = $this->makeRow($owner->id, 900.0, 'failed', 'pout_failed_cmd');

        $this->artisan('payouts:retry', ['payout' => $failed->id])->assertExitCode(0);

        $retry = VendorPayout::where('retry_of', $failed->id)->first();
        $this->assertNotNull($retry);
        $this->payoutIds[] = $retry->id;
        Queue::assertPushed(ExecuteVendorPayout::class, function ($job) use ($retry) {
            return $job->payoutId === $retry->id;
        });
    }

    // ---- RazorpayX webhook ----

    private function postXWebhook(array $payload, ?string $secret = 'test_x_secret'): \Illuminate\Testing\TestResponse
    {
        $raw = json_encode($payload);
        $server = ['CONTENT_TYPE' => 'application/json'];
        if ($secret !== null) {
            $server['HTTP_X_RAZORPAY_SIGNATURE'] = $this->sign($raw, $secret);
        }
        return $this->call('POST', '/webhook/razorpayx', [], [], [], $server, $raw);
    }

    private function xPayload(string $event, string $payoutId, string $status, array $extra = []): array
    {
        return [
            'event' => $event,
            'payload' => ['payout' => ['entity' => array_merge([
                'id' => $payoutId, 'status' => $status,
            ], $extra)]],
        ];
    }

    public function test_x_webhook_valid_signature_updates_status_with_utr(): void
    {
        $owner = $this->makeOwner();
        $row = $this->makeRow($owner->id, 900.0, 'processing', 'pout_x_1');

        $response = $this->postXWebhook($this->xPayload('payout.processed', 'pout_x_1', 'processed', ['utr' => 'HDFCN00000000001']));

        $response->assertStatus(200);
        $row->refresh();
        $this->assertSame('processed', $row->status);
        $this->assertSame('HDFCN00000000001', $row->utr);
        $this->assertNotNull($row->processed_at);
    }

    public function test_x_webhook_bad_and_missing_signature_are_rejected(): void
    {
        $owner = $this->makeOwner();
        $row = $this->makeRow($owner->id, 900.0, 'processing', 'pout_x_2');

        $this->postXWebhook($this->xPayload('payout.processed', 'pout_x_2', 'processed'), 'wrong_secret')
            ->assertStatus(400);
        $this->postXWebhook($this->xPayload('payout.processed', 'pout_x_2', 'processed'), null)
            ->assertStatus(400);

        $this->assertSame('processing', $row->fresh()->status);
    }

    public function test_x_webhook_never_moves_terminal_row_backwards_but_allows_processed_to_reversed(): void
    {
        $owner = $this->makeOwner();
        $row = $this->makeRow($owner->id, 900.0, 'processed', 'pout_x_3');

        // Out-of-order late queued event: ignored, row stays processed.
        $this->postXWebhook($this->xPayload('payout.queued', 'pout_x_3', 'queued'))->assertStatus(200);
        $this->assertSame('processed', $row->fresh()->status);

        // Processed -> reversed is the one allowed terminal move.
        $this->postXWebhook($this->xPayload('payout.reversed', 'pout_x_3', 'reversed', [
            'status_details' => ['description' => 'Beneficiary bank rejected the payout.', 'source' => 'beneficiary_bank'],
        ]))->assertStatus(200);
        $row->refresh();
        $this->assertSame('reversed', $row->status);
        $this->assertNotNull($row->failed_at);

        // Reversed is terminal: a late processed event must not revive it.
        $this->postXWebhook($this->xPayload('payout.processed', 'pout_x_3', 'processed'))->assertStatus(200);
        $this->assertSame('reversed', $row->fresh()->status);
    }

    public function test_x_webhook_ignores_unknown_payout_id(): void
    {
        $this->postXWebhook($this->xPayload('payout.processed', 'pout_unknown', 'processed'))
            ->assertStatus(200);
    }

    // ---- Polling command ----

    public function test_poll_command_refetches_stuck_processing_row(): void
    {
        $owner = $this->makeOwner();
        $row = $this->makeRow($owner->id, 900.0, 'processing', 'pout_stuck_1');
        VendorPayout::where('id', $row->id)->update([
            'created_at' => now()->subHours(25), 'updated_at' => now()->subHours(25),
        ]);
        Http::fake([
            'api.razorpay.com/v1/payouts/pout_stuck_1' => Http::response([
                'id' => 'pout_stuck_1', 'status' => 'processed', 'utr' => 'HDFCN00000000001',
            ], 200),
        ]);

        $this->artisan('payouts:poll-stuck')->assertExitCode(0);

        $row->refresh();
        $this->assertSame('processed', $row->status);
        $this->assertSame('HDFCN00000000001', $row->utr);
    }

    public function test_poll_command_redispatches_send_failed_and_escalates_after_max_attempts(): void
    {
        Queue::fake();
        $owner = $this->makeOwner();
        $retryable = $this->makeRow($owner->id, 900.0, 'send_failed');
        $retryable->attempts = 1;
        $retryable->save();
        // Phase 4: the poller only re-dispatches send_failed rows
        // whose last attempt is older than the job backoff (900s).
        VendorPayout::where('id', $retryable->id)->update(['updated_at' => now()->subMinutes(16)]);
        $exhausted = $this->makeRow($owner->id, 900.0, 'send_failed');
        $exhausted->attempts = 3;
        $exhausted->last_error = 'Connection timed out.';
        $exhausted->save();

        $this->artisan('payouts:poll-stuck')->assertExitCode(0);

        Queue::assertPushed(ExecuteVendorPayout::class, function ($job) use ($retryable) {
            return $job->payoutId === $retryable->id;
        });
        $this->assertSame('manual_review', $exhausted->fresh()->status);
        $this->assertSame(1, AdminNotification::where('owner_id', $owner->id)->count());
    }

    // ---- End to end (faked RazorpayX HTTP) ----

    public function test_webhook_payment_captured_creates_payout_row_and_dispatches_job(): void
    {
        Queue::fake();
        $owner = $this->makeOwner();
        $order = RestaurantOrder::create([
            'vendor_id' => $owner->id, 'mode' => 'dine-in',
            'grand_total' => 1000.0, 'paid_amount' => 0.0,
        ]);
        $this->entityIds[] = $order->id;
        $transfer = $this->makeTransfer($owner->id, $order->id);

        $payload = [
            'event' => 'payment.captured',
            'payload' => [
                'payment' => ['entity' => ['id' => 'pay_e2e_1', 'order_id' => 'order_e2e_1', 'amount' => 100000]],
                'order' => ['entity' => ['id' => 'order_e2e_1', 'receipt' => 'restaurant_' . $order->id]],
            ],
        ];
        $raw = json_encode($payload);
        $response = $this->call('POST', '/webhook/razorpay/global', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_RAZORPAY_SIGNATURE' => $this->sign($raw, 'test_gateway_secret'),
        ], $raw);

        $response->assertStatus(200);
        $payout = VendorPayout::where('razorpay_transfer_id', $transfer->id)->first();
        $this->assertNotNull($payout, 'payment.captured must create a payout row for the pending transfer');
        $this->payoutIds[] = $payout->id;
        $this->assertSame('pending', $payout->status);
        $this->assertSame('pay_e2e_1', $payout->payment_id);
        $this->assertSame('restaurant_order', $payout->entity_type);
        Queue::assertPushed(ExecuteVendorPayout::class, function ($job) use ($payout) {
            return $job->payoutId === $payout->id;
        });

        // Job executes against faked RazorpayX: composite payout -> processing.
        Http::fake([
            'api.razorpay.com/v1/payouts' => Http::response([
                'id' => 'pout_e2e', 'status' => 'processing',
                'contact' => ['id' => 'cont_e2e'], 'fund_account' => ['id' => 'fa_e2e'],
            ], 200),
        ]);
        $this->runJob($payout->fresh());
        $payout->refresh();
        $this->assertSame('pout_e2e', $payout->payout_id);
        $this->assertSame('processing', $payout->status);

        // Status webhook moves the row to processed with a UTR.
        $this->postXWebhook($this->xPayload('payout.processed', 'pout_e2e', 'processed', ['utr' => 'HDFCN00000000001']))
            ->assertStatus(200);
        $payout->refresh();
        $this->assertSame('processed', $payout->status);
        $this->assertSame('HDFCN00000000001', $payout->utr);
        $this->assertNotNull($payout->processed_at);
    }
}
