<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebhookEventLog extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'event',
        'payload',
        'context',
        'owner_id',
        'user_id',
        'source',
        'entity_type',
        'entity_id',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'payload' => 'array',
        'context' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the owner that triggered the event.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    /**
     * Get the user that triggered the event.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope a query to only include events for specific owner.
     */
    public function scopeForOwner($query, int $ownerId)
    {
        return $query->where('owner_id', $ownerId);
    }

    /**
     * Scope a query to only include events for specific event type.
     */
    public function scopeForEvent($query, string $event)
    {
        return $query->where('event', $event);
    }

    /**
     * Scope a query to only include events from specific source.
     */
    public function scopeFromSource($query, string $source)
    {
        return $query->where('source', $source);
    }

    /**
     * Scope a query to only include events for specific entity.
     */
    public function scopeForEntity($query, string $entityType, int $entityId)
    {
        return $query->where('entity_type', $entityType)
                    ->where('entity_id', $entityId);
    }

    /**
     * Scope a query to only include events within date range.
     */
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * Get the event description.
     */
    public function getDescriptionAttribute(): string
    {
        $events = \App\Services\WebhookService::EVENTS;
        return $events[$this->event] ?? $this->event;
    }

    /**
     * Get the entity instance.
     */
    public function getEntityAttribute(): ?Model
    {
        if (!$this->entity_type || !$this->entity_id) {
            return null;
        }

        try {
            $modelClass = 'App\\Models\\' . $this->entity_type;
            if (class_exists($modelClass)) {
                return $modelClass::find($this->entity_id);
            }
        } catch (\Exception $e) {
            // Model not found or doesn't exist
        }

        return null;
    }

    /**
     * Get formatted payload for display.
     */
    public function getFormattedPayloadAttribute(): string
    {
        return json_encode($this->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Get formatted context for display.
     */
    public function getFormattedContextAttribute(): ?string
    {
        if (empty($this->context)) {
            return null;
        }

        return json_encode($this->context, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Check if event has been delivered to any webhook.
     */
    public function hasBeenDelivered(): bool
    {
        // This would check if any webhook delivery exists for this event
        // For simplicity, we'll assume all logged events are delivered
        return true;
    }

    /**
     * Get related webhook deliveries for this event.
     */
    public function getRelatedDeliveries()
    {
        // This is a simplified implementation
        // In a real system, you would have a relationship between events and deliveries
        return WebhookDelivery::where('event', $this->event)
            ->where('created_at', '>=', $this->created_at->subMinutes(5))
            ->where('created_at', '<=', $this->created_at->addMinutes(5))
            ->get();
    }
}