<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Services\RecommendationService;
use App\Models\RecommendationModel;
use App\Models\Recommendation;
use App\Models\RecommendationFeedback;
use App\Models\RecommendationTrainingData;
use App\Models\UpsellingOpportunity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RecommendationController extends Controller
{
    protected $recommendationService;

    public function __construct(RecommendationService $recommendationService)
    {
        $this->recommendationService = $recommendationService;
    }

    /**
     * Get recommendation models
     */
    public function index(Request $request)
    {
        $query = RecommendationModel::query();
        
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }
        
        if ($request->has('target_entity')) {
            $query->where('target_entity', $request->target_entity);
        }
        
        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }
        
        $models = $query->orderBy('name')->paginate($request->get('per_page', 20));
        
        $pageTitle = 'Recommendation Models';
        $emptyMessage = 'No recommendation models found';
        
        return view('owner.recommendations.index', compact('pageTitle', 'emptyMessage', 'models'));
    }

    /**
     * Create a new recommendation model
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'type' => 'required|in:collaborative_filtering,content_based,hybrid,rule_based,popularity',
            'target_entity' => 'required|in:room,service,package,activity,dining,general',
            'configuration' => 'nullable|array',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            
            return back()->withErrors($validator)->withInput();
        }

        $model = RecommendationModel::create([
            'name' => $request->name,
            'type' => $request->type,
            'target_entity' => $request->target_entity,
            'configuration' => $request->configuration ?? [],
            'accuracy_score' => 0.5, // Default starting accuracy
            'training_samples' => 0,
            'is_active' => $request->boolean('is_active', true),
            'metadata' => $request->metadata ?? []
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Recommendation model created successfully',
                'model' => $model
            ]);
        }
        
        $notify[] = ['success', 'Recommendation model created successfully'];
        return back()->withNotify($notify);
    }

    /**
     * Update a recommendation model
     */
    public function update(Request $request, $id)
    {
        $model = RecommendationModel::find($id);
        
        if (!$model) {
            return response()->json([
                'success' => false,
                'message' => 'Recommendation model not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'type' => 'sometimes|in:collaborative_filtering,content_based,hybrid,rule_based,popularity',
            'target_entity' => 'sometimes|in:room,service,package,activity,dining,general',
            'configuration' => 'nullable|array',
            'accuracy_score' => 'sometimes|numeric|between:0,1',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $model->update($request->only([
            'name', 'type', 'target_entity', 'configuration', 
            'accuracy_score', 'is_active', 'metadata'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Recommendation model updated successfully',
            'model' => $model
        ]);
    }

    /**
     * Delete a recommendation model
     */
    public function destroy($id)
    {
        $model = RecommendationModel::find($id);
        
        if (!$model) {
            return response()->json([
                'success' => false,
                'message' => 'Recommendation model not found'
            ], 404);
        }

        // Check if model has recommendations
        if ($model->recommendations()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete model with existing recommendations'
            ], 400);
        }

        $model->delete();

        return response()->json([
            'success' => true,
            'message' => 'Recommendation model deleted successfully'
        ]);
    }

    /**
     * Train a recommendation model
     */
    public function trainModel($id)
    {
        $result = $this->recommendationService->trainModel($id);
        
        return response()->json($result);
    }

    /**
     * Get recommendations for a user
     */
    public function getRecommendations(Request $request, $userId = null)
    {
        $validator = Validator::make($request->all(), [
            'context' => 'sometimes|in:booking,general,post_booking,pre_arrival',
            'limit' => 'sometimes|integer|min:1|max:50',
            'filters' => 'nullable|array'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $targetUserId = $userId ?? $request->user()->id;
        $context = $request->get('context', 'booking');
        $limit = $request->get('limit', 10);
        $filters = $request->get('filters', []);

        $recommendations = $this->recommendationService->generateRecommendations(
            $targetUserId, 
            $context, 
            array_merge($filters, ['limit' => $limit])
        );

        return response()->json([
            'success' => true,
            'recommendations' => $recommendations,
            'count' => count($recommendations)
        ]);
    }

    /**
     * Record recommendation feedback
     */
    public function recordFeedback(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'recommendation_id' => 'required|exists:recommendations,id',
            'feedback_type' => 'sometimes|in:click,rating,comment,helpfulness',
            'rating' => 'sometimes|integer|between:1,5',
            'comments' => 'nullable|string|max:1000',
            'is_helpful' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // $request->user() is null on the owner web guard; the user id
        // is optional metadata (recordFeedback takes ?int).
        $feedback = RecommendationFeedback::recordFeedback(
            $request->recommendation_id,
            $request->user()?->id,
            $request->all()
        );

        // recordFeedback already persists the click (action=clicked)
        // and stamps displayed_at on the recommendation.
        return response()->json([
            'success' => true,
            'message' => 'Feedback recorded successfully',
            'feedback' => $feedback
        ]);
    }

    /**
     * Get upselling opportunities
     */
    public function getUpsellingOpportunities(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'booking_id' => 'sometimes|exists:bookings,id',
            'type' => 'sometimes|in:room_upgrade,service_addon,package_upgrade,activity_booking,dining_package,general',
            'status' => 'sometimes|in:active,presented,accepted,rejected',
            'min_revenue' => 'sometimes|numeric|min:0',
            'min_probability' => 'sometimes|numeric|between:0,1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Opportunities belong to the owner's bookings (no user column
        // exists on the table); status maps onto the timestamp columns.
        $ownerId = authOwner()?->id ?? getOwnerParentId();

        $query = UpsellingOpportunity::query()
            ->whereHas('booking', fn ($q) => $q->where('owner_id', $ownerId));

        if ($request->has('booking_id')) {
            $query->where('booking_id', $request->booking_id);
        }

        if ($request->has('type')) {
            $query->where('opportunity_type', $request->type);
        }

        if ($request->has('status')) {
            match ($request->status) {
                'active' => $query->where('is_active', true)
                    ->whereNull('accepted_at')->whereNull('rejected_at'),
                'presented' => $query->whereNotNull('presented_at'),
                'accepted' => $query->whereNotNull('accepted_at'),
                'rejected' => $query->whereNotNull('rejected_at'),
            };
        }

        if ($request->has('min_revenue')) {
            $query->where('upsell_value', '>=', $request->min_revenue);
        }

        if ($request->has('min_probability')) {
            $query->where('success_probability', '>=', $request->min_probability);
        }

        $opportunities = $query->orderBy('upsell_value', 'desc')
            ->paginate($request->get('per_page', 20));

        return response()->json([
            'success' => true,
            'opportunities' => $opportunities,
            'statistics' => UpsellingOpportunity::getConversionStatistics(30)
        ]);
    }

    /**
     * Generate upselling opportunities
     */
    public function generateOpportunities(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'booking_id' => 'sometimes|exists:bookings,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $opportunities = $this->recommendationService->generateUpsellingOpportunities(
            $request->user_id,
            $request->booking_id
        );

        return response()->json([
            'success' => true,
            'message' => 'Upselling opportunities generated successfully',
            'opportunities' => $opportunities,
            'count' => count($opportunities)
        ]);
    }

    /**
     * Update upselling opportunity status
     */
    public function updateOpportunityStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:presented,accepted,rejected',
            'reason' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $opportunity = UpsellingOpportunity::find($id);
        
        if (!$opportunity) {
            return response()->json([
                'success' => false,
                'message' => 'Upselling opportunity not found'
            ], 404);
        }

        switch ($request->status) {
            case 'presented':
                $opportunity->markAsPresented();
                break;
                
            case 'accepted':
                $opportunity->markAsAccepted();
                break;
                
            case 'rejected':
                $opportunity->markAsRejected($request->reason);
                break;
        }

        return response()->json([
            'success' => true,
            'message' => 'Opportunity status updated successfully',
            'opportunity' => $opportunity
        ]);
    }

    /**
     * Get recommendation statistics
     */
    public function statistics(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'model_id' => 'sometimes|exists:recommendation_models,id',
            'time_period' => 'sometimes|in:7days,30days,90days,year,all'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $modelId = $request->get('model_id');
        $timePeriod = $request->get('time_period', '30days');
        
        // Calculate date range
        $dateRanges = [
            '7days' => now()->subDays(7),
            '30days' => now()->subDays(30),
            '90days' => now()->subDays(90),
            'year' => now()->subYear(),
            'all' => null
        ];
        
        $startDate = $dateRanges[$timePeriod] ?? now()->subDays(30);
        
        // Get statistics
        $stats = $this->recommendationService->getStatistics($modelId);
        
        // Get time-based statistics
        $timeStats = $this->getTimeBasedStatistics($modelId, $startDate);
        
        return response()->json([
            'success' => true,
            'overall_statistics' => $stats,
            'time_period_statistics' => $timeStats,
            'time_period' => $timePeriod,
            'start_date' => $startDate
        ]);
    }

    /**
     * Get time-based statistics
     */
    private function getTimeBasedStatistics(?int $modelId, ?\Carbon\Carbon $startDate): array
    {
        $query = Recommendation::query();
        
        if ($modelId) {
            $query->where('model_id', $modelId);
        }
        
        if ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }
        
        $total = $query->count();
        $clicked = $query->clone()->whereNotNull('displayed_at')->count();
        $converted = $query->clone()->whereNotNull('accepted_at')->count();

        // Get daily trends
        $dailyTrends = $query->clone()
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total,
                SUM(CASE WHEN displayed_at IS NOT NULL THEN 1 ELSE 0 END) as clicked,
                SUM(CASE WHEN accepted_at IS NOT NULL THEN 1 ELSE 0 END) as converted')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->limit(30)
            ->get();

        // Get by model type
        $byModelType = Recommendation::when($modelId, fn($q) => $q->where('model_id', $modelId))
            ->when($startDate, fn($q) => $q->where('created_at', '>=', $startDate))
            ->with('model')
            ->selectRaw('model_id, COUNT(*) as total,
                AVG(confidence_score) as avg_confidence')
            ->groupBy('model_id')
            ->get();
        
        return [
            'total_recommendations' => $total,
            'clicked' => $clicked,
            'converted' => $converted,
            'click_rate' => $total > 0 ? ($clicked / $total) * 100 : 0,
            'conversion_rate' => $clicked > 0 ? ($converted / $clicked) * 100 : 0,
            'daily_trends' => $dailyTrends,
            'by_model_type' => $byModelType
        ];
    }

    /**
     * Get feedback statistics
     */
    public function feedbackStatistics(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'model_id' => 'sometimes|exists:recommendation_models,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $modelId = $request->get('model_id');
        
        $stats = RecommendationFeedback::getStatistics($modelId);
        $averageRating = RecommendationFeedback::getAverageRating($modelId);
        $helpfulnessRate = RecommendationFeedback::getHelpfulnessRate($modelId);
        
        return response()->json([
            'success' => true,
            'feedback_statistics' => $stats,
            'average_rating' => $averageRating,
            'helpfulness_rate' => $helpfulnessRate
        ]);
    }

    /**
     * Get training data statistics
     */
    public function trainingDataStatistics(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'model_id' => 'sometimes|exists:recommendation_models,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $modelId = $request->get('model_id');
        
        $stats = RecommendationTrainingData::getStatistics($modelId);
        
        // Get feature distributions for key features
        $featureDistributions = [];
        $keyFeatures = ['price_range', 'room_type', 'booking_frequency'];
        
        foreach ($keyFeatures as $feature) {
            $distribution = RecommendationTrainingData::getFeatureDistribution($modelId, $feature, 5);
            if (!empty($distribution)) {
                $featureDistributions[$feature] = $distribution;
            }
        }
        
        return response()->json([
            'success' => true,
            'training_data_statistics' => $stats,
            'feature_distributions' => $featureDistributions
        ]);
    }
}