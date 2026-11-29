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
use App\Models\Booking;
use App\Models\BookedRoom;
use App\Models\Review;
use App\Models\Room;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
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
                // The service has no generateCustomReport() method;
                // its interface is ctor(owner, hotel) + configure()
                // + generate(). Build it with the real owner/hotel.
                $service = new CustomReportBuilderService(
                    $this->userId,
                    $this->parameters['hotel_id'] ?? null
                );
                return $service->configure($this->parameters)->generate();
                
            default:
                throw new \Exception("Unknown report type: {$this->reportType}");
        }
    }

    /**
     * Generate financial report data from live paid amounts.
     * There is no expense tracking in this app, so expenses and
     * profit are reported as not tracked instead of invented.
     */
    private function generateFinancialReport(string $startDate, string $endDate, ?int $hotelId): array
    {
        $ownerId = (int) $this->userId;
        $paidInPeriod = function (string $table) use ($ownerId, $startDate, $endDate, $hotelId): float {
            if (!Schema::hasTable($table)) {
                return 0.0;
            }
            $q = DB::table($table)->where('owner_id', $ownerId)->whereBetween('created_at', [$startDate, $endDate]);
            if ($hotelId && Schema::hasColumn($table, 'hotel_id')) {
                $q->where('hotel_id', $hotelId);
            }
            return (float) $q->sum('paid_amount');
        };

        $roomRevenue = $paidInPeriod('bookings');
        $foodBeverage = $paidInPeriod('restaurant_orders') + $paidInPeriod('bar_orders');
        $otherServices = $paidInPeriod('event_bookings') + $paidInPeriod('resort_bookings');
        $totalRevenue = $roomRevenue + $foodBeverage + $otherServices;

        $days = max(1, Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1);
        $totalRooms = Room::where('owner_id', $ownerId)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->count();
        $roomNights = $this->roomNightsSold($ownerId, $startDate, $endDate, $hotelId);
        $availableNights = $totalRooms * $days;

        return [
            'report_type' => 'financial',
            'period' => "{$startDate} to {$endDate}",
            'revenue' => [
                'room_revenue' => round($roomRevenue, 2),
                'food_beverage' => round($foodBeverage, 2),
                'other_services' => round($otherServices, 2),
                'total_revenue' => round($totalRevenue, 2),
            ],
            'expenses' => [
                'total_expenses' => null,
                'note' => 'Expense tracking is not implemented; no expense figures exist to report.',
            ],
            'profit_loss' => null,
            'metrics' => [
                'revpar' => $availableNights > 0 ? round($roomRevenue / $availableNights, 2) : null,
                'adr' => $roomNights > 0 ? round($roomRevenue / $roomNights, 2) : null,
                'occupancy_rate' => $availableNights > 0 ? round(($roomNights / $availableNights) * 100, 2) : 0,
            ],
            'generated_at' => now()->toISOString(),
        ];
    }

    /**
     * Room-nights actually sold in the period: one active booked-room
     * row per room per night, scoped to the owner (and hotel).
     */
    private function roomNightsSold(int $ownerId, string $startDate, string $endDate, ?int $hotelId): int
    {
        return BookedRoom::active()
            ->whereBetween('booked_for', [$startDate, $endDate])
            ->whereHas('booking', function ($q) use ($ownerId, $hotelId) {
                $q->where('owner_id', $ownerId);
                if ($hotelId) {
                    $q->where('hotel_id', $hotelId);
                }
            })
            ->count();
    }

    private function occupiedRoomIds(int $ownerId, string $startDate, string $endDate, ?int $hotelId): array
    {
        return BookedRoom::active()
            ->whereBetween('booked_for', [$startDate, $endDate])
            ->whereHas('booking', function ($q) use ($ownerId, $hotelId) {
                $q->where('owner_id', $ownerId);
                if ($hotelId) {
                    $q->where('hotel_id', $hotelId);
                }
            })
            ->distinct('room_id')
            ->pluck('room_id')
            ->all();
    }

    /**
     * Generate occupancy report data from live rooms and booked rooms.
     */
    private function generateOccupancyReport(string $startDate, string $endDate, ?int $hotelId): array
    {
        $ownerId = (int) $this->userId;
        $days = max(1, Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1);
        $roomTypes = \App\Models\RoomType::where('owner_id', $ownerId)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->withCount('rooms')
            ->get();

        $totalRooms = $roomTypes->sum('rooms_count');
        $roomNights = $this->roomNightsSold($ownerId, $startDate, $endDate, $hotelId);
        $occupiedIds = $this->occupiedRoomIds($ownerId, $startDate, $endDate, $hotelId);
        $availableNights = $totalRooms * $days;

        $byType = [];
        foreach ($roomTypes as $rt) {
            $typeRoomIds = Room::where('room_type_id', $rt->id)->pluck('id')->all();
            $occupied = count(array_intersect($occupiedIds, $typeRoomIds));
            $byType[$rt->name] = [
                'total' => $rt->rooms_count,
                'occupied' => $occupied,
                'rate' => $rt->rooms_count > 0 ? round(($occupied / $rt->rooms_count) * 100, 2) : 0,
            ];
        }

        return [
            'report_type' => 'occupancy',
            'period' => "{$startDate} to {$endDate}",
            'total_rooms' => $totalRooms,
            'occupied_rooms' => count($occupiedIds),
            'occupancy_rate' => $availableNights > 0 ? round(($roomNights / $availableNights) * 100, 2) : 0,
            'available_rooms' => max(0, $totalRooms - count($occupiedIds)),
            'room_types' => $byType,
            'daily_occupancy' => $this->generateDailyOccupancyData($startDate, $endDate, $hotelId),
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
     * Generate daily occupancy data for the period from real booked rooms.
     */
    private function generateDailyOccupancyData(string $startDate, string $endDate, ?int $hotelId = null): array
    {
        $ownerId = (int) $this->userId;
        $hotelId = $hotelId ?? ($this->parameters['hotel_id'] ?? null);
        $totalRooms = Room::where('owner_id', $ownerId)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->count();

        $data = [];
        $current = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        while ($current <= $end) {
            $date = $current->toDateString();
            $occupied = BookedRoom::active()
                ->where('booked_for', $date)
                ->whereHas('booking', function ($q) use ($ownerId, $hotelId) {
                    $q->where('owner_id', $ownerId);
                    if ($hotelId) {
                        $q->where('hotel_id', $hotelId);
                    }
                })
                ->distinct('room_id')
                ->count('room_id');
            $data[] = [
                'date' => $date,
                'occupied' => $occupied,
                'available' => $totalRooms,
                'rate' => $totalRooms > 0 ? round(($occupied / $totalRooms) * 100, 2) : 0,
            ];
            $current->addDay();
        }

        return $data;
    }

    /**
     * Generate guest satisfaction report data from real approved reviews.
     * Sentiment is derived from the ratings themselves, not invented.
     */
    private function generateGuestSatisfactionReport(string $startDate, string $endDate, ?int $hotelId): array
    {
        $ownerId = (int) $this->userId;
        $reviews = Review::where('owner_id', $ownerId)
            ->approved()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId));

        $total = (clone $reviews)->count();
        $average = $total > 0 ? round((float) (clone $reviews)->avg('rating'), 2) : null;
        $distribution = [];
        for ($stars = 1; $stars <= 5; $stars++) {
            $distribution["{$stars}_stars"] = (clone $reviews)->where('rating', $stars)->count();
        }
        $positive = ($distribution['5_stars'] + $distribution['4_stars']);
        $neutral = $distribution['3_stars'];
        $negative = ($distribution['2_stars'] + $distribution['1_star']);

        return [
            'report_type' => 'guest_satisfaction',
            'period' => "{$startDate} to {$endDate}",
            'total_reviews' => $total,
            'average_rating' => $average,
            'rating_distribution' => $distribution,
            'recent_comments' => (clone $reviews)->whereNotNull('comment')->orderByDesc('created_at')->take(5)
                ->get(['rating', 'comment', 'created_at'])->all(),
            'sentiment_analysis' => [
                'positive' => $total > 0 ? round(($positive / $total) * 100, 1) : 0,
                'neutral' => $total > 0 ? round(($neutral / $total) * 100, 1) : 0,
                'negative' => $total > 0 ? round(($negative / $total) * 100, 1) : 0,
                'derived_from' => 'review ratings (4-5 positive, 3 neutral, 1-2 negative)',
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
     * Store report metadata. When this job was dispatched for a custom
     * report row (parameters.custom_report_id), mark that row completed
     * with the real file path so it can be downloaded; otherwise log.
     */
    private function storeReportMetadata(string $filePath, array $reportData): void
    {
        Log::info("Report stored: {$filePath}", [
            'user_id' => $this->userId,
            'report_type' => $this->reportType,
            'file_size' => Storage::disk('local')->size($filePath),
        ]);

        $customReportId = $this->parameters['custom_report_id'] ?? null;
        if ($customReportId && class_exists(\App\Models\CustomReport::class)) {
            \App\Models\CustomReport::where('id', $customReportId)
                ->where('owner_id', $this->userId)
                ->update([
                    'status' => 'completed',
                    'file_path' => $filePath,
                    'file_size' => Storage::disk('local')->size($filePath),
                    'generated_at' => now(),
                ]);
        }
    }

    /**
     * Notify user that report is ready.
     */
    private function notifyUser(string $filePath): void
    {
        // There is no reports.download route; only include a download
        // URL when one actually exists, so this never throws.
        $payload = [
            'report_type' => $this->reportType,
            'file_path' => $filePath,
        ];
        if (\Illuminate\Support\Facades\Route::has('reports.download')) {
            $payload['download_url'] = route('reports.download', ['path' => $filePath]);
        }

        // Dispatch a notification job
        dispatch(new SendNotification(
            $this->userId,
            'report_ready',
            $payload,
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