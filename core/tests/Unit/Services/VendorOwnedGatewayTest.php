<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Models\Booking;
use App\Models\BusinessPlan;
use App\Models\Owner;
use App\Models\OwnerPaymentGateway;
use App\Models\OwnerSubscription;
use App\Models\PaymentLog;
use App\Services\RazorpayVerifyException;
use App\Services\VendorGatewayService;
use Razorpay\Api\Api as RazorpayApi;

class VendorOwnedGatewayTest extends TestCase
{
    private VendorGatewayService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new VendorGatewayService();
        // RazorpayVerifyException lives in the same file as
        // RazorpayVerifyService, so load that file: PSR-4 alone cannot
        // find the exception class (no RazorpayVerifyException.php).
        new \App\Services\RazorpayVerifyService();
    }

    // ---------- schemas ----------

    public function test_schemas_reject_unknown_credential_field(): void
    {
        $error = VendorGatewayService::validateCredentials('razorpay', [
            'key_id' => 'rzp_test_abc123', 'key_secret' => 'secret', 'evil' => 'x',
        ]);
        $this->assertStringContainsString('Unknown credential field', (string) $error);
    }

    public function test_schemas_require_fields_and_key_format(): void
    {
        $this->assertStringContainsString('Key Secret is required',
            (string) VendorGatewayService::validateCredentials('razorpay', ['key_id' => 'rzp_test_abc123']));
        $this->assertStringContainsString('invalid format',
            (string) VendorGatewayService::validateCredentials('razorpay', ['key_id' => 'not_a_key', 'key_secret' => 's']));
        $this->assertStringContainsString('invalid format',
            (string) VendorGatewayService::validateCredentials('stripe', ['publishable_key' => 'pk_test_ok', 'secret_key' => 'bad']));
        $this->assertStringContainsString('Salt Index is required',
            (string) VendorGatewayService::validateCredentials('phonepe', ['merchant_id' => 'M1', 'salt_key' => 's']));
        $this->assertStringContainsString('cannot be configured',
            (string) VendorGatewayService::validateCredentials('paytm', ['key' => 'x']));
    }

    public function test_schemas_accept_valid_credentials_for_all_gateways(): void
    {
        $this->assertNull(VendorGatewayService::validateCredentials('razorpay',
            ['key_id' => 'rzp_test_abc123', 'key_secret' => 's', 'webhook_secret' => 'w']));
        $this->assertNull(VendorGatewayService::validateCredentials('cashfree',
            ['client_id' => 'c', 'client_secret' => 's', 'environment' => 'sandbox']));
        $this->assertNull(VendorGatewayService::validateCredentials('stripe',
            ['publishable_key' => 'pk_test_abc', 'secret_key' => 'sk_test_abc']));
        $this->assertNull(VendorGatewayService::validateCredentials('phonepe',
            ['merchant_id' => 'M1', 'salt_key' => 's', 'salt_index' => '1']));
        $this->assertNull(VendorGatewayService::validateCredentials('payu',
            ['merchant_key' => 'k', 'merchant_salt' => 's']));
    }

    // ---------- subscription gate ----------

    private function makeOwner(int $suffix): Owner
    {
        Owner::where('username', 'vg_' . $suffix)->delete();
        $owner = new Owner();
        $owner->forceFill([
            'username' => 'vg_' . $suffix, 'email' => 'vg_' . $suffix . '@test.local',
            'password' => bcrypt('test'), 'parent_id' => 0,
            'firstname' => 'Vendor', 'lastname' => 'Gateway' . $suffix,
        ]);
        $owner->save();
        return $owner;
    }

    private function makePlan(): BusinessPlan
    {
        $plan = BusinessPlan::first();
        if ($plan) {
            return $plan;
        }
        $plan = new BusinessPlan();
        $plan->forceFill(['name' => 'Phase 5 Test Plan', 'base_price' => 0, 'additional_outlet_price' => 0, 'status' => 1]);
        $plan->save();
        return $plan;
    }

    private function makeSubscription(Owner $owner, BusinessPlan $plan, string $expires): OwnerSubscription
    {
        $sub = new OwnerSubscription();
        $sub->forceFill([
            'owner_id' => $owner->id, 'business_plan_id' => $plan->id,
            'modes' => ['hotel'], 'outlets' => 1, 'price' => 0,
            'expires_at' => $expires, 'status' => 1,
        ]);
        $sub->save();
        return $sub;
    }

    public function test_subscription_gate_needs_active_subscription(): void
    {
        $owner = $this->makeOwner(51);
        $plan = $this->makePlan();
        try {
            $this->assertFalse(VendorGatewayService::subscriptionActive($owner));

            $expired = $this->makeSubscription($owner, $plan, now()->subDay()->toDateTimeString());
            $this->assertFalse(VendorGatewayService::subscriptionActive($owner));
            $expired->delete();

            $active = $this->makeSubscription($owner, $plan, now()->addMonth()->toDateTimeString());
            $this->assertTrue(VendorGatewayService::subscriptionActive($owner));
            $active->delete();
        } finally {
            OwnerSubscription::where('owner_id', $owner->id)->delete();
            $owner->delete();
        }
    }

    // ---------- vendor order creation ----------

    private function makeGatewayRow(Owner $owner, array $credentials): OwnerPaymentGateway
    {
        $row = new OwnerPaymentGateway();
        $row->forceFill([
            'owner_id' => $owner->id, 'gateway_name' => 'razorpay',
            'credentials' => $credentials, 'is_active' => 1,
        ]);
        $row->save();
        return $row;
    }

    public function test_create_vendor_order_sends_no_transfers(): void
    {
        // Money lands in the vendor account in full: no transfers key
        // at all, payment_capture 1. A transfers key here would mean
        // the Route split was applied to vendor-owned money.
        $owner = $this->makeOwner(52);
        $row = $this->makeGatewayRow($owner, ['key_id' => 'rzp_test_vendor', 'key_secret' => 'secret']);
        try {
            $mockOrderApi = $this->createMock(\Razorpay\Api\Order::class);
            $mockOrderApi->expects($this->once())
                ->method('create')
                ->with($this->callback(function ($params) {
                    return !isset($params['transfers'])
                        && $params['amount'] === 100
                        && $params['payment_capture'] === 1
                        && $params['receipt'] === 'b_52_test';
                }))
                ->willReturn(['id' => 'order_vendor_52', 'amount' => 100, 'currency' => 'INR']);
            $mockApi = $this->createMock(RazorpayApi::class);
            $mockApi->order = $mockOrderApi;

            $order = $this->service->createVendorOrder($row, [
                'receipt' => 'b_52_test', 'amount' => 100, 'currency' => 'INR',
            ], $mockApi);
            $this->assertEquals('order_vendor_52', $order['id']);
        } finally {
            $row->delete();
            $owner->delete();
        }
    }

    public function test_create_vendor_order_throws_on_gateway_failure(): void
    {
        $owner = $this->makeOwner(53);
        $row = $this->makeGatewayRow($owner, ['key_id' => 'rzp_test_bad', 'key_secret' => 'bad']);
        try {
            $mockOrderApi = $this->createMock(\Razorpay\Api\Order::class);
            $mockOrderApi->method('create')->willThrowException(new \Exception('401 Unauthorized'));
            $mockApi = $this->createMock(RazorpayApi::class);
            $mockApi->order = $mockOrderApi;

            $this->expectException(RazorpayVerifyException::class);
            $this->service->createVendorOrder($row, [
                'receipt' => 'b_53_test', 'amount' => 100, 'currency' => 'INR',
            ], $mockApi);
        } finally {
            $row->delete();
            $owner->delete();
        }
    }

    // ---------- order -> api resolution ----------

    public function test_resolve_api_prefers_vendor_keys_when_order_lives_there(): void
    {
        $owner = $this->makeOwner(54);
        $row = $this->makeGatewayRow($owner, ['key_id' => 'rzp_test_vendor', 'key_secret' => 'secret']);
        try {
            $mockOrderApi = $this->createMock(\Razorpay\Api\Order::class);
            $mockOrderApi->expects($this->once())
                ->method('fetch')
                ->with('order_vendor_54')
                ->willReturn($this->entityReturning(['id' => 'order_vendor_54', 'amount' => 100]));
            $mockApi = $this->createMock(RazorpayApi::class);
            $mockApi->order = $mockOrderApi;

            $resolved = $this->service->resolveApiForOrder('order_vendor_54', $owner, $mockApi);
            $this->assertSame($mockApi, $resolved['api']);
            $this->assertEquals($row->id, $resolved['gateway']->id);
        } finally {
            $row->delete();
            $owner->delete();
        }
    }

    public function test_resolve_api_falls_back_to_platform_when_vendor_does_not_know_order(): void
    {
        $owner = $this->makeOwner(55);
        $row = $this->makeGatewayRow($owner, ['key_id' => 'rzp_test_vendor', 'key_secret' => 'secret']);
        try {
            $mockOrderApi = $this->createMock(\Razorpay\Api\Order::class);
            $mockOrderApi->method('fetch')->willThrowException(
                new \App\Services\RazorpayNotFoundException('No such order in this Razorpay account.'));
            $mockApi = $this->createMock(RazorpayApi::class);
            $mockApi->order = $mockOrderApi;

            // Platform keys come from .env; the fetch is never reached
            // in this test — only the gateway choice matters.
            $resolved = $this->service->resolveApiForOrder('order_platform_55', $owner, $mockApi);
            $this->assertNull($resolved['gateway']);
            $this->assertInstanceOf(RazorpayApi::class, $resolved['api']);
        } finally {
            $row->delete();
            $owner->delete();
        }
    }

    // ---------- vendor-key refund ----------

    private function makeDueBooking(Owner $owner, int $suffix): Booking
    {
        $booking = new Booking();
        $booking->forceFill([
            'owner_id' => $owner->id, 'user_id' => 0,
            'booking_number' => 'VG-' . $suffix,
            'booking_daily_price' => 100.0, 'paid_amount' => 1.0,
            'waived_off_amount' => 0.0, 'status' => 1,
        ]);
        $booking->save();
        return $booking;
    }

    /** Razorpay SDK entity double: only toArray() is ever called on it. */
    private function entityReturning(array $data): object
    {
        return new class ($data) {
            public function __construct(private array $data) {}
            public function toArray(): array { return $this->data; }
        };
    }

    public function test_refund_via_vendor_gateway_uses_vendor_keys(): void
    {
        $owner = $this->makeOwner(56);
        $row = $this->makeGatewayRow($owner, ['key_id' => 'rzp_test_vendor', 'key_secret' => 'secret']);
        $booking = $this->makeDueBooking($owner, 56);
        $log = new PaymentLog();
        $log->forceFill([
            'booking_id' => $booking->id, 'owner_id' => $owner->id, 'amount' => 1.0,
            'transaction_id' => 'pay_vg_56', 'gateway_name' => 'razorpay',
            'status' => 'completed', 'type' => 'RECEIVED',
            'owner_payment_gateway_id' => $row->id,
        ]);
        $log->save();
        try {
            $entity = $this->createMock(\Razorpay\Api\Payment::class);
            $entity->method('refunds')->willReturn($this->entityReturning(['items' => []]));
            $entity->method('refund')->with(['amount' => 100])
                ->willReturn($this->entityReturning(['id' => 'rfnd_vg_56', 'status' => 'processed', 'amount' => 100]));
            $entity->method('fetchRefund')->with('rfnd_vg_56')
                ->willReturn($this->entityReturning(['id' => 'rfnd_vg_56', 'status' => 'processed']));

            $paymentResource = $this->createMock(\Razorpay\Api\Payment::class);
            $paymentResource->method('fetch')->with('pay_vg_56')->willReturn($entity);

            $mockApi = $this->createMock(RazorpayApi::class);
            $mockApi->payment = $paymentResource;

            $refund = $this->service->refundViaVendorGateway($booking, null, $mockApi);
            $this->assertEquals('rfnd_vg_56', $refund['id']);

            $reversal = PaymentLog::where('booking_id', $booking->id)
                ->where('type', 'BOOKING_PAYMENT_RETURNED')->first();
            $this->assertNotNull($reversal);
            $this->assertEquals(1.0, (float) $reversal->amount);
        } finally {
            PaymentLog::where('booking_id', $booking->id)->delete();
            $row->delete();
            $booking->delete();
            $owner->delete();
        }
    }

    public function test_refund_via_vendor_gateway_returns_null_without_vendor_log(): void
    {
        $owner = $this->makeOwner(57);
        $booking = $this->makeDueBooking($owner, 57);
        try {
            $mockApi = $this->createMock(RazorpayApi::class);
            $this->assertNull($this->service->refundViaVendorGateway($booking, null, $mockApi));
        } finally {
            $booking->delete();
            $owner->delete();
        }
    }

    // ---------- test-connection (offline shape) ----------

    public function test_payu_test_connection_reports_not_tested(): void
    {
        $owner = $this->makeOwner(58);
        $row = $this->makeGatewayRow($owner, ['merchant_key' => 'k', 'merchant_salt' => 's']);
        $row->gateway_name = 'payu';
        $row->save();
        try {
            $result = $this->service->testConnection($row);
            $this->assertEquals('not_tested', $result['status']);
            $this->assertStringContainsString('Rs 1 test booking', $result['message']);
        } finally {
            $row->delete();
            $owner->delete();
        }
    }

    public function test_razorpay_test_connection_fails_without_keys(): void
    {
        $result = $this->service->testRazorpayConnection('', '');
        $this->assertEquals('failed', $result['status']);
    }
}
