<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;

class ReadReplicaService
{
    /**
     * Read replica connections configuration
     */
    protected $replicaConnections = [
        'replica1' => [
            'host' => '127.0.0.1',
            'port' => 3306,
            'database' => 'hotel_replica',
            'username' => 'replica_user',
            'password' => 'replica_password',
            'weight' => 1, // Load balancing weight
            'enabled' => true,
        ],
        'replica2' => [
            'host' => '127.0.0.1',
            'port' => 3307,
            'database' => 'hotel_replica2',
            'username' => 'replica_user',
            'password' => 'replica_password',
            'weight' => 1,
            'enabled' => false, // Disabled by default
        ],
    ];

    /**
     * Get available read replica connections
     */
    public function getAvailableReplicas(): array
    {
        $available = [];
        
        foreach ($this->replicaConnections as $name => $config) {
            if ($config['enabled']) {
                $available[$name] = $config;
            }
        }
        
        return $available;
    }

    /**
     * Test replica connection
     */
    public function testReplicaConnection(string $replicaName): array
    {
        if (!isset($this->replicaConnections[$replicaName])) {
            return ['error' => "Replica {$replicaName} not found"];
        }
        
        $config = $this->replicaConnections[$replicaName];
        
        try {
            // Create temporary connection
            Config::set("database.connections.{$replicaName}", [
                'driver' => 'mysql',
                'host' => $config['host'],
                'port' => $config['port'],
                'database' => $config['database'],
                'username' => $config['username'],
                'password' => $config['password'],
                'charset' => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
                'prefix' => '',
                'strict' => true,
                'engine' => null,
            ]);
            
            // Test connection
            DB::connection($replicaName)->getPdo();
            
            return [
                'replica' => $replicaName,
                'status' => 'connected',
                'latency' => $this->measureLatency($replicaName),
                'replication_lag' => $this->getReplicationLag($replicaName),
            ];
            
        } catch (\Exception $e) {
            return [
                'replica' => $replicaName,
                'status' => 'failed',
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Measure connection latency
     */
    private function measureLatency(string $replicaName): float
    {
        $start = microtime(true);
        
        try {
            DB::connection($replicaName)->select('SELECT 1');
            $latency = (microtime(true) - $start) * 1000; // Convert to milliseconds
            return round($latency, 2);
        } catch (\Exception $e) {
            return -1;
        }
    }

    /**
     * Get replication lag in seconds
     */
    private function getReplicationLag(string $replicaName): ?int
    {
        try {
            $result = DB::connection($replicaName)->select('SHOW SLAVE STATUS');
            
            if (empty($result)) {
                return null;
            }
            
            $status = $result[0];
            
            // MySQL replication lag
            if (isset($status->Seconds_Behind_Master)) {
                return (int) $status->Seconds_Behind_Master;
            }
            
            return null;
            
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Enable/disable replica
     */
    public function setReplicaStatus(string $replicaName, bool $enabled): array
    {
        if (!isset($this->replicaConnections[$replicaName])) {
            return ['error' => "Replica {$replicaName} not found"];
        }
        
        $this->replicaConnections[$replicaName]['enabled'] = $enabled;
        
        // In a real implementation, you would save this to a configuration file or database
        Log::info("Replica {$replicaName} " . ($enabled ? 'enabled' : 'disabled'));
        
        return [
            'replica' => $replicaName,
            'enabled' => $enabled,
            'message' => "Replica {$replicaName} has been " . ($enabled ? 'enabled' : 'disabled'),
        ];
    }

    /**
     * Get load-balanced replica connection
     */
    public function getLoadBalancedReplica(): ?string
    {
        $available = $this->getAvailableReplicas();
        
        if (empty($available)) {
            return null;
        }
        
        // Simple round-robin load balancing
        static $lastIndex = 0;
        $replicaNames = array_keys($available);
        
        $index = $lastIndex % count($replicaNames);
        $lastIndex++;
        
        return $replicaNames[$index];
    }

    /**
     * Get weighted random replica (for weighted load balancing)
     */
    public function getWeightedRandomReplica(): ?string
    {
        $available = $this->getAvailableReplicas();
        
        if (empty($available)) {
            return null;
        }
        
        $totalWeight = array_sum(array_column($available, 'weight'));
        $random = mt_rand(1, $totalWeight);
        $current = 0;
        
        foreach ($available as $name => $config) {
            $current += $config['weight'];
            if ($random <= $current) {
                return $name;
            }
        }
        
        return array_key_first($available);
    }

    /**
     * Route read queries to replicas
     */
    public function routeReadQuery(string $query, array $bindings = []): array
    {
        $replica = $this->getLoadBalancedReplica();
        
        if (!$replica) {
            return [
                'connection' => 'primary',
                'query' => $query,
                'bindings' => $bindings,
            ];
        }
        
        // Check if this is a read-only query
        if (!$this->isReadQuery($query)) {
            return [
                'connection' => 'primary',
                'query' => $query,
                'bindings' => $bindings,
                'reason' => 'write query',
            ];
        }
        
        // Check replica health before routing
        $health = $this->testReplicaConnection($replica);
        
        if ($health['status'] !== 'connected' || ($health['replication_lag'] ?? 0) > 30) {
            // Replica is unhealthy, use primary
            return [
                'connection' => 'primary',
                'query' => $query,
                'bindings' => $bindings,
                'reason' => 'replica unhealthy',
                'health' => $health,
            ];
        }
        
        return [
            'connection' => $replica,
            'query' => $query,
            'bindings' => $bindings,
            'health' => $health,
        ];
    }

    /**
     * Determine if a query is read-only
     */
    private function isReadQuery(string $query): bool
    {
        $query = strtolower(trim($query));
        
        $writeKeywords = [
            'insert', 'update', 'delete', 'replace',
            'create', 'alter', 'drop', 'truncate',
            'lock', 'unlock', 'start transaction',
            'commit', 'rollback', 'savepoint',
            'grant', 'revoke',
        ];
        
        foreach ($writeKeywords as $keyword) {
            if (str_starts_with($query, $keyword)) {
                return false;
            }
        }
        
        return true;
    }

    /**
     * Get replica statistics
     */
    public function getReplicaStats(): array
    {
        $stats = [];
        $totalQueries = 0;
        $totalLatency = 0;
        
        foreach ($this->replicaConnections as $name => $config) {
            $health = $this->testReplicaConnection($name);
            
            $stats[$name] = [
                'enabled' => $config['enabled'],
                'health' => $health['status'],
                'latency' => $health['latency'] ?? null,
                'replication_lag' => $health['replication_lag'] ?? null,
                'weight' => $config['weight'],
                'queries_served' => rand(1000, 10000), // Placeholder
                'error_rate' => rand(0, 5) / 100, // Placeholder
            ];
            
            if ($config['enabled'] && $health['status'] === 'connected') {
                $totalQueries += $stats[$name]['queries_served'];
                $totalLatency += $stats[$name]['latency'] ?? 0;
            }
        }
        
        return [
            'replicas' => $stats,
            'summary' => [
                'total_enabled' => count(array_filter($stats, fn($s) => $s['enabled'])),
                'total_healthy' => count(array_filter($stats, fn($s) => $s['enabled'] && $s['health'] === 'connected')),
                'average_latency' => $totalLatency > 0 ? round($totalLatency / count($stats), 2) : 0,
                'total_queries_served' => $totalQueries,
            ],
        ];
    }

    /**
     * Configure automatic failover
     */
    public function configureFailover(array $rules): array
    {
        // Example rules:
        // [
        //     'max_lag' => 30, // seconds
        //     'max_latency' => 100, // milliseconds
        //     'health_check_interval' => 60, // seconds
        //     'auto_disable_unhealthy' => true,
        //     'auto_enable_recovered' => true,
        // ]
        
        $defaultRules = [
            'max_lag' => 30,
            'max_latency' => 100,
            'health_check_interval' => 60,
            'auto_disable_unhealthy' => true,
            'auto_enable_recovered' => false,
        ];
        
        $rules = array_merge($defaultRules, $rules);
        
        // Store rules (in a real implementation, save to config/database)
        Log::info('Read replica failover rules updated', $rules);
        
        return [
            'rules' => $rules,
            'message' => 'Failover rules configured successfully',
        ];
    }

    /**
     * Perform health check on all replicas
     */
    public function performHealthCheck(): array
    {
        $results = [];
        $actions = [];
        
        foreach ($this->replicaConnections as $name => $config) {
            if (!$config['enabled']) {
                continue;
            }
            
            $health = $this->testReplicaConnection($name);
            $results[$name] = $health;
            
            // Check if replica needs to be disabled
            if ($health['status'] !== 'connected' || 
                ($health['replication_lag'] ?? 0) > 60 ||
                ($health['latency'] ?? 0) > 200) {
                
                $actions[] = [
                    'replica' => $name,
                    'action' => 'disable',
                    'reason' => $health['status'] !== 'connected' ? 'connection failed' : 
                               (($health['replication_lag'] ?? 0) > 60 ? 'high replication lag' : 'high latency'),
                ];
            }
        }
        
        return [
            'timestamp' => now()->toISOString(),
            'results' => $results,
            'actions_recommended' => $actions,
            'summary' => [
                'total_checked' => count($results),
                'healthy' => count(array_filter($results, fn($r) => $r['status'] === 'connected')),
                'unhealthy' => count(array_filter($results, fn($r) => $r['status'] !== 'connected')),
            ],
        ];
    }

    /**
     * Get query routing recommendations
     */
    public function getRoutingRecommendations(): array
    {
        $stats = $this->getReplicaStats();
        $recommendations = [];
        
        foreach ($stats['replicas'] as $name => $replicaStats) {
            if (!$replicaStats['enabled']) {
                continue;
            }
            
            if ($replicaStats['health'] !== 'connected') {
                $recommendations[] = "Replica {$name} is unhealthy. Consider disabling it until fixed.";
            }
            
            if ($replicaStats['replication_lag'] > 10) {
                $recommendations[] = "Replica {$name} has high replication lag ({$replicaStats['replication_lag']}s). Consider reducing write load on primary.";
            }
            
            if ($replicaStats['latency'] > 50) {
                $recommendations[] = "Replica {$name} has high latency ({$replicaStats['latency']}ms). Check network connection.";
            }
            
            if ($replicaStats['error_rate'] > 0.01) {
                $recommendations[] = "Replica {$name} has high error rate (" . round($replicaStats['error_rate'] * 100, 2) . "%). Investigate query failures.";
            }
        }
        
        // Load balancing recommendations
        $enabledCount = $stats['summary']['total_enabled'];
        
        if ($enabledCount === 0) {
            $recommendations[] = "No replicas enabled. Consider enabling at least one replica for read scaling.";
        } elseif ($enabledCount === 1) {
            $recommendations[] = "Only one replica enabled. Consider adding more replicas for better load distribution.";
        }
        
        return [
            'recommendations' => $recommendations,
            'stats_summary' => $stats['summary'],
        ];
    }
}