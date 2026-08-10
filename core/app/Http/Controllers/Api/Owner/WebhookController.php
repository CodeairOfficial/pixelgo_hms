<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Webhook;
use App\Models\WebhookEvent;
use App\Models\WebhookDelivery;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class WebhookController extends Controller
{
    /**
     * Get all webhooks for owner
     */
    public function index(Request $request)
    {
        $owner = auth()->user();
        
        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to view webhooks');
        }

        $hotelId = $request->get('hotel_id');
        $status = $request->get('status');
        $eventType = $request->get('event_type');
        
        $query = Webhook::where('owner_id', $owner->id);
        
        if ($hotelId) {
            $query->where('hotel_id', $hotelId);
        }
        
        if ($status) {
            $query->where('status', $status);
        }
        
        if ($eventType) {
            $query->where('event_type', $eventType);
        }
        
        $webhooks = $query->with(['hotel', 'latestDelivery'])
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 20))
            ->through(function($webhook) {
                return [
                    'id' => $webhook->id,
                    'name' => $webhook->name,
                    'url' => $webhook->url,
                    'event_type' => $webhook->event_type,
                    'status' => $webhook->status,
                    'hotel' => $webhook->hotel ? [
                        'id' => $webhook->hotel->id,
                        'name' => $webhook->hotel->name,
                    ] : null,
                    'last_delivery' => $webhook->latestDelivery ? [
                        'status' => $webhook->latestDelivery->status,
                        'response_code' => $webhook->latestDelivery->response_code,
                        'delivered_at' => $webhook->latestDelivery->delivered_at,
                    ] : null,
                    'created_at' => $webhook->created_at,
                    'updated_at' => $webhook->updated_at,
                ];
            });

        $notify = 'Webhooks loaded successfully';
        
        return responseSuccess('webhooks_list', $notify, [
            'webhooks' => $webhooks,
            'total' => $webhooks->total(),
            'per_page' => $webhooks->perPage(),
            'current_page' => $webhooks->currentPage(),
            'last_page' => $webhooks->lastPage(),
        ]);
    }

    /**
     * Create a new webhook
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'url' => 'required|url|max:500',
            'event_type' => 'required|in:booking.created,booking.updated,booking.cancelled,payment.received,checkin.completed,checkout.completed,customer.created,review.submitted',
            'hotel_id' => 'nullable|exists:hotels,id',
            'secret' => 'nullable|string|max:255',
            'headers' => 'nullable|array',
            'retry_count' => 'nullable|integer|min:0|max:10',
            'timeout' => 'nullable|integer|min:1|max:30',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $owner = Auth::guard('owner_api')->user();
        
        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to create webhook');
        }

        // Check hotel ownership if hotel_id provided
        if ($request->hotel_id) {
            $hotel = Hotel::where('id', $request->hotel_id)
                ->where('owner_id', $owner->id)
                ->first();
                
            if (!$hotel) {
                return responseError('hotel_not_found', 'Hotel not found or you do not have permission');
            }
        }

        $webhook = Webhook::create([
            'owner_id' => $owner->id,
            'hotel_id' => $request->hotel_id,
            'name' => $request->name,
            'url' => $request->url,
            'event_type' => $request->event_type,
            'secret' => $request->secret ?? $this->generateSecret(),
            'headers' => $request->headers ?? [],
            'retry_count' => $request->retry_count ?? 3,
            'timeout' => $request->timeout ?? 10,
            'status' => $request->is_active ?? true ? 'active' : 'inactive',
            'last_test_at' => null,
            'last_success_at' => null,
        ]);

        $notify = 'Webhook created successfully';
        
        return responseSuccess('webhook_created', $notify, [
            'webhook' => [
                'id' => $webhook->id,
                'name' => $webhook->name,
                'url' => $webhook->url,
                'event_type' => $webhook->event_type,
                'status' => $webhook->status,
                'secret' => $webhook->secret,
                'created_at' => $webhook->created_at,
            ],
        ]);
    }

    /**
     * Update an existing webhook
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'url' => 'sometimes|url|max:500',
            'event_type' => 'sometimes|in:booking.created,booking.updated,booking.cancelled,payment.received,checkin.completed,checkout.completed,customer.created,review.submitted',
            'secret' => 'sometimes|string|max:255',
            'headers' => 'sometimes|array',
            'retry_count' => 'sometimes|integer|min:0|max:10',
            'timeout' => 'sometimes|integer|min:1|max:30',
            'status' => 'sometimes|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $owner = Auth::guard('owner_api')->user();
        
        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to update webhook');
        }

        $webhook = Webhook::where('id', $id)
            ->where('owner_id', $owner->id)
            ->first();
            
        if (!$webhook) {
            return responseError('webhook_not_found', 'Webhook not found or you do not have permission');
        }

        $webhook->update($request->only([
            'name', 'url', 'event_type', 'secret', 'headers', 
            'retry_count', 'timeout', 'status'
        ]));

        $notify = 'Webhook updated successfully';
        
        return responseSuccess('webhook_updated', $notify, [
            'webhook' => [
                'id' => $webhook->id,
                'name' => $webhook->name,
                'url' => $webhook->url,
                'event_type' => $webhook->event_type,
                'status' => $webhook->status,
                'updated_at' => $webhook->updated_at,
            ],
        ]);
    }

    /**
     * Delete a webhook
     */
    public function destroy($id)
    {
        $owner = Auth::guard('owner_api')->user();
        
        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to delete webhook');
        }

        $webhook = Webhook::where('id', $id)
            ->where('owner_id', $owner->id)
            ->first();
            
        if (!$webhook) {
            return responseError('webhook_not_found', 'Webhook not found or you do not have permission');
        }

        $webhook->delete();

        $notify = 'Webhook deleted successfully';
        
        return responseSuccess('webhook_deleted', $notify, [
            'deleted_id' => $id,
            'deleted_at' => now()->toDateTimeString(),
        ]);
    }

    /**
     * Test a webhook
     */
    public function test(Request $request, $id)
    {
        $owner = Auth::guard('owner_api')->user();
        
        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to test webhook');
        }

        $webhook = Webhook::where('id', $id)
            ->where('owner_id', $owner->id)
            ->first();
            
        if (!$webhook) {
            return responseError('webhook_not_found', 'Webhook not found or you do not have permission');
        }

        if ($webhook->status !== 'active') {
            return responseError('webhook_inactive', 'Webhook is not active. Please activate it first.');
        }

        // Create test payload
        $testPayload = $this->createTestPayload($webhook->event_type);
        
        // Send test webhook
        $result = $this->sendWebhook($webhook, $testPayload, true);
        
        // Update webhook test timestamp
        $webhook->update(['last_test_at' => now()]);

        $notify = 'Webhook test completed';
        
        return responseSuccess('webhook_test_completed', $notify, [
            'webhook_id' => $webhook->id,
            'test_result' => $result,
            'tested_at' => now()->toDateTimeString(),
        ]);
    }

    /**
     * Retry a failed webhook delivery
     */
    public function retry(Request $request, $id, $eventId)
    {
        $owner = Auth::guard('owner_api')->user();
        
        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to retry webhook');
        }

        $webhook = Webhook::where('id', $id)
            ->where('owner_id', $owner->id)
            ->first();
            
        if (!$webhook) {
            return responseError('webhook_not_found', 'Webhook not found or you do not have permission');
        }

        $webhookEvent = WebhookEvent::where('id', $eventId)
            ->where('webhook_id', $webhook->id)
            ->first();
            
        if (!$webhookEvent) {
            return responseError('event_not_found', 'Webhook event not found');
        }

        // Get the failed delivery
        $failedDelivery = WebhookDelivery::where('webhook_event_id', $webhookEvent->id)
            ->where('status', 'failed')
            ->latest()
            ->first();
            
        if (!$failedDelivery) {
            return responseError('no_failed_delivery', 'No failed delivery found for this event');
        }

        // Retry the delivery
        $result = $this->sendWebhook($webhook, $webhookEvent->payload, false, $failedDelivery->retry_count + 1);
        
        // Create new delivery record
        $newDelivery = WebhookDelivery::create([
            'webhook_event_id' => $webhookEvent->id,
            'webhook_id' => $webhook->id,
            'payload' => $webhookEvent->payload,
            'response_code' => $result['response_code'],
            'response_body' => $result['response_body'],
            'status' => $result['success'] ? 'delivered' : 'failed',
            'delivered_at' => $result['success'] ? now() : null,
            'error_message' => $result['error_message'],
            'retry_count' => $failedDelivery->retry_count + 1,
        ]);

        // Update webhook last success if delivered
        if ($result['success']) {
            $webhook->update(['last_success_at' => now()]);
        }

        $notify = $result['success'] ? 'Webhook retry successful' : 'Webhook retry failed';
        
        return responseSuccess('webhook_retry_completed', $notify, [
            'webhook_id' => $webhook->id,
            'event_id' => $webhookEvent->id,
            'delivery_id' => $newDelivery->id,
            'result' => $result,
            'retried_at' => now()->toDateTimeString(),
        ]);
    }

    /**
     * Get webhook events
     */
    public function events(Request $request)
    {
        $owner = Auth::guard('owner_api')->user();
        
        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to view events');
        }

        $webhookId = $request->get('webhook_id');
        $status = $request->get('status');
        $eventType = $request->get('event_type');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        
        $query = WebhookEvent::whereHas('webhook', function($q) use ($owner) {
            $q->where('owner_id', $owner->id);
        });
        
        if ($webhookId) {
            $query->where('webhook_id', $webhookId);
        }
        
        if ($status) {
            $query->where('status', $status);
        }
        
        if ($eventType) {
            $query->where('event_type', $eventType);
        }
        
        if ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }
        
        if ($endDate) {
            $query->where('created_at', '<=', $endDate);
        }
        
        $events = $query->with(['webhook', 'deliveries'])
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 20))
            ->through(function($event) {
                return [
                    'id' => $event->id,
                    'event_type' => $event->event_type,
                    'status' => $event->status,
                    'webhook' => $event->webhook ? [
                        'id' => $event->webhook->id,
                        'name' => $event->webhook->name,
                        'url' => $event->webhook->url,
                    ] : null,
                    'deliveries' => $event->deliveries->map(function($delivery) {
                        return [
                            'id' => $delivery->id,
                            'status' => $delivery->status,
                            'response_code' => $delivery->response_code,
                            'delivered_at' => $delivery->delivered_at,
                            'retry_count' => $delivery->retry_count,
                            'error_message' => $delivery->error_message,
                        ];
                    }),
                    'created_at' => $event->created_at,
                    'payload_summary' => $this->summarizePayload($event->payload),
                ];
            });

        $notify = 'Webhook events loaded successfully';
        
        return responseSuccess('webhook_events', $notify, [
            'events' => $events,
            'total' => $events->total(),
            'per_page' => $events->perPage(),
            'current_page' => $events->currentPage(),
            'last_page' => $events->lastPage(),
        ]);
    }

    /**
     * Get webhook deliveries
     */
    public function deliveries(Request $request)
    {
        $owner = Auth::guard('owner_api')->user();
        
        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to view deliveries');
        }

        $webhookId = $request->get('webhook_id');
        $eventId = $request->get('event_id');
        $status = $request->get('status');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        
        $query = WebhookDelivery::whereHas('webhook', function($q) use ($owner) {
            $q->where('owner_id', $owner->id);
        });
        
        if ($webhookId) {
            $query->where('webhook_id', $webhookId);
        }
        
        if ($eventId) {
            $query->where('webhook_event_id', $eventId);
        }
        
        if ($status) {
            $query->where('status', $status);
        }
        
        if ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }
        
        if ($endDate) {
            $query->where('created_at', '<=', $endDate);
        }
        
        $deliveries = $query->with(['webhook', 'event'])
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 20))
            ->through(function($delivery) {
                return [
                    'id' => $delivery->id,
                    'status' => $delivery->status,
                    'response_code' => $delivery->response_code,
                    'delivered_at' => $delivery->delivered_at,
                    'retry_count' => $delivery->retry_count,
                    'error_message' => $delivery->error_message,
                    'webhook' => $delivery->webhook ? [
                        'id' => $delivery->webhook->id,
                        'name' => $delivery->webhook->name,
                    ] : null,
                    'event' => $delivery->event ? [
                        'id' => $delivery->event->id,
                        'event_type' => $delivery->event->event_type,
                    ] : null,
                    'created_at' => $delivery->created_at,
                    'response_time_ms' => $delivery->response_time_ms,
                ];
            });

        $notify = 'Webhook deliveries loaded successfully';
        
        return responseSuccess('webhook_deliveries', $notify, [
            'deliveries' => $deliveries,
            'total' => $deliveries->total(),
            'per_page' => $deliveries->perPage(),
            'current_page' => $deliveries->currentPage(),
            'last_page' => $deliveries->lastPage(),
            'stats' => $this->getDeliveryStats($owner->id, $startDate, $endDate),
        ]);
    }

    /**
     * Helper methods
     */
    
    private function generateSecret()
    {
        return hash('sha256', uniqid('wh_', true) . microtime());
    }

    private function createTestPayload($eventType)
    {
        $basePayload = [
            'event' => $eventType,
            'timestamp' => now()->toISOString(),
            'test' => true,
        ];
        
        switch ($eventType) {
            case 'booking.created':
                $basePayload['data'] = [
                    'booking_id' => 'test_booking_123',
                    'hotel_id' => 'test_hotel_456',
                    'customer_id' => 'test_customer_789',
                    'check_in' => now()->addDays(7)->toDateString(),
                    'check_out' => now()->addDays(9)->toDateString(),
                    'total_amount' => 299.99,
                    'currency' => 'USD',
                    'status' => 'confirmed',
                ];
                break;
                
            case 'payment.received':
                $basePayload['data'] = [
                    'payment_id' => 'test_payment_123',
                    'booking_id' => 'test_booking_456',
                    'amount' => 299.99,
                    'currency' => 'USD',
                    'payment_method' => 'credit_card',
                    'status' => 'completed',
                ];
                break;
                
            case 'customer.created':
                $basePayload['data'] = [
                    'customer_id' => 'test_customer_123',
                    'email' => 'test@example.com',
                    'name' => 'Test Customer',
                    'phone' => '+1234567890',
                ];
                break;
                
            default:
                $basePayload['data'] = [
                    'message' => 'Test payload for ' . $eventType,
                    'timestamp' => now()->toISOString(),
                ];
        }
        
        return $basePayload;
    }

    private function sendWebhook($webhook, $payload, $isTest = false, $retryCount = 0)
    {
        $startTime = microtime(true);
        
        try {
            // Prepare headers
            $headers = array_merge(
                $webhook->headers ?? [],
                [
                    'Content-Type' => 'application/json',
                    'User-Agent' => 'HotelSystem/1.0',
                    'X-Webhook-Id' => $webhook->id,
                    'X-Event-Type' => $payload['event'] ?? 'unknown',
                    'X-Timestamp' => now()->toISOString(),
                ]
            );
            
            // Add signature if secret is set
            if ($webhook->secret) {
                $signature = hash_hmac('sha256', json_encode($payload), $webhook->secret);
                $headers['X-Webhook-Signature'] = 'sha256=' . $signature;
            }
            
            // Send request
            $response = Http::withHeaders($headers)
                ->timeout($webhook->timeout)
                ->post($webhook->url, $payload);
            
            $responseTime = round((microtime(true) - $startTime) * 1000, 2);
            $success = $response->successful();
            
            return [
                'success' => $success,
                'response_code' => $response->status(),
                'response_body' => $response->body(),
                'response_time_ms' => $responseTime,
                'error_message' => $success ? null : 'HTTP ' . $response->status() . ' response',
                'is_test' => $isTest,
                'retry_count' => $retryCount,
            ];
            
        } catch (\Exception $e) {
            $responseTime = round((microtime(true) - $startTime) * 1000, 2);
            
            return [
                'success' => false,
                'response_code' => 0,
                'response_body' => null,
                'response_time_ms' => $responseTime,
                'error_message' => $e->getMessage(),
                'is_test' => $isTest,
                'retry_count' => $retryCount,
            ];
        }
    }

    private function summarizePayload($payload)
    {
        if (!is_array($payload)) {
            return 'Invalid payload';
        }
        
        $summary = [
            'event' => $payload['event'] ?? 'unknown',
            'timestamp' => $payload['timestamp'] ?? null,
        ];
        
        if (isset($payload['data']) && is_array($payload['data'])) {
            $data = $payload['data'];
            $summary['data_type'] = gettype($data);
            
            // Add key identifiers if available
            if (isset($data['booking_id'])) {
                $summary['booking_id'] = $data['booking_id'];
            }
            if (isset($data['customer_id'])) {
                $summary['customer_id'] = $data['customer_id'];
            }
            if (isset($data['payment_id'])) {
                $summary['payment_id'] = $data['payment_id'];
            }
        }
        
        return $summary;
    }

    private function getDeliveryStats($ownerId, $startDate = null, $endDate = null)
    {
        $query = WebhookDelivery::whereHas('webhook', function($q) use ($ownerId) {
            $q->where('owner_id', $ownerId);
        });
        
        if ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }
        
        if ($endDate) {
            $query->where('created_at', '<=', $endDate);
        }
        
        $total = $query->count();
        $delivered = $query->where('status', 'delivered')->count();
        $failed = $query->where('status', 'failed')->count();
        $pending = $query->where('status', 'pending')->count();
        
        $successRate = $total > 0 ? ($delivered / $total) * 100 : 0;
        $avgResponseTime = $query->whereNotNull('response_time_ms')->avg('response_time_ms') ?? 0;
        
        return [
            'total_deliveries' => $total,
            'delivered' => $delivered,
            'failed' => $failed,
            'pending' => $pending,
            'success_rate' => round($successRate, 2),
            'average_response_time_ms' => round($avgResponseTime, 2),
            'time_period' => $startDate && $endDate ? $startDate . ' to ' . $endDate : 'All time',
        ];
    }
}