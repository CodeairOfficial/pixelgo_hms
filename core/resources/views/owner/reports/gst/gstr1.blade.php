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
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="mb-0">{{ $pageTitle }} — {{ $period['from']->format('d M Y') }} → {{ $period['to']->format('d M Y') }}</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <button class="btn btn-sm btn--primary action-btn" data-action="print">
                            <i class="las la-print"></i> @lang('Print')
                        </button>
                        <a href="{{ route('owner.gst.report.gstr1', array_merge(request()->query(), ['format' => 'csv'])) }}" class="btn btn-sm btn--warning">
                            <i class="las la-file-csv"></i> @lang('CSV')
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table table--light style--two" id="reportTable">
                            <thead>
                            <tr>
                                <th>@lang('Date')</th>
                                <th>@lang('Invoices')</th>
                                <th class="text-end">@lang('Accom. Taxable')</th>
                                <th class="text-end">@lang('Accom. Tax')</th>
                                <th class="text-end">@lang('F&B Taxable')</th>
                                <th class="text-end">@lang('F&B Tax')</th>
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
                                        <td>{{ $r['invoice_count'] }}</td>
                                        <td class="text-end">{{ showAmount($r['accommodation_taxable']) }}</td>
                                        <td class="text-end">{{ showAmount($r['accommodation_tax']) }}</td>
                                        <td class="text-end">{{ showAmount($r['fnb_taxable']) }}</td>
                                        <td class="text-end">{{ showAmount($r['fnb_tax']) }}</td>
                                        <td class="text-end">{{ showAmount($r['cgst']) }}</td>
                                        <td class="text-end">{{ showAmount($r['sgst']) }}</td>
                                        <td class="text-end">{{ showAmount($r['igst']) }}</td>
                                        <td class="text-end">{{ showAmount($r['gross_total']) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">@lang('No data found for the selected period')</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if(!empty($rows))
                                <tfoot>
                                    <tr class="fw-bold">
                                        <td>@lang('TOTAL')</td>
                                        <td>{{ $totals['invoice_count'] }}</td>
                                        <td class="text-end">{{ showAmount($totals['accommodation_taxable']) }}</td>
                                        <td class="text-end">{{ showAmount($totals['accommodation_tax']) }}</td>
                                        <td class="text-end">{{ showAmount($totals['fnb_taxable']) }}</td>
                                        <td class="text-end">{{ showAmount($totals['fnb_tax']) }}</td>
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
                <div class="card-footer">
                    <small class="text-muted">
                        <strong>@lang('Note'):</strong>
                        @lang('Customer GSTIN is not stored per booking — all rows are aggregated as B2C. HSN 996311 (accommodation) and 996331 (food & beverage) are assumed. Intra-state supply is assumed, so CGST/SGST are split 50/50 from total tax and IGST is reported as zero. Review with your accountant before filing.')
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
