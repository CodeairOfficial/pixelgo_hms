<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Changelog;
use App\Models\ChangelogView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ChangelogController extends Controller
{
    /**
     * Display a listing of changelogs
     */
    public function index()
    {
        $changelogs = Changelog::with(['creator', 'views'])
            ->withCount(['changelog_views', 'adminViews', 'ownerViews'])
            ->orderBy('release_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $pageTitle = 'Changelog Management';
        return view('admin.changelog.index', compact('changelogs', 'pageTitle'));
    }

    /**
     * Show the form for creating a new changelog
     */
    public function create()
    {
        $pageTitle = 'Create New Changelog';
        return view('admin.changelog.create', compact('pageTitle'));
    }

    /**
     * Store a newly created changelog
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'version' => 'required|string|max:20|unique:changelogs,version',
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string|max:500',
            'content' => 'required|string',
            'features_added' => 'nullable|string',
            'features_fixed' => 'nullable|string',
            'features_improved' => 'nullable|string',
            'technical_details' => 'nullable|string',
            'impact_details' => 'nullable|string',
            'type' => 'required|in:major,minor,patch,hotfix',
            'status' => 'required|in:draft,published,archived',
            'show_popup' => 'boolean',
            'is_critical' => 'boolean',
            'release_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            $notify[] = ['error', 'Validation failed. Please check your input.'];
            return back()->withNotify($notify)->withInput();
        }

        $changelog = new Changelog();
        $changelog->version = $request->version;
        $changelog->title = $request->title;
        $changelog->summary = $request->summary;
        $changelog->content = $request->content;
        $changelog->features_added = $request->features_added;
        $changelog->features_fixed = $request->features_fixed;
        $changelog->features_improved = $request->features_improved;
        $changelog->technical_details = $request->technical_details;
        $changelog->impact_details = $request->impact_details;
        $changelog->type = $request->type;
        $changelog->status = $request->status;
        $changelog->show_popup = $request->has('show_popup');
        $changelog->is_critical = $request->has('is_critical');
        $changelog->release_date = $request->release_date;
        $changelog->created_by = Auth::guard('admin')->id();
        $changelog->save();

        $notify[] = ['success', 'Changelog created successfully'];
        return redirect()->route('admin.changelog.index')->withNotify($notify);
    }

    /**
     * Display the specified changelog
     */
    public function show($version)
    {
        $changelog = Changelog::where('version', $version)->firstOrFail();
        $changelog->load(['creator', 'views.admin', 'views.owner']);

        $changelog->markAsViewedBy(Auth::guard('admin')->id(), 'admin', true);

        $pageTitle = 'Changelog Details - ' . $changelog->formatted_version;
        return view('admin.changelog.show', compact('changelog', 'pageTitle'));
    }

    /**
     * Show the form for editing the specified changelog
     */
    public function edit($version)
    {
        $changelog = Changelog::where('version', $version)->firstOrFail();
        $pageTitle = 'Edit Changelog - ' . $changelog->formatted_version;
        return view('admin.changelog.edit', compact('changelog', 'pageTitle'));
    }

    /**
     * Update the specified changelog
     */
    public function update(Request $request, $version)
    {
        $changelog = Changelog::where('version', $version)->firstOrFail();

        $validator = Validator::make($request->all(), [
            'version' => 'required|string|max:20|unique:changelogs,version,' . $changelog->id,
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string|max:500',
            'content' => 'required|string',
            'features_added' => 'nullable|string',
            'features_fixed' => 'nullable|string',
            'features_improved' => 'nullable|string',
            'technical_details' => 'nullable|string',
            'impact_details' => 'nullable|string',
            'type' => 'required|in:major,minor,patch,hotfix',
            'status' => 'required|in:draft,published,archived',
            'show_popup' => 'boolean',
            'is_critical' => 'boolean',
            'release_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            $notify[] = ['error', 'Validation failed. Please check your input.'];
            return back()->withNotify($notify)->withInput();
        }

        $changelog->version = $request->version;
        $changelog->title = $request->title;
        $changelog->summary = $request->summary;
        $changelog->content = $request->content;
        $changelog->features_added = $request->features_added;
        $changelog->features_fixed = $request->features_fixed;
        $changelog->features_improved = $request->features_improved;
        $changelog->technical_details = $request->technical_details;
        $changelog->impact_details = $request->impact_details;
        $changelog->type = $request->type;
        $changelog->status = $request->status;
        $changelog->show_popup = $request->has('show_popup');
        $changelog->is_critical = $request->has('is_critical');
        $changelog->release_date = $request->release_date;
        $changelog->save();

        $notify[] = ['success', 'Changelog updated successfully'];
        return redirect()->route('admin.changelog.index')->withNotify($notify);
    }

    /**
     * Remove the specified changelog
     */
    public function destroy($id)
    {
        try {
            \Illuminate\Support\Facades\DB::beginTransaction();
            $changelog = Changelog::findOrFail($id);
            // Delete views manually just in case cascade fails
            $changelog->views()->delete();
            $changelog->delete();
            \Illuminate\Support\Facades\DB::commit();
            $notify[] = ['success', 'Changelog deleted successfully'];
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            $notify[] = ['error', 'Failed to delete changelog: ' . $e->getMessage()];
        }
        return back()->withNotify($notify);
    }

    /**
     * Display changelogs for admin viewing
     */
    public function view()
    {
        $changelogs = Changelog::published()
            ->orderBy('release_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $pageTitle = 'System Changelogs';
        return view('admin.changelog.view', compact('changelogs', 'pageTitle'));
    }

    /**
     * Get unviewed changelogs for popup
     */
    public function getUnviewed()
    {
        $unviewedChangelogs = Changelog::getUnviewedForUser(Auth::guard('admin')->id(), 'admin');
        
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
        $validator = Validator::make($request->all(), [
            'changelog_id' => 'required|exists:changelogs,id',
            'full_view' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Invalid request']);
        }

        $changelog = Changelog::find($request->changelog_id);
        $changelog->markAsViewedBy(
            Auth::guard('admin')->id(), 
            'admin', 
            $request->boolean('full_view')
        );

        return response()->json(['success' => true]);
    }

    /**
     * Get changelog statistics
     */
    public function statistics()
    {
        // Basic statistics
        $statistics = [
            'total_changelogs' => Changelog::count(),
            'published_changelogs' => Changelog::published()->count(),
            'draft_changelogs' => Changelog::where('status', 'draft')->count(),
            'critical_changelogs' => Changelog::critical()->count(),
            'recent_changelogs' => Changelog::recent(30)->count(),
            'total_views' => ChangelogView::count(),
            'admin_views' => ChangelogView::adminViews()->count(),
            'owner_views' => ChangelogView::ownerViews()->count(),
            'popup_views' => ChangelogView::where('popup_viewed', true)->count(),
        ];

        // Types distribution
        $types = Changelog::selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->pluck('count', 'type')
            ->toArray();
        
        $statistics['types'] = $types;

        // Monthly statistics (last 12 months)
        $monthly = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthKey = $month->format('M Y');
            $monthly[$monthKey] = Changelog::whereYear('release_date', $month->year)
                ->whereMonth('release_date', $month->month)
                ->count();
        }
        $statistics['monthly'] = $monthly;

        // Recent changelogs (last 10)
        $recent_changelogs = Changelog::published()
            ->withCount('changelog_views')
            ->orderBy('release_date', 'desc')
            ->take(10)
            ->get();

        // Top viewed changelogs
        $top_viewed = Changelog::published()
            ->withCount('changelog_views')
            ->orderBy('changelog_views_count', 'desc')
            ->take(5)
            ->get();

        // Critical updates
        $critical_updates = Changelog::critical()
            ->published()
            ->latest('release_date')
            ->take(5)
            ->get();

        $pageTitle = 'Changelog Statistics';
        return view('admin.changelog.statistics', compact('statistics', 'recent_changelogs', 'top_viewed', 'critical_updates', 'pageTitle'));
    }

    /**
     * Toggle popup status
     */
    public function togglePopup($id)
    {
        $changelog = Changelog::findOrFail($id);
        $changelog->show_popup = !$changelog->show_popup;
        $changelog->save();

        return response()->json([
            'success' => true,
            'message' => $changelog->show_popup ? 'Popup enabled successfully' : 'Popup disabled successfully',
            'status' => $changelog->show_popup
        ]);
    }
}
