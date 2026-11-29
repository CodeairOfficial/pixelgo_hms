@extends('theme::layouts.frontend')

@php $currentPage = 'restaurant'; @endphp

@section('content')
<section class="module-hero" style="background: @if($module->hero_image) url('{{ asset('storage/' . $module->hero_image) }}') center/cover, linear-gradient(135deg, rgba(240,147,251,.88) 0%, rgba(245,87,108,.88) 100%) @else linear-gradient(135deg, #f093fb 0%, #f5576c 100%) @endif;">
    <div class="container">
        <div class="row align-items-center min-vh-50">
            <div class="col-lg-8 text-white py-5">
                <span class="badge bg-white text-primary mb-3 px-3 py-2 rounded-pill">
                    <i class="las la-utensils"></i> {{ $module->label ?? 'Restaurant' }}
                </span>
                @if(!empty($businessName))
                    <p class="mb-2" style="opacity:.85;font-weight:600;">{{ $businessName }}</p>
                @endif
                <h1 class="display-4 fw-bold mb-3">{{ $pageTitle }}</h1>
                <p class="lead mb-4">{{ $module->section_description ?? 'Savor exquisite cuisine crafted by our master chefs.' }}</p>
                <a href="{{ route('vendor.module.book', ['module' => 'restaurant']) }}" class="btn btn-light btn-lg rounded-pill px-4">
                    <i class="las la-calendar-check"></i> Book a Table
                </a>
                @if(!auth()->guard('guest')->check())
                    <p class="mt-3 mb-0 small">Guest login is required to book a table — <a href="{{ route('vendor.guest.login') }}" class="text-white text-decoration-underline">sign in</a> or <a href="{{ route('vendor.guest.register') }}" class="text-white text-decoration-underline">create a guest account</a>.</p>
                @endif
            </div>
        </div>
    </div>
</section>

@if(!empty($menuCategories) && $menuCategories->count() && !empty($menuItems) && $menuItems->count())
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Our Menu</h2>
        </div>
        @foreach($menuCategories as $menuCategory)
            @php $categoryItems = $menuItems->where('category_id', $menuCategory->id); @endphp
            @if($categoryItems->count())
            <h3 class="fw-bold mt-4 mb-3">{{ $menuCategory->name }}</h3>
            <div class="row g-3">
                @foreach($categoryItems as $menuItem)
                <div class="col-md-6">
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span>{{ $menuItem->name }} @if($menuItem->group)<span class="badge bg--success ms-1">{{ $menuItem->group->name }}</span>@endif</span>
                        <strong class="text-nowrap ms-3">{{ showAmount($menuItem->price) }} {{ gs('cur_text') }}</strong>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        @endforeach
    </div>
</section>
@endif

@if($outlets && $outlets->count())
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Our Restaurant Locations</h2>
        </div>
        <div class="row g-4">
            @foreach($outlets as $outlet)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="las la-store-alt text-primary"></i> {{ $outlet->name }}</h5>
                        <p class="text-muted small"><i class="las la-map"></i> {{ $outlet->full_address }}</p>
                        <hr>
                        @if($outlet->phone)
                            <small><i class="las la-phone"></i> {{ $outlet->phone }}</small><br>
                        @endif
                        @if($outlet->email)
                            <small><i class="las la-envelope"></i> {{ $outlet->email }}</small>
                        @endif
                        <div class="mt-3">
                            <a href="{{ route('vendor.module.book', ['module' => 'restaurant', 'outlet' => $outlet->id]) }}" class="btn btn-sm btn--primary rounded-pill">Reserve</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="py-5 bg-light">
    <div class="container text-center">
        <h2 class="fw-bold mb-4">Reserve a Table</h2>
        <p class="text-muted">Pick a location, date and party size — the restaurant confirms your table.</p>
        <a href="{{ route('vendor.module.book', ['module' => 'restaurant']) }}" class="btn btn--primary btn-lg rounded-pill px-4">Book a Table</a>
    </div>
</section>
@endsection
