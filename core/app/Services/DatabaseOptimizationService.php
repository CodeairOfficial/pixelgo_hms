<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class DatabaseOptimizationService
{
    /**
     * Slow query threshold in milliseconds
     */
    const SLOW_QUERY_THRESHOLD = 100; // 100ms

    /**
     * Enable query logging
     */
    public function enableQueryLogging(): void
    {
        DB::enableQueryLog();
    }

    /**
     * Disable query logging
     */
    public function disableQueryLogging(): void
    {
        DB::disableQueryLog();
    }

    /**
     * Get query log with slow query detection
     */
    public function getQueryLog(): array
    {
        $queries = DB::getQueryLog();
        $analyzedQueries = [];

        foreach ($queries as $query) {
            $analyzedQuery = $this->analyzeQuery($query);
            $analyzedQueries[] = $analyzedQuery;
        }

        return $analyzedQueries;
    }

    /**
     * Analyze a single query
     */
    private function analyzeQuery(array $query): array
    {
        $executionTime = $query['time'] ?? 0;
        $isSlow = $executionTime > self::SLOW_QUERY_THRESHOLD;
        
        $analysis = [
            'query' => $query['query'] ?? '',
            'bindings' => $query['bindings'] ?? [],
            'time' => $executionTime,
            'is_slow' => $isSlow,
            'suggestions' => [],
            'explain_result' => null,
        ];

        if ($isSlow) {
            $analysis['suggestions'] = $this->generateOptimizationSuggestions($query);
            
            // Run EXPLAIN on the query to get execution plan
            try {
                $analysis['explain_result'] = $this->explainQuery($query);
            } catch (\Exception $e) {
                $analysis['explain_result'] = ['error' => $e->getMessage()];
            }
            
            // Log slow query
            $this->logSlowQuery($query, $executionTime, $analysis['suggestions']);
        }

        return $analysis;
    }

    /**
     * Generate optimization suggestions for a query
     */
    private function generateOptimizationSuggestions(array $query): array
    {
        $suggestions = [];
        $sql = strtolower($query['query'] ?? '');

        // Check for common optimization opportunities
        if (str_contains($sql, 'select *')) {
            $suggestions[] = 'Avoid SELECT * - specify only needed columns';
        }

        if (str_contains($sql, 'like \'%')) {
            $suggestions[] = 'Leading wildcard in LIKE prevents index usage';
        }

        if (str_contains($sql, 'order by rand()')) {
            $suggestions[] = 'ORDER BY RAND() is inefficient on large tables';
        }

        if (str_contains($sql, 'not in') || str_contains($sql, 'not exists')) {
            $suggestions[] = 'Consider using LEFT JOIN ... IS NULL instead of NOT IN/NOT EXISTS';
        }

        if (str_contains($sql, 'or ')) {
            $suggestions[] = 'Multiple OR conditions may benefit from UNION';
        }

        // Check for missing indexes on WHERE clauses
        if (preg_match('/where\s+([a-zA-Z0-9_.]+)\s*=/', $sql, $matches)) {
            $column = $matches[1];
            $suggestions[] = "Ensure index exists on column: {$column}";
        }

        // Check for JOIN without indexes
        if (preg_match('/join\s+[a-zA-Z0-9_.]+\s+on\s+([a-zA-Z0-9_.]+)\s*=/', $sql, $matches)) {
            $joinColumn = $matches[1];
            $suggestions[] = "Ensure foreign key index exists on: {$joinColumn}";
        }

        return $suggestions;
    }

    /**
     * Run EXPLAIN on a query
     */
    private function explainQuery(array $query): array
    {
        $sql = $query['query'];
        $bindings = $query['bindings'] ?? [];

        // Prepare the EXPLAIN query
        $explainSql = "EXPLAIN " . $sql;
        
        try {
            $result = DB::select($explainSql, $bindings);
            return $result;
        } catch (\Exception $e) {
            // For complex queries, try a simpler approach
            return ['error' => 'Could not run EXPLAIN: ' . $e->getMessage()];
        }
    }

    /**
     * Log slow query
     */
    private function logSlowQuery(array $query, float $executionTime, array $suggestions): void
    {
        $logData = [
            'query' => $query['query'],
            'bindings' => $query['bindings'] ?? [],
            'execution_time' => $executionTime,
            'threshold' => self::SLOW_QUERY_THRESHOLD,
            'suggestions' => $suggestions,
            'timestamp' => now()->toISOString(),
        ];

        Log::warning('Slow database query detected', $logData);

        // Also store in cache for monitoring dashboard
        $slowQueries = Cache::get('slow_queries', []);
        $slowQueries[] = $logData;
        
        // Keep only last 100 slow queries
        if (count($slowQueries) > 100) {
            $slowQueries = array_slice($slowQueries, -100);
        }
        
        Cache::put('slow_queries', $slowQueries, now()->addHours(24));
    }

    /**
     * Get database performance metrics
     */
    public function getPerformanceMetrics(): array
    {
        $metrics = [];

        try {
            // Get table sizes
            $tables = DB::select("
                SELECT 
                    table_name,
                    ROUND(((data_length + index_length) / 1024 / 1024), 2) AS size_mb,
                    table_rows
                FROM information_schema.tables
                WHERE table_schema = DATABASE()
                ORDER BY (data_length + index_length) DESC
                LIMIT 10
            ");

            $metrics['table_sizes'] = $tables;

            // Get index usage statistics
            $indexStats = DB::select("
                SELECT 
                    table_name,
                    index_name,
                    non_unique,
                    cardinality
                FROM information_schema.statistics
                WHERE table_schema = DATABASE()
                ORDER BY table_name, index_name
            ");

            $metrics['index_stats'] = $indexStats;

            // Get query cache status
            $queryCache = DB::select("SHOW STATUS LIKE 'Qcache%'");
            $metrics['query_cache'] = $queryCache;

            // Get slow query log status
            $slowQueryLog = DB::select("SHOW VARIABLES LIKE 'slow_query_log%'");
            $metrics['slow_query_log'] = $slowQueryLog;

        } catch (\Exception $e) {
            $metrics['error'] = $e->getMessage();
        }

        return $metrics;
    }

    /**
     * Generate optimization report
     */
    public function generateOptimizationReport(): array
    {
        $report = [
            'timestamp' => now()->toISOString(),
            'performance_metrics' => $this->getPerformanceMetrics(),
            'slow_queries' => Cache::get('slow_queries', []),
            'recommendations' => [],
        ];

        // Generate recommendations based on metrics
        $this->generateRecommendations($report);

        return $report;
    }

    /**
     * Generate optimization recommendations
     */
    private function generateRecommendations(array &$report): void
    {
        $recommendations = [];

        // Analyze table sizes
        foreach ($report['performance_metrics']['table_sizes'] ?? [] as $table) {
            if ($table->size_mb > 100) {
                $recommendations[] = "Large table detected: {$table->table_name} ({$table->size_mb} MB). Consider partitioning or archiving old data.";
            }
            
            if ($table->table_rows > 1000000) {
                $recommendations[] = "Large row count detected: {$table->table_name} ({$table->table_rows} rows). Ensure proper indexing.";
            }
        }

        // Check for missing primary keys
        try {
            $tablesWithoutPK = DB::select("
                SELECT t.table_name
                FROM information_schema.tables t
                LEFT JOIN information_schema.table_constraints tc 
                    ON t.table_schema = tc.table_schema 
                    AND t.table_name = tc.table_name 
                    AND tc.constraint_type = 'PRIMARY KEY'
                WHERE t.table_schema = DATABASE()
                    AND t.table_type = 'BASE TABLE'
                    AND tc.constraint_name IS NULL
            ");

            foreach ($tablesWithoutPK as $table) {
                $recommendations[] = "Table missing primary key: {$table->table_name}. Add a primary key for better performance.";
            }
        } catch (\Exception $e) {
            // Ignore errors
        }

        $report['recommendations'] = $recommendations;
    }

    /**
     * Create missing indexes based on slow query analysis
     */
    public function suggestMissingIndexes(): array
    {
        $suggestions = [];
        $slowQueries = Cache::get('slow_queries', []);

        foreach ($slowQueries as $queryData) {
            $sql = strtolower($queryData['query']);
            
            // Extract WHERE clause columns
            if (preg_match_all('/where\s+([a-zA-Z0-9_.]+)\s*(=|>|<|>=|<=|like|in)/i', $sql, $matches)) {
                foreach ($matches[1] as $column) {
                    $table = $this->extractTableFromColumn($column);
                    if ($table) {
                        $suggestions[] = [
                            'table' => $table,
                            'column' => $column,
                            'type' => 'where_clause',
                            'query_example' => $queryData['query'],
                        ];
                    }
                }
            }

            // Extract JOIN clause columns
            if (preg_match_all('/join\s+[a-zA-Z0-9_.]+\s+on\s+([a-zA-Z0-9_.]+)\s*=/i', $sql, $matches)) {
                foreach ($matches[1] as $column) {
                    $table = $this->extractTableFromColumn($column);
                    if ($table) {
                        $suggestions[] = [
                            'table' => $table,
                            'column' => $column,
                            'type' => 'join_clause',
                            'query_example' => $queryData['query'],
                        ];
                    }
                }
            }
        }

        // Remove duplicates
        $uniqueSuggestions = [];
        $seen = [];
        
        foreach ($suggestions as $suggestion) {
            $key = $suggestion['table'] . '|' . $suggestion['column'] . '|' . $suggestion['type'];
            if (!isset($seen[$key])) {
                $seen[$key] = true;
                $uniqueSuggestions[] = $suggestion;
            }
        }

        return $uniqueSuggestions;
    }

    /**
     * Extract table name from column reference
     */
    private function extractTableFromColumn(string $column): ?string
    {
        if (str_contains($column, '.')) {
            $parts = explode('.', $column);
            return $parts[0];
        }
        
        return null;
    }
}