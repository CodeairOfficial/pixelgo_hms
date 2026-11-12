@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5 class="card-title">@lang('Guest Details')</h5>
                <a href="{{ route('owner.guests.index') }}" class="btn btn-sm btn--dark">
                    <i class="las la-arrow-left"></i> @lang('Back to Guests')
                </a>
            </div>
            <div class="card-body">
                <!-- Guest Profile -->
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card border">
                            <div class="card-body text-center">
                                <i class="las la-user-circle fa-5x text--primary mb-3"></i>
                                <h5>{{ $guest->full_name }}</h5>
                                <p class="text-muted mb-1">
                                    <i class="las la-envelope"></i> {{ $guest->email }}
                                    @if($guest->email_verified_at)
                                        <span class="badge bg--success" title="@lang('Verified')">&#10003;</span>
                                    @endif
                                </p>
                                <p class="text-muted">
                                    <i class="las la-phone"></i> {{ $guest->phone ?? 'N/A' }}
                                </p>
                                <hr>
                                <!-- Business Context Binding -->
                                <div class="text-start">
                                    <h6 class="text-muted">@lang('Business Binding')</h6>
                                    <p><strong>@lang('Vendor'):</strong> {{ $guest->hotel->owner->fullname ?? 'N/A' }}</p>
                                    <p>
                                        <strong>@lang('Business Model'):</strong> 
                                        @if($guest->module_type)
                                            <span class="badge bg--info">{{ ucfirst($guest->module_type) }}</span>
                                        @else
                                            N/A
                                        @endif
                                    </p>
                                    <p>
                                        <strong>@lang('Outlet'):</strong>
                                        @if($guest->outlet)
                                            <span class="badge bg--warning">{{ $guest->outlet->display_name }}</span>
                                            <br><small class="text-muted">{{ $guest->outlet->full_address }}</small>
                                        @else
                                            N/A
                                        @endif
                                    </p>
                                    @if($guest->hotel)
                                    <p><strong>@lang('Hotel'):</strong> {{ $guest->hotel->name }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="card border mt-3">
                            <div class="card-body">
                                <h6>@lang('Account Status')</h6>
                                <p>
                                    <strong>@lang('Status'):</strong>
                                    @if($guest->is_active)
                                        <span class="badge bg--success">@lang('Active')</span>
                                    @else
                                        <span class="badge bg--danger">@lang('Inactive')</span>
                                    @endif
                                </p>
                                <p><strong>@lang('Registered'):</strong> {{ $guest->created_at?->format('d M Y, h:i A') }}</p>
                                <p><strong>@lang('Last Login'):</strong> {{ $guest->last_login_at?->format('d M Y, h:i A') ?? 'Never' }}</p>
                                @if($guest->last_login_ip)
                                    <p><strong>@lang('Last IP'):</strong> {{ $guest->last_login_ip }}</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <!-- Bookings -->
                        <div class="card border">
                            <div class="card-header">
                                <h6 class="mb-0">@lang('Bookings') ({{ $guest->bookings->count() }})</h6>
                            </div>
                            <div class="card-body">
                                @if($guest->bookings->count())
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>@lang('Booking #')</th>
                                                    <th>@lang('Check In')</th>
                                                    <th>@lang('Check Out')</th>
                                                    <th>@lang('Amount')</th>
                                                    <th>@lang('Status')</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($guest->bookings as $booking)
                                                <tr>
                                                    <td>{{ $booking->booking_number }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}</td>
                                                    <td>{{ showAmount($booking->total_amount) }}</td>
                                                    <td>
                                                        @php $statusClass = $booking->status == 1 ? 'success' : ($booking->status == 3 ? 'danger' : 'warning'); @endphp
                                                        <span class="badge bg--{{ $statusClass }}">{{ $booking->status_badge_label }}</span>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <p class="text-muted text-center">@lang('No bookings found')</p>
                                @endif
                            </div>
                        </div>

                        <!-- Reviews -->
                        @if($guest->testimonials && $guest->testimonials->count())
                        <div class="card border mt-3">
                            <div class="card-header">
                                <h6 class="mb-0">@lang('Reviews') ({{ $guest->testimonials->count() }})</h6>
                            </div>
                            <div class="card-body">
                                @foreach($guest->testimonials as $review)
                                <div class="border rounded p-3 mb-2">
                                    <div class="d-flex justify-content-between">
                                        <strong>{{ $review->title }}</strong>
                                        <div>
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="las la-star {{ $i <= $review->rating ? 'text--warning' : 'text-muted' }}"></i>
                                            @endfor
                                        </div>
                                    </div>
                                    <p class="mb-1 text-muted small">{{ $review->review_text }}</p>
                                    @if($review->is_approved)
                                        <span class="badge bg--success">@lang('Approved')</span>
                                    @else
                                        <span class="badge bg--warning">@lang('Pending')</span>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
