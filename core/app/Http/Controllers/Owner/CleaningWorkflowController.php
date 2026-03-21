<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\CleaningWorkflow;
use App\Models\Hotel;
use Illuminate\Http\Request;

class CleaningWorkflowController extends Controller
{
    public function create()
    {
        $pageTitle = 'Create Workflow';
        $rooms = \App\Models\Room::currentOwner()->orderBy('room_number')->get(['id','room_number']);
        return view('owner.cleaning.create', compact('pageTitle', 'rooms'));
    }

    public function index()
    {
        $pageTitle = 'Cleaning Workflows';
        $workflows = CleaningWorkflow::currentOwner()->when(session()->get('active_hotel_id'), function($q){ $q->where('hotel_id', session()->get('active_hotel_id')); })->orderBy('name')->paginate(20);
        return view('owner.cleaning.index', compact('pageTitle','workflows'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'steps' => 'nullable|array',
            'status' => 'nullable|in:active,inactive',
            'type' => 'nullable|in:room_cleaning,floor_cleaning,floor_all_rooms',
            'room_id' => 'nullable|integer|exists:rooms,id',
            'floor' => 'nullable|string|max:50'
        ]);
        $hotelId = session()->get('active_hotel_id');
        $wf = new CleaningWorkflow();
        $wf->owner_id = getOwnerParentId();
        $wf->hotel_id = $hotelId ?: Hotel::currentOwner()->value('id');
        $wf->name = $request->name;
        $wf->steps = $request->steps ?: [];
        $wf->status = $request->status ?: 'active';
        $wf->type = $request->type ?: 'room_cleaning';
        $wf->room_id = $request->room_id;
        $wf->floor = $request->floor;
        $wf->save();
        return back();
    }
}
