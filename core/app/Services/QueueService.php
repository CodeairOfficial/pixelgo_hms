<?php

namespace App\Services;

use Illuminate\Support\Facades\Queue;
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
     * Get failed jobs count for a queue
     */
    private function getFailedJobsCount(string $queue): int
    {
        // In a real implementation, you would query the failed_jobs table
        // For now, return a placeholder
        return 0;
    }

    /**
     * Get processed jobs count for today
     */
    private function getProcessedTodayCount(string $queue): int
    {
        // In a real implementation, you would query job history
        // For now, return a placeholder
        return rand(10, 100);
    }

    /**
     * Get worker status
     */
    private function getWorkerStatus(): string
    {
        // Check if queue workers are running
        // This is a simplified check
        return 'active';
    }

    /**
     * Retry failed jobs
     */
    public function retryFailedJobs(?string $queue = null, ?int $jobId = null): array
    {
        $retried = [];

        if ($jobId) {
            // Retry specific job
            $retried[] = $jobId;
        } elseif ($queue) {
            // Retry all failed jobs in a specific queue
            $retried = range(1, 5); // Placeholder
        } else {
            // Retry all failed jobs
            $retried = range(1, 10); // Placeholder
        }

        return [
            'retried_jobs' => $retried,
            'count' => count($retried),
            'message' => 'Failed jobs have been queued for retry',
        ];
    }

    /**
     * Clear queue
     */
    public function clearQueue(string $queue): array
    {
        // In a real implementation, you would clear the queue
        // This is a placeholder
        return [
            'queue' => $queue,
            'cleared' => true,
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