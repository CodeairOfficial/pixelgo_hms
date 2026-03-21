<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\HrmHoliday;
use Illuminate\Http\Request;

class HrmHolidayController extends Controller
{
    public function index()
    {
        $pageTitle = 'Holiday Management';
        $holidays = HrmHoliday::currentOwner()->orderByDesc('date')->paginate(getPaginate());
        return view('owner.hrm.holiday.index', compact('pageTitle', 'holidays'));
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

        $notify[] = ['success', 'Holiday added successfully'];
        return back()->withNotify($notify);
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

        $notify[] = ['success', 'Holiday updated successfully'];
        return back()->withNotify($notify);
    }

    public function delete($id)
    {
        $holiday = HrmHoliday::currentOwner()->findOrFail($id);
        $holiday->delete();
        $notify[] = ['success', 'Holiday deleted successfully'];
        return back()->withNotify($notify);
    }
}
