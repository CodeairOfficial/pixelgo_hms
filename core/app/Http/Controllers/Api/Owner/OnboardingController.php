<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Owner;

class OnboardingController extends Controller
{
    public function setBusinessModes(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'business_modes' => 'required|array|min:1',
            'business_modes.*' => 'in:Hotel,Restaurant,Bar,Banquet'
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->all(), 422);
        }

        $owner = auth()->user();
        $owner->business_modes = json_encode($request->business_modes);
        $owner->save();

        return responseSuccess('business_modes_updated', ['Business modes updated successfully'], [
            'business_modes' => json_decode($owner->business_modes)
        ]);
    }

    public function completeOnboarding(Request $request)
    {
        $owner = auth()->user();
        $owner->is_onboarded = 1;
        $owner->save();

        return responseSuccess('onboarding_completed', ['Onboarding completed successfully']);
    }
}
