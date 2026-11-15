@extends($activeTemplate . 'guest.layouts.master')
@section('panel')
<div class="row gy-4 mb-4">
    <div class="col-xxl-3 col-sm-6">
        <div class="card bg--primary has-link overflow-hidden box--shadow2">
            <a class="item-link" href="{{ route('guest.bookings') }}"></a>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-4">
                        <i class="las la-list f-size--56"></i>
                    </div>
                    <div class="col-8 text-end">
                        <span class="text-white text--small">@lang('Total Bookings')</span>
                        <h2 class="text-white">{{ $totalBookings }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xxl-3 col-sm-6">
        <div class="card bg--success has-link overflow-hidden box--shadow2">
            <a class="item-link" href="{{ route('guest.bookings') }}"></a>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-4">
                        <i class="las la-check-circle f-size--56"></i>
                    </div>
                    <div class="col-8 text-end">
                        <span class="text-white text--small">@lang('Active Bookings')</span>
                        <h2 class="text-white">{{ $activeBookings }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xxl-3 col-sm-6">
        <div class="card bg--info has-link overflow-hidden box--shadow2">
            <a class="item-link" href="{{ route('guest.bookings') }}"></a>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-4">
                        <i class="las la-clock f-size--56"></i>
                    </div>
                    <div class="col-8 text-end">
                        <span class="text-white text--small">@lang('Upcoming Bookings')</span>
                        <h2 class="text-white">{{ $upcomingBookings }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xxl-3 col-sm-6">
        <div class="card bg--warning has-link overflow-hidden box--shadow2">
            <a class="item-link" href="{{ route('guest.payments') }}"></a>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-4">
                        <i class="las la-wallet f-size--56"></i>
                    </div>
                    <div class="col-8 text-end">
                        <span class="text-white text--small">@lang('Total Payments')</span>
                        <h2 class="text-white">{{ showAmount($totalPayments) }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xxl-3 col-sm-6">
        <div class="card bg--dark has-link overflow-hidden box--shadow2">
            <a class="item-link" href="{{ route('guest.bookings') }}"></a>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-4">
                        <i class="las la-door-closed f-size--56"></i>
                    </div>
                    <div class="col-8 text-end">
                        <span class="text-white text--small">@lang('Completed Bookings')</span>
                        <h2 class="text-white">{{ $completedBookings }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xxl-3 col-sm-6">
        <div class="card bg--danger has-link overflow-hidden box--shadow2">
            <a class="item-link" href="{{ route('guest.bookings') }}"></a>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-4">
                        <i class="las la-ban f-size--56"></i>
                    </div>
                    <div class="col-8 text-end">
                        <span class="text-white text--small">@lang('Cancelled Bookings')</span>
                        <h2 class="text-white">{{ $cancelledBookings }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xxl-3 col-sm-6">
        <div class="card bg--{{ auth()->guard('guest')->user()->kyc_status == 1 ? 'success' : (auth()->guard('guest')->user()->kyc_status == 2 ? 'warning' : 'danger') }} has-link overflow-hidden box--shadow2">
            <a class="item-link" href="{{ route('guest.kyc') }}"></a>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-4">
                        <i class="las la-user-check f-size--56"></i>
                    </div>
                    <div class="col-8 text-end">
                        <span class="text-white text--small">@lang('KYC Status')</span>
                        <h2 class="text-white">
                            @if(auth()->guard('guest')->user()->kyc_status == 1)
                                @lang('Verified')
                            @elseif(auth()->guard('guest')->user()->kyc_status == 2)
                                @lang('Pending')
                            @else
                                @lang('Unverified')
                            @endif
                        </h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-header">
                <h5 class="card-title">@lang('Recent Bookings')</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive--md  table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Booking Number')</th>
                                <th>@lang('Check In')</th>
                                <th>@lang('Check Out')</th>
                                <th>@lang('Amount')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $booking)
                            <tr>
                                <td data-label="@lang('Booking Number')">
                                    <span class="font-weight-bold">{{ $booking->booking_number }}</span>
                                </td>
                                <td data-label="@lang('Check In')">
                                    {{ showDateTime($booking->check_in, 'd M, Y') }}
                                </td>
                                <td data-label="@lang('Check Out')">
                                    {{ showDateTime($booking->check_out, 'd M, Y') }}
                                </td>
                                <td data-label="@lang('Amount')">
                                    {{ showAmount($booking->total_amount) }}
                                </td>
                                <td data-label="@lang('Status')">
                                    @php echo $booking->statusBadge; @endphp
                                </td>
                                <td data-label="@lang('Action')">
                                    <a href="{{ route('guest.booking.details', $booking->id) }}" class="btn btn-sm btn--primary">
                                        <i class="las la-desktop"></i> @lang('Details')
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
    {{-- FCM web push (2026-11-15): renders the subscription flow on the guest
         dashboard. @stack('script') sits after jQuery in the guest app
         layout, so the script's $ calls are safe here. --}}
    @include('partials.push_script')
@endpush
