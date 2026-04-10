<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BusinessPlan;
use Illuminate\Http\Request;

class BusinessPlanController extends Controller
{
    public function index()
    {
        $pageTitle = 'Subscription Plans';
        $plans = BusinessPlan::orderBy('id', 'desc')->get();
        return view('admin.plans.index', compact('pageTitle', 'plans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'modes' => 'required|array|min:1',
            'modes.*' => 'in:hotel,restaurant,bar,banquet,resort',
            'base_price' => 'required|numeric|min:0',
            'additional_outlet_price' => 'required|numeric|min:0',
            'billing_cycle' => 'required|in:monthly,yearly',
            'features' => 'nullable|array',
        ]);

        $plan = new BusinessPlan();
        $plan->name = $request->name;
        $plan->modes = $request->modes;
        $plan->base_price = $request->base_price;
        $plan->additional_outlet_price = $request->additional_outlet_price;
        $plan->billing_cycle = $request->billing_cycle;
        $plan->features = $request->features ? array_values(array_filter($request->features)) : [];
        $plan->save();

        $notify[] = ['success', 'Subscription plan created successfully'];
        return back()->withNotify($notify);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'modes' => 'required|array|min:1',
            'modes.*' => 'in:hotel,restaurant,bar,banquet,resort',
            'base_price' => 'required|numeric|min:0',
            'additional_outlet_price' => 'required|numeric|min:0',
            'billing_cycle' => 'required|in:monthly,yearly',
            'features' => 'nullable|array',
        ]);

        $plan = BusinessPlan::findOrFail($id);
        $plan->name = $request->name;
        $plan->modes = $request->modes;
        $plan->base_price = $request->base_price;
        $plan->additional_outlet_price = $request->additional_outlet_price;
        $plan->billing_cycle = $request->billing_cycle;
        $plan->features = $request->features ? array_values(array_filter($request->features)) : [];
        $plan->save();

        $notify[] = ['success', 'Subscription plan updated successfully'];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        $plan = BusinessPlan::findOrFail($id);
        $plan->status = $plan->status == 1 ? 0 : 1;
        $plan->save();

        $notify[] = ['success', 'Subscription plan status updated successfully'];
        return back()->withNotify($notify);
    }
}
