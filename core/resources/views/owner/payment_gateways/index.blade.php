@extends('owner.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body">
                    <h5 class="card-title">@lang('Razorpay Linked Account (Auto Settlement & Route Split)')</h5>
                    <p class="text-muted mb-4">@lang('Provide your registered business, address, and bank details to enable automatic payment settlements. This securely connects your account to our platform gateway.')</p>

                    @if($owner->razorpay_account_id)
                        <div class="alert alert-success mt-3 d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <h4 class="alert-heading mb-1">Linked Account Active</h4>
                                <p class="mb-1">Your Razorpay Linked Account ID is: <strong>{{ $owner->razorpay_account_id }}</strong></p>
                                <p class="mb-0">KYC Status: 
                                    @php
                                        $statusClass = match(strtolower($owner->kyc_status ?? 'pending')) {
                                            'activated', 'live' => 'badge--success',
                                            'under_review', 'review' => 'badge--warning',
                                            'rejected', 'suspended' => 'badge--danger',
                                            default => 'badge--primary'
                                        };
                                    @endphp
                                    <span class="badge {{ $statusClass }}">{{ strtoupper($owner->kyc_status ?? 'pending') }}</span>
                                </p>
                            </div>
                            <form action="{{ route('owner.payment-gateways.sync') }}" method="POST" class="mt-2 mt-md-0">
                                @csrf
                                <button type="submit" class="btn btn--outline-primary btn-sm">
                                    <i class="las la-sync"></i> @lang('Refresh KYC Status')
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="alert alert-warning mt-3">
                            <p class="mb-0"><i class="las la-exclamation-triangle"></i> You have not configured your payment settlements yet. You cannot receive direct online payments until you submit these details.</p>
                        </div>
                    @endif

                    <form action="{{ route('owner.payment-gateways.update') }}" method="POST">
                        @csrf
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5 class="border-bottom pb-2 mb-3">@lang('1. Business Details')</h5>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="required">@lang('Business Type')</label>
                                <select class="form-control" name="business_type" required>
                                    <option value="" disabled selected>Select Type</option>
                                    <option value="individual" @selected($owner->business_type == 'individual')>Individual</option>
                                    <option value="partnership" @selected($owner->business_type == 'partnership')>Partnership</option>
                                    <option value="proprietorship" @selected($owner->business_type == 'proprietorship')>Proprietorship</option>
                                    <option value="public_limited" @selected($owner->business_type == 'public_limited')>Public Limited</option>
                                    <option value="private_limited" @selected($owner->business_type == 'private_limited')>Private Limited</option>
                                    <option value="trust" @selected($owner->business_type == 'trust')>Trust</option>
                                    <option value="society" @selected($owner->business_type == 'society')>Society</option>
                                    <option value="llp" @selected($owner->business_type == 'llp')>LLP</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="required">@lang('PAN Number')</label>
                                <input type="text" class="form-control" name="pan_number" value="{{ old('pan_number', $owner->pan_number) }}" placeholder="e.g. ABCDE1234F" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>@lang('GST Number (Optional)')</label>
                                <input type="text" class="form-control" name="gst_number" value="{{ old('gst_number', $owner->gst_number) }}" placeholder="e.g. 22AAAAA0000A1Z5">
                            </div>

                            <div class="col-12 mt-3">
                                <h5 class="border-bottom pb-2 mb-3">@lang('2. Registered Business Address')</h5>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="required">@lang('Street Address')</label>
                                <input type="text" class="form-control" name="street1" value="{{ old('street1', $owner->address->address ?? '') }}" placeholder="e.g. 123 Main Road" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="required">@lang('City')</label>
                                <input type="text" class="form-control" name="city" value="{{ old('city', $owner->address->city ?? '') }}" placeholder="e.g. Mumbai" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="required">@lang('State')</label>
                                <input type="text" class="form-control" name="state" value="{{ old('state', $owner->address->state ?? '') }}" placeholder="e.g. Maharashtra" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="required">@lang('PIN / Postal Code')</label>
                                <input type="text" class="form-control" name="postal_code" value="{{ old('postal_code', $owner->address->zip ?? '') }}" placeholder="6-digit PIN code" pattern="[0-9]{6}" required>
                            </div>

                            <div class="col-12 mt-3">
                                <div class="alert alert-info py-2 mb-3">
                                    <i class="las la-info-circle"></i> @lang('You can configure <strong>Bank Account Details</strong>, <strong>Direct UPI ID</strong>, or <strong>Both</strong>. At least one payout method is required.')
                                </div>
                                <h5 class="border-bottom pb-2 mb-3">
                                    @lang('3. Bank Details (For Payouts / Settlements)')
                                    <span class="badge badge--dark ms-2 font-weight-normal">@lang('Optional if Direct UPI is provided')</span>
                                </h5>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>@lang('Beneficiary / Account Holder Name')</label>
                                <input type="text" class="form-control" name="bank_account_holder_name" value="{{ old('bank_account_holder_name', collect([$owner->firstname, $owner->lastname])->filter()->implode(' ')) }}" placeholder="Name as per Bank records">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>@lang('Account Type')</label>
                                <select class="form-control" name="bank_account_type">
                                    <option value="current" selected>Current Account</option>
                                    <option value="savings">Savings Account</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>@lang('Bank Account Number')</label>
                                <input type="text" class="form-control" name="bank_account_number" value="{{ old('bank_account_number', $owner->bank_account_number) }}" placeholder="e.g. 01234567890">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>@lang('IFSC Code')</label>
                                <input type="text" class="form-control" name="bank_ifsc" value="{{ old('bank_ifsc', $owner->bank_ifsc) }}" placeholder="e.g. HDFC0001234">
                            </div>

                            <div class="col-12 mt-3">
                                <h5 class="border-bottom pb-2 mb-3">
                                    @lang('4. Direct UPI (For Frontdesk & POS QR Codes)')
                                    <span class="badge badge--dark ms-2 font-weight-normal">@lang('Optional if Bank Details are provided')</span>
                                </h5>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>@lang('UPI ID (VPA)')</label>
                                <input type="text" class="form-control" name="upi_id" value="{{ old('upi_id', $owner->upi_id) }}" placeholder="e.g. merchant@upi">
                                <small class="text-muted">Direct scanning is supported for all major Indian banking/UPI apps.</small>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>@lang('UPI Payee Name')</label>
                                <input type="text" class="form-control" name="upi_name" value="{{ old('upi_name', $owner->upi_name) }}" placeholder="e.g. Hotel Grand PixelGo">
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn--primary w-100 h-45">
                                <i class="las la-check-circle"></i> @lang('Submit Details & Sync Linked Account')
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
