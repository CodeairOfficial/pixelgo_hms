@extends('owner.layouts.app')
@section('panel')
    <div class="row">
        {{-- Booking Info Card --}}
        <div class="col-lg-8">
            <div class="card b-radius--10 mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        @lang('Booking') #{{ $booking->booking_number }}
                    </h5>
                    <span class="badge {{ $booking->status_badge }} fs-6">{{ $booking->status_label }}</span>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3">@lang('Guest Details')</h6>
                            <table class="table table-borderless table-sm">
                                <tr>
                                    <td class="text-muted" width="35%">@lang('Name')</td>
                                    <td><strong>{{ $booking->guest_display_name }}</strong></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">@lang('Phone')</td>
                                    <td>{{ $booking->guest_display_phone ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">@lang('Email')</td>
                                    <td>{{ $booking->guest_display_email ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">@lang('Source')</td>
                                    <td><span class="badge badge--dark">{{ ucfirst($booking->source ?? 'dashboard') }}</span></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3">@lang('Package Details')</h6>
                            <table class="table table-borderless table-sm">
                                <tr>
                                    <td class="text-muted" width="35%">@lang('Package')</td>
                                    <td>{{ optional($booking->package)->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">@lang('Type')</td>
                                    <td><span class="badge {{ optional($booking->package)->type_badge ?? '' }}">{{ optional($booking->package)->type_label ?? '' }}</span></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">@lang('Date')</td>
                                    <td>
                                        {{ showDateTime($booking->date, 'd M, Y') }}
                                        @if($booking->checkout_date)
                                            → {{ showDateTime($booking->checkout_date, 'd M, Y') }}
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">@lang('Guests')</td>
                                    <td>{{ $booking->total_adults }} @lang('Adults'), {{ $booking->total_kids ?? 0 }} @lang('Kids')</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    {{-- Activities --}}
                    @if($booking->bookingActivities->count())
                        <h6 class="text-muted mb-2">@lang('Add-on Activities')</h6>
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>@lang('Activity')</th>
                                        <th>@lang('Qty')</th>
                                        <th>@lang('Unit Price')</th>
                                        <th>@lang('Subtotal')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($booking->bookingActivities as $ba)
                                        <tr>
                                            <td>{{ optional($ba->activity)->name ?? 'N/A' }}</td>
                                            <td>{{ $ba->qty }}</td>
                                            <td>{{ showAmount($ba->unit_price) }}</td>
                                            <td>{{ showAmount($ba->total_price) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    {{-- Timeline --}}
                    <h6 class="text-muted mb-2">@lang('Booking Timeline')</h6>
                    <div class="d-flex flex-wrap gap-3 mb-3">
                        <div class="border rounded p-2 px-3">
                            <small class="text-muted d-block">@lang('Created')</small>
                            <strong>{{ showDateTime($booking->created_at, 'd M, Y H:i') }}</strong>
                        </div>
                        @if($booking->arrived_at)
                            <div class="border rounded p-2 px-3">
                                <small class="text-muted d-block">{{ $booking->is_overnight ? __('Checked In') : __('Arrived') }}</small>
                                <strong>{{ showDateTime($booking->arrived_at, 'd M, Y H:i') }}</strong>
                            </div>
                        @endif
                        @if($booking->completed_at)
                            <div class="border rounded p-2 px-3">
                                <small class="text-muted d-block">{{ $booking->is_overnight ? __('Checked Out') : __('Completed') }}</small>
                                <strong>{{ showDateTime($booking->completed_at, 'd M, Y H:i') }}</strong>
                            </div>
                        @endif
                    </div>

                    {{-- Notes --}}
                    @if($booking->notes)
                        <div class="alert alert-light border mt-3">
                            <strong>@lang('Notes'):</strong> {{ $booking->notes }}
                        </div>
                    @endif

                    {{-- Cancellation Reason --}}
                    @if($booking->cancellation_reason)
                        <div class="alert alert-danger mt-3">
                            <strong>@lang('Cancellation Reason'):</strong> {{ $booking->cancellation_reason }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right Sidebar: Payment + Actions --}}
        <div class="col-lg-4">
            {{-- Payment Summary --}}
            <div class="card b-radius--10 mb-3">
                <div class="card-header">
                    <h6 class="card-title mb-0">@lang('Payment Summary')</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>@lang('Total Amount')</span>
                        <strong>{{ showAmount($booking->total_amount) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>@lang('Paid')</span>
                        <span class="text-success">{{ showAmount($booking->paid_amount) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>@lang('Due')</span>
                        <span class="text-danger fw-bold">{{ showAmount($booking->total_due) }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span>@lang('Method')</span>
                        <span class="badge badge--dark">{{ ucfirst($booking->payment_method ?? 'N/A') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mt-1">
                        <span>@lang('Status')</span>
                        <span class="badge badge--{{ $booking->payment_status === 'paid' ? 'success' : ($booking->payment_status === 'partial' ? 'warning' : 'danger') }}">
                            {{ ucfirst($booking->payment_status ?? 'unpaid') }}
                        </span>
                    </div>

                    {{-- Record Payment --}}
                    @if($booking->total_due > 0 && !in_array($booking->status, [\App\Models\ResortBooking::CANCELLED, \App\Models\ResortBooking::REFUNDED]))
                        <hr>
                        <form action="{{ route('owner.resort.booking.payment', $booking->id) }}" method="POST">
                            @csrf
                            <div class="form-group mb-2">
                                <label class="form-label">@lang('Record Payment')</label>
                                <input type="number" name="amount" class="form-control form-control-sm" value="{{ $booking->total_due }}" min="0.01" step="0.01" required>
                            </div>
                            <div class="form-group mb-2">
                                <select name="payment_method" class="form-control form-control-sm" id="resortPaymentMethod">
                                    <option value="cash">@lang('Cash')</option>
                                    <option value="upi">@lang('UPI (Dynamic QR)')</option>
                                    <option value="bank_transfer">@lang('Bank Transfer')</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-sm btn--success w-100">
                                <i class="las la-money-bill"></i> @lang('Record Payment')
                            </button>
                            <button type="button" class="btn btn-sm btn-outline--success w-100 mt-1" id="resortUpiBtn" style="display:none;">
                                <i class="las la-qrcode"></i> @lang('Show UPI QR Code')
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Lifecycle Actions --}}
            <div class="card b-radius--10 mb-3">
                <div class="card-header">
                    <h6 class="card-title mb-0">@lang('Actions')</h6>
                </div>
                <div class="card-body">
                    {{-- Primary lifecycle action: one full width button --}}
                    <div class="d-grid gap-2 mb-2">
                        @if($booking->status == \App\Models\ResortBooking::PENDING)
                            <form action="{{ route('owner.resort.booking.confirm', $booking->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn--primary w-100 text-nowrap">
                                    <i class="las la-check-circle"></i> @lang('Confirm Booking')
                                </button>
                            </form>
                        @endif

                        @if($booking->status == \App\Models\ResortBooking::CONFIRMED)
                            <form action="{{ route('owner.resort.booking.arrive', $booking->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn--info w-100 text-nowrap">
                                    <i class="las la-sign-in-alt"></i>
                                    {{ $booking->is_overnight ? __('Check In Guest') : __('Mark Guest Arrived') }}
                                </button>
                            </form>
                        @endif

                        @if($booking->status == \App\Models\ResortBooking::CHECKED_IN)
                            <form action="{{ route('owner.resort.booking.complete', $booking->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn--success w-100 text-nowrap">
                                    <i class="las la-sign-out-alt"></i>
                                    {{ $booking->is_overnight ? __('Check Out Guest') : __('Complete Experience') }}
                                </button>
                            </form>
                        @endif
                    </div>

                    {{-- Secondary actions: one row --}}
                    <div class="d-flex flex-wrap gap-2">
                        @if(in_array($booking->status, [\App\Models\ResortBooking::PENDING, \App\Models\ResortBooking::CONFIRMED]))
                            <button type="button" class="btn btn--danger flex-fill text-nowrap" data-bs-toggle="modal" data-bs-target="#cancelModal">
                                <i class="las la-times-circle"></i> @lang('Cancel')
                            </button>
                        @endif

                        <a href="{{ route('owner.resort.booking.invoice', $booking->id) }}" class="btn btn--dark flex-fill text-nowrap" target="_blank">
                            <i class="las la-file-invoice"></i> @lang('Invoice')
                        </a>

                        <a href="{{ route('owner.resort.booking.index') }}" class="btn btn-outline--dark flex-fill text-nowrap">
                            <i class="las la-arrow-left"></i> @lang('Back')
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Cancel Modal --}}
    <div class="modal fade" id="cancelModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('owner.resort.booking.cancel', $booking->id) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">@lang('Cancel Booking')</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label required">@lang('Reason for Cancellation')</label>
                            <textarea name="cancellation_reason" class="form-control" rows="3" required placeholder="@lang('Please provide a reason...')"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Close')</button>
                        <button type="submit" class="btn btn--danger">@lang('Confirm Cancel')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
{{-- UPI Dynamic QR Payment Modal --}}
<div class="modal fade" id="resortUpiModal" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg--success text-white">
        <h5 class="modal-title text-white"><i class="las la-qrcode"></i> @lang('UPI Dynamic QR Payment')</h5>
        <button type="button" class="close text-white" data-bs-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body text-center p-4">
        <h4 class="mb-3 text--success" style="font-weight:600;">@lang('Amount'): ₹<span id="resortUpiAmount">0.00</span></h4>
        <p class="text-muted mb-4" style="font-size:0.9rem;">@lang('Scan the QR code below using any UPI App (GPay, PhonePe, Paytm, BHIM) to pay.')</p>
        <div class="qr-container mb-4 p-3 bg-light rounded d-inline-block shadow-sm">
          <img id="resortUpiQrImg" src="" alt="UPI QR" style="max-width:220px;height:220px;">
        </div>
        <div class="mb-3"><a id="resortUpiDeepLink" href="#" class="btn btn-outline--success btn-sm d-md-none w-100"><i class="las la-mobile"></i> @lang('Open in UPI App')</a></div>
        <div class="alert alert-info py-2" style="font-size:0.85rem;"><i class="las la-info-circle"></i> @lang('Ask guest to scan and pay, then confirm below.')</div>
      </div>
      <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Cancel')</button>
        <button type="button" class="btn btn--success" id="resortUpiConfirmBtn"><i class="las la-check-circle"></i> @lang('Confirm Payment Received')</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('script')
<script>
(function($){
    "use strict";
    var upiVpa = @json(authOwner()->upi_id ?? 'pixelgo@upi');
    var upiName = @json(authOwner()->upi_name ?? (trim((authOwner()->firstname ?? '') . ' ' . (authOwner()->lastname ?? '')) ?: 'PixelGo HMS'));
    var bookingId = {{ $booking->id }};

    // Toggle UPI button visibility
    $('#resortPaymentMethod').on('change', function(){
        if ($(this).val() === 'upi') {
            $('#resortUpiBtn').show();
        } else {
            $('#resortUpiBtn').hide();
        }
    });

    // Show UPI QR modal
    $('#resortUpiBtn').on('click', function(){
        var amount = parseFloat($('input[name="amount"]').val());
        if (!amount || amount <= 0) {
            alert('Please enter a valid amount first.');
            return;
        }
        var upiString = 'upi://pay?pa=' + encodeURIComponent(upiVpa)
            + '&pn=' + encodeURIComponent(upiName)
            + '&am=' + amount.toFixed(2)
            + '&tr=RESORT' + bookingId
            + '&tn=ResortBooking' + bookingId
            + '&cu=INR';
        var qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=' + encodeURIComponent(upiString);
        $('#resortUpiAmount').text(amount.toFixed(2));
        $('#resortUpiQrImg').attr('src', qrUrl);
        $('#resortUpiDeepLink').attr('href', upiString);
        $('#resortUpiModal').modal('show');
    });

    // Confirm and submit the form
    $('#resortUpiConfirmBtn').on('click', function(){
        $('#resortUpiModal').modal('hide');
        $('input[name="amount"]').closest('form').submit();
    });
})(jQuery);
</script>
@endpush
