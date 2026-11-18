<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

/**
 * One small HTTP wrapper for every RazorpayX call, so the service
 * never touches Http directly and tests can fake the transport with
 * Http::fake(). The Razorpay PHP SDK has no Payout/Contact classes,
 * so payouts go over raw HTTP with Basic auth (same key/secret as
 * the gateway — existing merchants reuse their API key).
 */
class RazorpayXHttpClient
{
    public const BASE_URL = 'https://api.razorpay.com/v1';

    public function post(string $path, array $payload = [], ?string $idempotencyKey = null): array
    {
        try {
            $response = $this->client($idempotencyKey)->post(self::BASE_URL . $path, $payload);
        } catch (\Throwable $e) {
            throw new RazorpayXPayoutException('Could not reach RazorpayX: ' . $e->getMessage(), 0, $e);
        }
        return $this->decode($response, $path);
    }

    public function get(string $path): array
    {
        try {
            $response = $this->client()->get(self::BASE_URL . $path);
        } catch (\Throwable $e) {
            throw new RazorpayXPayoutException('Could not reach RazorpayX: ' . $e->getMessage(), 0, $e);
        }
        return $this->decode($response, $path);
    }

    private function client(?string $idempotencyKey = null)
    {
        $key = (string) config('razorpay.key');
        $secret = (string) config('razorpay.secret');
        if ($key === '' || $secret === '') {
            throw new RazorpayXPayoutException('Razorpay API key/secret are not configured.');
        }
        $client = Http::timeout(30)->withBasicAuth($key, $secret);
        if ($idempotencyKey !== null) {
            $client = $client->withHeaders(['X-Payout-Idempotency' => $idempotencyKey]);
        }
        return $client;
    }

    private function decode($response, string $path): array
    {
        $body = $response->json() ?? [];
        if ($response->successful()) {
            return is_array($body) ? $body : [];
        }
        $error = $body['error'] ?? [];
        $message = $error['description'] ?? $error['reason'] ?? ('RazorpayX rejected ' . $path . ' (HTTP ' . $response->status() . ').');
        throw new RazorpayXPayoutException($message, $response->status());
    }
}
