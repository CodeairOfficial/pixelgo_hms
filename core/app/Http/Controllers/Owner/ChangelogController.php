<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Changelog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ChangelogController extends Controller
{
    /**
     * Display changelogs for owner viewing
     */
    public function index()
    {
        $changelogs = Changelog::published()
            ->orderBy('release_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $ownerId = Auth::guard('owner')->id();
        $stats = [
            'total' => Changelog::published()->count(),
            'unread' => Changelog::published()
                ->whereDoesntHave('views', function ($q) use ($ownerId) {
                    $q->where('user_id', $ownerId)
                      ->where('user_type', 'owner')
                      ->where('popup_viewed', true);
                })
                ->count(),
            'critical' => Changelog::published()->critical()->count(),
            'this_month' => Changelog::published()
                ->whereYear('release_date', now()->year)
                ->whereMonth('release_date', now()->month)
                ->count(),
        ];

        $pageTitle = 'System Updates & Changelogs';
        return view('owner.changelog.index', compact('changelogs', 'pageTitle', 'stats'));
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
        $changelog->markAsViewedBy(Auth::guard('owner')->id(), 'owner', true);

        $pageTitle = 'Changelog Details - ' . $changelog->formatted_version;
        return view('owner.changelog.show', compact('changelog', 'pageTitle', 'previousChangelog', 'nextChangelog'));
    }

    /**
     * Get unviewed changelogs for popup
     */
    public function getUnviewed()
    {
        $unviewedChangelogs = Changelog::getUnviewedForUser(Auth::guard('owner')->id(), 'owner');
        
        return response()->json([
            'success' => true,
            'changelogs' => $unviewedChangelogs->map(function ($changelog) {
                return [
                    'id' => $changelog->id,
                    'version' => $changelog->formatted_version,
                    'title' => $changelog->title,
                    'summary' => $changelog->popup_summary,
                    'content' => $changelog->content,
                    'features_added' => $changelog->features_added,
                    'features_fixed' => $changelog->features_fixed,
                    'features_improved' => $changelog->features_improved,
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
        if ($request->boolean('mark_all')) {
            $ownerId = Auth::guard('owner')->id();
            $items = Changelog::published()->get();
            foreach ($items as $item) {
                $item->markAsViewedBy($ownerId, 'owner', false);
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

        $changelog->markAsViewedBy(
            Auth::guard('owner')->id(),
            'owner',
            $request->boolean('full_view')
        );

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
                'content' => $latestChangelog->content,
                'features_added' => $latestChangelog->features_added,
                'features_fixed' => $latestChangelog->features_fixed,
                'features_improved' => $latestChangelog->features_improved,
                'type' => $latestChangelog->type,
                'is_critical' => $latestChangelog->is_critical,
                'release_date' => $latestChangelog->release_date->format('M d, Y'),
                'has_viewed' => $hasViewed,
            ],
        ]);
    }

    
}
