@extends('owner.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">@lang('Extend Room Booking')</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <h6 class="mb-3">@lang('Current Booking Details')</h6>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>@lang('Booking Number'):</span>
                                    <span class="fw-bold">{{ $booking->booking_number }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>@lang('Guest'):</span>
                                    <span class="fw-bold">
                                        @if($booking->user_id)
                                            {{ $booking->user->username }}
                                        @else
                                            {{ $booking->guest->name }}
                                        @endif
                                    </span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>@lang('Check In'):</span>
                                    <span class="fw-bold">{{ showDateTime($booking->check_in, 'd M Y H:i') }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>@lang('Check Out'):</span>
                                    <span class="fw-bold">{{ showDateTime($booking->check_out, 'd M Y H:i') }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>@lang('Booking Type'):</span>
                                    <span class="fw-bold">{{ ucfirst($booking->booking_type) }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>@lang('Total Rooms'):</span>
                                    <span class="fw-bold">{{ $booking->bookedRooms->count() }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>@lang('Current Total'):</span>
                                    <span class="fw-bold">{{ showAmount($booking->total_amount) }}</span>
                                </li>
                            </ul>

                            <!-- Room Details -->
                            <h6 class="mb-3 mt-4">@lang('Room Details')</h6>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>@lang('Room')</th>
                                            <th>@lang('Type')</th>
                                            <th>@lang('Rate')</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($booking->bookedRooms->unique('room_id') as $bookedRoom)
                                        <tr>
                                            <td>{{ $bookedRoom->room->room_number }}</td>
                                            <td>{{ $bookedRoom->room->roomType->name }}</td>
                                            <td>
                                                @if($booking->booking_type == 'hourly')
                                                    {{ showAmount($bookedRoom->room->roomType->hourly_price ?? 0, currencyFormat: false) }} {{ gs('cur_text') }}/hr
                                                @elseif($booking->booking_type == 'monthly')
                                                    {{ showAmount($bookedRoom->room->roomType->monthly_price ?? 0, currencyFormat: false) }} {{ gs('cur_text') }}/month
                                                @else
                                                    {{ showAmount($bookedRoom->room->roomType->daily_price ?? 0, currencyFormat: false) }} {{ gs('cur_text') }}/day
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-lg-6">

                            <form action="{{ route('owner.booking.extend.store', $booking->id) }}" method="POST" id="extendBookingForm">
                                @csrf
                                <div class="form-group">
                                    <label for="extension_type" class="form-label">@lang('Extension Type') <span class="text-danger">*</span></label>
                                    <select name="extension_type" id="extension_type" class="form-control" required>
                                        <option value="">@lang('Select Extension Type')</option>
                                        <option value="hourly">@lang('Hourly')</option>
                                        <option value="daily">@lang('Daily')</option>
                                        <option value="monthly">@lang('Monthly')</option>
                                    </select>
                                </div>

                                <!-- Hourly Extension Fields -->
                                <div id="hourly_fields" class="extension-fields" style="display: none;">
                                    <div class="form-group">
                                        <label for="extension_hours" class="form-label">@lang('Extension Hours') <span class="text-danger">*</span></label>
                                        <input type="number" name="extension_hours" id="extension_hours" class="form-control" min="1" max="24" placeholder="@lang('Enter number of hours')">
                                    </div>
                                    <div class="form-group">
                                        <label for="new_check_out_datetime" class="form-label">@lang('New Check Out Date & Time') <span class="text-danger">*</span></label>
                                        <input type="datetime-local" name="new_check_out_datetime" id="new_check_out_datetime" class="form-control">
                                    </div>
                                </div>

                                <!-- Daily Extension Fields -->
                                <div id="daily_fields" class="extension-fields" style="display: none;">
                                    <div class="form-group">
                                        <label for="new_check_out" class="form-label">@lang('New Check Out Date') <span class="text-danger">*</span></label>
                                        <input type="date" name="new_check_out" id="new_check_out" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="new_check_out_time" class="form-label">@lang('New Check Out Time')</label>
                                        <input type="time" name="new_check_out_time" id="new_check_out_time" class="form-control" value="{{ hotelSetting()?->checkout_time ?: '11:00:00' }}">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">@lang('Extension Days')</label>
                                        <input type="text" id="calculated_days" class="form-control" readonly placeholder="@lang('Will be calculated automatically')">
                                    </div>
                                </div>

                                <!-- Monthly Extension Fields -->
                                <div id="monthly_fields" class="extension-fields" style="display: none;">
                                    <div class="form-group">
                                        <label for="extension_months" class="form-label">@lang('Extension Months') <span class="text-danger">*</span></label>
                                        <input type="number" name="extension_months" id="extension_months" class="form-control" min="1" max="12" placeholder="@lang('Enter number of months')">
                                    </div>
                                    <div class="form-group">
                                        <label for="new_check_out_monthly" class="form-label">@lang('New Check Out Date') <span class="text-danger">*</span></label>
                                        <input type="date" name="new_check_out_monthly" id="new_check_out_monthly" class="form-control">
                                    </div>
                                </div>

                                <!-- Extension Summary -->
                                <div class="card mt-3" id="extension_summary" style="display: none;">
                                    <div class="card-header">
                                        <h6 class="mb-0">@lang('Extension Summary')</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-6">
                                                <small class="text-muted">@lang('Extension Amount')</small>
                                                <div class="fw-bold" id="extension_amount_display">{{ gs('cur_sym') }}0.00</div>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted">@lang('Tax Amount')</small>
                                                <div class="fw-bold" id="tax_amount_display">{{ gs('cur_sym') }}0.00</div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="d-flex justify-content-between">
                                            <span>@lang('Total Extension Cost'):</span>
                                            <span class="fw-bold text-primary" id="total_extension_display">{{ gs('cur_sym') }}0.00</span>
                                        </div>
                                        <div class="d-flex justify-content-between mt-2">
                                            <span>@lang('New Total Amount'):</span>
                                            <span class="fw-bold text-success" id="new_total_display">{{ showAmount($booking->total_amount) }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mt-3">
                                    <label for="notes" class="form-label">@lang('Notes')</label>
                                    <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="@lang('Additional notes for the extension')"></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary w-100" id="submitBtn" disabled>@lang('Extend Booking')</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@can('owner.booking.all')
    @push('breadcrumb-plugins')
        <x-back route="{{ route('owner.booking.all') }}" />
    @endpush
@endcan

@push('script')
<script>
    'use strict';

    $(document).ready(function() {
        const extensionTypeSelect = $('#extension_type');
        const extensionFields = $('.extension-fields');
        const submitBtn = $('#submitBtn');
        const extensionSummary = $('#extension_summary');
        
        // Booking data
        const bookingData = {
            currentTotal: {{ $booking->total_amount }},
            taxRate: {{ gs('tax_charge') ?? 0 }},
            currentCheckOut: '{{ $booking->check_out }}',
            rooms: [
                @foreach($booking->bookedRooms->unique('room_id') as $bookedRoom)
                {
                    id: {{ $bookedRoom->room_id }},
                    hourlyPrice: {{ $bookedRoom->room->roomType->hourly_price ?? 0 }},
                    dailyPrice: {{ $bookedRoom->room->roomType->daily_price ?? 0 }},
                    monthlyPrice: {{ $bookedRoom->room->roomType->monthly_price ?? 0 }},
                    currentFare: {{ $bookedRoom->fare }}
                },
                @endforeach
            ]
        };
        
        // Show/hide fields based on extension type
        extensionTypeSelect.on('change', function() {
            const selectedType = $(this).val();
            extensionFields.hide();
            extensionSummary.hide();
            submitBtn.prop('disabled', true);
            
            if (selectedType) {
                $(`#${selectedType}_fields`).show();
                calculateExtensionAmount();
            }
        });

        // Event listeners for different extension types
        $('#extension_hours, #new_check_out_datetime').on('change input', function() {
            if ($('#extension_type').val() === 'hourly') {
                calculateHourlyExtension();
            }
        });

        $('#new_check_out, #new_check_out_time').on('change', function() {
            if ($('#extension_type').val() === 'daily') {
                calculateDailyExtension();
            }
        });

        $('#extension_months, #new_check_out_monthly').on('change input', function() {
            if ($('#extension_type').val() === 'monthly') {
                calculateMonthlyExtension();
            }
        });

        function calculateHourlyExtension() {
            const hours = parseInt($('#extension_hours').val()) || 0;
            const newCheckOut = $('#new_check_out_datetime').val();
            
            if (hours > 0) {
                let totalExtensionAmount = 0;
                
                bookingData.rooms.forEach(room => {
                    const hourlyRate = room.hourlyPrice || (room.currentFare / 24); // Fallback calculation
                    totalExtensionAmount += hourlyRate * hours;
                });
                
                updateExtensionSummary(totalExtensionAmount);
                
                // Auto-calculate new checkout datetime if hours provided
                if (!newCheckOut && hours > 0) {
                    const currentCheckOut = new Date(bookingData.currentCheckOut);
                    const newDateTime = new Date(currentCheckOut.getTime() + (hours * 60 * 60 * 1000));
                    $('#new_check_out_datetime').val(formatDateTimeLocal(newDateTime));
                }
                
                submitBtn.prop('disabled', !newCheckOut);
            } else {
                extensionSummary.hide();
                submitBtn.prop('disabled', true);
            }
        }

        function calculateDailyExtension() {
            const newCheckOutDate = $('#new_check_out').val();
            const newCheckOutTime = $('#new_check_out_time').val();
            
            if (newCheckOutDate) {
                const currentCheckOut = new Date(bookingData.currentCheckOut);
                const newCheckOut = new Date(newCheckOutDate + ' ' + (newCheckOutTime || '{{ hotelSetting()?->checkout_time ?: '11:00:00' }}'));
                
                const diffTime = newCheckOut - currentCheckOut;
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                
                $('#calculated_days').val(diffDays + ' days');
                
                if (diffDays > 0) {
                    let totalExtensionAmount = 0;
                    
                    bookingData.rooms.forEach(room => {
                        const dailyRate = room.dailyPrice || room.currentFare; // Fallback calculation
                        totalExtensionAmount += dailyRate * diffDays;
                    });
                    
                    updateExtensionSummary(totalExtensionAmount);
                    submitBtn.prop('disabled', false);
                } else {
                    extensionSummary.hide();
                    submitBtn.prop('disabled', true);
                }
            } else {
                extensionSummary.hide();
                submitBtn.prop('disabled', true);
            }
        }

        function calculateMonthlyExtension() {
            const months = parseInt($('#extension_months').val()) || 0;
            const newCheckOut = $('#new_check_out_monthly').val();
            
            if (months > 0) {
                let totalExtensionAmount = 0;
                
                bookingData.rooms.forEach(room => {
                    const monthlyRate = room.monthlyPrice || room.currentFare; // Fallback calculation
                    totalExtensionAmount += monthlyRate * months;
                });
                
                updateExtensionSummary(totalExtensionAmount);
                
                // Auto-calculate new checkout date if months provided
                if (!newCheckOut && months > 0) {
                    const currentCheckOut = new Date(bookingData.currentCheckOut);
                    const newDate = new Date(currentCheckOut.setMonth(currentCheckOut.getMonth() + months));
                    $('#new_check_out_monthly').val(formatDate(newDate));
                }
                
                submitBtn.prop('disabled', !newCheckOut);
            } else {
                extensionSummary.hide();
                submitBtn.prop('disabled', true);
            }
        }

        function updateExtensionSummary(extensionAmount) {
            const taxAmount = (extensionAmount * bookingData.taxRate) / 100;
            const totalExtension = extensionAmount + taxAmount;
            const newTotal = bookingData.currentTotal + totalExtension;
            
            $('#extension_amount_display').text('{{ gs('cur_sym') }}' + extensionAmount.toFixed(2));
            $('#tax_amount_display').text('{{ gs('cur_sym') }}' + taxAmount.toFixed(2));
            $('#total_extension_display').text('{{ gs('cur_sym') }}' + totalExtension.toFixed(2));
            $('#new_total_display').text('{{ gs('cur_sym') }}' + newTotal.toFixed(2));
            
            extensionSummary.show();
        }

        function calculateExtensionAmount() {
            const extensionType = $('#extension_type').val();
            
            if (extensionType === 'hourly') {
                calculateHourlyExtension();
            } else if (extensionType === 'daily') {
                calculateDailyExtension();
            } else if (extensionType === 'monthly') {
                calculateMonthlyExtension();
            }
        }

        function formatDateTimeLocal(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            const hours = String(date.getHours()).padStart(2, '0');
            const minutes = String(date.getMinutes()).padStart(2, '0');
            return `${year}-${month}-${day}T${hours}:${minutes}`;
        }

        function formatDate(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        // Form validation
        $('#extendBookingForm').on('submit', function(e) {
            const extensionType = $('#extension_type').val();
            let isValid = true;
            
            if (extensionType === 'hourly') {
                if (!$('#extension_hours').val() || !$('#new_check_out_datetime').val()) {
                    isValid = false;
                }
            } else if (extensionType === 'daily') {
                if (!$('#new_check_out').val()) {
                    isValid = false;
                }
            } else if (extensionType === 'monthly') {
                if (!$('#extension_months').val() || !$('#new_check_out_monthly').val()) {
                    isValid = false;
                }
            } else {
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
                notify('error', 'Please fill in all required fields');
            }
        });
    });
</script>
@endpush