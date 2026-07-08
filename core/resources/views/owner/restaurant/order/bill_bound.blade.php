@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-8 offset-lg-2">
        <div class="card">
            <div class="card-body">
                <div class="alert alert-info">
                    <h5 class="mb-2">@lang('This order is part of a hotel booking')</h5>
                    <p class="mb-2">
                        @lang('Restaurant order #'){{ $order->id }} @lang('is linked to Booking #'){{ $order->booking_id }}@if($booking) — <strong>{{ $booking->booking_number ?? ('#'.$booking->id) }}</strong>@endif.
                    </p>
                    <p class="mb-0">
                        @lang('The charges for this order are consolidated into the main hotel/resort/banquet invoice. Print or settle the bill from the parent booking instead.')
                    </p>
                </div>

                <hr>

                <h6 class="mb-2">@lang('Order Snapshot')</h6>
                <div class="row">
                    <div class="col-md-6">
                        <div><strong>@lang('Table'):</strong> {{ optional($order->table)->name ?: 'N/A' }}</div>
                        <div><strong>@lang('Guest'):</strong> {{ $order->guest_name_snapshot ?: 'N/A' }}</div>
                        <div><strong>@lang('Status'):</strong> {{ ucfirst(str_replace('_',' ', $order->status)) }}</div>
                    </div>
                    <div class="col-md-6 text-end">
                        <div><strong>@lang('Subtotal'):</strong> {{ $general->cur_sym }}{{ showAmount($order->subtotal) }}</div>
                        <div><strong>@lang('Tax'):</strong> {{ $general->cur_sym }}{{ showAmount($order->tax_total) }}</div>
                        <div><strong>@lang('Grand Total'):</strong> {{ $general->cur_sym }}{{ showAmount($order->grand_total) }}</div>
                    </div>
                </div>

                <div class="table-responsive mt-3">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>@lang('Item')</th>
                                <th>@lang('Qty')</th>
                                <th>@lang('Price')</th>
                                <th>@lang('Total')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $line)
                                <tr>
                                    <td>
                                        {{ optional($line->item)->name }}
                                        @if($line->variant)
                                            <br><small class="text-muted">({{ $line->variant->name }})</small>
                                        @endif
                                    </td>
                                    <td>{{ $line->qty }}</td>
                                    <td>{{ $general->cur_sym }}{{ showAmount($line->price) }}</td>
                                    <td>{{ $general->cur_sym }}{{ showAmount($line->total) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    @if($booking)
                        <a href="{{ route('owner.booking.details', $booking->id) }}" class="btn btn--primary">
                            <i class="las la-receipt"></i> @lang('Open Main Booking Invoice')
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
