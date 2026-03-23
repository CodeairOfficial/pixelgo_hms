<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\DayShift;
use Illuminate\Http\Request;

class DayShiftController extends Controller
{
    public function status()
    {
        $row = DayShift::where('owner_id', getOwnerParentId())->whereNull('closed_at')->orderByDesc('id')->first();
        return response()->json(['open' => (bool)$row, 'shift' => $row]);
    }

    public function open(Request $request)
    {
        $request->validate(['opening_balance' => 'nullable|numeric', 'note' => 'nullable|string']);
        $exists = DayShift::where('owner_id', getOwnerParentId())->whereNull('closed_at')->exists();
        if ($exists) {
            return response()->json(['error' => 'Day already open'], 422);
        }
        $row = new DayShift();
        $row->owner_id = getOwnerParentId();
        $row->opened_by = auth()->user()->id;
        $row->opening_balance = (float) ($request->opening_balance ?? 0);
        $row->opening_note = $request->note;
        $row->opened_at = now();
        $row->save();
        return response()->json(['success' => true]);
    }

    public function close(Request $request)
    {
        $request->validate(['closing_balance' => 'nullable|numeric', 'note' => 'nullable|string']);
        $row = DayShift::where('owner_id', getOwnerParentId())->whereNull('closed_at')->orderByDesc('id')->first();
        if (!$row) {
            return response()->json(['error' => 'No open day found'], 404);
        }
        $row->closed_by = auth()->user()->id;
        $row->closing_balance = (float) ($request->closing_balance ?? 0);
        $row->closing_note = $request->note;
        $row->closed_at = now();
        $row->save();
        return response()->json(['success' => true]);
    }

    public function history()
    {
        $rows = DayShift::where('owner_id', getOwnerParentId())->orderByDesc('id')->paginate(20);
        
        return responseSuccess('success', ['Data fetched successfully'], ['rows' => $rows]);
    }

    public function report(Request $request)
    {
        $from = $request->get('from');
        $to = $request->get('to');
        $q = DayShift::where('owner_id', getOwnerParentId());
        if ($from) { $q->whereDate('opened_at', '>=', $from); }
        if ($to) { $q->whereDate('opened_at', '<=', $to); }
        $rows = $q->orderByDesc('id')->paginate(50);
        
        return responseSuccess('success', ['Data fetched successfully'], ['rows' => $rows, 'from' => $from, 'to' => $to]);
    }
}

