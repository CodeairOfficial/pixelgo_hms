@extends($activeTemplate . 'layouts.frontend')

@section('content')

    {{-- Slider Section --}}
    @if($sliders->count() > 0)
    <section class="banner-section">
        <div class="banner-slider">
            @foreach($sliders as $slider)
                <div class="banner-item">
                    {{-- Assuming slider image path logic --}}
                    <div class="banner-image" style="background-image: url('{{ getImage('storage/app/public/' . $slider->image, '1920x800') }}'); height: 600px; background-size: cover; background-position: center;"></div>
                    <div class="container">
                        <div class="banner-content" style="position: absolute; top: 50%; transform: translateY(-50%); color: #fff; text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">
                            <h2 class="title" style="color: #fff; font-size: 3.5rem; font-weight: 700;">{{ __($slider->title) }}</h2>
                            <p style="font-size: 1.25rem;">{{ __($slider->subtitle) }}</p>
                            @if($slider->btn_url)
                                <a href="{{ $slider->btn_url }}" class="btn btn--base mt-4">{{ __($slider->btn_text) }}</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- Features Section --}}
    @if($features->count() > 0)
    <section class="feature-section pt-120 pb-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="section-header text-center mb-5">
                        <h2 class="section-title">@lang('Our Features')</h2>
                        <p class="mt-3">@lang('Discover what makes us unique and comfortable for your stay.')</p>
                    </div>
                </div>
            </div>
            <div class="row gy-4">
                @foreach($features as $feature)
                    <div class="col-lg-4 col-md-6">
                        <div class="feature-item text-center p-4 border rounded">
                            <div class="feature-item__icon mb-3" style="font-size: 3rem; color: var(--base-color);">
                                @php echo $feature->icon @endphp
                            </div>
                            <div class="feature-item__content">
                                <h4 class="title mb-2">{{ __($feature->name) }}</h4>
                                <p>{{ __($feature->description) }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Rooms Section --}}
    @if($rooms->count() > 0)
    <section class="room-section pt-120 pb-120 bg--light">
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
                                <p class="price text--base fw-bold mb-3">{{ showAmount($room->daily_price) }} {{ gs('cur_text') }} / @lang('Night')</p>
                                <a href="{{ route('vendor.room.detail', $room->slug) }}" class="btn btn--base w-100">@lang('View Details')</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-5">
                <a href="{{ route('vendor.rooms') }}" class="btn btn--base">@lang('View All Rooms')</a>
            </div>
        </div>
    </section>
    @endif

    {{-- Testimonials Section --}}
    @if($testimonials->count() > 0)
    <section class="testimonial-section pt-120 pb-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="section-header text-center mb-5">
                        <h2 class="section-title">@lang('What Guests Say')</h2>
                    </div>
                </div>
            </div>
            <div class="row gy-4">
                @foreach($testimonials as $testimonial)
                    <div class="col-lg-4 col-md-6">
                        <div class="testimonial-item p-4 border rounded h-100 bg-white shadow-sm">
                            <div class="testimonial-item__content">
                                <p class="mb-3 fst-italic">"{{ __($testimonial->quote) }}"</p>
                                <div class="d-flex align-items-center mt-3">
                                     {{-- If testimonial has image --}}
                                    <div class="flex-grow-1">
                                        <h5 class="name mb-0">{{ __($testimonial->author) }}</h5>
                                        <span class="designation text-muted small">{{ __($testimonial->designation) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

@endsection

@push('style')
<style>
    .banner-slider .slick-arrow {
        display: none !important;
    }
</style>
@endpush

@push('script')
<script>
    (function ($) {
        "use strict";
        // Initialize Slick Slider if available
        if($('.banner-slider').length){
             $('.banner-slider').slick({
                autoplay: true,
                autoplaySpeed: 3000,
                dots: false,
                arrows: false,
                fade: true,
                cssEase: 'linear'
            });
        }
    })(jQuery);
</script>
@endpush
