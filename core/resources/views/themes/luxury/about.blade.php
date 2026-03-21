@extends('theme::layout')

@section('content')
<!-- Hero Section -->
<div class="position-relative py-5 bg-dark text-white overflow-hidden">
    <div class="position-absolute top-0 start-0 w-100 h-100 opacity-25" style="background: linear-gradient(45deg, #1a1a1a 0%, #2c3e50 100%);"></div>
    <div class="container position-relative z-1 py-5 text-center">
        <h1 class="display-3 fw-bold mb-3" data-aos="fade-up" style="font-family: 'Playfair Display', serif;">Our Story</h1>
        <p class="lead mb-0 text-white-50" data-aos="fade-up" data-aos-delay="100">Experience the legacy of luxury</p>
    </div>
</div>

<div class="container py-5 my-5">
    <div class="row align-items-center">
        <div class="col-lg-6" data-aos="fade-right">
            <h2 class="display-5 mb-4" style="font-family: 'Playfair Display', serif;">{{ $currentHotel->name }}</h2>
            <p class="lead text-muted mb-4">{{ $vendorWebsite->seo_description ?? 'Welcome to a world of refined elegance and unparalleled hospitality.' }}</p>
            <div class="text-muted">
                {!! $currentHotel->description !!}
            </div>
        </div>
        <div class="col-lg-6" data-aos="fade-left">
             <div class="position-relative p-4">
                <div class="position-absolute top-0 start-0 w-100 h-100 border border-primary opacity-25" style="transform: translate(20px, 20px);"></div>
                @if($currentHotel->cover_photo)
                    <img src="{{ getImage(imagePath()['hotel']['path'].'/'.$currentHotel->cover_photo, imagePath()['hotel']['size']) }}" class="img-fluid shadow-lg position-relative" alt="{{ $currentHotel->name }}">
                @else
                    <img src="https://placehold.co/800x600?text=Luxury+Hotel" class="img-fluid shadow-lg position-relative" alt="{{ $currentHotel->name }}">
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Features/Values Section -->
<div class="bg-light py-5">
    <div class="container py-5">
        <div class="row g-4 text-center">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                <div class="p-4 h-100">
                    <i class="fas fa-star fa-3x text-primary mb-4"></i>
                    <h4 class="mb-3" style="font-family: 'Playfair Display', serif;">World Class Service</h4>
                    <p class="text-muted">Dedicated to providing an exceptional experience for every guest, every time.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="p-4 h-100">
                    <i class="fas fa-gem fa-3x text-primary mb-4"></i>
                    <h4 class="mb-3" style="font-family: 'Playfair Display', serif;">Premium Amenities</h4>
                    <p class="text-muted">Enjoy our carefully curated selection of amenities designed for your comfort.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="p-4 h-100">
                    <i class="fas fa-utensils fa-3x text-primary mb-4"></i>
                    <h4 class="mb-3" style="font-family: 'Playfair Display', serif;">Fine Dining</h4>
                    <p class="text-muted">Savor exquisite culinary delights prepared by our master chefs.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
