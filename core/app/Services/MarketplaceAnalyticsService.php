<?php

namespace App\Services;

use App\Models\MarketplaceAnalyticsEvent;
use Illuminate\Support\Facades\DB;

/*
 * A6: marketplace analytics. Events are recorded best-effort (a failed
 * write never breaks search/booking) and aggregated for the summary
 * endpoint: search-to-book conversion, drop-off per funnel step,
 * most-searched cities, no-result searches.
 *
 * No performance numbers are produced here: timing hooks live in the
 * app (MarketplaceAnalytics Dart service) and report measured
 * home/search durations; this service only stores what the app sends.
 */
class MarketplaceAnalyticsService
{
    public function record(string $event, ?int $userId, array $properties = []): void
    {
        try {
            MarketplaceAnalyticsEvent::create([
                'event' => $event,
                'user_id' => $userId,
                'properties' => $properties,
            ]);
        } catch (\Throwable $e) {
            \Log::warning('MarketplaceAnalyticsService::record failed: ' . $e->getMessage());
        }
    }

    /**
     * Funnel summary for the last $days days.
     * Conversion = bookings / searches. Drop-off is reported as raw
     * counts per step so nobody has to trust a derived percentage.
     */
    public function summary(int $days = 30): array
    {
        $since = now()->subDays(max(1, $days));

        $counts = MarketplaceAnalyticsEvent::where('created_at', '>=', $since)
            ->selectRaw('event, COUNT(*) as c')
            ->groupBy('event')
            ->pluck('c', 'event')
            ->toArray();

        $searches = (int) ($counts[MarketplaceAnalyticsEvent::EVENT_SEARCH] ?? 0);
        $holds = (int) ($counts[MarketplaceAnalyticsEvent::EVENT_HOLD_CREATED] ?? 0);
        $bookings = (int) ($counts[MarketplaceAnalyticsEvent::EVENT_BOOKING_CREATED] ?? 0);
        $noResults = (int) ($counts[MarketplaceAnalyticsEvent::EVENT_SEARCH_NO_RESULT] ?? 0);

        $mostSearchedCities = MarketplaceAnalyticsEvent::where('event', MarketplaceAnalyticsEvent::EVENT_SEARCH)
            ->where('created_at', '>=', $since)
            ->selectRaw("JSON_UNQUOTE(JSON_EXTRACT(properties, '$.city')) as city, COUNT(*) as c")
            ->whereNotNull('properties')
            ->groupBy('city')
            ->orderByDesc('c')
            ->limit(10)
            ->get()
            ->map(fn ($r) => ['city' => $r->city ?: '(no city)', 'searches' => (int) $r->c])
            ->values()
            ->all();

        $noResultSearches = MarketplaceAnalyticsEvent::where('event', MarketplaceAnalyticsEvent::EVENT_SEARCH_NO_RESULT)
            ->where('created_at', '>=', $since)
            ->selectRaw("JSON_UNQUOTE(JSON_EXTRACT(properties, '$.city')) as city, JSON_UNQUOTE(JSON_EXTRACT(properties, '$.vertical')) as vertical, COUNT(*) as c")
            ->groupBy('city', 'vertical')
            ->orderByDesc('c')
            ->limit(10)
            ->get()
            ->map(fn ($r) => ['city' => $r->city ?: '(no city)', 'vertical' => $r->vertical ?: '', 'count' => (int) $r->c])
            ->values()
            ->all();

        // Timing: only what the app actually measured (client-reported).
        $timings = MarketplaceAnalyticsEvent::where('event', 'timing')
            ->where('created_at', '>=', $since)
            ->selectRaw("JSON_UNQUOTE(JSON_EXTRACT(properties, '$.screen')) as screen, AVG(CAST(JSON_UNQUOTE(JSON_EXTRACT(properties, '$.duration_ms')) AS UNSIGNED)) as avg_ms, COUNT(*) as samples")
            ->groupBy('screen')
            ->get()
            ->map(fn ($r) => [
                'screen' => $r->screen ?: 'unknown',
                'avg_ms' => $r->avg_ms !== null ? (int) round((float) $r->avg_ms) : null,
                'samples' => (int) $r->samples,
            ])
            ->values()
            ->all();

        return [
            'period_days' => $days,
            'funnel' => [
                'searches' => $searches,
                'holds_created' => $holds,
                'bookings_created' => $bookings,
                'search_to_hold_percent' => $searches > 0 ? round($holds / $searches * 100, 1) : null,
                'hold_to_book_percent' => $holds > 0 ? round($bookings / $holds * 100, 1) : null,
                'search_to_book_percent' => $searches > 0 ? round($bookings / $searches * 100, 1) : null,
            ],
            'drop_off' => [
                'search_without_hold' => max(0, $searches - $holds),
                'hold_without_booking' => max(0, $holds - $bookings),
            ],
            'no_result_searches' => $noResults,
            'most_searched_cities' => $mostSearchedCities,
            'top_no_result_searches' => $noResultSearches,
            // Measured on real devices by the app; null until samples exist.
            'measured_timings_ms' => $timings,
        ];
    }
}
