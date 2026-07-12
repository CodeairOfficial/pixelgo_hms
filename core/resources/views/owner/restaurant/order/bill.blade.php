@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">@lang('Invoice')</h5>
                        <small>@lang('Order #'){{ $order->id }}</small>
                    </div>
                    <div>
                        @if(empty($forPdf))
                            <button class="btn btn--primary" onclick="window.print()">@lang('Print')</button>
                        @endif
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <div>
                            @if(isset($moduleSetting) && $moduleSetting->business_name)
                                <strong>{{ $moduleSetting->business_name }}</strong>
                            @else
                                <strong>{{ $hotel?->hotel_name ?? 'Restaurant' }}</strong>
                            @endif
                        </div>
                        @if(isset($moduleSetting) && $moduleSetting->address)
                            <div>{{ $moduleSetting->address }}</div>
                        @endif
                        @if(isset($moduleSetting) && $moduleSetting->phone)
                            <div>@lang('Phone'): {{ $moduleSetting->phone }}</div>
                        @endif
                        @if(isset($moduleSetting) && $moduleSetting->gst_number)
                            <div>@lang('GST No'): {{ $moduleSetting->gst_number }}</div>
                        @endif
                        
                        <div class="mt-2">@lang('Table'): {{ optional($order->table)->name ?: 'N/A' }}</div>
                        <div>@lang('Customer'): {{ $order->guest_name_snapshot ?: 'N/A' }}</div>
                        @if(!empty($order->customer_gstin))
                            <div>@lang('Customer GSTIN'): {{ $order->customer_gstin }}</div>
                        @endif
                        @if(!empty($order->place_of_supply))
                            <div>@lang('Place of Supply'): {{ \App\Lib\TaxHelper::getStateList()[$order->place_of_supply] ?? $order->place_of_supply }}</div>
                        @endif
                        @if(!empty($order->hsn_code))
                            <div>@lang('HSN/SAC'): {{ $order->hsn_code }}</div>
                        @endif
                    </div>
                    <div class="col-md-6 text-end">
                        <div>@lang('Created'): {{ showDateTime($order->created_at) }}</div>
                        <div>@lang('Status'): {{ ucfirst(str_replace('_',' ', $order->status)) }}</div>
                    </div>
                </div>
                <h6 class="mt-4">@lang('Items')</h6>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>@lang('Item')</th>
                                <th>@lang('Qty')</th>
                                <th>@lang('Price')</th>
                                <th>@lang('Total')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $line)
                                <tr>
                                    <td>
                                        {{ optional($line->item)->name }}
                                        @if($line->variant)
                                            <br><small class="text-muted">({{ $line->variant->name }})</small>
                                        @endif
                                    </td>
                                    <td>{{ $line->qty }}</td>
                                    <td>{{ $general->cur_sym }}{{ showAmount($line->price) }}</td>
                                    <td>{{ $general->cur_sym }}{{ showAmount($line->total) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <h6>@lang('Payments')</h6>
                        <ul class="list-unstyled">
                            @forelse($order->payments as $p)
                                <li>{{ strtoupper($p->method) }} — {{ $general->cur_sym }}{{ showAmount($p->amount) }} @if($p->reference) ({{ $p->reference }}) @endif</li>
                            @empty
                                <li class="text-muted">@lang('No payments yet')</li>
                            @endforelse
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <div class="text-end">
                             <div>@lang('Subtotal'): {{ $general->cur_sym }}{{ showAmount($order->subtotal) }}</div>
                             @php
                                 $cgst = (float) ($order->cgst_amount ?? 0);
                                 $sgst = (float) ($order->sgst_amount ?? 0);
                                 $igst = (float) ($order->igst_amount ?? 0);
                                 $tax = (float) ($order->tax_total ?? $order->tax ?? 0);
                             @endphp
                             @if($cgst > 0)
                                 <div>CGST ({{ ($order->tax_percent ?? 5.0) / 2 }}%): {{ $general->cur_sym }}{{ showAmount($cgst) }}</div>
                             @endif
                             @if($sgst > 0)
                                 <div>SGST ({{ ($order->tax_percent ?? 5.0) / 2 }}%): {{ $general->cur_sym }}{{ showAmount($sgst) }}</div>
                             @endif
                             @if($igst > 0)
                                 <div>IGST ({{ $order->tax_percent ?? 5.0 }}%): {{ $general->cur_sym }}{{ showAmount($igst) }}</div>
                             @endif
                             @if($cgst <= 0 && $sgst <= 0 && $igst <= 0 && $tax > 0)
                                 <div>@lang('Tax'): {{ $general->cur_sym }}{{ showAmount($tax) }}</div>
                             @endif
                             <div>@lang('Discount'): {{ $general->cur_sym }}{{ showAmount($order->discount_total) }}</div>
                            <div>@lang('Tip'): {{ $general->cur_sym }}{{ showAmount($order->tip_amount) }}</div>
                            <div>@lang('Service Charge'): {{ $general->cur_sym }}{{ showAmount($order->service_charge_amount) }}</div>
                            <hr>
                            <div class="fw-bold">@lang('Grand Total'): {{ $general->cur_sym }}{{ showAmount($order->grand_total) }}</div>
                            <div>@lang('Paid'): {{ $general->cur_sym }}{{ showAmount($order->paid_amount) }}</div>
                            <div class="text--danger">@lang('Due'): {{ $general->cur_sym }}{{ showAmount(max(0, $order->grand_total - $order->paid_amount)) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
