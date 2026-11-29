<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Webhook;
use App\Models\WebhookDelivery;
use App\Models\WebhookEventLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProcessWebhookDelivery implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 30;
    public $backoff = [5, 10, 15];

    protected $webhookId;
    protected $payload;
    protected $eventType;

    /**
     * Create a new job instance.
     */
    public function __construct(int $webhookId, array $payload, string $eventType)
    {
        $this->webhookId = $webhookId;
        $this->payload = $payload;
        $this->eventType = $eventType;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $webhook = Webhook::find($this->webhookId);
            
            if (!$webhook || !$webhook->is_active) {
                Log::warning("Webhook {$this->webhookId} not found or inactive");
                return;
            }

            // Create event log (S5: webhook_event_logs has event /
            // owner_id / payload / status — no webhook_id / event_type).
            $eventLog = WebhookEventLog::create([
                'event' => $this->eventType,
                'payload' => $this->payload,
                'owner_id' => $webhook->owner_id,
                'status' => 'processing',
            ]);

            // Prepare request data
            $requestData = [
                'event' => $this->eventType,
                'timestamp' => now()->toISOString(),
                'data' => $this->payload,
                'webhook_id' => $this->webhookId,
                'event_id' => $eventLog->id,
            ];

            // Add signature if secret is configured
            if ($webhook->secret) {
                $signature = hash_hmac('sha256', json_encode($requestData), $webhook->secret);
                $requestData['signature'] = $signature;
            }

            // Make the webhook request
            $response = Http::timeout(15)
                ->withHeaders([
                    'User-Agent' => 'Hotel-Management-System/1.0',
                    'Content-Type' => 'application/json',
                    'X-Webhook-Event' => $this->eventType,
                ])
                ->post($webhook->url, $requestData);

            // Create delivery record (S5: no url column; set
            // is_successful / error_message, pass payload as array).
            $delivery = WebhookDelivery::create([
                'webhook_id' => $this->webhookId,
                'event_log_id' => $eventLog->id,
                'event' => $this->eventType,
                'payload' => $requestData,
                'response_status' => $response->status(),
                'response_body' => $response->body(),
                'response_headers' => $response->headers(),
                'is_successful' => $response->successful(),
                'attempt' => $this->attempts(),
                'error_message' => $response->successful() ? null : 'HTTP ' . $response->status() . ' response',
                'delivered_at' => now(),
            ]);

            // Update event log status
            if ($response->successful()) {
                $eventLog->update(['status' => 'delivered']);
                Log::info("Webhook {$this->webhookId} delivered successfully for event {$this->eventType}");
            } else {
                $eventLog->update(['status' => 'failed']);
                Log::error("Webhook {$this->webhookId} delivery failed with status: {$response->status()}");
                
                // Retry logic is handled by Laravel queue
                if ($this->attempts() < $this->tries) {
                    $this->release(10); // Wait 10 seconds before retry
                }
            }

        } catch (\Exception $e) {
            Log::error("Webhook processing failed: " . $e->getMessage());
            
            // Create failed delivery record (S5: no url / error columns;
            // use error_message, set is_successful explicitly).
            if (isset($eventLog)) {
                WebhookDelivery::create([
                    'webhook_id' => $this->webhookId,
                    'event_log_id' => $eventLog->id,
                    'event' => $this->eventType,
                    'payload' => $this->payload,
                    'response_status' => 0,
                    'response_body' => $e->getMessage(),
                    'is_successful' => false,
                    'attempt' => $this->attempts(),
                    'delivered_at' => now(),
                    'error_message' => $e->getMessage(),
                ]);

                $eventLog->update(['status' => 'failed']);
            }
            
            // Retry on certain exceptions
            if ($this->shouldRetry($e)) {
                throw $e;
            }
        }
    }

    /**
     * Determine if the job should be retried based on exception type.
     */
    private function shouldRetry(\Exception $e): bool
    {
        $retryableExceptions = [
            \Illuminate\Http\Client\ConnectionException::class,
            \Illuminate\Http\Client\RequestException::class,
            \GuzzleHttp\Exception\ConnectException::class,
            \GuzzleHttp\Exception\RequestException::class,
        ];

        foreach ($retryableExceptions as $exceptionClass) {
            if ($e instanceof $exceptionClass) {
                return true;
            }
        }

        return false;
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("Webhook job failed after all retries: " . $exception->getMessage());
        
        // Update event log to final failed state (S5: webhook_event_logs
        // has event / owner_id, not webhook_id / event_type; no error col).
        if (isset($this->webhookId)) {
            $webhook = Webhook::find($this->webhookId);
            $eventLog = WebhookEventLog::where('event', $this->eventType)
                ->when($webhook, function ($q) use ($webhook) {
                    $q->where('owner_id', $webhook->owner_id);
                })
                ->latest()
                ->first();

            if ($eventLog) {
                $eventLog->update(['status' => 'permanently_failed']);
            }
        }
    }
}