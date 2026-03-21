@extends('vendor-sites.layout.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-3">
            @include('vendor-sites.guest.sidebar')
        </div>
        <div class="col-md-9">
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white h-100">
                        <div class="card-body">
                            <h6 class="card-title">Total Bookings</h6>
                            <h2 class="card-text">{{ $stats['total_bookings'] }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white h-100">
                        <div class="card-body">
                            <h6 class="card-title">Completed</h6>
                            <h2 class="card-text">{{ $stats['completed_bookings'] }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white h-100">
                        <div class="card-body">
                            <h6 class="card-title">Upcoming</h6>
                            <h2 class="card-text">{{ $stats['upcoming_bookings'] }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark h-100">
                        <div class="card-body">
                            <h6 class="card-title">Loyalty Points</h6>
                            <h2 class="card-text">{{ $stats['loyalty_points'] }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Recent Bookings</h5>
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
                                        <a href="{{ route('guest.booking.detail', $booking->id) }}" class="btn btn-sm btn-outline-primary">View</a>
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
@endsection
