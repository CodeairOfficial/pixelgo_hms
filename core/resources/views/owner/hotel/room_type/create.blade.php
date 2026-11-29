@extends('owner.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <form action="{{ route('owner.hotel.room.type.save', @$roomType ? $roomType->id : 0) }}" enctype="multipart/form-data" method="POST">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"> @lang('General Information')</h5>
                    </div>
                    <div class="card-body">
                        @csrf
                        <div class="row">
                            <div class="col-xl-4 col-lg-6 col-md-4">
                                <div class="form-group">
                                    <label>@lang('Name')</label>
                                    <input class="form-control" name="name" required type="text" value="{{ old('name', @$roomType->name) }}">
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">@lang('Pricing Configuration')</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <h6 class="mb-3">@lang('Daily Booking')</h6>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="form-group">
                                    <label>@lang('Enable Daily Booking')</label>
                                    <input @if (old('is_daily_enabled', @$roomType->is_daily_enabled ?? true)) checked @endif data-bs-toggle="toggle" data-height="50" data-off="@lang('Disabled')" data-offstyle="-danger" data-on="@lang('Enabled')" data-onstyle="-success" data-size="large" data-width="100%" name="is_daily_enabled" type="checkbox">
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="form-group">
                                    <label class="required" for="daily_price">@lang('Daily Price') /@lang('Night')</label>
                                    <div class="input-group">
                                        <input class="form-control" id="daily_price" min="0" name="daily_price" required step="any" type="number" value="{{ old('daily_price', @$roomType->daily_price ? getAmount(@$roomType->daily_price) : '') }}">
                                        <span class="input-group-text">{{ __(@gs()->cur_text) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-4">
                            <div class="col-12">
                                <h6 class="mb-3">@lang('Hourly Booking')</h6>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="form-group">
                                    <label>@lang('Enable Hourly Booking')</label>
                                    <input @if (old('is_hourly_enabled', @$roomType->is_hourly_enabled)) checked @endif data-bs-toggle="toggle" data-height="50" data-off="@lang('Disabled')" data-offstyle="-danger" data-on="@lang('Enabled')" data-onstyle="-success" data-size="large" data-width="100%" name="is_hourly_enabled" type="checkbox">
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="form-group">
                                    <label for="hourly_price">@lang('Hourly Price') /@lang('Hour')</label>
                                    <div class="input-group">
                                        <input class="form-control" id="hourly_price" min="0" name="hourly_price" step="any" type="number" value="{{ old('hourly_price', @$roomType->hourly_price ? getAmount(@$roomType->hourly_price) : '') }}">
                                        <span class="input-group-text">{{ __(@gs()->cur_text) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-4">
                            <div class="col-12">
                                <h6 class="mb-3">@lang('Monthly Booking')</h6>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="form-group">
                                    <label>@lang('Enable Monthly Booking')</label>
                                    <input @if (old('is_monthly_enabled', @$roomType->is_monthly_enabled)) checked @endif data-bs-toggle="toggle" data-height="50" data-off="@lang('Disabled')" data-offstyle="-danger" data-on="@lang('Enabled')" data-onstyle="-success" data-size="large" data-width="100%" name="is_monthly_enabled" type="checkbox">
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="form-group">
                                    <label for="monthly_price">@lang('Monthly Price') /@lang('Month')</label>
                                    <div class="input-group">
                                        <input class="form-control" id="monthly_price" min="0" name="monthly_price" step="any" type="number" value="{{ old('monthly_price', @$roomType->monthly_price ? getAmount(@$roomType->monthly_price) : '') }}">
                                        <span class="input-group-text">{{ __(@gs()->cur_text) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-4">
                            <div class="col-12">
                                <h6 class="mb-3">@lang('General Pricing')</h6>
                            </div>

                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="form-group">
                                    <label>@lang('Discount Percentage')</label>
                                    <div class="input-group">
                                        <input class="form-control" min="0" name="discount_percentage" step="any" type="number" value="{{ old('discount_percentage', @$roomType->discount ? getAmount(@$roomType->discount_percentage) : '') }}">
                                        <span class="input-group-text">%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="form-group">
                                    <label>@lang('Room Size') (@lang('sq ft'))</label>
                                    <div class="input-group">
                                        <input class="form-control" min="0" name="room_size" step="any" type="number" value="{{ old('room_size', @$roomType->room_size) }}">
                                        <span class="input-group-text">sq ft</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="form-group">
                                    <label>@lang('Cancellation Fee') /@lang('Night')</label>
                                    <div class="input-group">
                                        <input class="form-control cancellationFee" min="0" name="cancellation_fee" required step="any" type="number" value="{{ old('cancellation_fee', @$roomType->cancellation_fee ? getAmount(@$roomType->cancellation_fee) : '') }}">
                                        <span class="input-group-text">{{ __(gs()->cur_text) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="border-secondary my-4">
                        <div class="row">
                            <div class="col-12">
                                <h6 class="mb-3 text-warning"><i class="las la-exchange-alt"></i> @lang('Channel Manager Mapping (Channex)')</h6>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="form-group">
                                    <label>@lang('Channex Room Type ID')</label>
                                    <input class="form-control" name="channex_room_type_id" type="text" value="{{ old('channex_room_type_id', @$roomType->channex_room_type_id) }}" placeholder="@lang('Enter Channex Room Type ID')">
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="form-group">
                                    <label>@lang('Channex Rate Plan ID')</label>
                                    <input class="form-control" name="channex_rate_plan_id" type="text" value="{{ old('channex_rate_plan_id', @$roomType->channex_rate_plan_id) }}" placeholder="@lang('Enter Channex Rate Plan ID')">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">@lang('Room Configuration')</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">

                            <div class="col-xl-4 col-lg-6 col-md-4">
                                <div class="form-group">
                                    <label>@lang('Total Adult')</label>
                                    <input class="form-control" min="1" name="total_adult" required type="number" value="{{ old('total_adult', @$roomType->total_adult) }}">
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-6 col-md-4">
                                <div class="form-group">
                                    <label>@lang('Total Child')</label>
                                    <input class="form-control" min="0" name="total_child" required type="number" value="{{ old('total_child', @$roomType->total_child) }}">
                                </div>
                            </div>



                            <div class="col-xl-4 col-lg-6 col-md-4">
                                <div class="form-group multiSelectParent position-relative">
                                    <label> @lang('Amenities')</label>
                                    <select class="multi-select" multiple="multiple" name="amenities[]">
                                        @foreach ($amenities as $item)
                                            <option value="{{ $item->id }}">{{ $item->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-6 col-md-4">
                                <div class="form-group multiSelectParent position-relative">
                                    <label> @lang('Facilities')</label>
                                    <select class="multi-select" multiple="multiple" name="facilities[]">
                                        @foreach ($facilities as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-6 col-md-4">
                                <div class="form-group">
                                    <label> @lang('Featured')
                                        <small class="text--primary">(@lang('Featured rooms will be displayed in featured rooms section'))</small>
                                    </label>
                                    <input @if (old('is_featured', @$roomType->is_featured)) checked @endif data-bs-toggle="toggle" data-height="50" data-off="@lang('Unfeatured')" data-offstyle="-danger" data-on="@lang('Featured')" data-onstyle="-success" data-size="large" data-width="100%" name="is_featured" type="checkbox">
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-6 col-md-4">
                                <div class="form-group">
                                    <label> @lang('Published')
                                        <small class="text--primary">(@lang('Unpublished room types are hidden from the guest website'))</small>
                                    </label>
                                    <input @if (old('status', @$roomType->status ?? 1)) checked @endif data-bs-toggle="toggle" data-height="50" data-off="@lang('Draft')" data-offstyle="-danger" data-on="@lang('Published')" data-onstyle="-success" data-size="large" data-width="100%" name="status" type="checkbox">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            @lang('Bed Per Room')
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row d-flex justify-content-center mb-3">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <h4 class="mb-1">@lang('Total Bed')</h4>
                                    <input @isset($roomType) readonly @endisset class="form-control" min="1" name="total_bed" required type="number" value="{{ @$roomType ? count(@$roomType->beds) : '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="bed">
                            @if (@$roomType)
                                <div class="row border-top pt-3">
                                    @foreach ($roomType->beds as $bed)
                                        <div class="col-md-3 number-field-wrapper bed-content">
                                            <div class="form-group">
                                                <label class="required" for="bed">@lang('Bed') - <span class="serialNumber">{{ $loop->iteration }}</span></label>
                                                <div class="input-group">
                                                    <select class="form-control bedType" name="bed[{{ $loop->iteration }}]">
                                                        <option value="">@lang('Select One')</option>
                                                        @foreach ($bedTypes as $bedType)
                                                            <option @if ($bedType->name == $bed) selected @endif value="{{ $bedType->name }}">
                                                                {{ $bedType->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <button class="input-group-text bg-danger btnRemove border-0" data-name="bed" type="button"><i class="las la-times"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <button class="btn btn--success addMore" type="button"> <i class="la la-plus"></i>@lang('Add More')</button>
                            @elseif(old('bed'))
                                <div class="row border-top pt-3">
                                    @foreach (old('bed') as $bed)
                                        <div class="col-md-3 number-field-wrapper bed-content">
                                            <div class="form-group">
                                                <label class="required" for="bed">@lang('Bed') - <span class="serialNumber">{{ $loop->iteration }}</span></label>
                                                <div class="input-group">
                                                    <select class="form-control bedType" name="bed[{{ $loop->iteration }}]">
                                                        <option value="">@lang('Select One')</option>
                                                        @foreach ($bedTypes as $bedType)
                                                            <option @if ($bedType->name == $bed) selected @endif value="{{ $bedType->name }}">
                                                                {{ $bedType->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <button class="input-group-text bg-danger btnRemove border-0" data-name="bed" type="button"><i class="las la-times"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <button class="btn btn--success addMore" type="button"> <i class="la la-plus"></i>@lang('Add More')</button>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            @lang('Images')
                        </h5>
                        <small class="text--info f-size-12"><i class="las la-info-circle"></i> @lang('Each image will be resized into') {{ getFileSize('roomTypeImage') }}@lang('px')</small>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="input-images pb-3"></div>
                        </div>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            @lang('Description')
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <textarea class="form-control" id="description" name="description" rows="6">{{ @$roomType->description ?? old('description') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            @lang('Cancellation Policy')
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">

                            <div class="col-sm-12">
                                <div class="form-group">
                                    <textarea class="form-control" name="cancellation_policy" rows="6">{{ old('cancellation_policy', @$roomType->cancellation_policy) }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @can('owner.hotel.room.type.save')
                    <div class="card mt-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-0">
                                        <button class="btn btn--primary w-100 h-45" type="submit">@lang('Submit')
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endcan
            </form>
        </div>
    </div>
@endsection

@can('owner.hotel.room.type.all')
    @push('breadcrumb-plugins')
        <x-back route="{{ route('owner.hotel.room.type.all') }}" />
    @endpush
@endcan

@push('script-lib')
    <script src="{{ asset('assets/global/js/image-uploader.min.js') }}"></script>
@endpush

@push('style-lib')
    <link href="{{ asset('assets/global/css/image-uploader.min.css') }}" rel="stylesheet">
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";
            let bedTypes = @json($bedTypes);

            @if (isset($images))
                let preloaded = @json($images);
            @else
                let preloaded = [];
            @endif

            $('.input-images').imageUploader({
                preloaded: preloaded,
                imagesInputName: 'images',
                preloadedInputName: 'old',
                maxSize: 2 * 1024 * 1024,
                maxFiles: 6
            });

            function toggleBookingType() {
                const hourlyBooking = $('input[name="is_hourly_enabled"]')[0];
                const monthlyBooking = $('input[name="is_monthly_enabled"]')[0];
                const hourlyPriceField = $('#hourly_price')[0];
                const monthlyPriceField = $('#monthly_price')[0];
                const hourlyLabel = $(hourlyPriceField).closest('.form-group').find('label')[0];
                const monthlyLabel = $(monthlyPriceField).closest('.form-group').find('label')[0];

                // Show/hide hourly price field based on hourly booking checkbox
                if (hourlyBooking.checked) {
                    $(hourlyPriceField).closest('.col-xl-6').show();
                    hourlyPriceField.setAttribute('required', 'required');
                    $(hourlyLabel).addClass('required');
                } else {
                    $(hourlyPriceField).closest('.col-xl-6').hide();
                    hourlyPriceField.removeAttribute('required');
                    $(hourlyLabel).removeClass('required');
                    hourlyPriceField.value = ''; // Clear the value when hidden
                }

                // Show/hide monthly price field based on monthly booking checkbox
                if (monthlyBooking.checked) {
                    $(monthlyPriceField).closest('.col-xl-6').show();
                    monthlyPriceField.setAttribute('required', 'required');
                    $(monthlyLabel).addClass('required');
                } else {
                    $(monthlyPriceField).closest('.col-xl-6').hide();
                    monthlyPriceField.removeAttribute('required');
                    $(monthlyLabel).removeClass('required');
                    monthlyPriceField.value = ''; // Clear the value when hidden
                }
            }

            // Initialize toggle on page load
            toggleBookingType();

            // Add event listeners for booking type toggles
            $('input[name="is_hourly_enabled"], input[name="is_monthly_enabled"]').on('change', toggleBookingType);

            var amenities = @json(old('amenities') ?? []);
            var facilities = @json(old('facilities') ?? []);

            if (amenities.length > 0) {
                $.each(amenities, function(i, amenity) {
                    $(`select[name="amenities[]"] option[value=${amenity}]`).prop('selected', true);
                });
            }

            if (facilities.length > 0) {
                $.each(facilities, function(i, facility) {
                    $(`select[name="facilities[]"] option[value=${facility}]`).prop('selected', true);
                });
            }

            // room js
            $('[name=total_room]').on('input', function() {
                var totalRoom = $(this).val();
                if (totalRoom) {
                    let content = '<div class="row border-top pt-3">';
                    for (var i = 1; i <= totalRoom; i++) {
                        content += getRoomContent(i);
                    }
                    content += '</div>';
                    $('.room').html(content);
                }
            });

            function getRoomContent(number) {
                return `
                <div class="col-md-3 number-field-wrapper room-content">
                    <div class="form-group">
                        <label for="room" class="required">@lang('Room') - <span class="serialNumber">${number}</span></label>
                        <div class="input-group">
                            <input type="text" name="room[]" class="form-control roomNumber" required>
                            <button type="button" class="input-group-text bg-danger border-0 btnRemove" data-name="room"><i class="las la-times"></i></button>
                        </div>
                    </div>
                </div>`;
            }

            function setTotalRoom() {
                var totalRoom = $('.roomNumber').length;
                console.log(totalRoom);
                $('[name=total_room]').val(totalRoom);
            }

            //bed js
            $('[name=total_bed]').on('input', function() {
                var totalBed = $(this).val();
                if (totalBed) {
                    let content = '<div class="row border-top pt-3">';
                    for (var i = 1; i <= totalBed; i++) {
                        content += getBedContent(i);
                    }
                    content += '</div>';
                    $('.bed').html(content);
                }
            });

            function getBedContent(number) {
                return `
                    <div class="col-md-3 number-field-wrapper bed-content">
                        <div class="form-group">
                            <label for="bed" class="required">@lang('Bed') - <span class="serialNumber">${number}</span></label>
                            <div class="input-group"><select class="form-control bedType" name="bed[${number}]">
                                        <option value="">@lang('Select One')</option>
                                        ${allBedType()}
                                    </select><button type="button" class="input-group-text bg-danger border-0 btnRemove" data-name="bed"><i class="las la-times"></i></button>
                            </div>
                        </div>
                    </div>`;
            }

            function setTotalBed() {
                var totalBed = $('.bedType').length;
                $('[name=total_bed]').val(totalBed);
            }

            function allBedType() {
                var options;
                $.each(bedTypes, function(i, e) {
                    options += `<option value="${e.name}">${e.name}</option>`;
                });
                return options;
            }

            //common js
            $('[name=total_bed]').on('input', function() {
                var totalBed = $(this).val();
                if (totalBed) {
                    let content = '<div class="row border-top pt-3">';
                    for (var i = 1; i <= totalBed; i++) {
                        content += getBedContent(i);
                    }
                    content += '</div>';
                    $('.bed').html(content);
                }
            });

            $(document).on('click', '.btnRemove', function() {
                $(this).closest('.number-field-wrapper').remove();
                let divName = null;
                if ($(this).data('name') == 'bed') {
                    setTotalBed();
                    divName = $('.bed-content').find('.serialNumber');
                } else {
                    divName = $('.room-content').find('.serialNumber');
                    setTotalRoom();
                }
                resetSerialNumber(divName);
            });

            function resetSerialNumber(divName) {
                $.each(divName, function(i, e) {
                    $(e).text(i + 1)
                });
            }

            $('.addMore').on('click', function() {
                if ($(this).parents().hasClass('room')) {
                    var total = $('.roomNumber').length;
                    total += 1;

                    $('.room .row').append(getRoomContent(total));
                    setTotalRoom();
                    return;
                }

                var total = $('.bedType').length;
                total += 1;

                $('.bed .row').append(getBedContent(total));
                setTotalBed();
            });

            // Edit part
            let roomType = @json(@$roomType);
            if (roomType) {
                $.each(roomType.amenities, function(i, e) {
                    $(`select[name="amenities[]"] option[value=${e.id}]`).prop('selected', true);
                });

                $.each(roomType.facilities, function(i, e) {
                    $(`select[name="facilities[]"] option[value=${e.id}]`).prop('selected', true);
                });
            }


            $.each($('.multi-select'), function(index, element) {
                var parent = $(this).closest('.multiSelectParent');

                $(element).select2({
                    dropdownParent: parent
                });
            });

            $('.keyword-auto-tokenize').select2({
                dropdownParent: $('.keywordParent'),
                tags: true,
                tokenSeparators: [',']
            });
        })(jQuery);
    </script>
@endpush

@push('style')
    <style>
        .f-size-12 {
            font-size: 12px !important;
        }
    </style>
@endpush
