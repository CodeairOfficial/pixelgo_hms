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

        // Phase 5 (vendor-owned gateway): the owner reads their OWN
        // gateway settings here so the vendor app can pre-fill its
        // gateway form. Credentials stay hidden everywhere else (FA-106).
        $gateways = OwnerPaymentGateway::where('owner_id', $owner->id)
            ->get()
            ->each->makeVisible('credentials')
            ->keyBy('gateway_name')
            ->each(function ($gateway) use ($owner) {
                // Vendor-owned gateways: the vendor app shows the test
                // result and the webhook URL to paste into the gateway
                // dashboard. Credentials stay hidden everywhere else.
                $gateway->is_vendor_owned = \App\Services\VendorGatewayService::isVendorOwnedGateway($gateway->gateway_name);
                if ($gateway->is_vendor_owned) {
                    $gateway->webhook_url = route('webhook.payment', [
                        'gateway' => $gateway->gateway_name, 'owner_id' => $owner->id,
                    ]);
                }
            });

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
            // Phase 5: the vendor app gates its own-gateway forms on
            // this — a vendor-owned gateway activates only while the
            // owner holds an active subscription.
            'subscription_active' => \App\Services\VendorGatewayService::subscriptionActive($owner),
            'vendor_gateways' => \App\Services\VendorGatewayService::schemas(),
        ]);
    }

    public function update(Request $request)
    {
        // Phase 5 (vendor-owned gateway): UPI and bank transfer stay
        // manual rails, and a vendor may now also link their OWN
        // gateway account (Razorpay, Cashfree, Stripe, PhonePe, PayU).
        // Each owned gateway has a fixed credential schema — arbitrary
        // JSON is never accepted — and activating one requires an
        // active subscription (the commission model for money that
        // never touches the platform account).
        $request->validate([
            'gateway_name' => 'required|string|in:upi,bank_transfer,razorpay,cashfree,stripe,phonepe,payu',
            'is_active'    => 'nullable|boolean',
            'credentials'  => 'required|array',
        ]);

        $owner = auth()->user();
        $gatewayName = $request->gateway_name;
        $isVendorOwned = \App\Services\VendorGatewayService::isVendorOwnedGateway($gatewayName);

        if ($isVendorOwned) {
            $schemaError = \App\Services\VendorGatewayService::validateCredentials($gatewayName, (array) $request->credentials);
            if ($schemaError !== null) {
                return responseError('validation_error', [$schemaError]);
            }
            if ($request->is_active && !\App\Services\VendorGatewayService::subscriptionActive($owner)) {
                return responseError('validation_error',
                    ['An active subscription is required to enable your own gateway. Subscribe first, then enable it.']);
            }
        }

        $gateway = OwnerPaymentGateway::firstOrNew([
            'owner_id'     => $owner->id,
            'gateway_name' => $gatewayName,
        ]);

        $gateway->credentials = $request->credentials;
        $gateway->is_active   = $request->is_active ? 1 : 0;
        if ($isVendorOwned) {
            // New keys invalidate the last test result.
            $gateway->test_status = 'not_tested';
            $gateway->tested_at = null;
        }
        $gateway->save();

        return responseSuccess('payment_gateway_updated',
            [ucfirst($gatewayName) . ' gateway configuration updated successfully.'],
            ['gateway' => $gateway]
        );
    }

    /**
     * Phase 5: live key check at save time. Runs the gateway's cheap
     * authenticated read against its own keys and stores the result,
     * so a typo key is caught here instead of at a guest checkout.
     * No money moves.
     */
    public function testConnection(Request $request, $gatewayName)
    {
        if (!\App\Services\VendorGatewayService::isVendorOwnedGateway((string) $gatewayName)) {
            return response()->json(['error' => 'This gateway has no connection check.'], 422);
        }
        $owner = auth()->user();
        $gateway = OwnerPaymentGateway::where('owner_id', $owner->id)
            ->where('gateway_name', $gatewayName)
            ->first();
        if (!$gateway) {
            return response()->json(['error' => 'Gateway not configured yet. Save its keys first.'], 404);
        }

        $result = app(\App\Services\VendorGatewayService::class)->testConnection($gateway);
        $gateway->test_status = $result['status'];
        $gateway->tested_at = now();
        $gateway->save();

        return responseSuccess('gateway_tested', [$result['message']], [
            'gateway_name' => $gatewayName,
            'test_status' => $result['status'],
            'tested_at' => $gateway->tested_at,
        ]);
    }

    /**
     * Phase 5: unlink a vendor-owned gateway. Deletes the row, so
     * the keys are gone (not merely deactivated) — bookings for this
     * vendor fall back to the platform gateway from then on.
     */
    public function unlink(Request $request, $gatewayName)
    {
        if (!\App\Services\VendorGatewayService::isVendorOwnedGateway((string) $gatewayName)) {
            return response()->json(['error' => 'Only a vendor-owned gateway can be unlinked.'], 422);
        }
        $owner = auth()->user();
        $deleted = OwnerPaymentGateway::where('owner_id', $owner->id)
            ->where('gateway_name', $gatewayName)
            ->delete();
        if (!$deleted) {
            return response()->json(['error' => 'Gateway not configured.'], 404);
        }
        return responseSuccess('gateway_unlinked', ['Gateway unlinked. Bookings now use the platform gateway.'], [
            'gateway_name' => $gatewayName,
        ]);
    }

    /**
     * Phase 1 defect (g): business_outlets.upi_id / upi_name columns
     * existed but no controller ever wrote them, so per-outlet UPI
     * needed a direct database edit. The outlet owner (or its parent
     * owner) sets the outlet's own UPI payee here; Bar/POS QR and the
     * guest methods() endpoint read outlet first, owner second.
     * A franchisee sets its own outlet's UPI; the brand cannot set a
     * franchisee outlet's payee.
     */
    public function updateOutletUpi(Request $request)
    {
        $request->validate([
            'outlet_id' => 'required|integer|exists:business_outlets,id',
            'upi_id' => 'required|string|max:100|regex:/^[a-zA-Z0-9._\-]{2,}@[a-zA-Z]{2,}$/',
            'upi_name' => 'nullable|string|max:100',
        ]);

        $owner = auth()->user();
        $outlet = \App\Models\BusinessOutlet::findOrFail($request->outlet_id);
        $ownerId = $owner->parent_id > 0 ? $owner->parent_id : $owner->id;
        if ((int) $outlet->owner_id !== (int) $owner->id && (int) $outlet->owner_id !== (int) $ownerId) {
            return response()->json(['error' => 'This outlet does not belong to your account.'], 403);
        }

        $outlet->upi_id = $request->upi_id;
        $outlet->upi_name = $request->upi_name;
        $outlet->save();

        return responseSuccess('outlet_upi_updated',
            ['Outlet UPI ID updated successfully.'],
            ['outlet_id' => $outlet->id, 'upi_id' => $outlet->upi_id, 'upi_name' => $outlet->upi_name]
        );
    }

    /**
     * Phase 3: pending manual (UPI / bank transfer) payments, the
     * vendor's approve queue. Optional outlet_id scopes the queue
     * to one outlet (resolved per booking, so bookings without a
     * stored outlet still appear under their hotel's outlet);
     * without it the active outlet applies, if one is set.
     */
    public function pendingManualPayments(Request $request)
    {
        $owner = auth()->user();
        $ownerId = $owner->parent_id > 0 ? $owner->parent_id : $owner->id;
        $outletId = (int) ($request->query('outlet_id') ?: (function_exists('getCurrentOutletId') ? getCurrentOutletId() : 0)) ?: null;

        $logs = PaymentLog::query()
            ->where('status', 'pending')
            ->whereIn('gateway_name', ['upi', 'bank_transfer'])
            ->whereHas('booking', function ($q) use ($ownerId) {
                $q->where('owner_id', $ownerId);
            })
            ->with('booking')
            ->orderBy('id', 'desc')
            ->limit(100)
            ->get(['id', 'booking_id', 'amount', 'transaction_id', 'payment_proof', 'gateway_name', 'status', 'created_at']);

        if ($outletId) {
            $logs = $logs->filter(function ($log) use ($outletId) {
                return $log->booking
                    && \App\Services\RazorpayVerifyService::outletIdForBooking($log->booking) === (int) $outletId;
            })->values();
        }

        return responseSuccess('pending_manual_payments', ['Pending manual payments fetched'], [
            'payments' => $logs, 'outlet_id' => $outletId,
        ]);
    }

    /**
     * Phase 3: vendor approval of a pending manual payment. Flips
     * pending to completed AND credits booking.paid_amount (the
     * credit step did not exist before). UTR alone never confirms:
     * only this approval does.
     */
    public function approveManualPayment(Request $request, $id)
    {
        $log = $this->findOwnedManualPayment($id);
        if (!$log) {
            return response()->json(['error' => 'Payment not found.'], 404);
        }
        try {
            $credited = \App\Services\RazorpayVerifyService::approveManualPaymentLog($log, (int) auth()->id());
        } catch (\App\Services\RazorpayVerifyException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
        return responseSuccess('manual_payment_approved', ['Manual payment approved and credited to the booking.'], [
            'payment_log' => $log->fresh(),
            'credited_amount' => $credited,
            'booking_paid_amount' => (float) $log->fresh()->booking->paid_amount,
        ]);
    }

    /**
     * Phase 3: vendor rejection of a pending manual payment. The
     * booking stays due; the guest can pay again.
     */
    public function rejectManualPayment(Request $request, $id)
    {
        $log = $this->findOwnedManualPayment($id);
        if (!$log) {
            return response()->json(['error' => 'Payment not found.'], 404);
        }
        try {
            \App\Services\RazorpayVerifyService::declineManualPaymentLog($log, (int) auth()->id());
        } catch (\App\Services\RazorpayVerifyException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
        return responseSuccess('manual_payment_declined', ['Manual payment declined. The booking stays due.'], [
            'payment_log' => $log->fresh(),
        ]);
    }

    /**
     * A manual payment belongs to the vendor when its booking's
     * owner is the vendor (or the vendor's parent owner). When the
     * booking carries a stored outlet and an outlet is active, the
     * two must match, so one outlet cannot approve another's queue.
     */
    private function findOwnedManualPayment($id): ?PaymentLog
    {
        $owner = auth()->user();
        $ownerId = $owner->parent_id > 0 ? $owner->parent_id : $owner->id;
        $log = PaymentLog::with('booking')->where('id', $id)
            ->whereIn('gateway_name', ['upi', 'bank_transfer'])
            ->first();
        if (!$log || !$log->booking || (int) $log->booking->owner_id !== (int) $ownerId) {
            return null;
        }
        $bookingOutlet = (int) ($log->booking->getAttribute('outlet_id') ?? 0);
        $activeOutlet = function_exists('getCurrentOutletId') ? (int) (getCurrentOutletId() ?? 0) : 0;
        if ($bookingOutlet > 0 && $activeOutlet > 0 && $bookingOutlet !== $activeOutlet) {
            return null;
        }
        return $log;
    }

    /**
     * Razorpay KYC / Route linked-account status for the authenticated vendor.
     *
     * Architectural note: this endpoint exposes ONLY the vendor's linked-
     * account metadata. The vendor never holds Razorpay API keys; all order
     * creation continues to use the platform admin's RAZORPAY_KEY / SECRET.
     * The vendor's razorpay_account_id is purely a transfer destination that
     * admin's Razorpay account routes the vendor share into via Route.
     *
     * Group 10 (K7): the status used to be read from the local column
     * only, and nothing ever updated it — a submitted vendor stayed
     * 'pending' forever. This now fetches the live account from
     * Razorpay and syncs the local column, falling back to the stored
     * value when the platform keys are missing or the fetch fails.
     */
    public function kycStatus()
    {
        $owner = auth()->user();

        $liveStatus = $this->syncKycStatusFromRazorpay($owner);

        return responseSuccess('razorpay_kyc_status', ['Razorpay KYC status fetched'], [
            'kyc' => [
                'razorpay_account_id' => $owner->razorpay_account_id,
                'kyc_status'          => $liveStatus ?? $owner->kyc_status,
                'business_type'       => $owner->business_type,
                'pan_number'          => $owner->pan_number,
                'gst_number'          => $owner->gst_number,
                'bank_account_number' => $owner->bank_account_number,
                'bank_ifsc'           => $owner->bank_ifsc,
                // Group 10 (K7): the saved registered address, so the
                // app can pre-fill the form on a re-submit (an
                // already-linked vendor re-submits to complete a missing
                // stakeholder / bank account).
                'address'             => $owner->address,
                'is_linked'           => !empty($owner->razorpay_account_id),
            ],
            'platform_razorpay_configured' => (bool) (config('razorpay.key', env('RAZORPAY_KEY'))
                && config('razorpay.secret', env('RAZORPAY_SECRET'))),
        ]);
    }

    /**
     * Map a Razorpay linked-account status to the local kyc_status
     * vocabulary the vendor app already renders (pending / activated /
     * under_review / rejected).
     */
    private function mapRazorpayAccountStatus(?string $status): ?string
    {
        return match (strtolower((string) $status)) {
            'activated', 'live'        => 'activated',
            'under_review', 'review'   => 'under_review',
            'suspended', 'rejected'    => 'rejected',
            'created'                  => 'pending',
            default                    => null,
        };
    }

    /**
     * Fetch the live linked account from Razorpay and sync the local
     * kyc_status column. Returns the mapped status, or null when there
     * is nothing to sync (no account, no platform keys, fetch failed) —
     * callers must fall back to the stored value in that case.
     */
    private function syncKycStatusFromRazorpay($owner): ?string
    {
        if (!$owner->razorpay_account_id) {
            return null;
        }

        $key    = config('razorpay.key', env('RAZORPAY_KEY'));
        $secret = config('razorpay.secret', env('RAZORPAY_SECRET'));
        if (!$key || !$secret) {
            return null;
        }

        try {
            $api = new RazorpayApi($key, $secret);
            $account = $api->account->fetch($owner->razorpay_account_id);
            $mapped = $this->mapRazorpayAccountStatus($account['status'] ?? null);
            if ($mapped && $mapped !== $owner->kyc_status) {
                $owner->kyc_status = $mapped;
                $owner->save();
            }
            return $mapped;
        } catch (\Throwable $e) {
            Log::warning('Razorpay linked-account status sync failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Create the stakeholder on a linked account when none exists yet.
     * The Razorpay PHP SDK ships a Stakeholder resource
     * (Account::stakeholders()->create/all), so this goes through the
     * SDK. Returns true when a stakeholder now exists (created or
     * already present), false when the step failed — the caller records
     * a warning instead of failing the whole submission.
     */
    private function ensureStakeholder(RazorpayApi $api, string $accountId, array $stakeholderData): bool
    {
        try {
            $account = $api->account->fetch($accountId);
            $existing = $account->stakeholders()->all();
            if (!empty($existing['items'])) {
                return true;
            }
            $account->stakeholders()->create($stakeholderData);
            return true;
        } catch (\Throwable $e) {
            Log::warning('Razorpay stakeholder creation failed for ' . $accountId . ': ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Register the bank account on a linked account when none exists
     * yet. The Razorpay PHP SDK has NO BankAccount resource, so this
     * uses the SDK's Request class directly (same basic auth as the
     * SDK's own calls) against POST /v2/accounts/{id}/bank_accounts.
     * Returns true when a bank account now exists, false on failure.
     */
    private function ensureBankAccount(string $accountId, array $bankData): bool
    {
        try {
            $request = new \Razorpay\Api\Request();
            $existing = $request->request('GET', "accounts/{$accountId}/bank_accounts", [], 'v2');
            if (!empty($existing['items'])) {
                return true;
            }
            $request->request('POST', "accounts/{$accountId}/bank_accounts", $bankData, 'v2');
            return true;
        } catch (\Throwable $e) {
            Log::warning('Razorpay bank account registration failed for ' . $accountId . ': ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Submit business + bank details to provision (or refresh) a Razorpay
     * Route linked sub-merchant account. Uses admin's Razorpay credentials
     * exclusively. Once provisioned, all future bookings paid via Razorpay
     * automatically split with this account as the destination.
     */
    public function kycSubmit(Request $request)
    {
        // Group 10 (K7/FA-380): the registered address is now REQUIRED
        // and must be real — the old code fell back to the placeholders
        // 'Street'/'City'/'State'/'000000', which Razorpay rejects and
        // which is what left every submission stuck at 'pending'. The
        // bank account holder name is required too: it is the
        // beneficiary name Razorpay registers the bank account under.
        $request->validate([
            'business_type'           => 'required|in:individual,partnership,proprietorship,public_limited,private_limited,trust,society,llp',
            'pan_number'              => 'required|string|max:20',
            'gst_number'              => 'nullable|string|max:20',
            'bank_account_number'     => 'required|string|max:40',
            'bank_ifsc'               => 'required|string|max:20',
            'bank_account_holder_name' => 'required|string|max:255',
            'bank_account_type'       => 'nullable|in:savings,current',
            'street1'                 => 'required|string|max:255',
            'city'                    => 'required|string|max:100',
            'state'                   => 'required|string|max:100',
            'postal_code'             => ['required', 'string', 'regex:/^[0-9]{6}$/'],
        ]);

        $owner = auth()->user();

        // Persist the locally-held KYC fields up-front so the vendor can fix
        // any Razorpay rejection without re-typing.
        $owner->business_type       = $request->business_type;
        $owner->pan_number          = $request->pan_number;
        $owner->gst_number          = $request->gst_number;
        $owner->bank_account_number = $request->bank_account_number;
        $owner->bank_ifsc           = $request->bank_ifsc;
        // Owner->address is an 'object' cast over a text column; the
        // vendor's real registered address now lives here (and is what
        // the linked-account payload below sends to Razorpay).
        $owner->address = (object) [
            'address' => $request->street1,
            'city'    => $request->city,
            'state'   => $request->state,
            'zip'     => $request->postal_code,
        ];

        $key    = config('razorpay.key', env('RAZORPAY_KEY'));
        $secret = config('razorpay.secret', env('RAZORPAY_SECRET'));

        if (!$key || !$secret) {
            $owner->save();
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

            $warnings = [];

            // Create the linked account only when there is none yet.
            // The old code returned early here for already-linked vendors
            // ("no-op"), which is exactly why their stakeholder and bank
            // account were never created and their status never moved.
            if (!$owner->razorpay_account_id) {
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
                                'street1'     => $request->street1,
                                'city'        => $request->city,
                                'state'       => $request->state,
                                'postal_code' => $request->postal_code,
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
            }

            // Group 10 (K7): a Route linked account is NOT usable until
            // it has a stakeholder (the person behind the business, with
            // PAN) and a registered bank account (the payout destination).
            // The old flow created neither, so Razorpay could never
            // activate the account and kyc_status stayed 'pending'.
            // Each step is idempotent (skips when one already exists) and
            // a failure warns instead of losing the account creation.
            $stakeholderData = [
                'name'  => $legalName,
                'email' => $owner->email,
                'relationship' => ['director' => true],
                'addresses' => [
                    'residential' => [
                        'street1'     => $request->street1,
                        'city'        => $request->city,
                        'state'       => $request->state,
                        'postal_code' => $request->postal_code,
                        'country'     => 'IN',
                    ],
                ],
                'kyc' => ['pan' => $request->pan_number],
            ];
            $phoneDigits = preg_replace('/[^0-9]/', '', (string) $owner->mobile);
            if (strlen($phoneDigits) >= 10) {
                $stakeholderData['phone'] = ['number' => $phoneDigits, 'country_code' => '+91'];
            }

            $stakeholderOk = $this->ensureStakeholder($api, $owner->razorpay_account_id, $stakeholderData);
            if (!$stakeholderOk) {
                $warnings[] = 'Stakeholder details could not be registered with Razorpay. Please retry the submission.';
            }

            $bankOk = $this->ensureBankAccount($owner->razorpay_account_id, [
                'account_number'   => $request->bank_account_number,
                'ifsc'             => $request->bank_ifsc,
                'beneficiary_name' => $request->bank_account_holder_name,
                'account_type'     => $request->bank_account_type ?? 'savings',
            ]);
            if (!$bankOk) {
                $warnings[] = 'Bank account could not be registered with Razorpay. Please retry the submission.';
            }

            // Sync the status from the live account (a fresh account
            // reports 'created' -> 'pending'; Razorpay moves it to
            // 'activated' once its own verification completes).
            $owner->kyc_status = $this->syncKycStatusFromRazorpay($owner) ?? 'pending';
            $owner->save();

            return responseSuccess('razorpay_kyc_submitted',
                array_merge(
                    ['Vendor payment account created. Awaiting Razorpay verification.'],
                    $warnings
                ),
                ['kyc' => [
                    'razorpay_account_id' => $owner->razorpay_account_id,
                    'kyc_status'          => $owner->kyc_status,
                    'is_linked'           => true,
                    'stakeholder_created' => $stakeholderOk,
                    'bank_account_created' => $bankOk,
                    'warnings'            => $warnings,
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
