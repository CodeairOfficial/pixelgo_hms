<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard
     */
    public function index()
    {
        // Get basic dashboard statistics
        $stats = $this->getDashboardStats();
        
        return responseSuccess('success', 'Admin dashboard data fetched successfully', [
            'stats' => $stats,
            'timestamp' => now()->toDateTimeString()
        ]);
    }

    /**
     * Get system analytics
     */
    public function systemAnalytics(Request $request)
    {
        $timeRange = $request->input('time_range', '30days');
        $dateRange = $this->getDateRange($timeRange);
        
        $analytics = $this->getSystemAnalytics($dateRange['start'], $dateRange['end']);
        
        return responseSuccess('success', 'System analytics fetched successfully', [
            'analytics' => $analytics,
            'time_range' => $timeRange,
            'date_range' => [
                'start' => $dateRange['start']->format('Y-m-d'),
                'end' => $dateRange['end']->format('Y-m-d')
            ]
        ]);
    }

    /**
     * Get performance analytics
     */
    public function performanceAnalytics(Request $request)
    {
        $timeRange = $request->input('time_range', '7days');
        $dateRange = $this->getDateRange($timeRange);
        
        $performance = $this->getPerformanceAnalytics($dateRange['start'], $dateRange['end']);
        
        return responseSuccess('success', 'Performance analytics fetched successfully', [
            'performance' => $performance,
            'time_range' => $timeRange,
            'date_range' => [
                'start' => $dateRange['start']->format('Y-m-d'),
                'end' => $dateRange['end']->format('Y-m-d')
            ]
        ]);
    }

    /**
     * Get revenue analytics
     */
    public function revenueAnalytics(Request $request)
    {
        $timeRange = $request->input('time_range', '30days');
        $dateRange = $this->getDateRange($timeRange);
        
        $revenue = $this->getRevenueAnalytics($dateRange['start'], $dateRange['end']);
        
        return responseSuccess('success', 'Revenue analytics fetched successfully', [
            'revenue' => $revenue,
            'time_range' => $timeRange,
            'date_range' => [
                'start' => $dateRange['start']->format('Y-m-d'),
                'end' => $dateRange['end']->format('Y-m-d')
            ]
        ]);
    }

    /**
     * Get dashboard statistics
     */
    private function getDashboardStats()
    {
        // These would be actual database queries in production
        // For now, return sample data
        return [
            'total_users' => [
                'count' => 1250,
                'change' => '+12%',
                'trend' => 'up'
            ],
            'total_owners' => [
                'count' => 85,
                'change' => '+5%',
                'trend' => 'up'
            ],
            'total_bookings' => [
                'count' => 3245,
                'change' => '+8%',
                'trend' => 'up'
            ],
            'total_revenue' => [
                'count' => 1250000,
                'change' => '+15%',
                'trend' => 'up',
                'currency' => '₹'
            ],
            'active_hotels' => [
                'count' => 42,
                'change' => '+3%',
                'trend' => 'up'
            ],
            'pending_kyc' => [
                'count' => 12,
                'change' => '-2%',
                'trend' => 'down'
            ]
        ];
    }

    /**
     * Get system analytics
     */
    private function getSystemAnalytics($startDate, $endDate)
    {
        // Sample system analytics data
        return [
            'server_health' => [
                'cpu_usage' => 45,
                'memory_usage' => 62,
                'disk_usage' => 78,
                'status' => 'healthy'
            ],
            'database_metrics' => [
                'connections' => 24,
                'query_per_second' => 125,
                'slow_queries' => 3
            ],
            'application_metrics' => [
                'response_time' => 125, // ms
                'uptime' => 99.8, // percentage
                'error_rate' => 0.2 // percentage
            ]
        ];
    }

    /**
     * Get performance analytics
     */
    private function getPerformanceAnalytics($startDate, $endDate)
    {
        // Sample performance analytics
        return [
            'api_performance' => [
                'average_response_time' => 145,
                'p95_response_time' => 210,
                'requests_per_minute' => 1250
            ],
            'page_load_times' => [
                'dashboard' => 1.2,
                'booking_page' => 2.1,
                'admin_panel' => 1.8
            ],
            'cache_performance' => [
                'hit_rate' => 92,
                'miss_rate' => 8,
                'total_operations' => 12500
            ]
        ];
    }

    /**
     * Get revenue analytics
     */
    private function getRevenueAnalytics($startDate, $endDate)
    {
        // Sample revenue analytics
        return [
            'total_revenue' => 1250000,
            'revenue_by_source' => [
                'hotel_bookings' => 850000,
                'restaurant_orders' => 250000,
                'bar_orders' => 120000,
                'banquet_bookings' => 30000
            ],
            'revenue_trend' => [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                'data' => [85000, 92000, 105000, 110000, 125000, 130000]
            ],
            'top_performing' => [
                'top_hotels' => [
                    ['name' => 'Grand Plaza', 'revenue' => 125000],
                    ['name' => 'Royal Suites', 'revenue' => 98000],
                    ['name' => 'City Inn', 'revenue' => 85000]
                ],
                'top_owners' => [
                    ['name' => 'John Smith', 'revenue' => 250000],
                    ['name' => 'Sarah Johnson', 'revenue' => 185000],
                    ['name' => 'Mike Wilson', 'revenue' => 150000]
                ]
            ]
        ];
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
}