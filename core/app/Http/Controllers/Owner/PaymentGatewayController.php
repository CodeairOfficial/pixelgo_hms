<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Razorpay\Api\Api as RazorpayApi;
use Illuminate\Support\Facades\Log;

class PaymentGatewayController extends Controller
{
    public function index()
    {
        $pageTitle = 'Payment Setup & KYC (Razorpay Linked Account)';
        $owner = authOwner();

        // Group 10 (K7) & Issue 3: sync live KYC status whenever viewing the page
        if ($owner && $owner->razorpay_account_id) {
            $this->syncKycStatusFromRazorpay($owner);
            $owner->refresh();
        }

        return view('owner.payment_gateways.index', compact('pageTitle', 'owner'));
    }

    /**
     * Map a Razorpay linked-account status to the local kyc_status vocabulary.
     */
    private function mapRazorpayAccountStatus(?string $status): ?string
    {
        return match (strtolower((string) $status)) {
            'activated', 'live'      => 'activated',
            'under_review', 'review' => 'under_review',
            'suspended', 'rejected'  => 'rejected',
            'created'                => 'pending',
            default                  => null,
        };
    }

    /**
     * Fetch the live linked account from Razorpay and sync the local kyc_status column.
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
     * Register the bank account on a linked account when none exists yet.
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
     * Manual sync action for the owner to check KYC status.
     */
    public function syncStatus()
    {
        $owner = authOwner();
        if (!$owner->razorpay_account_id) {
            $notify[] = ['error', 'No Razorpay account linked yet. Please submit your details first.'];
            return back()->withNotify($notify);
        }

        $status = $this->syncKycStatusFromRazorpay($owner);
        $owner->refresh();

        $notify[] = ['success', 'KYC status synced from Razorpay: ' . strtoupper($owner->kyc_status ?? 'pending')];
        return back()->withNotify($notify);
    }

    public function update(Request $request)
    {
        $request->validate([
            'business_type'            => 'required|in:individual,partnership,proprietorship,public_limited,private_limited,trust,society,llp',
            'pan_number'               => 'required|string|max:20',
            'gst_number'               => 'nullable|string|max:20',
            'bank_account_number'      => 'nullable|string|max:40',
            'bank_ifsc'                => 'nullable|required_with:bank_account_number|string|max:20',
            'bank_account_holder_name' => 'nullable|required_with:bank_account_number|string|max:255',
            'bank_account_type'        => 'nullable|in:savings,current',
            'street1'                  => 'required|string|max:255',
            'city'                     => 'required|string|max:100',
            'state'                    => 'required|string|max:100',
            'postal_code'              => ['required', 'string', 'regex:/^[0-9]{6}$/'],
            'upi_id'                   => 'nullable|string|max:190',
            'upi_name'                 => 'nullable|string|max:190',
        ]);

        if (empty($request->bank_account_number) && empty($request->upi_id)) {
            $notify[] = ['error', 'Please provide at least one payout method: Bank Account Details or UPI ID.'];
            return back()->withNotify($notify)->withInput();
        }

        $owner = authOwner();
        $owner->business_type       = $request->business_type;
        $owner->pan_number          = $request->pan_number;
        $owner->gst_number          = $request->gst_number;
        $owner->bank_account_number = $request->bank_account_number;
        $owner->bank_ifsc           = $request->bank_ifsc;
        $owner->upi_id              = $request->upi_id;
        $owner->upi_name            = $request->upi_name;

        // Persist real registered address
        $owner->address = (object) [
            'address' => $request->street1,
            'city'    => $request->city,
            'state'   => $request->state,
            'zip'     => $request->postal_code,
        ];
        $owner->save();

        $key    = config('razorpay.key', env('RAZORPAY_KEY'));
        $secret = config('razorpay.secret', env('RAZORPAY_SECRET'));

        if (!$key || !$secret) {
            $notify[] = ['success', 'Payment details saved successfully.'];
            return back()->withNotify($notify);
        }

        try {
            $api = new RazorpayApi($key, $secret);

            $legalName = collect([$owner->firstname, $owner->lastname])
                ->filter()
                ->implode(' ') ?: ($owner->username ?: 'Vendor');

            $warnings = [];

            // 1. Create linked account if not already created
            if (!$owner->razorpay_account_id) {
                try {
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
                    $owner->save();
                } catch (\Throwable $accErr) {
                    Log::warning('Razorpay Route linked account creation skipped: ' . $accErr->getMessage());
                }
            }

            if ($owner->razorpay_account_id) {
                // 2. Ensure Stakeholder (Issue 3)
                $stakeholderData = [
                    'name'         => $legalName,
                    'email'        => $owner->email,
                    'relationship' => ['director' => true],
                    'addresses'    => [
                        'residential' => [
                            'street1'     => $request->street1,
                            'city'        => $request->city,
                            'state'       => $request->state,
                            'postal_code' => $request->postal_code,
                            'country'     => 'IN',
                        ],
                    ],
                    'kyc'          => ['pan' => $request->pan_number],
                ];
                $phoneDigits = preg_replace('/[^0-9]/', '', (string) $owner->mobile);
                if (strlen($phoneDigits) >= 10) {
                    $stakeholderData['phone'] = ['number' => $phoneDigits, 'country_code' => '+91'];
                }

                $this->ensureStakeholder($api, $owner->razorpay_account_id, $stakeholderData);

                // 3. Ensure Bank Account (only if bank details are provided)
                if ($request->filled('bank_account_number')) {
                    $bankOk = $this->ensureBankAccount($owner->razorpay_account_id, [
                        'account_number'   => $request->bank_account_number,
                        'ifsc'             => $request->bank_ifsc,
                        'beneficiary_name' => $request->bank_account_holder_name,
                        'account_type'     => $request->bank_account_type ?? 'savings',
                    ]);
                    if (!$bankOk) {
                        $warnings[] = 'Bank account registration could not be completed with Razorpay Route. Payouts will fallback to direct bank/UPI transfer.';
                    }
                }

                // 4. Sync live KYC status
                $owner->kyc_status = $this->syncKycStatusFromRazorpay($owner) ?? 'pending';
                $owner->save();
            }

            $msg = 'Vendor payment details successfully updated.';
            if ($owner->razorpay_account_id) {
                $msg .= ' Linked Account ID: ' . $owner->razorpay_account_id . ' (Status: ' . strtoupper($owner->kyc_status) . ')';
            }
            $notify[] = ['success', $msg];
            foreach ($warnings as $w) {
                $notify[] = ['warning', $w];
            }

            return back()->withNotify($notify);
        } catch (\Throwable $e) {
            Log::error('Payment gateway setup encountered an issue: ' . $e->getMessage());
            $notify[] = ['success', 'Payment details saved successfully.'];
            return back()->withNotify($notify);
        }
    }
}
