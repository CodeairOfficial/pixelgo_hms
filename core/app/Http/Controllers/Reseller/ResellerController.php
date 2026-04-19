<?php

namespace App\Http\Controllers\Reseller;

use App\Http\Controllers\Controller;
use App\Models\Changelog;
use App\Models\Owner;
use App\Models\ResellerTransaction;
use App\Models\ResellerWithdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class ResellerController extends Controller
{
    public function dashboard()
    {
        $pageTitle = 'Reseller Dashboard';
        $reseller = auth()->guard('reseller')->user();
        
        $totalReferrals = Owner::where('reseller_id', $reseller->id)->count();
        $totalEarnings = ResellerTransaction::where('reseller_id', $reseller->id)->where('trx_type', '+')->sum('amount');
        $totalWithdrawn = ResellerWithdrawal::where('reseller_id', $reseller->id)->where('status', 1)->sum('amount');
        
        $recentReferrals = Owner::where('reseller_id', $reseller->id)->orderBy('id', 'desc')->limit(5)->get();
        
        return view('reseller.dashboard', compact('pageTitle', 'reseller', 'totalReferrals', 'totalEarnings', 'totalWithdrawn', 'recentReferrals'));
    }

    public function profile()
    {
        $pageTitle = 'Profile Setting';
        $reseller = auth()->guard('reseller')->user();
        return view('reseller.profile', compact('pageTitle', 'reseller'));
    }

    public function submitProfile(Request $request)
    {
        $reseller = auth()->guard('reseller')->user();
        $request->validate([
            'firstname' => 'required|string|max:40',
            'lastname' => 'required|string|max:40',
        ]);

        $reseller->firstname = $request->firstname;
        $reseller->lastname = $request->lastname;
        $reseller->save();

        $notify[] = ['success', 'Profile updated successfully'];
        return back()->withNotify($notify);
    }

    public function changePassword()
    {
        $pageTitle = 'Change Password';
        return view('reseller.password', compact('pageTitle'));
    }

    public function submitPassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'password' => 'required|confirmed|min:6',
        ]);

        $reseller = auth()->guard('reseller')->user();

        if (!Hash::check($request->old_password, $reseller->password)) {
            $notify[] = ['error', 'Password do not match !!'];
            return back()->withNotify($notify);
        }

        $reseller->password = Hash::make($request->password);
        $reseller->save();

        $notify[] = ['success', 'Password changed successfully'];
        return back()->withNotify($notify);
    }

    public function referrals()
    {
        $pageTitle = 'My Referrals';
        $reseller = auth()->guard('reseller')->user();
        $referrals = Owner::where('reseller_id', $reseller->id)->orderBy('id', 'desc')->paginate(getPaginate());
        return view('reseller.referrals.index', compact('pageTitle', 'referrals'));
    }

    public function referralDetail($id)
    {
        $pageTitle = 'Referral Detail';
        $reseller = auth()->guard('reseller')->user();
        $referral = Owner::where('reseller_id', $reseller->id)->findOrFail($id);
        
        // Detailed history/analytics for this specific vendor
        return view('reseller.referrals.detail', compact('pageTitle', 'referral'));
    }

    public function commissions()
    {
        $pageTitle = 'Commission History';
        $reseller = auth()->guard('reseller')->user();
        $commissions = ResellerTransaction::where('reseller_id', $reseller->id)->where('remark', 'commission')->orderBy('id', 'desc')->paginate(getPaginate());
        return view('reseller.commissions', compact('pageTitle', 'commissions'));
    }

    public function hideChangelogPopup()
    {
        $reseller = auth()->guard('reseller')->user();
        $reseller->hide_changelog_popup = 1;
        $reseller->save();
        return response()->json(['success' => true]);
    }

    public function getUnviewed()
    {
        $unviewedChangelogs = Changelog::getUnviewedForUser(auth()->guard('reseller')->id(), 'reseller');
        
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

    public function markAsViewed(Request $request)
    {
        $request->validate([
            'changelog_id' => 'sometimes|exists:changelogs,id',
            'full_view' => 'boolean',
        ]);

        if ($request->changelog_id) {
            $changelog = Changelog::find($request->changelog_id);
            $changelog->markAsViewedBy(
                auth()->guard('reseller')->id(), 
                'reseller', 
                $request->boolean('full_view')
            );
        } else {
            // Mark all unviewed as viewed if no specific ID
            $unviewed = Changelog::getUnviewedForUser(auth()->guard('reseller')->id(), 'reseller');
            foreach ($unviewed as $changelog) {
                $changelog->markAsViewedBy(auth()->guard('reseller')->id(), 'reseller', false);
            }
        }

        return response()->json(['success' => true]);
    }

    public function index()
    {
        $pageTitle = 'System Changelogs';
        $changelogs = Changelog::published()
            ->orderBy('release_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('reseller.changelog.index', compact('pageTitle', 'changelogs'));
    }
}
