<?php

namespace App\Http\Controllers\Api\Owner;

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
        
        return responseSuccess('success', 'Staff performance data fetched successfully', [
            'performance_data' => $performanceData,
            'department_performance' => $departmentPerformance,
            'trends' => $trends,
            'time_range' => $timeRange,
            'date_range' => [
                'start' => $startDate->format('Y-m-d'),
                'end' => $endDate->format('Y-m-d')
            ]
        ]);
    }

    /**
     * Get performance trends
     */
    public function performanceTrends(Request $request)
    {
        $timeRange = $request->input('time_range', '30days');
        $departmentId = $request->input('department_id');
        
        $dateRange = $this->getDateRange($timeRange);
        $startDate = $dateRange['start'];
        $endDate = $dateRange['end'];
        
        $trends = $this->getPerformanceTrends($startDate, $endDate, $departmentId);
        
        return responseSuccess('success', 'Performance trends fetched successfully', [
            'trends' => $trends,
            'time_range' => $timeRange,
            'date_range' => [
                'start' => $startDate->format('Y-m-d'),
                'end' => $endDate->format('Y-m-d')
            ]
        ]);
    }

    /**
     * Get individual staff performance report
     */
    public function staffReport(Request $request, $staffId)
    {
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
        
        return responseSuccess('success', 'Staff performance report fetched successfully', [
            'report' => $report,
            'staff_trends' => $staffTrends,
            'recommendations' => $recommendations,
            'time_range' => $timeRange,
            'date_range' => [
                'start' => $startDate->format('Y-m-d'),
                'end' => $endDate->format('Y-m-d')
            ]
        ]);
    }

    /**
     * Get department performance summary
     */
    public function departmentPerformance(Request $request, $departmentId = null)
    {
        $timeRange = $request->input('time_range', '30days');
        $dateRange = $this->getDateRange($timeRange);
        $startDate = $dateRange['start'];
        $endDate = $dateRange['end'];
        
        // Get department performance data
        $departmentData = $this->performanceService->getDepartmentPerformance($startDate, $endDate, $departmentId);
        
        // Get department comparison
        $comparison = $this->performanceService->getDepartmentComparison($startDate, $endDate);
        
        return responseSuccess('success', 'Department performance data fetched successfully', [
            'department_data' => $departmentData,
            'comparison' => $comparison,
            'time_range' => $timeRange,
            'date_range' => [
                'start' => $startDate->format('Y-m-d'),
                'end' => $endDate->format('Y-m-d')
            ]
        ]);
    }

    /**
     * Download performance report
     */
    public function downloadReport(Request $request)
    {
        $timeRange = $request->input('time_range', '30days');
        $format = $request->input('format', 'pdf');
        $departmentId = $request->input('department_id');
        
        $dateRange = $this->getDateRange($timeRange);
        $startDate = $dateRange['start'];
        $endDate = $dateRange['end'];
        
        // Generate report data
        $reportData = $this->performanceService->generateDownloadableReport($startDate, $endDate, $departmentId, $format);
        
        return responseSuccess('success', 'Report generated successfully', [
            'download_url' => $reportData['url'],
            'format' => $format,
            'file_name' => $reportData['file_name']
        ]);
    }

    /**
     * Get date range based on time range parameter
     */
    private function getDateRange($timeRange)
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
            case 'custom':
                $startDate = Carbon::parse(request()->input('start_date', $endDate->copy()->subDays(30)));
                $endDate = Carbon::parse(request()->input('end_date', $endDate));
                break;
            default:
                $startDate = $endDate->copy()->subDays(30);
        }
        
        return [
            'start' => $startDate,
            'end' => $endDate
        ];
    }

    /**
     * Get performance trends
     */
    private function getPerformanceTrends($startDate, $endDate, $departmentId = null)
    {
        // This would typically fetch trend data from the service
        // For now, return sample data structure
        return [
            'overall_trend' => 'improving',
            'metrics' => [
                'productivity' => [
                    'current' => 85,
                    'previous' => 78,
                    'change' => '+7%'
                ],
                'efficiency' => [
                    'current' => 92,
                    'previous' => 88,
                    'change' => '+4%'
                ],
                'quality' => [
                    'current' => 88,
                    'previous' => 85,
                    'change' => '+3%'
                ]
            ]
        ];
    }

    /**
     * Get staff performance trends
     */
    private function getStaffPerformanceTrends($staffId, $startDate, $endDate)
    {
        // This would typically fetch staff-specific trend data
        // For now, return sample data structure
        return [
            'staff_id' => $staffId,
            'trends' => [
                'weekly' => [
                    'labels' => ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                    'productivity' => [75, 80, 85, 88],
                    'efficiency' => [80, 85, 88, 90]
                ]
            ]
        ];
    }
}