@extends($activeTemplate . 'layouts.frontend')

@section('content')
<section class="pt-120 pb-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="section-header text-center mb-5">
                    <h2 class="section-title">@lang('Book Your Stay')</h2>
                    <p class="mt-3">@lang('Find the perfect room for your needs.')</p>
                </div>

                @if($roomType)
                    {{-- S12: real booking entry for one room. --}}
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <div class="d-flex gap-3 align-items-center">
                                <img src="{{ $roomType->image }}" alt="{{ $roomType->name }}" style="width:120px; height:90px; object-fit:cover; border-radius:8px;">
                                <div>
                                    <h4 class="mb-1">{{ __($roomType->name) }}</h4>
                                    <p class="mb-0 text--base fw-bold">{{ showAmount($roomType->daily_price) }} {{ gs('cur_text') }} / @lang('Night')</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($pendingBooking)
                        <div class="card border-0 shadow-sm mb-4" style="border:1px solid #16a34a;">
                            <div class="card-body p-4">
                                <div class="alert mb-3" style="background:#f0fdf4; border:1px solid #16a34a; color:#14532d;">
                                    <strong>Your selection is saved.</strong> Booking #{{ $pendingBooking->booking_number }}
                                </div>
                                <table class="table mb-3">
                                    <tbody>
                                        <tr><th>Check-In</th><td>{{ $selection['checkin_date'] ?? '' }}</td></tr>
                                        <tr><th>Check-Out</th><td>{{ $selection['checkout_date'] ?? '' }}</td></tr>
                                        <tr><th>Rooms</th><td>{{ $selection['rooms'] ?? 1 }}</td></tr>
                                        <tr><th>Total (incl. GST)</th><td class="fw-bold">{{ showAmount($pendingBooking->total_amount) }}</td></tr>
                                    </tbody>
                                </table>
                                <a href="{{ url('/booking/checkout') }}" class="btn btn--base w-100">Continue to Checkout</a>
                                <a href="{{ route('vendor.room.detail', ['slug' => $roomType->slug]) }}" class="btn btn-outline-secondary w-100 mt-2">Change Dates</a>
                            </div>
                        </div>
                    @else
                        @php
                            $estGst = max(0, $nightly - $discount) * $gstRate / 100;
                            $estTotal = max(0, $nightly - $discount) + $estGst;
                        @endphp
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-3">Price breakup <small class="text-muted">(estimated, 1 night)</small></h5>
                                <table class="table mb-2">
                                    <tbody>
                                        <tr><th>Room fare</th><td class="text-end">{{ showAmount($nightly) }}</td></tr>
                                        @if($discount > 0)
                                        <tr><th>Discount</th><td class="text-end text-success">&minus;{{ showAmount($discount) }}</td></tr>
                                        @endif
                                        <tr><th>GST ({{ $gstRate }}%)</th><td class="text-end">{{ showAmount($estGst) }}</td></tr>
                                        <tr><th>Estimated total</th><td class="text-end fw-bold">{{ showAmount($estTotal) }}</td></tr>
                                    </tbody>
                                </table>
                                <p class="text-muted small mb-0">The exact total is calculated at checkout for your dates. Payment is by UPI / Card via Razorpay at checkout.</p>
                            </div>
                        </div>

                        @if($guest)
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-body p-4">
                                    <h5 class="fw-bold mb-3">Guest details</h5>
                                    <p class="mb-1"><strong>{{ $guest->name }}</strong></p>
                                    <p class="mb-1 text-muted">{{ $guest->email }}</p>
                                    @if($guest->mobile)<p class="mb-0 text-muted">{{ $guest->mobile }}</p>@endif
                                </div>
                            </div>
                        @else
                            <div class="alert mb-4" style="background:#fff7ed; border:1px solid #ff8204; color:#7c2d12;">
                                <strong>Login Required to Book.</strong> Your room and dates are saved when you log in, and you continue straight to checkout.
                                <span class="d-block mt-2">
                                    <a href="{{ route('vendor.guest.login') }}" class="fw-bold" style="color:#ff8204;">Login</a>
                                    or
                                    <a href="{{ route('vendor.guest.register') }}" class="fw-bold" style="color:#ff8204;">Create Account</a>
                                </span>
                            </div>
                        @endif

                        <div class="booking-widget p-4 border rounded shadow-sm bg-white">
                            <form id="bookForm" action="{{ route('guest.booking.selection') }}" method="POST">
                                @csrf
                                <input type="hidden" name="room_type_id" value="{{ $roomType->id }}">
                                <input type="hidden" name="booking_type" value="daily">
                                <input type="hidden" name="rooms" value="1">
                                <div class="row gy-3">
                                    <div class="col-md-6">
                                        <label class="form-label">@lang('Check-In Date')</label>
                                        <input type="date" name="checkin_date" class="form-control" required min="{{ date('Y-m-d') }}" value="{{ request('checkin') }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">@lang('Check-Out Date')</label>
                                        <input type="date" name="checkout_date" class="form-control" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" value="{{ request('checkout') }}">
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">@lang('Guests')</label>
                                        <input type="number" name="total_adult" class="form-control" min="1" max="{{ $roomType->total_adult + $roomType->total_child }}" value="{{ request('adults', 1) }}" required>
                                    </div>
                                    <div class="col-12">
                                        <div id="bookError" class="alert alert-danger d-none"></div>
                                        <button type="submit" class="btn btn--base w-100 mt-3">@lang('Book Now')</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <script>
                            // saveSelection answers JSON (401 + login_url when
                            // anonymous, so the selection is stashed first);
                            // a plain form POST would print that JSON, so
                            // submit by fetch and follow it to checkout.
                            document.getElementById('bookForm').addEventListener('submit', async function (e) {
                                e.preventDefault();
                                const box = document.getElementById('bookError');
                                box.classList.add('d-none');
                                const res = await fetch(this.action, {
                                    method: 'POST',
                                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                    body: new FormData(this)
                                });
                                const json = await res.json().catch(() => ({}));
                                if (res.ok && json.success) {
                                    window.location.href = '/booking/checkout';
                                } else if (res.status === 401 && json.login_url) {
                                    window.location.href = json.login_url;
                                } else {
                                    box.textContent = json.message || 'Could not save your selection. Please try again.';
                                    box.classList.remove('d-none');
                                }
                            });
                        </script>
                    @endif
                @else
                    <div class="booking-widget p-5 border rounded shadow-sm bg-white">
                        <form action="{{ route('vendor.rooms') }}" method="GET">
                            <div class="row gy-3">
                                <div class="col-md-6">
                                    <label class="form-label">@lang('Check-In Date')</label>
                                    <input type="date" name="checkin" class="form-control" required min="{{ date('Y-m-d') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">@lang('Check-Out Date')</label>
                                    <input type="date" name="checkout" class="form-control" required min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">@lang('Guests')</label>
                                    <input type="number" name="adults" class="form-control" min="1" value="1" required>
                                </div>
                                @if(isset($outlets) && $outlets->count() > 1)
                                <div class="col-md-12">
                                    <label class="form-label">@lang('Location')</label>
                                    <select name="outlet" class="form-control">
                                        <option value="">@lang('All locations')</option>
                                        @foreach($outlets as $outlet)
                                            <option value="{{ $outlet->id }}" {{ (string)($selectedOutlet ?? '') === (string)$outlet->id ? 'selected' : '' }}>{{ $outlet->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @elseif(isset($outlets) && $outlets->count() === 1)
                                    <input type="hidden" name="outlet" value="{{ $outlets->first()->id }}">
                                @endif
                                <div class="col-12">
                                    <button type="submit" class="btn btn--base w-100 mt-3">@lang('Search Rooms')</button>
                                </div>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
