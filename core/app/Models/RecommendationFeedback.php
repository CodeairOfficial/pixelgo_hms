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

    // Fillable/casts match the real `recommendation_feedback` table
    // (recommendation_id, owner_id, staff_id, action,
    // revenue_generated, feedback_notes, metadata). There is no
    // rating / is_helpful / feedback_type / user_id column.
    protected $fillable = [
        'recommendation_id',
        'owner_id',
        'staff_id',
        'action',
        'revenue_generated',
        'feedback_notes',
        'metadata',
    ];

    protected $casts = [
        'revenue_generated' => 'decimal:2',
        'metadata' => 'array',
    ];

    /**
     * Relationship with recommendation
     */
    public function recommendation(): BelongsTo
    {
        return $this->belongsTo(Recommendation::class, 'recommendation_id');
    }

    /**
     * Relationship with owner
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class, 'owner_id');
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
     * Average rating for a model. Ratings have no column on this
     * table; they are only present when recorded inside metadata,
     * so the average is computed over those rows only (0 when none).
     */
    public static function getAverageRating(?int $modelId = null): float
    {
        $query = self::query();

        if ($modelId) {
            $query->whereHas('recommendation', function ($query) use ($modelId) {
                $query->where('model_id', $modelId);
            });
        }

        $ratings = $query->get()
            ->map(fn ($row) => $row->metadata['rating'] ?? null)
            ->filter(fn ($rating) => is_numeric($rating));

        return $ratings->isNotEmpty() ? (float) $ratings->avg() : 0.0;
    }

    /**
     * Helpfulness rate for a model: feedback whose action shows the
     * recommendation was acted on (accepted/purchased) over all rows.
     */
    public static function getHelpfulnessRate(?int $modelId = null): float
    {
        $base = self::query();

        if ($modelId) {
            $base->whereHas('recommendation', function ($query) use ($modelId) {
                $query->where('model_id', $modelId);
            });
        }

        $total = (clone $base)->count();
        $helpful = (clone $base)->whereIn('action', ['accepted', 'purchased'])->count();

        return $total > 0 ? ($helpful / $total) * 100 : 0;
    }

    /**
     * Record feedback for a recommendation. $data uses the caller
     * vocabulary (feedback_type, rating, comments, is_helpful,
     * revenue_generated); it is mapped onto the real columns:
     * action from feedback_type, feedback_notes from comments,
     * everything else into metadata. $userId is a guest User id —
     * there is no user column, so it is kept in metadata and
     * owner_id is taken from the recommendation.
     */
    public static function recordFeedback(int $recommendationId, ?int $userId, array $data): self
    {
        $recommendation = Recommendation::find($recommendationId);

        $actionMap = [
            'click' => 'clicked',
            'clicked' => 'clicked',
            'accept' => 'accepted',
            'accepted' => 'accepted',
            'implement' => 'accepted',
            'implemented' => 'accepted',
            'reject' => 'rejected',
            'rejected' => 'rejected',
            'purchase' => 'purchased',
            'purchased' => 'purchased',
            'ignore' => 'ignored',
            'ignored' => 'ignored',
            'postpone' => 'postponed',
            'postponed' => 'postponed',
            'view' => 'viewed',
            'viewed' => 'viewed',
        ];

        $action = $actionMap[$data['feedback_type'] ?? ''] ?? ($data['action'] ?? 'viewed');

        // A click also marks the recommendation as displayed.
        if ($action === 'clicked' && $recommendation && !$recommendation->displayed_at) {
            $recommendation->displayed_at = now();
            $recommendation->save();
        }

        return self::create([
            'recommendation_id' => $recommendationId,
            'owner_id' => $recommendation?->owner_id,
            'staff_id' => $data['staff_id'] ?? null,
            'action' => $action,
            'revenue_generated' => $data['revenue_generated'] ?? null,
            'feedback_notes' => $data['comments'] ?? $data['feedback_notes'] ?? null,
            'metadata' => array_merge($data['metadata'] ?? [], [
                'feedback_type' => $data['feedback_type'] ?? null,
                'rating' => $data['rating'] ?? null,
                'is_helpful' => $data['is_helpful'] ?? null,
                'user_id' => $userId,
            ]),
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

        $total = (clone $query)->count();
        $byAction = (clone $query)
            ->selectRaw('action, COUNT(*) as count')
            ->groupBy('action')
            ->pluck('count', 'action')
            ->toArray();
        $withNotes = (clone $query)->whereNotNull('feedback_notes')->count();
        $accepted = ($byAction['accepted'] ?? 0) + ($byAction['purchased'] ?? 0);

        return [
            'total_feedback' => $total,
            'by_action' => $byAction,
            'with_notes' => $withNotes,
            'accepted_count' => $accepted,
            'acceptance_rate' => $total > 0 ? ($accepted / $total) * 100 : 0,
        ];
    }
}
