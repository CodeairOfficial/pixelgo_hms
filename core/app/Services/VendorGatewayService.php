<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Owner;
use App\Models\OwnerPaymentGateway;
use App\Models\OwnerSubscription;
use App\Models\PaymentLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api as RazorpayApi;

/**
 * Phase 5 (vendor-owned gateway, Option 1): the vendor links their OWN
 * gateway account and bookings for that vendor are charged through it —
 * money never lands in the platform account. The platform commission
 * cannot be cut by a Route split on money it never holds, so the
 * commission model is the subscription (plan decision, section 4):
 * a vendor-owned gateway activates only while the owner holds an
 * active OwnerSubscription.
 *
 * Only Razorpay has a full checkout path here (order + verify + refund
 * + webhook all run against the vendor keys). Cashfree, Stripe,
 * PhonePe and PayU have credential schemas and a live key check so
 * their keys validate at save time, but no checkout flow yet — their
 * checkout must fail loud, never pretend to charge. Paytm is not
 * offered: its live payment-aggregator status is unverified (plan
 * Phase 5).
 */
class VendorGatewayService
{
    /** Gateways a vendor may link as their own. UPI / bank transfer are manual rails, not owned gateways. */
    public const VENDOR_OWNED_GATEWAYS = ['razorpay', 'cashfree', 'stripe', 'phonepe', 'payu'];

    /** Credential schema per vendor-owned gateway: required fields and formats. Unknown keys are rejected. */
    public static function schemas(): array
    {
        return [
            'razorpay' => [
                'label' => 'Razorpay',
                'fields' => [
                    'key_id' => ['label' => 'Key ID', 'required' => true, 'pattern' => '/^rzp_(test|live)_[A-Za-z0-9]+$/'],
                    'key_secret' => ['label' => 'Key Secret', 'required' => true],
                    'webhook_secret' => ['label' => 'Webhook Secret', 'required' => false],
                ],
            ],
            'cashfree' => [
                'label' => 'Cashfree',
                'fields' => [
                    'client_id' => ['label' => 'Client ID', 'required' => true],
                    'client_secret' => ['label' => 'Client Secret', 'required' => true],
                    'environment' => ['label' => 'Environment', 'required' => false, 'pattern' => '/^(sandbox|production)$/'],
                ],
            ],
            'stripe' => [
                'label' => 'Stripe',
                'fields' => [
                    'publishable_key' => ['label' => 'Publishable Key', 'required' => true, 'pattern' => '/^pk_(test|live)_[A-Za-z0-9]+$/'],
                    'secret_key' => ['label' => 'Secret Key', 'required' => true, 'pattern' => '/^sk_(test|live)_[A-Za-z0-9]+$/'],
                    'webhook_secret' => ['label' => 'Webhook Secret', 'required' => false],
                ],
            ],
            'phonepe' => [
                'label' => 'PhonePe',
                'fields' => [
                    'merchant_id' => ['label' => 'Merchant ID', 'required' => true],
                    'salt_key' => ['label' => 'Salt Key', 'required' => true],
                    'salt_index' => ['label' => 'Salt Index', 'required' => true, 'pattern' => '/^\d+$/'],
                    'environment' => ['label' => 'Environment', 'required' => false, 'pattern' => '/^(sandbox|production)$/'],
                ],
            ],
            'payu' => [
                'label' => 'PayU',
                'fields' => [
                    'merchant_key' => ['label' => 'Merchant Key', 'required' => true],
                    'merchant_salt' => ['label' => 'Merchant Salt', 'required' => true],
                    'environment' => ['label' => 'Environment', 'required' => false, 'pattern' => '/^(sandbox|production)$/'],
                ],
            ],
        ];
    }

    public static function isVendorOwnedGateway(string $gatewayName): bool
    {
        return in_array($gatewayName, self::VENDOR_OWNED_GATEWAYS, true);
    }

