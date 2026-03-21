@extends($activeTemplate . 'guest.layouts.master')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table--light style--two table">
                            <thead>
                                <tr>
                                    <th>@lang('Booking No.')</th>
                                    <th>@lang('Amount')</th>
                                    <th>@lang('Type')</th>
                                    <th>@lang('Date')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($payments as $log)
                                    <tr>
                                        <td>
                                            @if($log->booking)
                                                <span class="fw-bold">#{{ $log->booking->booking_number }}</span>
                                                <br>
                                                <a href="{{ route('guest.booking.details', $log->booking_id) }}" class="text--small">@lang('View Booking')</a>
                                            @else
                                                <span class="text-muted">@lang('N/A')</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="fw-bold @if($log->type == 'received') text--success @else text--danger @endif">
                                                {{ showAmount($log->amount) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($log->type == 'received')
                                                <span class="badge badge--success">@lang('Received')</span>
                                            @else
                                                <span class="badge badge--danger">@lang('Returned')</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ showDateTime($log->created_at) }}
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
                @if ($payments->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($payments) }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
