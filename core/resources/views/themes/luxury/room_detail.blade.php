@extends('theme::layout')

@section('content')

<div class="position-relative" style="height: 70vh;">
    <img src="{{ getImage(imagePath()['room']['path'].'/'.$room->image) }}" class="w-100 h-100" style="object-fit: cover;">
    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50"></div>
    <div class="position-absolute top-50 start-50 translate-middle text-center text-white w-100">
        <h1 class="display-2 fw-bold" data-aos="fade-up">{{ $room->name }}</h1>
        <p class="lead" data-aos="fade-up" data-aos-delay="200">{{ $currentHotel->name }}</p>
    </div>
</div>

<section class="section-padding">
    <div class="container">
        <div class="row gy-5">
            <div class="col-lg-8">
                <div class="mb-5" data-aos="fade-up">
                    <h3 class="mb-4">Description</h3>
                    <div class="lead text-muted">
                        {!! $room->description !!}
                    </div>
                </div>

                <!-- Amenities -->
                <div class="mb-5" data-aos="fade-up">
                    <h3 class="mb-4">Amenities</h3>
                    <div class="row g-4">
                        @foreach($room->amenities as $amenity)
                        <div class="col-md-4 col-6">
                            <div class="d-flex align-items-center p-3 border rounded">
                                <i class="fas fa-check text-primary me-3"></i>
                                <span class="fw-bold">{{ $amenity->name }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                
                <!-- Gallery -->
                @if($room->images->count() > 0)
                <div class="mb-5" data-aos="fade-up">
                    <h3 class="mb-4">Gallery</h3>
                    <div class="row g-3">
                        @foreach($room->images as $img)
                        <div class="col-md-4 col-6">
                            <img src="{{ getImage(imagePath()['room']['path'].'/'.$img->image) }}" class="img-fluid rounded shadow-sm hover-scale" alt="Room Image">
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-lg sticky-top" style="top: 100px;" data-aos="fade-left">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <span class="display-6 fw-bold text-primary">{{ $currentHotel->currency_symbol }}{{ $room->price }}</span>
                            <span class="text-muted">/ night</span>
                        </div>
                        <ul class="list-group list-group-flush mb-4">
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span><i class="fas fa-user-friends me-2 text-muted"></i> Max Adults</span>
                                <span class="fw-bold">{{ $room->adults }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span><i class="fas fa-child me-2 text-muted"></i> Max Children</span>
                                <span class="fw-bold">{{ $room->children }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span><i class="fas fa-bed me-2 text-muted"></i> Beds</span>
                                <span class="fw-bold">{{ $room->beds }}</span>
                            </li>
                        </ul>
                        <div class="d-grid">
                            <a href="{{ route('vendor.book', ['room_id' => $room->id]) }}" class="btn btn-primary btn-lg">Reserve Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
