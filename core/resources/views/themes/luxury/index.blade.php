@extends('theme::layout')

@section('content')

<!-- Hero Section -->
@if($sliders->count() > 0)
<div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
    <div class="carousel-inner">
        @foreach($sliders as $key => $slider)
        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
            <div class="overlay" style="position: absolute; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.4);"></div>
            <img src="{{ getImage(imagePath()['gateway']['path'].'/'.$slider->image) }}" class="d-block w-100" style="height: 100vh; object-fit: cover;">
            <div class="carousel-caption d-flex flex-column justify-content-center h-100" style="top: 0;">
                <h5 class="display-3 fw-bold mb-3" data-aos="fade-up" data-aos-delay="200">{{ $slider->title }}</h5>
                <p class="lead mb-4" data-aos="fade-up" data-aos-delay="400">{{ $slider->subtitle }}</p>
                @if($slider->btn_text)
                <div data-aos="fade-up" data-aos-delay="600">
                    <a href="{{ $slider->btn_url }}" class="btn btn-primary btn-lg">{{ $slider->btn_text }}</a>
                </div>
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
<div class="bg-dark text-white py-5 text-center" style="height: 60vh; display: flex; align-items: center; justify-content: center; background: url('https://source.unsplash.com/1600x900/?hotel,luxury') no-repeat center center/cover;">
    <div class="container" style="background: rgba(0,0,0,0.5); padding: 50px;">
        <h1 class="display-3 fw-bold" data-aos="fade-up">Welcome to {{ $currentHotel->name }}</h1>
        <p class="lead" data-aos="fade-up" data-aos-delay="200">{{ $vendorWebsite->seo_description ?? 'Experience luxury and comfort.' }}</p>
        <a href="{{ route('vendor.rooms') }}" class="btn btn-primary btn-lg mt-3" data-aos="fade-up" data-aos-delay="400">View Suites</a>
    </div>
</div>
@endif

<!-- Features Section -->
@if($features->count() > 0)
<section class="section-padding">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <span>Discover</span>
            <h2>Our Amenities</h2>
        </div>
        <div class="row g-5">
            @foreach($features as $feature)
            <div class="col-md-4 text-center" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <div class="p-4 h-100">
                    <i class="{{ $feature->icon }} fa-3x text-primary mb-4"></i>
                    <h4>{{ $feature->title }}</h4>
                    <p class="text-muted">{{ $feature->description }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Featured Rooms -->
@if($rooms->count() > 0)
<section class="section-padding bg-light">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <span>Accommodation</span>
            <h2>Exclusive Suites</h2>
        </div>
        <div class="row g-4">
            @foreach($rooms as $room)
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <div class="card h-100 border-0 shadow-lg overflow-hidden">
                    <div class="position-relative overflow-hidden">
                         <img src="{{ getImage(imagePath()['room']['path'].'/'.$room->image, imagePath()['room']['size']) }}" class="card-img-top transition-transform duration-500 hover-scale" alt="{{ $room->name }}" style="height: 300px; object-fit: cover;">
                         <div class="position-absolute bottom-0 start-0 w-100 p-3" style="background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);">
                             <h4 class="mb-0 text-white">{{ $room->name }}</h4>
                         </div>
                    </div>
                    <div class="card-body p-4 text-center">
                        <p class="card-text text-muted mb-4">{{ Str::limit(strip_tags($room->description), 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h4 text-primary mb-0">{{ $currentHotel->currency_symbol }}{{ $room->price }} <small class="text-muted fs-6">/ night</small></span>
                            <a href="{{ route('vendor.room.detail', ['slug' => $room->slug]) }}" class="btn btn-outline-primary">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('vendor.rooms') }}" class="btn btn-primary btn-lg">View All Suites</a>
        </div>
    </div>
</section>
@endif

<!-- Testimonials -->
@if($testimonials->count() > 0)
<section class="section-padding">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <span>Testimonials</span>
            <h2>What Our Guests Say</h2>
        </div>
        <div class="row g-4">
            @foreach($testimonials as $testimonial)
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <div class="card h-100 border-0 shadow-sm p-4 text-center">
                    <div class="card-body">
                        <div class="mb-4">
                            <i class="fas fa-quote-left fa-2x text-primary opacity-25"></i>
                        </div>
                        <p class="card-text fst-italic mb-4">"{{ $testimonial->comment }}"</p>
                        <div class="d-flex align-items-center justify-content-center">
                            <img src="{{ getImage(imagePath()['gateway']['path'].'/'.$testimonial->image) }}" class="rounded-circle me-3" width="50" height="50" alt="{{ $testimonial->name }}">
                            <div class="text-start">
                                <h6 class="mb-0">{{ $testimonial->name }}</h6>
                                <small class="text-muted">{{ $testimonial->location }}</small>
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
