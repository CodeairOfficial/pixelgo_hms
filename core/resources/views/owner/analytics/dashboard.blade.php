@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-12">
        <div class="card b-radius--10">
            <div class="card-body">
                <h5 class="card-title mb-4">@lang('Analytics Dashboard')</h5>
                
                <!-- Time Range Selector -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-outline--primary time-range-btn active" data-range="today">@lang('Today')</button>
                            <button type="button" class="btn btn-outline--primary time-range-btn" data-range="week">@lang('This Week')</button>
                            <button type="button" class="btn btn-outline--primary time-range-btn" data-range="month">@lang('This Month')</button>
                            <button type="button" class="btn btn-outline--primary time-range-btn" data-range="year">@lang('This Year')</button>
                            <button type="button" class="btn btn-outline--primary time-range-btn" data-range="custom">@lang('Custom')</button>
                        </div>
                        
                        <div class="custom-date-range mt-3" style="display: none;">
                            <div class="row">
                                <div class="col-md-3">
                                    <input type="date" class="form-control" id="startDate" value="{{ date('Y-m-d', strtotime('-7 days')) }}">
                                </div>
                                <div class="col-md-3">
                                    <input type="date" class="form-control" id="endDate" value="{{ date('Y-m-d') }}">
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn--primary" id="applyCustomRange">@lang('Apply')</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Key Metrics -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-lg-4 col-sm-6 mb-4">
                        <div class="widget-two style--two box--shadow2 b-radius--5 bg--white">
                            <div class="widget-two__icon b-radius--5 bg--primary">
                                <i class="las la-calendar-check"></i>
                            </div>
                            <div class="widget-two__content">
                                <h3 id="totalBookings">0</h3>
                                <p>@lang('Total Bookings')</p>
                            </div>
                            <div class="widget-two__arrow">
                                <i class="las la-arrow-up" id="bookingTrend"></i>
                                <span class="percentage" id="bookingPercentage">0%</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-lg-4 col-sm-6 mb-4">
                        <div class="widget-two style--two box--shadow2 b-radius--5 bg--white">
                            <div class="widget-two__icon b-radius--5 bg--success">
                                <i class="las la-money-bill-wave"></i>
                            </div>
                            <div class="widget-two__content">
                                <h3 id="totalRevenue">$0</h3>
                                <p>@lang('Total Revenue')</p>
                            </div>
                            <div class="widget-two__arrow">
                                <i class="las la-arrow-up" id="revenueTrend"></i>
                                <span class="percentage" id="revenuePercentage">0%</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-lg-4 col-sm-6 mb-4">
                        <div class="widget-two style--two box--shadow2 b-radius--5 bg--white">
                            <div class="widget-two__icon b-radius--5 bg--info">
                                <i class="las la-bed"></i>
                            </div>
                            <div class="widget-two__content">
                                <h3 id="occupancyRate">0%</h3>
                                <p>@lang('Occupancy Rate')</p>
                            </div>
                            <div class="widget-two__arrow">
                                <i class="las la-arrow-up" id="occupancyTrend"></i>
                                <span class="percentage" id="occupancyPercentage">0%</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-lg-4 col-sm-6 mb-4">
                        <div class="widget-two style--two box--shadow2 b-radius--5 bg--white">
                            <div class="widget-two__icon b-radius--5 bg--warning">
                                <i class="las la-user-friends"></i>
                            </div>
                            <div class="widget-two__content">
                                <h3 id="totalGuests">0</h3>
                                <p>@lang('Total Guests')</p>
                            </div>
                            <div class="widget-two__arrow">
                                <i class="las la-arrow-up" id="guestsTrend"></i>
                                <span class="percentage" id="guestsPercentage">0%</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Charts -->
                <div class="row mb-4">
                    <div class="col-lg-8">
                        <div class="card b-radius--10">
                            <div class="card-body">
                                <h6 class="card-title mb-3">@lang('Revenue Trend')</h6>
                                <div id="revenueChart" style="height: 300px;"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card b-radius--10">
                            <div class="card-body">
                                <h6 class="card-title mb-3">@lang('Booking Sources')</h6>
                                <div id="bookingSourcesChart" style="height: 300px;"></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Detailed Statistics -->
                <div class="row">
                    <div class="col-lg-6">
                        <div class="card b-radius--10">
                            <div class="card-body">
                                <h6 class="card-title mb-3">@lang('Top Performing Room Types')</h6>
                                <div class="table-responsive">
                                    <table class="table table--light style--two">
                                        <thead>
                                            <tr>
                                                <th>@lang('Room Type')</th>
                                                <th>@lang('Bookings')</th>
                                                <th>@lang('Revenue')</th>
                                                <th>@lang('Occupancy')</th>
                                            </tr>
                                        </thead>
                                        <tbody id="topRoomTypes">
                                            <tr>
                                                <td colspan="4" class="text-center">@lang('Loading...')</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="card b-radius--10">
                            <div class="card-body">
                                <h6 class="card-title mb-3">@lang('Recent Performance Metrics')</h6>
                                <div class="table-responsive">
                                    <table class="table table--light style--two">
                                        <thead>
                                            <tr>
                                                <th>@lang('Metric')</th>
                                                <th>@lang('Current')</th>
                                                <th>@lang('Previous')</th>
                                                <th>@lang('Change')</th>
                                            </tr>
                                        </thead>
                                        <tbody id="performanceMetrics">
                                            <tr>
                                                <td colspan="4" class="text-center">@lang('Loading...')</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
    <button class="btn btn-sm btn-outline--primary" id="refreshAnalytics">
        <i class="las la-sync"></i> @lang('Refresh')
    </button>
    <a href="{{ route('owner.analytics.guests') }}" class="btn btn-sm btn-outline--info">
        <i class="las la-users"></i> @lang('Guest Analytics')
    </a>
