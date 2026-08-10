<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Services\StaffPerformanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class StaffPerformanceController extends Controller
{
    protected $performanceService;

    public function __construct(StaffPerformanceService $performanceService)
    {
        $this->performanceService = $performanceService;
    }

    /**
     * Display staff performance dashboard
     */
    public function index(Request $request)
    {
        $pageTitle = 'Staff Performance Dashboard';
        
        // Get time range from request or default to 30 days
        $timeRange = $request->input('time_range', '30days');
        $departmentId = $request->input('department_id');
        $staffId = $request->input('staff_id');
        
        // Get date range based on time range
        $dateRange = $this->getDateRange($timeRange);
        $startDate = $dateRange['start'];
        $endDate = $dateRange['end'];
        
        // Get performance data
        $performanceData = $this->performanceService->getStaffPerformance($startDate, $endDate, $departmentId, $staffId);
        
        // Get department performance for comparison
        $departmentPerformance = $this->performanceService->getDepartmentPerformance($startDate, $endDate);
        
        // Get performance trends
        $trends = $this->getPerformanceTrends($startDate, $endDate);
        
        return view('owner.staff_performance.index', compact(
            'pageTitle',
            'performanceData',
            'departmentPerformance',
            'trends',
            'timeRange',
            'departmentId',
            'staffId'
        ));
    }

    /**
     * Get individual staff performance report
     */
    public function staffReport(Request $request, $staffId)
    {
        $pageTitle = 'Staff Performance Report';
        
        $timeRange = $request->input('time_range', '30days');
        $dateRange = $this->getDateRange($timeRange);
        $startDate = $dateRange['start'];
        $endDate = $dateRange['end'];
        
        // Get detailed performance report for specific staff
        $report = $this->performanceService->getPerformanceReport($staffId, $startDate, $endDate);
        
        // Get performance trends for this staff
        $staffTrends = $this->getStaffPerformanceTrends($staffId, $startDate, $endDate);
        
        // Get recommendations for improvement
        $recommendations = $this->performanceService->generateRecommendations($report);
        
        return view('owner.staff_performance.report', compact(
            'pageTitle',
            'report',
            'staffTrends',
            'recommendations',
            'timeRange',
            'staffId'
        ));
    }

    /**
     * Get department performance summary
     */
    public function departmentPerformance(Request $request, $departmentId = null)
    {
        $pageTitle = 'Department Performance';
        
        $timeRange = $request->input('time_range', '30days');
        $dateRange = $this->getDateRange($timeRange);
        $startDate = $dateRange['start'];
        $endDate = $dateRange['end'];
        
        // Get department performance data
        $departmentData = $this->performanceService->getDepartmentPerformance($startDate, $endDate, $departmentId);
        
        // Get department comparison
        $comparisonData = $this->performanceService->getDepartmentComparison($startDate, $endDate);
        
        // Get top performers in department
        $topPerformers = $this->getTopPerformers($startDate, $endDate, $departmentId);
        
        return view('owner.staff_performance.department', compact(
            'pageTitle',
            'departmentData',
            'comparisonData',
            'topPerformers',
            'timeRange',
            'departmentId'
        ));
    }

    /**
     * Get performance trends over time
     */
    public function performanceTrends(Request $request)
    {
        $pageTitle = 'Performance Trends';
        
        $timeRange = $request->input('time_range', '90days');
        $metric = $request->input('metric', 'overall_score');
        $departmentId = $request->input('department_id');
        
        $dateRange = $this->getDateRange($timeRange);
        $startDate = $dateRange['start'];
        $endDate = $dateRange['end'];
        
        // Get trend data
        $trendData = $this->getPerformanceTrendData($startDate, $endDate, $metric, $departmentId);
        
        // Get comparison with previous period
        $previousPeriod = $this->getPreviousPeriod($startDate, $endDate);
        $previousTrendData = $this->getPerformanceTrendData(
            $previousPeriod['start'],
            $previousPeriod['end'],
            $metric,
            $departmentId
        );
        
        return view('owner.staff_performance.trends', compact(
            'pageTitle',
            'trendData',
            'previousTrendData',
            'timeRange',
            'metric',
            'departmentId'
        ));
    }

    /**
     * Generate and download performance report
     */
    public function downloadReport(Request $request)
    {
        $timeRange = $request->input('time_range', '30days');
        $reportType = $request->input('report_type', 'summary');
        $departmentId = $request->input('department_id');
        
        $dateRange = $this->getDateRange($timeRange);
        $startDate = $dateRange['start'];
        $endDate = $dateRange['end'];
        
        // Generate report based on type
        switch ($reportType) {
            case 'detailed':
                $report = $this->performanceService->generateDetailedReport($startDate, $endDate, $departmentId);
                $filename = 'staff_performance_detailed_' . date('Y-m-d') . '.pdf';
                break;
                
            case 'department':
                $report = $this->performanceService->generateDepartmentReport($startDate, $endDate);
                $filename = 'department_performance_' . date('Y-m-d') . '.pdf';
                break;
                
            case 'individual':
                $staffId = $request->input('staff_id');
                if (!$staffId) {
                    $notify[] = ['error', 'Staff ID is required for individual report'];
                    return back()->withNotify($notify);
                }
                $report = $this->performanceService->getPerformanceReport($staffId, $startDate, $endDate);
                $filename = 'staff_' . $staffId . '_performance_' . date('Y-m-d') . '.pdf';
                break;
                
            default: // summary
                $report = $this->performanceService->generateSummaryReport($startDate, $endDate);
                $filename = 'staff_performance_summary_' . date('Y-m-d') . '.pdf';
                break;
        }
        
        // In a real implementation, you would generate PDF using a library like DomPDF
        // For now, we'll return a JSON response
        return response()->json([
            'success' => true,
            'message' => 'Report generated successfully',
            'filename' => $filename,
            'report' => $report
        ]);
    }

    /**
     * API endpoint for getting staff performance data
     */
    public function apiStaffPerformance(Request $request)
    {
        $timeRange = $request->input('time_range', '30days');
        $departmentId = $request->input('department_id');
        $staffId = $request->input('staff_id');
        
        $dateRange = $this->getDateRange($timeRange);
        $startDate = $dateRange['start'];
        $endDate = $dateRange['end'];
        
        // Get performance data
        $performanceData = $this->performanceService->getStaffPerformance($startDate, $endDate, $departmentId, $staffId);
        
        return response()->json([
            'success' => true,
            'data' => $performanceData,
            'time_range' => $timeRange,
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d')
        ]);
    }

    /**
     * API endpoint for getting performance trends
     */
    public function apiPerformanceTrends(Request $request)
    {
        $timeRange = $request->input('time_range', '90days');
        $metric = $request->input('metric', 'overall_score');
        $departmentId = $request->input('department_id');
        
        $dateRange = $this->getDateRange($timeRange);
        $startDate = $dateRange['start'];
        $endDate = $dateRange['end'];
        
        $trendData = $this->getPerformanceTrendData($startDate, $endDate, $metric, $departmentId);
        
        return response()->json([
            'success' => true,
            'data' => $trendData,
            'metric' => $metric,
            'time_range' => $timeRange
        ]);
    }

    /**
     * Helper method to get date range based on time range parameter
     */
    private function getDateRange(string $timeRange): array
    {
        $endDate = Carbon::now();
        
        switch ($timeRange) {
            case '7days':
                $startDate = $endDate->copy()->subDays(7);
                break;
            case '30days':
                $startDate = $endDate->copy()->subDays(30);
                break;
            case '90days':
                $startDate = $endDate->copy()->subDays(90);
                break;
            case 'year':
                $startDate = $endDate->copy()->subYear();
                break;
            case 'month':
                $startDate = $endDate->copy()->startOfMonth();
                break;
            case 'quarter':
                $startDate = $endDate->copy()->subMonths(3);
                break;
            default:
                $startDate = $endDate->copy()->subDays(30);
                break;
        }
        
        return [
            'start' => $startDate,
            'end' => $endDate
        ];
    }

    /**
     * Get performance trends data
     */
    private function getPerformanceTrends(Carbon $startDate, Carbon $endDate): array
    {
        // In a real implementation, this would query the database
        // For now, return sample trend data
        $daysDiff = $startDate->diffInDays($endDate);
        $trends = [];
        
        for ($i = 0; $i <= $daysDiff; $i += 7) { // Weekly data points
            $date = $startDate->copy()->addDays($i);
            $trends[] = [
                'date' => $date->format('Y-m-d'),
                'overall_score' => rand(70, 95),
                'task_efficiency' => rand(75, 98),
                'guest_satisfaction' => rand(80, 100),
                'attendance_rate' => rand(85, 100)
            ];
        }
        
        return $trends;
    }

    /**
     * Get staff performance trends
     */
    private function getStaffPerformanceTrends($staffId, Carbon $startDate, Carbon $endDate): array
    {
        $daysDiff = $startDate->diffInDays($endDate);
        $trends = [];
        
        for ($i = 0; $i <= $daysDiff; $i += 7) {
            $date = $startDate->copy()->addDays($i);
            $trends[] = [
                'date' => $date->format('Y-m-d'),
                'overall_score' => rand(65, 95),
                'tasks_completed' => rand(5, 20),
                'avg_task_time' => rand(30, 120),
                'guest_rating' => rand(3, 5)
            ];
        }
        
        return $trends;
    }

    /**
     * Get top performers
     */
    private function getTopPerformers(Carbon $startDate, Carbon $endDate, $departmentId = null): array
    {
        // In a real implementation, this would query the database
        // For now, return sample data
        return [
            [
                'id' => 1,
                'name' => 'John Doe',
                'department' => 'Housekeeping',
                'overall_score' => 95,
                'tasks_completed' => 42,
                'guest_rating' => 4.8
            ],
            [
                'id' => 2,
                'name' => 'Jane Smith',
                'department' => 'Front Desk',
                'overall_score' => 92,
                'tasks_completed' => 38,
                'guest_rating' => 4.9
            ],
            [
                'id' => 3,
                'name' => 'Robert Johnson',
                'department' => 'Maintenance',
                'overall_score' => 90,
                'tasks_completed' => 35,
                'guest_rating' => 4.7
            ]
        ];
    }

    /**
     * Get performance trend data for charts
     */
    private function getPerformanceTrendData(Carbon $startDate, Carbon $endDate, string $metric, $departmentId = null): array
    {
        $daysDiff = $startDate->diffInDays($endDate);
        $data = [];
        
        // Generate weekly data points
        $weeks = ceil($daysDiff / 7);
        for ($i = 0; $i < $weeks; $i++) {
            $weekStart = $startDate->copy()->addDays($i * 7);
            $weekEnd = $weekStart->copy()->addDays(6);
            if ($weekEnd > $endDate) {
                $weekEnd = $endDate;
            }
            
            $data[] = [
                'period' => 'Week ' . ($i + 1) . ' (' . $weekStart->format('M d') . ' - ' . $weekEnd->format('M d') . ')',
                'value' => $this->getMetricValue($metric),
                'date' => $weekStart->format('Y-m-d')
            ];
        }
        
        return $data;
    }

    /**
     * Get previous period for comparison
     */
    private function getPreviousPeriod(Carbon $startDate, Carbon $endDate): array
    {
        $daysDiff = $startDate->diffInDays($endDate);
        
        return [
            'start' => $startDate->copy()->subDays($daysDiff),
            'end' => $startDate->copy()->subDay()
        ];
    }

    /**
     * Helper to get metric value (simulated)
     */
    private function getMetricValue(string $metric): float
    {
        $ranges = [
            'overall_score' => [70, 95],
            'task_efficiency' => [75, 98],
            'guest_satisfaction' => [80, 100],
            'attendance_rate' => [85, 100],
            'maintenance_efficiency' => [70, 95],
            'skill_rating' => [3, 5]
        ];
        
        $range = $ranges[$metric] ?? [70, 95];
        return rand($range[0] * 100, $range[1] * 100) / 100;
    }
}