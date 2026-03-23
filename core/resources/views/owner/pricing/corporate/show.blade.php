@extends('owner.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="las la-building"></i> Corporate Rates
                    </h5>
                    <div class="d-flex gap-2">
                        <div class="dropdown">
                            <button class="btn btn-dark btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="las la-filter"></i> Filter Rates
                        </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('owner.pricing.corporate.index') }}">All Rates</a></li>
                                <li><a class="dropdown-item" href="{{ route('owner.pricing.corporate.index', ['status' => 'active']) }}">Active</a></li>
                                <li><a class="dropdown-item" href="{{ route('owner.pricing.corporate.index', ['status' => 'inactive']) }}">Inactive</a></li>
                                <li><a class="dropdown-item" href="{{ route('owner.pricing.corporate.index', ['status' => 'expiring']) }}">Expiring Soon</a></li>
                                <li><a class="dropdown-item" href="{{ route('owner.pricing.corporate.index', ['status' => 'expired']) }}">Expired</a></li>
                            </ul>
                        </div>
                        <button type="button" class="btn btn-dark btn-sm" onclick="showExpiringRates()">
                            <i class="las la-exclamation-triangle"></i> Expiring Soon
                        </button>
                        <a href="{{ route('owner.pricing.corporate.create') }}" class="btn btn-primary btn-sm">
                            <i class="las la-plus"></i> Add Corporate Rate
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>Company</th>
                                    <th>Rate Type</th>
                                    <th>Room Types</th>
                                    <th>Rate Value</th>
                                    <th>Contract Period</th>
                                    <th>Usage</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($corporateRates as $rate)
                                    <tr>
                                        <td>
                                            <div>
                                                <strong>{{ $rate->company_name }}</strong>
                                                @if($rate->contact_person)
                                                    <br><small class="text-muted">{{ $rate->contact_person }}</small>
                                                @endif
                                                @if($rate->contact_email)
                                                    <br><small class="text-muted">{{ $rate->contact_email }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @php
                                                $typeColors = [
                                                    'percentage_discount' => 'success',
                                                    'fixed_discount' => 'info',
                                                    'fixed_rate' => 'primary',
                                                    'negotiated_rate' => 'warning'
                                                ];
                                                $color = $typeColors[$rate->rate_type] ?? 'secondary';
                                            @endphp
                                            <span class="badge badge--{{ $color }}">
                                                {{ ucfirst(str_replace('_', ' ', $rate->rate_type)) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($rate->room_type_id)
                                                <span class="badge badge--primary">{{ $rate->roomType->name }}</span>
                                            @else
                                                <span class="badge badge--info">All Room Types</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div>
                                                @if($rate->rate_type === 'percentage_discount')
                                                    <span class="badge badge--success">{{ $rate->rate_value }}% OFF</span>
                                                @elseif($rate->rate_type === 'fixed_discount')
                                                    <span class="badge badge--info">${{ number_format($rate->rate_value, 2) }} OFF</span>
                                                @else
                                                    <span class="badge badge--primary">${{ number_format($rate->rate_value, 2) }}</span>
                                                @endif
                                                
                                                @if($rate->minimum_stay)
                                                    <br><small class="text-muted">Min {{ $rate->minimum_stay }} nights</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $rate->contract_start_date ? $rate->contract_start_date->format('M d, Y') : 'N/A' }}</strong>
                                                <br>
                                                <small class="text-muted">to</small>
                                                <br>
                                                <strong>{{ $rate->contract_end_date ? $rate->contract_end_date->format('M d, Y') : 'N/A' }}</strong>
                                                
                                                @if($rate->contract_end_date)
                                                    @php
                                                        $daysUntilExpiry = now()->diffInDays($rate->contract_end_date, false);
                                                    @endphp
                                                    @if($daysUntilExpiry < 0)
                                                        <br><span class="badge badge--danger">Expired</span>
                                                    @elseif($daysUntilExpiry <= 30)
                                                        <br><span class="badge badge--warning">{{ $daysUntilExpiry }} days left</span>
                                                    @endif
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                @if($rate->usage_limit)
                                                    <strong>{{ $rate->usage_count ?? 0 }}/{{ $rate->usage_limit }}</strong>
                                                    <br>
                                                    @php
                                                        $usagePercent = $rate->usage_limit > 0 ? (($rate->usage_count ?? 0) / $rate->usage_limit) * 100 : 0;
                                                    @endphp
                                                    <div class="progress" style="height: 4px;">
                                                        <div class="progress-bar bg-{{ $usagePercent >= 90 ? 'danger' : ($usagePercent >= 70 ? 'warning' : 'success') }}" 
                                                             style="width: {{ $usagePercent }}%"></div>
                                                    </div>
                                                @else
                                                    <span class="text-muted">Unlimited</span>
                                                    @if($rate->usage_count)
                                                        <br><small>Used: {{ $rate->usage_count }}</small>
                                                    @endif
                                                @endif
                                                
                                                @if($rate->last_used_at)
                                                    <br><small class="text-muted">Last used: {{ $rate->last_used_at->diffForHumans() }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @if($rate->is_active)
                                                @if($rate->contract_end_date && $rate->contract_end_date < now())
                                                    <span class="badge badge--danger">Expired</span>
                                                @elseif($rate->contract_start_date && $rate->contract_start_date > now())
                                                    <span class="badge badge--warning">Scheduled</span>
                                                @else
                                                    <span class="badge badge--success">Active</span>
                                                @endif
                                            @else
                                                <span class="badge badge--secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="button-group">
                                                <a href="{{ route('owner.pricing.corporate.show', $rate->id) }}" class="btn btn-sm btn-dark" data-bs-toggle="tooltip" title="View Details">
                                            <i class="las la-eye"></i>
                                        </a>
                                        <a href="{{ route('owner.pricing.corporate.edit', $rate->id) }}" class="btn btn-sm btn-dark" data-bs-toggle="tooltip" title="Edit">
                                            <i class="las la-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-dark" onclick="previewRate({{ $rate->id }})" data-bs-toggle="tooltip" title="Preview Rate">
                                            <i class="las la-calculator"></i>
                                        </button>
                                                @if($rate->contract_end_date && $rate->contract_end_date->diffInDays(now()) <= 30)
                                                    <button type="button" class="btn btn-sm btn-success" onclick="renewContract({{ $rate->id }})" data-bs-toggle="tooltip" title="Renew Contract">
                                                        <i class="las la-redo"></i>
                                                    </button>
                                                @endif
                                                <button type="button" class="btn btn-sm btn-{{ $rate->is_active ? 'warning' : 'success' }}" onclick="toggleStatus({{ $rate->id }})" data-bs-toggle="tooltip" title="{{ $rate->is_active ? 'Deactivate' : 'Activate' }}">
                                                    <i class="las la-{{ $rate->is_active ? 'pause' : 'play' }}"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger" onclick="deleteRate({{ $rate->id }})" data-bs-toggle="tooltip" title="Delete">
                                                    <i class="las la-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">
                                            <div class="py-4">
                                                <i class="las la-building text-muted" style="font-size: 3rem;"></i>
                                                <p class="text-muted mt-2">No corporate rates found</p>
                                                <a href="{{ route('owner.pricing.corporate.create') }}" class="btn btn-primary btn-sm">
                                                    <i class="las la-plus"></i> Create Your First Corporate Rate
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($corporateRates->hasPages())
                    <div class="card-footer">
                        {{ paginateLinks($corporateRates) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Corporate Rate Statistics -->
    <div class="row mt-4">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="las la-chart-bar"></i> Corporate Rate Statistics
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @php
                            $stats = [
                                'total_rates' => $corporateRates->total(),
                                'active_rates' => $corporateRates->where('is_active', true)->count(),
                                'total_companies' => $corporateRates->unique('company_name')->count(),
                                'expiring_soon' => $corporateRates->filter(function($rate) {
                                    return $rate->contract_end_date && $rate->contract_end_date->diffInDays(now()) <= 30;
                                })->count()
                            ];
                        @endphp
                        
                        <div class="col-md-3">
                            <div class="card border-left-primary">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h6 class="card-title">Total Rates</h6>
                                            <h4 class="text-primary">{{ $stats['total_rates'] }}</h4>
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
                                            <h6 class="card-title">Active Rates</h6>
                                            <h4 class="text-success">{{ $stats['active_rates'] }}</h4>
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
                                            <h6 class="card-title">Companies</h6>
                                            <h4 class="text-info">{{ $stats['total_companies'] }}</h4>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="las la-building text-info" style="font-size: 2rem;"></i>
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
                                            <h6 class="card-title">Expiring Soon</h6>
                                            <h4 class="text-warning">{{ $stats['expiring_soon'] }}</h4>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="las la-exclamation-triangle text-warning" style="font-size: 2rem;"></i>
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

    <!-- Company Search & Management -->
    <div class="row mt-4">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="las la-search"></i> Company Management
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Search Companies</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="companySearch" placeholder="Enter company name...">
                                    <button class="btn btn-dark" type="button" onclick="searchCompanies()">
                            <i class="las la-search"></i>
                        </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Quick Actions</label>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-dark btn-sm" onclick="showCompanyList()">
                                        <i class="las la-list"></i> All Companies
                                    </button>
                                    <button type="button" class="btn btn-dark btn-sm" onclick="showExpiringRates()">
                                        <i class="las la-clock"></i> Expiring Contracts
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div id="searchResults" style="display: none;">
                        <h6>Search Results</h6>
                        <div id="searchContent"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Actions -->
    @if($corporateRates->count() > 0)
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
                                    <label class="form-label">Select Rates</label>
                                    <select class="form-select" name="rate_ids[]" multiple required>
                                        @foreach($corporateRates as $rate)
                                            <option value="{{ $rate->id }}">{{ $rate->company_name }} - {{ $rate->rate_type }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Action</label>
                                    <select class="form-select" name="action" required>
                                        <option value="">Select Action</option>
                                        <option value="activate">Activate</option>
                                        <option value="deactivate">Deactivate</option>
                                        <option value="extend_contract">Extend Contract</option>
                                        <option value="reset_usage">Reset Usage</option>
                                        <option value="delete">Delete</option>
                                    </select>
                                </div>
                                <div class="col-md-2" id="extendDaysField" style="display: none;">
                                    <label class="form-label">Extend by (days)</label>
                                    <input type="number" class="form-control" name="extend_days" min="1" value="365">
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

    <!-- Rate Preview Modal -->
    <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewModalLabel">
                        <i class="las la-calculator"></i> Corporate Rate Preview
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="previewForm">
                        <input type="hidden" name="rate_id" id="previewRateId">
                        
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
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="las la-calculator"></i> Calculate Corporate Rate
                        </button>
                    </form>
                    
                    <div id="previewResults" class="mt-4" style="display: none;">
                        <h6>Rate Calculation Results</h6>
                        <div id="previewContent"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Expiring Rates Modal -->
    <div class="modal fade" id="expiringModal" tabindex="-1" aria-labelledby="expiringModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="expiringModalLabel">
                        <i class="las la-exclamation-triangle"></i> Expiring Corporate Rates
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="expiringContent">
                        <div class="text-center">
                            <i class="las la-spinner la-spin" style="font-size: 2rem;"></i>
                            <p>Loading expiring rates...</p>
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
        
        // Show/hide extend days field based on action selection
        $('select[name="action"]').on('change', function() {
            if ($(this).val() === 'extend_contract') {
                $('#extendDaysField').show();
            } else {
                $('#extendDaysField').hide();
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
                    $('button[type="submit"]').prop('disabled', true).html('<i class="las la-spinner la-spin"></i> Calculating...');
                },
                success: function(response) {
                    if (response.success) {
                        let html = '<div class="alert alert-info">';
                        html += '<h6>Rate Details:</h6>';
                        html += `<p><strong>Company:</strong> ${response.data.company_name}<br>`;
                        html += `<strong>Rate Type:</strong> ${response.data.rate_type}<br>`;
                        html += `<strong>Base Price:</strong> $${response.data.base_price}<br>`;
                        html += `<strong>Nights:</strong> ${response.data.nights}<br>`;
                        html += `<strong>Rooms:</strong> ${response.data.rooms}</p>`;
                        html += '</div>';
                        
                        html += `<div class="alert alert-success">
                            <h6>Corporate Rate Calculation:</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Original Total:</strong> $${response.data.original_total}</p>
                                    <p class="mb-1"><strong>Corporate Discount:</strong> <span class="text-success">-$${response.data.discount_amount}</span></p>
                                    <p class="mb-0"><strong>Final Price:</strong> <span class="text-primary h5">$${response.data.final_price}</span></p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Savings:</strong> <span class="text-success">${response.data.savings_percentage}%</span></p>
                                    <p class="mb-1"><strong>Rate Applied:</strong> ${response.data.rate_description}</p>
                                    ${response.data.minimum_stay ? `<p class="mb-0"><strong>Min Stay:</strong> ${response.data.minimum_stay} nights</p>` : ''}
                                </div>
                            </div>
                        </div>`;
                        
                        if (response.data.notes) {
                            html += `<div class="alert alert-warning">
                                <h6>Notes:</h6>
                                <p class="mb-0">${response.data.notes}</p>
                            </div>`;
                        }
                        
                        $('#previewContent').html(html);
                        $('#previewResults').show();
                    } else {
                        alert('Error calculating corporate rate: ' + response.message);
                    }
                },
                error: function() {
                    alert('Error calculating corporate rate. Please try again.');
                },
                complete: function() {
                    $('button[type="submit"]').prop('disabled', false).html('<i class="las la-calculator"></i> Calculate Corporate Rate');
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
                    message = 'Are you sure you want to activate the selected corporate rates?';
                    break;
                case 'deactivate':
                    message = 'Are you sure you want to deactivate the selected corporate rates?';
                    break;
                case 'extend_contract':
                    message = 'Are you sure you want to extend the contracts for the selected rates?';
                    break;
                case 'reset_usage':
                    message = 'Are you sure you want to reset the usage count for the selected rates?';
                    break;
                case 'delete':
                    message = 'Are you sure you want to delete the selected corporate rates? This action cannot be undone.';
                    break;
            }
            
            $('#confirmMessage').text(message);
            $('#confirmModal').modal('show');
            
            $('#confirmAction').off('click').on('click', function() {
                $.ajax({
                    url: '{{ route("owner.pricing.corporate.bulk.update") }}',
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
    
    function toggleStatus(rateId) {
        $.ajax({
            url: `{{ route("owner.pricing.corporate.toggle.active", ":id") }}`.replace(':id', rateId),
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
                alert('Error toggling rate status. Please try again.');
            }
        });
    }
    
    function previewRate(rateId) {
        $('#previewRateId').val(rateId);
        $('#previewModal').modal('show');
    }
    
    function renewContract(rateId) {
        $('#confirmMessage').text('Are you sure you want to renew this corporate contract? This will extend the contract by 1 year from the current end date.');
        $('#confirmModal').modal('show');
        
        $('#confirmAction').off('click').on('click', function() {
            $.ajax({
                url: `{{ route("owner.pricing.corporate.renew", ":id") }}`.replace(':id', rateId),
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
                    alert('Error renewing contract. Please try again.');
                }
            });
            
            $('#confirmModal').modal('hide');
        });
    }
    
    function deleteRate(rateId) {
        $('#confirmMessage').text('Are you sure you want to delete this corporate rate? This action cannot be undone.');
        $('#confirmModal').modal('show');
        
        $('#confirmAction').off('click').on('click', function() {
            $.ajax({
                url: `{{ route("owner.pricing.corporate.destroy", ":id") }}`.replace(':id', rateId),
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
                    alert('Error deleting rate. Please try again.');
                }
            });
            
            $('#confirmModal').modal('hide');
        });
    }
    
    function searchCompanies() {
        const query = $('#companySearch').val();
        
        if (!query.trim()) {
            alert('Please enter a company name to search.');
            return;
        }
        
        $.ajax({
            url: '{{ route("owner.pricing.corporate.search") }}',
            method: 'GET',
            data: { query: query },
            success: function(response) {
                if (response.success) {
                    let html = '<div class="table-responsive"><table class="table table-sm">';
                    html += '<thead><tr><th>Company</th><th>Active Rates</th><th>Total Usage</th><th>Actions</th></tr></thead><tbody>';
                    
                    response.data.forEach(function(company) {
                        html += `<tr>
                            <td><strong>${company.company_name}</strong></td>
                            <td><span class="badge bg-success">${company.active_rates_count}</span></td>
                            <td>${company.total_usage}</td>
                            <td>
                                <a href="{{ route('owner.pricing.corporate.index') }}?company=${encodeURIComponent(company.company_name)}" class="btn btn-sm btn-dark">View Rates</a>
                            </td>
                        </tr>`;
                    });
                    
                    html += '</tbody></table></div>';
                    
                    $('#searchContent').html(html);
                    $('#searchResults').show();
                } else {
                    $('#searchContent').html('<div class="alert alert-warning">No companies found matching your search.</div>');
                    $('#searchResults').show();
                }
            },
            error: function() {
                alert('Error searching companies. Please try again.');
            }
        });
    }
    
    function showExpiringRates() {
        $('#expiringModal').modal('show');
        
        $.ajax({
            url: '{{ route("owner.pricing.corporate.expiring") }}',
            method: 'GET',
            success: function(response) {
                if (response.success && response.data.length > 0) {
                    let html = '<div class="table-responsive"><table class="table">';
                    html += '<thead><tr><th>Company</th><th>Rate Type</th><th>Expires</th><th>Days Left</th><th>Actions</th></tr></thead><tbody>';
                    
                    response.data.forEach(function(rate) {
                        const daysLeft = Math.max(0, rate.days_until_expiry);
                        const badgeClass = daysLeft <= 7 ? 'danger' : (daysLeft <= 30 ? 'warning' : 'info');
                        
                        html += `<tr>
                            <td><strong>${rate.company_name}</strong></td>
                            <td><span class="badge bg-primary">${rate.rate_type}</span></td>
                            <td>${rate.contract_end_date}</td>
                            <td><span class="badge bg-${badgeClass}">${daysLeft} days</span></td>
                            <td>
                                <button class="btn btn-sm btn-success" onclick="renewContract(${rate.id})">
                                    <i class="las la-redo"></i> Renew
                                </button>
                                <a href="{{ route('owner.pricing.corporate.edit', ':id') }}".replace(':id', ${rate.id}) class="btn btn-sm btn-dark">
                                    <i class="las la-edit"></i> Edit
                                </a>
                            </td>
                        </tr>`;
                    });
                    
                    html += '</tbody></table></div>';
                    $('#expiringContent').html(html);
                } else {
                    $('#expiringContent').html('<div class="alert alert-success text-center"><i class="las la-check-circle" style="font-size: 3rem;"></i><p class="mt-2">No corporate rates expiring soon!</p></div>');
                }
            },
            error: function() {
                $('#expiringContent').html('<div class="alert alert-danger">Error loading expiring rates. Please try again.</div>');
            }
        });
    }
    
    function showCompanyList() {
        $.ajax({
            url: '{{ route("owner.pricing.corporate.companies") }}',
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    let html = '<div class="table-responsive"><table class="table table-sm">';
                    html += '<thead><tr><th>Company</th><th>Contact</th><th>Active Rates</th><th>Total Usage</th><th>Actions</th></tr></thead><tbody>';
                    
                    response.data.forEach(function(company) {
                        html += `<tr>
                            <td><strong>${company.company_name}</strong></td>
                            <td>${company.contact_person || 'N/A'}<br><small class="text-muted">${company.contact_email || ''}</small></td>
                            <td><span class="badge bg-success">${company.active_rates_count}</span></td>
                            <td>${company.total_usage}</td>
                            <td>
                                <a href="{{ route('owner.pricing.corporate.index') }}?company=${encodeURIComponent(company.company_name)}" class="btn btn-sm btn-dark">View Rates</a>
                            </td>
                        </tr>`;
                    });
                    
                    html += '</tbody></table></div>';
                    
                    $('#searchContent').html(html);
                    $('#searchResults').show();
                } else {
                    $('#searchContent').html('<div class="alert alert-warning">No companies found.</div>');
                    $('#searchResults').show();
                }
            },
            error: function() {
                alert('Error loading company list. Please try again.');
            }
        });
    }
</script>
@endpush