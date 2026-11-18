@extends('theme::layout')

@section('content')
<div class="container py-5">
    <h1>{{ $pageTitle ?? 'Booking' }}</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(isset($pendingBooking) && $pendingBooking)
        <div class="alert alert-warning">
            You already have a pending booking ({{ $pendingBooking->booking_number ?? '#' . $pendingBooking->id }}).
            <a href="{{ route('vendor.booking.summary') }}">Continue to summary</a>
        </div>
    @endif

    @if(isset($roomType) && $roomType)
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">
                        <h3 class="card-title">{{ $roomType->name }}</h3>
                        <p class="text-muted mb-1">{{ $hotel->name ?? '' }}</p>
                        <p class="mb-0">
                            @if($nightly)
                                {{ $website->currency_code ?? 'INR' }} {{ number_format($nightly, 2) }} per night
                            @endif
                            @if($discount)
                                <span class="badge bg-success ms-2">{{ $discount }}% off</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Your stay</h4>
                        <form method="POST" action="{{ route('guest.booking.selection') }}" id="booking-form">
                            @csrf
                            <input type="hidden" name="room_type_id" value="{{ $roomType->id }}">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="booking_type">Booking type</label>
                                    <select class="form-select" id="booking_type" name="booking_type" required>
                                        <option value="daily" {{ old('booking_type', $selection['booking_type'] ?? 'daily') === 'daily' ? 'selected' : '' }}>Daily</option>
                                        <option value="hourly" {{ old('booking_type', $selection['booking_type'] ?? '') === 'hourly' ? 'selected' : '' }}>Hourly</option>
                                        <option value="monthly" {{ old('booking_type', $selection['booking_type'] ?? '') === 'monthly' ? 'selected' : '' }}>Monthly</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="rooms">Rooms</label>
                                    <input type="number" class="form-control" id="rooms" name="rooms" min="1" value="{{ old('rooms', $selection['rooms'] ?? 1) }}" required>
                                </div>
                                <div class="col-md-6" id="field-checkin-date">
                                    <label class="form-label" for="checkin_date">Check-in date</label>
                                    <input type="date" class="form-control" id="checkin_date" name="checkin_date" value="{{ old('checkin_date', $selection['checkin_date'] ?? '') }}">
                                </div>
                                <div class="col-md-6" id="field-checkout-date">
                                    <label class="form-label" for="checkout_date">Check-out date</label>
                                    <input type="date" class="form-control" id="checkout_date" name="checkout_date" value="{{ old('checkout_date', $selection['checkout_date'] ?? '') }}">
                                </div>
                                <div class="col-md-6 d-none" id="field-checkin-time">
                                    <label class="form-label" for="checkin_time">Check-in time</label>
                                    <input type="time" class="form-control" id="checkin_time" name="checkin_time" value="{{ old('checkin_time', $selection['checkin_time'] ?? '') }}">
                                </div>
                                <div class="col-md-6 d-none" id="field-checkout-time">
                                    <label class="form-label" for="checkout_time">Check-out time</label>
                                    <input type="time" class="form-control" id="checkout_time" name="checkout_time" value="{{ old('checkout_time', $selection['checkout_time'] ?? '') }}">
                                </div>
                                <div class="col-md-6 d-none" id="field-duration-months">
                                    <label class="form-label" for="duration_months">Duration (months)</label>
                                    <input type="number" class="form-control" id="duration_months" name="duration_months" min="1" value="{{ old('duration_months', $selection['duration_months'] ?? 1) }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="total_adult">Adults</label>
                                    <input type="number" class="form-control" id="total_adult" name="total_adult" min="1" value="{{ old('total_adult', $selection['total_adult'] ?? 1) }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="total_child">Children</label>
                                    <input type="number" class="form-control" id="total_child" name="total_child" min="0" value="{{ old('total_child', $selection['total_child'] ?? 0) }}">
                                </div>
                            </div>

                            <div class="mt-4">
                                <p class="mb-1">Estimated total: <strong id="estimated-total"></strong></p>
                                <p class="text-muted small mb-0">Includes {{ $gstRate }}% GST. Final amount is confirmed at checkout.</p>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg mt-3">Continue to booking</button>
                            @if(!isset($guest) || !$guest)
                                <p class="text-muted small mt-2 mb-0">You will be asked to log in before the booking is confirmed.</p>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info">
            Choose a room to start your booking.
        </div>
        <a href="{{ route('vendor.rooms') }}" class="btn btn-primary">View Rooms</a>
    @endif
</div>

@if(isset($roomType) && $roomType)
<script>
(function () {
    var nightly = {{ $nightly ?: 0 }};
    var discount = {{ $discount ?: 0 }};
    var gstRate = {{ $gstRate ?: 0 }};
    var typeSelect = document.getElementById('booking_type');
    var roomsInput = document.getElementById('rooms');
    var checkinDate = document.getElementById('checkin_date');
    var checkoutDate = document.getElementById('checkout_date');
    var durationMonths = document.getElementById('duration_months');
    var totalEl = document.getElementById('estimated-total');

    function toggleFields() {
        var type = typeSelect.value;
        document.getElementById('field-checkin-time').classList.toggle('d-none', type !== 'hourly');
        document.getElementById('field-checkout-time').classList.toggle('d-none', type !== 'hourly');
        document.getElementById('field-duration-months').classList.toggle('d-none', type !== 'monthly');
        document.getElementById('field-checkout-date').classList.toggle('d-none', type === 'monthly');
        checkinDate.required = type !== 'monthly';
        checkoutDate.required = type === 'daily';
    }

    function updateEstimate() {
        var rooms = parseInt(roomsInput.value, 10) || 1;
        var base = nightly * rooms;
        if (typeSelect.value === 'daily' && checkinDate.value && checkoutDate.value) {
            var nights = Math.max(1, Math.round((new Date(checkoutDate.value) - new Date(checkinDate.value)) / 86400000));
            base = nightly * rooms * nights;
        }
        if (typeSelect.value === 'monthly') {
            base = nightly * rooms * 30 * (parseInt(durationMonths.value, 10) || 1);
        }
        var afterDiscount = base * (1 - discount / 100);
        var total = afterDiscount * (1 + gstRate / 100);
        totalEl.textContent = total.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    [typeSelect, roomsInput, checkinDate, checkoutDate, durationMonths].forEach(function (el) {
        el.addEventListener('change', function () { toggleFields(); updateEstimate(); });
    });
    toggleFields();
    updateEstimate();
})();
</script>
@endif
@endsection
