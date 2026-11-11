{{--
    Owner individual staff performance report (StaffPerformanceController::staffReport).

    Variables: $pageTitle, $report (per-staff performance array),
    $staffTrends (weekly points: date, overall_score, tasks_completed,
    avg_task_time, guest_rating), $recommendations (area, recommendation,
    priority), $timeRange, $staffId. Sections are guarded so missing
    datasets render an empty state, never an error.
--}}
@extends('owner.layouts.app')

@section('panel')
<div class="row mb-3 align-items-center">
    <div class="col-md-8">
        <h5 class="mb-0 font-weight-bold text-dark">{{ $pageTitle }}</h5>
        @if(!empty($report['staff_info']['name']))
            <p class="text-muted mb-0">{{ $report['staff_info']['name'] }} &middot; {{ $report['staff_info']['role'] ?? '' }} &middot; {{ $report['staff_info']['department'] ?? '' }}</p>
        @endif
    </div>
    <div class="col-md-4 text-md-end">
        <a href="{{ route('owner.staff-performance.index') }}" class="btn btn-sm btn--secondary">
            <i class="las la-arrow-left"></i> @lang('Back to Dashboard')
        </a>
    </div>
</div>

{{-- Overall score --}}
@if(isset($report['overall_score']))
<div class="row gy-4 mb-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3"><strong>@lang('Overall Score'):</strong> {{ round($report['overall_score'], 1) }}</div>
                    <div class="col-md-3"><strong>@lang('Tasks Completed'):</strong> {{ $report['task_metrics']['completed'] ?? '-' }}</div>
                    <div class="col-md-3"><strong>@lang('Attendance'):</strong> {{ $report['attendance_metrics']['rate'] ?? '-' }}</div>
                    <div class="col-md-3"><strong>@lang('Guest Rating'):</strong> {{ $report['guest_interaction_metrics']['average_rating'] ?? ($report['skill_metrics']['guest_rating'] ?? '-') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Recommendations --}}
@if(!empty($recommendations))
<div class="row gy-4 mb-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">@lang('Recommendations')</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table--light style--two mb-0">
                        <thead>
                            <tr><th>@lang('Area')</th><th>@lang('Recommendation')</th><th>@lang('Priority')</th></tr>
                        </thead>
                        <tbody>
                            @foreach($recommendations as $rec)
                            <tr>
                                <td>{{ $rec['area'] ?? '-' }}</td>
                                <td>{{ $rec['recommendation'] ?? '-' }}</td>
                                <td><span class="badge badge--{{ ($rec['priority'] ?? '') == 'high' ? 'danger' : 'primary' }}">{{ ucfirst($rec['priority'] ?? '-') }}</span></td>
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

{{-- Staff trends --}}
@if(!empty($staffTrends))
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
                            <tr><th>@lang('Week')</th><th>@lang('Overall Score')</th><th>@lang('Tasks Completed')</th><th>@lang('Avg. Task Time (min)')</th><th>@lang('Guest Rating')</th></tr>
                        </thead>
                        <tbody>
                            @foreach($staffTrends as $point)
                            <tr>
                                <td>{{ $point['date'] ?? '-' }}</td>
                                <td>{{ $point['overall_score'] ?? '-' }}</td>
                                <td>{{ $point['tasks_completed'] ?? '-' }}</td>
                                <td>{{ $point['avg_task_time'] ?? '-' }}</td>
                                <td>{{ $point['guest_rating'] ?? '-' }}</td>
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
