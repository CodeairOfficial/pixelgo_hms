@extends('admin.layouts.app')

@section('panel')
    <div class="row gy-4">
        <div class="col-xxl-3 col-sm-6">
            <x-widget color="primary" icon="las la-users" link="admin.users.all" style="2" overlay_icon="0" cover_cursor="1" title="Total Users" value="{{ $widget['total_users'] }}" />
        </div>

        <div class="col-xxl-3 col-sm-6">
            <x-widget color="primary" icon="las la-user-friends" link="admin.owners.all" style="2" overlay_icon="0" cover_cursor="1" title="Total Hotel" value="{{ $widget['total_owners'] }}" />
        </div>

        <div class="col-xxl-3 col-sm-6">
            <x-widget color="warning" icon="las la-wallet" link="admin.deposit.pending" style="2" overlay_icon="0" cover_cursor="1" title="Pending Payments" value="{{ $widget['payment_pending'] }}" />
        </div>

        <div class="col-xxl-3 col-sm-6">
            <x-widget color="dark" icon="las la-ticket-alt" link="admin.ticket.pending" style="2" overlay_icon="0" cover_cursor="1" title="Pending Tickets" value="{{ $widget['pending_tickets'] }}" />
        </div>
    </div>

    <div class="card border mt-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0"><i class="las la-database"></i> @lang('Demo Data Management')</h6>
            <small class="text-muted">@lang('For testing & client demos')</small>
        </div>
        <div class="card-body">
            <div class="d-flex gap-3 flex-wrap">
                <button class="btn btn--success demoDataBtn" data-action="seed">
                    <i class="las la-play-circle"></i> @lang('Import Demo Data')
                </button>
                <button class="btn btn--danger demoDataBtn" data-action="clean">
                    <i class="las la-trash-alt"></i> @lang('Delete All Demo Data')
                </button>
                <span id="demoStatus" class="align-self-center"></span>
            </div>
            <small class="text-muted mt-2 d-block">
                @lang('Creates 1 demo vendor with 5 business models (hotel, restaurant, bar, banquet, resort), 10 outlets, rooms, full restaurant & bar menus, bookings, events, resort packages, staff, website, and test data. Login:') 
                <code>demo@grandindian.com</code> / <code>password</code>
            </small>
        </div>
    </div>

    <div class="row mb-none-30 mt-30">
        <div class="col-xl-6 mb-30">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between">
                        <h5 class="card-title">@lang('Bill Payment & Withdraw Report')</h5>

                        <div id="dwDatePicker" class="border p-1 cursor-pointer rounded">
                            <i class="la la-calendar"></i>&nbsp;
                            <span></span> <i class="la la-caret-down"></i>
                        </div>
                    </div>
                    <div id="dwChartArea"> </div>
                </div>
            </div>
        </div>
        <div class="col-xl-6 mb-30">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between">
                        <h5 class="card-title">@lang('Transactions Report')</h5>

                        <div id="trxDatePicker" class="border p-1 cursor-pointer rounded">
                            <i class="la la-calendar"></i>&nbsp;
                            <span></span> <i class="la la-caret-down"></i>
                        </div>
                    </div>

                    <div id="transactionChartArea"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row gy-4 mt-0 mb-30">
        <div class="col-xxl-6 col-md-12">
            <h5 class="mb-2">@lang('Top Hotels')</h5>
            <div class="card b-radius--10 h-100">
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table--light style--two table">
                            <thead>
                                <tr>
                                    <th>@lang('Name')</th>
                                    <th>@lang('Vendor')</th>
                                    <th>@lang('Total Booking')</th>
                                    <th>@lang('Location')</th>
                                    <th>@lang('Country')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($topHotels as $hotel)
                                    <tr>
                                        <td>{{ __(strLimit(@$hotel->hotelSetting->name, 15)) }}</td>
                                        <td><a href="{{ route('admin.owners.detail', $hotel->id) }}">{{ __($hotel->fullname) }}</a></td>
                                        <td>{{ $hotel->total_booking }}</td>
                                        <td>{{ __(@$hotel->hotelSetting->city->name) }}</td>
                                        <td>{{ __(@$hotel->hotelSetting->city->country->name) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-6 col-md-12">
            <h5 class="mb-2">@lang('Most Booked Cities')</h5>
            <div class="card b-radius--10 h-100">
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table--light style--two table">
                            <thead>
                                <tr>
                                    <th>@lang('Name')</th>
                                    <th>@lang('Country')</th>
                                    <th>@lang('Total Hotel')</th>
                                    <th>@lang('Total Booking')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($mostBookedCities as $mostBookedCity)
                                    <tr>
                                        <td>{{ __($mostBookedCity->name) }}</td>
                                        <td>{{ __($mostBookedCity->country) }}</td>
                                        <td>{{ $mostBookedCity->total_hotel }}</td>
                                        <td>{{ $mostBookedCity->total_booking }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('admin.partials.cron_modal')
@endsection
@push('breadcrumb-plugins')
    <button class="btn btn-outline--primary btn-sm" data-bs-toggle="modal" data-bs-target="#cronModal">
        <i class="las la-server"></i>@lang('Cron Setup')
    </button>
@endpush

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

        let dwChart = barChart(
            document.querySelector("#dwChartArea"),
            @json(__(gs('cur_text'))),
            [{
                    name: 'Bill Payment',
                    data: []
                },
                {
                    name: 'Withdrawn',
                    data: []
                }
            ],
            [],
        );

        let trxChart = lineChart(
            document.querySelector("#transactionChartArea"),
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


        const depositWithdrawChart = (startDate, endDate) => {

            const data = {
                start_date: startDate.format('YYYY-MM-DD'),
                end_date: endDate.format('YYYY-MM-DD')
            }

            const url = @json(route('admin.chart.deposit.withdraw'));

            $.get(url, data,
                function(data, status) {
                    if (status == 'success') {
                        dwChart.updateSeries(data.data);
                        dwChart.updateOptions({
                            xaxis: {
                                categories: data.created_on,
                            }
                        });
                    }
                }
            );
        }

        const transactionChart = (startDate, endDate) => {

            const data = {
                start_date: startDate.format('YYYY-MM-DD'),
                end_date: endDate.format('YYYY-MM-DD')
            }

            const url = @json(route('admin.chart.transaction'));


            $.get(url, data,
                function(data, status) {
                    if (status == 'success') {


                        trxChart.updateSeries(data.data);
                        trxChart.updateOptions({
                            xaxis: {
                                categories: data.created_on,
                            }
                        });
                    }
                }
            );
        }



        $('#dwDatePicker').daterangepicker(dateRangeOptions, (start, end) => changeDatePickerText('#dwDatePicker span', start, end));
        $('#trxDatePicker').daterangepicker(dateRangeOptions, (start, end) => changeDatePickerText('#trxDatePicker span', start, end));

        changeDatePickerText('#dwDatePicker span', start, end);
        changeDatePickerText('#trxDatePicker span', start, end);

        depositWithdrawChart(start, end);
        transactionChart(start, end);

        $('#dwDatePicker').on('apply.daterangepicker', (event, picker) => depositWithdrawChart(picker.startDate, picker.endDate));
        $('#trxDatePicker').on('apply.daterangepicker', (event, picker) => transactionChart(picker.startDate, picker.endDate));

        // Demo Data Management
        $('.demoDataBtn').on('click', function() {
            const action = $(this).data('action');
            const $btn = $(this);
            const $status = $('#demoStatus');
            const confirmMsg = action === 'clean'
                ? 'Are you sure? This will delete ALL demo data including bookings, rooms, menus, etc.'
                : 'This will seed demo data (hotels, restaurants, bar, banquet, resort, bookings, staff, etc). Continue?';

            if (!confirm(confirmMsg)) return;

            $btn.prop('disabled', true);
            $status.html('<i class="las la-spinner la-spin text--info"></i> ' + (action === 'clean' ? 'Cleaning...' : 'Seeding...'));

            $.post('{{ route('admin.demo.data.handle') }}', {
                _token: '{{ csrf_token() }}',
                action: action
            }, function(res) {
                $status.html('<span class="text--success"><i class="las la-check-circle"></i> ' + res.message + '</span>');
                setTimeout(() => $status.html(''), 5000);
            }).fail(function(xhr) {
                $status.html('<span class="text--danger"><i class="las la-times-circle"></i> ' + (xhr.responseJSON?.message || 'Failed') + '</span>');
            }).always(function() {
                $btn.prop('disabled', false);
            });
        });
    </script>
@endpush
@push('style')
    <style>
        .apexcharts-menu {
            min-width: 120px !important;
        }
    </style>
@endpush
