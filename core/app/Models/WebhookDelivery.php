<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebhookDelivery extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'webhook_id',
        'event',
        'event_log_id',
        'payload',
        'response_status',
        'response_body',
        'response_headers',
        'response_time_ms',
        'is_successful',
        'attempt',
        'error_message',
        'delivered_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'payload' => 'array',
        'response_headers' => 'array',
        'is_successful' => 'boolean',
        'delivered_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the webhook that owns the delivery.
     */
    public function webhook(): BelongsTo
    {
        return $this->belongsTo(Webhook::class);
    }

    /**
     * The event log this delivery was created for, if any.
     */
    public function eventLog(): BelongsTo
    {
        return $this->belongsTo(WebhookEventLog::class, 'event_log_id');
    }

    /**
     * Scope a query to only include successful deliveries.
     */
    public function scopeSuccessful($query)
    {
        return $query->where('is_successful', true);
    }

    /**
     * Scope a query to only include failed deliveries.
     */
    public function scopeFailed($query)
    {
        return $query->where('is_successful', false);
    }

    /**
     * Scope a query to only include deliveries for specific event.
     */
    public function scopeForEvent($query, string $event)
    {
        return $query->where('event', $event);
    }

    /**
     * Get the response status text.
     */
    public function getResponseStatusTextAttribute(): string
    {
        if ($this->response_status === 0) {
            return 'Connection Failed';
        }

        $statusTexts = [
            200 => 'OK',
            201 => 'Created',
            202 => 'Accepted',
            204 => 'No Content',
            400 => 'Bad Request',
            401 => 'Unauthorized',
            403 => 'Forbidden',
            404 => 'Not Found',
            500 => 'Internal Server Error',
            502 => 'Bad Gateway',
            503 => 'Service Unavailable',
            504 => 'Gateway Timeout',
        ];

        return $statusTexts[$this->response_status] ?? "HTTP {$this->response_status}";
    }

    /**
     * Get the delivery duration in milliseconds.
     */
    public function getDurationAttribute(): ?int
    {
        if (!$this->delivered_at || !$this->created_at) {
            return null;
        }

        return $this->created_at->diffInMilliseconds($this->delivered_at);
    }

    /**
     * Get formatted error message.
     */
    public function getFormattedErrorMessageAttribute(): ?string
    {
        if (!$this->error_message) {
            return null;
        }

        // Truncate long error messages
        if (strlen($this->error_message) > 200) {
            return substr($this->error_message, 0, 197) . '...';
        }

        return $this->error_message;
    }

    /**
     * Check if delivery can be retried.
     */
    public function canRetry(): bool
    {
        if ($this->is_successful) {
            return false;
        }

        $maxAttempts = $this->webhook->retry_count ?? 3;
        return $this->attempt < $maxAttempts;
    }

    /**
     * Get retry count remaining.
     */
    public function getRetriesRemainingAttribute(): int
    {
        $maxAttempts = $this->webhook->retry_count ?? 3;
        return max(0, $maxAttempts - $this->attempt);
    }
}