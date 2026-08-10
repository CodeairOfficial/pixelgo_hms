@extends('admin.layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">{{ $pageTitle }}</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Performance</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Cache Statistics -->
    <div class="col-xl-3 col-md-6">
        <div class="card card-height-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-primary-subtle text-primary rounded-2 fs-2">
                            <i class="fas fa-database"></i>
                        </span>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Cache Driver</p>
                        <h4 class="mb-0"><span class="counter-value">{{ $redisStats['driver'] ?? 'Unknown' }}</span></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-height-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-success-subtle text-success rounded-2 fs-2">
                            <i class="fas fa-bolt"></i>
                        </span>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Redis Status</p>
                        <h4 class="mb-0">
                            @if($redisStats['redis_connected'] ?? false)
                                <span class="badge bg-success">Connected</span>
                            @else
                                <span class="badge bg-danger">Disconnected</span>
                            @endif
                        </h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-height-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-info-subtle text-info rounded-2 fs-2">
                            <i class="fas fa-key"></i>
                        </span>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Cache Keys</p>
                        <h4 class="mb-0"><span class="counter-value">{{ $redisStats['keys_count'] ?? 0 }}</span></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-height-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-warning-subtle text-warning rounded-2 fs-2">
                            <i class="fas fa-memory"></i>
                        </span>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Memory Usage</p>
                        <h4 class="mb-0"><span class="counter-value">{{ $redisStats['memory_usage'] ?? '0' }}</span></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Query Performance -->
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Query Performance (Last Hour)</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="text-center">
                            <h5 class="text-muted">Total Requests</h5>
                            <h2 class="text-primary">{{ $queryStats['total_requests'] ?? 0 }}</h2>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-center">
                            <h5 class="text-muted">Total Queries</h5>
                            <h2 class="text-success">{{ $queryStats['total_queries'] ?? 0 }}</h2>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-4">
                        <div class="text-center">
                            <h5 class="text-muted">Avg Queries/Request</h5>
                            <h4 class="text-info">{{ number_format($queryStats['avg_queries_per_request'] ?? 0, 2) }}</h4>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <h5 class="text-muted">Avg Time/Request</h5>
                            <h4 class="text-warning">{{ number_format($queryStats['avg_time_per_request'] ?? 0, 2) }}ms</h4>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <h5 class="text-muted">Slow Queries</h5>
                            <h4 class="text-danger">{{ $queryStats['slow_queries'] ?? 0 }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Database Metrics -->
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Database Statistics</h4>
            </div>
            <div class="card-body">
                @if(isset($dbMetrics['table_sizes']) && count($dbMetrics['table_sizes']) > 0)
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Table</th>
                                    <th class="text-end">Size (MB)</th>
                                    <th class="text-end">Rows</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dbMetrics['table_sizes'] as $table)
                                    <tr>
                                        <td>{{ $table->table_name }}</td>
                                        <td class="text-end">{{ $table->size_mb }}</td>
                                        <td class="text-end">{{ number_format($table->table_rows) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">No database metrics available</div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Slow Queries -->
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Slow Queries (Last 24 Hours)</h4>
                <div>
                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#clearCacheModal">
                        <i class="fas fa-trash"></i> Clear Cache
                    </button>
                    <a href="{{ route('admin.performance.slow-queries') }}" class="btn btn-sm btn-outline-info">
                        <i class="fas fa-list"></i> View All
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if(count($slowQueries) > 0)
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Query</th>
                                    <th>Time</th>
                                    <th>Timestamp</th>
                                    <th>Suggestions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(array_slice($slowQueries, 0, 5) as $query)
                                    <tr>
                                        <td>
                                            <small class="text-muted">{{ Str::limit($query['query'], 80) }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-danger">{{ $query['execution_time'] }}ms</span>
                                        </td>
                                        <td>
                                            <small>{{ \Carbon\Carbon::parse($query['timestamp'])->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            @if(count($query['suggestions']) > 0)
                                                <small class="text-success">{{ implode(', ', array_slice($query['suggestions'], 0, 2)) }}</small>
                                            @else
                                                <small class="text-muted">No suggestions</small>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-2">
                        <small class="text-muted">Showing {{ min(5, count($slowQueries)) }} of {{ count($slowQueries) }} slow queries</small>
                    </div>
                @else
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> No slow queries detected in the last 24 hours.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Index Suggestions -->
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Index Optimization Suggestions</h4>
            </div>
            <div class="card-body">
                @if(count($indexSuggestions) > 0)
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Table</th>
                                    <th>Column</th>
                                    <th>Type</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(array_slice($indexSuggestions, 0, 5) as $suggestion)
                                    <tr>
                                        <td>{{ $suggestion['table'] ?? 'N/A' }}</td>
                                        <td>{{ $suggestion['column'] }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ $suggestion['type'] }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if(count($indexSuggestions) > 5)
                        <div class="text-center mt-2">
                            <small class="text-muted">Showing 5 of {{ count($indexSuggestions) }} suggestions</small>
                        </div>
                    @endif
                @else
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> No index optimization suggestions at this time.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Optimization Recommendations -->
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Optimization Recommendations</h4>
            </div>
            <div class="card-body">
                @if(count($optimizationReport['recommendations'] ?? []) > 0)
                    <div class="list-group list-group-flush">
                        @foreach(array_slice($optimizationReport['recommendations'], 0, 5) as $recommendation)
                            <div class="list-group-item">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-exclamation-triangle text-warning"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <small>{{ $recommendation }}</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if(count($optimizationReport['recommendations']) > 5)
                        <div class="text-center mt-2">
                            <small class="text-muted">Showing 5 of {{ count($optimizationReport['recommendations']) }} recommendations</small>
                        </div>
                    @endif
                @else
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> No optimization recommendations at this time.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Clear Cache Modal -->
<div class="modal fade" id="clearCacheModal" tabindex="-1" aria-labelledby="clearCacheModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="clearCacheModalLabel">Clear Cache</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.performance.clear-cache') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="cacheType" class="form-label">Select Cache Type</label>
                        <select class="form-select" id="cacheType" name="type">
                            <option value="all">All Cache</option>
                            <option value="redis">Redis Cache Only</option>
                            <option value="slow_queries">Slow Queries Log Only</option>
                        </select>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> Clearing cache may temporarily affect performance.
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Clear Cache</button>
            </div>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div class="row mt-3">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <button class="btn btn-outline-primary" onclick="refreshMetrics()">
                            <i class="fas fa-sync-alt"></i> Refresh Metrics
                        </button>
                        <a href="{{ route('admin.performance.enable-logging') }}" class="btn btn-outline-success">
                            <i class="fas fa-play"></i> Enable Query Logging
                        </a>
                        <a href="{{ route('admin.performance.disable-logging') }}" class="btn btn-outline-warning">
                            <i class="fas fa-stop"></i> Disable Query Logging
                        </a>
                    </div>
                    <div>
                        <a href="{{ route('admin.performance.generate-report') }}" class="btn btn-info" target="_blank">
                            <i class="fas fa-file-pdf"></i> Generate Report
                        </a>
                        <a href="{{ route('admin.performance.test-redis') }}" class="btn btn-outline-dark">
                            <i class="fas fa-plug"></i> Test Redis Connection
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('script')
<script>
function refreshMetrics() {
    $.ajax({
        url: '{{ route("admin.performance.metrics") }}',
        method: 'GET',
        data: { period: 'hour' },
        success: function(response) {
            if(response.success) {
                toastr.success('Metrics refreshed successfully');
                // You can update specific metrics here if needed
                location.reload();
            }
        },
        error: function() {
            toastr.error('Failed to refresh metrics');
        }
    });
}

// Auto-refresh every 5 minutes
setInterval(refreshMetrics, 300000);
</script>
@endpush