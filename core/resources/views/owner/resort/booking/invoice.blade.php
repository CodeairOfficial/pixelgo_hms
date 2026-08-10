@extends('owner.layouts.app')
@section('panel')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card b-radius--10" id="invoiceArea">
                <div class="card-body p-4">
                    {{-- Header --}}
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h4>@lang('INVOICE')</h4>
                            @if($booking->gst_invoice_number)
                                <p class="text-muted mb-0"><strong>Invoice ID:</strong> {{ $booking->gst_invoice_number }}</p>
                                <p class="text-muted mb-0"><strong>Booking ID:</strong> {{ $booking->booking_number }}</p>
                            @else
                                <p class="text-muted mb-0">#{{ $booking->booking_number }}</p>
                            @endif
                            <p class="text-muted mb-0">{{ showDateTime($booking->created_at, 'd M, Y') }}</p>
                        </div>
                        <div class="text-end">
                            @if($resortSetting)
                                <h5>{{ $resortSetting->resort_name }}</h5>
                                @if($resortSetting->gstin)
                                    <p class="text-muted mb-0">@lang('GSTIN'): {{ $resortSetting->gstin }}</p>
                                @endif
                                @if($resortSetting->contact_phone)
                                    <p class="text-muted mb-0">{{ $resortSetting->contact_phone }}</p>
                                @endif
                                @if($resortSetting->address)
                                    <p class="text-muted mb-0">{{ $resortSetting->address }}</p>
                                @endif
                            @else
                                <h5>{{ optional($booking->hotel)->name ?? gs('site_name') }}</h5>
                            @endif
                        </div>
                    </div>

                    <hr>

                    {{-- Guest & Booking Details --}}
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>@lang('Guest Details')</h6>
                            <p class="mb-0"><strong>{{ $booking->guest_display_name }}</strong></p>
                            @if($booking->guest_display_phone)
                                <p class="mb-0">{{ $booking->guest_display_phone }}</p>
                            @endif
                            @if($booking->guest_display_email)
                                <p class="mb-0">{{ $booking->guest_display_email }}</p>
                            @endif
                            @if($booking->customer_gstin)
                                <p class="mb-0"><strong>GSTIN:</strong> {{ $booking->customer_gstin }}</p>
                            @endif
                            @if($booking->place_of_supply)
                                <p class="mb-0"><strong>Place of Supply:</strong> {{ \App\Lib\TaxHelper::getStateList()[$booking->place_of_supply] ?? $booking->place_of_supply }}</p>
                            @endif
                        </div>
                        <div class="col-md-6 text-end">
                            <h6>@lang('Booking Details')</h6>
                            <p class="mb-0">@lang('Package'): {{ optional($booking->package)->name }}</p>
                            <p class="mb-0">@lang('Date'): {{ showDateTime($booking->date, 'd M, Y') }}
                                @if($booking->checkout_date)
                                    → {{ showDateTime($booking->checkout_date, 'd M, Y') }}
                                @endif
                            </p>
                            <p class="mb-0">@lang('Guests'): {{ $booking->total_adults }} @lang('Adults'), {{ $booking->total_kids ?? 0 }} @lang('Kids')</p>
                        </div>
                    </div>

                    {{-- Line Items --}}
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>@lang('Item')</th>
                                <th class="text-center">@lang('Qty')</th>
                                <th class="text-end">@lang('Rate')</th>
                                <th class="text-end">@lang('Amount')</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ optional($booking->package)->name }} ({{ optional($booking->package)->type_label }})</td>
                                <td class="text-center">{{ $booking->total_adults }}</td>
                                <td class="text-end">{{ showAmount(optional($booking->package)->price ?? 0) }}</td>
                                <td class="text-end">{{ showAmount((optional($booking->package)->price ?? 0) * $booking->total_adults) }}</td>
                            </tr>
                            @foreach($booking->bookingActivities as $ba)
                                <tr>
                                    <td>{{ optional($ba->activity)->name ?? 'Activity' }}</td>
                                    <td class="text-center">{{ $ba->qty }}</td>
                                    <td class="text-end">{{ showAmount($ba->unit_price) }}</td>
                                    <td class="text-end">{{ showAmount($ba->total_price) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            @php
                                $cgst = (float) ($booking->cgst_amount ?? 0);
                                $sgst = (float) ($booking->sgst_amount ?? 0);
                                $igst = (float) ($booking->igst_amount ?? 0);
                                $tax = (float) ($booking->tax_amount ?? 0);
                                $subtotal = $booking->total_amount - $tax;
                            @endphp
                            <tr>
                                <td colspan="3" class="text-end">@lang('Subtotal')</td>
                                <td class="text-end">{{ showAmount($subtotal) }}</td>
                            </tr>
                            @if($cgst > 0)
                                <tr>
                                    <td colspan="3" class="text-end">CGST ({{ ($resortSetting->tax_percentage ?? 0) / 2 }}%)</td>
                                    <td class="text-end">{{ showAmount($cgst) }}</td>
                                </tr>
                            @endif
                            @if($sgst > 0)
                                <tr>
                                    <td colspan="3" class="text-end">SGST ({{ ($resortSetting->tax_percentage ?? 0) / 2 }}%)</td>
                                    <td class="text-end">{{ showAmount($sgst) }}</td>
                                </tr>
                            @endif
                            @if($igst > 0)
                                <tr>
                                    <td colspan="3" class="text-end">IGST ({{ $resortSetting->tax_percentage ?? 0 }}%)</td>
                                    <td class="text-end">{{ showAmount($igst) }}</td>
                                </tr>
                            @endif
                            @if($cgst <= 0 && $sgst <= 0 && $igst <= 0 && $tax > 0)
                                <tr>
                                    <td colspan="3" class="text-end">{{ $resortSetting->tax_name ?? 'Tax' }} ({{ $resortSetting->tax_percentage ?? 0 }}%)</td>
                                    <td class="text-end">{{ showAmount($tax) }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td colspan="3" class="text-end"><strong>@lang('Total')</strong></td>
                                <td class="text-end"><strong>{{ showAmount($booking->total_amount) }}</strong></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end">@lang('Paid')</td>
                                <td class="text-end text-success">{{ showAmount($booking->paid_amount) }}</td>
                            </tr>
                            @if($booking->total_due > 0)
                                <tr>
                                    <td colspan="3" class="text-end"><strong>@lang('Amount Due')</strong></td>
                                    <td class="text-end text-danger"><strong>{{ showAmount($booking->total_due) }}</strong></td>
                                </tr>
                            @endif
                        </tfoot>
                    </table>

                    {{-- Payment Info --}}
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <small class="text-muted">@lang('Payment Method'): {{ ucfirst($booking->payment_method ?? 'N/A') }}</small>
                            <br>
                            <small class="text-muted">@lang('Payment Status'): {{ ucfirst($booking->payment_status ?? 'unpaid') }}</small>
                        </div>
                        <div class="col-md-6 text-end">
                            <small class="text-muted">@lang('Status'): {{ $booking->status_label }}</small>
                        </div>
                    </div>

                    @if($resortSetting && $resortSetting->cancellation_policy)
                        <hr>
                        <small class="text-muted"><strong>@lang('Cancellation Policy'):</strong> {{ $resortSetting->cancellation_policy }}</small>
                    @endif
                </div>
            </div>

            <div class="text-center mt-3 d-print-none">
                <button onclick="window.print()" class="btn btn--dark">
                    <i class="las la-print"></i> @lang('Print Invoice')
                </button>
                <a href="{{ route('owner.resort.booking.detail', $booking->id) }}" class="btn btn-outline--dark">
                    <i class="las la-arrow-left"></i> @lang('Back')
                </a>
            </div>
        </div>
    </div>
@endsection

@push('style')
<style>
    @media print {
        .sidebar, .topnav, .breadcrumb-dashboard, .d-print-none { display: none !important; }
        .main-wrapper { margin-left: 0 !important; }
        .card { border: none !important; box-shadow: none !important; }
    }
</style>
@endpush
