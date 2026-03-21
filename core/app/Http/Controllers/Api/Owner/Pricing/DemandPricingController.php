<?php

namespace App\Http\Controllers\Api\Owner\Pricing;

use App\Http\Controllers\Controller;
use App\Models\DemandPricingRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DemandPricingController extends Controller
{
    public function index()
    {
        $ownerId = getOwnerParentId();
        $rules = DemandPricingRule::where('owner_id', $ownerId)
            ->with('roomType')
            ->latest()
            ->paginate(getPaginate());

        return responseSuccess('rules_fetched', ['Demand pricing rules fetched'], [
            'rules' => $rules
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'room_type_id' => 'nullable|exists:room_types,id',
            'occupancy_threshold_min' => 'required|integer|min:0|max:100',
            'occupancy_threshold_max' => 'required|integer|min:0|max:100|gte:occupancy_threshold_min',
            'daily_adjustment' => 'required|numeric',
            'priority' => 'required|integer',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->all());
        }

        $id = $request->id;
        $rule = $id ? DemandPricingRule::where('owner_id', getOwnerParentId())->find($id) : new DemandPricingRule();

        if ($id && !$rule) {
            return responseError('rule_not_found', ['Rule not found'], 404);
        }

        $rule->owner_id = getOwnerParentId();
        $rule->name = $request->name;
        $rule->room_type_id = $request->room_type_id;
        $rule->occupancy_threshold_min = $request->occupancy_threshold_min;
        $rule->occupancy_threshold_max = $request->occupancy_threshold_max;
        $rule->daily_adjustment = $request->daily_adjustment;
        $rule->priority = $request->priority;
        $rule->is_active = $request->is_active ?? 1;
        
        // Optional fields
        $rule->hourly_adjustment = $request->hourly_adjustment ?? 0;
        $rule->monthly_adjustment = $request->monthly_adjustment ?? 0;
        $rule->pricing_type = $request->pricing_type ?? 'fixed'; // fixed or percentage
        $rule->days_in_advance = $request->days_in_advance ?? 0;

        $rule->save();

        return responseSuccess('rule_saved', ['Demand pricing rule saved successfully'], [
            'rule' => $rule
        ]);
    }

    public function destroy($id)
    {
        $rule = DemandPricingRule::where('owner_id', getOwnerParentId())->find($id);
        if (!$rule) {
            return responseError('rule_not_found', ['Rule not found'], 404);
        }

        $rule->delete();
        return responseSuccess('rule_deleted', ['Rule deleted successfully']);
    }
}
