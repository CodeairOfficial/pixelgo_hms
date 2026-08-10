<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\HrmHoliday;
use Illuminate\Http\Request;

class HrmHolidayController extends Controller
{
    public function index()
    {
        
        $holidays = HrmHoliday::currentOwner()->orderByDesc('date')->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['holidays' => $holidays]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'description' => 'required|string|max:255'
        ]);

        $holiday = new HrmHoliday();
        $holiday->owner_id = getOwnerParentId();
        $holiday->hotel_id = function_exists('getCurrentHotelId') ? getCurrentHotelId() : 0;
        $holiday->date = $request->date;
        $holiday->description = $request->description;
        $holiday->save();

        return responseSuccess('success', ['Holiday added successfully']);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'date' => 'required|date',
            'description' => 'required|string|max:255'
        ]);

        $holiday = HrmHoliday::currentOwner()->findOrFail($id);
        $holiday->date = $request->date;
        $holiday->description = $request->description;
        $holiday->save();

        return responseSuccess('success', ['Holiday updated successfully']);
    }

    public function delete($id)
    {
        $holiday = HrmHoliday::currentOwner()->findOrFail($id);
        $holiday->delete();
        return responseSuccess('success', ['Holiday deleted successfully']);
    }
}
