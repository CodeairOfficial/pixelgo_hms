@extends('vendor-sites.layout.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-3">
            @include('vendor-sites.guest.sidebar')
        </div>
        <div class="col-md-9">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Booking #{{ $booking->booking_number }}</h5>
                    <div>
                         @if($booking->status == \App\Constants\Status::BOOKING_ACTIVE)
                            <span class="badge bg-success">Active</span>
                        @elseif($booking->status == \App\Constants\Status::BOOKING_CANCELED)
                            <span class="badge bg-danger">Canceled</span>
                        @elseif($booking->status == \App\Constants\Status::BOOKING_CHECKOUT)
                            <span class="badge bg-secondary">Checked Out</span>
                        @else
                            <span class="badge bg-warning">Pending</span>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted">Check In</h6>
                            <p class="fs-5 fw-bold">{{ \Carbon\Carbon::parse($booking->check_in)->format('M d, Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Check Out</h6>
                            <p class="fs-5 fw-bold">{{ \Carbon\Carbon::parse($booking->check_out)->format('M d, Y') }}</p>
                        </div>
                    </div>

                    <h6 class="border-bottom pb-2 mb-3">Room Details</h6>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Room Type</th>
                                    <th>Room Number</th>
                                    <th>Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($booking->bookedRooms as $bookedRoom)
                                <tr>
                                    <td>{{ $bookedRoom->room->roomType->name ?? 'N/A' }}</td>
                                    <td>{{ $bookedRoom->room->room_number ?? 'N/A' }}</td>
                                    <td>{{ showAmount($bookedRoom->fare) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <h6 class="border-bottom pb-2 mb-3">Payment Summary</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1">Total Amount: <span class="fw-bold">{{ showAmount($booking->total_amount) }}</span></p>
                            <p class="mb-1">Paid Amount: <span class="fw-bold text-success">{{ showAmount($booking->paid_amount) }}</span></p>
                            <p class="mb-1">Due Amount: <span class="fw-bold text-danger">{{ showAmount($booking->due_amount) }}</span></p>
                        </div>
                    </div>
                </div>
            </div>

            @if($booking->status == \App\Constants\Status::BOOKING_CHECKOUT)
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Write a Review</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('vendor.guest.reviews.submit') }}" method="POST">
                        @csrf
                        <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                        <div class="mb-3">
                            <label class="form-label">Rating</label>
                            <div class="rating">
                                <select name="rating" class="form-select w-auto">
                                    <option value="5">5 - Excellent</option>
                                    <option value="4">4 - Very Good</option>
                                    <option value="3">3 - Good</option>
                                    <option value="2">2 - Fair</option>
                                    <option value="1">1 - Poor</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" placeholder="Summary of your experience">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Review</label>
                            <textarea name="review_text" class="form-control" rows="4" required placeholder="Tell us about your stay"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit Review</button>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
