<?php

namespace App\Http\Controllers\Api\Owner\Pricing;

use App\Http\Controllers\Controller;
use App\Models\SeasonalPricingRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SeasonalPricingController extends Controller
{
    public function index()
    {
        $ownerId = getOwnerParentId();
        $rules = SeasonalPricingRule::where('owner_id', $ownerId)
            ->with('roomType')
            ->latest()
            ->paginate(getPaginate());

        return responseSuccess('rules_fetched', ['Seasonal pricing rules fetched'], [
            'rules' => $rules
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'room_type_id' => 'nullable|exists:room_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'daily_adjustment' => 'required|numeric',
            'priority' => 'required|integer',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->all());
        }

        $id = $request->id;
        $rule = $id ? SeasonalPricingRule::where('owner_id', getOwnerParentId())->find($id) : new SeasonalPricingRule();

        if ($id && !$rule) {
            return responseError('rule_not_found', ['Rule not found'], 404);
        }

        $rule->owner_id = getOwnerParentId();
        $rule->name = $request->name;
        $rule->room_type_id = $request->room_type_id;
        $rule->start_date = $request->start_date;
        $rule->end_date = $request->end_date;
        $rule->daily_adjustment = $request->daily_adjustment;
        $rule->priority = $request->priority;
        $rule->is_active = $request->is_active ?? 1;
        
        // Optional fields
        $rule->hourly_adjustment = $request->hourly_adjustment ?? 0;
        $rule->monthly_adjustment = $request->monthly_adjustment ?? 0;
        $rule->pricing_type = $request->pricing_type ?? 'fixed'; // fixed or percentage

        $rule->save();

        return responseSuccess('rule_saved', ['Seasonal pricing rule saved successfully'], [
            'rule' => $rule
        ]);
    }

    public function destroy($id)
    {
        $rule = SeasonalPricingRule::where('owner_id', getOwnerParentId())->find($id);
        if (!$rule) {
            return responseError('rule_not_found', ['Rule not found'], 404);
        }

        $rule->delete();
        return responseSuccess('rule_deleted', ['Rule deleted successfully']);
    }
}
