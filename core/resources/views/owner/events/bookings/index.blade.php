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

<!-- Quick Book Modal -->
<div class="modal fade" id="quickBookModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Quick Book Event</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="las la-times"></i>
                </button>
            </div>
            <form action="{{ route('owner.features.events.bookings.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Venue</label>
                        <select name="venue_id" id="quickVenueId" class="form-control" required>
                            <option value="">Select Venue</option>
                            @foreach($venues as $venue)
                                <option value="{{ $venue->id }}" data-price="{{ $venue->price }}">{{ $venue->name }} ({{ getAmount($venue->price) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Event Date</label>
                        <input type="date" name="event_date" class="form-control" required min="{{ date('Y-m-d') }}">
                    </div>
                    <div class="form-group">
                        <label>Guest Name</label>
                        <input type="text" name="guest_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="guest_phone" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Guest Count</label>
                        <input type="number" name="guest_count" class="form-control" required min="1">
                    </div>
                    <div class="mt-3">
                        <p class="mb-1 text-muted">Estimated Price (incl. 18% GST)</p>
                        <h4 id="quickPriceEstimate">{{ gs()->cur_sym }}0.00</h4>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn--primary">Book Event</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
    <button class="btn btn-sm btn-outline--success" data-bs-toggle="modal" data-bs-target="#quickBookModal">
        <i class="las la-bolt"></i>Quick Book
    </button>
    <a href="{{ route('owner.features.events.bookings.create') }}" class="btn btn-sm btn-outline--primary">
        <i class="las la-plus"></i>New Booking
    </a>
@endpush

@push('script')
<script>
    (function($){
        "use strict";
        
        $('#quickVenueId').on('change', function() {
            let price = $(this).find(':selected').data('price');
            if (price) {
                let gst = price * 0.18;
                let total = parseFloat(price) + parseFloat(gst);
                $('#quickPriceEstimate').text('{{ gs()->cur_sym }}' + total.toFixed(2));
            } else {
                $('#quickPriceEstimate').text('{{ gs()->cur_sym }}0.00');
            }
        });
        
    })(jQuery);
</script>
@endpush