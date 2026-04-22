@extends($activeTemplate . 'layouts.frontend')
@section('content')
    @php
        $content = getContent('owner_request.content', true);
        $elements = getContent('owner_request.element', orderById: true);
    @endphp
    
    <div class="premium-registration-page position-relative ptb-100" style="background-color: var(--bg-color); color: var(--text-color);">
        <!-- Live Animated Mesh -->
        @include('partials.auth_mesh')
        
        <div class="hero-mesh-bg" style="opacity: 0.1; z-index: 0;"></div>
        <div class="container position-relative z-index-2">
            <div class="row align-items-center justify-content-center gy-5">
                <!-- Left Side: Value Proposition -->
                <div class="col-lg-5 pe-lg-5">
                    <div class="registration-info pe-xl-5">
                        <div class="section-heading style-left mb-5">
                            <span class="badge" style="background: rgba(var(--accent-1-rgb, 99, 102, 241), 0.1); color: var(--accent-1); padding: 8px 16px; border-radius: 20px; margin-bottom: 1rem;">@lang('Partner with Us')</span>
                            <h2 class="section-heading__title display-5 fw-bold gradient-text">@lang('Elevate Your Business')</h2>
                            <p class="section-heading__desc fs-5 text-muted-premium mt-3">@lang('Join India\'s most advanced hospitality network. Manage rooms, restaurants, and events from a single, unified premium dashboard.')</p>
                        </div>
                        
                        <div class="feature-stack">
                            @foreach ($elements as $item)
                                <div class="glass-card-static mb-4 p-4 transform-hover reveal">
                                    <div class="d-flex align-items-center gap-4">
                                        <div class="feature-icon-wrapper rounded-circle p-3 shadow-sm d-flex align-items-center justify-content-center" style="background: var(--card-bg); border: 1px solid var(--border-color); width: 60px; height: 60px;">
                                            <span class="fs-4 text-accent">@php echo $item->data_values->icon; @endphp</span>
                                        </div>
                                        <div>
                                            <h5 class="mb-1 fw-bold text-color">@lang($item->data_values->title)</h5>
                                            <p class="mb-0 text-muted-premium fs-14">@lang($item->data_values->description)</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                
                <!-- Right Side: Registration Form -->
                <div class="col-lg-7">
                    <div class="registration-form-container reveal" data-aos-delay="200">
                        <div class="glass-card-static p-4 p-md-5 shadow-2xl border border-secondary" style="border-radius: 30px;">
                            <div class="text-center mb-5">
                                <h3 class="fw-bold text-color">@lang('Register Your Business')</h3>
                                <p class="text-muted-premium">@lang('Complete the form to start your 14-day free trial.')</p>
                            </div>
                            
                            <form action="{{ route('vendor.request.send') }}" method="POST" class="verify-gcaptcha cmn-form">
                                @csrf
                                <div class="row">
                                    <!-- Business Operations -->
                                    <div class="col-12 mb-5">
                                        <label class="form-label fw-bold mb-3 text-color">@lang('Business Operations') <span class="text-danger">*</span></label>
                                        <div class="operation-grid">
                                            @php
                                                $modes = [
                                                    'hotel' => ['title' => 'Hotels', 'icon' => 'fa-bed'],
                                                    'restaurant' => ['title' => 'Restaurant', 'icon' => 'fa-utensils'],
                                                    'bar' => ['title' => 'Bar', 'icon' => 'fa-glass-martini-alt'],
                                                    'banquet' => ['title' => 'Banquet Hall & Lawn', 'icon' => 'fa-monument'],
                                                    'resort' => ['title' => 'Resort', 'icon' => 'fa-swimming-pool']
                                                ];
                                            @endphp
                                            @foreach($modes as $key => $mode)
                                                <div class="op-item">
                                                    <input type="checkbox" name="business_modes[]" id="mode_{{ $key }}" value="{{ $key }}" class="op-check" @checked($key == 'hotel')>
                                                    <label for="mode_{{ $key }}" class="op-label glass-card-solid">
                                                        <i class="fas {{ $mode['icon'] }} mb-2 fs-5"></i>
                                                        <span>@lang($mode['title'])</span>
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <!-- Core Details -->
                                    <div class="col-sm-6 mb-4">
                                        <div class="form-floating">
                                            <input type="text" class="form-control glass-input" name="hotel_name" id="hotel_name" value="{{ old('hotel_name') }}" placeholder="Grand Plaza" required>
                                            <label for="hotel_name" class="text-muted">@lang('Business Name')</label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 mb-4" id="starRatingWrapper">
                                        <div class="form-floating">
                                            <select name="star_rating" class="form-select glass-input" id="star_rating">
                                                <option value="" selected disabled>@lang('Select Rating')</option>
                                                @for ($i = 1; $i <= gs()->max_star_rating; $i++)
                                                    <option value="{{ $i }}" @selected(old('star_rating') == $i)>{{ $i }} @lang('Star')</option>
                                                @endfor
                                            </select>
                                            <label for="star_rating" class="text-muted">@lang('Star Rating')</label>
                                        </div>
                                    </div>

                                    <div class="col-12 mb-4">
                                        <div class="input-group">
                                            <div class="form-floating flex-grow-1">
                                                <select name="country" class="form-select border-end-0 glass-input" id="country" required>
                                                    <option value="" selected disabled>@lang('Select Country')</option>
                                                    @foreach ($countries as $country)
                                                        <option value="{{ $country->id }}" data-code="{{ $country->code }}" data-mobile_code="{{ $country->dial_code }}" @selected(old('country') == $country->id)>{{ __($country->name) }}</option>
                                                    @endforeach
                                                </select>
                                                <label for="country" class="text-muted">@lang('Country')</label>
                                            </div>
                                            <button type="button" class="btn border glass-input px-3 btn-gps-location" data-bs-toggle="tooltip" title="@lang('Auto-detect location')">
                                                <i class="fas fa-location-arrow text-accent"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 mb-4">
                                        <div class="form-floating">
                                            <input type="text" name="city" class="form-control glass-input city-autocomplete" id="city" placeholder="City" required>
                                            <label for="city" class="text-muted">@lang('City')</label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 mb-4">
                                        <div class="form-floating">
                                            <input type="text" name="location" class="form-control glass-input location-autocomplete" id="location" placeholder="Location" required>
                                            <label for="location" class="text-muted">@lang('Location')</label>
                                        </div>
                                    </div>

                                    <!-- Vendor Details -->
                                    <div class="col-sm-6 mb-4">
                                        <div class="form-floating">
                                            <input type="text" name="firstname" class="form-control glass-input" id="firstname" value="{{ old('firstname') }}" placeholder="First" required>
                                            <label for="firstname" class="text-muted">@lang('Owner First Name')</label>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 mb-4">
                                        <div class="form-floating">
                                            <input type="text" name="lastname" class="form-control glass-input" id="lastname" value="{{ old('lastname') }}" placeholder="Last" required>
                                            <label for="lastname" class="text-muted">@lang('Owner Last Name')</label>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 mb-4">
                                        <input type="hidden" name="country_code" value="{{ old('country_code') }}">
                                        <input type="hidden" name="mobile_code" value="{{ old('mobile_code') }}">
                                         <div class="form-group mb-0">
                                            <div class="input-group glass-input-group" style="border-radius:12px; overflow:hidden; border: 1px solid var(--border-color); background: var(--input-bg);">
                                                <span class="input-group-text border-0 mobileCode text-color" style="background: rgba(255,255,255,0.05);">+91</span>
                                                <div class="form-floating flex-grow-1">
                                                    <input type="number" name="mobile" class="form-control border-0 bg-transparent checkUser input-border-none" id="mobile" value="{{ old('mobile') }}" placeholder="Mobile" required style="box-shadow:none; color: var(--text-color);">
                                                    <label for="mobile" class="text-muted" style="left: 0;">@lang('Mobile Number')</label>
                                                </div>
                                            </div>
                                            <small class="text-danger mobileExist"></small>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 mb-4">
                                        <div class="form-floating">
                                            <input type="email" name="email" class="form-control glass-input checkUser" id="email" value="{{ request()->email ?? old('email') }}" placeholder="Email" required>
                                            <label for="email" class="text-muted">@lang('Email Address')</label>
                                        </div>
                                        <small class="text-danger emailExist"></small>
                                    </div>

                                    <div class="col-12 mb-4">
                                        <div class="form-floating">
                                            <input type="text" name="referral_code" class="form-control glass-input" id="referral_code" value="{{ request()->ref ?? old('referral_code') }}" placeholder="REF123">
                                            <label for="referral_code" class="text-muted">@lang('Referral Code (Optional)')</label>
                                        </div>
                                    </div>

                                    <div class="col-12 mb-4">
                                        <x-captcha />
                                    </div>

                                    <div class="col-12 mt-2">
                                        <button type="submit" class="glow-btn w-100 py-3 rounded-pill shadow-lg transform-hover fs-6 fw-bold border-0">
                                            <span>@lang('Submit Registration')</span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
