@extends('owner.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-4 col-md-4 mb-30">
            <div class="card b-radius--10 overflow-hidden box--shadow1">
                <div class="card-body">
                    <h5 class="mb-20 text-muted">@lang('Guest Information')</h5>
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Name')
                            <span class="font-weight-bold">{{ $booking->user ? $booking->user->fullname : 'Guest' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Email')
                            <span class="font-weight-bold">{{ $booking->user ? $booking->user->email : 'N/A' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Mobile')
                            <span class="font-weight-bold">{{ $booking->user ? $booking->user->mobile : 'N/A' }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-8 col-md-8 mb-30">
            <div class="card b-radius--10 overflow-hidden box--shadow1">
                <div class="card-body">
                    <h5 class="card-title mb-20 text-muted">@lang('Booking Details')</h5>
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Package Name')
                            <span class="font-weight-bold">{{ $booking->package->name }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Booking Date')
                            <span class="font-weight-bold">{{ showDateTime($booking->date, 'd M, Y') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Guests')
                            <span class="font-weight-bold">{{ $booking->total_adults }} @lang('Adults'), {{ $booking->total_kids }} @lang('Kids')</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Total Amount')
                            <span class="font-weight-bold">{{ showAmount($booking->total_amount) }} {{ gs('cur_text') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Status')
                            @if($booking->status == 1)
                                <span class="badge badge-pill bg--primary">@lang('Active')</span>
                            @elseif($booking->status == 2)
                                <span class="badge badge-pill bg--success">@lang('Completed')</span>
                            @else
                                <span class="badge badge-pill bg--danger">@lang('Cancelled')</span>
                            @endif
                        </li>
                    </ul>

                    @if($booking->bookingActivities->count())
                        <h5 class="card-title mt-4 mb-2 text-muted">@lang('Included/Extra Activities')</h5>
                        <div class="table-responsive">
                            <table class="table table--light style--two">
                                <thead>
                                <tr>
                                    <th>@lang('Activity Name')</th>
                                    <th>@lang('Qty')</th>
                                    <th>@lang('Unit Price')</th>
                                    <th>@lang('Total Price')</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($booking->bookingActivities as $item)
                                    <tr>
                                        <td>{{ $item->activity->name }}</td>
                                        <td>{{ $item->qty }}</td>
                                        <td>{{ showAmount($item->unit_price) }}</td>
                                        <td>{{ showAmount($item->total_price) }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
