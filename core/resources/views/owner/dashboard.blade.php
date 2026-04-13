@extends('owner.layouts.app')

@section('panel')
    @if (authOwner()->parent_id == 0 && (authOwner()->expire_at == null || authOwner()->expire_at < now()->format('Y-m-d')))
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card bl--5-danger">
                    <div class="card-body">
                        <p class="fw-bold text--danger">@lang('Bill Payment Alert')</p>
                        <p>@lang('You won\'t be able to use the system without making your monthly bill payment. You can make your monthly bill payment') <a href="{{ route('owner.deposit.index') }}">@lang('here')...</a></p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if (authOwner()->parent_id == 0 && authOwner()->auto_payment == 0 && authOwner()->expire_at && authOwner()->expire_at < now()->addDays(3))
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card bl--5-warning">
                    <div class="card-body">
                        <p class="fw-bold text--warning">@lang('Auto-Payment Failed')</p>
                        <p>@lang('Your automatic subscription renewal failed. Please renew your subscription manually to continue using the system.') <a href="{{ route('owner.deposit.index') }}">@lang('Renew Now')...</a></p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Onboarding Welcome Modal for New Users -->
    <div class="modal fade" id="onboardingModal" tabindex="-1" aria-labelledby="onboardingModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-light">
                    <h5 class="modal-title text-light" id="onboardingModalLabel">
                        <i class="las la-star"></i> Welcome to Your Hotel Management System!
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <i class="las la-hotel text-primary" style="font-size: 4rem;"></i>
                        <h4 class="mt-3">Get Started with Your Hotel Management</h4>
                        <p class="text-muted">We're excited to help you manage your hotel efficiently. Let's get you started!</p>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card border-primary h-100">
                                <div class="card-body text-center">
                                    <i class="las la-book-open text-primary" style="font-size: 2.5rem;"></i>
                                    <h6 class="mt-2">Complete Documentation</h6>
                                    <p class="text-muted small">Learn how to use every feature of your hotel management system</p>
                                    <a href="{{ route('owner.documentation') }}" class="btn btn-primary btn-sm">
                                        <i class="las la-external-link-alt"></i> Read Documentation
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-success h-100">
                                <div class="card-body text-center">
                                    <i class="las la-cogs text-success" style="font-size: 2.5rem;"></i>
                                    <h6 class="mt-2">Quick Setup</h6>
                                    <p class="text-muted small">Set up your hotel details, rooms, and payment systems</p>
                                    <a href="{{ route('owner.hotel.setting.index') }}" class="btn btn-success btn-sm">
                                        <i class="las la-cog"></i> Start Setup
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <h6><i class="las la-lightbulb text-warning"></i> Quick Tips:</h6>
                        <ul class="list-unstyled">
                            <li><i class="las la-check-circle text-success"></i> Start by configuring your hotel settings and room types</li>
                            <li><i class="las la-check-circle text-success"></i> Set up your payment systems for seamless transactions</li>
                            <li><i class="las la-check-circle text-success"></i> Add your staff members and assign appropriate roles</li>
                            <li><i class="las la-check-circle text-success"></i> Explore the documentation for detailed feature explanations</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="doNotShowAgainBtn" data-bs-dismiss="modal">
                        <i class="las la-eye-slash"></i> Do Not Show Again
                    </button>
                    <a href="{{ route('owner.documentation') }}" class="btn btn-primary">
                        <i class="las la-book-open"></i> View Full Guide
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row gy-4">
        <div class="col-12">
            <div class="d-flex justify-content-end mb-2">
                <div class="btn-group" role="group">
                    <a href="{{ route('owner.dashboard') }}" class="btn btn-sm {{ empty($aggregate) ? 'btn--primary' : 'btn--dark' }}">Active Hotel</a>
                    <a href="{{ route('owner.dashboard', ['aggregate' => 1]) }}" class="btn btn-sm {{ !empty($aggregate) ? 'btn--primary' : 'btn--dark' }}">All Hotels</a>
                </div>
            </div>
        </div>
        
        @if($activeMode === 'hotel')
        <div class="col-xxl-3 col-sm-6">
            <x-widget color="danger" icon="la la-sign-out transform-rotate-180" overlay_icon="0" cover_cursor="1" link="owner.delayed.booking.checkout" style="2" title="Delayed Checkout" value="{{ $widget['delayed_checkout'] ?? 0 }}" />
        </div>

        <div class="col-xxl-3 col-sm-6">
            <x-widget color="warning" icon="la la-sign-in" link="owner.pending.booking.checkin" style="2" overlay_icon="0" cover_cursor="1" title="Pending Check-In" value="{{ $widget['pending_checkin'] ?? 0 }}" />
        </div>

        <div class="col-xxl-3 col-sm-6">
            <x-widget color="info" icon="la la-sign-in" link="owner.upcoming.booking.checkin" style="2" overlay_icon="0" cover_cursor="1" title="Upcoming Check-In" value="{{ $widget['upcoming_checkin'] ?? 0 }}" />
        </div>

        <div class="col-xxl-3 col-sm-6">
            <x-widget color="info" icon="la la-sign-out transform-rotate-180" link="owner.upcoming.booking.checkout" style="2" overlay_icon="0" cover_cursor="1" title="Upcoming Checkout" value="{{ $widget['upcoming_checkout'] ?? 0 }}" />
        </div>

        <div class="col-xxl-3 col-sm-6">
            <x-widget color="dark" icon="la la-check-circle" icon_style="false" link="owner.booking.todays.booked" style="2" overlay_icon="0" cover_cursor="1" title="Today's Booked Rooms" value="{{ $widget['today_booked'] ?? 0 }}" />
        </div>

        <div class="col-xxl-3 col-sm-6">
            <x-widget color="info" icon="la la-hospital-alt" icon_style="false" link="owner.booking.todays.booked" query_string="type=not_booked" style="2" overlay_icon="0" cover_cursor="1" title="Today's Available Rooms" value="{{ $widget['today_available'] ?? 0 }}" />
        </div>

        <div class="col-xxl-3 col-sm-6">
            <x-widget color="success" icon="la la-clipboard-check" icon_style="false" link="owner.booking.active" style="2" overlay_icon="0" cover_cursor="1" title="Active Booking" value="{{ $widget['active'] ?? 0 }}" />
        </div>

        <div class="col-xxl-3 col-sm-6">
            <x-widget color="primary" icon="la la-city" icon_style="false" link="owner.booking.all" style="2" overlay_icon="0" cover_cursor="1" title="Total Bookings" value="{{ $widget['total'] ?? 0 }}" />
        </div>
        
        <div class="row mb-none-30 mt-30">
            <div class="col-xl-6 mb-30">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between">
                            <div class="d-flex justify-content-start align-items-center gap-1">
                                <h5 class="card-title mb-0">@lang('Booking Report')</h5> <span class="text--small fw-bold">(@lang('Excluding Tax'))</span>
                            </div>

                            <div id="bookingDatePicker" class="border p-1 cursor-pointer rounded">
                                <i class="la la-calendar"></i>&nbsp;
                                <span></span> <i class="la la-caret-down"></i>
                            </div>
                        </div>
                        <div id="bookingReportArea"></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 mb-30">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between">
                            <h5 class="card-title">@lang('Payment Report')</h5>

                            <div id="paymentDatePicker" class="border p-1 cursor-pointer rounded">
                                <i class="la la-calendar"></i>&nbsp;
                                <span></span> <i class="la la-caret-down"></i>
                            </div>
                        </div>

                        <div id="paymentReportArea"></div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if($activeMode === 'restaurant')
        <div class="col-xxl-3 col-sm-6">
            <x-widget color="warning" icon="la la-utensils" icon_style="false" link="owner.restaurant.order.all" style="2" overlay_icon="0" cover_cursor="1" title="Today's Food Orders" value="{{ $widget['today_restaurant_orders'] ?? 0 }}" />
        </div>
        <div class="col-xxl-3 col-sm-6">
            <x-widget color="success" icon="la la-money-bill" icon_style="false" link="owner.restaurant.order.all" style="2" overlay_icon="0" cover_cursor="1" title="Today's Revenue" value="{{ showAmount($widget['today_restaurant_revenue'] ?? 0) }} {{ gs('cur_text') }}" />
        </div>
        <div class="col-xxl-3 col-sm-6">
            <x-widget color="danger" icon="la la-exclamation-triangle" icon_style="false" link="owner.restaurant.inventory.item.alerts" style="2" overlay_icon="0" cover_cursor="1" title="Low Stock Items" value="{{ $widget['low_stock'] ?? 0 }}" />   
        </div>
        <div class="col-xxl-3 col-sm-6">
            <x-widget color="info" icon="la la-credit-card" icon_style="false" link="owner.restaurant.report.guest.room.payments" style="2" overlay_icon="0" cover_cursor="1" title="Room Charges" value="{{ count($recentRoomPayments ?? []) }}" />
        </div>

        <div class="row mb-none-30 mt-30">
            <div class="col-xl-12 mb-30">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between">
                            <h5 class="card-title">@lang('Recent Guest Room Payments')</h5>
                            <a href="{{ route('owner.restaurant.report.guest.room.payments') }}" class="btn btn--dark btn-sm">@lang('View All')</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table--light style--two">
                                <thead>
                                    <tr>
                                        <th>@lang('Order')</th>
                                        <th>@lang('Amount')</th>
                                        <th>@lang('Date')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentRoomPayments ?? [] as $rp)
                                        <tr>
                                            <td>{{ $rp->order_id }}</td>
                                            <td>{{ showAmount($rp->amount) }}</td>
                                            <td>{{ showDateTime($rp->created_at) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="100%" class="text-muted text-center">@lang('No data')</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if($activeMode === 'bar')
        <div class="col-xxl-3 col-sm-6">
            <x-widget color="dark" icon="la la-glass-martini" icon_style="false" link="owner.features.bar.orders.index" style="2" overlay_icon="0" cover_cursor="1" title="Today's Bar Orders" value="{{ $widget['today_bar_orders'] ?? 0 }}" />
        </div>
        <div class="col-xxl-3 col-sm-6">
            <x-widget color="success" icon="la la-money-bill" icon_style="false" link="owner.features.bar.orders.index" style="2" overlay_icon="0" cover_cursor="1" title="Today's Revenue" value="{{ showAmount($widget['today_bar_revenue'] ?? 0) }} {{ gs('cur_text') }}" />
        </div>
        <div class="col-xxl-3 col-sm-6">
            <x-widget color="danger" icon="la la-exclamation-triangle" icon_style="false" link="owner.features.bar.inventory.index" style="2" overlay_icon="0" cover_cursor="1" title="Low Stock Liquor" value="{{ $widget['low_stock_liquor'] ?? 0 }}" />   
        </div>
        @endif

        @if($activeMode === 'banquet')
        <div class="col-xxl-4 col-sm-6">
            <x-widget color="primary" icon="la la-calendar-check" icon_style="false" link="owner.features.events.bookings.index" style="2" overlay_icon="0" cover_cursor="1" title="Upcoming Events" value="{{ $widget['upcoming_events'] ?? 0 }}" />
        </div>
        <div class="col-xxl-4 col-sm-6">
            <x-widget color="warning" icon="la la-glass-cheers" icon_style="false" link="owner.features.events.bookings.index" style="2" overlay_icon="0" cover_cursor="1" title="Today's Events" value="{{ $widget['today_events'] ?? 0 }}" />
        </div>
        <div class="col-xxl-4 col-sm-6">
            <x-widget color="success" icon="la la-money-bill" icon_style="false" link="owner.features.events.bookings.index" style="2" overlay_icon="0" cover_cursor="1" title="Total Event Revenue" value="{{ showAmount($widget['total_event_revenue'] ?? 0) }} {{ gs('cur_text') }}" />
        </div>
        @endif

        @if($activeMode === 'resort')
        <div class="col-xxl-4 col-sm-6">
            <x-widget color="info" icon="la la-umbrella-beach" icon_style="false" link="owner.features.resort.bookings.index" style="2" overlay_icon="0" cover_cursor="1" title="Active Packages" value="{{ $widget['active_resort_bookings'] ?? 0 }}" />
        </div>
        <div class="col-xxl-4 col-sm-6">
            <x-widget color="warning" icon="la la-users" icon_style="false" link="owner.features.resort.bookings.index" style="2" overlay_icon="0" cover_cursor="1" title="Today's Guests" value="{{ $widget['today_resort_guests'] ?? 0 }}" />
        </div>
        <div class="col-xxl-4 col-sm-6">
            <x-widget color="success" icon="la la-money-bill" icon_style="false" link="owner.features.resort.bookings.index" style="2" overlay_icon="0" cover_cursor="1" title="Total Resort Revenue" value="{{ showAmount($widget['total_resort_revenue'] ?? 0) }} {{ gs('cur_text') }}" />
        </div>
        @endif

    </div>
@endsection

@push('script-lib')
    <script src="{{ asset('assets/global/js/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/global/js/chart.js.2.8.0.js') }}"></script>
    <script src="{{ asset('assets/global/js/moment.min.js') }}"></script>
    <script src="{{ asset('assets/global/js/daterangepicker.min.js') }}"></script>
    <script src="{{ asset('assets/global/js/charts.js') }}"></script>
@endpush

@push('style-lib')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/global/css/daterangepicker.css') }}">
@endpush

@push('script')
    <script>
        "use strict";
        const start = moment().subtract(14, 'days');
        const end = moment();

        const dateRangeOptions = {
            startDate: start,
            endDate: end,
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 15 Days': [moment().subtract(14, 'days'), moment()],
                'Last 30 Days': [moment().subtract(30, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                'Last 6 Months': [moment().subtract(6, 'months').startOf('month'), moment().endOf('month')],
                'This Year': [moment().startOf('year'), moment().endOf('year')],
            },
            maxDate: moment()
        }

        const changeDatePickerText = (element, startDate, endDate) => {
            $(element).html(startDate.format('MMMM D, YYYY') + ' - ' + endDate.format('MMMM D, YYYY'));
        }

        let bookingReport = barChart(
            document.querySelector("#bookingReportArea"),
            @json(__(gs('cur_text'))),
            [{
                name: 'Payment',
                data: []
            }],
            [],
        );

        let paymentReport = lineChart(
            document.querySelector("#paymentReportArea"),
            [{
                    name: "Plus Transactions",
                    data: []
                },
                {
                    name: "Minus Transactions",
                    data: []
                }
            ],
            []
        );


        const bookingReportChart = (startDate, endDate) => {

            const data = {
                start_date: startDate.format('YYYY-MM-DD'),
                end_date: endDate.format('YYYY-MM-DD'),
                all_hotels: {{ !empty($aggregate) ? 1 : 0 }}
            }

            const url = @json(route('owner.chart.booking'));

            $.get(url, data,
                function(data, status) {
                    if (status == 'success') {
                        bookingReport.updateSeries(data.data);
                        bookingReport.updateOptions({
                            xaxis: {
                                categories: data.created_on,
                            }
                        });
                    }
                }
            );
        }

        const paymentReportChart = (startDate, endDate) => {

            const data = {
                start_date: startDate.format('YYYY-MM-DD'),
                end_date: endDate.format('YYYY-MM-DD'),
                all_hotels: {{ !empty($aggregate) ? 1 : 0 }}
            }

            const url = @json(route('owner.chart.payment'));


            $.get(url, data,
                function(data, status) {
                    if (status == 'success') {


                        paymentReport.updateSeries(data.data);
                        paymentReport.updateOptions({
                            xaxis: {
                                categories: data.created_on,
                            }
                        });
                    }
                }
            );
        }



        $('#bookingDatePicker').daterangepicker(dateRangeOptions, (start, end) => changeDatePickerText('#bookingDatePicker span', start, end));
        $('#paymentDatePicker').daterangepicker(dateRangeOptions, (start, end) => changeDatePickerText('#paymentDatePicker span', start, end));

        changeDatePickerText('#bookingDatePicker span', start, end);
        changeDatePickerText('#paymentDatePicker span', start, end);

        bookingReportChart(start, end);
        paymentReportChart(start, end);

        $('#bookingDatePicker').on('apply.daterangepicker', (event, picker) => bookingReportChart(picker.startDate, picker.endDate));
        $('#paymentDatePicker').on('apply.daterangepicker', (event, picker) => paymentReportChart(picker.startDate, picker.endDate));

        // Onboarding System
        $(document).ready(function() {
            // Check if user has seen onboarding before
            const hasSeenOnboarding = localStorage.getItem('hotel_owner_onboarding_seen');
            const ownerId = @json(authOwner()->id);
            const ownerOnboardingKey = 'hotel_owner_onboarding_seen_' + ownerId;
            
            // Show onboarding modal if user hasn't seen it before
            if (!localStorage.getItem(ownerOnboardingKey)) {
                setTimeout(function() {
                    $('#onboardingModal').modal('show');
                }, 1000); // Show after 1 second delay
            }
            
            // Handle "Do not show again" button
            $('#doNotShowAgainBtn').on('click', function() {
                localStorage.setItem(ownerOnboardingKey, 'true');
            });
            
            // Remove the automatic marking when modal is closed
            // Only mark as seen when "Do not show again" is clicked
            
            // Add a "Show Welcome Guide" button to the page for returning users
            if (localStorage.getItem(ownerOnboardingKey)) {
                const welcomeButton = `
                    <div class="position-fixed" style="bottom: 20px; right: 20px; z-index: 1000;">
                        <button type="button" class="btn btn-primary btn-sm rounded-circle" 
                                data-bs-toggle="modal" data-bs-target="#onboardingModal"
                                title="Show Welcome Guide">
                            <i class="las la-question-circle"></i>
                        </button>
                    </div>
                `;
                $('body').append(welcomeButton);
            }
        });
    </script>
@endpush
