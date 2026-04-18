@extends('owner.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">{{ $pageTitle }}</h5>
                    <a href="{{ route('owner.resort.booking.create') }}" class="btn btn-sm btn--primary">
                        <i class="las la-plus"></i> @lang('New Booking')
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                            <tr>
                                <th>@lang('Booking #')</th>
                                <th>@lang('Guest')</th>
                                <th>@lang('Package')</th>
                                <th>@lang('Date')</th>
                                <th>@lang('Amount')</th>
                                <th>@lang('Payment')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($bookings as $booking)
                                <tr>
                                    <td><strong>{{ $booking->booking_number }}</strong></td>
                                    <td>{{ $booking->guest_display_name }}</td>
                                    <td>
                                        {{ optional($booking->package)->name ?? 'N/A' }}
                                        <br><span class="badge {{ optional($booking->package)->type_badge ?? '' }} badge--sm">{{ optional($booking->package)->type_label ?? '' }}</span>
                                    </td>
                                    <td>
                                        {{ showDateTime($booking->date, 'd M, Y') }}
                                        @if($booking->checkout_date)
                                            <br><small class="text-muted">→ {{ showDateTime($booking->checkout_date, 'd M, Y') }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        {{ showAmount($booking->total_amount) }}
                                        @if($booking->total_due > 0)
                                            <br><small class="text-danger">@lang('Due'): {{ showAmount($booking->total_due) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge--{{ $booking->payment_status === 'paid' ? 'success' : ($booking->payment_status === 'partial' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($booking->payment_status ?? 'unpaid') }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $booking->status_badge }}">{{ $booking->status_label }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('owner.resort.booking.detail', $booking->id) }}" class="btn btn-sm btn-outline--primary">
                                                <i class="la la-desktop"></i>
                                            </a>
                                            @if($booking->next_action_label)
                                                @php
                                                    $actionRoute = match((int)$booking->status) {
                                                        0 => 'owner.resort.booking.confirm',
                                                        1 => 'owner.resort.booking.arrive',
                                                        2 => 'owner.resort.booking.complete',
                                                        default => null,
                                                    };
                                                @endphp
                                                @if($actionRoute)
                                                    <form action="{{ route($actionRoute, $booking->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-outline--success" title="{{ $booking->next_action_label }}">
                                                            <i class="las la-check"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage ?? 'No bookings found') }}</td>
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
