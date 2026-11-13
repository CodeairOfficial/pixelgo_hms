@extends('vendor-sites.layout.app')

@section('content')
{{-- S13 My Bookings, Mistral v4: Upcoming / Past / Cancelled lists, View, Cancel Booking, Book Again. --}}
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
            <h3 class="fw-bold mb-4" style="color:#18181b;">My Bookings</h3>

            @php
                $today = now()->startOfDay();
                $isOpen = fn ($b) => in_array($b->status, [\App\Constants\Status::BOOKING_ACTIVE, \App\Constants\Status::BOOKING_PENDING]);
                $groups = [
                    'Upcoming' => $bookings->filter(fn ($b) => $isOpen($b) && \Carbon\Carbon::parse($b->check_in)->gte($today)),
                    'Past' => $bookings->filter(fn ($b) => $b->status == \App\Constants\Status::BOOKING_CHECKOUT || ($isOpen($b) && \Carbon\Carbon::parse($b->check_in)->lt($today))),
                    'Cancelled' => $bookings->filter(fn ($b) => $b->status == \App\Constants\Status::BOOKING_CANCELED),
                ];
            @endphp

            @foreach($groups as $label => $list)
            <div class="card shadow-sm mb-4" style="border:1px solid #e7e5e4;">
                <div class="card-header bg-white">
                    <h5 class="mb-0" style="color:#18181b;">{{ $label }} ({{ $list->count() }})</h5>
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
                                @forelse($list as $booking)
                                {{-- Book Again needs a room type: booked rooms
                                     when assigned, else the room type from the
                                     pending selection stored in contact_info. --}}
                                @php $bookAgainType = $booking->bookedRooms->first()?->room?->roomType ?? \App\Models\RoomType::find($booking->contact_info?->web_selection?->room_type_id); @endphp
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
                                        @if($bookAgainType && $bookAgainType->slug)
                                            <a href="{{ route('vendor.room.detail', ['slug' => $bookAgainType->slug]) }}" class="btn btn-sm" style="background:#ff8204; color:#fff;">Book Again</a>
                                        @endif
                                        @if(in_array($booking->status, [\App\Constants\Status::BOOKING_ACTIVE, \App\Constants\Status::BOOKING_PENDING]))
                                            <form action="{{ route('vendor.guest.booking.cancel', ['id' => $booking->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Cancel booking #{{ $booking->booking_number }}?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Cancel Booking</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">No {{ strtolower($label) }} bookings</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endforeach

            @if($bookings->hasPages())
            <div>
                {{ $bookings->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
</section>
@endsection
