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
                                    <th>@lang('User')</th>
                                    <th>@lang('Amount')</th>
                                    <th>@lang('Payment Via')</th>
                                    <th>@lang('Issued By')</th>
                                    <th>@lang('Date')</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($paymentLog as $log)
                                    <tr>
                                        <td>#{{ @$log->booking->booking_number }}</td>

                                        <td>
                                            @if (@$log->booking->user_id)
                                                {{ __($log->booking->user->fullname) }} <br>
                                                <span class="small">{{ $log->booking->user->email }}</span>
                                            @else
                                                {{ __(@$log->booking->guest->name) }}
                                                <br>
                                                <span class="small">{{ @$log->booking->guest->email }}</span>
                                            @endif
                                        </td>

                                        <td>
                                            {{ showAmount($log->amount) }}
                                        </td>
                                        <td>
                                            <span>{{ __($log->payment_system) }}</span>
                                        </td>

                                        <td>
                                            @if ($log->action_by)
                                                {{ __($log->actionBy->fullname) }}
                                            @else
                                                <span class="text--cyan">@lang('Direct Payment')</span>
                                            @endif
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
                        </table><!-- table end -->
                    </div>
                </div>
                @if ($paymentLog->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($paymentLog) }}
                    </div>
                @endif
            </div><!-- card end -->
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
    <x-search-form placeholder="User/Booking No." />
@endpush
