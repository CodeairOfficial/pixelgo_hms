@extends('theme::layouts.frontend')

@php $currentPage = 'banquet'; @endphp

@section('content')
<section class="module-hero" style="background: @if($module->hero_image) url('{{ asset('storage/' . $module->hero_image) }}') center/cover, linear-gradient(135deg, rgba(161,140,209,.88) 0%, rgba(251,194,235,.88) 100%) @else linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%) @endif;">
    <div class="container">
        <div class="row align-items-center min-vh-50">
            <div class="col-lg-8 text-white py-5">
                <span class="badge bg-white text-primary mb-3 px-3 py-2 rounded-pill">
                    <i class="las la-archway"></i> {{ $module->label ?? 'Banquet Hall' }}
                </span>
                @if(!empty($businessName))
                    <p class="mb-2" style="opacity:.85;font-weight:600;">{{ $businessName }}</p>
                @endif
                <h1 class="display-4 fw-bold mb-3">{{ $pageTitle }}</h1>
                <p class="lead mb-4">{{ $module->section_description ?? 'Host memorable events in our elegant banquet venues.' }}</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('vendor.module.book', ['module' => 'banquet']) }}" class="btn btn-light btn-lg rounded-pill px-4">
                        <i class="las la-calendar-check"></i> Send Enquiry
                    </a>
                    @php $callPhone = $outlets->first()?->phone ?? $website->owner?->mobile; @endphp
                    @if($callPhone)
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $callPhone) }}" class="btn btn-outline-light btn-lg rounded-pill px-4">
                        <i class="las la-phone"></i> Call Vendor: {{ $callPhone }}
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@if(!empty($venues) && $venues->count())
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5"><h2 class="fw-bold">Our Banquet Halls</h2></div>
        <div class="row g-4">
            @foreach($venues as $venue)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="las la-archway text-primary"></i> {{ $venue->name }}</h5>
                        <p class="text-muted small mb-1">Capacity: {{ $venue->capacity }} guests</p>
                        <p class="text-muted small">Hourly: {{ showAmount($venue->hourly_price) }} {{ gs('cur_text') }} &middot; Daily: {{ showAmount($venue->daily_price) }} {{ gs('cur_text') }}</p>
                        <div class="mt-3">
                            <a href="{{ route('vendor.module.book', ['module' => 'banquet', 'outlet' => $venue->outlet_id]) }}" class="btn btn-sm btn--primary rounded-pill">Send Enquiry</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($outlets && $outlets->count())
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5"><h2 class="fw-bold">Our Banquet Venues</h2></div>
        <div class="row g-4">
            @foreach($outlets as $outlet)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="las la-building text-primary"></i> {{ $outlet->name }}</h5>
                        <p class="text-muted small"><i class="las la-map"></i> {{ $outlet->full_address }}</p>
                        @if($outlet->phone)<small><i class="las la-phone"></i> {{ $outlet->phone }}</small><br>@endif
                        @if($outlet->email)<small><i class="las la-envelope"></i> {{ $outlet->email }}</small>@endif
                        <div class="mt-3">
                            <a href="{{ route('vendor.module.book', ['module' => 'banquet', 'outlet' => $outlet->id]) }}" class="btn btn-sm btn--primary rounded-pill">Enquire</a>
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
