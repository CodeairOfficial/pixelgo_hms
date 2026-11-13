@extends($activeTemplate . 'layouts.frontend')

@section('content')
{{-- S27 search / availability results. Room availability is real
     BookedRoom inventory; module rows come from the website's active
     flags. --}}
<section class="pt-120 pb-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="section-header text-center mb-5">
                    <h2 class="section-title">Search Availability</h2>
                    <p class="mt-3">Check rooms, tables and halls for your dates.</p>
                </div>

                <form method="GET" action="{{ route('vendor.search') }}" class="mb-5 p-4 border rounded shadow-sm bg-white">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label">Check-In</label>
                            <input type="date" name="checkin" class="form-control" required min="{{ date('Y-m-d') }}" value="{{ $checkin }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Check-Out</label>
                            <input type="date" name="checkout" class="form-control" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" value="{{ $checkout }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Guests</label>
                            <input type="number" name="adults" class="form-control" min="1" value="{{ $adults }}" required>
                        </div>
                        @if(isset($outlets) && $outlets->count() > 1)
                        <div class="col-md-2">
                            <label class="form-label">Location</label>
                            <select name="outlet" class="form-control">
                                <option value="">All locations</option>
                                @foreach($outlets as $outlet)
                                    <option value="{{ $outlet->id }}" {{ (string)($selectedOutlet ?? '') === (string)$outlet->id ? 'selected' : '' }}>{{ $outlet->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                        <div class="col-md-2">
                            <button type="submit" class="btn btn--base w-100">Search</button>
                        </div>
                    </div>
                </form>

                @if($dateError)
                    <div class="alert alert-danger">{{ $dateError }}</div>
                @endif

                @if($results)
                    <h4 class="mb-3">Rooms — {{ $checkin }} to {{ $checkout }} ({{ $adults }} guest{{ $adults > 1 ? 's' : '' }})</h4>
                    @if($noResult)
                        <div class="alert alert-warning">No Result — no rooms match these dates and guests. Try different dates or fewer guests.</div>
                    @endif
                    <div class="row gy-4 mb-5">
                        @foreach($results['rooms'] as $row)
                            <div class="col-lg-4 col-md-6">
                                <div class="card h-100 border-0 shadow-sm">
                                    <img src="{{ $row['roomType']->image }}" alt="{{ $row['roomType']->name }}" class="card-img-top" style="height:200px; object-fit:cover;">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ __($row['roomType']->name) }}</h5>
                                        <p class="fw-bold text--base mb-2">{{ showAmount($row['roomType']->daily_price) }} {{ gs('cur_text') }} / Night</p>
                                        @if($row['available'] > 0)
                                            <span class="badge bg-success mb-3">Available — {{ $row['available'] }} room{{ $row['available'] > 1 ? 's' : '' }} left</span>
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('vendor.room.detail', ['slug' => $row['roomType']->slug]) }}" class="btn btn--base btn--sm">View Room</a>
                                                <a href="{{ route('vendor.book', ['room_id' => $row['roomType']->id]) }}?checkin={{ $checkin }}&checkout={{ $checkout }}&adults={{ $adults }}" class="btn btn--sm fw-bold" style="background:#ff8204; color:#fff;">Book Now</a>
                                            </div>
                                        @else
                                            <span class="badge bg-danger mb-3">Not Available for these dates</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <h4 class="mb-3">Other services</h4>
                    <div class="row gy-3">
                        @foreach($results['modules'] as $mod)
                            <div class="col-md-6">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="mb-1">{{ $mod['label'] }}</h5>
                                            <small class="text-muted">
                                                @if(in_array($mod['module'], ['restaurant', 'bar'])) Table booking
                                                @elseif($mod['module'] === 'banquet') Hall enquiry
                                                @else Rooms &amp; stays @endif
                                            </small>
                                        </div>
                                        @if($mod['active'])
                                            <span class="badge bg-success">Available</span>
                                            @if(in_array($mod['module'], ['restaurant', 'bar', 'banquet']))
                                                <a href="{{ url('/' . $mod['module'] . '/book') }}" class="btn btn--base btn--sm">Book a Table</a>
                                            @else
                                                <a href="{{ route('vendor.rooms') }}" class="btn btn--base btn--sm">View Rooms</a>
                                            @endif
                                        @else
                                            <span class="badge bg-danger">Not Available — {{ $mod['label'] }} Not Enabled</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @elseif(!$dateError)
                    <div class="text-center py-5">
                        <p class="text-muted">Enter your check-in and check-out dates above to see what is available.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
