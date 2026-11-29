@extends('owner.layouts.app')

@section('panel')
@php
    $activeMode = activeBusinessMode();
    $modeLabels = [
        'hotel' => ['singular' => 'Hotel', 'plural' => 'Hotels'],
        'restaurant' => ['singular' => 'Restaurant', 'plural' => 'Restaurants'],
        'bar' => ['singular' => 'Bar', 'plural' => 'Bars'],
        'banquet' => ['singular' => 'Banquet', 'plural' => 'Banquets'],
        'resort' => ['singular' => 'Resort', 'plural' => 'Resorts'],
    ];
    $currentLabel = $modeLabels[$activeMode] ?? ['singular' => 'Hotel', 'plural' => 'Hotels'];
@endphp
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
                            <div class="d-flex justify-content-end mb-3 gap-2">
                <a href="{{ request()->fullUrlWithQuery(['all_hotels' => 0]) }}" style="padding: 6px 16px; border-radius: 20px; font-weight: 500; font-size: 0.85rem; text-decoration: none; border: 1.5px solid var(--base-color); {{ empty(request('all_hotels')) ? 'background-color: var(--base-color); color: #ffffff;' : 'background-color: #ffffff; color: var(--base-color);' }}">
                    Active <span class="d-none d-sm-inline" style="color: inherit !important;">{{ $currentLabel['singular'] }}</span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['all_hotels' => 1]) }}" style="padding: 6px 16px; border-radius: 20px; font-weight: 500; font-size: 0.85rem; text-decoration: none; border: 1.5px solid var(--base-color); {{ !empty(request('all_hotels')) ? 'background-color: var(--base-color); color: #ffffff;' : 'background-color: #ffffff; color: var(--base-color);' }}">
                    All <span class="d-none d-sm-inline" style="color: inherit !important;">{{ $currentLabel['plural'] }}</span>
                </a>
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
