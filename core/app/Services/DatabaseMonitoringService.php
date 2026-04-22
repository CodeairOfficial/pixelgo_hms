<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Mail\AlertEmail;
use App\Models\SystemAlert;

class DatabaseMonitoringService
{
    /**
     * Alert thresholds configuration
     */
    protected $alertThresholds = [
        'slow_query_threshold_ms' => 1000, // 1 second
        'high_cpu_threshold_percent' => 80,
        'high_memory_threshold_percent' => 85,
        'replication_lag_threshold_seconds' => 30,
        'connection_count_threshold' => 100,
        'deadlock_threshold_count' => 5,
        'table_size_threshold_gb' => 10,
        'index_fragmentation_threshold_percent' => 30,
        'disk_space_threshold_percent' => 85,
    ];

    /**
     * Alert recipients configuration
     */
    protected $alertRecipients = [
        'critical' => ['admin@hotel.com', 'dba@hotel.com'],
        'warning' => ['admin@hotel.com'],
        'info' => ['devops@hotel.com'],
    ];

    /**
     * Collect comprehensive database performance metrics
     */
    public function collectPerformanceMetrics(): array
    {
        $metrics = [
            'timestamp' => Carbon::now()->toISOString(),
            'database' => config('database.default'),
            'performance' => $this->getPerformanceMetrics(),
            'connection_stats' => $this->getConnectionStatistics(),
            'query_stats' => $this->getQueryStatistics(),
            'table_stats' => $this->getTableStatistics(),
            'index_stats' => $this->getIndexStatistics(),
            'replication_stats' => $this->getReplicationStatistics(),
            'system_stats' => $this->getSystemStatistics(),
        ];

        // Cache metrics for dashboard display
        Cache::put('database_metrics_latest', $metrics, 300); // 5 minutes
        Cache::put('database_metrics_history_' . Carbon::now()->format('Y-m-d-H'), $metrics, 86400); // 24 hours

        return $metrics;
    }

