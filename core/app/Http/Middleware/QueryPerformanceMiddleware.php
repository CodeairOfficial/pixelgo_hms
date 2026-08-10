<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class QueryPerformanceMiddleware
{
    /**
     * Slow query threshold in milliseconds
     */
    const SLOW_QUERY_THRESHOLD = 100;

    /**
     * Maximum queries per request warning threshold
     */
    const MAX_QUERIES_WARNING = 50;

    /**
     * Handle an incoming request
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Enable query logging for this request
        DB::enableQueryLog();

        // Process the request
        $response = $next($request);

        // Analyze queries after request processing
        $this->analyzeQueries($request);

        // Disable query logging
        DB::disableQueryLog();

        return $response;
    }

    /**
     * Analyze queries for performance issues
     */
    private function analyzeQueries(Request $request): void
    {
        $queries = DB::getQueryLog();
        
        if (empty($queries)) {
            return;
        }

        $totalTime = 0;
        $slowQueries = [];
        $queryCount = count($queries);

        foreach ($queries as $query) {
            $executionTime = $query['time'] ?? 0;
            $totalTime += $executionTime;

            if ($executionTime > self::SLOW_QUERY_THRESHOLD) {
                $slowQueries[] = [
                    'query' => $query['query'],
                    'bindings' => $query['bindings'],
                    'time' => $executionTime,
                ];
            }
        }

        // Log performance metrics
        $this->logPerformanceMetrics($request, $queryCount, $totalTime, $slowQueries);

        // Add performance headers to response
        $this->addPerformanceHeaders($queryCount, $totalTime, count($slowQueries));
    }

    /**
     * Log performance metrics
     */
    private function logPerformanceMetrics(
        Request $request, 
        int $queryCount, 
        float $totalTime, 
        array $slowQueries
    ): void {
        $logData = [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'query_count' => $queryCount,
            'total_time_ms' => $totalTime,
            'avg_time_ms' => $queryCount > 0 ? $totalTime / $queryCount : 0,
            'slow_query_count' => count($slowQueries),
            'user_id' => $request->user()?->id,
            'ip' => $request->ip(),
        ];

        // Log warning if too many queries
        if ($queryCount > self::MAX_QUERIES_WARNING) {
            Log::warning('High query count detected', $logData);
        }

        // Log slow queries
        if (!empty($slowQueries)) {
            $logData['slow_queries'] = $slowQueries;
            Log::warning('Slow queries detected', $logData);
        }

        // Store in cache for monitoring
        $this->storePerformanceMetrics($logData);
    }

    /**
     * Store performance metrics in cache
     */
    private function storePerformanceMetrics(array $metrics): void
    {
        $key = 'query_performance:' . date('Y-m-d:H');
        
        $existing = cache()->get($key, []);
        $existing[] = [
            'timestamp' => now()->toISOString(),
            'metrics' => $metrics,
        ];

        // Keep only last 100 entries per hour
        if (count($existing) > 100) {
            $existing = array_slice($existing, -100);
        }

        cache()->put($key, $existing, now()->addHours(2));
    }

    /**
     * Add performance headers to response
     */
    private function addPerformanceHeaders(int $queryCount, float $totalTime, int $slowQueryCount): void
    {
        if (app()->environment('local', 'staging')) {
            // These headers are added conditionally for debugging
            header('X-Query-Count: ' . $queryCount);
            header('X-Query-Time: ' . round($totalTime, 2) . 'ms');
            header('X-Slow-Queries: ' . $slowQueryCount);
            
            if ($queryCount > self::MAX_QUERIES_WARNING) {
                header('X-Query-Warning: High query count detected');
            }
        }
    }

    /**
     * Get performance statistics
     */
    public static function getPerformanceStats(string $period = 'hour'): array
    {
        $stats = [
            'total_requests' => 0,
            'total_queries' => 0,
            'total_time' => 0,
            'slow_queries' => 0,
            'high_query_requests' => 0,
            'endpoints' => [],
        ];

        $hours = match($period) {
            'hour' => 1,
            'day' => 24,
            'week' => 168,
            default => 1,
        };

        for ($i = 0; $i < $hours; $i++) {
            $timestamp = now()->subHours($i);
            $key = 'query_performance:' . $timestamp->format('Y-m-d:H');
            
            $data = cache()->get($key, []);
            
            foreach ($data as $entry) {
                $metrics = $entry['metrics'];
                $stats['total_requests']++;
                $stats['total_queries'] += $metrics['query_count'];
                $stats['total_time'] += $metrics['total_time_ms'];
                $stats['slow_queries'] += $metrics['slow_query_count'];
                
                if ($metrics['query_count'] > self::MAX_QUERIES_WARNING) {
                    $stats['high_query_requests']++;
                }

                // Track endpoints
                $endpoint = $metrics['method'] . ' ' . parse_url($metrics['url'], PHP_URL_PATH);
                if (!isset($stats['endpoints'][$endpoint])) {
                    $stats['endpoints'][$endpoint] = [
                        'count' => 0,
                        'total_queries' => 0,
                        'total_time' => 0,
                    ];
                }
                
                $stats['endpoints'][$endpoint]['count']++;
                $stats['endpoints'][$endpoint]['total_queries'] += $metrics['query_count'];
                $stats['endpoints'][$endpoint]['total_time'] += $metrics['total_time_ms'];
            }
        }

        // Calculate averages
        if ($stats['total_requests'] > 0) {
            $stats['avg_queries_per_request'] = $stats['total_queries'] / $stats['total_requests'];
            $stats['avg_time_per_request'] = $stats['total_time'] / $stats['total_requests'];
            $stats['avg_time_per_query'] = $stats['total_queries'] > 0 ? $stats['total_time'] / $stats['total_queries'] : 0;
        }

        // Sort endpoints by query count
        uasort($stats['endpoints'], function ($a, $b) {
            return $b['total_queries'] <=> $a['total_queries'];
        });

        // Limit to top 10 endpoints
        $stats['endpoints'] = array_slice($stats['endpoints'], 0, 10, true);

        return $stats;
    }
}