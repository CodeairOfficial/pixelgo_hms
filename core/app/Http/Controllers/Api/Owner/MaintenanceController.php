<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceTicket;
use App\Models\Hotel;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function create()
    {
        
        return responseSuccess('success', ['Data fetched successfully'], []);
    }

    public function index()
    {
        
        $tickets = MaintenanceTicket::currentOwner()->when(session()->get('active_hotel_id'), function($q){ $q->where('hotel_id', session()->get('active_hotel_id')); })->orderByDesc('id')->paginate(20);
        return responseSuccess('success', ['Data fetched successfully'], ['tickets' => $tickets]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'asset' => 'nullable|string|max:255',
            'issue' => 'required|string',
            'severity' => 'required|in:low,medium,high,critical'
        ]);
        $hotelId = session()->get('active_hotel_id');
        $t = new MaintenanceTicket();
        $t->owner_id = getOwnerParentId();
        $t->hotel_id = $hotelId ?: Hotel::currentOwner()->value('id');
        $t->asset = $request->asset ?: null;
        $t->issue = $request->issue;
        $t->severity = $request->severity;
        $t->status = 'open';
        $t->opened_at = now();
        $t->save();
        return back();
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:open,in_progress,resolved,closed']);
        $t = MaintenanceTicket::currentOwner()->findOrFail($id);
        $t->status = $request->status;
        if ($request->status === 'closed') { $t->closed_at = now(); }
        $t->save();
        return back();
    }
}

