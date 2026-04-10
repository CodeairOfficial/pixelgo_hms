<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ResortPackage;
use App\Models\ResortActivity;
use App\Models\ResortBooking;
use App\Models\ResortBookingActivity;
use App\Models\Owner;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ResortBookingController extends Controller
{
    public function getResorts()
    {
        $owners = Owner::where('status', 1)->get()->filter(function($owner) {
            $modes = is_array($owner->business_modes) ? $owner->business_modes : json_decode($owner->business_modes, true) ?? [];
            return in_array('resort', array_map('strtolower', $modes));
        })->values();

        return response()->json([
            'status' => 'success',
            'data' => [
                'resorts' => $owners
            ]
        ]);
    }

    public function getPackages($ownerId)
    {
        $packages = ResortPackage::where('owner_id', $ownerId)->where('status', 1)->get();
        $activities = ResortActivity::where('owner_id', $ownerId)->where('status', 1)->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'packages' => $packages,
                'activities' => $activities
            ]
        ]);
    }

    public function book(Request $request)
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'resort_package_id' => 'required|integer|exists:resort_packages,id',
            'date' => 'required|date|after_or_equal:today',
            'total_adults' => 'required|integer|min:1',
            'total_kids' => 'nullable|integer|min:0',
            'activities' => 'nullable|array',
            'activities.*.id' => 'required|integer|exists:resort_activities,id',
            'activities.*.qty' => 'required|integer|min:1',
        ]);

        $package = ResortPackage::where('owner_id', $request->owner_id)
                                ->where('id', $request->resort_package_id)
                                ->where('status', 1)
                                ->firstOrFail();

        $totalAmount = $package->price * $request->total_adults;
        
        // Kids logic: maybe half price or free? Assume free for now or fixed price. 
        // We'll keep it simple: package price is per adult.
        
        $activitiesTotal = 0;
        $activitiesData = [];

        if ($request->activities) {
            foreach ($request->activities as $act) {
                $activity = ResortActivity::where('owner_id', $request->owner_id)
                                          ->where('id', $act['id'])
                                          ->where('status', 1)
                                          ->first();
                if ($activity) {
                    $itemTotal = $activity->price * $act['qty'];
                    $activitiesTotal += $itemTotal;
                    $activitiesData[] = [
                        'activity_id' => $activity->id,
                        'qty' => $act['qty'],
                        'unit_price' => $activity->price,
                        'total_price' => $itemTotal
                    ];
                }
            }
        }

        $totalAmount += $activitiesTotal;

        $booking = new ResortBooking();
        $booking->booking_number = Str::uuid();
        $booking->owner_id = $request->owner_id;
        $booking->user_id = auth()->id();
        $booking->resort_package_id = $package->id;
        $booking->date = $request->date;
        $booking->total_adults = $request->total_adults;
        $booking->total_kids = $request->total_kids ?? 0;
        $booking->total_amount = $totalAmount;
        $booking->status = 1;
        $booking->save();

        foreach ($activitiesData as $data) {
            $bookingActivity = new ResortBookingActivity();
            $bookingActivity->resort_booking_id = $booking->id;
            $bookingActivity->resort_activity_id = $data['activity_id'];
            $bookingActivity->qty = $data['qty'];
            $bookingActivity->unit_price = $data['unit_price'];
            $bookingActivity->total_price = $data['total_price'];
            $bookingActivity->save();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Resort package booked successfully',
            'data' => [
                'booking' => $booking
            ]
        ]);
    }
}
