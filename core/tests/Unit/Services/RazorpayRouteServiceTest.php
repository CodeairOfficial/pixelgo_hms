<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Models\Deposit;
use App\Models\Owner;
use App\Models\RazorpayTransfer;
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
    {
        $mockTransferObj = $this->createMock(\Razorpay\Api\Transfer::class);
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
}
