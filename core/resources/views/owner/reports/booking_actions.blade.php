@extends('owner.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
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
                    <div class="table-responsive--sm table-responsive">
                        <table class="table--light style--two table" id="reportTable">
                            <thead>
                                <tr>
                                    <th>@lang('Booking No.')</th>
                                    <th>@lang('Details')</th>
                                    <th>@lang('Action By')</th>
                                    <th>@lang('Date')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bookingLog as $log)
                                    <tr>
                                        <td>
                                            <a href="{{ can('owner.booking.all') ? route('owner.booking.all', ['search' => @$log->booking->booking_number]) : 'javascript:void(0)' }}">#{{ @$log->booking->booking_number }}</a>
                                        </td>

                                        <td>
                                            @if ($log->details)
                                                {{ __($log->details) }}
                                            @else
                                                {{ __(keyToTitle($log->remark)) }}
                                            @endif
                                        </td>

                                        <td>
                                            {{ __(@$log->actionBy->fullname) }}
                                        </td>
                                        <td>
                                            {{ showDateTime($log->created_at) }} <br>
                                            {{ diffForHumans($log->created_at) }}
                                        </td>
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
                @if ($bookingLog->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($bookingLog) }}
                    </div>
                @endif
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

@push('breadcrumb-plugins')
    <form action="" class="form-search" method="GET">
        <select class="form-control" name="remark">
            <option value="">@lang('All')</option>
            @foreach ($remarks as $remark)
                <option value="{{ $remark->remark }}">{{ __(keyToTitle($remark->remark)) }}</option>
            @endforeach
        </select>
    </form>

    <x-search-form placeholder="Search Booking No." />
@endpush

@push('script')
    <script>
        "use strict";

        $('[name=remark]').on('change', function() {
            $('.form-search').submit();
        })

        @if (request()->remark)
            let remark = @json(request()->remark);
            $(`[name=remark] option[value="${remark}"]`).prop('selected', true);
        @endif
    </script>
@endpush
