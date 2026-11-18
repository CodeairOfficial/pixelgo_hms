<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecommendationFeedback extends Model
{
    // A1: the live table is the singular `recommendation_feedback`
    // (2026_04_21_152000); Laravel would pluralise to the missing
    // `recommendation_feedbacks`.
    protected $table = 'recommendation_feedback';

    protected $fillable = [
        'recommendation_id',
        'user_id',
        'feedback_type',
        'rating',
        'comments',
        'metadata',
        'is_helpful'
    ];

    protected $casts = [
        'rating' => 'integer',
        'metadata' => 'array',
        'is_helpful' => 'boolean'
    ];

    /**
     * Relationship with recommendation
     */
    public function recommendation(): BelongsTo
    {
        return $this->belongsTo(Recommendation::class, 'recommendation_id');
    }

    /**
     * Relationship with user
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get feedback for a recommendation
     */
    public static function getForRecommendation(int $recommendationId): \Illuminate\Database\Eloquent\Collection
    {
        return self::where('recommendation_id', $recommendationId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get average rating for a model
     */
    public static function getAverageRating(int $modelId): float
    {
        $feedback = self::whereHas('recommendation', function ($query) use ($modelId) {
            $query->where('model_id', $modelId);
        })->whereNotNull('rating')->get();

        if ($feedback->isEmpty()) {
            return 0;
        }

        return $feedback->avg('rating');
    }

    /**
     * Get helpfulness rate for a model
     */
    public static function getHelpfulnessRate(int $modelId): float
    {
        $totalFeedback = self::whereHas('recommendation', function ($query) use ($modelId) {
            $query->where('model_id', $modelId);
        })->whereNotNull('is_helpful')->count();

        $helpfulFeedback = self::whereHas('recommendation', function ($query) use ($modelId) {
            $query->where('model_id', $modelId);
        })->where('is_helpful', true)->count();

        return $totalFeedback > 0 ? ($helpfulFeedback / $totalFeedback) * 100 : 0;
    }

    /**
     * Record feedback for a recommendation
     */
    public static function recordFeedback(int $recommendationId, int $userId, array $data): self
    {
        return self::create([
            'recommendation_id' => $recommendationId,
            'user_id' => $userId,
            'feedback_type' => $data['feedback_type'] ?? 'general',
            'rating' => $data['rating'] ?? null,
            'comments' => $data['comments'] ?? null,
            'metadata' => $data['metadata'] ?? [],
            'is_helpful' => $data['is_helpful'] ?? null
        ]);
    }

    /**
     * Get feedback statistics
     */
    public static function getStatistics(int $modelId = null): array
    {
        $query = self::query();
        
        if ($modelId) {
            $query->whereHas('recommendation', function ($q) use ($modelId) {
                $q->where('model_id', $modelId);
            });
        }

        $total = $query->count();
        $withRating = $query->clone()->whereNotNull('rating')->count();
        $helpful = $query->clone()->where('is_helpful', true)->count();
        $notHelpful = $query->clone()->where('is_helpful', false)->count();

        return [
            'total_feedback' => $total,
            'with_rating' => $withRating,
            'helpful_count' => $helpful,
            'not_helpful_count' => $notHelpful,
            'helpfulness_rate' => $total > 0 ? ($helpful / $total) * 100 : 0,
            'rating_coverage' => $total > 0 ? ($withRating / $total) * 100 : 0
        ];
    }
}