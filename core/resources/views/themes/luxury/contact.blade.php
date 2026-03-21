@extends('theme::layout')

@section('content')
<!-- Hero Section -->
<div class="position-relative py-5 bg-dark text-white overflow-hidden">
    <div class="position-absolute top-0 start-0 w-100 h-100 opacity-25" style="background: linear-gradient(45deg, #1a1a1a 0%, #2c3e50 100%);"></div>
    <div class="container position-relative z-1 py-5 text-center">
        <h1 class="display-3 fw-bold mb-3" data-aos="fade-up" style="font-family: 'Playfair Display', serif;">Contact Us</h1>
        <p class="lead mb-0 text-white-50" data-aos="fade-up" data-aos-delay="100">We are here to assist you</p>
    </div>
</div>

<div class="container py-5 my-5">
    <div class="row g-5">
        <!-- Contact Info -->
        <div class="col-lg-5">
            <div class="p-5 bg-light h-100 shadow-sm" data-aos="fade-right">
                <h3 class="mb-4" style="font-family: 'Playfair Display', serif; color: #2c3e50;">Get in Touch</h3>
                <p class="text-muted mb-5">Have questions or special requests? Reach out to our concierge team directly.</p>
                
                <div class="d-flex mb-4 align-items-center">
                    <div class="flex-shrink-0 btn-lg-square bg-white shadow-sm rounded-circle d-flex align-items-center justify-content-center text-primary border border-light">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-1 fw-bold text-uppercase small text-muted">Address</h6>
                        <p class="mb-0 text-dark">{{ $currentHotel->address }}</p>
                    </div>
                </div>

                <div class="d-flex mb-4 align-items-center">
                    <div class="flex-shrink-0 btn-lg-square bg-white shadow-sm rounded-circle d-flex align-items-center justify-content-center text-primary border border-light">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-1 fw-bold text-uppercase small text-muted">Phone</h6>
                        <p class="mb-0 text-dark">{{ $currentHotel->mobile }}</p>
                    </div>
                </div>

                <div class="d-flex mb-4 align-items-center">
                    <div class="flex-shrink-0 btn-lg-square bg-white shadow-sm rounded-circle d-flex align-items-center justify-content-center text-primary border border-light">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-1 fw-bold text-uppercase small text-muted">Email</h6>
                        <p class="mb-0 text-dark">{{ $currentHotel->email }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="col-lg-7">
            <div class="ps-lg-5" data-aos="fade-left">
                <h2 class="display-6 mb-4" style="font-family: 'Playfair Display', serif;">Send us a message</h2>
                <form>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control bg-light border-0" id="name" placeholder="Your Name">
                                <label for="name">Your Name</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="email" class="form-control bg-light border-0" id="email" placeholder="Your Email">
                                <label for="email">Your Email</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control bg-light border-0" id="subject" placeholder="Subject">
                                <label for="subject">Subject</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea class="form-control bg-light border-0" placeholder="Leave a message here" id="message" style="height: 150px"></textarea>
                                <label for="message">Message</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-dark btn-lg px-5 rounded-0 py-3 text-uppercase small fw-bold letter-spacing-1" type="submit">Send Message</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Map Section (Placeholder if no real map key) -->
<div class="w-100 bg-light" style="height: 400px;" data-aos="fade-up">
    <iframe width="100%" height="100%" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?q={{ urlencode($currentHotel->address) }}&t=&z=13&ie=UTF8&iwloc=&output=embed"></iframe>
</div>
@endsection
