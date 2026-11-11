<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\OwnerPaymentGateway;
use App\Models\PaymentLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Razorpay\Api\Api as RazorpayApi;

class PaymentGatewayController extends Controller
{
    public function index()
    {
        $owner = auth()->user();
        $outletId = function_exists('getCurrentOutletId') ? getCurrentOutletId() : null;

        // makeVisible('credentials') is deliberate: the owner is reading
        // their OWN gateway settings here so the vendor app can pre-fill its
        // gateway form. Credentials stay hidden everywhere else (FA-106).
        $gateways = OwnerPaymentGateway::where('owner_id', $owner->id)
            ->get()
            ->each->makeVisible('credentials')
            ->keyBy('gateway_name');

        // Outlet activity rollup: aggregate recent transactions per gateway so
        // the owner can see what each gateway is actually capturing for the
        // active outlet. PaymentLog joins to bookings; restrict to bookings
        // owned by this owner and (when present) the active outlet.
        $bookingsTable = (new \App\Models\Booking())->getTable();
        $hasBookingOutlet = Schema::hasColumn($bookingsTable, 'outlet_id');

        $logsTable = (new PaymentLog())->getTable();
        $hasLogOutlet = Schema::hasColumn($logsTable, 'outlet_id');

        $logsQuery = PaymentLog::query()
            ->whereHas('booking', function ($q) use ($owner, $outletId, $hasBookingOutlet) {
                $q->where('owner_id', $owner->id);
                if ($outletId && $hasBookingOutlet) {
                    $q->where('outlet_id', $outletId);
                }
            });
        if ($outletId && $hasLogOutlet) {
            $logsQuery->where('outlet_id', $outletId);
        }

        $activity = (clone $logsQuery)
            ->select('gateway_name',
                DB::raw('COUNT(*) as total_count'),
                DB::raw('SUM(CASE WHEN status = "completed" THEN amount ELSE 0 END) as captured_amount'),
                DB::raw('SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending_count'),
                DB::raw('SUM(CASE WHEN status = "declined" THEN 1 ELSE 0 END) as declined_count'),
                DB::raw('MAX(created_at) as last_at')
            )
            ->whereNotNull('gateway_name')
            ->groupBy('gateway_name')
            ->get()
            ->keyBy('gateway_name');

        $recent = (clone $logsQuery)
            ->with('booking:id,booking_number,owner_id')
            ->orderBy('id', 'desc')
            ->limit(15)
            ->get(['id', 'gateway_name', 'amount', 'status', 'transaction_id', 'booking_id', 'created_at']);

        return responseSuccess('payment_gateways', ['Payment gateways fetched successfully'], [
            'gateways'        => $gateways,
            'activity'        => $activity,
            'recent_activity' => $recent,
            'outlet_id'       => $outletId,
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'gateway_name' => 'required|string|in:payu,cashfree,phonepe,paytm,ccavenue,gokwik,upi,bank_transfer,razorpay',
            'is_active'    => 'nullable|boolean',
            'credentials'  => 'required|array',
        ]);

        $owner = auth()->user();

        $gateway = OwnerPaymentGateway::firstOrNew([
            'owner_id'     => $owner->id,
            'gateway_name' => $request->gateway_name,
        ]);

        $gateway->credentials = $request->credentials;
        $gateway->is_active   = $request->is_active ? 1 : 0;
        $gateway->save();

        return responseSuccess('payment_gateway_updated',
            [ucfirst($request->gateway_name) . ' gateway configuration updated successfully.'],
            ['gateway' => $gateway]
        );
    }

    /**
     * Razorpay KYC / Route linked-account status for the authenticated vendor.
     *
     * Architectural note: this endpoint exposes ONLY the vendor's linked-
     * account metadata. The vendor never holds Razorpay API keys; all order
     * creation continues to use the platform admin's RAZORPAY_KEY / SECRET.
     * The vendor's razorpay_account_id is purely a transfer destination that
     * admin's Razorpay account routes the vendor share into via Route.
     */
    public function kycStatus()
    {
        $owner = auth()->user();

        return responseSuccess('razorpay_kyc_status', ['Razorpay KYC status fetched'], [
            'kyc' => [
                'razorpay_account_id' => $owner->razorpay_account_id,
                'kyc_status'          => $owner->kyc_status,
                'business_type'       => $owner->business_type,
                'pan_number'          => $owner->pan_number,
                'gst_number'          => $owner->gst_number,
                'bank_account_number' => $owner->bank_account_number,
                'bank_ifsc'           => $owner->bank_ifsc,
                'is_linked'           => !empty($owner->razorpay_account_id),
            ],
            'platform_razorpay_configured' => (bool) (config('razorpay.key', env('RAZORPAY_KEY'))
                && config('razorpay.secret', env('RAZORPAY_SECRET'))),
        ]);
    }

