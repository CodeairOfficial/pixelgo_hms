@extends('owner.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="las la-plus"></i> Create Seasonal Pricing Rule
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('owner.pricing.seasonal.store') }}" method="POST" id="seasonalRuleForm">
                        @csrf
                        
                        <div class="row">
                            <!-- Basic Information -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required">Rule Name</label>
                                    <input type="text" class="form-control" name="rule_name" value="{{ old('rule_name') }}" required>
                                    <small class="form-text text-muted">Give your seasonal rule a descriptive name</small>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Priority</label>
                                    <input type="number" class="form-control" name="priority" value="{{ old('priority', 1) }}" min="1" max="100">
                                    <small class="form-text text-muted">Higher numbers = higher priority (1-100)</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" name="description" rows="3">{{ old('description') }}</textarea>
                                    <small class="form-text text-muted">Optional description for this seasonal rule</small>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Date Range -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required">Start Date</label>
                                    <input type="date" class="form-control" name="start_date" value="{{ old('start_date') }}" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label required">End Date</label>
                                    <input type="date" class="form-control" name="end_date" value="{{ old('end_date') }}" required>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Room Type Selection -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Room Type</label>
                                    <select class="form-select" name="room_type_id">
                                        <option value="">All Room Types</option>
                                        @foreach($roomTypes as $roomType)
                                            <option value="{{ $roomType->id }}" {{ old('room_type_id') == $roomType->id ? 'selected' : '' }}>
                                                {{ $roomType->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Leave empty to apply to all room types</small>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Days of Week</label>
                                    <div class="d-flex flex-wrap gap-2">
                                        @php
                                            $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
                                            $dayLabels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
                                            $oldDays = old('days_of_week', []);
                                        @endphp
                                        @foreach($days as $index => $day)
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="days_of_week[]" value="{{ $day }}" id="day_{{ $day }}" {{ in_array($day, $oldDays) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="day_{{ $day }}">
                                                    {{ $dayLabels[$index] }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                    <small class="form-text text-muted">Leave unchecked to apply to all days</small>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Pricing Adjustment -->
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label required">Adjustment Type</label>
                                    <select class="form-select" name="adjustment_type" id="adjustmentType" required>
                                        <option value="percentage" {{ old('adjustment_type') == 'percentage' ? 'selected' : '' }}>Percentage</option>
                                        <option value="fixed" {{ old('adjustment_type') == 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label required">Adjustment Value</label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="adjustmentPrefix">%</span>
                                        <input type="number" class="form-control" name="adjustment_value" value="{{ old('adjustment_value') }}" step="0.01" required>
                                    </div>
                                    <small class="form-text text-muted">Use negative values for discounts</small>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Minimum Stay (nights)</label>
                                    <input type="number" class="form-control" name="minimum_stay" value="{{ old('minimum_stay') }}" min="1">
                                    <small class="form-text text-muted">Optional minimum stay requirement</small>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Advanced Options -->
                        <div class="card mt-4">
                            <div class="card-header">
                                <h6 class="card-title mb-0">
                                    <i class="las la-cog"></i> Advanced Options
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Maximum Discount (%)</label>
                                            <input type="number" class="form-control" name="max_discount_percentage" value="{{ old('max_discount_percentage') }}" min="0" max="100" step="0.01">
                                            <small class="form-text text-muted">Maximum discount that can be applied</small>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Booking Window (days)</label>
                                            <input type="number" class="form-control" name="booking_window_days" value="{{ old('booking_window_days') }}" min="0">
                                            <small class="form-text text-muted">How many days in advance booking is required</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="isActive">
                                                Active Rule
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="stackable" id="stackable" value="1" {{ old('stackable') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="stackable">
                                                Stackable with other rules
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Preview Section -->
                        <div class="card mt-4">
                            <div class="card-header">
                                <h6 class="card-title mb-0">
                                    <i class="las la-eye"></i> Pricing Preview
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Base Price ($)</label>
                                            <input type="number" class="form-control" id="basePrice" value="100" step="0.01">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Preview Date</label>
                                            <input type="date" class="form-control" id="previewDate" value="{{ date('Y-m-d') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Adjusted Price</label>
                                            <div class="input-group">
                                                <span class="input-group-text">$</span>
                                                <input type="text" class="form-control" id="adjustedPrice" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-dark btn-sm" onclick="calculatePreview()">
                                    <i class="las la-calculator"></i> Generate Preview
                                </button>
                            </div>
                        </div>
                        
                        <!-- Form Actions -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('owner.pricing.seasonal.index') }}" class="btn btn-secondary">
                                <i class="las la-arrow-left"></i> Back to List
                            </a>
                            <div>
                                <button type="button" class="btn btn-dark" onclick="saveDraft()">
                            <i class="las la-save"></i> Save as Draft
                        </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="las la-check"></i> Create Rule
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
<style>
    .required::after {
        content: " *";
        color: red;
    }
    
    .form-check {
        margin-bottom: 0.5rem;
    }
    
    .card-header h6 {
        margin-bottom: 0;
    }
    
    .input-group-text {
        min-width: 45px;
        justify-content: center;
    }
</style>
@endpush

@push('script')
<script>
    $(document).ready(function() {
        // Update adjustment prefix based on type
        $('#adjustmentType').on('change', function() {
            const type = $(this).val();
            const prefix = type === 'percentage' ? '%' : '$';
            $('#adjustmentPrefix').text(prefix);
            calculatePreview();
        });
        
        // Auto-calculate preview when values change
        $('input[name="adjustment_value"], #basePrice, #previewDate').on('input change', function() {
            calculatePreview();
        });
        
        // Validate date range
        $('input[name="start_date"], input[name="end_date"]').on('change', function() {
            const startDate = new Date($('input[name="start_date"]').val());
            const endDate = new Date($('input[name="end_date"]').val());
            
            if (startDate && endDate && startDate >= endDate) {
                alert('End date must be after start date');
                $('input[name="end_date"]').val('');
            }
        });
        
        // Form validation
        $('#seasonalRuleForm').on('submit', function(e) {
            const startDate = $('input[name="start_date"]').val();
            const endDate = $('input[name="end_date"]').val();
            const adjustmentValue = $('input[name="adjustment_value"]').val();
            
            if (!startDate || !endDate) {
                e.preventDefault();
                alert('Please select both start and end dates');
                return false;
            }
            
            if (!adjustmentValue) {
                e.preventDefault();
                alert('Please enter an adjustment value');
                return false;
            }
            
            if (new Date(startDate) >= new Date(endDate)) {
                e.preventDefault();
                alert('End date must be after start date');
                return false;
            }
        });
        
        // Initialize preview calculation
        calculatePreview();
    });
    
    function calculatePreview() {
        const basePrice = parseFloat($('#basePrice').val()) || 0;
        const adjustmentValue = parseFloat($('input[name="adjustment_value"]').val()) || 0;
        const adjustmentType = $('#adjustmentType').val();
        
        let adjustedPrice = basePrice;
        
        if (adjustmentType === 'percentage') {
            adjustedPrice = basePrice + (basePrice * adjustmentValue / 100);
        } else {
            adjustedPrice = basePrice + adjustmentValue;
        }
        
        // Ensure price doesn't go below 0
        adjustedPrice = Math.max(0, adjustedPrice);
        
        $('#adjustedPrice').val(adjustedPrice.toFixed(2));
        
        // Update color based on increase/decrease
        if (adjustedPrice > basePrice) {
            $('#adjustedPrice').removeClass('text-danger').addClass('text-success');
        } else if (adjustedPrice < basePrice) {
            $('#adjustedPrice').removeClass('text-success').addClass('text-danger');
        } else {
            $('#adjustedPrice').removeClass('text-success text-danger');
        }
    }
    
    function saveDraft() {
        // Add a hidden field to indicate this is a draft
        $('<input>').attr({
            type: 'hidden',
            name: 'is_draft',
            value: '1'
        }).appendTo('#seasonalRuleForm');
        
        // Set active to false for drafts
        $('#isActive').prop('checked', false);
        
        // Submit the form
        $('#seasonalRuleForm').submit();
    }
</script>
@endpush