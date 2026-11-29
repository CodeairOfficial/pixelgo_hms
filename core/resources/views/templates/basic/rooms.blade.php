@extends($activeTemplate . 'layouts.frontend')

@section('content')

    <section class="room-section pt-120 pb-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="section-header text-center mb-5">
                        <h2 class="section-title">@lang('Our Rooms')</h2>
                        <p class="mt-3">@lang('Choose from our variety of comfortable and luxurious rooms.')</p>
                    </div>
                </div>
            </div>
            {{-- S27 search form: dates + guests (+ outlet) go to the
                 availability results page; the outlet filter below
                 keeps working for the plain list. --}}
            <form method="GET" action="{{ route('vendor.search') }}" class="mb-4">
                <div class="row justify-content-center g-2">
                    <div class="col-md-3">
                        <input type="date" name="checkin" class="form-control" required min="{{ date('Y-m-d') }}" value="{{ request('checkin') }}" aria-label="Check-in date">
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="checkout" class="form-control" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" value="{{ request('checkout') }}" aria-label="Check-out date">
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="adults" class="form-control" min="1" value="{{ request('adults', 2) }}" required aria-label="Guests">
                    </div>
                    @if(isset($outlets) && $outlets->count() > 1)
                    <div class="col-md-2">
                        <select name="outlet" class="form-control" aria-label="Choose a location">
                            <option value="">All locations</option>
                            @foreach($outlets as $outlet)
                                <option value="{{ $outlet->id }}" {{ (string)($selectedOutlet ?? '') === (string)$outlet->id ? 'selected' : '' }}>{{ $outlet->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="col-md-2">
                        <button type="submit" class="btn btn--base w-100">@lang('Search')</button>
                    </div>
                </div>
            </form>
            @if(isset($outlets) && $outlets->count() > 1)
            <form method="GET" action="{{ route('vendor.rooms') }}" class="mb-4">
                <div class="row justify-content-center">
                    <div class="col-md-4">
                        <select name="outlet" class="form-control" onchange="this.form.submit()" aria-label="Choose a location">
                            <option value="">All locations</option>
                            @foreach($outlets as $outlet)
                                <option value="{{ $outlet->id }}" {{ (string)($selectedOutlet ?? '') === (string)$outlet->id ? 'selected' : '' }}>{{ $outlet->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                @if(request('checkin'))<input type="hidden" name="checkin" value="{{ request('checkin') }}">@endif
                @if(request('checkout'))<input type="hidden" name="checkout" value="{{ request('checkout') }}">@endif
                @if(request('adults'))<input type="hidden" name="adults" value="{{ request('adults') }}">@endif
                @if(request('children'))<input type="hidden" name="children" value="{{ request('children') }}">@endif
            </form>
            @endif
            <div class="row gy-4">
                @foreach($rooms as $room)
                    <div class="col-lg-4 col-md-6">
                        <div class="room-card card h-100 border-0 shadow-sm">
                            <div class="room-card__thumb card-img-top overflow-hidden">
                                <img src="{{ $room->image }}" alt="image" class="w-100" style="height: 250px; object-fit: cover;">
                            </div>
                            <div class="room-card__content card-body">
                                <h4 class="title card-title">{{ __($room->name) }}</h4>
                                <ul class="room-amenities list-unstyled d-flex flex-wrap gap-2 mb-3">
                                    @if($room->amenities && $room->amenities->count())
                                        {{-- Amenities is a belongsToMany relation (Amenity models),
                                             not a comma string: explode() on the collection
                                             printed raw JSON fragments as pills. --}}
                                        @foreach($room->amenities->take(3) as $amenity)
                                            <li class="badge bg-light text-dark">{{ $amenity->title }}</li>
                                        @endforeach
                                    @endif
                                </ul>
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <p class="price text--base fw-bold mb-0">{{ showAmount($room->daily_price) }} {{ gs('cur_text') }} / @lang('Night')</p>
                                    <a href="{{ route('vendor.room.detail', ['slug' => $room->slug]) }}" class="btn btn--base btn--sm">@lang('View Details')</a>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <a href="{{ route('vendor.book', ['room_id' => $room->id]) }}" class="btn btn--sm fw-bold" style="background:#ff8204; color:#fff;">@lang('Book Now')</a>
                                    @if(!auth('guest')->check())
                                        <span class="badge" style="background:#fff7ed; color:#c2410c; border:1px solid #ff8204;">Login first to book</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            @if($rooms->isEmpty())
                <div class="text-center py-5">
                    <p class="text-muted">No rooms found for this location yet.</p>
                </div>
            @endif

            @if($rooms->hasPages())
                <div class="mt-5">
                    {{ $rooms->links() }}
                </div>
            @endif
        </div>
    </section>

@endsection
