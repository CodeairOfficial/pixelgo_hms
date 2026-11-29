@extends('owner.layouts.app')

@section('panel')
    <form action="{{ route('owner.hotel.setting.update', $setting->id) }}" enctype="multipart/form-data" method="POST">
        @csrf
        
        <div class="row mb-4">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h6 class="page-title mb-0">@lang('Hotel Configuration')</h6>
                <div class="d-flex gap-2">
                    @can('owner.hotel.setting.update')
                        <button class="btn btn--primary h-45" type="submit">
                            <i class="las la-save"></i> @lang('Save Changes')
                        </button>
                    @endcan
                    <button class="btn btn--danger h-45 confirmationBtn" type="button" data-question="@lang('Are you sure you want to delete your hotel?')" data-action="{{ route('owner.hotel.setting.delete', $setting->id) }}">
                        <i class="las la-trash-alt"></i> @lang('Delete')
                    </button>
                </div>
            </div>
        </div>

        <div class="card b-radius--10">
            <div class="card-body">
                <div class="d-flex overflow-auto pb-2" style="scrollbar-width: thin;">
                    <ul class="nav nav-tabs nav-justified flex-nowrap" id="hotelSettingsTabs" role="tablist" style="min-width: 600px; width: 100%;">
                        <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab" aria-controls="general" aria-selected="true">
                            <i class="las la-info-circle"></i> @lang('General')
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="location-tab" data-bs-toggle="tab" data-bs-target="#location" type="button" role="tab" aria-controls="location" aria-selected="false">
                            <i class="las la-map-marker-alt"></i> @lang('Location')
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="policies-tab" data-bs-toggle="tab" data-bs-target="#policies" type="button" role="tab" aria-controls="policies" aria-selected="false">
                            <i class="las la-clipboard-list"></i> @lang('Policies')
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="website-tab" data-bs-toggle="tab" data-bs-target="#website" type="button" role="tab" aria-controls="website" aria-selected="false">
                            <i class="las la-globe"></i> @lang('Website')
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="financials-tab" data-bs-toggle="tab" data-bs-target="#financials" type="button" role="tab" aria-controls="financials" aria-selected="false">
                            <i class="las la-file-invoice-dollar"></i> @lang('Financials')
                        </button>
                    </li>
                </ul>
                </div>

                <div class="tab-content mt-4" id="hotelSettingsTabContent">
                    {{-- General Tab --}}
                    <div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">
                        <div class="row gy-4">
                            <div class="col-md-8">
                                <div class="row gy-3">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>@lang('Hotel Name')</label>
                                            <input class="form-control" type="text" value="{{ $setting->name }}" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>@lang('Star Rating')</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" value="{{ $setting->star_rating }}" disabled>
                                                <span class="input-group-text"><i class="las la-star text--warning"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label>@lang('Description')</label>
                                            <textarea class="form-control" name="description" required rows="4">{{ old('description', $setting->description) }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label>@lang('Cover Photo')</label>
                                            <div class="input-images"></div>
                                            <small class="fs-12 text-muted">@lang('Supported Files'): <b>@lang('.png'), @lang('.jpg'), @lang('.jpeg')</b>. @lang('Resized to') <b>{{ getFileSize('coverPhoto') }}</b>@lang('px')</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>@lang('Hotel Logo')</label>
                                    <x-image-uploader :image="@$setting->image" type="hotelImage" :required="false" class="w-100" />
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Location Tab --}}
                    <div class="tab-pane fade" id="location" role="tabpanel" aria-labelledby="location-tab">
                        <div class="row gy-3">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>@lang('Country')</label>
                                    <input type="text" class="form-control" value="{{ $setting->country->name ?? 'Not Set' }}" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>@lang('City')</label>
                                    <input type="text" class="form-control" value="{{ $setting->city->name ?? 'Not Set' }}" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>@lang('Location')</label>
                                    <input type="text" class="form-control" value="{{ $setting->location->name ?? 'Not Set' }}" disabled>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>@lang('Address') 
                                        <i class="las la-info-circle text--primary" data-bs-toggle="tooltip" title="@lang('Use GPS button to auto-fill address and coordinates')"></i>
                                    </label>
                                    <div class="input-group">
                                        <input class="form-control address-autocomplete" name="hotel_address" required type="text" value="{{ old('hotel_address', @$setting->hotel_address) }}" placeholder="@lang('Enter address or use GPS')">
                                        <button type="button" class="btn btn--primary gps-location-btn" data-bs-toggle="tooltip" title="@lang('Get my current location')">
                                            <i class="las la-map-marker-alt"></i> @lang('GPS')
                                        </button>
                                        <input type="hidden" name="google_place_id" id="google_place_id" value="{{ old('google_place_id', @$setting->google_place_id) }}">
                                    </div>
                                </div>
                            </div>
                            <details class="advanced-settings border rounded p-3">
                                <summary>@lang('Advanced settings')</summary>
                                <div class="row gy-3 mt-2">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>@lang('Latitude')</label>
                                            <input class="form-control" name="latitude" step="any" type="number" value="{{ old('latitude', $setting->latitude ?? '') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>@lang('Longitude')</label>
                                            <input class="form-control" name="longitude" step="any" type="number" value="{{ old('longitude', $setting->longitude ?? '') }}">
                                        </div>
                                    </div>
                                </div>
                            </details>
                        </div>
                    </div>

                    {{-- Policies Tab --}}
                    <div class="tab-pane fade" id="policies" role="tabpanel" aria-labelledby="policies-tab">
                        <div class="row gy-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Check-In Time')</label>
                                    <input autocomplete="off" class="form-control" name="checkin_time" placeholder="--:--" required type="time" value="{{ old('checkin_time', $setting->checkin_time ? showDateTime($setting->checkin_time, 'H:i') : '') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Check-Out Time')</label>
                                    <input autocomplete="off" class="form-control" name="checkout_time" placeholder="--:--" required type="time" value="{{ old('checkout_time', @$setting->checkout_time ? showDateTime(@$setting->checkout_time, 'H:i') : '') }}">
                                </div>
                            </div>
                            <details class="advanced-settings border rounded p-3">
                                <summary>@lang('Advanced settings')</summary>
                                <div class="row gy-3 mt-2">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Default Grace Period')</label>
                                    <div class="input-group">
                                        <input class="form-control" min="0" name="default_grace_period_minutes" type="number" value="{{ old('default_grace_period_minutes', @$generalSetting->default_grace_period_minutes ?? 30) }}">
                                        <span class="input-group-text">@lang('Min')</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Late Checkout Limit')</label>
                                    <div class="input-group">
                                        <input class="form-control" min="1" name="late_checkout_hourly_limit" type="number" value="{{ old('late_checkout_hourly_limit', @$generalSetting->late_checkout_hourly_limit ?? 4) }}">
                                        <span class="input-group-text">@lang('Hours')</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>@lang('Upcoming Check-In')</label>
                                    <div class="input-group">
                                        <input class="form-control" min="1" name="upcoming_checkin_days" required type="number" value="{{ old('upcoming_checkin_days', $setting->upcoming_checkin_days) }}">
                                        <span class="input-group-text">@lang('Days')</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>@lang('Upcoming Check-Out')</label>
                                    <div class="input-group">
                                        <input class="form-control" min="1" name="upcoming_checkout_days" required type="number" value="{{ old('upcoming_checkout_days', $setting->upcoming_checkout_days) }}">
                                        <span class="input-group-text">@lang('Days')</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>@lang('Extension Limit')</label>
                                    <div class="input-group">
                                        <input class="form-control" min="1" name="room_extension_time_limit" required type="number" value="{{ old('room_extension_time_limit', @$setting->room_extension_time_limit ?? 24) }}">
                                        <span class="input-group-text">@lang('Hours')</span>
                                    </div>
                                </div>
                            </div>
                                </div>
                            </details>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>@lang('Cancellation Policy')</label>
                                    <textarea name="cancellation_policy" rows="4" class="form-control" required>{{ old('cancellation_policy', $setting->cancellation_policy) }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Website Tab --}}
                    <div class="tab-pane fade" id="website" role="tabpanel" aria-labelledby="website-tab">
                        <div class="row gy-3">
                            @php
                                $website = $setting->hotel->vendorWebsite;
                                $owner = auth()->guard('owner')->user();
                                $plan = \App\Models\Plan::find($owner->plan_id);
                            @endphp
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Subdomain')</label>
                                    <div class="input-group">
                                        <input type="text" name="subdomain" class="form-control" value="{{ $website->subdomain ?? '' }}" required>
                                        <span class="input-group-text">.pixelgohms.com</span>
                                    </div>
                                </div>
                            </div>

                            @if($plan && $plan->allow_custom_domain)
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Custom Domain')</label>
                                    <input type="text" name="custom_domain" class="form-control" value="{{ $website->custom_domain ?? '' }}" placeholder="example.com">
                                </div>
                            </div>
                            @endif

                            <div class="col-12 border-top pt-3">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <label class="mb-0">@lang('Require ID Check Before Booking')</label>
                                                <input @if (old('kyc_required_for_booking', @$setting->kyc_required_for_booking)) checked @endif data-bs-toggle="toggle" data-height="25" data-width="50" data-offstyle="-danger" data-onstyle="-success" data-size="small" name="kyc_required_for_booking" type="checkbox">
                                                <small class="text-muted d-block mt-1">@lang('Off: guests book and pay first, we check their ID at check-in. Turn on only if your hotel needs ID proof before payment.')</small>
                                            </div>
                                        </div>
                                    </div>

                                    @if($plan && $plan->allow_guest_site)
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <label class="mb-0">@lang('Enable Full Guest Site')</label>
                                                <input @if (old('guest_site_enabled', @$setting->guest_site_enabled)) checked @endif data-bs-toggle="toggle" data-height="25" data-width="50" data-offstyle="-danger" data-onstyle="-success" data-size="small" name="guest_site_enabled" type="checkbox">
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <label class="mb-0">@lang('Guest Restaurant Ordering')</label>
                                                <input @if (old('guest_restaurant_enabled', @$setting->guest_restaurant_enabled)) checked @endif data-bs-toggle="toggle" data-height="25" data-width="50" data-offstyle="-danger" data-onstyle="-success" data-size="small" name="guest_restaurant_enabled" type="checkbox">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Financials Tab --}}
                    <div class="tab-pane fade" id="financials" role="tabpanel" aria-labelledby="financials-tab">
                        <div class="row gy-3">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>@lang('Tax Name')</label>
                                    <input class="form-control" name="tax_name" required type="text" value="{{ old('tax_name', $setting->tax_name) }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>@lang('GSTIN')</label>
                                    <input class="form-control" name="gstin" type="text" value="{{ old('gstin', $setting->gstin ?? '') }}" placeholder="@lang('Optional')">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>@lang('State / Union Territory')</label>
                                    <select class="form-control" name="state_code">
                                        <option value="">@lang('-- Select State --')</option>
                                        @foreach(\App\Lib\TaxHelper::getStateList() as $code => $state)
                                            <option value="{{ $code }}" {{ old('state_code', $setting->state_code ?? '') == $code ? 'selected' : '' }}>{{ $state }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>@lang('Tax Percentage')</label>
                                    <div class="input-group">
                                        <input class="form-control" min="0" name="tax_percentage" required step="any" type="number" value="{{ old('tax_percentage', $setting->tax_percentage) }}">
                                        <span class="input-group-text">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <details class="advanced-settings border rounded p-3 mt-4">
                            <summary>@lang('Advanced settings: list rooms on booking sites')</summary>
                            <div class="row mt-2">
                            <h5 class="fw-bold mb-3 text-warning"><i class="las la-exchange-alt"></i> @lang('List Rooms on Booking Sites')</h5>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Booking Sites Property ID')</label>
                                    <input class="form-control" name="channex_property_id" type="text" value="{{ old('channex_property_id', $setting->hotel->channex_property_id ?? '') }}" placeholder="@lang('Enter booking sites property ID')">
                                    <small class="text-muted"><i class="las la-info-circle"></i> @lang('ID of this hotel on the booking sites portal. Ask support if you do not know it.')</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('OTA Real-time Sync')</label>
                                    <div class="form-check form-switch mt-2">
                                        <input class="form-check-input" type="checkbox" name="channex_sync_enabled" id="channexSyncToggle" value="1" {{ (old('channex_sync_enabled') || ($setting->hotel->channex_sync_enabled ?? 0)) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="channexSyncToggle">@lang('Enable real-time inventory and rate sync to OTAs')</label>
                                    </div>
                                </div>
                            </div>
                        </details>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </form>
@endsection

@push('script-lib')
    <script src="{{ asset('assets/global/js/image-uploader.min.js') }}"></script>
@endpush

@push('style-lib')
    <link rel="stylesheet" href="{{ asset('assets/global/css/image-uploader.min.css') }}">
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";
            
            // Initialize image uploader for cover photos
            @php
                $images = [];
                $coverPhotos = \App\Models\CoverPhoto::where('owner_id', getOwnerParentId())->get();
                foreach($coverPhotos as $photo) {
                    $images[] = [
                        'id' => $photo->id,
                        'src' => getImage(getFilePath('coverPhoto') . '/' . $photo->cover_photo)
                    ];
                }
            @endphp
            
            let preloaded = @json($images);
            
            $('.input-images').imageUploader({
                preloaded: preloaded,
                imagesInputName: 'cover_photos',
                preloadedInputName: 'old',
                maxSize: 2 * 1024 * 1024,
                maxFiles: 10
            });

            // Google Maps GPS
            $('.gps-location-btn').on('click', function() {
                if (navigator.geolocation) {
                    var btn = $(this);
                    var originalText = btn.html();
                    btn.html('<i class="fas fa-spinner fa-spin"></i>').prop('disabled', true);
                    
                    navigator.geolocation.getCurrentPosition(function(position) {
                        $('input[name="latitude"]').val(position.coords.latitude);
                        $('input[name="longitude"]').val(position.coords.longitude);
                        
                        // Reverse Geocoding to get address
                        var latlng = {
                            lat: parseFloat(position.coords.latitude),
                            lng: parseFloat(position.coords.longitude)
                        };
                        var geocoder = new google.maps.Geocoder();
                        geocoder.geocode({
                            'location': latlng
                        }, function(results, status) {
                            if (status === 'OK') {
                                if (results[0]) {
                                    $('input[name="hotel_address"]').val(results[0].formatted_address);
                                    $('input[name="google_place_id"]').val(results[0].place_id);
                                }
                            }
                            btn.html(originalText).prop('disabled', false);
                        });
                    }, function(error) {
                        alert('Error getting location: ' + error.message);
                        btn.html(originalText).prop('disabled', false);
                    });
                } else {
                    alert('Geolocation is not supported by this browser.');
                }
            });

        })(jQuery);
    </script>
@endpush

@push('style')
<style>
    .nav-tabs .nav-link { border-radius: 0; padding: 12px 20px; font-weight: 500; color: #5b6e88; background: #f8f9fa; border: 1px solid #dee2e6; margin-right: 5px; }
    .nav-tabs .nav-link.active { color: #fff; background-color: #4634ff; border-color: #4634ff; }
    .nav-tabs .nav-link:hover { background-color: #e9ecef; color: #4634ff; }
    .nav-tabs .nav-link.active:hover { color: #fff; background-color: #4634ff; }
    .form-group label { font-weight: 500; margin-bottom: 5px; }
</style>
@endpush
