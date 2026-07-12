@extends('owner.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body">
                    <h5 class="card-title">@lang('Razorpay Linked Account (Auto Settlement)')</h5>
                    <p class="text-muted mb-4">@lang('Provide your business and bank details to enable automatic payment settlements. This securely connects your account to our platform gateway.')</p>

                    @if($owner->razorpay_account_id)
                        <div class="alert alert-success mt-3">
                            <h4 class="alert-heading">Linked Account Active!</h4>
                            <p>Your Razorpay Linked Account ID is: <strong>{{ $owner->razorpay_account_id }}</strong></p>
                            <hr>
                            <p class="mb-0">KYC Status: <span class="badge badge--primary">{{ strtoupper($owner->kyc_status ?? 'pending') }}</span></p>
                        </div>
                    @else
                        <div class="alert alert-warning mt-3">
                            <p>You have not configured your payment settlements yet. You cannot receive direct online payments until you submit these details.</p>
                        </div>
                    @endif

                    <form action="{{ route('owner.payment-gateways.update') }}" method="POST">
                        @csrf
                        <div class="row mt-4">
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
                                <input type="text" class="form-control" name="pan_number" value="{{ $owner->pan_number }}" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>@lang('GST Number (Optional)')</label>
                                <input type="text" class="form-control" name="gst_number" value="{{ $owner->gst_number }}">
                            </div>
                            
                            <h5 class="mb-3">UPI Direct Payments Setup (For POS & Frontdesk QR Codes)</h5>
                            <div class="col-md-6 form-group">
                                <label>@lang('UPI ID (VPA)')</label>
                                <input type="text" class="form-control" name="upi_id" value="{{ $owner->upi_id }}" placeholder="e.g. merchant@upi">
                                <small class="text-muted">Direct scanning is supported for all major Indian banking/UPI apps.</small>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>@lang('UPI Payee Name')</label>
                                <input type="text" class="form-control" name="upi_name" value="{{ $owner->upi_name }}" placeholder="e.g. Hotel Grand PixelGo">
                            </div>

                            <hr class="w-100 my-4">
                            
                            <h5 class="mb-3">Bank Details (For Payouts)</h5>
                            <div class="col-md-6 form-group">
                                <label class="required">@lang('Bank Account Number')</label>
                                <input type="text" class="form-control" name="bank_account_number" value="{{ $owner->bank_account_number }}" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="required">@lang('IFSC Code')</label>
                                <input type="text" class="form-control" name="bank_ifsc" value="{{ $owner->bank_ifsc }}" required>
                            </div>
                        </div>

                        <div class="form-group mt-3">
                            <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit Details & Link Account')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
