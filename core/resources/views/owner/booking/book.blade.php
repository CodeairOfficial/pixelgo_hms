@extends('owner.layouts.app')
@section('panel')
    <div class="row">
        @can('owner.room.search')
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('owner.room.search') }}" class="formRoomSearch" method="get">
                            <input name="is_reset" type="hidden" value="0">
                            <div class="d-flex justify-content-between align-items-end flex-wrap gap-2">
                                <div class="form-group flex-fill">
                                    <label>@lang('Booking Type')</label>
                                    <select class="form-control" name="booking_type" id="bookingType" required>
                                        <option value="daily" selected>@lang('Daily Booking')</option>
                                        <option value="hourly">@lang('Hourly Booking')</option>
                                        <option value="monthly">@lang('Monthly Booking')</option>
                                    </select>
                                </div>

                                <div class="form-group flex-fill date-input-group">
                                    <label class="date-label">@lang('Check In - Check Out Date')</label>
                                    <input autocomplete="off" class="datepicker-here form-control bg--white" data-language="en" data-multiple-dates-separator=" - " data-position='bottom left' data-range="true" name="date" placeholder="@lang('Select Date')" required type="text">
                                </div>

                                <div class="form-group flex-fill time-input-group d-none">
                                    <label>@lang('Check In - Check Out Time')</label>
                                    <input autocomplete="off" class="form-control bg--white" name="time" placeholder="@lang('Select Time')" type="text">
                                </div>

                                <div class="form-group flex-fill month-input-group d-none">
                                    <label>@lang('Start Date & Duration')</label>
                                    <div class="row">
                                        <div class="col-md-8">
                                            <input autocomplete="off" class="form-control bg--white" name="start_date" placeholder="@lang('Start Date')" type="text">
                                        </div>
                                        <div class="col-md-4">
                                            <input class="form-control" name="duration_months" placeholder="@lang('Months')" type="number" min="1" value="1">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group flex-fill">
                                    <label>@lang('Room Type')</label>
                                    <select class="form-control" name="room_type" required>
                                        <option value="">@lang('Select One')</option>
                                        @foreach ($roomTypes as $type)
                                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group flex-fill">
                                    <label>@lang('Room')</label>
                                    <small class="text--info text-sm availableRoomText"></small>
                                    <input class="form-control" name="rooms" placeholder="@lang('How many room?')" required type="text">
                                </div>

                                <div class="form-group flex-fill">
                                    <button class="btn btn--primary w-100 h-45 search" type="submit">
                                        <i class="la la-search"></i>@lang('Search')
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endcan
    </div>
    <div class="row gy-4 mt-4 booking-wrapper d-none">
        <div class="col-lg-8">
            <div class="row gy-4 bookingInfo"></div>
        </div>

        <div class="col-lg-4">
            <div class="card sticky-card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="card-title mb-0">
                            <h5>@lang('Book Room')</h5>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="quickModeToggle" checked>
                            <label class="form-check-label" for="quickModeToggle">
                                <span class="quick-mode-label">@lang('Quick Mode')</span>
                                <span class="full-mode-label d-none">@lang('Full Mode')</span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form id="bookingForm" action="{{ route('owner.booking.save') }}" method="POST">
                        @csrf
                        <input type="hidden" name="checkin_date">
                        <input type="hidden" name="checkout_date">
                        <input type="hidden" name="booking_type" value="{{ request('booking_type', 'daily') }}">
                        <div class="form-group full-mode-field">
                            <label>@lang('Guest Type')</label>
                            <select class="form-control" name="guest_type">
                                <option value="1" selected>@lang('Walk-in Guest')</option>
                                <option value="2">@lang('Existing Guest')</option>
                            </select>
                        </div>
                        <div class="guestInputDiv d-none">
                            <div class="form-group">
                                <label>@lang('Guest')</label>
                                <div class="select2-parent">
                                    <select class="select2-basic" name="guest_id">
                                        <option value="">@lang('Select One')</option>
                                        @foreach ($guests as $guest)
                                            <option value="{{ $guest->id }}" data-email="{{ $guest->email }}" data-mobile="{{ $guest->mobile }}" data-type="{{ $guest->type ?? 'user' }}">{{ $guest->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="guest-details-wrapper">
                            <div class="form-group">
                                <label>@lang('Name')</label>
                                <input type="text" name="name" class="form-control forGuest" required>
                            </div>
                            <div class="form-group full-mode-field">
                                <label>@lang('Email')</label>
                                <input type="email" name="email" class="form-control forGuest" required>
                            </div>
                            <div class="row full-mode-field">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>@lang('Total Adult')</label>
                                        <input type="number" name="total_adult" value="1" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>@lang('Total Child')</label>
                                        <input type="number" name="total_child" value="0" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- ID Proof Section -->
                            <div class="card mt-3 full-mode-field">
                                <div class="card-header">
                                    <h6 class="mb-0">@lang('ID Proof Scanner')</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>@lang('ID Proof Type')</label>
                                                <select class="form-control forGuest" name="id_proof_type">
                                                    <option value="">@lang('Select ID Type')</option>
                                                    <option value="passport">@lang('Passport')</option>
                                                    <option value="driving_license">@lang('Driving License')</option>
                                                    <option value="national_id">@lang('Aadhaar')</option>
                                                    <option value="voter_id">@lang('Voter ID')</option>
                                                    <option value="other">@lang('Other')</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>@lang('ID Number')</label>
                                                <input type="text" name="id_proof_number" class="form-control forGuest" placeholder="@lang('Enter ID number')" minlength="3" maxlength="50">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                          <div class="col-md-6">
                                              <div class="form-group">
                                                  <label>@lang('Front Side')</label>
                                                  <div class="scanner-container">
                                                      <input type="file" name="id_proof_front" class="form-control forGuest" accept="image/jpeg,image/jpg,image/png">
                                                      <div class="preview-container mt-2" id="front-preview"></div>
                                                  </div>
                                                  <small class="text-muted">@lang('Accepted formats: JPG, JPEG, PNG. Max size: 2MB')</small>
                                              </div>
                                          </div>
                                          <div class="col-md-6">
                                              <div class="form-group">
                                                  <label>@lang('Back Side')</label>
                                                  <div class="scanner-container">
                                                      <input type="file" name="id_proof_back" class="form-control forGuest" accept="image/jpeg,image/jpg,image/png">
                                                      <div class="preview-container mt-2" id="back-preview"></div>
                                                  </div>
                                                  <small class="text-muted">@lang('Accepted formats: JPG, JPEG, PNG. Max size: 2MB')</small>
                                              </div>
                                          </div>
                                      </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>@lang('Phone Number')</label>
                                <input type="text" name="mobile" class="form-control forGuest" required>
                            </div>
                            <div class="form-group full-mode-field">
                                <label>@lang('Address')</label>
                                <input type="text" name="address" class="form-control forGuest address-autocomplete" placeholder="@lang('Start typing address...')" required>
                                <small class="text-muted">@lang('Type to search and select your address')</small>
                            </div>
                            <div class="row full-mode-field">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>@lang('GSTIN (Optional)')</label>
                                        <input type="text" name="customer_gstin" class="form-control forGuest" placeholder="@lang('e.g. 22AAAAA0000A1Z5')" maxlength="15">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>@lang('State / Union Territory')</label>
                                        <select class="form-control forGuest" name="place_of_supply">
                                            <option value="">@lang('Select State')</option>
                                            @foreach(\App\Lib\TaxHelper::getStateList() as $code => $state)
                                                <option value="{{ $code }}">{{ $state }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <ul class="list-group list-group-flush order-list d-none">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span class="fw-bold">@lang('Room No')</span>
                                <span class="fw-bold">@lang('Days')</span>
                                <span class="fw-bold">@lang('Fare')</span>
                                <span class="fw-bold">@lang('Total')</span>
                            </li>
                            <span class="orderItem"></span>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>@lang('Subtotal')</span>
                                <span class="totalFare"></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center discountLi d-none">
                                <span>@lang('Discount')</span>
                                <span class="totalDiscount"></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>@lang('Tax')</span>
                                <span class="taxCharge" data-percent_charge="{{ $taxCharge }}">{{ $taxCharge }}%</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span class="fw-bold">@lang('Grand Total')</span>
                                <span class="grandTotalFare fw-bold"></span>
                            </li>
                        </ul>

                        <div class="form-group">
                            <label>@lang('Paying Amount')</label>
                            <div class="input-group">
                                <input class="form-control" name="paid_amount" type="number" value="0" step="any">
                                <span class="input-group-text">{{ gs()->cur_text }}</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>@lang('Payment System')</label>
                            <select class="form-control" name="payment_system">
                                <option value="cash" selected>@lang('Cash')</option>
                                <option value="online">@lang('Online')</option>
                            </select>
                        </div>
                        @can('owner.booking.save')
                            <button class="btn btn--primary w-100 h-45 confirmBookingBtn" type="button">@lang('Book Now')</button>
                        @endcan
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Banquet Booking Modal -->
    <div class="modal fade" id="quickBanquetModal" role="dialog" tabindex="-1">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Quick Banquet Booking')</h5>
                    <button aria-label="Close" class="close" data-bs-dismiss="modal" type="button">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="quickBanquetForm">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Event Name')</label>
                                    <input type="text" class="form-control" name="event_name" placeholder="@lang('Enter event name')" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Event Type')</label>
                                    <select class="form-control" name="event_type" required>
                                        <option value="">@lang('Select event type')</option>
                                        <option value="wedding">@lang('Wedding')</option>
                                        <option value="conference">@lang('Conference')</option>
                                        <option value="birthday">@lang('Birthday Party')</option>
                                        <option value="corporate">@lang('Corporate Event')</option>
                                        <option value="other">@lang('Other')</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Event Date')</label>
                                    <input type="text" class="form-control datepicker-here bg--white" name="event_date" placeholder="@lang('Select event date')" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Number of Guests')</label>
                                    <input type="number" class="form-control" name="guest_count" placeholder="@lang('Enter number of guests')" min="1" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Contact Person')</label>
                                    <input type="text" class="form-control" name="contact_person" placeholder="@lang('Enter contact person name')" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Contact Phone')</label>
                                    <input type="text" class="form-control" name="contact_phone" placeholder="@lang('Enter contact phone')" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>@lang('Special Requirements')</label>
                            <textarea class="form-control" name="special_requirements" placeholder="@lang('Any special requirements or notes')" rows="3"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn--dark" data-bs-dismiss="modal" type="button">@lang('Cancel')</button>
                    <button class="btn btn--primary" id="submitBanquetBooking" type="button">@lang('Book Banquet')</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Banquet Booking Trigger Button (can be placed in Event & Banquets section) -->
    <div class="row mt-4">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">@lang('Event & Banquets')</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">@lang('Need to book a banquet or event space? Use our quick booking form.')</p>
                    <button class="btn btn--success" data-bs-toggle="modal" data-bs-target="#quickBanquetModal" type="button">
                        <i class="las la-calendar-plus"></i> @lang('Quick Banquet Booking')
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="confirmBookingModal" role="dialog" tabindex="-1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Confirmation Alert!')</h5>
                    <button aria-label="Close" class="close" data-bs-dismiss="modal" type="button">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <p>@lang('Are you sure to book this rooms?')</p>
                </div>
                <div class="modal-footer">
                    <button class="btn btn--dark" data-bs-dismiss="modal" type="button">@lang('No')</button>
                    <button class="btn btn--primary btn-confirm" type="button">@lang('Yes')</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@can('owner.booking.all')
    @push('breadcrumb-plugins')
        <a class="btn btn-sm btn--primary" href="{{ route('owner.booking.all') }}">
            <i class="la la-list"></i>@lang('All Bookings')
        </a>
    @endpush
@endcan

@push('style-lib')
    <link rel="stylesheet" href="{{ asset('assets/owner/css/room-selection.css') }}">
@endpush

@push('script-lib')
    <script src="{{ asset('assets/global/js/moment.min.js') }}"></script>
    <script src="{{ asset('assets/global/js/daterangepicker.min.js') }}"></script>
    <script src="{{ asset('assets/owner/js/room-selection.js') }}"></script>
@endpush

@push('style-lib')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/global/css/daterangepicker.css') }}">
@endpush

@push('style')
    <style>
        .booking-table td {
            white-space: unset;
        }

        .modal-open .select2-container {
            z-index: 9 !important;
        }
    </style>
@endpush

@push('script')
    <script>
        "use strict";
        $('[name=guest_type]').on('change', function() {
            if ($(this).val() == 1) {
                $('.guestInputDiv').addClass('d-none');
                $('.forGuest').attr("required", false);
            } else {
                $('.guestInputDiv').removeClass('d-none');
                $('.forGuest').attr("required", true);
            }
        });

        $('[name=guest_type]').trigger('change');


        $('[name=room_type]').on('change', function() {
            getAvailableRoom();
        });

        $('#bookingType').on('change', function() {
            const bookingType = $(this).val();
            
            // Remove all required attributes first
            $('[name=date], [name=time], [name=start_date], [name=duration_months]')
                .prop('required', false);
            
            // Hide all input groups
            $('.date-input-group, .time-input-group, .month-input-group')
                .addClass('d-none');
            
            // Show appropriate input and add required
            if (bookingType === 'daily') {
                $('.date-input-group').removeClass('d-none');
                $('[name=date]').prop('required', true);
            } 
            else if (bookingType === 'hourly') {
                $('.time-input-group').removeClass('d-none');
                $('[name=time]').prop('required', true);
            } 
            else if (bookingType === 'monthly') {
                $('.month-input-group').removeClass('d-none');
                $('[name=start_date]').prop('required', true);
                $('[name=duration_months]').prop('required', true);
            }
            
            // Clear values
            $('[name=date], [name=time], [name=start_date], [name=duration_months]').val('');
            $('.availableRoomText').html('');
        });

        // Daily booking date picker
        $('[name=date]').daterangepicker({
            autoUpdateInput: false,
            minDate: moment(),
            locale: {
                cancelLabel: 'Clear'
            }
        });

        const changeDatePickerText = (event, startDate, endDate) => {
            // Format dates as MM/DD/YYYY to match backend expectation (m/d/Y)
            const formattedStartDate = startDate.format('MM/DD/YYYY');
            const formattedEndDate = endDate.format('MM/DD/YYYY');
            $(event.target).val(formattedStartDate + ' - ' + formattedEndDate);
            getAvailableRoom();
        }

        $('[name=date]').on('apply.daterangepicker', (event, picker) => changeDatePickerText(event, picker.startDate, picker.endDate));

        // Hourly booking time picker
        $('[name=time]').daterangepicker({
            timePicker: true,
            timePicker24Hour: true,
            timePickerIncrement: 1,
            autoUpdateInput: false,
            startDate: moment().startOf('day').add(9, 'hours'), // Default to 9 AM today
            endDate: moment().startOf('day').add(17, 'hours'), // Default to 5 PM today
            minDate: moment(),
            locale: {
                format: 'MM/DD/YYYY HH:mm',
                cancelLabel: 'Clear'
            }
        });

        const changeTimePickerText = (event, startDate, endDate) => {
            // Format as full datetime for backend processing
            $(event.target).val(startDate.format('MM/DD/YYYY HH:mm') + ' - ' + endDate.format('MM/DD/YYYY HH:mm'));
            getAvailableRoom(true);
        }

        $('[name=time]').on('apply.daterangepicker', (event, picker) => changeTimePickerText(event, picker.startDate, picker.endDate));

        // Monthly booking start date picker
        $('[name=start_date]').daterangepicker({
            singleDatePicker: true,
            autoUpdateInput: false,
            minDate: moment(),
            locale: {
                cancelLabel: 'Clear'
            }
        });

        $('[name=start_date]').on('apply.daterangepicker', function(event, picker) {
            // Format date as MM/DD/YYYY to match backend expectation (m/d/Y)
            $(this).val(picker.startDate.format('MM/DD/YYYY'));
            getAvailableRoom(false, true);
        });

        // Duration months change handler
        $('[name=duration_months]').on('change', function() {
            getAvailableRoom(false, true);
        });

        function getAvailableRoom(isHourly = false, isMonthly = false) {
            let roomType = $('[name=room_type]').val();
            let searchDate, checkIn, checkOut;

            if (isMonthly) {
                let startDate = $('[name=start_date]').val();
                let durationMonths = $('[name=duration_months]').val();
                
                if (!startDate || !durationMonths || !roomType) {
                    $('.availableRoomText').html('');
                    return false;
                }
                
                checkIn = startDate;
                // Calculate end date based on duration
                // Parse the date correctly and format as MM/DD/YYYY
                let endDate = moment(startDate, 'MM/DD/YYYY').add(durationMonths, 'months');
                checkOut = endDate.format('MM/DD/YYYY');
            } else {
                searchDate = isHourly ? $('[name=time]').val() : $('[name=date]').val();
                
                if (searchDate.split(" - ").length < 2 || !roomType) {
                    $('.availableRoomText').html('');
                    return false;
                }
                
                checkIn = searchDate.split(" - ")[0];
                checkOut = searchDate.split(" - ")[1];
            }

            let data = {
                room_type: roomType,
                get_available: true
            };

            if (isHourly) {
                data.checkin_time = checkIn;
                data.checkout_time = checkOut;
            } else if (isMonthly) {
                data.checkin_date = checkIn;
                data.checkout_date = checkOut;
                data.duration_months = $('[name=duration_months]').val();
                data.booking_type = 'monthly';
            } else {
                data.checkin_date = checkIn;
                data.checkout_date = checkOut;
            }

            $.ajax({
                type: "GET",
                url: "{{ route('owner.room.available') }}",
                data: data,
                success: function(response) {
                    if (response.status) {
                        $('.availableRoomText').html(`@lang('Available Rooms'): ${response.available_rooms}`);
                    }
                }
            });
        }

        $('.formRoomSearch').on('submit', function(e) {
            e.preventDefault();
            
            let bookingType = $('#bookingType').val();
            let startDate, durationMonths, searchDate;
            
            console.log('Booking type:', bookingType);
            
            if (bookingType === 'monthly') {
                startDate = $(this).find('[name=start_date]').val();
                durationMonths = $(this).find('[name=duration_months]').val();
                
                console.log('Monthly booking - Start date:', startDate, 'Duration:', durationMonths);
                
                if (!startDate || !durationMonths) {
                    notify('error', `@lang('Start date and duration should be given for monthly booking.')`);
                    return false;
                }
            } else {
                searchDate = $(this).find('[name=date]').val() || $(this).find('[name=time]').val();
                console.log('Daily/Hourly booking - Search date:', searchDate);
                
                if (searchDate.split(" - ").length < 2) {
                    notify('error', `@lang('Check-In and check-out date or time should be given for booking.')`);
                    return false;
                }
            }

            // Create form data object with correct field names based on booking type
            let formData = new FormData();
            formData.append('room_type', $(this).find('[name=room_type]').val());
            formData.append('rooms', $(this).find('[name=rooms]').val());
            formData.append('is_reset', $(this).find('[name=is_reset]').val());
            formData.append('booking_type', bookingType);
            
            if (bookingType === 'monthly') {
                formData.append('monthly_start_date', startDate);
                formData.append('duration_months', durationMonths);
            } else if (bookingType === 'hourly') {
                formData.append('time', searchDate);
            } else {
                formData.append('date', searchDate);
            }
            
            let url = $(this).attr('action');
            
            console.log('Form data prepared for booking type:', bookingType);
            console.log('URL:', url);

            // Convert FormData to regular object for GET request
            let requestData = {};
            for (let [key, value] of formData.entries()) {
                requestData[key] = value;
            }
            
            $.ajax({
                type: "GET",
                url: url,
                data: requestData,
                beforeSend: function() {
                    console.log('Sending AJAX request...');
                    $('.search').prop('disabled', true).html('<i class="las la-spinner la-spin"></i> @lang("Searching...")');
                },
                success: function(response) {
                    console.log('AJAX response received:', response);
                    
                    if (response.status) {
                        $('.bookingInfo').append(response.html);
                        $('[name=room_type]').val('');
                        $('[name=rooms]').val('');
                        $('.booking-wrapper').removeClass('d-none');
                        $('.availableRoomText').html("");
                        $('#bookingForm').find('[name=checkin_date]').val(response.check_in);
                        $('#bookingForm').find('[name=checkout_date]').val(response.check_out);
                        
                        // Add booking type and duration to form if monthly
                        if (bookingType === 'monthly') {
                            $('#bookingForm').find('[name=booking_type]').remove();
                            $('#bookingForm').find('[name=duration_months]').remove();
                            $('#bookingForm').append(`<input type="hidden" name="booking_type" value="monthly">`);
                            $('#bookingForm').append(`<input type="hidden" name="duration_months" value="${durationMonths}">`);
                        }
                        
                        // Show the order list when rooms are found
                        $('.order-list').removeClass('d-none');
                        
                        // Initialize room selection for dynamically loaded content
                        setTimeout(function() {
                            initializeRoomSelection();
                            updateOrderList();
                        }, 100);
                        
                        notify('success', '@lang("Rooms found successfully!")');
                    } else {
                        console.error('Search failed:', response.error);
                        notify('error', response.error);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Room search AJAX error:', {
                        status: status,
                        error: error,
                        responseText: xhr.responseText,
                        statusCode: xhr.status
                    });
                    notify('error', 'Failed to search rooms. Please check console for details.');
                },
                complete: function() {
                    $('.search').prop('disabled', false).html('<i class="la la-search"></i>@lang("Search")');
                }
            });
        });

        // ID Proof File preview functionality
          $('[name="id_proof_front"], [name="id_proof_back"]').on('change', function() {
              const file = this.files[0];
              const target = $(this).attr('name').includes('front') ? 'front' : 'back';
              const previewContainer = $(`#${target}-preview`);

              if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewContainer.html(`
                        <div class="image-preview">
                            <img src="${e.target.result}" class="img-thumbnail" style="max-width: 200px; max-height: 150px;">
                            <button type="button" class="btn btn-sm btn-danger mt-1 remove-image" data-target="${target}">
                                <i class="las la-times"></i> @lang('Remove')
                            </button>
                        </div>
                    `);
                };
                reader.readAsDataURL(file);
            } else {
                previewContainer.empty();
            }
        });

        // Remove image functionality
        $(document).on('click', '.remove-image', function() {
            const target = $(this).data('target');
            $(`[name="id_proof_${target}"]`).val('');
            $(`#${target}-preview`).empty();
        });

        // Real network printer detection implementation
        async function detectNetworkPrinters() {
            console.log('Detecting network printers...');
            
            try {
                // Use Web Print API if available
                if ('navigator' in window && 'printing' in navigator) {
                    const printers = await navigator.printing.getPrinters();
                    return printers.map(printer => ({
                        name: printer.name,
                        id: printer.id,
                        status: printer.status
                    }));
                }
                
                // Fallback to server-side printer detection
                const response = await fetch('{{ route("owner.printer.detect") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                
                if (response.ok) {
                    const data = await response.json();
                    return data.printers || [];
                }
                
                throw new Error('Failed to detect printers');
                
            } catch (error) {
                console.error('Printer detection failed:', error);
                
                // Return system default printers as fallback
                return [
                    { name: 'Default System Printer', id: 'default', status: 'available' },
                    { name: 'Microsoft Print to PDF', id: 'pdf', status: 'available' }
                ];
            }
        }


        $('.select2-basic').select2({
            dropdownParent: $('.select2-parent')
        });
        $('.select2-basic').on('change', function(){
            const opt = $(this).find('option:selected');
            const email = opt.data('email') || '';
            const name = opt.text() || '';
            const mobile = opt.data('mobile') || '';
            if (email) {
                $('[name=email]').val(email);
            }
            if (name) {
                $('[name=name]').val(name);
            }
            if (mobile) {
                $('[name=mobile]').val(mobile);
            }
        });

        $(document).on('click', '.removeRoomTypeBtn', function() {
            let roomType = $(this).data('room_type_id');
            $(this).parents('.parentDiv').remove();
            $(document).find(`.order-list-type-${roomType}`).remove();

            $.ajax({
                type: "post",
                url: "{{ route('owner.room.session.data.update') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    room_type: roomType
                },
                success: function(response) {
                    updateOrderList();
                }
            });
        });

        $(document).on('submit', '.resetRoomForm', function(e) {
            e.preventDefault();
            var parent = $(this).parents('.parentDiv');
            var resetRoomTypeId = $(this).find('[name=reset_room_type_id]').val();
            var resetNumberOfRooms = $(this).find('[name=reset_number_of_rooms]').val();
            var searchDate = $('[name=date]').val();

            if (resetNumberOfRooms <= 0) {
                notify('error', "@lang('Number of rooms can\'t less than or equal to zero')");
                return false;
            }

            $.ajax({
                type: "GET",
                url: "{{ route('owner.room.search') }}",
                data: {
                    date: searchDate,
                    room_type: resetRoomTypeId,
                    rooms: resetNumberOfRooms,
                    is_reset: 1
                },
                success: function(response) {
                    if (response.status) {
                        parent.replaceWith(response.html);
                        updateOrderList();
                    } else {
                        notify('error', response.error);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Reset room search error:', error);
                    notify('error', 'Failed to reset room search. Please try again.');
                },
                contentType: false
            });
        });

        // Quick Mode Toggle
        function toggleQuickMode(isQuick) {
            if (isQuick) {
                $('.full-mode-field').addClass('d-none');
                // Make hidden fields not required
                $('.full-mode-field input, .full-mode-field select').prop('required', false);
                $('.quick-mode-label').removeClass('d-none');
                $('.full-mode-label').addClass('d-none');
                // Change button text maybe?
            } else {
                $('.full-mode-field').removeClass('d-none');
                // Restore required attributes
                $('.full-mode-field input, .full-mode-field select').each(function() {
                    if ($(this).data('original-required') === true) {
                        $(this).prop('required', true);
                    }
                });
                $('.quick-mode-label').addClass('d-none');
                $('.full-mode-label').removeClass('d-none');
            }
        }

        // Store original required state
        $(document).ready(function() {
            $('.full-mode-field input, .full-mode-field select').each(function() {
                $(this).data('original-required', $(this).prop('required'));
            });

            // Initial toggle based on checkbox
            toggleQuickMode($('#quickModeToggle').is(':checked'));

            $('#quickModeToggle').on('change', function() {
                toggleQuickMode($(this).is(':checked'));
            });

            // Auto-trigger room search in quick mode when all required fields are filled
            setupAutoSearch();
        });

        // Auto-search functionality for quick mode
        function setupAutoSearch() {
            let searchDebounceTimer;
            
            // Function to check if all required search fields are filled
            function areSearchFieldsFilled() {
                const bookingType = $('#bookingType').val();
                const roomType = $('[name="room_type"]').val();
                const rooms = $('[name="rooms"]').val();
                
                // Check basic required fields
                if (!roomType || !rooms) {
                    return false;
                }
                
                // Check date/time fields based on booking type
                if (bookingType === 'monthly') {
                    const startDate = $('[name="start_date"]').val();
                    const durationMonths = $('[name="duration_months"]').val();
                    return !!(startDate && durationMonths);
                } else if (bookingType === 'hourly') {
                    const time = $('[name="time"]').val();
                    return !!(time && time.includes(' - '));
                } else {
                    const date = $('[name="date"]').val();
                    return !!(date && date.includes(' - '));
                }
            }
            
            // Function to trigger search
            function triggerAutoSearch() {
                // Only trigger in quick mode
                if (!$('#quickModeToggle').is(':checked')) {
                    return;
                }
                
                // Check if all required fields are filled
                if (areSearchFieldsFilled()) {
                    console.log('Auto-triggering room search in quick mode...');
                    
                    // Check if search is already in progress
                    if ($('.search').prop('disabled')) {
                        console.log('Search already in progress, skipping auto-trigger');
                        return;
                    }
                    
                    // Check if rooms are already displayed
                    if ($('.booking-wrapper').hasClass('d-none')) {
                        // Trigger the search form submission
                        $('.formRoomSearch').trigger('submit');
                    }
                }
            }
            
            // Debounced search trigger
            function debouncedSearch() {
                clearTimeout(searchDebounceTimer);
                searchDebounceTimer = setTimeout(triggerAutoSearch, 500);
            }
            
            // Listen to changes on search form fields
            $('#bookingType, [name="room_type"], [name="rooms"], [name="date"], [name="time"], [name="start_date"], [name="duration_months"]').on('change input', function() {
                // Only auto-search in quick mode
                if ($('#quickModeToggle').is(':checked')) {
                    debouncedSearch();
                }
            });
            
            // Also trigger when quick mode is enabled with filled fields
            $('#quickModeToggle').on('change', function() {
                if ($(this).is(':checked')) {
                    setTimeout(triggerAutoSearch, 100);
                }
            });
        }
        
        // Quick Banquet Booking functionality
        $(document).ready(function() {
            // Initialize datepicker for banquet event date
            $('[name="event_date"]').datepicker({
                language: 'en',
                autoClose: true,
                dateFormat: 'mm/dd/yyyy',
                minDate: new Date()
            });
            
            // Handle banquet booking submission
            $('#submitBanquetBooking').on('click', function(e) {
                e.preventDefault();
                
                const form = $('#quickBanquetForm');
                const submitBtn = $(this);
                const originalText = submitBtn.html();
                
                // Basic validation
                let isValid = true;
                form.find('[required]').each(function() {
                    if (!$(this).val().trim()) {
                        isValid = false;
                        $(this).addClass('is-invalid');
                    } else {
                        $(this).removeClass('is-invalid');
                    }
                });
                
                if (!isValid) {
                    notify('error', '@lang("Please fill in all required fields")');
                    return;
                }
                
                // Show loading state
                submitBtn.prop('disabled', true).html('<i class="las la-spinner la-spin"></i> @lang("Processing...")');
                
                // Actual implementation would be:
                
                $.ajax({
                    url: '{{ route("owner.features.banquet.quick.book") }}',
                    type: 'POST',
                    data: form.serialize(),
                    success: function(response) {
                        if (response.status) {
                            notify('success', response.message);
                            $('#quickBanquetModal').modal('hide');
                            form[0].reset();
                        } else {
                            notify('error', response.message || '@lang("Failed to submit banquet booking")');
                        }
                    },
                    error: function(xhr) {
                        notify('error', '@lang("An error occurred. Please try again.")');
                    },
                    complete: function() {
                        submitBtn.prop('disabled', false).html(originalText);
                    }
                });
                
            });
            
            // Clear validation errors when modal is hidden
            $('#quickBanquetModal').on('hidden.bs.modal', function() {
                $('#quickBanquetForm').find('.is-invalid').removeClass('is-invalid');
            });
            
            // Auto-focus first field when modal opens
            $('#quickBanquetModal').on('shown.bs.modal', function() {
                $(this).find('[name="event_name"]').focus();
            });
        });
    </script>
    <script src="{{ asset('assets/owner/js/booking.js') }}?v={{ time() }}"></script>
@endpush
