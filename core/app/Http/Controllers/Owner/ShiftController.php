<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BusinessOutlet;
use App\Models\Hotel;
use App\Models\HrmAttendance;
use Carbon\Carbon;

class ShiftController extends Controller
{
    public function selectMode()
    {
        $pageTitle = 'Select Shift Location';
        $owner = authOwner();
        
        // If owner is Super Vendor (parent_id == 0), they shouldn't be here
        if ($owner->parent_id == 0) {
            return to_route('owner.dashboard');
        }

        $businessModes = is_array($owner->business_modes) ? $owner->business_modes : json_decode($owner->business_modes, true) ?? [];
        
        $allowedHotelIds = [];
        if ($owner->allowed_hotel_ids) {
             $allowedHotelIds = json_decode($owner->allowed_hotel_ids, true);
             if (!is_array($allowedHotelIds)) $allowedHotelIds = [];
             $allowedHotelIds = array_map('intval', $allowedHotelIds);
        }

        $query = Hotel::where('owner_id', $owner->parent_id)->active();
        if (!empty($allowedHotelIds)) {
            $query->whereIn('id', $allowedHotelIds);
        }
        $hotels = $query->get(['id', 'name', 'business_type']);

        return view('owner.shift_selection', compact('pageTitle', 'owner', 'businessModes', 'hotels'));
    }

    public function startShift(Request $request)
    {
        $request->validate([
            'business_mode' => 'required|string',
            'hotel_id'      => 'required|integer'
        ]);

        $owner = authOwner();
        
        if ($owner->parent_id == 0) {
            return to_route('owner.dashboard');
        }

        // Validate allowed mode
        $allowedModes = is_array($owner->business_modes) ? $owner->business_modes : json_decode($owner->business_modes, true) ?? [];
        if (!in_array($request->business_mode, $allowedModes)) {
            $notify[] = ['error', 'You do not have access to this business module.'];
            return back()->withNotify($notify);
        }

        // Validate allowed hotel
        $allowedHotelIds = [];
        if ($owner->allowed_hotel_ids) {
             $allowedHotelIds = json_decode($owner->allowed_hotel_ids, true);
             if (!is_array($allowedHotelIds)) $allowedHotelIds = [];
             $allowedHotelIds = array_map('intval', $allowedHotelIds);
        }

        $hotel = Hotel::where('owner_id', $owner->parent_id)->active()->where('id', $request->hotel_id);
        if (!empty($allowedHotelIds)) {
            $hotel->whereIn('id', $allowedHotelIds);
        }
        $hotel = $hotel->first();

        if (!$hotel || $hotel->business_type !== $request->business_mode) {
            $notify[] = ['error', 'Invalid property selection for the chosen module.'];
            return back()->withNotify($notify);
        }

        // Clock out of previous shift if exists without a clock-out today
        $activeShift = HrmAttendance::where('staff_id', $owner->id)
                                    ->whereDate('date', Carbon::today())
                                    ->whereNull('clock_out')
                                    ->latest()
                                    ->first();
        if ($activeShift) {
            $activeShift->clock_out = Carbon::now();
            $activeShift->save();
        }

        // Clock in to new shift
        $attendance = new HrmAttendance();
        $attendance->owner_id = $owner->parent_id;
        $attendance->hotel_id = $hotel->id;
        $attendance->staff_id = $owner->id;
        $attendance->date = Carbon::today();
        $attendance->clock_in = Carbon::now();
        $attendance->status = 'present';
        $attendance->note = 'Shift check-in via module selection';
        $attendance->save();

        // Set session variables
        session()->put('active_hotel_id', $hotel->id);
        session()->put('active_business_mode', $request->business_mode);

        // Resolve the outlet matching this hotel + business_mode combo. Outlet
        // scope is the new canonical key (X-Hotel-Id is kept as a compat shim);
        // without this the trait would fall through to owner-only scope and
        // leak data across outlets of the same vendor.
        $outlet = BusinessOutlet::where('owner_id', $owner->parent_id)
            ->where('hotel_id', $hotel->id)
            ->where('module', $request->business_mode)
            ->where('is_active', 1)
            ->orderByDesc('is_default')
            ->orderBy('id')
            ->first();

        // Fallback: any outlet for this hotel (legacy data may not have module
        // set, or a single outlet may cover multiple modules).
        if (!$outlet) {
            $outlet = BusinessOutlet::where('owner_id', $owner->parent_id)
                ->where('hotel_id', $hotel->id)
                ->where('is_active', 1)
                ->orderByDesc('is_default')
                ->orderBy('id')
                ->first();
        }

        if ($outlet) {
            session()->put('active_outlet_id', $outlet->id);
        } else {
            session()->forget('active_outlet_id');
        }

        $notify[] = ['success', 'Shift started at ' . $hotel->name];
        
        // Redirect to respective module dashboard based on business mode
        return redirect()->route('owner.dashboard');
    }
}
