<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Owner;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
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
     * Revenue sources: every table that records money actually paid.
     */
    private function revenueSources(): array
    {
        return [
            'hotel_bookings' => ['bookings', 'paid_amount'],
            'restaurant_orders' => ['restaurant_orders', 'paid_amount'],
            'bar_orders' => ['bar_orders', 'paid_amount'],
            'banquet_bookings' => ['event_bookings', 'paid_amount'],
            'resort_bookings' => ['resort_bookings', 'paid_amount'],
        ];
    }

    private function revenueInRange(Carbon $start, Carbon $end, ?string $source = null): float
    {
        $total = 0.0;
        foreach ($this->revenueSources() as $key => [$table, $column]) {
            if ($source && $key !== $source) {
                continue;
            }
            if (!Schema::hasTable($table) || !Schema::hasColumn($table, $column)) {
                continue;
            }
            $total += (float) DB::table($table)->whereBetween('created_at', [$start, $end])->sum($column);
        }
        return $total;
    }

    private function changeAgainst(float $current, float $previous): array
    {
        if ($previous <= 0) {
            return ['change' => null, 'trend' => $current > 0 ? 'up' : 'flat'];
        }
        $pct = round((($current - $previous) / $previous) * 100, 1);
        return ['change' => ($pct >= 0 ? '+' : '') . $pct . '%', 'trend' => $pct > 0 ? 'up' : ($pct < 0 ? 'down' : 'flat')];
    }

    /**
     * Get dashboard statistics from live aggregates. Each stat compares
     * the last 30 days against the previous 30 days.
     */
    private function getDashboardStats()
    {
        $end = now();
        $start = $end->copy()->subDays(30);
        $prevStart = $start->copy()->subDays(30);

        $users = User::count();
        $usersPrev = User::where('created_at', '<', $start)->count();
        $owners = Owner::count();
        $ownersPrev = Owner::where('created_at', '<', $start)->count();
        $bookings = Booking::whereBetween('created_at', [$start, $end])->count();
        $bookingsPrev = Booking::whereBetween('created_at', [$prevStart, $start])->count();
        $revenue = $this->revenueInRange($start, $end);
        $revenuePrev = $this->revenueInRange($prevStart, $start);
        $hotels = Hotel::where('status', 1)->count();
        $hotelsPrev = Hotel::where('status', 1)->where('created_at', '<', $start)->count();
        // Owner kyc_status: 0 unverified, 1 pending, 2 verified.
        $pendingKyc = Owner::where('kyc_status', 1)->count();

        return [
            'total_users' => array_merge(['count' => $users], $this->changeAgainst($users, $usersPrev)),
            'total_owners' => array_merge(['count' => $owners], $this->changeAgainst($owners, $ownersPrev)),
            'total_bookings' => array_merge(['count' => $bookings], $this->changeAgainst($bookings, $bookingsPrev)),
            'total_revenue' => array_merge(
                ['count' => round($revenue, 2), 'currency' => '₹'],
                $this->changeAgainst($revenue, $revenuePrev)
            ),
            'active_hotels' => array_merge(['count' => $hotels], $this->changeAgainst($hotels, $hotelsPrev)),
            'pending_kyc' => [
                'count' => $pendingKyc,
                'change' => null,
                'trend' => 'flat',
            ],
        ];
    }

    private function dbStatus(string $key): ?float
    {
        try {
            $row = DB::selectOne("SHOW STATUS LIKE ?", [$key]);
            return $row ? (float) $row->Value : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Get system analytics from the live server and database.
     * Only values the server can actually measure are returned.
     */
    private function getSystemAnalytics($startDate, $endDate)
    {
        $diskTotal = @disk_total_space(storage_path());
        $diskFree = @disk_free_space(storage_path());
        $diskUsage = ($diskTotal > 0) ? round((($diskTotal - $diskFree) / $diskTotal) * 100, 1) : null;

        $memTotal = $memAvailable = null;
        if (is_readable('/proc/meminfo')) {
            foreach (file('/proc/meminfo') as $line) {
                if (preg_match('/^MemTotal:\s+(\d+)/', $line, $m)) $memTotal = (int) $m[1];
                if (preg_match('/^MemAvailable:\s+(\d+)/', $line, $m)) $memAvailable = (int) $m[1];
            }
        }
        $memoryUsage = ($memTotal > 0 && $memAvailable !== null)
            ? round((($memTotal - $memAvailable) / $memTotal) * 100, 1)
            : null;

        $load = function_exists('sys_getloadavg') ? sys_getloadavg() : null;
        $connections = $this->dbStatus('Threads_connected');
        $slowQueries = $this->dbStatus('Slow_queries');
        $questions = $this->dbStatus('Questions');
        $uptime = $this->dbStatus('Uptime');
        $qps = ($questions !== null && $uptime > 0) ? round($questions / $uptime, 2) : null;

        $status = 'healthy';
        if ($diskUsage !== null && $diskUsage >= 95) $status = 'critical';
        elseif ($connections === null) $status = 'degraded';

        return [
            'server_health' => [
                'cpu_load_1min' => $load ? round($load[0], 2) : null,
                'memory_usage' => $memoryUsage,
                'disk_usage' => $diskUsage,
                'disk_free_bytes' => $diskFree ?: null,
                'status' => $status,
            ],
            'database_metrics' => [
                'connections' => $connections !== null ? (int) $connections : null,
                'query_per_second' => $qps,
                'slow_queries' => $slowQueries !== null ? (int) $slowQueries : null,
                'uptime_seconds' => $uptime !== null ? (int) $uptime : null,
            ],
            'application_metrics' => [
                'maintenance_mode' => app()->isDownForMaintenance(),
                'queue_connection' => config('queue.default'),
                'cache_driver' => config('cache.default'),
            ],
        ];
    }

    /**
     * Get performance analytics from live database counters and the
     * queue tables (when they exist). Response-time percentiles are not
     * measured anywhere in this app, so they are reported as null
     * instead of invented.
     */
    private function getPerformanceAnalytics($startDate, $endDate)
    {
        $questions = $this->dbStatus('Questions');
        $uptime = $this->dbStatus('Uptime');
        $pendingJobs = Schema::hasTable('jobs') ? (int) DB::table('jobs')->count() : 0;
        $failedJobs = Schema::hasTable('failed_jobs') ? (int) DB::table('failed_jobs')->count() : 0;

        return [
            'api_performance' => [
                'queries_per_second' => ($questions !== null && $uptime > 0) ? round($questions / $uptime, 2) : null,
                'slow_queries' => ($v = $this->dbStatus('Slow_queries')) !== null ? (int) $v : null,
                'average_response_time' => null,
                'p95_response_time' => null,
                'note' => 'Response-time percentiles are not measured; no APM is installed.',
            ],
            'queue' => [
                'pending_jobs' => $pendingJobs,
                'failed_jobs' => $failedJobs,
            ],
            'cache_performance' => [
                'driver' => config('cache.default'),
                'hit_rate' => null,
                'note' => 'Cache hit rate is not tracked with the file cache driver.',
            ],
        ];
    }

    /**
     * Get revenue analytics from live paid amounts, grouped by source
     * and by day/month over the requested range.
     */
    private function getRevenueAnalytics($startDate, $endDate)
    {
        $bySource = [];
        $total = 0.0;
        foreach ($this->revenueSources() as $key => [$table, $column]) {
            if (!Schema::hasTable($table)) {
                $bySource[$key] = 0.0;
                continue;
            }
            $sum = (float) DB::table($table)->whereBetween('created_at', [$startDate, $endDate])->sum($column);
            $bySource[$key] = round($sum, 2);
            $total += $sum;
        }

        // Monthly (long range) or daily (short range) trend from real rows.
        $byDay = $startDate->diffInDays($endDate) <= 31;
        $format = $byDay ? '%Y-%m-%d' : '%Y-%m';
        $trend = [];
        foreach ($this->revenueSources() as [$table, $column]) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            $rows = DB::table($table)
                ->selectRaw("DATE_FORMAT(created_at, '{$format}') as bucket, SUM({$column}) as total")
                ->whereBetween('created_at', [$startDate, $endDate])
                ->groupBy('bucket')
                ->pluck('total', 'bucket');
            foreach ($rows as $bucket => $sum) {
                $trend[$bucket] = ($trend[$bucket] ?? 0) + (float) $sum;
            }
        }
        ksort($trend);

        $topHotels = DB::table('bookings')
            ->join('hotels', 'bookings.hotel_id', '=', 'hotels.id')
            ->whereBetween('bookings.created_at', [$startDate, $endDate])
            ->groupBy('hotels.id', 'hotels.name')
            ->selectRaw('hotels.name, SUM(bookings.paid_amount) as revenue')
            ->orderByDesc('revenue')
            ->limit(5)
            ->get()
            ->map(fn ($r) => ['name' => $r->name, 'revenue' => round((float) $r->revenue, 2)])
            ->all();

        $topOwners = DB::table('bookings')
            ->join('owners', 'bookings.owner_id', '=', 'owners.id')
            ->whereBetween('bookings.created_at', [$startDate, $endDate])
            ->groupBy('owners.id', 'owners.firstname', 'owners.lastname')
            ->selectRaw("CONCAT(owners.firstname, ' ', owners.lastname) as name, SUM(bookings.paid_amount) as revenue")
            ->orderByDesc('revenue')
            ->limit(5)
            ->get()
            ->map(fn ($r) => ['name' => trim($r->name), 'revenue' => round((float) $r->revenue, 2)])
            ->all();

        return [
            'total_revenue' => round($total, 2),
            'revenue_by_source' => $bySource,
            'revenue_trend' => [
                'labels' => array_keys($trend),
                'data' => array_values(array_map(fn ($v) => round($v, 2), $trend)),
            ],
            'top_performing' => [
                'top_hotels' => $topHotels,
                'top_owners' => $topOwners,
            ],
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
