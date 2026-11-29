{{--
    Owner master group combined tax invoice
    (MasterGroupInvoiceController::generateMasterInvoice).

    Variables: $pageTitle, $guest (name, email, mobile, address),
    $lineItems (outlet, description, hsn, amount, tax_rate, tax_type),
    $grossSubtotal, $totalTax, $gstSplits / $restGstSplits
    (cgst, sgst, igst, total_tax), $barVatAmount, $totalWaivedOff,
    $totalAdvancePaid, $grandTotal, $netPayableBalance.
    Same owner panel layout as other owner reports.
--}}
@extends('owner.layouts.app')

@section('panel')
<div class="row mb-3 align-items-center">
    <div class="col-md-8">
        <h5 class="mb-0 font-weight-bold text-dark">{{ $pageTitle }}</h5>
        <p class="text-muted mb-0">@lang('Combined invoice across Hotel, Restaurant, Bar, Banquet & Resort')</p>
    </div>
    <div class="col-md-4 text-md-end">
        <button type="button" class="btn btn-sm btn--primary" onclick="window.print()">
            <i class="las la-print"></i> @lang('Print')
        </button>
    </div>
</div>

<div class="row gy-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="fw-bold">@lang('Billed To')</h6>
                        <p class="mb-1"><strong>{{ $guest->name }}</strong></p>
                        @if($guest->email)<p class="mb-1">{{ $guest->email }}</p>@endif
                        @if($guest->mobile)<p class="mb-1">{{ $guest->mobile }}</p>@endif
                        @if($guest->address)<p class="mb-0">{{ $guest->address }}</p>@endif
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h6 class="fw-bold">{{ gs()->site_name }}</h6>
                        <p class="mb-0 text-muted">@lang('Master Group Invoice')</p>
                        <p class="mb-0 text-muted">{{ now()->format('M d, Y') }}</p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Outlet')</th>
                                <th>@lang('Description')</th>
                                <th>@lang('HSN')</th>
                                <th>@lang('Tax')</th>
                                <th class="text-end">@lang('Amount')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lineItems as $item)
                                <tr>
                                    <td><span class="fw-bold">{{ $item['outlet'] }}</span></td>
                                    <td>{{ $item['description'] }}</td>
                                    <td>{{ $item['hsn'] }}</td>
                                    <td>{{ $item['tax_type'] }} {{ $item['tax_rate'] }}%</td>
                                    <td class="text-end">{{ showAmount($item['amount']) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">@lang('No charges found for this guest')</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="row justify-content-end mt-3">
                    <div class="col-md-5">
                        <table class="table table-sm">
                            <tr>
                                <td>@lang('Gross Subtotal')</td>
                                <td class="text-end">{{ showAmount($grossSubtotal) }}</td>
                            </tr>
                            <tr>
                                <td>@lang('CGST (18% GST)')</td>
                                <td class="text-end">{{ showAmount($gstSplits['cgst'] ?? 0) }}</td>
                            </tr>
                            <tr>
                                <td>@lang('SGST (18% GST)')</td>
                                <td class="text-end">{{ showAmount($gstSplits['sgst'] ?? 0) }}</td>
                            </tr>
                            <tr>
                                <td>@lang('CGST (5% Restaurant GST)')</td>
                                <td class="text-end">{{ showAmount($restGstSplits['cgst'] ?? 0) }}</td>
                            </tr>
                            <tr>
                                <td>@lang('SGST (5% Restaurant GST)')</td>
                                <td class="text-end">{{ showAmount($restGstSplits['sgst'] ?? 0) }}</td>
                            </tr>
                            <tr>
                                <td>@lang('Bar VAT (20%)')</td>
                                <td class="text-end">{{ showAmount($barVatAmount) }}</td>
                            </tr>
                            <tr>
                                <td>@lang('Total Tax')</td>
                                <td class="text-end">{{ showAmount($totalTax) }}</td>
                            </tr>
                            @if($totalWaivedOff > 0)
                            <tr>
                                <td>@lang('Waived Off')</td>
                                <td class="text-end text-danger">- {{ showAmount($totalWaivedOff) }}</td>
                            </tr>
                            @endif
                            <tr class="fw-bold">
                                <td>@lang('Grand Total')</td>
                                <td class="text-end">{{ showAmount($grandTotal) }}</td>
                            </tr>
                            <tr>
                                <td>@lang('Advance Paid')</td>
                                <td class="text-end">{{ showAmount($totalAdvancePaid) }}</td>
                            </tr>
                            <tr class="fw-bold">
                                <td>@lang('Net Payable Balance')</td>
                                <td class="text-end">{{ showAmount($netPayableBalance) }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
