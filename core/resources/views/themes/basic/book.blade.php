@extends('theme::layout')

@section('content')
<div class="astryx-booking-container py-4">
    <!-- Stepper Navigation -->
    <nav class="astryx-stepper" aria-label="Booking Progress">
        <div class="stepper-step completed">
            <span class="step-num"><i class="las la-check"></i></span>
            <span class="step-label">Select Room</span>
        </div>
        <div class="stepper-divider active"></div>
        <div class="stepper-step active" aria-current="step">
            <span class="step-num">2</span>
            <span class="step-label">Stay Details</span>
        </div>
        <div class="stepper-divider"></div>
        <div class="stepper-step">
            <span class="step-num">3</span>
            <span class="step-label">Guest KYC</span>
        </div>
        <div class="stepper-divider"></div>
        <div class="stepper-step">
            <span class="step-num">4</span>
            <span class="step-label">Confirmation</span>
        </div>
    </nav>

    @if(isset($errors) && $errors->any())
        <div class="astryx-alert alert-danger mb-4">
            <i class="las la-exclamation-circle alert-icon"></i>
            <div>
                <strong class="d-block mb-1">Please correct the following:</strong>
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    @if(isset($pendingBooking) && $pendingBooking)
        <div class="astryx-alert alert-warning mb-4">
            <i class="las la-clock alert-icon"></i>
            <div>
                You have a pending reservation ({{ $pendingBooking->booking_number ?? '#' . $pendingBooking->id }}).
                <a href="{{ route('vendor.booking.summary') }}" class="alert-link fw-bold ms-1">Continue to Summary Folio &rarr;</a>
            </div>
        </div>
    @endif

    @if(isset($roomType) && $roomType)
        <div class="astryx-booking-grid">
            <!-- Form Column -->
            <div class="booking-main-col">
                <!-- Room Header Card -->
                <div class="astryx-card room-meta-card mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="astryx-chip chip-primary">{{ $roomType->bedType->name ?? 'Premium Bedding' }}</span>
                                @if($discount)
                                    <span class="astryx-chip chip-success">{{ $discount }}% Direct Off</span>
                                @endif
                            </div>
                            <h2 class="room-title mb-1">{{ $roomType->name }}</h2>
                            <p class="hotel-name text-muted mb-0"><i class="las la-hotel"></i> {{ $hotel->name ?? 'Hotel' }}</p>
                        </div>
                        <div class="text-end">
                            <span class="tariff-label d-block text-muted small">Tariff from</span>
                            <span class="tariff-val text-primary fw-bold fs-4">
                                {{ $website->currency_code ?? 'INR' }} {{ number_format($nightly, 2) }}
                            </span>
                            <span class="tariff-period text-muted small">/ night</span>
                        </div>
                    </div>
                </div>

                <!-- Stay Configuration Form -->
                <div class="astryx-card">
                    <h4 class="card-heading mb-3"><i class="las la-calendar me-1 text-primary"></i> 1. Reservation Format & Dates</h4>
                    <form method="POST" action="{{ route('guest.booking.selection') }}" id="booking-form">
                        @csrf
                        <input type="hidden" name="room_type_id" value="{{ $roomType->id }}">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="astryx-label" for="booking_type">Stay Format</label>
                                <select class="astryx-select" id="booking_type" name="booking_type" required>
                                    <option value="daily" {{ old('booking_type', $selection['booking_type'] ?? 'daily') === 'daily' ? 'selected' : '' }}>Daily Stay (Standard Nightly)</option>
                                    <option value="hourly" {{ old('booking_type', $selection['booking_type'] ?? '') === 'hourly' ? 'selected' : '' }}>Hourly Transit Stay</option>
                                    <option value="monthly" {{ old('booking_type', $selection['booking_type'] ?? '') === 'monthly' ? 'selected' : '' }}>Monthly Extended Stay</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="astryx-label" for="rooms">Number of Rooms</label>
                                <input type="number" class="astryx-input" id="rooms" name="rooms" min="1" max="10" value="{{ old('rooms', $selection['rooms'] ?? 1) }}" required>
                            </div>

                            <div class="col-md-6" id="field-checkin-date">
                                <label class="astryx-label" for="checkin_date">Check-in Date</label>
                                <div class="astryx-input-icon">
                                    <i class="las la-calendar-check"></i>
                                    <input type="date" class="astryx-input" id="checkin_date" name="checkin_date" value="{{ old('checkin_date', $selection['checkin_date'] ?? now()->format('Y-m-d')) }}">
                                </div>
                            </div>

                            <div class="col-md-6" id="field-checkout-date">
                                <label class="astryx-label" for="checkout_date">Check-out Date</label>
                                <div class="astryx-input-icon">
                                    <i class="las la-calendar-times"></i>
                                    <input type="date" class="astryx-input" id="checkout_date" name="checkout_date" value="{{ old('checkout_date', $selection['checkout_date'] ?? now()->addDay()->format('Y-m-d')) }}">
                                </div>
                            </div>

                            <div class="col-md-6 d-none" id="field-checkin-time">
                                <label class="astryx-label" for="checkin_time">Check-in Time</label>
                                <input type="time" class="astryx-input" id="checkin_time" name="checkin_time" value="{{ old('checkin_time', $selection['checkin_time'] ?? '') }}">
                            </div>

                            <div class="col-md-6 d-none" id="field-checkout-time">
                                <label class="astryx-label" for="checkout_time">Check-out Time</label>
                                <input type="time" class="astryx-input" id="checkout_time" name="checkout_time" value="{{ old('checkout_time', $selection['checkout_time'] ?? '') }}">
                            </div>

                            <div class="col-md-6 d-none" id="field-duration-months">
                                <label class="astryx-label" for="duration_months">Stay Duration (Months)</label>
                                <input type="number" class="astryx-input" id="duration_months" name="duration_months" min="1" max="12" value="{{ old('duration_months', $selection['duration_months'] ?? 1) }}">
                            </div>

                            <div class="col-md-6">
                                <label class="astryx-label" for="total_adult">Adult Guests</label>
                                <input type="number" class="astryx-input" id="total_adult" name="total_adult" min="1" max="20" value="{{ old('total_adult', $selection['total_adult'] ?? 1) }}">
                            </div>

                            <div class="col-md-6">
                                <label class="astryx-label" for="total_child">Children (Under 12)</label>
                                <input type="number" class="astryx-input" id="total_child" name="total_child" min="0" max="10" value="{{ old('total_child', $selection['total_child'] ?? 0) }}">
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Sticky Folio Summary Column -->
            <aside class="booking-sidebar-col">
                <div class="astryx-card sticky-folio">
                    <div class="folio-head">
                        <h4 class="folio-heading mb-0">Reservation Folio</h4>
                        <span class="live-pill"><span class="dot"></span> Real-time</span>
                    </div>

                    <div class="folio-breakdown mt-3">
                        <div class="folio-row">
                            <span class="lbl">Base Room Fare</span>
                            <span class="val">{{ $website->currency_code ?? 'INR' }} <span id="folio-base">0.00</span></span>
                        </div>

                        <div class="folio-row" id="folio-discount-row" style="display:none;">
                            <span class="lbl text-success">Direct Discount ({{ $discount }}%)</span>
                            <span class="val text-success">- {{ $website->currency_code ?? 'INR' }} <span id="folio-discount">0.00</span></span>
                        </div>

                        <div class="folio-row">
                            <span class="lbl">GST Tax (SAC 9963 &bull; {{ $gstRate }}%)</span>
                            <span class="val">{{ $website->currency_code ?? 'INR' }} <span id="folio-tax">0.00</span></span>
                        </div>

                        <div class="folio-divider my-2"></div>

                        <div class="folio-total-row">
                            <div>
                                <span class="total-title">Total Payable</span>
                                <span class="tax-inclusive-tag d-block text-muted">All statutory taxes included</span>
                            </div>
                            <span class="total-price text-primary">
                                {{ $website->currency_code ?? 'INR' }} <strong id="estimated-total">0.00</strong>
                            </span>
                        </div>
                    </div>

                    <div class="folio-actions mt-4">
                        <button type="submit" form="booking-form" class="astryx-btn-primary w-100">
                            Continue to Guest Details <i class="las la-arrow-right ms-1"></i>
                        </button>

                        @if(!isset($guest) || !$guest)
                            <p class="auth-hint text-center text-muted small mt-2 mb-0">
                                <i class="las la-user-check"></i> Guest login or quick registration at next step.
                            </p>
                        @endif

                        <div class="trust-notice mt-3">
                            <i class="las la-shield-alt text-success"></i> Free cancellation &amp; instant booking confirmation.
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    @else
        <div class="astryx-alert alert-info">
            <i class="las la-info-circle alert-icon"></i>
            <div>
                Please choose a room from the inventory to start your reservation.
            </div>
        </div>
        <a href="{{ route('vendor.rooms') }}" class="astryx-btn-primary mt-3 d-inline-flex">View Available Rooms</a>
    @endif
