@extends('theme::layout')

@section('content')

<div class="bg-dark text-white py-5 section-header" style="background: url('https://source.unsplash.com/1600x600/?luxury,hotel') no-repeat center center/cover;">
    <div class="container text-center py-5" style="background: rgba(0,0,0,0.5);">
        <h1 class="display-3" data-aos="fade-up">Our Suites</h1>
        <p class="lead" data-aos="fade-up" data-aos-delay="200">Experience the pinnacle of comfort.</p>
    </div>
</div>

<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            @forelse($rooms as $room)
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <div class="card h-100 border-0 shadow-lg overflow-hidden">
                    <div class="position-relative">
                        <img src="{{ getImage(imagePath()['room']['path'].'/'.$room->image, imagePath()['room']['size']) }}" class="card-img-top" alt="{{ $room->name }}" style="height: 300px; object-fit: cover;">
                        <div class="position-absolute top-0 end-0 m-3">
                             <span class="badge bg-primary rounded-0 py-2 px-3">{{ $currentHotel->currency_symbol }}{{ $room->price }} / night</span>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <h4 class="card-title mb-3">{{ $room->name }}</h4>
                        <div class="d-flex mb-3 text-muted small">
                            <span class="me-3"><i class="fas fa-user-friends me-1"></i> {{ $room->adults }} Adults</span>
                            <span><i class="fas fa-child me-1"></i> {{ $room->children }} Children</span>
                        </div>
                        <p class="card-text text-muted mb-4">{{ Str::limit(strip_tags($room->description), 100) }}</p>
                        <a href="{{ route('vendor.room.detail', ['slug' => $room->slug]) }}" class="btn btn-outline-primary w-100">View Details</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <h3>No suites available at the moment.</h3>
            </div>
            @endforelse
        </div>
        
        <div class="mt-5 d-flex justify-content-center">
            {{ $rooms->links() }}
        </div>
    </div>
</section>

@endsection
