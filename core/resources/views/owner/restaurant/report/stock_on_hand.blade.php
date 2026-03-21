@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-body p-0">
                <div class="d-flex justify-content-end mb-2 p-3">
                    <div class="btn-group" role="group">
                        <a href="{{ request()->fullUrlWithQuery(['all_hotels' => 0]) }}" class="btn btn-sm {{ empty(request('all_hotels')) ? 'btn--primary' : 'btn--dark' }}">@lang('Active Hotel')</a>
                        <a href="{{ request()->fullUrlWithQuery(['all_hotels' => 1]) }}" class="btn btn-sm {{ request('all_hotels') ? 'btn--primary' : 'btn--dark' }}">@lang('All Hotels')</a>
                    </div>
                </div>
                <div class="table-responsive--sm table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Item')</th>
                                <th>@lang('Unit')</th>
                                <th>@lang('Current Qty')</th>
                                <th>@lang('Min Alert')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $it)
                            <tr>
                                <td>{{ $it->name }}</td>
                                <td>{{ $it->unit }}</td>
                                <td>{{ $it->current_qty }}</td>
                                <td>{{ $it->min_stock_alert ?? '—' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">@lang('No items')</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer py-4">
                <a class="btn btn--primary" href="{{ request()->fullUrlWithQuery(['export'=>'csv']) }}">@lang('Export CSV')</a>
                {{ paginateLinks($items) }}
            </div>
        </div>
    </div>
</div>
@endsection
