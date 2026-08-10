@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <!-- Overview Cards -->
        <div class="col-xl-3 col-lg-6 col-sm-6 mb-30">
            <div class="widget-two style--two box--shadow2 b-radius--5 bg--primary">
                <div class="widget-two__icon">
                    <i class="las la-clipboard-list"></i>
                </div>
                <div class="widget-two__content">
                    <h3 class="text-white">{{ $statistics['total_changelogs'] }}</h3>
                    <p class="text-white">@lang('Total Changelogs')</p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-sm-6 mb-30">
            <div class="widget-two style--two box--shadow2 b-radius--5 bg--success">
                <div class="widget-two__icon">
                    <i class="las la-check-circle"></i>
                </div>
                <div class="widget-two__content">
                    <h3 class="text-white">{{ $statistics['published_changelogs'] }}</h3>
                    <p class="text-white">@lang('Published')</p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-sm-6 mb-30">
            <div class="widget-two style--two box--shadow2 b-radius--5 bg--warning">
                <div class="widget-two__icon">
                    <i class="las la-edit"></i>
                </div>
                <div class="widget-two__content">
                    <h3 class="text-white">{{ $statistics['draft_changelogs'] }}</h3>
                    <p class="text-white">@lang('Drafts')</p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-sm-6 mb-30">
            <div class="widget-two style--two box--shadow2 b-radius--5 bg--info">
                <div class="widget-two__icon">
                    <i class="las la-eye"></i>
                </div>
                <div class="widget-two__content">
                    <h3 class="text-white">{{ $statistics['total_views'] }}</h3>
                    <p class="text-white">@lang('Total Views')</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Changelog Types Chart -->
        <div class="col-lg-6 mb-30">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">@lang('Changelog Types Distribution')</h5>
                </div>
                <div class="card-body">
                    <canvas id="typeChart" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- View Statistics Chart -->
        <div class="col-lg-6 mb-30">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">@lang('View Statistics by User Type')</h5>
                </div>
                <div class="card-body">
                    <canvas id="viewChart" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Activity -->
        <div class="col-lg-8 mb-30">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">@lang('Recent Changelog Activity')</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>@lang('Version')</th>
                                    <th>@lang('Title')</th>
                                    <th>@lang('Type')</th>
                                    <th>@lang('Popup')</th>
                                    <th>@lang('Views')</th>
                                    <th>@lang('Date')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recent_changelogs as $changelog)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.changelog.show', ['version' => $changelog->version]) }}" 
                                               class="fw-bold text-primary">{{ $changelog->formatted_version }}</a>
                                        </td>
                                        <td>{{ Str::limit($changelog->title, 30) }}</td>
                                        <td>
                                            <span class="badge {{ $changelog->type_badge_class }}">
                                                {{ ucfirst($changelog->type) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($changelog->show_popup)
                                                <span class="badge badge--info btn-sm">@lang('Yes')</span>
                                            @else
                                                <span class="badge badge--dark btn-sm">@lang('No')</span>
                                            @endif
                                        </td>
                                        <td>{{ $changelog->changelog_views_count ?? 0 }}</td>
                                        <td>{{ showDateTime($changelog->release_date, 'M d, Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            @lang('No recent changelogs found')
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Viewed Changelogs -->
        <div class="col-lg-4 mb-30">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">@lang('Most Viewed Changelogs')</h5>
                </div>
                <div class="card-body">
                    @forelse($top_viewed as $changelog)
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div>
                                <a href="{{ route('admin.changelog.show', $changelog->id) }}" 
                                   class="fw-bold text-primary">{{ $changelog->formatted_version }}</a>
                                <br>
                                <small class="text-muted">{{ Str::limit($changelog->title, 25) }}</small>
                            </div>
                            <div class="text-end">
                                <span class="fw-bold text-info">{{ $changelog->changelog_views_count ?? 0 }}</span>
                                <br>
                                <small class="text-muted">@lang('views')</small>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-muted py-4">@lang('No data available')</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Critical Updates -->
        <div class="col-lg-6 mb-30">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">@lang('Critical Updates')</h5>
                </div>
                <div class="card-body">
                    @forelse($critical_updates as $changelog)
                        <div class="alert alert-danger d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $changelog->formatted_version }}</strong> - {{ $changelog->title }}
                                <br>
                                <small>{{ showDateTime($changelog->release_date, 'M d, Y') }}</small>
                            </div>
                            <a href="{{ route('admin.changelog.show', $changelog->id) }}" 
                               class="btn btn--danger btn-sm">@lang('View')</a>
                        </div>
                    @empty
                        <p class="text-center text-muted py-4">@lang('No critical updates')</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Monthly Statistics -->
        <div class="col-lg-6 mb-30">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">@lang('Monthly Release Statistics')</h5>
                </div>
                <div class="card-body">
                    <canvas id="monthlyChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Back Button -->
    <div class="row">
        <div class="col-12">
            <div class="text-center">
                <a href="{{ route('admin.changelog.index') }}" class="btn btn--dark">
                    <i class="las la-arrow-left"></i> @lang('Back to Changelogs')
                </a>
            </div>
        </div>
    </div>
@endsection

@push('script-lib')
<script src="{{ asset('assets/admin/js/vendor/chart.js/2.8.0/Chart.min.js') }}"></script>
@endpush

@push('script')
<script>
    'use strict';

    // Changelog Types Chart
    const typeCtx = document.getElementById('typeChart').getContext('2d');
    new Chart(typeCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(array_keys($statistics['types'])) !!},
            datasets: [{
                data: {!! json_encode(array_values($statistics['types'])) !!},
                backgroundColor: [
                    '#28a745', // major - green
                    '#007bff', // minor - blue  
                    '#ffc107', // patch - yellow
                    '#dc3545'  // security - red
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: {
                position: 'bottom'
            }
        }
    });

    // View Statistics Chart
    const viewCtx = document.getElementById('viewChart').getContext('2d');
    new Chart(viewCtx, {
        type: 'bar',
        data: {
            labels: ['Admin Views', 'Owner Views', 'Popup Views'],
            datasets: [{
                label: 'Views',
                data: [
                    {{ $statistics['admin_views'] }},
                    {{ $statistics['owner_views'] }},
                    {{ $statistics['popup_views'] }}
                ],
                backgroundColor: [
                    '#28a745',
                    '#17a2b8', 
                    '#ffc107'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true
                    }
                }]
            },
            legend: {
                display: false
            }
        }
    });

    // Monthly Statistics Chart
    const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
    new Chart(monthlyCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode(array_keys($statistics['monthly'])) !!},
            datasets: [{
                label: 'Releases',
                data: {!! json_encode(array_values($statistics['monthly'])) !!},
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true,
                        stepSize: 1
                    }
                }]
            }
        }
    });
</script>
@endpush