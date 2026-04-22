<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class AdvancedIndexingService
{
    /**
     * Index recommendation rules
     */
    protected $indexRules = [
        'foreign_keys' => true,
        'search_columns' => true,
        'date_columns' => true,
        'status_columns' => true,
        'frequently_filtered' => true,
        'join_columns' => true,
        'order_by_columns' => true,
        'composite_indexes' => true,
    ];

    /**
     * Analyze database tables and recommend indexes
     */
    public function analyzeAndRecommendIndexes(): array
    {
        $recommendations = [];
        $tables = $this->getDatabaseTables();

        foreach ($tables as $table) {
            $tableAnalysis = $this->analyzeTable($table);
            
            if (!empty($tableAnalysis['recommendations'])) {
                $recommendations[$table] = $tableAnalysis;
            }
        }

        // Cache recommendations for 24 hours
        Cache::put('database_index_recommendations', $recommendations, 86400);

        return [
            'analyzed_tables' => count($tables),
            'recommendations_count' => array_sum(array_map(fn($t) => count($t['recommendations']), $recommendations)),
            'recommendations' => $recommendations,
            'generated_at' => Carbon::now()->toISOString(),
        ];
    }

    /**
     * Get all tables in the database
     */
    private function getDatabaseTables(): array
    {
        try {
            $tables = DB::select("
                SELECT TABLE_NAME as table_name
                FROM information_schema.TABLES 
                WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_TYPE = 'BASE TABLE'
                ORDER BY TABLE_NAME
            ");

            return array_column($tables, 'table_name');
        } catch (\Exception $e) {
            Log::error('Failed to get database tables', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Analyze a single table for index recommendations
     */
    private function analyzeTable(string $tableName): array
    {
        $analysis = [
            'table_name' => $tableName,
            'row_count' => 0,
            'existing_indexes' => [],
            'columns' => [],
            'recommendations' => [],
            'analysis' => [],
        ];

        try {
            // Get table row count
            $rowCount = DB::selectOne("SELECT COUNT(*) as count FROM {$tableName}");
            $analysis['row_count'] = $rowCount->count ?? 0;

            // Skip small tables
            if ($analysis['row_count'] < 1000) {
                $analysis['analysis'][] = "Table has less than 1000 rows, indexing may not be beneficial";
                return $analysis;
            }

            // Get existing indexes
            $analysis['existing_indexes'] = $this->getTableIndexes($tableName);

            // Get table columns
            $analysis['columns'] = $this->getTableColumns($tableName);

            // Analyze for foreign key indexes
            if ($this->indexRules['foreign_keys']) {
                $this->analyzeForeignKeys($tableName, $analysis);
            }

            // Analyze for search columns
            if ($this->indexRules['search_columns']) {
                $this->analyzeSearchColumns($tableName, $analysis);
            }

            // Analyze for date columns
            if ($this->indexRules['date_columns']) {
                $this->analyzeDateColumns($tableName, $analysis);
            }

            // Analyze for status columns
            if ($this->indexRules['status_columns']) {
                $this->analyzeStatusColumns($tableName, $analysis);
            }

            // Analyze query patterns from slow query log
            $this->analyzeQueryPatterns($tableName, $analysis);

            // Remove duplicate recommendations
            $analysis['recommendations'] = $this->deduplicateRecommendations($analysis['recommendations']);

            // Prioritize recommendations
            $analysis['recommendations'] = $this->prioritizeRecommendations($analysis['recommendations'], $analysis['row_count']);

        } catch (\Exception $e) {
            Log::error("Failed to analyze table {$tableName}", ['error' => $e->getMessage()]);
            $analysis['error'] = $e->getMessage();
        }

        return $analysis;
    }

    /**
     * Get indexes for a table
     */
    private function getTableIndexes(string $tableName): array
    {
        try {
            $indexes = DB::select("
                SELECT 
                    INDEX_NAME as index_name,
                    COLUMN_NAME as column_name,
                    SEQ_IN_INDEX as seq_in_index,
                    NON_UNIQUE as non_unique,
                    INDEX_TYPE as index_type,
                    CARDINALITY as cardinality,
                    INDEX_COMMENT as comment
                FROM information_schema.STATISTICS 
                WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME = ?
                ORDER BY index_name, seq_in_index
            ", [$tableName]);

            // Group by index name
            $groupedIndexes = [];
            foreach ($indexes as $index) {
                $name = $index->index_name;
                if (!isset($groupedIndexes[$name])) {
                    $groupedIndexes[$name] = [
                        'name' => $name,
                        'columns' => [],
                        'non_unique' => $index->non_unique,
                        'type' => $index->index_type,
                        'cardinality' => $index->cardinality,
                        'comment' => $index->comment,
                    ];
                }
                $groupedIndexes[$name]['columns'][] = $index->column_name;
            }

            return array_values($groupedIndexes);
        } catch (\Exception $e) {
            Log::error("Failed to get indexes for table {$tableName}", ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Get columns for a table
     */
    private function getTableColumns(string $tableName): array
    {
        try {
            $columns = DB::select("
                SELECT 
                    COLUMN_NAME as column_name,
                    DATA_TYPE as data_type,
                    COLUMN_TYPE as column_type,
                    IS_NULLABLE as is_nullable,
                    COLUMN_KEY as column_key,
                    COLUMN_DEFAULT as column_default,
                    EXTRA as extra,
                    CHARACTER_MAXIMUM_LENGTH as character_max_length,
                    NUMERIC_PRECISION as numeric_precision,
                    NUMERIC_SCALE as numeric_scale,
                    COLUMN_COMMENT as comment
                FROM information_schema.COLUMNS 
                WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME = ?
                ORDER BY ORDINAL_POSITION
            ", [$tableName]);

            return array_map(function($col) {
                return (array) $col;
            }, $columns);
        } catch (\Exception $e) {
            Log::error("Failed to get columns for table {$tableName}", ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Analyze foreign keys for indexing
     */
    private function analyzeForeignKeys(string $tableName, array &$analysis): void
    {
        try {
            $foreignKeys = DB::select("
                SELECT 
                    COLUMN_NAME as column_name,
                    REFERENCED_TABLE_NAME as referenced_table,
                    REFERENCED_COLUMN_NAME as referenced_column
                FROM information_schema.KEY_COLUMN_USAGE 
                WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME = ?
                AND REFERENCED_TABLE_NAME IS NOT NULL
            ", [$tableName]);

            foreach ($foreignKeys as $fk) {
                $columnName = $fk->column_name;
                
                // Check if index already exists for this column
                if (!$this->hasIndexForColumn($analysis['existing_indexes'], $columnName)) {
                    $analysis['recommendations'][] = [
                        'type' => 'foreign_key',
                        'priority' => 'HIGH',
                        'column' => $columnName,
                        'reason' => "Foreign key column referencing {$fk->referenced_table}.{$fk->referenced_column}",
                        'sql' => "ALTER TABLE `{$tableName}` ADD INDEX `idx_{$tableName}_{$columnName}` (`{$columnName}`)",
                        'benefit' => 'Improves JOIN performance and foreign key constraint enforcement',
                    ];
                }
            }
        } catch (\Exception $e) {
            Log::error("Failed to analyze foreign keys for table {$tableName}", ['error' => $e->getMessage()]);
        }
    }

    /**
     * Analyze search columns (LIKE, = operations)
     */
    private function analyzeSearchColumns(string $tableName, array &$analysis): void
    {
        $searchColumnPatterns = [
            'name', 'title', 'email', 'phone', 'code', 'reference', 'number',
            'username', 'first_name', 'last_name', 'full_name', 'subject',
        ];

        foreach ($analysis['columns'] as $column) {
            $columnName = $column['column_name'];
            $dataType = $column['data_type'];
            
            // Check if column name matches search patterns
            $isSearchColumn = false;
            foreach ($searchColumnPatterns as $pattern) {
                if (stripos($columnName, $pattern) !== false) {
                    $isSearchColumn = true;
                    break;
                }
            }

            // Also consider string columns that are likely searched
            $isStringColumn = in_array($dataType, ['varchar', 'char', 'text', 'mediumtext', 'longtext']);
            
            if ($isSearchColumn && $isStringColumn && !$this->hasIndexForColumn($analysis['existing_indexes'], $columnName)) {
                $analysis['recommendations'][] = [
                    'type' => 'search_column',
                    'priority' => 'MEDIUM',
                    'column' => $columnName,
                    'reason' => "Search column '{$columnName}' (string type: {$dataType}) likely used in WHERE clauses",
                    'sql' => "ALTER TABLE `{$tableName}` ADD INDEX `idx_{$tableName}_{$columnName}` (`{$columnName}`)",
                    'benefit' => 'Improves search performance for exact matches and LIKE queries with prefix',
                ];
            }
        }
    }

    /**
     * Analyze date columns for indexing
     */
    private function analyzeDateColumns(string $tableName, array &$analysis): void
    {
        $dateColumnPatterns = [
            'date', 'time', 'created', 'updated', 'modified', 'deleted',
            'start', 'end', 'expiry', 'valid', 'timestamp', 'at',
        ];

        foreach ($analysis['columns'] as $column) {
            $columnName = $column['column_name'];
            $dataType = $column['data_type'];
            
            // Check if column name matches date patterns
            $isDateColumn = false;
            foreach ($dateColumnPatterns as $pattern) {
                if (stripos($columnName, $pattern) !== false) {
                    $isDateColumn = true;
                    break;
                }
            }

            // Also check data type
            $isDateType = in_array($dataType, ['date', 'datetime', 'timestamp', 'time', 'year']);
            
            if (($isDateColumn || $isDateType) && !$this->hasIndexForColumn($analysis['existing_indexes'], $columnName)) {
                $analysis['recommendations'][] = [
                    'type' => 'date_column',
                    'priority' => 'MEDIUM',
                    'column' => $columnName,
                    'reason' => "Date/time column '{$columnName}' (type: {$dataType}) used for filtering by date ranges",
                    'sql' => "ALTER TABLE `{$tableName}` ADD INDEX `idx_{$tableName}_{$columnName}` (`{$columnName}`)",
                    'benefit' => 'Improves range queries (BETWEEN, >, <) and date-based filtering',
                ];
            }
        }
    }

    /**
     * Analyze status columns for indexing
     */
    private function analyzeStatusColumns(string $tableName, array &$analysis): void
    {
        $statusColumnPatterns = [
            'status', 'state', 'type', 'category', 'level', 'stage', 'phase',
            'active', 'enabled', 'verified', 'approved', 'completed', 'pending',
            'cancelled', 'failed', 'success', 'flag', 'is_',
        ];

        foreach ($analysis['columns'] as $column) {
            $columnName = $column['column_name'];
            
            // Check if column name matches status patterns
            $isStatusColumn = false;
            foreach ($statusColumnPatterns as $pattern) {
                if (stripos($columnName, $pattern) !== false) {
                    $isStatusColumn = true;
                    break;
                }
            }

            // Check data type - status columns are often enums, tinyints, or small strings
            $dataType = $column['data_type'];
            $isStatusType = in_array($dataType, ['enum', 'tinyint', 'smallint', 'varchar', 'char']);
            
            // Check cardinality (low cardinality is good for status columns)
            $columnType = $column['column_type'];
            $isLowCardinality = false;
            
            if ($dataType === 'enum') {
                // Count enum values
                preg_match_all("/'([^']+)'/", $columnType, $matches);
                $enumValues = $matches[1] ?? [];
                $isLowCardinality = count($enumValues) <= 10;
            } elseif (in_array($dataType, ['tinyint', 'smallint'])) {
                $isLowCardinality = true;
            } elseif (in_array($dataType, ['varchar', 'char'])) {
                $maxLength = $column['character_max_length'] ?? 0;
                $isLowCardinality = $maxLength <= 50;
            }
            
            if ($isStatusColumn && $isStatusType && $isLowCardinality && !$this->hasIndexForColumn($analysis['existing_indexes'], $columnName)) {
                $analysis['recommendations'][] = [
                    'type' => 'status_column',
                    'priority' => 'LOW',
                    'column' => $columnName,
                    'reason' => "Status column '{$columnName}' (type: {$dataType}) with low cardinality, frequently filtered",
                    'sql' => "ALTER TABLE `{$tableName}` ADD INDEX `idx_{$tableName}_{$columnName}` (`{$columnName}`)",
                    'benefit' => 'Improves filtering by status/state values',
                ];
            }
        }
    }

    /**
     * Analyze query patterns from slow query log
     */
    private function analyzeQueryPatterns(string $tableName, array &$analysis): void
    {
        try {
            // Get recent slow queries for this table
            $slowQueries = DB::select("
                SELECT 
                    sql_text as query,
                    query_time as execution_time,
                    rows_examined as rows_examined,
                    rows_sent as rows_sent
                FROM mysql.slow_log 
                WHERE db = DATABASE()
                AND sql_text LIKE ?
                AND start_time > DATE_SUB(NOW(), INTERVAL 7 DAY)
                ORDER BY query_time DESC
                LIMIT 10
            ", ["%{$tableName}%"]);

            if (empty($slowQueries)) {
                return;
            }

            $queryPatterns = [];
            foreach ($slowQueries as $query) {
                $sql = $query->query;
                
                // Extract WHERE conditions
                if (preg_match('/WHERE\s+(.+?)(?:\s+ORDER BY|\s+GROUP BY|\s+LIMIT|$)/i', $sql, $matches)) {
                    $conditions = $matches[1];
                    
                    // Extract column names from conditions
                    preg_match_all('/(\w+)(?:\s*[=<>!]|\s+LIKE|\s+IN|\s+BETWEEN)/i', $conditions, $columnMatches);
                    $columns = $columnMatches[1] ?? [];
                    
                    foreach ($columns as $column) {
                        $column = trim($column, '`');
                        if (!isset($queryPatterns[$column])) {
                            $queryPatterns[$column] = 0;
                        }
                        $queryPatterns[$column]++;
                    }
                }

                // Extract JOIN conditions
                if (preg_match_all('/JOIN\s+\w+\s+ON\s+([^ ]+)\s*=\s*([^ ]+)/i', $sql, $joinMatches)) {
                    foreach ($joinMatches[1] as $joinCol) {
                        $col = preg_replace('/^[^.]*\./', '', trim($joinCol, '`'));
                        if (!isset($queryPatterns[$col])) {
                            $queryPatterns[$col] = 0;
                        }
                        $queryPatterns[$col]++;
                    }
                }

                // Extract ORDER BY columns
                if (preg_match('/ORDER BY\s+([^ ]+)/i', $sql, $orderMatches)) {
                    $orderCol = trim($orderMatches[1], '`');
                    if (!isset($queryPatterns[$orderCol])) {
                        $queryPatterns[$orderCol] = 0;
                    }
                    $queryPatterns[$orderCol]++;
                }
            }

            // Create recommendations for frequently used columns
            foreach ($queryPatterns as $column => $frequency) {
                if ($frequency >= 2 && !$this->hasIndexForColumn($analysis['existing_indexes'], $column)) {
                    $analysis['recommendations'][] = [
                        'type' => 'query_pattern',
                        'priority' => 'HIGH',
                        'column' => $column,
                        'reason' => "Column appears in {$frequency} slow queries (based on slow query log analysis)",
                        'sql' => "ALTER TABLE `{$tableName}` ADD INDEX `idx_{$tableName}_{$column}` (`{$column}`)",
                        'benefit' => 'Directly addresses performance issues identified in slow queries',
                    ];
                }
            }

        } catch (\Exception $e) {
            // Slow log might not be enabled or accessible
            Log::debug("Could not analyze slow queries for table {$tableName}", ['error' => $e->getMessage()]);
        }
    }

    /**
     * Check if a column already has an index
     */
    private function hasIndexForColumn(array $existingIndexes, string $columnName): bool
    {
        foreach ($existingIndexes as $index) {
            if (in_array($columnName, $index['columns'])) {
                return true;
            }
        }
        return false;
    }

    /**
     * Remove duplicate recommendations
     */
    private function deduplicateRecommendations(array $recommendations): array
    {
        $unique = [];
        $seen = [];

        foreach ($recommendations as $rec) {
            $key = $rec['column'] . '|' . $rec['type'];
            if (!isset($seen[$key])) {
                $seen[$key] = true;
                $unique[] = $rec;
            }
        }

        return $unique;
    }

    /**
     * Prioritize recommendations based on type and table size
     */
    private function prioritizeRecommendations(array $recommendations, int $rowCount): array
    {
        $priorityWeights = [
            'foreign_key' => 100,
            'query_pattern' => 90,
            'search_column' => 70,
            'date_column' => 60,
            'status_column' => 40,
        ];

        // Adjust priority based on table size
        $sizeFactor = min(1.0, $rowCount / 100000); // Scale from 0 to 1 for tables up to 100k rows

        foreach ($recommendations as &$rec) {
            $basePriority = $priorityWeights[$rec['type']] ?? 50;
            $adjustedPriority = $basePriority * (0.5 + $sizeFactor * 0.5);
            
            // Convert to priority label
            if ($adjustedPriority >= 80) {
                $rec['priority'] = 'HIGH';
            } elseif ($adjustedPriority >= 60) {
                $rec['priority'] = 'MEDIUM';
            } else {
                $rec['priority'] = 'LOW';
            }
        }

        // Sort by priority (HIGH first)
        usort($recommendations, function($a, $b) {
            $priorityOrder = ['HIGH' => 3, 'MEDIUM' => 2, 'LOW' => 1];
            return ($priorityOrder[$b['priority']] ?? 0) <=> ($priorityOrder[$a['priority']] ?? 0);
        });

        return $recommendations;
    }

    /**
     * Generate SQL to create recommended indexes
     */
    public function generateIndexCreationSql(array $recommendations = null): array
    {
        if ($recommendations === null) {
            $cached = Cache::get('database_index_recommendations', []);
            $recommendations = $cached;
        }

        $sqlStatements = [];
        $tablesAffected = [];

        foreach ($recommendations as $table => $analysis) {
            if (!empty($analysis['recommendations'])) {
                $tablesAffected[] = $table;
                
                foreach ($analysis['recommendations'] as $rec) {
                    $sqlStatements[] = [
                        'table' => $table,
                        'column' => $rec['column'],
                        'type' => $rec['type'],
                        'priority' => $rec['priority'],
                        'sql' => $rec['sql'],
                        'reason' => $rec['reason'],
                    ];
                }
            }
        }

        return [
            'total_statements' => count($sqlStatements),
            'tables_affected' => $tablesAffected,
            'statements' => $sqlStatements,
            'generated_at' => Carbon::now()->toISOString(),
        ];
    }

    /**
     * Estimate performance improvement from indexes
     */
    public function estimatePerformanceImprovement(array $recommendations): array
    {
        $estimates = [
            'total_recommendations' => 0,
            'estimated_improvement' => 0,
            'by_table' => [],
            'by_type' => [],
        ];

        foreach ($recommendations as $table => $analysis) {
            if (empty($analysis['recommendations'])) {
                continue;
            }

            $tableEstimates = [
                'table' => $table,
                'row_count' => $analysis['row_count'],
                'recommendations' => count($analysis['recommendations']),
                'estimated_improvement' => 0,
            ];

            $typeImprovements = [
                'foreign_key' => 40, // 40% improvement for foreign keys
                'query_pattern' => 60, // 60% for query patterns (direct from slow queries)
                'search_column' => 30, // 30% for search columns
                'date_column' => 25, // 25% for date columns
                'status_column' => 15, // 15% for status columns
            ];

            foreach ($analysis['recommendations'] as $rec) {
                $improvement = $typeImprovements[$rec['type']] ?? 20;
                $tableEstimates['estimated_improvement'] += $improvement;
                
                // Track by type
                if (!isset($estimates['by_type'][$rec['type']])) {
                    $estimates['by_type'][$rec['type']] = 0;
                }
                $estimates['by_type'][$rec['type']]++;
            }

            // Average improvement per table
            if ($tableEstimates['recommendations'] > 0) {
                $tableEstimates['estimated_improvement'] = round($tableEstimates['estimated_improvement'] / $tableEstimates['recommendations'], 1);
            }

            $estimates['by_table'][] = $tableEstimates;
            $estimates['total_recommendations'] += $tableEstimates['recommendations'];
        }

        // Calculate overall estimated improvement
        if ($estimates['total_recommendations'] > 0) {
            $totalImprovement = 0;
            foreach ($estimates['by_table'] as $tableEst) {
                $totalImprovement += $tableEst['estimated_improvement'];
            }
            $estimates['estimated_improvement'] = round($totalImprovement / count($estimates['by_table']), 1);
        }

        return $estimates;
    }

    /**
     * Create indexes based on recommendations
     */
    public function createRecommendedIndexes(array $indexesToCreate): array
    {
        $results = [
            'successful' => [],
            'failed' => [],
            'total' => count($indexesToCreate),
        ];

        foreach ($indexesToCreate as $index) {
            try {
                DB::statement($index['sql']);
                
                $results['successful'][] = [
                    'table' => $index['table'],
                    'column' => $index['column'],
                    'type' => $index['type'],
                    'sql' => $index['sql'],
                ];

                Log::info("Created index on {$index['table']}.{$index['column']}", [
                    'type' => $index['type'],
                    'sql' => $index['sql'],
                ]);

            } catch (\Exception $e) {
                $results['failed'][] = [
                    'table' => $index['table'],
                    'column' => $index['column'],
                    'type' => $index['type'],
                    'sql' => $index['sql'],
                    'error' => $e->getMessage(),
                ];

                Log::error("Failed to create index on {$index['table']}.{$index['column']}", [
                    'error' => $e->getMessage(),
                    'sql' => $index['sql'],
                ]);
            }
        }

        // Clear cache since indexes have changed
        Cache::forget('database_index_recommendations');

        return $results;
    }

    /**
     * Get index usage statistics
     */
    public function getIndexUsageStatistics(): array
    {
        try {
            $usageStats = DB::select("
                SELECT 
                    OBJECT_SCHEMA as database_name,
                    OBJECT_NAME as table_name,
                    INDEX_NAME as index_name,
                    COUNT_FETCH as fetch_count,
                    COUNT_INSERT as insert_count,
                    COUNT_UPDATE as update_count,
                    COUNT_DELETE as delete_count
                FROM performance_schema.table_io_waits_summary_by_index_usage 
                WHERE OBJECT_SCHEMA = DATABASE()
                ORDER BY fetch_count DESC
            ");

            $unusedIndexes = array_filter($usageStats, function($stat) {
                return ($stat->fetch_count ?? 0) === 0 && 
                       ($stat->insert_count ?? 0) === 0 && 
                       ($stat->update_count ?? 0) === 0 && 
                       ($stat->delete_count ?? 0) === 0;
            });

            $totalIndexes = count($usageStats);
            $unusedCount = count($unusedIndexes);
            $usageRate = $totalIndexes > 0 ? round((($totalIndexes - $unusedCount) / $totalIndexes) * 100, 2) : 0;

            return [
                'total_indexes' => $totalIndexes,
                'unused_indexes' => $unusedCount,
                'usage_rate_percent' => $usageRate,
                'unused_indexes_list' => array_values($unusedIndexes),
                'most_used_indexes' => array_slice($usageStats, 0, 10),
                'generated_at' => Carbon::now()->toISOString(),
            ];
        } catch (\Exception $e) {
            Log::error('Failed to get index usage statistics', ['error' => $e->getMessage()]);
            return [
                'error' => $e->getMessage(),
                'total_indexes' => 0,
                'unused_indexes' => 0,
                'usage_rate_percent' => 0,
            ];
        }
    }

    /**
     * Generate comprehensive index report
     */
    public function generateIndexReport(): array
    {
        $recommendations = $this->analyzeAndRecommendIndexes();
        $creationSql = $this->generateIndexCreationSql($recommendations['recommendations']);
        $performanceEstimate = $this->estimatePerformanceImprovement($recommendations['recommendations']);
        $usageStats = $this->getIndexUsageStatistics();

        return [
            'report_generated_at' => Carbon::now()->toISOString(),
            'summary' => [
                'tables_analyzed' => $recommendations['analyzed_tables'],
                'recommendations_count' => $recommendations['recommendations_count'],
                'estimated_performance_improvement' => $performanceEstimate['estimated_improvement'] . '%',
                'index_usage_rate' => $usageStats['usage_rate_percent'] . '%',
                'unused_indexes' => $usageStats['unused_indexes'],
            ],
            'recommendations' => $recommendations,
            'creation_sql' => $creationSql,
            'performance_estimate' => $performanceEstimate,
            'index_usage' => $usageStats,
            'actions' => [
                'create_indexes' => $creationSql['total_statements'] > 0 ? 
                    "Run " . $creationSql['total_statements'] . " SQL statements to create recommended indexes" : 
                    "No index creation needed",
                'remove_unused' => $usageStats['unused_indexes'] > 0 ? 
                    "Consider removing " . $usageStats['unused_indexes'] . " unused indexes" : 
                    "No unused indexes found",
                'monitor_performance' => "Monitor query performance after implementing changes",
            ],
        ];
    }

    /**
     * Update index recommendation rules
     */
    public function updateIndexRules(array $newRules): bool
    {
        try {
            foreach ($newRules as $key => $value) {
                if (array_key_exists($key, $this->indexRules)) {
                    $this->indexRules[$key] = (bool) $value;
                }
            }
            
            Cache::put('database_indexing_rules', $this->indexRules, 86400);
            
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to update index rules', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Get current index rules
     */
    public function getIndexRules(): array
    {
        return $this->indexRules;
    }
}