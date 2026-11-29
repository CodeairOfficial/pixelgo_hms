<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KycWebhook extends Model
{
    protected $fillable = [
        'owner_id',
        'name',
        'url',
        'secret',
        'events',
        'is_active',
        'retry_count',
        'timeout',
        'headers',
        'last_triggered_at',
        'last_response_status',
        'last_error',
    ];

    protected $casts = [
        'events' => 'array',
        'is_active' => 'boolean',
        'headers' => 'array',
        // Webhook-secret encryption (2026-11-15): the KYC signing secret
        // was plaintext varchar(255) at rest. `encrypted` reads back the
        // same string generateSignature() already uses, so no caller
        // changes. Existing rows are re-encrypted in place by migration
        // 2026_11_15_000002_encrypt_webhook_secrets_at_rest (column
        // widened to TEXT first: a 32-char secret encrypts to a
        // ~256-char payload).
        'secret' => 'encrypted',
        'last_triggered_at' => 'datetime',
    ];

    /**
     * Get the owner that owns the webhook.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    /**
     * Get the webhook deliveries for this webhook.
     */
    public function deliveries(): HasMany
    {
        return $this->hasMany(KycWebhookDelivery::class);
    }

    /**
     * Check if webhook should be triggered for the given event.
     */
    public function shouldTriggerFor(string $event): bool
    {
        return $this->is_active && in_array($event, $this->events ?? []);
    }

    /**
     * Get the webhook signature for the given payload.
     */
    public function generateSignature(string $payload): string
    {
        return 'sha256=' . hash_hmac('sha256', $payload, $this->secret);
    }

    /**
     * Update the last triggered information.
     */
    public function updateLastTriggered(int $responseStatus, ?string $error = null): void
    {
        $this->update([
            'last_triggered_at' => now(),
            'last_response_status' => $responseStatus,
            'last_error' => $error,
        ]);
    }
}