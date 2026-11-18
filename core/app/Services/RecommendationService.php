<?php

namespace App\Services;

use App\Models\RecommendationModel;
use App\Models\Recommendation;
use App\Models\RecommendationFeedback;
use App\Models\RecommendationTrainingData;
use App\Models\UpsellingOpportunity;
use App\Models\User;
use App\Models\Booking;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class RecommendationService
{
    /**
     * Generate recommendations for a user
     */
    public function generateRecommendations(int $userId, string $context = 'booking', array $filters = []): array
    {
        $user = User::find($userId);
        if (!$user) {
            return [];
        }

        $activeModels = RecommendationModel::where('is_active', true)
            ->where('target_entity', $context)
            ->get();

        $recommendations = [];

        foreach ($activeModels as $model) {
            $modelRecommendations = $this->generateFromModel($model, $user, $filters);
            $recommendations = array_merge($recommendations, $modelRecommendations);
        }

        // Sort by score and limit
        usort($recommendations, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        return array_slice($recommendations, 0, $filters['limit'] ?? 10);
    }

    /**
     * Generate recommendations from a specific model
     */
    private function generateFromModel(RecommendationModel $model, User $user, array $filters = []): array
    {
        $cacheKey = "recommendations:model:{$model->id}:user:{$user->id}:" . md5(json_encode($filters));
        
        return Cache::remember($cacheKey, 3600, function () use ($model, $user, $filters) {
            $recommendations = [];
            
            switch ($model->type) {
                case 'collaborative_filtering':
                    $recommendations = $this->collaborativeFiltering($model, $user, $filters);
                    break;
                    
                case 'content_based':
                    $recommendations = $this->contentBased($model, $user, $filters);
                    break;
                    
                case 'hybrid':
                    $recommendations = $this->hybridRecommendation($model, $user, $filters);
                    break;
                    
                case 'rule_based':
                    $recommendations = $this->ruleBased($model, $user, $filters);
                    break;
                    
                case 'popularity':
                    $recommendations = $this->popularityBased($model, $user, $filters);
                    break;
            }
            
            // Store recommendations in database
            $this->storeRecommendations($model, $user, $recommendations);
            
            return $recommendations;
        });
    }

    /**
     * Collaborative filtering recommendation algorithm
     */
    private function collaborativeFiltering(RecommendationModel $model, User $user, array $filters): array
    {
        // Get users with similar behavior
        $similarUsers = $this->findSimilarUsers($user->id, $model->configuration['similarity_threshold'] ?? 0.7);
        
        if (empty($similarUsers)) {
            return [];
        }
        
        // Get items liked by similar users but not by current user
        $recommendedItems = $this->getItemsFromSimilarUsers($user->id, $similarUsers, $filters);
        
        $recommendations = [];
        foreach ($recommendedItems as $item) {
            $score = $this->calculateCollaborativeScore($item, $similarUsers);
            $confidence = $this->calculateConfidence($score, count($similarUsers));
            
            $recommendations[] = [
                'entity_id' => $item['id'],
                'entity_type' => $item['type'],
                'score' => $score,
                'confidence' => $confidence,
                'reasoning' => [
                    'algorithm' => 'collaborative_filtering',
                    'similar_users_count' => count($similarUsers),
                    'item_popularity' => $item['popularity'] ?? 0
                ]
            ];
        }
        
        return $recommendations;
    }

    /**
     * Content-based recommendation algorithm
     */
    private function contentBased(RecommendationModel $model, User $user, array $filters): array
    {
        // Get user preferences from history
        $userPreferences = $this->extractUserPreferences($user->id);
        
        // Get items with matching features
        $matchingItems = $this->findMatchingItems($userPreferences, $filters);
        
        $recommendations = [];
        foreach ($matchingItems as $item) {
            $similarity = $this->calculateContentSimilarity($userPreferences, $item);
            $score = $similarity * ($model->configuration['content_weight'] ?? 0.8);
            $confidence = $this->calculateConfidence($score, count($userPreferences));
            
            $recommendations[] = [
                'entity_id' => $item['id'],
                'entity_type' => $item['type'],
                'score' => $score,
                'confidence' => $confidence,
                'reasoning' => [
                    'algorithm' => 'content_based',
                    'feature_match_count' => count(array_intersect_key($userPreferences, $item['features'])),
                    'similarity_score' => $similarity
                ]
            ];
        }
        
        return $recommendations;
    }

    /**
     * Hybrid recommendation algorithm
     */
    private function hybridRecommendation(RecommendationModel $model, User $user, array $filters): array
    {
        $collaborative = $this->collaborativeFiltering($model, $user, $filters);
        $contentBased = $this->contentBased($model, $user, $filters);
        
        // Combine and weight recommendations
        $combined = [];
        
        foreach ($collaborative as $rec) {
            $key = $rec['entity_type'] . ':' . $rec['entity_id'];
            $combined[$key] = [
                'entity_id' => $rec['entity_id'],
                'entity_type' => $rec['entity_type'],
                'score' => $rec['score'] * ($model->configuration['collaborative_weight'] ?? 0.6),
                'confidence' => $rec['confidence'],
                'reasoning' => $rec['reasoning'],
                'sources' => ['collaborative']
            ];
        }
        
        foreach ($contentBased as $rec) {
            $key = $rec['entity_type'] . ':' . $rec['entity_id'];
            if (isset($combined[$key])) {
                $combined[$key]['score'] += $rec['score'] * ($model->configuration['content_weight'] ?? 0.4);
                $combined[$key]['confidence'] = ($combined[$key]['confidence'] + $rec['confidence']) / 2;
                $combined[$key]['sources'][] = 'content';
                $combined[$key]['reasoning']['hybrid'] = true;
            } else {
                $combined[$key] = [
                    'entity_id' => $rec['entity_id'],
                    'entity_type' => $rec['entity_type'],
                    'score' => $rec['score'] * ($model->configuration['content_weight'] ?? 0.4),
                    'confidence' => $rec['confidence'],
                    'reasoning' => $rec['reasoning'],
                    'sources' => ['content']
                ];
            }
        }
        
        return array_values($combined);
    }

    /**
     * Rule-based recommendation algorithm
     */
    private function ruleBased(RecommendationModel $model, User $user, array $filters): array
    {
        $rules = $model->configuration['rules'] ?? [];
        $recommendations = [];
        
        foreach ($rules as $rule) {
            if ($this->evaluateRule($rule, $user, $filters)) {
                $items = $this->getItemsForRule($rule, $filters);
                
                foreach ($items as $item) {
                    $recommendations[] = [
                        'entity_id' => $item['id'],
                        'entity_type' => $item['type'],
                        'score' => $rule['weight'] ?? 0.7,
                        'confidence' => 0.9, // High confidence for rule-based
                        'reasoning' => [
                            'algorithm' => 'rule_based',
                            'rule_name' => $rule['name'] ?? 'unknown',
                            'rule_condition' => $rule['condition'] ?? 'unknown'
                        ]
                    ];
                }
            }
        }
        
        return $recommendations;
    }

    /**
     * Popularity-based recommendation algorithm
     */
    private function popularityBased(RecommendationModel $model, User $user, array $filters): array
    {
        $popularItems = $this->getPopularItems($filters, $model->configuration['time_window'] ?? '30 days');
        
        $recommendations = [];
        foreach ($popularItems as $index => $item) {
            // Score decays with position
            $score = max(0.1, 1.0 - ($index * 0.1));
            
            $recommendations[] = [
                'entity_id' => $item['id'],
                'entity_type' => $item['type'],
                'score' => $score,
                'confidence' => 0.8, // Moderate confidence for popularity
                'reasoning' => [
                    'algorithm' => 'popularity',
                    'popularity_rank' => $index + 1,
                    'interaction_count' => $item['interactions'] ?? 0
                ]
            ];
        }
        
        return $recommendations;
    }

    /**
     * Store recommendations in database
     */
    private function storeRecommendations(RecommendationModel $model, User $user, array $recommendations): void
    {
        foreach ($recommendations as $rec) {
            // Written with the real `recommendations` table columns.
            // owner_id is not derivable from a guest User, so it stays
            // null here; the target entity is what identifies the row.
            Recommendation::create([
                'model_id' => $model->id,
                'target_id' => $rec['entity_id'],
                'target_type' => $rec['entity_type'],
                'recommendation_type' => $model->type,
                'title' => ucfirst(str_replace('_', ' ', $rec['entity_type'] ?? $model->type)),
                'description' => $rec['reasoning']['rule_name'] ?? null,
                'confidence_score' => $rec['confidence'],
                'metadata' => array_merge($rec['metadata'] ?? [], [
                    'score' => $rec['score'],
                    'reasoning' => $rec['reasoning'],
                    'user_id' => $user->id,
                ]),
                'is_active' => true,
                'displayed_at' => now()
            ]);
        }
    }

    /**
     * Generate upselling opportunities from recommendations
     */
    public function generateUpsellingOpportunities(int $userId, int $bookingId = null): array
    {
        // Recommendations carry owner_id, not user_id, and the guest
        // User cannot be mapped to an owner, so this reads the
        // active high-confidence recommendations in real columns.
        $recommendations = Recommendation::where('is_active', true)
            ->where('confidence_score', '>=', 0.7)
            ->orderBy('confidence_score', 'desc')
            ->limit(20)
            ->get();
        
        $opportunities = [];
        
        foreach ($recommendations as $recommendation) {
            $opportunityData = $this->createUpsellingData($recommendation, $bookingId);
            
            if ($opportunityData) {
                $opportunity = UpsellingOpportunity::createFromRecommendation($recommendation, $opportunityData);
                $opportunities[] = $opportunity;
            }
        }
        
        return $opportunities;
    }

    /**
     * Create upselling data from recommendation
     */
    private function createUpsellingData(Recommendation $recommendation, ?int $bookingId): ?array
    {
        $entityType = $recommendation->target_type;
        $entityId = $recommendation->target_id;
        
        // Map recommendation types to upselling opportunities
        $opportunityMap = [
            'room' => 'room_upgrade',
            'service' => 'service_addon',
            'package' => 'package_upgrade',
            'activity' => 'activity_booking',
            'dining' => 'dining_package'
        ];
        
        $opportunityType = $opportunityMap[$entityType] ?? 'general';
        
        // Get product details if applicable. There is no Product
        // model in this app, so without one no upsell can be priced
        // and no opportunity is created (instead of fataling).
        if (!class_exists(Product::class)) {
            return null;
        }
        $product = Product::find($entityId);
        if (!$product) {
            return null;
        }
        
        // Calculate potential revenue
        $baseAmount = $this->getBaseAmount($bookingId, $entityType);
        $upsellAmount = $product->price ?? 0;
        $potentialRevenue = max(0, $upsellAmount - $baseAmount);
        
        if ($potentialRevenue <= 0) {
            return null;
        }
        
        return [
            'booking_id' => $bookingId,
            'type' => $opportunityType,
            'base_product_id' => $this->getBaseProductId($bookingId, $entityType),
            'upsell_product_id' => $entityId,
            'base_amount' => $baseAmount,
            'upsell_amount' => $upsellAmount,
            'potential_revenue' => $potentialRevenue
        ];
    }

    /**
     * Get base amount for upselling calculation
     */
    private function getBaseAmount(?int $bookingId, string $entityType): float
    {
        if (!$bookingId) {
            return 0;
        }
        
        $booking = Booking::find($bookingId);
        if (!$booking) {
            return 0;
        }
        
        // This is a simplified calculation
        // In a real implementation, you would calculate based on booking details
        switch ($entityType) {
            case 'room':
                return $booking->room_price ?? 0;
            case 'service':
                return 0; // Services are add-ons, no base amount
            default:
                return 0;
        }
    }

    /**
     * Get base product ID for upselling
     */
    private function getBaseProductId(?int $bookingId, string $entityType): ?int
    {
        if (!$bookingId) {
            return null;
        }
        
        $booking = Booking::find($bookingId);
        if (!$booking) {
            return null;
        }
        
        // This is a simplified implementation
        // In a real system, you would have proper product mapping
        return $booking->room_id ?? null;
    }

    /**
     * Find similar users for collaborative filtering
     */
    private function findSimilarUsers(int $userId, float $threshold = 0.7): array
    {
        // Get actual user interactions from the database to find similar users
        $userInteractions = RecommendationTrainingData::where('user_id', $userId)
            ->whereNotNull('entity_id')
            ->pluck('entity_id')
            ->toArray();
            
        if (empty($userInteractions)) {
            return [];
        }

        return RecommendationTrainingData::select('user_id', DB::raw('COUNT(DISTINCT entity_id) as common_interactions'))
            ->whereIn('entity_id', $userInteractions)
            ->where('user_id', '!=', $userId)
            ->groupBy('user_id')
            ->having('common_interactions', '>=', 2)
            ->orderBy('common_interactions', 'desc')
            ->limit(10)
            ->get()
            ->pluck('user_id')
            ->toArray();
    }

    /**
     * Get items from similar users
     */
    private function getItemsFromSimilarUsers(int $userId, array $similarUsers, array $filters): array
    {
        // Get actual items interacted with by similar users
        return RecommendationTrainingData::select('entity_id', 'entity_type', DB::raw('COUNT(*) as popularity'))
            ->whereIn('user_id', $similarUsers)
            ->whereNotIn('entity_id', function ($query) use ($userId) {
                $query->select('entity_id')
                    ->from('recommendation_training_data')
                    ->where('user_id', $userId);
            })
            ->groupBy('entity_id', 'entity_type')
            ->orderBy('popularity', 'desc')
            ->limit(20)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->entity_id,
                    'type' => $item->entity_type,
                    'popularity' => $item->popularity
                ];
            })
            ->toArray();
    }

    /**
     * Calculate collaborative score
     */
    private function calculateCollaborativeScore(array $item, array $similarUsers): float
    {
        $popularity = $item['popularity'] ?? 0;
        $maxSimilarUsers = count($similarUsers);
        
        // Normalize score between 0 and 1
        $normalizedPopularity = min(1.0, $popularity / max($maxSimilarUsers, 1));
        
        // Apply decay based on total interactions
        $decay = exp(-$popularity / 100); // Exponential decay
        
        return $normalizedPopularity * $decay;
    }

    /**
     * Extract user preferences from history
     */
    private function extractUserPreferences(int $userId): array
    {
        // Extract preferences based on user's past bookings
        $bookings = Booking::where('guest_id', $userId)
            ->with(['room.roomType', 'bookedServices'])
            ->get();
            
        $preferences = [
            'room_types' => [],
            'services' => [],
            'average_spend' => 0,
            'booking_frequency' => $bookings->count() > 0 ? 'frequent' : 'new'
        ];
        
        $totalSpend = 0;
        foreach ($bookings as $booking) {
            $totalSpend += $booking->total_amount;
            if ($booking->room && $booking->room->roomType) {
                $preferences['room_types'][] = $booking->room->roomType->name;
            }
            foreach ($booking->bookedServices as $service) {
                $preferences['services'][] = $service->name;
            }
        }
        
        if ($bookings->count() > 0) {
            $preferences['average_spend'] = $totalSpend / $bookings->count();
            if ($preferences['average_spend'] > 500) {
                $preferences['price_range'] = 'high';
            } elseif ($preferences['average_spend'] > 200) {
                $preferences['price_range'] = 'medium';
            } else {
                $preferences['price_range'] = 'low';
            }
        }
        
        $preferences['room_types'] = array_unique($preferences['room_types']);
        $preferences['services'] = array_unique($preferences['services']);
        
        return $preferences;
    }

    /**
     * Find items matching user preferences
     */
    private function findMatchingItems(array $userPreferences, array $filters): array
    {
        $items = [];
        
        // Query room types matching user preferences
        $roomTypes = \App\Models\RoomType::whereIn('name', $userPreferences['room_types'] ?? [])
            ->orWhere(function($q) use ($userPreferences) {
                if (($userPreferences['price_range'] ?? '') == 'high') {
                    $q->where('daily_price', '>', 200);
                } elseif (($userPreferences['price_range'] ?? '') == 'medium') {
                    $q->whereBetween('daily_price', [100, 200]);
                }
            })
            ->limit(5)
            ->get();
            
        foreach ($roomTypes as $roomType) {
            $items[] = [
                'id' => $roomType->id,
                'type' => 'room',
                'features' => [
                    'price_range' => $roomType->daily_price > 200 ? 'high' : 'medium',
                    'room_type' => $roomType->name,
                    'amenities' => $roomType->amenities->pluck('name')->toArray() ?? [],
                ]
            ];
        }
        
        // Add services based on preferences
        // ... (similar logic for services/addons if available)
        
        return $items;
    }

    /**
     * Calculate content similarity
     */
    private function calculateContentSimilarity(array $userPreferences, array $item): float
    {
        $matchingFeatures = 0;
        $totalFeatures = 0;
        
        foreach ($userPreferences as $key => $value) {
            if (isset($item['features'][$key])) {
                if (is_array($value)) {
                    $intersection = array_intersect($value, (array)$item['features'][$key]);
                    $matchingFeatures += count($intersection) / max(count($value), 1);
                } else {
                    if ($item['features'][$key] == $value) {
                        $matchingFeatures += 1;
                    }
                }
                $totalFeatures += 1;
            }
        }
        
        return $totalFeatures > 0 ? $matchingFeatures / $totalFeatures : 0;
    }

    /**
     * Calculate confidence score
     */
    private function calculateConfidence(float $score, int $sampleSize): float
    {
        // Confidence increases with sample size and score
        $sizeConfidence = min(1.0, $sampleSize / 10);
        $scoreConfidence = $score;
        
        return ($sizeConfidence * 0.4) + ($scoreConfidence * 0.6);
    }

    /**
     * Evaluate a rule against user context
     */
    private function evaluateRule(array $rule, User $user, array $filters): bool
    {
        // Simplified rule evaluation
        // In a real system, you would have a proper rule engine
        $condition = $rule['condition'] ?? '';
        
        // Example conditions
        if ($condition === 'high_value_customer' && $user->total_spent > 1000) {
            return true;
        }
        
        if ($condition === 'frequent_guest' && $user->booking_count > 5) {
            return true;
        }
        
        if ($condition === 'special_occasion' && isset($filters['special_occasion'])) {
            return true;
        }
        
        return false;
    }

    /**
     * Get items for a rule
     */
    private function getItemsForRule(array $rule, array $filters): array
    {
        // Simplified implementation
        $ruleItems = $rule['items'] ?? [];
        
        return array_map(function ($itemId) use ($rule) {
            return [
                'id' => $itemId,
                'type' => $rule['item_type'] ?? 'product'
            ];
        }, $ruleItems);
    }

    /**
     * Get popular items
     */
    private function getPopularItems(array $filters, string $timeWindow): array
    {
        // Simplified implementation
        // In a real system, you would query interaction data
        return [
            ['id' => 201, 'type' => 'room', 'interactions' => 150],
            ['id' => 202, 'type' => 'service', 'interactions' => 120],
            ['id' => 203, 'type' => 'package', 'interactions' => 95],
            ['id' => 204, 'type' => 'activity', 'interactions' => 80],
            ['id' => 205, 'type' => 'dining', 'interactions' => 65]
        ];
    }

    /**
     * Train a recommendation model
     */
    public function trainModel(int $modelId): array
    {
        $model = RecommendationModel::find($modelId);
        if (!$model) {
            return ['success' => false, 'message' => 'Model not found'];
        }
        
        // Get training data
        $trainingData = RecommendationTrainingData::where('model_id', $modelId)
            ->where('used_in_training', false)
            ->limit(1000)
            ->get();
        
        if ($trainingData->isEmpty()) {
            return ['success' => false, 'message' => 'No training data available'];
        }
        
        // Simplified training process
        // In a real system, you would use ML libraries
        $accuracyImprovement = $this->simulateTraining($model, $trainingData);
        
        // Mark data as used
        foreach ($trainingData as $data) {
            $data->markAsUsed();
        }
        
        // Update model
        $model->accuracy_score = min(1.0, ($model->accuracy_score ?? 0) + $accuracyImprovement);
        $model->training_samples += $trainingData->count();
        $model->last_trained_at = now();
        $model->save();
        
        return [
            'success' => true,
            'accuracy_improvement' => $accuracyImprovement,
            'samples_trained' => $trainingData->count(),
            'new_accuracy' => $model->accuracy_score
        ];
    }

    /**
     * Simulate model training
     */
    private function simulateTraining(RecommendationModel $model, $trainingData): float
    {
        // Simplified training simulation
        // In a real system, this would be actual ML training
        $sampleCount = $trainingData->count();
        
        // More samples = better improvement, but diminishing returns
        $baseImprovement = min(0.1, $sampleCount / 10000);
        
        // Adjust based on model type
        $typeMultiplier = [
            'collaborative_filtering' => 1.2,
            'content_based' => 1.0,
            'hybrid' => 1.5,
            'rule_based' => 0.8,
            'popularity' => 0.5
        ];
        
        $multiplier = $typeMultiplier[$model->type] ?? 1.0;
        
        return $baseImprovement * $multiplier;
    }

    /**
     * Get recommendation statistics
     */
    public function getStatistics(int $modelId = null): array
    {
        $stats = [
            'total_recommendations' => Recommendation::when($modelId, fn($q) => $q->where('model_id', $modelId))->count(),
            'active_recommendations' => Recommendation::when($modelId, fn($q) => $q->where('model_id', $modelId))
                ->where('status', 'active')->count(),
            'clicked_recommendations' => Recommendation::when($modelId, fn($q) => $q->where('model_id', $modelId))
                ->whereNotNull('clicked_at')->count(),
            'converted_recommendations' => Recommendation::when($modelId, fn($q) => $q->where('model_id', $modelId))
                ->whereNotNull('converted_at')->count(),
            'average_score' => Recommendation::when($modelId, fn($q) => $q->where('model_id', $modelId))->avg('score') ?? 0,
            'average_confidence' => Recommendation::when($modelId, fn($q) => $q->where('model_id', $modelId))->avg('confidence') ?? 0,
        ];
        
        if ($modelId) {
            $model = RecommendationModel::find($modelId);
            $stats['model_accuracy'] = $model->accuracy_score ?? 0;
            $stats['training_samples'] = $model->training_samples ?? 0;
            $stats['last_trained'] = $model->last_trained_at ?? null;
        }
        
        // Calculate rates
        $stats['click_rate'] = $stats['total_recommendations'] > 0 
            ? ($stats['clicked_recommendations'] / $stats['total_recommendations']) * 100 
            : 0;
        
        $stats['conversion_rate'] = $stats['clicked_recommendations'] > 0 
            ? ($stats['converted_recommendations'] / $stats['clicked_recommendations']) * 100 
            : 0;
        
        $stats['overall_conversion_rate'] = $stats['total_recommendations'] > 0 
            ? ($stats['converted_recommendations'] / $stats['total_recommendations']) * 100 
            : 0;
        
        return $stats;
    }
}