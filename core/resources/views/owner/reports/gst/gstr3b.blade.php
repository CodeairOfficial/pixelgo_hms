@extends('owner.layouts.app')
@section('panel')
    <div class="row mb-3">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body">
                    <form method="GET" class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label">@lang('From')</label>
                            <input type="date" name="from" value="{{ request('from', $period['from']->format('Y-m-d')) }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">@lang('To')</label>
                            <input type="date" name="to" value="{{ request('to', $period['to']->format('Y-m-d')) }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn--primary w-100"><i class="las la-filter"></i> @lang('Apply')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <div class="card b-radius--10">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="mb-0">{{ $pageTitle }}</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <button class="btn btn-sm btn--primary action-btn" data-action="print">
                            <i class="las la-print"></i> @lang('Print')
                        </button>
                        <a href="{{ route('owner.gst.report.gstr3b', array_merge(request()->query(), ['format' => 'csv'])) }}" class="btn btn-sm btn--warning">
                            <i class="las la-file-csv"></i> @lang('CSV')
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                            <tr>
                                <th>@lang('Date')</th>
                                <th class="text-end">@lang('Taxable Value')</th>
                                <th class="text-end">@lang('CGST')</th>
                                <th class="text-end">@lang('SGST')</th>
                                <th class="text-end">@lang('IGST')</th>
                                <th class="text-end">@lang('Gross Total')</th>
                            </tr>
                            </thead>
                            <tbody>
                                @forelse($rows as $r)
                                    <tr>
                                        <td>{{ $r['period'] }}</td>
                                        <td class="text-end">{{ showAmount($r['taxable_total']) }}</td>
                                        <td class="text-end">{{ showAmount($r['cgst']) }}</td>
                                        <td class="text-end">{{ showAmount($r['sgst']) }}</td>
                                        <td class="text-end">{{ showAmount($r['igst']) }}</td>
                                        <td class="text-end">{{ showAmount($r['gross_total']) }}</td>
                                    </tr>
                                @empty
                                    <tr><td class="text-muted text-center" colspan="100%">@lang('No data found')</td></tr>
                                @endforelse
                            </tbody>
                            @if(!empty($rows))
                                <tfoot>
                                    <tr class="fw-bold">
                                        <td>@lang('TOTAL')</td>
                                        <td class="text-end">{{ showAmount($totals['taxable_total']) }}</td>
                                        <td class="text-end">{{ showAmount($totals['cgst']) }}</td>
                                        <td class="text-end">{{ showAmount($totals['sgst']) }}</td>
                                        <td class="text-end">{{ showAmount($totals['igst']) }}</td>
                                        <td class="text-end">{{ showAmount($totals['gross_total']) }}</td>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card b-radius--10">
                <div class="card-header"><h5 class="mb-0">@lang('GSTR-3B Summary')</h5></div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tbody>
                            <tr>
                                <td>@lang('3.1(a) Outward taxable supplies')</td>
                                <td class="text-end fw-bold">{{ showAmount($summary['outward_taxable_supplies']) }}</td>
                            </tr>
                            <tr>
                                <td>@lang('3.1 Outward supplies (incl. tax)')</td>
                                <td class="text-end fw-bold">{{ showAmount($summary['outward_supplies_total']) }}</td>
                            </tr>
                            <tr><td colspan="2"><hr class="my-1"></td></tr>
                            <tr>
                                <td>@lang('Integrated tax (IGST)')</td>
                                <td class="text-end">{{ showAmount($summary['integrated_tax']) }}</td>
                            </tr>
                            <tr>
                                <td>@lang('Central tax (CGST)')</td>
                                <td class="text-end">{{ showAmount($summary['central_tax']) }}</td>
                            </tr>
                            <tr>
                                <td>@lang('State tax (SGST)')</td>
                                <td class="text-end">{{ showAmount($summary['state_tax']) }}</td>
                            </tr>
                            <tr><td colspan="2"><hr class="my-1"></td></tr>
                            <tr class="fw-bold">
                                <td>@lang('6.1 Tax payable')</td>
                                <td class="text-end">{{ showAmount($summary['tax_payable']) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <small class="text-muted">
                        @lang('This summary is aggregated in real-time from bookings, resort packages, event bookings, restaurant POS, and bar POS transactions. Outward supplies include CGST, SGST, IGST, and state Excise VAT calculated based on Place of Supply. ITC and reverse charge details must be filed manually.')
                    </small>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
<script>
    (function($) {
        "use strict";
        $('.action-btn').on('click', function() {
            if ($(this).data('action') === 'print') window.print();
        });
    })(jQuery);
</script>
@endpush
