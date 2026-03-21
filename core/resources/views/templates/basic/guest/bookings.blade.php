@extends($activeTemplate . 'guest.layouts.master')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card bg--transparent b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table--light style--two table bg-white">
                            <thead>
                                <tr>
                                    <th>@lang('Booking Number')</th>
                                    <th>@lang('Check In') | @lang('Check Out')</th>
                                    <th>@lang('Booking Type')</th>
                                    <th>@lang('Total Amount')</th>
                                    <th>@lang('Total Paid')</th>
                                    <th>@lang('Due')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bookings as $booking)
                                    <tr>
                                        <td>
                                            @if ($booking->key_status)
                                                <span class="text--warning ">
                                                    <i class="las la-key f-size--24"></i>
                                                </span>
                                            @endif
                                            <span class="fw-bold">#{{ $booking->booking_number }}</span>
                                            <br>
                                            <em class="text-muted text--small">{{ showDateTime($booking->created_at, 'd M, Y h:i A') }}</em>
                                        </td>

                                        <td>
                                            {{ showDateTime($booking->check_in, 'd M, Y') }} @if($booking->check_in_time) {{ $booking->check_in_time }} @endif
                                            <br>
                                            {{ showDateTime($booking->check_out, 'd M, Y') }} @if($booking->check_out_time) {{ $booking->check_out_time }} @endif
                                        </td>

                                        <td>
                                            @if($booking->booking_type)
                                                <span class="badge badge--{{ $booking->booking_type == 'hourly' ? 'info' : ($booking->booking_type == 'monthly' ? 'warning' : 'primary') }}">
                                                    {{ ucfirst($booking->booking_type) }}
                                                </span>
                                            @else
                                                <span class="badge badge--primary">Daily</span>
                                            @endif
                                        </td>

                                        <td>{{ showAmount($booking->total_amount) }}</td>

                                        <td>{{ showAmount($booking->paid_amount) }}</td>

                                        @php
                                            $due = $booking->total_amount - $booking->paid_amount;
                                        @endphp

                                        <td class="@if ($due < 0) text--danger @elseif($due > 0) text--warning @endif">
                                            {{ showAmount($due) }}
                                        </td>

                                        <td>
                                            @php echo $booking->statusBadge; @endphp
                                        </td>

                                        <td>
                                            <a class="btn btn-sm btn-outline--primary" href="{{ route('guest.booking.details', $booking->id) }}">
                                                <i class="las la-desktop"></i>@lang('Details')
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($bookings->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($bookings) }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
