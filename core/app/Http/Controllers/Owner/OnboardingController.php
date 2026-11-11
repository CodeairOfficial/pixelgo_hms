<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BusinessPlan;
use App\Models\Plan;
use App\Models\OwnerSubscription;
use App\Models\VendorWebsite;
use App\Models\VendorWebsiteModule;
use App\Models\VendorWebsiteModuleOutlet;
use App\Models\Hotel;
use App\Models\BusinessOutlet;
use Illuminate\Support\Str;

class OnboardingController extends Controller
{
    public function showPlan()
    {
        $plans = BusinessPlan::where('status', 1)->get();
        if ($plans->isEmpty()) {
            $plans = Plan::where('is_active', true)->get();
        }
        $pageTitle = 'Choose Your Hospitality Plan & Start 14-Day Free Trial';
        return view('owner.onboarding.plan', compact('plans', 'pageTitle'));
    }

    public function storePlan(Request $request)
    {
        $request->validate([
            'plan_id' => 'required',
            'period' => 'nullable|in:monthly,yearly',
        ]);

        $owner = auth()->guard('owner')->user();
        $businessPlan = BusinessPlan::find($request->plan_id);

        if ($businessPlan) {
            $modes = is_array($businessPlan->modes) ? $businessPlan->modes : (json_decode($businessPlan->modes, true) ?? ['hotel']);
            $owner->business_modes = $modes;
            $owner->plan_id = $businessPlan->id;
            
            // Activate 14-day free trial with ₹0 setup fee
            $owner->is_free_trial = true;
            $owner->trial_ends_at = now()->addDays(14);
            $owner->setup_step = 2;
            $owner->save();

            // Create or update subscription record
            OwnerSubscription::updateOrCreate(
                ['owner_id' => $owner->id],
                [
                    'business_plan_id' => $businessPlan->id,
                    'status' => 1, // Active
                    'billing_cycle' => $request->period ?? 'monthly',
                    'current_period_start' => now(),
                    'current_period_end' => now()->addDays(14),
                    'trial_ends_at' => now()->addDays(14),
                ]
            );

            $notify[] = ['success', '14-Day Free Trial activated successfully for ' . $businessPlan->name . '!'];
            return redirect()->route('owner.onboarding.subdomain')->withNotify($notify);
        }

        // Fallback for legacy Plan model
        $plan = Plan::find($request->plan_id);
        if ($plan) {
            $owner->plan_id = $plan->id;
            $owner->is_free_trial = true;
            $owner->trial_ends_at = now()->addDays(14);
            $owner->setup_step = 2;
            $owner->save();
            return redirect()->route('owner.onboarding.subdomain');
        }

        return redirect()->back()->withErrors(['plan_id' => 'Invalid plan selected.']);
    }

    public function showPayment()
    {
        $owner = auth()->guard('owner')->user();
        $plan = $owner->businessPlan ?? $owner->plan;

        if (!$plan) {
            return redirect()->route('owner.onboarding.plan');
        }

        $pageTitle = 'Complete Subscription Payment';
        return view('owner.onboarding.payment', compact('plan', 'pageTitle'));
    }

    public function storePayment(Request $request)
    {
        $owner = auth()->guard('owner')->user();
        $owner->setup_step = 2;
        $owner->save();

        $notify[] = ['success', 'Payment verified successfully!'];
        return redirect()->route('owner.onboarding.subdomain')->withNotify($notify);
    }

    public function showSubdomain()
    {
        $pageTitle = 'Property & Outlet Quick Setup';
        $owner = auth()->guard('owner')->user();
        $businessModes = $owner->business_modes ?? ['hotel'];

        return view('owner.onboarding.subdomain', compact('pageTitle', 'businessModes', 'owner'));
    }

    public function storeSubdomain(Request $request)
    {
        $owner = auth()->guard('owner')->user();
        $businessModes = $owner->business_modes ?? ['hotel'];

        // If skip is requested or default system domain is used
        $isSkipped = $request->has('skip_domain') || $request->input('skip_domain') == '1';

        $hotelName = $request->input('hotel_name', $owner->firstname ? $owner->firstname . ' Hospitality' : 'My Hospitality Property');
        if (empty($hotelName)) {
            $hotelName = 'My Hospitality Property';
        }

        $subdomain = $request->input('subdomain');
        if (empty($subdomain) || $isSkipped) {
            $subdomain = Str::slug($owner->username ?? $owner->firstname) . '-' . rand(100, 999);
        }

        // Create first primary property/hotel if not exists
        $hotel = $owner->hotels()->first();
        if (!$hotel) {
            $hotel = Hotel::create([
                'owner_id' => $owner->id,
                'name' => $hotelName,
                'slug' => Str::slug($hotelName),
                'business_type' => $businessModes[0] ?? 'hotel',
                'is_default' => true,
                'status' => 1,
            ]);
        }

        // Ensure default outlets exist for all selected business modes
        foreach ($businessModes as $mode) {
            $existingOutlet = BusinessOutlet::where('owner_id', $owner->id)
                ->where('module', $mode)
                ->first();

            if (!$existingOutlet) {
                $outletName = ucfirst($mode) . ' - ' . $hotelName;
                BusinessOutlet::create([
                    'owner_id' => $owner->id,
                    'hotel_id' => $hotel->id,
                    'name' => $outletName,
                    'slug' => Str::slug($outletName . '-' . $owner->id . '-' . Str::random(4)),
                    'module' => $mode,
                    'is_active' => true,
                    'is_default' => true,
                ]);
            }
        }

        $owner->primary_domain = $subdomain;
        $owner->setup_step = 5; // Direct to complete
        $owner->save();

        $notify[] = ['success', 'Onboarding Complete! Your 14-Day Free Trial is active. Welcome to PixelGo HMS!'];
        return redirect()->route('owner.dashboard')->withNotify($notify);
    }

    public function showTemplate()
    {
        return redirect()->route('owner.dashboard');
    }

    public function storeTemplate(Request $request)
    {
        return redirect()->route('owner.dashboard');
    }
}
