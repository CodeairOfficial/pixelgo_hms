@extends('owner.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="las la-plus"></i> Create Discount Rule
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('owner.pricing.discounts.store') }}" method="POST" id="discountRuleForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name" class="form-label">Rule Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                                    <small class="form-text text-muted">Give your discount rule a descriptive name</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="room_type_id" class="form-label">Room Type</label>
                                    <select class="form-control" id="room_type_id" name="room_type_id">
                                        <option value="">All Room Types</option>
                                        @foreach($roomTypes as $roomType)
                                            <option value="{{ $roomType->id }}" {{ old('room_type_id') == $roomType->id ? 'selected' : '' }}>
                                                {{ $roomType->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                                    <small class="form-text text-muted">Optional description for this discount rule</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="discount_type" class="form-label">Discount Type <span class="text-danger">*</span></label>
                                    <select class="form-control" id="discount_type" name="discount_type" required>
                                        <option value="">Select Discount Type</option>
                                        <option value="early_bird" {{ old('discount_type') == 'early_bird' ? 'selected' : '' }}>Early Bird</option>
                                        <option value="last_minute" {{ old('discount_type') == 'last_minute' ? 'selected' : '' }}>Last Minute</option>
                                        <option value="group_booking" {{ old('discount_type') == 'group_booking' ? 'selected' : '' }}>Group Booking</option>
                                        <option value="loyalty" {{ old('discount_type') == 'loyalty' ? 'selected' : '' }}>Loyalty</option>
                                        <option value="length_of_stay" {{ old('discount_type') == 'length_of_stay' ? 'selected' : '' }}>Length of Stay</option>
                                        <option value="advance_booking" {{ old('discount_type') == 'advance_booking' ? 'selected' : '' }}>Advance Booking</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="adjustment_type" class="form-label">Adjustment Type <span class="text-danger">*</span></label>
                                    <select class="form-control" id="adjustment_type" name="adjustment_type" required>
                                        <option value="">Select Type</option>
                                        <option value="percentage" {{ old('adjustment_type') == 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                                        <option value="fixed" {{ old('adjustment_type') == 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="adjustment_value" class="form-label">Discount Value <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="adjustment_value" name="adjustment_value" value="{{ old('adjustment_value') }}" step="0.01" min="0" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="min_days_advance" class="form-label">Min Days in Advance</label>
                                    <input type="number" class="form-control" id="min_days_advance" name="min_days_advance" value="{{ old('min_days_advance') }}" min="1">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="max_days_advance" class="form-label">Max Days in Advance</label>
                                    <input type="number" class="form-control" id="max_days_advance" name="max_days_advance" value="{{ old('max_days_advance') }}" min="1">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="min_stay_duration" class="form-label">Min Stay Duration (nights)</label>
                                    <input type="number" class="form-control" id="min_stay_duration" name="min_stay_duration" value="{{ old('min_stay_duration') }}" min="1">
                                </div>
                            </div>
                            <div class="col-md-3">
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
                                    <label for="min_group_size" class="form-label">Min Group Size</label>
                                    <input type="number" class="form-control" id="min_group_size" name="min_group_size" value="{{ old('min_group_size') }}" min="2">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="max_group_size" class="form-label">Max Group Size</label>
                                    <input type="number" class="form-control" id="max_group_size" name="max_group_size" value="{{ old('max_group_size') }}" min="2">
                                </div>
                            </div>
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
                        </div>

                        <div class="row">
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

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="las la-save"></i> Create Discount Rule
                            </button>
                            <a href="{{ route('owner.pricing.discounts.index') }}" class="btn btn-secondary">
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
        $('#discountRuleForm').on('submit', function(e) {
            let isValid = true;
            let errorMessage = '';

            // Validate required fields
            if (!$('#name').val().trim()) {
                isValid = false;
                errorMessage = 'Rule name is required';
            }

            if (!$('#discount_type').val()) {
                isValid = false;
                errorMessage = 'Discount type is required';
            }

            if (!$('#adjustment_type').val()) {
                isValid = false;
                errorMessage = 'Adjustment type is required';
            }

            if (!$('#adjustment_value').val() || parseFloat($('#adjustment_value').val()) <= 0) {
                isValid = false;
                errorMessage = 'Valid discount value is required';
            }

            // Validate percentage discount
            if ($('#adjustment_type').val() === 'percentage' && parseFloat($('#adjustment_value').val()) > 100) {
                isValid = false;
                errorMessage = 'Percentage discount cannot exceed 100%';
            }

            // Validate date range
            if ($('#start_date').val() && $('#end_date').val()) {
                if (new Date($('#start_date').val()) >= new Date($('#end_date').val())) {
                    isValid = false;
                    errorMessage = 'End date must be after start date';
                }
            }

            // Validate advance booking days
            if ($('#min_days_advance').val() && $('#max_days_advance').val()) {
                if (parseInt($('#min_days_advance').val()) > parseInt($('#max_days_advance').val())) {
                    isValid = false;
                    errorMessage = 'Maximum days in advance must be greater than minimum';
                }
            }

            // Validate group size
            if ($('#min_group_size').val() && $('#max_group_size').val()) {
                if (parseInt($('#min_group_size').val()) > parseInt($('#max_group_size').val())) {
                    isValid = false;
                    errorMessage = 'Maximum group size must be greater than minimum';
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

        // Dynamic field visibility based on discount type
        $('#discount_type').on('change', function() {
            const discountType = $(this).val();
            
            // Hide all conditional fields first
            $('.conditional-field').hide();
            
            // Show relevant fields based on discount type
            switch(discountType) {
                case 'early_bird':
                case 'advance_booking':
                    $('#min_days_advance, #max_days_advance').closest('.form-group').show();
                    break;
                case 'last_minute':
                    $('#max_days_advance').closest('.form-group').show();
                    break;
                case 'group_booking':
                    $('#min_group_size, #max_group_size').closest('.form-group').show();
                    break;
                case 'length_of_stay':
                    $('#min_stay_duration').closest('.form-group').show();
                    break;
            }
        });

        // Trigger change event on page load
        $('#discount_type').trigger('change');
    });
</script>
@endpush