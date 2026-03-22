@extends('owner.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10">
            <div class="card-body p-0">
                <div class="table-responsive--md table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>Booking Number</th>
                                <th>Event Details</th>
                                <th>Venue & Time</th>
                                <th>Guests</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $booking)
                            <tr>
                                <td><span class="fw-bold">{{ $booking->booking_number }}</span></td>
                                <td>
                                    <strong>{{ $booking->event_name }}</strong><br>
                                    <small>{{ $booking->package->name ?? 'Custom Package' }}</small>
                                </td>
                                <td>
                                    {{ $booking->venue->name ?? 'N/A' }}<br>
                                    <small>{{ \Carbon\Carbon::parse($booking->event_date)->format('d M Y') }} ({{ $booking->start_time }} - {{ $booking->end_time }})</small>
                                </td>
                                <td>{{ $booking->guest_count }}</td>
                                <td>{{ getAmount($booking->total_amount) }}</td>
                                <td>
                                    @if($booking->status == 'pending')
                                        <span class="badge badge--warning">Pending</span>
                                    @elseif($booking->status == 'approved')
                                        <span class="badge badge--success">Approved</span>
                                    @elseif($booking->status == 'completed')
                                        <span class="badge badge--primary">Completed</span>
                                    @else
                                        <span class="badge badge--danger">Cancelled</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('owner.features.events.bookings.beo', $booking->id) }}" class="btn btn-sm btn-outline--info">
                                        <i class="la la-file-invoice"></i> BEO
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">No event bookings found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($bookings->hasPages())
            <div class="card-footer py-4">
                {{ paginateLinks($bookings) }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('owner.features.events.bookings.create') }}" class="btn btn-sm btn-outline--primary">
        <i class="las la-plus"></i>New Booking
    </a>
@endpush