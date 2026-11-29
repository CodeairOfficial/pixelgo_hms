{{--
    Owner staff performance trends (StaffPerformanceController::performanceTrends).

    Variables: $pageTitle, $trendData (weekly points: period, value, date),
    $previousTrendData (same shape, previous period), $timeRange, $metric,
    $departmentId. Sections are guarded so missing datasets render an
    empty state.
--}}
@extends('owner.layouts.app')

@section('panel')
<div class="row mb-3 align-items-center">
    <div class="col-md-6">
        <h5 class="mb-0 font-weight-bold text-dark">{{ $pageTitle }}</h5>
    </div>
    <div class="col-md-6 text-md-end">
        <form method="GET" action="{{ url()->current() }}" class="d-inline-flex gap-2">
            <select name="metric" class="form-control form-control-sm" onchange="this.form.submit()">
                @foreach(['overall_score' => 'Overall Score', 'task_efficiency' => 'Task Efficiency', 'guest_satisfaction' => 'Guest Satisfaction', 'attendance_rate' => 'Attendance Rate', 'skill_rating' => 'Skill Rating'] as $value => $label)
                    <option value="{{ $value }}" {{ ($metric ?? 'overall_score') == $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <select name="time_range" class="form-control form-control-sm" onchange="this.form.submit()">
                <option value="30days" {{ ($timeRange ?? '') == '30days' ? 'selected' : '' }}>@lang('Last 30 days')</option>
                <option value="90days" {{ ($timeRange ?? '90days') == '90days' ? 'selected' : '' }}>@lang('Last 90 days')</option>
                <option value="year" {{ ($timeRange ?? '') == 'year' ? 'selected' : '' }}>@lang('Last year')</option>
            </select>
        </form>
    </div>
</div>

<div class="row gy-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">@lang('Trend') &mdash; {{ ucwords(str_replace('_', ' ', $metric ?? 'overall_score')) }}</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table--light style--two mb-0">
                        <thead>
                            <tr><th>@lang('Period')</th><th>@lang('Current')</th><th>@lang('Previous Period')</th></tr>
                        </thead>
                        <tbody>
                            @forelse($trendData as $i => $point)
                            <tr>
                                <td>{{ $point['period'] ?? ($point['date'] ?? '-') }}</td>
                                <td>{{ $point['value'] ?? '-' }}</td>
                                <td>{{ $previousTrendData[$i]['value'] ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">@lang('No trend data for this period')</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
