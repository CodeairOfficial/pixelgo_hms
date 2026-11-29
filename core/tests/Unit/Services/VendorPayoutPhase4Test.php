<?php

namespace Tests\Unit\Services;

use App\Jobs\ExecuteVendorPayout;
use App\Models\Admin;
use App\Models\AdminNotification;
use App\Models\Owner;
use App\Models\RazorpayTransfer;
use App\Models\VendorPayout;
use App\Services\RazorpayXPayoutService;
use App\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

/**
 * RazorpayX Payouts (Phase 4): admin list + retry, poller age
 * filter, reconciliation scan, loud-failure gaps. All RazorpayX HTTP
 * is faked with Http::fake() — no live keys, no real money, no
 * network to Razorpay. Test doubles exist only here, in the tests.
 */
class VendorPayoutPhase4Test extends TestCase
{
    private RazorpayXPayoutService $service;
    private array $ownerIds = [];
    private array $payoutIds = [];
    private array $entityIds = [];
    private ?int $adminId = null;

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
    }

    protected function tearDown(): void
    {
        VendorPayout::whereIn('id', $this->payoutIds)->delete();
        VendorPayout::whereIn('owner_id', $this->ownerIds)->delete();
        RazorpayTransfer::whereIn('booking_id', $this->entityIds)->delete();
        AdminNotification::whereIn('owner_id', $this->ownerIds)->delete();
        Owner::whereIn('id', $this->ownerIds)->delete();
        if ($this->adminId) {
            Admin::where('id', $this->adminId)->delete();
        }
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

    private function makeAdmin(): Admin
    {
        $admin = Admin::create([
            'name' => 'Phase4 Admin',
            'username' => 'phase4admin_' . uniqid(),
            'email' => 'phase4admin_' . uniqid() . '@example.com',
            'password' => bcrypt('secret'),
        ]);
        $this->adminId = $admin->id;
        return $admin;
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

    private function makeTransfer(int $ownerId, int $entityId, float $amount = 900.0, ?string $account = 'acc_test_vendor_123'): RazorpayTransfer
    {
        $this->entityIds[] = $entityId;
        return RazorpayTransfer::create([
            'payment_log_id' => 0,
            'booking_id' => $entityId,
            'owner_id' => $ownerId,
            'transfer_id' => null,
            'amount' => $amount,
            'platform_fee_retained' => 100.0,
            'status' => 'pending',
            'transfer_role' => 'vendor',
            'razorpay_account_id' => $account,
        ]);
    }

    private function asAdmin()
    {
        return $this->actingAs($this->makeAdmin(), 'admin');
    }

    private function sign(string $rawBody, string $secret): string
    {
        return hash_hmac('sha256', $rawBody, $secret);
    }

    private function postXWebhook(array $payload)
    {
        $raw = json_encode($payload);
        return $this->call('POST', '/webhook/razorpayx', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_RAZORPAY_SIGNATURE' => $this->sign($raw, 'test_x_secret'),
        ], $raw);
    }

    // ---- Admin list ----

    public function test_admin_list_shows_failed_row_and_filters_by_status(): void
    {
        $owner = $this->makeOwner();
        $failed = $this->makeRow($owner->id, 900.0, 'failed', 'pout_failed_list');
        $processed = $this->makeRow($owner->id, 500.0, 'processed', 'pout_processed_list');

        $response = $this->asAdmin()->get(route('admin.payouts.list', ['status' => 'failed']));

        $response->assertStatus(200);
        $response->assertSee('pout_failed_list');
        $response->assertSee('Retry Payout');
        $response->assertDontSee('pout_processed_list');
        $this->assertSame($failed->id, $response->viewData('payouts')->first()->id);
        $this->assertSame(1, $response->viewData('payouts')->total());
    }

    public function test_admin_list_shows_attention_banner_when_failed_rows_exist(): void
    {
        $owner = $this->makeOwner();
        $this->makeRow($owner->id, 900.0, 'manual_review');

        $response = $this->asAdmin()->get(route('admin.payouts.list'));

        $response->assertStatus(200);
        $response->assertSee('needs attention');
        $response->assertSee('Manual Review: 1');
        $this->assertSame(1, $response->viewData('attentionTotal'));
    }

    public function test_admin_list_requires_admin_login(): void
    {
        $this->get(route('admin.payouts.list'))->assertRedirect();
    }

    // ---- Admin retry ----

    public function test_admin_retry_creates_new_row_and_dispatches_job(): void
    {
        Queue::fake();
        $owner = $this->makeOwner();
        $failed = $this->makeRow($owner->id, 900.0, 'failed', 'pout_failed_retry');
        $failed->razorpay_transfer_id = $this->makeTransfer($owner->id, random_int(900000, 999999))->id;
        $failed->save();

        $response = $this->asAdmin()->withoutMiddleware(VerifyCsrfToken::class)
            ->post(route('admin.payouts.retry', $failed->id));

        $response->assertRedirect(route('admin.payouts.list'));
        $retry = VendorPayout::where('retry_of', $failed->id)->first();
        $this->assertNotNull($retry, 'retry must create a new payout row linked to the failed row');
        $this->payoutIds[] = $retry->id;
        $this->assertSame('pending', $retry->status);
        $this->assertSame($failed->razorpay_transfer_id, $retry->razorpay_transfer_id);
        $this->assertNotSame($failed->reference_id, $retry->reference_id);
        $this->assertSame('failed', $failed->fresh()->status, 'the failed source row stays failed');
        Queue::assertPushed(ExecuteVendorPayout::class, function ($job) use ($retry) {
            return $job->payoutId === $retry->id;
        });
    }

    public function test_admin_retry_of_manual_review_row_supersedes_source_as_cancelled(): void
    {
        Queue::fake();
        $owner = $this->makeOwner();
        $review = $this->makeRow($owner->id, 900.0, 'manual_review');
        $review->razorpay_transfer_id = $this->makeTransfer($owner->id, random_int(900000, 999999))->id;
        $review->save();

        $response = $this->asAdmin()->withoutMiddleware(VerifyCsrfToken::class)
            ->post(route('admin.payouts.retry', $review->id));

        $response->assertRedirect(route('admin.payouts.list'));
        $this->assertSame('cancelled', $review->fresh()->status);
        $retry = VendorPayout::where('retry_of', $review->id)->first();
        $this->assertNotNull($retry);
        $this->payoutIds[] = $retry->id;
        $this->assertSame('pending', $retry->status);
        $this->assertSame(1, VendorPayout::where('razorpay_transfer_id', $review->razorpay_transfer_id)
            ->whereIn('status', VendorPayout::ACTIVE_STATUSES)->count());
    }

    public function test_admin_retry_refuses_non_retryable_row(): void
    {
        Queue::fake();
        $owner = $this->makeOwner();
        $processed = $this->makeRow($owner->id, 900.0, 'processed', 'pout_processed_retry');

        $this->asAdmin()->withoutMiddleware(VerifyCsrfToken::class)
            ->post(route('admin.payouts.retry', $processed->id))
            ->assertRedirect();

        $this->assertSame(0, VendorPayout::where('retry_of', $processed->id)->count());
        Queue::assertNotPushed(ExecuteVendorPayout::class);
    }

    // ---- Poller age filter ----

    public function test_poll_command_skips_send_failed_row_inside_backoff_window(): void
    {
        Queue::fake();
        $owner = $this->makeOwner();
        $fresh = $this->makeRow($owner->id, 900.0, 'send_failed');
        $fresh->attempts = 1;
        $fresh->save();
        $old = $this->makeRow($owner->id, 900.0, 'send_failed');
        $old->attempts = 1;
        $old->save();
        VendorPayout::where('id', $old->id)->update(['updated_at' => now()->subMinutes(16)]);

        $this->artisan('payouts:poll-stuck')->assertExitCode(0);

        Queue::assertPushed(ExecuteVendorPayout::class, function ($job) use ($old) {
            return $job->payoutId === $old->id;
        });
        Queue::assertNotPushed(ExecuteVendorPayout::class, function ($job) use ($fresh) {
            return $job->payoutId === $fresh->id;
        });
    }

    public function test_poll_command_still_escalates_exhausted_row_inside_backoff_window(): void
    {
        Queue::fake();
        $owner = $this->makeOwner();
        $exhausted = $this->makeRow($owner->id, 900.0, 'send_failed');
        $exhausted->attempts = 3;
        $exhausted->last_error = 'Connection timed out.';
        $exhausted->save();

        $this->artisan('payouts:poll-stuck')->assertExitCode(0);

        $this->assertSame('manual_review', $exhausted->fresh()->status);
        Queue::assertNotPushed(ExecuteVendorPayout::class);
    }

    // ---- Reconciliation scan ----

    public function test_reconcile_scan_creates_missing_row_and_dispatches_job(): void
    {
        Queue::fake();
        $owner = $this->makeOwner();
        $transfer = $this->makeTransfer($owner->id, random_int(900000, 999999));

        $this->artisan('payouts:reconcile-missing')->assertExitCode(0);

        $row = VendorPayout::where('razorpay_transfer_id', $transfer->id)->first();
        $this->assertNotNull($row, 'pending transfer with no payout row must get one');
        $this->payoutIds[] = $row->id;
        $this->assertSame('pending', $row->status);
        $this->assertSame('vp_' . $row->id, $row->reference_id);
        $this->assertSame(900.0, (float) $row->amount);
        Queue::assertPushed(ExecuteVendorPayout::class, function ($job) use ($row) {
            return $job->payoutId === $row->id;
        });
    }

    public function test_reconcile_scan_leaves_transfer_with_existing_row_untouched(): void
    {
        Queue::fake();
        $owner = $this->makeOwner();
        $transfer = $this->makeTransfer($owner->id, random_int(900000, 999999));
        $existing = $this->makeRow($owner->id, 900.0, 'failed', 'pout_failed_reconcile');
        $existing->razorpay_transfer_id = $transfer->id;
        $existing->save();

        $this->artisan('payouts:reconcile-missing')->assertExitCode(0);

        $this->assertSame(1, VendorPayout::where('razorpay_transfer_id', $transfer->id)->count());
        Queue::assertNotPushed(ExecuteVendorPayout::class);
    }

    public function test_reconcile_scan_skips_vendor_gateway_transfer(): void
    {
        Queue::fake();
        $owner = $this->makeOwner();
        $this->makeTransfer($owner->id, random_int(900000, 999999), 900.0, null);

        $this->artisan('payouts:reconcile-missing')->assertExitCode(0);

        $this->assertSame(0, VendorPayout::where('owner_id', $owner->id)->count());
        Queue::assertNotPushed(ExecuteVendorPayout::class);
    }

    // ---- End to end (faked RazorpayX HTTP, localhost app) ----

    public function test_e2e_failed_payout_listed_retried_from_admin_then_processed_with_utr(): void
    {
        $owner = $this->makeOwner();
        $transfer = $this->makeTransfer($owner->id, random_int(900000, 999999));
        $failed = $this->makeRow($owner->id, 900.0, 'failed', 'pout_failed_e2e4');
        $failed->razorpay_transfer_id = $transfer->id;
        $failed->save();

        // Failed payout appears in the admin list.
        $this->asAdmin()->get(route('admin.payouts.list', ['status' => 'failed']))
            ->assertStatus(200)
            ->assertSee('pout_failed_e2e4')
            ->assertSee('Retry Payout');

        // Manual retry from the list: new row, job executes inline
        // (sync queue locally) against faked RazorpayX -> processing.
        Http::fake([
            'api.razorpay.com/v1/payouts' => Http::response([
                'id' => 'pout_e2e4', 'status' => 'processing',
                'contact' => ['id' => 'cont_e2e4'], 'fund_account' => ['id' => 'fa_e2e4'],
            ], 200),
        ]);
        $this->asAdmin()->withoutMiddleware(VerifyCsrfToken::class)
            ->post(route('admin.payouts.retry', $failed->id))
            ->assertRedirect(route('admin.payouts.list'));

        $retry = VendorPayout::where('retry_of', $failed->id)->first();
        $this->assertNotNull($retry);
        $this->payoutIds[] = $retry->id;
        $this->assertSame('processing', $retry->fresh()->status);
        $this->assertSame('pout_e2e4', $retry->fresh()->payout_id);

        // RazorpayX webhook moves the retry to processed with a UTR.
        $this->postXWebhook([
            'event' => 'payout.processed',
            'payload' => ['payout' => ['entity' => [
                'id' => 'pout_e2e4', 'status' => 'processed', 'utr' => 'HDFCN00000000004',
            ]]],
        ])->assertStatus(200);

        $retry->refresh();
        $this->assertSame('processed', $retry->status);
        $this->assertSame('HDFCN00000000004', $retry->utr);
        $this->assertNotNull($retry->processed_at);

        // And the retry now shows as processed in the admin list.
        $this->asAdmin()->get(route('admin.payouts.list', ['status' => 'processed']))
            ->assertStatus(200)
            ->assertSee('pout_e2e4')
            ->assertSee('HDFCN00000000004');
    }

    // ---- Loud failure: synchronous terminal failure at creation ----

    public function test_synchronous_terminal_failure_raises_admin_notification(): void
    {
        $owner = $this->makeOwner();
        $row = $this->makeRow($owner->id, 900.0, 'pending');
        Http::fake([
            'api.razorpay.com/v1/payouts' => Http::response([
                'id' => 'pout_sync_failed', 'status' => 'failed',
                'status_details' => ['description' => 'Beneficiary bank rejected the payout.', 'source' => 'beneficiary_bank'],
            ], 200),
        ]);

        (new ExecuteVendorPayout($row->id))->handle($this->service);

        $row->refresh();
        $this->assertSame('failed', $row->status);
        $this->assertSame('pout_sync_failed', $row->payout_id);
        $this->assertSame(1, AdminNotification::where('owner_id', $owner->id)
            ->where('title', 'like', '%payout #'.$row->id.'%')->count());
    }
}
