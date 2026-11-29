@extends('owner.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="las la-plus"></i> Create Busy Day Price Rule
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('owner.pricing.demand.store') }}" method="POST" id="demandRuleForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="rule_name" class="form-label">Rule Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="rule_name" name="rule_name" value="{{ old('rule_name') }}" required>
                                    <small class="form-text text-muted">Give your demand rule a descriptive name</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="priority" class="form-label">Priority <span class="text-danger">*</span></label>
                                    <select class="form-control" id="priority" name="priority" required>
                                        @for($i = 1; $i <= 10; $i++)
                                            <option value="{{ $i }}" {{ old('priority', 5) == $i ? 'selected' : '' }}>{{ $i }}</option>
                                        @endfor
                                    </select>
                                    <small class="form-text text-muted">1 = Lowest, 10 = Highest</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                                    <small class="form-text text-muted">Optional description for this demand-based rule</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="room_type_id" class="form-label">Room Type</label>
                                    <select class="form-control" id="room_type_id" name="room_type_id">
                                        <option value="">All Room Types</option>
                                        @if(isset($roomTypes))
                                            @foreach($roomTypes as $roomType)
                                                <option value="{{ $roomType->id }}" {{ old('room_type_id') == $roomType->id ? 'selected' : '' }}>
                                                    {{ $roomType->name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="demand_trigger" class="form-label">Demand Trigger <span class="text-danger">*</span></label>
                                    <select class="form-control" id="demand_trigger" name="demand_trigger" required>
                                        <option value="">Select Trigger</option>
                                        <option value="occupancy_rate" {{ old('demand_trigger') == 'occupancy_rate' ? 'selected' : '' }}>Occupancy Rate</option>
                                        <option value="booking_velocity" {{ old('demand_trigger') == 'booking_velocity' ? 'selected' : '' }}>Booking Velocity</option>
                                        <option value="days_to_arrival" {{ old('demand_trigger') == 'days_to_arrival' ? 'selected' : '' }}>Days to Arrival</option>
                                        <option value="seasonal_demand" {{ old('demand_trigger') == 'seasonal_demand' ? 'selected' : '' }}>Seasonal Demand</option>
                                        <option value="event_based" {{ old('demand_trigger') == 'event_based' ? 'selected' : '' }}>Event Based</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <details class="advanced-settings border rounded p-3 mt-3">
                            <summary>Advanced settings: fine price controls</summary>
                            <p class="text-muted mt-2">Simple version: when the hotel is almost full, raise the price by a percent. The controls below are for revenue managers.</p>
                        <!-- Fine Controls -->
                        <div class="card mt-3">
                            <div class="card-header">
                                <h6 class="card-title mb-0">
                                    <i class="las la-cog"></i> Fine Controls
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="threshold_value" class="form-label">Threshold Value <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" id="threshold_value" name="threshold_value" value="{{ old('threshold_value') }}" step="0.01" min="0" required>
                                            <small class="form-text text-muted" id="threshold_help">Depends on selected trigger</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="threshold_operator" class="form-label">Condition <span class="text-danger">*</span></label>
                                            <select class="form-control" id="threshold_operator" name="threshold_operator" required>
                                                <option value="greater_than" {{ old('threshold_operator') == 'greater_than' ? 'selected' : '' }}>Greater Than</option>
                                                <option value="greater_equal" {{ old('threshold_operator') == 'greater_equal' ? 'selected' : '' }}>Greater Than or Equal</option>
                                                <option value="less_than" {{ old('threshold_operator') == 'less_than' ? 'selected' : '' }}>Less Than</option>
                                                <option value="less_equal" {{ old('threshold_operator') == 'less_equal' ? 'selected' : '' }}>Less Than or Equal</option>
                                                <option value="equals" {{ old('threshold_operator') == 'equals' ? 'selected' : '' }}>Equals</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="lookback_days" class="form-label">Past Days To Check</label>
                                            <input type="number" class="form-control" id="lookback_days" name="lookback_days" value="{{ old('lookback_days', 7) }}" min="1" max="365">
                                            <small class="form-text text-muted">Period to analyze demand patterns</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pricing Adjustment -->
                        <div class="card mt-3">
                            <div class="card-header">
                                <h6 class="card-title mb-0">
                                    <i class="las la-dollar-sign"></i> Pricing Adjustment
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="adjustment_type" class="form-label">Adjustment Type <span class="text-danger">*</span></label>
                                            <select class="form-control" id="adjustment_type" name="adjustment_type" required>
                                                <option value="">Select Type</option>
                                                <option value="percentage" {{ old('adjustment_type') == 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                                                <option value="fixed" {{ old('adjustment_type') == 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                                                <option value="multiplier" {{ old('adjustment_type') == 'multiplier' ? 'selected' : '' }}>Multiplier</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="adjustment_value" class="form-label">Adjustment Value <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" id="adjustment_value" name="adjustment_value" value="{{ old('adjustment_value') }}" step="0.01" min="0" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="max_adjustment" class="form-label">Maximum Adjustment (%)</label>
                                            <input type="number" class="form-control" id="max_adjustment" name="max_adjustment" value="{{ old('max_adjustment', 50) }}" min="0" max="500" step="0.01">
                                            <small class="form-text text-muted">Cap on price increases</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Time Constraints -->
                        <div class="card mt-3">
                            <div class="card-header">
                                <h6 class="card-title mb-0">
                                    <i class="las la-clock"></i> Time Constraints
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="start_date" class="form-label">Valid From</label>
                                            <input type="date" class="form-control" id="start_date" name="start_date" value="{{ old('start_date') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="end_date" class="form-label">Valid Until</label>
                                            <input type="date" class="form-control" id="end_date" name="end_date" value="{{ old('end_date') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="min_advance_booking" class="form-label">Earliest Booking (days ahead)</label>
                                            <input type="number" class="form-control" id="min_advance_booking" name="min_advance_booking" value="{{ old('min_advance_booking') }}" min="0">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="max_advance_booking" class="form-label">Latest Booking (days ahead)</label>
                                            <input type="number" class="form-control" id="max_advance_booking" name="max_advance_booking" value="{{ old('max_advance_booking') }}" min="0">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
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
                            </div>
                        </div>

                        </details>

                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', 1) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            Active Rule
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pricing Preview Section -->
                        <div class="card mt-4">
                            <div class="card-header">
                                <h6 class="card-title mb-0">
                                    <i class="las la-eye"></i> Pricing Preview
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Base Price ($)</label>
                                            <input type="number" class="form-control" id="basePrice" value="100" step="0.01">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Current Occupancy (%)</label>
                                            <input type="number" class="form-control" id="currentOccupancy" value="75" min="0" max="100" step="0.01">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Preview Date</label>
                                            <input type="date" class="form-control" id="previewDate" value="{{ date('Y-m-d') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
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

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-dark">
                                <i class="las la-save"></i> Create Demand Rule
                            </button>
                            <a href="{{ route('owner.pricing.demand.index') }}" class="btn btn-secondary">
                                <i class="las la-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
<script>
    $(document).ready(function() {
        // Update threshold help text based on demand trigger
        $('#demand_trigger').on('change', function() {
            const trigger = $(this).val();
            let helpText = 'Depends on selected trigger';
            
            switch(trigger) {
                case 'occupancy_rate':
                    helpText = 'Occupancy percentage (0-100)';
                    break;
                case 'booking_velocity':
                    helpText = 'Bookings per day';
                    break;
                case 'days_to_arrival':
                    helpText = 'Number of days before arrival';
                    break;
                case 'seasonal_demand':
                    helpText = 'Demand index (1-10)';
                    break;
                case 'event_based':
                    helpText = 'Event impact score (1-10)';
                    break;
            }
            
            $('#threshold_help').text(helpText);
        });

        // Form validation
        $('#demandRuleForm').on('submit', function(e) {
            let isValid = true;
            let errorMessage = '';

            // Validate required fields
            if (!$('#rule_name').val().trim()) {
                isValid = false;
                errorMessage = 'Rule name is required';
            }

            if (!$('#demand_trigger').val()) {
                isValid = false;
                errorMessage = 'Demand trigger is required';
            }

            if (!$('#threshold_value').val() || parseFloat($('#threshold_value').val()) < 0) {
                isValid = false;
                errorMessage = 'Valid threshold value is required';
            }

            if (!$('#adjustment_type').val()) {
                isValid = false;
                errorMessage = 'Adjustment type is required';
            }

            if (!$('#adjustment_value').val() || parseFloat($('#adjustment_value').val()) <= 0) {
                isValid = false;
                errorMessage = 'Valid adjustment value is required';
            }

            // Validate date range
            if ($('#start_date').val() && $('#end_date').val()) {
                if (new Date($('#start_date').val()) >= new Date($('#end_date').val())) {
                    isValid = false;
                    errorMessage = 'End date must be after start date';
                }
            }

            // Validate advance booking range
            if ($('#min_advance_booking').val() && $('#max_advance_booking').val()) {
                if (parseInt($('#min_advance_booking').val()) > parseInt($('#max_advance_booking').val())) {
                    isValid = false;
                    errorMessage = 'Maximum advance booking must be greater than minimum';
                }
            }

            if (!isValid) {
                e.preventDefault();
                iziToast.error({
                    message: errorMessage,
                    position: "topRight"
                });
                return false;
            }
        });

        // Auto-calculate preview when values change
        $('input[name="adjustment_value"], #basePrice, #currentOccupancy, #previewDate').on('input change', function() {
            calculatePreview();
        });

        $('#adjustment_type, #demand_trigger, #threshold_value, #threshold_operator').on('change', function() {
            calculatePreview();
        });

        // Initialize preview calculation
        calculatePreview();
    });

    function calculatePreview() {
        const basePrice = parseFloat($('#basePrice').val()) || 0;
        const adjustmentValue = parseFloat($('input[name="adjustment_value"]').val()) || 0;
        const adjustmentType = $('#adjustment_type').val();
        const currentOccupancy = parseFloat($('#currentOccupancy').val()) || 0;
        const thresholdValue = parseFloat($('#threshold_value').val()) || 0;
        const thresholdOperator = $('#threshold_operator').val();
        const demandTrigger = $('#demand_trigger').val();
        const maxAdjustment = parseFloat($('#max_adjustment').val()) || 50;
        
        let adjustedPrice = basePrice;
        let triggerMet = false;
        
        // Check if trigger condition is met (simplified logic for preview)
        if (demandTrigger === 'occupancy_rate') {
            switch(thresholdOperator) {
                case 'greater_than':
                    triggerMet = currentOccupancy > thresholdValue;
                    break;
                case 'greater_equal':
                    triggerMet = currentOccupancy >= thresholdValue;
                    break;
                case 'less_than':
                    triggerMet = currentOccupancy < thresholdValue;
                    break;
                case 'less_equal':
                    triggerMet = currentOccupancy <= thresholdValue;
                    break;
                case 'equals':
                    triggerMet = currentOccupancy === thresholdValue;
                    break;
            }
        } else {
            // For other triggers, assume condition is met for preview
            triggerMet = true;
        }
        
        if (triggerMet) {
            if (adjustmentType === 'percentage') {
                adjustedPrice = basePrice + (basePrice * adjustmentValue / 100);
            } else if (adjustmentType === 'fixed') {
                adjustedPrice = basePrice + adjustmentValue;
            } else if (adjustmentType === 'multiplier') {
                adjustedPrice = basePrice * adjustmentValue;
            }
            
            // Apply maximum adjustment cap
            const maxIncrease = basePrice * (maxAdjustment / 100);
            if (adjustedPrice > basePrice + maxIncrease) {
                adjustedPrice = basePrice + maxIncrease;
            }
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
</script>
@endpush