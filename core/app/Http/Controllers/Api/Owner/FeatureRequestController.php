<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\FeatureRequest;
use Illuminate\Http\Request;

/**
 * C14 — public feature-request board. Any hotel can file a request,
 * see its status, and see what shipped. Status changes are staff-side
 * (admin/owner panel); filing and voting are public.
 */
class FeatureRequestController extends Controller
{
    /** Public board: filed requests with status + shipped list. */
    public function board(Request $request)
    {
        $query = FeatureRequest::query()->orderByDesc('votes')->orderByDesc('id');
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $requests = $query->paginate(20);
        $shipped = FeatureRequest::where('status', 'shipped')->orderByDesc('shipped_at')->limit(20)->get();

        return responseSuccess('feature_board', ['Feature board fetched'], [
            'requests' => $requests,
            'shipped' => $shipped,
        ]);
    }

    /** File a request (public; owner link optional). */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:60',
            'hotel_name' => 'nullable|string|max:255',
            'contact_name' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
        ]);

        $owner = auth('sanctum')->user();
        $item = FeatureRequest::create([
            'owner_id' => $owner?->id,
            'hotel_name' => $request->hotel_name,
            'contact_name' => $request->contact_name,
            'contact_email' => $request->contact_email,
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category ?? 'general',
            'status' => 'new',
        ]);

        return responseSuccess('request_filed', ['Feature request filed'], ['request' => $item]);
    }

    /** Vote for a request (one vote per call; no voter registry yet). */
    public function vote($id)
    {
        $item = FeatureRequest::findOrFail($id);
        $item->increment('votes');

        return responseSuccess('success', ['Vote recorded'], ['request' => $item->fresh()]);
    }

    /** Staff-side status update (owner panel). */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:' . implode(',', FeatureRequest::STATUSES),
            'staff_note' => 'nullable|string',
        ]);

        $item = FeatureRequest::findOrFail($id);
        $item->status = $request->status;
        $item->staff_note = $request->staff_note ?? $item->staff_note;
        if ($request->status === 'shipped' && !$item->shipped_at) {
            $item->shipped_at = now();
        }
        $item->save();

        return responseSuccess('success', ['Feature request status updated'], ['request' => $item->fresh()]);
    }
}
