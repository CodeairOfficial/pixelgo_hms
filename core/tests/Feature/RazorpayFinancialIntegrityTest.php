<?php

namespace Tests\Feature;

use App\Constants\Status;
use App\Models\Booking;
use App\Models\Owner;
use App\Models\PaymentLog;
use App\Models\RazorpayPaymentOrder;
use App\Models\RazorpayWebhookEvent;
use App\Models\ResortBooking;
use App\Models\Restaurant\RestaurantOrder;
use App\Models\User;
use App\Services\Payments\RazorpayVerificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RazorpayFinancialIntegrityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Config::set('razorpay.key', 'rzp_test_key');
        Config::set('razorpay.secret', 'rzp_test_secret');
        Config::set('razorpay.webhook_secret', 'rzp_webhook_secret');
    }

    private function signCheckout(string $orderId, string $paymentId): string
    {
        return hash_hmac('sha256', $orderId . '|' . $paymentId, 'rzp_test_secret');
    }

    private function signWebhook(string $payload): string
    {
        return hash_hmac('sha256', $payload, 'rzp_webhook_secret');
    }

    private function createBookingForUser(User $user, Owner $owner, float $total = 1000.00, int $status = Status::BOOKING_INITIATE): Booking
    {
        $booking = new Booking();
        $booking->booking_number = 'BK-' . uniqid();
        $booking->user_id = $user->id;
        $booking->owner_id = $owner->id;
        $booking->total_amount = $total;
        $booking->paid_amount = 0;
        $booking->status = $status;
        $booking->save();
        return $booking;
    }

    public function test_checkout_verification_rejects_invalid_signature_wrong_order_wrong_customer_and_uncaptured(): void
    {
        $owner = Owner::forceCreate([
            'firstname' => 'O', 'lastname' => 'A', 'username' => 'oa_' . uniqid(),
            'email' => uniqid() . '@test.com', 'password' => Hash::make('pass'), 'parent_id' => 0, 'status' => 1,
        ]);
        $user1 = User::forceCreate([
            'firstname' => 'U1', 'lastname' => 'T', 'username' => 'u1_' . uniqid(),
            'email' => uniqid() . '@test.com', 'password' => Hash::make('pass'), 'status' => 1,
        ]);
        $user2 = User::forceCreate([
            'firstname' => 'U2', 'lastname' => 'T', 'username' => 'u2_' . uniqid(),
            'email' => uniqid() . '@test.com', 'password' => Hash::make('pass'), 'status' => 1,
        ]);

        $booking = $this->createBookingForUser($user1, $owner, 1000.00);
        RazorpayPaymentOrder::create([
            'razorpay_order_id' => 'order_123',
            'payable_type' => Booking::class,
            'payable_id' => $booking->id,
            'owner_id' => $owner->id,
            'user_id' => $user1->id,
            'expected_amount' => 1000.00,
            'currency' => 'INR',
            'status' => RazorpayPaymentOrder::STATUS_CREATED,
        ]);

        // Wrong customer
        Sanctum::actingAs($user2);
        $this->postJson("/api/payment/razorpay/verify/{$booking->id}", [
            'razorpay_order_id' => 'order_123',
            'razorpay_payment_id' => 'pay_123',
            'razorpay_signature' => $this->signCheckout('order_123', 'pay_123'),
        ])->assertStatus(404);

        // Wrong order ID
        Sanctum::actingAs($user1);
        RazorpayPaymentOrder::create([
            'razorpay_order_id' => 'order_other',
            'payable_type' => Booking::class,
            'payable_id' => $booking->id + 999,
            'owner_id' => $owner->id,
            'user_id' => $user1->id,
            'expected_amount' => 1000.00,
            'currency' => 'INR',
            'status' => RazorpayPaymentOrder::STATUS_CREATED,
        ]);
        $this->postJson("/api/payment/razorpay/verify/{$booking->id}", [
            'razorpay_order_id' => 'order_other',
            'razorpay_payment_id' => 'pay_123',
            'razorpay_signature' => $this->signCheckout('order_other', 'pay_123'),
        ])->assertStatus(403);

        // Invalid signature
        $this->postJson("/api/payment/razorpay/verify/{$booking->id}", [
            'razorpay_order_id' => 'order_123',
            'razorpay_payment_id' => 'pay_123',
            'razorpay_signature' => 'bad_sig',
        ])->assertStatus(422);

        // Uncaptured payment
        $verifier = app(RazorpayVerificationService::class);
        $verifier->setPaymentFetcher(fn () => [
            'id' => 'pay_123',
            'order_id' => 'order_123',
            'status' => 'authorized',
            'currency' => 'INR',
            'amount' => 100000,
        ]);
        $this->app->instance(RazorpayVerificationService::class, $verifier);

        $this->postJson("/api/payment/razorpay/verify/{$booking->id}", [
            'razorpay_order_id' => 'order_123',
            'razorpay_payment_id' => 'pay_123',
            'razorpay_signature' => $this->signCheckout('order_123', 'pay_123'),
        ])->assertStatus(422);
    }

    public function test_duplicate_checkout_verification_is_idempotent_and_uses_captured_amount(): void
    {
        $owner = Owner::forceCreate([
            'firstname' => 'O', 'lastname' => 'A', 'username' => 'oa_' . uniqid(),
            'email' => uniqid() . '@test.com', 'password' => Hash::make('pass'), 'parent_id' => 0, 'status' => 1,
        ]);
        $user = User::forceCreate([
            'firstname' => 'U1', 'lastname' => 'T', 'username' => 'u1_' . uniqid(),
            'email' => uniqid() . '@test.com', 'password' => Hash::make('pass'), 'status' => 1,
        ]);

        $booking = $this->createBookingForUser($user, $owner, 1000.00);
        RazorpayPaymentOrder::create([
            'razorpay_order_id' => 'order_ok',
            'payable_type' => Booking::class,
            'payable_id' => $booking->id,
            'owner_id' => $owner->id,
            'user_id' => $user->id,
            'expected_amount' => 1000.00,
            'currency' => 'INR',
            'status' => RazorpayPaymentOrder::STATUS_CREATED,
        ]);

        $verifier = app(RazorpayVerificationService::class);
        $verifier->setPaymentFetcher(fn () => [
            'id' => 'pay_ok',
            'order_id' => 'order_ok',
            'status' => 'captured',
            'currency' => 'INR',
            'amount' => 40000, // 400.00 INR partial capture
        ]);
        $this->app->instance(RazorpayVerificationService::class, $verifier);

        Sanctum::actingAs($user);
        $sig = $this->signCheckout('order_ok', 'pay_ok');

        $this->postJson("/api/payment/razorpay/verify/{$booking->id}", [
            'razorpay_order_id' => 'order_ok',
            'razorpay_payment_id' => 'pay_ok',
            'razorpay_signature' => $sig,
            'amount' => 99999, // Client-tampered amount must be ignored
        ])->assertStatus(200)->assertJsonPath('data.captured_amount', 400);

        // Second call must be idempotent
        $this->postJson("/api/payment/razorpay/verify/{$booking->id}", [
            'razorpay_order_id' => 'order_ok',
            'razorpay_payment_id' => 'pay_ok',
            'razorpay_signature' => $sig,
        ])->assertStatus(200)->assertJsonPath('data.already_settled', true);

        $this->assertEquals(400.00, (float) $booking->fresh()->paid_amount);
        $this->assertEquals(1, PaymentLog::where('booking_id', $booking->id)->count());
    }

    public function test_webhook_idempotency_partial_settlement_and_conflict_rejection(): void
    {
        $owner = Owner::forceCreate([
            'firstname' => 'O', 'lastname' => 'A', 'username' => 'oa_' . uniqid(),
            'email' => uniqid() . '@test.com', 'password' => Hash::make('pass'), 'parent_id' => 0, 'status' => 1,
        ]);

        $resort = new ResortBooking();
        $resort->owner_id = $owner->id;
        $resort->total_amount = 2000.00;
        $resort->paid_amount = 0;
        $resort->payment_status = 'unpaid';
        $resort->status = ResortBooking::PENDING;
        $resort->save();

        $payload = json_encode([
            'event' => 'payment.captured',
            'payload' => [
                'order' => ['entity' => ['id' => 'order_r1', 'receipt' => 'resort_' . $resort->id . '_1']],
                'payment' => ['entity' => [
                    'id' => 'pay_r1',
                    'order_id' => 'order_r1',
                    'status' => 'captured',
                    'currency' => 'INR',
                    'amount' => 50000, // 500.00 INR partial
                ]],
            ],
        ]);

        // Invalid HMAC
        $this->postJson('/webhook/razorpay/global', json_decode($payload, true), [
            'x-razorpay-signature' => 'invalid',
        ])->assertStatus(400);

        // Valid webhook
        $this->call('POST', '/webhook/razorpay/global', [], [], [], [
            'HTTP_X_RAZORPAY_SIGNATURE' => $this->signWebhook($payload),
            'HTTP_X_RAZORPAY_EVENT_ID' => 'evt_1',
            'CONTENT_TYPE' => 'application/json',
        ], $payload)->assertStatus(200);

        $resort->refresh();
        $this->assertEquals(500.00, (float) $resort->paid_amount);
        $this->assertEquals('partial', $resort->payment_status);

        // Duplicate identical webhook
        $this->call('POST', '/webhook/razorpay/global', [], [], [], [
            'HTTP_X_RAZORPAY_SIGNATURE' => $this->signWebhook($payload),
            'HTTP_X_RAZORPAY_EVENT_ID' => 'evt_1',
            'CONTENT_TYPE' => 'application/json',
        ], $payload)->assertStatus(200)->assertJsonPath('duplicate', true);

        $this->assertEquals(500.00, (float) $resort->fresh()->paid_amount);

        // Conflicting duplicate event ID
        $conflicting = json_encode(['event' => 'payment.captured', 'payload' => ['payment' => ['entity' => ['id' => 'pay_other', 'amount' => 100]]]]);
        $this->call('POST', '/webhook/razorpay/global', [], [], [], [
            'HTTP_X_RAZORPAY_SIGNATURE' => $this->signWebhook($conflicting),
            'HTTP_X_RAZORPAY_EVENT_ID' => 'evt_1',
            'CONTENT_TYPE' => 'application/json',
        ], $conflicting)->assertStatus(409);

        $this->assertEquals(1, RazorpayWebhookEvent::where('event_id', 'evt_1')->count());
    }

    public function test_failed_payment_webhook_marks_order_failed_without_confirming_hold(): void
    {
        $owner = Owner::forceCreate([
            'firstname' => 'O', 'lastname' => 'A', 'username' => 'oa_' . uniqid(),
            'email' => uniqid() . '@test.com', 'password' => Hash::make('pass'), 'parent_id' => 0, 'status' => 1,
        ]);

        $resort = new ResortBooking();
        $resort->owner_id = $owner->id;
        $resort->total_amount = 2000.00;
        $resort->paid_amount = 0;
        $resort->payment_status = 'unpaid';
        $resort->status = ResortBooking::PENDING;
        $resort->expires_at = now()->addMinutes(15);
        $resort->save();

        RazorpayPaymentOrder::create([
            'razorpay_order_id' => 'order_fail_1',
            'payable_type' => ResortBooking::class,
            'payable_id' => $resort->id,
            'owner_id' => $owner->id,
            'expected_amount' => 2000.00,
            'currency' => 'INR',
            'status' => RazorpayPaymentOrder::STATUS_CREATED,
        ]);

        $failPayload = json_encode([
            'event' => 'payment.failed',
            'payload' => [
                'payment' => ['entity' => [
                    'id' => 'pay_fail_1',
                    'order_id' => 'order_fail_1',
                    'status' => 'failed',
                ]],
            ],
        ]);

        $this->call('POST', '/webhook/razorpay/global', [], [], [], [
            'HTTP_X_RAZORPAY_SIGNATURE' => $this->signWebhook($failPayload),
            'HTTP_X_RAZORPAY_EVENT_ID' => 'evt_fail_1',
            'CONTENT_TYPE' => 'application/json',
        ], $failPayload)->assertStatus(200);

        $this->assertEquals(ResortBooking::PENDING, (int) $resort->fresh()->status);
        $this->assertEquals('unpaid', $resort->fresh()->payment_status);
        $this->assertEquals(
            RazorpayPaymentOrder::STATUS_FAILED,
            RazorpayPaymentOrder::where('razorpay_order_id', 'order_fail_1')->value('status')
        );
    }
}
