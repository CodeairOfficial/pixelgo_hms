@extends($activeTemplate . 'guest.layouts.master')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">@lang('KYC Verification')</h5>
                </div>
                <div class="card-body">
                    @if(auth()->guard('guest')->user()->kyc_status == 1)
                        <div class="alert alert-success" role="alert">
                            <h4 class="alert-heading">@lang('Verified!')</h4>
                            <p>@lang('Your KYC verification is complete. You are a verified guest.')</p>
                        </div>
                    @elseif(auth()->guard('guest')->user()->kyc_status == 2)
                        <div class="alert alert-warning" role="alert">
                            <h4 class="alert-heading">@lang('Pending!')</h4>
                            <p>@lang('Your KYC verification is pending approval.')</p>
                        </div>
                    @endif

                    <form action="{{ route('guest.kyc.submit') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">@lang('ID Proof Type')</label>
                                <select name="id_proof_type" class="form-control" required>
                                    <option value="">@lang('Select Type')</option>
                                    <option value="passport" {{ @$guest->id_proof_type == 'passport' ? 'selected' : '' }}>@lang('Passport')</option>
                                    <option value="driving_license" {{ @$guest->id_proof_type == 'driving_license' ? 'selected' : '' }}>@lang('Driving License')</option>
                                    <option value="national_id" {{ @$guest->id_proof_type == 'national_id' ? 'selected' : '' }}>@lang('National ID / Aadhaar')</option>
                                    <option value="voter_id" {{ @$guest->id_proof_type == 'voter_id' ? 'selected' : '' }}>@lang('Voter ID')</option>
                                    <option value="other" {{ @$guest->id_proof_type == 'other' ? 'selected' : '' }}>@lang('Other')</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">@lang('ID Proof Number')</label>
                                <input type="text" name="id_proof_number" class="form-control" value="{{ @$guest->id_proof_number }}" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">@lang('Front Side Image')</label>
                                <input type="file" name="id_proof_front_image" class="form-control" accept="image/*" @if(!@$guest->id_proof_front_image) required @endif>
                                @if(@$guest->id_proof_front_image)
                                    <div class="mt-2">
                                        <img src="{{ asset($guest->id_proof_front_image) }}" alt="Front Side" class="img-thumbnail" style="max-height: 100px;">
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">@lang('Back Side Image')</label>
                                <input type="file" name="id_proof_back_image" class="form-control" accept="image/*">
                                @if(@$guest->id_proof_back_image)
                                    <div class="mt-2">
                                        <img src="{{ asset($guest->id_proof_back_image) }}" alt="Back Side" class="img-thumbnail" style="max-height: 100px;">
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="form-group text-end mt-3">
                            <button type="submit" class="btn btn--primary btn-lg">@lang('Submit KYC')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
