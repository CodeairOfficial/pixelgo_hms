@extends('owner.layouts.app')
@section('panel')
    <div class="row ">
        <div class="col-xl-3 col-lg-4 mb-30">
            @include('owner.partials.info')
        </div>

        <div class="col-xl-9 col-lg-8 mb-30">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-4 border-bottom pb-2">@lang('Profile Information')</h5>

                    <form action="{{ route('owner.profile.update') }}" enctype="multipart/form-data" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-xl-6 col-lg-12 col-md-6">
                                <div class="form-group">
                                    <label class="fw-bold">@lang('Profile Picture')</label>
                                    <x-image-uploader class="w-100" type="ownerProfile" :imagePath="getImage(getFilePath('ownerProfile') . '/' . $owner->image, getFileSize('ownerProfile'))" :required="false" />
                                </div>
                                <div class="form-group mt-4">
                                    <label class="fw-bold">@lang('Custom Header Logo')</label>
                                    <x-image-uploader class="w-100" type="ownerProfile" name="logo" id="logo-upload-input" :imagePath="getImage(getFilePath('ownerProfile') . '/' . $owner->logo, getFileSize('ownerProfile'))" :required="false" />
                                </div>
                            </div>

                            <div class="col-xl-6 col-lg-12 col-md-6">
                                <div class="form-group">
                                    <label>@lang('First Name')</label>
                                    <input class="form-control" name="firstname" required type="text" value="{{ $owner->firstname }}">
                                </div>

                                <div class="form-group">
                                    <label>@lang('Last Name')</label>
                                    <input class="form-control" name="lastname" required type="text" value="{{ $owner->lastname }}">
                                </div>

                                <div class="form-group">
                                    <label>@lang('Email')</label>
                                    <input class="form-control" name="email" required type="email" value="{{ $owner->email }}" readonly>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label fw-bold">@lang('Business Modes') <span class="text-danger">*</span></label>
                                    <div class="d-flex flex-wrap gap-3 mt-2">
                                        @php
                                            $currentModes = is_array($owner->business_modes) ? $owner->business_modes : [];
                                        @endphp
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="business_modes[]" id="mode_hotel" value="hotel" {{ in_array('hotel', $currentModes) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="mode_hotel">@lang('Hotel / Rooms')</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="business_modes[]" id="mode_restaurant" value="restaurant" {{ in_array('restaurant', $currentModes) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="mode_restaurant">@lang('Restaurant / Cafe')</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="business_modes[]" id="mode_bar" value="bar" {{ in_array('bar', $currentModes) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="mode_bar">@lang('Bar / Lounge')</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="business_modes[]" id="mode_banquet" value="banquet" {{ in_array('banquet', $currentModes) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="mode_banquet">@lang('Banquet / Events')</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="business_modes[]" id="mode_resort" value="resort" {{ in_array('resort', $currentModes) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="mode_resort">@lang('Resort')</label>
                                        </div>
                                    </div>
                                    <small class="text-muted d-block mt-1">@lang('Select all the operations your business provides. This will instantly customize your dashboard.')</small>
                                </div>
                            </div>
                        </div>

                        <button class="btn btn--primary h-45 w-100" type="submit">@lang('Submit')</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <a class="btn btn-sm btn-outline--primary" href="{{ route('owner.password') }}"><i class="las la-key"></i>@lang('Password Setting')</a>
@endpush
