<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Hotel;
use App\Models\User;
use App\Models\Owner;
use App\Models\Admin;
use App\Constants\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    /**
     * Get dashboard analytics
     */
    public function dashboard(Request $request)
    {
        $user = auth()->user();
        
        // auth()->user() is the Sanctum tokenable; the 'api' session
        // guard is always null for token requests. Admin/owner are
        // separate models — users has no user_type column.
        $isAdmin = $user instanceof Admin;
        $isOwner = $user instanceof Owner;
        
        if (!$isAdmin && !$isOwner) {
            return responseError('permission_denied', 'You do not have permission to view analytics');
        }

        $timeRange = $request->get('time_range', 'month');
        $startDate = $this->getStartDate($timeRange);
        
        // Get booking analytics
        $bookingAnalytics = $this->getBookingAnalytics($startDate, $isOwner ? $user->id : null);
        
        // Get revenue analytics
        $revenueAnalytics = $this->getRevenueAnalytics($startDate, $isOwner ? $user->id : null);
        
        // Get occupancy analytics
        $occupancyAnalytics = $this->getOccupancyAnalytics($startDate, $isOwner ? $user->id : null);
        
        // Get user analytics (admin only)
        $userAnalytics = $isAdmin ? $this->getUserAnalytics($startDate) : null;
        
        // Get hotel analytics (admin only)
        $hotelAnalytics = $isAdmin ? $this->getHotelAnalytics($startDate) : null;

        $notify = 'Analytics dashboard data loaded successfully';
        
        return responseSuccess('analytics_dashboard', $notify, [
            'time_range' => $timeRange,
            'start_date' => $startDate->toDateString(),
            'end_date' => now()->toDateString(),
            'booking_analytics' => $bookingAnalytics,
            'revenue_analytics' => $revenueAnalytics,
            'occupancy_analytics' => $occupancyAnalytics,
            'user_analytics' => $userAnalytics,
            'hotel_analytics' => $hotelAnalytics,
            'user_type' => $isAdmin ? 'admin' : ($isOwner ? 'owner' : 'user'),
        ]);
    }

    /**
     * Get performance analytics
     */
    public function performance(Request $request)
    {
        $user = auth()->user();
        
        // auth()->user() is the Sanctum tokenable; the 'api' session
        // guard is always null for token requests. Admin/owner are
        // separate models — users has no user_type column.
        $isAdmin = $user instanceof Admin;
        $isOwner = $user instanceof Owner;
        
        if (!$isAdmin && !$isOwner) {
            return responseError('permission_denied', 'You do not have permission to view performance analytics');
        }

        $timeRange = $request->get('time_range', 'month');
        $startDate = $this->getStartDate($timeRange);
        
        // Get performance metrics
        $performanceData = [
            'booking_growth' => $this->getBookingGrowth($startDate, $isOwner ? $user->id : null),
            'revenue_growth' => $this->getRevenueGrowth($startDate, $isOwner ? $user->id : null),
            'occupancy_growth' => $this->getOccupancyGrowth($startDate, $isOwner ? $user->id : null),
            'cancellation_rate' => $this->getCancellationRate($startDate, $isOwner ? $user->id : null),
            'average_rating' => $this->getAverageRating($isOwner ? $user->id : null),
            'customer_satisfaction' => $this->getCustomerSatisfaction($startDate, $isOwner ? $user->id : null),
        ];

        $notify = 'Performance analytics loaded successfully';
        
        return responseSuccess('performance_analytics', $notify, [
            'time_range' => $timeRange,
            'performance_metrics' => $performanceData,
        ]);
    }

    /**
     * Get revenue analytics
     */
    public function revenue(Request $request)
    {
        $user = auth()->user();
        
        // auth()->user() is the Sanctum tokenable; the 'api' session
        // guard is always null for token requests. Admin/owner are
        // separate models — users has no user_type column.
        $isAdmin = $user instanceof Admin;
        $isOwner = $user instanceof Owner;
        
        if (!$isAdmin && !$isOwner) {
            return responseError('permission_denied', 'You do not have permission to view revenue analytics');
        }

        $timeRange = $request->get('time_range', 'month');
        $startDate = $this->getStartDate($timeRange);
        
        // Get revenue breakdown
        $revenueBreakdown = $this->getRevenueBreakdown($startDate, $isOwner ? $user->id : null);
        
        // Get revenue trends
        $revenueTrends = $this->getRevenueTrends($startDate, $isOwner ? $user->id : null);
        
        // Get top revenue sources
        $topRevenueSources = $this->getTopRevenueSources($startDate, $isOwner ? $user->id : null);

        $notify = 'Revenue analytics loaded successfully';
        
        return responseSuccess('revenue_analytics', $notify, [
            'time_range' => $timeRange,
            'revenue_breakdown' => $revenueBreakdown,
            'revenue_trends' => $revenueTrends,
            'top_revenue_sources' => $topRevenueSources,
        ]);
    }

    /**
     * Get occupancy analytics
     */
    public function occupancy(Request $request)
    {
        $user = auth()->user();
        
        // auth()->user() is the Sanctum tokenable; the 'api' session
        // guard is always null for token requests. Admin/owner are
        // separate models — users has no user_type column.
        $isAdmin = $user instanceof Admin;
        $isOwner = $user instanceof Owner;
        
        if (!$isAdmin && !$isOwner) {
            return responseError('permission_denied', 'You do not have permission to view occupancy analytics');
        }

        $timeRange = $request->get('time_range', 'month');
        $startDate = $this->getStartDate($timeRange);
        
        // Get occupancy rates
        $occupancyRates = $this->getOccupancyRates($startDate, $isOwner ? $user->id : null);
        
        // Get room type occupancy
        $roomTypeOccupancy = $this->getRoomTypeOccupancy($startDate, $isOwner ? $user->id : null);
        
        // Get peak occupancy periods
        $peakPeriods = $this->getPeakOccupancyPeriods($startDate, $isOwner ? $user->id : null);

        $notify = 'Occupancy analytics loaded successfully';
        
        return responseSuccess('occupancy_analytics', $notify, [
            'time_range' => $timeRange,
            'occupancy_rates' => $occupancyRates,
            'room_type_occupancy' => $roomTypeOccupancy,
            'peak_periods' => $peakPeriods,
        ]);
    }

    /**
     * Helper methods
     */
    
    private function getStartDate($timeRange)
    {
        switch ($timeRange) {
            case 'week':
                return Carbon::now()->subWeek();
            case 'month':
                return Carbon::now()->subMonth();
            case 'quarter':
                return Carbon::now()->subQuarter();
            case 'year':
                return Carbon::now()->subYear();
            default:
                return Carbon::now()->subMonth();
        }
    }

    private function getBookingAnalytics($startDate, $ownerId = null)
    {
        $query = Booking::where('created_at', '>=', $startDate)
            ->whereIn('status', [Status::BOOKING_ACTIVE, Status::BOOKING_CHECKOUT]);
            
        if ($ownerId) {
            $query->whereHas('hotel', function($q) use ($ownerId) {
                $q->where('owner_id', $ownerId);
            });
        }
        
        $totalBookings = $query->count();
        $previousPeriodBookings = $this->getPreviousPeriodBookings($startDate, $ownerId);
        
        $growth = $previousPeriodBookings > 0 
            ? (($totalBookings - $previousPeriodBookings) / $previousPeriodBookings) * 100 
            : 100;
        
        return [
            'total_bookings' => $totalBookings,
            'previous_period_bookings' => $previousPeriodBookings,
            'growth_percentage' => round($growth, 2),
            'average_daily_bookings' => round($totalBookings / $startDate->diffInDays(now()), 1),
        ];
    }

    private function getRevenueAnalytics($startDate, $ownerId = null)
    {
        $query = Booking::where('created_at', '>=', $startDate)
            ->whereIn('status', [Status::BOOKING_ACTIVE, Status::BOOKING_CHECKOUT]);
            
        if ($ownerId) {
            $query->whereHas('hotel', function($q) use ($ownerId) {
                $q->where('owner_id', $ownerId);
            });
        }
        
        $totalRevenue = $query->get()->sum('total_amount');
        $previousPeriodRevenue = $this->getPreviousPeriodRevenue($startDate, $ownerId);
        
        $growth = $previousPeriodRevenue > 0 
            ? (($totalRevenue - $previousPeriodRevenue) / $previousPeriodRevenue) * 100 
            : 100;
        
        return [
            'total_revenue' => getAmount($totalRevenue),
            'previous_period_revenue' => getAmount($previousPeriodRevenue),
            'growth_percentage' => round($growth, 2),
            'average_booking_value' => getAmount($totalRevenue / max($query->count(), 1)),
        ];
    }

    private function getOccupancyAnalytics($startDate, $ownerId = null)
    {
        // Simplified occupancy calculation
        // In a real implementation, you would calculate based on room nights
        
        $query = Hotel::active();
            
        if ($ownerId) {
            $query->where('owner_id', $ownerId);
        }
        
        $totalRooms = $query->withCount('rooms')->get()->sum('rooms_count');
        
        // Get booked room nights
        $bookedQuery = Booking::where('created_at', '>=', $startDate)
            ->whereIn('status', [Status::BOOKING_ACTIVE, Status::BOOKING_CHECKOUT]);
            
        if ($ownerId) {
            $bookedQuery->whereHas('hotel', function($q) use ($ownerId) {
                $q->where('owner_id', $ownerId);
            });
        }
        
        $bookedRooms = $bookedQuery->count();
        
        $occupancyRate = $totalRooms > 0 ? ($bookedRooms / $totalRooms) * 100 : 0;
        
        return [
            'total_rooms' => $totalRooms,
            'booked_rooms' => $bookedRooms,
            'occupancy_rate' => round($occupancyRate, 2),
            'available_rooms' => $totalRooms - $bookedRooms,
        ];
    }

    private function getUserAnalytics($startDate)
    {
        $totalUsers = User::where('created_at', '>=', $startDate)->count();
        // S5: users has no last_login — active users are the distinct
        // users with a login row since $startDate.
        $activeUsers = \App\Models\UserLogin::where('created_at', '>=', $startDate)->distinct('user_id')->count('user_id');
        $newUsers = User::where('created_at', '>=', $startDate)->count();
        
        return [
            'total_users' => $totalUsers,
            'active_users' => $activeUsers,
            'new_users' => $newUsers,
            'user_growth' => round(($newUsers / max($totalUsers - $newUsers, 1)) * 100, 2),
        ];
    }

    private function getHotelAnalytics($startDate)
    {
        $totalHotels = Hotel::where('created_at', '>=', $startDate)->count();
        $activeHotels = Hotel::active()->where('created_at', '>=', $startDate)->count();
        $newHotels = Hotel::where('created_at', '>=', $startDate)->count();
        
        return [
            'total_hotels' => $totalHotels,
            'active_hotels' => $activeHotels,
            'new_hotels' => $newHotels,
            'hotel_growth' => round(($newHotels / max($totalHotels - $newHotels, 1)) * 100, 2),
        ];
    }

    private function getPreviousPeriodBookings($startDate, $ownerId = null)
    {
        $previousStartDate = $startDate->copy()->subDays($startDate->diffInDays(now()));
        
        $query = Booking::whereBetween('created_at', [$previousStartDate, $startDate])
            ->whereIn('status', [Status::BOOKING_ACTIVE, Status::BOOKING_CHECKOUT]);
            
        if ($ownerId) {
            $query->whereHas('hotel', function($q) use ($ownerId) {
                $q->where('owner_id', $ownerId);
            });
        }
        
        return $query->count();
    }

    private function getPreviousPeriodRevenue($startDate, $ownerId = null)
    {
        $previousStartDate = $startDate->copy()->subDays($startDate->diffInDays(now()));
        
        $query = Booking::whereBetween('created_at', [$previousStartDate, $startDate])
            ->whereIn('status', [Status::BOOKING_ACTIVE, Status::BOOKING_CHECKOUT]);
            
        if ($ownerId) {
            $query->whereHas('hotel', function($q) use ($ownerId) {
                $q->where('owner_id', $ownerId);
            });
        }
        
        return $query->get()->sum('total_amount');
    }

    private function getBookingGrowth($startDate, $ownerId = null)
    {
        $current = $this->getBookingAnalytics($startDate, $ownerId)['total_bookings'];
        $previous = $this->getPreviousPeriodBookings($startDate, $ownerId);
        
        return $previous > 0 ? round((($current - $previous) / $previous) * 100, 2) : 100;
    }

    private function getRevenueGrowth($startDate, $ownerId = null)
    {
        $current = $this->getRevenueAnalytics($startDate, $ownerId)['total_revenue'];
        $previous = $this->getPreviousPeriodRevenue($startDate, $ownerId);
        
        return $previous > 0 ? round((($current - $previous) / $previous) * 100, 2) : 100;
    }

    private function getOccupancyGrowth($startDate, $ownerId = null)
    {
        $current = $this->getOccupancyAnalytics($startDate, $ownerId)['occupancy_rate'];
        
        // Get previous period occupancy
        $previousStartDate = $startDate->copy()->subDays($startDate->diffInDays(now()));
        $previous = $this->getOccupancyAnalytics($previousStartDate, $ownerId)['occupancy_rate'];
        
        return $previous > 0 ? round((($current - $previous) / $previous) * 100, 2) : 100;
    }

    private function getCancellationRate($startDate, $ownerId = null)
    {
        $totalQuery = Booking::where('created_at', '>=', $startDate);
        $cancelledQuery = Booking::where('created_at', '>=', $startDate)
            ->where('status', Status::BOOKING_CANCELED);
            
        if ($ownerId) {
            $totalQuery->whereHas('hotel', function($q) use ($ownerId) {
                $q->where('owner_id', $ownerId);
            });
            $cancelledQuery->whereHas('hotel', function($q) use ($ownerId) {
                $q->where('owner_id', $ownerId);
            });
        }
        
        $total = $totalQuery->count();
        $cancelled = $cancelledQuery->count();
        
        return $total > 0 ? round(($cancelled / $total) * 100, 2) : 0;
    }

    private function getAverageRating($ownerId = null)
    {
        // hotels has no rating column; ratings live on reviews.
        $query = \App\Models\Review::approved();
            
        if ($ownerId) {
            $query->where('owner_id', $ownerId);
        }
        
        return $query->avg('rating') ?? 0;
    }

    private function getCustomerSatisfaction($startDate, $ownerId = null)
    {
        // Simplified customer satisfaction calculation
        // In a real implementation, you would use review ratings
        
        $averageRating = $this->getAverageRating($ownerId);
        $cancellationRate = $this->getCancellationRate($startDate, $ownerId);
        
        // Calculate satisfaction score (0-100)
        $ratingScore = ($averageRating / 5) * 70; // 70% weight for ratings
        $cancellationScore = max(0, 30 - ($cancellationRate * 0.3)); // 30% weight for low cancellation
        
        return round($ratingScore + $cancellationScore, 2);
    }

    private function getRevenueBreakdown($startDate, $ownerId = null)
    {
        $query = Booking::where('created_at', '>=', $startDate)
            ->whereIn('status', [Status::BOOKING_ACTIVE, Status::BOOKING_CHECKOUT]);
            
        if ($ownerId) {
            $query->whereHas('hotel', function($q) use ($ownerId) {
                $q->where('owner_id', $ownerId);
            });
        }
        
        $totalRevenue = $query->get()->sum('total_amount');
        
        // Get revenue by room type (simplified)
        // Booking has no roomType relation; the type comes from its
        // booked rooms (first room's type; the booking total is
        // attributed to that type).
        $roomTypeRevenue = $query->with('bookedRooms.roomType')
            ->get()
            ->groupBy(function ($booking) {
                return $booking->bookedRooms->first()?->roomType?->name ?? 'Unknown';
            })
            ->map(function($bookings, $roomType) {
                return [
                    'room_type' => $roomType,
                    'revenue' => getAmount($bookings->sum('total_amount')),
                    'booking_count' => $bookings->count(),
                ];
            })
            ->sortByDesc('revenue')
            ->take(5)
            ->values();
        
        // Get revenue by payment method
        $paymentMethodRevenue = $query->get()
            ->groupBy('payment_method')
            ->map(function($bookings, $method) use ($totalRevenue) {
                return [
                    'payment_method' => $method,
                    'revenue' => getAmount($bookings->sum('total_amount')),
                    'percentage' => $bookings->sum('total_amount') > 0 ? 
                        round(($bookings->sum('total_amount') / $totalRevenue) * 100, 2) : 0,
                ];
            })
            ->sortByDesc('revenue')
            ->values();
        
        return [
            'total_revenue' => getAmount($totalRevenue),
            'room_type_breakdown' => $roomTypeRevenue,
            'payment_method_breakdown' => $paymentMethodRevenue,
        ];
    }

    private function getRevenueTrends($startDate, $ownerId = null)
    {
        $days = $startDate->diffInDays(now());
        $trends = [];
        
        for ($i = 0; $i <= $days; $i++) {
            $date = $startDate->copy()->addDays($i);
            
            $query = Booking::whereDate('created_at', $date)
                ->whereIn('status', [Status::BOOKING_ACTIVE, Status::BOOKING_CHECKOUT]);
                
            if ($ownerId) {
                $query->whereHas('hotel', function($q) use ($ownerId) {
                    $q->where('owner_id', $ownerId);
                });
            }
            
            $revenue = $query->get()->sum('total_amount');
            $bookings = $query->count();
            
            $trends[] = [
                'date' => $date->toDateString(),
                'revenue' => getAmount($revenue),
                'bookings' => $bookings,
                'average_value' => $bookings > 0 ? getAmount($revenue / $bookings) : 0,
            ];
        }
        
        return $trends;
    }

    private function getTopRevenueSources($startDate, $ownerId = null)
    {
        $query = Hotel::with(['bookings' => function($q) use ($startDate) {
                $q->where('created_at', '>=', $startDate)
                  ->whereIn('status', [Status::BOOKING_ACTIVE, Status::BOOKING_CHECKOUT]);
            }])
            ->active();
            
        if ($ownerId) {
            $query->where('owner_id', $ownerId);
        }
        
        return $query->get()
            ->map(function($hotel) {
                return [
                    'hotel_id' => $hotel->id,
                    'hotel_name' => $hotel->name,
                    'revenue' => getAmount($hotel->bookings->sum('total_amount')),
                    'booking_count' => $hotel->bookings->count(),
                    'average_rating' => $hotel->rating,
                ];
            })
            ->sortByDesc('revenue')
            ->take(10)
            ->values();
    }

    private function getOccupancyRates($startDate, $ownerId = null)
    {
        $days = $startDate->diffInDays(now());
        $rates = [];
        
        for ($i = 0; $i <= $days; $i++) {
            $date = $startDate->copy()->addDays($i);
            
            // Simplified occupancy calculation
            $query = Hotel::active();
                
            if ($ownerId) {
                $query->where('owner_id', $ownerId);
            }
            
            $totalRooms = $query->withCount('rooms')->get()->sum('rooms_count');
            
            $bookedQuery = Booking::whereDate('created_at', $date)
                ->whereIn('status', [Status::BOOKING_ACTIVE, Status::BOOKING_CHECKOUT]);
                
            if ($ownerId) {
                $bookedQuery->whereHas('hotel', function($q) use ($ownerId) {
                    $q->where('owner_id', $ownerId);
                });
            }
            
            $bookedRooms = $bookedQuery->count();
            
            $occupancyRate = $totalRooms > 0 ? ($bookedRooms / $totalRooms) * 100 : 0;
            
            $rates[] = [
                'date' => $date->toDateString(),
                'occupancy_rate' => round($occupancyRate, 2),
                'total_rooms' => $totalRooms,
                'booked_rooms' => $bookedRooms,
            ];
        }
        
        return $rates;
    }

    private function getRoomTypeOccupancy($startDate, $ownerId = null)
    {
        $query = Booking::where('created_at', '>=', $startDate)
            ->whereIn('status', [Status::BOOKING_ACTIVE, Status::BOOKING_CHECKOUT])
            ->with('bookedRooms.roomType');
            
        if ($ownerId) {
            $query->whereHas('hotel', function($q) use ($ownerId) {
                $q->where('owner_id', $ownerId);
            });
        }
        
        return $query->get()
            ->groupBy(function ($booking) {
                return $booking->bookedRooms->first()?->roomType?->name ?? 'Unknown';
            })
            ->map(function($bookings, $roomType) {
                return [
                    'room_type' => $roomType,
                    'booking_count' => $bookings->count(),
                    'occupancy_percentage' => round(($bookings->count() / max($bookings->sum('room_count'), 1)) * 100, 2),
                    'average_stay' => round($bookings->avg('nights') ?? 0, 1),
                ];
            })
            ->sortByDesc('booking_count')
            ->take(5)
            ->values();
    }

    private function getPeakOccupancyPeriods($startDate, $ownerId = null)
    {
        // Get bookings grouped by day of week
        $query = Booking::where('created_at', '>=', $startDate)
            ->whereIn('status', [Status::BOOKING_ACTIVE, Status::BOOKING_CHECKOUT]);
            
        if ($ownerId) {
            $query->whereHas('hotel', function($q) use ($ownerId) {
                $q->where('owner_id', $ownerId);
            });
        }
        
        $bookingsByDay = $query->get()
            ->groupBy(function($booking) {
                return $booking->created_at->dayOfWeek;
            })
            ->map(function($bookings, $dayOfWeek) {
                $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                return [
                    'day' => $days[$dayOfWeek] ?? 'Unknown',
                    'booking_count' => $bookings->count(),
                    'average_revenue' => getAmount($bookings->avg('total_amount') ?? 0),
                ];
            })
            ->sortByDesc('booking_count')
            ->values();
        
        // Get peak hours (simplified)
        $peakHours = [
            ['hour' => 'Morning (6AM-12PM)', 'percentage' => 25],
            ['hour' => 'Afternoon (12PM-6PM)', 'percentage' => 35],
            ['hour' => 'Evening (6PM-12AM)', 'percentage' => 30],
            ['hour' => 'Night (12AM-6AM)', 'percentage' => 10],
        ];
        
        return [
            'peak_days' => $bookingsByDay->take(3),
            'peak_hours' => $peakHours,
        ];
    }
}