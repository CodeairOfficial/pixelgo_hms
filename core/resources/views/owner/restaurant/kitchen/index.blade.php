@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-body">
                <form method="GET" class="mb-3">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">@lang('Category')</label>
                            <select name="category_id" class="form-control">
                                <option value="">@lang('All')</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" @if($categoryId == $cat->id) selected @endif>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">@lang('Group')</label>
                            <select name="group_id" class="form-control">
                                <option value="">@lang('All')</option>
                                @foreach($groups as $grp)
                                    <option value="{{ $grp->id }}" @if($groupId == $grp->id) selected @endif>{{ $grp->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn--primary">@lang('Apply Filters')</button>
                        </div>
                    </div>
                </form>
                <div class="table-responsive--sm table-responsive">
                <div class="table-responsive--sm table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Order ID')</th>
                                <th>@lang('Customer')</th>
                                <th>@lang('Table')</th>
                                <th>@lang('Items')</th>
                                <th>@lang('Total')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                            <tr>
                                <td>{{ $order->id }}</td>
                                <td>{{ $order->guest_name_snapshot ?: 'N/A' }}</td>
                                <td>{{ optional($order->table)->name ?: 'N/A' }}</td>
                                <td>
                                    <ul class="list-unstyled mb-0">
                                        @foreach($order->items as $line)
                                            <li>{{ optional($line->item)->name }} × {{ $line->qty }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td>{{ $general->cur_sym }}{{ showAmount($order->grand_total) }}</td>
                                <td>
                                    <form action="{{ route('owner.restaurant.kitchen.complete', $order->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn--success btn-sm">@lang('Mark Served')</button>
                                    </form>
                                    <a href="{{ route('owner.restaurant.kitchen.kot', $order->id) }}@if($groupId)?group_id={{ $groupId }}@endif" class="btn btn--dark btn-sm ms-1">@lang('Print KOT')</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">@lang('No orders in kitchen')</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer py-4">
                {{ paginateLinks($orders) }}
            </div>
        </div>
    </div>
</div>

@push('script')
<script>
    (function($){
        "use strict";
        function refresh(){
            location.reload();
        }
        setInterval(refresh, 5000);
    })(jQuery);
</script>
@endpush
@push('style')
<style>
.card-body form .row .form-control{height:45px}
.card-body form .row .btn{height:45px;display:inline-flex;align-items:center}
</style>
@endpush
@endsection
