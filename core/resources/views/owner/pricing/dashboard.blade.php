@extends('owner.layouts.app')

@section('panel')
    <div class="row gy-4">
        <!-- Pricing Overview Cards -->
        <div class="col-xxl-3 col-sm-6">
            <x-widget 
                color="primary" 
                icon="las la-calendar-alt" 
                overlay_icon="0" 
                cover_cursor="1" 
                link="owner.pricing.seasonal.index" 
                style="2" 
                title="Seasonal Rules" 
                value="{{ $stats['seasonal_rules'] ?? 0 }}" 
            />
        </div>
        
        <div class="col-xxl-3 col-sm-6">
            <x-widget 
                color="success" 
                icon="las la-chart-line" 
                overlay_icon="0" 
                cover_cursor="1" 
                link="owner.pricing.demand.index" 
                style="2" 
                title="Demand Rules" 
                value="{{ $stats['demand_rules'] ?? 0 }}" 
            />
        </div>
        
        <div class="col-xxl-3 col-sm-6">
            <x-widget 
                color="warning" 
                icon="las la-percentage" 
                overlay_icon="0" 
                cover_cursor="1" 
                link="owner.pricing.discounts.index" 
                style="2" 
                title="Discount Rules" 
                value="{{ $stats['discount_rules'] ?? 0 }}" 
            />
        </div>
        
        <div class="col-xxl-3 col-sm-6">
            <x-widget 
                color="info" 
                icon="las la-building" 
                overlay_icon="0" 
                cover_cursor="1" 
                link="owner.pricing.corporate.index" 
                style="2" 
                title="Corporate Rates" 
                value="{{ $stats['corporate_rates'] ?? 0 }}" 
            />
        </div>
    </div>

    <div class="row gy-4 mt-4">
        <!-- Pricing Actions -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="las la-cogs"></i> Pricing Management
                    </h5>
                    <button type="button" class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#howPricingWorksModal">
                        <i class="las la-question-circle"></i> How It Works
                    </button>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="pricing-action-card">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="pricing-icon bg-primary">
                                        <i class="las la-calendar-alt"></i>
                                    </div>
                                    <div class="ms-3">
                                        <h6 class="mb-1">Seasonal Pricing</h6>
                                        <p class="text-muted small mb-0">Set prices for peak and off-peak seasons</p>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('owner.pricing.seasonal.index') }}" class="btn btn-primary btn-sm">
                                        <i class="las la-eye"></i> View Rules
                                    </a>
                                    <a href="{{ route('owner.pricing.seasonal.create') }}" class="btn btn-dark btn-sm">
                                        <i class="las la-plus"></i> Add Rule
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="pricing-action-card">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="pricing-icon bg-success">
                                        <i class="las la-chart-line"></i>
                                    </div>
                                    <div class="ms-3">
                                        <h6 class="mb-1">Demand-Based Pricing</h6>
                                        <p class="text-muted small mb-0">Adjust prices based on occupancy levels</p>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('owner.pricing.demand.index') }}" class="btn btn-success btn-sm">
                                        <i class="las la-eye"></i> View Rules
                                    </a>
                                    <a href="{{ route('owner.pricing.demand.create') }}" class="btn btn-dark btn-sm">
                                        <i class="las la-plus"></i> Add Rule
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="pricing-action-card">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="pricing-icon bg-warning">
                                        <i class="las la-percentage"></i>
                                    </div>
                                    <div class="ms-3">
                                        <h6 class="mb-1">Discount Rules</h6>
                                        <p class="text-muted small mb-0">Early bird, last-minute & group discounts</p>
                                    </div>
                                </div>
                                <div class="d-flex gap-2 mb-3">
                                    <a href="{{ route('owner.pricing.discounts.index') }}" class="btn btn-warning btn-sm">
                                        <i class="las la-eye"></i> View Rules
                                    </a>
                                    <a href="{{ route('owner.pricing.discounts.create') }}" class="btn btn-dark btn-sm">
                                        <i class="las la-plus"></i> Add Rule
                                    </a>
                                </div>
                                <div class="discount-features">
                                    <div class="mb-2">
                                        <small class="text-muted fw-bold d-block">Available Discount Types:</small>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-12">
                                            <div class="d-flex align-items-center">
                                                <i class="las la-clock text-success me-2"></i>
                                                <small class="text-muted">Early Bird Discounts</small>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="d-flex align-items-center">
                                                <i class="las la-bolt text-danger me-2"></i>
                                                <small class="text-muted">Last-Minute Deals</small>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="d-flex align-items-center">
                                                <i class="las la-users text-info me-2"></i>
                                                <small class="text-muted">Group Booking Rates</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="pricing-action-card">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="pricing-icon bg-info">
                                        <i class="las la-building"></i>
                                    </div>
                                    <div class="ms-3">
                                        <h6 class="mb-1">Corporate Rates</h6>
                                        <p class="text-muted small mb-0">Special rates for business clients</p>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('owner.pricing.corporate.index') }}" class="btn btn-info btn-sm">
                                        <i class="las la-eye"></i> View Rates
                                    </a>
                                    <a href="{{ route('owner.pricing.corporate.create') }}" class="btn btn-dark btn-sm">
                                        <i class="las la-plus"></i> Add Rate
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pricing Preview -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="las la-calculator"></i> Pricing Preview
                    </h5>
                </div>
                <div class="card-body">
                    <form id="pricingPreviewForm">
                        <div class="mb-3">
                            <label class="form-label">Room Type</label>
                            <select class="form-select" name="room_type_id" required>
                                <option value="">Select Room Type</option>
                                @foreach($roomTypes as $roomType)
                                    <option value="{{ $roomType->id }}">{{ $roomType->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Check-in Date</label>
                            <input type="date" class="form-control" name="check_in_date" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Booking Type</label>
                            <select class="form-select" name="booking_type" required>
                                <option value="daily">Daily</option>
                                <option value="hourly">Hourly</option>
                                <option value="monthly">Monthly</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Number of Rooms</label>
                            <input type="number" class="form-control" name="number_of_rooms" value="1" min="1" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="las la-calculator"></i> Calculate Price
                        </button>
                    </form>
                    
                    <div id="pricingResult" class="mt-3" style="display: none;">
                        <div class="alert alert-info">
                            <h6 class="mb-2">Pricing Breakdown</h6>
                            <div id="pricingDetails"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Pricing Logs -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="las la-history"></i> Recent Pricing Activity
                    </h5>
                    <a href="{{ route('owner.pricing.logs') }}" class="btn btn-dark btn-sm">
                        <i class="las la-history"></i> View Logs
                    </a>
                </div>
                <div class="card-body">
                    @if(isset($recentLogs) && $recentLogs->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Room Type</th>
                                        <th>Base Price</th>
                                        <th>Final Price</th>
                                        <th>Rules Applied</th>
                                        <th>Booking Type</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentLogs as $log)
                                        <tr>
                                            <td>{{ $log->created_at->format('M d, Y H:i') }}</td>
                                            <td>{{ $log->roomType->name ?? 'N/A' }}</td>
                                            <td>${{ number_format($log->base_price, 2) }}</td>
                                            <td>
                                                <span class="fw-bold text-primary">${{ number_format($log->final_price, 2) }}</span>
                                            </td>
                                            <td>
                                                @if($log->applied_rules)
                                                    @foreach(json_decode($log->applied_rules, true) as $rule)
                                                        <span class="badge bg-secondary me-1">{{ $rule['type'] }}</span>
                                                    @endforeach
                                                @else
                                                    <span class="text-muted">No rules</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ ucfirst($log->booking_type) }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="las la-history text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-2">No pricing activity yet</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @include('owner.pricing.partials.how-pricing-works-modal')
@endsection

@push('style')
<style>
    .pricing-action-card {
        padding: 1.5rem;
        border: 1px solid #e9ecef;
        border-radius: 0.5rem;
        background: #f8f9fa;
        height: 100%;
    }
    
    .pricing-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
    }
    
    .pricing-action-card:hover {
        background: #ffffff;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        transition: all 0.15s ease-in-out;
    }
