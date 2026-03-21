@extends('owner.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="las la-percentage"></i> Discount Rules
                    </h5>
                    <div class="d-flex gap-2">
                        <div class="dropdown">
                            <button class="btn btn-dark btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="las la-filter"></i> Filter Rules
                        </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('owner.pricing.discounts.index') }}">All Types</a></li>
                                <li><a class="dropdown-item" href="{{ route('owner.pricing.discounts.index', ['type' => 'early_bird']) }}">Early Bird</a></li>
                                <li><a class="dropdown-item" href="{{ route('owner.pricing.discounts.index', ['type' => 'last_minute']) }}">Last Minute</a></li>
                                <li><a class="dropdown-item" href="{{ route('owner.pricing.discounts.index', ['type' => 'group_booking']) }}">Group Booking</a></li>
                                <li><a class="dropdown-item" href="{{ route('owner.pricing.discounts.index', ['type' => 'length_of_stay']) }}">Length of Stay</a></li>
                                <li><a class="dropdown-item" href="{{ route('owner.pricing.discounts.index', ['type' => 'day_of_week']) }}">Day of Week</a></li>
                                <li><a class="dropdown-item" href="{{ route('owner.pricing.discounts.index', ['type' => 'booking_type']) }}">Booking Type</a></li>
                            </ul>
                        </div>
                        <button type="button" class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#testModal">
                            <i class="las la-vial"></i> Test Discount
                        </button>
                        <a href="{{ route('owner.pricing.discounts.create') }}" class="btn btn-primary btn-sm">
                            <i class="las la-plus"></i> Add Discount Rule
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>Rule Name</th>
                                    <th>Discount Type</th>
                                    <th>Room Types</th>
                                    <th>Discount Value</th>
                                    <th>Conditions</th>
                                    <th>Usage</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($discountRules as $rule)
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
                                            @php
                                                $typeColors = [
                                                    'early_bird' => 'success',
                                                    'last_minute' => 'warning',
                                                    'group_booking' => 'info',
                                                    'length_of_stay' => 'primary',
                                                    'day_of_week' => 'secondary',
                                                    'booking_type' => 'dark'
                                                ];
                                                $color = $typeColors[$rule->discount_type] ?? 'secondary';
                                            @endphp
                                            <span class="badge badge--{{ $color }}">
                                                {{ ucfirst(str_replace('_', ' ', $rule->discount_type)) }}
                                            </span>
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
                                                @if($rule->discount_type_value === 'percentage')
                                                    <span class="badge badge--success">{{ $rule->discount_value }}%</span>
                                                @else
                                                    <span class="badge badge--success">${{ number_format($rule->discount_value, 2) }}</span>
                                                @endif
                                                <br>
                                                <small class="text-muted">{{ ucfirst($rule->discount_type_value) }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="small">
                                                @if($rule->discount_type === 'early_bird' && $rule->conditions['days_in_advance'] ?? null)
                                                    <span class="badge badge--light">{{ $rule->conditions['days_in_advance'] }}+ days advance</span>
                                                @elseif($rule->discount_type === 'last_minute' && $rule->conditions['hours_before'] ?? null)
                                                    <span class="badge badge--light">{{ $rule->conditions['hours_before'] }} hours before</span>
                                                @elseif($rule->discount_type === 'group_booking' && $rule->conditions['minimum_rooms'] ?? null)
                                                    <span class="badge badge--light">{{ $rule->conditions['minimum_rooms'] }}+ rooms</span>
                                                @elseif($rule->discount_type === 'length_of_stay' && $rule->conditions['minimum_nights'] ?? null)
                                                    <span class="badge badge--light">{{ $rule->conditions['minimum_nights'] }}+ nights</span>
                                                @elseif($rule->discount_type === 'day_of_week' && $rule->conditions['days'] ?? null)
                                                    <span class="badge badge--light">{{ implode(', ', array_map('ucfirst', $rule->conditions['days'])) }}</span>
                                                @elseif($rule->discount_type === 'booking_type' && $rule->conditions['booking_types'] ?? null)
                                                    <span class="badge badge--light">{{ implode(', ', $rule->conditions['booking_types']) }}</span>
                                                @endif
                                                
                                                @if($rule->max_discount_amount)
                                                    <br><span class="badge badge--warning">Max: ${{ $rule->max_discount_amount }}</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                @if($rule->usage_limit)
                                                    <strong>{{ $rule->usage_count ?? 0 }}/{{ $rule->usage_limit }}</strong>
                                                    <br>
                                                    @php
                                                        $usagePercent = $rule->usage_limit > 0 ? (($rule->usage_count ?? 0) / $rule->usage_limit) * 100 : 0;
                                                    @endphp
                                                    <div class="progress" style="height: 4px;">
                                                        <div class="progress-bar bg-{{ $usagePercent >= 90 ? 'danger' : ($usagePercent >= 70 ? 'warning' : 'success') }}" 
                                                             style="width: {{ $usagePercent }}%"></div>
                                                    </div>
                                                @else
                                                    <span class="text-muted">Unlimited</span>
                                                    @if($rule->usage_count)
                                                        <br><small>Used: {{ $rule->usage_count }}</small>
                                                    @endif
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @if($rule->is_active)
                                                <span class="badge badge--success">Active</span>
                                                @if($rule->valid_from && $rule->valid_from > now())
                                                    <br><span class="badge badge--warning">Scheduled</span>
                                                @elseif($rule->valid_until && $rule->valid_until < now())
                                                    <br><span class="badge badge--danger">Expired</span>
                                                @endif
                                            @else
                                                <span class="badge badge--secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="button-group">
                                                <a href="{{ route('owner.pricing.discounts.show', $rule->id) }}" class="btn btn-sm btn-dark" data-bs-toggle="tooltip" title="View Details">
                                                    <i class="las la-eye"></i>
                                                </a>
                                                <a href="{{ route('owner.pricing.discounts.edit', $rule->id) }}" class="btn btn-sm btn-dark" data-bs-toggle="tooltip" title="Edit">
                                                    <i class="las la-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-dark" onclick="testDiscount({{ $rule->id }})" data-bs-toggle="tooltip" title="Test Discount">
                                            <i class="las la-vial"></i>
                                        </button>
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
                                        <td colspan="8" class="text-center">
                                            <div class="py-4">
                                                <i class="las la-percentage text-muted" style="font-size: 3rem;"></i>
                                                <p class="text-muted mt-2">No discount rules found</p>
                                                <a href="{{ route('owner.pricing.discounts.create') }}" class="btn btn-primary btn-sm">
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
                @if($discountRules->hasPages())
                    <div class="card-footer">
                        {{ paginateLinks($discountRules) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Discount Statistics -->
    <div class="row mt-4">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="las la-chart-pie"></i> Discount Statistics
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @php
                            $stats = [
                                'total_rules' => $discountRules->total(),
                                'active_rules' => $discountRules->where('is_active', true)->count(),
                                'total_usage' => $discountRules->sum('usage_count'),
                                'avg_discount' => $discountRules->avg('discount_value')
                            ];
                        @endphp
                        
                        <div class="col-md-3">
                            <div class="card border-left-primary">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h6 class="card-title">Total Rules</h6>
                                            <h4 class="text-primary">{{ $stats['total_rules'] }}</h4>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="las la-list text-primary" style="font-size: 2rem;"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="card border-left-success">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h6 class="card-title">Active Rules</h6>
                                            <h4 class="text-success">{{ $stats['active_rules'] }}</h4>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="las la-check-circle text-success" style="font-size: 2rem;"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="card border-left-info">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h6 class="card-title">Total Usage</h6>
                                            <h4 class="text-info">{{ number_format($stats['total_usage']) }}</h4>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="las la-users text-info" style="font-size: 2rem;"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="card border-left-warning">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h6 class="card-title">Avg. Discount</h6>
                                            <h4 class="text-warning">{{ number_format($stats['avg_discount'], 1) }}%</h4>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="las la-percentage text-warning" style="font-size: 2rem;"></i>
                                        </div>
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
    @if($discountRules->count() > 0)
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
                                        @foreach($discountRules as $rule)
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
                                        <option value="reset_usage">Reset Usage</option>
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

    <!-- Test Discount Modal -->
    <div class="modal fade" id="testModal" tabindex="-1" aria-labelledby="testModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="testModalLabel">
                        <i class="las la-calculator"></i> Test Discount Calculation
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="testForm">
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
                                    <label class="form-label">Base Price ($)</label>
                                    <input type="number" class="form-control" name="base_price" step="0.01" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Check-in Date</label>
                                    <input type="date" class="form-control" name="checkin_date" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Check-out Date</label>
                                    <input type="date" class="form-control" name="checkout_date" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Number of Rooms</label>
                                    <input type="number" class="form-control" name="rooms" min="1" value="1" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Booking Type</label>
                                    <select class="form-select" name="booking_type">
                                        <option value="online">Online</option>
                                        <option value="phone">Phone</option>
                                        <option value="walk_in">Walk-in</option>
                                        <option value="corporate">Corporate</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Booking Date</label>
                                    <input type="date" class="form-control" name="booking_date" value="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="las la-calculator"></i> Calculate Discounts
                        </button>
                    </form>
                    
                    <div id="testResults" class="mt-4" style="display: none;">
                        <h6>Discount Calculation Results</h6>
                        <div id="testContent"></div>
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
    
    .progress {
        height: 4px;
        border-radius: 2px;
    }
</style>
@endpush

@push('script')
<script>
    $(document).ready(function() {
        // Initialize tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();
        
        // Test form submission
        $('#testForm').on('submit', function(e) {
            e.preventDefault();
            
            const formData = $(this).serialize();
            
            $.ajax({
                url: '{{ route("owner.pricing.discounts.test.calculation") }}',
                method: 'POST',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function() {
                    $('#testResults').hide();
                    $('button[type="submit"]').prop('disabled', true).html('<i class="las la-spinner la-spin"></i> Calculating...');
                },
                success: function(response) {
                    if (response.success) {
                        let html = '<div class="alert alert-info">';
                        html += '<h6>Test Parameters:</h6>';
                        html += `<p>Base Price: $${response.data.base_price}<br>`;
                        html += `Nights: ${response.data.nights}<br>`;
                        html += `Rooms: ${response.data.rooms}</p>`;
                        html += '</div>';
                        
                        if (response.data.applicable_discounts.length > 0) {
                            html += '<div class="table-responsive"><table class="table table-sm">';
                            html += '<thead><tr><th>Discount Rule</th><th>Type</th><th>Discount</th><th>Amount</th></tr></thead><tbody>';
                            
                            let totalDiscount = 0;
                            response.data.applicable_discounts.forEach(function(discount) {
                                html += `<tr>
                                    <td>${discount.name}</td>
                                    <td><span class="badge bg-primary">${discount.type}</span></td>
                                    <td>${discount.discount_display}</td>
                                    <td class="text-success">-$${discount.amount}</td>
                                </tr>`;
                                totalDiscount += parseFloat(discount.amount);
                            });
                            
                            html += '</tbody></table></div>';
                            
                            html += `<div class="alert alert-success">
                                <h6>Final Result:</h6>
                                <p class="mb-0">
                                    Original Price: <strong>$${response.data.original_total}</strong><br>
                                    Total Discount: <strong class="text-success">-$${totalDiscount.toFixed(2)}</strong><br>
                                    Final Price: <strong class="text-primary">$${response.data.final_price}</strong>
                                    <span class="text-success">(${response.data.savings_percentage}% savings)</span>
                                </p>
                            </div>`;
                        } else {
                            html += '<div class="alert alert-warning">No applicable discounts found for the given parameters.</div>';
                        }
                        
                        $('#testContent').html(html);
                        $('#testResults').show();
                    } else {
                        alert('Error calculating discounts: ' + response.message);
                    }
                },
                error: function() {
                    alert('Error calculating discounts. Please try again.');
                },
                complete: function() {
                    $('button[type="submit"]').prop('disabled', false).html('<i class="las la-calculator"></i> Calculate Discounts');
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
                case 'reset_usage':
                    message = 'Are you sure you want to reset the usage count for the selected rules?';
                    break;
                case 'delete':
                    message = 'Are you sure you want to delete the selected rules? This action cannot be undone.';
                    break;
            }
            
            $('#confirmMessage').text(message);
            $('#confirmModal').modal('show');
            
            $('#confirmAction').off('click').on('click', function() {
                $.ajax({
                    url: '{{ route("owner.pricing.discounts.bulk.update") }}',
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
            url: `{{ route("owner.pricing.discounts.toggle.active", ":id") }}`.replace(':id', ruleId),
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
    
    function testDiscount(ruleId) {
        // Pre-fill the test form with this specific rule
        $('#testModal').modal('show');
        // You could add logic here to focus on testing this specific rule
    }
    
    function duplicateRule(ruleId) {
        $.ajax({
            url: `{{ route("owner.pricing.discounts.duplicate", ":id") }}`.replace(':id', ruleId),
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
        $('#confirmMessage').text('Are you sure you want to delete this discount rule? This action cannot be undone.');
        $('#confirmModal').modal('show');
        
        $('#confirmAction').off('click').on('click', function() {
            $.ajax({
                url: `{{ route("owner.pricing.discounts.destroy", ":id") }}`.replace(':id', ruleId),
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