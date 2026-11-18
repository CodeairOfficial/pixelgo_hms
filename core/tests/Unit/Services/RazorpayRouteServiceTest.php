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

    public function test_create_order_with_split_falls_back_to_plain_order_when_route_rejected(): void
    {
        // RazorpayX Phase 2a: Route disabled on the merchant means the
        // split order is rejected — checkout must NOT fail. The order
        // is retried once as a plain order (no transfers), and the
        // split row is still recorded (pending, transfer_id null) for
        // the payout autopilot. Platform fee first: 10% of Rs 1000
        // = Rs 100, vendor share Rs 900.
        RazorpayTransfer::where('booking_id', 9992)->delete();

        $calls = 0;
        $mockOrderApi = $this->createMock(\Razorpay\Api\Order::class);
        $mockOrderApi->expects($this->exactly(2))
            ->method('create')
            ->willReturnCallback(function ($params) use (&$calls) {
                $calls++;
                if ($calls === 1) {
                    $this->assertArrayHasKey('transfers', $params);
                    $this->assertSame('acc_disabled_route', $params['transfers'][0]['account']);
                    $this->assertSame(90000, $params['transfers'][0]['amount']);
                    throw new \Razorpay\Api\Errors\BadRequestError('Route transfers cannot be processed for this account.', 'BAD_REQUEST_ERROR', 400);
                }
                $this->assertArrayNotHasKey('transfers', $params);
                $this->assertSame(1, $params['payment_capture']);
                return ['id' => 'order_plain_9992', 'amount' => 100000, 'currency' => 'INR'];
            });

        $mockApi = $this->createMock(RazorpayApi::class);
        $mockApi->order = $mockOrderApi;

        $vendor = new Owner();
        $vendor->id = 9992;
        $vendor->razorpay_account_id = 'acc_disabled_route';

        $result = $this->service->createOrderWithSplit([
            'receipt' => 'booking_test_fallback',
            'amount' => 100000,
            'currency' => 'INR',
        ], $vendor, 1000.0, 9992, $mockApi);

        $this->assertFalse($result['split_attached']);
        $this->assertTrue($result['fallback_triggered']);
        $this->assertEquals('order_plain_9992', $result['order_id']);
        $this->assertEquals(900.0, $result['vendor_amount']);
        $this->assertEquals(100.0, $result['platform_fee']);

        $transfer = RazorpayTransfer::where('booking_id', 9992)->latest()->first();
        $this->assertNotNull($transfer);
        $this->assertEquals('pending', $transfer->status);
        $this->assertNull($transfer->transfer_id);
        $this->assertEquals(900.0, (float) $transfer->amount);
        $this->assertEquals(100.0, (float) $transfer->platform_fee_retained);

        $transfer->delete();
    }

    public function test_franchise_split_falls_back_to_plain_order_with_two_pending_rows(): void
    {
        // Rs 1000 payable: platform fee 10% = 100, vendor amount 900,
        // brand 20% of 900 = 180, franchisee 720. Route rejected ->
        // plain order, both split rows recorded pending for payouts.
        $setup = $this->makeFranchiseSetup(9205);
        [$brand, $franchisee, $outlet, $agreement] = $setup;

        $calls = 0;
        $mockOrderApi = $this->createMock(\Razorpay\Api\Order::class);
        $mockOrderApi->expects($this->exactly(2))
            ->method('create')
            ->willReturnCallback(function ($params) use (&$calls, $franchisee, $brand) {
                $calls++;
                if ($calls === 1) {
                    $this->assertCount(2, $params['transfers']);
                    $this->assertSame($franchisee->razorpay_account_id, $params['transfers'][0]['account']);
                    $this->assertSame(72000, $params['transfers'][0]['amount']);
                    $this->assertSame($brand->razorpay_account_id, $params['transfers'][1]['account']);
                    $this->assertSame(18000, $params['transfers'][1]['amount']);
                    throw new \Razorpay\Api\Errors\BadRequestError('Route transfers cannot be processed for this account.', 'BAD_REQUEST_ERROR', 400);
                }
                $this->assertArrayNotHasKey('transfers', $params);
                return ['id' => 'order_plain_fran_9205', 'amount' => 100000, 'currency' => 'INR'];
            });

        $mockApi = $this->createMock(RazorpayApi::class);
        $mockApi->order = $mockOrderApi;

        try {
            $result = $this->service->createOrderWithSplit([
                'receipt' => 'booking_9205_test',
                'amount' => 100000,
                'currency' => 'INR',
            ], $franchisee, 1000.0, 9205, $mockApi, (int) $outlet->id);

            $this->assertFalse($result['split_attached']);
            $this->assertTrue($result['fallback_triggered']);
            $this->assertEquals('order_plain_fran_9205', $result['order_id']);
            $this->assertEquals(720.0, $result['franchisee_amount']);
            $this->assertEquals(180.0, $result['brand_amount']);

            $rows = RazorpayTransfer::where('franchise_agreement_id', $agreement->id)->orderBy('id')->get();
            $this->assertCount(2, $rows);
            $this->assertEquals('franchisee', $rows[0]->transfer_role);
            $this->assertEquals(720.0, (float) $rows[0]->amount);
            $this->assertEquals('pending', $rows[0]->status);
            $this->assertNull($rows[0]->transfer_id);
            $this->assertEquals('brand', $rows[1]->transfer_role);
            $this->assertEquals(180.0, (float) $rows[1]->amount);
            $this->assertEquals('pending', $rows[1]->status);
            $this->assertNull($rows[1]->transfer_id);
        } finally {
            $this->dropFranchiseSetup($setup);
        }
    }

    public function test_plain_order_retry_failure_still_throws_and_records_no_rows(): void
    {
        // Phase 2b: the first attempt fails with a non-Route error, so
        // there is no retry at all — the error surfaces and no split
        // row is recorded (no order exists, no money moved).
        RazorpayTransfer::where('booking_id', 9989)->delete();

        $mockOrderApi = $this->createMock(\Razorpay\Api\Order::class);
        // Phase 2b: a non-Route error (network/5xx-shaped, here a plain
        // Exception) is NOT retried — one call only, no duplicate order.
        $mockOrderApi->expects($this->once())
            ->method('create')
            ->willThrowException(new \Exception('Razorpay unavailable.'));

        $mockApi = $this->createMock(RazorpayApi::class);
        $mockApi->order = $mockOrderApi;

        $vendor = new Owner();
        $vendor->id = 9989;
        $vendor->razorpay_account_id = 'acc_test_vendor_9989';

        try {
            $this->expectException(\Exception::class);
            $this->expectExceptionMessage('Razorpay unavailable.');
            $this->service->createOrderWithSplit([
                'receipt' => 'booking_test_plain_fail',
                'amount' => 100000,
                'currency' => 'INR',
            ], $vendor, 1000.0, 9989, $mockApi);
        } finally {
            $this->assertNull(RazorpayTransfer::where('booking_id', 9989)->latest()->first());
        }
    }

    public function test_server_error_is_not_retried_as_plain_order(): void
    {
        // Phase 2b QA: a 5xx ServerError is a transient failure, not a
        // Route rejection — retrying it as a plain order could create
        // a duplicate of an order that already exists server-side.
        // create() must be called exactly once and the error rethrown.
        RazorpayTransfer::where('booking_id', 9988)->delete();

        $mockOrderApi = $this->createMock(\Razorpay\Api\Order::class);
        $mockOrderApi->expects($this->once())
            ->method('create')
            ->willThrowException(new \Razorpay\Api\Errors\ServerError('Something went wrong.', 'SERVER_ERROR', 500));

        $mockApi = $this->createMock(RazorpayApi::class);
        $mockApi->order = $mockOrderApi;

        $vendor = new Owner();
        $vendor->id = 9988;
        $vendor->razorpay_account_id = 'acc_test_vendor_9988';

        try {
            $this->expectException(\Razorpay\Api\Errors\ServerError::class);
            $this->service->createOrderWithSplit([
                'receipt' => 'booking_test_server_error',
                'amount' => 100000,
                'currency' => 'INR',
            ], $vendor, 1000.0, 9988, $mockApi);
        } finally {
            $this->assertNull(RazorpayTransfer::where('booking_id', 9988)->latest()->first());
        }
    }

    public function test_unlinked_vendor_blocks_checkout_and_records_payable_row(): void
    {
        // Phase 2 unlinked-vendor rule: no linked account means no
        // order, no money moved, a clear message offering UPI, and a
        // manual_review payable row for the vendor share. A guest
        // retry must not stack a second payable row.
        // Idempotent: an interrupted earlier run may have left a row.
        RazorpayTransfer::where('booking_id', 9995)->delete();

        $mockOrderApi = $this->createMock(\Razorpay\Api\Order::class);
        $mockOrderApi->expects($this->never())->method('create');

        $mockApi = $this->createMock(RazorpayApi::class);
        $mockApi->order = $mockOrderApi;

        $vendor = new Owner();
        $vendor->id = 9995;
        $vendor->razorpay_account_id = null;

        try {
            $this->service->createOrderWithSplit([
                'receipt' => 'booking_9995_test',
                'amount' => 100000,
                'currency' => 'INR',
            ], $vendor, 1000.0, 9995, $mockApi);
            $this->fail('Expected RazorpayVerifyException for unlinked vendor');
        } catch (RazorpayVerifyException $e) {
            $this->assertStringContainsString('pay by UPI', $e->getMessage());
        }

        $row = RazorpayTransfer::where('booking_id', 9995)->where('status', 'manual_review')->first();
        $this->assertNotNull($row);
        $this->assertEquals(900.0, (float) $row->amount);
        $this->assertEquals(100.0, (float) $row->platform_fee_retained);
        $this->assertNull($row->transfer_id);
        $this->assertEquals('vendor', $row->transfer_role);

        // Retry: still exactly one payable row.
        try {
            $this->service->createOrderWithSplit([
                'receipt' => 'booking_9995_test',
                'amount' => 100000,
                'currency' => 'INR',
            ], $vendor, 1000.0, 9995, $mockApi);
        } catch (RazorpayVerifyException $e) {
            // Expected again.
        }
        $this->assertEquals(1, RazorpayTransfer::where('booking_id', 9995)->where('status', 'manual_review')->count());

        $row->delete();
    }

    public function test_build_split_transfers_returns_blocked_for_unlinked_vendor(): void
    {
        $vendor = new Owner();
        $vendor->id = 9990;
        $vendor->razorpay_account_id = '';

        $split = $this->service->buildSplitTransfers(1000.0, $vendor, null, 9990);
        $this->assertNotNull($split['blocked']);
        $this->assertStringContainsString('pay by UPI', $split['blocked']);
        $this->assertEmpty($split['transfers']);
        $this->assertEquals(900.0, $split['unlinked_payable']['amount']);
        $this->assertEquals(100.0, $split['unlinked_payable']['platform_fee']);
    }

    public function test_manual_utr_format_and_duplicate_checks(): void
    {
        // Phase 3: UPI references are 12 digits; bank references are
        // 12 to 22 letters or digits; any UTR already used anywhere
        // is rejected.
        $this->assertStringContainsString('12 digit', \App\Http\Controllers\Api\PaymentController::validateManualUtr('123', 'upi'));
        $this->assertStringContainsString('12 digit', \App\Http\Controllers\Api\PaymentController::validateManualUtr('12345678901A', 'upi'));
        $this->assertStringContainsString('12 to 22', \App\Http\Controllers\Api\PaymentController::validateManualUtr('SHORT', 'bank_transfer'));
        $this->assertNull(\App\Http\Controllers\Api\PaymentController::validateManualUtr(null, 'upi'));
        $this->assertNull(\App\Http\Controllers\Api\PaymentController::validateManualUtr('', 'upi'));
        $this->assertNull(\App\Http\Controllers\Api\PaymentController::validateManualUtr('123456789013', 'upi'));
        $this->assertNull(\App\Http\Controllers\Api\PaymentController::validateManualUtr('SBIN12345678901234', 'bank_transfer'));

        $used = new \App\Models\PaymentLog();
        $used->forceFill([
            'booking_id' => 9996, 'owner_id' => 9996, 'amount' => 100.0,
            'transaction_id' => '123456789012', 'gateway_name' => 'upi',
            'status' => 'pending', 'type' => 'RECEIVED',
        ]);
        $used->save();
        try {
            $this->assertStringContainsString('already been used',
                \App\Http\Controllers\Api\PaymentController::validateManualUtr('123456789012', 'upi'));
        } finally {
            $used->delete();
        }
    }

    /** Minimal hotel booking: daily price 1000, nothing paid, Rs 1000 due. */
    private function makeDueBooking(int $ownerId, float $paidAmount = 0.0): \App\Models\Booking
    {
        $booking = new \App\Models\Booking();
        $booking->forceFill([
            'owner_id' => $ownerId, 'user_id' => 0,
            'booking_number' => 'T3-' . $ownerId . '-' . (int) $paidAmount,
            'booking_daily_price' => 1000.0, 'paid_amount' => $paidAmount,
            'waived_off_amount' => 0.0, 'status' => 1,
        ]);
        $booking->save();
        return $booking;
    }

    private function makePendingManualLog(int $bookingId, int $ownerId, float $amount, string $utr): \App\Models\PaymentLog
    {
        $log = new \App\Models\PaymentLog();
        $log->forceFill([
            'booking_id' => $bookingId, 'owner_id' => $ownerId, 'amount' => $amount,
            'transaction_id' => $utr, 'gateway_name' => 'upi',
            'status' => 'pending', 'type' => 'RECEIVED',
        ]);
        $log->save();
        return $log;
    }

    public function test_approve_manual_payment_credits_booking(): void
    {
        // Phase 3: approval flips pending to completed AND credits
        // paid_amount — the credit step did not exist before.
        $booking = $this->makeDueBooking(9981);
        $log = $this->makePendingManualLog($booking->id, 9981, 400.0, '400400400401');
        try {
            $credited = RazorpayVerifyService::approveManualPaymentLog($log, 9981);
            $this->assertEquals(400.0, $credited);
            $this->assertEquals('completed', $log->fresh()->status);
            $this->assertEquals(400.0, (float) $booking->fresh()->paid_amount);
            $this->assertEquals(600.0, (float) $booking->fresh()->due_amount);
        } finally {
            $log->delete();
            $booking->delete();
        }
    }

    public function test_approve_manual_payment_caps_credit_at_due(): void
    {
        // Booking already paid Rs 900 of Rs 1000; a Rs 400 approval
        // credits only the Rs 100 still due, never over-credits.
        $booking = $this->makeDueBooking(9982, 900.0);
        $log = $this->makePendingManualLog($booking->id, 9982, 400.0, '400400400402');
        try {
            $credited = RazorpayVerifyService::approveManualPaymentLog($log, 9982);
            $this->assertEquals(100.0, $credited);
            $this->assertEquals(1000.0, (float) $booking->fresh()->paid_amount);
        } finally {
            $log->delete();
            $booking->delete();
        }
    }

    public function test_decline_manual_payment_leaves_booking_due(): void
    {
        $booking = $this->makeDueBooking(9983);
        $log = $this->makePendingManualLog($booking->id, 9983, 400.0, '400400400403');
        try {
            RazorpayVerifyService::declineManualPaymentLog($log, 9983);
            $this->assertEquals('declined', $log->fresh()->status);
            $this->assertEquals(0.0, (float) $booking->fresh()->paid_amount);
            $this->assertEquals(1000.0, (float) $booking->fresh()->due_amount);
        } finally {
            $log->delete();
            $booking->delete();
        }
    }

    public function test_approve_manual_payment_twice_throws(): void
    {
        $booking = $this->makeDueBooking(9984);
        $log = $this->makePendingManualLog($booking->id, 9984, 400.0, '400400400404');
        try {
            RazorpayVerifyService::approveManualPaymentLog($log, 9984);
            $this->expectException(RazorpayVerifyException::class);
            RazorpayVerifyService::approveManualPaymentLog($log->fresh(), 9984);
        } finally {
            $log->delete();
            $booking->delete();
        }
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

    /** Build a vendor + separate payment owner + outlet linked to that owner (no agreement). */
    private function makeOutletPaymentSetup(int $suffix, string $paymentOwnerKyc = 'activated'): array
    {
        // Idempotent: a previous interrupted run may have left rows behind.
        $stale = Owner::where('username', 'like', 'op_%_' . $suffix)->get();
        foreach ($stale as $owner) {
            BusinessOutlet::where('owner_id', $owner->id)->delete();
            BusinessOutlet::where('payment_owner_id', $owner->id)->update(['payment_owner_id' => null]);
            $owner->delete();
        }
        $vendor = new Owner();
        $vendor->forceFill([
            'username' => 'op_vendor_' . $suffix, 'email' => 'op_vendor_' . $suffix . '@test.local',
            'password' => bcrypt('test'), 'parent_id' => 0,
            'razorpay_account_id' => 'acc_vendor_' . $suffix, 'kyc_status' => 'activated',
        ]);
        $vendor->save();

        $paymentOwner = new Owner();
        $paymentOwner->forceFill([
            'username' => 'op_pay_' . $suffix, 'email' => 'op_pay_' . $suffix . '@test.local',
            'password' => bcrypt('test'), 'parent_id' => 0,
            'razorpay_account_id' => 'acc_pay_' . $suffix, 'kyc_status' => $paymentOwnerKyc,
        ]);
        $paymentOwner->save();

        $outlet = new BusinessOutlet();
        $outlet->forceFill([
            'owner_id' => $vendor->id, 'payment_owner_id' => $paymentOwner->id,
            'name' => 'Outlet ' . $suffix, 'slug' => 'op-outlet-' . $suffix, 'is_active' => 1,
        ]);
        $outlet->save();

        return [$vendor, $paymentOwner, $outlet];
    }

    private function dropOutletPaymentSetup(array $setup): void
    {
        [$vendor, $paymentOwner, $outlet] = $setup;
        RazorpayTransfer::where('outlet_id', $outlet->id)->delete();
        $outlet->delete();
        $paymentOwner->delete();
        $vendor->delete();
    }

    public function test_outlet_payment_owner_settles_single_transfer_without_agreement(): void
    {
        // Rs 1000 payable, no franchise agreement: platform fee 10% =
        // 100, vendor amount 900 — one transfer of Rs 900 to the outlet
        // payment owner only, zero brand transfer, no agreement.
        $setup = $this->makeOutletPaymentSetup(9101);
        [$vendor, $paymentOwner, $outlet] = $setup;

        $mockOrderApi = $this->createMock(\Razorpay\Api\Order::class);
        $mockOrderApi->expects($this->once())
            ->method('create')
            ->with($this->callback(function ($params) use ($paymentOwner) {
                return isset($params['transfers']) && count($params['transfers']) === 1
                    && $params['transfers'][0]['account'] === $paymentOwner->razorpay_account_id
                    && $params['transfers'][0]['amount'] === 90000
                    && $params['transfers'][0]['notes']['transfer_role'] === 'outlet_owner';
            }))
            ->willReturn(['id' => 'order_pay_9101', 'amount' => 100000, 'currency' => 'INR']);

        $mockApi = $this->createMock(RazorpayApi::class);
        $mockApi->order = $mockOrderApi;

        $result = $this->service->createOrderWithSplit([
            'receipt' => 'booking_9101_test',
            'amount' => 100000,
            'currency' => 'INR',
        ], $vendor, 1000.0, 9101, $mockApi, (int) $outlet->id);

        $this->assertTrue($result['split_attached']);
        $this->assertEquals(900.0, $result['vendor_amount']);
        $this->assertEquals(0.0, $result['brand_amount']);
        $this->assertNull($result['agreement_id']);
        $this->assertEquals($paymentOwner->id, $result['payment_owner_id']);

        $rows = RazorpayTransfer::where('outlet_id', $outlet->id)->orderBy('id')->get();
        $this->assertCount(1, $rows);
        $this->assertEquals('outlet_owner', $rows[0]->transfer_role);
        $this->assertEquals(900.0, (float) $rows[0]->amount);
        $this->assertEquals($paymentOwner->id, (int) $rows[0]->owner_id);
        $this->assertEquals($paymentOwner->razorpay_account_id, $rows[0]->razorpay_account_id);
        $this->assertNull($rows[0]->franchise_agreement_id);

        $this->dropOutletPaymentSetup($setup);
    }

    public function test_outlet_payment_owner_blocked_when_kyc_pending(): void
    {
        // That outlet alone blocks Razorpay checkout; no order is
        // created and no money moves. The guest is offered UPI instead.
        $setup = $this->makeOutletPaymentSetup(9102, 'pending');
        [$vendor, $paymentOwner, $outlet] = $setup;

        $mockOrderApi = $this->createMock(\Razorpay\Api\Order::class);
        $mockOrderApi->expects($this->never())->method('create');

        $mockApi = $this->createMock(RazorpayApi::class);
        $mockApi->order = $mockOrderApi;

        $this->expectException(RazorpayVerifyException::class);
        $this->expectExceptionMessage('not activated for Razorpay');

        try {
            $this->service->createOrderWithSplit([
                'receipt' => 'booking_9102_test',
                'amount' => 100000,
                'currency' => 'INR',
            ], $vendor, 1000.0, 9102, $mockApi, (int) $outlet->id);
        } finally {
            $this->assertNull(RazorpayTransfer::where('outlet_id', $outlet->id)->first());
            $this->dropOutletPaymentSetup($setup);
        }
    }

    public function test_outlet_with_active_agreement_still_splits_despite_payment_owner_link(): void
    {
        // Agreement precedence: the outlet links a third owner as its
        // payment owner, but the active agreement still splits the
        // payment franchisee 720 / brand 180 — the link is ignored
        // while an agreement is active, and no money goes to the link.
        $setup = $this->makeFranchiseSetup(9103);
        [$brand, $franchisee, $outlet, $agreement] = $setup;

        $third = new Owner();
        // Idempotent: an interrupted earlier run may have left it.
        Owner::where('email', 'op_third_9103@test.local')->delete();
        $third->forceFill([
            'username' => 'op_third_9103', 'email' => 'op_third_9103@test.local',
            'password' => bcrypt('test'), 'parent_id' => 0,
            'razorpay_account_id' => 'acc_third_9103', 'kyc_status' => 'activated',
        ]);
        $third->save();
        $outlet->payment_owner_id = $third->id;
        $outlet->save();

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
            ->willReturn(['id' => 'order_agree_9103', 'amount' => 100000, 'currency' => 'INR']);

        $mockApi = $this->createMock(RazorpayApi::class);
        $mockApi->order = $mockOrderApi;

        try {
            $result = $this->service->createOrderWithSplit([
                'receipt' => 'booking_9103_test',
                'amount' => 100000,
                'currency' => 'INR',
            ], $franchisee, 1000.0, 9103, $mockApi, (int) $outlet->id);

            $this->assertTrue($result['split_attached']);
            $this->assertEquals(720.0, $result['franchisee_amount']);
            $this->assertEquals(180.0, $result['brand_amount']);
            $this->assertEquals($agreement->id, $result['agreement_id']);

            $rows = RazorpayTransfer::where('franchise_agreement_id', $agreement->id)->orderBy('id')->get();
            $this->assertCount(2, $rows);
            $this->assertNull(RazorpayTransfer::where('owner_id', $third->id)->first());
        } finally {
            RazorpayTransfer::where('outlet_id', $outlet->id)->delete();
            $outlet->payment_owner_id = null;
            $outlet->save();
            $third->delete();
            $this->dropFranchiseSetup($setup);
        }
    }

    public function test_outlet_without_payment_owner_link_uses_vendor_default(): void
    {
        // No link on the outlet: existing behaviour is unchanged — one
        // transfer to the vendor, role vendor, no payment owner set.
        $setup = $this->makeOutletPaymentSetup(9104);
        [$vendor, $paymentOwner, $outlet] = $setup;
        $outlet->payment_owner_id = null;
        $outlet->save();

        $mockOrderApi = $this->createMock(\Razorpay\Api\Order::class);
        $mockOrderApi->expects($this->once())
            ->method('create')
            ->with($this->callback(function ($params) use ($vendor) {
                return isset($params['transfers']) && count($params['transfers']) === 1
                    && $params['transfers'][0]['account'] === $vendor->razorpay_account_id
                    && $params['transfers'][0]['amount'] === 90000;
            }))
            ->willReturn(['id' => 'order_default_9104', 'amount' => 100000, 'currency' => 'INR']);

        $mockApi = $this->createMock(RazorpayApi::class);
        $mockApi->order = $mockOrderApi;

        $result = $this->service->createOrderWithSplit([
            'receipt' => 'booking_9104_test',
            'amount' => 100000,
            'currency' => 'INR',
        ], $vendor, 1000.0, 9104, $mockApi, (int) $outlet->id);

        $this->assertTrue($result['split_attached']);
        $this->assertEquals(900.0, $result['vendor_amount']);
        $this->assertNull($result['payment_owner_id']);
        $this->assertNull($result['agreement_id']);

        $rows = RazorpayTransfer::where('outlet_id', $outlet->id)->orderBy('id')->get();
        $this->assertCount(1, $rows);
        $this->assertEquals('vendor', $rows[0]->transfer_role);
        $this->assertEquals($vendor->id, (int) $rows[0]->owner_id);

        $this->dropOutletPaymentSetup($setup);
    }

    /** Shared-owner variant: the outlet row itself is owned by a different top-level owner than the booking vendor, with no explicit link. */
    private function makeSharedOwnerOutletSetup(int $suffix, string $operatorKyc = 'activated'): array
    {
        // Idempotent: a previous interrupted run may have left rows behind.
        $stale = Owner::where('username', 'like', 'so_%_' . $suffix)->get();
        foreach ($stale as $owner) {
            BusinessOutlet::where('owner_id', $owner->id)->delete();
            BusinessOutlet::where('payment_owner_id', $owner->id)->update(['payment_owner_id' => null]);
            $owner->delete();
        }
        $vendor = new Owner();
        $vendor->forceFill([
            'username' => 'so_vendor_' . $suffix, 'email' => 'so_vendor_' . $suffix . '@test.local',
            'password' => bcrypt('test'), 'parent_id' => 0,
            'razorpay_account_id' => 'acc_shared_' . $suffix, 'kyc_status' => 'activated',
        ]);
        $vendor->save();

        $operator = new Owner();
        $operator->forceFill([
            'username' => 'so_op_' . $suffix, 'email' => 'so_op_' . $suffix . '@test.local',
            'password' => bcrypt('test'), 'parent_id' => 0,
            'razorpay_account_id' => 'acc_op_' . $suffix, 'kyc_status' => $operatorKyc,
        ]);
        $operator->save();

        $outlet = new BusinessOutlet();
        $outlet->forceFill([
            'owner_id' => $operator->id, 'payment_owner_id' => null,
            'name' => 'Outlet ' . $suffix, 'slug' => 'so-outlet-' . $suffix, 'is_active' => 1,
        ]);
        $outlet->save();

        return [$vendor, $operator, $outlet];
    }

    private function dropSharedOwnerOutletSetup(array $setup): void
    {
        [$vendor, $operator, $outlet] = $setup;
        RazorpayTransfer::where('outlet_id', $outlet->id)->delete();
        $outlet->delete();
        $operator->delete();
        $vendor->delete();
    }

    public function test_outlet_owner_id_settles_single_transfer_without_link(): void
    {
        // Rs 1000 payable, no agreement, no explicit link: platform
        // fee 10% = 100, vendor amount 900 — one transfer of Rs 900
        // to the outlet's own owner only, role outlet_owner, no
        // brand transfer. This is the shared-owner variant: the
        // booking vendor is the shared owner, the outlet row is
        // owned by its own operator.
        $setup = $this->makeSharedOwnerOutletSetup(9201);
        [$vendor, $operator, $outlet] = $setup;

        $mockOrderApi = $this->createMock(\Razorpay\Api\Order::class);
        $mockOrderApi->expects($this->once())
            ->method('create')
            ->with($this->callback(function ($params) use ($operator) {
                return isset($params['transfers']) && count($params['transfers']) === 1
                    && $params['transfers'][0]['account'] === $operator->razorpay_account_id
                    && $params['transfers'][0]['amount'] === 90000
                    && $params['transfers'][0]['notes']['transfer_role'] === 'outlet_owner';
            }))
            ->willReturn(['id' => 'order_so_9201', 'amount' => 100000, 'currency' => 'INR']);

        $mockApi = $this->createMock(RazorpayApi::class);
        $mockApi->order = $mockOrderApi;

        $result = $this->service->createOrderWithSplit([
            'receipt' => 'booking_9201_test',
            'amount' => 100000,
            'currency' => 'INR',
        ], $vendor, 1000.0, 9201, $mockApi, (int) $outlet->id);

        $this->assertTrue($result['split_attached']);
        $this->assertEquals(900.0, $result['vendor_amount']);
        $this->assertEquals(0.0, $result['brand_amount']);
        $this->assertNull($result['agreement_id']);
        $this->assertEquals($operator->id, $result['payment_owner_id']);

        $rows = RazorpayTransfer::where('outlet_id', $outlet->id)->orderBy('id')->get();
        $this->assertCount(1, $rows);
        $this->assertEquals('outlet_owner', $rows[0]->transfer_role);
        $this->assertEquals(900.0, (float) $rows[0]->amount);
        $this->assertEquals($operator->id, (int) $rows[0]->owner_id);
        $this->assertEquals($operator->razorpay_account_id, $rows[0]->razorpay_account_id);
        $this->assertNull($rows[0]->franchise_agreement_id);

        $this->dropSharedOwnerOutletSetup($setup);
    }

    public function test_outlet_owner_id_blocked_when_kyc_pending(): void
    {
        // The outlet's own owner is KYC-pending: that outlet alone
        // blocks Razorpay checkout; no order is created, no money
        // moves, and nothing falls back to the shared vendor. The
        // guest is offered UPI instead.
        $setup = $this->makeSharedOwnerOutletSetup(9202, 'pending');
        [$vendor, $operator, $outlet] = $setup;

        $mockOrderApi = $this->createMock(\Razorpay\Api\Order::class);
        $mockOrderApi->expects($this->never())->method('create');

        $mockApi = $this->createMock(RazorpayApi::class);
        $mockApi->order = $mockOrderApi;

        $this->expectException(RazorpayVerifyException::class);
        $this->expectExceptionMessage('not activated for Razorpay');

        try {
            $this->service->createOrderWithSplit([
                'receipt' => 'booking_9202_test',
                'amount' => 100000,
                'currency' => 'INR',
            ], $vendor, 1000.0, 9202, $mockApi, (int) $outlet->id);
        } finally {
            $this->assertNull(RazorpayTransfer::where('outlet_id', $outlet->id)->first());
            $this->dropSharedOwnerOutletSetup($setup);
        }
    }

    public function test_explicit_payment_owner_link_wins_over_outlet_owner_id(): void
    {
        // Precedence: an explicit link beats the outlet's own owner.
        // The outlet row is owned by one operator, the link points
        // at a third owner — the single transfer goes to the linked
        // owner, nothing goes to the outlet owner.
        $setup = $this->makeSharedOwnerOutletSetup(9203);
        [$vendor, $operator, $outlet] = $setup;

        $third = new Owner();
        Owner::where('email', 'so_third_9203@test.local')->delete();
        $third->forceFill([
            'username' => 'so_third_9203', 'email' => 'so_third_9203@test.local',
            'password' => bcrypt('test'), 'parent_id' => 0,
            'razorpay_account_id' => 'acc_third_9203', 'kyc_status' => 'activated',
        ]);
        $third->save();
        $outlet->payment_owner_id = $third->id;
        $outlet->save();

        $mockOrderApi = $this->createMock(\Razorpay\Api\Order::class);
        $mockOrderApi->expects($this->once())
            ->method('create')
            ->with($this->callback(function ($params) use ($third) {
                return isset($params['transfers']) && count($params['transfers']) === 1
                    && $params['transfers'][0]['account'] === $third->razorpay_account_id
                    && $params['transfers'][0]['amount'] === 90000;
            }))
            ->willReturn(['id' => 'order_so_9203', 'amount' => 100000, 'currency' => 'INR']);

        $mockApi = $this->createMock(RazorpayApi::class);
        $mockApi->order = $mockOrderApi;

        try {
            $result = $this->service->createOrderWithSplit([
                'receipt' => 'booking_9203_test',
                'amount' => 100000,
                'currency' => 'INR',
            ], $vendor, 1000.0, 9203, $mockApi, (int) $outlet->id);

            $this->assertTrue($result['split_attached']);
            $this->assertEquals($third->id, $result['payment_owner_id']);
            $this->assertNull(RazorpayTransfer::where('owner_id', $operator->id)->where('outlet_id', $outlet->id)->first());
        } finally {
            RazorpayTransfer::where('outlet_id', $outlet->id)->delete();
            $outlet->payment_owner_id = null;
            $outlet->save();
            $third->delete();
            $this->dropSharedOwnerOutletSetup($setup);
        }
    }
}