</style>
@endpush

@push('script')
<script>
    $(document).ready(function() {
        // Pricing Preview Form
        $('#pricingPreviewForm').on('submit', function(e) {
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
                    $('#pricingResult').hide();
                    $('button[type="submit"]').prop('disabled', true).html('<i class="las la-spinner la-spin"></i> Calculating...');
                },
                success: function(response) {
                    if (response.success) {
                        let html = `
                            <div class="row">
                                <div class="col-6">
                                    <small class="text-muted">Base Price:</small><br>
                                    <strong>$${response.data.base_price}</strong>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">Final Price:</small><br>
                                    <strong class="text-primary">$${response.data.final_price}</strong>
                                </div>
                            </div>
                        `;
                        
                        if (response.data.applied_rules && response.data.applied_rules.length > 0) {
                            html += '<hr><small class="text-muted">Applied Rules:</small><br>';
                            response.data.applied_rules.forEach(function(rule) {
                                html += `<span class="badge bg-secondary me-1">${rule.type}</span>`;
                            });
                        }
                        
                        $('#pricingDetails').html(html);
                        $('#pricingResult').show();
                    } else {
                        alert('Error calculating pricing: ' + response.message);
                    }
                },
                error: function() {
                    alert('Error calculating pricing. Please try again.');
                },
                complete: function() {
                    $('button[type="submit"]').prop('disabled', false).html('<i class="las la-calculator"></i> Calculate Price');
                }
            });
        });
    });
</script>
@endpush