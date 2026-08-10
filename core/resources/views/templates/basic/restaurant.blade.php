@extends('theme::layouts.frontend')

@php $currentPage = 'restaurant'; @endphp

@section('content')
<section class="module-hero" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
    <div class="container">
        <div class="row align-items-center min-vh-50">
            <div class="col-lg-8 text-white py-5">
                <span class="badge bg-white text-primary mb-3 px-3 py-2 rounded-pill">
                    <i class="las la-utensils"></i> {{ $module->label ?? 'Restaurant' }}
                </span>
                <h1 class="display-4 fw-bold mb-3">{{ $pageTitle }}</h1>
                <p class="lead mb-4">{{ $module->section_description ?? 'Savor exquisite cuisine crafted by our master chefs.' }}</p>
                <a href="{{ route('vendor.contact') }}" class="btn btn-light btn-lg rounded-pill px-4">
                    <i class="las la-phone"></i> Make a Reservation
                </a>
            </div>
        </div>
    </div>
</section>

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
                        <h5 class="card-title"><i class="las la-store-alt text-primary"></i> {{ $outlet->display_name }}</h5>
                        <p class="text-muted small"><i class="las la-map"></i> {{ $outlet->full_address }}</p>
                        <hr>
                        @if($outlet->phone)
                            <small><i class="las la-phone"></i> {{ $outlet->phone }}</small><br>
                        @endif
                        @if($outlet->email)
                            <small><i class="las la-envelope"></i> {{ $outlet->email }}</small>
                        @endif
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
        <h2 class="fw-bold mb-4">Coming Soon</h2>
        <p class="text-muted">Online menu and ordering features are being set up. Check back soon!</p>
    </div>
</section>
@endsection
