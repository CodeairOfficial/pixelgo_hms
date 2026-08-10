@extends('theme::layout')

@section('content')
<!-- Hero Section -->
<div class="position-relative py-5 bg-dark text-white overflow-hidden">
    <div class="position-absolute top-0 start-0 w-100 h-100 opacity-25" style="background: linear-gradient(45deg, #1a1a1a 0%, #2c3e50 100%);"></div>
    <div class="container position-relative z-1 py-5 text-center">
        <h1 class="display-3 fw-bold mb-3" data-aos="fade-up" style="font-family: 'Playfair Display', serif;">Reserve Your Stay</h1>
        <p class="lead mb-0 text-white-50" data-aos="fade-up" data-aos-delay="100">Begin your journey with us</p>
    </div>
</div>

<div class="container py-5 my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 text-center" data-aos="fade-up">
            @if(isset($room_id))
                <div class="alert alert-light border shadow-sm mb-5">
                    <i class="fas fa-info-circle text-primary me-2"></i>
                    You are interested in Room ID: <strong>{{ $room_id }}</strong>
                </div>
            @endif

            <div class="card border-0 shadow-lg p-5">
                <div class="card-body">
                    <i class="fas fa-calendar-check fa-4x text-primary mb-4"></i>
                    <h2 class="mb-4" style="font-family: 'Playfair Display', serif;">Online Booking</h2>
                    <p class="lead text-muted mb-5">Our online booking engine is currently being upgraded to provide you with a seamless reservation experience.</p>
                    
                    <hr class="my-5 opacity-25">
                    
                    <h4 class="mb-3" style="font-family: 'Playfair Display', serif;">For Reservations</h4>
                    <p class="mb-4">Please contact our concierge directly to secure your suite.</p>
                    <a href="{{ route('vendor.contact') }}" class="btn btn-dark btn-lg px-5 rounded-0 py-3 text-uppercase small fw-bold letter-spacing-1">Contact Concierge</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
