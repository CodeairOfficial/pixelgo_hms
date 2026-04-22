<?php

namespace Tests\Unit\Services;

use App\Services\DatabaseOptimizationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class DatabaseOptimizationServiceTest extends TestCase
{
    private DatabaseOptimizationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new DatabaseOptimizationService();
    }

    public function test_detect_slow_queries_returns_empty_array_when_no_slow_queries(): void
    {
        DB::shouldReceive('select')
            ->once()
            ->with('SHOW PROCESSLIST')
            ->andReturn([
                (object) ['Id' => 1, 'Time' => 5, 'Info' => 'SELECT * FROM users'],
                (object) ['Id' => 2, 'Time' => 10, 'Info' => 'SELECT * FROM bookings'],
            ]);
        
        $result = $this->service->detectSlowQueries();
        
        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }

    public function test_detect_slow_queries_returns_slow_queries(): void
    {
        DB::shouldReceive('select')
            ->once()
            ->with('SHOW PROCESSLIST')
            ->andReturn([
                (object) ['Id' => 1, 'Time' => 50, 'Info' => 'SELECT * FROM users WHERE email = "test@example.com"'],
                (object) ['Id' => 2, 'Time' => 150, 'Info' => 'SELECT * FROM bookings JOIN rooms ON bookings.room_id = rooms.id'],
                (object) ['Id' => 3, 'Time' => 5, 'Info' => 'SELECT * FROM hotels'],
            ]);
        
        $result = $this->service->detectSlowQueries();
        
        $this->assertCount(2, $result);
        $this->assertEquals(150, $result[0]['execution_time']);
        $this->assertStringContainsString('bookings JOIN rooms', $result[0]['query']);
    }

    public function test_get_optimization_suggestions_returns_suggestions(): void
    {
        $slowQueries = [
            [
                'query' => 'SELECT * FROM users WHERE email = "test@example.com"',
                'execution_time' => 120,
            ],
            [
                'query' => 'SELECT * FROM bookings WHERE status = "pending" AND check_in > "2026-01-01"',
                'execution_time' => 200,
            ],
        ];
        
        $result = $this->service->getOptimizationSuggestions($slowQueries);
        
        $this->assertIsArray($result);
        $this->assertNotEmpty($result);
        
        foreach ($result as $suggestion) {
            $this->assertArrayHasKey('query', $suggestion);
            $this->assertArrayHasKey('suggestion', $suggestion);
            $this->assertArrayHasKey('priority', $suggestion);
            $this->assertContains($suggestion['priority'], ['high', 'medium', 'low']);
        }
    }

    public function test_get_performance_metrics_returns_cached_metrics(): void
    {
        $expectedMetrics = [
            'total_queries' => 1500,
            'slow_queries' => 15,
            'avg_query_time' => 45.2,
            'cache_hit_rate' => 0.85,
        ];
        
        Cache::shouldReceive('remember')
            ->once()
            ->with('database_performance_metrics', 300, \Closure::class)
            ->andReturn($expectedMetrics);
        
        $result = $this->service->getPerformanceMetrics();
        
        $this->assertEquals($expectedMetrics, $result);
    }

    public function test_analyze_table_performance_returns_table_stats(): void
    {
        $tableName = 'bookings';
        
        DB::shouldReceive('select')
            ->once()
            ->with("SHOW TABLE STATUS LIKE '{$tableName}'")
            ->andReturn([
                (object) [
                    'Name' => 'bookings',
                    'Rows' => 10000,
                    'Data_length' => 10485760,
                    'Index_length' => 5242880,
                    'Data_free' => 1048576,
                ]
            ]);
        
        DB::shouldReceive('select')
            ->once()
            ->with("SHOW INDEX FROM {$tableName}")
            ->andReturn([
                (object) [
                    'Key_name' => 'PRIMARY',
                    'Column_name' => 'id',
                    'Non_unique' => 0,
                ],
                (object) [
                    'Key_name' => 'bookings_user_status_index',
                    'Column_name' => 'user_id',
                    'Non_unique' => 1,
                ],
            ]);
        
        $result = $this->service->analyzeTablePerformance($tableName);
        
        $this->assertIsArray($result);
        $this->assertEquals('bookings', $result['table_name']);
        $this->assertEquals(10000, $result['row_count']);
        $this->assertEquals(2, $result['index_count']);
        $this->assertGreaterThan(0, $result['data_size_mb']);
    }

    public function test_suggest_indexes_returns_index_suggestions(): void
    {
        $query = 'SELECT * FROM bookings WHERE user_id = 123 AND status = "confirmed" AND check_in > "2026-01-01"';
        
        $result = $this->service->suggestIndexes($query);
        
        $this->assertIsArray($result);
        $this->assertNotEmpty($result);
        $this->assertArrayHasKey('columns', $result);
        $this->assertArrayHasKey('reason', $result);
        $this->assertArrayHasKey('estimated_improvement', $result);
        
        $this->assertContains('user_id', $result['columns']);
        $this->assertContains('status', $result['columns']);
        $this->assertContains('check_in', $result['columns']);
    }

    public function test_get_query_execution_plan_returns_explain_results(): void
    {
        $query = 'SELECT * FROM users WHERE email = ?';
        
        DB::shouldReceive('select')
            ->once()
            ->with('EXPLAIN ' . $query, ['test@example.com'])
            ->andReturn([
                (object) [
                    'id' => 1,
                    'select_type' => 'SIMPLE',
                    'table' => 'users',
                    'type' => 'ref',
                    'possible_keys' => 'users_email_index',
                    'key' => 'users_email_index',
                    'key_len' => '767',
                    'ref' => 'const',
                    'rows' => 1,
                    'Extra' => 'Using where',
                ]
            ]);
        
        $result = $this->service->getQueryExecutionPlan($query, ['test@example.com']);
        
        $this->assertIsArray($result);
        $this->assertNotEmpty($result);
        $this->assertEquals('users', $result[0]['table']);
        $this->assertEquals('ref', $result[0]['type']);
    }

    public function test_clear_performance_cache_clears_cache(): void
    {
        Cache::shouldReceive('forget')
            ->once()
            ->with('database_performance_metrics');
        
        Cache::shouldReceive('forget')
            ->once()
            ->with('slow_queries_detected');
        
        $this->service->clearPerformanceCache();
    }
}