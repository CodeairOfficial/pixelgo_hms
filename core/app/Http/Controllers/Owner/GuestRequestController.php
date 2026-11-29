<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\GuestServiceRequest;
use App\Models\Hotel;
use Illuminate\Http\Request;

class GuestRequestController extends Controller
{
    public function index(Request $request)
    {
        $pageTitle = 'Live In-Room Guest Requests';
        $requests = GuestServiceRequest::currentOwner()
            ->with(['hotel', 'assignedStaff'])
            ->latest()
            ->paginate(getPaginate());

        $pendingCount = GuestServiceRequest::currentOwner()->where('status', 'pending')->count();
        $inProgressCount = GuestServiceRequest::currentOwner()->where('status', 'in_progress')->count();

        return view('owner.guest_requests.index', compact('pageTitle', 'requests', 'pendingCount', 'inProgressCount'));
    }

    public function liveApi(Request $request)
    {
        $ownerId = auth()->guard('owner')->id() ?? getOwnerParentId();
        $pending = GuestServiceRequest::where('owner_id', $ownerId)
            ->whereIn('status', ['pending', 'in_progress'])
            ->latest()
            ->take(20)
            ->get();

        return response()->json([
            'status' => 'success',
            'pending_count' => $pending->where('status', 'pending')->count(),
            'requests' => $pending
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,assigned,in_progress,completed,cancelled'
        ]);

        $item = GuestServiceRequest::currentOwner()->findOrFail($id);
        $item->status = $request->status;
        if ($request->status == 'completed') {
            $item->completed_at = now();
        }
        $item->save();

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'message' => 'Status updated successfully!']);
        }

        $notify[] = ['success', 'Guest request status updated!'];
        return back()->withNotify($notify);
    }
}
