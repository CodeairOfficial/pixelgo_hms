<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecommendationTrainingData extends Model
{
    // A2: the live table is the singular `recommendation_training_data`
    // (2026_04_21_152000); Laravel would pluralise to the missing
    // `recommendation_training_datas`.
    protected $table = 'recommendation_training_data';

    protected $fillable = [
        'model_id',
        'user_id',
        'entity_id',
        'entity_type',
        'features',
        'label',
        'weight',
        'source',
        'metadata',
        'used_in_training'
    ];

    protected $casts = [
        'features' => 'array',
        'weight' => 'decimal:3',
        'metadata' => 'array',
        'used_in_training' => 'boolean'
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
     * Get training data for a model
     */
    public static function getForModel(int $modelId, bool $usedOnly = false, int $limit = 1000): \Illuminate\Database\Eloquent\Collection
    {
        $query = self::where('model_id', $modelId)
            ->orderBy('weight', 'desc')
            ->limit($limit);

        if ($usedOnly) {
            $query->where('used_in_training', true);
        }

        return $query->get();
    }

    /**
     * Add training data from user interaction
     */
    public static function addFromInteraction(int $modelId, int $userId, array $entity, array $features, string $label, float $weight = 1.0): self
    {
        return self::create([
            'model_id' => $modelId,
            'user_id' => $userId,
            'entity_id' => $entity['id'],
            'entity_type' => $entity['type'],
            'features' => $features,
            'label' => $label,
            'weight' => $weight,
            'source' => 'interaction',
            'metadata' => [
                'interaction_timestamp' => now()->toISOString(),
                'feature_count' => count($features)
            ],
            'used_in_training' => false
        ]);
    }

    /**
     * Add training data from conversion
     */
    public static function addFromConversion(Recommendation $recommendation, array $additionalFeatures = []): self
    {
        $features = array_merge(
            $recommendation->reasoning ?? [],
            [
                'score' => $recommendation->score,
                'confidence' => $recommendation->confidence,
                'presentation_delay' => $recommendation->presented_at ? now()->diffInSeconds($recommendation->presented_at) : 0
            ],
            $additionalFeatures
        );

        return self::create([
            'model_id' => $recommendation->model_id,
            'user_id' => $recommendation->user_id,
            'entity_id' => $recommendation->target_entity_id,
            'entity_type' => $recommendation->target_entity_type,
            'features' => $features,
            'label' => 'converted',
            'weight' => 2.0, // Higher weight for conversions
            'source' => 'conversion',
            'metadata' => [
                'recommendation_id' => $recommendation->id,
                'conversion_timestamp' => now()->toISOString()
            ],
            'used_in_training' => false
        ]);
    }

    /**
     * Mark data as used in training
     */
    public function markAsUsed(): bool
    {
        $this->used_in_training = true;
        return $this->save();
    }

    /**
     * Get training data statistics
     */
    public static function getStatistics(int $modelId = null): array
    {
        $query = self::query();
        
        if ($modelId) {
            $query->where('model_id', $modelId);
        }

        $total = $query->count();
        $used = $query->clone()->where('used_in_training', true)->count();
        $bySource = $query->clone()
            ->selectRaw('source, COUNT(*) as count')
            ->groupBy('source')
            ->pluck('count', 'source')
            ->toArray();

        $averageWeight = $query->clone()->avg('weight') ?? 0;

        return [
            'total_samples' => $total,
            'used_in_training' => $used,
            'unused_samples' => $total - $used,
            'usage_rate' => $total > 0 ? ($used / $total) * 100 : 0,
            'samples_by_source' => $bySource,
            'average_weight' => round($averageWeight, 3)
        ];
    }

    /**
     * Get feature distribution
     */
    public static function getFeatureDistribution(?int $modelId, string $featureKey, int $buckets = 10): array
    {
        // $modelId is null when the endpoint is called without one
        // (getStatistics() is nullable the same way); no filter then.
        $data = self::when($modelId, fn ($q) => $q->where('model_id', $modelId))
            ->whereNotNull('features')
            ->get();

        $values = [];
        foreach ($data as $item) {
            $features = $item->features;
            if (isset($features[$featureKey])) {
                $values[] = is_numeric($features[$featureKey]) ? (float)$features[$featureKey] : 0;
            }
        }

        if (empty($values)) {
            return [];
        }

        $min = min($values);
        $max = max($values);
        $range = $max - $min;
        $bucketSize = $range / $buckets;

        $distribution = array_fill(0, $buckets, 0);
        foreach ($values as $value) {
            $bucketIndex = $range > 0 ? min(floor(($value - $min) / $bucketSize), $buckets - 1) : 0;
            $distribution[$bucketIndex]++;
        }

        return [
            'feature' => $featureKey,
            'min' => $min,
            'max' => $max,
            'average' => array_sum($values) / count($values),
            'distribution' => $distribution,
            'bucket_size' => $bucketSize
        ];
    }
}