@extends('theme::layout')

@section('content')
<div class="container py-5">
    <h1>Contact Us</h1>
    <div class="row mt-4">
        <div class="col-md-6">
            <h3>Get in Touch</h3>
            <p><strong>Address:</strong> {{ $currentHotel->address }}</p>
            <p><strong>Phone:</strong> {{ $currentHotel->mobile }}</p>
            <p><strong>Email:</strong> {{ $currentHotel->email }}</p>
        </div>
        <div class="col-md-6">
            <h3>Send us a message</h3>
            <form>
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea class="form-control" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
        </div>
    </div>
</div>
@endsection
