@extends($activeTemplate . 'guest.layouts.master')
@section('panel')
    @php
        $totalFare         = $booking->bookedRooms->where('status', '!=', Status::ROOM_CANCELED)->sum('fare');
        $totalTaxCharge    = $booking->bookedRooms->where('status', '!=', Status::ROOM_CANCELED)->sum('tax_charge');
        $canceledFare      = $booking->bookedRooms->where('status', Status::ROOM_CANCELED)->sum('fare');
        $canceledTaxCharge = $booking->bookedRooms->where('status', Status::ROOM_CANCELED)->sum('tax_charge');
        
        $calculatedTotalAmount = $totalFare + $totalTaxCharge + $booking->service_cost + $booking->extraCharge() + $booking->cancellation_fee - $booking->total_discount - $booking->waived_off_amount;
        $due = $calculatedTotalAmount - $booking->paid_amount;
    @endphp

    <div class="row gy-4">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex flex-column gap-3">
                        <div class="text-center">
                            @php echo $booking->statusBadge; @endphp
                        </div>
                        <hr>
                        <div>
                            <small class="fw-500"> <i class="las la-user-edit"></i> @lang('Guest Name')</small><br>
                            <span class="d-block">{{ $booking->user ? $booking->user->fullname : $booking->guest->name }}</span>
                        </div>

                        <div>
                            <small class="fw-500"> <i class="la la-envelope"></i> @lang('Email')</small><br>
                            <span class="d-block">{{ $booking->user ? $booking->user->email : $booking->guest->email }}</span>
                        </div>

                        <div>
                            <small class="fw-500"> <i class="la la-mobile"></i> @lang('Mobile')</small><br>
                            <span class="d-block">{{ $booking->user ? $booking->user->mobile : $booking->guest->mobile }}</span>
                        </div>
                        
                        <div class="mt-3">
                            @if($booking->status == Status::BOOKING_ACTIVE && $booking->key_status == 0 && now()->format('Y-m-d') >= $booking->check_in)
                                <form action="{{ route('guest.booking.checkin', $booking->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn--success w-100">
                                        <i class="las la-key"></i> @lang('Self Check-In')
                                    </button>
                                </form>
                            @elseif($booking->status == Status::BOOKING_ACTIVE && $booking->key_status == 1)
                                <form action="{{ route('guest.booking.checkout', $booking->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn--warning w-100">
                                        <i class="las la-sign-out-alt"></i> @lang('Self Check-Out')
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between gap-3">
                        <div class="d-flex flex-column gap-3">
                            <div>
                                <small class="fw-500">@lang('Booking No.')</small> <br>
                                <span>#{{ $booking->booking_number }}</span>
                            </div>

                            <div>
                                <small class="fw-500">@lang('Total Room')</small> <br>
                                <span>{{ $booking->bookedRooms->count() }}</span>
                            </div>

                            <div>
                                <small class="fw-500">@lang('Booking Type')</small> <br>
                                @if($booking->booking_type)
                                    <span class="badge badge--{{ $booking->booking_type == 'hourly' ? 'info' : ($booking->booking_type == 'monthly' ? 'warning' : 'primary') }}">
                                        {{ ucfirst($booking->booking_type) }}
                                    </span>
                                @else
                                    <span class="badge badge--primary">Daily</span>
                                @endif
                            </div>

                            <div>
                                <small class="fw-500">@lang('Total Charge')</small> <br>
                                <span>{{ showAmount($calculatedTotalAmount) }}</span>
                            </div>

                            <div>
                                <small class="fw-500">@lang('Paid Amount')</small> <br>
                                <span>{{ showAmount($booking->paid_amount) }}</span>
                            </div>

                            <div>
                                <small class="fw-500">@lang('Due Amount')</small><br>
                                <span class="@if ($due > 0) text--danger @else text--success @endif"> {{ showAmount(abs($due)) }}</span>
                            </div>
                        </div>

                        <div class="d-flex flex-column gap-3">
                            <div>
                                <small class="fw-500">@lang('Booked At')</small> <br>
                                <small> <em class="text-muted">{{ showDateTime($booking->created_at, 'd M, Y h:i A') }}</em></small>
                            </div>

                            <div>
                                <small class="fw-500">@lang('Check-In')</small> <br>
                                <small><em>{{ showDateTime($booking->check_in, 'd M, Y') }} @if($booking->check_in_time) {{ $booking->check_in_time }} @endif</em></small>
                            </div>

                            <div>
                                <small class="fw-500">@lang('Checkout')</small> <br>
                                <small><em>{{ showDateTime($booking->check_out, 'd M, Y') }} @if($booking->check_out_time) {{ $booking->check_out_time }} @endif</em></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="accordion d-flex flex-column gap-4">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="bookedRoomsHeading">
                        <button aria-controls="bookedRooms" aria-expanded="true" class="accordion-button" data-bs-target="#bookedRooms" data-bs-toggle="collapse" type="button">@lang('Booked Rooms')</button>
                    </h2>
                    <div aria-labelledby="bookedRoomsHeading" class="accordion-collapse collapse show" data-bs-parent="#s" id="bookedRooms">
                        <div class="accordion-body p-0">
                            <div class="table-responsive--sm">
                                <table class="custom--table table table-striped">
                                    <thead>
                                        <tr>
                                            <th class="text-center">@lang('Booked For')</th>
                                            <th>@lang('Room Type')</th>
                                            <th>@lang('Room No.')</th>
                                            <th class="text-end">@lang('Fare')</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($booking->bookedRooms->groupBy('booked_for') as $bookedRoom)
                                            @foreach ($bookedRoom as $booked)
                                                <tr>
                                                    @if ($loop->first)
                                                        <td class="bg--date text-center" rowspan="{{ count($bookedRoom) }}">
                                                            {{ showDateTime($booked->booked_for, 'd M, Y') }}
                                                        </td>
                                                    @endif

                                                    <td class="text-center" data-label="@lang('Room Type')">
                                                        {{ __($booked->room->roomType->name) }}
                                                    </td>
                                                    <td data-label="@lang('Room No.')">
                                                        <div>{{ __($booked->room->room_number) }}</div>
                                                    </td>
                                                    <td class="text-end" data-label="@lang('Fare')">
                                                        {{ showAmount($booked->fare) }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                @if($booking->payments->count())
                <div class="accordion-item">
                    <h2 class="accordion-header" id="paymentHeading">
                        <button aria-controls="payments" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#payments" data-bs-toggle="collapse" type="button">
                            @lang('Payment History')
                        </button>
                    </h2>
                    <div aria-labelledby="paymentHeading" class="accordion-collapse collapse" data-bs-parent="#s" id="payments">
                        <div class="accordion-body p-0">
                            <div class="table-responsive--sm">
                                <table class="custom--table head--base table table-striped">
                                    <thead>
                                        <tr>
                                            <th>@lang('Time')</th>
                                            <th>@lang('Trx')</th>
                                            <th>@lang('Amount')</th>
                                            <th>@lang('Type')</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($booking->payments as $payment)
                                            <tr>
                                                <td>{{ showDateTime($payment->created_at) }}</td>
                                                <td>{{ $payment->trx }}</td>
                                                <td>{{ showAmount($payment->amount) }}</td>
                                                <td>
                                                    <span class="badge badge--{{ $payment->type == 'received' ? 'success' : 'danger' }}">
                                                        {{ ucfirst($payment->type) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
@endsection
