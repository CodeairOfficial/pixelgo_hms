<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UpsellingOpportunity extends Model
{
    protected $fillable = [
        'recommendation_id',
        'user_id',
        'booking_id',
        'opportunity_type',
        'base_product_id',
        'upsell_product_id',
        'base_amount',
        'upsell_amount',
        'potential_revenue',
        'success_probability',
        'presented_at',
        'accepted_at',
        'rejected_at',
        'status',
        'reasoning',
        'metadata'
    ];

    protected $casts = [
        'base_amount' => 'decimal:2',
        'upsell_amount' => 'decimal:2',
        'potential_revenue' => 'decimal:2',
        'success_probability' => 'decimal:4',
        'presented_at' => 'datetime',
        'accepted_at' => 'datetime',
        'rejected_at' => 'datetime',
        'reasoning' => 'array',
        'metadata' => 'array'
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
     * Relationship with booking
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    /**
     * Relationship with base product
     */
    public function baseProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'base_product_id');
    }

    /**
     * Relationship with upsell product
     */
    public function upsellProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'upsell_product_id');
    }

    /**
     * Get active opportunities for a user
     */
    public static function getActiveForUser(int $userId, int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return self::where('user_id', $userId)
            ->where('status', 'active')
            ->where('success_probability', '>=', 0.5)
            ->orderBy('potential_revenue', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get opportunities by type
     */
    public static function getByType(string $type, string $status = null, int $limit = 50): \Illuminate\Database\Eloquent\Collection
    {
        $query = self::where('opportunity_type', $type)
            ->orderBy('potential_revenue', 'desc')
            ->limit($limit);

        if ($status) {
            $query->where('status', $status);
        }

        return $query->get();
    }

    /**
     * Create opportunity from recommendation
     */
    public static function createFromRecommendation(Recommendation $recommendation, array $opportunityData): self
    {
        return self::create([
            'recommendation_id' => $recommendation->id,
            'user_id' => $recommendation->user_id,
            'booking_id' => $opportunityData['booking_id'] ?? null,
            'opportunity_type' => $opportunityData['type'] ?? 'room_upgrade',
            'base_product_id' => $opportunityData['base_product_id'] ?? null,
            'upsell_product_id' => $opportunityData['upsell_product_id'] ?? null,
            'base_amount' => $opportunityData['base_amount'] ?? 0,
            'upsell_amount' => $opportunityData['upsell_amount'] ?? 0,
            'potential_revenue' => $opportunityData['potential_revenue'] ?? 0,
            'success_probability' => $recommendation->confidence ?? 0.5,
            'status' => 'active',
            'reasoning' => $recommendation->reasoning ?? [],
            'metadata' => array_merge(
                $recommendation->metadata ?? [],
                ['recommendation_score' => $recommendation->score]
            )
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
        $this->status = 'accepted';
        
        // Update recommendation if exists
        if ($this->recommendation) {
            $this->recommendation->markAsConverted();
        }
        
        return $this->save();
    }

    /**
     * Mark opportunity as rejected
     */
    public function markAsRejected(string $reason = null): bool
    {
        $this->rejected_at = now();
        $this->status = 'rejected';
        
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
        
        $revenue = self::where('accepted_at', '>=', $startDate)->sum('potential_revenue');
        
        $byType = self::where('created_at', '>=', $startDate)
            ->selectRaw('opportunity_type, COUNT(*) as count, SUM(potential_revenue) as revenue')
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
        return self::where('potential_revenue', '>=', $minRevenue)
            ->where('success_probability', '>=', $minProbability)
            ->where('status', 'active')
            ->orderBy('potential_revenue', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Calculate success probability based on historical data
     */
    public static function calculateProbability(string $opportunityType, int $userId = null, array $context = []): float
    {
        // Base probability based on opportunity type
        $baseProbabilities = [
            'room_upgrade' => 0.65,
            'late_checkout' => 0.75,
            'early_checkin' => 0.60,
            'spa_package' => 0.55,
            'dining_package' => 0.70,
            'transportation' => 0.50,
            'activity' => 0.45
        ];
        
        $baseProbability = $baseProbabilities[$opportunityType] ?? 0.5;
        
        // Adjust based on user history if available
        if ($userId) {
            $userHistory = self::where('user_id', $userId)->get();
            if ($userHistory->isNotEmpty()) {
                $userAcceptanceRate = $userHistory->where('status', 'accepted')->count() / 
                                     max($userHistory->whereNotNull('presented_at')->count(), 1);
                $baseProbability = ($baseProbability + $userAcceptanceRate) / 2;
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