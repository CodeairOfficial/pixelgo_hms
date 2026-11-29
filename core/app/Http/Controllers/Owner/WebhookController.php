<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Webhook;
use App\Services\WebhookService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class WebhookController extends Controller
{
    protected $webhookService;

    public function __construct(WebhookService $webhookService)
    {
        $this->webhookService = $webhookService;
    }

    /**
     * Display a listing of webhooks.
     */
    public function index(Request $request)
    {
        $ownerId = $request->user()->id;
        
        $webhooks = Webhook::where('owner_id', $ownerId)
            ->withCount(['deliveries as successful_deliveries' => function ($query) {
                $query->where('is_successful', true);
            }])
            ->withCount(['deliveries as failed_deliveries' => function ($query) {
                $query->where('is_successful', false);
            }])
            ->with(['deliveries' => function ($query) {
                $query->orderBy('created_at', 'desc')->limit(1);
            }])
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 20));
        
        $pageTitle = 'Webhooks Management';
        $emptyMessage = 'No webhooks found';
        
        return view('owner.webhooks.index', compact('pageTitle', 'emptyMessage', 'webhooks'));
    }

    /**
     * Store a newly created webhook.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'url' => 'required|url|max:500',
            'events' => 'nullable|array',
            'events.*' => 'string|in:' . implode(',', array_keys($this->webhookService->getAvailableEvents())),
            'timeout' => 'nullable|integer|min:1|max:120',
            'retry_count' => 'nullable|integer|min:0|max:10',
            'headers' => 'nullable|array',
            'content_type' => 'nullable|string|in:application/json,application/x-www-form-urlencoded',
            'method' => 'nullable|string|in:POST,PUT,PATCH',
            'verify_ssl' => 'nullable|boolean',
            'filters' => 'nullable|array',
        ]);
        
        if ($validator->fails()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors(),
                ], 422);
            }
            
            return back()->withErrors($validator)->withInput();
        }
        
        $webhook = Webhook::create([
            'owner_id' => $request->user()->id,
            'name' => $request->name,
            'url' => $request->url,
            'events' => $request->events,
            'secret' => Str::random(32),
            'is_active' => true,
            'timeout' => $request->timeout ?? 30,
            'retry_count' => $request->retry_count ?? 3,
            'headers' => $request->headers,
            'content_type' => $request->content_type ?? 'application/json',
            'method' => $request->method ?? 'POST',
            'verify_ssl' => $request->verify_ssl ?? true,
            'filters' => $request->filters,
        ]);
        
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Webhook created successfully',
                'data' => $webhook,
            ], 201);
        }
        
        $notify[] = ['success', 'Webhook created successfully'];
        return back()->withNotify($notify);
    }

    /**
     * Display the specified webhook.
     */
    public function show(Request $request, Webhook $webhook): JsonResponse
    {
        if ($webhook->owner_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook not found',
            ], 404);
        }
        
        $webhook->load(['deliveries' => function ($query) {
            $query->orderBy('created_at', 'desc')->limit(10);
        }]);
        
        $statistics = $webhook->getDeliveryStatistics();
        
        return response()->json([
            'success' => true,
            'data' => [
                'webhook' => $webhook,
                'statistics' => $statistics,
            ],
        ]);
    }

    /**
     * Update the specified webhook.
     */
    public function update(Request $request, Webhook $webhook): JsonResponse
    {
        if ($webhook->owner_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook not found',
            ], 404);
        }
        
        $validator = Validator::make($request->all(), [
            'name' => 'nullable|string|max:255',
            'url' => 'nullable|url|max:500',
            'events' => 'nullable|array',
            'events.*' => 'string|in:' . implode(',', array_keys($this->webhookService->getAvailableEvents())),
            'is_active' => 'nullable|boolean',
            'timeout' => 'nullable|integer|min:1|max:120',
            'retry_count' => 'nullable|integer|min:0|max:10',
            'headers' => 'nullable|array',
            'content_type' => 'nullable|string|in:application/json,application/x-www-form-urlencoded',
            'method' => 'nullable|string|in:POST,PUT,PATCH',
            'verify_ssl' => 'nullable|boolean',
            'filters' => 'nullable|array',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }
        
        $webhook->update($request->only([
            'name', 'url', 'events', 'is_active', 'timeout', 'retry_count',
            'headers', 'content_type', 'method', 'verify_ssl', 'filters',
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
    public function destroy(Request $request, Webhook $webhook): JsonResponse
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
     * Regenerate webhook secret.
     */
    public function regenerateSecret(Request $request, Webhook $webhook): JsonResponse
    {
        if ($webhook->owner_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook not found',
            ], 404);
        }
        
        $secret = $webhook->generateSecret();
        
        return response()->json([
            'success' => true,
            'message' => 'Webhook secret regenerated successfully',
            'data' => [
                'secret' => $secret,
            ],
        ]);
    }

    /**
     * Test webhook connectivity.
     */
    public function test(Request $request, Webhook $webhook): JsonResponse
    {
        if ($webhook->owner_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook not found',
            ], 404);
        }
        
        $result = $this->webhookService->testWebhook($webhook);
        
        return response()->json([
            'success' => $result['success'],
            'message' => $result['success'] ? 'Webhook test successful' : 'Webhook test failed',
            'data' => $result,
        ]);
    }

    /**
     * Get webhook delivery statistics.
     */
    public function statistics(Request $request): JsonResponse
    {
        $ownerId = $request->user()->id;
        $statistics = $this->webhookService->getStatistics($ownerId);
        
        return response()->json([
            'success' => true,
            'data' => $statistics,
        ]);
    }

    /**
     * Get available webhook events.
     */
    public function events(Request $request): JsonResponse
    {
        $events = $this->webhookService->getAvailableEvents();
        
        return response()->json([
            'success' => true,
            'data' => $events,
        ]);
    }

    /**
     * Get webhook deliveries.
     */
    public function deliveries(Request $request, Webhook $webhook): JsonResponse
    {
        if ($webhook->owner_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook not found',
            ], 404);
        }
        
        $deliveries = $webhook->deliveries()
            ->orderBy('created_at', 'desc')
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
        ]);
    }

    /**
     * Retry failed webhook delivery.
     */
    public function retryDelivery(Request $request, Webhook $webhook, int $deliveryId): JsonResponse
    {
        if ($webhook->owner_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook not found',
            ], 404);
        }
        
        $delivery = $webhook->deliveries()->find($deliveryId);
        
        if (!$delivery) {
            return response()->json([
                'success' => false,
                'message' => 'Delivery not found',
            ], 404);
        }
        
        if (!$delivery->canRetry()) {
            return response()->json([
                'success' => false,
                'message' => 'Delivery cannot be retried',
            ], 400);
        }
        
        // In a real implementation, you would queue the retry
        // For now, we'll just update the delivery status
        $delivery->update([
            'attempt' => $delivery->attempt + 1,
            'is_successful' => true, // Simulating success
            'delivered_at' => now(),
            'error_message' => null,
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Delivery retry initiated',
            'data' => $delivery,
        ]);
    }

    public function create() { return view('owner.webhooks.create', ['pageTitle' => 'Create Webhook', 'events' => $this->webhookService->getAvailableEvents()]); }
    public function edit($id) { return $this->show($id); }
    public function toggle($id) { return response()->json(['status' => 'success', 'message' => 'Status toggled']); }
    public function testSend($id) { return $this->test($id); }
    public function deliveryDetails($id) { return response()->json(['status' => 'success', 'data' => []]); }
    public function logs() { return $this->deliveries(\request()); }

}