<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\BusinessPlan;
use App\Models\OwnerSubscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index()
    {
        $owner = auth()->user();
        
        $subscriptions = OwnerSubscription::where('owner_id', $owner->id)
                            ->with('businessPlan')
                            ->orderBy('id', 'desc')
                            ->get();
                            
        $availablePlans = BusinessPlan::where('status', 1)->orderBy('id', 'desc')->get();

        return responseSuccess('subscriptions_data', ['Subscriptions fetched successfully'], [
            'subscriptions' => $subscriptions,
            'available_plans' => $availablePlans
        ]);
    }

    public function purchase(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:business_plans,id',
            'outlets' => 'required|integer|min:1',
        ]);

        $owner = auth()->user();
        $plan = BusinessPlan::findOrFail($request->plan_id);
        
        $totalPrice = $plan->base_price + ($plan->additional_outlet_price * ($request->outlets - 1));

        // Note: For actual payment flow, we might need a gateway here. 
        // We will just directly assign it for now like the web controller.
        
        $subscription = new OwnerSubscription();
        $subscription->owner_id = $owner->id;
        $subscription->business_plan_id = $plan->id;
        $subscription->modes = $plan->modes;
        $subscription->outlets = $request->outlets;
        $subscription->price = $totalPrice;
        $subscription->expires_at = $plan->billing_cycle == 'yearly' ? now()->addYear() : now()->addMonth();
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

        return responseSuccess('subscription_purchased', ['Subscription purchased successfully.'], [
            'subscription' => $subscription,
            'user' => $owner
        ]);
    }
}
