<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Hotel;
use App\Models\RoomType;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * Get booking history
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function history(Request $request)
    {
        $user = $request->user();
        
        $status = $request->input('status');
        $limit = $request->input('limit', 20);
        $page = $request->input('page', 1);
        
        $query = Booking::where('user_id', $user->id)
            ->with(['hotel', 'roomType', 'payment']);
        
        if ($status) {
            $query->where('status', $status);
        }
        
        $bookings = $query->orderBy('created_at', 'desc')
            ->paginate($limit, ['*'], 'page', $page);
        
        return response()->json([
            'success' => true,
            'message' => 'Booking history retrieved successfully',
            'data' => [
                'bookings' => $bookings->items(),
                'pagination' => [
                    'total' => $bookings->total(),
                    'per_page' => $bookings->perPage(),
                    'current_page' => $bookings->currentPage(),
                    'last_page' => $bookings->lastPage(),
                    'has_more_pages' => $bookings->hasMorePages(),
                ]
            ]
        ]);
    }

    /**
     * Get booking detail
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function detail(Request $request, $id)
    {
        $user = $request->user();
        
        $booking = Booking::where('user_id', $user->id)
            ->where('id', $id)
            ->with(['hotel', 'roomType', 'payment', 'bookedRooms', 'extraServices'])
            ->first();
        
        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Booking detail retrieved successfully',
            'data' => [
                'booking' => $booking
            ]
        ]);
    }

    /**
     * Create new booking
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'hotel_id' => 'required|exists:hotels,id',
            'room_type_id' => 'required|exists:room_types,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'adults' => 'required|integer|min:1',
            'children' => 'nullable|integer|min:0',
            'rooms' => 'required|integer|min:1',
            'special_requests' => 'nullable|string|max:500',
            'payment_method' => 'required|in:cash,card,wallet,bank_transfer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        
        // Check hotel availability
        $hotel = Hotel::find($request->hotel_id);
        if (!$hotel || $hotel->status != 1) {
            return response()->json([
                'success' => false,
                'message' => 'Hotel is not available'
            ], 400);
        }
        
        // Check room type availability
        $roomType = RoomType::find($request->room_type_id);
        if (!$roomType || $roomType->status != 1) {
            return response()->json([
                'success' => false,
                'message' => 'Room type is not available'
            ], 400);
        }
        
        // Calculate price
        $checkIn = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);
        $nights = $checkIn->diffInDays($checkOut);
        
        $basePrice = $roomType->price_per_night * $nights * $request->rooms;
        $tax = $basePrice * 0.12; // 12% tax
        $totalAmount = $basePrice + $tax;
        
        DB::beginTransaction();
        
        try {
            // Create booking
            $booking = new Booking();
            $booking->user_id = $user->id;
            $booking->hotel_id = $request->hotel_id;
            $booking->room_type_id = $request->room_type_id;
            $booking->check_in = $checkIn;
            $booking->check_out = $checkOut;
            $booking->adults = $request->adults;
            $booking->children = $request->children ?? 0;
            $booking->rooms = $request->rooms;
            $booking->special_requests = $request->special_requests;
            $booking->base_price = $basePrice;
            $booking->tax = $tax;
            $booking->total_amount = $totalAmount;
            $booking->status = 'pending';
            $booking->save();
            
            // Create payment record
            $payment = new Payment();
            $payment->user_id = $user->id;
            $payment->booking_id = $booking->id;
            $payment->amount = $totalAmount;
            $payment->payment_method = $request->payment_method;
            $payment->status = 'pending';
            $payment->save();
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Booking created successfully',
                'data' => [
                    'booking' => $booking,
                    'payment' => $payment
                ]
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create booking',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel booking
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function cancel(Request $request, $id)
    {
        $user = $request->user();
        
        $booking = Booking::where('user_id', $user->id)
            ->where('id', $id)
            ->first();
        
        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found'
            ], 404);
        }
        
        // Check if booking can be cancelled
        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return response()->json([
                'success' => false,
                'message' => 'Booking cannot be cancelled in current status'
            ], 400);
        }
        
        // Check cancellation policy (within 24 hours)
        $checkIn = Carbon::parse($booking->check_in);
        if ($checkIn->diffInHours(now()) < 24) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot cancel within 24 hours of check-in'
            ], 400);
        }
        
        // Group 3 (FA-060): refund the paid deposit through Razorpay FIRST.
        // The booking is cancelled only once the refund is confirmed; a
        // failed refund leaves the booking untouched so the guest can retry
        // instead of losing the money. Nothing here ever marks a payment
        // refunded on its own.
        $refund = null;
        try {
            $refund = app(\App\Services\RazorpayVerifyService::class)->refundBookingDeposit($booking);
        } catch (\App\Services\RazorpayVerifyException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Refund could not be processed. Your booking has not been cancelled. Please try again.'
            ], 400);
        }

        $booking->status = 'cancelled';
        $booking->cancelled_at = now();
        $booking->save();

        $message = 'Booking cancelled successfully';
        if ($refund) {
            $message .= '. Your refund has been initiated with Razorpay. Refunds typically take 5 to 7 business days.';
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => [
                'booking' => $booking,
                'refund_id' => $refund['id'] ?? null,
            ]
        ]);
    }

    /**
     * Modify booking
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function modify(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'check_in' => 'sometimes|date|after_or_equal:today',
            'check_out' => 'sometimes|date|after:check_in',
            'adults' => 'sometimes|integer|min:1',
            'children' => 'sometimes|integer|min:0',
            'special_requests' => 'sometimes|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        
        $booking = Booking::where('user_id', $user->id)
            ->where('id', $id)
            ->first();
        
        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found'
            ], 404);
        }
        
        // Check if booking can be modified
        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return response()->json([
                'success' => false,
                'message' => 'Booking cannot be modified in current status'
            ], 400);
        }
        
        // Update booking
        if ($request->has('check_in')) {
            $booking->check_in = Carbon::parse($request->check_in);
        }
        
        if ($request->has('check_out')) {
            $booking->check_out = Carbon::parse($request->check_out);
            
            // Recalculate price if dates changed
            if ($request->has('check_in') || $request->has('check_out')) {
                $checkIn = $booking->check_in;
                $checkOut = $booking->check_out;
                $nights = $checkIn->diffInDays($checkOut);
                
                $roomType = $booking->roomType;
                $basePrice = $roomType->price_per_night * $nights * $booking->rooms;
                $tax = $basePrice * 0.12;
                $totalAmount = $basePrice + $tax;
                
                $booking->base_price = $basePrice;
                $booking->tax = $tax;
                $booking->total_amount = $totalAmount;
            }
        }
        
        if ($request->has('adults')) {
            $booking->adults = $request->adults;
        }
        
        if ($request->has('children')) {
            $booking->children = $request->children;
        }
        
        if ($request->has('special_requests')) {
            $booking->special_requests = $request->special_requests;
        }
        
        $booking->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Booking modified successfully',
            'data' => [
                'booking' => $booking
            ]
        ]);
    }

    /**
     * Get booking invoice
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function invoice(Request $request, $id)
    {
        $user = $request->user();
        
        $booking = Booking::where('user_id', $user->id)
            ->where('id', $id)
            ->with(['hotel', 'roomType', 'payment', 'bookedRooms'])
            ->first();
        
        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found'
            ], 404);
        }
        
        // Generate invoice data
        $invoice = [
            'invoice_number' => 'INV-' . str_pad($booking->id, 8, '0', STR_PAD_LEFT),
            'invoice_date' => now()->format('Y-m-d'),
            'booking_id' => $booking->id,
            'customer' => [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
            'hotel' => [
                'name' => $booking->hotel->name ?? 'N/A',
                'address' => $booking->hotel->address ?? 'N/A',
                'phone' => $booking->hotel->phone ?? 'N/A',
            ],
            'booking_details' => [
                'check_in' => $booking->check_in->format('Y-m-d H:i'),
                'check_out' => $booking->check_out->format('Y-m-d H:i'),
                'adults' => $booking->adults,
                'children' => $booking->children,
                'rooms' => $booking->rooms,
                'room_type' => $booking->roomType->name ?? 'N/A',
            ],
            'charges' => [
                'base_price' => $booking->base_price,
                'tax' => $booking->tax,
                'total_amount' => $booking->total_amount,
            ],
            'payment' => [
                'status' => $booking->payment->status ?? 'pending',
                'method' => $booking->payment->payment_method ?? 'N/A',
                'paid_at' => $booking->payment->paid_at ?? null,
            ],
            'terms' => 'Payment due upon check-in. Cancellation policy: Free cancellation up to 24 hours before check-in.',
        ];
        
        return response()->json([
            'success' => true,
            'message' => 'Invoice retrieved successfully',
            'data' => [
                'invoice' => $invoice
            ]
        ]);
    }
}