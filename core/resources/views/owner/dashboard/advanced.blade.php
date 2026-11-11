{{--
    Owner advanced analytics dashboard (AdminDashboardController::advancedAnalytics).

    Variables: $pageTitle, $metrics (mode-dependent scalar metrics),
    $timeSeries (revenue_trend + booking_trend, date => value),
    $performance, $staffPerformance (staff rows), $guestSatisfaction,
    $inventoryStatus, $maintenanceStatus, $revenueAnalytics,
    $occupancyAnalytics (hotel mode only), $recommendationPerformance,
    $upsellingPerformance, $systemHealth, $timeRange.
    Same owner panel layout as owner/dashboard.blade.php. Every section is
    guarded so a missing/empty dataset renders an empty state, never an error.
--}}
@extends('owner.layouts.app')

@section('panel')
<div class="row mb-3 align-items-center">
    <div class="col-md-6">
        <h5 class="mb-0 font-weight-bold text-dark">{{ $pageTitle }}</h5>
    </div>
    <div class="col-md-6 text-md-end">
        <form method="GET" action="{{ url()->current() }}" class="d-inline-flex gap-2">
            <select name="time_range" class="form-control form-control-sm" onchange="this.form.submit()">
                <option value="7days" {{ ($timeRange ?? '') == '7days' ? 'selected' : '' }}>@lang('Last 7 days')</option>
                <option value="30days" {{ ($timeRange ?? '30days') == '30days' ? 'selected' : '' }}>@lang('Last 30 days')</option>
                <option value="90days" {{ ($timeRange ?? '') == '90days' ? 'selected' : '' }}>@lang('Last 90 days')</option>
                <option value="year" {{ ($timeRange ?? '') == 'year' ? 'selected' : '' }}>@lang('Last year')</option>
            </select>
        </form>
    </div>
</div>

{{-- Live metrics --}}
@if(!empty($metrics))
<div class="row gy-4 mb-4">
    @foreach($metrics as $key => $value)
        @if(is_scalar($value))
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-1">{{ __(ucwords(str_replace('_', ' ', $key))) }}</p>
                    <h4 class="mb-0">{{ is_numeric($value) ? number_format($value, 0) : $value }}</h4>
                </div>
            </div>
        </div>
        @endif
    @endforeach
</div>
@endif

{{-- Revenue trend --}}
@if(!empty($timeSeries['revenue_trend']) || !empty($timeSeries['booking_trend']))
<div class="row gy-4 mb-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">@lang('Daily Trend')</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table--light style--two mb-0">
                        <thead>
                            <tr>
                                <th>@lang('Date')</th>
                                <th>@lang('Revenue')</th>
                                <th>@lang('Bookings')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(array_keys(array_merge($timeSeries['revenue_trend'] ?? [], $timeSeries['booking_trend'] ?? [])) as $date)
                            <tr>
                                <td>{{ $date }}</td>
                                <td>{{ showAmount($timeSeries['revenue_trend'][$date] ?? 0) }}</td>
                                <td>{{ $timeSeries['booking_trend'][$date] ?? 0 }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Revenue analytics --}}
