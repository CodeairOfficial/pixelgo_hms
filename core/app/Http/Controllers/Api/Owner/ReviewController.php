<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

// Group 7: owner review moderation (manual approval, R&D default).
// A guest submission sits pending until the owner approves or rejects it;
// only approved reviews are listed publicly or counted in any rating.
class ReviewController extends Controller
{
    // GET /api/owner/reviews?status=pending — the moderation queue.
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');
        $q = Review::currentOwner()->with(['user:id,firstname,lastname,email', 'hotel:id,name'])->orderByDesc('created_at');
        if ($status && $status !== 'all') {
            $q->where('status', $status);
        }

        return responseSuccess('success', ['Reviews fetched successfully'], [
            'reviews' => $q->paginate(20),
            'counts' => [
                'pending' => Review::currentOwner()->pending()->count(),
                'approved' => Review::currentOwner()->approved()->count(),
                'rejected' => Review::currentOwner()->where('status', Review::STATUS_REJECTED)->count(),
            ],
        ]);
    }

    public function approve($id)
    {
        $review = $this->findReview($id);
        if ($review->status !== Review::STATUS_PENDING) {
            return responseError('invalid_state', ['Only pending reviews can be approved.']);
        }
        $review->update(['status' => Review::STATUS_APPROVED]);
        return responseSuccess('success', ['Review approved.'], ['review' => $review->fresh()]);
    }

    public function reject($id)
    {
        $review = $this->findReview($id);
        if ($review->status !== Review::STATUS_PENDING) {
            return responseError('invalid_state', ['Only pending reviews can be rejected.']);
        }
        $review->update(['status' => Review::STATUS_REJECTED]);
        return responseSuccess('success', ['Review rejected.'], ['review' => $review->fresh()]);
    }

    // Owner reply on an approved review (shown with the review).
    public function respond(Request $request, $id)
    {
        $review = $this->findReview($id);
        if ($review->status !== Review::STATUS_APPROVED) {
            return responseError('invalid_state', ['Only approved reviews can be replied to.']);
        }
        $request->validate(['response' => 'required|string|max:2000']);
        $review->update(['response' => $request->response, 'responded_at' => now()]);
        return responseSuccess('success', ['Reply saved.'], ['review' => $review->fresh()]);
    }

    private function findReview($id): Review
    {
        return Review::currentOwner()->findOrFail($id);
    }
}
