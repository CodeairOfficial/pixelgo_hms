@extends('theme::layouts.frontend')

@section('content')
<!-- Hero -->
<section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
    <div class="container">
        <div class="row align-items-center min-vh-50">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-3">{{ $pageTitle }}</h1>
                <p class="lead mb-4">{{ $website->seo_description ?? 'Explore our premium services across multiple business categories.' }}</p>
                @if($website->allow_guest_booking)
                    <a href="{{ route('vendor.book') }}" class="btn btn-light btn-lg rounded-pill px-4 me-3">
                        <i class="las la-calendar-check"></i> Book Now
                    </a>
                @endif
                <a href="{{ route('vendor.contact') }}" class="btn btn-outline-light btn-lg rounded-pill px-4">
                    <i class="las la-phone"></i> Contact Us
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Business Modules Grid -->
@if($modules && $modules->count())
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Our Services</h2>
            <p class="text-muted">Explore everything we have to offer</p>
        </div>
        <div class="row g-4">
            @foreach($modules as $mod)
            <div class="col-md-6 col-lg-4">
                <a href="{{ $website->getDomainUrl($mod->section_slug) }}" class="text-decoration-none">
                    <div class="card border-0 shadow-sm h-100 module-card hover-lift transition">
                        <div class="card-body text-center p-4">
                            <div class="module-icon mb-3">
                                @php
                                    $icons = [
                                        'hotel' => 'la-hotel',
                                        'restaurant' => 'la-utensils',
                                        'bar' => 'la-glass-martini-alt',
                                        'banquet' => 'la-archway',
                                        'resort' => 'la-umbrella-beach',
                                    ];
                                @endphp
                                <i class="las {{ $icons[$mod->module] ?? 'la-building' }} fa-4x text-primary"></i>
                            </div>
                            <h4 class="fw-bold mb-2">{{ $mod->label }}</h4>
                            <p class="text-muted small mb-3">
                                {{ $mod->section_description ?? 'Explore our ' . $mod->label . ' services' }}
                            </p>
                            <span class="btn btn-sm btn--primary rounded-pill">
                                <i class="las la-arrow-right"></i> Learn More
                            </span>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Featured Sliders -->
@php
    $sliders = $website->sliders()->where('is_active', true)->with('images')->get();
@endphp
@if($sliders->count())
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Gallery</h2>
        </div>
        <div class="row g-3">
            @foreach($sliders as $slider)
                @foreach($slider->images->take(4) as $image)
                <div class="col-6 col-md-3">
                    <div class="card border-0 overflow-hidden">
                        <img src="{{ $image->image ? asset('storage/' . $image->image) : asset('assets/images/placeholder.jpg') }}" 
                             class="card-img-top" alt="{{ $slider->title }}" style="height: 200px; object-fit: cover;">
                    </div>
                </div>
                @endforeach
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Testimonials -->
@php
    $testimonials = $website->testimonials()->latest()->limit(6)->get();
@endphp
@if($testimonials->count())
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">What Our Guests Say</h2>
        </div>
        <div class="row g-4">
            @foreach($testimonials as $review)
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="mb-2">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="las la-star {{ $i <= ($review->rating ?? 5) ? 'text-warning' : 'text-muted' }}"></i>
                            @endfor
                        </div>
                        <p class="card-text text-muted small">"{{ Str::limit($review->review_text, 150) }}"</p>
                        <hr>
                        <strong>{{ $review->guest_name }}</strong>
                        @if($review->title)
                            <br><small class="text-muted">{{ $review->title }}</small>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- FAQ Quick Section -->
@php $faqs = $website->faqs()->limit(4)->get(); @endphp
@if($faqs->count())
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Frequently Asked Questions</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion">
                    @foreach($faqs as $index => $faq)
                    <div class="accordion-item border-0 mb-2 shadow-sm">
                        <h2 class="accordion-header">
                            <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $faq->id }}">
                                {{ $faq->question }}
                            </button>
                        </h2>
                        <div id="faq{{ $faq->id }}" class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                {{ $faq->answer }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif
@endsection

@push('style')
<style>
.module-card {
    transition: all 0.3s ease;
    border-radius: 16px;
}
.module-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 24px rgba(0,0,0,0.12) !important;
}
.module-icon {
    width: 80px;
    height: 80px;
    line-height: 80px;
    border-radius: 50%;
    background: rgba(102, 126, 234, 0.1);
    margin: 0 auto;
}
.min-vh-50 {
    min-height: 50vh;
}
</style>
@endpush