    /**
     * Validate vendor-owned gateway credentials against the schema.
     * Returns an error message, or null when the credentials are usable.
     * Never accepts arbitrary JSON: unknown keys and missing required
     * fields are rejected, and key formats are checked where the
     * gateway has a known prefix.
     */
    public static function validateCredentials(string $gatewayName, array $credentials): ?string
    {
        $schema = self::schemas()[$gatewayName] ?? null;
        if (!$schema) {
            return 'This gateway cannot be configured as a vendor-owned gateway.';
        }
        $allowed = array_keys($schema['fields']);
        foreach (array_keys($credentials) as $key) {
            if (!in_array($key, $allowed, true)) {
                return "Unknown credential field: {$key}.";
            }
        }
        foreach ($schema['fields'] as $field => $rule) {
            $value = trim((string) ($credentials[$field] ?? ''));
            if (($rule['required'] ?? false) && $value === '') {
                return $rule['label'] . ' is required.';
            }
            if ($value !== '' && isset($rule['pattern']) && !preg_match($rule['pattern'], $value)) {
                return $rule['label'] . ' has an invalid format.';
            }
        }
        return null;
    }

    /** The subscription gate: a vendor-owned gateway is usable only while the owner holds an active subscription. */
    public static function subscriptionActive(Owner $owner): bool
    {
        $subscription = OwnerSubscription::where('owner_id', $owner->id)
            ->orderBy('id', 'desc')
            ->first();
        return $subscription !== null && $subscription->isActive();
    }

    /** The owner's active vendor-owned Razorpay row, or null. */
    public static function vendorRazorpayGateway(Owner $owner): ?OwnerPaymentGateway
    {
        return OwnerPaymentGateway::where('owner_id', $owner->id)
            ->where('gateway_name', 'razorpay')
            ->where('is_active', 1)
            ->first();
    }

    /** Merchant name shown on checkout: the vendor business name, never the platform name. */
    public static function merchantName(Owner $owner): string
    {
        $name = trim((string) ($owner->fullname ?? ''));
        return $name !== '' ? $name : (string) ($owner->username ?? 'Hotel Booking');
    }

    /**
     * Create a Razorpay order against the VENDOR's own keys. No
     * transfers array is attached: the full amount lands in the vendor
     * account, and no Route split exists to cut (the commission is the
     * subscription, not a split). Throws RazorpayVerifyException on any
     * failure so the caller can fall back to the platform gateway.
     */
    public function createVendorOrder(OwnerPaymentGateway $gateway, array $orderParams, ?RazorpayApi $api = null): array
    {
        $credentials = (array) ($gateway->credentials ?? []);
        $key = trim((string) ($credentials['key_id'] ?? $credentials['key'] ?? ''));
        $secret = trim((string) ($credentials['key_secret'] ?? $credentials['secret'] ?? ''));
        if ($key === '' || $secret === '') {
            throw new RazorpayVerifyException('Vendor Razorpay keys are not configured.');
        }
        $api ??= app(RazorpayVerifyService::class)->api($key, $secret);
        $orderParams['payment_capture'] = 1;
        unset($orderParams['transfers']);
        try {
            $order = $api->order->create($orderParams);
        } catch (\Throwable $e) {
            Log::warning('Vendor-owned Razorpay order creation failed', [
                'owner_id' => $gateway->owner_id, 'gateway_id' => $gateway->id, 'error' => $e->getMessage(),
            ]);
            throw new RazorpayVerifyException('The hotel payment gateway is unavailable. Please try again or pay by UPI.');
        }
        return is_array($order) ? $order : $order->toArray();
    }

    /**
     * Pick the API the order lives under: the vendor keys first, the
     * platform keys second. A vendor-gateway order exists only in the
     * vendor account, a platform order only in the platform account,
     * so the fetch decides which keys verify the payment. Throws
     * RazorpayNotFoundException when neither account knows the order.
     */
    public function resolveApiForOrder(string $orderId, Owner $owner, ?RazorpayApi $api = null): array
    {
        $verify = app(RazorpayVerifyService::class);
        $gateway = self::vendorRazorpayGateway($owner);
        if ($gateway) {
            $credentials = (array) ($gateway->credentials ?? []);
            $key = trim((string) ($credentials['key_id'] ?? $credentials['key'] ?? ''));
            $secret = trim((string) ($credentials['key_secret'] ?? $credentials['secret'] ?? ''));
            if ($key !== '' && $secret !== '') {
                try {
                    $vendorApi = $api ?? $verify->api($key, $secret);
                    $verify->fetchOrder($orderId, $vendorApi);
                    return ['api' => $vendorApi, 'gateway' => $gateway];
                } catch (RazorpayNotFoundException $e) {
                    // Not the vendor's order: try the platform keys below.
                } catch (\Throwable $e) {
                    // Vendor keys broken (revoked, network): do not fail
                    // here — the platform lookup below decides.
                    Log::warning('Vendor gateway order lookup failed, trying platform keys', [
                        'owner_id' => $owner->id, 'error' => $e->getMessage(),
                    ]);
                }
            }
        }
        return ['api' => $verify->api(), 'gateway' => null];
    }

