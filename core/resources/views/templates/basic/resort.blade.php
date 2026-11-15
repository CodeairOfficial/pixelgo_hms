@extends('theme::layouts.frontend')

@php
    $currentPage = 'resort';
@endphp

@section('content')
<!-- Resort Section -->
<section class="module-hero" style="background: @if($module->hero_image) url('{{ asset('storage/' . $module->hero_image) }}') center/cover, linear-gradient(135deg, rgba(17,153,142,.88) 0%, rgba(56,239,125,.88) 100%) @else linear-gradient(135deg, #11998e 0%, #38ef7d 100%) @endif;">
    <div class="container">
        <div class="row align-items-center min-vh-50">
            <div class="col-lg-8 text-white py-5">
                <span class="badge bg-white text-primary mb-3 px-3 py-2 rounded-pill">
                    <i class="las la-umbrella-beach"></i> {{ $module->label ?? 'Resort' }}
                </span>
                @if(!empty($businessName))
                    <p class="mb-2" style="opacity:.85;font-weight:600;">{{ $businessName }}</p>
                @endif
                <h1 class="display-4 fw-bold mb-3">{{ $pageTitle }}</h1>
                <p class="lead mb-4">{{ $module->section_description ?? 'Escape to luxury with our premium resort stays, villas, activities and all-inclusive experiences.' }}</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('vendor.rooms') }}" class="btn btn-light btn-lg rounded-pill px-4">
                        <i class="las la-bed"></i> View Rooms
                    </a>
                    <a href="{{ route('vendor.book') }}" class="btn btn-outline-light btn-lg rounded-pill px-4">
                        <i class="las la-calendar-check"></i> Book Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Outlets -->
@if($outlets && $outlets->count())
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Our Locations</h2>
            <p class="text-muted">Visit any of our resort outlets</p>
        </div>
        <div class="row g-4">
            @foreach($outlets as $outlet)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="las la-map-marker-alt text-primary"></i> {{ $outlet->name }}
                        </h5>
                        <p class="card-text text-muted small">
                            <i class="las la-map"></i> {{ $outlet->full_address }}<br>
                            @if($outlet->phone)
                                <i class="las la-phone"></i> {{ $outlet->phone }}<br>
                            @endif
                            @if($outlet->email)
                                <i class="las la-envelope"></i> {{ $outlet->email }}
                            @endif
                        </p>
                        <a href="{{ route('vendor.rooms', ['outlet' => $outlet->id]) }}" class="btn btn-sm btn--primary rounded-pill mt-2">
                            <i class="las la-bed"></i> View Rooms
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if(!empty($resortActivities) && $resortActivities->count())
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Activities</h2>
        </div>
        <div class="row g-4">
            @foreach($resortActivities as $activity)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $activity->name }}</h5>
                        <p class="text-muted small mb-0">{{ ucfirst($activity->type) }} @if($activity->price > 0) &middot; {{ showAmount($activity->price) }} {{ gs('cur_text') }} @else &middot; Free @endif</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if(!empty($resortPackages) && $resortPackages->count())
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Packages</h2>
        </div>
        <div class="row g-4">
            @foreach($resortPackages as $package)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $package->name }}</h5>
                        <p class="text-muted small mb-1">{{ $package->type_label }}</p>
                        @if($package->timings)<p class="text-muted small mb-1">{{ $package->timings }}</p>@endif
                        <p class="fw-bold mb-3">{{ showAmount($package->price) }} {{ gs('cur_text') }}</p>
                        <a href="{{ route('vendor.book') }}" class="btn btn-sm btn--primary rounded-pill">Book Your Stay</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if(!empty($resortRooms) && $resortRooms->count())
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Villas &amp; Rooms</h2>
        </div>
        <div class="row g-4">
            @foreach($resortRooms as $resortRoom)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $resortRoom->name }}</h5>
                        <p class="text-muted small mb-1">Sleeps {{ $resortRoom->total_adult }} adults @if($resortRoom->total_child) + {{ $resortRoom->total_child }} children @endif</p>
                        <p class="fw-bold mb-3">{{ showAmount($resortRoom->daily_price) }} {{ gs('cur_text') }} / Night</p>
                        <a href="{{ route('vendor.book', ['room_id' => $resortRoom->id]) }}" class="btn btn-sm btn--primary rounded-pill">Book Your Stay</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@else
{{-- S7: hotel 58 (Serenity Resort & Spa) has 0 room types and 0 rooms, so
     there is nothing real to list. Honest empty state — never another
     hotel's rooms passed off as this resort's. --}}
<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Villas &amp; Rooms</h2>
        </div>
        <p class="text-center text-muted mb-0">No villas or rooms are listed for this resort yet. Please check back soon or contact us for stays.</p>
    </div>
</section>
@endif

<!-- Features Section -->
@php
    $features = \App\Models\HotelFeature::where('owner_id', $website->owner_id)
        ->where('is_active', true)
        ->orderBy('position')
        ->take(6)
        ->get();
@endphp
@if($features->count())
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Why Choose Us</h2>
        </div>
        <div class="row g-4">
            @foreach($features as $feature)
            <div class="col-md-4">
                <div class="text-center p-4">
                    <i class="{{ $feature->icon }} fa-3x text-primary mb-3"></i>
                    <h5>{{ $feature->name }}</h5>
                    <p class="text-muted small">{{ $feature->description }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
