<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\OwnerPaymentGateway;
use Illuminate\Http\Request;

class PaymentGatewayController extends Controller
{
    public function index()
    {
        $owner = auth()->user();
        $gateways = OwnerPaymentGateway::where('owner_id', $owner->id)->get()->keyBy('gateway_name');

        return responseSuccess('payment_gateways', ['Payment gateways fetched successfully'], [
            'gateways' => $gateways
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'gateway_name' => 'required|string|in:payu,cashfree,phonepe,paytm,ccavenue,gokwik,upi,bank_transfer',
            'is_active' => 'nullable|boolean',
            'credentials' => 'required|array',
        ]);

        $owner = auth()->user();
        
        $gateway = OwnerPaymentGateway::firstOrNew([
            'owner_id' => $owner->id,
            'gateway_name' => $request->gateway_name,
        ]);

        $gateway->credentials = $request->credentials;
        $gateway->is_active = $request->is_active ? 1 : 0;
        $gateway->save();

        return responseSuccess('payment_gateway_updated', [ucfirst($request->gateway_name) . ' gateway configuration updated successfully.'], [
            'gateway' => $gateway
        ]);
    }
}
