<?php

namespace App\Services;

use App\Models\Webhook;
use App\Models\WebhookDelivery;
use App\Models\WebhookEventLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class WebhookService
{
    /**
     * Available webhook events
     */
    const EVENTS = [
        // Booking events
        'booking.created' => 'Booking Created',
        'booking.updated' => 'Booking Updated',
        'booking.cancelled' => 'Booking Cancelled',
        'booking.confirmed' => 'Booking Confirmed',
        'booking.checked_in' => 'Booking Checked In',
        'booking.checked_out' => 'Booking Checked Out',
        'booking.payment_received' => 'Booking Payment Received',
        'booking.payment_failed' => 'Booking Payment Failed',
        
        // Payment events
        'payment.created' => 'Payment Created',
        'payment.completed' => 'Payment Completed',
        'payment.failed' => 'Payment Failed',
        'payment.refunded' => 'Payment Refunded',
        
        // Guest events
        'guest.created' => 'Guest Created',
        'guest.updated' => 'Guest Updated',
        'guest.checked_in' => 'Guest Checked In',
        'guest.checked_out' => 'Guest Checked Out',
        
        // Room events
        'room.available' => 'Room Available',
        'room.occupied' => 'Room Occupied',
        'room.maintenance' => 'Room Maintenance',
        'room.cleaned' => 'Room Cleaned',
        
        // Restaurant events
        'restaurant.order.created' => 'Restaurant Order Created',
        'restaurant.order.completed' => 'Restaurant Order Completed',
        'restaurant.order.cancelled' => 'Restaurant Order Cancelled',
        'restaurant.payment.received' => 'Restaurant Payment Received',
        
        // Inventory events
        'inventory.low_stock' => 'Inventory Low Stock',
        'inventory.out_of_stock' => 'Inventory Out of Stock',
        'inventory.replenished' => 'Inventory Replenished',
        
        // Staff events
        'staff.created' => 'Staff Created',
        'staff.updated' => 'Staff Updated',
        'staff.attendance' => 'Staff Attendance',
        
        // System events
        'system.maintenance' => 'System Maintenance',
        'system.backup' => 'System Backup',
        'system.error' => 'System Error',
        
        // Custom report events
        'report.generated' => 'Report Generated',
        'report.scheduled' => 'Report Scheduled',
        'report.failed' => 'Report Failed',
    ];

    /**
     * Trigger a webhook event
     */
    public function trigger(string $event, array $payload, array $context = []): void
    {
        try {
            // Log the event
            $this->logEvent($event, $payload, $context);
            
            // Get active webhooks for this event
            $webhooks = Webhook::where('is_active', true)
                ->where(function ($query) use ($event) {
                    $query->whereJsonContains('events', $event)
                          ->orWhereNull('events');
                })
                ->get();
            
            foreach ($webhooks as $webhook) {
                // Check if webhook has filters that match the payload
                if (!$this->matchesFilters($webhook, $payload, $context)) {
                    continue;
                }
                
                // Dispatch webhook delivery
                $this->deliverWebhook($webhook, $event, $payload, $context);
            }
        } catch (\Exception $e) {
            Log::error('Webhook trigger failed', [
                'event' => $event,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }

    /**
     * Deliver webhook to URL
     */
    public function deliverWebhook(Webhook $webhook, string $event, array $payload, array $context = []): void
    {
        try {
            $delivery = WebhookDelivery::create([
                'webhook_id' => $webhook->id,
                'event' => $event,
                'payload' => $payload,
                'attempt' => 1,
                'is_successful' => false,
            ]);
            
            $response = $this->sendRequest($webhook, $event, $payload);
            
            $delivery->update([
                'response_status' => $response['status'],
                'response_body' => $response['body'],
                'response_headers' => $response['headers'],
                'is_successful' => $response['success'],
                'error_message' => $response['error'] ?? null,
                'delivered_at' => now(),
            ]);
            
            // Retry if failed and retry count not exceeded
            if (!$response['success'] && $delivery->attempt < $webhook->retry_count) {
                $this->retryDelivery($delivery, $webhook, $event, $payload);
            }
            
        } catch (\Exception $e) {
            Log::error('Webhook delivery failed', [
                'webhook_id' => $webhook->id,
                'event' => $event,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Send HTTP request to webhook URL
     */
    private function sendRequest(Webhook $webhook, string $event, array $payload): array
    {
        $headers = array_merge([
            'Content-Type' => $webhook->content_type,
            'User-Agent' => 'Hotel-Webhook-System/1.0',
            'X-Webhook-Event' => $event,
            'X-Webhook-Signature' => $this->generateSignature($webhook, $payload),
            'X-Webhook-Delivery' => Str::uuid(),
            'X-Webhook-Timestamp' => now()->toIso8601String(),
        ], $webhook->headers ?? []);
        
        $options = [
            'timeout' => $webhook->timeout,
            'verify' => $webhook->verify_ssl,
        ];
        
        try {
            $response = Http::withHeaders($headers)
                ->withOptions($options)
                ->{$webhook->method}($webhook->url, $payload);
            
            return [
                'status' => $response->status(),
                'body' => $response->body(),
                'headers' => $response->headers(),
                'success' => $response->successful(),
                'error' => $response->failed() ? 'HTTP Error: ' . $response->status() : null,
            ];
        } catch (\Exception $e) {
            return [
                'status' => 0,
                'body' => null,
                'headers' => [],
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Retry failed delivery
     */
    private function retryDelivery(WebhookDelivery $delivery, Webhook $webhook, string $event, array $payload): void
    {
        $maxAttempts = $webhook->retry_count;
        $attempt = $delivery->attempt + 1;
        
        // Exponential backoff: 5, 15, 45 seconds
        $delay = pow(3, $attempt - 1) * 5;
        
        // In a real implementation, you would queue this with delay
        // For now, we'll just log and retry immediately in development
        Log::info('Webhook retry scheduled', [
            'delivery_id' => $delivery->id,
            'attempt' => $attempt,
            'delay_seconds' => $delay,
        ]);
        
        // Create new delivery attempt
        $newDelivery = WebhookDelivery::create([
            'webhook_id' => $webhook->id,
            'event' => $event,
            'payload' => $payload,
            'attempt' => $attempt,
            'is_successful' => false,
        ]);
        
        // Actually retry (in production this would be queued)
        $response = $this->sendRequest($webhook, $event, $payload);
        
        $newDelivery->update([
            'response_status' => $response['status'],
            'response_body' => $response['body'],
            'response_headers' => $response['headers'],
            'is_successful' => $response['success'],
            'error_message' => $response['error'] ?? null,
            'delivered_at' => now(),
        ]);
    }

    /**
     * Generate webhook signature
     */
    private function generateSignature(Webhook $webhook, array $payload): string
    {
        if (!$webhook->secret) {
            return '';
        }
        
        $payloadString = json_encode($payload);
        $timestamp = now()->timestamp;
        $data = $payloadString . $timestamp . $webhook->secret;
        
        return hash_hmac('sha256', $data, $webhook->secret);
    }

    /**
     * Log webhook event
     */
    private function logEvent(string $event, array $payload, array $context): void
    {
        try {
            WebhookEventLog::create([
                'event' => $event,
                'payload' => $payload,
                'context' => $context,
                'owner_id' => $context['owner_id'] ?? null,
                'user_id' => $context['user_id'] ?? null,
                'source' => $context['source'] ?? null,
                'entity_type' => $context['entity_type'] ?? null,
                'entity_id' => $context['entity_id'] ?? null,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to log webhook event', [
                'event' => $event,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Check if payload matches webhook filters
     */
    private function matchesFilters(Webhook $webhook, array $payload, array $context): bool
    {
        $filters = $webhook->filters;
        
        if (empty($filters)) {
            return true;
        }
        
        foreach ($filters as $key => $value) {
            // Check if filter key exists in payload or context
            $actualValue = data_get(array_merge($payload, $context), $key);
            
            if ($actualValue !== $value) {
                return false;
            }
        }
        
        return true;
    }

    /**
     * Get available events
     */
    public function getAvailableEvents(): array
    {
        return self::EVENTS;
    }

    /**
     * Test webhook connectivity
     */
    public function testWebhook(Webhook $webhook): array
    {
        $testPayload = [
            'event' => 'test',
            'message' => 'This is a test webhook from Hotel Management System',
            'timestamp' => now()->toIso8601String(),
            'webhook_id' => $webhook->id,
            'webhook_name' => $webhook->name,
        ];
        
        $response = $this->sendRequest($webhook, 'test', $testPayload);
        
        return [
            'success' => $response['success'],
            'status_code' => $response['status'],
            'response' => $response['body'],
            'error' => $response['error'],
            'timestamp' => now()->toIso8601String(),
        ];
    }

    /**
     * Get webhook delivery statistics
     */
    public function getStatistics(int $ownerId = null): array
    {
        $query = WebhookDelivery::query();
        
        if ($ownerId) {
            $query->whereHas('webhook', function ($q) use ($ownerId) {
                $q->where('owner_id', $ownerId);
            });
        }
        
        $total = $query->count();
        $successful = $query->where('is_successful', true)->count();
        $failed = $query->where('is_successful', false)->count();
        
        $recentEvents = WebhookEventLog::when($ownerId, function ($q) use ($ownerId) {
                $q->where('owner_id', $ownerId);
            })
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        $topEvents = WebhookEventLog::when($ownerId, function ($q) use ($ownerId) {
                $q->where('owner_id', $ownerId);
            })
            ->selectRaw('event, COUNT(*) as count')
            ->groupBy('event')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();
        
        return [
            'total_deliveries' => $total,
            'successful_deliveries' => $successful,
            'failed_deliveries' => $failed,
            'success_rate' => $total > 0 ? round(($successful / $total) * 100, 2) : 0,
            'recent_events' => $recentEvents,
            'top_events' => $topEvents,
        ];
    }
}