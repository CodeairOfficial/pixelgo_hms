@extends('theme::layout')

@section('content')

<div class="bg-dark text-white py-5" style="background-image: url('{{ getImage(imagePath()['room']['path'].'/'.$room->image) }}'); background-size: cover; background-position: center; position: relative;">
    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-75"></div>
    <div class="container position-relative z-1 text-center">
        <h1 class="display-3">{{ $room->name }}</h1>
        <p class="lead text-white-50">{{ $currentHotel->name }}</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">
                        <h3 class="card-title mb-4">Description</h3>
                        <div class="card-text">
                            {!! $room->description !!}
                        </div>
                    </div>
                </div>

                <!-- Amenities -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">
                        <h3 class="card-title mb-4">Amenities</h3>
                        <div class="row g-3">
                            @foreach($room->amenities as $amenity)
                            <div class="col-md-4 col-6">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <span>{{ $amenity->name }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                
                <!-- Gallery -->
                @if($room->images->count() > 0)
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">
                        <h3 class="card-title mb-4">Gallery</h3>
                        <div class="row g-3">
                            @foreach($room->images as $img)
                            <div class="col-md-4 col-6">
                                <img src="{{ getImage(imagePath()['room']['path'].'/'.$img->image) }}" class="img-fluid rounded" alt="Room Image">
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <div class="col-lg-4">
                <div class="card shadow border-0 sticky-top" style="top: 100px;">
                    <div class="card-body">
                        <h3 class="text-primary mb-3">{{ $currentHotel->currency_symbol }}{{ $room->price }} <small class="text-muted fs-6">/ night</small></h3>
                        <hr>
                        <ul class="list-unstyled mb-4">
                            <li class="mb-2"><i class="fas fa-user-friends me-2 text-secondary"></i> Max Adults: {{ $room->adults }}</li>
                            <li class="mb-2"><i class="fas fa-child me-2 text-secondary"></i> Max Children: {{ $room->children }}</li>
                            <li class="mb-2"><i class="fas fa-bed me-2 text-secondary"></i> Beds: {{ $room->beds }}</li>
                        </ul>
                        <div class="d-grid">
                            <a href="{{ route('vendor.book', ['room_id' => $room->id]) }}" class="btn btn-primary btn-lg">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
