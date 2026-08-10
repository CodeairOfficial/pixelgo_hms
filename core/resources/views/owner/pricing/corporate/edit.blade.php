@extends('owner.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="las la-edit"></i> Edit Corporate Rate
                    </h5>
                    <a href="{{ route('owner.pricing.corporate.show', $corporateRate->id) }}" class="btn btn-sm btn-outline-secondary">
                        <i class="las la-eye"></i> View Details
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('owner.pricing.corporate.update', $corporateRate->id) }}" method="POST" id="corporateRateForm">
                        @csrf
                        @method('PUT')

                        <h6 class="text-muted mb-3"><i class="las la-building"></i> Company Information</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="company_name" class="form-label">Company Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="company_name" name="company_name" value="{{ old('company_name', $corporateRate->company_name) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="contract_number" class="form-label">Contract Number</label>
                                    <input type="text" class="form-control" id="contract_number" name="contract_number" value="{{ old('contract_number', $corporateRate->contract_number) }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="contact_person" class="form-label">Contact Person</label>
                                    <input type="text" class="form-control" id="contact_person" name="contact_person" value="{{ old('contact_person', $corporateRate->contact_person) }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="company_email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="company_email" name="company_email" value="{{ old('company_email', $corporateRate->company_email) }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="company_phone" class="form-label">Phone</label>
                                    <input type="text" class="form-control" id="company_phone" name="company_phone" value="{{ old('company_phone', $corporateRate->company_phone) }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="company_address" class="form-label">Company Address</label>
                                    <textarea class="form-control" id="company_address" name="company_address" rows="2">{{ old('company_address', $corporateRate->company_address) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <hr>
                        <h6 class="text-muted mb-3"><i class="las la-dollar-sign"></i> Rate Configuration</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="room_type_id" class="form-label">Room Type</label>
                                    <select class="form-control" id="room_type_id" name="room_type_id">
                                        <option value="">All Room Types</option>
                                        @if(isset($roomTypes))
                                            @foreach($roomTypes as $roomType)
                                                <option value="{{ $roomType->id }}" {{ old('room_type_id', $corporateRate->room_type_id) == $roomType->id ? 'selected' : '' }}>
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
                                        @php $rt = old('rate_type', $corporateRate->rate_type); @endphp
                                        <option value="percentage_discount" {{ $rt == 'percentage_discount' ? 'selected' : '' }}>Percentage Discount</option>
                                        <option value="fixed_discount" {{ $rt == 'fixed_discount' ? 'selected' : '' }}>Fixed Amount Discount</option>
                                        <option value="fixed_rate" {{ $rt == 'fixed_rate' ? 'selected' : '' }}>Fixed Negotiated Rate</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row rate-input rate-percentage_discount" style="display:none;">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="discount_percentage" class="form-label">Discount Percentage (%) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="discount_percentage" name="discount_percentage" value="{{ old('discount_percentage', $corporateRate->discount_percentage) }}" step="0.01" min="0" max="100">
                                </div>
                            </div>
                        </div>

                        <div class="row rate-input rate-fixed_discount" style="display:none;">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="fixed_discount_amount" class="form-label">Fixed Discount Amount <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="fixed_discount_amount" value="{{ old('daily_rate', $corporateRate->daily_rate) }}" step="0.01" min="0">
                                    <small class="form-text text-muted">Flat amount to subtract from base price (stored in daily_rate)</small>
                                </div>
                            </div>
                        </div>

                        <div class="row rate-input rate-fixed_rate" style="display:none;">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="daily_rate" class="form-label">Daily Rate</label>
                                    <input type="number" class="form-control" id="daily_rate" value="{{ old('daily_rate', $corporateRate->daily_rate) }}" step="0.01" min="0">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="hourly_rate" class="form-label">Hourly Rate</label>
                                    <input type="number" class="form-control" id="hourly_rate" name="hourly_rate" value="{{ old('hourly_rate', $corporateRate->hourly_rate) }}" step="0.01" min="0">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="monthly_rate" class="form-label">Monthly Rate</label>
                                    <input type="number" class="form-control" id="monthly_rate" name="monthly_rate" value="{{ old('monthly_rate', $corporateRate->monthly_rate) }}" step="0.01" min="0">
                                </div>
                            </div>
                        </div>

                        <input type="hidden" id="daily_rate_submit" name="daily_rate" value="{{ old('daily_rate', $corporateRate->daily_rate) }}">

                        <hr>
                        <h6 class="text-muted mb-3"><i class="las la-calendar-check"></i> Contract Period & Constraints</h6>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="contract_start_date" class="form-label">Contract Start</label>
                                    <input type="date" class="form-control" id="contract_start_date" name="contract_start_date" value="{{ old('contract_start_date', optional($corporateRate->contract_start_date)->format('Y-m-d')) }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="contract_end_date" class="form-label">Contract End</label>
                                    <input type="date" class="form-control" id="contract_end_date" name="contract_end_date" value="{{ old('contract_end_date', optional($corporateRate->contract_end_date)->format('Y-m-d')) }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="minimum_nights" class="form-label">Minimum Nights</label>
                                    <input type="number" class="form-control" id="minimum_nights" name="minimum_nights" value="{{ old('minimum_nights', $corporateRate->minimum_nights) }}" min="0">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="minimum_rooms" class="form-label">Minimum Rooms</label>
                                    <input type="number" class="form-control" id="minimum_rooms" name="minimum_rooms" value="{{ old('minimum_rooms', $corporateRate->minimum_rooms) }}" min="0">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Applicable Booking Types</label>
                                    <div>
                                        @php $oldTypes = old('applicable_booking_types', $corporateRate->applicable_booking_types ?? []); @endphp
                                        @foreach(['daily' => 'Daily', 'hourly' => 'Hourly', 'monthly' => 'Monthly'] as $val => $label)
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="bt_{{ $val }}" name="applicable_booking_types[]" value="{{ $val }}" {{ in_array($val, $oldTypes ?? []) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="bt_{{ $val }}">{{ $label }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Applicable Days</label>
                                    <div>
                                        @php $oldDays = old('applicable_days', $corporateRate->applicable_days ?? []); @endphp
                                        @foreach(['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'] as $day)
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="day_{{ $day }}" name="applicable_days[]" value="{{ $day }}" {{ in_array($day, $oldDays ?? []) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="day_{{ $day }}">{{ ucfirst(substr($day, 0, 3)) }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>
                        <h6 class="text-muted mb-3"><i class="las la-cog"></i> Settings & Notes</h6>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="terms_and_conditions" class="form-label">Terms &amp; Conditions</label>
                                    <textarea class="form-control" id="terms_and_conditions" name="terms_and_conditions" rows="3">{{ old('terms_and_conditions', $corporateRate->terms_and_conditions) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notes" class="form-label">Internal Notes</label>
                                    <textarea class="form-control" id="notes" name="notes" rows="2">{{ old('notes', $corporateRate->notes) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="requires_approval" name="requires_approval" value="1" {{ old('requires_approval', $corporateRate->requires_approval) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="requires_approval">Requires Approval for Bookings</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $corporateRate->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Active Rate</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-dark">
                                <i class="las la-save"></i> Update Corporate Rate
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
        function toggleRateInputs() {
            const rateType = $('#rate_type').val();
            $('.rate-input').hide();
            if (rateType) {
                $('.rate-' + rateType).show();
            }
        }

        function syncDailyRate() {
            const rateType = $('#rate_type').val();
            let val = '';
            if (rateType === 'fixed_discount') {
                val = $('#fixed_discount_amount').val() || '';
            } else if (rateType === 'fixed_rate') {
                val = $('#daily_rate').val() || '';
            }
            $('#daily_rate_submit').val(val);
        }

        $('#rate_type').on('change', function() {
            toggleRateInputs();
            syncDailyRate();
        });
        $('#daily_rate, #fixed_discount_amount').on('input change', syncDailyRate);

        toggleRateInputs();
        syncDailyRate();

        $('#corporateRateForm').on('submit', function(e) {
            syncDailyRate();
            const rateType = $('#rate_type').val();
            let isValid = true;
            let errorMessage = '';

            if (!$('#company_name').val().trim()) {
                isValid = false;
                errorMessage = 'Company name is required';
            } else if (!rateType) {
                isValid = false;
                errorMessage = 'Rate type is required';
            } else if (rateType === 'percentage_discount') {
                const v = parseFloat($('#discount_percentage').val());
                if (!v || v <= 0 || v > 100) {
                    isValid = false;
                    errorMessage = 'Discount percentage must be between 0 and 100';
                }
            } else if (rateType === 'fixed_discount') {
                const v = parseFloat($('#fixed_discount_amount').val());
                if (!v || v <= 0) {
                    isValid = false;
                    errorMessage = 'Fixed discount amount must be greater than 0';
                }
            } else if (rateType === 'fixed_rate') {
                const d = parseFloat($('#daily_rate').val()) || 0;
                const h = parseFloat($('#hourly_rate').val()) || 0;
                const m = parseFloat($('#monthly_rate').val()) || 0;
                if (d + h + m <= 0) {
                    isValid = false;
                    errorMessage = 'Provide at least one negotiated rate (daily/hourly/monthly)';
                }
            }

            const start = $('#contract_start_date').val();
            const end = $('#contract_end_date').val();
            if (start && end && new Date(start) > new Date(end)) {
                isValid = false;
                errorMessage = 'Contract end date must be on or after the start date';
            }

            if (!isValid) {
                e.preventDefault();
                iziToast.error({ message: errorMessage, position: 'topRight' });
                return false;
            }
        });
    });
</script>
@endpush