    /**
     * Live key check at save time: no money moves, only a cheap
     * authenticated read. Returns ['status' => ok|failed|not_tested,
     * 'message' => ...]. PayU has no cheap read: its keys validate
     * against the schema only, and the test reports not_tested until
     * a real Rs 1 booking proves them.
     */
    public function testConnection(OwnerPaymentGateway $gateway): array
    {
        $credentials = (array) ($gateway->credentials ?? []);
        return match ($gateway->gateway_name) {
            'razorpay' => $this->testRazorpayConnection(
                (string) ($credentials['key_id'] ?? $credentials['key'] ?? ''),
                (string) ($credentials['key_secret'] ?? $credentials['secret'] ?? ''),
            ),
            'stripe' => $this->testStripeConnection((string) ($credentials['secret_key'] ?? '')),
            'cashfree' => $this->testCashfreeConnection(
                (string) ($credentials['client_id'] ?? ''),
                (string) ($credentials['client_secret'] ?? ''),
                (string) ($credentials['environment'] ?? 'sandbox'),
            ),
            'phonepe' => $this->testPhonePeConnection(
                (string) ($credentials['merchant_id'] ?? ''),
                (string) ($credentials['salt_key'] ?? ''),
                (string) ($credentials['environment'] ?? 'sandbox'),
            ),
            'payu' => ['status' => 'not_tested', 'message' => 'PayU keys cannot be checked without a live transaction. Save them and run a Rs 1 test booking.'],
            default => ['status' => 'not_tested', 'message' => 'This gateway has no connection check.'],
        };
    }

    /** Razorpay key check: list one payment. 401 means bad keys; anything else reachable means the keys work. */
    public function testRazorpayConnection(string $key, string $secret, ?RazorpayApi $api = null): array
    {
        if (trim($key) === '' || trim($secret) === '') {
            return ['status' => 'failed', 'message' => 'Key ID and Key Secret are required.'];
        }
        try {
            $api ??= app(RazorpayVerifyService::class)->api($key, $secret);
            $api->payment->all(['count' => 1]);
            return ['status' => 'ok', 'message' => 'Connected to Razorpay.'];
        } catch (\Throwable $e) {
            return ['status' => 'failed', 'message' => 'Razorpay rejected the keys: ' . $e->getMessage()];
        }
    }

    /** Stripe key check: list one charge. The SDK throws on bad keys. */
    public function testStripeConnection(string $secretKey): array
    {
        if (trim($secretKey) === '') {
            return ['status' => 'failed', 'message' => 'Secret Key is required.'];
        }
        try {
            $client = new \Stripe\StripeClient($secretKey);
            $client->charges->all(['limit' => 1]);
            return ['status' => 'ok', 'message' => 'Connected to Stripe.'];
        } catch (\Throwable $e) {
            return ['status' => 'failed', 'message' => 'Stripe rejected the keys: ' . $e->getMessage()];
        }
    }

