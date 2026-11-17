<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\CustomReportBuilderService;
use App\Services\StaffPerformanceService;
use App\Services\RecommendationService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class GenerateReport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 2;
    public $timeout = 300; // 5 minutes for report generation
    public $backoff = [30, 60];

    protected $userId;
    protected $reportType;
    protected $parameters;
    protected $format;

    /**
     * Create a new job instance.
     */
    public function __construct(int $userId, string $reportType, array $parameters, string $format = 'pdf')
    {
        $this->userId = $userId;
        $this->reportType = $reportType;
        $this->parameters = $parameters;
        $this->format = $format;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            Log::info("Starting report generation: {$this->reportType} for user {$this->userId}");
            
            $reportData = $this->generateReportData();
            $filePath = $this->generateReportFile($reportData);
            
            // Store report metadata in database (you would create a Report model for this)
            $this->storeReportMetadata($filePath, $reportData);
            
            // Send notification to user (could be another job)
            $this->notifyUser($filePath);
            
            Log::info("Report generation completed: {$filePath}");
            
        } catch (\Exception $e) {
            Log::error("Report generation failed: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Generate report data based on type.
     */
    private function generateReportData(): array
    {
        $startDate = $this->parameters['start_date'] ?? now()->subDays(30)->toDateString();
        $endDate = $this->parameters['end_date'] ?? now()->toDateString();
        $hotelId = $this->parameters['hotel_id'] ?? null;
        
        switch ($this->reportType) {
            case 'financial':
                return $this->generateFinancialReport($startDate, $endDate, $hotelId);
                
            case 'occupancy':
                return $this->generateOccupancyReport($startDate, $endDate, $hotelId);
                
            case 'staff_performance':
                return $this->generateStaffPerformanceReport($startDate, $endDate, $hotelId);
                
            case 'guest_satisfaction':
                return $this->generateGuestSatisfactionReport($startDate, $endDate, $hotelId);
                
            case 'inventory':
                return $this->generateInventoryReport($startDate, $endDate, $hotelId);
                
            case 'custom':
                $service = app(CustomReportBuilderService::class);
                return $service->generateCustomReport($this->parameters);
                
            default:
                throw new \Exception("Unknown report type: {$this->reportType}");
        }
    }

    /**
     * Generate financial report data.
     */
    private function generateFinancialReport(string $startDate, string $endDate, ?int $hotelId): array
    {
        // This would query your database for financial data
        // For now, return sample data
        return [
            'report_type' => 'financial',
            'period' => "{$startDate} to {$endDate}",
            'revenue' => [
                'room_revenue' => 125000.50,
                'food_beverage' => 45000.75,
                'other_services' => 12000.25,
                'total_revenue' => 182052.50,
            ],
            'expenses' => [
                'staff_costs' => 45000.00,
                'utilities' => 12000.00,
                'maintenance' => 8000.00,
                'supplies' => 5000.00,
                'total_expenses' => 70000.00,
            ],
            'profit_loss' => 112052.50,
            'metrics' => [
                'revpar' => 85.42,
                'adr' => 125.75,
                'occupancy_rate' => 68.5,
            ],
            'generated_at' => now()->toISOString(),
        ];
    }

    /**
     * Generate occupancy report data.
     */
    private function generateOccupancyReport(string $startDate, string $endDate, ?int $hotelId): array
    {
        return [
            'report_type' => 'occupancy',
            'period' => "{$startDate} to {$endDate}",
            'total_rooms' => 150,
            'occupied_rooms' => 103,
            'occupancy_rate' => 68.67,
            'available_rooms' => 47,
            'room_types' => [
                'standard' => ['total' => 80, 'occupied' => 55, 'rate' => 68.75],
                'deluxe' => ['total' => 50, 'occupied' => 35, 'rate' => 70.00],
                'suite' => ['total' => 20, 'occupied' => 13, 'rate' => 65.00],
            ],
            'daily_occupancy' => $this->generateDailyOccupancyData($startDate, $endDate),
            'generated_at' => now()->toISOString(),
        ];
    }

    /**
     * Generate staff performance report data.
     */
    private function generateStaffPerformanceReport(string $startDate, string $endDate, ?int $hotelId): array
    {
        $service = app(StaffPerformanceService::class);
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        
        return [
            'report_type' => 'staff_performance',
            'period' => "{$startDate} to {$endDate}",
            'overall_performance' => $service->getStaffPerformance($start, $end),
            'department_performance' => $service->getDepartmentPerformance($start, $end),
            'performance_trends' => $service->getPerformanceTrends($start, $end),
            'recommendations' => $service->generateRecommendations($start, $end),
            'generated_at' => now()->toISOString(),
        ];
    }

    /**
     * Generate daily occupancy data for the period.
     */
    private function generateDailyOccupancyData(string $startDate, string $endDate): array
    {
        $data = [];
        $current = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        
        while ($current <= $end) {
            $data[] = [
                'date' => $current->toDateString(),
                'occupied' => rand(80, 120),
                'available' => 150,
                'rate' => round((rand(80, 120) / 150) * 100, 2),
            ];
            $current->addDay();
        }
        
        return $data;
    }

    /**
     * Generate guest satisfaction report data.
     */
    private function generateGuestSatisfactionReport(string $startDate, string $endDate, ?int $hotelId): array
    {
        return [
            'report_type' => 'guest_satisfaction',
            'period' => "{$startDate} to {$endDate}",
            'total_reviews' => 245,
            'average_rating' => 4.2,
            'rating_distribution' => [
                '5_stars' => 120,
                '4_stars' => 85,
                '3_stars' => 25,
                '2_stars' => 10,
                '1_star' => 5,
            ],
            'common_compliments' => ['Clean rooms', 'Friendly staff', 'Good location'],
            'common_complaints' => ['Slow WiFi', 'Noisy hallway', 'Small bathroom'],
            'sentiment_analysis' => [
                'positive' => 78.5,
                'neutral' => 15.2,
                'negative' => 6.3,
            ],
            'generated_at' => now()->toISOString(),
        ];
    }

    /**
     * Generate inventory report data.
     */
    private function generateInventoryReport(string $startDate, string $endDate, ?int $hotelId): array
    {
        // C12: linen numbers come from real linen tracking, never
        // hardcoded values. When no linen has ever been tracked the
        // report says so (tracked=false) instead of inventing 120/85/35.
        $ownerId = $hotelId ? (int) (\App\Models\Hotel::find($hotelId)?->owner_id ?? $this->userId) : (int) $this->userId;
        $linen = \App\Http\Controllers\Api\Owner\LinenController::summaryForOwner($ownerId);

        return [
            'report_type' => 'inventory',
            'period' => "{$startDate} to {$endDate}",
            'total_items' => $linen['total'],
            'low_stock' => count($linen['low_stock_items'] ?? []),
            'out_of_stock' => 0,
            'category_summary' => [
                'linens' => [
                    'total' => $linen['total'],
                    'in_use' => $linen['in_use'],
                    'available' => $linen['available'],
                    'in_laundry' => $linen['in_laundry'],
                    'damaged' => $linen['damaged'],
                    'tracked' => $linen['tracked'],
                ],
            ],
            'low_stock_items' => $linen['low_stock_items'] ?? [],
            'generated_at' => now()->toISOString(),
        ];
    }

    /**
     * Generate the actual report file (PDF, Excel, etc.)
     */
    private function generateReportFile(array $reportData): string
    {
        $timestamp = now()->format('Ymd_His');
        $format = $this->format === 'excel' ? 'csv' : $this->format; // Fallback Excel to CSV
        $filename = "report_{$this->reportType}_{$timestamp}.{$format}";
        $filePath = "reports/{$filename}";
        
        if ($format === 'pdf') {
            $html = '<!DOCTYPE html><html><head><meta charset="utf-8"><title>' . htmlspecialchars(ucfirst($this->reportType) . ' Report') . '</title>';
            $html .= '<style>
                body { font-family: sans-serif; font-size: 12px; }
                table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f4f4f4; font-weight: bold; }
                h2 { margin-bottom: 5px; }
                p { color: #666; font-size: 11px; margin-top: 0; }
            </style></head><body>';
            
            $html .= '<h2>' . htmlspecialchars(ucfirst(str_replace('_', ' ', $this->reportType)) . ' Report') . '</h2>';
            $html .= '<p>Generated on: ' . now()->format('Y-m-d H:i:s') . '</p>';
            
            // Try to extract tabular data if present
            $tabularData = $reportData['data'] ?? $reportData;
            if (is_array($tabularData) && !empty($tabularData) && is_array(reset($tabularData))) {
                $columns = array_keys((array)reset($tabularData));
                $html .= '<table><thead><tr>';
                foreach ($columns as $column) {
                    $html .= '<th>' . htmlspecialchars(ucwords(str_replace('_', ' ', $column))) . '</th>';
                }
                $html .= '</tr></thead><tbody>';
                
                foreach ($tabularData as $row) {
                    $html .= '<tr>';
                    foreach ($columns as $column) {
                        $value = ((array)$row)[$column] ?? '';
                        $html .= '<td>' . htmlspecialchars((string)$value) . '</td>';
                    }
                    $html .= '</tr>';
                }
                $html .= '</tbody></table>';
            } else {
                $html .= '<pre>' . htmlspecialchars(json_encode($reportData, JSON_PRETTY_PRINT)) . '</pre>';
            }
            
            $html .= '</body></html>';
            
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html)->setPaper('a4', 'landscape');
            Storage::disk('local')->put($filePath, $pdf->output());
        } elseif ($format === 'csv' || $format === 'excel') {
            $tabularData = $reportData['data'] ?? $reportData;
            if (is_array($tabularData) && !empty($tabularData) && is_array(reset($tabularData))) {
                $output = fopen('php://temp', 'r+');
                $columns = array_keys((array)reset($tabularData));
                fputcsv($output, $columns);
                
                foreach ($tabularData as $row) {
                    $csvRow = [];
                    foreach ($columns as $column) {
                        $csvRow[] = ((array)$row)[$column] ?? '';
                    }
                    fputcsv($output, $csvRow);
                }
                rewind($output);
                $content = stream_get_contents($output);
                fclose($output);
            } else {
                $content = json_encode($reportData, JSON_PRETTY_PRINT);
            }
            Storage::disk('local')->put($filePath, $content);
        } else {
            // Fallback to JSON
            $filename = "report_{$this->reportType}_{$timestamp}.json";
            $filePath = "reports/{$filename}";
            $content = json_encode($reportData, JSON_PRETTY_PRINT);
            Storage::disk('local')->put($filePath, $content);
        }
        
        return $filePath;
    }

    /**
     * Store report metadata in database.
     */
    private function storeReportMetadata(string $filePath, array $reportData): void
    {
        // You would create a Report model and store metadata
        // For now, just log it
        Log::info("Report stored: {$filePath}", [
            'user_id' => $this->userId,
            'report_type' => $this->reportType,
            'file_size' => Storage::disk('local')->size($filePath),
        ]);
    }

    /**
     * Notify user that report is ready.
     */
    private function notifyUser(string $filePath): void
    {
        // Dispatch a notification job
        dispatch(new SendNotification(
            $this->userId,
            'report_ready',
            [
                'report_type' => $this->reportType,
                'file_path' => $filePath,
                'download_url' => route('reports.download', ['path' => $filePath]),
            ],
            'email'
        ));
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("Report generation job failed: " . $exception->getMessage());
        
        // Notify user of failure
        dispatch(new SendNotification(
            $this->userId,
            'report_failed',
            [
                'report_type' => $this->reportType,
                'error' => $exception->getMessage(),
            ],
            'email'
        ));
    }
}