</div>

<style>
/* Astryx Design Tokens for Booking Engine */
.astryx-booking-container { max-width: 1140px; margin: 0 auto; padding: 0 16px; }
.astryx-stepper { display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 28px; }
.stepper-step { display: flex; align-items: center; gap: 8px; font-size: 0.85rem; font-weight: 500; color: #64748b; }
.stepper-step.active { color: #0284c7; font-weight: 700; }
.stepper-step.completed { color: #16a34a; }
.step-num { width: 24px; height: 24px; border-radius: 50%; display: grid; place-items: center; font-size: 0.72rem; background: #e2e8f0; color: #475569; }
.stepper-step.active .step-num { background: #0284c7; color: #fff; }
.stepper-step.completed .step-num { background: #dcfce7; color: #16a34a; }
.stepper-divider { width: 32px; height: 2px; background: #e2e8f0; }

.astryx-alert { display: flex; align-items: flex-start; gap: 12px; padding: 14px 16px; border-radius: 8px; border: 1px solid transparent; font-size: 0.9rem; }
.alert-icon { font-size: 1.3rem; flex-shrink: 0; margin-top: 2px; }
.alert-danger { background: #fef2f2; border-color: #fecaca; color: #991b1b; }
.alert-warning { background: #fffbeb; border-color: #fde68a; color: #92400e; }
.alert-info { background: #f0f9ff; border-color: #bae6fd; color: #0369a1; }

.astryx-booking-grid { display: grid; grid-template-columns: 1fr 380px; gap: 24px; align-items: start; }
@media (max-width: 991px) { .astryx-booking-grid { grid-template-columns: 1fr; } }

.astryx-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 22px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); }
.room-meta-card { background: #f8fafc; border-left: 4px solid #0284c7; }
.room-title { font-size: 1.35rem; font-weight: 800; color: #0f172a; }
.astryx-chip { font-size: 0.72rem; font-weight: 700; padding: 3px 8px; border-radius: 4px; display: inline-block; }
.chip-primary { background: #e0f2fe; color: #0369a1; }
.chip-success { background: #dcfce7; color: #15803d; }

.astryx-label { font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 6px; display: block; }
.astryx-input, .astryx-select { width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 10px 12px; font-size: 0.92rem; color: #0f172a; background: #ffffff; }
.astryx-input:focus, .astryx-select:focus { outline: none; border-color: #0284c7; box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15); }
.astryx-input-icon { position: relative; }
.astryx-input-icon i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #64748b; font-size: 1.1rem; }
.astryx-input-icon input { padding-left: 36px; }

.sticky-folio { position: sticky; top: 20px; }
.folio-head { display: flex; justify-content: space-between; align-items: center; padding-bottom: 12px; border-bottom: 1px solid #e2e8f0; }
.folio-heading { font-size: 1.05rem; font-weight: 700; color: #0f172a; }
.live-pill { font-size: 0.7rem; font-weight: 700; color: #16a34a; background: #dcfce7; padding: 2px 8px; border-radius: 12px; display: inline-flex; align-items: center; gap: 4px; }
.live-pill .dot { width: 6px; height: 6px; border-radius: 50%; background: #16a34a; }

.folio-row { display: flex; justify-content: space-between; font-size: 0.88rem; color: #475569; margin-bottom: 8px; }
.folio-row .val { font-variant-numeric: tabular-nums; font-weight: 500; }
.folio-divider { height: 1px; background: #e2e8f0; }
.folio-total-row { display: flex; justify-content: space-between; align-items: baseline; padding-top: 6px; }
.total-title { font-size: 0.95rem; font-weight: 800; color: #0f172a; }
.tax-inclusive-tag { font-size: 0.72rem; }
.total-price { font-size: 1.45rem; font-weight: 800; font-variant-numeric: tabular-nums; }

.astryx-btn-primary { background: #0284c7; color: #ffffff; font-weight: 600; font-size: 0.95rem; padding: 12px 18px; border-radius: 6px; border: none; cursor: pointer; text-decoration: none; display: inline-flex; justify-content: center; align-items: center; transition: background 0.15s ease; }
.astryx-btn-primary:hover { background: #0369a1; color: #ffffff; }
.trust-notice { font-size: 0.75rem; color: #64748b; text-align: center; }
</style>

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
    var folioBase = document.getElementById('folio-base');
    var folioTax = document.getElementById('folio-tax');
    var folioDiscount = document.getElementById('folio-discount');
    var folioDiscountRow = document.getElementById('folio-discount-row');

    function toggleFields() {
        var type = typeSelect.value;
        var checkinTimeField = document.getElementById('field-checkin-time');
        var checkoutTimeField = document.getElementById('field-checkout-time');
        var durationMonthsField = document.getElementById('field-duration-months');
        var checkoutDateField = document.getElementById('field-checkout-date');

        if (checkinTimeField) checkinTimeField.classList.toggle('d-none', type !== 'hourly');
        if (checkoutTimeField) checkoutTimeField.classList.toggle('d-none', type !== 'hourly');
        if (durationMonthsField) durationMonthsField.classList.toggle('d-none', type !== 'monthly');
        if (checkoutDateField) checkoutDateField.classList.toggle('d-none', type === 'monthly');

        checkinDate.required = type !== 'monthly';
        checkoutDate.required = type === 'daily';
    }

    function updateEstimate() {
        var rooms = parseInt(roomsInput.value, 10) || 1;
        var base = nightly * rooms;
        if (typeSelect.value === 'daily' && checkinDate.value && checkoutDate.value) {
            var diff = Math.round((new Date(checkoutDate.value) - new Date(checkinDate.value)) / 86400000);
            var nights = Math.max(1, diff);
            base = nightly * rooms * nights;
        }
        if (typeSelect.value === 'monthly') {
            base = nightly * rooms * 30 * (parseInt(durationMonths.value, 10) || 1);
        }

        var discountAmt = (discount > 0) ? (base * (discount / 100)) : 0;
        var afterDiscount = base - discountAmt;
        var taxAmt = afterDiscount * (gstRate / 100);
        var total = afterDiscount + taxAmt;

        if (folioBase) folioBase.textContent = base.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
        if (folioTax) folioTax.textContent = taxAmt.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
        if (folioDiscountRow) {
            if (discount > 0) {
                folioDiscountRow.style.display = 'flex';
                if (folioDiscount) folioDiscount.textContent = discountAmt.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
            } else {
                folioDiscountRow.style.display = 'none';
            }
        }
        totalEl.textContent = total.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    [typeSelect, roomsInput, checkinDate, checkoutDate, durationMonths].forEach(function (el) {
        if (el) el.addEventListener('change', function () { toggleFields(); updateEstimate(); });
    });
    toggleFields();
    updateEstimate();
})();
</script>
@endif
@endsection
