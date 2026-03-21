@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-body">
                <h5 class="mb-3">@lang('Top Selling Items')</h5>
                <div class="d-flex justify-content-end mb-2">
                    <div class="btn-group" role="group">
                        <a href="{{ request()->fullUrlWithQuery(['all_hotels' => 0]) }}" class="btn btn-sm {{ empty(request('all_hotels')) ? 'btn--primary' : 'btn--dark' }}">@lang('Active Hotel')</a>
                        <a href="{{ request()->fullUrlWithQuery(['all_hotels' => 1]) }}" class="btn btn-sm {{ request('all_hotels') ? 'btn--primary' : 'btn--dark' }}">@lang('All Hotels')</a>
                    </div>
                </div>
                <form method="GET" class="mb-3">
                    <div class="row">
                        <div class="col-md-4">
                            <input type="date" name="from" value="{{ $from }}" class="form-control" placeholder="From">
                        </div>
                        <div class="col-md-4">
                            <input type="date" name="to" value="{{ $to }}" class="form-control" placeholder="To">
                        </div>
                        <input type="hidden" name="all_hotels" value="{{ request('all_hotels') }}">
                        <div class="col-md-4">
                            <button class="btn btn--primary" type="submit">@lang('Filter')</button>
                        </div>
                    </div>
                </form>
                <div class="table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Item')</th>
                                <th>@lang('Quantity')</th>
                                <th>@lang('Revenue')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $row)
                                <tr>
                                    <td>{{ optional(\App\Models\Restaurant\RestaurantItem::find($row->item_id))->name }}</td>
                                    <td>{{ $row->qty_sum }}</td>
                                    <td>{{ $general->cur_sym }}{{ showAmount($row->total_sum) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="100%" class="text-muted text-center">@lang('No data')</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer py-4">{{ paginateLinks($items) }}</div>
</div>
</div>
</div>
@endsection
@push('style')
<style>
.card-body form .row .form-control{height:45px}
.card-body form .row .btn{height:45px;display:inline-flex;align-items:center}
</style>
@endpush
