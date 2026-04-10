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
            <div class="card-body">
                <div class="d-flex justify-content-end mb-2">      
                    <div class="btn-group" role="group">
                        <a href="{{ request()->fullUrlWithQuery(['all_hotels' => 0]) }}" class="btn btn-sm {{ empty(request('all_hotels')) ? 'btn--primary' : 'btn--dark' }}">@lang('Active Hotel')</a>  
                        <a href="{{ request()->fullUrlWithQuery(['all_hotels' => 1]) }}" class="btn btn-sm {{ request('all_hotels') ? 'btn--primary' : 'btn--dark' }}">@lang('All Hotels')</a>
                    </div>
                </div>
                <form method="GET" class="mb-3">
                    <div class="row g-2">
                        <div class="col-md-3">
                            <label class="form-label">@lang('From')</label>
                            <input type="date" name="from" class="form-control" value="{{ request('from') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">@lang('To')</label>
                            <input type="date" name="to" class="form-control" value="{{ request('to') }}">
                        </div>
                        <input type="hidden" name="all_hotels" value="{{ request('all_hotels') }}">
                        <div class="col-md-6 align-self-end">      
                            <button class="btn btn--primary">@lang('Apply')</button>
                        </div>
                    </div>
                </form>
                <div class="table-responsive">
                    <table class="table table--light style--two" id="reportTable">
                        <thead>
                            <tr>
                                <th>@lang('Type')</th>
                                <th>@lang('Entries')</th>
                                <th>@lang('Quantity')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($summary as $row)
                            <tr>
                                <td>{{ ucfirst($row->type) }}</td>
                                <td>{{ $row->entries }}</td>
                                <td>{{ $row->qty_sum }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">@lang('No data')</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
</div>
</div>
</div>
@endsection
@push('style')
<style>
.card-body form .row .form-control{height:45px}
.card-body form .row .btn{height:45px;display:inline-flex;align-items:center}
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