    /**
     * Submit business + bank details to provision (or refresh) a Razorpay
     * Route linked sub-merchant account. Uses admin's Razorpay credentials
     * exclusively. Once provisioned, all future bookings paid via Razorpay
     * automatically split with this account as the destination.
     */
    public function kycSubmit(Request $request)
    {
        $request->validate([
            'business_type'       => 'required|in:individual,partnership,proprietorship,public_limited,private_limited,trust,society,llp',
            'pan_number'          => 'required|string|max:20',
            'gst_number'          => 'nullable|string|max:20',
            'bank_account_number' => 'required|string|max:40',
            'bank_ifsc'           => 'required|string|max:20',
        ]);

        $owner = auth()->user();

        // Persist the locally-held KYC fields up-front so the vendor can fix
        // any Razorpay rejection without re-typing.
        $owner->business_type       = $request->business_type;
        $owner->pan_number          = $request->pan_number;
        $owner->gst_number          = $request->gst_number;
        $owner->bank_account_number = $request->bank_account_number;
        $owner->bank_ifsc           = $request->bank_ifsc;

        // If already linked, this is a no-op (Razorpay does not allow
        // mutating an existing account through this endpoint). Save and exit.
        if ($owner->razorpay_account_id) {
            $owner->save();
            return responseSuccess('razorpay_kyc_already_linked',
                ['Razorpay account already linked. Local KYC fields updated.'],
                ['kyc' => [
                    'razorpay_account_id' => $owner->razorpay_account_id,
                    'kyc_status'          => $owner->kyc_status,
                    'is_linked'           => true,
                ]]
            );
        }

        $key    = config('razorpay.key', env('RAZORPAY_KEY'));
        $secret = config('razorpay.secret', env('RAZORPAY_SECRET'));

        if (!$key || !$secret) {
            return responseError('validation_error',
                ['Platform Razorpay is not configured by the admin yet. Contact support.']
            );
        }

        try {
            // Admin's Razorpay keys — vendor never sees these. This is the
            // sole entry point Razorpay knows about; the vendor's linked
            // account is only a transfer destination.
            $api = new RazorpayApi($key, $secret);

            $legalName = collect([$owner->firstname, $owner->lastname])
                ->filter()
                ->implode(' ') ?: ($owner->username ?: 'Vendor');

            $address = $owner->address;
            if (is_string($address)) {
                $decoded = json_decode($address, true);
                $address = is_array($decoded) ? (object) $decoded : (object) [];
            } elseif (is_array($address)) {
                $address = (object) $address;
            } elseif (!is_object($address)) {
                $address = (object) [];
            }

            $accountData = [
                'email'               => $owner->email,
                'phone'               => preg_replace('/[^0-9]/', '', (string) $owner->mobile),
                'type'                => 'route',
                'reference_id'        => 'vendor_' . $owner->id,
                'legal_business_name' => $legalName,
                'business_type'       => $request->business_type,
                'profile' => [
                    'category'    => 'ecommerce',
                    'subcategory' => 'hotels_and_resorts',
                    'addresses' => [
                        'registered' => [
                            'street1'     => $address->address ?? 'Street',
                            'city'        => $address->city ?? 'City',
                            'state'       => $address->state ?? 'State',
                            'postal_code' => $address->zip ?? '000000',
                            'country'     => 'IN',
                        ],
                    ],
                ],
                'legal_info' => [
                    'pan' => $request->pan_number,
                ],
            ];

            if ($request->gst_number) {
                $accountData['legal_info']['gst'] = $request->gst_number;
            }

            $response = $api->account->create($accountData);

            $owner->razorpay_account_id = $response->id;
            $owner->kyc_status          = 'pending';
            $owner->save();

            return responseSuccess('razorpay_kyc_submitted',
                ['Vendor payment account created. Awaiting Razorpay verification.'],
                ['kyc' => [
                    'razorpay_account_id' => $owner->razorpay_account_id,
                    'kyc_status'          => $owner->kyc_status,
                    'is_linked'           => true,
                ]]
            );
        } catch (\Throwable $e) {
            // Don't lose the local fields the vendor just typed.
            $owner->save();
            Log::error('Razorpay linked-account creation failed: ' . $e->getMessage());
            return responseError('validation_error',
                ['Payment gateway setup failed: ' . $e->getMessage()]
            );
        }
    }
}
