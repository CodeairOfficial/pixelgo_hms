<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KycWebhookDelivery extends Model
{
    protected $fillable = [
        'kyc_webhook_id',
        'guest_id',
        'event_type',
        'payload',
        'response_status',
        'response_body',
        'response_headers',
        'delivery_time',
        'attempt_count',
        'is_successful',
        'error_message',
    ];

    protected $casts = [
        'payload' => 'array',
        'response_headers' => 'array',
        'delivery_time' => 'datetime',
        'is_successful' => 'boolean',
    ];

    /**
     * Get the webhook that owns the delivery.
     */
    public function webhook(): BelongsTo
    {
        return $this->belongsTo(KycWebhook::class, 'kyc_webhook_id');
    }

    /**
     * Get the guest associated with the delivery.
     */
    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    /**
     * Mark the delivery as successful.
     */
    public function markAsSuccessful(int $responseStatus, string $responseBody, array $responseHeaders = []): void
    {
        $this->update([
            'response_status' => $responseStatus,
            'response_body' => $responseBody,
            'response_headers' => $responseHeaders,
            'is_successful' => true,
            'delivery_time' => now(),
        ]);
    }

    /**
     * Mark the delivery as failed.
     */
    public function markAsFailed(int $responseStatus, string $errorMessage, string $responseBody = '', array $responseHeaders = []): void
    {
        $this->update([
            'response_status' => $responseStatus,
            'response_body' => $responseBody,
            'response_headers' => $responseHeaders,
            'is_successful' => false,
            'error_message' => $errorMessage,
            'delivery_time' => now(),
        ]);
    }

    /**
     * Increment the attempt count.
     */
    public function incrementAttempt(): void
    {
        $this->increment('attempt_count');
    }
}