@if(!empty($revenueAnalytics))
<div class="row gy-4 mb-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">@lang('Revenue Analytics')</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4"><strong>@lang('Total Revenue'):</strong> {{ showAmount($revenueAnalytics['total_revenue'] ?? 0) }}</div>
                    <div class="col-md-4"><strong>@lang('Average Daily Revenue'):</strong> {{ showAmount($revenueAnalytics['average_daily_revenue'] ?? 0) }}</div>
                    <div class="col-md-4"><strong>@lang('Growth Rate'):</strong> {{ round($revenueAnalytics['growth_rate'] ?? 0, 2) }}%</div>
                </div>
                @if(!empty($revenueAnalytics['top_revenue_sources']))
                <div class="table-responsive">
                    <table class="table table--light style--two mb-0">
                        <thead>
                            <tr><th>@lang('Source')</th><th>@lang('Type')</th><th>@lang('Bookings')</th><th>@lang('Revenue')</th></tr>
                        </thead>
                        <tbody>
                            @foreach($revenueAnalytics['top_revenue_sources'] as $source)
                            <tr>
                                <td>{{ $source['room'] ?? '-' }}</td>
                                <td>{{ $source['type'] ?? '-' }}</td>
                                <td>{{ $source['bookings'] ?? 0 }}</td>
                                <td>{{ showAmount($source['revenue'] ?? 0) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

{{-- Staff performance --}}
@if(!empty($staffPerformance))
<div class="row gy-4 mb-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">@lang('Staff Performance')</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table--light style--two mb-0">
                        <thead>
                            <tr><th>@lang('Staff')</th><th>@lang('Role')</th><th>@lang('Department')</th><th>@lang('Tasks')</th><th>@lang('Completion')</th><th>@lang('Rating')</th><th>@lang('Score')</th></tr>
                        </thead>
                        <tbody>
                            @foreach($staffPerformance as $staff)
                            <tr>
                                <td>{{ $staff['name'] ?? '-' }}</td>
                                <td>{{ $staff['role'] ?? '-' }}</td>
                                <td>{{ $staff['department'] ?? '-' }}</td>
                                <td>{{ $staff['tasks_completed'] ?? 0 }} / {{ $staff['tasks_assigned'] ?? 0 }}</td>
                                <td>{{ round($staff['completion_rate'] ?? 0, 1) }}%</td>
                                <td>{{ $staff['guest_rating'] ?? '-' }}</td>
                                <td>{{ round($staff['performance_score'] ?? 0, 1) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Guest satisfaction --}}
@if(!empty($guestSatisfaction))
<div class="row gy-4 mb-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">@lang('Guest Satisfaction')</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3"><strong>@lang('Total Reviews'):</strong> {{ $guestSatisfaction['total_reviews'] ?? 0 }}</div>
                    <div class="col-md-3"><strong>@lang('Average Rating'):</strong> {{ $guestSatisfaction['average_rating'] ?? '-' }}</div>
                    <div class="col-md-3"><strong>@lang('Positive'):</strong> {{ $guestSatisfaction['positive_reviews'] ?? 0 }}</div>
                    <div class="col-md-3"><strong>@lang('Negative'):</strong> {{ $guestSatisfaction['negative_reviews'] ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Maintenance --}}
@if(!empty($maintenanceStatus))
<div class="row gy-4 mb-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">@lang('Maintenance')</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3"><strong>@lang('Open'):</strong> {{ $maintenanceStatus['summary']['open'] ?? 0 }}</div>
                    <div class="col-md-3"><strong>@lang('In Progress'):</strong> {{ $maintenanceStatus['summary']['in_progress'] ?? 0 }}</div>
                    <div class="col-md-3"><strong>@lang('Resolved'):</strong> {{ $maintenanceStatus['summary']['resolved'] ?? 0 }}</div>
                    <div class="col-md-3"><strong>@lang('Avg. Resolution (hrs)'):</strong> {{ $maintenanceStatus['avg_resolution_time'] ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Recommendations & upselling --}}
<div class="row gy-4 mb-4">
    @if(!empty($recommendationPerformance))
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><h5 class="card-title mb-0">@lang('Recommendations')</h5></div>
            <div class="card-body">
                <p class="mb-1"><strong>@lang('Total'):</strong> {{ $recommendationPerformance['total_recommendations'] ?? 0 }}</p>
                <p class="mb-1"><strong>@lang('Click Rate'):</strong> {{ round($recommendationPerformance['click_rate'] ?? 0, 1) }}%</p>
                <p class="mb-0"><strong>@lang('Conversion Rate'):</strong> {{ round($recommendationPerformance['conversion_rate'] ?? 0, 1) }}%</p>
            </div>
        </div>
    </div>
    @endif
    @if(!empty($upsellingPerformance))
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><h5 class="card-title mb-0">@lang('Upselling')</h5></div>
            <div class="card-body">
                <p class="mb-1"><strong>@lang('Opportunities'):</strong> {{ $upsellingPerformance['total_opportunities'] ?? 0 }}</p>
                <p class="mb-1"><strong>@lang('Accepted'):</strong> {{ $upsellingPerformance['accepted'] ?? 0 }}</p>
                <p class="mb-0"><strong>@lang('Revenue'):</strong> {{ showAmount($upsellingPerformance['total_revenue'] ?? 0) }}</p>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
