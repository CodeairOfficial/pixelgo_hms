@extends('owner.layouts.app')

@section('panel')
<form action="{{ route('owner.website.profile.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row gy-4">
        <div class="col-lg-6">
            <div class="card b-radius--10 box--shadow1">
                <div class="card-header bg--primary text-white">
                    <h5 class="text-white mb-0"><i class="las la-store me-2"></i> @lang('Vendor Identity')</h5>
                </div>
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Logo / Photo')</label>
                        <input type="file" name="logo_light" class="form-control">
                        @if($settings?->logo_light)
                            <img src="{{ asset('storage/' . $settings->logo_light) }}" alt="Logo" height="40" class="mt-2 border rounded p-1">
                        @endif
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Vendor Name (hotel)')</label>
                        <input type="text" class="form-control" value="{{ $hotel?->name ?? '' }}" disabled>
                        <small class="text-muted">@lang('Hotel name is managed under Hotels; shown here for reference.')</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="fw-bold">@lang('First Name')</label>
                                <input type="text" name="firstname" class="form-control" value="{{ $owner->firstname }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="fw-bold">@lang('Last Name')</label>
                                <input type="text" name="lastname" class="form-control" value="{{ $owner->lastname }}">
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Tagline')</label>
                        <input type="text" name="tagline" class="form-control" value="{{ $website?->seo_title }}" placeholder="@lang('e.g. Luxury stays, honest prices')">
                        <small class="text-muted">@lang('Shown as the brand tag in the live site header.')</small>
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('About / Description')</label>
                        <textarea name="description" class="form-control" rows="3">{{ $outlet?->description }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card b-radius--10 box--shadow1">
                <div class="card-header bg--primary text-white">
                    <h5 class="text-white mb-0"><i class="las la-address-card me-2"></i> @lang('Contact & Address')</h5>
                </div>
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Business Name')</label>
                        <input type="text" name="business_name" class="form-control" value="{{ $outlet?->business_name }}">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="fw-bold">@lang('Phone')</label>
                                <input type="text" name="outlet_phone" class="form-control" value="{{ $outlet?->phone }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="fw-bold">@lang('WhatsApp (same mobile)')</label>
                                <input type="text" name="mobile" class="form-control" value="{{ $owner->mobile }}">
                                <small class="text-muted">@lang('No separate WhatsApp column exists; this is your account mobile.')</small>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Email')</label>
                        <input type="email" name="email" class="form-control" value="{{ $owner->email }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Outlet Email')</label>
                        <input type="email" name="outlet_email" class="form-control" value="{{ $outlet?->email }}">
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Address')</label>
                        <textarea name="address" class="form-control" rows="2">{{ $outlet?->address }}</textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="fw-bold">@lang('City')</label>
                                <input type="text" name="city" class="form-control" value="{{ $outlet?->city }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="fw-bold">@lang('PIN Code')</label>
                                <input type="text" name="postal_code" class="form-control" value="{{ $outlet?->postal_code }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card b-radius--10 box--shadow1 mt-4">
                <div class="card-header bg--primary text-white">
                    <h5 class="text-white mb-0"><i class="las la-share-alt me-2"></i> @lang('Social Links')</h5>
                </div>
                <div class="card-body">
                    @php $social = $settings?->social_links ?? []; @endphp
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Instagram')</label>
                        <input type="url" name="social_instagram" class="form-control" value="{{ $social['instagram'] ?? '' }}">
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('Facebook')</label>
                        <input type="url" name="social_facebook" class="form-control" value="{{ $social['facebook'] ?? '' }}">
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('YouTube')</label>
                        <input type="url" name="social_youtube" class="form-control" value="{{ $social['youtube'] ?? '' }}">
                    </div>
                    <div class="form-group mb-3">
                        <label class="fw-bold">@lang('X (Twitter)')</label>
                        <input type="url" name="social_x" class="form-control" value="{{ $social['x'] ?? '' }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="card b-radius--10 box--shadow1">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1">@lang('Preview')</h6>
                        @if($liveUrl)
                            <a href="{{ $liveUrl }}" target="_blank">{{ $liveUrl }}</a>
                        @else
                            <span class="text-muted">@lang('No live site yet.')</span>
                        @endif
                    </div>
                    <button type="submit" class="btn btn--primary btn-lg"><i class="las la-save me-1"></i> @lang('Save Profile')</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('owner.website.dashboard') }}" class="btn btn-sm btn--dark">
        <i class="la la-arrow-left"></i> @lang('Back')
    </a>
@endpush
