@extends('theme::layouts.frontend')

@php $currentPage = 'bar'; @endphp

@section('content')
<section class="module-hero" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
    <div class="container">
        <div class="row align-items-center min-vh-50">
            <div class="col-lg-8 text-white py-5">
                <span class="badge bg-white text-primary mb-3 px-3 py-2 rounded-pill">
                    <i class="las la-glass-martini-alt"></i> {{ $module->label ?? 'Bar' }}
                </span>
                <h1 class="display-4 fw-bold mb-3">{{ $pageTitle }}</h1>
                <p class="lead mb-4">{{ $module->section_description ?? 'Unwind with premium drinks and a vibrant atmosphere.' }}</p>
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
                        <h5 class="card-title"><i class="las la-glass-martini-alt text-primary"></i> {{ $outlet->display_name }}</h5>
                        <p class="text-muted small"><i class="las la-map"></i> {{ $outlet->full_address }}</p>
                        @if($outlet->phone)<small><i class="las la-phone"></i> {{ $outlet->phone }}</small><br>@endif
                        @if($outlet->email)<small><i class="las la-envelope"></i> {{ $outlet->email }}</small>@endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
