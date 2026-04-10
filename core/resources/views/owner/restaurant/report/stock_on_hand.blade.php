@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-header d-flex justify-content-end align-items-center flex-wrap gap-2">
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-sm btn--primary action-btn" data-action="print">
                        <i class="las la-print"></i> @lang('Print')
                    </button>
                    <button class="btn btn-sm btn--info action-btn" data-action="pdf">
                        <i class="las la-file-pdf"></i> @lang('PDF')
                    </button>
                    <button class="btn btn-sm btn--success action-btn" data-action="excel">
                        <i class="las la-file-excel"></i> @lang('Excel')
                    </button>
                    <button class="btn btn-sm btn--warning action-btn" data-action="csv">
                        <i class="las la-file-csv"></i> @lang('CSV')
                    </button>
                    <button class="btn btn-sm btn--dark action-btn" data-action="email">
                        <i class="las la-envelope"></i> @lang('Email')
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="d-flex justify-content-end mb-2 p-3">  
                    <div class="btn-group" role="group">
                        <a href="{{ request()->fullUrlWithQuery(['all_hotels' => 0]) }}" class="btn btn-sm {{ empty(request('all_hotels')) ? 'btn--primary' : 'btn--dark' }}">@lang('Active Hotel')</a>  
                        <a href="{{ request()->fullUrlWithQuery(['all_hotels' => 1]) }}" class="btn btn-sm {{ request('all_hotels') ? 'btn--primary' : 'btn--dark' }}">@lang('All Hotels')</a>
                    </div>
                </div>
                <div class="table-responsive--sm table-responsive">
                    <table class="table table--light style--two" id="reportTable">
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

@push('style')
<style>
    @media (max-width: 767px) {
        .card-header .d-flex {
            width: 100%;
            justify-content: center;
        }
        .action-btn {
            flex: 1 1 calc(33.333% - 0.5rem);
            margin-bottom: 0.25rem;
        }
    }
</style>
@endpush

@push('script')
<script>
    (function($) {
        "use strict";
        
        $('.action-btn').on('click', function() {
            var action = $(this).data('action');
            if (action === 'print') {
                window.print();
            } else {
                notify('info', action.toUpperCase() + ' export feature will be available once data is populated.');
            }
        });
    })(jQuery);
</script>
@endpush
