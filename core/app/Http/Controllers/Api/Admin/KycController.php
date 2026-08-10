<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use Illuminate\Http\Request;

class KycController extends Controller
{
    public function pending()
    {
        $owners = Owner::where('kyc_status', 0)->latest()->get();

        $kycRequests = $owners->map(function($owner) {
            return [
                'id' => $owner->id,
                'status' => 0,
                'owner' => $owner
            ];
        });

        return responseSuccess('success', ['Data fetched successfully'], ['kyc' => $kycRequests]);
    }

    public function approved()
    {
        $owners = Owner::where('kyc_status', 1)->latest()->get();

        $kycRequests = $owners->map(function($owner) {
            return [
                'id' => $owner->id,
                'status' => 1,
                'owner' => $owner
            ];
        });

        return responseSuccess('success', ['Data fetched successfully'], ['kyc' => $kycRequests]);
    }

    public function rejected()
    {
        $owners = Owner::where('kyc_status', 2)->latest()->get();

        $kycRequests = $owners->map(function($owner) {
            return [
                'id' => $owner->id,
                'status' => 2,
                'owner' => $owner
            ];
        });

        return responseSuccess('success', ['Data fetched successfully'], ['kyc' => $kycRequests]);
    }

    public function approve($id)
    {
        $owner = Owner::findOrFail($id);
        $owner->kyc_status = 1;
        $owner->save();

        return responseSuccess('success', ['KYC approved successfully']);
    }

    public function reject($id)
    {
        $owner = Owner::findOrFail($id);
        $owner->kyc_status = 2;
        $owner->save();

        return responseSuccess('success', ['KYC rejected successfully']);
    }
}
