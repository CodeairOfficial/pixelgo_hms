@php
    $bookedRooms = [];
    $i = 0;
    // Determine booking type explicitly
    $bookingType = request('booking_type', 'daily'); // Default to daily
    $isHourly = $bookingType === 'hourly';
    $isMonthly = $bookingType === 'monthly';
    
    // Log booking type and request parameters
    \Log::info('Booking Type Debug', [
        'booking_type' => $bookingType,
        'is_hourly' => $isHourly,
        'is_monthly' => $isMonthly,
        'checkin_date' => request('checkin_date'),
        'checkout_date' => request('checkout_date'),
        'checkin_time' => request('checkin_time'),
        'checkout_time' => request('checkout_time'),
        'duration_months' => request('duration_months')
    ]);
@endphp

<div class="col-lg-12 parentDiv">
    <div class="card roomType" data-room_type="{{ $roomType->id }}">
        <div class="card-header position-relative">
            <button class="btn btn--danger removeRoomTypeBtn" data-room_type_id="{{ $roomType->id }}"><i class="las la-times me-0"></i></button>
            <div class="d-flex justify-content-between flex-wrap gap-2">
                <div class="card-title">
                    <h5 class="mb-0">{{ __($roomType->name) }}</h5>
                    <small>@lang('Selected Room'): {{ $numberOfRooms }}, @lang('Total Available'): {{ $roomType->available_rooms }}</small>
                </div>
                <div class="d-flex justify-content-end align-items-center gap-2">
                    <form action="" class="resetRoomForm" method="GET">
                        <input name="reset_room_type_id" type="hidden" value="{{ $roomType->id }}">
                        <div class="row align-items-center">
                            <div class="col-lg-3">
                                <label>@lang('Rooms')</label>
                            </div>
                            <div class="col-lg-9">
                                <div class="input-group">
                                    <input class="form-control" min="1" name="reset_number_of_rooms" type="number" value="{{ $numberOfRooms }}">
                                    <button class="input-group-text" type="submit">@lang('Update')</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="d-flex justify-content-between flex-wrap gap-2">
                <div class="pb-3">
                    <span class="fas fa-circle text--danger"></span>
                    <span class="mr-5">@lang('Booked')</span>
                    <span class="fas fa-circle text--success"></span>
                    <span class="mr-5">@lang('Selected')</span>
                    <span class="fas fa-circle text--primary"></span>
                    <span>@lang('Available')</span>
                </div>
                <div class="pb-3">
                    <small>@lang('Capacity'): {{ $roomType->total_adult . ' ' . Str::plural('Adult', $roomType->total_adult) . ' , ' . $roomType->total_child . ' ' . Str::plural('Child', $roomType->total_child) }}</small>
                </div>
                <div class="pb-3">
                    @php
                        $price = $isMonthly ? $roomType->monthly_price : ($isHourly ? $roomType->hourly_price : $roomType->daily_price);
                        $discountValue = $isMonthly ? ($roomType->monthly_discount ?? 0) : ($isHourly ? ($roomType->hourly_discount ?? 0) : ($roomType->discount ?? 0));
                    @endphp
                    <small>
                        @lang('Price'): {{ getAmount($price) }}
                        @if($discountValue)
                            &nbsp;|&nbsp;@lang('Discount'): {{ getAmount($discountValue) }}
                        @endif
                    </small>
                </div>
            </div>
            <div class="table-responsive table-responsive--sm">
                <table class="table-bordered booking-table table">
                    <thead>
                        <tr>
                            <th>@lang('Date/Time')</th>
                            <th>@lang('Room')</th>
                        </tr>
                    </thead>
                    <tbody class="room-table-body">
                        <tr class="table-row" data-room_type_id="{{ $roomType->id }}">
                            <td class="text-center">
                                @if($isHourly)
                                    {{ $checkIn->format('d M, Y H:i') }} - {{ $checkOut->format('H:i') }}
                                @elseif($isMonthly)
                                    {{ $checkIn->format('d M, Y') }} - {{ $checkOut->format('d M, Y') }} (@lang('Monthly'))
                                @else
                                    {{ $checkIn->format('d M, Y') }} - {{ $checkOut->format('d M, Y') }}
                                @endif
                            </td>
                            <td class="room-column @if ($i == 0) first-column-rooms @endif" data-number_of_rooms="{{ $numberOfRooms }}" data-room_type_id="{{ $roomType->id }}">
                                    <div class="d-flex w-100 flex-wrap gap-2">
                                        @foreach ($rooms as $room)
                                            @php
                                                $bookedRooms[$room->room_number] = $bookedRooms[$room->room_number] ?? 0;
                                                // Set appropriate pricing based on booking type
                                                $unitFare = 0;
                                                $discount = 0;
                                                if ($isMonthly) {
                                                    $unitFare = getAmount($room->roomType->monthly_price);
                                                    $discount = getAmount($room->roomType->monthly_discount ?? 0);
                                                } elseif ($isHourly) {
                                                    $unitFare = getAmount($room->roomType->hourly_price);
                                                    $discount = getAmount($room->roomType->hourly_discount ?? 0);
                                                } else {
                                                    $unitFare = getAmount($room->roomType->daily_price);
                                                    $discount = getAmount($room->roomType->discount ?? 0);
                                                }
                                                
                                                // Log room pricing
                                                \Log::info('Room Pricing Debug', [
                                                    'room_number' => $room->room_number,
                                                    'room_type_id' => $room->roomType->id,
                                                    'unit_fare' => $unitFare,
                                                    'discount' => $discount,
                                                    'daily_price' => $room->roomType->daily_price,
                                                    'hourly_price' => $room->roomType->hourly_price,
                                                    'monthly_price' => $room->roomType->monthly_price,
                                                    'booking_type' => $bookingType
                                                ]);
                                            @endphp
                                            @if ($bookedRooms[$room->room_number] > 0)
                                                <button class="btn btn--danger btn-sm room-btn" disabled room="room-{{ $room->room_number }}">{{ $room->room_number }}</button>
                                            @else
                                                <button class="btn btn--primary btn-sm room-btn available" 
                                                        data-booked_status="0"
                                                        data-room_id="{{ $room->id }}" 
                                                        data-unit_fare="{{ $unitFare }}" 
                                                        data-discount="{{ $discount }}" 
                                                        data-room_type_id="{{ $room->roomType->id }}" 
                                                        data-date="{{ $checkIn->format('m/d/Y') }}"
                                                        @if($isHourly)
                                                            data-is_hourly="1"
                                                            data-checkin_time="{{ $checkIn->format('H:i') }}"
                                                            data-checkout_time="{{ $checkOut->format('H:i') }}"
                                                        @elseif($isMonthly)
                                                            data-is_monthly="1"
                                                            data-duration_months="{{ request('duration_months', 1) }}"
                                                        @else
                                                            data-is_hourly="0"
                                                            data-is_monthly="0"
                                                        @endif
                                                        room="room-{{ $room->room_number }}" 
                                                        data-room="{{ $room }}">
                                                        {{ $room->room_number }}
                                                </button>
                                            @endif
                                        @endforeach
                                    </div>
                                </td>
                            </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>