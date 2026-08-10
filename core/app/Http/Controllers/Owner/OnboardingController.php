<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Plan;
use App\Models\VendorWebsite;
use App\Models\VendorWebsiteModule;
use App\Models\VendorWebsiteModuleOutlet;
use App\Models\TenantCustomDomain;
use App\Models\Template;
use App\Models\Hotel;
use App\Models\BusinessOutlet;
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
            'period' => 'required|in:monthly,yearly',
        ]);

        $owner = auth()->guard('owner')->user();
        $plan = Plan::findOrFail($request->plan_id);

        $owner->plan_id = $plan->id;

        if ($plan->is_trial && ($request->has('start_trial') || $plan->price <= 0)) {
            $owner->is_free_trial = true;
            $owner->trial_ends_at = now()->addDays($plan->trial_days);
            $owner->setup_step = 2;
        } elseif ($plan->price <= 0) {
            $owner->is_free_trial = false;
            $owner->setup_step = 2;
        } else {
            $owner->is_free_trial = false;
            $owner->setup_step = 1;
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

        $deposit = new \App\Models\Deposit();
        $deposit->owner_id = $owner->id;
        $deposit->method_code = $request->method_code ?? 1000;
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
        $pageTitle = 'Configure Your Website Domain';
        $owner = auth()->guard('owner')->user();
        $businessModes = $owner->business_modes ?? [];

        // Get outlets for context
        $outletsByModule = [];
        foreach ($businessModes as $mode) {
            $outletsByModule[$mode] = BusinessOutlet::where('owner_id', $owner->id)
                ->where('module', $mode)
                ->where('is_active', true)
                ->get();
        }

        return view('owner.onboarding.subdomain', compact('pageTitle', 'businessModes', 'outletsByModule'));
    }

    public function storeSubdomain(Request $request)
    {
        $owner = auth()->guard('owner')->user();
        $businessModes = $owner->business_modes ?? [];

        $rules = [
            'subdomain' => 'required|alpha_dash|unique:vendor_websites,subdomain|min:3|max:30',
            'hotel_name' => 'required|string|max:255',
        ];

        foreach ($businessModes as $mode) {
            $rules["modules.{$mode}.enabled"] = 'sometimes|boolean';
        }

        $validated = $request->validate($rules);

        // Create first hotel if not exists
        $hotel = $owner->hotels()->first();
        if (!$hotel) {
            $hotel = Hotel::create([
                'owner_id' => $owner->id,
                'name' => $request->hotel_name,
                'slug' => Str::slug($request->hotel_name),
                'business_type' => $businessModes[0] ?? 'hotel',
                'is_default' => true,
                'status' => 1,
            ]);
        }

        // Create VendorWebsite
        $website = VendorWebsite::create([
            'owner_id' => $owner->id,
            'hotel_id' => $hotel->id,
            'website_type' => 'unified',
            'domain_type' => 'subdomain',
            'subdomain' => $validated['subdomain'],
            'is_active' => true,
            'is_domain_verified' => true,
        ]);

        // Create modules for each enabled business model
        $sortOrder = 0;
        foreach ($businessModes as $mode) {
            $isEnabled = $request->input("modules.{$mode}.enabled", true);
            if (!$isEnabled) continue;

            $module = VendorWebsiteModule::create([
                'website_id' => $website->id,
                'module' => $mode,
                'hotel_id' => $hotel->id,
                'is_active' => $isEnabled,
                'sort_order' => $sortOrder++,
                'section_name' => ucfirst($mode),
                'section_slug' => $mode,
            ]);

            // Auto-link default outlets for this module
            $outlets = BusinessOutlet::where('owner_id', $owner->id)
                ->where('module', $mode)
                ->where('is_active', true)
                ->get();

            $outletSort = 0;
            foreach ($outlets as $outlet) {
                VendorWebsiteModuleOutlet::create([
                    'website_module_id' => $module->id,
                    'outlet_id' => $outlet->id,
                    'is_primary' => ($outletSort === 0),
                    'sort_order' => $outletSort++,
                ]);
            }
        }

        $owner->primary_domain = $validated['subdomain'];
        $owner->setup_step = 3;
        $owner->save();

        return redirect()->route('owner.onboarding.template');
    }

    public function showTemplate()
    {
        $owner = auth()->guard('owner')->user();
        $businessModes = $owner->business_modes ?? [];
        $templates = Template::where('is_active', true)->get();

        $pageTitle = 'Select a Template';
        return view('owner.onboarding.template', compact('templates', 'pageTitle', 'businessModes'));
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

        $owner->setup_step = 5;
        $owner->save();

        $notify[] = ['success', 'Setup Complete! Welcome to your Dashboard.'];
        return redirect()->route('owner.dashboard')->withNotify($notify);
    }
}
