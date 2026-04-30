<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Plan;
use App\Models\VendorWebsite;
use App\Models\TenantCustomDomain;
use App\Models\Template;
use App\Models\Hotel;
use Illuminate\Support\Str;

class OnboardingController extends Controller
{
    public function showPlan()
    {
        $plans = Plan::where('is_active', true)->get();
        $pageTitle = 'Select a Plan';
        return view('owner.onboarding.plan', compact('plans', 'pageTitle'));
    }

    public function storePlan(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'period' => 'required|in:monthly,yearly', // Assuming simple periods for now
        ]);

        $owner = auth()->guard('owner')->user();
        $plan = Plan::findOrFail($request->plan_id);

        $owner->plan_id = $plan->id;
        
        // Check for Free Trial (simple logic: if plan price is 0 or explicit trial button used)
        // For now, let's assume if it's their first time, they might get a trial if selected.
        // Or if the plan itself is a "Free Tier".
        
        if ($plan->is_trial && ($request->has('start_trial') || $plan->price <= 0)) {
            $owner->is_free_trial = true;
            $owner->trial_ends_at = now()->addDays($plan->trial_days);
            $owner->setup_step = 2; // Skip Payment
        } elseif ($plan->price <= 0) {
            $owner->is_free_trial = false;
            $owner->setup_step = 2; // Skip Payment for free plans
        } else {
            $owner->is_free_trial = false;
            $owner->setup_step = 1; // Go to Payment
        }
        
        $owner->save();

        if ($owner->setup_step == 2) {
            return redirect()->route('owner.onboarding.subdomain');
        }

        return redirect()->route('owner.onboarding.payment');
    }

    public function showPayment()
    {
        $owner = auth()->guard('owner')->user();
        $plan = $owner->plan;
        
        if (!$plan) {
             return redirect()->route('owner.onboarding.plan');
        }

        $pageTitle = 'Payment';
        return view('owner.onboarding.payment', compact('plan', 'pageTitle'));
    }

    public function storePayment(Request $request)
    {
        $request->validate([
            'method_code' => 'nullable|integer',
        ]);

        $owner = auth()->guard('owner')->user();
        $plan = $owner->plan;

        // Implement Eloquent-backed logic for saving payment details
        $deposit = new \App\Models\Deposit();
        $deposit->owner_id = $owner->id;
        $deposit->method_code = $request->method_code ?? 1000; // Default or requested method
        $deposit->method_currency = 'USD';
        $deposit->amount = $plan ? $plan->price : 0;
        $deposit->charge = 0;
        $deposit->rate = 1;
        $deposit->final_amo = $plan ? $plan->price : 0;
        $deposit->btc_amo = 0;
        $deposit->btc_wallet = "";
        $deposit->trx = getTrx();
        $deposit->status = \App\Constants\Status::PAYMENT_SUCCESS;
        $deposit->save();
        
        $owner->setup_step = 2;
        $owner->save();
        
        $notify[] = ['success', 'Payment successful!'];
        return redirect()->route('owner.onboarding.subdomain')->withNotify($notify);
    }

    public function showSubdomain()
    {
        $pageTitle = 'Configure Subdomain';
        return view('owner.onboarding.subdomain', compact('pageTitle'));
    }

    public function storeSubdomain(Request $request)
    {
        $request->validate([
            'subdomain' => 'required|alpha_dash|unique:vendor_websites,subdomain|min:3',
            'hotel_name' => 'required|string|max:255',
        ]);

        $owner = auth()->guard('owner')->user();
        
        // Ensure Owner has a Hotel
        $hotel = $owner->hotels()->first();
        if (!$hotel) {
            $hotel = new Hotel();
            $hotel->owner_id = $owner->id;
            $hotel->name = $request->hotel_name;
            // Default fields
            $hotel->description = 'Welcome to ' . $request->hotel_name;
            $hotel->address = 'Update your address';
            $hotel->mobile = $owner->mobile;
            $hotel->email = $owner->email;
            $hotel->save();
        }

        // Create/Update VendorWebsite
        $website = VendorWebsite::firstOrNew(['hotel_id' => $hotel->id]);
        $website->owner_id = $owner->id;
        $website->domain_type = 'subdomain';
        $website->subdomain = $request->subdomain;
        $website->is_active = true;
        $website->save();
        
        // Also update primary_domain in owner table for legacy support if needed
        $owner->primary_domain = $request->subdomain; // or whatever logic
        $owner->setup_step = 3;
        $owner->save();

        return redirect()->route('owner.onboarding.template');
    }

    public function showTemplate()
    {
        $templates = Template::where('is_active', true)->get();
        $pageTitle = 'Select a Template';
        return view('owner.onboarding.template', compact('templates', 'pageTitle'));
    }

    public function storeTemplate(Request $request)
    {
        $request->validate([
            'template_id' => 'required|exists:templates,id',
        ]);

        $owner = auth()->guard('owner')->user();
        $website = VendorWebsite::where('owner_id', $owner->id)->firstOrFail();
        
        $website->template_id = $request->template_id;
        $website->save();

        $owner->setup_step = 5; // Complete
        $owner->save();

        $notify[] = ['success', 'Setup Complete! Welcome to your Dashboard.'];
        return redirect()->route('owner.dashboard')->withNotify($notify);
    }
}
