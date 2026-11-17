<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Models\BusinessOutlet;
use App\Models\Deposit;
use App\Models\FranchiseAgreement;
use App\Models\Owner;
use App\Models\RazorpayTransfer;
use App\Models\ResortBooking;
use App\Services\RazorpayVerifyException;
use App\Services\RazorpayVerifyService;
use Razorpay\Api\Api as RazorpayApi;

class RazorpayRouteServiceTest extends TestCase
{
    private RazorpayVerifyService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new RazorpayVerifyService();
    }

    public function test_create_order_with_split_attaches_transfers_and_creates_transfer_row(): void
    {
        // Mock Razorpay Api and Order
        $mockOrderApi = $this->createMock(\Razorpay\Api\Order::class);
        $mockOrderApi->expects($this->once())
            ->method('create')
            ->with($this->callback(function ($params) {
                return isset($params['transfers'])
                    && $params['transfers'][0]['account'] === 'acc_test_vendor_123'
                    && $params['transfers'][0]['amount'] === 90000 // 900 INR out of 1000 INR (10% commission = 100 INR)
                    && $params['payment_capture'] === 1;
            }))
            ->willReturn(['id' => 'order_test_split_123', 'amount' => 100000, 'currency' => 'INR']);

        $mockApi = $this->createMock(RazorpayApi::class);
        $mockApi->order = $mockOrderApi;

        $vendor = new Owner();
        $vendor->id = 9991;
        $vendor->razorpay_account_id = 'acc_test_vendor_123';

        $result = $this->service->createOrderWithSplit([
            'receipt' => 'booking_test_1',
            'amount' => 100000,
            'currency' => 'INR',
        ], $vendor, 1000.0, 9991, $mockApi);

        $this->assertTrue($result['split_attached']);
        $this->assertFalse($result['fallback_triggered']);
        $this->assertEquals('order_test_split_123', $result['order_id']);
        $this->assertEquals(900.0, $result['vendor_amount']);

        // Verify transfer row in DB
        $transfer = RazorpayTransfer::where('booking_id', 9991)->latest()->first();
        $this->assertNotNull($transfer);
        $this->assertEquals('pending', $transfer->status);
        $this->assertEquals(900.0, (float) $transfer->amount);

        // Cleanup
        $transfer->delete();
    }

    public function test_create_order_with_split_throws_when_route_rejected(): void
    {
        // A Route rejection must fail loudly: no retry without transfers,
        // no order, no money collected (fail-loud fix, f584f3839). The old
        // silent-fallback behaviour this test used to pin is gone.
        $mockOrderApi = $this->createMock(\Razorpay\Api\Order::class);
        $mockOrderApi->expects($this->once())
            ->method('create')
            ->with($this->callback(function ($params) {
                return isset($params['transfers']);
            }))
            ->willThrowException(new \Exception('Route transfers cannot be processed for this account.'));

        $mockApi = $this->createMock(RazorpayApi::class);
        $mockApi->order = $mockOrderApi;

        $vendor = new Owner();
        $vendor->id = 9992;
        $vendor->razorpay_account_id = 'acc_disabled_route';

        $this->expectException(RazorpayVerifyException::class);
        $this->expectExceptionMessage('Razorpay split failed for this vendor. Payment was not collected.');

        $this->service->createOrderWithSplit([
            'receipt' => 'booking_test_fallback',
            'amount' => 100000,
            'currency' => 'INR',
        ], $vendor, 1000.0, 9992, $mockApi);

        // No transfer row may exist: no order was created and no money moved.
        $this->assertNull(RazorpayTransfer::where('booking_id', 9992)->latest()->first());
    }

    public function test_sync_transfer_populates_transfer_id_and_processed_status(): void
    {
        $mockPayment = $this->createMock(\Razorpay\Api\Payment::class);
        $mockPayment->expects($this->once())
            ->method('transfers')
            ->willReturn([
                'entity' => 'collection',
                'count' => 1,
                'items' => [
                    [
                        'id' => 'trf_live_proof_abc123',
                        'entity' => 'transfer',
                        'status' => 'processed',
                        'recipient' => 'acc_test_vendor_9993',
                        'amount' => 90000,
                    ]
                ]
            ]);

        $mockPaymentApi = $this->createMock(\Razorpay\Api\Payment::class);
        $mockPaymentApi->expects($this->once())
            ->method('fetch')
            ->with('pay_test_12345')
            ->willReturn($mockPayment);

        $mockApi = $this->createMock(RazorpayApi::class);
        $mockApi->payment = $mockPaymentApi;

        $transfer = RazorpayTransfer::create([
            'booking_id' => 9993,
            'owner_id' => 9993,
            'amount' => 900.0,
            'platform_fee_retained' => 100.0,
            'status' => 'pending',
            'transfer_id' => null,
        ]);

        $this->assertNull($transfer->transfer_id);

        $this->service->syncTransfer($transfer, 'pay_test_12345', 8881, $mockApi);

        $transfer->refresh();
        $this->assertEquals('trf_live_proof_abc123', $transfer->transfer_id);
        $this->assertEquals('processed', $transfer->status);
        $this->assertNotNull($transfer->processed_at);
        $this->assertEquals(8881, $transfer->payment_log_id);

        // Cleanup
        $transfer->delete();
    }

    public function test_record_confirmed_refund_reverses_associated_transfers(): void
    {        $mockTransferObj = $this->createMock(\Razorpay\Api\Transfer::class);
        $mockTransferObj->expects($this->once())
            ->method('reverse')
            ->with(['amount' => 90000]);

        $mockTransferApi = $this->createMock(\Razorpay\Api\Transfer::class);
        $mockTransferApi->expects($this->once())
            ->method('fetch')
            ->with('trf_to_reverse_9994')
            ->willReturn($mockTransferObj);

        $mockApi = $this->createMock(RazorpayApi::class);
        $mockApi->transfer = $mockTransferApi;

        $transfer = RazorpayTransfer::create([
            'booking_id' => 9994,
            'owner_id' => 9994,
            'amount' => 900.0,
            'platform_fee_retained' => 100.0,
            'status' => 'processed',
            'transfer_id' => 'trf_to_reverse_9994',
        ]);

        $deposit = new Deposit();
        $deposit->booking_id = 9994;
        $deposit->amount = 1000.0;
        $deposit->status = 1;
        $deposit->detail = ['payment_id' => 'pay_to_refund_9994'];
        $deposit->trx = 'trx_refund_test_9994';
        $deposit->user_id = 0;
        $deposit->method_code = 101;
        $deposit->method_currency = 'INR';
        $deposit->charge = 0;
        $deposit->rate = 1;
        $deposit->final_amount = 1000.0;
        $deposit->save();

        $this->service->recordConfirmedRefund($deposit, 'rfnd_test_9994', 1000.0, 'processed', $mockApi);

        $transfer->refresh();
        $this->assertEquals('reversed', $transfer->status);

        // Cleanup
        $transfer->delete();
        $deposit->delete();
    }

    public function test_commission_helper_is_the_single_source_of_truth(): void
    {
        // Phase 1 defect (b): the service cut 10% while inline builders
        // cut 0% when the setting was missing. Both now go through this.
        [$fee, $vendorAmount] = RazorpayVerifyService::commissionFor(1000.0);
        $this->assertEquals(100.0, $fee);
        $this->assertEquals(900.0, $vendorAmount);
    }

    public function test_sync_transfer_no_match_marks_manual_review_instead_of_first_item(): void
    {
        // Phase 1 defect (d): proof used to fall back to the first
        // transfer item when no recipient matched the account.
        $mockPayment = $this->createMock(\Razorpay\Api\Payment::class);
        $mockPayment->expects($this->once())
            ->method('transfers')
            ->willReturn(['items' => [
                ['id' => 'trf_other_9996', 'status' => 'processed', 'recipient' => 'acc_somebody_else', 'amount' => 90000],
            ]]);

        $mockPaymentApi = $this->createMock(\Razorpay\Api\Payment::class);
        $mockPaymentApi->expects($this->once())
            ->method('fetch')
            ->with('pay_test_9996')
            ->willReturn($mockPayment);

        $mockApi = $this->createMock(RazorpayApi::class);
        $mockApi->payment = $mockPaymentApi;

        $transfer = RazorpayTransfer::create([
            'booking_id' => 9996,
            'owner_id' => 9996,
            'amount' => 900.0,
            'platform_fee_retained' => 100.0,
            'status' => 'pending',
            'transfer_id' => null,
            'razorpay_account_id' => 'acc_expected_9996',
        ]);

        $this->assertNull($this->service->syncTransfer($transfer, 'pay_test_9996', null, $mockApi));

        $transfer->refresh();
        $this->assertNull($transfer->transfer_id);
        $this->assertEquals('manual_review', $transfer->status);

        $transfer->delete();
    }

    public function test_refund_reversal_failure_keeps_row_failed(): void
    {
        // Phase 1 defect (c): a failed reverse used to be logged while
        // the row was still marked reversed.
        $mockTransferApi = $this->createMock(\Razorpay\Api\Transfer::class);
        $mockTransferApi->expects($this->once())
            ->method('fetch')
            ->with('trf_fail_9997')
            ->willThrowException(new \Exception('transfer already reversed at Razorpay'));

        $mockApi = $this->createMock(RazorpayApi::class);
        $mockApi->transfer = $mockTransferApi;

        $transfer = RazorpayTransfer::create([
            'booking_id' => 9997,
            'owner_id' => 9997,
            'amount' => 900.0,
            'platform_fee_retained' => 100.0,
            'status' => 'processed',
            'transfer_id' => 'trf_fail_9997',
        ]);

        $deposit = new Deposit();
        $deposit->booking_id = 9997;
        $deposit->amount = 1000.0;
        $deposit->status = 1;
        $deposit->detail = ['payment_id' => 'pay_to_refund_9997'];
        $deposit->trx = 'trx_refund_test_9997';
        $deposit->user_id = 0;
        $deposit->method_code = 101;
        $deposit->method_currency = 'INR';
        $deposit->charge = 0;
        $deposit->rate = 1;
        $deposit->final_amount = 1000.0;
        $deposit->save();

        $this->service->recordConfirmedRefund($deposit, 'rfnd_test_9997', 1000.0, 'processed', $mockApi);

        $transfer->refresh();
        $this->assertEquals('reversal_failed', $transfer->status);

        $transfer->delete();
        $deposit->delete();
    }

    /** Build a brand + franchisee + outlet + active agreement (20% brand share). */
    private function makeFranchiseSetup(int $suffix, string $franchiseeKyc = 'activated'): array
    {
        // Idempotent: a previous interrupted run may have left rows behind.
        $stale = Owner::where('username', 'like', 'fr_%_' . $suffix)->get();
        foreach ($stale as $owner) {
            FranchiseAgreement::where('franchisee_owner_id', $owner->id)
                ->orWhere('brand_owner_id', $owner->id)->delete();
            BusinessOutlet::where('owner_id', $owner->id)->delete();
            $owner->delete();
        }
        $brand = new Owner();
        $brand->forceFill([
            'username' => 'fr_brand_' . $suffix, 'email' => 'fr_brand_' . $suffix . '@test.local',
            'password' => bcrypt('test'), 'parent_id' => 0,
            'razorpay_account_id' => 'acc_brand_' . $suffix, 'kyc_status' => 'activated',
        ]);
        $brand->save();

        $franchisee = new Owner();
        $franchisee->forceFill([
            'username' => 'fr_fran_' . $suffix, 'email' => 'fr_fran_' . $suffix . '@test.local',
            'password' => bcrypt('test'), 'parent_id' => 0,
            'razorpay_account_id' => 'acc_fran_' . $suffix, 'kyc_status' => $franchiseeKyc,
        ]);
        $franchisee->save();

        $outlet = new BusinessOutlet();
        $outlet->forceFill(['owner_id' => $franchisee->id, 'name' => 'Franchise Outlet ' . $suffix, 'slug' => 'fr-outlet-' . $suffix, 'is_active' => 1]);
        $outlet->save();

        $agreement = FranchiseAgreement::create([
            'brand_owner_id' => $brand->id,
            'franchisee_owner_id' => $franchisee->id,
            'outlet_id' => $outlet->id,
            'commission_type' => 'percentage',
            'commission_value' => 20.0,
            'status' => 'active',
        ]);

        return [$brand, $franchisee, $outlet, $agreement];
    }

    private function dropFranchiseSetup(array $setup): void
    {
        [$brand, $franchisee, $outlet, $agreement] = $setup;
        RazorpayTransfer::where('franchise_agreement_id', $agreement->id)->delete();
        $agreement->delete();
        $outlet->delete();
        $franchisee->delete();
        $brand->delete();
    }

    public function test_franchise_split_creates_two_transfers_with_correct_amounts(): void
    {
        // Rs 1000 payable: platform fee 10% = 100, vendor amount 900,
        // brand 20% of 900 = 180, franchisee 720.
        $setup = $this->makeFranchiseSetup(9998);
        [$brand, $franchisee, $outlet, $agreement] = $setup;

        $mockOrderApi = $this->createMock(\Razorpay\Api\Order::class);
        $mockOrderApi->expects($this->once())
            ->method('create')
            ->with($this->callback(function ($params) use ($franchisee, $brand) {
                return isset($params['transfers']) && count($params['transfers']) === 2
                    && $params['transfers'][0]['account'] === $franchisee->razorpay_account_id
                    && $params['transfers'][0]['amount'] === 72000
                    && $params['transfers'][1]['account'] === $brand->razorpay_account_id
                    && $params['transfers'][1]['amount'] === 18000;
            }))
            ->willReturn(['id' => 'order_fran_9998', 'amount' => 100000, 'currency' => 'INR']);

        $mockApi = $this->createMock(RazorpayApi::class);
        $mockApi->order = $mockOrderApi;

        $result = $this->service->createOrderWithSplit([
            'receipt' => 'booking_9998_test',
            'amount' => 100000,
            'currency' => 'INR',
        ], $franchisee, 1000.0, 9998, $mockApi, (int) $outlet->id);

        $this->assertTrue($result['split_attached']);
        $this->assertEquals(720.0, $result['franchisee_amount']);
        $this->assertEquals(180.0, $result['brand_amount']);
        $this->assertEquals($agreement->id, $result['agreement_id']);

        $rows = RazorpayTransfer::where('franchise_agreement_id', $agreement->id)->orderBy('id')->get();
        $this->assertCount(2, $rows);
        $this->assertEquals('franchisee', $rows[0]->transfer_role);
        $this->assertEquals(720.0, (float) $rows[0]->amount);
        $this->assertEquals($franchisee->razorpay_account_id, $rows[0]->razorpay_account_id);
        $this->assertEquals((int) $outlet->id, (int) $rows[0]->outlet_id);
        $this->assertEquals('brand', $rows[1]->transfer_role);
        $this->assertEquals(180.0, (float) $rows[1]->amount);

        $this->dropFranchiseSetup($setup);
    }

    public function test_franchise_split_blocked_when_franchisee_kyc_pending(): void
    {
        // That outlet alone blocks Razorpay checkout; no order is
        // created and no money moves. The guest is offered UPI instead.
        $setup = $this->makeFranchiseSetup(9999, 'pending');
        [$brand, $franchisee, $outlet, $agreement] = $setup;

        $mockOrderApi = $this->createMock(\Razorpay\Api\Order::class);
        $mockOrderApi->expects($this->never())->method('create');

        $mockApi = $this->createMock(RazorpayApi::class);
        $mockApi->order = $mockOrderApi;

        $this->expectException(RazorpayVerifyException::class);
        $this->expectExceptionMessage('not activated for Razorpay');

        try {
            $this->service->createOrderWithSplit([
                'receipt' => 'booking_9999_test',
                'amount' => 100000,
                'currency' => 'INR',
            ], $franchisee, 1000.0, 9999, $mockApi, (int) $outlet->id);
        } finally {
            $this->assertNull(RazorpayTransfer::where('franchise_agreement_id', $agreement->id)->first());
            $this->dropFranchiseSetup($setup);
        }
    }

    public function test_store_resort_settlement_snapshot_stores_outlet_agreement_and_transfers(): void
    {
        // The inline resort builders resolve the split themselves, so
        // the booking-level snapshot is stored by this helper, in the
        // same shape createOrderWithSplit() writes on hotel bookings.
        $setup = $this->makeFranchiseSetup(91);
        [$brand, $franchisee, $outlet, $agreement] = $setup;

        $booking = new ResortBooking();
        $booking->forceFill([
            'booking_number' => 'RB-TEST-91',
            'owner_id' => $franchisee->id,
            'user_id' => 1,
            'resort_package_id' => 0,
            'date' => now()->toDateString(),
            'total_amount' => 1000.0,
            'status' => 0,
        ]);
        $booking->save();

        try {
            $split = $this->service->buildSplitTransfers(
                1000.0, $franchisee, (int) $outlet->id, $booking->id, ['resort_booking_id' => $booking->id]
            );
            $this->assertNull($split['blocked']);

            RazorpayVerifyService::storeResortSettlementSnapshot($booking, $split, true);

            $fresh = ResortBooking::find($booking->id);
            $this->assertEquals((int) $outlet->id, (int) $fresh->outlet_id);
            $this->assertEquals($agreement->id, (int) $fresh->franchise_agreement_id);
            $snapshot = $fresh->payment_settlement_snapshot;
            $this->assertIsArray($snapshot);
            $this->assertEquals((int) $outlet->id, (int) $snapshot['outlet_id']);
            $this->assertEquals($agreement->id, (int) $snapshot['franchise_agreement_id']);
            $this->assertCount(2, $snapshot['transfers']);
            $this->assertEquals('franchisee', $snapshot['transfers'][0]['role']);
            $this->assertEquals($franchisee->razorpay_account_id, $snapshot['transfers'][0]['account']);
            $this->assertEquals(720.0, (float) $snapshot['transfers'][0]['amount']);
            $this->assertEquals('brand', $snapshot['transfers'][1]['role']);
            $this->assertEquals($brand->razorpay_account_id, $snapshot['transfers'][1]['account']);
            $this->assertEquals(180.0, (float) $snapshot['transfers'][1]['amount']);
        } finally {
            $booking->delete();
            $this->dropFranchiseSetup($setup);
        }
    }
}
