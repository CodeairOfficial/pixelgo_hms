@extends('theme::layout')

@section('content')

<div class="bg-light py-5">
    <div class="container">
        <h1 class="text-center display-4">Our Rooms</h1>
        <p class="text-center lead text-muted">Find your perfect stay.</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            @forelse($rooms as $room)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 transition-hover">
                    <img src="{{ getImage(imagePath()['room']['path'].'/'.$room->image, imagePath()['room']['size']) }}" class="card-img-top" alt="{{ $room->name }}" style="height: 250px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $room->name }}</h5>
                        <div class="mb-2">
                            <span class="badge bg-secondary">{{ $room->adults }} Adults</span>
                            <span class="badge bg-secondary">{{ $room->children }} Children</span>
                        </div>
                        <p class="card-text text-muted">{{ Str::limit(strip_tags($room->description), 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="h4 text-primary mb-0">{{ $currentHotel->currency_symbol }}{{ $room->price }}</span>
                            <a href="{{ route('vendor.room.detail', ['slug' => $room->slug]) }}" class="btn btn-primary">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <h3>No rooms available at the moment.</h3>
            </div>
            @endforelse
        </div>
        
        <div class="mt-5 d-flex justify-content-center">
            {{ $rooms->links() }}
        </div>
    </div>
</section>

@endsection
