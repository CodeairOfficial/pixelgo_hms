@extends('reseller.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10 ">
                <div class="card-body p-0">
                    <div class="table-responsive--md  table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                            <tr>
                                <th>@lang('Date')</th>
                                <th>@lang('Trx')</th>
                                <th class="text-end">@lang('Taxable Amt')</th>
                                <th class="text-end">@lang('GST (18%)')</th>
                                <th class="text-end">@lang('Net Credited')</th>
                                <th class="text-end">@lang('Post Balance')</th>
                                <th>@lang('Detail')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($commissions as $trx)
                                <tr>
                                    <td>
                                        {{ showDateTime($trx->created_at) }}<br>{{ diffForHumans($trx->created_at) }}
                                    </td>
                                    <td>
                                        <strong>{{ $trx->trx }}</strong>
                                    </td>
                                    <td class="text-end">
                                        {{ gs('cur_sym') }}{{ showAmount($trx->amount) }}
                                    </td>
                                    <td class="text-end">
                                        <span class="text--warning">
                                            + {{ gs('cur_sym') }}{{ showAmount($trx->gst_amount ?? 0) }}
                                        </span>
                                        @if(($trx->gst_amount ?? 0) > 0)
                                            <br>
                                            <small class="text-muted">
                                                @if(($trx->igst_amount ?? 0) > 0)
                                                    IGST: {{ gs('cur_sym') }}{{ showAmount($trx->igst_amount) }}
                                                @else
                                                    CGST: {{ gs('cur_sym') }}{{ showAmount($trx->cgst_amount) }} | SGST: {{ gs('cur_sym') }}{{ showAmount($trx->sgst_amount) }}
                                                @endif
                                            </small>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <span class="fw-bold @if($trx->trx_type == '+') text--success @else text--danger @endif">
                                            {{ $trx->trx_type }} {{ gs('cur_sym') }}{{ showAmount($trx->amount + ($trx->gst_amount ?? 0)) }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        {{ gs('cur_sym') }}{{ showAmount($trx->post_balance) }}
                                    </td>
                                    <td>{{ __($trx->details) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage ?? 'No commissions found') }}</td>
                                </tr>
                            @endforelse

                            </tbody>
                        </table><!-- table end -->
                    </div>
                </div>
                @if ($commissions->hasPages())
                <div class="card-footer py-4">
                    {{ paginateLinks($commissions) }}
                </div>
                @endif
            </div><!-- card end -->
        </div>
    </div>
@endsection
