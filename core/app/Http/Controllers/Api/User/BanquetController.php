<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventVenue;
use App\Models\BanquetBooking;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

class BanquetController extends Controller
{
    public function venues()
    {
        $venues = EventVenue::active()->get();
        return responseSuccess('venues_fetched', null, [
            'venues' => $venues
        ]);
    }

    public function quickBook(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'event_name' => 'required|string|max:255',
            'event_type' => 'required|string|max:100',
            'event_date' => 'required|date',
            'guest_count' => 'required|integer|min:1',
            'contact_person' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:50',
            'venue_id' => 'required|integer' // For Guest app
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $booking = new BanquetBooking();
        $booking->user_id = auth()->id() ?? 0;
        $booking->venue_id = $request->venue_id;
        $booking->event_name = $request->event_name;
        $booking->event_type = $request->event_type;
        $booking->event_date = Carbon::parse($request->event_date)->format('Y-m-d');
        $booking->guest_count = $request->guest_count;
        $booking->contact_person = $request->contact_person;
        $booking->contact_phone = $request->contact_phone;
        $booking->status = 0; // Pending
        $booking->save();

        try {
            $venue = EventVenue::find($request->venue_id);
            $venueName = $venue ? $venue->name : 'Banquet Hall';
            $notificationService = new \App\Services\NotificationService();
            $notificationService->notifyManagement(
                $venue ? $venue->owner_id : 0,
                'New Banquet Request',
                "New banquet booking request for $venueName on {$booking->event_date}."
            );
        } catch (\Exception $e) {
            \Log::error("Banquet notification error: " . $e->getMessage());
        }

        return responseSuccess('banquet_booked', ['Banquet booking request submitted successfully!']);
    }
}
