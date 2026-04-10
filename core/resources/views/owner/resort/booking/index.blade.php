@extends('owner.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10 ">
                <div class="card-body p-0">
                    <div class="table-responsive--md  table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                            <tr>
                                <th>@lang('Booking No')</th>
                                <th>@lang('Guest')</th>
                                <th>@lang('Package')</th>
                                <th>@lang('Date')</th>
                                <th>@lang('Total Amount')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($bookings as $booking)
                                <tr>
                                    <td>{{ $booking->booking_number }}</td>
                                    <td>{{ $booking->user ? $booking->user->fullname : 'Guest' }}</td>
                                    <td>{{ $booking->package->name }}</td>
                                    <td>{{ showDateTime($booking->date, 'd M, Y') }}</td>
                                    <td>{{ showAmount($booking->total_amount) }}</td>
                                    <td>
                                        @if($booking->status == 1)
                                            <span class="badge badge--primary">@lang('Active')</span>
                                        @elseif($booking->status == 2)
                                            <span class="badge badge--success">@lang('Completed')</span>
                                        @else
                                            <span class="badge badge--danger">@lang('Cancelled')</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('owner.resort.booking.detail', $booking->id) }}" class="btn btn-sm btn-outline--primary"><i class="la la-desktop"></i> @lang('Details')</a>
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
