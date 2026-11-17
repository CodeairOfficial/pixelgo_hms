<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Services\MarketplaceAnalyticsService;
use Illuminate\Http\Request;

class MarketplaceAnalyticsController extends Controller
{
    /**
     * POST /api/v1/user/marketplace/analytics/events
     * Accepts client-measured events from the app (screen timings,
     * funnel steps). Only the allow-listed event names are stored;
     * anything else is ignored so the table stays clean.
     */
    public function recordEvent(Request $request, MarketplaceAnalyticsService $analytics)
    {
        $request->validate([
            'event' => 'required|string|max:60',
            'properties' => 'nullable|array',
        ]);

        $allowed = [
            'search', 'search_no_result', 'hold_created', 'booking_created',
            'booking_cancelled', 'booking_modified', 'price_alert_created',
            'home_view', 'timing',
        ];

        if (!in_array($request->event, $allowed, true)) {
            return responseError('validation_error', ['Unknown analytics event.']);
        }

        $analytics->record($request->event, auth('sanctum')->id(), $request->properties ?? []);

        return responseSuccess('analytics_recorded', ['Event recorded.']);
    }

    /**
     * GET /api/v1/user/marketplace/analytics/summary?days=30
     * Search-to-book conversion, drop-off per step, most-searched
     * cities, no-result searches, and app-measured timings.
     */
    public function summary(Request $request, MarketplaceAnalyticsService $analytics)
    {
        return responseSuccess('analytics_summary', ['Analytics summary.'], [
            'summary' => $analytics->summary((int) ($request->days ?? 30)),
        ]);
    }
}
