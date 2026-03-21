@extends('owner.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="las la-plus"></i> Create Corporate Rate
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('owner.pricing.corporate.store') }}" method="POST" id="corporateRateForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="company_name" class="form-label">Company Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="company_name" name="company_name" value="{{ old('company_name') }}" required>
                                    <small class="form-text text-muted">Name of the corporate client</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="contract_number" class="form-label">Contract Number</label>
                                    <input type="text" class="form-control" id="contract_number" name="contract_number" value="{{ old('contract_number') }}">
                                    <small class="form-text text-muted">Internal contract reference number</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="contact_person" class="form-label">Contact Person</label>
                                    <input type="text" class="form-control" id="contact_person" name="contact_person" value="{{ old('contact_person') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="contact_email" class="form-label">Contact Email</label>
                                    <input type="email" class="form-control" id="contact_email" name="contact_email" value="{{ old('contact_email') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                                    <small class="form-text text-muted">Optional description for this corporate rate</small>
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
                                    <label for="rate_type" class="form-label">Rate Type <span class="text-danger">*</span></label>
                                    <select class="form-control" id="rate_type" name="rate_type" required>
                                        <option value="">Select Rate Type</option>
                                        <option value="negotiated" {{ old('rate_type') == 'negotiated' ? 'selected' : '' }}>Negotiated Rate</option>
                                        <option value="volume_discount" {{ old('rate_type') == 'volume_discount' ? 'selected' : '' }}>Volume Discount</option>
                                        <option value="fixed_rate" {{ old('rate_type') == 'fixed_rate' ? 'selected' : '' }}>Fixed Rate</option>
                                        <option value="percentage_discount" {{ old('rate_type') == 'percentage_discount' ? 'selected' : '' }}>Percentage Discount</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="adjustment_type" class="form-label">Adjustment Type <span class="text-danger">*</span></label>
                                    <select class="form-control" id="adjustment_type" name="adjustment_type" required>
                                        <option value="">Select Type</option>
                                        <option value="percentage" {{ old('adjustment_type') == 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                                        <option value="fixed" {{ old('adjustment_type') == 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                                        <option value="override" {{ old('adjustment_type') == 'override' ? 'selected' : '' }}>Override Price</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="adjustment_value" class="form-label">Rate Value <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="adjustment_value" name="adjustment_value" value="{{ old('adjustment_value') }}" step="0.01" min="0" required>
                                </div>
                            </div>
                            <div class="col-md-4">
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
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="start_date" class="form-label">Valid From <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="end_date" class="form-label">Valid Until <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ old('end_date') }}" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="min_rooms" class="form-label">Minimum Rooms</label>
                                    <input type="number" class="form-control" id="min_rooms" name="min_rooms" value="{{ old('min_rooms') }}" min="1">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="max_rooms" class="form-label">Maximum Rooms</label>
                                    <input type="number" class="form-control" id="max_rooms" name="max_rooms" value="{{ old('max_rooms') }}" min="1">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="booking_window" class="form-label">Booking Window (days)</label>
                                    <input type="number" class="form-control" id="booking_window" name="booking_window" value="{{ old('booking_window') }}" min="0">
                                    <small class="form-text text-muted">How many days in advance booking is required</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cancellation_policy" class="form-label">Cancellation Policy</label>
                                    <select class="form-control" id="cancellation_policy" name="cancellation_policy">
                                        <option value="standard" {{ old('cancellation_policy') == 'standard' ? 'selected' : '' }}>Standard</option>
                                        <option value="flexible" {{ old('cancellation_policy') == 'flexible' ? 'selected' : '' }}>Flexible</option>
                                        <option value="strict" {{ old('cancellation_policy') == 'strict' ? 'selected' : '' }}>Strict</option>
                                        <option value="non_refundable" {{ old('cancellation_policy') == 'non_refundable' ? 'selected' : '' }}>Non-Refundable</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', 1) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            Active Rate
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
                                            <label class="form-label">Corporate Rate</label>
                                            <div class="input-group">
                                                <span class="input-group-text">$</span>
                                                <input type="text" class="form-control" id="corporateRate" readonly>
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
                                <i class="las la-save"></i> Create Corporate Rate
                            </button>
                            <a href="{{ route('owner.pricing.corporate.index') }}" class="btn btn-secondary">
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
        // Form validation
        $('#corporateRateForm').on('submit', function(e) {
            let isValid = true;
            let errorMessage = '';

            // Validate required fields
            if (!$('#company_name').val().trim()) {
                isValid = false;
                errorMessage = 'Company name is required';
            }

            if (!$('#rate_type').val()) {
                isValid = false;
                errorMessage = 'Rate type is required';
            }

            if (!$('#adjustment_type').val()) {
                isValid = false;
                errorMessage = 'Adjustment type is required';
            }

            if (!$('#adjustment_value').val() || parseFloat($('#adjustment_value').val()) <= 0) {
                isValid = false;
                errorMessage = 'Valid rate value is required';
            }

            // Validate date range
            if ($('#start_date').val() && $('#end_date').val()) {
                if (new Date($('#start_date').val()) >= new Date($('#end_date').val())) {
                    isValid = false;
                    errorMessage = 'End date must be after start date';
                }
            }

            // Validate room limits
            if ($('#min_rooms').val() && $('#max_rooms').val()) {
                if (parseInt($('#min_rooms').val()) > parseInt($('#max_rooms').val())) {
                    isValid = false;
                    errorMessage = 'Maximum rooms must be greater than minimum';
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
        $('input[name="adjustment_value"], #basePrice, #previewDate').on('input change', function() {
            calculatePreview();
        });

        $('#adjustment_type').on('change', function() {
            calculatePreview();
        });

        // Initialize preview calculation
        calculatePreview();
    });

    function calculatePreview() {
        const basePrice = parseFloat($('#basePrice').val()) || 0;
        const adjustmentValue = parseFloat($('input[name="adjustment_value"]').val()) || 0;
        const adjustmentType = $('#adjustment_type').val();
        
        let corporateRate = basePrice;
        
        if (adjustmentType === 'percentage') {
            corporateRate = basePrice - (basePrice * adjustmentValue / 100);
        } else if (adjustmentType === 'fixed') {
            corporateRate = basePrice - adjustmentValue;
        } else if (adjustmentType === 'override') {
            corporateRate = adjustmentValue;
        }
        
        // Ensure price doesn't go below 0
        corporateRate = Math.max(0, corporateRate);
        
        $('#corporateRate').val(corporateRate.toFixed(2));
        
        // Update color based on savings
        if (corporateRate < basePrice) {
            $('#corporateRate').removeClass('text-danger').addClass('text-success');
        } else if (corporateRate > basePrice) {
            $('#corporateRate').removeClass('text-success').addClass('text-danger');
        } else {
            $('#corporateRate').removeClass('text-success text-danger');
        }
    }
</script>
@endpush