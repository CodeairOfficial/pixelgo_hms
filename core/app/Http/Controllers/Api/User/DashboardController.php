<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Get dashboard data
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        // Get booking statistics
        $totalBookings = Booking::where('user_id', $user->id)->count();
        $activeBookings = Booking::where('user_id', $user->id)
            ->whereIn('status', ['confirmed', 'checked_in', 'pending'])
            ->count();
        $completedBookings = Booking::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();
        $cancelledBookings = Booking::where('user_id', $user->id)
            ->where('status', 'cancelled')
            ->count();

        // Get payment statistics
        $totalSpent = Payment::where('user_id', $user->id)
            ->where('status', 'completed')
            ->sum('amount');
        
        $pendingPayments = Payment::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();

        // Get recent bookings
        $recentBookings = Booking::where('user_id', $user->id)
            ->with(['hotel', 'roomType'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get unread notifications count
        $unreadNotifications = Notification::where('user_id', $user->id)
            ->where('is_read', 0)
            ->count();

        return response()->json([
            'success' => true,
            'message' => 'Dashboard data retrieved successfully',
            'data' => [
                'stats' => [
                    'total_bookings' => $totalBookings,
                    'active_bookings' => $activeBookings,
                    'completed_bookings' => $completedBookings,
                    'cancelled_bookings' => $cancelledBookings,
                    'total_spent' => (float) $totalSpent,
                    'pending_payments' => $pendingPayments,
                    'unread_notifications' => $unreadNotifications,
                ],
                'recent_bookings' => $recentBookings,
                'user' => $user
            ]
        ]);
    }

    /**
     * Get home page data
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function home(Request $request)
    {
        $user = $request->user();
        
        // Get featured hotels (simplified - in real app you'd have a featured flag)
        $featuredHotels = \App\Models\Hotel::where('status', 1)
            ->where('featured', 1)
            ->with(['owner', 'roomTypes'])
            ->limit(6)
            ->get();

        // Get upcoming bookings
        $upcomingBookings = Booking::where('user_id', $user->id)
            ->whereIn('status', ['confirmed', 'pending'])
            ->whereDate('check_in', '>=', now())
            ->with(['hotel', 'roomType'])
            ->orderBy('check_in', 'asc')
            ->limit(3)
            ->get();

        // Get special offers (simplified)
        $specialOffers = [
            [
                'title' => 'Weekend Special',
                'description' => 'Get 20% off on weekend bookings',
                'valid_until' => now()->addDays(7)->toDateString()
            ],
            [
                'title' => 'First Booking Bonus',
                'description' => 'Extra 10% off on your first booking',
                'valid_until' => now()->addDays(30)->toDateString()
            ]
        ];

        return response()->json([
            'success' => true,
            'message' => 'Home data retrieved successfully',
            'data' => [
                'featured_hotels' => $featuredHotels,
                'upcoming_bookings' => $upcomingBookings,
                'special_offers' => $specialOffers,
                'user' => $user
            ]
        ]);
    }

    /**
     * Get user info for dashboard
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function userInfo(Request $request)
    {
        $user = $request->user();

        // Group 7 (FA-173): read the real points column — the same source
        // the loyalty screen uses — instead of summing a loyaltyPoints
        // relation the User model does not have (always 0). Tier from the
        // one shared scale in LoyaltyService, not the divergent
        // Standard/Silver/Gold scale that used to live here.
        $loyaltyPoints = (int) ($user->loyalty_points ?? 0);
        $tier = \App\Services\LoyaltyService::tierFor($loyaltyPoints);

        return response()->json([
            'success' => true,
            'message' => 'User info retrieved successfully',
            'data' => [
                'user' => $user,
                'loyalty_points' => $loyaltyPoints,
                'membership_level' => $tier['tier'],
                'next_tier' => $tier['next_tier'],
                'points_to_next_tier' => $tier['points_to_next_tier'],
                'account_status' => $user->status == 1 ? 'Active' : 'Inactive',
                'email_verified' => !is_null($user->email_verified_at),
                'phone_verified' => !is_null($user->phone_verified_at),
                'kyc_status' => $user->kyc_status ?? 'not_submitted',
                'join_date' => $user->created_at->format('Y-m-d'),
            ]
        ]);
    }
}