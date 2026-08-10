<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recommendation extends Model
{
    protected $fillable = [
        'model_id',
        'user_id',
        'target_entity_id',
        'target_entity_type',
        'recommendation_type',
        'score',
        'confidence',
        'reasoning',
        'metadata',
        'presented_at',
        'clicked_at',
        'converted_at',
        'status'
    ];

    protected $casts = [
        'score' => 'decimal:4',
        'confidence' => 'decimal:4',
        'reasoning' => 'array',
        'metadata' => 'array',
        'presented_at' => 'datetime',
        'clicked_at' => 'datetime',
        'converted_at' => 'datetime'
    ];

    /**
     * Relationship with recommendation model
     */
    public function model(): BelongsTo
    {
        return $this->belongsTo(RecommendationModel::class, 'model_id');
    }

    /**
     * Relationship with user
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relationship with feedback
     */
    public function feedback(): HasMany
    {
        return $this->hasMany(RecommendationFeedback::class, 'recommendation_id');
    }

    /**
     * Get recommendations for a user
     */
    public static function getForUser(int $userId, string $type = null, int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        $query = self::where('user_id', $userId)
            ->where('status', 'active')
            ->orderBy('score', 'desc')
            ->limit($limit);

        if ($type) {
            $query->where('recommendation_type', $type);
        }

        return $query->get();
    }

    /**
     * Mark recommendation as clicked
     */
    public function markAsClicked(): bool
    {
        $this->clicked_at = now();
        $this->status = 'clicked';
        return $this->save();
    }

    /**
     * Mark recommendation as converted
     */
    public function markAsConverted(): bool
    {
        $this->converted_at = now();
        $this->status = 'converted';
        return $this->save();
    }

    /**
     * Get conversion rate for a model
     */
    public static function getConversionRate(int $modelId): float
    {
        $totalPresented = self::where('model_id', $modelId)
            ->whereNotNull('presented_at')
            ->count();

        $totalConverted = self::where('model_id', $modelId)
            ->whereNotNull('converted_at')
            ->count();

        return $totalPresented > 0 ? ($totalConverted / $totalPresented) * 100 : 0;
    }

    /**
     * Get recommendations by entity
     */
    public static function getByEntity(string $entityType, int $entityId, int $limit = 20): \Illuminate\Database\Eloquent\Collection
    {
        return self::where('target_entity_type', $entityType)
            ->where('target_entity_id', $entityId)
            ->where('status', 'active')
            ->orderBy('score', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get top performing recommendations
     */
    public static function getTopPerforming(int $days = 30, int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return self::where('created_at', '>=', now()->subDays($days))
            ->where('status', 'converted')
            ->with('model')
            ->selectRaw('target_entity_type, target_entity_id, COUNT(*) as conversion_count')
            ->groupBy('target_entity_type', 'target_entity_id')
            ->orderBy('conversion_count', 'desc')
            ->limit($limit)
            ->get();
    }
}