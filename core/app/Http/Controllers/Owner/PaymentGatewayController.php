<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\OwnerPaymentGateway;
use Illuminate\Http\Request;

class PaymentGatewayController extends Controller
{
    public function index()
    {
        $pageTitle = 'Payment Gateway Configuration';
        $gateways = OwnerPaymentGateway::where('owner_id', authOwner()->id)->get()->keyBy('gateway_name');

        return view('owner.payment_gateways.index', compact('pageTitle', 'gateways'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'gateway_name' => 'required|string|in:payu,cashfree,phonepe,paytm,ccavenue,gokwik,upi,bank_transfer',
            'is_active' => 'nullable|boolean',
            'credentials' => 'required|array',
        ]);

        $owner = authOwner();
        
        $gateway = OwnerPaymentGateway::firstOrNew([
            'owner_id' => $owner->id,
            'gateway_name' => $request->gateway_name,
        ]);

        $gateway->credentials = $request->credentials;
        $gateway->is_active = $request->has('is_active') ? 1 : 0;
        $gateway->save();

        $notify[] = ['success', ucfirst($request->gateway_name) . ' gateway configuration updated successfully.'];
        return back()->withNotify($notify);
    }
}
