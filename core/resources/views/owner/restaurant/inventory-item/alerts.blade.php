@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-body p-0">
                <div class="table-responsive--sm table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Name')</th>
                                <th>@lang('Unit')</th>
                                <th>@lang('Quantity')</th>
                                <th>@lang('Min Alert')</th>
                                <th>@lang('Status')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $item)
                            <tr>
                                <td data-label="@lang('Name')">{{ $item->name }}</td>
                                <td data-label="@lang('Unit')">{{ $item->unit }}</td>
                                <td data-label="@lang('Quantity')">{{ $item->current_qty }}</td>
                                <td data-label="@lang('Min Alert')">{{ $item->min_stock_alert ?? '—' }}</td>
                                <td data-label="@lang('Status')"><span class="badge badge--danger">@lang('Low')</span></td>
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
            <div class="card-footer py-4">
                {{ paginateLinks($items) }}
            </div>
        </div>
    </div>
</div>
@endsection

