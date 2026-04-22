<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DatabaseOptimizationService;
use App\Services\RedisCacheService;
use App\Http\Middleware\QueryPerformanceMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PerformanceController extends Controller
{
    /**
     * Database optimization service
     */
    protected $dbOptimizationService;

    /**
     * Redis cache service
     */
    protected $redisCacheService;

    /**
     * Constructor
     */
    public function __construct(
        DatabaseOptimizationService $dbOptimizationService,
        RedisCacheService $redisCacheService
    ) {
        $this->dbOptimizationService = $dbOptimizationService;
        $this->redisCacheService = $redisCacheService;
    }

    /**
     * Display performance dashboard
     */
    public function index()
    {
        $pageTitle = 'Performance Dashboard';
        
        // Get Redis cache stats
        $redisStats = $this->redisCacheService->getStats();
        
        // Get database performance metrics
        $dbMetrics = $this->dbOptimizationService->getPerformanceMetrics();
        
        // Get query performance stats
        $queryStats = QueryPerformanceMiddleware::getPerformanceStats('hour');
        
        // Get slow queries from cache
        $slowQueries = Cache::get('slow_queries', []);
        
        // Get optimization suggestions
        $indexSuggestions = $this->dbOptimizationService->suggestMissingIndexes();
        
        // Generate optimization report
        $optimizationReport = $this->dbOptimizationService->generateOptimizationReport();

        return view('admin.performance.index', compact(
            'pageTitle',
            'redisStats',
            'dbMetrics',
            'queryStats',
            'slowQueries',
            'indexSuggestions',
            'optimizationReport'
        ));
    }

    /**
     * Get performance metrics API
     */
    public function getMetrics(Request $request)
    {
        $period = $request->get('period', 'hour');
        $validPeriods = ['hour', 'day', 'week'];
        
        if (!in_array($period, $validPeriods)) {
            $period = 'hour';
        }

        $queryStats = QueryPerformanceMiddleware::getPerformanceStats($period);
        $redisStats = $this->redisCacheService->getStats();
        $dbMetrics = $this->dbOptimizationService->getPerformanceMetrics();

        return response()->json([
            'success' => true,
            'data' => [
                'query_performance' => $queryStats,
                'redis_cache' => $redisStats,
                'database_metrics' => $dbMetrics,
                'timestamp' => now()->toISOString(),
            ]
        ]);
    }

    /**
     * Get slow queries
     */
    public function getSlowQueries()
    {
        $slowQueries = Cache::get('slow_queries', []);
        
        return response()->json([
            'success' => true,
            'data' => [
                'slow_queries' => $slowQueries,
                'count' => count($slowQueries),
                'threshold' => DatabaseOptimizationService::SLOW_QUERY_THRESHOLD . 'ms',
            ]
        ]);
    }

    /**
     * Get optimization suggestions
     */
    public function getOptimizationSuggestions()
    {
        $suggestions = $this->dbOptimizationService->suggestMissingIndexes();
        $report = $this->dbOptimizationService->generateOptimizationReport();
        
        return response()->json([
            'success' => true,
            'data' => [
                'index_suggestions' => $suggestions,
                'optimization_report' => $report,
            ]
        ]);
    }

    /**
     * Clear cache
     */
    public function clearCache(Request $request)
    {
        $type = $request->get('type', 'all');
        
        switch ($type) {
            case 'redis':
                $this->redisCacheService->clearAll();
                $message = 'Redis cache cleared successfully';
                break;
                
            case 'slow_queries':
                Cache::forget('slow_queries');
                $message = 'Slow queries log cleared successfully';
                break;
                
            case 'all':
            default:
                Cache::flush();
                $message = 'All cache cleared successfully';
                break;
        }
        
        $notify[] = ['success', $message];
        
        return back()->withNotify($notify);
    }

    /**
     * Enable query logging
     */
    public function enableQueryLogging()
    {
        $this->dbOptimizationService->enableQueryLogging();
        
        $notify[] = ['success', 'Query logging enabled'];
        return back()->withNotify($notify);
    }

    /**
     * Disable query logging
     */
    public function disableQueryLogging()
    {
        $this->dbOptimizationService->disableQueryLogging();
        
        $notify[] = ['success', 'Query logging disabled'];
        return back()->withNotify($notify);
    }

    /**
     * Get current query log
     */
    public function getQueryLog()
    {
        $queries = $this->dbOptimizationService->getQueryLog();
        
        return response()->json([
            'success' => true,
            'data' => [
                'queries' => $queries,
                'count' => count($queries),
                'slow_query_threshold' => DatabaseOptimizationService::SLOW_QUERY_THRESHOLD . 'ms',
            ]
        ]);
    }

    /**
     * Generate optimization report
     */
    public function generateReport()
    {
        $report = $this->dbOptimizationService->generateOptimizationReport();
        
        return response()->json([
            'success' => true,
            'data' => $report
        ]);
    }

    /**
     * Test Redis connection
     */
    public function testRedisConnection()
    {
        $stats = $this->redisCacheService->getStats();
        
        if ($stats['redis_connected']) {
            return response()->json([
                'success' => true,
                'message' => 'Redis is connected and working',
                'data' => $stats
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Redis is not connected',
            'data' => $stats
        ], 500);
    }

    /**
     * Get cache statistics
     */
    public function getCacheStats()
    {
        $redisStats = $this->redisCacheService->getStats();
        
        // Get cache hit/miss rates if available
        $cacheStats = [
            'redis' => $redisStats,
            'file_cache_size' => $this->getFileCacheSize(),
            'cache_driver' => config('cache.default'),
            'session_driver' => config('session.driver'),
        ];
        
        return response()->json([
            'success' => true,
            'data' => $cacheStats
        ]);
    }

    /**
     * Get file cache size
     */
    private function getFileCacheSize(): string
    {
        $cachePath = storage_path('framework/cache/data');
        
        if (!is_dir($cachePath)) {
            return '0 MB';
        }
        
        $size = 0;
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($cachePath)
        );
        
        foreach ($files as $file) {
            if ($file->isFile()) {
                $size += $file->getSize();
            }
        }
        
        if ($size < 1024 * 1024) {
            return round($size / 1024, 2) . ' KB';
        }
        
        return round($size / (1024 * 1024), 2) . ' MB';
    }
}