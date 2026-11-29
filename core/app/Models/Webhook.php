<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Webhook extends Model
{
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'owner_id',
        'name',
        'url',
        'events',
        'secret',
        'is_active',
        'timeout',
        'retry_count',
        'headers',
        'content_type',
        'method',
        'verify_ssl',
        'filters',
        'last_test_at',
        'last_success_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'events' => 'array',
        'is_active' => 'boolean',
        'headers' => 'array',
        'verify_ssl' => 'boolean',
        'filters' => 'array',
        // Webhook-secret encryption (2026-11-15): the outbound signing
        // secret was plaintext varchar(255) at rest. `encrypted` reads
        // back the same string every caller already uses
        // ($webhook->secret in WebhookService, ProcessWebhookDelivery,
        // both WebhookControllers), so no caller changes. Existing rows
        // are re-encrypted in place by migration
        // 2026_11_15_000002_encrypt_webhook_secrets_at_rest (column
        // widened to TEXT first: a 32-char secret encrypts to a
        // ~256-char payload).
        'secret' => 'encrypted',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the owner that owns the webhook.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    /**
     * Get the deliveries for the webhook.
     */
    public function deliveries(): HasMany
    {
        return $this->hasMany(WebhookDelivery::class);
    }

    /**
     * The most recent delivery (used by the API index response).
     */
    public function latestDelivery(): HasOne
    {
        return $this->hasOne(WebhookDelivery::class)->latestOfMany();
    }

    /**
     * Scope a query to only include active webhooks.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include webhooks for specific events.
     */
    public function scopeForEvent($query, string $event)
    {
        return $query->where(function ($q) use ($event) {
            $q->whereJsonContains('events', $event)
              ->orWhereNull('events');
        });
    }

    /**
     * Check if webhook should be triggered for the given event.
     */
    public function shouldTriggerFor(string $event): bool
    {
        if (empty($this->events)) {
            return true;
        }

        return in_array($event, $this->events);
    }

    /**
     * Generate a new secret for the webhook.
     */
    public function generateSecret(): string
    {
        $this->secret = \Illuminate\Support\Str::random(32);
        $this->save();

        return $this->secret;
    }

    /**
     * Get the webhook signature for the given payload.
     */
    public function generateSignature(array $payload): string
    {
        if (!$this->secret) {
            return '';
        }

        $payloadString = json_encode($payload);
        $timestamp = now()->timestamp;
        $data = $payloadString . $timestamp . $this->secret;

        return hash_hmac('sha256', $data, $this->secret);
    }

    /**
     * Verify webhook signature.
     */
    public function verifySignature(string $signature, array $payload, int $timestamp): bool
    {
        if (!$this->secret) {
            return false;
        }

        $payloadString = json_encode($payload);
        $data = $payloadString . $timestamp . $this->secret;
        $expectedSignature = hash_hmac('sha256', $data, $this->secret);

        return hash_equals($expectedSignature, $signature);
    }

    /**
     * Get delivery statistics for this webhook.
     */
    public function getDeliveryStatistics(): array
    {
        $total = $this->deliveries()->count();
        $successful = $this->deliveries()->where('is_successful', true)->count();
        $failed = $this->deliveries()->where('is_successful', false)->count();

        return [
            'total' => $total,
            'successful' => $successful,
            'failed' => $failed,
            'success_rate' => $total > 0 ? round(($successful / $total) * 100, 2) : 0,
            'recent_deliveries' => $this->deliveries()
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get(),
        ];
    }
}