    /** Cashfree key check: list one order. 401/403 means bad keys. */
    public function testCashfreeConnection(string $clientId, string $clientSecret, string $environment = 'sandbox'): array
    {
        if (trim($clientId) === '' || trim($clientSecret) === '') {
            return ['status' => 'failed', 'message' => 'Client ID and Client Secret are required.'];
        }
        $base = $environment === 'production' ? 'https://api.cashfree.com' : 'https://sandbox.cashfree.com';
        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'x-client-id' => $clientId,
                    'x-client-secret' => $clientSecret,
                    'x-api-version' => '2023-08-01',
                ])
                ->get($base . '/pg/orders', ['limit' => 1]);
            if ($response->successful()) {
                return ['status' => 'ok', 'message' => 'Connected to Cashfree.'];
            }
            return ['status' => 'failed', 'message' => 'Cashfree rejected the keys (HTTP ' . $response->status() . ').'];
        } catch (\Throwable $e) {
            return ['status' => 'failed', 'message' => 'Could not reach Cashfree: ' . $e->getMessage()];
        }
    }

    /** PhonePe key check: OAuth token grant. A token means the merchant id and salt key are accepted. */
    public function testPhonePeConnection(string $merchantId, string $saltKey, string $environment = 'sandbox'): array
    {
        if (trim($merchantId) === '' || trim($saltKey) === '') {
            return ['status' => 'failed', 'message' => 'Merchant ID and Salt Key are required.'];
        }
        $base = $environment === 'production'
            ? 'https://api.phonepe.com/apis/hermes'
            : 'https://api-preprod.phonepe.com/apis/pg-sandbox';
        try {
            $response = Http::timeout(10)
                ->asForm()
                ->post($base . '/v1/oauth/token', [
                    'client_id' => $merchantId,
                    'client_secret' => $saltKey,
                    'client_version' => 1,
                    'grant_type' => 'client_credentials',
                ]);
            if ($response->successful() && ($response->json('access_token') ?? '') !== '') {
                return ['status' => 'ok', 'message' => 'Connected to PhonePe.'];
            }
            return ['status' => 'failed', 'message' => 'PhonePe rejected the keys (HTTP ' . $response->status() . ').'];
        } catch (\Throwable $e) {
            return ['status' => 'failed', 'message' => 'Could not reach PhonePe: ' . $e->getMessage()];
        }
    }

    /**
     * Refund a booking paid through the vendor's own Razorpay account.
     * The payment lives in the vendor account, so the refund must run
     * against the vendor keys — the platform keys cannot see it.
     * Returns the Razorpay refund array, or null when there is nothing
     * refundable through a vendor gateway for this booking. Throws
     * RazorpayVerifyException when Razorpay refuses the refund.
     */
    public function refundViaVendorGateway(Booking $booking, ?float $amount = null, ?RazorpayApi $api = null): ?array
    {
        $log = PaymentLog::where('booking_id', $booking->id)
            ->where('gateway_name', 'razorpay')
            ->where('status', 'completed')
            ->whereNotNull('owner_payment_gateway_id')
            ->latest()
            ->first();
        if (!$log || trim((string) ($log->transaction_id ?? '')) === '') {
            return null;
        }
        $gateway = OwnerPaymentGateway::find($log->owner_payment_gateway_id);
        if (!$gateway || $gateway->gateway_name !== 'razorpay') {
            return null;
        }
        $credentials = (array) ($gateway->credentials ?? []);
        $key = trim((string) ($credentials['key_id'] ?? $credentials['key'] ?? ''));
        $secret = trim((string) ($credentials['key_secret'] ?? $credentials['secret'] ?? ''));
        if ($key === '' || $secret === '') {
            throw new RazorpayVerifyException('Vendor Razorpay keys are missing. Manual refund review required.');
        }

        $verify = app(RazorpayVerifyService::class);
        $api ??= $verify->api($key, $secret);
        $paymentId = (string) $log->transaction_id;

        // Double-refund hardening, same rule as the platform path:
        // Razorpay's own refund list is the source of truth for what
        // is already refunded (it also catches refunds made from the
        // Razorpay dashboard). A refund is created only for the
        // remainder, never re-created.
        $alreadyRefunded = 0.0;
        foreach ($verify->listRefunds($paymentId, $api) as $r) {
            if (($r['id'] ?? '') !== '' && in_array($r['status'] ?? '', ['processed', 'pending'], true)) {
                $alreadyRefunded += (float) (($r['amount'] ?? 0) / 100);
            }
        }
        $remaining = (float) $log->amount - $alreadyRefunded;
        if ($remaining <= 0) {
            return null;
        }
        $refundAmount = $amount === null ? $remaining : min((float) $amount, $remaining);
        if ($refundAmount <= 0) {
            return null;
        }

        $refund = $verify->createRefund($paymentId, (int) round($refundAmount * 100), $api);
        $confirmed = $verify->fetchRefund($paymentId, (string) ($refund['id'] ?? ''), $api);
        if (!in_array($confirmed['status'] ?? '', ['processed', 'pending'], true)) {
            throw new RazorpayVerifyException('Refund was not confirmed by Razorpay.');
        }
        $booking->createPaymentLog($refundAmount, 'BOOKING_PAYMENT_RETURNED', 'Razorpay', true, $booking->owner_id);
        return $refund;
    }
}
