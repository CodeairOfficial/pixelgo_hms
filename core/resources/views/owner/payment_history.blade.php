@extends('owner.layouts.app')
@section('panel')
    <div class="row mb-3 align-items-center">
        <div class="col-md-6">
            <h5 class="mb-0 font-weight-bold text-dark">@lang('Subscription Invoices & Payment Logs')</h5>
        </div>
        <div class="col-md-6 text-md-end text-start mt-2 mt-md-0">
            <a href="{{ route('owner.subscriptions.index') }}" class="btn btn-sm btn--primary d-inline-flex align-items-center gap-1 shadow-sm px-3 py-2 b-radius--5">
                <i class="las la-arrow-left fs-5"></i> @lang('Back to Subscriptions & OS Calculator')
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>@lang('Gateway | Transaction')</th>
                                    <th>@lang('Initiated At')</th>
                                    <th>@lang('Pay For')</th>
                                    <th>@lang('Amount')</th>
                                    <th>@lang('Conversion')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Details')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($deposits as $deposit)
                                    <tr>
                                        <td>
                                            <span class="fw-bold"> <span class="text-primary">{{ __($deposit->gateway?->name) }}</span> </span>
                                            <br>
                                            <small> {{ $deposit->trx }} </small>
                                        </td>

                                        <td>
                                            {{ showDateTime($deposit->created_at) }}
                                        </td>
                                        <td>
                                            @php
                                                $details = $deposit->detail;
                                                $planId = $details->plan_id ?? null;
                                                $planName = null;
                                                if($planId){
                                                    $plan = \App\Models\Plan::find($planId);
                                                    $planName = $plan ? $plan->name : null;
                                                }
                                            @endphp
                                            
                                            @if($planName)
                                                <span class="fw-bold text-primary">{{ $planName }}</span>
                                            @else
                                                <span class="fw-bold">{{ $deposit->pay_for_month }} {{ Str::plural('month', $deposit->pay_for_month) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ showAmount($deposit->amount) }} + <span class="text-danger" data-bs-toggle="tooltip" title="@lang('Charge')">{{ showAmount($deposit->charge) }} </span>
                                            <br>
                                            <strong data-bs-toggle="tooltip" title="@lang('Amount with charge')">
                                                {{ showAmount($deposit->amount + $deposit->charge) }}
                                            </strong>
                                        </td>
                                        <td>
                                            1 {{ __(gs()->cur_text) }} = {{ showAmount($deposit->rate, currencyFormat:false) }} {{ __($deposit->method_currency) }}
                                            <br>
                                            <strong>{{ showAmount($deposit->final_amount, currencyFormat:false) }} {{ __($deposit->method_currency) }}</strong>
                                        </td>
                                        <td>
                                            @php echo $deposit->statusBadge @endphp
                                        </td>
                                        @php
                                            $details = $deposit->detail != null ? json_encode($deposit->detail) : null;
                                        @endphp

                                        <td>
                                            <button @if ($deposit->method_code >= 1000) data-info="{{ $details }}" @endif @if ($deposit->status == Status::PAYMENT_REJECT) data-admin_feedback="{{ $deposit->admin_feedback }}" @endif class="btn btn-sm btn-outline--primary @if ($deposit->method_code >= 1000) detailBtn @else disabled @endif" title="@lang('Detail')"
                                                type="button"><i class="la la-desktop"></i>@lang('Detail')</button>
                                        </td>
                                        <td>
                                            <a href="{{ route('owner.payment.print', $deposit->id) }}" class="btn btn-sm btn-outline--info" target="_blank" title="@lang('Print Receipt')">
                                                <i class="las la-print"></i> @lang('Print')
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($deposits->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($deposits) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- APPROVE MODAL --}}
    <div class="modal fade" id="detailModal" role="dialog" tabindex="-1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Details')</h5>
                    <span aria-label="Close" class="close" data-bs-dismiss="modal" type="button">
                        <i class="las la-times"></i>
                    </span>
                </div>
                <div class="modal-body">
                    <ul class="list-group list-group-flush userData mb-2 p-0">
                    </ul>
                    <div class="feedback"></div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn--dark btn-sm" data-bs-dismiss="modal" type="button">@lang('Close')</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <x-search-form dateSearch="yes" />
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";
            $('.detailBtn').on('click', function() {
                var modal = $('#detailModal');

                var userData = $(this).data('info');
                var html = '';
                if (userData) {
                    userData.forEach(element => {
                        if (element.type != 'file') {
                            html += `
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>${element.name}</span>
                                <span">${element.value}</span>
                            </li>`;
                        }
                    });
                }

                modal.find('.userData').html(html);

                if ($(this).data('admin_feedback') != undefined) {
                    var ownerFeedback = `
                        <div class="my-3">
                            <strong>@lang('Admin Feedback')</strong>
                            <p>${$(this).data('admin_feedback')}</p>
                        </div>
                    `;
                } else {
                    var ownerFeedback = '';
                }

                modal.find('.feedback').html(ownerFeedback);


                modal.modal('show');
            });
        })(jQuery);
    </script>
@endpush
