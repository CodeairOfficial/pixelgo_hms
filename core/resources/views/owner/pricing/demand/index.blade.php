@extends('owner.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="las la-chart-line"></i> Demand-Based Pricing Rules
                    </h5>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-dark btn-sm" onclick="showOccupancyModal()">
                            <i class="las la-chart-bar"></i> Occupancy Trends
                        </button>
                        <button type="button" class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#simulationModal">
                            <i class="las la-calculator"></i> Simulate Pricing
                        </button>
                        <a href="{{ route('owner.pricing.demand.create') }}" class="btn btn-primary btn-sm">
                            <i class="las la-plus"></i> Add Demand Rule
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>Rule Name</th>
                                    <th>Room Type</th>
                                    <th>Occupancy Trigger</th>
                                    <th>Price Adjustment</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                    <th>Last Applied</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($demandRules as $rule)
                                    <tr>
                                        <td>
                                            <div>
                                                <strong>{{ $rule->rule_name }}</strong>
                                                @if($rule->description)
                                                    <br><small class="text-muted">{{ Str::limit($rule->description, 50) }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @if($rule->room_type_id)
                                                <span class="badge badge--primary">{{ $rule->roomType->name }}</span>
                                            @else
                                                <span class="badge badge--info">All Room Types</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $rule->occupancy_threshold }}%</strong>
                                                <br>
                                                <small class="text-muted">
                                                    {{ ucfirst(str_replace('_', ' ', $rule->trigger_condition)) }}
                                                </small>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                @if($rule->adjustment_type === 'percentage')
                                                    <span class="badge badge--{{ $rule->adjustment_value > 0 ? 'success' : 'danger' }}">
                                                        {{ $rule->adjustment_value > 0 ? '+' : '' }}{{ $rule->adjustment_value }}%
                                                    </span>
                                                @else
                                                    <span class="badge badge--{{ $rule->adjustment_value > 0 ? 'success' : 'danger' }}">
                                                        {{ $rule->adjustment_value > 0 ? '+' : '' }}${{ number_format(abs($rule->adjustment_value), 2) }}
                                                    </span>
                                                @endif
                                                <br>
                                                <small class="text-muted">{{ ucfirst($rule->adjustment_type) }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge--dark">{{ $rule->priority }}</span>
                                        </td>
                                        <td>
                                            @if($rule->is_active)
                                                <span class="badge badge--success">Active</span>
                                                @php
                                                    $currentOccupancy = $occupancyData[$rule->room_type_id ?? 'all'] ?? 0;
                                                    $isTriggered = false;
                                                    
                                                    switch($rule->trigger_condition) {
                                                        case 'above':
                                                            $isTriggered = $currentOccupancy > $rule->occupancy_threshold;
                                                            break;
                                                        case 'below':
                                                            $isTriggered = $currentOccupancy < $rule->occupancy_threshold;
                                                            break;
                                                        case 'equals':
                                                            $isTriggered = abs($currentOccupancy - $rule->occupancy_threshold) <= 5;
                                                            break;
                                                    }
                                                @endphp
                                                @if($isTriggered)
                                                    <br><span class="badge badge--warning">Currently Triggered</span>
                                                @endif
                                            @else
                                                <span class="badge badge--secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($rule->last_applied_at)
                                                <div>
                                                    <strong>{{ $rule->last_applied_at->format('M d, Y') }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $rule->last_applied_at->format('H:i') }}</small>
                                                </div>
                                            @else
                                                <span class="text-muted">Never</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="button-group">
                                                <a href="{{ route('owner.pricing.demand.show', $rule->id) }}" class="btn btn-sm btn-dark" data-bs-toggle="tooltip" title="View Details">
                                            <i class="las la-eye"></i>
                                        </a>
                                        <a href="{{ route('owner.pricing.demand.edit', $rule->id) }}" class="btn btn-sm btn-dark" data-bs-toggle="tooltip" title="Edit">
                                            <i class="las la-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-dark" onclick="showOccupancyTrends({{ $rule->id }})" data-bs-toggle="tooltip" title="View Trends">
                                            <i class="las la-chart-line"></i>
                                        </button>
                                                <button type="button" class="btn btn-sm btn-{{ $rule->is_active ? 'warning' : 'success' }}" onclick="toggleStatus({{ $rule->id }})" data-bs-toggle="tooltip" title="{{ $rule->is_active ? 'Deactivate' : 'Activate' }}">
                                                    <i class="las la-{{ $rule->is_active ? 'pause' : 'play' }}"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger" onclick="deleteRule({{ $rule->id }})" data-bs-toggle="tooltip" title="Delete">
                                                    <i class="las la-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">
                                            <div class="py-4">
                                                <i class="las la-chart-line text-muted" style="font-size: 3rem;"></i>
                                                <p class="text-muted mt-2">No demand pricing rules found</p>
                                                <a href="{{ route('owner.pricing.demand.create') }}" class="btn btn-primary btn-sm">
                                                    <i class="las la-plus"></i> Create Your First Rule
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($demandRules->hasPages())
                    <div class="card-footer">
                        {{ paginateLinks($demandRules) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Current Occupancy Overview -->
    <div class="row mt-4">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="las la-chart-bar"></i> Current Occupancy Overview
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($roomTypes as $roomType)
                            @php
                                $occupancy = $occupancyData[$roomType->id] ?? 0;
                                $colorClass = $occupancy >= 80 ? 'danger' : ($occupancy >= 60 ? 'warning' : 'success');
                            @endphp
                            <div class="col-md-3 mb-3">
                                <div class="card border-left-{{ $colorClass }}">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h6 class="card-title">{{ $roomType->name }}</h6>
                                                <h4 class="text-{{ $colorClass }}">{{ number_format($occupancy, 1) }}%</h4>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="las la-bed text-{{ $colorClass }}" style="font-size: 2rem;"></i>
                                            </div>
                                        </div>
                                        <div class="progress mt-2" style="height: 5px;">
                                            <div class="progress-bar bg-{{ $colorClass }}" style="width: {{ $occupancy }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        
                        <!-- Overall Occupancy -->
                        @php
                            $overallOccupancy = $occupancyData['all'] ?? 0;
                            $overallColorClass = $overallOccupancy >= 80 ? 'primary' : ($overallOccupancy >= 60 ? 'info' : 'secondary');
                        @endphp
                        <div class="col-md-3 mb-3">
                            <div class="card border-left-{{ $overallColorClass }}">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h6 class="card-title">Overall</h6>
                                            <h4 class="text-{{ $overallColorClass }}">{{ number_format($overallOccupancy, 1) }}%</h4>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="las la-hotel text-{{ $overallColorClass }}" style="font-size: 2rem;"></i>
                                        </div>
                                    </div>
                                    <div class="progress mt-2" style="height: 5px;">
                                        <div class="progress-bar bg-{{ $overallColorClass }}" style="width: {{ $overallOccupancy }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Actions -->
    @if($demandRules->count() > 0)
        <div class="row mt-4">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h6 class="card-title mb-0">
                            <i class="las la-tasks"></i> Bulk Actions
                        </h6>
                    </div>
                    <div class="card-body">
                        <form id="bulkActionForm">
                            <div class="row align-items-end">
                                <div class="col-md-3">
                                    <label class="form-label">Select Rules</label>
                                    <select class="form-select" name="rule_ids[]" multiple required>
                                        @foreach($demandRules as $rule)
                                            <option value="{{ $rule->id }}">{{ $rule->rule_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Action</label>
                                    <select class="form-select" name="action" required>
                                        <option value="">Select Action</option>
                                        <option value="activate">Activate</option>
                                        <option value="deactivate">Deactivate</option>
                                        <option value="delete">Delete</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="las la-check"></i> Apply
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Pricing Simulation Modal -->
    <div class="modal fade" id="simulationModal" tabindex="-1" aria-labelledby="simulationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="simulationModalLabel">
                        <i class="las la-calculator"></i> Demand Pricing Simulation
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="simulationForm">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Room Type</label>
                                    <select class="form-select" name="room_type_id" required>
                                        <option value="">Select Room Type</option>
                                        @foreach($roomTypes as $roomType)
                                            <option value="{{ $roomType->id }}">{{ $roomType->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Simulated Occupancy (%)</label>
                                    <input type="number" class="form-control" name="occupancy" min="0" max="100" step="0.1" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Base Price ($)</label>
                                    <input type="number" class="form-control" name="base_price" step="0.01" required>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="las la-play"></i> Run Simulation
                        </button>
                    </form>
                    
                    <div id="simulationResults" class="mt-4" style="display: none;">
                        <h6>Simulation Results</h6>
                        <div id="simulationContent"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Occupancy Trends Modal -->
    <div class="modal fade" id="trendsModal" tabindex="-1" aria-labelledby="trendsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="trendsModalLabel">
                        <i class="las la-chart-area"></i> Occupancy Trends
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="trendsContent">
                        <div class="text-center">
                            <div class="spinner-border" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmModalLabel">Confirm Action</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="confirmMessage"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmAction">Confirm</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
<style>
    .button-group {
        display: flex;
        gap: 0.25rem;
        flex-wrap: wrap;
    }
    
    .button-group .btn {
        padding: 0.25rem 0.5rem;
    }
    
    .table td {
        vertical-align: middle;
    }
    
    .badge {
        font-size: 0.75rem;
    }
    
    .border-left-primary { border-left: 4px solid #007bff !important; }
    .border-left-success { border-left: 4px solid #28a745 !important; }
    .border-left-warning { border-left: 4px solid #ffc107 !important; }
    .border-left-danger { border-left: 4px solid #dc3545 !important; }
    .border-left-info { border-left: 4px solid #17a2b8 !important; }
    .border-left-secondary { border-left: 4px solid #6c757d !important; }
</style>
@endpush

@push('script')
<script>
    $(document).ready(function() {
        // Initialize tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();
        
        // Simulation form submission
        $('#simulationForm').on('submit', function(e) {
            e.preventDefault();
            
            const formData = $(this).serialize();
            
            $.ajax({
                url: '{{ route("owner.pricing.demand.simulate") }}',
                method: 'POST',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function() {
                    $('#simulationResults').hide();
                    $('button[type="submit"]').prop('disabled', true).html('<i class="las la-spinner la-spin"></i> Running...');
                },
                success: function(response) {
                    if (response.success) {
                        let html = '<div class="alert alert-info">';
                        html += '<h6>Simulation Parameters:</h6>';
                        html += `<p>Room Type: ${response.data.room_type_name}<br>`;
                        html += `Occupancy: ${response.data.occupancy}%<br>`;
                        html += `Base Price: $${response.data.base_price}</p>`;
                        html += '</div>';
                        
                        html += '<div class="table-responsive"><table class="table table-sm">';
                        html += '<thead><tr><th>Rule</th><th>Triggered</th><th>Adjustment</th><th>Final Price</th></tr></thead><tbody>';
                        
                        response.data.rules.forEach(function(rule) {
                            html += `<tr class="${rule.triggered ? 'table-warning' : ''}">
                                <td>${rule.name}</td>
                                <td>${rule.triggered ? '<span class="badge bg-warning">Yes</span>' : '<span class="badge bg-secondary">No</span>'}</td>
                                <td>${rule.adjustment}</td>
                                <td class="fw-bold">$${rule.final_price}</td>
                            </tr>`;
                        });
                        
                        html += '</tbody></table></div>';
                        
                        html += `<div class="alert alert-success mt-3">
                            <h6>Final Result:</h6>
                            <p class="mb-0">Final Price: <strong>$${response.data.final_price}</strong> 
                            (${response.data.price_change > 0 ? '+' : ''}${response.data.price_change}% change)</p>
                        </div>`;
                        
                        $('#simulationContent').html(html);
                        $('#simulationResults').show();
                    } else {
                        alert('Error running simulation: ' + response.message);
                    }
                },
                error: function() {
                    alert('Error running simulation. Please try again.');
                },
                complete: function() {
                    $('button[type="submit"]').prop('disabled', false).html('<i class="las la-play"></i> Run Simulation');
                }
            });
        });
        
        // Bulk actions form
        $('#bulkActionForm').on('submit', function(e) {
            e.preventDefault();
            
            const formData = $(this).serialize();
            const action = $('select[name="action"]').val();
            
            let message = '';
            switch(action) {
                case 'activate':
                    message = 'Are you sure you want to activate the selected rules?';
                    break;
                case 'deactivate':
                    message = 'Are you sure you want to deactivate the selected rules?';
                    break;
                case 'delete':
                    message = 'Are you sure you want to delete the selected rules? This action cannot be undone.';
                    break;
            }
            
            $('#confirmMessage').text(message);
            $('#confirmModal').modal('show');
            
            $('#confirmAction').off('click').on('click', function() {
                $.ajax({
                    url: '{{ route("owner.pricing.demand.bulk.update") }}',
                    method: 'POST',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            location.reload();
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('Error performing bulk action. Please try again.');
                    }
                });
                
                $('#confirmModal').modal('hide');
            });
        });
        
        // Auto-refresh occupancy data every 5 minutes
        setInterval(function() {
            location.reload();
        }, 300000); // 5 minutes
    });
    
    function toggleStatus(ruleId) {
        $.ajax({
            url: `{{ route("owner.pricing.demand.toggle.active", ":id") }}`.replace(':id', ruleId),
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    location.reload();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                alert('Error toggling rule status. Please try again.');
            }
        });
    }
    
    function showOccupancyTrends(ruleId) {
        $('#trendsModal').modal('show');
        
        $.ajax({
            url: `{{ route("owner.pricing.demand.occupancy.trends", ":id") }}`.replace(':id', ruleId),
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    let html = '<canvas id="trendsChart" width="400" height="200"></canvas>';
                    $('#trendsContent').html(html);
                    
                    // Create chart with the data
                    // This would require Chart.js library
                    // For now, just show the data in a table
                    let tableHtml = '<div class="table-responsive"><table class="table table-sm">';
                    tableHtml += '<thead><tr><th>Date</th><th>Occupancy</th><th>Rule Triggered</th></tr></thead><tbody>';
                    
                    response.data.forEach(function(item) {
                        tableHtml += `<tr>
                            <td>${item.date}</td>
                            <td>${item.occupancy}%</td>
                            <td>${item.triggered ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>'}</td>
                        </tr>`;
                    });
                    
                    tableHtml += '</tbody></table></div>';
                    $('#trendsContent').html(tableHtml);
                } else {
                    $('#trendsContent').html('<div class="alert alert-warning">No trend data available</div>');
                }
            },
            error: function() {
                $('#trendsContent').html('<div class="alert alert-danger">Error loading trend data</div>');
            }
        });
    }
    
    function deleteRule(ruleId) {
        $('#confirmMessage').text('Are you sure you want to delete this demand pricing rule? This action cannot be undone.');
        $('#confirmModal').modal('show');
        
        $('#confirmAction').off('click').on('click', function() {
            $.ajax({
                url: `{{ route("owner.pricing.demand.destroy", ":id") }}`.replace(':id', ruleId),
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function() {
                    alert('Error deleting rule. Please try again.');
                }
            });
            
            $('#confirmModal').modal('hide');
        });
    }
</script>
@endpush