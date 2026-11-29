<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UpsellingOpportunity extends Model
{
    // Fillable/casts match the real `upselling_opportunities` table
    // (booking_id, guest_id, room_id, opportunity_type, title,
    // description, suggested_items, current_value, potential_value,
    // upsell_value, success_probability, trigger_event, triggered_at,
    // presented_at/accepted_at/rejected_at, is_active, metadata).
    // There is no recommendation_id / user_id / base_product_id /
    // upsell_product_id / base_amount / upsell_amount /
    // potential_revenue / status / reasoning column.
    protected $fillable = [
        'booking_id',
        'guest_id',
        'room_id',
        'opportunity_type',
        'title',
        'description',
        'suggested_items',
        'current_value',
        'potential_value',
        'upsell_value',
        'success_probability',
        'trigger_event',
        'triggered_at',
        'presented_at',
        'accepted_at',
        'rejected_at',
        'is_active',
        'metadata',
    ];

    protected $casts = [
        'current_value' => 'decimal:2',
        'potential_value' => 'decimal:2',
        'upsell_value' => 'decimal:2',
        'success_probability' => 'decimal:4',
        'suggested_items' => 'array',
        'triggered_at' => 'datetime',
        'presented_at' => 'datetime',
        'accepted_at' => 'datetime',
        'rejected_at' => 'datetime',
        'is_active' => 'boolean',
        'metadata' => 'array',
    ];

    /**
     * Relationship with booking
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    // C10: baseProduct()/upsellProduct() were removed — there is no
    // App\Models\Product class and no products table; the FK columns are
    // kept (migration) for the values createFromRecommendation stores.

    /**
     * Relationship with guest
     */
    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class, 'guest_id');
    }

    /**
     * Relationship with room
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'room_id');
    }

    /**
     * Get active opportunities for an owner (via their bookings).
     */
    public static function getActiveForOwner(int $ownerId, int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return self::where('is_active', true)
            ->whereNull('accepted_at')
            ->whereNull('rejected_at')
            ->where('success_probability', '>=', 0.5)
            ->whereHas('booking', fn ($q) => $q->where('owner_id', $ownerId))
            ->orderBy('potential_value', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get opportunities by type
     */
    public static function getByType(string $type, bool $activeOnly = null, int $limit = 50): \Illuminate\Database\Eloquent\Collection
    {
        $query = self::where('opportunity_type', $type)
            ->orderBy('potential_value', 'desc')
            ->limit($limit);

        if ($activeOnly) {
            $query->where('is_active', true);
        }

        return $query->get();
    }

    /**
     * Create opportunity from recommendation. The recommendation link
     * is kept in metadata (no recommendation_id column exists).
     */
    public static function createFromRecommendation(Recommendation $recommendation, array $opportunityData): self
    {
        return self::create([
            'booking_id' => $opportunityData['booking_id'] ?? null,
            'opportunity_type' => $opportunityData['type'] ?? 'general',
            'title' => $recommendation->title ?? ucfirst(str_replace('_', ' ', $opportunityData['type'] ?? 'general')),
            'description' => $recommendation->description,
            'suggested_items' => $recommendation->items,
            'current_value' => $opportunityData['base_amount'] ?? 0,
            'potential_value' => $opportunityData['upsell_amount'] ?? 0,
            'upsell_value' => $opportunityData['potential_revenue'] ?? 0,
            'success_probability' => $recommendation->confidence_score ?? 0.5,
            'triggered_at' => now(),
            'is_active' => true,
            'metadata' => array_merge(
                $recommendation->metadata ?? [],
                [
                    'recommendation_id' => $recommendation->id,
                    'recommendation_type' => $recommendation->recommendation_type,
                    'base_product_id' => $opportunityData['base_product_id'] ?? null,
                    'upsell_product_id' => $opportunityData['upsell_product_id'] ?? null,
                ]
            ),
        ]);
    }

    /**
     * Mark opportunity as presented
     */
    public function markAsPresented(): bool
    {
        $this->presented_at = now();
        return $this->save();
    }

    /**
     * Mark opportunity as accepted
     */
    public function markAsAccepted(): bool
    {
        $this->accepted_at = now();
        return $this->save();
    }

    /**
     * Mark opportunity as rejected
     */
    public function markAsRejected(string $reason = null): bool
    {
        $this->rejected_at = now();

        if ($reason) {
            $metadata = $this->metadata ?? [];
            $metadata['rejection_reason'] = $reason;
            $this->metadata = $metadata;
        }

        return $this->save();
    }

    /**
     * Get conversion statistics
     */
    public static function getConversionStatistics(int $days = 30): array
    {
        $startDate = now()->subDays($days);

        $total = self::where('created_at', '>=', $startDate)->count();
        $presented = self::where('presented_at', '>=', $startDate)->count();
        $accepted = self::where('accepted_at', '>=', $startDate)->count();
        $rejected = self::where('rejected_at', '>=', $startDate)->count();

        $revenue = self::where('accepted_at', '>=', $startDate)->sum('upsell_value');

        $byType = self::where('created_at', '>=', $startDate)
            ->selectRaw('opportunity_type, COUNT(*) as count, SUM(upsell_value) as revenue')
            ->groupBy('opportunity_type')
            ->get()
            ->keyBy('opportunity_type')
            ->toArray();

        return [
            'total_opportunities' => $total,
            'presented' => $presented,
            'accepted' => $accepted,
            'rejected' => $rejected,
            'presentation_rate' => $total > 0 ? ($presented / $total) * 100 : 0,
            'conversion_rate' => $presented > 0 ? ($accepted / $presented) * 100 : 0,
            'total_revenue' => $revenue,
            'average_revenue_per_conversion' => $accepted > 0 ? $revenue / $accepted : 0,
            'by_type' => $byType
        ];
    }

    /**
     * Get high-value opportunities
     */
    public static function getHighValueOpportunities(float $minRevenue = 100, float $minProbability = 0.7, int $limit = 20): \Illuminate\Database\Eloquent\Collection
    {
        return self::where('upsell_value', '>=', $minRevenue)
            ->where('success_probability', '>=', $minProbability)
            ->where('is_active', true)
            ->orderBy('upsell_value', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Calculate success probability from real history for this
     * opportunity type. With no history, the type baseline applies.
     */
    public static function calculateProbability(string $opportunityType, int $ownerId = null, array $context = []): float
    {
        // Type baselines (documented starting points, not measurements).
        $baseProbabilities = [
            'room_upgrade' => 0.65,
            'late_checkout' => 0.75,
            'early_checkin' => 0.60,
            'spa_package' => 0.55,
            'dining_package' => 0.70,
            'transportation' => 0.50,
            'activity' => 0.45,
        ];

        $baseProbability = $baseProbabilities[$opportunityType] ?? 0.5;

        // Adjust from real history for this owner and type, if any.
        if ($ownerId) {
            $history = self::where('opportunity_type', $opportunityType)
                ->whereHas('booking', fn ($q) => $q->where('owner_id', $ownerId))
                ->whereNotNull('presented_at')
                ->get();

            if ($history->isNotEmpty()) {
                $acceptanceRate = $history->whereNotNull('accepted_at')->count() / $history->count();
                $baseProbability = ($baseProbability + $acceptanceRate) / 2;
            }
        }

        // Adjust based on context factors
        $adjustments = 0;

        if (isset($context['booking_value']) && $context['booking_value'] > 500) {
            $adjustments += 0.1; // Higher value bookings more likely to accept upsells
        }

        if (isset($context['previous_upsells']) && $context['previous_upsells'] > 0) {
            $adjustments += 0.15; // Customers who accepted before are more likely to accept again
        }

        if (isset($context['special_occasion']) && $context['special_occasion']) {
            $adjustments += 0.2; // Special occasions increase likelihood
        }

        $finalProbability = min(0.95, max(0.05, $baseProbability + $adjustments));

        return round($finalProbability, 4);
    }
}
