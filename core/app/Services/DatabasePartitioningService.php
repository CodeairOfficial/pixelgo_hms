<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class DatabasePartitioningService
{
    /**
     * List of tables that should be partitioned
     */
    protected $partitionableTables = [
        'bookings' => [
            'strategy' => 'range',
            'column' => 'created_at',
            'interval' => 'monthly',
            'retention' => 24, // months
        ],
        'booking_action_history' => [
            'strategy' => 'range',
            'column' => 'created_at',
            'interval' => 'monthly',
            'retention' => 12,
        ],
        'payment_logs' => [
            'strategy' => 'range',
            'column' => 'created_at',
            'interval' => 'monthly',
            'retention' => 12,
        ],
        'webhook_event_logs' => [
            'strategy' => 'range',
            'column' => 'created_at',
            'interval' => 'monthly',
            'retention' => 6,
        ],
        'system_logs' => [
            'strategy' => 'range',
            'column' => 'created_at',
            'interval' => 'monthly',
            'retention' => 3,
        ],
        'notification_logs' => [
            'strategy' => 'range',
            'column' => 'created_at',
            'interval' => 'monthly',
            'retention' => 6,
        ],
    ];

    /**
     * Check if a table should be partitioned
     */
    public function shouldPartitionTable(string $tableName): bool
    {
        if (!isset($this->partitionableTables[$tableName])) {
            return false;
        }

        // Check if table exists and has enough rows
        if (!Schema::hasTable($tableName)) {
            return false;
        }

        $rowCount = DB::table($tableName)->count();
        
        // Only partition tables with significant data
        return $rowCount > 100000; // 100k rows threshold
    }

    /**
     * Get partition strategy for a table
     */
    public function getPartitionStrategy(string $tableName): ?array
    {
        return $this->partitionableTables[$tableName] ?? null;
    }

    /**
     * Create partitions for a table
     */
    public function createPartitions(string $tableName): array
    {
        $strategy = $this->getPartitionStrategy($tableName);
        
        if (!$strategy) {
            return ['error' => 'No partition strategy defined for table'];
        }

        if (!$this->shouldPartitionTable($tableName)) {
            return ['info' => 'Table does not meet partitioning criteria'];
        }

        try {
            switch ($strategy['strategy']) {
                case 'range':
                    return $this->createRangePartitions($tableName, $strategy);
                    
                case 'list':
                    return $this->createListPartitions($tableName, $strategy);
                    
                case 'hash':
                    return $this->createHashPartitions($tableName, $strategy);
                    
                default:
                    return ['error' => 'Unknown partition strategy'];
            }
        } catch (\Exception $e) {
            Log::error("Failed to create partitions for {$tableName}: " . $e->getMessage());
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Create range partitions (for time-based data)
     */
    private function createRangePartitions(string $tableName, array $strategy): array
    {
        $column = $strategy['column'];
        $interval = $strategy['interval'];
        $retention = $strategy['retention'];
        
        // Get min and max dates from table
        $dateRange = DB::table($tableName)
            ->selectRaw("MIN({$column}) as min_date, MAX({$column}) as max_date")
            ->first();
            
        if (!$dateRange->min_date || !$dateRange->max_date) {
            return ['info' => 'No data to partition'];
        }
        
        $startDate = Carbon::parse($dateRange->min_date);
        $endDate = Carbon::parse($dateRange->max_date);
        $now = Carbon::now();
        
        $partitions = [];
        $current = $startDate->copy();
        
        // Create partitions based on interval
        while ($current <= $endDate) {
            $partitionName = $this->getPartitionName($tableName, $current, $interval);
            $partitionStart = $current->copy();
            
            switch ($interval) {
                case 'daily':
                    $partitionEnd = $current->copy()->addDay();
                    $current->addDay();
                    break;
                    
                case 'weekly':
                    $partitionEnd = $current->copy()->addWeek();
                    $current->addWeek();
                    break;
                    
                case 'monthly':
                    $partitionEnd = $current->copy()->addMonth();
                    $current->addMonth();
                    break;
                    
                case 'yearly':
                    $partitionEnd = $current->copy()->addYear();
                    $current->addYear();
                    break;
                    
                default:
                    $partitionEnd = $current->copy()->addMonth();
                    $current->addMonth();
            }
            
            // Skip future partitions
            if ($partitionStart > $now) {
                break;
            }
            
            // Create partition SQL
            $sql = "ALTER TABLE {$tableName} PARTITION BY RANGE (UNIX_TIMESTAMP({$column})) (
                PARTITION {$partitionName} VALUES LESS THAN (UNIX_TIMESTAMP('{$partitionEnd->toDateTimeString()}'))
            )";
            
            try {
                DB::statement($sql);
                $partitions[] = [
                    'name' => $partitionName,
                    'start' => $partitionStart->toDateString(),
                    'end' => $partitionEnd->toDateString(),
                    'status' => 'created',
                ];
            } catch (\Exception $e) {
                $partitions[] = [
                    'name' => $partitionName,
                    'start' => $partitionStart->toDateString(),
                    'end' => $partitionEnd->toDateString(),
                    'status' => 'failed',
                    'error' => $e->getMessage(),
                ];
            }
        }
        
        // Drop old partitions beyond retention period
        $this->dropOldPartitions($tableName, $retention, $interval);
        
        return [
            'table' => $tableName,
            'strategy' => 'range',
            'interval' => $interval,
            'partitions_created' => count(array_filter($partitions, fn($p) => $p['status'] === 'created')),
            'partitions_failed' => count(array_filter($partitions, fn($p) => $p['status'] === 'failed')),
            'details' => $partitions,
        ];
    }

    /**
     * Get partition name
     */
    private function getPartitionName(string $tableName, Carbon $date, string $interval): string
    {
        $prefix = "p_{$tableName}_";
        
        switch ($interval) {
            case 'daily':
                return $prefix . $date->format('Y_m_d');
                
            case 'weekly':
                return $prefix . $date->format('Y_W');
                
            case 'monthly':
                return $prefix . $date->format('Y_m');
                
            case 'yearly':
                return $prefix . $date->format('Y');
                
            default:
                return $prefix . $date->format('Y_m');
        }
    }

    /**
     * Drop old partitions beyond retention period
     */
    private function dropOldPartitions(string $tableName, int $retentionMonths, string $interval): void
    {
        $cutoffDate = Carbon::now()->subMonths($retentionMonths);
        
        // Get existing partitions
        $partitions = DB::select("
            SELECT PARTITION_NAME, PARTITION_DESCRIPTION
            FROM INFORMATION_SCHEMA.PARTITIONS
            WHERE TABLE_NAME = '{$tableName}'
            AND PARTITION_NAME IS NOT NULL
        ");
        
        foreach ($partitions as $partition) {
            // Extract date from partition name
            $partitionDate = $this->extractDateFromPartitionName($partition->PARTITION_NAME, $interval);
            
            if ($partitionDate && $partitionDate < $cutoffDate) {
                try {
                    DB::statement("ALTER TABLE {$tableName} DROP PARTITION {$partition->PARTITION_NAME}");
                    Log::info("Dropped old partition: {$partition->PARTITION_NAME} from {$tableName}");
                } catch (\Exception $e) {
                    Log::error("Failed to drop partition {$partition->PARTITION_NAME}: " . $e->getMessage());
                }
            }
        }
    }

    /**
     * Extract date from partition name
     */
    private function extractDateFromPartitionName(string $partitionName, string $interval): ?Carbon
    {
        $parts = explode('_', $partitionName);
        
        try {
            switch ($interval) {
                case 'daily':
                    if (count($parts) >= 4) {
                        $year = $parts[count($parts) - 3];
                        $month = $parts[count($parts) - 2];
                        $day = $parts[count($parts) - 1];
                        return Carbon::create($year, $month, $day);
                    }
                    break;
                    
                case 'monthly':
                    if (count($parts) >= 3) {
                        $year = $parts[count($parts) - 2];
                        $month = $parts[count($parts) - 1];
                        return Carbon::create($year, $month, 1);
                    }
                    break;
                    
                case 'yearly':
                    if (count($parts) >= 2) {
                        $year = $parts[count($parts) - 1];
                        return Carbon::create($year, 1, 1);
                    }
                    break;
            }
        } catch (\Exception $e) {
            return null;
        }
        
        return null;
    }

    /**
     * Create list partitions (for categorical data)
     */
    private function createListPartitions(string $tableName, array $strategy): array
    {
        // List partitioning is useful for columns with discrete values
        // For example: partitioning by hotel_id, status, etc.
        
        $column = $strategy['column'];
        $values = $strategy['values'] ?? [];
        
        if (empty($values)) {
            // Auto-detect distinct values
            $values = DB::table($tableName)
                ->select($column)
                ->distinct()
                ->pluck($column)
                ->toArray();
        }
        
        $partitions = [];
        $partitionSql = [];
        
        foreach ($values as $value) {
            $partitionName = "p_{$tableName}_" . strtolower(str_replace(' ', '_', $value));
            $partitionSql[] = "PARTITION {$partitionName} VALUES IN ('{$value}')";
            
            $partitions[] = [
                'name' => $partitionName,
                'value' => $value,
            ];
        }
        
        // Add default partition for future values
        $partitionSql[] = "PARTITION p_{$tableName}_default VALUES IN (NULL)";
        
        $sql = "ALTER TABLE {$tableName} PARTITION BY LIST COLUMNS({$column}) (" . implode(', ', $partitionSql) . ")";
        
        try {
            DB::statement($sql);
            return [
                'table' => $tableName,
                'strategy' => 'list',
                'partitions_created' => count($partitions) + 1, // +1 for default
                'details' => $partitions,
            ];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Create hash partitions (for distributing data evenly)
     */
    private function createHashPartitions(string $tableName, array $strategy): array
    {
        $column = $strategy['column'];
        $partitionsCount = $strategy['partitions'] ?? 8;
        
        $sql = "ALTER TABLE {$tableName} PARTITION BY HASH({$column}) PARTITIONS {$partitionsCount}";
        
        try {
            DB::statement($sql);
            
            $partitions = [];
            for ($i = 0; $i < $partitionsCount; $i++) {
                $partitions[] = [
                    'name' => "p{$i}",
                    'number' => $i,
                ];
            }
            
            return [
                'table' => $tableName,
                'strategy' => 'hash',
                'partitions_created' => $partitionsCount,
                'details' => $partitions,
            ];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Get partition information for a table
     */
    public function getPartitionInfo(string $tableName): array
    {
        try {
            $partitions = DB::select("
                SELECT 
                    PARTITION_NAME,
                    PARTITION_ORDINAL_POSITION,
                    PARTITION_METHOD,
                    PARTITION_EXPRESSION,
                    PARTITION_DESCRIPTION,
                    TABLE_ROWS,
                    AVG_ROW_LENGTH,
                    DATA_LENGTH,
                    INDEX_LENGTH,
                    CREATE_TIME
                FROM INFORMATION_SCHEMA.PARTITIONS
                WHERE TABLE_NAME = '{$tableName}'
                AND PARTITION_NAME IS NOT NULL
                ORDER BY PARTITION_ORDINAL_POSITION
            ");
            
            $tableInfo = DB::select("
                SELECT 
                    TABLE_ROWS as total_rows,
                    AVG_ROW_LENGTH,
                    DATA_LENGTH,
                    INDEX_LENGTH,
                    DATA_FREE
                FROM INFORMATION_SCHEMA.TABLES
                WHERE TABLE_NAME = '{$tableName}'
            ")[0] ?? null;
            
            return [
                'table' => $tableName,
                'total_rows' => $tableInfo->total_rows ?? 0,
                'data_size' => $tableInfo->DATA_LENGTH ?? 0,
                'index_size' => $tableInfo->INDEX_LENGTH ?? 0,
                'partitions' => $partitions,
            ];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Reorganize partitions (merge, split, or rebuild)
     */
    public function reorganizePartitions(string $tableName, array $operations): array
    {
        $results = [];
        
        foreach ($operations as $operation) {
            try {
                switch ($operation['type']) {
                    case 'merge':
                        $sql = "ALTER TABLE {$tableName} REORGANIZE PARTITION {$operation['from']} INTO (
                            PARTITION {$operation['to']} VALUES LESS THAN ({$operation['value']})
                        )";
                        break;
                        
                    case 'split':
                        $sql = "ALTER TABLE {$tableName} REORGANIZE PARTITION {$operation['partition']} INTO (
                            PARTITION {$operation['new1']} VALUES LESS THAN ({$operation['split_value']}),
                            PARTITION {$operation['new2']} VALUES LESS THAN ({$operation['max_value']})
                        )";
                        break;
                        
                    case 'rebuild':
                        $sql = "ALTER TABLE {$tableName} REBUILD PARTITION {$operation['partition']}";
                        break;
                        
                    case 'optimize':
                        $sql = "ALTER TABLE {$tableName} OPTIMIZE PARTITION {$operation['partition']}";
                        break;
                        
                    default:
                        continue 2;
                }
                
                DB::statement($sql);
                $results[] = [
                    'operation' => $operation['type'],
                    'status' => 'success',
                ];
                
            } catch (\Exception $e) {
                $results[] = [
                    'operation' => $operation['type'],
                    'status' => 'failed',
                    'error' => $e->getMessage(),
                ];
            }
        }
        
        return $results;
    }

    /**
     * Analyze partition performance
     */
    public function analyzePartitionPerformance(string $tableName): array
    {
        $info = $this->getPartitionInfo($tableName);
        
        if (isset($info['error'])) {
            return $info;
        }
        
        $analysis = [
            'table' => $tableName,
            'total_partitions' => count($info['partitions']),
            'average_partition_size' => 0,
            'largest_partition' => null,
            'smallest_partition' => null,
            'recommendations' => [],
        ];
        
        $totalRows = 0;
        $maxRows = 0;
        $minRows = PHP_INT_MAX;
        
        foreach ($info['partitions'] as $partition) {
            $rows = $partition->TABLE_ROWS;
            $totalRows += $rows;
            
            if ($rows > $maxRows) {
                $maxRows = $rows;
                $analysis['largest_partition'] = [
                    'name' => $partition->PARTITION_NAME,
                    'rows' => $rows,
                    'size' => $partition->DATA_LENGTH,
                ];
            }
            
            if ($rows < $minRows) {
                $minRows = $rows;
                $analysis['smallest_partition'] = [
                    'name' => $partition->PARTITION_NAME,
                    'rows' => $rows,
                    'size' => $partition->DATA_LENGTH,
                ];
            }
        }
        
        if (count($info['partitions']) > 0) {
            $analysis['average_partition_size'] = $totalRows / count($info['partitions']);
        }
        
        // Generate recommendations
        if ($analysis['average_partition_size'] > 1000000) {
            $analysis['recommendations'][] = 'Consider smaller partition intervals (e.g., weekly instead of monthly)';
        }
        
        if ($maxRows > $analysis['average_partition_size'] * 2) {
            $analysis['recommendations'][] = 'Partition sizes are uneven, consider rebalancing';
        }
        
        if (count($info['partitions']) > 50) {
            $analysis['recommendations'][] = 'Too many partitions, consider merging older partitions';
        }
        
        return $analysis;
    }
}