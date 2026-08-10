<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Feature;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;

class PlanController extends Controller
{
    public function index()
    {
        $pageTitle = 'Subscription Plans';
        $plans = Plan::latest()->get();
        $general = gs();
        if (Feature::count() === 0) {
            $defaults = [
                ['code' => 'custom_domain', 'name' => 'Custom Domain', 'price_amount' => 0, 'unit_label' => null, 'enabled' => 1],
                ['code' => 'restaurant', 'name' => 'Restaurant Operation', 'price_amount' => 0, 'unit_label' => null, 'enabled' => 1],
                ['code' => 'add_hotel', 'name' => 'Add Hotel', 'price_amount' => 0, 'unit_label' => 'per hotel', 'enabled' => 1],
                ['code' => 'weather', 'name' => 'Weather', 'price_amount' => 0, 'unit_label' => null, 'enabled' => 1],
                ['code' => 'google_maps', 'name' => 'Google Maps', 'price_amount' => 0, 'unit_label' => null, 'enabled' => 1],
                ['code' => 'whatsapp', 'name' => 'WhatsApp', 'price_amount' => 0, 'unit_label' => null, 'enabled' => 1],
            ];
            foreach ($defaults as $d) {
                if (!Feature::where('code', $d['code'])->exists()) {
                    Feature::create($d);
                }
            }
        }
        $features = Feature::orderBy('name')->get();
        return view('admin.plans.index', compact('pageTitle', 'plans', 'general', 'features'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'max_hotels' => 'required|integer|min:1',
            'features' => 'nullable|array',
            'features.*' => 'string|max:255',
            'hotel_features' => 'nullable|array',
            'hotel_features.*' => 'string|max:255',
            'restaurant_features' => 'nullable|array',
            'restaurant_features.*' => 'string|max:255',
            'integration_features' => 'nullable|array',
            'integration_features.*' => 'string|max:255',
            'description' => 'nullable|string',
            'trial_days' => 'nullable|integer|min:0',
        ]);

        $plan = new Plan();
        $plan->name = $request->name;
        $plan->slug = Str::slug($request->name);
        $plan->is_trial = $request->is_trial ? 1 : 0;
        $plan->price = $plan->is_trial ? 0 : ($request->price ?? 0);
        $plan->duration_days = $request->duration_days;
        $plan->max_hotels = $request->max_hotels;
        $plan->description = $request->description;
        $plan->features = $request->features ?? [];
        $plan->hotel_features = $request->hotel_features ?? [];
        $plan->restaurant_features = $request->restaurant_features ?? [];
        $plan->integration_features = $request->integration_features ?? [];
        $plan->allow_custom_domain = $request->allow_custom_domain ? 1 : 0;
        if (Schema::hasColumn('plans', 'allow_guest_site')) {
            $plan->allow_guest_site = $request->allow_guest_site ? 1 : 0;
        }
        $plan->trial_days = $request->trial_days ?? 0;
        $plan->is_active = 1;
        $plan->save();

        $notify[] = ['success', 'Plan created successfully'];
        return back()->withNotify($notify);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'max_hotels' => 'required|integer|min:1',
            'features' => 'nullable|array',
            'features.*' => 'string|max:255',
            'hotel_features' => 'nullable|array',
            'hotel_features.*' => 'string|max:255',
            'restaurant_features' => 'nullable|array',
            'restaurant_features.*' => 'string|max:255',
            'integration_features' => 'nullable|array',
            'integration_features.*' => 'string|max:255',
            'description' => 'nullable|string',
            'trial_days' => 'nullable|integer|min:0',
        ]);

        $plan = Plan::findOrFail($id);
        $plan->name = $request->name;
        $plan->is_trial = $request->is_trial ? 1 : 0;
        $plan->price = $plan->is_trial ? 0 : ($request->price ?? 0);
        $plan->duration_days = $request->duration_days;
        $plan->max_hotels = $request->max_hotels;
        $plan->description = $request->description;
        $plan->features = $request->features ?? [];
        $plan->hotel_features = $request->hotel_features ?? [];
        $plan->restaurant_features = $request->restaurant_features ?? [];
        $plan->integration_features = $request->integration_features ?? [];
        $plan->allow_custom_domain = $request->allow_custom_domain ? 1 : 0;
        if (Schema::hasColumn('plans', 'allow_guest_site')) {
            $plan->allow_guest_site = $request->allow_guest_site ? 1 : 0;
        }
        $plan->trial_days = $request->trial_days ?? 0;
        $plan->save();

        $notify[] = ['success', 'Plan updated successfully'];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        $plan = Plan::findOrFail($id);
        $plan->is_active = !$plan->is_active;
        $plan->save();

        $notify[] = ['success', 'Plan status updated successfully'];
        return back()->withNotify($notify);
    }
}
