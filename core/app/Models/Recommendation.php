<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recommendation extends Model
{
    // Fillable/casts match the real `recommendations` table
    // (model_id, owner_id, target_id/target_type, title, description,
    // items, expected_revenue, confidence_score, priority,
    // trigger_conditions, displayed_at/accepted_at/rejected_at,
    // expires_at, is_active, metadata).
    protected $fillable = [
        'model_id',
        'owner_id',
        'target_id',
        'target_type',
        'recommendation_type',
        'title',
        'description',
        'items',
        'expected_revenue',
        'confidence_score',
        'priority',
        'trigger_conditions',
        'displayed_at',
        'accepted_at',
        'rejected_at',
        'expires_at',
        'is_active',
        'metadata',
    ];

    protected $casts = [
        'expected_revenue' => 'decimal:2',
        'confidence_score' => 'decimal:2',
        'items' => 'array',
        'trigger_conditions' => 'array',
        'metadata' => 'array',
        'displayed_at' => 'datetime',
        'accepted_at' => 'datetime',
        'rejected_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * Relationship with recommendation model
     */
    public function model(): BelongsTo
    {
        return $this->belongsTo(RecommendationModel::class, 'model_id');
    }

    /**
     * Relationship with owner
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class, 'owner_id');
    }

    /**
     * Relationship with feedback
     */
    public function feedback(): HasMany
    {
        return $this->hasMany(RecommendationFeedback::class, 'recommendation_id');
    }

    /**
     * Get recommendations for an owner
     */
    public static function getForOwner(int $ownerId, string $type = null, int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        $query = self::where('owner_id', $ownerId)
            ->where('is_active', true)
            ->orderBy('confidence_score', 'desc')
            ->limit($limit);

        if ($type) {
            $query->where('recommendation_type', $type);
        }

        return $query->get();
    }

    /**
     * Mark recommendation as clicked. Clicks have no column on this
     * table; they are recorded as feedback rows (action=clicked).
     */
    public function markAsClicked(): bool
    {
        if (!$this->displayed_at) {
            $this->displayed_at = now();
        }
        $this->save();
        RecommendationFeedback::create([
            'recommendation_id' => $this->id,
            'owner_id' => $this->owner_id,
            'action' => 'clicked',
            'metadata' => [],
        ]);

        return true;
    }

    /**
     * Mark recommendation as converted (accepted).
     */
    public function markAsConverted(): bool
    {
        $this->accepted_at = now();
        $this->save();
        RecommendationFeedback::create([
            'recommendation_id' => $this->id,
            'owner_id' => $this->owner_id,
            'action' => 'accepted',
            'metadata' => [],
        ]);

        return true;
    }

    /**
     * Get conversion rate for a model (accepted / displayed).
     */
    public static function getConversionRate(int $modelId): float
    {
        $totalDisplayed = self::where('model_id', $modelId)
            ->whereNotNull('displayed_at')
            ->count();

        $totalConverted = self::where('model_id', $modelId)
            ->whereNotNull('accepted_at')
            ->count();

        return $totalDisplayed > 0 ? ($totalConverted / $totalDisplayed) * 100 : 0;
    }

    /**
     * Get recommendations by entity
     */
    public static function getByEntity(string $entityType, int $entityId, int $limit = 20): \Illuminate\Database\Eloquent\Collection
    {
        return self::where('target_type', $entityType)
            ->where('target_id', $entityId)
            ->where('is_active', true)
            ->orderBy('confidence_score', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get top performing recommendations
     */
    public static function getTopPerforming(int $days = 30, int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return self::where('created_at', '>=', now()->subDays($days))
            ->whereNotNull('accepted_at')
            ->with('model')
            ->selectRaw('target_type, target_id, COUNT(*) as conversion_count')
            ->groupBy('target_type', 'target_id')
            ->orderBy('conversion_count', 'desc')
            ->limit($limit)
            ->get();
    }
}
