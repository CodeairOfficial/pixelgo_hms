@extends('vendor-sites.layout.app')

@section('content')
{{-- S13 dashboard, Mistral v4: light bg #fbfbf8, ink #18181b, orange #ff8204. --}}
<section style="background:#fbfbf8; min-height:80vh; padding:40px 0;">
<div class="container">
    <div class="row">
        <div class="col-md-3">
            @include('vendor-sites.guest.sidebar')
        </div>
        <div class="col-md-9">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            <h3 class="fw-bold mb-4" style="color:#18181b;">Welcome, {{ $guest->name }}</h3>
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card h-100" style="border:1px solid #e7e5e4; border-top:4px solid #ff8204;">
                        <div class="card-body">
                            <h6 class="card-title" style="color:#52525b;">Total Bookings</h6>
                            <h2 class="card-text" style="color:#18181b;">{{ $stats['total_bookings'] }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card h-100" style="border:1px solid #e7e5e4; border-top:4px solid #16a34a;">
                        <div class="card-body">
                            <h6 class="card-title" style="color:#52525b;">Completed</h6>
                            <h2 class="card-text" style="color:#18181b;">{{ $stats['completed_bookings'] }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card h-100" style="border:1px solid #e7e5e4; border-top:4px solid #0284c7;">
                        <div class="card-body">
                            <h6 class="card-title" style="color:#52525b;">Upcoming</h6>
                            <h2 class="card-text" style="color:#18181b;">{{ $stats['upcoming_bookings'] }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card h-100" style="border:1px solid #e7e5e4; border-top:4px solid #ff8204;">
                        <div class="card-body">
                            <h6 class="card-title" style="color:#52525b;">Loyalty Points</h6>
                            <h2 class="card-text" style="color:#18181b;">{{ $stats['loyalty_points'] }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm" style="border:1px solid #e7e5e4;">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0" style="color:#18181b;">Recent Bookings</h5>
                    <a href="{{ route('vendor.guest.bookings') }}" style="color:#ff8204; font-weight:600; text-decoration:none;">View all</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Booking ID</th>
                                    <th>Check In</th>
                                    <th>Check Out</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bookings as $booking)
                                <tr>
                                    <td>#{{ $booking->booking_number }}</td>
                                    <td>{{ \Carbon\Carbon::parse($booking->check_in)->format('M d, Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($booking->check_out)->format('M d, Y') }}</td>
                                    <td>{{ showAmount($booking->total_amount) }}</td>
                                    <td>
                                        @if($booking->status == \App\Constants\Status::BOOKING_ACTIVE)
                                            <span class="badge bg-success">Active</span>
                                        @elseif($booking->status == \App\Constants\Status::BOOKING_CANCELED)
                                            <span class="badge bg-danger">Canceled</span>
                                        @elseif($booking->status == \App\Constants\Status::BOOKING_CHECKOUT)
                                            <span class="badge bg-secondary">Checked Out</span>
                                        @else
                                            <span class="badge bg-warning">Pending</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ url('guest/booking/' . $booking->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">No bookings found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</section>
@endsection
