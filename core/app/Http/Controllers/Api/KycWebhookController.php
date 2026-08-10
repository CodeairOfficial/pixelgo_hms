<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\KycWebhook;
use App\Models\KycWebhookDelivery;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class KycWebhookController extends Controller
{
    /**
     * Display a listing of webhooks.
     */
    public function index(Request $request): JsonResponse
    {
        $ownerId = $request->user()->id;
        
        $webhooks = KycWebhook::where('owner_id', $ownerId)
            ->with(['deliveries' => function ($query) {
                $query->latest()->limit(5);
            }])
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $webhooks->items(),
            'pagination' => [
                'current_page' => $webhooks->currentPage(),
                'last_page' => $webhooks->lastPage(),
                'per_page' => $webhooks->perPage(),
                'total' => $webhooks->total(),
            ],
        ]);
    }

    /**
     * Store a newly created webhook.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'url' => 'required|url|max:500',
            'events' => 'required|array|min:1',
            'events.*' => 'required|string|in:created,updated,deleted,status_changed',
            'retry_count' => 'nullable|integer|min:0|max:5',
            'timeout' => 'nullable|integer|min:5|max:120',
            'headers' => 'nullable|array',
            'headers.*' => 'string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $webhook = KycWebhook::create([
            'owner_id' => $request->user()->id,
            'name' => $request->name,
            'url' => $request->url,
            'secret' => Str::random(32),
            'events' => $request->events,
            'is_active' => true,
            'retry_count' => $request->get('retry_count', 3),
            'timeout' => $request->get('timeout', 30),
            'headers' => $request->get('headers', []),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Webhook created successfully',
            'data' => $webhook,
        ], 201);
    }

    /**
     * Display the specified webhook.
     */
    public function show(Request $request, KycWebhook $webhook): JsonResponse
    {
        if ($webhook->owner_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook not found',
            ], 404);
        }

        $webhook->load(['deliveries' => function ($query) {
            $query->latest()->limit(10);
        }]);

        return response()->json([
            'success' => true,
            'data' => $webhook,
        ]);
    }

    /**
     * Update the specified webhook.
     */
    public function update(Request $request, KycWebhook $webhook): JsonResponse
    {
        if ($webhook->owner_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook not found',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'url' => 'sometimes|required|url|max:500',
            'events' => 'sometimes|required|array|min:1',
            'events.*' => 'required|string|in:created,updated,deleted,status_changed',
            'is_active' => 'sometimes|boolean',
            'retry_count' => 'nullable|integer|min:0|max:5',
            'timeout' => 'nullable|integer|min:5|max:120',
            'headers' => 'nullable|array',
            'headers.*' => 'string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $webhook->update($request->only([
            'name', 'url', 'events', 'is_active', 'retry_count', 'timeout', 'headers'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Webhook updated successfully',
            'data' => $webhook,
        ]);
    }

    /**
     * Remove the specified webhook.
     */
    public function destroy(Request $request, KycWebhook $webhook): JsonResponse
    {
        if ($webhook->owner_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook not found',
            ], 404);
        }

        $webhook->delete();

        return response()->json([
            'success' => true,
            'message' => 'Webhook deleted successfully',
        ]);
    }

    /**
     * Get webhook deliveries.
     */
    public function deliveries(Request $request, KycWebhook $webhook): JsonResponse
    {
        if ($webhook->owner_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook not found',
            ], 404);
        }

        $deliveries = $webhook->deliveries()
            ->with('guest:id,name,email')
            ->when($request->get('status'), function ($query, $status) {
                if ($status === 'successful') {
                    $query->where('is_successful', true);
                } elseif ($status === 'failed') {
                    $query->where('is_successful', false);
                }
            })
            ->when($request->get('event_type'), function ($query, $eventType) {
                $query->where('event_type', $eventType);
            })
            ->latest()
            ->paginate($request->get('per_page', 20));

        return response()->json([
            'success' => true,
            'data' => $deliveries->items(),
            'pagination' => [
                'current_page' => $deliveries->currentPage(),
                'last_page' => $deliveries->lastPage(),
                'per_page' => $deliveries->perPage(),
                'total' => $deliveries->total(),
            ],
            'summary' => [
                'total_deliveries' => $webhook->deliveries()->count(),
                'successful_deliveries' => $webhook->deliveries()->where('is_successful', true)->count(),
                'failed_deliveries' => $webhook->deliveries()->where('is_successful', false)->count(),
            ],
        ]);
    }

    /**
     * Regenerate webhook secret.
     */
    public function regenerateSecret(Request $request, KycWebhook $webhook): JsonResponse
    {
        if ($webhook->owner_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook not found',
            ], 404);
        }

        $webhook->update([
            'secret' => Str::random(32),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Webhook secret regenerated successfully',
            'data' => [
                'secret' => $webhook->secret,
            ],
        ]);
    }

    /**
     * Test webhook delivery.
     */
    public function test(Request $request, KycWebhook $webhook): JsonResponse
    {
        if ($webhook->owner_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook not found',
            ], 404);
        }

        try {
            $testPayload = [
                'event' => 'test',
                'timestamp' => now()->toISOString(),
                'data' => [
                    'message' => 'This is a test webhook delivery',
                    'webhook_id' => $webhook->id,
                    'webhook_name' => $webhook->name,
                ],
                'metadata' => [
                    'test' => true,
                    'user_id' => $request->user()->id,
                ],
            ];

            $payloadJson = json_encode($testPayload);
            $headers = array_merge([
                'Content-Type' => 'application/json',
                'X-Webhook-Signature' => $webhook->generateSignature($payloadJson),
                'X-Webhook-Event' => 'test',
                'User-Agent' => 'Hotel-KYC-Webhook/1.0',
            ], $webhook->headers ?? []);

            $response = \Illuminate\Support\Facades\Http::timeout($webhook->timeout ?? 30)
                ->withHeaders($headers)
                ->post($webhook->url, $testPayload);

            return response()->json([
                'success' => true,
                'message' => 'Test webhook sent successfully',
                'data' => [
                    'status_code' => $response->status(),
                    'response_body' => $response->body(),
                    'response_time' => $response->transferStats?->getTransferTime(),
                ],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Test webhook failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}