@endpush

@push('script')
<script src="{{ asset('assets/global/js/apexcharts.min.js') }}"></script>
<script>
    let revenueChart, bookingSourcesChart;
    let currentTimeRange = 'today';
    
    $(document).ready(function() {
        loadAnalyticsData(currentTimeRange);
        
        // Time range button click
        $('.time-range-btn').on('click', function() {
            $('.time-range-btn').removeClass('active');
            $(this).addClass('active');
            
            const range = $(this).data('range');
            currentTimeRange = range;
            
            if (range === 'custom') {
                $('.custom-date-range').show();
            } else {
                $('.custom-date-range').hide();
                loadAnalyticsData(range);
            }
        });
        
        // Apply custom date range
        $('#applyCustomRange').on('click', function() {
            const startDate = $('#startDate').val();
            const endDate = $('#endDate').val();
            
            if (!startDate || !endDate) {
                notify('error', 'Please select both start and end dates');
                return;
            }
            
            loadAnalyticsData('custom', startDate, endDate);
        });
        
        // Refresh button
        $('#refreshAnalytics').on('click', function() {
            if (currentTimeRange === 'custom') {
                const startDate = $('#startDate').val();
                const endDate = $('#endDate').val();
                loadAnalyticsData('custom', startDate, endDate);
            } else {
                loadAnalyticsData(currentTimeRange);
            }
        });
    });
    
    function loadAnalyticsData(timeRange, startDate = null, endDate = null) {
        const url = '{{ route("api.owner.analytics.dashboard") }}';
        const params = { time_range: timeRange };
        
        if (startDate && endDate) {
            params.start_date = startDate;
            params.end_date = endDate;
        }
        
        $.ajax({
            url: url,
            type: 'GET',
            data: params,
            headers: {
                'Authorization': 'Bearer ' + '{{ auth()->user()->createToken("analytics")->plainTextToken }}'
            },
            success: function(response) {
                if (response.success) {
                    updateDashboard(response.data);
                } else {
                    notify('error', response.message || 'Failed to load analytics data');
                }
            },
            error: function(xhr) {
                notify('error', xhr.responseJSON?.message || 'Failed to load analytics data');
            }
        });
    }
    
    function updateDashboard(data) {
        // Update key metrics
        $('#totalBookings').text(data.total_bookings || 0);
        $('#totalRevenue').text('$' + (data.total_revenue || 0).toLocaleString());
        $('#occupancyRate').text((data.occupancy_rate || 0) + '%');
        $('#totalGuests').text(data.total_guests || 0);
        
        // Update trends
        updateTrend('booking', data.booking_growth || 0);
        updateTrend('revenue', data.revenue_growth || 0);
        updateTrend('occupancy', data.occupancy_growth || 0);
        updateTrend('guests', data.guest_growth || 0);
        
        // Update charts
        updateRevenueChart(data.revenue_trends || []);
        updateBookingSourcesChart(data.booking_sources || []);
        
        // Update tables
        updateTopRoomTypes(data.top_room_types || []);
        updatePerformanceMetrics(data.performance_metrics || {});
    }
    
    function updateTrend(type, growth) {
        const trendIcon = $('#' + type + 'Trend');
        const percentage = $('#' + type + 'Percentage');
        
        if (growth > 0) {
            trendIcon.removeClass('la-arrow-down text--danger').addClass('la-arrow-up text--success');
            percentage.removeClass('text--danger').addClass('text--success');
            percentage.text('+' + growth.toFixed(1) + '%');
        } else if (growth < 0) {
            trendIcon.removeClass('la-arrow-up text--success').addClass('la-arrow-down text--danger');
            percentage.removeClass('text--success').addClass('text--danger');
            percentage.text(growth.toFixed(1) + '%');
        } else {
            trendIcon.removeClass('la-arrow-up la-arrow-down').addClass('la-minus text--warning');
            percentage.removeClass('text--success text--danger').addClass('text--warning');
            percentage.text('0%');
        }
    }
    
    function updateRevenueChart(trends) {
        const dates = trends.map(t => t.date);
        const revenues = trends.map(t => t.revenue);
        
        if (revenueChart) {
            revenueChart.updateOptions({
                xaxis: { categories: dates },
                series: [{ data: revenues }]
            });
        } else {
            revenueChart = new ApexCharts(document.querySelector("#revenueChart"), {
                series: [{
                    name: 'Revenue',
                    data: revenues
                }],
                chart: {
                    type: 'area',
                    height: 300,
                    zoom: { enabled: false }
                },
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth' },
                colors: ['#2E93fA'],
                xaxis: { categories: dates },
                yaxis: {
                    labels: {
                        formatter: function(val) {
                            return '$' + val.toLocaleString();
                        }
                    }
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return '$' + val.toLocaleString();
                        }
                    }
                }
            });
            revenueChart.render();
        }
    }
    
    function updateBookingSourcesChart(sources) {
        const labels = sources.map(s => s.source);
        const values = sources.map(s => s.count);
        
        if (bookingSourcesChart) {
            bookingSourcesChart.updateSeries(values);
            bookingSourcesChart.updateOptions({ labels: labels });
        } else {
            bookingSourcesChart = new ApexCharts(document.querySelector("#bookingSourcesChart"), {
                series: values,
                chart: {
                    type: 'donut',
                    height: 300
                },
                labels: labels,
                colors: ['#2E93fA', '#66DA26', '#546E7A', '#E91E63', '#FF9800'],
                legend: { position: 'bottom' },
                plotOptions: {
                    pie: {
                        donut: {
                            labels: {
                                show: true,
                                total: {
                                    show: true,
                                    label: 'Total',
                                    formatter: function(w) {
                                        return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                    }
                                }
                            }
                        }
                    }
                }
            });
            bookingSourcesChart.render();
        }
    }
    
    function updateTopRoomTypes(roomTypes) {
        const tbody = $('#topRoomTypes');
        tbody.empty();
        
        if (roomTypes.length === 0) {
            tbody.append('<tr><td colspan="4" class="text-center">@lang("No data available")</td></tr>');
            return;
        }
        
        roomTypes.forEach(room => {
            tbody.append(`
                <tr>
                    <td>${room.name}</td>
                    <td>${room.bookings}</td>
                    <td>$${room.revenue.toLocaleString()}</td>
                    <td>${room.occupancy}%</td>
                </tr>
            `);
        });
    }
    
    function updatePerformanceMetrics(metrics) {
        const tbody = $('#performanceMetrics');
        tbody.empty();
        
        const metricData = [
            { key: 'average_daily_rate', label: 'Average Daily Rate', format: 'currency' },
            { key: 'revenue_per_available_room', label: 'RevPAR', format: 'currency' },
            { key: 'cancellation_rate', label: 'Cancellation Rate', format: 'percent' },
            { key: 'average_rating', label: 'Average Rating', format: 'rating' },
            { key: 'customer_satisfaction', label: 'Customer Satisfaction', format: 'percent' }
        ];
        
        metricData.forEach(metric => {
            const current = metrics[metric.key]?.current || 0;
            const previous = metrics[metric.key]?.previous || 0;
            const change = metrics[metric.key]?.change || 0;
            
            let formattedCurrent = current;
            let formattedPrevious = previous;
            
            if (metric.format === 'currency') {
                formattedCurrent = '$' + current.toFixed(2);
                formattedPrevious = '$' + previous.toFixed(2);
            } else if (metric.format === 'percent') {
                formattedCurrent = current.toFixed(1) + '%';
                formattedPrevious = previous.toFixed(1) + '%';
            } else if (metric.format === 'rating') {
                formattedCurrent = current.toFixed(1) + ' ★';
                formattedPrevious = previous.toFixed(1) + ' ★';
            }
            
            const changeClass = change > 0 ? 'text--success' : (change < 0 ? 'text--danger' : 'text--warning');
            const changeIcon = change > 0 ? 'la-arrow-up' : (change < 0 ? 'la-arrow-down' : 'la-minus');
            const changeText = change > 0 ? '+' + change.toFixed(1) + '%' : change.toFixed(1) + '%';
            
            tbody.append(`
                <tr>
                    <td>${metric.label}</td>
                    <td>${formattedCurrent}</td>
                    <td>${formattedPrevious}</td>
                    <td class="${changeClass}">
                        <i class="las ${changeIcon}"></i> ${changeText}
                    </td>
                </tr>
            `);
        });
    }
</script>
@endpush