@extends($activeTemplate . 'layouts.frontend')

@section('content')

    <section class="room-details-section pt-120 pb-120">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="room-details-thumb mb-4">
                        <img src="{{ $room->image }}" alt="{{ $room->name }}" class="w-100 rounded shadow-sm">
                    </div>
                    
                    <div class="room-details-content">
                        <h2 class="title mb-3">{{ __($room->name) }}</h2>
                        <div class="room-price mb-4">
                            <span class="fs-4 text--base fw-bold">{{ showAmount($room->daily_price) }} {{ gs('cur_text') }}</span> <span class="text-muted">/ @lang('Night')</span>
                        </div>
                        
                        <div class="mb-5">
                            <h4 class="mb-3">@lang('Description')</h4>
                            <p>{!! $room->description !!}</p>
                        </div>
                        
                        <div class="mb-5">
                            <h4 class="mb-3">@lang('Amenities')</h4>
                            <div class="d-flex flex-wrap gap-3">
                                @if($room->amenities && $room->amenities->count())
                                    {{-- Amenities is a belongsToMany relation (Amenity models),
                                         not a comma string: explode() on the collection
                                         printed raw JSON fragments. --}}
                                    @foreach($room->amenities as $amenity)
                                        <div class="d-flex align-items-center gap-2 border px-3 py-2 rounded">
                                            <i class="las la-check-circle text--base"></i>
                                            <span>{{ $amenity->title }}</span>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>

                        {{-- Room Gallery if available --}}
                        @if($room->images->count() > 1)
                        <div class="mb-5">
                            <h4 class="mb-3">@lang('Gallery')</h4>
                            <div class="row gy-3">
                                @foreach($room->images as $img)
                                    <div class="col-md-4 col-6">
                                        <img src="{{ getImage(getFilePath('roomTypeImage') . '/' . $img->image, getFileSize('roomTypeImage')) }}" alt="image" class="img-fluid rounded shadow-sm">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h4 class="card-title mb-4">@lang('Book This Room')</h4>
                            
                            <form action="{{ route('guest.booking.selection') }}" method="POST">
                                @csrf
                                <input type="hidden" name="room_type_id" value="{{ $room->id }}">
                                {{-- Daily booking of this room: saveSelection requires both fields. --}}
                                <input type="hidden" name="booking_type" value="daily">
                                <input type="hidden" name="rooms" value="1">
                                
                                <div class="mb-3">
                                    <label class="form-label">@lang('Check-In Date')</label>
                                    <input type="date" name="checkin_date" class="form-control" required min="{{ date('Y-m-d') }}">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">@lang('Check-Out Date')</label>
                                    <input type="date" name="checkout_date" class="form-control" required min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">@lang('Guests')</label>
                                    <input type="number" name="guests" class="form-control" min="1" max="{{ $room->total_adult + $room->total_child }}" value="1" required>
                                </div>
                                
                                <button type="submit" class="btn btn--base w-100">@lang('Check Availability')</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
