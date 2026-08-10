<div class="row gy-4">
    @foreach ($bookings as $booking)
        <div class="col-xxl-3 col-xl-4 col-md-6">
            <div class="widget-two box--shadow2 b-radius--5 {{ @$class }}">
                <div class="widget-two__content d-flex align-items-end justify-content-between flex-wrap">
                    @if ($booking->user_id && $booking->user)
                        <h3>
                            <span class="f-size--18 text-center text--dark">
                                {{ __($booking->user->fullname) }}
                            </span>
                        </h3>
                    @else
                        <h3 class="f-size--18 text--dark"><i class="las la-user-circle"></i> {{ @$booking->guest->name }}</h3>
                    @endif

                    <div class="d-flex flex-column fw-bold w-100">
                        <p class="text--muted text--small">@lang('Mobile'):
                            @if ($booking->user_id && $booking->user)
                                +{{ $booking->user->mobile }}
                            @else
                                +{{ @$booking->guest->mobile }}
                            @endif
                        </p>
                        <p class="text--muted text--small">@lang('Booking No.'):
                            @can('owner.booking.all')
                                <a class="text--small fw-bold" href="{{ route('owner.booking.details', $booking->id) }}">{{ $booking->booking_number }}</a>
                            @else
                                <span class="text--small fw-bold">{{ $booking->booking_number }}</span>
                            @endcan
                        </p>
                        @if ($booking->check_in_time && $booking->check_out_time)
                            <p class="text--muted text--small">@lang('Check-In'): <span class="fw-bold">{{ showDateTime($booking->check_in, 'd M, Y') }}</span></p>
                            <p class="text--muted text--small">@lang('Check-Out'): <span class="fw-bold">{{ showDateTime($booking->check_out, 'd M, Y') }}</span></p>
                        @else
                            <p class="text--muted text--small">@lang('Check-In'): <span class="fw-bold">{{ showDateTime($booking->check_in, 'h:i A') }}</span></p>
                            <p class="text--muted text--small">@lang('Check-Out'): <span class="fw-bold">{{ showDateTime($booking->check_out, 'h:i A') }}</span></p>
                        @endif
                        <p class="text--muted text--small">@lang('Total Rooms'): {{ $booking->total_room }}</p>
                        <p class="text--muted text--small">@lang('Booking Type'): 
                            @if($booking->booking_type)
                                <span class="badge badge--{{ $booking->booking_type == 'hourly' ? 'info' : ($booking->booking_type == 'monthly' ? 'warning' : 'primary') }} badge--sm">
                                    {{ ucfirst($booking->booking_type) }}
                                </span>
                                @if($booking->booking_type == 'hourly' && $booking->duration_hours)
                                    ({{ $booking->duration_hours }}h)
                                @elseif($booking->booking_type == 'monthly' && $booking->duration_months)
                                    ({{ $booking->duration_months }}m)
                                @endif
                            @else
                                <span class="badge badge--primary badge--sm">Daily</span>
                            @endif
                        </p>

                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
