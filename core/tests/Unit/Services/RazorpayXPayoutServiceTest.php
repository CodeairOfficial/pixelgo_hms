<?php

namespace Tests\Unit\Services;

use App\Models\VendorPayout;
use App\Services\RazorpayXPayoutException;
use App\Services\RazorpayXPayoutService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * RazorpayX Payouts (Phase 2b). All RazorpayX HTTP is faked with
 * Http::fake() — no live keys, no real money, no network to Razorpay.
 * Test doubles exist only here, in the tests.
 */
class RazorpayXPayoutServiceTest extends TestCase
{
    private RazorpayXPayoutService $service;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'razorpay.key' => 'rzp_test_x_key',
            'razorpay.secret' => 'rzp_test_x_secret',
            'razorpay.x_account_number' => '7878780080316316',
        ]);
        $this->service = new RazorpayXPayoutService();
    }

    protected function tearDown(): void
    {
        VendorPayout::where('owner_id', 9991)->delete();
        DB::table('audit_logs')->where('action', 'vendor_payout_attempt')->delete();
        parent::tearDown();
    }

    private function makeRow(float $amount = 900.0, string $status = 'pending'): VendorPayout
    {
        $row = VendorPayout::create([
            'owner_id' => 9991,
            'booking_id' => 9991,
            'entity_type' => 'booking',
            'transfer_role' => 'vendor',
            'amount' => $amount,
            'platform_fee_retained' => 100.0,
            'currency' => 'INR',
            'mode' => 'IMPS',
            'status' => $status,
            'reference_id' => 'vp_test_' . uniqid(),
            'payment_id' => 'pay_test_9991',
        ]);
        // reference_id doubles as the idempotency key; keep it stable.
        $row->reference_id = $row->referenceId();
        $row->save();
        return $row;
    }

    private function payoutPayload(VendorPayout $row, string $fundAccountId = 'fa_test_123'): array
    {
        $payload = $this->service->buildPayoutPayload($row, $fundAccountId);
        return $payload;
    }

    public function test_create_contact_posts_vendor_shape_and_returns_cont_id(): void
    {
        Http::fake([
            'api.razorpay.com/v1/contacts' => Http::response([
                'id' => 'cont_test_123', 'entity' => 'contact', 'name' => 'Test Vendor',
                'email' => 'vendor@example.com', 'contact' => '9000090000',
                'type' => 'vendor', 'reference_id' => 'owner_9991', 'active' => true,
            ], 200),
        ]);

        $response = $this->service->createContact([
            'name' => 'Test Vendor', 'email' => 'vendor@example.com',
            'contact' => '9000090000', 'type' => 'vendor', 'reference_id' => 'owner_9991',
        ]);

        $this->assertSame('cont_test_123', $response['id']);
        Http::assertSent(function ($request) {
            $data = $request->data();
            return $request->url() === 'https://api.razorpay.com/v1/contacts'
                && $data['type'] === 'vendor'
                && $data['reference_id'] === 'owner_9991';
        });
    }

    public function test_create_fund_account_bank_shape(): void
    {
        Http::fake([
            'api.razorpay.com/v1/fund_accounts' => Http::response([
                'id' => 'fa_test_123', 'entity' => 'fund_account', 'contact_id' => 'cont_test_123',
                'account_type' => 'bank_account', 'active' => true,
            ], 200),
        ]);

        $response = $this->service->createFundAccount('cont_test_123', [
            'bank_account' => ['name' => 'Test Vendor', 'ifsc' => 'HDFC0001234', 'account_number' => '12345678901'],
        ]);

        $this->assertSame('fa_test_123', $response['id']);
        Http::assertSent(function ($request) {
            $data = $request->data();
            return $data['account_type'] === 'bank_account'
                && $data['bank_account']['ifsc'] === 'HDFC0001234';
        });
    }

    public function test_create_fund_account_vpa_shape(): void
    {
        Http::fake([
            'api.razorpay.com/v1/fund_accounts' => Http::response([
                'id' => 'fa_test_vpa', 'entity' => 'fund_account', 'account_type' => 'vpa', 'active' => true,
            ], 200),
        ]);

        $response = $this->service->createFundAccount('cont_test_123', [
            'vpa' => ['address' => 'vendor@okhdfcbank'],
        ]);

        $this->assertSame('fa_test_vpa', $response['id']);
        Http::assertSent(function ($request) {
            $data = $request->data();
            return $data['account_type'] === 'vpa' && $data['vpa']['address'] === 'vendor@okhdfcbank';
        });
    }

    public function test_create_payout_shape_idempotency_header_and_row_update(): void
    {
        $row = $this->makeRow();
        Http::fake([
            'api.razorpay.com/v1/payouts' => Http::response([
                'id' => 'pout_test_123', 'entity' => 'payout', 'fund_account_id' => 'fa_test_123',
                'amount' => 90000, 'currency' => 'INR', 'mode' => 'IMPS', 'purpose' => 'vendor bill',
                'reference_id' => $row->referenceId(), 'status' => 'processing',
                'fees' => 590, 'tax' => 106, 'status_details' => ['description' => 'Payout is processing.', 'source' => 'internal'],
            ], 200),
        ]);

        $response = $this->service->createPayout($this->payoutPayload($row), $row->referenceId(), $row);

        $this->assertSame('pout_test_123', $response['id']);
        Http::assertSent(function ($request) use ($row) {
            $data = $request->data();
            return $request->hasHeader('X-Payout-Idempotency', $row->referenceId())
                && $data['account_number'] === '7878780080316316'
                && $data['amount'] === 90000
                && $data['mode'] === 'IMPS'
                && $data['purpose'] === 'vendor bill'
                && $data['queue_if_low_balance'] === true
                && $data['reference_id'] === $row->referenceId()
                && $data['narration'] === 'PixelGo payout';
        });

        $row->refresh();
        $this->assertSame('pout_test_123', $row->payout_id);
        $this->assertSame('processing', $row->status);
        $this->assertSame('fa_test_123', $row->fund_account_id);
        $this->assertSame(590, (int) $row->fees);
        $this->assertSame(106, (int) $row->tax);
        $this->assertSame(1, (int) $row->attempts);
        // Every payout attempt writes an audit row.
        $this->assertSame(1, DB::table('audit_logs')->where('action', 'vendor_payout_attempt')->where('entity_id', $row->id)->count());
    }

    public function test_idempotency_key_is_reused_across_retries_of_the_same_row(): void
    {
        $row = $this->makeRow();
        Http::fake([
            'api.razorpay.com/v1/payouts' => Http::response(['id' => 'pout_test_456', 'status' => 'queued'], 200),
        ]);

        $this->service->createPayout($this->payoutPayload($row), $row->referenceId(), $row);
        $this->service->createPayout($this->payoutPayload($row), $row->referenceId(), $row);

        Http::assertSentCount(2);
        foreach (Http::recorded() as [$request]) {
            $this->assertTrue($request->hasHeader('X-Payout-Idempotency', $row->referenceId()));
        }
        $row->refresh();
        $this->assertSame(2, (int) $row->attempts);
    }

    public function test_create_payout_rejects_amount_below_one_rupee_without_calling_api(): void
    {
        Http::fake();
        $row = $this->makeRow(0.50);
        $payload = $this->payoutPayload($row);

        try {
            $this->service->createPayout($payload, $row->referenceId(), $row);
            $this->fail('Expected exception for amount below ₹1');
        } catch (RazorpayXPayoutException $e) {
            $this->assertStringContainsString('at least ₹1', $e->getMessage());
        }
        Http::assertNothingSent();
    }

    public function test_create_payout_rejects_bad_mode_narration_and_reference(): void
    {
        Http::fake();
        $row = $this->makeRow();
        $payload = $this->payoutPayload($row);

        $badMode = $payload;
        $badMode['mode'] = 'imps'; // lowercase: Razorpay is case-sensitive
        try {
            $this->service->createPayout($badMode, $row->referenceId(), $row);
            $this->fail('Expected exception for lowercase mode');
        } catch (RazorpayXPayoutException $e) {
            $this->assertStringContainsString('uppercase', $e->getMessage());
        }

        $badNarration = $payload;
        $badNarration['narration'] = str_repeat('x', 31);
        try {
            $this->service->createPayout($badNarration, $row->referenceId(), $row);
            $this->fail('Expected exception for long narration');
        } catch (RazorpayXPayoutException $e) {
            $this->assertStringContainsString('narration', $e->getMessage());
        }

        $badReference = $payload;
        $badReference['reference_id'] = str_repeat('x', 41);
        try {
            $this->service->createPayout($badReference, $row->referenceId(), $row);
            $this->fail('Expected exception for long reference_id');
        } catch (RazorpayXPayoutException $e) {
            $this->assertStringContainsString('reference_id', $e->getMessage());
        }
        Http::assertNothingSent();
    }

    public function test_api_error_marks_row_send_failed_and_throws(): void
    {
        $row = $this->makeRow();
        Http::fake([
            'api.razorpay.com/v1/payouts' => Http::response([
                'error' => ['code' => 'BAD_REQUEST_ERROR', 'description' => 'The fund account is not active.'],
            ], 400),
        ]);

        try {
            $this->service->createPayout($this->payoutPayload($row), $row->referenceId(), $row);
            $this->fail('Expected RazorpayXPayoutException');
        } catch (RazorpayXPayoutException $e) {
            $this->assertSame(400, $e->statusCode());
            $this->assertStringContainsString('not active', $e->getMessage());
        }

        $row->refresh();
        $this->assertSame('send_failed', $row->status);
        $this->assertSame(1, (int) $row->attempts);
        $this->assertStringContainsString('not active', $row->last_error);
        $this->assertNull($row->payout_id);
        // The failed attempt is audited too.
        $this->assertSame(1, DB::table('audit_logs')->where('action', 'vendor_payout_attempt')->where('entity_id', $row->id)->count());
    }

    public function test_mode_routing_rule(): void
    {
        $this->assertSame('IMPS', $this->service->modeForAmount(900.0));
        $this->assertSame('IMPS', $this->service->modeForAmount(500000.0));
        $this->assertSame('NEFT', $this->service->modeForAmount(500001.0));
        $this->assertSame('UPI', $this->service->modeForAmount(50000.0, 'vendor@okhdfcbank'));
        $this->assertSame('UPI', $this->service->modeForAmount(100000.0, 'vendor@okhdfcbank'));
        $this->assertSame('IMPS', $this->service->modeForAmount(150000.0, 'vendor@okhdfcbank'));
    }

    public function test_composite_payout_nests_contact_and_fund_account(): void
    {
        $row = $this->makeRow();
        Http::fake([
            'api.razorpay.com/v1/payouts' => Http::response([
                'id' => 'pout_test_comp', 'status' => 'processing',
                'contact' => ['id' => 'cont_test_123'],
                'fund_account' => ['id' => 'fa_test_123'],
            ], 200),
        ]);

        $payload = $this->service->buildCompositePayload($row, [
            'name' => 'Test Vendor', 'email' => 'vendor@example.com',
            'contact' => '9000090000', 'type' => 'vendor', 'reference_id' => 'owner_9991',
        ], [
            'name' => 'Test Vendor', 'ifsc' => 'HDFC0001234', 'account_number' => '12345678901',
        ]);

        $response = $this->service->createCompositePayout($payload, $row->referenceId(), $row);

        $this->assertSame('pout_test_comp', $response['id']);
        Http::assertSent(function ($request) use ($row) {
            $data = $request->data();
            return $request->hasHeader('X-Payout-Idempotency', $row->referenceId())
                && $data['fund_account']['account_type'] === 'bank_account'
                && $data['fund_account']['contact']['type'] === 'vendor'
                && $data['fund_account']['bank_account']['ifsc'] === 'HDFC0001234'
                && !isset($data['fund_account_id']);
        });
        $row->refresh();
        $this->assertSame('cont_test_123', $row->contact_id);
        $this->assertSame('fa_test_123', $row->fund_account_id);
        $this->assertSame('processing', $row->status);
    }

    public function test_fetch_and_cancel_payout_shapes(): void
    {
        Http::fake([
            'api.razorpay.com/v1/payouts/pout_test_123' => Http::response([
                'id' => 'pout_test_123', 'status' => 'processed', 'utr' => 'HDFCN00000000001',
            ], 200),
            'api.razorpay.com/v1/payouts/pout_test_123/cancel' => Http::response([
                'id' => 'pout_test_123', 'status' => 'cancelled',
            ], 200),
        ]);

        $fetched = $this->service->fetchPayout('pout_test_123');
        $this->assertSame('processed', $fetched['status']);
        $this->assertSame('HDFCN00000000001', $fetched['utr']);

        $cancelled = $this->service->cancelPayout('pout_test_123');
        $this->assertSame('cancelled', $cancelled['status']);
    }

    public function test_status_mapping_processed_sets_utr_and_processed_at(): void
    {
        $row = $this->makeRow(900.0, 'processing');
        $row->payout_id = 'pout_test_123';
        $row->save();

        $applied = $this->service->applyRemoteStatus($row, [
            'id' => 'pout_test_123', 'status' => 'processed', 'utr' => 'HDFCN00000000001',
            'fees' => 590, 'tax' => 106,
            'status_details' => ['description' => 'Payout processed.', 'source' => 'beneficiary_bank'],
        ]);

        $this->assertTrue($applied);
        $row->refresh();
        $this->assertSame('processed', $row->status);
        $this->assertSame('HDFCN00000000001', $row->utr);
        $this->assertNotNull($row->processed_at);
        $this->assertSame(590, (int) $row->fees);
    }

    public function test_processed_can_flip_to_reversed_but_terminal_never_moves_backwards(): void
    {
        $row = $this->makeRow(900.0, 'processed');
        $row->payout_id = 'pout_test_123';
        $row->save();

        // Processed -> reversed is the one allowed terminal move.
        $this->assertTrue($this->service->applyRemoteStatus($row, [
            'id' => 'pout_test_123', 'status' => 'reversed',
            'status_details' => ['description' => 'Beneficiary bank rejected the payout.', 'source' => 'beneficiary_bank'],
        ]));
        $row->refresh();
        $this->assertSame('reversed', $row->status);
        $this->assertNotNull($row->failed_at);

        // Reversed is terminal: a late processed/processing event must not revive it.
        $this->assertFalse($this->service->applyRemoteStatus($row, ['id' => 'pout_test_123', 'status' => 'processed']));
        $this->assertFalse($this->service->applyRemoteStatus($row, ['id' => 'pout_test_123', 'status' => 'processing']));
        $row->refresh();
        $this->assertSame('reversed', $row->status);

        // Failed is terminal too.
        $failed = $this->makeRow(900.0, 'failed');
        $this->assertFalse($this->service->applyRemoteStatus($failed, ['id' => 'pout_test_9', 'status' => 'queued']));
        $this->assertSame('failed', $failed->fresh()->status);
    }

    public function test_unknown_status_is_ignored(): void
    {
        $row = $this->makeRow(900.0, 'processing');
        $this->assertFalse($this->service->applyRemoteStatus($row, ['id' => 'pout_test_123', 'status' => 'mystery']));
        $this->assertSame('processing', $row->fresh()->status);
    }

    public function test_end_to_end_drive_contact_fund_account_payout_fetch_up_to_api_boundary(): void
    {
        // Localhost end-to-end drive of the service against a faked
        // RazorpayX HTTP layer: contact -> fund account -> composite
        // payout -> fetch status -> processed. Nothing leaves the VM.
        Http::fake([
            'api.razorpay.com/v1/contacts' => Http::response(['id' => 'cont_e2e', 'entity' => 'contact', 'active' => true], 200),
            'api.razorpay.com/v1/fund_accounts' => Http::response(['id' => 'fa_e2e', 'entity' => 'fund_account', 'active' => true], 200),
            'api.razorpay.com/v1/payouts' => Http::response([
                'id' => 'pout_e2e', 'status' => 'processing', 'amount' => 90000,
                'contact' => ['id' => 'cont_e2e'], 'fund_account' => ['id' => 'fa_e2e'],
            ], 200),
            'api.razorpay.com/v1/payouts/pout_e2e' => Http::response([
                'id' => 'pout_e2e', 'status' => 'processed', 'utr' => 'HDFCN00000000001',
            ], 200),
        ]);

        $row = $this->makeRow();

        $contact = $this->service->createContact([
            'name' => 'Test Vendor', 'email' => 'vendor@example.com',
            'contact' => '9000090000', 'type' => 'vendor', 'reference_id' => 'owner_9991',
        ]);
        $this->assertSame('cont_e2e', $contact['id']);

        $fundAccount = $this->service->createFundAccount('cont_e2e', [
            'bank_account' => ['name' => 'Test Vendor', 'ifsc' => 'HDFC0001234', 'account_number' => '12345678901'],
        ]);
        $this->assertSame('fa_e2e', $fundAccount['id']);

        $payload = $this->service->buildCompositePayload($row, [
            'name' => 'Test Vendor', 'email' => 'vendor@example.com',
            'contact' => '9000090000', 'type' => 'vendor', 'reference_id' => 'owner_9991',
        ], [
            'name' => 'Test Vendor', 'ifsc' => 'HDFC0001234', 'account_number' => '12345678901',
        ]);
        $payout = $this->service->createCompositePayout($payload, $row->referenceId(), $row);
        $this->assertSame('pout_e2e', $payout['id']);

        $fetched = $this->service->fetchPayout('pout_e2e');
        $this->assertTrue($this->service->applyRemoteStatus($row, $fetched));

        $row->refresh();
        $this->assertSame('processed', $row->status);
        $this->assertSame('pout_e2e', $row->payout_id);
        $this->assertSame('HDFCN00000000001', $row->utr);
        $this->assertNotNull($row->processed_at);
    }
}
