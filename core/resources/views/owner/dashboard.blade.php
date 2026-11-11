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

    @include('owner.partials.onboarding_modal')

    <div class="row gy-4">
        <div class="col-12">
            @php
                $modeLabels = [
                    'hotel' => ['singular' => 'Hotel', 'plural' => 'Hotels'],
                    'restaurant' => ['singular' => 'Restaurant', 'plural' => 'Restaurants'],
                    'bar' => ['singular' => 'Bar', 'plural' => 'Bars'],
                    'banquet' => ['singular' => 'Banquet', 'plural' => 'Banquets'],
                    'resort' => ['singular' => 'Resort', 'plural' => 'Resorts'],
                ];
                $currentLabel = $modeLabels[$activeMode ?? 'hotel'] ?? ['singular' => 'Hotel', 'plural' => 'Hotels'];
            @endphp
            <div class="d-flex justify-content-end mb-2 gap-2">
                <a href="{{ route('owner.dashboard') }}" style="padding: 6px 16px; border-radius: 20px; font-weight: 500; font-size: 0.85rem; text-decoration: none; border: 1.5px solid var(--base-color); {{ empty($aggregate) ? 'background-color: var(--base-color); color: #ffffff;' : 'background-color: #ffffff; color: var(--base-color);' }}">
                    Active <span class="d-none d-sm-inline" style="color: inherit !important;">{{ $currentLabel['singular'] }}</span>
                </a>
                <a href="{{ route('owner.dashboard', ['aggregate' => 1]) }}" style="padding: 6px 16px; border-radius: 20px; font-weight: 500; font-size: 0.85rem; text-decoration: none; border: 1.5px solid var(--base-color); {{ !empty($aggregate) ? 'background-color: var(--base-color); color: #ffffff;' : 'background-color: #ffffff; color: var(--base-color);' }}">
                    All <span class="d-none d-sm-inline" style="color: inherit !important;">{{ $currentLabel['plural'] }}</span>
                </a>
            </div>
        </div>
        
            @if(view()->exists('owner.dashboards.' . $activeMode))
        @include('owner.dashboards.' . $activeMode)
    @else
        @include('owner.dashboards.hotel')
    @endif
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

        });
    </script>
@endpush
