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
                                    @if($room->amenities)
                                        @foreach(array_slice(explode(',', $room->amenities), 0, 3) as $amenity)
                                            <li class="badge bg-light text-dark">{{ $amenity }}</li>
                                        @endforeach
                                    @endif
                                </ul>
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <p class="price text--base fw-bold mb-0">{{ showAmount($room->daily_price) }} {{ gs('cur_text') }} / @lang('Night')</p>
                                    <a href="{{ route('vendor.room.detail', ['slug' => $room->slug]) }}" class="btn btn--base btn--sm">@lang('View Details')</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            @if($rooms->hasPages())
                <div class="mt-5">
                    {{ $rooms->links() }}
                </div>
            @endif
        </div>
    </section>

@endsection
