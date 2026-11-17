<?php

namespace App\Http\Controllers;

use App\Models\FeatureRequest;
use Illuminate\Http\Request;

/**
 * C3 / C10 / C11 / C14 public pages. All copy here is a statement of
 * what the product does or does not do — no invented prices, no
 * invented 24/7 claims, no invented live syncs.
 */
class PublicInfoController extends Controller
{
    /** C3 — transparent pricing. The price is a USER decision: until it
     * is set in config (PIXELGO_FLAT_RATE_INR), the page says so plainly
     * instead of publishing a number. */
    public function pricing()
    {
        $flatRate = config('pixelgo_competitor.pricing.flat_rate_inr');

        return view('templates.basic.info.pricing', [
            'flatRate' => $flatRate !== null ? (float) $flatRate : null,
            'perRoomMinimum' => (bool) config('pixelgo_competitor.pricing.per_room_minimum', false),
            'pauseDuringClosure' => (bool) config('pixelgo_competitor.pricing.pause_during_closure', true),
            'refundRules' => config('pixelgo_competitor.pricing.refund_rules'),
        ]);
    }

    /** C10 — Google Hotel Ads / meta-search: clearly stated as not sold. */
    public function metaSearch()
    {
        return view('templates.basic.info.meta_search', [
            'sold' => (bool) config('pixelgo_competitor.meta_search.sold', false),
            'feeStatedUpFront' => (bool) config('pixelgo_competitor.meta_search.fee_stated_up_front', true),
        ]);
    }

    /** C11 — published cancel-anytime policy. */
    public function cancelAnytime()
    {
        return view('templates.basic.info.cancel_anytime');
    }

    /** C14 — public feature-request board (web view of the API board). */
    public function featureBoard()
    {
        $requests = FeatureRequest::orderByDesc('votes')->orderByDesc('id')->paginate(20);
        $shipped = FeatureRequest::where('status', 'shipped')->orderByDesc('shipped_at')->limit(20)->get();

        return view('templates.basic.info.feature_board', [
            'requests' => $requests,
            'shipped' => $shipped,
        ]);
    }

    public function fileFeatureRequest(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:60',
            'hotel_name' => 'nullable|string|max:255',
            'contact_name' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
        ]);

        FeatureRequest::create([
            'hotel_name' => $request->hotel_name,
            'contact_name' => $request->contact_name,
            'contact_email' => $request->contact_email,
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category ?? 'general',
            'status' => 'new',
        ]);

        return redirect()->route('public.feature_board')->with('success', 'Feature request filed. You can track its status on this board.');
    }
}
