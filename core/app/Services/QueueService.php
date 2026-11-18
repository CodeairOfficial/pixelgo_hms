<?php

namespace App\Services;

use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Jobs\ProcessWebhookDelivery;
use App\Jobs\GenerateReport;
use App\Jobs\SendNotification;
use App\Jobs\ProcessRecommendation;
use App\Jobs\SyncExternalData;
use App\Jobs\CleanupOldData;
use Illuminate\Contracts\Queue\ShouldQueue;

class QueueService
{
    /**
     * Dispatch a webhook delivery job
     */
    public function dispatchWebhookDelivery(int $webhookId, array $payload, string $eventType): void
    {
        ProcessWebhookDelivery::dispatch($webhookId, $payload, $eventType)
            ->onQueue('webhooks')
            ->delay(now()->addSeconds(5));
    }

    /**
     * Dispatch a report generation job
     */
    public function dispatchReportGeneration(int $userId, string $reportType, array $parameters, ?string $format = 'pdf'): void
    {
        GenerateReport::dispatch($userId, $reportType, $parameters, $format)
            ->onQueue('reports')
            ->delay(now()->addSeconds(10));
    }

    /**
     * Dispatch a notification job
     */
    public function dispatchNotification(int $userId, string $type, array $data, ?string $channel = 'all'): void
    {
        SendNotification::dispatch($userId, $type, $data, $channel)
            ->onQueue('notifications');
    }

    /**
     * Dispatch a recommendation processing job
     */
    public function dispatchRecommendationProcessing(int $userId, string $context, array $data): void
    {
        ProcessRecommendation::dispatch($userId, $context, $data)
            ->onQueue('recommendations');
    }

    /**
     * Dispatch external data synchronization job
     */
    public function dispatchExternalDataSync(string $service, array $parameters): void
    {
        SyncExternalData::dispatch($service, $parameters)
            ->onQueue('sync')
            ->delay(now()->addMinutes(5));
    }

    /**
     * Dispatch data cleanup job
     */
    public function dispatchDataCleanup(string $type, array $criteria): void
    {
        CleanupOldData::dispatch($type, $criteria)
            ->onQueue('cleanup')
            ->delay(now()->addHours(1));
    }

    /**
     * Get queue statistics
     */
    public function getQueueStats(): array
    {
        $queues = ['default', 'webhooks', 'reports', 'notifications', 'recommendations', 'sync', 'cleanup'];
        $stats = [];

        foreach ($queues as $queue) {
            $stats[$queue] = [
                'size' => Queue::size($queue),
                'failed' => $this->getFailedJobsCount($queue),
                'processed_today' => $this->getProcessedTodayCount($queue),
            ];
        }

        return [
            'queues' => $stats,
            'total_jobs' => array_sum(array_column($stats, 'size')),
            'total_failed' => array_sum(array_column($stats, 'failed')),
            'worker_status' => $this->getWorkerStatus(),
        ];
    }

    /**
     * Get failed jobs count for a queue from the real failed_jobs table.
     * Returns 0 when the table does not exist (e.g. sync driver).
     */
    private function getFailedJobsCount(string $queue): int
    {
        if (!Schema::hasTable('failed_jobs')) {
            return 0;
        }
        return (int) DB::table('failed_jobs')->where('queue', $queue)->count();
    }

    /**
     * Get processed jobs count for today. No job-history table exists
     * in this app, so there is nothing real to count: null means
     * "not tracked", never an invented number.
     */
    private function getProcessedTodayCount(string $queue): ?int
    {
        return null;
    }

    /**
     * Get worker status. With the sync driver jobs run inline and
     * there is no worker; with any other driver a worker process
     * cannot be detected from here, so that is reported as unknown.
     */
    private function getWorkerStatus(): string
    {
        return config('queue.default') === 'sync' ? 'sync' : 'unknown';
    }

    /**
     * Retry failed jobs for real via queue:retry. Returns the uuids
     * actually retried; empty when there is no failed_jobs table.
     */
    public function retryFailedJobs(?string $queue = null, ?int $jobId = null): array
    {
        $retried = [];

        if (!Schema::hasTable('failed_jobs')) {
            return [
                'retried_jobs' => $retried,
                'count' => 0,
                'message' => 'No failed_jobs table exists for the configured queue driver.',
            ];
        }

        $query = DB::table('failed_jobs');
        if ($jobId) {
            $query->where('id', $jobId);
        } elseif ($queue) {
            $query->where('queue', $queue);
        }
        $uuids = $query->pluck('uuid')->all();

        foreach ($uuids as $uuid) {
            Artisan::call('queue:retry', ['id' => $uuid]);
            $retried[] = $uuid;
        }

        return [
            'retried_jobs' => $retried,
            'count' => count($retried),
            'message' => 'Failed jobs have been queued for retry',
        ];
    }

    /**
     * Clear a queue for real when the jobs table exists; otherwise
     * report honestly that there is nothing to clear.
     */
    public function clearQueue(string $queue): array
    {
        if (!Schema::hasTable('jobs')) {
            return [
                'queue' => $queue,
                'cleared' => false,
                'cleared_count' => 0,
                'message' => "Queue '{$queue}' has no jobs table for the configured driver; nothing to clear.",
            ];
        }

        $cleared = DB::table('jobs')->where('queue', $queue)->delete();

        return [
            'queue' => $queue,
            'cleared' => true,
            'cleared_count' => $cleared,
            'message' => "Queue '{$queue}' has been cleared",
        ];
    }

    /**
     * Monitor queue health
     */
    public function monitorHealth(): array
    {
        $stats = $this->getQueueStats();
        
        $issues = [];
        
        // Check for queue backlog
        foreach ($stats['queues'] as $queue => $queueStats) {
            if ($queueStats['size'] > 100) {
                $issues[] = "Queue '{$queue}' has a large backlog: {$queueStats['size']} jobs";
            }
            
            if ($queueStats['failed'] > 10) {
                $issues[] = "Queue '{$queue}' has many failed jobs: {$queueStats['failed']}";
            }
        }
        
        return [
            'status' => empty($issues) ? 'healthy' : 'warning',
            'issues' => $issues,
            'stats' => $stats,
            'timestamp' => now()->toISOString(),
        ];
    }
}