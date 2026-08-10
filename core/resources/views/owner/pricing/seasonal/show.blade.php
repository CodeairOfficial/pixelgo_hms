@extends('owner.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="las la-calendar-alt"></i> Seasonal Pricing Rules
                    </h5>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#previewModal">
                            <i class="las la-eye"></i> Preview Pricing
                        </button>
                        <a href="{{ route('owner.pricing.seasonal.create') }}" class="btn btn-primary btn-sm">
                            <i class="las la-plus"></i> Add Seasonal Rule
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>Rule Name</th>
                                    <th>Season Period</th>
                                    <th>Room Types</th>
                                    <th>Adjustment</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($seasonalRules as $rule)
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
                                            <div>
                                                <strong>{{ $rule->start_date->format('M d') }} - {{ $rule->end_date->format('M d, Y') }}</strong>
                                                <br>
                                                <small class="text-muted">
                                                    @if($rule->start_date <= now() && $rule->end_date >= now())
                                                        <span class="badge badge--success">Active Now</span>
                                                    @elseif($rule->start_date > now())
                                                        <span class="badge badge--warning">Upcoming</span>
                                                    @else
                                                        <span class="badge badge--secondary">Expired</span>
                                                    @endif
                                                </small>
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
                                            @else
                                                <span class="badge badge--warning">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="button-group">
                                                <a href="{{ route('owner.pricing.seasonal.show', $rule->id) }}" class="btn btn-sm btn-dark" data-bs-toggle="tooltip" title="View Details">
                                            <i class="las la-eye"></i>
                                        </a>
                                        <a href="{{ route('owner.pricing.seasonal.edit', $rule->id) }}" class="btn btn-sm btn-dark" data-bs-toggle="tooltip" title="Edit">
                                            <i class="las la-edit"></i>
                                        </a>
                                                <button type="button" class="btn btn-sm btn-{{ $rule->is_active ? 'warning' : 'success' }}" onclick="toggleStatus({{ $rule->id }})" data-bs-toggle="tooltip" title="{{ $rule->is_active ? 'Deactivate' : 'Activate' }}">
                                                    <i class="las la-{{ $rule->is_active ? 'pause' : 'play' }}"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-dark" onclick="duplicateRule({{ $rule->id }})" data-bs-toggle="tooltip" title="Duplicate">
                                                    <i class="las la-copy"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger" onclick="deleteRule({{ $rule->id }})" data-bs-toggle="tooltip" title="Delete">
                                                    <i class="las la-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            <div class="py-4">
                                                <i class="las la-calendar-alt text-muted" style="font-size: 3rem;"></i>
                                                <p class="text-muted mt-2">No seasonal pricing rules found</p>
                                                <a href="{{ route('owner.pricing.seasonal.create') }}" class="btn btn-primary btn-sm">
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
                @if($seasonalRules->hasPages())
                    <div class="card-footer">
                        {{ paginateLinks($seasonalRules) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Bulk Actions -->
    @if($seasonalRules->count() > 0)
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
                                        @foreach($seasonalRules as $rule)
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

    <!-- Preview Modal -->
    <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewModalLabel">
                        <i class="las la-eye"></i> Seasonal Pricing Preview
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="previewForm">
                        <div class="row">
                            <div class="col-md-6">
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
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Date Range</label>
                                    <input type="text" class="form-control" name="date_range" placeholder="Select date range" required>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="las la-search"></i> Generate Preview
                        </button>
                    </form>
                    
                    <div id="previewResults" class="mt-4" style="display: none;">
                        <h6>Pricing Preview Results</h6>
                        <div id="previewContent"></div>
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
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">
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
</style>
@endpush

@push('script')
<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();
        
        // Initialize date range picker
        $('input[name="date_range"]').daterangepicker({
            locale: {
                format: 'YYYY-MM-DD'
            }
        });
        
        // Preview form submission
        $('#previewForm').on('submit', function(e) {
            e.preventDefault();
            
            const formData = $(this).serialize();
            
            $.ajax({
                url: '{{ route("owner.pricing.preview") }}',
                method: 'POST',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function() {
                    $('#previewResults').hide();
                    $('button[type="submit"]').prop('disabled', true).html('<i class="las la-spinner la-spin"></i> Generating...');
                },
                success: function(response) {
                    if (response.success) {
                        let html = '<div class="table-responsive"><table class="table table-sm">';
                        html += '<thead><tr><th>Date</th><th>Base Price</th><th>Adjusted Price</th><th>Applied Rules</th></tr></thead><tbody>';
                        
                        response.data.forEach(function(item) {
                            html += `<tr>
                                <td>${item.date}</td>
                                <td>$${item.base_price}</td>
                                <td class="fw-bold text-primary">$${item.adjusted_price}</td>
                                <td>`;
                            
                            if (item.applied_rules && item.applied_rules.length > 0) {
                                item.applied_rules.forEach(function(rule) {
                                    html += `<span class="badge bg-primary me-1">${rule.name}</span>`;
                                });
                            } else {
                                html += '<span class="text-muted">No rules</span>';
                            }
                            
                            html += '</td></tr>';
                        });
                        
                        html += '</tbody></table></div>';
                        $('#previewContent').html(html);
                        $('#previewResults').show();
                    } else {
                        alert('Error generating preview: ' + response.message);
                    }
                },
                error: function() {
                    alert('Error generating preview. Please try again.');
                },
                complete: function() {
                    $('button[type="submit"]').prop('disabled', false).html('<i class="las la-search"></i> Generate Preview');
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
                    url: '{{ route("owner.pricing.seasonal.bulk.update") }}',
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
    });
    
    function toggleStatus(ruleId) {
        $.ajax({
            url: `{{ route("owner.pricing.seasonal.toggle.active", ":id") }}`.replace(':id', ruleId),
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
    
    function duplicateRule(ruleId) {
        $.ajax({
            url: `{{ route("owner.pricing.seasonal.duplicate", ":id") }}`.replace(':id', ruleId),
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
                alert('Error duplicating rule. Please try again.');
            }
        });
    }
    
    function deleteRule(ruleId) {
        $('#confirmMessage').text('Are you sure you want to delete this seasonal pricing rule? This action cannot be undone.');
        $('#confirmModal').modal('show');
        
        $('#confirmAction').off('click').on('click', function() {
            $.ajax({
                url: `{{ route("owner.pricing.seasonal.destroy", ":id") }}`.replace(':id', ruleId),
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