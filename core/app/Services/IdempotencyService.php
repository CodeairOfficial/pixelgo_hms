<?php

namespace App\Services;

use App\Models\IdempotencyKey;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

/*
 * A1: Idempotency-Key handling for booking / hold endpoints.
 *
 * A client that retries a request (network drop, double tap) sends the
 * same Idempotency-Key header. The first response is stored and replayed
 * verbatim for the same key + endpoint + request body hash, so a retry
 * can never create a second hold or a second booking. A different body
 * under the same key is rejected (422) instead of silently replaying.
 */
class IdempotencyService
{
    public static function headerKey(?string $header): ?string
    {
        $key = trim((string) $header);
        return $key !== '' ? $key : null;
    }

    public static function requestHash(array $payload): string
    {
        ksort($payload);
        return hash('sha256', json_encode($payload));
    }

    /**
     * Returns the stored JsonResponse to replay, or null when this is a
     * fresh request. A body mismatch returns a 422 JsonResponse.
     */
    public function replay(?string $key, string $endpoint, string $hash): ?JsonResponse
    {
        if (!$key) {
            return null;
        }

        $row = IdempotencyKey::where('key', $key)
            ->where('endpoint', $endpoint)
            ->where('expires_at', '>', now())
            ->first();

        if (!$row) {
            return null;
        }

        if ($row->request_hash !== $hash) {
            return response()->json([
                'remark' => 'idempotency_key_reused',
                'status' => 'error',
                'message' => ['error' => ['This Idempotency-Key was already used with a different request body. Use a new key.']],
            ], 422);
        }

        return response()->json($row->response_body, (int) $row->response_status);
    }

    public function store(?string $key, string $endpoint, ?int $userId, string $hash, JsonResponse $response): void
    {
        if (!$key) {
            return;
        }

        try {
            DB::transaction(function () use ($key, $endpoint, $userId, $hash, $response) {
                IdempotencyKey::updateOrCreate(
                    ['key' => $key, 'endpoint' => $endpoint],
                    [
                        'user_id' => $userId,
                        'request_hash' => $hash,
                        'response_status' => $response->getStatusCode(),
                        'response_body' => $response->getData(true),
                        'expires_at' => now()->addHours((int) config('marketplace.booking.idempotency_ttl_hours', 24)),
                    ]
                );
            });
        } catch (\Throwable $e) {
            // Idempotency storage must never fail the booking itself.
            \Log::warning('IdempotencyService::store failed: ' . $e->getMessage());
        }
    }
}