    /**
     * Get database performance metrics
     */
    private function getPerformanceMetrics(): array
    {
        try {
            $performance = [];

            // Query execution time
            $start = microtime(true);
            DB::select('SELECT 1');
            $performance['ping_time_ms'] = round((microtime(true) - $start) * 1000, 2);

            // Active queries
            $performance['active_queries'] = $this->getActiveQueryCount();
            
            // Transaction statistics
            $performance['transactions'] = $this->getTransactionStatistics();
            
            // Cache hit ratio
            $performance['cache_hit_ratio'] = $this->calculateCacheHitRatio();

            return $performance;
        } catch (\Exception $e) {
            Log::error('Failed to collect performance metrics', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Get connection statistics
     */
    private function getConnectionStatistics(): array
    {
        try {
            $stats = [];

            // MySQL specific connection stats
            if (config('database.default') === 'mysql') {
                $result = DB::select('SHOW STATUS LIKE "Threads_%"');
                foreach ($result as $row) {
                    $stats[strtolower($row->Variable_name)] = $row->Value;
                }

                // Connection usage percentage
                $maxConnections = DB::select('SHOW VARIABLES LIKE "max_connections"')[0]->Value;
                $currentConnections = $stats['threads_connected'] ?? 0;
                $stats['connection_usage_percent'] = $maxConnections > 0 
                    ? round(($currentConnections / $maxConnections) * 100, 2) 
                    : 0;
            }

            return $stats;
        } catch (\Exception $e) {
            Log::error('Failed to collect connection statistics', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Get query statistics including slow queries
     */
    private function getQueryStatistics(): array
    {
        try {
            $stats = [];

            // MySQL slow query log analysis
            if (config('database.default') === 'mysql') {
                // Get slow query count
                $slowQueries = DB::select("
                    SELECT COUNT(*) as count 
                    FROM information_schema.processlist 
                    WHERE TIME > ? AND COMMAND != 'Sleep'
                ", [$this->alertThresholds['slow_query_threshold_ms'] / 1000]);

                $stats['slow_query_count'] = $slowQueries[0]->count ?? 0;

                // Get query execution statistics
                $queryStats = DB::select("
                    SELECT 
                        db as database_name,
                        COUNT(*) as query_count,
                        AVG(time) as avg_execution_time,
                        MAX(time) as max_execution_time,
                        SUM(time) as total_execution_time
                    FROM information_schema.processlist 
                    WHERE COMMAND != 'Sleep'
                    GROUP BY db
                ");

                $stats['query_execution_stats'] = $queryStats;

                // Get most frequent query patterns
                $frequentQueries = DB::select("
                    SELECT 
                        LEFT(info, 100) as query_snippet,
                        COUNT(*) as frequency,
                        AVG(time) as avg_time
                    FROM information_schema.processlist 
                    WHERE COMMAND != 'Sleep' AND info IS NOT NULL
                    GROUP BY LEFT(info, 100)
                    ORDER BY frequency DESC
                    LIMIT 10
                ");

                $stats['frequent_queries'] = $frequentQueries;
            }

            return $stats;
        } catch (\Exception $e) {
            Log::error('Failed to collect query statistics', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Get table statistics including size and growth
     */
    private function getTableStatistics(): array
    {
        try {
            $stats = [];

            if (config('database.default') === 'mysql') {
                $tables = DB::select("
                    SELECT 
                        TABLE_NAME as table_name,
                        TABLE_ROWS as row_count,
                        DATA_LENGTH as data_size,
                        INDEX_LENGTH as index_size,
                        DATA_LENGTH + INDEX_LENGTH as total_size,
                        AUTO_INCREMENT as auto_increment,
                        CREATE_TIME as created_at,
                        UPDATE_TIME as updated_at
                    FROM information_schema.TABLES 
                    WHERE TABLE_SCHEMA = DATABASE()
                    ORDER BY total_size DESC
                ");

                $stats['tables'] = $tables;
                
                // Calculate total database size
                $totalSize = array_sum(array_column($tables, 'total_size'));
                $stats['total_database_size_bytes'] = $totalSize;
                $stats['total_database_size_gb'] = round($totalSize / (1024 * 1024 * 1024), 2);

                // Identify large tables
                $largeTables = array_filter($tables, function($table) {
                    $sizeGb = $table->total_size / (1024 * 1024 * 1024);
                    return $sizeGb > $this->alertThresholds['table_size_threshold_gb'];
                });
                $stats['large_tables'] = array_values($largeTables);
            }

            return $stats;
        } catch (\Exception $e) {
            Log::error('Failed to collect table statistics', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Get index statistics and fragmentation
     */
    private function getIndexStatistics(): array
    {
        try {
            $stats = [];

            if (config('database.default') === 'mysql') {
                $indexes = DB::select("
                    SELECT 
                        TABLE_NAME as table_name,
                        INDEX_NAME as index_name,
                        COLUMN_NAME as column_name,
                        SEQ_IN_INDEX as seq_in_index,
                        CARDINALITY as cardinality,
                        INDEX_TYPE as index_type,
                        COMMENT as comment
                    FROM information_schema.STATISTICS 
                    WHERE TABLE_SCHEMA = DATABASE()
                    ORDER BY table_name, index_name, seq_in_index
                ");

                $stats['indexes'] = $indexes;

                // Analyze index usage
                $indexUsage = DB::select("
                    SELECT 
                        object_schema as database_name,
                        object_name as table_name,
                        index_name,
                        COUNT_READ as read_count,
                        COUNT_WRITE as write_count
                    FROM performance_schema.table_io_waits_summary_by_index_usage 
                    WHERE object_schema = DATABASE()
                    ORDER BY read_count DESC
                ");

                $stats['index_usage'] = $indexUsage;

                // Identify unused indexes
                $unusedIndexes = array_filter($indexUsage, function($index) {
                    return ($index->read_count ?? 0) === 0 && ($index->write_count ?? 0) === 0;
                });
                $stats['unused_indexes'] = array_values($unusedIndexes);
            }

            return $stats;
        } catch (\Exception $e) {
            Log::error('Failed to collect index statistics', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Get replication statistics (if replication is enabled)
     */
    private function getReplicationStatistics(): array
    {
        try {
            $stats = [];

            if (config('database.default') === 'mysql') {
                // Check if replication is configured
                $replicationStatus = DB::select("SHOW SLAVE STATUS");

                if (!empty($replicationStatus)) {
                    $status = $replicationStatus[0];
                    
                    $stats['replication_enabled'] = true;
                    $stats['slave_io_running'] = $status->Slave_IO_Running;
                    $stats['slave_sql_running'] = $status->Slave_SQL_Running;
                    $stats['seconds_behind_master'] = $status->Seconds_Behind_Master;
                    $stats['last_error'] = $status->Last_Error;
                    $stats['last_io_error'] = $status->Last_IO_Error;
                    $stats['last_sql_error'] = $status->Last_SQL_Error;
                    
                    // Calculate replication health
                    $stats['replication_healthy'] = 
                        $status->Slave_IO_Running === 'Yes' && 
                        $status->Slave_SQL_Running === 'Yes' && 
                        $status->Seconds_Behind_Master < $this->alertThresholds['replication_lag_threshold_seconds'];
                } else {
                    $stats['replication_enabled'] = false;
                }
            }

            return $stats;
        } catch (\Exception $e) {
            Log::error('Failed to collect replication statistics', ['error' => $e->getMessage()]);
            return ['replication_enabled' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Get system-level statistics
     */
    private function getSystemStatistics(): array
    {
        try {
            $stats = [];

            // Get server uptime
            if (config('database.default') === 'mysql') {
                $uptimeResult = DB::select("SHOW GLOBAL STATUS LIKE 'Uptime'");
                $stats['server_uptime_seconds'] = $uptimeResult[0]->Value ?? 0;
            }

            // Get buffer pool statistics (MySQL InnoDB)
            $bufferStats = DB::select("
                SHOW ENGINE INNODB STATUS
            ");

            // Parse buffer pool info from status
            $stats['buffer_pool_usage'] = $this->parseBufferPoolStats($bufferStats);

            return $stats;
        } catch (\Exception $e) {
            Log::error('Failed to collect system statistics', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Parse buffer pool statistics from InnoDB status
     */
    private function parseBufferPoolStats($status): array
    {
        $stats = [
            'buffer_pool_size' => 0,
            'buffer_pool_used' => 0,
            'buffer_pool_free' => 0,
            'hit_rate' => 0,
        ];

        if (!empty($status) && isset($status[0]->Status)) {
            $statusText = $status[0]->Status;
            
            // Extract buffer pool size
            if (preg_match('/Buffer pool size\s+(\d+)/', $statusText, $matches)) {
                $stats['buffer_pool_size'] = (int)$matches[1];
            }
            
            // Extract free buffers
            if (preg_match('/Free buffers\s+(\d+)/', $statusText, $matches)) {
                $stats['buffer_pool_free'] = (int)$matches[1];
            }
            
            // Calculate used buffers
            if ($stats['buffer_pool_size'] > 0) {
                $stats['buffer_pool_used'] = $stats['buffer_pool_size'] - $stats['buffer_pool_free'];
                $stats['buffer_pool_usage_percent'] = round(($stats['buffer_pool_used'] / $stats['buffer_pool_size']) * 100, 2);
            }
            
            // Extract hit rate
            if (preg_match('/Buffer pool hit rate\s+(\d+)\s+\/\s+\d+/', $statusText, $matches)) {
                $stats['hit_rate'] = (int)$matches[1];
            }
        }

        return $stats;
    }

    /**
     * Get active query count
     */
    private function getActiveQueryCount(): int
    {
        try {
            $result = DB::select("
                SELECT COUNT(*) as count 
                FROM information_schema.processlist 
                WHERE COMMAND != 'Sleep'
            ");
            return $result[0]->count ?? 0;
        } catch (\Exception $e) {
            Log::error('Failed to get active query count', ['error' => $e->getMessage()]);
            return 0;
        }
    }

    /**
     * Get transaction statistics
     */
    private function getTransactionStatistics(): array
    {
        try {
            $stats = [];

            if (config('database.default') === 'mysql') {
                $result = DB::select("SHOW GLOBAL STATUS LIKE 'Com_commit'");
                $stats['commits'] = $result[0]->Value ?? 0;

                $result = DB::select("SHOW GLOBAL STATUS LIKE 'Com_rollback'");
                $stats['rollbacks'] = $result[0]->Value ?? 0;

                $result = DB::select("SHOW GLOBAL STATUS LIKE 'Innodb_row_lock_current_waits'");
                $stats['current_lock_waits'] = $result[0]->Value ?? 0;

                $result = DB::select("SHOW GLOBAL STATUS LIKE 'Innodb_deadlocks'");
                $stats['deadlocks'] = $result[0]->Value ?? 0;
            }

            return $stats;
        } catch (\Exception $e) {
            Log::error('Failed to get transaction statistics', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Calculate cache hit ratio
     */
    private function calculateCacheHitRatio(): float
    {
        try {
            if (config('database.default') === 'mysql') {
                $result = DB::select("
                    SELECT 
                        VARIABLE_VALUE as value
                    FROM information_schema.GLOBAL_STATUS 
                    WHERE VARIABLE_NAME IN ('Qcache_hits', 'Com_select')
                ");

                $hits = 0;
                $selects = 0;
                
                foreach ($result as $row) {
                    if ($row->Variable_name === 'Qcache_hits') {
                        $hits = (int)$row->value;
                    } elseif ($row->Variable_name === 'Com_select') {
                        $selects = (int)$row->value;
                    }
                }

                if ($selects > 0) {
                    return round(($hits / ($hits + $selects)) * 100, 2);
                }
            }

            return 0.0;
        } catch (\Exception $e) {
            Log::error('Failed to calculate cache hit ratio', ['error' => $e->getMessage()]);
            return 0.0;
        }
    }

    /**
     * Run health checks and generate alerts for any issues
     */
    public function runHealthChecks(): array
    {
        $alerts = [];
        $metrics = $this->collectPerformanceMetrics();

        // Check for slow queries
        if (($metrics['query_stats']['slow_query_count'] ?? 0) > 0) {
            $alerts[] = $this->createAlert(
                'WARNING',
                'Slow queries detected',
                "Found {$metrics['query_stats']['slow_query_count']} queries exceeding {$this->alertThresholds['slow_query_threshold_ms']}ms threshold",
                'database_performance'
            );
        }

        // Check connection usage
        $connectionUsage = $metrics['connection_stats']['connection_usage_percent'] ?? 0;
        if ($connectionUsage > $this->alertThresholds['high_cpu_threshold_percent']) {
            $alerts[] = $this->createAlert(
                'CRITICAL',
                'High connection usage',
                "Database connection usage at {$connectionUsage}% (threshold: {$this->alertThresholds['high_cpu_threshold_percent']}%)",
                'database_connections'
            );
        }

        // Check replication lag
        $replicationStats = $metrics['replication_stats'];
        if ($replicationStats['replication_enabled'] ?? false) {
            $lag = $replicationStats['seconds_behind_master'] ?? 0;
            if ($lag > $this->alertThresholds['replication_lag_threshold_seconds']) {
                $alerts[] = $this->createAlert(
                    'WARNING',
                    'High replication lag',
                    "Replication lag is {$lag} seconds (threshold: {$this->alertThresholds['replication_lag_threshold_seconds']}s)",
                    'database_replication'
                );
            }

            if (($replicationStats['slave_io_running'] ?? 'No') !== 'Yes' || 
                ($replicationStats['slave_sql_running'] ?? 'No') !== 'Yes') {
                $alerts[] = $this->createAlert(
                    'CRITICAL',
                    'Replication stopped',
                    "Replication is not running. IO: {$replicationStats['slave_io_running']}, SQL: {$replicationStats['slave_sql_running']}",
                    'database_replication'
                );
            }
        }

        // Check for deadlocks
        $deadlocks = $metrics['performance']['transactions']['deadlocks'] ?? 0;
        if ($deadlocks > $this->alertThresholds['deadlock_threshold_count']) {
            $alerts[] = $this->createAlert(
                'CRITICAL',
                'Excessive deadlocks',
                "Detected {$deadlocks} deadlocks (threshold: {$this->alertThresholds['deadlock_threshold_count']})",
                'database_transactions'
            );
        }

        // Check table sizes
        foreach ($metrics['table_stats']['large_tables'] ?? [] as $table) {
            $sizeGb = round($table->total_size / (1024 * 1024 * 1024), 2);
            $alerts[] = $this->createAlert(
                'WARNING',
                'Large table detected',
                "Table {$table->table_name} is {$sizeGb} GB (threshold: {$this->alertThresholds['table_size_threshold_gb']} GB)",
                'database_storage'
            );
        }

        // Send alerts if any were generated
        if (!empty($alerts)) {
            $this->sendAlerts($alerts);
            $this->storeAlerts($alerts);
        }

        return [
            'status' => empty($alerts) ? 'HEALTHY' : 'ISSUES_DETECTED',
            'alerts' => $alerts,
            'metrics' => $metrics,
        ];
    }

    /**
     * Create an alert object
     */
    private function createAlert(string $severity, string $title, string $message, string $category): array
    {
        return [
            'severity' => $severity,
            'title' => $title,
            'message' => $message,
            'category' => $category,
            'timestamp' => Carbon::now()->toISOString(),
            'database' => config('database.default'),
        ];
    }

    /**
     * Send alerts via email and other channels
     */
    private function sendAlerts(array $alerts): void
    {
        try {
            // Group alerts by severity
            $criticalAlerts = array_filter($alerts, fn($alert) => $alert['severity'] === 'CRITICAL');
            $warningAlerts = array_filter($alerts, fn($alert) => $alert['severity'] === 'WARNING');
            $infoAlerts = array_filter($alerts, fn($alert) => $alert['severity'] === 'INFO');

            // Send critical alerts immediately
            if (!empty($criticalAlerts)) {
                $this->sendEmailAlert($criticalAlerts, 'CRITICAL');
            }

            // Send warning alerts (batched)
            if (!empty($warningAlerts)) {
                $this->sendEmailAlert($warningAlerts, 'WARNING');
            }

            // Log all alerts
            foreach ($alerts as $alert) {
                Log::{$alert['severity'] === 'CRITICAL' ? 'critical' : 'warning'}(
                    "Database Alert [{$alert['severity']}]: {$alert['title']} - {$alert['message']}"
                );
            }

        } catch (\Exception $e) {
            Log::error('Failed to send database alerts', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Send email alert
     */
    private function sendEmailAlert(array $alerts, string $severity): void
    {
        try {
            $recipients = $this->alertRecipients[strtolower($severity)] ?? $this->alertRecipients['warning'];
            
            $data = [
                'alerts' => $alerts,
                'severity' => $severity,
                'timestamp' => Carbon::now()->format('Y-m-d H:i:s'),
                'database' => config('database.default'),
                'environment' => config('app.env'),
            ];

            Mail::to($recipients)->send(new AlertEmail($data));
            
            Log::info("Database {$severity} alert email sent", [
                'recipients' => $recipients,
                'alert_count' => count($alerts)
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send email alert', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Store alerts in database for historical tracking
     */
    private function storeAlerts(array $alerts): void
    {
        try {
            foreach ($alerts as $alert) {
                SystemAlert::create([
                    'type' => 'database',
                    'severity' => $alert['severity'],
                    'title' => $alert['title'],
                    'message' => $alert['message'],
                    'category' => $alert['category'],
                    'metadata' => json_encode([
                        'database' => $alert['database'],
                        'timestamp' => $alert['timestamp'],
                    ]),
                    'resolved' => false,
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to store database alerts', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Get historical metrics for time period
     */
    public function getHistoricalMetrics(string $period = '24h'): array
    {
        $now = Carbon::now();
        $startDate = match($period) {
            '1h' => $now->copy()->subHour(),
            '6h' => $now->copy()->subHours(6),
            '24h' => $now->copy()->subDay(),
            '7d' => $now->copy()->subDays(7),
            '30d' => $now->copy()->subDays(30),
            default => $now->copy()->subDay(),
        };

        $historicalData = [];
        
        // Collect cached metrics for the period
        for ($date = $startDate->copy(); $date <= $now; $date->addHour()) {
            $key = 'database_metrics_history_' . $date->format('Y-m-d-H');
            $metrics = Cache::get($key);
            
            if ($metrics) {
                $historicalData[] = [
                    'timestamp' => $date->toISOString(),
                    'metrics' => $metrics,
                ];
            }
        }

        return [
            'period' => $period,
            'start_date' => $startDate->toISOString(),
            'end_date' => $now->toISOString(),
            'data_points' => count($historicalData),
            'data' => $historicalData,
        ];
    }

    /**
     * Generate performance report
     */
    public function generatePerformanceReport(string $period = '24h'): array
    {
        $historical = $this->getHistoricalMetrics($period);
        $current = $this->collectPerformanceMetrics();

        // Calculate trends
        $trends = $this->calculatePerformanceTrends($historical);

        // Generate recommendations
        $recommendations = $this->generateRecommendations($current, $trends);

        return [
            'report_generated_at' => Carbon::now()->toISOString(),
            'period' => $period,
            'current_performance' => $current,
            'historical_trends' => $trends,
            'recommendations' => $recommendations,
            'summary' => $this->generateSummary($current, $trends, $recommendations),
        ];
    }

    /**
     * Calculate performance trends from historical data
     */
    private function calculatePerformanceTrends(array $historical): array
    {
        if (empty($historical['data'])) {
            return [];
        }

        $trends = [];
        $dataPoints = $historical['data'];

        // Extract key metrics over time
        $metricsOverTime = [];
        foreach ($dataPoints as $point) {
            $metrics = $point['metrics'];
            $timestamp = $point['timestamp'];
            
            $metricsOverTime[$timestamp] = [
                'ping_time' => $metrics['performance']['ping_time_ms'] ?? 0,
                'active_queries' => $metrics['performance']['active_queries'] ?? 0,
                'connection_usage' => $metrics['connection_stats']['connection_usage_percent'] ?? 0,
                'slow_queries' => $metrics['query_stats']['slow_query_count'] ?? 0,
                'cache_hit_ratio' => $metrics['performance']['cache_hit_ratio'] ?? 0,
            ];
        }

        // Calculate trends (simple linear regression for now)
        $timestamps = array_keys($metricsOverTime);
        $values = array_column($metricsOverTime, 'ping_time');
        
        if (count($values) > 1) {
            $trends['ping_time_trend'] = $this->calculateLinearTrend($values);
            $trends['ping_time_avg'] = array_sum($values) / count($values);
            $trends['ping_time_max'] = max($values);
            $trends['ping_time_min'] = min($values);
        }

        return $trends;
    }

    /**
     * Calculate linear trend (slope) from array of values
     */
    private function calculateLinearTrend(array $values): float
    {
        $n = count($values);
        if ($n < 2) {
            return 0;
        }

        $x = range(1, $n);
        $y = $values;

        $sumX = array_sum($x);
        $sumY = array_sum($y);
        $sumXY = 0;
        $sumX2 = 0;

        for ($i = 0; $i < $n; $i++) {
            $sumXY += $x[$i] * $y[$i];
            $sumX2 += $x[$i] * $x[$i];
        }

        $slope = ($n * $sumXY - $sumX * $sumY) / ($n * $sumX2 - $sumX * $sumX);
        
        return round($slope, 4);
    }

    /**
     * Generate recommendations based on current metrics and trends
     */
    private function generateRecommendations(array $current, array $trends): array
    {
        $recommendations = [];

        // Check connection usage
        $connectionUsage = $current['connection_stats']['connection_usage_percent'] ?? 0;
        if ($connectionUsage > 70) {
            $recommendations[] = [
                'priority' => 'HIGH',
                'category' => 'connections',
                'title' => 'Optimize database connections',
                'description' => "Connection usage is at {$connectionUsage}%. Consider increasing max_connections or implementing connection pooling.",
                'action' => 'Review and adjust max_connections configuration, implement PDO persistent connections.',
            ];
        }

        // Check slow queries
        $slowQueries = $current['query_stats']['slow_query_count'] ?? 0;
        if ($slowQueries > 0) {
            $recommendations[] = [
                'priority' => 'MEDIUM',
                'category' => 'performance',
                'title' => 'Address slow queries',
                'description' => "Found {$slowQueries} queries exceeding performance threshold.",
                'action' => 'Review slow query log, add appropriate indexes, optimize query patterns.',
            ];
        }

        // Check cache hit ratio
        $cacheHitRatio = $current['performance']['cache_hit_ratio'] ?? 0;
        if ($cacheHitRatio < 80) {
            $recommendations[] = [
                'priority' => 'MEDIUM',
                'category' => 'caching',
                'title' => 'Improve query cache performance',
                'description' => "Query cache hit ratio is {$cacheHitRatio}% (target: >80%).",
                'action' => 'Increase query_cache_size, review frequently executed queries for caching opportunities.',
            ];
        }

        // Check table sizes
        $largeTables = $current['table_stats']['large_tables'] ?? [];
        if (!empty($largeTables)) {
            $tableNames = array_column($largeTables, 'table_name');
            $recommendations[] = [
                'priority' => 'LOW',
                'category' => 'storage',
                'title' => 'Archive or partition large tables',
                'description' => 'Large tables detected: ' . implode(', ', $tableNames),
                'action' => 'Consider implementing table partitioning or archiving old data.',
            ];
        }

        // Check unused indexes
        $unusedIndexes = $current['index_stats']['unused_indexes'] ?? [];
        if (!empty($unusedIndexes)) {
            $recommendations[] = [
                'priority' => 'LOW',
                'category' => 'indexes',
                'title' => 'Remove unused indexes',
                'description' => 'Found ' . count($unusedIndexes) . ' unused indexes consuming storage.',
                'action' => 'Review and drop unused indexes to improve write performance.',
            ];
        }

        return $recommendations;
    }

    /**
     * Generate executive summary
     */
    private function generateSummary(array $current, array $trends, array $recommendations): array
    {
        $pingTime = $current['performance']['ping_time_ms'] ?? 0;
        $activeQueries = $current['performance']['active_queries'] ?? 0;
        $connectionUsage = $current['connection_stats']['connection_usage_percent'] ?? 0;
        $slowQueries = $current['query_stats']['slow_query_count'] ?? 0;

        // Calculate overall health score (0-100)
        $healthScore = 100;
        
        // Deduct for slow queries
        $healthScore -= min($slowQueries * 2, 20);
        
        // Deduct for high connection usage
        if ($connectionUsage > 80) {
            $healthScore -= 20;
        } elseif ($connectionUsage > 60) {
            $healthScore -= 10;
        }
        
        // Deduct for high ping time
        if ($pingTime > 500) {
            $healthScore -= 15;
        } elseif ($pingTime > 200) {
            $healthScore -= 5;
        }

        $healthScore = max(0, $healthScore);

        // Determine status
        $status = match(true) {
            $healthScore >= 90 => 'EXCELLENT',
            $healthScore >= 75 => 'GOOD',
            $healthScore >= 60 => 'FAIR',
            $healthScore >= 40 => 'POOR',
            default => 'CRITICAL',
        };

        return [
            'health_score' => round($healthScore),
            'status' => $status,
            'key_metrics' => [
                'response_time_ms' => $pingTime,
                'active_queries' => $activeQueries,
                'connection_usage_percent' => $connectionUsage,
                'slow_queries' => $slowQueries,
                'cache_hit_ratio' => $current['performance']['cache_hit_ratio'] ?? 0,
            ],
            'recommendation_count' => count($recommendations),
            'critical_issues' => array_filter($recommendations, fn($r) => $r['priority'] === 'HIGH'),
        ];
    }

    /**
     * Get alert thresholds configuration
     */
    public function getAlertThresholds(): array
    {
        return $this->alertThresholds;
    }

    /**
     * Update alert thresholds
     */
    public function updateAlertThresholds(array $newThresholds): bool
    {
        try {
            foreach ($newThresholds as $key => $value) {
                if (array_key_exists($key, $this->alertThresholds)) {
                    $this->alertThresholds[$key] = $value;
                }
            }
            
            // Optionally save to config/database
            Cache::put('database_monitoring_thresholds', $this->alertThresholds, 86400);
            
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to update alert thresholds', ['error' => $e->getMessage()]);
            return false;
        }
    }
}