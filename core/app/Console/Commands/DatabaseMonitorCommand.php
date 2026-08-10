<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DatabaseMonitoringService;
use App\Services\DatabaseOptimizationService;
use App\Services\AdvancedIndexingService;
use Illuminate\Support\Facades\Log;

class DatabaseMonitorCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'db:monitor 
                            {--metrics : Collect and display performance metrics}
                            {--health : Run health checks and generate alerts}
                            {--report : Generate comprehensive performance report}
                            {--indexes : Analyze and recommend indexes}
                            {--optimize : Run database optimization}
                            {--period=24h : Time period for report (1h, 6h, 24h, 7d, 30d)}';

    /**
     * The console command description.
     */
    protected $description = 'Monitor database performance and health';

    /**
     * Database monitoring service
     */
    protected $monitoringService;

    /**
     * Database optimization service
     */
    protected $optimizationService;

    /**
     * Advanced indexing service
     */
    protected $indexingService;

    /**
     * Create a new command instance.
     */
    public function __construct(
        DatabaseMonitoringService $monitoringService,
        DatabaseOptimizationService $optimizationService,
        AdvancedIndexingService $indexingService
    ) {
        parent::__construct();
        $this->monitoringService = $monitoringService;
        $this->optimizationService = $optimizationService;
        $this->indexingService = $indexingService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Hotel Management System - Database Monitor');
        $this->line('===========================================');

        try {
            // Collect metrics if requested or if no specific option provided
            if ($this->option('metrics') || (!$this->option('health') && !$this->option('report') && !$this->option('indexes') && !$this->option('optimize'))) {
                $this->collectMetrics();
            }

            // Run health checks
            if ($this->option('health')) {
                $this->runHealthChecks();
            }

            // Generate report
            if ($this->option('report')) {
                $this->generateReport();
            }

            // Analyze indexes
            if ($this->option('indexes')) {
                $this->analyzeIndexes();
            }

            // Run optimization
            if ($this->option('optimize')) {
                $this->runOptimization();
            }

            $this->info('✅ Database monitoring completed successfully.');

        } catch (\Exception $e) {
            $this->error('❌ Error during database monitoring: ' . $e->getMessage());
            Log::error('Database monitor command failed', ['error' => $e->getMessage()]);
            return 1;
        }

        return 0;
    }

    /**
     * Collect and display performance metrics
     */
    private function collectMetrics(): void
    {
        $this->info('📊 Collecting database performance metrics...');
        
        $metrics = $this->monitoringService->collectPerformanceMetrics();
        
        $this->table(
            ['Metric', 'Value'],
            [
                ['Timestamp', $metrics['timestamp']],
                ['Database', $metrics['database']],
                ['Ping Time', ($metrics['performance']['ping_time_ms'] ?? 0) . ' ms'],
                ['Active Queries', $metrics['performance']['active_queries'] ?? 0],
                ['Connection Usage', ($metrics['connection_stats']['connection_usage_percent'] ?? 0) . '%'],
                ['Slow Queries', $metrics['query_stats']['slow_query_count'] ?? 0],
                ['Cache Hit Ratio', ($metrics['performance']['cache_hit_ratio'] ?? 0) . '%'],
                ['Database Size', ($metrics['table_stats']['total_database_size_gb'] ?? 0) . ' GB'],
            ]
        );

        // Display additional information
        if (($metrics['query_stats']['slow_query_count'] ?? 0) > 0) {
            $this->warn('⚠️  Slow queries detected: ' . $metrics['query_stats']['slow_query_count']);
        }

        $connectionUsage = $metrics['connection_stats']['connection_usage_percent'] ?? 0;
        if ($connectionUsage > 80) {
            $this->error('🚨 High connection usage: ' . $connectionUsage . '%');
        } elseif ($connectionUsage > 60) {
            $this->warn('⚠️  Moderate connection usage: ' . $connectionUsage . '%');
        }
    }

    /**
     * Run health checks and generate alerts
     */
    private function runHealthChecks(): void
    {
        $this->info('🏥 Running database health checks...');
        
        $healthCheck = $this->monitoringService->runHealthChecks();
        
        $this->info('Health Check Status: ' . $healthCheck['status']);
        
        if (!empty($healthCheck['alerts'])) {
            $this->warn('⚠️  ' . count($healthCheck['alerts']) . ' alert(s) generated:');
            
            $alertsTable = [];
            foreach ($healthCheck['alerts'] as $alert) {
                $alertsTable[] = [
                    $alert['severity'],
                    $alert['title'],
                    $alert['message'],
                    $alert['category'],
                ];
            }
            
            $this->table(
                ['Severity', 'Title', 'Message', 'Category'],
                $alertsTable
            );
        } else {
            $this->info('✅ No health issues detected.');
        }

        // Display key metrics from health check
        $metrics = $healthCheck['metrics'] ?? [];
        if (!empty($metrics)) {
            $this->info('📈 Key Health Metrics:');
            $this->table(
                ['Metric', 'Value'],
                [
                    ['Response Time', ($metrics['performance']['ping_time_ms'] ?? 0) . ' ms'],
                    ['Active Connections', $metrics['connection_stats']['threads_connected'] ?? 0],
                    ['Buffer Pool Usage', ($metrics['system_stats']['buffer_pool_usage']['buffer_pool_usage_percent'] ?? 0) . '%'],
                    ['Replication Lag', ($metrics['replication_stats']['seconds_behind_master'] ?? 'N/A') . ' seconds'],
                ]
            );
        }
    }

    /**
     * Generate comprehensive performance report
     */
    private function generateReport(): void
    {
        $period = $this->option('period');
        $this->info('📋 Generating database performance report for ' . $period . '...');
        
        $report = $this->monitoringService->generatePerformanceReport($period);
        
        // Display summary
        $summary = $report['summary'] ?? [];
        $this->info('📊 Report Summary:');
        $this->table(
            ['Metric', 'Value'],
            [
                ['Health Score', $summary['health_score'] ?? 0 . '/100'],
                ['Status', $summary['status'] ?? 'UNKNOWN'],
                ['Response Time', ($summary['key_metrics']['response_time_ms'] ?? 0) . ' ms'],
                ['Active Queries', $summary['key_metrics']['active_queries'] ?? 0],
                ['Connection Usage', ($summary['key_metrics']['connection_usage_percent'] ?? 0) . '%'],
                ['Slow Queries', $summary['key_metrics']['slow_queries'] ?? 0],
                ['Cache Hit Ratio', ($summary['key_metrics']['cache_hit_ratio'] ?? 0) . '%'],
            ]
        );

        // Display recommendations
        $recommendations = $report['recommendations'] ?? [];
        if (!empty($recommendations)) {
            $this->warn('💡 ' . count($recommendations) . ' recommendation(s):');
            
            $recTable = [];
            foreach ($recommendations as $rec) {
                $recTable[] = [
                    $rec['priority'],
                    $rec['category'],
                    $rec['title'],
                    $rec['description'],
                ];
            }
            
            $this->table(
                ['Priority', 'Category', 'Title', 'Description'],
                $recTable
            );
        }

        // Display critical issues if any
        $criticalIssues = $summary['critical_issues'] ?? [];
        if (!empty($criticalIssues)) {
            $this->error('🚨 ' . count($criticalIssues) . ' critical issue(s) found!');
        }

        // Save report to file
        $filename = 'database_report_' . date('Y-m-d_H-i-s') . '.json';
        file_put_contents(storage_path('logs/' . $filename), json_encode($report, JSON_PRETTY_PRINT));
        
        $this->info('📁 Report saved to: storage/logs/' . $filename);
    }

    /**
     * Analyze and recommend indexes
     */
    private function analyzeIndexes(): void
    {
        $this->info('🔍 Analyzing database indexes...');
        
        $indexReport = $this->indexingService->generateIndexReport();
        
        // Display summary
        $summary = $indexReport['summary'] ?? [];
        $this->info('📊 Index Analysis Summary:');
        $this->table(
            ['Metric', 'Value'],
            [
                ['Tables Analyzed', $summary['tables_analyzed'] ?? 0],
                ['Recommendations', $summary['recommendations_count'] ?? 0],
                ['Estimated Improvement', $summary['estimated_performance_improvement'] ?? '0%'],
                ['Index Usage Rate', $summary['index_usage_rate'] ?? '0%'],
                ['Unused Indexes', $summary['unused_indexes'] ?? 0],
            ]
        );

        // Display index usage statistics
        $usageStats = $indexReport['index_usage'] ?? [];
        if (!empty($usageStats['most_used_indexes'])) {
            $this->info('🏆 Most Used Indexes:');
            
            $usageTable = [];
            foreach (array_slice($usageStats['most_used_indexes'], 0, 5) as $index) {
                $usageTable[] = [
                    $index->table_name ?? 'N/A',
                    $index->index_name ?? 'N/A',
                    $index->fetch_count ?? 0,
                    $index->insert_count ?? 0,
                ];
            }
            
            $this->table(
                ['Table', 'Index', 'Reads', 'Writes'],
                $usageTable
            );
        }

        // Display unused indexes
        if (!empty($usageStats['unused_indexes_list'])) {
            $this->warn('🗑️  Unused Indexes (consider removing):');
            
            $unusedTable = [];
            foreach (array_slice($usageStats['unused_indexes_list'], 0, 10) as $index) {
                $unusedTable[] = [
                    $index->table_name ?? 'N/A',
                    $index->index_name ?? 'N/A',
                    '0',
                    '0',
                ];
            }
            
            $this->table(
                ['Table', 'Index', 'Reads', 'Writes'],
                $unusedTable
            );
        }

        // Display creation SQL if there are recommendations
        $creationSql = $indexReport['creation_sql'] ?? [];
        if ($creationSql['total_statements'] > 0) {
            $this->info('💡 Index Creation SQL (' . $creationSql['total_statements'] . ' statements):');
            
            foreach (array_slice($creationSql['statements'], 0, 5) as $statement) {
                $this->line('  ' . $statement['sql']);
            }
            
            if ($creationSql['total_statements'] > 5) {
                $this->line('  ... and ' . ($creationSql['total_statements'] - 5) . ' more statements');
            }
        }

        // Display actions
        $actions = $indexReport['actions'] ?? [];
        $this->info('🎯 Recommended Actions:');
        foreach ($actions as $key => $action) {
            $this->line('  • ' . $action);
        }
    }

    /**
     * Run database optimization
     */
    private function runOptimization(): void
    {
        $this->info('⚡ Running database optimization...');
        
        // Run optimization service
        $optimizationResult = $this->optimizationService->runOptimization();
        
        if ($optimizationResult['success']) {
            $this->info('✅ Database optimization completed successfully.');
            
            // Display optimization results
            $this->table(
                ['Operation', 'Result'],
                [
                    ['Tables Optimized', $optimizationResult['tables_optimized'] ?? 0],
                    ['Indexes Rebuilt', $optimizationResult['indexes_rebuilt'] ?? 0],
                    ['Fragmentation Reduced', ($optimizationResult['avg_fragmentation_before'] ?? 0) . '% → ' . ($optimizationResult['avg_fragmentation_after'] ?? 0) . '%'],
                    ['Execution Time', ($optimizationResult['execution_time'] ?? 0) . ' seconds'],
                ]
            );

            // Display recommendations
            if (!empty($optimizationResult['recommendations'])) {
                $this->warn('💡 Optimization Recommendations:');
                foreach ($optimizationResult['recommendations'] as $recommendation) {
                    $this->line('  • ' . $recommendation);
                }
            }
        } else {
            $this->error('❌ Database optimization failed: ' . ($optimizationResult['error'] ?? 'Unknown error'));
        }

        // Also run index optimization
        $this->info('🔍 Running index optimization...');
        $indexOptimization = $this->indexingService->getIndexUsageStatistics();
        
        if ($indexOptimization['usage_rate_percent'] < 70) {
            $this->warn('⚠️  Low index usage rate: ' . $indexOptimization['usage_rate_percent'] . '%');
            $this->line('   Consider reviewing and removing unused indexes.');
        } else {
            $this->info('✅ Index usage is good: ' . $indexOptimization['usage_rate_percent'] . '%');
        }
    }

    /**
     * Display database connection information
     */
    private function displayConnectionInfo(): void
    {
        $connection = config('database.default');
        $host = config('database.connections.' . $connection . '.host');
        $database = config('database.connections.' . $connection . '.database');
        
        $this->info('🔗 Database Connection:');
        $this->table(
            ['Setting', 'Value'],
            [
                ['Driver', $connection],
                ['Host', $host],
                ['Database', $database],
                ['Timezone', config('app.timezone')],
                ['Environment', config('app.env')],
            ]
        );
    }
}