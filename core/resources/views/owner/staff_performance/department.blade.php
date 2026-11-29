{{--
    Owner department performance summary (StaffPerformanceController::departmentPerformance).

    Variables: $pageTitle, $departmentData (total_staff,
    performance_scores[], average_scores{overall,min,max,median},
    top_performers[], needs_improvement[]), $comparisonData,
    $topPerformers (id, name, department, overall_score,
    tasks_completed, guest_rating), $timeRange, $departmentId.
    Sections are guarded so missing datasets render an empty state.
--}}
@extends('owner.layouts.app')

@section('panel')
<div class="row mb-3 align-items-center">
    <div class="col-md-8">
        <h5 class="mb-0 font-weight-bold text-dark">{{ $pageTitle }}</h5>
    </div>
    <div class="col-md-4 text-md-end">
        <a href="{{ route('owner.staff-performance.index') }}" class="btn btn-sm btn--secondary">
            <i class="las la-arrow-left"></i> @lang('Back to Dashboard')
        </a>
    </div>
</div>

{{-- Department summary --}}
<div class="row gy-4 mb-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">@lang('Department Summary')</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3"><strong>@lang('Total Staff'):</strong> {{ $departmentData['total_staff'] ?? '-' }}</div>
                    <div class="col-md-3"><strong>@lang('Average Score'):</strong> {{ round($departmentData['average_scores']['overall'] ?? 0, 1) }}</div>
                    <div class="col-md-3"><strong>@lang('Highest'):</strong> {{ $departmentData['average_scores']['max'] ?? '-' }}</div>
                    <div class="col-md-3"><strong>@lang('Lowest'):</strong> {{ $departmentData['average_scores']['min'] ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Top performers --}}
@if(!empty($topPerformers))
<div class="row gy-4 mb-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">@lang('Top Performers')</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table--light style--two mb-0">
                        <thead>
                            <tr><th>@lang('Staff')</th><th>@lang('Department')</th><th>@lang('Overall Score')</th><th>@lang('Tasks Completed')</th><th>@lang('Guest Rating')</th></tr>
                        </thead>
                        <tbody>
                            @foreach($topPerformers as $performer)
                            <tr>
                                <td>{{ $performer['name'] ?? '-' }}</td>
                                <td>{{ $performer['department'] ?? '-' }}</td>
                                <td>{{ $performer['overall_score'] ?? '-' }}</td>
                                <td>{{ $performer['tasks_completed'] ?? '-' }}</td>
                                <td>{{ $performer['guest_rating'] ?? '-' }}</td>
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

{{-- All department scores --}}
@if(!empty($departmentData['performance_scores']))
<div class="row gy-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">@lang('Staff Scores')</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table--light style--two mb-0">
                        <thead>
                            <tr><th>@lang('Staff')</th><th>@lang('Role')</th><th>@lang('Score')</th></tr>
                        </thead>
                        <tbody>
                            @foreach($departmentData['performance_scores'] as $score)
                            <tr>
                                <td>{{ $score['name'] ?? '-' }}</td>
                                <td>{{ $score['role'] ?? '-' }}</td>
                                <td>{{ $score['score'] ?? '-' }}</td>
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
