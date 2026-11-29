<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Changelog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ChangelogController extends Controller
{
    private function resolveOwnerId()
    {
        $user = auth('sanctum')->user() ?: Auth::guard('owner')->user() ?: auth()->user();
        return $user ? $user->id : null;
    }

    /**
     * Display changelogs for owner viewing
     */
    public function index()
    {
        $changelogs = Changelog::published()
            ->orderBy('release_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $ownerId = $this->resolveOwnerId();
        $stats = [
            'total' => Changelog::published()->count(),
            'unread' => $ownerId ? Changelog::published()
                ->whereDoesntHave('views', function ($q) use ($ownerId) {
                    $q->where('user_id', $ownerId)
                      ->where('user_type', 'owner')
                      ->where('popup_viewed', true);
                })
                ->count() : 0,
            'critical' => Changelog::published()->critical()->count(),
            'this_month' => Changelog::published()
                ->whereYear('release_date', now()->year)
                ->whereMonth('release_date', now()->month)
                ->count(),
        ];

        
        return responseSuccess('success', ['Data fetched successfully'], ['changelogs' => $changelogs, 'stats' => $stats]);
    }

    /**
     * Display the specified changelog
     */
    public function show($version)
    {
        $changelog = Changelog::where('version', $version)->firstOrFail();
        if ($changelog->status !== 'published') {
            abort(404);
        }

        $changelog->load(['creator']);
        $previousChangelog = Changelog::published()
            ->where('release_date', '<', $changelog->release_date)
            ->orderBy('release_date', 'desc')
            ->first();
        $nextChangelog = Changelog::published()
            ->where('release_date', '>', $changelog->release_date)
            ->orderBy('release_date', 'asc')
            ->first();

        // Mark as viewed by current owner
        $ownerId = $this->resolveOwnerId();
        if ($ownerId) {
            $changelog->markAsViewedBy($ownerId, 'owner', true);
        }

        
        return responseSuccess('success', ['Data fetched successfully'], ['changelog' => $changelog, 'previousChangelog' => $previousChangelog, 'nextChangelog' => $nextChangelog]);
    }

    /**
     * Get unviewed changelogs for popup
     */
    public function getUnviewed()
    {
        $ownerId = $this->resolveOwnerId();
        if (!$ownerId) {
            return response()->json(['success' => true, 'changelogs' => []]);
        }
        $unviewedChangelogs = Changelog::getUnviewedForUser($ownerId, 'owner');
        
        return response()->json([
            'success' => true,
            'changelogs' => $unviewedChangelogs->map(function ($changelog) {
                return [
                    'id' => $changelog->id,
                    'version' => $changelog->formatted_version,
                    'title' => $changelog->title,
                    'summary' => $changelog->popup_summary,
                    'type' => $changelog->type,
                    'is_critical' => $changelog->is_critical,
                    'release_date' => $changelog->release_date->format('M d, Y'),
                ];
            }),
        ]);
    }

    /**
     * Mark changelog as viewed
     */
    public function markAsViewed(Request $request)
    {
        $ownerId = $this->resolveOwnerId();

        if ($request->boolean('mark_all')) {
            if ($ownerId) {
                $items = Changelog::published()->get();
                foreach ($items as $item) {
                    $item->markAsViewedBy($ownerId, 'owner', false);
                }
            }
            return response()->json(['success' => true]);
        }

        $validator = Validator::make($request->all(), [
            'changelog_id' => 'required|exists:changelogs,id',
            'full_view' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Invalid request']);
        }

        $changelog = Changelog::find($request->changelog_id);
        if ($changelog->status !== 'published') {
            return response()->json(['success' => false, 'message' => 'Changelog not available']);
        }

        if ($ownerId) {
            $changelog->markAsViewedBy(
                $ownerId,
                'owner',
                $request->boolean('full_view')
            );
        }

        return response()->json(['success' => true]);
    }

    /**
     * Get latest changelog for dashboard widget
     */
    public function getLatest()
    {
        $latestChangelog = Changelog::getLatest();
        
        if (!$latestChangelog) {
            return response()->json(['success' => false, 'message' => 'No changelogs available']);
        }

        $hasViewed = $latestChangelog->hasBeenViewedBy(Auth::guard('owner')->id(), 'owner');

        return response()->json([
            'success' => true,
            'changelog' => [
                'id' => $latestChangelog->id,
                'version' => $latestChangelog->formatted_version,
                'title' => $latestChangelog->title,
                'summary' => $latestChangelog->popup_summary,
                'type' => $latestChangelog->type,
                'is_critical' => $latestChangelog->is_critical,
                'release_date' => $latestChangelog->release_date->format('M d, Y'),
                'has_viewed' => $hasViewed,
            ],
        ]);
    }

    
}
