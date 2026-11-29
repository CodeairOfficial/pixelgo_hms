@extends('theme::layouts.frontend')

@php $currentPage = 'bar'; @endphp

@section('content')
<section class="module-hero" style="background: @if($module->hero_image) url('{{ asset('storage/' . $module->hero_image) }}') center/cover, linear-gradient(135deg, rgba(250,112,154,.88) 0%, rgba(254,225,64,.88) 100%) @else linear-gradient(135deg, #fa709a 0%, #fee140 100%) @endif;">
    <div class="container">
        <div class="row align-items-center min-vh-50">
            <div class="col-lg-8 text-white py-5">
                <span class="badge bg-white text-primary mb-3 px-3 py-2 rounded-pill">
                    <i class="las la-glass-martini-alt"></i> {{ $module->label ?? 'Bar' }}
                </span>
                @if(!empty($businessName))
                    <p class="mb-2" style="opacity:.85;font-weight:600;">{{ $businessName }}</p>
                @endif
                <h1 class="display-4 fw-bold mb-3">{{ $pageTitle }}</h1>
                <p class="lead mb-4">{{ $module->section_description ?? 'Unwind with premium drinks and a vibrant atmosphere.' }}</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('vendor.module.book', ['module' => 'bar']) }}" class="btn btn-light btn-lg rounded-pill px-4">
                        <i class="las la-calendar-check"></i> Book a Table
                    </a>
                    <a href="{{ route('vendor.contact') }}" class="btn btn-outline-light btn-lg rounded-pill px-4">
                        <i class="las la-phone"></i> Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@if($outlets && $outlets->count())
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5"><h2 class="fw-bold">Our Bar Locations</h2></div>
        <div class="row g-4">
            @foreach($outlets as $outlet)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="las la-glass-martini-alt text-primary"></i> {{ $outlet->name }}</h5>
                        <p class="text-muted small"><i class="las la-map"></i> {{ $outlet->full_address }}</p>
                        @if($outlet->phone)<small><i class="las la-phone"></i> {{ $outlet->phone }}</small><br>@endif
                        @if($outlet->email)<small><i class="las la-envelope"></i> {{ $outlet->email }}</small>@endif
                        <div class="mt-3">
                            <a href="{{ route('vendor.module.book', ['module' => 'bar', 'outlet' => $outlet->id]) }}" class="btn btn-sm btn--primary rounded-pill">Reserve</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if(!empty($barItems) && $barItems->count())
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5"><h2 class="fw-bold">Drinks Menu</h2></div>
        @foreach($barItems->groupBy('category') as $drinkCategory => $drinks)
            <h3 class="fw-bold mt-4 mb-3">{{ $drinkCategory ?: 'Drinks' }}</h3>
            <div class="row g-3">
                @foreach($drinks as $drink)
                <div class="col-md-6">
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span>{{ $drink->name }}</span>
                        <strong class="text-nowrap ms-3">{{ showAmount($drink->price) }} {{ gs('cur_text') }}</strong>
                    </div>
                </div>
                @endforeach
            </div>
        @endforeach
        <div class="text-center mt-5">
            <a href="{{ route('vendor.module.book', ['module' => 'bar']) }}" class="btn btn--primary btn-lg rounded-pill px-4">Book a Table</a>
        </div>
    </div>
</section>
@endif

{{-- S5 Happy Hours: no data source exists (no happy_hours / offers table,
     and bar_items carry no offer fields), so this renders an honest empty
     state — never invented hours, prices or discounts. --}}
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-4"><h2 class="fw-bold">Happy Hours</h2></div>
        <p class="text-center text-muted mb-0">No happy-hour offers are listed at the moment. Please check back soon or ask our team at the bar.</p>
    </div>
</section>
@endsection
