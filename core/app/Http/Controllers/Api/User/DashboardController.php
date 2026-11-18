<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Deposit;
use App\Models\Notification;
use App\Constants\Status;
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
        
        // Get booking statistics. Group 6: bookings carry INTEGER
        // statuses (Status::BOOKING_*); the old string statuses matched
        // nothing and every count read 0.
        $totalBookings = Booking::where('user_id', $user->id)->count();
        $activeBookings = Booking::where('user_id', $user->id)
            ->where('status', Status::BOOKING_ACTIVE)
            ->count();
        $completedBookings = Booking::where('user_id', $user->id)
            ->where('status', Status::BOOKING_CHECKOUT)
            ->count();
        $cancelledBookings = Booking::where('user_id', $user->id)
            ->where('status', Status::BOOKING_CANCELED)
            ->count();

        // Get payment statistics. Group 6 (FA-032): App\Models\Payment
        // does not exist (Group 5 left the v1 payment flow dead), so the
        // old code 500d the whole dashboard. Spend is what the guest
        // actually paid on their bookings; pending payments are unpaid
        // deposits (status 0; paid is 1).
        $totalSpent = Booking::where('user_id', $user->id)
            ->sum('paid_amount');

        $pendingPayments = Deposit::where('user_id', $user->id)
            ->where('status', 0)
            ->count();

        // Get recent bookings. Group 6: Booking has no roomType relation
        // (the old with() 500d); bookedRooms carry the room assignment.
        $recentBookings = Booking::where('user_id', $user->id)
            ->with(['hotel', 'bookedRooms'])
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
        
        // Featured hotels: the featured flag lives on the vendor, not on
        // hotels — Owner::is_featured (scopeFeatured), the same source
        // Api\AppController::featuredHotels() and Api\UserController use.
        // hotels has no featured/is_featured column at all.
        $featuredHotels = \App\Models\Hotel::where('status', 1)
            ->whereHas('owner', fn ($q) => $q->owner()->active()->notExpired()->featured())
            ->with(['owner', 'roomTypes'])
            ->limit(6)
            ->get();

        // Get upcoming bookings. Booking has no roomType relation (see
        // index() above); bookedRooms carries the room assignment.
        $upcomingBookings = Booking::where('user_id', $user->id)
            ->whereIn('status', ['confirmed', 'pending'])
            ->whereDate('check_in', '>=', now())
            ->with(['hotel', 'bookedRooms'])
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
                // created_at is nullable in the DB (Admin #1 has NULL), so
                // a bare format() call 500s for that account.
                'join_date' => $user->created_at?->format('Y-m-d'),
            ]
        ]);
    }
}