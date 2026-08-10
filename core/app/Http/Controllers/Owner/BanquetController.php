<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BanquetBooking;
use Carbon\Carbon;

class BanquetController extends Controller
{
    public function quickBook(Request $request)
    {
        $request->validate([
            'event_name' => 'required|string|max:255',
            'event_type' => 'required|string|max:100',
            'event_date' => 'required|date',
            'guest_count' => 'required|integer|min:1',
            'contact_person' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:50',
        ]);

        $booking = new BanquetBooking();
        $booking->owner_id = auth()->guard('owner')->id() ?? 0;
        $booking->event_name = $request->event_name;
        $booking->event_type = $request->event_type;
        $booking->event_date = Carbon::parse($request->event_date)->format('Y-m-d');
        $booking->guest_count = $request->guest_count;
        $booking->contact_person = $request->contact_person;
        $booking->contact_phone = $request->contact_phone;
        $booking->status = 0; // Pending
        $booking->save();

        try {
            $notificationService = new \App\Services\NotificationService();
            $notificationService->notifyManagement(
                $booking->owner_id,
                'New Banquet Request',
                "New banquet booking request for {$booking->event_name} on {$booking->event_date}."
            );
        } catch (\Exception $e) {
            \Log::error("Banquet notification error: " . $e->getMessage());
        }

        return response()->json([
            'status' => true,
            'message' => 'Banquet booking request submitted successfully!'
        ]);
    }
}
