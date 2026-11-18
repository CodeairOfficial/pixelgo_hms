<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Webhook;
use App\Models\WebhookDelivery;
use App\Models\WebhookEventLog;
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

        // S5: webhooks has no hotel_id / status / event_type columns —
        // the real shape is events (JSON) + is_active. There is no hotel
        // relation on Webhook either.
        $status = $request->get('status');
        $eventType = $request->get('event_type');

        $query = Webhook::where('owner_id', $owner->id);

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        if ($eventType) {
            $query->whereJsonContains('events', $eventType);
        }

        $webhooks = $query->with(['latestDelivery'])
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 20))
            ->through(function($webhook) {
                return [
                    'id' => $webhook->id,
                    'name' => $webhook->name,
                    'url' => $webhook->url,
                    'events' => $webhook->events,
                    'is_active' => (bool) $webhook->is_active,
                    'last_delivery' => $webhook->latestDelivery ? [
                        'is_successful' => (bool) $webhook->latestDelivery->is_successful,
                        'response_status' => $webhook->latestDelivery->response_status,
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
        // S5: webhooks stores events as a JSON array (not a single
        // event_type) and has no hotel_id / status columns. A legacy
        // single event_type is still accepted and wrapped into events.
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'url' => 'required|url|max:500',
            'events' => 'nullable|array',
            'events.*' => 'in:booking.created,booking.updated,booking.cancelled,payment.received,checkin.completed,checkout.completed,customer.created,review.submitted',
            'event_type' => 'nullable|in:booking.created,booking.updated,booking.cancelled,payment.received,checkin.completed,checkout.completed,customer.created,review.submitted',
            'secret' => 'nullable|string|max:255',
            'headers' => 'nullable|array',
            'retry_count' => 'nullable|integer|min:0|max:10',
            'timeout' => 'nullable|integer|min:1|max:30',
            'is_active' => 'nullable|boolean',
            'content_type' => 'nullable|string|max:100',
            'method' => 'nullable|in:POST,PUT,PATCH',
            'verify_ssl' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $owner = Auth::guard('owner_api')->user();

        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to create webhook');
        }

        $events = $request->events ?? ($request->event_type ? [$request->event_type] : []);

        $webhook = Webhook::create([
            'owner_id' => $owner->id,
            'name' => $request->name,
            'url' => $request->url,
            'events' => $events,
            'secret' => $request->secret ?? $this->generateSecret(),
            'headers' => $request->headers ?? [],
            'retry_count' => $request->retry_count ?? 3,
            'timeout' => $request->timeout ?? 10,
            'is_active' => $request->boolean('is_active', true),
            'content_type' => $request->content_type ?? 'application/json',
            'method' => $request->method ?? 'POST',
            'verify_ssl' => $request->boolean('verify_ssl', true),
            'last_test_at' => null,
            'last_success_at' => null,
        ]);

        $notify = 'Webhook created successfully';
        
        return responseSuccess('webhook_created', $notify, [
            'webhook' => [
                'id' => $webhook->id,
                'name' => $webhook->name,
                'url' => $webhook->url,
                'events' => $webhook->events,
                'is_active' => (bool) $webhook->is_active,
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
            'events' => 'sometimes|array',
            'events.*' => 'in:booking.created,booking.updated,booking.cancelled,payment.received,checkin.completed,checkout.completed,customer.created,review.submitted',
            'event_type' => 'sometimes|in:booking.created,booking.updated,booking.cancelled,payment.received,checkin.completed,checkout.completed,customer.created,review.submitted',
            'secret' => 'sometimes|string|max:255',
            'headers' => 'sometimes|array',
            'retry_count' => 'sometimes|integer|min:0|max:10',
            'timeout' => 'sometimes|integer|min:1|max:30',
            'is_active' => 'sometimes|boolean',
            'content_type' => 'sometimes|string|max:100',
            'method' => 'sometimes|in:POST,PUT,PATCH',
            'verify_ssl' => 'sometimes|boolean',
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

        // S5: map a legacy single event_type onto the events array;
        // only real columns are mass-assigned.
        $update = $request->only([
            'name', 'url', 'events', 'secret', 'headers',
            'retry_count', 'timeout', 'is_active', 'content_type',
            'method', 'verify_ssl',
        ]);
        if ($request->filled('event_type') && !$request->filled('events')) {
            $update['events'] = [$request->event_type];
        }
        $webhook->update($update);

        $notify = 'Webhook updated successfully';
        
        return responseSuccess('webhook_updated', $notify, [
            'webhook' => [
                'id' => $webhook->id,
                'name' => $webhook->name,
                'url' => $webhook->url,
                'events' => $webhook->events,
                'is_active' => (bool) $webhook->is_active,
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

        if (!$webhook->is_active) {
            return responseError('webhook_inactive', 'Webhook is not active. Please activate it first.');
        }

        // Create test payload for the webhook's first subscribed event
        $testPayload = $this->createTestPayload($webhook->events[0] ?? 'booking.created');
        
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
     * Retry a failed webhook delivery.
     *
     * S5: there is no WebhookEvent model — the route's {eventId} is the
     * id of the failed WebhookDelivery to retry, and deliveries carry
     * is_successful / response_status / attempt, not status / retry_count.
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

        $failedDelivery = WebhookDelivery::where('id', $eventId)
            ->where('webhook_id', $webhook->id)
            ->where('is_successful', false)
            ->latest()
            ->first();

        if (!$failedDelivery) {
            return responseError('no_failed_delivery', 'No failed delivery found for this event');
        }

        // Retry the delivery
        $result = $this->sendWebhook($webhook, $failedDelivery->payload ?? [], false, $failedDelivery->attempt + 1);

        // Create new delivery record
        $newDelivery = WebhookDelivery::create([
            'webhook_id' => $webhook->id,
            'event_log_id' => $failedDelivery->event_log_id,
            'event' => $failedDelivery->event,
            'payload' => $failedDelivery->payload,
            'response_status' => $result['response_code'],
            'response_body' => $result['response_body'],
            'response_time_ms' => $result['response_time_ms'],
            'is_successful' => $result['success'],
            'attempt' => $failedDelivery->attempt + 1,
            'delivered_at' => $result['success'] ? now() : null,
            'error_message' => $result['error_message'],
        ]);

        // Update webhook last success if delivered
        if ($result['success']) {
            $webhook->update(['last_success_at' => now()]);
        }

        $notify = $result['success'] ? 'Webhook retry successful' : 'Webhook retry failed';

        return responseSuccess('webhook_retry_completed', $notify, [
            'webhook_id' => $webhook->id,
            'event_id' => $failedDelivery->id,
            'delivery_id' => $newDelivery->id,
            'result' => $result,
            'retried_at' => now()->toDateTimeString(),
        ]);
    }

    /**
     * Get webhook events.
     *
     * S5: there is no WebhookEvent model — the event log is
     * WebhookEventLog (event / owner_id / status / payload / context).
     */
    public function events(Request $request)
    {
        $owner = Auth::guard('owner_api')->user();

        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to view events');
        }

        $status = $request->get('status');
        $eventType = $request->get('event_type');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $query = WebhookEventLog::forOwner($owner->id);

        if ($status) {
            $query->where('status', $status);
        }

        if ($eventType) {
            $query->where('event', $eventType);
        }

        if ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('created_at', '<=', $endDate);
        }

        $events = $query
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 20))
            ->through(function($event) {
                return [
                    'id' => $event->id,
                    'event' => $event->event,
                    'status' => $event->status,
                    'source' => $event->source,
                    'entity_type' => $event->entity_type,
                    'entity_id' => $event->entity_id,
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

        // S5: deliveries carry is_successful / response_status / attempt,
        // not status / response_code / retry_count; the event link is
        // event_log_id (the request's event_id is treated as that id).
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
            $query->where('event_log_id', $eventId);
        }

        if ($status === 'delivered') {
            $query->where('is_successful', true);
        } elseif ($status === 'failed') {
            $query->where('is_successful', false);
        } elseif ($status === 'pending') {
            $query->whereNull('delivered_at');
        }

        if ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('created_at', '<=', $endDate);
        }

        $deliveries = $query->with(['webhook', 'eventLog'])
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 20))
            ->through(function($delivery) {
                return [
                    'id' => $delivery->id,
                    'event' => $delivery->event,
                    'is_successful' => (bool) $delivery->is_successful,
                    'response_status' => $delivery->response_status,
                    'delivered_at' => $delivery->delivered_at,
                    'attempt' => $delivery->attempt,
                    'error_message' => $delivery->error_message,
                    'webhook' => $delivery->webhook ? [
                        'id' => $delivery->webhook->id,
                        'name' => $delivery->webhook->name,
                    ] : null,
                    'event_log' => $delivery->eventLog ? [
                        'id' => $delivery->eventLog->id,
                        'event' => $delivery->eventLog->event,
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
        
        // S5: deliveries have is_successful, not status. A delivery row
        // only exists after an attempt, so there is no pending state.
        $total = $query->count();
        $delivered = $query->where('is_successful', true)->count();
        $failed = $query->where('is_successful', false)->count();
        $pending = 0;
        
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