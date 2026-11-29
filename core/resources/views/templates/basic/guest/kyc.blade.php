@extends($activeTemplate . 'guest.layouts.master')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">@lang('ID Check')</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">@lang('One photo of your ID is enough. The back side is optional. You can also just show your ID at check-in — you do not need to upload anything before you pay.')</p>
                    {{-- Group 10 (K5): the old checks compared kyc_status
                    to 1/2 (the original tinyint values), but the column
                    is now the ENUM pending/verified/rejected/expired
                    and the kyc_status accessor returns
                    'Complete'/'Incomplete' — neither branch ever
                    showed. Read the decision through
                    kyc_verification_status (the raw enum). --}}
                    @if($guest->kyc_verification_status == 'verified')
                        <div class="alert alert-success" role="alert">
                            <h4 class="alert-heading">@lang('Verified!')</h4>
                            <p>@lang('Your ID check is complete. You are a verified guest.')</p>
                        </div>
                    @elseif($guest->kyc_verification_status == 'rejected')
                        <div class="alert alert-danger" role="alert">
                            <h4 class="alert-heading">@lang('ID Check Rejected')</h4>
                            <p>@lang('Your ID check was rejected. Please check the reason below and submit again.')</p>
                            @if($guest->kyc_rejection_reason)
                                <p class="mb-0"><strong>@lang('Reason'):</strong> {{ $guest->kyc_rejection_reason }}</p>
                            @endif
                        </div>
                    @elseif($guest->kyc_verification_status == 'pending')
                        <div class="alert alert-warning" role="alert">
                            <h4 class="alert-heading">@lang('Pending!')</h4>
                            <p>@lang('Your ID check is waiting for approval.')</p>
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
                                <label class="form-label">@lang('Back Side Image (optional)')</label>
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
