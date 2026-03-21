<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class KycWebhookService
{
    /**
     * Send KYC webhook notification
     *
     * @param User $user
     * @param string $event
     * @param array $additionalData
     * @return bool
     */
    public function sendWebhook(User $user, string $event, array $additionalData = []): bool
    {
        try {
            $webhookUrls = $this->getWebhookUrls();
            
            if (empty($webhookUrls)) {
                Log::info('No webhook URLs configured for KYC notifications');
                return true;
            }

            $payload = $this->buildWebhookPayload($user, $event, $additionalData);
            
            $success = true;
            foreach ($webhookUrls as $url) {
                if (!$this->sendToUrl($url, $payload)) {
                    $success = false;
                }
            }

            return $success;

        } catch (\Exception $e) {
            Log::error('KYC Webhook failed', [
                'user_id' => $user->id,
                'event' => $event,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Build webhook payload
     *
     * @param User $user
     * @param string $event
     * @param array $additionalData
     * @return array
     */
    private function buildWebhookPayload(User $user, string $event, array $additionalData = []): array
    {
        $kycData = $user->kyc_data ?? [];
        
        return [
            'event' => "kyc.{$event}",
            'timestamp' => now()->toISOString(),
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'email' => $user->email,
                    'firstname' => $user->firstname,
                    'lastname' => $user->lastname,
                ],
                'kyc' => [
                    'status' => $kycData['status'] ?? 'not_submitted',
                    'verification_level' => $kycData['verification_level'] ?? 'none',
                    'document_type' => $kycData['document_type'] ?? null,
                    'submitted_at' => $kycData['submitted_at'] ?? null,
                    'verified_at' => $kycData['verified_at'] ?? null,
                    'rejected_at' => $kycData['rejected_at'] ?? null,
                    'rejection_reason' => $kycData['rejection_reason'] ?? null,
                ],
                'additional' => $additionalData
            ],
            'signature' => $this->generateSignature($user, $event)
        ];
    }

    /**
     * Send webhook to specific URL
     *
     * @param string $url
     * @param array $payload
     * @return bool
     */
    private function sendToUrl(string $url, array $payload): bool
    {
        try {
            $timeout = config('kyc.webhooks.timeout', 30);
            $response = Http::timeout($timeout)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'User-Agent' => 'Hotel-KYC-Webhook/1.0',
                    'X-Webhook-Signature' => $payload['signature']
                ])
                ->post($url, $payload);

            if ($response->successful()) {
                Log::info('KYC Webhook sent successfully', [
                    'url' => $url,
                    'event' => $payload['event'],
                    'user_id' => $payload['data']['user']['id']
                ]);
                return true;
            } else {
                Log::warning('KYC Webhook failed', [
                    'url' => $url,
                    'status' => $response->status(),
                    'response' => $response->body()
                ]);
                return false;
            }

        } catch (\Exception $e) {
            Log::error('KYC Webhook exception', [
                'url' => $url,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Get configured webhook URLs
     *
     * @return array
     */
    private function getWebhookUrls(): array
    {
        if (!config('kyc.webhooks.enabled', true)) {
            return [];
        }

        // Get from cache first, then from config
        return Cache::remember('kyc_webhook_urls', 3600, function () {
            $urls = config('kyc.webhooks.urls', []);
            return array_filter($urls);
        });
    }

    /**
     * Generate webhook signature for security
     *
     * @param User $user
     * @param string $event
     * @return string
     */
    private function generateSignature(User $user, string $event): string
    {
        $secret = config('kyc.webhooks.secret', config('app.key'));
        $data = $user->id . $event . now()->timestamp;
        return hash_hmac('sha256', $data, $secret);
    }

    /**
     * Retry failed webhooks
     *
     * @param User $user
     * @param string $event
     * @param int $maxRetries
     * @return bool
     */
    public function retryWebhook(User $user, string $event, int $maxRetries = null): bool
    {
        $maxRetries = $maxRetries ?? config('kyc.webhooks.retry.max_attempts', 3);
        $retryKey = "kyc_webhook_retry_{$user->id}_{$event}";
        $retryCount = Cache::get($retryKey, 0);

        if ($retryCount >= $maxRetries) {
            Log::error('KYC Webhook max retries exceeded', [
                'user_id' => $user->id,
                'event' => $event,
                'retry_count' => $retryCount
            ]);
            return false;
        }

        $success = $this->sendWebhook($user, $event);
        
        if (!$success) {
            Cache::put($retryKey, $retryCount + 1, 3600); // Store for 1 hour
        } else {
            Cache::forget($retryKey);
        }

        return $success;
    }

    /**
     * Test webhook connectivity
     *
     * @return array
     */
    public function testWebhooks(): array
    {
        $urls = $this->getWebhookUrls();
        $results = [];

        foreach ($urls as $url) {
            try {
                $testPayload = [
                    'event' => 'kyc.test',
                    'timestamp' => now()->toISOString(),
                    'data' => [
                        'message' => 'This is a test webhook from KYC system'
                    ]
                ];

                $response = Http::timeout(10)->post($url, $testPayload);
                
                $results[$url] = [
                    'status' => $response->successful() ? 'success' : 'failed',
                    'response_code' => $response->status(),
                    'response_time' => $response->transferStats?->getTransferTime() ?? 0
                ];

            } catch (\Exception $e) {
                $results[$url] = [
                    'status' => 'error',
                    'error' => $e->getMessage()
                ];
            }
        }

        return $results;
    }
}