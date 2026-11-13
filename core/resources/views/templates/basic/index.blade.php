@extends('theme::layouts.frontend')

@section('content')
@php
    // §20.4 L4: the hero is vendor content — the CMS hero section when
    // the owner wrote one, else the vendor's own identity. Never the
    // platform hero, never a generic services blurb.
    $heroSection = ($sections ?? collect())->where('section_key', 'hero')->first();
    $heroTitle = $heroSection?->title
        ?? $website->seo_title
        ?? $website->hotel?->name
        ?? $website->owner?->fullname
        ?? $pageTitle;
    $heroSub = $heroSection?->subtitle
        ?? $website->seo_description
        ?? 'Explore our premium services across multiple business categories.';
    $heroBadge = $heroSection?->badge_text;
    $heroImage = $heroSection?->primary_image;
@endphp
<!-- Hero -->
<section class="py-5" style="background: linear-gradient(135deg, {{ $website->primary_color ?? '#667eea' }} 0%, {{ $website->secondary_color ?? '#764ba2' }} 100%)@if($heroImage), url('{{ asset('storage/' . $heroImage) }}') center/cover @endif; color: white;">
    <div class="container">
        <div class="row align-items-center min-vh-50">
            <div class="col-lg-8">
                @if($heroBadge)
                    <span class="badge bg-white text-primary mb-3 px-3 py-2 rounded-pill">{{ $heroBadge }}</span>
                @endif
                <h1 class="display-4 fw-bold mb-3">{{ $heroTitle }}</h1>
                <p class="lead mb-4">{{ $heroSub }}</p>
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

<!-- S1 + S27: availability search bar (dates + guests) -->
<section class="py-4" style="background:#fbfbf8;">
    <div class="container">
        <form action="{{ route('vendor.search') }}" method="GET" class="row g-2 align-items-end justify-content-center">
            <div class="col-md-3">
                <label class="form-label fw-bold" style="color:#18181b;">Check-In</label>
                <input type="date" name="checkin" class="form-control" required min="{{ date('Y-m-d') }}" value="{{ request('checkin') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold" style="color:#18181b;">Check-Out</label>
                <input type="date" name="checkout" class="form-control" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" value="{{ request('checkout') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold" style="color:#18181b;">Guests</label>
                <input type="number" name="adults" class="form-control" min="1" value="{{ request('adults', 2) }}" required>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn w-100 fw-bold" style="background:#ff8204; color:#fff;">Search</button>
            </div>
        </form>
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
                <a href="{{ url('/' . $mod->section_slug) }}" class="text-decoration-none">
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

<!-- Featured Rooms — wired to the $rooms the controller already
     passes (website hotel's active room types, limit 3). Same card
     style as the rooms list: image, name, price/night, View Details. -->
@if(isset($rooms) && $rooms->count())
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Featured Rooms</h2>
            <p class="text-muted">Handpicked stays at this property</p>
        </div>
        <div class="row g-4">
            @foreach($rooms as $room)
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="{{ $room->image }}" alt="{{ $room->name }}" class="card-img-top" style="height: 250px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h4 class="fw-bold mb-2">{{ __($room->name) }}</h4>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <p class="fw-bold mb-0">{{ showAmount($room->daily_price) }} {{ gs('cur_text') }} / @lang('Night')</p>
                                <a href="{{ route('vendor.room.detail', ['slug' => $room->slug]) }}" class="btn btn--base btn--sm">@lang('View Details')</a>
                            </div>
                            <div class="mt-3">
                                <a href="{{ route('vendor.book', ['room_id' => $room->id]) }}" class="btn btn--sm fw-bold w-100" style="background:#ff8204; color:#fff;">@lang('Book Now')</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('vendor.rooms') }}" class="btn btn--primary rounded-pill">View All Rooms</a>
        </div>
    </div>
</section>
@endif

<!-- Real properties — shown only when no business module is enabled
     on this website yet. Real hotels of this vendor, never platform
     services and never another vendor's properties. -->
@if((!$modules || !$modules->count()) && isset($ownerHotels) && $ownerHotels->count())
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Our Properties</h2>
            <p class="text-muted">Our hotels and venues</p>
        </div>
        <div class="row g-4">
            @foreach($ownerHotels as $prop)
            @php
                $propOutlets = \App\Models\BusinessOutlet::where('hotel_id', $prop->id)->where('is_active', true)->get();
            @endphp
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-2">{{ $prop->name }}</h4>
                        <p class="text-muted small mb-3">{{ $prop->business_type_label }}</p>
                        @if($propOutlets->count())
                            <ul class="list-unstyled text-muted small mb-3">
                                @foreach($propOutlets as $po)
                                    <li><i class="las la-map-marker-alt"></i> {{ $po->display_name }}</li>
                                @endforeach
                            </ul>
                        @endif
                        @if(in_array($prop->business_type, ['hotel', 'resort'], true))
                            <a href="{{ route('vendor.rooms') }}" class="btn btn-sm btn--primary rounded-pill">View Rooms</a>
                        @else
                            <a href="{{ route('vendor.contact') }}" class="btn btn-sm btn--primary rounded-pill">Contact Us</a>
                        @endif
                    </div>
                </div>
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
                        <img src="{{ $image->image ? asset('storage/' . $image->image) : asset('assets/images/default.png') }}" 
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
