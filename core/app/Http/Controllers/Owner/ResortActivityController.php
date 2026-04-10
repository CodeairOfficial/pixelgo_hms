<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\ResortActivity;
use Illuminate\Http\Request;

class ResortActivityController extends Controller
{
    public function index()
    {
        $pageTitle = 'Manage Resort Activities';
        $activities = ResortActivity::where('owner_id', authOwner()->id)->latest()->paginate(getPaginate());
        return view('owner.resort.activity.index', compact('pageTitle', 'activities'));
    }

    public function store(Request $request, $id = 0)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:free,paid',
            'price' => 'required_if:type,paid|numeric|min:0'
        ]);

        if ($id) {
            $activity = ResortActivity::where('owner_id', authOwner()->id)->findOrFail($id);
            $message = 'Resort activity updated successfully';
        } else {
            $activity = new ResortActivity();
            $activity->owner_id = authOwner()->id;
            $message = 'Resort activity added successfully';
        }

        $activity->name = $request->name;
        $activity->type = $request->type;
        $activity->price = $request->type == 'paid' ? $request->price : 0;
        $activity->status = $request->status ? 1 : 0;
        $activity->save();

        $notify[] = ['success', $message];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        $activity = ResortActivity::where('owner_id', authOwner()->id)->findOrFail($id);
        $activity->status = $activity->status == 1 ? 0 : 1;
        $activity->save();

        $notify[] = ['success', 'Resort activity status updated successfully'];
        return back()->withNotify($notify);
    }
}
