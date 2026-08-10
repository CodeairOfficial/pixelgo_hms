<?php

namespace App\Listeners;

use App\Events\KycStatusChanged;
use App\Models\KycWebhook;
use App\Services\KycWebhookService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class KycWebhookListener implements ShouldQueue
{
    use InteractsWithQueue;

    protected KycWebhookService $webhookService;

    /**
     * Create the event listener.
     */
    public function __construct(KycWebhookService $webhookService)
    {
        $this->webhookService = $webhookService;
    }

    /**
     * Handle the event.
     */
    public function handle(KycStatusChanged $event): void
    {
        try {
            // Get the owner ID from the guest's bookings
            $ownerId = $event->guest->bookings()->first()?->owner_id;
            
            if (!$ownerId) {
                Log::warning('KYC webhook: No owner found for guest', ['guest_id' => $event->guest->id]);
                return;
            }

            // Get active webhooks for this owner that should trigger for this event
            $webhooks = KycWebhook::where('owner_id', $ownerId)
                ->where('is_active', true)
                ->get()
                ->filter(function ($webhook) use ($event) {
                    return $webhook->shouldTriggerFor($event->action);
                });

            foreach ($webhooks as $webhook) {
                $this->webhookService->deliverWebhook($webhook, $event);
            }

        } catch (\Exception $e) {
            Log::error('KYC webhook listener error: ' . $e->getMessage(), [
                'guest_id' => $event->guest->id,
                'action' => $event->action,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(KycStatusChanged $event, \Throwable $exception): void
    {
        Log::error('KYC webhook listener job failed', [
            'guest_id' => $event->guest->id,
            'action' => $event->action,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);
    }
}