<style>
    .premium-registration-page {
        overflow-x: hidden;
        min-height: 100vh;
    }
    .operation-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
        gap: 12px;
    }
    .op-item {
        position: relative;
    }
    .op-check {
        position: absolute;
        opacity: 0;
        cursor: pointer;
        height: 0;
        width: 0;
    }
    .op-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 15px 10px;
        border: 2px solid transparent;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        font-size: 13px;
        height: 100%;
        color: var(--text-color);
    }
    .op-check:checked + .op-label {
        border-color: var(--accent-1);
        background: rgba(var(--accent-1-rgb, 99, 102, 241), 0.1) !important;
        color: var(--accent-1);
    }
    .op-label i {
        display: block;
    }
    
    .form-floating > label {
        padding-left: 1rem;
    }
    .input-group .form-floating > label {
        padding-left: 0.75rem;
    }
    .input-border-none:focus {
        border: none !important;
        box-shadow: none !important;
    }
    
    .shadow-2xl {
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
    }
    
    .registration-form-container {
        position: relative;
    }
    
    /* Reveal styles */
    .animate-on-scroll {
        opacity: 0;
        transform: translateY(30px);
    }
</style>
@endpush

@push('script')
    <script>
        "use strict";
        (function($) {
            let cities = @json($cities);
            let locations = @json($locations);

            $('select[name=country]').change(function() {
                $('input[name=mobile_code]').val($('select[name=country] :selected').data('mobile_code'));
                $('input[name=country_code]').val($('select[name=country] :selected').data('code'));
                $('.mobileCode').text('+' + $('select[name=country] :selected').data('mobile_code'));

                let countryId = $(this).val();
                let options = `<option value="" selected disabled>@lang('Select One')</option>`;
                $.each(cities, function(index, city) {
                    if (city.country_id == countryId) {
                        options += `<option value="${city.id}">${city.name}</option>`;
                    }
                });

                $('select[name=city]').html(options);
            });

            $('select[name=city]').on('change', function() {
                let cityId = $(this).val();
                let options = `<option value="" selected disabled>@lang('Select One')</option>`;
                $.each(locations, function(index, location) {
                    if (location.city_id == cityId) {
                        options += `<option value="${location.id}">${location.name}</option>`;
                    }
                });

                $('select[name=location]').html(options);
            });


            var mobileCode = @json($mobileCode);

            if (mobileCode != null && $(`option[data-mobile_code="${mobileCode}"]`).length > 0) {
                $(`option[data-mobile_code=${mobileCode}]`).attr('selected', '');
            } else {
                $('select[name=country]').find('option:nth-child(2)').attr('selected', true);
            }

            $('select[name=country]').trigger("change");

            $('input[name=mobile_code]').val($('select[name=country] :selected').data('mobile_code'));
            $('input[name=country_code]').val($('select[name=country] :selected').data('code'));
            $('.mobileCode').text('+' + $('select[name=country] :selected').data('mobile_code'));


            @if (old('city'))
                $('select[name=country]').trigger("change");
                var cityId = "{{ old('city') }}";
                $('select[name=city]').val(cityId);
            @endif

            @if (old('location'))
                $('select[name=city]').trigger("change");
                var locationId = "{{ old('location') }}";
                $('select[name=location]').val(locationId);
            @endif

            $('.checkUser').on('focusout', function(e) {
                var url = "{{ route('vendor.check.user') }}";
                var value = $(this).val();
                var token = '{{ csrf_token() }}';
                if ($(this).attr('name') == 'mobile') {
                    var mobile = `${$('.mobileCode').text().substr(1)}${value}`;
                    var data = {
                        mobile: mobile,
                        _token: token
                    }
                }
                if ($(this).attr('name') == 'email') {
                    var data = {
                        email: value,
                        _token: token
                    }
                }
                $.post(url, data, function(response) {
                    if (response.data != false) {
                        $(`.${response.type}Exist`).text(`${response.type} already exist`);
                    } else {
                        $(`.${response.type}Exist`).text('');
                    }
                });
            });

            // GPS Location functionality
            $('.btn-gps-location').on('click', function() {
                const button = $(this);
                const originalHtml = button.html();
                
                // Show loading state
                button.html('<i class="fas fa-spinner fa-spin"></i>').prop('disabled', true);

                function fallbackToIpLocation() {
                    $.getJSON('https://ipapi.co/json/', function(data) {
                        if (data && data.country_name) {
                            selectCountry(data.country_name);
                            button.html(originalHtml).prop('disabled', false);
                        } else {
                            showToast('error', '@lang("Could not determine location from IP")');
                            button.html(originalHtml).prop('disabled', false);
                        }
                    }).fail(function() {
                        showToast('error', '@lang("Location information is unavailable")');
                        button.html(originalHtml).prop('disabled', false);
                    });
                }

                function selectCountry(countryName) {
                    const countryOption = $('select[name="country"] option').filter(function() {
                        return $(this).text().toLowerCase().includes(countryName.toLowerCase());
                    });
                    
                    if (countryOption.length > 0) {
                        $('select[name="country"]').val(countryOption.val()).trigger('change');
                        showToast('success', '@lang("Location detected successfully! Country set to") ' + countryName);
                    } else {
                        showToast('warning', '@lang("Country not found in the list:") ' + countryName);
                    }
                }
                
                // Check if geolocation is supported
                if (!navigator.geolocation) {
                    fallbackToIpLocation();
                    return;
                }
                
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        
                        // Use Google Maps Geocoding API for reverse geocoding
                        if (typeof google !== 'undefined' && google.maps && google.maps.Geocoder) {
                            const geocoder = new google.maps.Geocoder();
                            const latlng = { lat: lat, lng: lng };
                            
                            geocoder.geocode({ location: latlng }, function(results, status) {
                                if (status === 'OK' && results[0]) {
                                    const addressComponents = results[0].address_components;
                                    let country = '';
                                    
                                    // Extract country from address components
                                    for (let component of addressComponents) {
                                        if (component.types.includes('country')) {
                                            country = component.long_name;
                                            break;
                                        }
                                    }
                                    
                                    if (country) {
                                        selectCountry(country);
                                    } else {
                                        fallbackToIpLocation();
                                    }
                                } else {
                                    fallbackToIpLocation();
                                }
                                
                                // Restore button state
                                button.html(originalHtml).prop('disabled', false);
                            });
                        } else {
                            // If Google Maps isn't loaded, fallback to IP
                            fallbackToIpLocation();
                        }
                    },
                    function(error) {
                        // Fallback to IP if GPS fails
                        fallbackToIpLocation();
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 5000,
                        maximumAge: 60000
                    }
                );
            });
            
            // Helper function for toast notifications
            function showToast(type, message) {
                if (typeof iziToast !== 'undefined') {
                    iziToast[type]({
                        message: message,
                        position: 'topRight'
                    });
                } else {
                    alert(message);
                }
            }
            
            // Initialize tooltips
            if (typeof bootstrap !== 'undefined') {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            }

            // Toggle Star Rating visibility based on Hotel mode selection
            function toggleStarRating() {
                if ($('#mode_hotel').is(':checked')) {
                    $('#starRatingWrapper').slideDown();
                } else {
                    $('#starRatingWrapper').slideUp();
                    $('select[name="star_rating"]').val('');
                }
            }

            $('#mode_hotel').on('change', toggleStarRating);
            toggleStarRating();

        })(jQuery);
    </script>
@endpush

@if (!gs('is_enable_owner_request'))
    @push('style')
        <style>
            /* new css */
            .form-disabled {
                overflow: hidden;
                position: relative;
            }

            .form-disabled::after {
                content: "";
                position: absolute;
                height: 100%;
                width: 100%;
                background-color: rgba(255, 255, 255, 0.2);
                top: 0;
                left: 0;
                backdrop-filter: blur(2px);
                box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
                z-index: 99;
            }

            .form-disabled-text {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                z-index: 991;
                font-size: 24px;
                height: auto;
                width: 100%;
                text-align: center;
                color: #000;
                font-weight: 800;
                line-height: 1.2;
            }
        </style>
    @endpush
@endif
