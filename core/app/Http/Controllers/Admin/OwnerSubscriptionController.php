<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use App\Models\BusinessPlan;
use App\Models\OwnerSubscription;
use Illuminate\Http\Request;

class OwnerSubscriptionController extends Controller
{
    public function index()
    {
        $pageTitle = 'Subscriber List';
        
        $subscriptions = OwnerSubscription::with(['owner', 'businessPlan'])
            ->orderBy('id', 'desc')
            ->paginate(getPaginate());

        $owners = Owner::active()->where('parent_id', 0)->get();
        $businessPlans = BusinessPlan::where('status', 1)->get();

        return view('admin.subscriptions.index', compact('pageTitle', 'subscriptions', 'owners', 'businessPlans'));
    }

    public function assignPlan(Request $request)
    {
        $request->validate([
            'owner_id' => 'required|exists:owners,id',
            'business_plan_id' => 'required|exists:business_plans,id',
            'outlets' => 'required|integer|min:1',
            'expiry_date' => 'nullable|date',
        ]);

        $owner = Owner::where('parent_id', 0)->findOrFail($request->owner_id);

        $plan = BusinessPlan::findOrFail($request->business_plan_id);
        
        $subscription = new OwnerSubscription();
        $subscription->owner_id = $owner->id;
        $subscription->business_plan_id = $plan->id;
        $subscription->modes = $plan->modes;
        $subscription->outlets = $request->outlets;
        $subscription->price = 0; // Manually assigned by admin
        $subscription->expires_at = $request->expiry_date ? \Carbon\Carbon::parse($request->expiry_date) : null;
        $subscription->status = 1;
        $subscription->save();

        // Update owner's business modes
        $modes = is_array($owner->business_modes) ? $owner->business_modes : json_decode($owner->business_modes, true) ?? [];
        $allowedOutlets = is_array($owner->allowed_outlets) ? $owner->allowed_outlets : json_decode($owner->allowed_outlets, true) ?? [];
        
        foreach ($plan->modes as $m) {
            if (!in_array($m, $modes)) {
                $modes[] = $m;
            }
            $allowedOutlets[$m] = ($allowedOutlets[$m] ?? 0) + $request->outlets;
        }
        
        $owner->business_modes = array_values(array_unique($modes));
        $owner->allowed_outlets = $allowedOutlets;
        
        $owner->save();
        $planName = $plan->name;

        $notify[] = ['success', 'Plan (' . $planName . ') assigned to vendor successfully.'];
        return back()->withNotify($notify);
    }

    public function notifyVendor(Request $request)
    {
        $request->validate([
            'owner_id' => 'required|exists:owners,id',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $owner = Owner::findOrFail($request->owner_id);

        notify($owner, 'DEFAULT', [
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        $notify[] = ['success', 'Notification sent successfully to vendor.'];
        return back()->withNotify($notify);
    }
}
