<?php

namespace App\Http\Controllers;

use App\Models\GuestServiceRequest;
use App\Models\Hotel;
use App\Models\Owner;
use Illuminate\Http\Request;

class InRoomServiceController extends Controller
{
    public function show($hotel_slug, $room_number)
    {
        $hotel = Hotel::where('slug', $hotel_slug)->firstOrFail();
        $pageTitle = 'Room ' . $room_number . ' - Digital Guest Services';
        return view('guest_service.portal', compact('hotel', 'room_number', 'pageTitle'));
    }

    public function submit(Request $request)
    {
        $request->validate([
            'hotel_id' => 'required|exists:hotels,id',
            'room_number' => 'required|string',
            'request_type' => 'required|string',
            'guest_name' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $hotel = Hotel::findOrFail($request->hotel_id);

        $serviceRequest = GuestServiceRequest::create([
            'owner_id' => $hotel->owner_id,
            'hotel_id' => $hotel->id,
            'room_number' => $request->room_number,
            'guest_name' => $request->guest_name ?? 'Room Guest',
            'guest_phone' => $request->guest_phone,
            'request_type' => $request->request_type,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        // Group 10 (W67): the old code created the request and told
        // the guest "Staff has been notified" — but notified NOBODY.
        // The owner + managers + receptionists are now notified for
        // real (OwnerNotification rows + push where tokens exist); the
        // reply only claims notification when it actually went out.
        $notified = false;
        try {
            $notificationService = new \App\Services\NotificationService();
            $notificationService->notifyManagement(
                $hotel->owner_id,
                'New In-Room Service Request — Room ' . $request->room_number,
                ($request->guest_name ?? 'Room Guest') . ' requested ' . $request->request_type . ' (Room ' . $request->room_number . ').'
            );
            $notified = true;
        } catch (\Throwable $e) {
            \Log::error('In-room service notification failed for request #' . $serviceRequest->id . ': ' . $e->getMessage());
        }

        return response()->json([
            'status' => 'success',
            'message' => $notified
                ? 'Your request has been received! Staff has been notified.'
                : 'Your request has been received and logged. Staff notification failed — please call reception if urgent.',
            'request_id' => $serviceRequest->id
        ]);
    }
}
