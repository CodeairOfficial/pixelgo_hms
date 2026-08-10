@extends('admin.layouts.app')
@section('panel')

    <div class="row gy-4 mb-4">
        <div class="col-12">
            <div class="row gy-4">
                <div class="col-xxl-3 col-sm-6">
                    <x-widget bg="primary" icon="las la-chart-bar" style="3" title="Total Lifetime Revenue" value="{{ showAmount($analytics['total_revenue']) }} {{ gs('cur_text') }}" />
                </div>
                <div class="col-xxl-3 col-sm-6">
                    <x-widget bg="success" icon="las la-calendar-check" style="3" title="This Month's Revenue" value="{{ showAmount($analytics['this_month_revenue']) }} {{ gs('cur_text') }}" />
                </div>
                <div class="col-xxl-3 col-sm-6">
                    <x-widget bg="info" icon="las la-exchange-alt" style="3" title="Total Transactions" value="{{ $totalTransaction }}" />
                </div>
                <div class="col-xxl-3 col-sm-6">
                    <x-widget bg="warning" icon="las la-wallet" style="3" title="Vendor Balance" value="{{ showAmount($owner->balance) }} {{ gs('cur_text') }}" />
                </div>
            </div>
            
            <div class="row gy-4 mt-1">
                @if(in_array('restaurant', $owner->business_modes ?? []))
                <div class="col-xxl-3 col-sm-6">
                    <div class="widget-two box--shadow2 b-radius--5 bg--white">
                        <i class="las la-utensils overlay-icon text--primary"></i>
                        <div class="widget-two__icon b-radius--5 bg--primary">
                            <i class="las la-utensils"></i>
                        </div>
                        <div class="widget-two__content">
                            <h3 class="text-white mb-2">{{ $analytics['total_restaurant_orders'] }}</h3>
                            <p class="text-white">@lang('Restaurant Orders')</p>
                            <small class="text-white">Rev: {{ showAmount($analytics['total_restaurant_revenue']) }} {{ gs('cur_text') }}</small>
                        </div>
                    </div>
                </div>
                @endif
                
                @if(in_array('bar', $owner->business_modes ?? []))
                <div class="col-xxl-3 col-sm-6">
                    <div class="widget-two box--shadow2 b-radius--5 bg--dark">
                        <i class="las la-glass-martini overlay-icon text--dark"></i>
                        <div class="widget-two__icon b-radius--5 bg--dark">
                            <i class="las la-glass-martini"></i>
                        </div>
                        <div class="widget-two__content">
                            <h3 class="text-white mb-2">{{ $analytics['total_bar_orders'] }}</h3>
                            <p class="text-white">@lang('Bar Orders')</p>
                            <small class="text-white">Rev: {{ showAmount($analytics['total_bar_revenue']) }} {{ gs('cur_text') }}</small>
                        </div>
                    </div>
                </div>
                @endif
                
                @if(in_array('banquet', $owner->business_modes ?? []))
                <div class="col-xxl-3 col-sm-6">
                    <div class="widget-two box--shadow2 b-radius--5 bg--19">
                        <i class="las la-glass-cheers overlay-icon text--19"></i>
                        <div class="widget-two__icon b-radius--5 bg--19">
                            <i class="las la-glass-cheers"></i>
                        </div>
                        <div class="widget-two__content">
                            <h3 class="text-white mb-2">{{ $analytics['total_event_bookings'] }}</h3>
                            <p class="text-white">@lang('Banquet Events')</p>
                            <small class="text-white">Rev: {{ showAmount($analytics['total_event_revenue']) }} {{ gs('cur_text') }}</small>
                        </div>
                    </div>
                </div>
                @endif
                
                @if(in_array('resort', $owner->business_modes ?? []))
                <div class="col-xxl-3 col-sm-6">
                    <div class="widget-two box--shadow2 b-radius--5 bg--12">
                        <i class="las la-umbrella-beach overlay-icon text--12"></i>
                        <div class="widget-two__icon b-radius--5 bg--12">
                            <i class="las la-umbrella-beach"></i>
                        </div>
                        <div class="widget-two__content">
                            <h3 class="text-white mb-2">{{ $analytics['total_resort_bookings'] }}</h3>
                            <p class="text-white">@lang('Resort Bookings')</p>
                            <small class="text-white">Rev: {{ showAmount($analytics['total_resort_revenue']) }} {{ gs('cur_text') }}</small>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="row mb-none-30">
        <div class="col-xl-12 mb-30">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">@lang('Revenue Growth (Last 12 Months)')</h5>
                    <div id="apex-bar-chart"></div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('breadcrumb-plugins')
    <x-back route="{{ route('admin.owners.detail', $owner->id) }}" />
@endpush

@push('script')
    <script src="{{ asset('assets/admin/js/vendor/apexcharts.min.js') }}"></script>
    <script>
        (function($) {
            "use strict";

            var options = {
                chart: {
                    type: 'bar',
                    height: 400,
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '50%',
                        endingShape: 'rounded'
                    },
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                series: [{
                    name: 'Revenue',
                    data: @json($monthlyRevenue)
                }],
                xaxis: {
                    categories: @json($months),
                },
                yaxis: {
                    title: {
                        text: "{{ gs('cur_text') }}"
                    }
                },
                fill: {
                    opacity: 1
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return val + " " + "{{ gs('cur_text') }}"
                        }
                    }
                }
            };

            var chart = new ApexCharts(document.querySelector("#apex-bar-chart"), options);
            chart.render();

        })(jQuery);
    </script>
@endpush