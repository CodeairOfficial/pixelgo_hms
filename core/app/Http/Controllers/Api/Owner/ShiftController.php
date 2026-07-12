<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hotel;
use App\Models\HrmAttendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

class ShiftController extends Controller
{
    public function options()
    {
        $owner = authOwner();
        
        $businessModes = is_array($owner->business_modes) ? $owner->business_modes : json_decode($owner->business_modes, true) ?? [];
        $isLocked = $owner->single_business_mode_locked ? true : false;
        
        $allowedHotelIds = [];
        if ($owner->allowed_hotel_ids) {
             $allowedHotelIds = json_decode($owner->allowed_hotel_ids, true);
             if (!is_array($allowedHotelIds)) $allowedHotelIds = [];
             $allowedHotelIds = array_map('intval', $allowedHotelIds);
        }

        $parentId = $owner->parent_id ?: $owner->id;
        $query = Hotel::where('owner_id', $parentId)->active();
        if (!empty($allowedHotelIds)) {
            $query->whereIn('id', $allowedHotelIds);
        }
        $hotels = $query->get(['id', 'name', 'business_type']);

        $notify[] = 'Shift options fetched successfully';
        return response()->json([
            'remark'  => 'shift_options_fetched',
            'status'  => 'success',
            'message' => ['success' => $notify],
            'data'    => [
                'business_modes' => $businessModes,
                'is_locked'      => $isLocked,
                'hotels'         => $hotels
            ]
        ]);
    }

    public function start(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'business_mode' => 'required|string',
            'hotel_id'      => 'required|integer'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'remark'  => 'validation_error',
                'status'  => 'error',
                'message' => ['error' => $validator->errors()->all()],
            ]);
        }

        $owner = authOwner();
        
        if ($owner->parent_id == 0) {
            $hotel = Hotel::where('owner_id', $owner->id)->active()->where('id', $request->hotel_id)->first();
            $notify[] = 'Super Vendors bypass shift selection.';
            return response()->json([
                'remark'  => 'shift_bypass',
                'status'  => 'success',
                'message' => ['success' => $notify],
                'data'    => [
                    'active_hotel_id'      => $hotel ? $hotel->id : null,
                    'active_business_mode' => $request->business_mode,
                    'hotel_name'           => $hotel ? $hotel->name : ''
                ]
            ]);
        }

        $allowedModes = is_array($owner->business_modes) ? $owner->business_modes : json_decode($owner->business_modes, true) ?? [];
        if (!in_array($request->business_mode, $allowedModes)) {
            $notify[] = 'You do not have access to this business module.';
            return response()->json([
                'remark'  => 'unauthorized_module',
                'status'  => 'error',
                'message' => ['error' => $notify],
            ]);
        }

        $allowedHotelIds = [];
        if ($owner->allowed_hotel_ids) {
             $allowedHotelIds = json_decode($owner->allowed_hotel_ids, true);
             if (!is_array($allowedHotelIds)) $allowedHotelIds = [];
             $allowedHotelIds = array_map('intval', $allowedHotelIds);
        }

        $parentId = $owner->parent_id ?: $owner->id;
        $hotel = Hotel::where('owner_id', $parentId)->active()->where('id', $request->hotel_id);
        if (!empty($allowedHotelIds)) {
            $hotel->whereIn('id', $allowedHotelIds);
        }
        $hotel = $hotel->first();

        if (!$hotel || $hotel->business_type !== $request->business_mode) {
             $notify[] = 'Invalid property selection for the chosen module.';
             return response()->json([
                 'remark'  => 'invalid_property',
                 'status'  => 'error',
                 'message' => ['error' => $notify],
             ]);
        }

        // Clock out previous
        $activeShift = HrmAttendance::where('staff_id', $owner->id)
                                    ->whereDate('date', Carbon::today())
                                    ->whereNull('clock_out')
                                    ->latest()
                                    ->first();
        if ($activeShift) {
            $activeShift->clock_out = Carbon::now();
            $activeShift->save();
            \App\Lib\ShiftSummaryHelper::sendShiftSummary($activeShift);
        }

        // Clock in new
        $attendance = new HrmAttendance();
        $attendance->owner_id = $owner->parent_id;
        $attendance->hotel_id = $hotel->id;
        $attendance->staff_id = $owner->id;
        $attendance->date = Carbon::today();
        $attendance->clock_in = Carbon::now();
        $attendance->status = 'present';
        $attendance->note = 'Shift check-in via App';
        $attendance->save();

        $notify[] = 'Shift started successfully.';
        return response()->json([
            'remark'  => 'shift_started',
            'status'  => 'success',
            'message' => ['success' => $notify],
            'data'    => [
                'active_hotel_id'      => $hotel->id,
                'active_business_mode' => $request->business_mode,
                'hotel_name'           => $hotel->name
            ]
        ]);
    }
}
