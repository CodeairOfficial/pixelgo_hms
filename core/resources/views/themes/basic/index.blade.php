@extends('theme::layout')

@section('content')

<!-- Hero Section -->
@if($sliders->count() > 0)
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        @foreach($sliders as $key => $slider)
        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
            <img src="{{ getImage(imagePath()['gateway']['path'].'/'.$slider->image) }}" class="d-block w-100" alt="{{ $slider->title }}" style="height: 60vh; object-fit: cover;">
            <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 p-3 rounded">
                <h5>{{ $slider->title }}</h5>
                <p>{{ $slider->subtitle }}</p>
                @if($slider->btn_text)
                <a href="{{ $slider->btn_url }}" class="btn btn-primary">{{ $slider->btn_text }}</a>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
    </button>
</div>
@else
<div class="bg-primary text-white py-5 text-center">
    <div class="container">
        <h1 class="display-4">Welcome to {{ $currentHotel->name }}</h1>
        <p class="lead">{{ $vendorWebsite->seo_description ?? 'Experience luxury and comfort.' }}</p>
        <a href="{{ route('vendor.rooms') }}" class="btn btn-light btn-lg mt-3">View Rooms</a>
    </div>
</div>
@endif

<!-- Features Section -->
@if($features->count() > 0)
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Our Features</h2>
        <div class="row g-4">
            @foreach($features as $feature)
            <div class="col-md-4 text-center">
                <div class="p-4 border rounded shadow-sm h-100">
                    <i class="{{ $feature->icon }} fa-3x text-primary mb-3"></i>
                    <h4>{{ $feature->title }}</h4>
                    <p>{{ $feature->description }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Featured Rooms -->
@if($rooms->count() > 0)
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5">Featured Rooms</h2>
        <div class="row g-4">
            @foreach($rooms as $room)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="{{ getImage(imagePath()['room']['path'].'/'.$room->image, imagePath()['room']['size']) }}" class="card-img-top" alt="{{ $room->name }}" style="height: 250px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $room->name }}</h5>
                        <p class="card-text text-muted">{{ Str::limit(strip_tags($room->description), 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="h5 text-primary mb-0">{{ $currentHotel->currency_symbol }}{{ $room->price }} <small class="text-muted fs-6">/ night</small></span>
                            <a href="{{ route('vendor.room.detail', ['slug' => $room->slug]) }}" class="btn btn-outline-primary btn-sm">Details</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('vendor.rooms') }}" class="btn btn-primary">View All Rooms</a>
        </div>
    </div>
</section>
@endif

<!-- Testimonials -->
@if($testimonials->count() > 0)
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Guest Reviews</h2>
        <div class="row">
            @foreach($testimonials as $testimonial)
            <div class="col-md-6 mb-4">
                <div class="card h-100 border-0 shadow-sm bg-light">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-shrink-0">
                                <img src="{{ getImage(imagePath()['gateway']['path'].'/'.$testimonial->image) }}" class="rounded-circle" width="50" height="50" alt="{{ $testimonial->name }}">
                            </div>
                            <div class="ms-3">
                                <h6 class="mb-0">{{ $testimonial->name }}</h6>
                                <small class="text-muted">{{ $testimonial->location }}</small>
                            </div>
                        </div>
                        <p class="card-text fst-italic">"{{ $testimonial->comment }}"</p>
                        <div class="text-warning">
                            @for($i = 0; $i < $testimonial->rating; $i++)
                            <i class="fas fa-star"></i>
                            @endfor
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
