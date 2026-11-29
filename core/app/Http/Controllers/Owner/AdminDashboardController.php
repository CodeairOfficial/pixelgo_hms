<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use App\Models\Staff;
use App\Models\Guest;
use App\Models\Review;
use App\Models\MaintenanceTicket;
use App\Models\Restaurant\RestaurantOrder;
use App\Models\Restaurant\RestaurantInventoryItem;
use App\Models\BarOrder;
use App\Models\EventBooking;
use App\Models\ResortBooking;
use App\Models\PaymentLog;
use App\Models\Recommendation;
use App\Models\UpsellingOpportunity;
use App\Models\WebhookDelivery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    /**
     * Get advanced dashboard analytics
     */
    public function advancedAnalytics(Request $request)
    {
        $pageTitle = 'Advanced Analytics Dashboard';
        $timeRange = $request->get('time_range', '7days'); // 7days, 30days, 90days, year
        $activeMode = activeBusinessMode();
        
        // Get date range
        $dateRange = $this->getDateRange($timeRange);
        $startDate = $dateRange['start'];
        $endDate = $dateRange['end'];
        
        // Real-time metrics
        $metrics = $this->getRealTimeMetrics($activeMode);
        
        // Time-series data
        $timeSeries = $this->getTimeSeriesData($activeMode, $startDate, $endDate);
        
        // Performance indicators
        $performance = $this->getPerformanceIndicators($activeMode, $startDate, $endDate);
        
        // Staff performance
        $staffPerformance = $this->getStaffPerformance($startDate, $endDate);
        
        // Guest satisfaction
        $guestSatisfaction = $this->getGuestSatisfaction($startDate, $endDate);
        
        // Inventory status
        $inventoryStatus = $this->getInventoryStatus($activeMode);
        
        // Maintenance status
        $maintenanceStatus = $this->getMaintenanceStatus();
        
        // Revenue analytics
        $revenueAnalytics = $this->getRevenueAnalytics($activeMode, $startDate, $endDate);
        
        // Occupancy analytics (for hotel mode)
        $occupancyAnalytics = [];
        if ($activeMode === 'hotel') {
            $occupancyAnalytics = $this->getOccupancyAnalytics($startDate, $endDate);
        }
        
        // Recommendation performance
        $recommendationPerformance = $this->getRecommendationPerformance($startDate, $endDate);
        
        // Upselling performance
        $upsellingPerformance = $this->getUpsellingPerformance($startDate, $endDate);
        
        // System health
        $systemHealth = $this->getSystemHealth();
        
        return view('owner.dashboard.advanced', compact(
            'pageTitle',
            'metrics',
            'timeSeries',
            'performance',
            'staffPerformance',
            'guestSatisfaction',
            'inventoryStatus',
            'maintenanceStatus',
            'revenueAnalytics',
            'occupancyAnalytics',
            'recommendationPerformance',
            'upsellingPerformance',
            'systemHealth',
            'timeRange'
        ));
    }

    /**
     * Get real-time metrics
     */
    private function getRealTimeMetrics(string $mode): array
    {
        $cacheKey = "dashboard_metrics_{$mode}_" . date('Y-m-d-H');
        
        return Cache::remember($cacheKey, 300, function () use ($mode) {
            $metrics = [];
            
            switch ($mode) {
                case 'hotel':
                    $metrics = [
                        'total_bookings' => Booking::currentOwner()->count(),
                        'active_bookings' => Booking::currentOwner()->active()->count(),
                        'occupied_rooms' => Booking::currentOwner()->active()->whereDate('check_in', '<=', now())->whereDate('check_out', '>=', now())->count(),
                        'available_rooms' => Room::currentOwner()->active()->count() - Booking::currentOwner()->active()->whereDate('check_in', '<=', now())->whereDate('check_out', '>=', now())->count(),
                        'pending_checkins' => Booking::currentOwner()->active()->KeyNotGiven()->whereDate('check_in', '<=', now())->count(),
                        'delayed_checkouts' => Booking::currentOwner()->delayedCheckout()->count(),
                        'today_revenue' => PaymentLog::currentOwner()->whereDate('created_at', today())->sum('amount'),
                        'month_revenue' => PaymentLog::currentOwner()->whereMonth('created_at', now()->month)->sum('amount'),
                    ];
                    break;
                    
                case 'restaurant':
                    $metrics = [
                        'today_orders' => RestaurantOrder::currentOwner()->whereDate('created_at', today())->count(),
                        'today_revenue' => RestaurantOrder::currentOwner()->whereDate('created_at', today())->sum('paid_amount'),
                        'open_orders' => RestaurantOrder::currentOwner()->where('status', 'open')->count(),
                        'low_stock_items' => RestaurantInventoryItem::currentOwner()->whereNotNull('min_stock_alert')->whereColumn('current_qty', '<=', 'min_stock_alert')->count(),
                        'total_inventory_value' => RestaurantInventoryItem::currentOwner()->sum(DB::raw('current_qty * cost_per_unit')),
                        'month_revenue' => RestaurantOrder::currentOwner()->whereMonth('created_at', now()->month)->sum('paid_amount'),
                        'average_order_value' => RestaurantOrder::currentOwner()->whereDate('created_at', today())->avg('paid_amount') ?? 0,
                        'top_selling_items' => $this->getTopSellingItems('restaurant', 5),
                    ];
                    break;
                    
                case 'bar':
                    $metrics = [
                        'today_orders' => BarOrder::currentOwner()->whereDate('created_at', today())->count(),
                        'today_revenue' => BarOrder::currentOwner()->whereDate('created_at', today())->sum('paid_amount'),
                        'open_orders' => BarOrder::currentOwner()->where('status', 'open')->count(),
                        'low_stock_items' => \App\Models\BarItem::currentOwner()->where('stock_qty', '<=', 5)->count(),
                        'month_revenue' => BarOrder::currentOwner()->whereMonth('created_at', now()->month)->sum('paid_amount'),
                        'average_order_value' => BarOrder::currentOwner()->whereDate('created_at', today())->avg('paid_amount') ?? 0,
                    ];
                    break;
                    
                case 'banquet':
                    $metrics = [
                        'today_events' => EventBooking::currentOwner()->whereDate('event_date', today())->count(),
                        'upcoming_events' => EventBooking::currentOwner()->where('event_date', '>=', today())->count(),
                        'today_revenue' => EventBooking::currentOwner()->whereDate('event_date', today())->sum('paid_amount'),
                        'month_revenue' => EventBooking::currentOwner()->whereMonth('event_date', now()->month)->sum('paid_amount'),
                        'total_capacity' => \App\Models\EventHall::currentOwner()->sum('capacity'),
                        'average_event_value' => EventBooking::currentOwner()->whereDate('event_date', today())->avg('paid_amount') ?? 0,
                    ];
                    break;
                    
                case 'resort':
                    $metrics = [
                        'active_bookings' => ResortBooking::currentOwner()->where('date', '>=', today())->count(),
                        'today_guests' => ResortBooking::currentOwner()->whereDate('date', today())->sum(DB::raw('total_adults + total_kids')),
                        'today_revenue' => ResortBooking::currentOwner()->whereDate('date', today())->sum('paid_amount'),
                        'month_revenue' => ResortBooking::currentOwner()->whereMonth('date', now()->month)->sum('paid_amount'),
                        'total_capacity' => \App\Models\ResortPackage::currentOwner()->sum('capacity'),
                        'occupancy_rate' => $this->calculateResortOccupancy(),
                    ];
                    break;
            }
            
            // Add common metrics
            $metrics['total_staff'] = Staff::currentOwner()->count();
            $metrics['active_maintenance'] = MaintenanceTicket::currentOwner()->where('status', 'in_progress')->count();
            $metrics['pending_reviews'] = Review::currentOwner()->where('status', 'pending')->count();
            $metrics['total_guests'] = Guest::currentOwner()->count();
            
            return $metrics;
        });
    }

    /**
     * Get time series data for charts
     */
    private function getTimeSeriesData(string $mode, Carbon $startDate, Carbon $endDate): array
    {
        $data = [];
        $days = $startDate->diffInDays($endDate);
        
        // Revenue trend
        $revenueTrend = [];
        $bookingTrend = [];
        
        for ($i = 0; $i <= $days; $i++) {
            $date = $startDate->copy()->addDays($i);
            $dateStr = $date->format('Y-m-d');
            
            // Revenue for the day
            $revenue = PaymentLog::currentOwner()
                ->whereDate('created_at', $date)
                ->sum('amount');
            
            $revenueTrend[$dateStr] = $revenue;
            
            // Bookings for the day
            $bookings = Booking::currentOwner()
                ->whereDate('created_at', $date)
                ->count();
            
            $bookingTrend[$dateStr] = $bookings;
        }
        
        $data['revenue_trend'] = $revenueTrend;
        $data['booking_trend'] = $bookingTrend;
        
        // Monthly comparison
        $currentMonth = now()->month;
        $previousMonth = now()->subMonth()->month;
        
        $data['monthly_comparison'] = [
            'current_month' => [
                'revenue' => PaymentLog::currentOwner()->whereMonth('created_at', $currentMonth)->sum('amount'),
                'bookings' => Booking::currentOwner()->whereMonth('created_at', $currentMonth)->count(),
                'guests' => Guest::currentOwner()->whereMonth('created_at', $currentMonth)->count(),
            ],
            'previous_month' => [
                'revenue' => PaymentLog::currentOwner()->whereMonth('created_at', $previousMonth)->sum('amount'),
                'bookings' => Booking::currentOwner()->whereMonth('created_at', $previousMonth)->count(),
                'guests' => Guest::currentOwner()->whereMonth('created_at', $previousMonth)->count(),
            ]
        ];
        
        // Hourly distribution (for today)
        if ($days <= 1) {
            $hourlyData = [];
            for ($hour = 0; $hour < 24; $hour++) {
                $hourStart = today()->setHour($hour);
                $hourEnd = today()->setHour($hour)->addHour();
                
                $hourlyBookings = Booking::currentOwner()
                    ->whereBetween('created_at', [$hourStart, $hourEnd])
                    ->count();
                
                $hourlyRevenue = PaymentLog::currentOwner()
                    ->whereBetween('created_at', [$hourStart, $hourEnd])
                    ->sum('amount');
                
                $hourlyData[$hour] = [
                    'bookings' => $hourlyBookings,
                    'revenue' => $hourlyRevenue,
                ];
            }
            $data['hourly_distribution'] = $hourlyData;
        }
        
        return $data;
    }

    /**
     * Get performance indicators
     */
    private function getPerformanceIndicators(string $mode, Carbon $startDate, Carbon $endDate): array
    {
        $indicators = [];
        
        // Occupancy rate (for hotel mode)
        if ($mode === 'hotel') {
            $totalRooms = Room::currentOwner()->active()->count();
            $occupiedRooms = Booking::currentOwner()
                ->active()
                ->whereDate('check_in', '<=', now())
                ->whereDate('check_out', '>=', now())
                ->count();
            
            $indicators['occupancy_rate'] = $totalRooms > 0 ? ($occupiedRooms / $totalRooms) * 100 : 0;
            $indicators['occupancy_trend'] = $this->calculateOccupancyTrend($startDate, $endDate);
        }
        
        // Revenue per available room (RevPAR)
        if ($mode === 'hotel') {
            $totalRevenue = PaymentLog::currentOwner()
                ->whereBetween('created_at', [$startDate, $endDate])
                ->sum('amount');
            
            $totalRooms = Room::currentOwner()->active()->count();
            $days = $startDate->diffInDays($endDate) + 1;
            
            $indicators['revpar'] = $totalRooms > 0 ? $totalRevenue / ($totalRooms * $days) : 0;
        }
        
        // Average daily rate (ADR)
        if ($mode === 'hotel') {
            $totalRevenue = PaymentLog::currentOwner()
                ->whereBetween('created_at', [$startDate, $endDate])
                ->sum('amount');
            
            $totalBookings = Booking::currentOwner()
                ->whereBetween('created_at', [$startDate, $endDate])
                ->count();
            
            $indicators['adr'] = $totalBookings > 0 ? $totalRevenue / $totalBookings : 0;
        }
        
        // Customer satisfaction score
        $totalReviews = Review::currentOwner()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();
        
        $positiveReviews = Review::currentOwner()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('rating', '>=', 4)
            ->count();
        
        $indicators['customer_satisfaction'] = $totalReviews > 0 ? ($positiveReviews / $totalReviews) * 100 : 0;
        
        // Staff efficiency
        $totalStaff = Staff::currentOwner()->count();
        $totalTasks = \App\Models\HousekeepingTask::currentOwner()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();
        
        $completedTasks = \App\Models\HousekeepingTask::currentOwner()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->count();
        
        $indicators['staff_efficiency'] = $totalTasks > 0 ? ($completedTasks / $totalTasks) * 100 : 0;
        $indicators['tasks_per_staff'] = $totalStaff > 0 ? $totalTasks / $totalStaff : 0;
        
        // Inventory turnover rate
        if ($mode === 'restaurant' || $mode === 'bar') {
            $inventoryClass = $mode === 'restaurant' ? RestaurantInventoryItem::class : \App\Models\BarItem::class;
            
            $totalInventoryValue = $inventoryClass::currentOwner()->sum(DB::raw('current_qty * cost_per_unit'));
            $totalSales = $mode === 'restaurant' 
                ? RestaurantOrder::currentOwner()->whereBetween('created_at', [$startDate, $endDate])->sum('paid_amount')
                : BarOrder::currentOwner()->whereBetween('created_at', [$startDate, $endDate])->sum('paid_amount');
            
            $indicators['inventory_turnover'] = $totalInventoryValue > 0 ? $totalSales / $totalInventoryValue : 0;
        }
        
        return $indicators;
    }

    /**
     * Get staff performance metrics
     */
    private function getStaffPerformance(Carbon $startDate, Carbon $endDate): array
    {
        $staffPerformance = [];
        
        $staffMembers = Staff::currentOwner()
            ->with(['role', 'department'])
            ->limit(10)
            ->get();
        
        foreach ($staffMembers as $staff) {
            // Tasks completed
            $tasksCompleted = \App\Models\HousekeepingTask::currentOwner()
                ->where('assigned_staff_id', $staff->id)
                ->whereBetween('completed_at', [$startDate, $endDate])
                ->where('status', 'completed')
                ->count();
            
            // Tasks assigned
            $tasksAssigned = \App\Models\HousekeepingTask::currentOwner()
                ->where('assigned_staff_id', $staff->id)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->count();
            
            // Average completion time
            $avgCompletionTime = \App\Models\HousekeepingTask::currentOwner()
                ->where('assigned_staff_id', $staff->id)
                ->where('status', 'completed')
                ->whereBetween('completed_at', [$startDate, $endDate])
                ->avg(DB::raw('TIMESTAMPDIFF(MINUTE, created_at, completed_at)')) ?? 0;
            
            // Guest ratings (if applicable)
            $guestRatings = \App\Models\StaffRating::where('staff_id', $staff->id)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->avg('rating') ?? 0;
            
            $staffPerformance[] = [
                'id' => $staff->id,
                'name' => $staff->name,
                'role' => $staff->role->name ?? 'N/A',
                'department' => $staff->department->name ?? 'N/A',
                'tasks_assigned' => $tasksAssigned,
                'tasks_completed' => $tasksCompleted,
                'completion_rate' => $tasksAssigned > 0 ? ($tasksCompleted / $tasksAssigned) * 100 : 0,
                'avg_completion_time' => round($avgCompletionTime, 2),
                'guest_rating' => round($guestRatings, 1),
                'performance_score' => $this->calculateStaffPerformanceScore($tasksCompleted, $tasksAssigned, $avgCompletionTime, $guestRatings),
            ];
        }
        
        // Sort by performance score
        usort($staffPerformance, function ($a, $b) {
            return $b['performance_score'] <=> $a['performance_score'];
        });
        
        return $staffPerformance;
    }

    /**
     * Calculate staff performance score
     */
    private function calculateStaffPerformanceScore(int $completed, int $assigned, float $avgTime, float $rating): float
    {
        $completionRate = $assigned > 0 ? ($completed / $assigned) * 100 : 0;
        
        // Normalize average time (lower is better)
        $timeScore = $avgTime > 0 ? max(0, 100 - ($avgTime / 60)) : 100; // Assuming 60 minutes as baseline
        
        // Weighted score
        $score = ($completionRate * 0.4) + ($timeScore * 0.3) + ($rating * 20 * 0.3); // Rating out of 5, multiplied by 20 to get percentage
        
        return round($score, 2);
    }

    /**
     * Get guest satisfaction metrics
     */
    private function getGuestSatisfaction(Carbon $startDate, Carbon $endDate): array
    {
        $satisfaction = [];
        
        // Overall ratings
        $reviews = Review::currentOwner()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();
        
        $totalReviews = $reviews->count();
        $averageRating = $reviews->avg('rating') ?? 0;
        
        // Rating distribution
        $ratingDistribution = [
            5 => $reviews->where('rating', 5)->count(),
            4 => $reviews->where('rating', 4)->count(),
            3 => $reviews->where('rating', 3)->count(),
            2 => $reviews->where('rating', 2)->count(),
            1 => $reviews->where('rating', 1)->count(),
        ];
        
        // Sentiment analysis (simplified)
        $positiveReviews = $reviews->where('rating', '>=', 4)->count();
        $neutralReviews = $reviews->where('rating', 3)->count();
        $negativeReviews = $reviews->where('rating', '<=', 2)->count();
        
        // Common issues
        $commonIssues = $reviews->where('rating', '<=', 3)
            ->pluck('comment')
            ->filter()
            ->take(10)
            ->toArray();
        
        // Response rate
        $reviewsWithResponse = $reviews->whereNotNull('response')->count();
        $responseRate = $totalReviews > 0 ? ($reviewsWithResponse / $totalReviews) * 100 : 0;
        
        // Trend
        $previousPeriodReviews = Review::currentOwner()
            ->whereBetween('created_at', [$startDate->copy()->subDays(30), $endDate->copy()->subDays(30)])
            ->get();
        
        $previousAverageRating = $previousPeriodReviews->avg('rating') ?? 0;
        $ratingTrend = $averageRating - $previousAverageRating;
        
        $satisfaction = [
            'total_reviews' => $totalReviews,
            'average_rating' => round($averageRating, 1),
            'rating_distribution' => $ratingDistribution,
            'positive_reviews' => $positiveReviews,
            'neutral_reviews' => $neutralReviews,
            'negative_reviews' => $negativeReviews,
            'sentiment_score' => $totalReviews > 0 ? ($positiveReviews / $totalReviews) * 100 : 0,
            'response_rate' => round($responseRate, 2),
            'rating_trend' => round($ratingTrend, 2),
            'common_issues' => $commonIssues,
            'top_positive_feedback' => $reviews->where('rating', 5)->pluck('comment')->filter()->take(5)->toArray(),
        ];
        
        return $satisfaction;
    }

    /**
     * Get inventory status
     */
    private function getInventoryStatus(string $mode): array
    {
        $inventory = [];
        
        if ($mode === 'restaurant') {
            $items = RestaurantInventoryItem::currentOwner()
                ->with(['category'])
                ->orderBy('current_qty')
                ->limit(20)
                ->get();
            
            foreach ($items as $item) {
                $inventory[] = [
                    'id' => $item->id,
                    'name' => $item->name,
                    'category' => $item->category->name ?? 'Uncategorized',
                    'current_qty' => $item->current_qty,
                    'unit' => $item->unit,
                    'min_stock_alert' => $item->min_stock_alert,
                    'status' => $item->min_stock_alert && $item->current_qty <= $item->min_stock_alert ? 'low' : ($item->current_qty == 0 ? 'out' : 'ok'),
                    'value' => $item->current_qty * $item->cost_per_unit,
                ];
            }
        } elseif ($mode === 'bar') {
            $items = \App\Models\BarItem::currentOwner()
                ->orderBy('stock_qty')
                ->limit(20)
                ->get();
            
            foreach ($items as $item) {
                $inventory[] = [
                    'id' => $item->id,
                    'name' => $item->name,
                    'category' => $item->category->name ?? 'Uncategorized',
                    'current_qty' => $item->stock_qty,
                    'unit' => 'bottle',
                    'min_stock_alert' => 5,
                    'status' => $item->stock_qty <= 5 ? 'low' : ($item->stock_qty == 0 ? 'out' : 'ok'),
                    'value' => $item->stock_qty * $item->price,
                ];
            }
        }
        
        // Summary
        $totalItems = count($inventory);
        $lowStockItems = count(array_filter($inventory, fn($item) => $item['status'] === 'low'));
        $outOfStockItems = count(array_filter($inventory, fn($item) => $item['status'] === 'out'));
        $totalValue = array_sum(array_column($inventory, 'value'));
        
        return [
            'items' => $inventory,
            'summary' => [
                'total_items' => $totalItems,
                'low_stock' => $lowStockItems,
                'out_of_stock' => $outOfStockItems,
                'in_stock' => $totalItems - $lowStockItems - $outOfStockItems,
                'total_value' => $totalValue,
            ]
        ];
    }

    /**
     * Get maintenance status
     */
    private function getMaintenanceStatus(): array
    {
        $tickets = MaintenanceTicket::currentOwner()
            ->with(['room', 'assignedStaff'])
            ->orderBy('priority', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        $summary = [
            'total' => MaintenanceTicket::currentOwner()->count(),
            'open' => MaintenanceTicket::currentOwner()->where('status', 'open')->count(),
            'in_progress' => MaintenanceTicket::currentOwner()->where('status', 'in_progress')->count(),
            'resolved' => MaintenanceTicket::currentOwner()->where('status', 'resolved')->count(),
            'closed' => MaintenanceTicket::currentOwner()->where('status', 'closed')->count(),
        ];
        
        // Average resolution time (S5: maintenance_tickets has closed_at,
        // not resolved_at — resolution time is measured to closure).
        $resolvedTickets = MaintenanceTicket::currentOwner()
            ->where('status', 'resolved')
            ->whereNotNull('closed_at')
            ->whereNotNull('created_at')
            ->get();

        $totalResolutionTime = 0;
        foreach ($resolvedTickets as $ticket) {
            $totalResolutionTime += $ticket->created_at->diffInHours($ticket->closed_at);
        }
        
        $avgResolutionTime = $resolvedTickets->count() > 0 ? $totalResolutionTime / $resolvedTickets->count() : 0;
        
        return [
            'tickets' => $tickets,
            'summary' => $summary,
            'avg_resolution_time' => round($avgResolutionTime, 2),
            'priority_distribution' => [
                'high' => MaintenanceTicket::currentOwner()->where('priority', 'high')->count(),
                'medium' => MaintenanceTicket::currentOwner()->where('priority', 'medium')->count(),
                'low' => MaintenanceTicket::currentOwner()->where('priority', 'low')->count(),
            ]
        ];
    }

    /**
     * Get revenue analytics
     */
    private function getRevenueAnalytics(string $mode, Carbon $startDate, Carbon $endDate): array
    {
        $revenueData = [];
        
        // Daily revenue
        $dailyRevenue = PaymentLog::currentOwner()
            ->selectRaw('DATE(created_at) as date, SUM(amount) as revenue')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('revenue', 'date')
            ->toArray();
        
        // Revenue by payment method. payment_logs has no
        // payment_method column; gateway_name is the real grouping.
        $revenueByMethod = PaymentLog::currentOwner()
            ->selectRaw('gateway_name, SUM(amount) as revenue')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('gateway_name')
            ->orderBy('revenue', 'desc')
            ->get()
            ->pluck('revenue', 'gateway_name')
            ->toArray();
        
        // Revenue by service type
        $revenueByService = [];
        if ($mode === 'hotel') {
            // bookings has no room_type or total_amount column;
            // revenue by room type comes from the booked_rooms join,
            // summed on the booking's base_total_amount. The booking
            // ids are scoped first so the scope's unqualified
            // owner_id/hotel_id wheres never meet the join.
            $bookingIds = Booking::currentOwner()
                ->whereBetween('created_at', [$startDate, $endDate])
                ->pluck('id');
            $revenueByService = \Illuminate\Support\Facades\DB::table('booked_rooms')
                ->join('bookings', 'bookings.id', '=', 'booked_rooms.booking_id')
                ->leftJoin('room_types', 'room_types.id', '=', 'booked_rooms.room_type_id')
                ->whereIn('booked_rooms.booking_id', $bookingIds)
                ->selectRaw('room_types.name as room_type, SUM(bookings.base_total_amount) as revenue')
                ->groupBy('room_types.name')
                ->orderBy('revenue', 'desc')
                ->get()
                ->pluck('revenue', 'room_type')
                ->toArray();
        } elseif ($mode === 'restaurant') {
            // restaurant_orders has no order_type column; mode is
            // the real grouping (dine_in / takeaway / room_delivery).
            $revenueByService = RestaurantOrder::currentOwner()
                ->selectRaw('mode, SUM(paid_amount) as revenue')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->groupBy('mode')
                ->orderBy('revenue', 'desc')
                ->get()
                ->pluck('revenue', 'mode')
                ->toArray();
        }
        
        // Top revenue sources
        $topRevenueSources = [];
        if ($mode === 'hotel') {
            // bookings has no room_id or total_amount column, and
            // Booking has no room relation; revenue per room comes
            // from the booked_rooms join, summed on the booking's
            // base_total_amount. The booking ids are scoped first so
            // the scope's unqualified owner_id/hotel_id wheres never
            // meet the join.
            $bookingIds = Booking::currentOwner()
                ->whereBetween('created_at', [$startDate, $endDate])
                ->pluck('id');
            $topRevenueSources = \Illuminate\Support\Facades\DB::table('booked_rooms')
                ->join('bookings', 'bookings.id', '=', 'booked_rooms.booking_id')
                ->join('rooms', 'rooms.id', '=', 'booked_rooms.room_id')
                ->leftJoin('room_types', 'room_types.id', '=', 'booked_rooms.room_type_id')
                ->whereIn('booked_rooms.booking_id', $bookingIds)
                ->selectRaw('rooms.id as room_id, rooms.room_number as room_number, room_types.name as type_name, SUM(bookings.base_total_amount) as revenue, COUNT(DISTINCT bookings.id) as bookings')
                ->groupBy('rooms.id', 'rooms.room_number', 'room_types.name')
                ->orderBy('revenue', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($row) {
                    return [
                        'room' => $row->room_number ?? 'Unknown',
                        'type' => $row->type_name ?? 'Unknown',
                        'revenue' => (float) $row->revenue,
                        'bookings' => (int) $row->bookings,
                    ];
                })
                ->toArray();
        }
        
        return [
            'daily_revenue' => $dailyRevenue,
            'by_payment_method' => $revenueByMethod,
            'by_service_type' => $revenueByService,
            'top_revenue_sources' => $topRevenueSources,
            'total_revenue' => array_sum($dailyRevenue),
            'average_daily_revenue' => count($dailyRevenue) > 0 ? array_sum($dailyRevenue) / count($dailyRevenue) : 0,
            'growth_rate' => $this->calculateRevenueGrowthRate($startDate, $endDate),
        ];
    }

    /**
     * Get occupancy analytics (hotel mode only)
     */
    private function getOccupancyAnalytics(Carbon $startDate, Carbon $endDate): array
    {
        $occupancyData = [];
        $days = $startDate->diffInDays($endDate);
        $totalRooms = Room::currentOwner()->active()->count();
        
        for ($i = 0; $i <= $days; $i++) {
            $date = $startDate->copy()->addDays($i);
            $dateStr = $date->format('Y-m-d');
            
            $occupiedRooms = Booking::currentOwner()
                ->active()
                ->whereDate('check_in', '<=', $date)
                ->whereDate('check_out', '>=', $date)
                ->count();
            
            $occupancyRate = $totalRooms > 0 ? ($occupiedRooms / $totalRooms) * 100 : 0;
            
            $occupancyData[$dateStr] = [
                'occupied' => $occupiedRooms,
                'available' => $totalRooms - $occupiedRooms,
                'occupancy_rate' => $occupancyRate,
            ];
        }
        
        // Room type occupancy
        $roomTypeOccupancy = [];
        $roomTypes = \App\Models\RoomType::currentOwner()->get();
        
        foreach ($roomTypes as $type) {
            $typeRooms = Room::currentOwner()->where('room_type_id', $type->id)->count();
            $typeOccupied = Booking::currentOwner()
                ->active()
                ->whereHas('room', function ($query) use ($type) {
                    $query->where('room_type_id', $type->id);
                })
                ->whereDate('check_in', '<=', now())
                ->whereDate('check_out', '>=', now())
                ->count();
            
            $roomTypeOccupancy[$type->name] = [
                'total' => $typeRooms,
                'occupied' => $typeOccupied,
                'occupancy_rate' => $typeRooms > 0 ? ($typeOccupied / $typeRooms) * 100 : 0,
            ];
        }
        
        return [
            'daily_occupancy' => $occupancyData,
            'room_type_occupancy' => $roomTypeOccupancy,
            'current_occupancy' => $occupancyData[now()->format('Y-m-d')] ?? ['occupied' => 0, 'available' => $totalRooms, 'occupancy_rate' => 0],
            'average_occupancy' => count($occupancyData) > 0 ? array_sum(array_column($occupancyData, 'occupancy_rate')) / count($occupancyData) : 0,
        ];
    }

    /**
     * Get recommendation performance
     */
    private function getRecommendationPerformance(Carbon $startDate, Carbon $endDate): array
    {
        try {
            $recommendations = Recommendation::whereBetween('created_at', [$startDate, $endDate])->get();

            $total = $recommendations->count();
            $clicked = $recommendations->whereNotNull('displayed_at')->count();
            $converted = $recommendations->whereNotNull('accepted_at')->count();

            return [
                'total_recommendations' => $total,
                'clicked' => $clicked,
                'converted' => $converted,
                'click_rate' => $total > 0 ? ($clicked / $total) * 100 : 0,
                'conversion_rate' => $clicked > 0 ? ($converted / $clicked) * 100 : 0,
                'average_confidence' => $recommendations->avg('confidence_score') ?? 0,
                'by_model' => Recommendation::whereBetween('created_at', [$startDate, $endDate])
                    ->with('model')
                    ->selectRaw('model_id, COUNT(*) as count, AVG(confidence_score) as avg_confidence')
                    ->groupBy('model_id')
                    ->get()
                    ->map(function ($item) {
                        return [
                            'model' => $item->model->name ?? 'Unknown',
                            'count' => $item->count,
                            'avg_confidence' => $item->avg_confidence,
                        ];
                    })
                    ->toArray(),
            ];
        } catch (\Exception $e) {
            return [
                'total_recommendations' => 0,
                'clicked' => 0,
                'converted' => 0,
                'click_rate' => 0,
                'conversion_rate' => 0,
                'average_score' => 0,
                'average_confidence' => 0,
                'by_model' => [],
            ];
        }
    }

    /**
     * Get upselling performance
     */
    private function getUpsellingPerformance(Carbon $startDate, Carbon $endDate): array
    {
        try {
            $opportunities = UpsellingOpportunity::whereBetween('created_at', [$startDate, $endDate])->get();
            
            $total = $opportunities->count();
            $presented = $opportunities->whereNotNull('presented_at')->count();
            $accepted = $opportunities->where('status', 'accepted')->count();
            $rejected = $opportunities->where('status', 'rejected')->count();
            
            $revenue = $opportunities->where('status', 'accepted')->sum('potential_revenue');
            
            return [
                'total_opportunities' => $total,
                'presented' => $presented,
                'accepted' => $accepted,
                'rejected' => $rejected,
                'presentation_rate' => $total > 0 ? ($presented / $total) * 100 : 0,
                'conversion_rate' => $presented > 0 ? ($accepted / $presented) * 100 : 0,
                'total_revenue' => $revenue,
                'average_revenue_per_opportunity' => $total > 0 ? $revenue / $total : 0,
                'by_type' => UpsellingOpportunity::whereBetween('created_at', [$startDate, $endDate])
                    ->selectRaw('opportunity_type, COUNT(*) as count, SUM(potential_revenue) as revenue')
                    ->groupBy('opportunity_type')
                    ->get()
                    ->keyBy('opportunity_type')
                    ->toArray(),
            ];
        } catch (\Exception $e) {
            return [
                'total_opportunities' => 0,
                'presented' => 0,
                'accepted' => 0,
                'rejected' => 0,
                'presentation_rate' => 0,
                'conversion_rate' => 0,
                'total_revenue' => 0,
                'average_revenue_per_opportunity' => 0,
                'by_type' => [],
            ];
        }
    }

    /**
     * Get system health metrics
     */
    private function getSystemHealth(): array
    {
        $health = [];
        
        // Database health
        try {
            DB::connection()->getPdo();
            $health['database'] = 'healthy';
            $health['database_connection'] = true;
        } catch (\Exception $e) {
            $health['database'] = 'unhealthy';
            $health['database_connection'] = false;
            $health['database_error'] = $e->getMessage();
        }
        
        // Cache health
        try {
            Cache::put('health_check', 'ok', 10);
            $health['cache'] = Cache::get('health_check') === 'ok' ? 'healthy' : 'unhealthy';
            $health['cache_connection'] = true;
        } catch (\Exception $e) {
            $health['cache'] = 'unhealthy';
            $health['cache_connection'] = false;
            $health['cache_error'] = $e->getMessage();
        }
        
        // Storage health
        try {
            $disk = \Storage::disk('local');
            $health['storage'] = $disk ? 'healthy' : 'unhealthy';
            $health['storage_writable'] = is_writable(storage_path());
        } catch (\Exception $e) {
            $health['storage'] = 'unhealthy';
            $health['storage_writable'] = false;
            $health['storage_error'] = $e->getMessage();
        }
        
        // Queue health
        $health['queue_driver'] = config('queue.default');
        $health['queue_connections'] = count(config('queue.connections', []));
        
        // Webhook health
        try {
            $webhookDeliveries = WebhookDelivery::where('created_at', '>=', now()->subHour())
                ->where('status', 'failed')
                ->count();
            
            $totalDeliveries = WebhookDelivery::where('created_at', '>=', now()->subHour())->count();
            
            $health['webhook_success_rate'] = $totalDeliveries > 0
                ? (($totalDeliveries - $webhookDeliveries) / $totalDeliveries) * 100
                : 100;
            $health['webhook_failed_recently'] = $webhookDeliveries;
        } catch (\Exception $e) {
            $health['webhook_success_rate'] = 0;
            $health['webhook_failed_recently'] = 0;
            $health['webhook_error'] = $e->getMessage();
        }
        
        // System metrics
        $health['memory_usage'] = round(memory_get_usage(true) / 1024 / 1024, 2) . ' MB';
        $health['peak_memory_usage'] = round(memory_get_peak_usage(true) / 1024 / 1024, 2) . ' MB';
        $health['execution_time'] = round(microtime(true) - LARAVEL_START, 4) . ' seconds';
        
        // Uptime
        $health['server_time'] = now()->toDateTimeString();
        $health['timezone'] = config('app.timezone');
        
        return $health;
    }

    /**
     * Get date range based on time range parameter
     */
    private function getDateRange(string $timeRange): array
    {
        $endDate = now();
        
        switch ($timeRange) {
            case '7days':
                $startDate = now()->subDays(7);
                break;
            case '30days':
                $startDate = now()->subDays(30);
                break;
            case '90days':
                $startDate = now()->subDays(90);
                break;
            case 'year':
                $startDate = now()->subYear();
                break;
            default:
                $startDate = now()->subDays(7);
                break;
        }
        
        return [
            'start' => $startDate,
            'end' => $endDate,
        ];
    }

    /**
     * Calculate occupancy trend
     */
    private function calculateOccupancyTrend(Carbon $startDate, Carbon $endDate): float
    {
        $days = $startDate->diffInDays($endDate);
        if ($days < 2) {
            return 0;
        }
        
        $midPoint = $startDate->copy()->addDays(floor($days / 2));
        
        // First half occupancy
        $firstHalfOccupied = Booking::currentOwner()
            ->active()
            ->whereDate('check_in', '<=', $midPoint)
            ->whereDate('check_out', '>=', $startDate)
            ->count();
        
        $firstHalfTotal = Room::currentOwner()->active()->count();
        $firstHalfRate = $firstHalfTotal > 0 ? ($firstHalfOccupied / $firstHalfTotal) * 100 : 0;
        
        // Second half occupancy
        $secondHalfOccupied = Booking::currentOwner()
            ->active()
            ->whereDate('check_in', '<=', $endDate)
            ->whereDate('check_out', '>=', $midPoint)
            ->count();
        
        $secondHalfTotal = Room::currentOwner()->active()->count();
        $secondHalfRate = $secondHalfTotal > 0 ? ($secondHalfOccupied / $secondHalfTotal) * 100 : 0;
        
        return $secondHalfRate - $firstHalfRate;
    }

    /**
     * Calculate resort occupancy
     */
    private function calculateResortOccupancy(): float
    {
        try {
            $totalCapacity = \App\Models\ResortPackage::currentOwner()->sum('capacity');
            $todayGuests = ResortBooking::currentOwner()
                ->whereDate('date', today())
                ->sum(DB::raw('total_adults + total_kids'));
            
            return $totalCapacity > 0 ? ($todayGuests / $totalCapacity) * 100 : 0;
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Calculate revenue growth rate
     */
    private function calculateRevenueGrowthRate(Carbon $startDate, Carbon $endDate): float
    {
        $days = $startDate->diffInDays($endDate);
        if ($days < 2) {
            return 0;
        }
        
        $midPoint = $startDate->copy()->addDays(floor($days / 2));
        
        // First half revenue
        $firstHalfRevenue = PaymentLog::currentOwner()
            ->whereBetween('created_at', [$startDate, $midPoint])
            ->sum('amount');
        
        // Second half revenue
        $secondHalfRevenue = PaymentLog::currentOwner()
            ->whereBetween('created_at', [$midPoint, $endDate])
            ->sum('amount');
        
        if ($firstHalfRevenue == 0) {
            return $secondHalfRevenue > 0 ? 100 : 0;
        }
        
        return (($secondHalfRevenue - $firstHalfRevenue) / $firstHalfRevenue) * 100;
    }

    /**
     * Get top selling items
     */
    private function getTopSellingItems(string $type, int $limit = 5): array
    {
        if ($type === 'restaurant') {
            return \App\Models\Restaurant\RestaurantOrderItem::currentOwner()
                ->selectRaw('item_id, SUM(qty) as total_qty, SUM(price * qty) as total_revenue')
                ->with('item')
                ->groupBy('item_id')
                ->orderBy('total_qty', 'desc')
                ->limit($limit)
                ->get()
                ->map(function ($item) {
                    return [
                        'name' => $item->item->name ?? 'Unknown',
                        'quantity' => $item->total_qty,
                        'revenue' => $item->total_revenue,
                    ];
                })
                ->toArray();
        }
        
        return [];
    }

    /**
     * Get dashboard data via API
     */
    public function apiAdvancedAnalytics(Request $request)
    {
        $timeRange = $request->get('time_range', '7days');
        $activeMode = activeBusinessMode();
        
        // Get date range
        $dateRange = $this->getDateRange($timeRange);
        $startDate = $dateRange['start'];
        $endDate = $dateRange['end'];
        
        $data = [
            'real_time_metrics' => $this->getRealTimeMetrics($activeMode),
            'time_series_data' => $this->getTimeSeriesData($activeMode, $startDate, $endDate),
            'performance_indicators' => $this->getPerformanceIndicators($activeMode, $startDate, $endDate),
            'staff_performance' => $this->getStaffPerformance($startDate, $endDate),
            'guest_satisfaction' => $this->getGuestSatisfaction($startDate, $endDate),
            'inventory_status' => $this->getInventoryStatus($activeMode),
            'maintenance_status' => $this->getMaintenanceStatus(),
            'revenue_analytics' => $this->getRevenueAnalytics($activeMode, $startDate, $endDate),
            'recommendation_performance' => $this->getRecommendationPerformance($startDate, $endDate),
            'upselling_performance' => $this->getUpsellingPerformance($startDate, $endDate),
            'system_health' => $this->getSystemHealth(),
            'time_range' => $timeRange,
            'active_mode' => $activeMode,
        ];
        
        if ($activeMode === 'hotel') {
            $data['occupancy_analytics'] = $this->getOccupancyAnalytics($startDate, $endDate);
        }
        
        return response()->json([
            'success' => true,
            'data' => $data,
            'timestamp' => now()->toISOString(),
        ]);
    }
}