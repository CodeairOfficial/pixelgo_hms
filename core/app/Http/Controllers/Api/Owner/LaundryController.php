<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaundryOrder;

class LaundryController extends Controller
{
    public function index()
    {
        $orders = LaundryOrder::where('owner_id', getOwnerParentId())->latest()->get();
        return responseSuccess('laundry_orders', null, [
            'orders' => $orders
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pending,Processing,Ready,Delivered'
        ]);

        $order = LaundryOrder::where('owner_id', getOwnerParentId())->findOrFail($id);
        $order->status = $request->status;
        $order->save();

        try {
            // 1. Notify hotel management
            $notificationService = new \App\Services\NotificationService();
            $notificationService->notifyManagement(
                $order->owner_id,
                'Laundry Order Updated',
                "Laundry order for Room " . ($order->room->room_number ?? $order->room_id) . " updated to: {$order->status}."
            );

            // 2. Notify the active booking guest (if registered)
            $booking = \App\Models\Booking::where('status', \App\Constants\Status::BOOKING_ACTIVE)
                ->whereHas('activeBookedRooms', function($q) use ($order) {
                    $q->where('room_id', $order->room_id);
                })
                ->first();

            if ($booking && $booking->user) {
                notify($booking->user, 'DEFAULT', [
                    'subject' => 'Laundry Order Status Update',
                    'message' => "Your laundry order for Room " . ($order->room->room_number ?? $order->room_id) . " is now {$order->status}."
                ], ['push']);
            }
        } catch (\Exception $e) {
            \Log::error("Laundry Notification Error: " . $e->getMessage());
        }

        return responseSuccess('status_updated', ['Laundry status updated successfully'], [
            'order' => $order
        ]);
    }
}
