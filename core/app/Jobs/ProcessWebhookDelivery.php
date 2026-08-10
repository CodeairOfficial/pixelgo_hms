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

            // Create event log
            $eventLog = WebhookEventLog::create([
                'webhook_id' => $this->webhookId,
                'event_type' => $this->eventType,
                'payload' => json_encode($this->payload),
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

            // Create delivery record
            $delivery = WebhookDelivery::create([
                'webhook_id' => $this->webhookId,
                'event_log_id' => $eventLog->id,
                'url' => $webhook->url,
                'payload' => json_encode($requestData),
                'response_status' => $response->status(),
                'response_body' => $response->body(),
                'attempt' => $this->attempts(),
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
            
            // Create failed delivery record
            if (isset($eventLog)) {
                WebhookDelivery::create([
                    'webhook_id' => $this->webhookId,
                    'event_log_id' => $eventLog->id,
                    'url' => $webhook->url ?? '',
                    'payload' => json_encode($this->payload),
                    'response_status' => 0,
                    'response_body' => $e->getMessage(),
                    'attempt' => $this->attempts(),
                    'delivered_at' => now(),
                    'error' => $e->getMessage(),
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
        
        // Update event log to final failed state
        if (isset($this->webhookId)) {
            $eventLog = WebhookEventLog::where('webhook_id', $this->webhookId)
                ->where('event_type', $this->eventType)
                ->latest()
                ->first();
                
            if ($eventLog) {
                $eventLog->update([
                    'status' => 'permanently_failed',
                    'error' => $exception->getMessage(),
                ]);
            }
        }
    }
}