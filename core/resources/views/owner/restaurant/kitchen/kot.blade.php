@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">@lang('Kitchen Order Ticket')</h5>
                <div class="d-flex justify-content-between">
                    <div>
                        <div>@lang('Order ID'): {{ $order->id }}</div>
                        <div>@lang('Table'): {{ optional($order->table)->name ?: 'N/A' }}</div>
                    </div>
                    <div class="text-end">
                        <button onclick="window.print()" class="btn btn--primary">@lang('Print')</button>
                    </div>
                </div>
                <hr>
                @php($grouped = [])
                @foreach($order->items as $line)
                    @php($ok = !$groupId || optional($line->item)->group_id == $groupId)
                    @if($ok)
                        @php($gname = optional(optional($line->item)->group)->name ?: __('General'))
                        @php($grouped[$gname] = ($grouped[$gname] ?? []))
                        @php($grouped[$gname][] = $line)
                    @endif
                @endforeach
                @foreach($grouped as $gname => $lines)
                    <h6 class="mt-3">{{ $gname }}</h6>
                    <ul class="list-unstyled">
                        @foreach($lines as $line)
                        <li class="d-flex justify-content-between">
                            <span>{{ optional($line->item)->name }}</span>
                            <span class="fw-bold">× {{ $line->qty }}</span>
                        </li>
                        @endforeach
                    </ul>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
