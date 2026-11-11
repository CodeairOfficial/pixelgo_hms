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

        return response()->json([
            'status' => 'success',
            'message' => 'Your request has been received! Staff has been notified.',
            'request_id' => $serviceRequest->id
        ]);
    }
}
