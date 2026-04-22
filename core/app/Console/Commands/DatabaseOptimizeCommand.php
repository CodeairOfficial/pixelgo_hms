<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DatabaseOptimizationService;
use App\Services\AdvancedIndexingService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DatabaseOptimizeCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'db:optimize 
                            {--tables=* : Specific tables to optimize (default: all)}
                            {--analyze : Analyze tables only, don\'t optimize}
                            {--indexes : Rebuild indexes only}
                            {--vacuum : Run VACUUM on PostgreSQL tables}
                            {--force : Force optimization without confirmation}
                            {--dry-run : Show what would be done without executing}';

    /**
     * The console command description.
     */
    protected $description = 'Optimize database tables and indexes for better performance';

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
        DatabaseOptimizationService $optimizationService,
        AdvancedIndexingService $indexingService
    ) {
        parent::__construct();
        $this->optimizationService = $optimizationService;
        $this->indexingService = $indexingService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('⚡ Hotel Management System - Database Optimizer');
        $this->line('=============================================');

        // Check database type
        $connection = config('database.default');
        $this->info('Database: ' . $connection);

        if (!$this->option('force') && !$this->option('dry-run')) {
            if (!$this->confirm('This will lock tables during optimization. Continue?', false)) {
                $this->info('Optimization cancelled.');
                return 0;
            }
        }

        try {
            if ($this->option('analyze')) {
                $this->analyzeTables();
            } elseif ($this->option('indexes')) {
                $this->rebuildIndexes();
            } elseif ($this->option('vacuum')) {
                $this->vacuumTables();
            } else {
                $this->runFullOptimization();
            }

            $this->info('✅ Database optimization completed successfully.');

        } catch (\Exception $e) {
            $this->error('❌ Error during database optimization: ' . $e->getMessage());
            Log::error('Database optimize command failed', ['error' => $e->getMessage()]);
            return 1;
        }

        return 0;
    }

    /**
     * Run full database optimization
     */
    private function runFullOptimization(): void
    {
        $this->info('🔄 Running full database optimization...');

        $tables = $this->option('tables');
        $dryRun = $this->option('dry-run');

        if ($dryRun) {
            $this->info('🔍 Dry run mode - showing what would be done:');
        }

        // Get optimization result
        $result = $this->optimizationService->runOptimization($tables, $dryRun);

        if ($result['success']) {
            $this->displayOptimizationResults($result);
        } else {
            $this->error('Optimization failed: ' . ($result['error'] ?? 'Unknown error'));
        }

        // Also run index analysis
        $this->info('🔍 Analyzing indexes...');
        $indexReport = $this->indexingService->generateIndexReport();
        
        $this->table(
            ['Index Analysis', 'Value'],
            [
                ['Tables Analyzed', $indexReport['summary']['tables_analyzed'] ?? 0],
                ['Recommendations', $indexReport['summary']['recommendations_count'] ?? 0],
                ['Unused Indexes', $indexReport['summary']['unused_indexes'] ?? 0],
                ['Usage Rate', $indexReport['summary']['index_usage_rate'] ?? '0%'],
            ]
        );

        // Show recommendations
        if (!empty($indexReport['actions'])) {
            $this->warn('💡 Recommended Actions:');
            foreach ($indexReport['actions'] as $action) {
                $this->line('  • ' . $action);
            }
        }
    }

    /**
     * Analyze tables without optimizing
     */
    private function analyzeTables(): void
    {
        $this->info('📊 Analyzing database tables...');

        $tables = $this->option('tables');
        $dryRun = $this->option('dry-run');

        $analysis = $this->optimizationService->analyzeTables($tables);

        $this->displayTableAnalysis($analysis);

        // Show fragmentation statistics
        if (!empty($analysis['fragmentation_stats'])) {
            $this->info('📈 Fragmentation Statistics:');
            
            $fragTable = [];
            foreach ($analysis['fragmentation_stats'] as $table => $stats) {
                $fragTable[] = [
                    $table,
                    $stats['row_count'] ?? 0,
                    $stats['data_size_mb'] ?? 0 . ' MB',
                    $stats['index_size_mb'] ?? 0 . ' MB',
                    $stats['fragmentation_percent'] ?? 0 . '%',
                    $this->getFragmentationStatus($stats['fragmentation_percent'] ?? 0),
                ];
            }

            $this->table(
                ['Table', 'Rows', 'Data Size', 'Index Size', 'Fragmentation', 'Status'],
                $fragTable
            );
        }

        // Show recommendations
        if (!empty($analysis['recommendations'])) {
            $this->warn('💡 Optimization Recommendations:');
            foreach ($analysis['recommendations'] as $recommendation) {
                $this->line('  • ' . $recommendation);
            }
        }
    }

    /**
     * Rebuild indexes
     */
    private function rebuildIndexes(): void
    {
        $this->info('🔨 Rebuilding database indexes...');

        $dryRun = $this->option('dry-run');

        if ($dryRun) {
            $this->info('🔍 Dry run mode - showing indexes that would be rebuilt:');
        }

        // Get index usage statistics
        $indexStats = $this->indexingService->getIndexUsageStatistics();

        // Show unused indexes
        if (!empty($indexStats['unused_indexes_list'])) {
            $this->warn('🗑️  Unused Indexes Found:');
            
            $unusedTable = [];
            foreach (array_slice($indexStats['unused_indexes_list'], 0, 10) as $index) {
                $unusedTable[] = [
                    $index->table_name ?? 'N/A',
                    $index->index_name ?? 'N/A',
                    'Consider removing',
                ];
            }

            $this->table(
                ['Table', 'Index', 'Action'],
                $unusedTable
            );
        }

        // Run index optimization
        $result = $this->optimizationService->optimizeIndexes($dryRun);

        if ($result['success']) {
            $this->info('✅ Index optimization completed.');
            
            $this->table(
                ['Result', 'Value'],
                [
                    ['Indexes Rebuilt', $result['indexes_rebuilt'] ?? 0],
                    ['Tables Affected', $result['tables_affected'] ?? 0],
                    ['Execution Time', ($result['execution_time'] ?? 0) . ' seconds'],
                ]
            );
        }
    }

    /**
     * Run VACUUM on PostgreSQL tables
     */
    private function vacuumTables(): void
    {
        $connection = config('database.default');
        
        if ($connection !== 'pgsql') {
            $this->error('VACUUM is only available for PostgreSQL databases.');
            return;
        }

        $this->info('🧹 Running VACUUM on PostgreSQL tables...');

        $dryRun = $this->option('dry-run');

        if ($dryRun) {
            $this->info('🔍 Dry run mode - showing VACUUM commands that would be run:');
            
            // Get table list
            $tables = DB::select("SELECT tablename FROM pg_tables WHERE schemaname = 'public'");
            
            foreach ($tables as $table) {
                $this->line("  VACUUM ANALYZE {$table->tablename};");
            }
            
            $this->info('Total tables: ' . count($tables));
            return;
        }

        // Actually run VACUUM
        $this->info('Running VACUUM ANALYZE on all tables...');
        
        try {
            DB::statement('VACUUM ANALYZE;');
            $this->info('✅ VACUUM completed successfully.');
        } catch (\Exception $e) {
            $this->error('❌ VACUUM failed: ' . $e->getMessage());
        }
    }

    /**
     * Display optimization results
     */
    private function displayOptimizationResults(array $result): void
    {
        $this->info('📊 Optimization Results:');
        
        $resultsTable = [
            ['Tables Optimized', $result['tables_optimized'] ?? 0],
            ['Indexes Rebuilt', $result['indexes_rebuilt'] ?? 0],
            ['Avg Fragmentation Before', ($result['avg_fragmentation_before'] ?? 0) . '%'],
            ['Avg Fragmentation After', ($result['avg_fragmentation_after'] ?? 0) . '%'],
            ['Fragmentation Reduced', ($result['fragmentation_reduction'] ?? 0) . '%'],
            ['Execution Time', ($result['execution_time'] ?? 0) . ' seconds'],
        ];

        // Add database-specific results
        if (isset($result['database_type'])) {
            array_unshift($resultsTable, ['Database Type', $result['database_type']]);
        }

        $this->table(
            ['Metric', 'Value'],
            $resultsTable
        );

        // Show individual table results
        if (!empty($result['table_results'])) {
            $this->info('📋 Individual Table Results:');
            
            $tableResults = [];
            foreach (array_slice($result['table_results'], 0, 10) as $table => $tableResult) {
                $tableResults[] = [
                    $table,
                    $tableResult['rows'] ?? 0,
                    $tableResult['fragmentation_before'] ?? 0 . '%',
                    $tableResult['fragmentation_after'] ?? 0 . '%',
                    $tableResult['improvement'] ?? 0 . '%',
                ];
            }

            $this->table(
                ['Table', 'Rows', 'Before', 'After', 'Improvement'],
                $tableResults
            );

            if (count($result['table_results']) > 10) {
                $this->line('... and ' . (count($result['table_results']) - 10) . ' more tables');
            }
        }

        // Show recommendations
        if (!empty($result['recommendations'])) {
            $this->warn('💡 Recommendations:');
            foreach ($result['recommendations'] as $recommendation) {
                $this->line('  • ' . $recommendation);
            }
        }

        // Show warnings
        if (!empty($result['warnings'])) {
            $this->warn('⚠️  Warnings:');
            foreach ($result['warnings'] as $warning) {
                $this->line('  • ' . $warning);
            }
        }
    }

    /**
     * Display table analysis results
     */
    private function displayTableAnalysis(array $analysis): void
    {
        $this->info('📋 Table Analysis Summary:');
        
        $summaryTable = [
            ['Tables Analyzed', $analysis['tables_analyzed'] ?? 0],
            ['Total Rows', number_format($analysis['total_rows'] ?? 0)],
            ['Total Data Size', round(($analysis['total_data_size_mb'] ?? 0) / 1024, 2) . ' GB'],
            ['Total Index Size', round(($analysis['total_index_size_mb'] ?? 0) / 1024, 2) . ' GB'],
            ['Avg Fragmentation', ($analysis['avg_fragmentation'] ?? 0) . '%'],
            ['Highly Fragmented Tables', $analysis['highly_fragmented_tables'] ?? 0],
        ];

        $this->table(
            ['Metric', 'Value'],
            $summaryTable
        );

        // Show highly fragmented tables
        if (!empty($analysis['highly_fragmented_list'])) {
            $this->warn('🚨 Highly Fragmented Tables (>30%):');
            
            $fragTable = [];
            foreach ($analysis['highly_fragmented_list'] as $table) {
                $fragTable[] = [
                    $table['table_name'],
                    number_format($table['row_count']),
                    round($table['data_size_mb'] / 1024, 2) . ' GB',
                    $table['fragmentation_percent'] . '%',
                    'Urgent optimization needed',
                ];
            }

            $this->table(
                ['Table', 'Rows', 'Size', 'Fragmentation', 'Status'],
                $fragTable
            );
        }
    }

    /**
     * Get fragmentation status text
     */
    private function getFragmentationStatus(float $fragmentation): string
    {
        if ($fragmentation < 10) {
            return '✅ Good';
        } elseif ($fragmentation < 30) {
            return '⚠️  Moderate';
        } else {
            return '🚨 High';
        }
    }

    /**
     * Get database size information
     */
    private function getDatabaseSize(): array
    {
        $connection = config('database.default');
        
        if ($connection === 'mysql') {
            $sizeQuery = DB::selectOne("
                SELECT 
                    ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) as size_mb,
                    COUNT(*) as table_count
                FROM information_schema.TABLES 
                WHERE table_schema = DATABASE()
            ");
            
            return [
                'size_mb' => $sizeQuery->size_mb ?? 0,
                'table_count' => $sizeQuery->table_count ?? 0,
            ];
        }
        
        return ['size_mb' => 0, 'table_count' => 0];
    }
}