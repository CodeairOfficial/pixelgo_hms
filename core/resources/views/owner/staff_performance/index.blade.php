{{--
    Owner staff performance dashboard (StaffPerformanceController::index).

    Variables: $pageTitle, $performanceData, $departmentPerformance,
    $trends (weekly points: date, overall_score, task_efficiency,
    guest_satisfaction, attendance_rate), $timeRange, $departmentId,
    $staffId. Same owner panel layout as other owner pages. Sections are
    guarded so missing/empty datasets render an empty state, never an error.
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

{{-- Staff list --}}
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
                            <tr><th>@lang('Staff')</th><th>@lang('Department')</th><th>@lang('Overall Score')</th><th>@lang('Tasks Completed')</th><th>@lang('Guest Rating')</th><th>@lang('Action')</th></tr>
                        </thead>
                        <tbody>
                            @forelse(($performanceData['staff_list'] ?? $performanceData ?? []) as $staff)
                                @if(is_array($staff) && isset($staff['name']))
                                <tr>
                                    <td>{{ $staff['name'] }}</td>
                                    <td>{{ $staff['department'] ?? ($staff['staff_info']['department'] ?? '-') }}</td>
                                    <td>{{ $staff['overall_score'] ?? '-' }}</td>
                                    <td>{{ $staff['tasks_completed'] ?? ($staff['task_metrics']['completed'] ?? '-') }}</td>
                                    <td>{{ $staff['guest_rating'] ?? '-' }}</td>
                                    <td>
                                        @if(!empty($staff['id']))
                                        <a href="{{ route('owner.staff-performance.staff.report', $staff['id']) }}" class="btn btn-sm btn--primary">@lang('Report')</a>
                                        @endif
                                    </td>
                                </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">@lang('No staff performance data for this period')</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Department comparison --}}
@if(!empty($departmentPerformance))
<div class="row gy-4 mb-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">@lang('Department Performance')</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4"><strong>@lang('Total Staff'):</strong> {{ $departmentPerformance['total_staff'] ?? '-' }}</div>
                    <div class="col-md-4"><strong>@lang('Average Score'):</strong> {{ round($departmentPerformance['average_scores']['overall'] ?? 0, 1) }}</div>
                    <div class="col-md-4"><strong>@lang('Top Performers'):</strong> {{ count($departmentPerformance['top_performers'] ?? []) }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Weekly trends --}}
@if(!empty($trends))
<div class="row gy-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">@lang('Weekly Trends')</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table--light style--two mb-0">
                        <thead>
                            <tr><th>@lang('Week')</th><th>@lang('Overall Score')</th><th>@lang('Task Efficiency')</th><th>@lang('Guest Satisfaction')</th><th>@lang('Attendance')</th></tr>
                        </thead>
                        <tbody>
                            @foreach($trends as $point)
                            <tr>
                                <td>{{ $point['date'] ?? '-' }}</td>
                                <td>{{ $point['overall_score'] ?? '-' }}</td>
                                <td>{{ $point['task_efficiency'] ?? '-' }}</td>
                                <td>{{ $point['guest_satisfaction'] ?? '-' }}</td>
                                <td>{{ $point['attendance_rate'] ?? '-' }}%</td>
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
@endsection
