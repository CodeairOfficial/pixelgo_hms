@extends('vendor-sites.layout.app')

@section('content')

<!-- Hero Slider -->
@if($sliders->count() > 0)
<style>
    /* Custom Slider Effects */
    .carousel-item {
        transition: transform 0.6s ease-in-out, opacity 0.6s ease-in-out;
    }
    
    /* Zoom Effect (Ken Burns) */
    .carousel-effect-zoom .carousel-item.active img,
    .carousel-effect-zoom .carousel-item.active video {
        animation: kenBurns 20s infinite alternate;
    }
    @keyframes kenBurns {
        0% { transform: scale(1); }
        100% { transform: scale(1.1); }
    }

    /* Parallax Effect */
    .carousel-effect-parallax .carousel-inner {
        overflow: hidden;
    }
    .carousel-effect-parallax .carousel-item img,
    .carousel-effect-parallax .carousel-item video {
        transform: scale(1.1); /* Prevent whitespace on scroll */
    }
</style>

@foreach($sliders as $key => $slider)
<div id="heroCarousel{{ $key }}" class="carousel slide {{ $slider->effect == 'fade' ? 'carousel-fade' : '' }} {{ $slider->effect == 'zoom' ? 'carousel-effect-zoom' : '' }} {{ $slider->effect == 'parallax' ? 'carousel-effect-parallax' : '' }}" data-bs-ride="carousel" data-bs-interval="{{ $slider->transition_time ?? 5000 }}">
    <div class="carousel-inner">
        @foreach($slider->images as $index => $image)
            <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                @if($image->video)
                    <video class="d-block w-100 slider-media" style="height: 600px; object-fit: cover;" autoplay muted loop playsinline>
                        <source src="{{ asset('storage/' . $image->video) }}" type="video/mp4">
                    </video>
                @else
                    <img src="{{ asset('storage/' . $image->image) }}" class="d-block w-100 slider-media" style="height: 600px; object-fit: cover;" alt="{{ $image->title ?? $slider->title }}">
                @endif
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 p-4 rounded">
                    <h1>{{ $image->title ?? $slider->title }}</h1>
                    <p class="lead">{{ $image->description ?? $slider->subtitle }}</p>
                    @if($image->cta_button_text && $image->cta_button_url)
                        <a href="{{ $image->cta_button_url }}" class="btn btn-primary btn-lg">{{ $image->cta_button_text }}</a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
    @if($slider->images->count() > 1)
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel{{ $key }}" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel{{ $key }}" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    @endif
</div>
@endforeach

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Parallax Effect Logic
        const parallaxSliders = document.querySelectorAll('.carousel-effect-parallax');
        
        if (parallaxSliders.length > 0) {
            window.addEventListener('scroll', function() {
                const scrolled = window.pageYOffset;
                parallaxSliders.forEach(slider => {
                    const media = slider.querySelectorAll('.slider-media');
                    media.forEach(el => {
                        // Simple parallax translation
                        const limit = el.offsetTop + el.offsetHeight;
                        if (scrolled > el.offsetTop && scrolled <= limit) {
                            el.style.transform = 'translateY(' + ((scrolled - el.offsetTop) * 0.5) + 'px) scale(1.1)';
                        } else {
                            el.style.transform = 'scale(1.1)';
                        }
                    });
                });
            });
        }
    });
</script>
@endif

<!-- Features Section -->
@if($features->count() > 0)
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary">Our Features</h2>
            <p class="text-muted">Experience the best amenities</p>
        </div>
        <div class="row g-4">
            @foreach($features as $feature)
                <div class="col-md-4 col-lg-2 text-center">
                    <div class="card h-100 border-0 shadow-sm py-4">
                        <div class="card-body">
                            <i class="{{ $feature->icon ?? 'fas fa-star' }} fa-3x text-primary mb-3"></i>
                            <h5 class="card-title">{{ $feature->title }}</h5>
                            <p class="card-text small text-muted">{{ $feature->description }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Rooms Section -->
@if($rooms->count() > 0)
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary">Our Rooms</h2>
            <p class="text-muted">Comfortable stays for everyone</p>
        </div>
        <div class="row g-4">
            @foreach($rooms as $room)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 overflow-hidden">
                        <img src="{{ $room->image }}" class="card-img-top" alt="{{ $room->name }}" style="height: 250px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title">{{ $room->name }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($room->description, 100) }}</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="h5 text-primary mb-0">{{ showAmount($room->fare) }} / Night</span>
                                <div>
                                    <form action="{{ route('guest.wishlist.add') }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="room_type_id" value="{{ $room->id }}">
                                        <button type="submit" class="btn btn-outline-danger me-2" title="Add to Wishlist">
                                            <i class="fas fa-heart"></i>
                                        </button>
                                    </form>
                                    <a href="#" class="btn btn-outline-primary">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="text-center mt-5">
            <a href="#" class="btn btn-primary btn-lg">View All Rooms</a>
        </div>
    </div>
</section>
@endif

<!-- Testimonials Section -->
@if($testimonials->count() > 0)
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary">Guest Reviews</h2>
            <p class="text-muted">What our guests say</p>
        </div>
        <div class="row g-4 justify-content-center">
            @foreach($testimonials as $testimonial)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="mb-3 text-warning">
                                @for($i = 0; $i < $testimonial->rating; $i++)
                                    <i class="fas fa-star"></i>
                                @endfor
                            </div>
                            <p class="card-text fst-italic">"{{ Str::limit($testimonial->review_text, 150) }}"</p>
                            <h6 class="fw-bold mt-3">{{ $testimonial->guest_name }}</h6>
                            <small class="text-muted">{{ $testimonial->created_at->format('M Y') }}</small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
